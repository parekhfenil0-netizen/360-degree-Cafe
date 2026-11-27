<?php

include 'config/db.php';
include 'includes/functions.php';

$errors = [];

$step = isset($_GET['step'])
    ? $_GET['step']
    : 'email';


// =====================================================
// STEP 1: EMAIL CHECK
// =====================================================

if (
    $_SERVER['REQUEST_METHOD'] == 'POST' &&
    isset($_POST['check_email'])
) {

    $email = sanitize(
        $conn,
        $_POST['email'] ?? ''
    );


    if (empty($email)) {

        $errors[] = "Please enter your email address.";

    } elseif (!isValidEmail($email)) {

        $errors[] = "Please enter a valid email address.";

    } else {

        $sql = "SELECT user_id
                FROM users
                WHERE email = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();


        if ($result->num_rows > 0) {

            $user = $result->fetch_assoc();

            $_SESSION['reset_user_id'] =
                $user['user_id'];
            $_SESSION['reset_type'] = 'user';

            $step = 'reset';

        } else {

            $admin_stmt = $conn->prepare("SELECT admin_id FROM admin WHERE email = ? LIMIT 1");
            if ($admin_stmt) {
                $admin_stmt->bind_param("s", $email);
                $admin_stmt->execute();
                $admin_res = $admin_stmt->get_result();

                if ($admin_res->num_rows > 0) {
                    $admin_data = $admin_res->fetch_assoc();
                    $_SESSION['reset_admin_id'] = $admin_data['admin_id'];
                    $_SESSION['reset_type'] = 'admin';
                    $step = 'reset';
                } else {
                    $errors[] =
                        "No account found with this email address.";
                }
                $admin_stmt->close();
            } else {
                $errors[] =
                    "No account found with this email address.";
            }
        }
    }
}


// =====================================================
// STEP 2: RESET PASSWORD
// =====================================================

if (
    $_SERVER['REQUEST_METHOD'] == 'POST' &&
    isset($_POST['reset_password'])
) {

    if (!isset($_SESSION['reset_user_id']) && !isset($_SESSION['reset_admin_id'])) {

        header("Location: forgot-password.php");
        exit;
    }


    $new_password =
        $_POST['new_password'] ?? '';

    $confirm_password =
        $_POST['confirm_password'] ?? '';


    // ---------- PASSWORD VALIDATION ----------

    if (strlen($new_password) < 6) {

        $errors[] =
            "Password must be at least 6 characters.";

    } elseif ($new_password !== $confirm_password) {

        $errors[] =
            "Passwords do not match.";
    }


    // ---------- UPDATE PASSWORD ----------

    if (empty($errors)) {

        $hashed =
            password_hash(
                $new_password,
                PASSWORD_DEFAULT
            );


        if (isset($_SESSION['reset_admin_id'])) {

            $update_sql =
                "UPDATE admin
                 SET password = ?
                 WHERE admin_id = ?";

            $stmt = $conn->prepare($update_sql);
            $stmt->bind_param(
                "si",
                $hashed,
                $_SESSION['reset_admin_id']
            );
            $stmt->execute();
            $stmt->close();

            unset($_SESSION['reset_admin_id'], $_SESSION['reset_type']);

            setMessage(
                'success',
                'Admin password reset successfully! Please login.'
            );

            header("Location: admin/admin-login.php");
            exit;

        } else {

            $update_sql =
                "UPDATE users
                 SET password = ?
                 WHERE user_id = ?";

            $stmt = $conn->prepare($update_sql);
            $stmt->bind_param(
                "si",
                $hashed,
                $_SESSION['reset_user_id']
            );
            $stmt->execute();
            $stmt->close();

            unset($_SESSION['reset_user_id'], $_SESSION['reset_type']);

            setMessage(
                'success',
                'Password reset successfully! Please login.'
            );

            header("Location: login.php");
            exit;
        }
    }


    $step = 'reset';
}


include 'includes/header.php';

?>


<style>

.forgot-page {
    min-height: 70vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 50px 15px;
}

.forgot-card {
    width: 100%;
    max-width: 480px;
    background: #fff;
    border: none;
    border-radius: 18px;
    padding: 35px;
    box-shadow: 0 12px 35px rgba(73, 45, 25, 0.12);
}

.forgot-icon {
    width: 65px;
    height: 65px;
    margin: 0 auto 18px;
    border-radius: 50%;
    background: #f7eee5;
    color: #7a4b2a;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
}

.forgot-title {
    color: #4b2e1f;
    font-weight: 700;
    margin-bottom: 8px;
}

.forgot-subtitle {
    color: #777;
    font-size: 14px;
    margin-bottom: 28px;
}

.forgot-card .form-label {
    color: #4b2e1f;
    font-weight: 500;
    font-size: 14px;
}

.forgot-card .form-control {
    height: 48px;
    border-radius: 10px;
    border: 1px solid #ddd0c5;
    padding: 10px 14px;
}

.forgot-card .form-control:focus {
    border-color: #9b6b45;
    box-shadow: 0 0 0 0.2rem rgba(155, 107, 69, 0.12);
}

.forgot-btn {
    height: 48px;
    border: none;
    border-radius: 10px;
    background: #4b2e1f;
    color: #fff;
    font-weight: 600;
    transition: 0.3s ease;
}

.forgot-btn:hover {
    background: #6b4228;
    color: #fff;
    transform: translateY(-2px);
}

.back-login {
    color: #7a4b2a;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
}

.back-login:hover {
    color: #4b2e1f;
    text-decoration: underline;
}

.forgot-error {
    border-radius: 10px;
    font-size: 13px;
}

</style>


<div class="forgot-page">

    <div class="forgot-card">

        <!-- ICON -->

        <div class="forgot-icon">
            <i class="bi bi-lock-fill"></i>
        </div>


        <!-- TITLE -->

        <h3 class="text-center forgot-title">
            Forgot Password?
        </h3>


        <?php if ($step == 'email'): ?>

            <p class="text-center forgot-subtitle">
                Enter your registered email address
                to reset your password.
            </p>

        <?php else: ?>

            <p class="text-center forgot-subtitle">
                Create a new password for your account.
            </p>

        <?php endif; ?>


        <!-- =================================================
             ERRORS
        ================================================== -->

        <?php if (!empty($errors)): ?>

            <div class="alert alert-danger forgot-error">

                <ul class="mb-0">

                    <?php foreach ($errors as $error): ?>

                        <li>
                            <?php
                            echo htmlspecialchars($error);
                            ?>
                        </li>

                    <?php endforeach; ?>

                </ul>

            </div>

        <?php endif; ?>


        <!-- =================================================
             STEP 1
        ================================================== -->

        <?php if ($step == 'email'): ?>

            <form
                method="POST"
                action="forgot-password.php"
            >

                <div class="mb-3">

                    <label class="form-label">
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Enter your registered email"
                        value="<?php
                        echo htmlspecialchars(
                            $_POST['email'] ?? ''
                        );
                        ?>"
                        required
                    >

                </div>


                <button
                    type="submit"
                    name="check_email"
                    class="btn forgot-btn w-100"
                >
                    Continue
                </button>

            </form>


        <!-- =================================================
             STEP 2
        ================================================== -->

        <?php else: ?>

            <form
                method="POST"
                action="forgot-password.php?step=reset"
            >

                <div class="mb-3">

                    <label class="form-label">
                        New Password
                    </label>

                    <input
                        type="password"
                        name="new_password"
                        class="form-control"
                        placeholder="Enter new password"
                        minlength="6"
                        required
                    >

                </div>


                <div class="mb-4">

                    <label class="form-label">
                        Confirm New Password
                    </label>

                    <input
                        type="password"
                        name="confirm_password"
                        class="form-control"
                        placeholder="Confirm new password"
                        minlength="6"
                        required
                    >

                </div>


                <button
                    type="submit"
                    name="reset_password"
                    class="btn forgot-btn w-100"
                >
                    Reset Password
                </button>

            </form>

        <?php endif; ?>


        <!-- =================================================
             BACK TO LOGIN
        ================================================== -->

        <div class="text-center mt-4">

            <a
                href="login.php"
                class="back-login"
            >
                <i class="bi bi-arrow-left"></i>
                Back to Login
            </a>

        </div>

    </div>

</div>


<?php

include 'includes/footer.php';

?>