<?php
include '../config/db.php';
include '../includes/functions.php';
requireAdminLogin();


/* =========================================================
   DASHBOARD STATISTICS
========================================================= */

$total_orders = 0;
$total_users = 0;
$total_revenue = 0;
$pending_orders = 0;
$today_orders = 0;
$today_revenue = 0;
$total_menu_items = 0;
$total_categories = 0;
$active_reservations = 0;


/* Total Orders */

$result = $conn->query("
    SELECT COUNT(*) AS total
    FROM orders
");

if ($result) {
    $total_orders = (int)$result->fetch_assoc()['total'];
}


/* Total Users */

$result = $conn->query("
    SELECT COUNT(*) AS total
    FROM users
");

if ($result) {
    $total_users = (int)$result->fetch_assoc()['total'];
}


/* Total Revenue */

$result = $conn->query("
    SELECT COALESCE(SUM(total_amount),0) AS total
    FROM orders
");

if ($result) {
    $total_revenue = (float)$result->fetch_assoc()['total'];
}


/* Pending Orders */

$result = $conn->query("
    SELECT COUNT(*) AS total
    FROM orders
    WHERE order_status='pending'
");

if ($result) {
    $pending_orders = (int)$result->fetch_assoc()['total'];
}


/* Today's Orders */

$result = $conn->query("
    SELECT COUNT(*) AS total
    FROM orders
    WHERE DATE(order_date)=CURDATE()
");

if ($result) {
    $today_orders = (int)$result->fetch_assoc()['total'];
}


/* Today's Revenue */

$result = $conn->query("
    SELECT COALESCE(SUM(total_amount),0) AS total
    FROM orders
    WHERE DATE(order_date)=CURDATE()
");

if ($result) {
    $today_revenue = (float)$result->fetch_assoc()['total'];
}


/* Available Menu */

$result = $conn->query("
    SELECT COUNT(*) AS total
    FROM menu_items
    WHERE is_available=1
");

if ($result) {
    $total_menu_items = (int)$result->fetch_assoc()['total'];
}


/* Categories */

$result = $conn->query("
    SELECT COUNT(*) AS total
    FROM categories
    WHERE status='active'
");

if ($result) {
    $total_categories = (int)$result->fetch_assoc()['total'];
}


/* Today's Reservations */

$result = $conn->query("
    SELECT COUNT(*) AS total
    FROM reservations
    WHERE reservation_date=CURDATE()
");

if ($result) {
    $active_reservations = (int)$result->fetch_assoc()['total'];
}


/* =========================================================
   LAST 7 MONTH REVENUE
========================================================= */

$revenue_labels = [];
$revenue_values = [];

for ($i = 6; $i >= 0; $i--) {

    $month = date(
        'Y-m',
        strtotime("-$i months")
    );

    $label = date(
        'M',
        strtotime($month . '-01')
    );

    $start_date = $month . '-01';

    $end_date = date(
        'Y-m-t',
        strtotime($start_date)
    );

    $revenue_labels[] = $label;

    $stmt = $conn->prepare("
        SELECT COALESCE(SUM(total_amount),0) AS revenue
        FROM orders
        WHERE DATE(order_date) BETWEEN ? AND ?
    ");

    $stmt->bind_param(
        "ss",
        $start_date,
        $end_date
    );

    $stmt->execute();

    $row = $stmt->get_result()->fetch_assoc();

    $revenue_values[] = (float)$row['revenue'];

    $stmt->close();
}


/* =========================================================
   LAST 7 MONTH ORDERS
========================================================= */

$order_values = [];

for ($i = 6; $i >= 0; $i--) {

    $month = date(
        'Y-m',
        strtotime("-$i months")
    );

    $start_date = $month . '-01';

    $end_date = date(
        'Y-m-t',
        strtotime($start_date)
    );

    $stmt = $conn->prepare("
        SELECT COUNT(*) AS total
        FROM orders
        WHERE DATE(order_date) BETWEEN ? AND ?
    ");

    $stmt->bind_param(
        "ss",
        $start_date,
        $end_date
    );

    $stmt->execute();

    $row = $stmt->get_result()->fetch_assoc();

    $order_values[] = (int)$row['total'];

    $stmt->close();
}


/* =========================================================
   ORDER STATUS
========================================================= */

$status_list = [
    'pending',
    'confirmed',
    'preparing',
    'out-for-delivery',
    'delivered',
    'cancelled'
];

$status_counts = [];

foreach ($status_list as $status) {

    $stmt = $conn->prepare("
        SELECT COUNT(*) AS total
        FROM orders
        WHERE order_status=?
    ");

    $stmt->bind_param(
        "s",
        $status
    );

    $stmt->execute();

    $row = $stmt->get_result()->fetch_assoc();

    $status_counts[$status] = (int)$row['total'];

    $stmt->close();
}


/* =========================================================
   RECENT ORDERS
========================================================= */

$recent_orders = $conn->query("
    SELECT
        o.order_id,
        o.user_id,
        o.total_amount,
        o.order_status,
        o.payment_status,
        o.order_date,
        u.full_name
    FROM orders o
    LEFT JOIN users u
        ON o.user_id=u.user_id
    ORDER BY o.order_date DESC
    LIMIT 8
");


/* =========================================================
   LATEST MENU ITEMS
========================================================= */

$latest_items = $conn->query("
    SELECT
        item_id,
        item_name,
        price,
        image,
        is_veg
    FROM menu_items
    WHERE is_available=1
    ORDER BY created_at DESC
    LIMIT 5
");


include '../includes/admin-header.php';
?>


<style>

/* =========================================================
   DASHBOARD
========================================================= */

.dashboard-page {
    width: 100%;
    max-width: 1500px;
    margin: 0 auto;
}


/* =========================================================
   TOP WELCOME
========================================================= */

.dashboard-welcome {
    background:
        linear-gradient(
            110deg,
            #291911,
            #4c2d1c 55%,
            #6c442c
        );

    border-radius: 24px;

    padding: 28px 32px;

    min-height: 165px;

    position: relative;

    overflow: hidden;

    color: #fff;

    margin-bottom: 22px;

    box-shadow:
        0 15px 35px rgba(55,35,22,.15);
}

.dashboard-welcome::after {
    content: "☕";

    position: absolute;

    right: 45px;
    bottom: -40px;

    font-size: 155px;

    opacity: .07;

    transform: rotate(-12deg);
}

.welcome-small {
    font-size: 10px;

    text-transform: uppercase;

    letter-spacing: 2px;

    color: #d8b99b;

    margin-bottom: 7px;
}

.dashboard-welcome h1 {
    font-family: "DM Serif Display", serif;

    font-size: 34px;

    margin: 0 0 7px;

    color: #fff;
}

.dashboard-welcome p {
    font-size: 12px;

    color: #d7c7ba;

    margin: 0;

    max-width: 570px;
}

.dashboard-date {
    margin-top: 18px;

    display: inline-flex;

    align-items: center;

    gap: 7px;

    padding: 7px 12px;

    background: rgba(255,255,255,.08);

    border-radius: 20px;

    color: #dbc5b1;

    font-size: 9px;
}


/* =========================================================
   STAT CARDS
========================================================= */

.stat-card {
    background: #fff;

    border: 1px solid #eadfd6;

    border-radius: 18px;

    padding: 17px;

    min-height: 142px;

    position: relative;

    transition: .25s ease;

    box-shadow:
        0 5px 20px rgba(60,40,25,.04);
}

.stat-card:hover {
    transform: translateY(-5px);

    border-color: #c8a37e;

    box-shadow:
        0 15px 30px rgba(60,40,25,.09);
}

.stat-icon {
    width: 40px;
    height: 40px;

    border-radius: 11px;

    background: #f4e8dc;

    color: #70472d;

    display: flex;

    align-items: center;
    justify-content: center;

    font-size: 17px;

    margin-bottom: 11px;
}

.stat-title {
    font-size: 9px;

    color: #948176;

    text-transform: uppercase;

    letter-spacing: .7px;

    font-weight: 600;
}

.stat-value {
    font-size: 23px;

    color: #3c271c;

    font-weight: 700;

    margin-top: 3px;
}

.stat-bottom {
    font-size: 8px;

    color: #aa9687;

    margin-top: 4px;
}


/* =========================================================
   COMMON DASHBOARD CARD
========================================================= */

.dashboard-card {
    background: #fff;

    border: 1px solid #eadfd6;

    border-radius: 20px;

    padding: 21px;

    height: 100%;

    box-shadow:
        0 5px 20px rgba(60,40,25,.04);
}

.card-top {
    display: flex;

    justify-content: space-between;

    align-items: flex-start;

    margin-bottom: 17px;
}

.card-top h3 {
    font-family: "DM Serif Display", serif;

    font-size: 20px;

    color: #3b271c;

    margin: 0 0 3px;
}

.card-top p {
    color: #9b887a;

    font-size: 8px;

    margin: 0;
}


/* =========================================================
   REVENUE CHART
========================================================= */

.chart-area {
    height: 285px;

    position: relative;
}

.chart-filter {
    border: 1px solid #eadfd6;

    background: #faf7f4;

    border-radius: 20px;

    padding: 7px 12px;

    color: #725039;

    font-size: 9px;
}


/* =========================================================
   STATUS
========================================================= */

.status-chart {
    height: 245px;

    position: relative;
}

.status-summary {
    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 8px;

    margin-top: 10px;
}

.status-mini {
    display: flex;

    align-items: center;

    gap: 7px;

    padding: 8px;

    background: #faf7f4;

    border-radius: 9px;
}

.status-dot {
    width: 7px;
    height: 7px;

    border-radius: 50%;

    background: #b48763;
}

.status-mini span {
    font-size: 8px;

    color: #806f63;
}

.status-mini strong {
    margin-left: auto;

    font-size: 9px;

    color: #493126;
}


/* =========================================================
   MENU ITEMS
========================================================= */

.menu-item-row {
    display: flex;

    align-items: center;

    gap: 10px;

    padding: 9px 0;

    border-bottom: 1px solid #f1eae5;
}

.menu-item-row:last-child {
    border-bottom: 0;
}

.menu-item-img {
    width: 43px;
    height: 43px;

    border-radius: 11px;

    object-fit: cover;

    background: #f3e7dc;
}

.menu-item-info {
    flex: 1;

    min-width: 0;
}

.menu-item-name {
    font-size: 10px;

    color: #49352a;

    font-weight: 600;

    white-space: nowrap;

    overflow: hidden;

    text-overflow: ellipsis;
}

.menu-item-type {
    font-size: 8px;

    color: #9b897c;

    margin-top: 3px;
}

.menu-item-price {
    color: #70482d;

    font-size: 10px;

    font-weight: 700;
}


/* =========================================================
   QUICK ACTION
========================================================= */

.quick-actions {
    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 9px;
}

.quick-box {
    text-decoration: none;

    display: flex;

    align-items: center;

    gap: 9px;

    padding: 12px;

    background: #faf7f4;

    border: 1px solid #eee4dc;

    border-radius: 12px;

    transition: .2s ease;
}

.quick-box:hover {
    background: #f1e2d5;

    transform: translateY(-2px);
}

.quick-box i {
    width: 32px;
    height: 32px;

    border-radius: 9px;

    display: flex;

    align-items: center;
    justify-content: center;

    background: #ead8c6;

    color: #70472c;

    font-size: 13px;
}

.quick-box span {
    color: #4d392d;

    font-size: 9px;

    font-weight: 600;
}


/* =========================================================
   RECENT ORDERS
========================================================= */

.orders-card {
    padding: 0;

    overflow: hidden;
}

.orders-card-header {
    padding: 20px 22px;

    border-bottom: 1px solid #eee5df;

    display: flex;

    justify-content: space-between;

    align-items: center;
}

.orders-card-header h3 {
    font-family: "DM Serif Display", serif;

    font-size: 21px;

    color: #3b271c;

    margin: 0;
}

.orders-card-header a {
    color: #765034;

    text-decoration: none;

    font-size: 9px;

    font-weight: 600;
}

.orders-card-header a:hover {
    color: #b27b4c;
}

.orders-table-wrap {
    overflow-x: hidden;
    overflow-y: hidden;
}

.orders-table {
    min-width: 760px;

    margin: 0;
}

.orders-table th {
    background: #faf7f4;

    color: #806f63;

    font-size: 8px;

    text-transform: uppercase;

    letter-spacing: .7px;

    padding: 13px 19px;

    border-bottom: 1px solid #eee5df;
}

.orders-table td {
    padding: 14px 19px;

    font-size: 10px;

    color: #67554a;

    border-bottom: 1px solid #f2ebe6;

    vertical-align: middle;
}

.orders-table tr:last-child td {
    border-bottom: none;
}

.orders-table tbody tr:hover {
    background: #fdfaf8;
}

.order-id {
    color: #71492f;

    font-weight: 700;
}

.customer-name {
    color: #463228;

    font-weight: 600;
}

.order-amount {
    color: #3e2b20;

    font-weight: 700;
}


/* =========================================================
   STATUS BADGES
========================================================= */

.order-status {
    display: inline-flex;

    padding: 5px 9px;

    border-radius: 20px;

    font-size: 7px;

    font-weight: 700;

    text-transform: capitalize;

    background: #f2e7dd;

    color: #70472c;
}

.order-status.pending {
    background: #fff0d2;
    color: #996600;
}

.order-status.confirmed {
    background: #e4f0fa;
    color: #356985;
}

.order-status.preparing {
    background: #eee5f7;
    color: #71489a;
}

.order-status.out-for-delivery {
    background: #e3f1e7;
    color: #2d7147;
}

.order-status.delivered {
    background: #dcf0e1;
    color: #246b3b;
}

.order-status.cancelled {
    background: #f8e2e2;
    color: #a23d3d;
}


/* =========================================================
   BOTTOM INFO
========================================================= */

.info-box {
    background: #4a2d1d;

    border-radius: 17px;

    padding: 18px;

    color: white;

    height: 100%;
}

.info-box h4 {
    font-family: "DM Serif Display", serif;

    font-size: 19px;

    margin-bottom: 6px;
}

.info-box p {
    color: #d6c5b8;

    font-size: 9px;

    line-height: 1.7;

    margin-bottom: 15px;
}

.info-stat {
    display: flex;

    justify-content: space-between;

    padding: 8px 0;

    border-bottom: 1px solid rgba(255,255,255,.08);

    font-size: 9px;
}

.info-stat:last-child {
    border-bottom: none;
}

.info-stat span {
    color: #cbb8aa;
}

.info-stat strong {
    color: #fff;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media(max-width:1199px) {

    .dashboard-welcome h1 {
        font-size: 29px;
    }

    .chart-area {
        height: 260px;
    }
}

@media(max-width:767px) {

    .dashboard-welcome {
        padding: 23px;

        min-height: 155px;
    }

    .dashboard-welcome h1 {
        font-size: 25px;
    }

    .dashboard-card {
        padding: 17px;
    }

    .quick-actions {
        grid-template-columns: 1fr 1fr;
    }

}

@media(max-width:450px) {

    .quick-actions {
        grid-template-columns: 1fr;
    }

    .dashboard-welcome::after {
        display: none;
    }
}


/* =========================================================
   RECENT ORDERS - FONT BIGGER
========================================================= */

.orders-table th {
    font-size: 10px !important;
    font-weight: 700;
}

.orders-table td {
    font-size: 12px !important;
}

.orders-table .order-id {
    font-size: 12px;
}

.orders-table .customer-name {
    font-size: 12px;
}

.orders-table .order-amount {
    font-size: 12px;
}

.orders-table td:last-child {
    font-size: 11px !important;
}


/* =========================================================
   RECENT ORDERS HOVER
========================================================= */

.orders-table tbody tr {
    transition: all 0.25s ease;
}

.orders-table tbody tr:hover {
    background: #fbf5ef;
    transform: scale(1.002);
}

.orders-table tbody tr:hover .order-id {
    color: #a66d3f;
}

.orders-table tbody tr:hover .customer-name {
    color: #70452b;
}


/* =========================================================
   QUICK ACTION HOVER
========================================================= */

.quick-box {
    transition: all 0.25s ease !important;
}

.quick-box:hover {
    background: #f1e1d1 !important;
    border-color: #d3b08f !important;
    transform: translateY(-4px) !important;
    box-shadow: 0 8px 18px rgba(91, 57, 35, 0.10);
}

.quick-box:hover i {
    background: #70452b;
    color: #fff;
    transform: scale(1.08);
}

.quick-box i {
    transition: all 0.25s ease;
}


/* =========================================================
   CAFE PERFORMANCE BOX HOVER
========================================================= */

.dashboard-card .row > div > div[style*="background:#faf7f4"] {
    transition: all 0.25s ease;
    border: 1px solid transparent;
}

.dashboard-card .row > div > div[style*="background:#faf7f4"]:hover {
    background: #f7ede4 !important;
    border-color: #dfc4a9 !important;
    transform: translateY(-4px);
    box-shadow: 0 8px 18px rgba(91, 57, 35, 0.08);
}


/* =========================================================
   CAFE SUMMARY DARK BOX HOVER
========================================================= */

.info-box {
    transition: all 0.3s ease;
}

.info-box:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 28px rgba(55, 35, 22, 0.18);
}


/* =========================================================
   STAT CARD HOVER - THODA MORE PREMIUM
========================================================= */

.stat-card {
    transition: all 0.28s ease !important;
}

.stat-card:hover {
    transform: translateY(-6px) !important;
    box-shadow: 0 14px 28px rgba(60, 40, 25, 0.11) !important;
}

.stat-card:hover .stat-icon {
    background: #70472d;
    color: #fff;
    transform: scale(1.08);
}

.stat-icon {
    transition: all 0.25s ease;
}


/* =========================================================
   ANALYTICS CARDS HOVER
========================================================= */

.dashboard-card {
    transition: all 0.25s ease;
}

.dashboard-card:hover {
    border-color: #ddc5ae;
    box-shadow: 0 10px 25px rgba(60, 40, 25, 0.07);
}


/* =========================================================
   MENU ITEM HOVER
========================================================= */

.menu-item-row {
    transition: all 0.25s ease;
    padding-left: 6px;
    padding-right: 6px;
    border-radius: 10px;
}

.menu-item-row:hover {
    background: #fbf5ef;
    transform: translateX(4px);
}

.menu-item-row:hover .menu-item-img {
    transform: scale(1.06);
}

.menu-item-img {
    transition: all 0.25s ease;
}

.menu-item-row:hover .menu-item-name {
    color: #70452b;
}

.menu-item-price {
    transition: all 0.25s ease;
}

.menu-item-row:hover .menu-item-price {
    color: #a66d3f;
}


/* =========================================================
   TOP CARD HEADING ICON HOVER
========================================================= */

.card-top i {
    transition: all 0.25s ease;
}

.dashboard-card:hover .card-top > i {
    transform: scale(1.15) rotate(5deg);
}


/* =========================================================
   VIEW ALL HOVER
========================================================= */

.orders-card-header a {
    transition: all 0.2s ease;
}

.orders-card-header a:hover {
    color: #a66d3f !important;
    transform: translateX(3px);
}


/* =========================================================
   MOBILE
========================================================= */

@media(max-width:767px) {

    .orders-table th {
        font-size: 9px !important;
    }

    .orders-table td {
        font-size: 11px !important;
    }

}

</style>


<div class="dashboard-page">


    <!-- =====================================================
         WELCOME
    ====================================================== -->

    <div class="dashboard-welcome">

        <div class="welcome-small">
            360 Degree Cafe • Admin Panel
        </div>

        <h1>
            Welcome Back,
            <?php
            echo htmlspecialchars(
                $_SESSION['admin_name'] ?? 'Admin'
            );
            ?> 👋
        </h1>

        <p>
            Here's what's happening with your cafe today.
            Manage orders, menu, customers and reservations
            from your dashboard.
        </p>

        <div class="dashboard-date">

            <i class="bi bi-calendar3"></i>

            <?php echo date('l, d F Y'); ?>

        </div>

    </div>


    <!-- =====================================================
         STATISTICS
    ====================================================== -->

    <div class="row g-3 mb-4">


        <div class="col-xl-3 col-lg-3 col-md-6">

            <a
                href="orders.php"
                style="text-decoration:none;"
            >

                <div class="stat-card">

                    <div class="stat-icon">
                        <i class="bi bi-bag-check-fill"></i>
                    </div>

                    <div class="stat-title">
                        Total Orders
                    </div>

                    <div class="stat-value">
                        <?php echo $total_orders; ?>
                    </div>

                    <div class="stat-bottom">
                        All orders received
                    </div>

                </div>

            </a>

        </div>


        <div class="col-xl-3 col-lg-3 col-md-6">

            <div class="stat-card">

                <div class="stat-icon">
                    <i class="bi bi-currency-rupee"></i>
                </div>

                <div class="stat-title">
                    Total Revenue
                </div>

                <div class="stat-value">
                    <?php
                    echo formatPrice($total_revenue);
                    ?>
                </div>

                <div class="stat-bottom">
                    From all orders
                </div>

            </div>

        </div>


        <div class="col-xl-3 col-lg-3 col-md-6">

            <a
                href="users.php"
                style="text-decoration:none;"
            >

                <div class="stat-card">

                    <div class="stat-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>

                    <div class="stat-title">
                        Customers
                    </div>

                    <div class="stat-value">
                        <?php echo $total_users; ?>
                    </div>

                    <div class="stat-bottom">
                        Registered customers
                    </div>

                </div>

            </a>

        </div>


        <div class="col-xl-3 col-lg-3 col-md-6">

            <a
                href="orders.php?status=pending"
                style="text-decoration:none;"
            >

                <div class="stat-card">

                    <div class="stat-icon">
                        <i class="bi bi-hourglass-split"></i>
                    </div>

                    <div class="stat-title">
                        Pending Orders
                    </div>

                    <div class="stat-value">
                        <?php echo $pending_orders; ?>
                    </div>

                    <div class="stat-bottom">
                        Orders need attention
                    </div>

                </div>

            </a>

        </div>

    </div>


    <!-- =====================================================
         SECONDARY STATS
    ====================================================== -->

    <div class="row g-3 mb-4">


        <div class="col-xl-3 col-lg-3 col-md-6">

            <div class="stat-card">

                <div class="stat-icon">
                    <i class="bi bi-calendar-day"></i>
                </div>

                <div class="stat-title">
                    Today's Orders
                </div>

                <div class="stat-value">
                    <?php echo $today_orders; ?>
                </div>

                <div class="stat-bottom">
                    Orders received today
                </div>

            </div>

        </div>


        <div class="col-xl-3 col-lg-3 col-md-6">

            <div class="stat-card">

                <div class="stat-icon">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>

                <div class="stat-title">
                    Today's Sales
                </div>

                <div class="stat-value">
                    <?php
                    echo formatPrice($today_revenue);
                    ?>
                </div>

                <div class="stat-bottom">
                    Sales received today
                </div>

            </div>

        </div>


        <div class="col-xl-3 col-lg-3 col-md-6">

            <div class="stat-card">

                <div class="stat-icon">
                    <i class="bi bi-cup-straw"></i>
                </div>

                <div class="stat-title">
                    Menu Items
                </div>

                <div class="stat-value">
                    <?php echo $total_menu_items; ?>
                </div>

                <div class="stat-bottom">
                    Currently available
                </div>

            </div>

        </div>


        <div class="col-xl-3 col-lg-3 col-md-6">

            <div class="stat-card">

                <div class="stat-icon">
                    <i class="bi bi-calendar-heart-fill"></i>
                </div>

                <div class="stat-title">
                    Today's Reservations
                </div>

                <div class="stat-value">
                    <?php echo $active_reservations; ?>
                </div>

                <div class="stat-bottom">
                    Table reservations today
                </div>

            </div>

        </div>

    </div>


    <!-- =====================================================
         MAIN ANALYTICS
    ====================================================== -->

    <div class="row g-4 mb-4">


        <!-- REVENUE GRAPH -->

        <div class="col-xl-8">

            <div class="dashboard-card">

                <div class="card-top">

                    <div>

                        <h3>
                            Revenue Analytics
                        </h3>

                        <p>
                            Monthly revenue performance
                        </p>

                    </div>

                    <div class="chart-filter">
                        Last 7 Months
                    </div>

                </div>

                <div class="chart-area">

                    <canvas id="revenueChart"></canvas>

                </div>

            </div>

        </div>


        <!-- ORDER STATUS -->

        <div class="col-xl-4">

            <div class="dashboard-card">

                <div class="card-top">

                    <div>

                        <h3>
                            Order Overview
                        </h3>

                        <p>
                            Current order distribution
                        </p>

                    </div>

                    <i
                        class="bi bi-pie-chart-fill"
                        style="
                        color:#8b5e3c;
                        font-size:18px;
                        "
                    ></i>

                </div>

                <div class="status-chart">

                    <canvas id="statusChart"></canvas>

                </div>

                <div class="status-summary">

                    <div class="status-mini">

                        <span class="status-dot"></span>

                        <span>
                            Pending
                        </span>

                        <strong>
                            <?php
                            echo $status_counts['pending'];
                            ?>
                        </strong>

                    </div>


                    <div class="status-mini">

                        <span class="status-dot"></span>

                        <span>
                            Preparing
                        </span>

                        <strong>
                            <?php
                            echo $status_counts['preparing'];
                            ?>
                        </strong>

                    </div>


                    <div class="status-mini">

                        <span class="status-dot"></span>

                        <span>
                            Delivered
                        </span>

                        <strong>
                            <?php
                            echo $status_counts['delivered'];
                            ?>
                        </strong>

                    </div>


                    <div class="status-mini">

                        <span class="status-dot"></span>

                        <span>
                            Cancelled
                        </span>

                        <strong>
                            <?php
                            echo $status_counts['cancelled'];
                            ?>
                        </strong>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- =====================================================
         ORDER TREND + MENU + QUICK ACTIONS
    ====================================================== -->

    <div class="row g-4 mb-4">


        <!-- ORDER TREND -->

        <div class="col-xl-5">

            <div class="dashboard-card">

                <div class="card-top">

                    <div>

                        <h3>
                            Order Trend
                        </h3>

                        <p>
                            Orders received month by month
                        </p>

                    </div>

                    <i
                        class="bi bi-bar-chart-line-fill"
                        style="color:#8b5e3c;"
                    ></i>

                </div>

                <div style="height:220px;">

                    <canvas id="orderChart"></canvas>

                </div>

            </div>

        </div>


        <!-- LATEST MENU -->

        <div class="col-xl-4 col-lg-6">

            <div class="dashboard-card">

                <div class="card-top">

                    <div>

                        <h3>
                            Popular Menu
                        </h3>

                        <p>
                            Recently added available items
                        </p>

                    </div>

                    <a
                        href="menu-items.php"
                        style="
                        color:#765034;
                        font-size:9px;
                        text-decoration:none;
                        "
                    >
                        View All
                    </a>

                </div>


                <?php if ($latest_items && $latest_items->num_rows > 0): ?>

                    <?php while ($item = $latest_items->fetch_assoc()): ?>

                        <?php

                        if (!empty($item['image'])) {

                            $image =
                                '../uploads/menu-images/' .
                                $item['image'];

                        } else {

                            $image =
                                '../assets/images/no-image.png';

                        }

                        ?>

                        <div class="menu-item-row">

                            <img
                                src="<?php
                                echo htmlspecialchars($image);
                                ?>"
                                class="menu-item-img"
                                onerror="
                                this.src='../assets/images/no-image.png';
                                "
                            >

                            <div class="menu-item-info">

                                <div class="menu-item-name">

                                    <?php
                                    echo htmlspecialchars(
                                        $item['item_name']
                                    );
                                    ?>

                                </div>

                                <div class="menu-item-type">

                                    <?php
                                    echo $item['is_veg']
                                        ? 'Vegetarian'
                                        : 'Non Vegetarian';
                                    ?>

                                </div>

                            </div>

                            <div class="menu-item-price">

                                <?php
                                echo formatPrice(
                                    $item['price']
                                );
                                ?>

                            </div>

                        </div>

                    <?php endwhile; ?>

                <?php else: ?>

                    <div
                        style="
                        text-align:center;
                        padding:35px 5px;
                        color:#9a877a;
                        font-size:10px;
                        "
                    >

                        No menu items found.

                    </div>

                <?php endif; ?>

            </div>

        </div>


        <!-- QUICK ACTIONS -->

        <div class="col-xl-3 col-lg-6">

            <div class="dashboard-card">

                <div class="card-top">

                    <div>

                        <h3>
                            Quick Actions
                        </h3>

                        <p>
                            Frequently used
                        </p>

                    </div>

                    <i
                        class="bi bi-lightning-charge-fill"
                        style="color:#8b5e3c;"
                    ></i>

                </div>


                <div class="quick-actions">


                    <a
                        href="menu-items.php"
                        class="quick-box"
                    >

                        <i class="bi bi-plus-lg"></i>

                        <span>
                            Add Menu
                        </span>

                    </a>


                    <a
                        href="categories.php"
                        class="quick-box"
                    >

                        <i class="bi bi-tags-fill"></i>

                        <span>
                            Categories
                        </span>

                    </a>


                    <a
                        href="orders.php"
                        class="quick-box"
                    >

                        <i class="bi bi-receipt"></i>

                        <span>
                            Orders
                        </span>

                    </a>


                    <a
                        href="users.php"
                        class="quick-box"
                    >

                        <i class="bi bi-people-fill"></i>

                        <span>
                            Customers
                        </span>

                    </a>


                    <a
                        href="reservation.php"
                        class="quick-box"
                    >

                        <i class="bi bi-calendar-check"></i>

                        <span>
                            Tables
                        </span>

                    </a>


                    <a
                        href="reviews.php"
                        class="quick-box"
                    >

                        <i class="bi bi-star-fill"></i>

                        <span>
                            Reviews
                        </span>

                    </a>


                    <a
                        href="staff.php"
                        class="quick-box"
                    >

                        <i class="bi bi-person-badge"></i>

                        <span>
                            Staff
                        </span>

                    </a>


                    <a
                        href="reports.php"
                        class="quick-box"
                    >

                        <i class="bi bi-bar-chart-fill"></i>

                        <span>
                            Reports
                        </span>

                    </a>

                </div>

            </div>

        </div>

    </div>


    <!-- =====================================================
         CAFE SUMMARY
    ====================================================== -->

    <div class="row g-4 mb-4">


        <div class="col-lg-8">

            <div class="dashboard-card">

                <div class="card-top">

                    <div>

                        <h3>
                            Cafe Performance
                        </h3>

                        <p>
                            Quick overview of your cafe operations
                        </p>

                    </div>

                </div>


                <div class="row g-3">


                    <div class="col-md-4">

                        <div
                            style="
                            background:#faf7f4;
                            border-radius:13px;
                            padding:17px;
                            "
                        >

                            <div
                                style="
                                color:#9b887b;
                                font-size:8px;
                                text-transform:uppercase;
                                "
                            >
                                Active Categories
                            </div>

                            <div
                                style="
                                color:#3e2a20;
                                font-size:22px;
                                font-weight:700;
                                margin-top:5px;
                                "
                            >
                                <?php
                                echo $total_categories;
                                ?>
                            </div>

                        </div>

                    </div>


                    <div class="col-md-4">

                        <div
                            style="
                            background:#faf7f4;
                            border-radius:13px;
                            padding:17px;
                            "
                        >

                            <div
                                style="
                                color:#9b887b;
                                font-size:8px;
                                text-transform:uppercase;
                                "
                            >
                                Available Menu
                            </div>

                            <div
                                style="
                                color:#3e2a20;
                                font-size:22px;
                                font-weight:700;
                                margin-top:5px;
                                "
                            >
                                <?php
                                echo $total_menu_items;
                                ?>
                            </div>

                        </div>

                    </div>


                    <div class="col-md-4">

                        <div
                            style="
                            background:#faf7f4;
                            border-radius:13px;
                            padding:17px;
                            "
                        >

                            <div
                                style="
                                color:#9b887b;
                                font-size:8px;
                                text-transform:uppercase;
                                "
                            >
                                Total Customers
                            </div>

                            <div
                                style="
                                color:#3e2a20;
                                font-size:22px;
                                font-weight:700;
                                margin-top:5px;
                                "
                            >
                                <?php
                                echo $total_users;
                                ?>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <div class="col-lg-4">

            <div class="info-box">

                <h4>
                    360 Degree Cafe
                </h4>

                <p>
                    Keep your cafe running smoothly by
                    monitoring orders, sales and customers
                    from the admin panel.
                </p>


                <div class="info-stat">

                    <span>
                        Today's Orders
                    </span>

                    <strong>
                        <?php echo $today_orders; ?>
                    </strong>

                </div>


                <div class="info-stat">

                    <span>
                        Today's Sales
                    </span>

                    <strong>
                        <?php
                        echo formatPrice($today_revenue);
                        ?>
                    </strong>

                </div>


                <div class="info-stat">

                    <span>
                        Pending Orders
                    </span>

                    <strong>
                        <?php echo $pending_orders; ?>
                    </strong>

                </div>

            </div>

        </div>

    </div>


    <!-- =====================================================
         RECENT ORDERS
    ====================================================== -->

    <div class="dashboard-card orders-card mb-4">

        <div class="orders-card-header">

            <h3>
                Recent Orders
            </h3>

            <a href="orders.php">

                View All Orders
                <i class="bi bi-arrow-right"></i>

            </a>

        </div>


        <div class="orders-table-wrap">

            <table class="table orders-table">

                <thead>

                    <tr>

                        <th>
                            Order
                        </th>

                        <th>
                            Customer
                        </th>

                        <th>
                            Amount
                        </th>

                        <th>
                            Payment
                        </th>

                        <th>
                            Status
                        </th>

                        <th>
                            Date
                        </th>

                    </tr>

                </thead>


                <tbody>

                    <?php if ($recent_orders && $recent_orders->num_rows > 0): ?>

                        <?php while ($order = $recent_orders->fetch_assoc()): ?>

                            <?php

                            $status =
                                strtolower(
                                    str_replace(
                                        ' ',
                                        '-',
                                        trim(
                                            $order['order_status']
                                        )
                                    )
                                );

                            ?>

                            <tr>

                                <td>

                                    <span class="order-id">

                                        #
                                        <?php
                                        echo $order['order_id'];
                                        ?>

                                    </span>

                                </td>


                                <td>

                                    <span class="customer-name">

                                        <?php

                                        echo htmlspecialchars(
                                            $order['full_name']
                                            ?: 'Guest'
                                        );

                                        ?>

                                    </span>

                                </td>


                                <td>

                                    <span class="order-amount">

                                        <?php

                                        echo formatPrice(
                                            $order['total_amount']
                                        );

                                        ?>

                                    </span>

                                </td>


                                <td>

                                    <?php

                                    echo ucfirst(
                                        $order['payment_status']
                                    );

                                    ?>

                                </td>


                                <td>

                                    <span
                                        class="
                                        order-status
                                        <?php echo $status; ?>
                                        "
                                    >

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

                                </td>


                                <td>

                                    <?php

                                    echo date(
                                        'd M Y, h:i A',
                                        strtotime(
                                            $order['order_date']
                                        )
                                    );

                                    ?>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>

                            <td
                                colspan="6"
                                style="
                                text-align:center;
                                padding:45px;
                                color:#9b887a;
                                "
                            >

                                <i
                                    class="bi bi-inbox"
                                    style="
                                    display:block;
                                    font-size:28px;
                                    margin-bottom:7px;
                                    "
                                ></i>

                                No orders found.

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>


</div>


<!-- =========================================================
     CHART.JS
========================================================= -->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


<script>


/* =========================================================
   REVENUE CHART
========================================================= */

const revenueLabels =
    <?php echo json_encode($revenue_labels); ?>;

const revenueValues =
    <?php echo json_encode($revenue_values); ?>;


new Chart(
    document.getElementById('revenueChart'),
    {

        type: 'line',

        data: {

            labels: revenueLabels,

            datasets: [

                {
                    label: 'Revenue',

                    data: revenueValues,

                    borderWidth: 3,

                    tension: .42,

                    fill: true,

                    pointRadius: 4,

                    pointHoverRadius: 6
                }

            ]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            interaction: {
                intersect: false,
                mode: 'index'
            },

            plugins: {

                legend: {
                    display: false
                },

                tooltip: {

                    callbacks: {

                        label: function(context) {

                            return ' Revenue: ₹' +
                                Number(
                                    context.raw
                                ).toLocaleString('en-IN');

                        }

                    }

                }

            },

            scales: {

                y: {

                    beginAtZero: true,

                    ticks: {

                        font: {
                            size: 9
                        },

                        callback: function(value) {

                            return '₹' +
                                Number(value)
                                .toLocaleString(
                                    'en-IN'
                                );

                        }

                    },

                    grid: {
                        color: '#eee6df'
                    }

                },

                x: {

                    ticks: {

                        font: {
                            size: 9
                        }

                    },

                    grid: {
                        display: false
                    }

                }

            }

        }

    }
);


/* =========================================================
   ORDER STATUS CHART
========================================================= */

new Chart(
    document.getElementById('statusChart'),
    {

        type: 'doughnut',

        data: {

            labels: [

                'Pending',
                'Confirmed',
                'Preparing',
                'Out for Delivery',
                'Delivered',
                'Cancelled'

            ],

            datasets: [

                {

                    data: [

                        <?php
                        echo $status_counts['pending'];
                        ?>,

                        <?php
                        echo $status_counts['confirmed'];
                        ?>,

                        <?php
                        echo $status_counts['preparing'];
                        ?>,

                        <?php
                        echo $status_counts['out-for-delivery'];
                        ?>,

                        <?php
                        echo $status_counts['delivered'];
                        ?>,

                        <?php
                        echo $status_counts['cancelled'];
                        ?>

                    ],

                    borderWidth: 3,

                    hoverOffset: 7

                }

            ]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            cutout: '68%',

            plugins: {

                legend: {

                    position: 'bottom',

                    labels: {

                        boxWidth: 9,

                        padding: 9,

                        font: {
                            size: 8
                        }

                    }

                }

            }

        }

    }
);


/* =========================================================
   ORDER TREND CHART
========================================================= */

new Chart(
    document.getElementById('orderChart'),
    {

        type: 'bar',

        data: {

            labels:
                <?php
                echo json_encode($revenue_labels);
                ?>,

            datasets: [

                {

                    label: 'Orders',

                    data:
                        <?php
                        echo json_encode($order_values);
                        ?>,

                    borderRadius: 7,

                    borderSkipped: false

                }

            ]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            plugins: {

                legend: {
                    display: false
                }

            },

            scales: {

                y: {

                    beginAtZero: true,

                    ticks: {

                        precision: 0,

                        font: {
                            size: 8
                        }

                    },

                    grid: {
                        color: '#eee6df'
                    }

                },

                x: {

                    grid: {
                        display: false
                    },

                    ticks: {
                        font: {
                            size: 8
                        }
                    }

                }

            }

        }

    }
);

</script>


<?php include '../includes/admin-footer.php'; ?>