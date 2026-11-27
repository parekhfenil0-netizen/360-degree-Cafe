<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

requireUserLogin();

$user_id = $_SESSION['user_id'];
$error = '';

/* ================= PROFILE UPDATE ================= */

if (isset($_POST['update_profile'])) {

    $full_name = sanitize($conn, $_POST['full_name']);
    $phone     = sanitize($conn, $_POST['phone']);
    $address   = sanitize($conn, $_POST['address']);
    $city      = sanitize($conn, $_POST['city']);
    $pincode   = sanitize($conn, $_POST['pincode']);

    if (empty($full_name)) {

        $error = "Full name is required.";

    } elseif (strlen($full_name) < 2) {

        $error = "Full name must contain at least 2 characters.";

    } elseif (!preg_match("/^[a-zA-Z ]+$/", $full_name)) {

        $error = "Name can contain only letters and spaces.";

    } elseif (empty($phone)) {

        $error = "Phone number is required.";

    } elseif (!preg_match("/^[6-9][0-9]{9}$/", $phone)) {

        $error = "Enter a valid 10-digit Indian mobile number.";

    } elseif (!empty($pincode) && !preg_match("/^[0-9]{6}$/", $pincode)) {

        $error = "Pincode must contain exactly 6 digits.";
    }


    /* ================= IMAGE UPLOAD ================= */

    $profile_image = null;

    if (
        empty($error) &&
        isset($_FILES['profile_image']) &&
        $_FILES['profile_image']['error'] != UPLOAD_ERR_NO_FILE
    ) {

        if ($_FILES['profile_image']['error'] !== UPLOAD_ERR_OK) {

            $error = "There was an error uploading the image.";

        } else {

            $file_name = $_FILES['profile_image']['name'];
            $file_tmp  = $_FILES['profile_image']['tmp_name'];
            $file_size = $_FILES['profile_image']['size'];

            $allowed_types = ['jpg', 'jpeg', 'png'];

            $extension = strtolower(
                pathinfo($file_name, PATHINFO_EXTENSION)
            );


            if (!in_array($extension, $allowed_types)) {

                $error = "Only JPG, JPEG and PNG images are allowed.";

            } elseif ($file_size > 2 * 1024 * 1024) {

                $error = "Image size must be less than 2 MB.";

            } elseif (!getimagesize($file_tmp)) {

                $error = "Please select a valid image file.";

            } else {

                $upload_dir = 'uploads/profile-images/';

                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }

                $new_name =
                    'profile_' .
                    $user_id .
                    '_' .
                    time() .
                    '.' .
                    $extension;

                $upload_path = $upload_dir . $new_name;


                if (move_uploaded_file($file_tmp, $upload_path)) {

                    $profile_image = $new_name;

                } else {

                    $error = "Unable to upload profile image.";
                }
            }
        }
    }


    /* ================= DATABASE UPDATE ================= */

    if (empty($error)) {

        if ($profile_image !== null) {

            $sql = "UPDATE users
                    SET full_name = ?,
                        phone = ?,
                        address = ?,
                        city = ?,
                        pincode = ?,
                        profile_image = ?
                    WHERE user_id = ?";

            $stmt = $conn->prepare($sql);

            $stmt->bind_param(
                "ssssssi",
                $full_name,
                $phone,
                $address,
                $city,
                $pincode,
                $profile_image,
                $user_id
            );

        } else {

            $sql = "UPDATE users
                    SET full_name = ?,
                        phone = ?,
                        address = ?,
                        city = ?,
                        pincode = ?
                    WHERE user_id = ?";

            $stmt = $conn->prepare($sql);

            $stmt->bind_param(
                "sssssi",
                $full_name,
                $phone,
                $address,
                $city,
                $pincode,
                $user_id
            );
        }


        if ($stmt->execute()) {

            /* Update navbar name */

            $_SESSION['user_name'] = $full_name;


            /* Toast message */

            $_SESSION['profile_toast'] = [
                'type' => 'success',
                'title' => 'Profile Updated Successfully!',
                'message' => 'Your profile changes have been saved.'
            ];

            $stmt->close();

            header("Location: profile.php");
            exit;

        } else {

            $error = "Unable to update profile.";
        }

        $stmt->close();
    }
}


/* ================= PASSWORD UPDATE ================= */

if (isset($_POST['change_password'])) {

    $current_password = $_POST['current_password'] ?? '';
    $new_password     = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';


    if (
        empty($current_password) ||
        empty($new_password) ||
        empty($confirm_password)
    ) {

        $error = "All password fields are required.";

    } elseif (strlen($new_password) < 6) {

        $error = "New password must contain at least 6 characters.";

    } elseif ($new_password !== $confirm_password) {

        $error = "New password and confirm password do not match.";

    } else {

        /* Get current password */

        $sql = "SELECT password FROM users WHERE user_id = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param("i", $user_id);

        $stmt->execute();

        $result = $stmt->get_result();

        $user_password = $result->fetch_assoc();

        $stmt->close();


        if (
            !$user_password ||
            !password_verify(
                $current_password,
                $user_password['password']
            )
        ) {

            $error = "Current password is incorrect.";

        } else {

            $hashed_password = password_hash(
                $new_password,
                PASSWORD_DEFAULT
            );


            $sql = "UPDATE users
                    SET password = ?
                    WHERE user_id = ?";

            $stmt = $conn->prepare($sql);

            $stmt->bind_param(
                "si",
                $hashed_password,
                $user_id
            );


            if ($stmt->execute()) {

                $_SESSION['profile_toast'] = [
                    'type' => 'success',
                    'title' => 'Password Updated Successfully!',
                    'message' => 'Your password has been changed successfully.'
                ];

                $stmt->close();

                header("Location: profile.php");
                exit;

            } else {

                $error = "Unable to change password.";
            }

            $stmt->close();
        }
    }
}


/* ================= GET USER ================= */

$sql = "SELECT * FROM users WHERE user_id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $user_id);

$stmt->execute();

$result = $stmt->get_result();

$user = $result->fetch_assoc();

$stmt->close();


if (!$user) {

    header("Location: /360degree/login.php?logout=1");
    exit;
}


include 'includes/header.php';
?>


<style>

/* =====================================================
   PROFILE PAGE
===================================================== */

.profile-page {
    padding: 35px 0 65px;
    background: #f8f3ec;
    min-height: calc(100vh - 100px);
}


/* =====================================================
   TOAST
===================================================== */

.profile-toast {
    position: fixed;
    top: 88px;
    right: 25px;
    z-index: 99999;

    width: 350px;
    max-width: calc(100% - 30px);

    display: flex;
    align-items: center;
    gap: 13px;

    padding: 15px 16px;

    background: #ffffff;

    border: 1px solid #eadfd3;
    border-left: 5px solid #5a3522;

    border-radius: 13px;

    box-shadow: 0 14px 40px rgba(60, 35, 20, 0.20);

    animation: toastIn 0.45s ease;
}

.profile-toast.hide {
    animation: toastOut 0.35s ease forwards;
}

.toast-icon {
    width: 40px;
    height: 40px;

    flex-shrink: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 50%;

    background: #eaf6ed;
    color: #28733b;

    font-size: 20px;
}

.toast-content {
    flex: 1;

    display: flex;
    flex-direction: column;
    gap: 3px;
}

.toast-content strong {
    color: #4b2e1f;
    font-size: 14px;
    font-weight: 700;
}

.toast-content span {
    color: #8a7769;
    font-size: 11px;
}

.toast-close {
    border: none;
    background: transparent;

    color: #8a7769;

    font-size: 20px;

    cursor: pointer;

    padding: 2px;
}

.toast-close:hover {
    color: #4b2e1f;
}

@keyframes toastIn {

    from {
        opacity: 0;
        transform: translateX(60px);
    }

    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes toastOut {

    from {
        opacity: 1;
        transform: translateX(0);
    }

    to {
        opacity: 0;
        transform: translateX(60px);
    }
}


/* =====================================================
   HEADING
===================================================== */

.profile-heading {
    text-align: center;
    margin-bottom: 30px;
}

.profile-heading h1 {
    font-family: "DM Serif Display", serif;
    color: #4b2e1f;
    font-size: 40px;
    margin: 0 0 7px;
}

.profile-heading p {
    color: #806b5d;
    margin: 0;
    font-size: 14px;
}


/* =====================================================
   ERROR
===================================================== */

.profile-error {
    max-width: 1050px;
    margin: 0 auto 22px;

    padding: 13px 17px;

    border-radius: 10px;

    background: #fff0f0;
    color: #a12626;

    border: 1px solid #efc1c1;

    font-size: 14px;
    font-weight: 500;
}


/* =====================================================
   GRID
===================================================== */

.profile-grid {
    max-width: 1050px;
    margin: auto;

    display: grid;
    grid-template-columns: 1.35fr 1fr;

    gap: 24px;
}


/* =====================================================
   CARD
===================================================== */

.profile-card {
    background: #ffffff;

    border: 1px solid #eadfd3;

    border-radius: 18px;

    padding: 27px;

    box-shadow: 0 10px 30px rgba(75, 46, 31, 0.09);
}


/* =====================================================
   CARD TITLE
===================================================== */

.profile-card-title {
    display: flex;
    align-items: center;

    gap: 10px;

    margin-bottom: 23px;
}

.profile-card-title i {
    width: 38px;
    height: 38px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 50%;

    background: #f1dfc2;

    color: #704525;

    font-size: 17px;
}

.profile-card-title h3 {
    margin: 0;

    color: #4b2e1f;

    font-size: 19px;
    font-weight: 700;
}


/* =====================================================
   PROFILE IMAGE
===================================================== */

.profile-image-area {
    text-align: center;

    margin-bottom: 22px;
}

.profile-preview {
    width: 105px;
    height: 105px;

    object-fit: cover;

    border-radius: 50%;

    border: 4px solid #c89b5b;

    padding: 3px;

    background: #ffffff;

    box-shadow: 0 7px 20px rgba(75, 46, 31, 0.14);
}

.profile-default-icon {
    width: 105px;
    height: 105px;

    border-radius: 50%;

    border: 4px solid #c89b5b;

    background: #f3e8dc;

    color: #7b4f2c;

    display: inline-flex;

    align-items: center;
    justify-content: center;

    font-size: 43px;

    box-shadow: 0 7px 20px rgba(75, 46, 31, 0.14);
}

.profile-name {
    margin: 11px 0 0;

    color: #4b2e1f;

    font-size: 19px;

    font-weight: 700;
}

.profile-image-note {
    color: #8c7b6e;

    font-size: 12px;

    margin-top: 4px;
}


/* =====================================================
   FORM
===================================================== */

.form-group {
    margin-bottom: 16px;
}

.form-label {
    display: block;

    color: #4b2e1f;

    font-size: 13px;

    font-weight: 600;

    margin-bottom: 7px;
}

.profile-input {
    width: 100%;

    border: 1px solid #ded1c5;

    border-radius: 9px;

    padding: 10px 12px;

    font-size: 13px;

    color: #3f3027;

    background: #ffffff;

    outline: none;

    transition: 0.2s;
}

.profile-input:focus {
    border-color: #b57a3b;

    box-shadow:
        0 0 0 3px rgba(181, 122, 59, 0.11);
}

.profile-input[readonly] {
    background: #f1ece7;

    color: #82756c;

    cursor: not-allowed;
}

textarea.profile-input {
    resize: vertical;

    min-height: 85px;
}


/* =====================================================
   FILE INPUT
===================================================== */

input[type="file"].profile-input {
    padding: 8px;

    background: #faf7f3;
}

input[type="file"].profile-input::file-selector-button {
    border: none;

    background: #5a3522;

    color: #ffffff;

    padding: 7px 11px;

    border-radius: 7px;

    margin-right: 9px;

    cursor: pointer;

    font-size: 12px;
}


/* =====================================================
   BUTTON
===================================================== */

.profile-button {
    width: 100%;

    border: none;

    border-radius: 9px;

    padding: 11px 16px;

    background: #5a3522;

    color: #ffffff;

    font-weight: 600;

    font-size: 13px;

    cursor: pointer;

    transition: 0.25s;
}

.profile-button:hover {
    background: #3f2417;

    color: #ffffff;

    transform: translateY(-1px);
}


/* =====================================================
   PASSWORD NOTE
===================================================== */

.password-note {
    background: #faf5ef;

    border: 1px solid #eadfd3;

    border-radius: 9px;

    padding: 11px 12px;

    margin-bottom: 19px;

    color: #806b5d;

    font-size: 12px;

    line-height: 1.5;
}


/* =====================================================
   BOTTOM LINKS
===================================================== */

.profile-bottom-links {
    max-width: 1050px;

    margin: 22px auto 0;

    display: flex;

    justify-content: center;

    gap: 10px;

    flex-wrap: wrap;
}

.profile-bottom-links a {
    text-decoration: none;

    padding: 9px 16px;

    border-radius: 8px;

    border: 1px solid #d7c5b5;

    color: #5a3522;

    background: #ffffff;

    font-size: 12px;

    font-weight: 600;

    transition: 0.2s;
}

.profile-bottom-links a:hover {
    background: #5a3522;

    color: #ffffff;

    border-color: #5a3522;
}


/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 850px) {

    .profile-grid {
        grid-template-columns: 1fr;

        padding: 0 15px;
    }

    .profile-bottom-links {
        margin-left: 15px;
        margin-right: 15px;
    }
}


@media (max-width: 576px) {

    .profile-page {
        padding-top: 25px;
    }

    .profile-heading h1 {
        font-size: 32px;
    }

    .profile-card {
        padding: 20px;

        border-radius: 15px;
    }

    .profile-grid {
        gap: 17px;
    }

    .profile-toast {
        top: 75px;

        left: 15px;
        right: 15px;

        width: auto;
        max-width: none;
    }
}

</style>


<!-- =====================================================
     SUCCESS TOAST
===================================================== -->

<?php if (isset($_SESSION['profile_toast'])): ?>

    <div
        id="profileToast"
        class="profile-toast"
    >

        <div class="toast-icon">

            <i class="bi bi-check-lg"></i>

        </div>


        <div class="toast-content">

            <strong>
                <?php
                echo htmlspecialchars(
                    $_SESSION['profile_toast']['title']
                );
                ?>
            </strong>

            <span>
                <?php
                echo htmlspecialchars(
                    $_SESSION['profile_toast']['message']
                );
                ?>
            </span>

        </div>


        <button
            type="button"
            class="toast-close"
            onclick="closeProfileToast()"
        >

            <i class="bi bi-x"></i>

        </button>

    </div>


    <?php unset($_SESSION['profile_toast']); ?>

<?php endif; ?>


<!-- =====================================================
     PROFILE PAGE
===================================================== -->

<div class="profile-page">

    <div class="container">


        <!-- ================= HEADING ================= -->

        <div class="profile-heading">

            <h1>My Profile</h1>

            <p>
                Manage your personal information and account settings
            </p>

        </div>


        <!-- ================= ERROR ================= -->

        <?php if (!empty($error)): ?>

            <div class="profile-error">

                <i class="bi bi-exclamation-circle me-2"></i>

                <?php echo htmlspecialchars($error); ?>

            </div>

        <?php endif; ?>


        <div class="profile-grid">


            <!-- =================================================
                 PERSONAL INFORMATION
            ================================================== -->

            <div class="profile-card">

                <div class="profile-card-title">

                    <i class="bi bi-person-fill"></i>

                    <h3>Personal Information</h3>

                </div>


                <form
                    method="POST"
                    enctype="multipart/form-data"
                    id="profileForm"
                >


                    <!-- ================= IMAGE ================= -->

                    <div class="profile-image-area">

                        <?php if (!empty($user['profile_image'])): ?>

                            <img
                                id="profilePreview"
                                src="uploads/profile-images/<?php echo htmlspecialchars($user['profile_image']); ?>"
                                class="profile-preview"
                                alt="Profile Image"
                            >

                            <div
                                id="defaultProfileIcon"
                                class="profile-default-icon"
                                style="display:none;"
                            >

                                <i class="bi bi-person-fill"></i>

                            </div>

                        <?php else: ?>

                            <div
                                id="defaultProfileIcon"
                                class="profile-default-icon"
                            >

                                <i class="bi bi-person-fill"></i>

                            </div>

                            <img
                                id="profilePreview"
                                src=""
                                class="profile-preview"
                                alt="Profile Preview"
                                style="display:none;"
                            >

                        <?php endif; ?>


                        <h4 class="profile-name">

                            <?php
                            echo htmlspecialchars(
                                $user['full_name']
                            );
                            ?>

                        </h4>


                        <div class="profile-image-note">

                            JPG, JPEG or PNG • Maximum 2 MB

                        </div>

                    </div>


                    <!-- ================= IMAGE SELECT ================= -->

                    <div class="form-group">

                        <label class="form-label">
                            Profile Image
                        </label>

                        <input
                            type="file"
                            name="profile_image"
                            id="profileImage"
                            class="profile-input"
                            accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                        >

                    </div>


                    <!-- ================= NAME ================= -->

                    <div class="form-group">

                        <label class="form-label">
                            Full Name *
                        </label>

                        <input
                            type="text"
                            name="full_name"
                            id="fullName"
                            class="profile-input"
                            value="<?php echo htmlspecialchars($user['full_name']); ?>"
                            required
                            minlength="2"
                            pattern="[A-Za-z ]+"
                            title="Name can contain only letters and spaces."
                        >

                    </div>


                    <!-- ================= EMAIL ================= -->

                    <div class="form-group">

                        <label class="form-label">
                            Email Address
                        </label>

                        <input
                            type="email"
                            class="profile-input"
                            value="<?php echo htmlspecialchars($user['email']); ?>"
                            readonly
                        >

                    </div>


                    <!-- ================= PHONE ================= -->

                    <div class="form-group">

                        <label class="form-label">
                            Phone Number *
                        </label>

                        <input
                            type="tel"
                            name="phone"
                            id="phone"
                            class="profile-input"
                            value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>"
                            required
                            maxlength="10"
                            pattern="[6-9][0-9]{9}"
                            title="Enter a valid 10-digit Indian mobile number."
                        >

                    </div>


                    <!-- ================= ADDRESS ================= -->

                    <div class="form-group">

                        <label class="form-label">
                            Address
                        </label>

                        <textarea
                            name="address"
                            class="profile-input"
                            placeholder="Enter your address"
                        ><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>

                    </div>


                    <!-- ================= CITY / PINCODE ================= -->

                    <div class="row">

                        <div class="col-md-6">

                            <div class="form-group">

                                <label class="form-label">
                                    City
                                </label>

                                <input
                                    type="text"
                                    name="city"
                                    class="profile-input"
                                    value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>"
                                >

                            </div>

                        </div>


                        <div class="col-md-6">

                            <div class="form-group">

                                <label class="form-label">
                                    Pincode
                                </label>

                                <input
                                    type="text"
                                    name="pincode"
                                    id="pincode"
                                    class="profile-input"
                                    value="<?php echo htmlspecialchars($user['pincode'] ?? ''); ?>"
                                    maxlength="6"
                                    pattern="[0-9]{6}"
                                    title="Pincode must contain exactly 6 digits."
                                >

                            </div>

                        </div>

                    </div>


                    <!-- ================= SAVE ================= -->

                    <button
                        type="submit"
                        name="update_profile"
                        class="profile-button"
                    >

                        <i class="bi bi-check-circle me-2"></i>

                        Save Changes

                    </button>

                </form>

            </div>


            <!-- =================================================
                 PASSWORD
            ================================================== -->

            <div class="profile-card">

                <div class="profile-card-title">

                    <i class="bi bi-shield-lock-fill"></i>

                    <h3>Change Password</h3>

                </div>


                <div class="password-note">

                    <i class="bi bi-info-circle me-1"></i>

                    Keep your password secure and do not share it
                    with anyone.

                </div>


                <form
                    method="POST"
                    id="passwordForm"
                >


                    <!-- CURRENT PASSWORD -->

                    <div class="form-group">

                        <label class="form-label">
                            Current Password *
                        </label>

                        <input
                            type="password"
                            name="current_password"
                            class="profile-input"
                            required
                        >

                    </div>


                    <!-- NEW PASSWORD -->

                    <div class="form-group">

                        <label class="form-label">
                            New Password *
                        </label>

                        <input
                            type="password"
                            name="new_password"
                            id="newPassword"
                            class="profile-input"
                            required
                            minlength="6"
                            title="Password must contain at least 6 characters."
                        >

                    </div>


                    <!-- CONFIRM PASSWORD -->

                    <div class="form-group">

                        <label class="form-label">
                            Confirm New Password *
                        </label>

                        <input
                            type="password"
                            name="confirm_password"
                            id="confirmPassword"
                            class="profile-input"
                            required
                            minlength="6"
                        >

                    </div>


                    <!-- CHANGE PASSWORD -->

                    <button
                        type="submit"
                        name="change_password"
                        class="profile-button"
                    >

                        <i class="bi bi-key-fill me-2"></i>

                        Change Password

                    </button>

                </form>

            </div>

        </div>


        <!-- ================= BOTTOM LINKS ================= -->

        <div class="profile-bottom-links">

            <a href="my-orders.php">

                <i class="bi bi-bag-check me-1"></i>

                My Orders

            </a>


            <a href="menu.php">

                <i class="bi bi-cup-hot me-1"></i>

                Browse Menu

            </a>

        </div>

    </div>

</div>


<script>

/* =====================================================
   LIVE IMAGE PREVIEW
===================================================== */

const profileImage =
    document.getElementById("profileImage");

if (profileImage) {

    profileImage.addEventListener("change", function () {

        const file = this.files[0];

        if (!file) {
            return;
        }


        const allowedTypes = [
            "image/jpeg",
            "image/png"
        ];


        if (!allowedTypes.includes(file.type)) {

            alert(
                "Only JPG, JPEG and PNG images are allowed."
            );

            this.value = "";

            return;
        }


        if (file.size > 2 * 1024 * 1024) {

            alert(
                "Image size must be less than 2 MB."
            );

            this.value = "";

            return;
        }


        const reader = new FileReader();


        reader.onload = function (event) {

            const preview =
                document.getElementById("profilePreview");

            const defaultIcon =
                document.getElementById("defaultProfileIcon");


            preview.src = event.target.result;

            preview.style.display = "inline-block";


            if (defaultIcon) {

                defaultIcon.style.display = "none";
            }

        };


        reader.readAsDataURL(file);

    });
}


/* =====================================================
   PHONE ONLY NUMBERS
===================================================== */

const phoneInput =
    document.getElementById("phone");

if (phoneInput) {

    phoneInput.addEventListener("input", function () {

        this.value = this.value
            .replace(/[^0-9]/g, '')
            .slice(0, 10);

    });
}


/* =====================================================
   PINCODE ONLY NUMBERS
===================================================== */

const pincodeInput =
    document.getElementById("pincode");

if (pincodeInput) {

    pincodeInput.addEventListener("input", function () {

        this.value = this.value
            .replace(/[^0-9]/g, '')
            .slice(0, 6);

    });
}


/* =====================================================
   PASSWORD MATCH
===================================================== */

const passwordForm =
    document.getElementById("passwordForm");

if (passwordForm) {

    passwordForm.addEventListener("submit", function (event) {

        const newPassword =
            document.getElementById("newPassword").value;

        const confirmPassword =
            document.getElementById("confirmPassword").value;


        if (newPassword !== confirmPassword) {

            event.preventDefault();

            alert(
                "New password and confirm password do not match."
            );

        }

    });
}


/* =====================================================
   CLOSE TOAST
===================================================== */

function closeProfileToast() {

    const toast =
        document.getElementById("profileToast");

    if (toast) {

        toast.classList.add("hide");

        setTimeout(function () {

            toast.remove();

        }, 350);
    }
}


/* =====================================================
   AUTO CLOSE TOAST
===================================================== */

const profileToast =
    document.getElementById("profileToast");

if (profileToast) {

    setTimeout(function () {

        closeProfileToast();

    }, 4000);
}

</script>


<?php include 'includes/footer.php'; ?>