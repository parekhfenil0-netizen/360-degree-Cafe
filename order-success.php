<?php

include 'config/db.php';
include 'includes/functions.php';

requireUserLogin();

$user_id = $_SESSION['user_id'];

$order_id = isset($_GET['order_id'])
    ? (int)$_GET['order_id']
    : 0;


// =====================================================
// ORDER DETAILS
// =====================================================

$sql = "SELECT *
        FROM orders
        WHERE order_id = ?
        AND user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {

    header("Location: my-orders.php");
    exit;
}

$order = $result->fetch_assoc();


// =====================================================
// ORDER ITEMS
// =====================================================

$item_sql = "SELECT oi.*,
                    m.item_name
             FROM order_items oi
             JOIN menu_items m
             ON oi.item_id = m.item_id
             WHERE oi.order_id = ?";

$stmt = $conn->prepare($item_sql);
$stmt->bind_param("i", $order_id);
$stmt->execute();

$items_result = $stmt->get_result();


// =====================================================
// HEADER
// =====================================================

include 'includes/header.php';

?>


<style>

/* =====================================================
   ORDER SUCCESS PAGE
===================================================== */

.order-success-page {
    min-height: 78vh;
    background:
        radial-gradient(
            circle at top left,
            rgba(211, 168, 92, 0.12),
            transparent 35%
        ),
        #f8f4ee;

    padding: 55px 0 75px;
}


/* =====================================================
   SUCCESS HERO
===================================================== */

.success-hero {
    text-align: center;
    max-width: 700px;
    margin: 0 auto 35px;
}


/* SUCCESS ICON */

.success-icon-wrap {
    width: 88px;
    height: 88px;
    margin: 0 auto 22px;

    border-radius: 50%;

    background: #e7f4e9;

    display: flex;
    align-items: center;
    justify-content: center;

    box-shadow:
        0 12px 30px rgba(40, 115, 61, 0.12);

    animation: successPop 0.6s ease;
}


.success-icon-wrap i {
    font-size: 42px;
    color: #28733d;
}


@keyframes successPop {

    0% {
        opacity: 0;
        transform: scale(0.5);
    }

    70% {
        transform: scale(1.08);
    }

    100% {
        opacity: 1;
        transform: scale(1);
    }
}


/* SMALL LABEL */

.success-label {
    display: inline-block;

    margin-bottom: 9px;

    color: #b48757;

    font-size: 11px;
    font-weight: 700;

    letter-spacing: 3px;
    text-transform: uppercase;
}


/* MAIN TITLE */

.success-hero h1 {
    margin: 0;

    font-family: "DM Serif Display", serif;

    font-size: 44px;
    line-height: 1.15;

    color: #3b2418;
}


.success-hero h1 span {
    color: #c69b63;
}


.success-hero p {
    margin: 12px 0 0;

    color: #806f64;

    font-size: 14px;
    line-height: 1.7;
}


/* ORDER NUMBER */

.order-number {
    display: inline-flex;
    align-items: center;
    gap: 7px;

    margin-top: 16px;

    padding: 8px 15px;

    border-radius: 30px;

    background: #fff;

    border: 1px solid #eadfd4;

    color: #5b463a;

    font-size: 12px;
    font-weight: 600;

    box-shadow: 0 5px 15px rgba(70, 42, 26, 0.05);
}


.order-number i {
    color: #c69b63;
}


/* =====================================================
   MAIN SUCCESS CARD
===================================================== */

.success-card {
    max-width: 820px;

    margin: 0 auto;

    background: #fff;

    border: 1px solid #eadfd4;

    border-radius: 22px;

    overflow: hidden;

    box-shadow:
        0 20px 55px rgba(70, 42, 26, 0.10);
}


/* =====================================================
   CARD TOP
===================================================== */

.success-card-top {
    padding: 24px 30px;

    background: #4b2e20;

    display: flex;
    align-items: center;
    justify-content: space-between;

    gap: 20px;
}


.success-card-title h3 {
    margin: 0;

    color: #fff;

    font-size: 18px;
    font-weight: 600;
}


.success-card-title p {
    margin: 5px 0 0;

    color: #ddcfc4;

    font-size: 12px;
}


/* STATUS */

.order-status-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;

    padding: 8px 13px;

    border-radius: 30px;

    background: rgba(255, 255, 255, 0.10);

    border: 1px solid rgba(255, 255, 255, 0.18);

    color: #f1d5a2;

    font-size: 11px;
    font-weight: 600;

    white-space: nowrap;
}


.order-status-badge i {
    font-size: 10px;
}


/* =====================================================
   ORDER ITEMS
===================================================== */

.order-items-section {
    padding: 25px 30px 10px;
}


.section-heading {
    margin-bottom: 14px;

    color: #4b2e20;

    font-size: 13px;
    font-weight: 700;

    text-transform: uppercase;
    letter-spacing: 1px;
}


.order-item {
    display: flex;
    align-items: center;
    justify-content: space-between;

    padding: 15px 0;

    border-bottom: 1px solid #eee5dc;

    transition: 0.25s ease;
}


.order-item:last-child {
    border-bottom: none;
}


.order-item:hover {
    padding-left: 5px;
    padding-right: 5px;
}


.item-left {
    display: flex;
    align-items: center;
    gap: 13px;
}


.item-icon {
    width: 38px;
    height: 38px;

    border-radius: 10px;

    background: #faf3e8;

    display: flex;
    align-items: center;
    justify-content: center;

    color: #b48757;

    font-size: 17px;

    flex-shrink: 0;
}


.item-name {
    display: block;

    color: #49362b;

    font-size: 14px;
    font-weight: 600;
}


.item-quantity {
    display: block;

    margin-top: 3px;

    color: #97867b;

    font-size: 11px;
}


.item-price {
    color: #3b2418;

    font-size: 14px;
    font-weight: 700;

    white-space: nowrap;
}


/* =====================================================
   BILL SUMMARY
===================================================== */

.bill-section {
    margin: 5px 30px 0;

    padding: 20px 0;

    border-top: 1px solid #eadfd4;
}


.bill-row {
    display: flex;
    align-items: center;
    justify-content: space-between;

    padding: 7px 0;

    color: #76645a;

    font-size: 13px;
}


.bill-row.discount {
    color: #28733d;
}


.bill-total {
    margin-top: 10px;

    padding-top: 17px;

    border-top: 1px dashed #d9cbbd;

    display: flex;
    align-items: center;
    justify-content: space-between;
}


.bill-total span:first-child {
    color: #3b2418;

    font-size: 17px;
    font-weight: 700;
}


.bill-total span:last-child {
    color: #b48757;

    font-family: "DM Serif Display", serif;

    font-size: 25px;
}


/* =====================================================
   INFORMATION SECTION
===================================================== */

.information-section {
    margin: 0 30px 30px;

    padding: 22px;

    background: #faf7f3;

    border: 1px solid #eee3d8;

    border-radius: 15px;
}


.info-heading {
    display: flex;
    align-items: center;
    gap: 9px;

    margin-bottom: 17px;

    color: #4b2e20;

    font-size: 14px;
    font-weight: 700;
}


.info-heading i {
    color: #b48757;

    font-size: 17px;
}


.info-grid {
    display: grid;

    grid-template-columns: repeat(2, 1fr);

    gap: 18px 25px;
}


.info-box {
    display: flex;
    align-items: flex-start;

    gap: 10px;
}


.info-box-icon {
    width: 32px;
    height: 32px;

    border-radius: 9px;

    background: #fff;

    display: flex;
    align-items: center;
    justify-content: center;

    color: #b48757;

    font-size: 14px;

    flex-shrink: 0;
}


.info-box-content small {
    display: block;

    margin-bottom: 3px;

    color: #97867b;

    font-size: 10px;

    text-transform: uppercase;

    letter-spacing: 0.7px;
}


.info-box-content strong {
    display: block;

    color: #49362b;

    font-size: 12px;
    font-weight: 600;

    line-height: 1.5;
}


/* PAYMENT BADGE */

.payment-badge {
    display: inline-flex;

    align-items: center;

    gap: 5px;

    padding: 5px 9px;

    border-radius: 20px;

    font-size: 10px;
    font-weight: 600;
}


.payment-pending {
    background: #fff0d5;

    color: #946019;
}


.payment-paid {
    background: #e5f3e8;

    color: #28733d;
}


/* =====================================================
   COD MESSAGE
===================================================== */

.cod-message {
    max-width: 820px;

    margin: 20px auto 0;

    padding: 15px 20px;

    background: #fff8e9;

    border: 1px solid #eeddbb;

    border-radius: 12px;

    display: flex;

    align-items: center;

    gap: 12px;

    color: #79592e;

    font-size: 12px;
}


.cod-message i {
    font-size: 18px;

    color: #c18c3c;

    flex-shrink: 0;
}


/* =====================================================
   ACTION BUTTONS
===================================================== */

.success-actions {
    max-width: 820px;

    margin: 27px auto 0;

    display: flex;

    justify-content: center;

    gap: 12px;
}


.success-btn {
    min-width: 175px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 8px;

    padding: 12px 20px;

    border-radius: 9px;

    font-size: 12px;

    font-weight: 600;

    text-decoration: none;

    transition: all 0.25s ease;
}


.btn-orders {
    background: #4b2e20;

    color: #fff;

    border: 1px solid #4b2e20;
}


.btn-orders:hover {
    background: #c69b63;

    border-color: #c69b63;

    color: #fff;

    transform: translateY(-2px);

    box-shadow: 0 8px 18px rgba(198, 155, 99, 0.25);
}


.btn-menu {
    background: #fff;

    color: #4b2e20;

    border: 1px solid #d6c6b8;
}


.btn-menu:hover {
    background: #4b2e20;

    color: #fff;

    border-color: #4b2e20;

    transform: translateY(-2px);
}


/* =====================================================
   MOBILE
===================================================== */

@media (max-width: 700px) {

    .order-success-page {
        padding: 35px 0 55px;
    }


    .success-hero {
        padding: 0 15px;
    }


    .success-icon-wrap {
        width: 75px;
        height: 75px;
    }


    .success-icon-wrap i {
        font-size: 34px;
    }


    .success-hero h1 {
        font-size: 34px;
    }


    .success-card {
        margin: 0 15px;

        border-radius: 17px;
    }


    .success-card-top {
        padding: 20px;

        align-items: flex-start;

        flex-direction: column;
    }


    .order-status-badge {
        align-self: flex-start;
    }


    .order-items-section {
        padding: 20px 18px 8px;
    }


    .bill-section {
        margin-left: 18px;
        margin-right: 18px;
    }


    .information-section {
        margin-left: 18px;
        margin-right: 18px;

        padding: 17px;
    }


    .info-grid {
        grid-template-columns: 1fr;

        gap: 15px;
    }


    .cod-message {
        margin-left: 15px;
        margin-right: 15px;
    }


    .success-actions {
        margin-left: 15px;
        margin-right: 15px;

        flex-direction: column;
    }


    .success-btn {
        width: 100%;
    }

}

</style>


<!-- =====================================================
     SUCCESS PAGE
===================================================== -->

<div class="order-success-page">

    <div class="container">


        <!-- =================================================
             SUCCESS HERO
        ================================================= -->

        <div class="success-hero">

            <div class="success-icon-wrap">

                <i class="bi bi-check-lg"></i>

            </div>


            <div class="success-label">
                360 Degree Cafe
            </div>


            <h1>
                Order Placed
                <span>Successfully!</span>
            </h1>


            <p>
                Thank you for ordering with us.
                Your order has been received and is being prepared.
            </p>


            <div class="order-number">

                <i class="bi bi-receipt"></i>

                Order #<?php echo $order_id; ?>

                <span>•</span>

                <?php
                echo date(
                    'd M Y, h:i A',
                    strtotime($order['order_date'])
                );
                ?>

            </div>

        </div>


        <!-- =================================================
             SUCCESS CARD
        ================================================= -->

        <div class="success-card">


            <!-- CARD HEADER -->

            <div class="success-card-top">

                <div class="success-card-title">

                    <h3>
                        Your Order
                    </h3>

                    <p>
                        Here's everything you ordered.
                    </p>

                </div>


                <div class="order-status-badge">

                    <i class="bi bi-clock-fill"></i>

                    <?php
                    echo ucfirst(
                        str_replace(
                            '-',
                            ' ',
                            $order['order_status']
                        )
                    );
                    ?>

                </div>

            </div>


            <!-- =================================================
                 ORDER ITEMS
            ================================================= -->

            <div class="order-items-section">

                <div class="section-heading">
                    Order Items
                </div>


                <?php while ($item = $items_result->fetch_assoc()): ?>

                    <div class="order-item">


                        <div class="item-left">

                            <div class="item-icon">

                                <i class="bi bi-cup-hot-fill"></i>

                            </div>


                            <div>

                                <span class="item-name">

                                    <?php
                                    echo htmlspecialchars(
                                        $item['item_name']
                                    );
                                    ?>

                                </span>


                                <span class="item-quantity">

                                    Quantity:
                                    <?php
                                    echo $item['quantity'];
                                    ?>

                                </span>

                            </div>

                        </div>


                        <div class="item-price">

                            <?php
                            echo formatPrice(
                                $item['price'] *
                                $item['quantity']
                            );
                            ?>

                        </div>

                    </div>

                <?php endwhile; ?>

            </div>


            <!-- =================================================
                 BILL
            ================================================= -->

            <div class="bill-section">


                <div class="bill-row">

                    <span>
                        Subtotal
                    </span>

                    <span>
                        <?php
                        echo formatPrice(
                            $order['total_amount']
                            + $order['discount_amount']
                            - $order['delivery_charge']
                        );
                        ?>
                    </span>

                </div>


                <?php if ($order['discount_amount'] > 0): ?>

                    <div class="bill-row discount">

                        <span>
                            Discount
                        </span>

                        <span>
                            -
                            <?php
                            echo formatPrice(
                                $order['discount_amount']
                            );
                            ?>
                        </span>

                    </div>

                <?php endif; ?>


                <div class="bill-row">

                    <span>
                        Delivery Charge
                    </span>

                    <span>

                        <?php

                        if ($order['delivery_charge'] > 0) {

                            echo formatPrice(
                                $order['delivery_charge']
                            );

                        } else {

                            echo 'FREE';

                        }

                        ?>

                    </span>

                </div>


                <div class="bill-total">

                    <span>
                        Order Total
                    </span>

                    <span>
                        <?php
                        echo formatPrice(
                            $order['total_amount']
                        );
                        ?>
                    </span>

                </div>

            </div>


            <!-- =================================================
                 ORDER INFORMATION
            ================================================= -->

            <div class="information-section">


                <div class="info-heading">

                    <i class="bi bi-info-circle-fill"></i>

                    Order Information

                </div>


                <div class="info-grid">


                    <!-- ORDER TYPE -->

                    <div class="info-box">

                        <div class="info-box-icon">

                            <i class="bi bi-bag-fill"></i>

                        </div>


                        <div class="info-box-content">

                            <small>
                                Order Type
                            </small>

                            <strong>
                                <?php
                                echo ucfirst(
                                    str_replace(
                                        '-',
                                        ' ',
                                        $order['order_type']
                                    )
                                );
                                ?>
                            </strong>

                        </div>

                    </div>


                    <!-- PAYMENT METHOD -->

                    <div class="info-box">

                        <div class="info-box-icon">

                            <i class="bi bi-wallet2"></i>

                        </div>


                        <div class="info-box-content">

                            <small>
                                Payment Method
                            </small>

                            <strong>
                                Cash on Delivery
                            </strong>

                        </div>

                    </div>


                    <!-- PAYMENT STATUS -->

                    <div class="info-box">

                        <div class="info-box-icon">

                            <i class="bi bi-credit-card-fill"></i>

                        </div>


                        <div class="info-box-content">

                            <small>
                                Payment Status
                            </small>


                            <?php if ($order['payment_status'] == 'paid'): ?>

                                <span class="payment-badge payment-paid">

                                    <i class="bi bi-check-circle-fill"></i>

                                    Paid

                                </span>

                            <?php else: ?>

                                <span class="payment-badge payment-pending">

                                    <i class="bi bi-clock-fill"></i>

                                    Pending

                                </span>

                            <?php endif; ?>

                        </div>

                    </div>


                    <!-- ORDER STATUS -->

                    <div class="info-box">

                        <div class="info-box-icon">

                            <i class="bi bi-truck"></i>

                        </div>


                        <div class="info-box-content">

                            <small>
                                Order Status
                            </small>

                            <strong>

                                <?php
                                echo ucfirst(
                                    str_replace(
                                        '-',
                                        ' ',
                                        $order['order_status']
                                    )
                                );
                                ?>

                            </strong>

                        </div>

                    </div>


                    <!-- DELIVERY ADDRESS -->

                    <?php if (!empty($order['delivery_address'])): ?>

                        <div class="info-box">

                            <div class="info-box-icon">

                                <i class="bi bi-geo-alt-fill"></i>

                            </div>


                            <div class="info-box-content">

                                <small>
                                    Delivery Address
                                </small>

                                <strong>

                                    <?php
                                    echo htmlspecialchars(
                                        $order['delivery_address']
                                    );
                                    ?>

                                </strong>

                            </div>

                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>


        <!-- =================================================
             COD MESSAGE
        ================================================= -->

        <div class="cod-message">

            <i class="bi bi-cash-coin"></i>

            <span>
                Your payment method is
                <strong>Cash on Delivery</strong>.
                Please keep the exact amount ready when your order arrives.
            </span>

        </div>


        <!-- =================================================
             ACTION BUTTONS
        ================================================= -->

        <div class="success-actions">

            <a
                href="my-orders.php"
                class="success-btn btn-orders"
            >

                <i class="bi bi-bag-check-fill"></i>

                View My Orders

            </a>


            <a
                href="menu.php"
                class="success-btn btn-menu"
            >

                <i class="bi bi-cup-hot-fill"></i>

                Continue Shopping

            </a>

        </div>

    </div>

</div>


<?php

include 'includes/footer.php';

?>