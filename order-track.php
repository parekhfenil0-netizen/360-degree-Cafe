<?php
include 'config/db.php';
include 'includes/functions.php';

requireUserLogin();
$user_id = $_SESSION['user_id'];

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

// ---------- AGAR ORDER_ID NAHI DIYA GAYA, TO KHUD LATEST ACTIVE ORDER DHOONDO ----------
if ($order_id == 0) {
    $auto_sql = "SELECT order_id FROM orders 
                 WHERE user_id = ? AND order_status NOT IN ('delivered','cancelled')
                 ORDER BY order_date DESC LIMIT 1";

    $stmt = $conn->prepare($auto_sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $auto_result = $stmt->get_result();

    if ($auto_result->num_rows > 0) {
        $order_id = $auto_result->fetch_assoc()['order_id'];
    }
}

// ---------- ORDER FETCH KARO ----------
$order = null;

if ($order_id > 0) {

    $sql = "SELECT * FROM orders WHERE order_id = ? AND user_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $order_id, $user_id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $order = $result->fetch_assoc();
    }
}

// ---------- AGAR KOI ACTIVE ORDER HI NAHI HAI ----------
if ($order === null) {

    include 'includes/header.php';
    ?>

    <style>
        .no-track-page {
            min-height: 70vh;
            background: #f8f4ee;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 50px 15px;
        }

        .no-track-card {
            background: #fff;
            max-width: 500px;
            width: 100%;
            text-align: center;
            padding: 45px 30px;
            border-radius: 18px;
            border: 1px solid #eadfd4;
            box-shadow: 0 15px 40px rgba(70,42,26,.08);
        }

        .no-track-icon {
            width: 75px;
            height: 75px;
            margin: 0 auto 20px;
            border-radius: 50%;
            background: #f3e8dc;
            color: #7b543c;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
        }

        .no-track-card h2 {
            font-family: "DM Serif Display", serif;
            color: #3b2418;
            margin-bottom: 8px;
        }

        .no-track-card p {
            color: #806f64;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .track-action {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 10px 17px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            margin: 4px;
            transition: .25s ease;
        }

        .track-action-dark {
            background: #4b2e20;
            color: #fff;
        }

        .track-action-dark:hover {
            background: #c69b63;
            color: #fff;
        }

        .track-action-outline {
            border: 1px solid #4b2e20;
            color: #4b2e20;
            background: #fff;
        }

        .track-action-outline:hover {
            background: #4b2e20;
            color: #fff;
        }
    </style>

    <div class="no-track-page">

        <div class="no-track-card">

            <div class="no-track-icon">
                <i class="bi bi-bag-x-fill"></i>
            </div>

            <h2>No Active Order</h2>

            <p>
                You don't have any ongoing orders right now.
            </p>

            <a href="my-orders.php" class="track-action track-action-outline">
                <i class="bi bi-clock-history"></i>
                View Order History
            </a>

            <a href="menu.php" class="track-action track-action-dark">
                <i class="bi bi-cup-hot-fill"></i>
                Browse Menu
            </a>

        </div>

    </div>

    <?php
    include 'includes/footer.php';
    exit;
}


// ---------- ORDER ITEMS FETCH KARO ----------
$item_sql = "SELECT oi.*, m.item_name FROM order_items oi
             JOIN menu_items m ON oi.item_id = m.item_id
             WHERE oi.order_id = ?";

$stmt = $conn->prepare($item_sql);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$items_result = $stmt->get_result();


// ---------- TRACK STEPS ----------
$steps = [
    'pending',
    'confirmed',
    'preparing',
    'out-for-delivery',
    'delivered'
];

$current_step_index = array_search($order['order_status'], $steps);

include 'includes/header.php';
?>


<style>

/* =================================
   ORDER TRACK PAGE
================================= */

.order-track-page {
    background: #f8f4ee;
    min-height: 78vh;
    padding: 42px 0 70px;
}

/* Heading */

.track-heading {
    text-align: center;
    margin-bottom: 35px;
}

.track-heading h1 {
    margin: 0;
    font-family: "DM Serif Display", serif;
    color: #3b2418;
    font-size: 36px;
}

.track-heading p {
    margin-top: 8px;
    color: #806f64;
    font-size: 14px;
}


/* =================================
   TRACKING CARD
================================= */

.tracking-card {
    background: #fff;
    max-width: 850px;
    margin: 0 auto 28px;
    padding: 30px 35px;
    border-radius: 18px;
    border: 1px solid #eadfd4;
    box-shadow: 0 14px 40px rgba(70,42,26,.08);
}


/* Cancelled */

.cancelled-box {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px 18px;
    border-radius: 10px;
    background: #fbe6e6;
    color: #a73535;
    font-size: 14px;
    font-weight: 600;
}

.cancelled-box i {
    font-size: 20px;
}


/* =================================
   PROGRESS TRACKER
================================= */

.tracking-title {
    text-align: center;
    font-family: "DM Serif Display", serif;
    font-size: 22px;
    color: #4b2e20;
    margin-bottom: 30px;
}

.progress-wrapper {
    position: relative;
    display: flex;
    justify-content: space-between;
    margin: 0 10px;
}

.progress-line {
    position: absolute;
    top: 19px;
    left: 7%;
    right: 7%;
    height: 3px;
    background: #e7ddd4;
    z-index: 1;
}

.progress-line-active {
    position: absolute;
    top: 19px;
    left: 7%;
    height: 3px;
    background: #4b2e20;
    z-index: 2;
    transition: .3s ease;
}

.progress-step {
    position: relative;
    z-index: 3;
    width: 20%;
    text-align: center;
}

.step-circle {
    width: 40px;
    height: 40px;
    margin: 0 auto 10px;
    border-radius: 50%;
    background: #f5f0eb;
    border: 2px solid #dfd3c8;
    color: #8d7a6e;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    font-weight: 700;
}

.step-circle.active {
    background: #4b2e20;
    border-color: #4b2e20;
    color: #fff;
}

.step-label {
    font-size: 11px;
    color: #806f64;
    line-height: 1.3;
    text-transform: capitalize;
}

.progress-step.active .step-label {
    color: #4b2e20;
    font-weight: 700;
}


/* =================================
   ORDER ITEMS
================================= */

.order-details-card {
    background: #fff;
    max-width: 850px;
    margin: 0 auto;
    border-radius: 18px;
    border: 1px solid #eadfd4;
    overflow: hidden;
    box-shadow: 0 14px 40px rgba(70,42,26,.08);
}

.order-card-header {
    background: #4b2e20;
    padding: 18px 25px;
    color: #fff;
}

.order-card-header h3 {
    margin: 0;
    font-size: 17px;
    font-weight: 600;
}

.order-card-header p {
    margin: 4px 0 0;
    color: #ddcfc4;
    font-size: 12px;
}

.order-items {
    padding: 12px 25px;
}

.order-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    padding: 14px 0;
    border-bottom: 1px solid #eee5dc;
}

.order-item:last-child {
    border-bottom: none;
}

.item-name {
    color: #49362b;
    font-size: 14px;
    font-weight: 500;
}

.item-qty {
    color: #8a7568;
    font-size: 13px;
    margin-left: 5px;
}

.item-price {
    color: #3b2418;
    font-size: 14px;
    font-weight: 700;
    white-space: nowrap;
}

.total-row {
    border-top: 1px solid #ddd1c5;
    padding: 18px 25px;
    display: flex;
    justify-content: space-between;
    color: #3b2418;
    font-size: 18px;
    font-weight: 700;
}


/* =================================
   BUTTONS
================================= */

.track-buttons {
    max-width: 850px;
    margin: 25px auto 0;
    display: flex;
    justify-content: center;
    gap: 12px;
}

.track-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 10px 18px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: .25s ease;
}

.track-btn-dark {
    background: #4b2e20;
    color: #fff;
}

.track-btn-dark:hover {
    background: #c69b63;
    color: #fff;
    transform: translateY(-2px);
}

.track-btn-outline {
    background: #fff;
    color: #4b2e20;
    border: 1px solid #4b2e20;
}

.track-btn-outline:hover {
    background: #4b2e20;
    color: #fff;
    transform: translateY(-2px);
}


/* =================================
   MOBILE
================================= */

@media (max-width: 650px) {

    .order-track-page {
        padding: 30px 0 50px;
    }

    .track-heading h1 {
        font-size: 30px;
    }

    .tracking-card {
        padding: 22px 15px;
        border-radius: 14px;
    }

    .tracking-title {
        font-size: 20px;
    }

    .progress-wrapper {
        margin: 0;
    }

    .progress-line,
    .progress-line-active {
        top: 17px;
    }

    .step-circle {
        width: 34px;
        height: 34px;
        font-size: 12px;
    }

    .step-label {
        font-size: 9px;
    }

    .order-details-card {
        border-radius: 14px;
    }

    .order-card-header {
        padding: 17px 18px;
    }

    .order-items {
        padding: 10px 18px;
    }

    .total-row {
        padding: 16px 18px;
        font-size: 16px;
    }

    .track-buttons {
        padding: 0 15px;
        flex-direction: column;
    }

    .track-btn {
        width: 100%;
    }
}

</style>


<div class="order-track-page">

    <div class="container">

        <!-- PAGE HEADING -->

        <div class="track-heading">

            <h1>
                Track Order #<?php echo $order_id; ?>
            </h1>

            <p>
                Follow your order from kitchen to your table.
            </p>

        </div>


        <?php if ($order['order_status'] == 'cancelled'): ?>

            <!-- CANCELLED ORDER -->

            <div class="tracking-card">

                <div class="cancelled-box">

                    <i class="bi bi-x-circle-fill"></i>

                    <span>
                        This order has been cancelled.
                    </span>

                </div>

            </div>

        <?php else: ?>

            <!-- TRACKING -->

            <div class="tracking-card">

                <div class="tracking-title">
                    Order Status
                </div>


                <div class="progress-wrapper">

                    <div class="progress-line"></div>

                    <?php
                    $active_width = 0;

                    if ($current_step_index !== false) {
                        $active_width = ($current_step_index / (count($steps) - 1)) * 86;
                    }
                    ?>

                    <div
                        class="progress-line-active"
                        style="width: <?php echo $active_width; ?>%;"
                    ></div>


                    <?php foreach ($steps as $index => $step): ?>

                        <div class="progress-step
                            <?php echo ($index <= $current_step_index) ? 'active' : ''; ?>"
                        >

                            <div class="step-circle
                                <?php echo ($index <= $current_step_index) ? 'active' : ''; ?>"
                            >

                                <?php if ($index <= $current_step_index): ?>

                                    <i class="bi bi-check-lg"></i>

                                <?php else: ?>

                                    <?php echo $index + 1; ?>

                                <?php endif; ?>

                            </div>

                            <div class="step-label">
                                <?php echo ucfirst(str_replace('-', ' ', $step)); ?>
                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>

        <?php endif; ?>


        <!-- ORDER ITEMS -->

        <div class="order-details-card">

            <div class="order-card-header">

                <h3>
                    <i class="bi bi-bag-check-fill"></i>
                    Order Items
                </h3>

                <p>
                    Items included in your order
                </p>

            </div>


            <div class="order-items">

                <?php while ($item = $items_result->fetch_assoc()): ?>

                    <div class="order-item">

                        <div>

                            <span class="item-name">
                                <?php echo htmlspecialchars($item['item_name']); ?>
                            </span>

                            <span class="item-qty">
                                × <?php echo $item['quantity']; ?>
                            </span>

                        </div>

                        <span class="item-price">
                            <?php echo formatPrice($item['price'] * $item['quantity']); ?>
                        </span>

                    </div>

                <?php endwhile; ?>

            </div>


            <!-- TOTAL -->

            <div class="total-row">

                <span>Total</span>

                <span>
                    <?php echo formatPrice($order['total_amount']); ?>
                </span>

            </div>

        </div>


        <!-- BUTTONS -->

        <div class="track-buttons">

            <?php if (isset($_GET['order_id'])): ?>

                <a href="my-orders.php" class="track-btn track-btn-outline">
                    <i class="bi bi-arrow-left"></i>
                    Back to My Orders
                </a>

            <?php endif; ?>

            <a href="menu.php" class="track-btn track-btn-dark">
                <i class="bi bi-cup-hot-fill"></i>
                Browse Menu
            </a>

        </div>

    </div>

</div>


<?php include 'includes/footer.php'; ?>