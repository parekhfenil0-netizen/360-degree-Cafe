<?php
// ==========================================
// ADMIN LOGIN
// 360 Degree Cafe Website
// ==========================================

include '../config/db.php';
include '../includes/functions.php';

$error = "";
$success = "";

/* ================= ADMIN LOGOUT ================= */

if (isset($_GET['logout'])) {

    unset(
        $_SESSION['admin_id'],
        $_SESSION['admin_name'],
        $_SESSION['admin_role']
    );

    header("Location: admin-login.php?logged_out=1");
    exit;
}

if (isset($_GET['logged_out'])) {
    $success = "You have been logged out successfully.";
}

/* ================= REDIRECT IF ALREADY LOGGED IN ================= */

if (isAdminLoggedIn()) {
    header("Location: dashboard.php");
    exit;
}


/* ================= ADMIN LOGIN SUBMISSION ================= */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($login) || empty($password)) {

        $error = "Please enter your username/email and password.";

    } else {

        $sql = "SELECT admin_id, username, email, password, role
                FROM admin
                WHERE username = ? OR email = ?
                LIMIT 1";

        $stmt = $conn->prepare($sql);

        if ($stmt) {

            $stmt->bind_param("ss", $login, $login);
            $stmt->execute();

            $result = $stmt->get_result();

            if ($result && $result->num_rows > 0) {

                $admin = $result->fetch_assoc();

                // Authenticate password (supports bcrypt hash, direct plaintext, and legacy hashes)
                $authenticated = false;
                $needs_rehash = false;

                if (password_verify($password, $admin['password'])) {
                    $authenticated = true;
                    if (password_needs_rehash($admin['password'], PASSWORD_DEFAULT)) {
                        $needs_rehash = true;
                    }
                } elseif ($password === $admin['password']) {
                    // Plain-text password match (e.g. manually added in MySQL)
                    $authenticated = true;
                    $needs_rehash = true;
                } elseif (md5($password) === $admin['password']) {
                    // Legacy MD5 match
                    $authenticated = true;
                    $needs_rehash = true;
                } elseif (sha1($password) === $admin['password']) {
                    // Legacy SHA1 match
                    $authenticated = true;
                    $needs_rehash = true;
                }

                if ($authenticated) {

                    // Automatically upgrade plain-text/legacy password to secure bcrypt hash
                    if ($needs_rehash) {
                        $new_hash = password_hash($password, PASSWORD_DEFAULT);
                        $up_stmt = $conn->prepare("UPDATE admin SET password = ? WHERE admin_id = ?");
                        if ($up_stmt) {
                            $up_stmt->bind_param("si", $new_hash, $admin['admin_id']);
                            $up_stmt->execute();
                            $up_stmt->close();
                        }
                    }

                    // Set complete session variables
                    $_SESSION['admin_id'] = $admin['admin_id'];
                    $_SESSION['admin_name'] = $admin['username'];
                    $_SESSION['admin_role'] = !empty($admin['role']) ? $admin['role'] : 'admin';
                    $_SESSION['user_name'] = $admin['username'];
                    $_SESSION['user_role'] = !empty($admin['role']) ? $admin['role'] : 'admin';

                    // Remember Me cookie
                    if (!empty($_POST['remember'])) {
                        setcookie('admin_remember_login', $login, time() + (86400 * 30), "/");
                    } else {
                        setcookie('admin_remember_login', '', time() - 3600, "/");
                    }

                    header("Location: dashboard.php");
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

$login_val = isset($_POST['login']) ? $_POST['login'] : ($_COOKIE['admin_remember_login'] ?? '');
$remember_val = isset($_POST['remember']) || !empty($_COOKIE['admin_remember_login']);

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Admin Login | 360 Degree Cafe</title>

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <!-- LOGIN CSS -->
    <link
        rel="stylesheet"
        href="../assets/css/login.css"
    >

    <style>
        .login-success {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 9px 12px;
            margin-bottom: 15px;
            border-radius: 9px;
            background: #eef9f2;
            border: 1px solid #bce6cb;
            color: #1a6e38;
            font-size: 11px;
        }
        .login-success i {
            font-size: 14px;
            flex-shrink: 0;
        }
    </style>

</head>

<body>

<div class="login-page">


    <!-- =========================
         BACK HOME
    ========================== -->

    <a
        href="../index.php"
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

                    Admin Portal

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

                    <i class="bi bi-shield-lock-fill"></i>

                </div>


                <h1>
                    Admin Login
                </h1>


                <p class="login-subtitle">
                    Login to manage your cafe
                </p>


                <!-- =========================
                     NOTIFICATIONS
                ========================== -->

                <?php if (!empty($error)) { ?>

                    <div class="login-error">

                        <i class="bi bi-exclamation-circle-fill"></i>

                        <span>

                            <?php
                            echo htmlspecialchars($error);
                            ?>

                        </span>

                    </div>

                <?php } ?>


                <?php if (!empty($success)) { ?>

                    <div class="login-success">

                        <i class="bi bi-check-circle-fill"></i>

                        <span>

                            <?php
                            echo htmlspecialchars($success);
                            ?>

                        </span>

                    </div>

                <?php } ?>


                <!-- =========================
                     LOGIN FORM
                ========================== -->

                <form
                    method="POST"
                    action="admin-login.php"
                >


                    <!-- USERNAME OR EMAIL -->

                    <div class="form-group">

                        <label for="loginInput">
                            Username or Email
                        </label>


                        <div class="input-box">

                            <i class="bi bi-person"></i>


                            <input
                                type="text"
                                name="login"
                                id="loginInput"
                                placeholder="Enter your username or email"
                                value="<?php echo htmlspecialchars($login_val); ?>"
                                required
                                autocomplete="username"
                            >

                        </div>

                    </div>


                    <!-- PASSWORD -->

                    <div class="form-group">

                        <label for="password">
                            Password
                        </label>


                        <div class="input-box password-box">

                            <i class="bi bi-lock"></i>


                            <input
                                type="password"
                                name="password"
                                id="password"
                                placeholder="Enter your password"
                                required
                                autocomplete="current-password"
                            >


                            <button
                                type="button"
                                onclick="togglePassword()"
                                class="password-toggle"
                                aria-label="Toggle password visibility"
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
                                <?php echo $remember_val ? 'checked' : ''; ?>
                            >

                            <span>
                                Remember me
                            </span>

                        </label>


                        <a href="../forgot-password.php">
                            Forgot Password?
                        </a>

                    </div>


                    <!-- LOGIN BUTTON -->

                    <button
                        type="submit"
                        class="login-button"
                    >

                        <span>
                            Login to Admin Panel
                        </span>

                        <i class="bi bi-arrow-right"></i>

                    </button>

                </form>


                <!-- WEBSITE LINK -->

                <div class="create-account">

                    <span>
                        360 Degree Cafe
                    </span>


                    <a href="../index.php">
                        Back to Website
                    </a>

                </div>


                <!-- FOOTER -->

                <div class="login-footer">

                    <i class="bi bi-shield-check"></i>

                    Secure Admin Access

                </div>

            </div>

        </div>

    </div>

</div>


<!-- =========================
     PASSWORD TOGGLE SCRIPT
========================== -->

<script>

function togglePassword() {

    const password =
        document.getElementById("password");

    const eyeIcon =
        document.getElementById("eyeIcon");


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