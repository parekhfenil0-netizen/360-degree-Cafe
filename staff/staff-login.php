<?php

include '../config/db.php';
include '../includes/functions.php';

$error = "";


/* ================= STAFF LOGOUT ================= */

if (isset($_GET['logout'])) {

    unset(
        $_SESSION['staff_id'],
        $_SESSION['staff_name']
    );

    header("Location: /360degree/staff/staff-login.php");
    exit;
}


/* ================= STAFF LOGIN ================= */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $login = trim($_POST['login']);
    $password = $_POST['password'];

    if (empty($login) || empty($password)) {

        $error = "Please enter your email and password.";

    } else {

        $sql = "SELECT staff_id, name, email, password
                FROM staff
                WHERE email = ?
                LIMIT 1";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $login);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows > 0) {

            $staff = $result->fetch_assoc();

            if (password_verify($password, $staff['password'])) {

                $_SESSION['staff_id'] = $staff['staff_id'];
                $_SESSION['staff_name'] = $staff['name'];

                header("Location: /360degree/staff/assigned-orders.php");
                exit;

            } else {

                $error = "Invalid email or password.";
            }

        } else {

            $error = "Invalid email or password.";
        }

        $stmt->close();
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

    <title>Staff Login | 360 Degree Cafe</title>

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <link
        rel="stylesheet"
        href="../assets/css/login.css"
    >

</head>

<body>

<div class="login-page">

    <!-- BACK HOME -->

    <a href="../index.php" class="back-home">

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

                <h2>360 Degree Cafe</h2>

                <p>
                    Good coffee. Good food.
                    <br>
                    Good moments.
                </p>

            </div>

            <div class="image-bottom">

                <span>

                    <i class="bi bi-star-fill"></i>

                    Staff Portal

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

                    <i class="bi bi-person-badge-fill"></i>

                </div>


                <h1>
                    Staff Login
                </h1>

                <p class="login-subtitle">
                    Login to access your staff account
                </p>


                <!-- ERROR -->

                <?php if (!empty($error)) { ?>

                    <div class="login-error">

                        <i class="bi bi-exclamation-circle-fill"></i>

                        <span>
                            <?php echo htmlspecialchars($error); ?>
                        </span>

                    </div>

                <?php } ?>


                <!-- FORM -->

                <form
                    method="POST"
                    action="staff-login.php"
                >

                    <!-- EMAIL -->

                    <div class="form-group">

                        <label>
                            Email
                        </label>

                        <div class="input-box">

                            <i class="bi bi-envelope"></i>

                            <input
                                type="email"
                                name="login"
                                placeholder="Enter your email"
                                value="<?php
                                    echo isset($_POST['login'])
                                        ? htmlspecialchars($_POST['login'])
                                        : '';
                                ?>"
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
                            Login to Staff Portal
                        </span>

                        <i class="bi bi-arrow-right"></i>

                    </button>

                </form>


                <!-- STAFF INFO -->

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

                    <i class="bi bi-cup-hot"></i>

                    Staff • Service • Fresh Moments

                </div>

            </div>

        </div>

    </div>

</div>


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