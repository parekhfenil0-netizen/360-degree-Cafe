<?php

include '../config/db.php';
include '../includes/functions.php';


// ---------- STAFF LOGIN CHECK ----------

if (!isset($_SESSION['staff_id'])) {

    header("Location: /360degree/staff/staff-login.php");
    exit;
}

$staff_id = $_SESSION['staff_id'];


// ---------- UNASSIGNED DELIVERY ORDERS ----------

$unassigned_sql = "SELECT o.*, u.full_name, u.phone
                   FROM orders o
                   JOIN users u ON o.user_id = u.user_id
                   WHERE o.order_type = 'delivery'
                   AND o.order_status IN ('confirmed','preparing')
                   AND o.assigned_staff_id IS NULL
                   ORDER BY o.order_date ASC";

$unassigned = $conn->query($unassigned_sql);


// ---------- MY ASSIGNED ORDERS ----------

$my_sql = "SELECT o.*, u.full_name, u.phone
           FROM orders o
           JOIN users u ON o.user_id = u.user_id
           WHERE o.assigned_staff_id = ?
           AND o.order_status != 'delivered'
           AND o.order_status != 'cancelled'
           ORDER BY o.order_date ASC";

$stmt = $conn->prepare($my_sql);
$stmt->bind_param("i", $staff_id);
$stmt->execute();
$my_orders = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Staff Orders - 360 Degree Cafe</title>


    <!-- Bootstrap -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- Bootstrap Icons -->

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >


    <!-- Google Fonts -->

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >


    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f8f3ef;
            color: #432b1e;
            font-family: "Poppins", sans-serif;
        }

        /* ================= NAVBAR ================= */

        .staff-navbar {
            background: #3b261c;
            min-height: 72px;
            box-shadow: 0 5px 20px rgba(45, 29, 21, .15);
        }

        .staff-navbar-inner {
            width: 100%;
            max-width: 1400px;
            margin: auto;
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .staff-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: #fff;
            text-decoration: none;
        }

        .staff-brand-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: #b47a45;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 19px;
        }

        .staff-brand-text {
            line-height: 1.1;
        }

        .staff-brand-title {
            font-family: "DM Serif Display", serif;
            font-size: 22px;
        }

        .staff-brand-subtitle {
            font-size: 9px;
            color: #d8c4b4;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .staff-user {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .staff-user-info {
            text-align: right;
        }

        .staff-user-name {
            color: #fff;
            font-size: 13px;
            font-weight: 600;
        }

        .staff-user-role {
            color: #cdb8a8;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .7px;
        }

        .staff-avatar {
            width: 39px;
            height: 39px;
            border-radius: 50%;
            background: #f1dfcf;
            color: #71462d;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .logout-btn {
            height: 38px;
            padding: 0 14px;
            border: 1px solid rgba(255,255,255,.35);
            border-radius: 9px;
            color: #fff;
            background: transparent;
            font-size: 11px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            transition: .25s ease;
        }

        .logout-btn:hover {
            background: #fff;
            color: #3b261c;
        }


        /* ================= MAIN ================= */

        .staff-container {
            width: 100%;
            max-width: 1400px;
            margin: auto;
            padding: 35px 28px 50px;
        }


        /* ================= HEADING ================= */

        .page-heading {
            margin-bottom: 28px;
        }

        .page-heading h1 {
            font-family: "DM Serif Display", serif;
            font-size: 34px;
            color: #3b2418;
            margin: 0 0 6px;
        }

        .page-heading p {
            margin: 0;
            color: #8b7668;
            font-size: 13px;
        }


        /* ================= SECTION ================= */

        .orders-section {
            margin-bottom: 42px;
        }

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 17px;
        }

        .section-heading-left {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .section-icon {
            width: 39px;
            height: 39px;
            border-radius: 11px;
            background: #f0dfd1;
            color: #8a5935;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .section-heading h3 {
            margin: 0;
            font-size: 18px;
            font-weight: 700;
            color: #432b1e;
        }

        .section-heading small {
            display: block;
            margin-top: 2px;
            color: #998477;
            font-size: 10px;
        }

        .section-count {
            min-width: 34px;
            height: 30px;
            padding: 0 10px;
            border-radius: 9px;
            background: #ead8c9;
            color: #70472f;
            font-size: 12px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
        }


        /* ================= ORDER CARD ================= */

        .order-card {
            height: 100%;
            background: #fff;
            border: 1px solid #eadfd6;
            border-radius: 17px;
            padding: 21px;
            box-shadow: 0 7px 22px rgba(71,45,31,.05);
            transition: .25s ease;
        }

        .order-card:hover {
            transform: translateY(-4px);
            border-color: #d8c0ae;
            box-shadow: 0 13px 30px rgba(71,45,31,.10);
        }

        .order-card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee4dc;
            margin-bottom: 16px;
        }

        .order-number {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #3d281d;
            font-size: 14px;
            font-weight: 700;
        }

        .order-number-icon {
            width: 33px;
            height: 33px;
            border-radius: 9px;
            background: #f5e8dc;
            color: #8a5935;
            display: flex;
            align-items: center;
            justify-content: center;
        }


        /* ================= STATUS ================= */

        .status-badge {
            padding: 6px 10px;
            border-radius: 8px;
            font-size: 10px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .status-confirmed {
            background: #e8f0ff;
            color: #456aa1;
        }

        .status-preparing {
            background: #fff1d9;
            color: #9a6727;
        }

        .status-out {
            background: #f0e8ff;
            color: #7654a4;
        }


        /* ================= DETAILS ================= */

        .order-details {
            margin-bottom: 17px;
        }

        .detail-row {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 11px;
            color: #6d594d;
            font-size: 12px;
        }

        .detail-row:last-child {
            margin-bottom: 0;
        }

        .detail-icon {
            width: 27px;
            height: 27px;
            flex: 0 0 27px;
            border-radius: 7px;
            background: #faf3ee;
            color: #9a6741;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }

        .detail-content {
            line-height: 1.55;
            word-break: break-word;
        }

        .detail-label {
            display: block;
            color: #a08c80;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: .6px;
            margin-bottom: 1px;
        }

        .detail-value {
            color: #4e372b;
            font-weight: 600;
        }

        .amount-value {
            color: #8b5b38;
            font-weight: 700;
        }


        /* ================= FORM ================= */

        .status-form {
            display: flex;
            gap: 8px;
            padding-top: 15px;
            border-top: 1px solid #eee4dc;
        }

        .status-form .form-select {
            height: 40px;
            border: 1px solid #ded0c5;
            border-radius: 9px;
            background-color: #fffdfb;
            color: #4b3428;
            font-size: 11px;
            font-weight: 600;
        }

        .status-form .form-select:focus {
            border-color: #b88a5a;
            box-shadow: 0 0 0 3px rgba(184,138,90,.12);
        }

        .update-btn {
            height: 40px;
            padding: 0 15px;
            border: 0;
            border-radius: 9px;
            background: #3d281d;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            transition: .25s ease;
            white-space: nowrap;
        }

        .update-btn:hover {
            background: #b47a45;
            transform: translateY(-2px);
        }


        /* ================= PICKUP ================= */

        .pickup-card {
            border-left: 4px solid #b47a45;
        }

        .pickup-btn {
            width: 100%;
            height: 41px;
            border: 0;
            border-radius: 9px;
            background: #3f6b4c;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            transition: .25s ease;
        }

        .pickup-btn:hover {
            background: #31553c;
            transform: translateY(-2px);
            box-shadow: 0 7px 16px rgba(49,85,60,.18);
        }


        /* ================= EMPTY ================= */

        .empty-box {
            background: #fff;
            border: 1px solid #eadfd6;
            border-radius: 16px;
            padding: 35px 20px;
            text-align: center;
            color: #9a8679;
        }

        .empty-icon {
            width: 52px;
            height: 52px;
            margin: 0 auto 12px;
            border-radius: 15px;
            background: #f5e8dc;
            color: #b29680;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .empty-box h5 {
            margin: 0 0 5px;
            color: #61483a;
            font-size: 14px;
            font-weight: 700;
        }

        .empty-box p {
            margin: 0;
            color: #9a887d;
            font-size: 11px;
        }


        /* ================= ALERT ================= */

        .custom-alert {
            border: 0;
            border-radius: 11px;
            font-size: 12px;
            margin-bottom: 25px;
        }


        /* ================= RESPONSIVE ================= */

        @media (max-width: 767px) {

            .staff-navbar {
                min-height: 65px;
            }

            .staff-navbar-inner {
                padding: 0 15px;
            }

            .staff-brand-title {
                font-size: 19px;
            }

            .staff-brand-subtitle {
                display: none;
            }

            .staff-user-info {
                display: none;
            }

            .staff-avatar {
                width: 35px;
                height: 35px;
            }

            .logout-btn {
                width: 35px;
                padding: 0;
                justify-content: center;
            }

            .logout-btn span {
                display: none;
            }

            .staff-container {
                padding: 25px 15px 40px;
            }

            .page-heading h1 {
                font-size: 28px;
            }

            .section-heading h3 {
                font-size: 16px;
            }

            .order-card {
                padding: 17px;
            }

            .status-form {
                flex-direction: column;
            }

            .update-btn {
                width: 100%;
            }

        }

    </style>

</head>


<body>


<!-- ================= NAVBAR ================= -->

<nav class="staff-navbar">

    <div class="staff-navbar-inner">


        <a
            href="assigned-orders.php"
            class="staff-brand"
        >

            <div class="staff-brand-icon">

                <i class="bi bi-cup-hot-fill"></i>

            </div>


            <div class="staff-brand-text">

                <div class="staff-brand-title">
                    360 Degree Cafe
                </div>

                <div class="staff-brand-subtitle">
                    Staff Panel
                </div>

            </div>

        </a>


        <div class="staff-user">


            <div class="staff-user-info">

                <div class="staff-user-name">

                    Hi,

                    <?php
                    echo htmlspecialchars(
                        $_SESSION['staff_name']
                    );
                    ?>

                </div>


                <div class="staff-user-role">
                    Delivery Staff
                </div>

            </div>


            <div class="staff-avatar">

                <i class="bi bi-person"></i>

            </div>


            <!-- ================= LOGOUT ================= -->

            <a
                href="/360degree/staff/staff-login.php?logout=1"
                class="logout-btn"
            >

                <i class="bi bi-box-arrow-right"></i>

                <span>
                    Logout
                </span>

            </a>

        </div>

    </div>

</nav>


<!-- ================= MAIN ================= -->

<div class="staff-container">

    <?php showMessage(); ?>


    <!-- ================= PAGE HEADING ================= -->

    <div class="page-heading">

        <h1>
            Delivery Orders
        </h1>

        <p>
            Manage your assigned deliveries and pick up available orders.
        </p>

    </div>


    <!-- ================================================= -->
    <!-- MY ASSIGNED ORDERS -->
    <!-- ================================================= -->

    <div class="orders-section">


        <div class="section-heading">


            <div class="section-heading-left">


                <div class="section-icon">

                    <i class="bi bi-box-seam"></i>

                </div>


                <div>

                    <h3>
                        My Orders
                    </h3>

                    <small>
                        Orders currently assigned to you
                    </small>

                </div>

            </div>


            <div class="section-count">

                <?php
                echo $my_orders->num_rows;
                ?>

            </div>

        </div>


        <?php if ($my_orders->num_rows > 0): ?>


            <div class="row g-4">


                <?php while ($order = $my_orders->fetch_assoc()): ?>


                    <?php

                    $status_class = 'status-confirmed';

                    if ($order['order_status'] == 'preparing') {

                        $status_class = 'status-preparing';

                    }

                    if ($order['order_status'] == 'out-for-delivery') {

                        $status_class = 'status-out';

                    }

                    ?>


                    <div class="col-lg-6">


                        <div class="order-card">


                            <!-- TOP -->

                            <div class="order-card-top">


                                <div class="order-number">


                                    <span class="order-number-icon">

                                        <i class="bi bi-receipt"></i>

                                    </span>


                                    Order #

                                    <?php
                                    echo $order['order_id'];
                                    ?>

                                </div>


                                <span
                                    class="status-badge <?php echo $status_class; ?>"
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

                            </div>


                            <!-- DETAILS -->

                            <div class="order-details">


                                <!-- CUSTOMER -->

                                <div class="detail-row">


                                    <div class="detail-icon">

                                        <i class="bi bi-person"></i>

                                    </div>


                                    <div class="detail-content">

                                        <span class="detail-label">
                                            Customer
                                        </span>

                                        <span class="detail-value">

                                            <?php

                                            echo htmlspecialchars(
                                                $order['full_name']
                                            );

                                            ?>

                                        </span>

                                    </div>

                                </div>


                                <!-- PHONE -->

                                <div class="detail-row">


                                    <div class="detail-icon">

                                        <i class="bi bi-telephone"></i>

                                    </div>


                                    <div class="detail-content">

                                        <span class="detail-label">
                                            Phone
                                        </span>

                                        <span class="detail-value">

                                            <?php

                                            echo htmlspecialchars(
                                                $order['phone']
                                            );

                                            ?>

                                        </span>

                                    </div>

                                </div>


                                <!-- ADDRESS -->

                                <div class="detail-row">


                                    <div class="detail-icon">

                                        <i class="bi bi-geo-alt"></i>

                                    </div>


                                    <div class="detail-content">

                                        <span class="detail-label">
                                            Delivery Address
                                        </span>

                                        <span class="detail-value">

                                            <?php

                                            echo htmlspecialchars(
                                                $order['delivery_address']
                                            );

                                            ?>

                                        </span>

                                    </div>

                                </div>


                                <!-- AMOUNT -->

                                <div class="detail-row">


                                    <div class="detail-icon">

                                        <i class="bi bi-currency-rupee"></i>

                                    </div>


                                    <div class="detail-content">

                                        <span class="detail-label">
                                            Amount
                                        </span>

                                        <span class="amount-value">

                                            <?php

                                            echo formatPrice(
                                                $order['total_amount']
                                            );

                                            ?>


                                            <?php if (!empty($order['payment_method'])): ?>


                                                <span
                                                    style="
                                                        color:#927d70;
                                                        font-size:10px;
                                                        font-weight:500;
                                                    "
                                                >

                                                    (

                                                    <?php

                                                    echo strtoupper(
                                                        $order['payment_method']
                                                    );

                                                    ?>

                                                    )

                                                </span>


                                            <?php endif; ?>

                                        </span>

                                    </div>

                                </div>

                            </div>


                            <!-- STATUS UPDATE -->

                            <form
                                method="POST"
                                action="update-status.php"
                                class="status-form"
                            >


                                <input
                                    type="hidden"
                                    name="order_id"
                                    value="<?php
                                    echo $order['order_id'];
                                    ?>"
                                >


                                <select
                                    name="order_status"
                                    class="form-select"
                                >


                                    <option
                                        value="preparing"
                                        <?php

                                        echo $order['order_status'] == 'preparing'
                                            ? 'selected'
                                            : '';

                                        ?>
                                    >
                                        Preparing
                                    </option>


                                    <option
                                        value="out-for-delivery"
                                        <?php

                                        echo $order['order_status'] == 'out-for-delivery'
                                            ? 'selected'
                                            : '';

                                        ?>
                                    >
                                        Out for Delivery
                                    </option>


                                    <option
                                        value="delivered"
                                        <?php

                                        echo $order['order_status'] == 'delivered'
                                            ? 'selected'
                                            : '';

                                        ?>
                                    >
                                        Delivered
                                    </option>


                                </select>


                                <button
                                    type="submit"
                                    name="update_status"
                                    class="update-btn"
                                >

                                    <i class="bi bi-check2 me-1"></i>

                                    Update

                                </button>

                            </form>

                        </div>

                    </div>


                <?php endwhile; ?>

            </div>


        <?php else: ?>


            <div class="empty-box">


                <div class="empty-icon">

                    <i class="bi bi-box"></i>

                </div>


                <h5>
                    No Active Orders
                </h5>


                <p>
                    You don't have any active delivery orders right now.
                </p>

            </div>


        <?php endif; ?>

    </div>


    <!-- ================================================= -->
    <!-- AVAILABLE ORDERS -->
    <!-- ================================================= -->

    <div class="orders-section">


        <div class="section-heading">


            <div class="section-heading-left">


                <div class="section-icon">

                    <i class="bi bi-bag-plus"></i>

                </div>


                <div>

                    <h3>
                        Available Orders
                    </h3>

                    <small>
                        Pick up an order and start the delivery
                    </small>

                </div>

            </div>


            <div class="section-count">

                <?php
                echo $unassigned->num_rows;
                ?>

            </div>

        </div>


        <?php if ($unassigned->num_rows > 0): ?>


            <div class="row g-4">


                <?php while ($order = $unassigned->fetch_assoc()): ?>


                    <div class="col-lg-6">


                        <div class="order-card pickup-card">


                            <!-- TOP -->

                            <div class="order-card-top">


                                <div class="order-number">


                                    <span class="order-number-icon">

                                        <i class="bi bi-box-arrow-in-down"></i>

                                    </span>


                                    Order #

                                    <?php
                                    echo $order['order_id'];
                                    ?>

                                </div>


                                <span
                                    class="status-badge
                                    <?php

                                    echo $order['order_status'] == 'preparing'
                                        ? 'status-preparing'
                                        : 'status-confirmed';

                                    ?>"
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

                            </div>


                            <!-- DETAILS -->

                            <div class="order-details">


                                <!-- CUSTOMER -->

                                <div class="detail-row">


                                    <div class="detail-icon">

                                        <i class="bi bi-person"></i>

                                    </div>


                                    <div class="detail-content">

                                        <span class="detail-label">
                                            Customer
                                        </span>

                                        <span class="detail-value">

                                            <?php

                                            echo htmlspecialchars(
                                                $order['full_name']
                                            );

                                            ?>

                                        </span>

                                    </div>

                                </div>


                                <!-- PHONE -->

                                <div class="detail-row">


                                    <div class="detail-icon">

                                        <i class="bi bi-telephone"></i>

                                    </div>


                                    <div class="detail-content">

                                        <span class="detail-label">
                                            Phone
                                        </span>

                                        <span class="detail-value">

                                            <?php

                                            echo htmlspecialchars(
                                                $order['phone']
                                            );

                                            ?>

                                        </span>

                                    </div>

                                </div>


                                <!-- ADDRESS -->

                                <div class="detail-row">


                                    <div class="detail-icon">

                                        <i class="bi bi-geo-alt"></i>

                                    </div>


                                    <div class="detail-content">

                                        <span class="detail-label">
                                            Delivery Address
                                        </span>

                                        <span class="detail-value">

                                            <?php

                                            echo htmlspecialchars(
                                                $order['delivery_address']
                                            );

                                            ?>

                                        </span>

                                    </div>

                                </div>


                                <!-- AMOUNT -->

                                <div class="detail-row">


                                    <div class="detail-icon">

                                        <i class="bi bi-currency-rupee"></i>

                                    </div>


                                    <div class="detail-content">

                                        <span class="detail-label">
                                            Amount
                                        </span>

                                        <span class="amount-value">

                                            <?php

                                            echo formatPrice(
                                                $order['total_amount']
                                            );

                                            ?>

                                        </span>

                                    </div>

                                </div>

                            </div>


                            <!-- PICKUP -->

                            <form
                                method="POST"
                                action="update-status.php"
                            >


                                <input
                                    type="hidden"
                                    name="order_id"
                                    value="<?php
                                    echo $order['order_id'];
                                    ?>"
                                >


                                <button
                                    type="submit"
                                    name="pickup_order"
                                    class="pickup-btn"
                                >

                                    <i class="bi bi-hand-index-thumb me-1"></i>

                                    Pick Up This Order

                                </button>

                            </form>

                        </div>

                    </div>


                <?php endwhile; ?>

            </div>


        <?php else: ?>


            <div class="empty-box">


                <div class="empty-icon">

                    <i class="bi bi-check2-circle"></i>

                </div>


                <h5>
                    No New Orders Available
                </h5>


                <p>
                    There are no delivery orders waiting for pickup right now.
                </p>

            </div>


        <?php endif; ?>

    </div>

</div>


</body>

</html>