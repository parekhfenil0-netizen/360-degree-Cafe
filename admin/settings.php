<?php
include '../config/db.php';
include '../includes/functions.php';
requireAdminLogin();

// ---------- CHECK SETTINGS ROW ----------
$check = $conn->query("SELECT * FROM site_settings LIMIT 1");

if ($check->num_rows == 0) {
    $conn->query("INSERT INTO site_settings (site_name) VALUES ('360 Degree Cafe')");
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $site_name     = sanitize($conn, $_POST['site_name']);
    $contact_email = sanitize($conn, $_POST['contact_email']);
    $contact_phone = sanitize($conn, $_POST['contact_phone']);
    $address       = sanitize($conn, $_POST['address']);
    $opening_time  = sanitize($conn, $_POST['opening_time']);
    $closing_time  = sanitize($conn, $_POST['closing_time']);

    // ---------- VALIDATION ----------
    if (empty($site_name)) {
        $errors[] = "Site name is required.";
    }

    if (!empty($contact_email) && !isValidEmail($contact_email)) {
        $errors[] = "Please enter a valid email.";
    }

    // ---------- LOGO UPLOAD ----------
    $logo_name = null;

    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {

        $allowed = ['jpg', 'jpeg', 'png'];

        $ext = strtolower(
            pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION)
        );

        if (in_array($ext, $allowed)) {

            $logo_name = "logo_" . time() . "." . $ext;

            $upload_path = '../assets/images/' . $logo_name;

            if (!move_uploaded_file(
                $_FILES['logo']['tmp_name'],
                $upload_path
            )) {
                $errors[] = "Unable to upload logo.";
            }

        } else {
            $errors[] = "Only JPG, JPEG and PNG images are allowed.";
        }
    }

    // ---------- UPDATE SETTINGS ----------
    if (empty($errors)) {

        if ($logo_name) {

            $sql = "UPDATE site_settings
                    SET site_name=?,
                        logo=?,
                        contact_email=?,
                        contact_phone=?,
                        address=?,
                        opening_time=?,
                        closing_time=?";

            $stmt = $conn->prepare($sql);

            $stmt->bind_param(
                "sssssss",
                $site_name,
                $logo_name,
                $contact_email,
                $contact_phone,
                $address,
                $opening_time,
                $closing_time
            );

        } else {

            $sql = "UPDATE site_settings
                    SET site_name=?,
                        contact_email=?,
                        contact_phone=?,
                        address=?,
                        opening_time=?,
                        closing_time=?";

            $stmt = $conn->prepare($sql);

            $stmt->bind_param(
                "ssssss",
                $site_name,
                $contact_email,
                $contact_phone,
                $address,
                $opening_time,
                $closing_time
            );
        }

        $stmt->execute();

        setMessage('success', 'Settings updated successfully.');

        header("Location: settings.php");
        exit;
    }
}

// ---------- GET SETTINGS ----------
$settings = $conn->query(
    "SELECT * FROM site_settings LIMIT 1"
)->fetch_assoc();

include '../includes/admin-header.php';
?>

<style>

/* ================= SETTINGS PAGE ================= */

.settings-page {
    width: 100%;
    animation: settingsFade .4s ease;
}

@keyframes settingsFade {
    from {
        opacity: 0;
        transform: translateY(8px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ================= HEADING ================= */

.settings-heading {
    text-align: center;
    margin-bottom: 25px;
}

.settings-heading h2 {
    font-family: "DM Serif Display", serif;
    font-size: 32px;
    color: #3b2418;
    margin: 0 0 6px;
}

.settings-heading p {
    margin: 0;
    color: #8b7668;
    font-size: 14px;
}

/* ================= CENTER CARD ================= */

.settings-card-wrapper {
    width: 100%;
    display: flex;
    justify-content: center;
}

.settings-card {
    width: 100%;
    max-width: 720px;
    background: #ffffff;
    border: 1px solid #eadfd6;
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(71, 45, 31, .07);
}

/* ================= SECTION ================= */

.settings-section {
    margin-bottom: 28px;
}

.settings-section:last-of-type {
    margin-bottom: 24px;
}

.section-title {
    display: flex;
    align-items: center;
    gap: 11px;
    padding-bottom: 13px;
    margin-bottom: 20px;
    border-bottom: 1px solid #eee4dc;
}

.section-title-icon {
    width: 39px;
    height: 39px;
    border-radius: 11px;
    background: #f5e8dc;
    color: #8b5b39;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
}

.section-title h5 {
    margin: 0;
    color: #432b1e;
    font-size: 15px;
    font-weight: 700;
}

.section-title small {
    display: block;
    margin-top: 2px;
    color: #9b877a;
    font-size: 11px;
}

/* ================= LOGO ================= */

.logo-area {
    width: 100%;
    text-align: center;
    margin-bottom: 24px;
}

.logo-preview-box {
    width: 120px;
    height: 120px;
    margin: 0 auto;
    border-radius: 20px;
    background: #fffaf7;
    border: 1px solid #e3d4c8;
    padding: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 22px rgba(71, 45, 31, .08);
    transition: .25s ease;
}

.logo-preview-box:hover {
    transform: translateY(-3px);
    box-shadow: 0 13px 28px rgba(71, 45, 31, .13);
}

.logo-preview {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 15px;
}

.logo-text {
    margin-top: 10px;
    color: #8b7668;
    font-size: 12px;
}

/* ================= FORM ================= */

.settings-card .form-label {
    color: #51382b;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 7px;
}

.settings-card .form-control {
    min-height: 44px;
    border: 1px solid #dfd2c8;
    border-radius: 10px;
    background: #fffdfb;
    color: #432b1e;
    font-size: 13px;
    transition: .2s ease;
}

.settings-card textarea.form-control {
    min-height: 90px;
    resize: vertical;
}

.settings-card .form-control:focus {
    border-color: #b88a5a;
    box-shadow: 0 0 0 3px rgba(184, 138, 90, .12);
    background: #ffffff;
}

.settings-card input[type="file"] {
    padding-top: 9px;
}

.input-hint {
    color: #9a8679;
    font-size: 11px;
    margin-top: 5px;
}

/* ================= ERROR ================= */

.settings-error {
    width: 100%;
    max-width: 720px;
    margin: 0 auto 20px;
    background: #fff2f0;
    border: 1px solid #f0cbc5;
    border-radius: 12px;
    padding: 13px 16px;
    color: #9b3f34;
    font-size: 13px;
}

.settings-error ul {
    padding-left: 20px;
    margin: 0;
}

.settings-error li {
    margin-bottom: 3px;
}

.settings-error li:last-child {
    margin-bottom: 0;
}

/* ================= SAVE BUTTON ================= */

.save-settings-btn {
    width: 100%;
    height: 47px;
    border: 0;
    border-radius: 11px;
    background: #3d281d;
    color: #ffffff;
    font-size: 13px;
    font-weight: 700;
    transition: .25s ease;
}

.save-settings-btn:hover {
    background: #b47a45;
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(180, 122, 69, .22);
}

/* ================= NOTE ================= */

.settings-note {
    margin-top: 17px;
    padding: 13px 15px;
    border-radius: 11px;
    background: #fcf7f2;
    border: 1px solid #eee1d7;
    color: #806b5e;
    font-size: 11px;
    line-height: 1.6;
    text-align: center;
}

.settings-note i {
    color: #9a653f;
    margin-right: 5px;
}

/* ================= RESPONSIVE ================= */

@media (max-width: 767px) {

    .settings-heading h2 {
        font-size: 27px;
    }

    .settings-heading p {
        font-size: 13px;
    }

    .settings-card {
        padding: 20px;
        border-radius: 16px;
    }

    .logo-preview-box {
        width: 100px;
        height: 100px;
    }

}

</style>


<div class="settings-page">

    <!-- PAGE HEADING -->
    <div class="settings-heading">

        <h2>Site Settings</h2>

        <p>
            Manage your café website information and contact details.
        </p>

    </div>


    <!-- ERROR -->
    <?php if (!empty($errors)): ?>

        <div class="settings-error">

            <ul>

                <?php foreach ($errors as $e): ?>

                    <li>
                        <?php echo htmlspecialchars($e); ?>
                    </li>

                <?php endforeach; ?>

            </ul>

        </div>

    <?php endif; ?>


    <!-- CENTER CARD -->
    <div class="settings-card-wrapper">

        <div class="settings-card">

            <form
                method="POST"
                action="settings.php"
                enctype="multipart/form-data"
            >

                <!-- ================= WEBSITE INFORMATION ================= -->

                <div class="settings-section">

                    <div class="section-title">

                        <div class="section-title-icon">
                            <i class="bi bi-shop"></i>
                        </div>

                        <div>
                            <h5>Website Information</h5>
                            <small>Basic café website details</small>
                        </div>

                    </div>


                    <!-- LOGO -->
                    <div class="logo-area">

                        <div class="logo-preview-box">

                            <img
                                id="logoPreview"
                                src="<?php
                                echo !empty($settings['logo'])
                                    ? '../assets/images/' . htmlspecialchars($settings['logo'])
                                    : '../assets/images/no-image.png';
                                ?>"
                                class="logo-preview"
                                alt="Website Logo"
                            >

                        </div>

                        <div class="logo-text">
                            Current Website Logo
                        </div>

                    </div>


                    <!-- SITE NAME -->
                    <div class="mb-3">

                        <label class="form-label">
                            Site Name
                        </label>

                        <input
                            type="text"
                            name="site_name"
                            class="form-control"
                            value="<?php
                            echo htmlspecialchars(
                                $settings['site_name'] ?? ''
                            );
                            ?>"
                            placeholder="Enter site name"
                            required
                        >

                    </div>


                    <!-- LOGO UPLOAD -->
                    <div class="mb-3">

                        <label class="form-label">
                            Website Logo
                        </label>

                        <input
                            type="file"
                            name="logo"
                            id="logoInput"
                            class="form-control"
                            accept=".jpg,.jpeg,.png"
                        >

                        <div class="input-hint">
                            Recommended format: JPG, JPEG or PNG.
                        </div>

                    </div>

                </div>


                <!-- ================= CONTACT INFORMATION ================= -->

                <div class="settings-section">

                    <div class="section-title">

                        <div class="section-title-icon">
                            <i class="bi bi-telephone"></i>
                        </div>

                        <div>
                            <h5>Contact Information</h5>
                            <small>Customer contact details</small>
                        </div>

                    </div>


                    <!-- EMAIL -->
                    <div class="mb-3">

                        <label class="form-label">
                            Contact Email
                        </label>

                        <input
                            type="email"
                            name="contact_email"
                            class="form-control"
                            value="<?php
                            echo htmlspecialchars(
                                $settings['contact_email'] ?? ''
                            );
                            ?>"
                            placeholder="example@email.com"
                        >

                    </div>


                    <!-- PHONE -->
                    <div class="mb-3">

                        <label class="form-label">
                            Contact Phone
                        </label>

                        <input
                            type="text"
                            name="contact_phone"
                            class="form-control"
                            value="<?php
                            echo htmlspecialchars(
                                $settings['contact_phone'] ?? ''
                            );
                            ?>"
                            placeholder="Enter contact number"
                        >

                    </div>


                    <!-- ADDRESS -->
                    <div class="mb-3">

                        <label class="form-label">
                            Café Address
                        </label>

                        <textarea
                            name="address"
                            class="form-control"
                            rows="3"
                            placeholder="Enter café address"
                        ><?php
                        echo htmlspecialchars(
                            $settings['address'] ?? ''
                        );
                        ?></textarea>

                    </div>

                </div>


                <!-- ================= BUSINESS HOURS ================= -->

                <div class="settings-section">

                    <div class="section-title">

                        <div class="section-title-icon">
                            <i class="bi bi-clock"></i>
                        </div>

                        <div>
                            <h5>Business Hours</h5>
                            <small>Set café opening and closing time</small>
                        </div>

                    </div>


                    <div class="row">

                        <!-- OPENING TIME -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Opening Time
                            </label>

                            <input
                                type="time"
                                name="opening_time"
                                class="form-control"
                                value="<?php
                                echo htmlspecialchars(
                                    $settings['opening_time'] ?? ''
                                );
                                ?>"
                            >

                        </div>


                        <!-- CLOSING TIME -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Closing Time
                            </label>

                            <input
                                type="time"
                                name="closing_time"
                                class="form-control"
                                value="<?php
                                echo htmlspecialchars(
                                    $settings['closing_time'] ?? ''
                                );
                                ?>"
                            >

                        </div>

                    </div>

                </div>


                <!-- SAVE BUTTON -->
                <button
                    type="submit"
                    class="save-settings-btn"
                >
                    <i class="bi bi-check2-circle me-1"></i>
                    Save Settings
                </button>


                <!-- NOTE -->
                <div class="settings-note">

                    <i class="bi bi-info-circle"></i>

                    These settings are used for your café website
                    information, contact details and business hours.

                </div>

            </form>

        </div>

    </div>

</div>


<script>

document.getElementById("logoInput").addEventListener("change", function(event) {

    const file = event.target.files[0];

    if (file) {

        const reader = new FileReader();

        reader.onload = function(e) {

            document.getElementById("logoPreview").src =
                e.target.result;

        };

        reader.readAsDataURL(file);

    }

});

</script>


<?php include '../includes/admin-footer.php'; ?>