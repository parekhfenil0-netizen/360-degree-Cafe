<?php

include 'config/db.php';
include 'includes/functions.php';

$error = "";


/* ================= USER LOGOUT ================= */

if (isset($_GET['logout'])) {

    unset(
        $_SESSION['user_id'],
        $_SESSION['user_name'],
        $_SESSION['user_role'],
        $_SESSION['staff_id'],
        $_SESSION['admin_id']
    );

    header("Location: login.php");
    exit;
}


/* ================= LOGIN ================= */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($login) || empty($password)) {

        $error = "Please enter your username/email and password.";

    } else {


        /* =====================================================
           1. ADMIN LOGIN
           Username OR Email
        ===================================================== */

        $sql = "SELECT admin_id, username, email, password, role
                FROM admin
                WHERE username = ? OR email = ?
                LIMIT 1";

        $stmt = $conn->prepare($sql);

        if ($stmt) {

            $stmt->bind_param("ss", $login, $login);
            $stmt->execute();

            $result = $stmt->get_result();

            if ($result->num_rows > 0) {

                $admin = $result->fetch_assoc();

                $authenticated = false;
                $needs_rehash = false;

                if (password_verify($password, $admin['password'])) {
                    $authenticated = true;
                    if (password_needs_rehash($admin['password'], PASSWORD_DEFAULT)) {
                        $needs_rehash = true;
                    }
                } elseif ($password === $admin['password']) {
                    $authenticated = true;
                    $needs_rehash = true;
                } elseif (md5($password) === $admin['password']) {
                    $authenticated = true;
                    $needs_rehash = true;
                } elseif (sha1($password) === $admin['password']) {
                    $authenticated = true;
                    $needs_rehash = true;
                }

                if ($authenticated) {

                    if ($needs_rehash) {
                        $new_hash = password_hash($password, PASSWORD_DEFAULT);
                        $up_stmt = $conn->prepare("UPDATE admin SET password = ? WHERE admin_id = ?");
                        if ($up_stmt) {
                            $up_stmt->bind_param("si", $new_hash, $admin['admin_id']);
                            $up_stmt->execute();
                            $up_stmt->close();
                        }
                    }

                    $_SESSION['admin_id'] = $admin['admin_id'];
                    $_SESSION['admin_name'] = $admin['username'];
                    $_SESSION['admin_role'] = !empty($admin['role']) ? $admin['role'] : 'admin';
                    $_SESSION['user_name'] = $admin['username'];
                    $_SESSION['user_role'] = !empty($admin['role']) ? $admin['role'] : 'admin';

                    header("Location: admin/dashboard.php");
                    exit;

                } else {

                    $error = "Invalid username/email or password.";
                }

            }

            $stmt->close();
        }


/* =====================================================
   2. STAFF LOGIN
   Email
===================================================== */

if (empty($error)) {

    $sql = "SELECT staff_id, name, email, password, role
            FROM staff
            WHERE email = ?
            LIMIT 1";

    $stmt = $conn->prepare($sql);

    if ($stmt) {

        $stmt->bind_param("s", $login);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows > 0) {

            $staff = $result->fetch_assoc();

            if (password_verify($password, $staff['password'])) {

                $_SESSION['staff_id'] = $staff['staff_id'];
                $_SESSION['user_name'] = $staff['name'];
                $_SESSION['user_role'] = $staff['role'];

                header("Location: staff/assigned-orders.php");
                exit;

            } else {

                $error = "Invalid username/email or password.";
            }
        }

        $stmt->close();
    }
}


        /* =====================================================
           3. NORMAL USER LOGIN
           Email
        ===================================================== */

        if (empty($error)) {

            $sql = "SELECT user_id, full_name, email, password, status
                    FROM users
                    WHERE email = ?
                    LIMIT 1";

            $stmt = $conn->prepare($sql);

            if ($stmt) {

                $stmt->bind_param("s", $login);
                $stmt->execute();

                $result = $stmt->get_result();

                if ($result->num_rows > 0) {

                    $user = $result->fetch_assoc();

                    if (
                        isset($user['status']) &&
                        $user['status'] == 'blocked'
                    ) {

                        $error = "Your account has been blocked.";

                    } elseif (password_verify($password, $user['password'])) {

                        $_SESSION['user_id'] = $user['user_id'];
                        $_SESSION['user_name'] = $user['full_name'];
                        $_SESSION['user_role'] = 'user';

                        header("Location: index.php");
                        exit;

                    } else {

                        $error = "Invalid username/email or password.";
                    }

                } else {

                    $error = "Invalid username/email or password.";
                }

                $stmt->close();

            } else {

                $error = "Something went wrong. Please try again.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Login | 360 Degree Cafe</title>

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <link
        rel="stylesheet"
        href="assets/css/login.css"
    >

</head>

<body>

<div class="login-page">


    <!-- BACK HOME -->

    <a
        href="index.php"
        class="back-home"
    >

        <i class="bi bi-arrow-left"></i>

        Back to Home

    </a>


    <div class="login-wrapper">


        <!-- =========================
             LEFT IMAGE
        ========================== -->

        <div class="login-image">

            <img
                src="https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?auto=format&fit=crop&w=1200&q=90"
                alt="360 Degree Cafe"
            >

            <div class="image-overlay"></div>


            <div class="cafe-brand">

                <div class="brand-icon">

                    <i class="bi bi-cup-hot-fill"></i>

                </div>

                <h2>
                    360 Degree Cafe
                </h2>

                <p>
                    Good coffee. Good food.
                    <br>
                    Good moments.
                </p>

            </div>


            <div class="image-bottom">

                <span>

                    <i class="bi bi-star-fill"></i>

                    Welcome Back

                </span>

            </div>

        </div>


        <!-- =========================
             RIGHT LOGIN
        ========================== -->

        <div class="login-content">

            <div class="login-box">


                <!-- SMALL LOGO -->

                <div class="login-icon">

                    <i class="bi bi-person-fill"></i>

                </div>


                <h1>
                    Welcome Back
                </h1>


                <p class="login-subtitle">
                    Login to continue to your account
                </p>


                <!-- =========================
                     ERROR MESSAGE
                ========================== -->

                <?php if (!empty($error)) { ?>

                    <div class="login-error">

                        <i class="bi bi-exclamation-circle-fill"></i>

                        <span>
                            <?php echo htmlspecialchars($error); ?>
                        </span>

                    </div>

                <?php } ?>


                <!-- =========================
                     LOGIN FORM
                ========================== -->

                <form
                    method="POST"
                    action="login.php"
                >


                    <!-- USERNAME / EMAIL -->

                    <div class="form-group">

                        <label>
                            Username / Email
                        </label>

                        <div class="input-box">

                            <i class="bi bi-person"></i>

                            <input
                                type="text"
                                name="login"
                                placeholder="Enter your username or email"
                                value="<?php
                                    echo isset($_POST['login'])
                                        ? htmlspecialchars($_POST['login'])
                                        : '';
                                ?>"
                                autocomplete="username"
                                required
                            >

                        </div>

                    </div>


                    <!-- PASSWORD -->

                    <div class="form-group">

                        <label>
                            Password
                        </label>

                        <div class="input-box password-box">

                            <i class="bi bi-lock"></i>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                placeholder="Enter your password"
                                autocomplete="current-password"
                                required
                            >


                            <button
                                type="button"
                                onclick="togglePassword()"
                                class="password-toggle"
                            >

                                <i
                                    class="bi bi-eye"
                                    id="eyeIcon"
                                ></i>

                            </button>

                        </div>

                    </div>


                    <!-- OPTIONS -->

                    <div class="login-options">

                        <label class="remember">

                            <input
                                type="checkbox"
                                name="remember"
                            >

                            <span>
                                Remember me
                            </span>

                        </label>


                        <a href="forgot-password.php">
                            Forgot Password?
                        </a>

                    </div>


                    <!-- LOGIN BUTTON -->

                    <button
                        type="submit"
                        class="login-button"
                    >

                        <span>
                            Login to Your Account
                        </span>

                        <i class="bi bi-arrow-right"></i>

                    </button>

                </form>


                <!-- CREATE ACCOUNT -->

                <div class="create-account">

                    <span>
                        Don't have an account?
                    </span>

                    <a href="register.php">
                        Create Account
                    </a>

                </div>


                <!-- FOOTER -->

                <div class="login-footer">

                    <i class="bi bi-cup-hot"></i>

                    360 Degree Cafe • Fresh Moments

                </div>


            </div>

        </div>

    </div>

</div>


<!-- =========================
     PASSWORD TOGGLE
========================= -->

<script>

function togglePassword() {

    const password = document.getElementById("password");
    const eyeIcon = document.getElementById("eyeIcon");

    if (password.type === "password") {

        password.type = "text";

        eyeIcon.classList.remove("bi-eye");

        eyeIcon.classList.add("bi-eye-slash");

    } else {

        password.type = "password";

        eyeIcon.classList.remove("bi-eye-slash");

        eyeIcon.classList.add("bi-eye");

    }
}

</script>

</body>

</html>