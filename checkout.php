<?php

include 'config/db.php';
include 'includes/functions.php';

requireUserLogin();

$user_id = $_SESSION['user_id'];


// =====================================================
// USER DETAILS FETCH
// =====================================================

$user_sql = "SELECT full_name, email, phone, address, city, pincode
             FROM users
             WHERE user_id = ?";

$stmt = $conn->prepare($user_sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();


// =====================================================
// CART ITEMS FETCH
// =====================================================

$cart_sql = "SELECT c.cart_id,
                    c.quantity,
                    m.item_id,
                    m.item_name,
                    m.price,
                    m.is_available
             FROM cart c
             JOIN menu_items m ON c.item_id = m.item_id
             WHERE c.user_id = ?";

$stmt = $conn->prepare($cart_sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$cart_result = $stmt->get_result();

$cart_items = [];
$grand_total = 0;
$has_unavailable = false;

while ($row = $cart_result->fetch_assoc()) {

    if ($row['is_available'] == 0) {
        $has_unavailable = true;
    }

    $row['subtotal'] =
        $row['price'] * $row['quantity'];

    $grand_total += $row['subtotal'];

    $cart_items[] = $row;
}


// =====================================================
// EMPTY CART CHECK
// =====================================================

if (count($cart_items) == 0) {

    header("Location: cart.php");
    exit;
}


$errors = [];


// =====================================================
// COUPON APPLY
// =====================================================

$discount = 0;
$applied_coupon = '';

if (isset($_POST['apply_coupon'])) {

    $coupon_code = sanitize(
        $conn,
        $_POST['coupon_code'] ?? ''
    );

    if (empty($coupon_code)) {

        $errors[] =
            "Please enter a coupon code.";

    } else {

        $coupon_sql = "SELECT *
                       FROM coupons
                       WHERE code = ?
                       AND status = 'active'
                       AND CURDATE() BETWEEN valid_from AND valid_to";

        $stmt = $conn->prepare($coupon_sql);
        $stmt->bind_param("s", $coupon_code);
        $stmt->execute();

        $coupon_result = $stmt->get_result();

        if ($coupon_result->num_rows > 0) {

            $coupon = $coupon_result->fetch_assoc();

            if ($grand_total >= $coupon['min_order_amount']) {

                if ($coupon['discount_type'] == 'flat') {

                    $discount =
                        $coupon['discount_value'];

                } else {

                    $discount =
                        (
                            $grand_total *
                            $coupon['discount_value']
                        ) / 100;
                }


                if ($discount > $grand_total) {

                    $discount = $grand_total;
                }


                $applied_coupon =
                    $coupon['code'];

                $_SESSION['applied_coupon'] =
                    $coupon['code'];

                $_SESSION['applied_discount'] =
                    $discount;

                setMessage(
                    'success',
                    'Coupon applied successfully!'
                );

            } else {

                $errors[] =
                    "Minimum order of " .
                    formatPrice(
                        $coupon['min_order_amount']
                    ) .
                    " required for this coupon.";
            }

        } else {

            $errors[] =
                "Invalid or expired coupon code.";
        }
    }
}


// =====================================================
// GET APPLIED COUPON FROM SESSION
// =====================================================

if (
    isset($_SESSION['applied_discount']) &&
    empty($errors)
) {

    $discount =
        $_SESSION['applied_discount'];

    $applied_coupon =
        $_SESSION['applied_coupon'] ?? '';
}


// =====================================================
// DELIVERY PINCODE
// =====================================================

$delivery_charge =
    isset($_SESSION['delivery_charge'])
    ? $_SESSION['delivery_charge']
    : 0;

$checked_pincode =
    isset($_SESSION['delivery_pincode'])
    ? $_SESSION['delivery_pincode']
    : '';

$zone_message = '';


// =====================================================
// CHECK PINCODE
// =====================================================

if (isset($_POST['check_pincode'])) {

    $pincode = sanitize(
        $conn,
        $_POST['delivery_pincode'] ?? ''
    );


    if (empty($pincode)) {

        $errors[] =
            "Please enter a pincode to check delivery charge.";

    } else {

        $zone_sql = "SELECT *
                     FROM delivery_zones
                     WHERE pincode = ?
                     AND status = 'active'";

        $stmt = $conn->prepare($zone_sql);
        $stmt->bind_param("s", $pincode);
        $stmt->execute();

        $zone_result = $stmt->get_result();


        if ($zone_result->num_rows > 0) {

            $zone =
                $zone_result->fetch_assoc();

            $delivery_charge =
                $zone['delivery_charge'];


            if ($delivery_charge == 0) {

                $zone_message =
                    "Great! Free delivery for your area (" .
                    htmlspecialchars(
                        $zone['area_name']
                    ) .
                    ").";

            } else {

                $zone_message =
                    "Delivery charge of " .
                    formatPrice(
                        $delivery_charge
                    ) .
                    " applies for your area (" .
                    htmlspecialchars(
                        $zone['area_name']
                    ) .
                    ").";
            }

        } else {

            $delivery_charge = 60;

            $zone_message =
                "Your area is outside our regular delivery zones. " .
                "A flat charge of " .
                formatPrice($delivery_charge) .
                " applies.";
        }


        $checked_pincode =
            $pincode;

        $_SESSION['delivery_charge'] =
            $delivery_charge;

        $_SESSION['delivery_pincode'] =
            $pincode;
    }
}


// =====================================================
// DEFAULT FINAL TOTAL
// =====================================================

$final_total =
    $grand_total -
    $discount +
    $delivery_charge;


// =====================================================
// PLACE ORDER
// =====================================================

if (
    $_SERVER['REQUEST_METHOD'] == 'POST' &&
    isset($_POST['place_order'])
) {


    // ---------- UNAVAILABLE ITEMS CHECK ----------

    if ($has_unavailable) {

        $errors[] =
            "Please remove unavailable items from cart before placing order.";
    }


    // ---------- GET FORM VALUES ----------

    $order_type = sanitize(
        $conn,
        $_POST['order_type'] ?? ''
    );

    $delivery_address = sanitize(
        $conn,
        $_POST['delivery_address'] ?? ''
    );


    // =================================================
    // PAYMENT METHOD
    // =================================================

    $payment_method = 'cod';


    // ---------- VALID ORDER TYPE ----------

    $allowed_order_types = [
        'delivery',
        'takeaway',
        'dine-in'
    ];

    if (!in_array(
        $order_type,
        $allowed_order_types
    )) {

        $errors[] =
            "Invalid order type.";
    }


    // =================================================
    // DELIVERY ORDER CHECK
    // =================================================

    $order_delivery_charge = 0;


    if ($order_type == 'delivery') {

        if (empty($delivery_address)) {

            $errors[] =
                "Delivery address is required.";
        }


        if (
            !isset($_SESSION['delivery_charge']) ||
            $checked_pincode == ''
        ) {

            $errors[] =
                "Please check delivery charge for your pincode before placing the order.";

        } else {

            $order_delivery_charge =
                $_SESSION['delivery_charge'];
        }

    } else {

        $order_delivery_charge = 0;
    }


    // =================================================
    // PLACE ORDER IF NO ERRORS
    // =================================================

    if (empty($errors)) {

        $order_final_total =
            $grand_total -
            $discount +
            $order_delivery_charge;


        // =================================================
        // INSERT ORDER
        // =================================================

        $order_sql = "INSERT INTO orders
                     (
                        user_id,
                        total_amount,
                        discount_amount,
                        delivery_charge,
                        order_type,
                        delivery_address,
                        payment_method
                     )
                     VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt =
            $conn->prepare($order_sql);

        $stmt->bind_param(
            "idddsss",
            $user_id,
            $order_final_total,
            $discount,
            $order_delivery_charge,
            $order_type,
            $delivery_address,
            $payment_method
        );

        $stmt->execute();

        $order_id =
            $conn->insert_id;


        // =================================================
        // INSERT ORDER ITEMS
        // =================================================

        $item_sql = "INSERT INTO order_items
                    (
                        order_id,
                        item_id,
                        quantity,
                        price
                    )
                    VALUES (?, ?, ?, ?)";

        $item_stmt =
            $conn->prepare($item_sql);


        foreach ($cart_items as $item) {

            $item_stmt->bind_param(
                "iiid",
                $order_id,
                $item['item_id'],
                $item['quantity'],
                $item['price']
            );

            $item_stmt->execute();
        }


        // =================================================
        // CLEAR CART
        // =================================================

        $clear_sql =
            "DELETE FROM cart WHERE user_id = ?";

        $stmt =
            $conn->prepare($clear_sql);

        $stmt->bind_param(
            "i",
            $user_id
        );

        $stmt->execute();


        // =================================================
        // CLEAR CHECKOUT SESSION
        // =================================================

        unset($_SESSION['applied_coupon']);
        unset($_SESSION['applied_discount']);
        unset($_SESSION['delivery_charge']);
        unset($_SESSION['delivery_pincode']);


        // =================================================
        // ORDER SUCCESS
        // =================================================

        header(
            "Location: order-success.php?order_id=" .
            $order_id
        );

        exit;
    }
}


// =====================================================
// HEADER
// =====================================================

include 'includes/header.php';

?>


<style>

/* =====================================================
   CHECKOUT PAGE
===================================================== */

.checkout-page {
    min-height: 78vh;

    background:
        radial-gradient(
            circle at top left,
            rgba(211, 168, 92, 0.10),
            transparent 32%
        ),
        #f8f4ee;

    padding: 45px 0 70px;
}


/* =====================================================
   PAGE HEADER
===================================================== */

.checkout-heading {
    max-width: 1100px;

    margin: 0 auto 30px;

    text-align: center;
}


.checkout-label {
    display: inline-block;

    margin-bottom: 7px;

    color: #b48757;

    font-size: 10px;
    font-weight: 700;

    letter-spacing: 3px;

    text-transform: uppercase;
}


.checkout-heading h1 {
    margin: 0;

    color: #3b2418;

    font-family: "DM Serif Display", serif;

    font-size: 40px;
}


.checkout-heading p {
    margin: 8px 0 0;

    color: #806f64;

    font-size: 13px;
}


/* =====================================================
   ERROR
===================================================== */

.checkout-error {
    max-width: 1100px;

    margin: 0 auto 20px;

    padding: 14px 18px;

    border-radius: 11px;

    background: #fff0f0;

    border: 1px solid #efcccc;

    color: #9b3838;

    font-size: 12px;
}


.checkout-error ul {
    padding-left: 18px;

    margin: 0;
}


.checkout-warning {
    max-width: 1100px;

    margin: 0 auto 20px;

    padding: 14px 18px;

    border-radius: 11px;

    background: #fff7e6;

    border: 1px solid #ead7af;

    color: #80612d;

    font-size: 12px;
}


/* =====================================================
   CHECKOUT GRID
===================================================== */

.checkout-grid {
    max-width: 1100px;

    margin: 0 auto;

    display: grid;

    grid-template-columns:
        minmax(0, 1.5fr)
        minmax(330px, 0.85fr);

    gap: 25px;

    align-items: start;
}


/* =====================================================
   COMMON CARD
===================================================== */

.checkout-card {
    background: #fff;

    border: 1px solid #eadfd4;

    border-radius: 18px;

    box-shadow:
        0 12px 35px rgba(70, 42, 26, 0.07);

    overflow: hidden;
}


.checkout-card + .checkout-card {
    margin-top: 18px;
}


.card-content {
    padding: 25px;
}


/* =====================================================
   CARD HEADER
===================================================== */

.card-heading {
    display: flex;

    align-items: center;

    gap: 12px;

    margin-bottom: 21px;
}


.card-heading-icon {
    width: 39px;
    height: 39px;

    border-radius: 11px;

    background: #faf1e4;

    color: #b48757;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 17px;

    flex-shrink: 0;
}


.card-heading-text h3 {
    margin: 0;

    color: #4b2e20;

    font-size: 16px;

    font-weight: 700;
}


.card-heading-text p {
    margin: 3px 0 0;

    color: #97867b;

    font-size: 11px;
}


/* =====================================================
   FORM
===================================================== */

.checkout-label {
    display: block;

    margin-bottom: 7px;

    color: #5c483d;

    font-size: 11px;

    font-weight: 600;
}


.checkout-select,
.checkout-input,
.checkout-textarea {
    width: 100%;

    border: 1px solid #ded2c8;

    border-radius: 9px;

    background: #fff;

    color: #49362b;

    font-family: "Poppins", sans-serif;

    font-size: 12px;

    padding: 11px 13px;

    outline: none;

    transition: 0.25s ease;
}


.checkout-select:focus,
.checkout-input:focus,
.checkout-textarea:focus {
    border-color: #c69b63;

    box-shadow:
        0 0 0 3px rgba(198, 155, 99, 0.10);
}


.checkout-textarea {
    resize: vertical;

    min-height: 95px;
}


/* =====================================================
   ORDER TYPE
===================================================== */

.order-type-options {
    display: grid;

    grid-template-columns:
        repeat(3, 1fr);

    gap: 10px;

    margin-bottom: 23px;
}


.order-type-option {
    position: relative;
}


.order-type-option input {
    position: absolute;

    opacity: 0;
}


.order-type-option label {
    display: flex;

    flex-direction: column;

    align-items: center;

    justify-content: center;

    gap: 7px;

    min-height: 82px;

    padding: 10px;

    border: 1px solid #e2d7cd;

    border-radius: 11px;

    background: #fff;

    color: #67554b;

    font-size: 10px;

    font-weight: 600;

    text-align: center;

    cursor: pointer;

    transition: 0.25s ease;
}


.order-type-option label i {
    font-size: 20px;

    color: #b48757;
}


.order-type-option input:checked + label {
    background: #faf2e6;

    border-color: #c69b63;

    color: #4b2e20;

    box-shadow:
        0 5px 15px rgba(198, 155, 99, 0.10);
}


/* =====================================================
   DELIVERY SECTION
===================================================== */

.delivery-fields {
    padding-top: 20px;

    border-top: 1px solid #eee4da;
}


.address-group {
    margin-bottom: 17px;
}


.pincode-row {
    display: grid;

    grid-template-columns: 1fr auto;

    gap: 9px;
}


.check-pincode-btn {
    border: none;

    padding: 0 17px;

    border-radius: 9px;

    background: #4b2e20;

    color: #fff;

    font-size: 11px;

    font-weight: 600;

    cursor: pointer;

    transition: 0.25s ease;
}


.check-pincode-btn:hover {
    background: #c69b63;
}


.zone-message {
    margin-top: 8px;

    padding: 9px 11px;

    border-radius: 8px;

    background: #faf7f3;

    color: #6e5c51;

    font-size: 10px;
}


.zone-message.free {
    background: #edf7ef;

    color: #28733d;
}


.zone-message.charge {
    background: #fff5df;

    color: #8a6226;
}


/* =====================================================
   TAKEAWAY / DINE IN INFO
===================================================== */

.no-delivery-message {
    display: none;

    padding: 13px 15px;

    border-radius: 10px;

    background: #faf5ed;

    border: 1px solid #eadbc8;

    color: #6e584a;

    font-size: 11px;

    line-height: 1.6;
}


/* =====================================================
   PAYMENT
===================================================== */

.payment-option {
    display: flex;

    align-items: center;

    gap: 13px;

    padding: 15px;

    border: 1px solid #d9c9b9;

    border-radius: 12px;

    background: #fffaf3;
}


.payment-icon {
    width: 42px;
    height: 42px;

    border-radius: 11px;

    background: #4b2e20;

    color: #f2d09a;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 18px;

    flex-shrink: 0;
}


.payment-content strong {
    display: block;

    color: #4b2e20;

    font-size: 12px;
}


.payment-content span {
    display: block;

    margin-top: 3px;

    color: #8a786d;

    font-size: 10px;
}


/* =====================================================
   RIGHT SUMMARY
===================================================== */

.summary-card {
    position: sticky;

    top: 25px;
}


.summary-header {
    padding: 22px 23px;

    background: #4b2e20;

    color: #fff;
}


.summary-header h3 {
    margin: 0;

    font-size: 17px;

    font-weight: 600;
}


.summary-header p {
    margin: 4px 0 0;

    color: #ddcfc4;

    font-size: 10px;
}


/* ITEMS */

.summary-items {
    padding: 20px 23px 8px;
}


.summary-item {
    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 15px;

    padding: 11px 0;

    border-bottom: 1px solid #eee5dc;
}


.summary-item:last-child {
    border-bottom: none;
}


.summary-item-left {
    display: flex;

    align-items: center;

    gap: 10px;

    min-width: 0;
}


.summary-item-icon {
    width: 34px;
    height: 34px;

    border-radius: 9px;

    background: #faf1e4;

    color: #b48757;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 14px;

    flex-shrink: 0;
}


.summary-item-name {
    color: #49362b;

    font-size: 11px;

    font-weight: 600;

    white-space: nowrap;

    overflow: hidden;

    text-overflow: ellipsis;
}


.summary-item-qty {
    display: block;

    margin-top: 2px;

    color: #97867b;

    font-size: 9px;
}


.summary-item-price {
    color: #4b2e20;

    font-size: 11px;

    font-weight: 700;

    white-space: nowrap;
}


/* =====================================================
   COUPON
===================================================== */

.coupon-section {
    padding: 17px 23px;

    border-top: 1px solid #eee4da;

    border-bottom: 1px solid #eee4da;
}


.coupon-label {
    display: flex;

    align-items: center;

    gap: 6px;

    margin-bottom: 8px;

    color: #5c483d;

    font-size: 10px;

    font-weight: 600;
}


.coupon-label i {
    color: #b48757;
}


.coupon-row {
    display: grid;

    grid-template-columns: 1fr auto;

    gap: 7px;
}


.coupon-input {
    width: 100%;

    padding: 9px 11px;

    border: 1px solid #ded2c8;

    border-radius: 8px;

    outline: none;

    font-family: "Poppins", sans-serif;

    font-size: 10px;
}


.coupon-input:focus {
    border-color: #c69b63;
}


.coupon-btn {
    border: 1px solid #4b2e20;

    border-radius: 8px;

    background: #fff;

    color: #4b2e20;

    padding: 0 13px;

    font-size: 10px;

    font-weight: 600;

    cursor: pointer;

    transition: 0.25s ease;
}


.coupon-btn:hover {
    background: #4b2e20;

    color: #fff;
}


/* =====================================================
   TOTAL
===================================================== */

.summary-total {
    padding: 19px 23px 22px;
}


.summary-line {
    display: flex;

    justify-content: space-between;

    align-items: center;

    padding: 6px 0;

    color: #76645a;

    font-size: 11px;
}


.summary-discount {
    color: #28733d;
}


.summary-delivery-free {
    color: #28733d;

    font-weight: 600;
}


.summary-grand-total {
    margin-top: 9px;

    padding-top: 15px;

    border-top: 1px dashed #d8cabc;

    display: flex;

    align-items: center;

    justify-content: space-between;
}


.summary-grand-total span:first-child {
    color: #3b2418;

    font-size: 15px;

    font-weight: 700;
}


.summary-grand-total span:last-child {
    color: #b48757;

    font-family: "DM Serif Display", serif;

    font-size: 24px;
}


/* =====================================================
   PLACE ORDER
===================================================== */

.place-order-btn {
    width: 100%;

    margin-top: 18px;

    padding: 13px;

    border: none;

    border-radius: 9px;

    background: #4b2e20;

    color: #fff;

    font-family: "Poppins", sans-serif;

    font-size: 12px;

    font-weight: 600;

    cursor: pointer;

    transition: all 0.25s ease;
}


.place-order-btn:hover {
    background: #c69b63;

    transform: translateY(-2px);

    box-shadow:
        0 8px 20px rgba(198, 155, 99, 0.25);
}


.place-order-btn:disabled {
    background: #b9afa8;

    cursor: not-allowed;

    transform: none;

    box-shadow: none;
}


.secure-note {
    display: flex;

    align-items: center;

    justify-content: center;

    gap: 5px;

    margin-top: 11px;

    color: #9a8b81;

    font-size: 9px;
}


.secure-note i {
    color: #6d806d;
}


/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 900px) {

    .checkout-grid {
        grid-template-columns: 1fr;

        max-width: 700px;
    }


    .summary-card {
        position: static;
    }

}


@media (max-width: 600px) {

    .checkout-page {
        padding: 30px 0 50px;
    }


    .checkout-heading {
        padding: 0 15px;
    }


    .checkout-heading h1 {
        font-size: 34px;
    }


    .checkout-grid {
        padding: 0 15px;
    }


    .card-content {
        padding: 19px;
    }


    .order-type-options {
        grid-template-columns: 1fr;

        gap: 8px;
    }


    .order-type-option label {
        min-height: 60px;

        flex-direction: row;

        justify-content: flex-start;

        padding: 12px 15px;
    }


    .pincode-row {
        grid-template-columns: 1fr;
    }


    .check-pincode-btn {
        min-height: 42px;
    }


    .summary-header {
        padding: 19px;
    }


    .summary-items {
        padding-left: 19px;
        padding-right: 19px;
    }


    .coupon-section {
        padding-left: 19px;
        padding-right: 19px;
    }


    .summary-total {
        padding-left: 19px;
        padding-right: 19px;
    }

}

</style>


<!-- =====================================================
     CHECKOUT PAGE
===================================================== -->

<div class="checkout-page">

    <div class="container">


        <!-- =================================================
             PAGE HEADING
        ================================================= -->

        <div class="checkout-heading">

            <div class="checkout-label">
                360 Degree Cafe
            </div>

            <h1>
                Complete Your Order
            </h1>

            <p>
                Choose your order type, confirm your details,
                and enjoy your favourite food.
            </p>

        </div>


        <!-- =================================================
             ERRORS
        ================================================= -->

        <?php if (!empty($errors)): ?>

            <div class="checkout-error">

                <ul>

                    <?php foreach ($errors as $error): ?>

                        <li>
                            <?php
                            echo htmlspecialchars($error);
                            ?>
                        </li>

                    <?php endforeach; ?>

                </ul>

            </div>

        <?php endif; ?>


        <!-- =================================================
             UNAVAILABLE
        ================================================= -->

        <?php if ($has_unavailable): ?>

            <div class="checkout-warning">

                <i class="bi bi-exclamation-triangle-fill"></i>

                Some items in your cart are currently unavailable.

                Please
                <a href="cart.php">
                    go back to cart
                </a>
                and remove them before placing your order.

            </div>

        <?php endif; ?>


        <!-- =================================================
             CHECKOUT FORM
        ================================================= -->

        <form
            method="POST"
            action="checkout.php"
        >

            <div class="checkout-grid">


                <!-- =================================================
                     LEFT SIDE
                ================================================= -->

                <div>


                    <!-- =================================================
                         ORDER TYPE CARD
                    ================================================= -->

                    <div class="checkout-card">

                        <div class="card-content">


                            <div class="card-heading">

                                <div class="card-heading-icon">

                                    <i class="bi bi-bag-check-fill"></i>

                                </div>

                                <div class="card-heading-text">

                                    <h3>
                                        Order Type
                                    </h3>

                                    <p>
                                        How would you like to receive your order?
                                    </p>

                                </div>

                            </div>


                            <!-- ORDER TYPE OPTIONS -->

                            <div class="order-type-options">


                                <!-- DELIVERY -->

                                <div class="order-type-option">

                                    <input
                                        type="radio"
                                        name="order_type"
                                        value="delivery"
                                        id="delivery"
                                        <?php
                                        echo (
                                            ($_POST['order_type'] ?? 'delivery')
                                            == 'delivery'
                                        )
                                        ? 'checked'
                                        : '';
                                        ?>
                                    >

                                    <label for="delivery">

                                        <i class="bi bi-truck"></i>

                                        <span>
                                            Home Delivery
                                        </span>

                                    </label>

                                </div>


                                <!-- TAKEAWAY -->

                                <div class="order-type-option">

                                    <input
                                        type="radio"
                                        name="order_type"
                                        value="takeaway"
                                        id="takeaway"
                                        <?php
                                        echo (
                                            ($_POST['order_type'] ?? '')
                                            == 'takeaway'
                                        )
                                        ? 'checked'
                                        : '';
                                        ?>
                                    >

                                    <label for="takeaway">

                                        <i class="bi bi-bag-fill"></i>

                                        <span>
                                            Takeaway
                                        </span>

                                    </label>

                                </div>


                                <!-- DINE IN -->

                                <div class="order-type-option">

                                    <input
                                        type="radio"
                                        name="order_type"
                                        value="dine-in"
                                        id="dinein"
                                        <?php
                                        echo (
                                            ($_POST['order_type'] ?? '')
                                            == 'dine-in'
                                        )
                                        ? 'checked'
                                        : '';
                                        ?>
                                    >

                                    <label for="dinein">

                                        <i class="bi bi-cup-hot-fill"></i>

                                        <span>
                                            Dine In
                                        </span>

                                    </label>

                                </div>

                            </div>


                            <!-- =================================================
                                 DELIVERY FIELDS
                            ================================================= -->

                            <div
                                class="delivery-fields"
                                id="deliveryFields"
                            >


                                <!-- ADDRESS -->

                                <div class="address-group">

                                    <label class="checkout-label">

                                        Delivery Address

                                    </label>

                                    <textarea
                                        name="delivery_address"
                                        class="checkout-textarea"
                                        placeholder="Enter your delivery address"
                                    ><?php
                                    echo htmlspecialchars(
                                        $_POST['delivery_address']
                                        ?? $user['address']
                                        ?? ''
                                    );
                                    ?></textarea>

                                </div>


                                <!-- PINCODE -->

                                <label class="checkout-label">

                                    Delivery Pincode

                                </label>


                                <div class="pincode-row">

                                    <input
                                        type="text"
                                        name="delivery_pincode"
                                        class="checkout-input"
                                        maxlength="10"
                                        placeholder="Enter your pincode"
                                        value="<?php
                                        echo htmlspecialchars(
                                            $checked_pincode
                                            ?: (
                                                $user['pincode']
                                                ?? ''
                                            )
                                        );
                                        ?>"
                                    >


                                    <button
                                        type="submit"
                                        name="check_pincode"
                                        class="check-pincode-btn"
                                    >

                                        <i class="bi bi-geo-alt-fill"></i>

                                        Check Delivery

                                    </button>

                                </div>


                                <!-- ZONE MESSAGE -->

                                <?php if (!empty($zone_message)): ?>

                                    <div
                                        class="zone-message
                                        <?php
                                        echo $delivery_charge == 0
                                            ? 'free'
                                            : 'charge';
                                        ?>"
                                    >

                                        <i
                                            class="bi
                                            <?php
                                            echo $delivery_charge == 0
                                                ? 'bi-check-circle-fill'
                                                : 'bi-info-circle-fill';
                                            ?>"
                                        ></i>

                                        <?php
                                        echo $zone_message;
                                        ?>

                                    </div>

                                <?php else: ?>

                                    <div class="zone-message">

                                        <i class="bi bi-info-circle"></i>

                                        Enter your pincode to check
                                        delivery charges.

                                    </div>

                                <?php endif; ?>

                            </div>


                            <!-- NO DELIVERY MESSAGE -->

                            <div
                                class="no-delivery-message"
                                id="noDeliveryMessage"
                            >

                                <i class="bi bi-shop"></i>

                                No delivery address or delivery charge
                                is required for Takeaway and Dine In orders.

                            </div>

                        </div>

                    </div>


                    <!-- =================================================
                         PAYMENT CARD
                    ================================================= -->

                    <div class="checkout-card">

                        <div class="card-content">


                            <div class="card-heading">

                                <div class="card-heading-icon">

                                    <i class="bi bi-wallet2"></i>

                                </div>

                                <div class="card-heading-text">

                                    <h3>
                                        Payment Method
                                    </h3>

                                    <p>
                                        Simple and convenient payment
                                    </p>

                                </div>

                            </div>


                            <div class="payment-option">

                                <div class="payment-icon">

                                    <i class="bi bi-cash-coin"></i>

                                </div>


                                <div class="payment-content">

                                    <strong>
                                        Cash on Delivery
                                    </strong>

                                    <span>
                                        Pay in cash when your order is delivered.
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- =================================================
                     RIGHT SIDE
                ================================================= -->

                <div>


                    <div class="checkout-card summary-card">


                        <!-- SUMMARY HEADER -->

                        <div class="summary-header">

                            <h3>
                                Order Summary
                            </h3>

                            <p>
                                Review your items before placing the order.
                            </p>

                        </div>


                        <!-- ITEMS -->

                        <div class="summary-items">

                            <?php foreach ($cart_items as $item): ?>

                                <div class="summary-item">


                                    <div class="summary-item-left">

                                        <div class="summary-item-icon">

                                            <i class="bi bi-cup-hot-fill"></i>

                                        </div>


                                        <div>

                                            <div class="summary-item-name">

                                                <?php
                                                echo htmlspecialchars(
                                                    $item['item_name']
                                                );
                                                ?>

                                            </div>


                                            <span class="summary-item-qty">

                                                Qty:
                                                <?php
                                                echo $item['quantity'];
                                                ?>

                                            </span>

                                        </div>

                                    </div>


                                    <div class="summary-item-price">

                                        <?php
                                        echo formatPrice(
                                            $item['subtotal']
                                        );
                                        ?>

                                    </div>

                                </div>

                            <?php endforeach; ?>

                        </div>


                        <!-- =================================================
                             COUPON
                        ================================================= -->

                        <div class="coupon-section">

                            <div class="coupon-label">

                                <i class="bi bi-ticket-perforated-fill"></i>

                                Have a coupon?

                            </div>


                            <div class="coupon-row">

                                <input
                                    type="text"
                                    name="coupon_code"
                                    class="coupon-input"
                                    placeholder="Enter coupon code"
                                    value="<?php
                                    echo htmlspecialchars(
                                        $applied_coupon
                                    );
                                    ?>"
                                >


                                <button
                                    type="submit"
                                    name="apply_coupon"
                                    class="coupon-btn"
                                >
                                    Apply
                                </button>

                            </div>

                        </div>


                        <!-- =================================================
                             TOTAL
                        ================================================= -->

                        <div class="summary-total">


                            <!-- SUBTOTAL -->

                            <div class="summary-line">

                                <span>
                                    Subtotal
                                </span>

                                <span>
                                    <?php
                                    echo formatPrice(
                                        $grand_total
                                    );
                                    ?>
                                </span>

                            </div>


                            <!-- DISCOUNT -->

                            <?php if ($discount > 0): ?>

                                <div
                                    class="summary-line
                                    summary-discount"
                                >

                                    <span>
                                        Discount
                                    </span>

                                    <span>

                                        -
                                        <?php
                                        echo formatPrice(
                                            $discount
                                        );
                                        ?>

                                    </span>

                                </div>

                            <?php endif; ?>


                            <!-- DELIVERY -->

                            <div class="summary-line">

                                <span>
                                    Delivery Charge
                                </span>

                                <span
                                    id="summaryDelivery"
                                    class="<?php
                                    echo $delivery_charge == 0
                                        ? 'summary-delivery-free'
                                        : '';
                                    ?>"
                                >

                                    <?php

                                    if ($delivery_charge > 0) {

                                        echo formatPrice(
                                            $delivery_charge
                                        );

                                    } else {

                                        echo 'FREE';
                                    }

                                    ?>

                                </span>

                            </div>


                            <!-- GRAND TOTAL -->

                            <div class="summary-grand-total">

                                <span>
                                    Total
                                </span>

                                <span id="grandTotal">

                                    <?php
                                    echo formatPrice(
                                        $final_total
                                    );
                                    ?>

                                </span>

                            </div>


                            <!-- PLACE ORDER -->

                            <button
                                type="submit"
                                name="place_order"
                                class="place-order-btn"
                                <?php
                                echo $has_unavailable
                                    ? 'disabled'
                                    : '';
                                ?>
                            >

                                <i class="bi bi-check2-circle"></i>

                                Place Order

                            </button>


                            <div class="secure-note">

                                <i class="bi bi-shield-check"></i>

                                Your order details are safe with us.

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </form>

    </div>

</div>


<!-- =====================================================
     ORDER TYPE SCRIPT
===================================================== -->

<script>

document.addEventListener(
    "DOMContentLoaded",
    function () {

        const deliveryRadio =
            document.getElementById("delivery");

        const takeawayRadio =
            document.getElementById("takeaway");

        const dineinRadio =
            document.getElementById("dinein");

        const deliveryFields =
            document.getElementById("deliveryFields");

        const noDeliveryMessage =
            document.getElementById("noDeliveryMessage");


        function updateOrderType() {

            if (deliveryRadio.checked) {

                deliveryFields.style.display =
                    "block";

                noDeliveryMessage.style.display =
                    "none";

            } else {

                deliveryFields.style.display =
                    "none";

                noDeliveryMessage.style.display =
                    "block";
            }
        }


        deliveryRadio.addEventListener(
            "change",
            updateOrderType
        );

        takeawayRadio.addEventListener(
            "change",
            updateOrderType
        );

        dineinRadio.addEventListener(
            "change",
            updateOrderType
        );


        updateOrderType();

    }
);

</script>


<?php

include 'includes/footer.php';

?>