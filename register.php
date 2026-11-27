<?php
include 'config/db.php';
include 'includes/functions.php';

if (isUserLoggedIn()) {
    header("Location: index.php");
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $first_name = sanitize($conn, $_POST['first_name']);
    $last_name = sanitize($conn, $_POST['last_name']);
    $email = sanitize($conn, $_POST['email']);
    $phone = sanitize($conn, $_POST['phone']);

    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    $full_name = trim($first_name . " " . $last_name);


    /* =========================
       VALIDATION
    ========================= */

    if (empty($first_name)) {
        $errors[] = "First name is required.";
    }

    if (empty($last_name)) {
        $errors[] = "Last name is required.";
    }

    if (empty($email) || !isValidEmail($email)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (empty($phone) || !isValidPhone($phone)) {
        $errors[] = "Please enter a valid 10-digit phone number.";
    }

    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters long.";
    }

    if ($password !== $confirm_password) {
        $errors[] = "Password and Confirm Password do not match.";
    }


    /* =========================
       CHECK EMAIL
    ========================= */

    if (empty($errors)) {

        $check_sql = "SELECT user_id
                      FROM users
                      WHERE email = ?";

        $stmt = $conn->prepare($check_sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows > 0) {

            $errors[] = "This email is already registered. Please login.";
        }

        $stmt->close();
    }


    /* =========================
       INSERT USER
    ========================= */

    if (empty($errors)) {

        $hashed_password = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $insert_sql = "INSERT INTO users
                       (full_name, email, phone, password)
                       VALUES (?, ?, ?, ?)";

        $stmt = $conn->prepare($insert_sql);

        $stmt->bind_param(
            "ssss",
            $full_name,
            $email,
            $phone,
            $hashed_password
        );

        if ($stmt->execute()) {

            setMessage(
                'success',
                'Registration successful! Please login.'
            );

            header("Location: login.php");
            exit;

        } else {

            $errors[] = "Something went wrong. Please try again.";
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

    <title>Create Account | 360 Degree Cafe</title>

    <!-- Bootstrap Icons -->

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <!-- Register CSS -->

    <link
        rel="stylesheet"
        href="/360degree/assets/css/register.css"
    >

</head>

<body>

<div class="register-page">


    <!-- =========================
         BACK TO HOME
    ========================== -->

    <a href="index.php" class="back-home">

        <i class="bi bi-arrow-left"></i>

        Back to Home

    </a>


    <div class="register-wrapper">


        <!-- =========================
             LEFT IMAGE
        ========================== -->

        <div class="register-image">

            <img
                src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1200&q=90"
                alt="360 Degree Cafe"
            >

            <div class="register-image-overlay"></div>


            <div class="register-brand">

                <div class="brand-icon">

                    <i class="bi bi-cup-hot-fill"></i>

                </div>

                <h2>
                    360 Degree Cafe
                </h2>

                <p>
                    A cozy place for coffee,
                    <br>
                    food & beautiful moments.
                </p>

            </div>


            <div class="register-image-bottom">

                <i class="bi bi-heart-fill"></i>

                Made for coffee lovers

            </div>

        </div>


        <!-- =========================
             RIGHT FORM
        ========================== -->

        <div class="register-content">

            <div class="register-box">


                <!-- HEADING -->

                <div class="register-heading">

                    <span>
                        Join us today
                    </span>

                    <h1>
                        Create Account
                    </h1>

                    <p>
                        Create your account and enjoy
                        your cafe experience.
                    </p>

                </div>


                <!-- ERRORS -->

                <?php if (!empty($errors)) { ?>

                    <div class="register-error">

                        <i class="bi bi-exclamation-circle-fill"></i>

                        <div>

                            <?php foreach ($errors as $error) { ?>

                                <div>
                                    <?php echo htmlspecialchars($error); ?>
                                </div>

                            <?php } ?>

                        </div>

                    </div>

                <?php } ?>


                <!-- FORM -->

                <form
                    method="POST"
                    action="register.php"
                >


                    <!-- FIRST + LAST NAME -->

                    <div class="form-row">

                        <div class="form-group">

                            <label>
                                First Name
                            </label>

                            <div class="register-input">

                                <i class="bi bi-person"></i>

                                <input
                                    type="text"
                                    name="first_name"
                                    placeholder="First name"
                                    value="<?php
                                        echo isset($_POST['first_name'])
                                        ? htmlspecialchars($_POST['first_name'])
                                        : '';
                                    ?>"
                                    required
                                >

                            </div>

                        </div>


                        <div class="form-group">

                            <label>
                                Last Name
                            </label>

                            <div class="register-input">

                                <i class="bi bi-person"></i>

                                <input
                                    type="text"
                                    name="last_name"
                                    placeholder="Last name"
                                    value="<?php
                                        echo isset($_POST['last_name'])
                                        ? htmlspecialchars($_POST['last_name'])
                                        : '';
                                    ?>"
                                    required
                                >

                            </div>

                        </div>

                    </div>


                    <!-- EMAIL + PHONE -->

                    <div class="form-row">

                        <div class="form-group">

                            <label>
                                Email Address
                            </label>

                            <div class="register-input">

                                <i class="bi bi-envelope"></i>

                                <input
                                    type="email"
                                    name="email"
                                    placeholder="Enter email"
                                    value="<?php
                                        echo isset($_POST['email'])
                                        ? htmlspecialchars($_POST['email'])
                                        : '';
                                    ?>"
                                    required
                                >

                            </div>

                        </div>


                        <div class="form-group">

                            <label>
                                Phone Number
                            </label>

                            <div class="register-input">

                                <i class="bi bi-telephone"></i>

                                <input
                                    type="text"
                                    name="phone"
                                    placeholder="10-digit number"
                                    maxlength="10"
                                    value="<?php
                                        echo isset($_POST['phone'])
                                        ? htmlspecialchars($_POST['phone'])
                                        : '';
                                    ?>"
                                    required
                                >

                            </div>

                        </div>

                    </div>


                    <!-- PASSWORD + CONFIRM PASSWORD -->

                    <div class="form-row">

                        <div class="form-group">

                            <label>
                                Password
                            </label>

                            <div class="register-input password-input">

                                <i class="bi bi-lock"></i>

                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    placeholder="Minimum 6 characters"
                                    required
                                >

                                <button
                                    type="button"
                                    class="password-toggle"
                                    onclick="togglePassword('password','eye1')"
                                >

                                    <i
                                        class="bi bi-eye"
                                        id="eye1"
                                    ></i>

                                </button>

                            </div>

                        </div>


                        <div class="form-group">

                            <label>
                                Confirm Password
                            </label>

                            <div class="register-input password-input">

                                <i class="bi bi-shield-lock"></i>

                                <input
                                    type="password"
                                    name="confirm_password"
                                    id="confirm_password"
                                    placeholder="Repeat password"
                                    required
                                >

                                <button
                                    type="button"
                                    class="password-toggle"
                                    onclick="togglePassword('confirm_password','eye2')"
                                >

                                    <i
                                        class="bi bi-eye"
                                        id="eye2"
                                    ></i>

                                </button>

                            </div>

                        </div>

                    </div>


                    <!-- CREATE BUTTON -->

                    <button
                        type="submit"
                        class="create-button"
                    >

                        <span>
                            Create Account
                        </span>

                        <i class="bi bi-arrow-right"></i>

                    </button>


                </form>


                <!-- LOGIN LINK -->

                <div class="login-link">

                    <span>
                        Already have an account?
                    </span>

                    <a href="login.php">
                        Login here
                    </a>

                </div>


                <!-- SMALL TEXT -->

                <div class="register-footer">

                    <i class="bi bi-cup-hot"></i>

                    Your table is waiting for you.

                </div>

            </div>

        </div>

    </div>

</div>


<script>

function togglePassword(inputId, iconId) {

    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);

    if (input.type === "password") {

        input.type = "text";

        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");

    } else {

        input.type = "password";

        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
    }
}

</script>

</body>

</html>