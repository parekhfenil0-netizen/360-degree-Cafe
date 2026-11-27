<?php
include 'config/db.php';
include 'includes/functions.php';

requireUserLogin();
$user_id = $_SESSION['user_id'];

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $reservation_date = sanitize($conn, $_POST['reservation_date']);
    $reservation_time = sanitize($conn, $_POST['reservation_time']);
    $guests           = (int)$_POST['guests'];
    $table_number     = isset($_POST['table_number']) && $_POST['table_number'] !== ''
                        ? (int)$_POST['table_number']
                        : 0;

    // ---------- VALIDATIONS ----------

    if (empty($reservation_date)) {
        $errors[] = "Please select a date.";
    } elseif (strtotime($reservation_date) < strtotime(date('Y-m-d'))) {
        $errors[] = "Please select a valid future date.";
    }

    if (empty($reservation_time)) {
        $errors[] = "Please select a time.";
    }

    if ($guests < 1 || $guests > 20) {
        $errors[] = "Guests must be between 1 and 20.";
    }

    if (empty($errors)) {

        $sql = "INSERT INTO reservations 
                (user_id, table_number, reservation_date, reservation_time, guests) 
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "iissi",
            $user_id,
            $table_number,
            $reservation_date,
            $reservation_time,
            $guests
        );

        $stmt->execute();

        $success = true;
    }
}

include 'includes/header.php';
?>

<style>

.reservation-page {
    background: #faf7f2;
    min-height: 78vh;
    padding: 45px 0 65px;
}

/* ================= HERO ================= */

.reservation-hero {
    background:
        linear-gradient(rgba(59, 36, 24, .78), rgba(59, 36, 24, .78)),
        url("assets/images/about_cafe.jpeg") center/cover no-repeat;
    border-radius: 24px;
    padding: 55px 35px;
    text-align: center;
    color: #fff;
    margin-bottom: 35px;
}

.reservation-hero .small-title {
    color: #e4bd82;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
    margin-bottom: 10px;
}

.reservation-hero h1 {
    font-family: "DM Serif Display", serif;
    font-size: 44px;
    margin-bottom: 10px;
}

.reservation-hero p {
    max-width: 600px;
    margin: auto;
    color: #f3e9df;
    font-size: 14px;
    line-height: 1.7;
}

/* ================= MAIN ================= */

.reservation-wrapper {
    max-width: 1050px;
    margin: auto;
    display: grid;
    grid-template-columns: .85fr 1.15fr;
    gap: 25px;
    align-items: stretch;
}

/* ================= LEFT INFO ================= */

.reservation-info-card {
    background: #4b2e21;
    border-radius: 20px;
    padding: 30px;
    color: #fff;
    position: relative;
    overflow: hidden;
}

.reservation-info-card::after {
    content: "";
    position: absolute;
    width: 180px;
    height: 180px;
    border: 1px solid rgba(255,255,255,.08);
    border-radius: 50%;
    right: -70px;
    bottom: -70px;
}

.info-icon {
    width: 58px;
    height: 58px;
    background: #e4bd82;
    color: #4b2e21;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 25px;
    margin-bottom: 22px;
}

.reservation-info-card h2 {
    font-family: "DM Serif Display", serif;
    font-size: 29px;
    margin-bottom: 12px;
}

.reservation-info-card > p {
    color: #eaded5;
    font-size: 13px;
    line-height: 1.7;
    margin-bottom: 25px;
}

.info-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.info-item {
    display: flex;
    align-items: center;
    gap: 12px;
}

.info-item i {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    background: rgba(228,189,130,.15);
    color: #e4bd82;
    display: flex;
    align-items: center;
    justify-content: center;
}

.info-item span {
    font-size: 12px;
    color: #eaded5;
}

/* ================= FORM CARD ================= */

.reservation-form-card {
    background: #fff;
    border: 1px solid #eadfd5;
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 12px 35px rgba(59,36,24,.08);
}

.form-heading {
    margin-bottom: 24px;
}

.form-heading h2 {
    font-family: "DM Serif Display", serif;
    color: #3b2418;
    font-size: 29px;
    margin-bottom: 5px;
}

.form-heading p {
    color: #907d70;
    font-size: 13px;
    margin: 0;
}

/* ================= FORM ================= */

.reservation-form .form-label {
    color: #4b2e21;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 7px;
}

.input-group-custom {
    position: relative;
}

.input-group-custom i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #9b806c;
    z-index: 2;
}

.reservation-form .form-control {
    height: 48px;
    border: 1px solid #e3d6cb;
    border-radius: 10px;
    background: #fdfbf8;
    padding-left: 42px;
    font-size: 13px;
    color: #3b2418;
    box-shadow: none;
}

.reservation-form .form-control:focus {
    border-color: #b98a59;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(185,138,89,.10);
}

.reservation-form .form-control::placeholder {
    color: #b2a198;
}

.form-note {
    font-size: 11px;
    color: #9b8a7e;
    margin-top: 6px;
}

/* ================= BUTTON ================= */

.reserve-button {
    width: 100%;
    border: none;
    height: 50px;
    border-radius: 10px;
    background: #4b2e21;
    color: #fff;
    font-size: 14px;
    font-weight: 600;
    margin-top: 8px;
    transition: .25s;
}

.reserve-button:hover {
    background: #c0925d;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(75,46,33,.18);
}

/* ================= ALERT ================= */

.reservation-alert {
    max-width: 1050px;
    margin: 0 auto 22px;
    border-radius: 12px;
    padding: 14px 18px;
    font-size: 13px;
}

.success-alert {
    background: #edf7ef;
    border: 1px solid #cce5d0;
    color: #276637;
}

.error-alert {
    background: #fff1f0;
    border: 1px solid #f0c9c5;
    color: #9b3027;
}

.error-alert ul {
    padding-left: 18px;
    margin: 0;
}

/* ================= BOTTOM NOTE ================= */

.reservation-bottom {
    max-width: 1050px;
    margin: 25px auto 0;
    display: flex;
    justify-content: center;
    gap: 25px;
    flex-wrap: wrap;
}

.bottom-feature {
    color: #7d6b5e;
    font-size: 12px;
}

.bottom-feature i {
    color: #b98a59;
    margin-right: 5px;
}

/* ================= RESPONSIVE ================= */

@media (max-width: 850px) {

    .reservation-wrapper {
        grid-template-columns: 1fr;
    }

    .reservation-info-card {
        padding: 25px;
    }

    .reservation-hero {
        padding: 45px 25px;
    }

    .reservation-hero h1 {
        font-size: 36px;
    }
}

@media (max-width: 576px) {

    .reservation-page {
        padding: 25px 0 45px;
    }

    .reservation-hero {
        border-radius: 16px;
        padding: 38px 18px;
    }

    .reservation-hero h1 {
        font-size: 31px;
    }

    .reservation-hero p {
        font-size: 12px;
    }

    .reservation-info-card,
    .reservation-form-card {
        padding: 22px;
        border-radius: 16px;
    }

    .reservation-form .row {
        row-gap: 0;
    }

    .reservation-form .col-6 {
        width: 100%;
    }

    .form-heading h2 {
        font-size: 26px;
    }
}

</style>

<div class="reservation-page">

    <div class="container">

        <!-- HERO -->

        <div class="reservation-hero">

            <div class="small-title">
                360 Degree Cafe
            </div>

            <h1>Reserve Your Table</h1>

            <p>
                Plan your perfect café experience. Choose your preferred
                date, time and number of guests and leave the rest to us.
            </p>

        </div>

        <!-- SUCCESS -->

        <?php if ($success): ?>

            <div class="reservation-alert success-alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                Your table reservation request has been submitted successfully!
                We will confirm it shortly.
            </div>

        <?php endif; ?>

        <!-- ERRORS -->

        <?php if (!empty($errors)): ?>

            <div class="reservation-alert error-alert">

                <strong>
                    <i class="bi bi-exclamation-circle me-2"></i>
                    Please fix the following:
                </strong>

                <ul class="mt-2">

                    <?php foreach ($errors as $error): ?>

                        <li><?php echo $error; ?></li>

                    <?php endforeach; ?>

                </ul>

            </div>

        <?php endif; ?>


        <div class="reservation-wrapper">

            <!-- LEFT -->

            <div class="reservation-info-card">

                <div class="info-icon">
                    <i class="bi bi-cup-hot-fill"></i>
                </div>

                <h2>A Table Made For You</h2>

                <p>
                    Whether it's a casual coffee, family dinner or a special
                    evening, reserve your favourite spot at 360 Degree Cafe.
                </p>

                <div class="info-list">

                    <div class="info-item">
                        <i class="bi bi-clock-fill"></i>
                        <span>Flexible reservation timings</span>
                    </div>

                    <div class="info-item">
                        <i class="bi bi-people-fill"></i>
                        <span>Reservations for 1 to 20 guests</span>
                    </div>

                    <div class="info-item">
                        <i class="bi bi-grid-3x3-gap-fill"></i>
                        <span>Choose your preferred table</span>
                    </div>

                    <div class="info-item">
                        <i class="bi bi-stars"></i>
                        <span>Comfortable café atmosphere</span>
                    </div>

                </div>

            </div>


            <!-- RIGHT FORM -->

            <div class="reservation-form-card">

                <div class="form-heading">

                    <h2>Book a Table</h2>

                    <p>
                        Fill in the details below to request your reservation.
                    </p>

                </div>


                <form
                    method="POST"
                    action="reservation.php"
                    class="reservation-form"
                >

                    <div class="row">

                        <!-- DATE -->

                        <div class="col-6 mb-3">

                            <label class="form-label">
                                Reservation Date
                            </label>

                            <div class="input-group-custom">

                                <i class="bi bi-calendar3"></i>

                                <input
                                    type="date"
                                    name="reservation_date"
                                    class="form-control"
                                    min="<?php echo date('Y-m-d'); ?>"
                                    required
                                >

                            </div>

                        </div>


                        <!-- TIME -->

                        <div class="col-6 mb-3">

                            <label class="form-label">
                                Reservation Time
                            </label>

                            <div class="input-group-custom">

                                <i class="bi bi-clock"></i>

                                <input
                                    type="time"
                                    name="reservation_time"
                                    class="form-control"
                                    required
                                >

                            </div>

                        </div>


                        <!-- GUESTS -->

                        <div class="col-6 mb-3">

                            <label class="form-label">
                                Number of Guests
                            </label>

                            <div class="input-group-custom">

                                <i class="bi bi-people"></i>

                                <input
                                    type="number"
                                    name="guests"
                                    class="form-control"
                                    min="1"
                                    max="20"
                                    value="2"
                                    required
                                >

                            </div>

                            <div class="form-note">
                                Maximum 20 guests
                            </div>

                        </div>


                        <!-- TABLE -->

                        <div class="col-6 mb-3">

                            <label class="form-label">
                                Preferred Table
                            </label>

                            <div class="input-group-custom">

                                <i class="bi bi-grid-3x3-gap"></i>

                                <input
                                    type="number"
                                    name="table_number"
                                    class="form-control"
                                    min="1"
                                    placeholder="Optional"
                                >

                            </div>

                            <div class="form-note">
                                Leave blank for any table
                            </div>

                        </div>

                    </div>


                    <button
                        type="submit"
                        class="reserve-button"
                    >
                        <i class="bi bi-calendar-check me-2"></i>
                        Reserve My Table
                    </button>

                </form>

            </div>

        </div>


        <!-- BOTTOM FEATURES -->

        <div class="reservation-bottom">

            <div class="bottom-feature">
                <i class="bi bi-check-circle-fill"></i>
                Easy Booking
            </div>

            <div class="bottom-feature">
                <i class="bi bi-shield-check"></i>
                Secure Reservation
            </div>

            <div class="bottom-feature">
                <i class="bi bi-cup-hot-fill"></i>
                Enjoy Your Visit
            </div>

        </div>

    </div>

</div>

<?php include 'includes/footer.php'; ?>