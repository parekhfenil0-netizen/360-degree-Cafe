<?php
include '../config/db.php';
include '../includes/functions.php';
requireAdminLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $conn->prepare("
    SELECT o.*, u.full_name, u.email, u.phone
    FROM orders o
    JOIN users u ON o.user_id = u.user_id
    WHERE o.order_id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: orders.php");
    exit;
}

$order = $result->fetch_assoc();

$item_stmt = $conn->prepare("
    SELECT oi.*, m.item_name
    FROM order_items oi
    JOIN menu_items m ON oi.item_id = m.item_id
    WHERE oi.order_id = ?
");
$item_stmt->bind_param("i", $id);
$item_stmt->execute();

$items = $item_stmt->get_result();

include '../includes/admin-header.php';
?>

<style>

/* =========================================================
   ORDER DETAILS PAGE
========================================================= */

.order-detail-page {
    width: 100%;
}


/* =========================================================
   TOP HEADER
========================================================= */

.detail-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
}

.detail-heading {
    display: flex;
    align-items: center;
    gap: 14px;
}

.detail-order-icon {
    width: 54px;
    height: 54px;
    border-radius: 15px;
    background: #4b2e1f;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
    box-shadow: 0 7px 18px rgba(75, 46, 31, .15);
    transition: .25s ease;
}

.detail-order-icon:hover {
    background: #8b5e3c;
    transform: translateY(-3px);
    box-shadow: 0 10px 22px rgba(75, 46, 31, .20);
}

.detail-heading h2 {
    margin: 0;
    color: #4b2e1f;
    font-family: 'DM Serif Display', serif;
    font-size: 29px;
}

.detail-heading p {
    margin: 3px 0 0;
    color: #938075;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
}


/* =========================================================
   STATUS
========================================================= */

.detail-status-area {
    display: flex;
    align-items: center;
    gap: 8px;
}

.detail-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 9px 14px;
    border-radius: 20px;
    font-family: 'Poppins', sans-serif;
    font-size: 9px;
    font-weight: 700;
    text-transform: uppercase;
    transition: .2s ease;
}

.status-pill {
    background: #f8eee5;
    color: #8b5e3c;
    border: 1px solid #ead7c7;
}

.status-pill:hover {
    background: #8b5e3c;
    color: #fff;
    border-color: #8b5e3c;
    transform: translateY(-2px);
}

.payment-pill {
    background: #edf7ef;
    color: #36734d;
    border: 1px solid #d5e9da;
}

.payment-pill:hover {
    background: #36734d;
    color: #fff;
    border-color: #36734d;
    transform: translateY(-2px);
}


/* =========================================================
   MAIN GRID
========================================================= */

.detail-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.65fr) minmax(290px, .9fr);
    gap: 20px;
    align-items: start;
}


/* =========================================================
   CARDS
========================================================= */

.detail-card {
    background: #fff;
    border: 1px solid #eadfd5;
    border-radius: 17px;
    box-shadow: 0 7px 25px rgba(75, 46, 31, .06);
    overflow: hidden;
    margin-bottom: 20px;
    transition:
        transform .25s ease,
        box-shadow .25s ease,
        border-color .25s ease;
}

.detail-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 13px 32px rgba(75, 46, 31, .11);
    border-color: #ddc9b9;
}


/* =========================================================
   CARD HEADER
========================================================= */

.detail-card-head {
    padding: 17px 20px;
    border-bottom: 1px solid #eee5de;
    background: #fff;
    transition: .2s ease;
}

.detail-card:hover .detail-card-head {
    background: #fcf8f5;
}

.detail-card-head h5 {
    margin: 0;
    color: #4b2e1f;
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    font-weight: 700;
}

.detail-card-head h5 i {
    color: #8b5e3c;
}

.detail-card-head p {
    margin: 4px 0 0;
    color: #9b897d;
    font-family: 'Poppins', sans-serif;
    font-size: 9px;
}


/* =========================================================
   ORDER ITEMS
========================================================= */

.items-wrap {
    padding: 5px 20px 0;
}

.detail-item {
    display: grid;
    grid-template-columns: 1fr auto auto auto;
    align-items: center;
    gap: 20px;
    padding: 17px 10px;
    border-bottom: 1px solid #f0e8e2;
    border-radius: 10px;
    transition:
        background .2s ease,
        transform .2s ease,
        padding-left .2s ease,
        padding-right .2s ease;
}

.detail-item:last-child {
    border-bottom: none;
}

.detail-item:hover {
    background: #faf5f0;
    transform: translateX(4px);
    padding-left: 14px;
    padding-right: 14px;
}

.item-info {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}

.item-number {
    width: 33px;
    height: 33px;
    flex: 0 0 33px;
    border-radius: 9px;
    background: #f8eee5;
    color: #8b5e3c;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    font-weight: 700;
    transition: .2s ease;
}

.detail-item:hover .item-number {
    background: #8b5e3c;
    color: #fff;
    transform: rotate(-4deg) scale(1.05);
}

.item-name {
    color: #4b2e1f;
    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    font-weight: 600;
    transition: .2s ease;
}

.detail-item:hover .item-name {
    color: #8b5e3c;
}

.item-label {
    display: block;
    color: #a08f83;
    font-family: 'Poppins', sans-serif;
    font-size: 8px;
    margin-bottom: 2px;
    text-transform: uppercase;
}

.item-value {
    color: #66564c;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    font-weight: 500;
}

.item-subtotal {
    color: #8b5e3c;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    font-weight: 700;
    min-width: 75px;
    text-align: right;
    transition: .2s ease;
}

.detail-item:hover .item-subtotal {
    color: #4b2e1f;
    transform: scale(1.04);
}


/* =========================================================
   TOTAL
========================================================= */

.total-box {
    margin: 0 20px 20px;
    padding: 17px 18px;
    border-radius: 12px;
    background: #faf6f2;
    border: 1px solid #eadfd5;
    transition: .25s ease;
}

.total-box:hover {
    background: #f6ece3;
    border-color: #dcc5b3;
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(75, 46, 31, .07);
}

.total-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.total-label {
    color: #765b4a;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    font-weight: 600;
}

.total-value {
    color: #4b2e1f;
    font-family: 'DM Serif Display', serif;
    font-size: 23px;
    transition: .2s ease;
}

.total-box:hover .total-value {
    color: #8b5e3c;
    transform: scale(1.03);
}


/* =========================================================
   CUSTOMER CARD
========================================================= */

.customer-card-body {
    padding: 19px;
}

.customer-profile {
    display: flex;
    align-items: center;
    gap: 13px;
    padding-bottom: 16px;
    margin-bottom: 5px;
    border-bottom: 1px solid #f0e8e2;
}

.customer-avatar {
    width: 48px;
    height: 48px;
    border-radius: 13px;
    background: #4b2e1f;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'DM Serif Display', serif;
    font-size: 20px;
    transition: .25s ease;
}

.customer-profile:hover .customer-avatar {
    background: #8b5e3c;
    transform: scale(1.06);
    box-shadow: 0 6px 15px rgba(75,46,31,.15);
}

.customer-profile h4 {
    margin: 0;
    color: #4b2e1f;
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    font-weight: 700;
}

.customer-profile span {
    display: block;
    margin-top: 2px;
    color: #9a897e;
    font-family: 'Poppins', sans-serif;
    font-size: 9px;
}

.customer-info {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 10px;
    margin: 3px 0;
    border-radius: 9px;
    transition: .2s ease;
}

.customer-info:hover {
    background: #faf5f0;
    transform: translateX(4px);
}

.customer-info i {
    width: 31px;
    height: 31px;
    border-radius: 8px;
    background: #f8eee5;
    color: #8b5e3c;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    transition: .2s ease;
}

.customer-info:hover i {
    background: #8b5e3c;
    color: #fff;
}

.customer-info-text {
    min-width: 0;
}

.customer-info-text small {
    display: block;
    color: #a08f83;
    font-family: 'Poppins', sans-serif;
    font-size: 8px;
}

.customer-info-text strong {
    display: block;
    color: #55463e;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    font-weight: 600;
    word-break: break-word;
}


/* =========================================================
   ORDER INFO
========================================================= */

.order-info-body {
    padding: 17px 19px;
}

.order-info-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 11px 9px;
    margin: 2px 0;
    border-bottom: 1px solid #f0e8e2;
    border-radius: 8px;
    transition: .2s ease;
}

.order-info-row:first-child {
    padding-top: 11px;
}

.order-info-row:last-child {
    border-bottom: none;
}

.order-info-row:hover {
    background: #faf5f0;
    padding-left: 13px;
    padding-right: 13px;
}

.order-info-label {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #8c7b70;
    font-family: 'Poppins', sans-serif;
    font-size: 9px;
}

.order-info-label i {
    color: #8b5e3c;
    font-size: 11px;
    transition: .2s ease;
}

.order-info-row:hover .order-info-label i {
    transform: scale(1.15);
    color: #4b2e1f;
}

.order-info-value {
    color: #4b2e1f;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    font-weight: 600;
    text-align: right;
}


/* =========================================================
   ADDRESS
========================================================= */

.address-box {
    margin-top: 16px;
    padding: 14px;
    background: #faf6f2;
    border: 1px solid #eadfd5;
    border-radius: 11px;
    transition: .25s ease;
}

.address-box:hover {
    background: #f6ece3;
    border-color: #dcc5b3;
    transform: translateY(-2px);
}

.address-title {
    display: flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 6px;
    color: #8b5e3c;
    font-family: 'Poppins', sans-serif;
    font-size: 9px;
    font-weight: 700;
    text-transform: uppercase;
}

.address-title i {
    transition: .2s ease;
}

.address-box:hover .address-title i {
    transform: scale(1.15);
}

.address-text {
    color: #66564c;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    line-height: 1.6;
}


/* =========================================================
   BACK BUTTON
========================================================= */

.back-orders {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    width: fit-content;
    margin: 2px auto 0;
    padding: 10px 18px;
    border-radius: 9px;
    background: #f8eee5;
    border: 1px solid #e5d2c1;
    color: #8b5e3c;
    text-decoration: none;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    font-weight: 600;
    transition: .25s ease;
}

.back-orders i {
    transition: .2s ease;
}

.back-orders:hover {
    background: #8b5e3c;
    border-color: #8b5e3c;
    color: #fff;
    transform: translateY(-3px);
    box-shadow: 0 7px 18px rgba(75,46,31,.15);
}

.back-orders:hover i {
    transform: translateX(-4px);
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 900px) {

    .detail-grid {
        grid-template-columns: 1fr;
    }

}

@media (max-width: 700px) {

    .detail-top {
        align-items: flex-start;
        flex-direction: column;
    }

    .detail-status-area {
        width: 100%;
    }

    .detail-pill {
        flex: 1;
        justify-content: center;
    }

    .detail-item {
        grid-template-columns: 1fr auto;
        gap: 10px;
    }

    .item-qty,
    .item-price {
        display: none;
    }

    .item-subtotal {
        grid-column: 2;
        grid-row: 1;
    }

}

@media (max-width: 480px) {

    .detail-heading h2 {
        font-size: 24px;
    }

    .detail-order-icon {
        width: 47px;
        height: 47px;
    }

    .detail-card-head {
        padding: 15px;
    }

    .items-wrap {
        padding-left: 15px;
        padding-right: 15px;
    }

    .total-box {
        margin-left: 15px;
        margin-right: 15px;
    }

}

</style>


<div class="order-detail-page">


    <!-- =====================================================
         HEADER
    ====================================================== -->

    <div class="detail-top">

        <div class="detail-heading">

            <div class="detail-order-icon">
                <i class="bi bi-receipt-cutoff"></i>
            </div>

            <div>

                <h2>
                    Order #<?php echo $order['order_id']; ?>
                </h2>

                <p>
                    Complete order details and customer information
                </p>

            </div>

        </div>


        <div class="detail-status-area">

            <span class="detail-pill status-pill">

                <i class="bi bi-arrow-repeat"></i>

                <?php
                echo ucfirst(
                    str_replace(
                        '-',
                        ' ',
                        $order['order_status']
                    )
                );
                ?>

            </span>


            <span class="detail-pill payment-pill">

                <i class="bi bi-wallet2"></i>

                <?php
                echo ucfirst(
                    $order['payment_status']
                );
                ?>

            </span>

        </div>

    </div>


    <!-- =====================================================
         MAIN GRID
    ====================================================== -->

    <div class="detail-grid">


        <!-- =================================================
             LEFT
        ================================================== -->

        <div>


            <!-- ORDERED ITEMS -->

            <div class="detail-card">

                <div class="detail-card-head">

                    <h5>
                        <i class="bi bi-bag-check-fill me-1"></i>
                        Ordered Items
                    </h5>

                    <p>
                        Food items included in this order
                    </p>

                </div>


                <div class="items-wrap">

                    <?php
                    $item_no = 1;
                    $item_count = 0;
                    ?>

                    <?php while ($item = $items->fetch_assoc()): ?>

                        <?php $item_count++; ?>

                        <div class="detail-item">


                            <div class="item-info">

                                <div class="item-number">
                                    <?php echo $item_no++; ?>
                                </div>

                                <div>

                                    <div class="item-name">

                                        <?php
                                        echo htmlspecialchars(
                                            $item['item_name']
                                        );
                                        ?>

                                    </div>

                                </div>

                            </div>


                            <div class="item-qty">

                                <span class="item-label">
                                    Quantity
                                </span>

                                <span class="item-value">
                                    × <?php echo $item['quantity']; ?>
                                </span>

                            </div>


                            <div class="item-price">

                                <span class="item-label">
                                    Price
                                </span>

                                <span class="item-value">

                                    <?php
                                    echo formatPrice(
                                        $item['price']
                                    );
                                    ?>

                                </span>

                            </div>


                            <div class="item-subtotal">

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


                <!-- TOTAL -->

                <div class="total-box">

                    <div class="total-row">

                        <span class="total-label">
                            Total Amount
                        </span>

                        <span class="total-value">

                            <?php
                            echo formatPrice(
                                $order['total_amount']
                            );
                            ?>

                        </span>

                    </div>

                </div>

            </div>


            <!-- ORDER INFORMATION -->

            <div class="detail-card">

                <div class="detail-card-head">

                    <h5>
                        <i class="bi bi-info-circle-fill me-1"></i>
                        Order Information
                    </h5>

                    <p>
                        Order type, payment and timing
                    </p>

                </div>


                <div class="order-info-body">


                    <div class="order-info-row">

                        <span class="order-info-label">

                            <i class="bi bi-bag-fill"></i>

                            Order Type

                        </span>

                        <span class="order-info-value">

                            <?php
                            echo ucfirst(
                                $order['order_type']
                            );
                            ?>

                        </span>

                    </div>


                    <div class="order-info-row">

                        <span class="order-info-label">

                            <i class="bi bi-wallet2"></i>

                            Payment Method

                        </span>

                        <span class="order-info-value">

                            <?php
                            echo strtoupper(
                                $order['payment_method']
                            );
                            ?>

                        </span>

                    </div>


                    <div class="order-info-row">

                        <span class="order-info-label">

                            <i class="bi bi-credit-card-fill"></i>

                            Payment Status

                        </span>

                        <span class="order-info-value">

                            <?php
                            echo ucfirst(
                                $order['payment_status']
                            );
                            ?>

                        </span>

                    </div>


                    <div class="order-info-row">

                        <span class="order-info-label">

                            <i class="bi bi-calendar3"></i>

                            Order Date

                        </span>

                        <span class="order-info-value">

                            <?php
                            echo date(
                                'd M Y, h:i A',
                                strtotime(
                                    $order['order_date']
                                )
                            );
                            ?>

                        </span>

                    </div>


                    <?php if (!empty($order['delivery_address'])): ?>

                        <div class="address-box">

                            <div class="address-title">

                                <i class="bi bi-geo-alt-fill"></i>

                                Delivery Address

                            </div>

                            <div class="address-text">

                                <?php
                                echo htmlspecialchars(
                                    $order['delivery_address']
                                );
                                ?>

                            </div>

                        </div>

                    <?php endif; ?>


                </div>

            </div>

        </div>


        <!-- =================================================
             RIGHT
        ================================================== -->

        <div>


            <!-- CUSTOMER -->

            <div class="detail-card">

                <div class="detail-card-head">

                    <h5>

                        <i class="bi bi-person-fill me-1"></i>

                        Customer

                    </h5>

                    <p>
                        Customer contact information
                    </p>

                </div>


                <div class="customer-card-body">


                    <div class="customer-profile">

                        <div class="customer-avatar">

                            <?php
                            echo strtoupper(
                                substr(
                                    $order['full_name'],
                                    0,
                                    1
                                )
                            );
                            ?>

                        </div>


                        <div>

                            <h4>

                                <?php
                                echo htmlspecialchars(
                                    $order['full_name']
                                );
                                ?>

                            </h4>

                            <span>
                                Customer
                            </span>

                        </div>

                    </div>


                    <div class="customer-info">

                        <i class="bi bi-envelope-fill"></i>

                        <div class="customer-info-text">

                            <small>
                                Email
                            </small>

                            <strong>

                                <?php
                                echo htmlspecialchars(
                                    $order['email']
                                );
                                ?>

                            </strong>

                        </div>

                    </div>


                    <div class="customer-info">

                        <i class="bi bi-telephone-fill"></i>

                        <div class="customer-info-text">

                            <small>
                                Phone
                            </small>

                            <strong>

                                <?php
                                echo htmlspecialchars(
                                    $order['phone']
                                );
                                ?>

                            </strong>

                        </div>

                    </div>


                </div>

            </div>


            <!-- ORDER SUMMARY -->

            <div class="detail-card">

                <div class="detail-card-head">

                    <h5>

                        <i class="bi bi-clipboard-check-fill me-1"></i>

                        Order Summary

                    </h5>

                    <p>
                        Quick overview
                    </p>

                </div>


                <div class="order-info-body">


                    <div class="order-info-row">

                        <span class="order-info-label">

                            <i class="bi bi-hash"></i>

                            Order ID

                        </span>

                        <span class="order-info-value">

                            #<?php
                            echo $order['order_id'];
                            ?>

                        </span>

                    </div>


                    <div class="order-info-row">

                        <span class="order-info-label">

                            <i class="bi bi-box-seam"></i>

                            Items

                        </span>

                        <span class="order-info-value">

                            <?php
                            echo $item_count;
                            ?>

                        </span>

                    </div>


                    <div class="order-info-row">

                        <span class="order-info-label">

                            <i class="bi bi-currency-rupee"></i>

                            Total

                        </span>

                        <span class="order-info-value">

                            <?php
                            echo formatPrice(
                                $order['total_amount']
                            );
                            ?>

                        </span>

                    </div>


                    <div class="order-info-row">

                        <span class="order-info-label">

                            <i class="bi bi-check-circle-fill"></i>

                            Status

                        </span>

                        <span class="order-info-value">

                            <?php
                            echo ucfirst(
                                str_replace(
                                    '-',
                                    ' ',
                                    $order['order_status']
                                )
                            );
                            ?>

                        </span>

                    </div>


                </div>

            </div>


        </div>

    </div>


    <!-- =====================================================
         BACK
    ====================================================== -->

    <a href="orders.php" class="back-orders">

        <i class="bi bi-arrow-left"></i>

        Back to Orders

    </a>


</div>


<?php include '../includes/admin-footer.php'; ?>