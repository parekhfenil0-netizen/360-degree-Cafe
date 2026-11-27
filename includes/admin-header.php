<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Panel - 360 Degree Cafe</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            min-height: 100%;
        }

        body {
            background: #f7f3ef;
            font-family: 'Poppins', sans-serif;
            color: #44342b;
        }

        /* ================= ADMIN LAYOUT ================= */

        .admin-layout {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* ================= SIDEBAR ================= */

        .admin-sidebar {
            width: 250px;
            min-width: 250px;
            min-height: 100vh;
            height: 100vh;

            position: sticky;
            top: 0;

            background: #2d1d15;
            color: #fff;

            display: flex;
            flex-direction: column;

            overflow-y: auto;
            z-index: 1100;

            box-shadow: 5px 0 20px rgba(45, 29, 21, 0.12);
        }

        /* scrollbar */

        .admin-sidebar::-webkit-scrollbar {
            width: 5px;
        }

        .admin-sidebar::-webkit-scrollbar-track {
            background: #2d1d15;
        }

        .admin-sidebar::-webkit-scrollbar-thumb {
            background: #735039;
            border-radius: 10px;
        }

        /* ================= BRAND ================= */

        .admin-brand {
            padding: 24px 20px 22px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .admin-brand-logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .admin-brand-icon {
            width: 44px;
            height: 44px;

            border-radius: 14px;

            background: #c69b6d;
            color: #2d1d15;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 21px;

            flex-shrink: 0;
        }

        .admin-brand-name {
            font-family: 'DM Serif Display', serif;
            font-size: 21px;
            line-height: 1.1;
            color: #fff;
        }

        .admin-brand-subtitle {
            display: block;
            margin-top: 4px;

            color: #bca99c;
            font-size: 10px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* ================= NAV ================= */

        .admin-nav {
            padding: 18px 12px;
            flex: 1;
        }

        .admin-nav-title {
            color: #8f796a;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1.3px;
            text-transform: uppercase;

            padding: 8px 12px;
            margin-bottom: 5px;
        }

        .admin-nav-link {
            display: flex;
            align-items: center;
            gap: 12px;

            width: 100%;

            padding: 11px 13px;
            margin-bottom: 4px;

            border-radius: 11px;

            color: #c9bcb4;
            text-decoration: none;

            font-size: 13px;
            font-weight: 500;

            transition: all 0.2s ease;
        }

        .admin-nav-link i {
            width: 20px;
            text-align: center;
            font-size: 16px;
        }

        .admin-nav-link:hover {
            background: #412a1e;
            color: #fff;
            transform: translateX(2px);
        }

        .admin-nav-link.active {
            background: #c69b6d;
            color: #2d1d15;
            font-weight: 600;
        }

        .admin-nav-link.active i {
            color: #2d1d15;
        }

        /* ================= SIDEBAR BOTTOM ================= */

        .admin-sidebar-bottom {
            padding: 12px;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        .admin-logout {
            color: #d9aaa0;
        }

        .admin-logout:hover {
            background: #4a2824;
            color: #fff;
        }

        /* ================= MAIN AREA ================= */

        .admin-main {
            flex: 1;
            min-width: 0;
            min-height: 100vh;

            display: flex;
            flex-direction: column;
        }

        /* ================= TOPBAR ================= */

        .admin-topbar {
            min-height: 72px;

            background: #fff;

            border-bottom: 1px solid #eadfd6;

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 0 30px;

            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .admin-mobile-menu {
            display: none;

            border: none;
            background: #f4e9dc;

            width: 42px;
            height: 42px;

            border-radius: 11px;

            color: #5d3924;
            font-size: 19px;
        }

        .admin-topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-left: auto;
        }

        .admin-user-icon {
            width: 40px;
            height: 40px;

            border-radius: 50%;

            background: #f0e2d3;
            color: #674226;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 17px;
        }

        .admin-user-info {
            line-height: 1.2;
        }

        .admin-user-name {
            color: #3d2a20;
            font-size: 13px;
            font-weight: 600;
        }

        .admin-user-role {
            color: #998477;
            font-size: 10px;
            margin-top: 3px;
            text-transform: capitalize;
        }

        /* ================= CONTENT ================= */

        .admin-content {
            flex: 1;
            padding: 30px;
            width: 100%;
        }

        /* ================= MESSAGE ================= */

        .admin-message {
            margin-bottom: 20px;
        }

        /* ================= MOBILE OVERLAY ================= */

        .admin-overlay {
            display: none;
        }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 991px) {

            .admin-sidebar {
                position: fixed;
                left: -260px;
                top: 0;

                width: 250px;
                height: 100vh;

                transition: left 0.25s ease;
            }

            .admin-sidebar.show {
                left: 0;
            }

            .admin-overlay.show {
                display: block;

                position: fixed;
                inset: 0;

                background: rgba(0,0,0,0.45);

                z-index: 1050;
            }

            .admin-mobile-menu {
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .admin-topbar {
                padding: 0 18px;
            }

            .admin-content {
                padding: 22px 18px;
            }
        }

        @media (max-width: 575px) {

            .admin-topbar {
                min-height: 65px;
            }

            .admin-user-info {
                display: none;
            }

            .admin-user-icon {
                width: 38px;
                height: 38px;
            }

            .admin-content {
                padding: 18px 14px;
            }
        }

    </style>
</head>

<body>

<div class="admin-layout">

    <!-- ================= SIDEBAR ================= -->

    <aside class="admin-sidebar" id="adminSidebar">

        <div class="admin-brand">

            <div class="admin-brand-logo">

                <div class="admin-brand-icon">
                    <i class="bi bi-cup-hot-fill"></i>
                </div>

                <div>
                    <div class="admin-brand-name">
                        360 Degree Cafe
                    </div>

                    <span class="admin-brand-subtitle">
                        Admin Panel
                    </span>
                </div>

            </div>

        </div>


        <!-- ================= NAVIGATION ================= -->

        <nav class="admin-nav">

            <div class="admin-nav-title">
                Main Menu
            </div>

            <a href="dashboard.php"
               class="admin-nav-link <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>

            <a href="categories.php"
               class="admin-nav-link <?php echo $current_page == 'categories.php' ? 'active' : ''; ?>">
                <i class="bi bi-tags-fill"></i>
                <span>Categories</span>
            </a>

            <a href="menu-items.php"
               class="admin-nav-link <?php echo $current_page == 'menu-items.php' ? 'active' : ''; ?>">
                <i class="bi bi-cup-straw"></i>
                <span>Menu Items</span>
            </a>

            <a href="orders.php"
               class="admin-nav-link <?php echo $current_page == 'orders.php' ? 'active' : ''; ?>">
                <i class="bi bi-bag-check-fill"></i>
                <span>Orders</span>
            </a>

            <a href="users.php"
               class="admin-nav-link <?php echo $current_page == 'users.php' ? 'active' : ''; ?>">
                <i class="bi bi-people-fill"></i>
                <span>Users</span>
            </a>

            <a href="reservation.php"
               class="admin-nav-link <?php echo $current_page == 'reservation.php' ? 'active' : ''; ?>">
                <i class="bi bi-calendar-heart-fill"></i>
                <span>Reservations</span>
            </a>

            <a href="delivery-zones.php"
               class="admin-nav-link <?php echo $current_page == 'delivery-zones.php' ? 'active' : ''; ?>">
                <i class="bi bi-geo-alt-fill"></i>
                <span>Delivery Zones</span>
            </a>

            <a href="staff.php"
               class="admin-nav-link <?php echo $current_page == 'staff.php' ? 'active' : ''; ?>">
                <i class="bi bi-person-badge-fill"></i>
                <span>Staff</span>
            </a>

            <a href="coupons.php"
               class="admin-nav-link <?php echo $current_page == 'coupons.php' ? 'active' : ''; ?>">
                <i class="bi bi-ticket-perforated-fill"></i>
                <span>Coupons</span>
            </a>

            <a href="reviews.php"
               class="admin-nav-link <?php echo $current_page == 'reviews.php' ? 'active' : ''; ?>">
                <i class="bi bi-star-fill"></i>
                <span>Reviews</span>
            </a>

            <a href="contact-queries.php"
               class="admin-nav-link <?php echo $current_page == 'contact-queries.php' ? 'active' : ''; ?>">
                <i class="bi bi-chat-left-text-fill"></i>
                <span>Contact Queries</span>
            </a>


            <div class="admin-nav-title mt-3">
                Management
            </div>

            <a href="reports.php"
               class="admin-nav-link <?php echo $current_page == 'reports.php' ? 'active' : ''; ?>">
                <i class="bi bi-bar-chart-fill"></i>
                <span>Reports</span>
            </a>

            <a href="settings.php"
               class="admin-nav-link <?php echo $current_page == 'settings.php' ? 'active' : ''; ?>">
                <i class="bi bi-gear-fill"></i>
                <span>Settings</span>
            </a>

        </nav>


        <!-- ================= LOGOUT ================= -->

        <div class="admin-sidebar-bottom">

            <a href="admin-login.php?logout=1" 
            class="admin-nav-link admin-logout">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </a>

        </div>

    </aside>


    <!-- MOBILE OVERLAY -->

    <div class="admin-overlay"
         id="adminOverlay"
         onclick="toggleAdminSidebar()">
    </div>


    <!-- ================= MAIN ================= -->

    <div class="admin-main">

        <!-- TOPBAR -->

        <header class="admin-topbar">

            <button type="button"
                    class="admin-mobile-menu"
                    onclick="toggleAdminSidebar()">

                <i class="bi bi-list"></i>

            </button>


            <div class="admin-topbar-right">

                <div class="admin-user-icon">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div class="admin-user-info">

                    <div class="admin-user-name">
                        <?php
                        echo htmlspecialchars($_SESSION['admin_name'] ?? 'Administrator');
                        ?>
                    </div>

                    <div class="admin-user-role">
                        <?php
                        echo htmlspecialchars($_SESSION['admin_role'] ?? 'Admin');
                        ?>
                    </div>

                </div>

            </div>

        </header>


        <!-- CONTENT START -->

        <main class="admin-content">

            <?php showMessage(); ?>