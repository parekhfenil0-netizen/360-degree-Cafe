<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* =========================
   CURRENT PAGE
========================= */

$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>360 Degree Cafe</title>

    <!-- Bootstrap -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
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

    <!-- Main CSS -->

    <link
        rel="stylesheet"
        href="/360degree/assets/css/style.css"
    >

    <style>

        /* =========================
           ACTIVE NAVBAR
        ========================= */

        .cafe-navbar .navbar-nav .nav-link {
            position: relative;
        }

        .cafe-navbar .navbar-nav .nav-link.active {
            color: #d4a84f !important;
            font-weight: 600;
        }

        .cafe-navbar .navbar-nav .nav-link.active::after {
            content: "";
            position: absolute;
            left: 10px;
            right: 10px;
            bottom: 2px;
            height: 2px;
            background: #d4a84f;
            border-radius: 10px;
        }

        /* =========================
           COFFEE LOGO ICON
        ========================= */

        .logo-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .logo-icon i {
            font-size: 20px;
        }

    </style>

</head>

<body>


<!-- =========================
     NAVBAR
========================= -->

<nav class="navbar navbar-expand-lg cafe-navbar">

    <div class="container">


        <!-- LOGO -->

        <a
            class="navbar-brand cafe-logo"
            href="/360degree/index.php"
        >

            <span class="logo-icon">
                <i class="bi bi-cup-hot-fill"></i>
            </span>

            <span>
                360 Degree Cafe
            </span>

        </a>


        <!-- MOBILE TOGGLE -->

        <button
            class="navbar-toggler cafe-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#cafeNavbar"
            aria-controls="cafeNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >

            <i class="bi bi-list"></i>

        </button>


        <!-- NAVIGATION -->

        <div
            class="collapse navbar-collapse"
            id="cafeNavbar"
        >

            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">


                <!-- HOME -->

                <li class="nav-item">

                    <a
                        class="nav-link <?= $current_page == 'index.php' ? 'active' : '' ?>"
                        href="/360degree/index.php"
                    >
                        Home
                    </a>

                </li>


                <!-- MENU -->

                <li class="nav-item">

                    <a
                        class="nav-link <?= $current_page == 'menu.php' ? 'active' : '' ?>"
                        href="/360degree/menu.php"
                    >
                        Menu
                    </a>

                </li>


                <!-- ABOUT -->

                <li class="nav-item">

                    <a
                        class="nav-link <?= $current_page == 'about.php' ? 'active' : '' ?>"
                        href="/360degree/about.php"
                    >
                        About
                    </a>

                </li>


                <!-- RESERVATION -->

                <li class="nav-item">

                    <a
                        class="nav-link <?= $current_page == 'reservation.php' ? 'active' : '' ?>"
                        href="/360degree/reservation.php"
                    >
                        Reservation
                    </a>

                </li>


                <!-- CONTACT -->

                <li class="nav-item">

                    <a
                        class="nav-link <?= $current_page == 'contact.php' ? 'active' : '' ?>"
                        href="/360degree/contact.php"
                    >
                        Contact
                    </a>

                </li>


                <!-- =========================
                     CART
                ========================== -->

                <?php

                $cart_count = 0;

                if (isset($_SESSION['user_id'])) {

                    $cart_user_id = $_SESSION['user_id'];

                    $cart_count_sql = "
                        SELECT COALESCE(SUM(quantity), 0) AS total_items
                        FROM cart
                        WHERE user_id = ?
                    ";

                    $cart_stmt = $conn->prepare($cart_count_sql);

                    if ($cart_stmt) {

                        $cart_stmt->bind_param("i", $cart_user_id);
                        $cart_stmt->execute();

                        $cart_count_result = $cart_stmt->get_result();

                        if ($cart_count_result) {

                            $cart_count_row = $cart_count_result->fetch_assoc();

                            if ($cart_count_row) {
                                $cart_count = (int)$cart_count_row['total_items'];
                            }

                        }

                        $cart_stmt->close();
                    }
                }

                ?>

                <li class="nav-item">

                    <a
                        href="/360degree/cart.php"
                        class="nav-cart"
                        title="Shopping Cart"
                    >

                        <i class="bi bi-bag-heart-fill"></i>

                        <?php if ($cart_count > 0): ?>

                            <span class="cart-badge">
                                <?php echo $cart_count; ?>
                            </span>

                        <?php endif; ?>

                    </a>

                </li>


                <?php if (isset($_SESSION['user_id'])) { ?>


                    <!-- =========================
                         USER PROFILE DROPDOWN
                    ========================== -->

                    <li class="nav-item dropdown user-dropdown">

                        <button
                            class="user-profile-button dropdown-toggle"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                        >

                            <span class="user-avatar">

                                <i class="bi bi-person-fill"></i>

                            </span>

                            <span class="user-name">

                                <?php
                                echo htmlspecialchars(
                                    $_SESSION['user_name']
                                );
                                ?>

                            </span>

                        </button>


                        <!-- DROPDOWN -->

                        <ul class="dropdown-menu dropdown-menu-end cafe-user-menu">


                            <!-- PROFILE -->

                            <li>

                                <a
                                    class="dropdown-item"
                                    href="/360degree/profile.php"
                                >

                                    <span class="menu-icon">
                                        <i class="bi bi-person"></i>
                                    </span>

                                    <span>
                                        My Profile
                                    </span>

                                </a>

                            </li>


                            <!-- ORDERS -->

                            <li>

                                <a
                                    class="dropdown-item"
                                    href="/360degree/my-orders.php"
                                >

                                    <span class="menu-icon">
                                        <i class="bi bi-bag-check"></i>
                                    </span>

                                    <span>
                                        My Orders
                                    </span>

                                </a>

                            </li>


                            <!-- RESERVATIONS -->

                            <li>

                                <a
                                    class="dropdown-item"
                                    href="/360degree/my-reservations.php"
                                >

                                    <span class="menu-icon">
                                        <i class="bi bi-calendar-check"></i>
                                    </span>

                                    <span>
                                        My Reservations
                                    </span>

                                </a>

                            </li>


                            <!-- DIVIDER -->

                            <li>
                                <hr class="dropdown-divider">
                            </li>


                            <!-- USER LOGOUT -->

                            <li>

                                <a
                                    class="dropdown-item logout-item"
                                    href="/360degree/login.php?logout=1"
                                >

                                    <span class="menu-icon">
                                        <i class="bi bi-box-arrow-right"></i>
                                    </span>

                                    <span>
                                        Logout
                                    </span>

                                </a>

                            </li>

                        </ul>

                    </li>


                <?php } else { ?>


                    <!-- =========================
                         LOGIN
                    ========================== -->

                    <li class="nav-item">

                        <a
                            href="/360degree/login.php"
                            class="nav-login"
                        >

                            <i class="bi bi-person"></i>

                            Login

                        </a>

                    </li>


                    <!-- =========================
                         REGISTER
                    ========================== -->

                    <li class="nav-item">

                        <a
                            href="/360degree/register.php"
                            class="nav-register"
                        >

                            Create Account

                        </a>

                    </li>


                <?php } ?>

            </ul>

        </div>

    </div>

</nav>


<!-- =========================
     MESSAGE
========================= -->

<?php

if (function_exists('displayMessage')) {
    displayMessage();
}

?>


<!-- =========================
     MAIN CONTAINER
========================= -->

<div class="container cafe-main">