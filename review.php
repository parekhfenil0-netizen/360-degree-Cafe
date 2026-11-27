<?php

include 'config/db.php';
include 'includes/functions.php';

requireUserLogin();

$user_id = $_SESSION['user_id'];

$errors = [];
$success = false;

$order_id = isset($_GET['order_id'])
    ? (int)$_GET['order_id']
    : 0;


// =====================================================
// ORDER CHECK
// =====================================================

$order = null;

if ($order_id > 0) {

    $order_sql = "SELECT *
                  FROM orders
                  WHERE order_id = ?
                  AND user_id = ?";

    $stmt = $conn->prepare($order_sql);
    $stmt->bind_param(
        "ii",
        $order_id,
        $user_id
    );

    $stmt->execute();

    $order_result = $stmt->get_result();

    if ($order_result->num_rows > 0) {

        $order = $order_result->fetch_assoc();

    } else {

        header("Location: my-orders.php");
        exit;
    }
}


// =====================================================
// ONLY DELIVERED ORDER CAN BE REVIEWED
// =====================================================

if ($order && $order['order_status'] != 'delivered') {

    header("Location: my-orders.php");
    exit;
}


// =====================================================
// CHECK ALREADY REVIEWED
// =====================================================

if ($order_id > 0) {

    $check_review_sql = "SELECT review_id
                         FROM reviews
                         WHERE user_id = ?
                         AND order_id = ?
                         LIMIT 1";

    $stmt = $conn->prepare($check_review_sql);

    $stmt->bind_param(
        "ii",
        $user_id,
        $order_id
    );

    $stmt->execute();

    $review_result = $stmt->get_result();

    if ($review_result->num_rows > 0) {

        header("Location: my-orders.php");
        exit;
    }
}


// =====================================================
// FORM SUBMIT
// =====================================================

if ($_SERVER['REQUEST_METHOD'] == 'POST') {


    $rating = isset($_POST['rating'])
        ? (int)$_POST['rating']
        : 0;


    $comment = sanitize(
        $conn,
        $_POST['comment'] ?? ''
    );


    $order_id_post = isset($_POST['order_id'])
        ? (int)$_POST['order_id']
        : 0;


    // =================================================
    // VALIDATION
    // =================================================

    if ($rating < 1 || $rating > 5) {

        $errors[] =
            "Please select a rating between 1 and 5.";
    }


    if (empty($comment)) {

        $errors[] =
            "Please write your feedback.";
    }


    if ($order_id_post <= 0) {

        $errors[] =
            "Invalid order.";
    }


    // =================================================
    // VERIFY ORDER AGAIN
    // =================================================

    if (empty($errors)) {

        $verify_sql = "SELECT order_id
                       FROM orders
                       WHERE order_id = ?
                       AND user_id = ?
                       AND order_status = 'delivered'";

        $stmt = $conn->prepare($verify_sql);

        $stmt->bind_param(
            "ii",
            $order_id_post,
            $user_id
        );

        $stmt->execute();

        $verify_result = $stmt->get_result();


        if ($verify_result->num_rows == 0) {

            $errors[] =
                "You can review only your delivered orders.";
        }
    }


    // =================================================
    // DUPLICATE REVIEW CHECK
    // =================================================

    if (empty($errors)) {

        $duplicate_sql = "SELECT review_id
                          FROM reviews
                          WHERE user_id = ?
                          AND order_id = ?
                          LIMIT 1";

        $stmt = $conn->prepare($duplicate_sql);

        $stmt->bind_param(
            "ii",
            $user_id,
            $order_id_post
        );

        $stmt->execute();

        $duplicate_result = $stmt->get_result();


        if ($duplicate_result->num_rows > 0) {

            $errors[] =
                "You have already reviewed this order.";
        }
    }


    // =================================================
    // INSERT REVIEW
    // =================================================

    if (empty($errors)) {

        $sql = "INSERT INTO reviews
                (
                    user_id,
                    order_id,
                    rating,
                    comment
                )
                VALUES (?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "iiis",
            $user_id,
            $order_id_post,
            $rating,
            $comment
        );


        if ($stmt->execute()) {

            $success = true;

        } else {

            $errors[] =
                "Unable to submit your review. Please try again.";
        }
    }
}


include 'includes/header.php';

?>


<style>

/* =====================================================
   REVIEW PAGE
===================================================== */

.review-page {
    min-height: 78vh;
    padding: 55px 0 75px;
    background: #f8f4ee;
}


/* =====================================================
   MAIN WRAPPER
===================================================== */

.review-wrapper {
    max-width: 650px;
    margin: 0 auto;
}


/* =====================================================
   HEADING
===================================================== */

.review-heading {
    text-align: center;
    margin-bottom: 30px;
}

.review-icon {
    width: 75px;
    height: 75px;
    margin: 0 auto 18px;
    border-radius: 50%;
    background: #f3e4d1;
    color: #b48757;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    box-shadow: 0 8px 20px rgba(75, 46, 32, .08);
}

.review-heading h1 {
    margin: 0;
    font-family: "DM Serif Display", serif;
    font-size: 38px;
    color: #3b2418;
}

.review-heading p {
    margin: 8px 0 0;
    color: #806f64;
    font-size: 14px;
}


/* =====================================================
   REVIEW CARD
===================================================== */

.review-card {
    background: #fff;
    border: 1px solid #eadfd4;
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 15px 40px rgba(70, 42, 26, .09);
}


/* =====================================================
   ORDER INFO
===================================================== */

.review-order-info {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 15px 17px;
    margin-bottom: 25px;
    background: #faf7f3;
    border: 1px solid #eee3d8;
    border-radius: 12px;
}

.review-order-label {
    color: #806f64;
    font-size: 12px;
}

.review-order-number {
    margin-top: 3px;
    color: #4b2e20;
    font-size: 15px;
    font-weight: 700;
}

.delivered-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 10px;
    border-radius: 20px;
    background: #e5f3e8;
    color: #28733d;
    font-size: 11px;
    font-weight: 600;
}


/* =====================================================
   FORM
===================================================== */

.review-label {
    display: block;
    margin-bottom: 9px;
    color: #49362b;
    font-size: 14px;
    font-weight: 600;
}

.review-select,
.review-textarea {
    width: 100%;
    border: 1px solid #dfd2c6;
    border-radius: 10px;
    background: #fff;
    color: #49362b;
    font-size: 14px;
    padding: 11px 13px;
    outline: none;
    transition: .25s ease;
}

.review-select:focus,
.review-textarea:focus {
    border-color: #b48757;
    box-shadow: 0 0 0 3px rgba(180, 135, 87, .12);
}

.review-textarea {
    resize: vertical;
    min-height: 130px;
}


/* =====================================================
   RATING
===================================================== */

.rating-box {
    margin-bottom: 23px;
}

.rating-options {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.rating-option {
    position: relative;
}

.rating-option input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.rating-option label {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 9px 13px;
    border: 1px solid #dfd2c6;
    border-radius: 9px;
    color: #806f64;
    background: #fff;
    font-size: 13px;
    cursor: pointer;
    transition: .25s ease;
}

.rating-option label:hover {
    border-color: #b48757;
    background: #faf7f3;
}

.rating-option input:checked + label {
    background: #4b2e20;
    border-color: #4b2e20;
    color: #fff;
}

.rating-option label i {
    color: #c69b63;
}

.rating-option input:checked + label i {
    color: #f2c47c;
}


/* =====================================================
   TEXTAREA AREA
===================================================== */

.comment-box {
    margin-bottom: 25px;
}


/* =====================================================
   SUBMIT BUTTON
===================================================== */

.submit-review-btn {
    width: 100%;
    border: none;
    border-radius: 10px;
    background: #4b2e20;
    color: #fff;
    padding: 12px 18px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: .25s ease;
}

.submit-review-btn:hover {
    background: #c69b63;
    transform: translateY(-2px);
}

.submit-review-btn i {
    margin-right: 6px;
}


/* =====================================================
   SUCCESS
===================================================== */

.review-success {
    text-align: center;
    padding: 10px 0 5px;
}

.success-circle {
    width: 65px;
    height: 65px;
    margin: 0 auto 15px;
    border-radius: 50%;
    background: #e5f3e8;
    color: #28733d;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 29px;
}

.review-success h2 {
    margin: 0 0 8px;
    font-family: "DM Serif Display", serif;
    color: #3b2418;
    font-size: 28px;
}

.review-success p {
    margin: 0 0 22px;
    color: #806f64;
    font-size: 14px;
}

.back-orders-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 10px 17px;
    border-radius: 9px;
    background: #4b2e20;
    color: #fff;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: .25s ease;
}

.back-orders-btn:hover {
    background: #c69b63;
    color: #fff;
    transform: translateY(-2px);
}


/* =====================================================
   ERROR
===================================================== */

.review-error {
    margin-bottom: 20px;
    border-radius: 10px;
    font-size: 13px;
}


/* =====================================================
   MOBILE
===================================================== */

@media (max-width: 600px) {

    .review-page {
        padding: 35px 15px 55px;
    }

    .review-heading h1 {
        font-size: 31px;
    }

    .review-card {
        padding: 22px 18px;
        border-radius: 15px;
    }

    .review-order-info {
        align-items: flex-start;
    }

    .rating-options {
        gap: 6px;
    }

    .rating-option label {
        padding: 8px 10px;
        font-size: 12px;
    }

}

</style>


<div class="review-page">

    <div class="container">

        <div class="review-wrapper">


            <!-- =================================================
                 HEADING
            ================================================== -->

            <div class="review-heading">

                <div class="review-icon">

                    <i class="bi bi-star-fill"></i>

                </div>


                <h1>
                    Share Your Experience
                </h1>


                <p>
                    Your feedback helps us make every café experience better.
                </p>

            </div>


            <!-- =================================================
                 CARD
            ================================================== -->

            <div class="review-card">


                <?php if ($success): ?>


                    <!-- SUCCESS -->

                    <div class="review-success">

                        <div class="success-circle">

                            <i class="bi bi-check-lg"></i>

                        </div>


                        <h2>
                            Thank You!
                        </h2>


                        <p>
                            Your review has been submitted successfully.
                            We really appreciate your feedback.
                        </p>


                        <a
                            href="my-orders.php"
                            class="back-orders-btn"
                        >

                            <i class="bi bi-bag-check-fill"></i>

                            Back to My Orders

                        </a>

                    </div>


                <?php else: ?>


                    <!-- =================================================
                         ERROR
                    ================================================== -->

                    <?php if (!empty($errors)): ?>

                        <div class="alert alert-danger review-error">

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
                         ORDER INFO
                    ================================================== -->

                    <?php if ($order): ?>

                        <div class="review-order-info">

                            <div>

                                <div class="review-order-label">
                                    Reviewing Order
                                </div>

                                <div class="review-order-number">

                                    #<?php
                                    echo $order['order_id'];
                                    ?>

                                </div>

                            </div>


                            <div class="delivered-badge">

                                <i class="bi bi-check-circle-fill"></i>

                                Delivered

                            </div>

                        </div>

                    <?php endif; ?>


                    <!-- =================================================
                         FORM
                    ================================================== -->

                    <form
                        method="POST"
                        action="review.php<?php
                        echo $order_id
                            ? '?order_id=' . $order_id
                            : '';
                        ?>"
                    >


                        <input
                            type="hidden"
                            name="order_id"
                            value="<?php echo $order_id; ?>"
                        >


                        <!-- RATING -->

                        <div class="rating-box">

                            <label class="review-label">

                                How was your experience?

                            </label>


                            <div class="rating-options">


                                <div class="rating-option">

                                    <input
                                        type="radio"
                                        name="rating"
                                        value="5"
                                        id="rating5"
                                        required
                                    >

                                    <label for="rating5">

                                        <i class="bi bi-star-fill"></i>

                                        5 Excellent

                                    </label>

                                </div>


                                <div class="rating-option">

                                    <input
                                        type="radio"
                                        name="rating"
                                        value="4"
                                        id="rating4"
                                    >

                                    <label for="rating4">

                                        <i class="bi bi-star-fill"></i>

                                        4 Good

                                    </label>

                                </div>


                                <div class="rating-option">

                                    <input
                                        type="radio"
                                        name="rating"
                                        value="3"
                                        id="rating3"
                                    >

                                    <label for="rating3">

                                        <i class="bi bi-star-fill"></i>

                                        3 Average

                                    </label>

                                </div>


                                <div class="rating-option">

                                    <input
                                        type="radio"
                                        name="rating"
                                        value="2"
                                        id="rating2"
                                    >

                                    <label for="rating2">

                                        <i class="bi bi-star-fill"></i>

                                        2 Poor

                                    </label>

                                </div>


                                <div class="rating-option">

                                    <input
                                        type="radio"
                                        name="rating"
                                        value="1"
                                        id="rating1"
                                    >

                                    <label for="rating1">

                                        <i class="bi bi-star-fill"></i>

                                        1 Bad

                                    </label>

                                </div>


                            </div>

                        </div>


                        <!-- COMMENT -->

                        <div class="comment-box">

                            <label
                                for="comment"
                                class="review-label"
                            >

                                Your Feedback

                            </label>


                            <textarea
                                name="comment"
                                id="comment"
                                class="review-textarea"
                                rows="5"
                                placeholder="Tell us about your food, service and overall experience..."
                                required
                            ><?php
                            echo htmlspecialchars(
                                $_POST['comment'] ?? ''
                            );
                            ?></textarea>

                        </div>


                        <!-- SUBMIT -->

                        <button
                            type="submit"
                            class="submit-review-btn"
                        >

                            <i class="bi bi-send-fill"></i>

                            Submit Review

                        </button>


                    </form>


                <?php endif; ?>


            </div>

        </div>

    </div>

</div>


<?php include 'includes/footer.php'; ?>