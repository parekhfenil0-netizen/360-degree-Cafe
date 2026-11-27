<?php
include '../config/db.php';
include '../includes/functions.php';
requireAdminLogin();

if (isset($_GET['delete'])) {

    $id = (int)$_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM reviews WHERE review_id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $_SESSION['review_toast'] = 'Review deleted successfully.';
    } else {
        $_SESSION['review_toast'] = 'Unable to delete review.';
    }

    $stmt->close();

    header("Location: reviews.php");
    exit;
}


/* ==================== FETCH REVIEWS ==================== */

$sql = "SELECT r.*, u.full_name
        FROM reviews r
        JOIN users u ON r.user_id = u.user_id
        ORDER BY r.created_at DESC";

$reviews = $conn->query($sql);


/* ==================== STATS ==================== */

$totalReviews = 0;
$totalRating = 0;
$fiveStar = 0;
$fourStar = 0;
$threeStar = 0;
$twoStar = 0;
$oneStar = 0;

while ($row = $reviews->fetch_assoc()) {

    $totalReviews++;
    $totalRating += (int)$row['rating'];

    switch ((int)$row['rating']) {

        case 5:
            $fiveStar++;
            break;

        case 4:
            $fourStar++;
            break;

        case 3:
            $threeStar++;
            break;

        case 2:
            $twoStar++;
            break;

        case 1:
            $oneStar++;
            break;
    }
}

$reviews->data_seek(0);

$averageRating = $totalReviews > 0
    ? round($totalRating / $totalReviews, 1)
    : 0;


include '../includes/admin-header.php';
?>

<style>

/* ==================== PAGE ==================== */

.review-page {
    width: 100%;
}


/* ==================== HEADER ==================== */

.review-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 25px;
}

.review-title h1 {
    margin: 0;
    font-family: 'DM Serif Display', serif;
    font-size: 30px;
    color: #4b2e1f;
}

.review-title p {
    margin: 6px 0 0;
    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    color: #8d7b70;
}


/* ==================== STATS ==================== */

.review-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    margin-bottom: 22px;
}

.review-stat {
    background: #fff;
    border: 1px solid #eadfd5;
    border-radius: 14px;
    padding: 17px;
    display: flex;
    align-items: center;
    gap: 12px;
    transition: 0.25s ease;
}

.review-stat:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 22px rgba(75, 46, 31, 0.08);
    border-color: #d8c4b3;
}

.review-stat-icon {
    width: 43px;
    height: 43px;
    border-radius: 11px;
    background: #f8eee5;
    color: #8b5e3c;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.review-stat-icon i {
    font-size: 18px;
}

.review-stat small {
    display: block;
    font-family: 'Poppins', sans-serif;
    font-size: 9px;
    color: #9a8980;
    margin-bottom: 2px;
}

.review-stat strong {
    display: block;
    font-family: 'Poppins', sans-serif;
    font-size: 19px;
    color: #4b2e1f;
}


/* ==================== RATING ==================== */

.average-rating {
    display: flex;
    align-items: center;
    gap: 5px;
}

.average-rating i {
    color: #c38b36;
    font-size: 14px;
}

.average-rating span {
    font-size: 19px;
    font-weight: 700;
    color: #4b2e1f;
}


/* ==================== TABLE CARD ==================== */

.review-table-card {
    background: #fff;
    border: 1px solid #eadfd5;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(75, 46, 31, 0.05);
}

.review-table-header {
    padding: 17px 20px;
    border-bottom: 1px solid #eee3da;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.review-table-header h3 {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    font-weight: 600;
    color: #4b2e1f;
}

.review-table-header span {
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    color: #9a8980;
}


/* ==================== TABLE ==================== */

.review-table-wrap {
    width: 100%;
    overflow-x: auto;
}

.review-table {
    width: 100%;
    min-width: 850px;
    border-collapse: collapse;
}

.review-table thead th {
    padding: 13px 18px;
    background: #fcf8f4;
    border-bottom: 1px solid #eadfd5;
    color: #8a7567;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    white-space: nowrap;
}

.review-table tbody td {
    padding: 15px 18px;
    border-bottom: 1px solid #f1e9e3;
    color: #66564c;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    vertical-align: middle;
}

.review-table tbody tr {
    transition: 0.2s ease;
}

.review-table tbody tr:hover {
    background: #fdf9f5;
}

.review-table tbody tr:last-child td {
    border-bottom: none;
}


/* ==================== CUSTOMER ==================== */

.review-customer {
    display: flex;
    align-items: center;
    gap: 10px;
}

.review-avatar {
    width: 37px;
    height: 37px;
    border-radius: 50%;
    background: #f2e5d8;
    color: #8b5e3c;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    font-weight: 700;
    flex-shrink: 0;
    transition: 0.2s ease;
}

.review-customer:hover .review-avatar {
    background: #8b5e3c;
    color: #fff;
    transform: scale(1.08);
    box-shadow: 0 5px 12px rgba(139, 94, 60, 0.16);
}

.review-customer-name {
    font-size: 12px;
    font-weight: 600;
    color: #4b2e1f;
}


/* ==================== RATING STARS ==================== */

.review-rating {
    display: inline-flex;
    align-items: center;
    gap: 2px;
    padding: 7px 9px;
    background: #fff8e9;
    border: 1px solid #f0dfb9;
    border-radius: 8px;
    transition: 0.2s ease;
}

.review-rating:hover {
    background: #f7ead0;
    transform: translateY(-2px);
}

.review-rating i {
    color: #c38b36;
    font-size: 12px;
}

.review-rating-number {
    margin-left: 4px;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    font-weight: 700;
    color: #795a27;
}


/* ==================== COMMENT ==================== */

.review-comment {
    max-width: 430px;
    line-height: 1.6;
    color: #6e5d53;
}

.review-comment i {
    color: #b99d87;
    margin-right: 5px;
}


/* ==================== DATE ==================== */

.review-date {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
    color: #76665d;
}

.review-date i {
    color: #8b5e3c;
    font-size: 12px;
}


/* ==================== ACTION ==================== */

.review-actions {
    display: flex;
    align-items: center;
}

.review-delete-btn {
    height: 36px;
    padding: 0 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    border-radius: 9px;
    border: 1px solid #f1d3d1;
    background: #fdf0ef;
    color: #b94a48;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s ease;
}

.review-delete-btn i {
    font-size: 13px;
}

.review-delete-btn:hover {
    background: #b94a48;
    border-color: #b94a48;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 5px 12px rgba(185, 74, 72, 0.18);
}


/* ==================== EMPTY ==================== */

.review-empty {
    text-align: center;
    padding: 55px 20px !important;
}

.review-empty i {
    display: block;
    font-size: 36px;
    color: #c9b5a5;
    margin-bottom: 10px;
}

.review-empty strong {
    display: block;
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    color: #6d5c52;
    margin-bottom: 4px;
}

.review-empty span {
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    color: #a29288;
}


/* ==================== DELETE MODAL ==================== */

.review-modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(43, 28, 20, 0.55);
    backdrop-filter: blur(4px);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    padding: 20px;
}

.review-modal-overlay.show {
    display: flex;
}

.review-modal {
    width: 100%;
    max-width: 390px;
    background: #fff;
    border-radius: 17px;
    padding: 28px;
    text-align: center;
    box-shadow: 0 20px 60px rgba(43, 28, 20, 0.22);
    animation: reviewModalIn 0.2s ease;
}

@keyframes reviewModalIn {

    from {
        opacity: 0;
        transform: scale(0.94) translateY(8px);
    }

    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }

}

.review-modal-icon {
    width: 58px;
    height: 58px;
    margin: 0 auto 15px;
    border-radius: 50%;
    background: #fdf0ef;
    color: #b94a48;
    display: flex;
    align-items: center;
    justify-content: center;
}

.review-modal-icon i {
    font-size: 23px;
}

.review-modal h3 {
    margin: 0 0 7px;
    font-family: 'DM Serif Display', serif;
    font-size: 23px;
    color: #4b2e1f;
}

.review-modal p {
    margin: 0 auto 22px;
    max-width: 290px;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    line-height: 1.7;
    color: #8d7b70;
}

.review-modal-actions {
    display: flex;
    justify-content: center;
    gap: 10px;
}

.review-modal-cancel,
.review-modal-delete {
    min-width: 105px;
    height: 38px;
    border-radius: 9px;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s ease;
}

.review-modal-cancel {
    background: #f7f2ee;
    border: 1px solid #e4d8cf;
    color: #745f52;
}

.review-modal-cancel:hover {
    background: #eee4dc;
}

.review-modal-delete {
    background: #b94a48;
    border: 1px solid #b94a48;
    color: #fff;
}

.review-modal-delete:hover {
    background: #963b39;
    border-color: #963b39;
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(185, 74, 72, 0.20);
}


/* ==================== TOAST ==================== */

.review-toast {
    position: fixed;
    right: 25px;
    bottom: 25px;
    min-width: 260px;
    max-width: 360px;
    background: #4b2e1f;
    color: #fff;
    padding: 13px 16px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    box-shadow: 0 10px 30px rgba(43, 28, 20, 0.22);
    z-index: 10000;
    animation: reviewToastIn 0.3s ease;
}

.review-toast i {
    font-size: 16px;
    color: #e4c39b;
}

@keyframes reviewToastIn {

    from {
        opacity: 0;
        transform: translateY(15px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }

}


/* ==================== RESPONSIVE ==================== */

@media (max-width: 1050px) {

    .review-stats {
        grid-template-columns: repeat(2, 1fr);
    }

}

@media (max-width: 700px) {

    .review-header {
        align-items: flex-start;
    }

    .review-stats {
        grid-template-columns: 1fr;
    }

    .review-table-header {
        padding: 15px;
    }

    .review-table thead th,
    .review-table tbody td {
        padding: 12px 14px;
    }

    .review-modal {
        padding: 23px 20px;
    }

}

</style>


<div class="review-page">

    <!-- ==================== HEADER ==================== -->

    <div class="review-header">

        <div class="review-title">

            <h1>Reviews</h1>

            <p>
                View and manage customer feedback and ratings.
            </p>

        </div>

    </div>


    <!-- ==================== STATS ==================== -->

    <div class="review-stats">

        <div class="review-stat">

            <div class="review-stat-icon">
                <i class="bi bi-chat-square-text-fill"></i>
            </div>

            <div>

                <small>Total Reviews</small>

                <strong>
                    <?php echo $totalReviews; ?>
                </strong>

            </div>

        </div>


        <div class="review-stat">

            <div class="review-stat-icon">
                <i class="bi bi-star-fill"></i>
            </div>

            <div>

                <small>Average Rating</small>

                <div class="average-rating">

                    <i class="bi bi-star-fill"></i>

                    <span>
                        <?php echo $averageRating; ?>
                    </span>

                </div>

            </div>

        </div>


        <div class="review-stat">

            <div class="review-stat-icon">
                <i class="bi bi-star-fill"></i>
            </div>

            <div>

                <small>5 Star Reviews</small>

                <strong>
                    <?php echo $fiveStar; ?>
                </strong>

            </div>

        </div>


        <div class="review-stat">

            <div class="review-stat-icon">
                <i class="bi bi-heart-fill"></i>
            </div>

            <div>

                <small>4+ Star Reviews</small>

                <strong>
                    <?php echo $fiveStar + $fourStar; ?>
                </strong>

            </div>

        </div>

    </div>


    <!-- ==================== TABLE ==================== -->

    <div class="review-table-card">

        <div class="review-table-header">

            <h3>Customer Reviews</h3>

            <span>
                <?php echo $totalReviews; ?>
                review<?php echo $totalReviews != 1 ? 's' : ''; ?>
            </span>

        </div>


        <div class="review-table-wrap">

            <table class="review-table">

                <thead>

                    <tr>
                        <th>Customer</th>
                        <th>Rating</th>
                        <th>Comment</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>

                </thead>


                <tbody>

                    <?php if ($totalReviews === 0): ?>

                        <tr>

                            <td colspan="5" class="review-empty">

                                <i class="bi bi-chat-square-text"></i>

                                <strong>No reviews found</strong>

                                <span>
                                    Customer reviews will appear here.
                                </span>

                            </td>

                        </tr>

                    <?php else: ?>


                        <?php while ($r = $reviews->fetch_assoc()): ?>

                            <?php

                            $customerName = $r['full_name'];

                            $initial = strtoupper(
                                substr(trim($customerName), 0, 1)
                            );

                            $rating = (int)$r['rating'];

                            ?>

                            <tr>

                                <!-- CUSTOMER -->

                                <td>

                                    <div class="review-customer">

                                        <div class="review-avatar">

                                            <?php echo htmlspecialchars($initial); ?>

                                        </div>

                                        <div class="review-customer-name">

                                            <?php echo htmlspecialchars($customerName); ?>

                                        </div>

                                    </div>

                                </td>


                                <!-- RATING -->

                                <td>

                                    <div class="review-rating">

                                        <?php for ($i = 1; $i <= 5; $i++): ?>

                                            <i class="bi <?php echo $i <= $rating ? 'bi-star-fill' : 'bi-star'; ?>"></i>

                                        <?php endfor; ?>

                                        <span class="review-rating-number">

                                            <?php echo $rating; ?>/5

                                        </span>

                                    </div>

                                </td>


                                <!-- COMMENT -->

                                <td>

                                    <div class="review-comment">

                                        <i class="bi bi-quote"></i>

                                        <?php echo htmlspecialchars($r['comment']); ?>

                                    </div>

                                </td>


                                <!-- DATE -->

                                <td>

                                    <span class="review-date">

                                        <i class="bi bi-calendar3"></i>

                                        <?php echo date('d M Y', strtotime($r['created_at'])); ?>

                                    </span>

                                </td>


                                <!-- ACTION -->

                                <td>

                                    <div class="review-actions">

                                        <button
                                            type="button"
                                            class="review-delete-btn"
                                            onclick="openReviewDeleteModal(<?php echo (int)$r['review_id']; ?>)"
                                        >

                                            <i class="bi bi-trash3-fill"></i>

                                            Delete

                                        </button>

                                    </div>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>


<!-- ==================== DELETE MODAL ==================== -->

<div class="review-modal-overlay" id="reviewDeleteModal">

    <div class="review-modal">

        <div class="review-modal-icon">

            <i class="bi bi-trash3-fill"></i>

        </div>

        <h3>Delete Review?</h3>

        <p>
            Are you sure you want to delete this review?
            This action cannot be undone.
        </p>

        <div class="review-modal-actions">

            <button
                type="button"
                class="review-modal-cancel"
                onclick="closeReviewDeleteModal()"
            >
                Cancel
            </button>

            <button
                type="button"
                class="review-modal-delete"
                onclick="confirmReviewDelete()"
            >
                Delete
            </button>

        </div>

    </div>

</div>


<?php

/* ==================== TOAST ==================== */

if (isset($_SESSION['review_toast'])):

    $reviewToast = $_SESSION['review_toast'];

    unset($_SESSION['review_toast']);

?>

<div class="review-toast" id="reviewToast">

    <i class="bi bi-check-circle-fill"></i>

    <span>
        <?php echo htmlspecialchars($reviewToast); ?>
    </span>

</div>

<script>

setTimeout(function () {

    const toast = document.getElementById('reviewToast');

    if (toast) {

        toast.style.opacity = '0';
        toast.style.transform = 'translateY(10px)';

        setTimeout(function () {
            toast.remove();
        }, 300);

    }

}, 2500);

</script>

<?php endif; ?>


<script>

let reviewDeleteId = null;


/* ==================== OPEN MODAL ==================== */

function openReviewDeleteModal(id) {

    reviewDeleteId = id;

    document
        .getElementById('reviewDeleteModal')
        .classList.add('show');

}


/* ==================== CLOSE MODAL ==================== */

function closeReviewDeleteModal() {

    reviewDeleteId = null;

    document
        .getElementById('reviewDeleteModal')
        .classList.remove('show');

}


/* ==================== CONFIRM DELETE ==================== */

function confirmReviewDelete() {

    if (!reviewDeleteId) {
        return;
    }

    window.location.href =
        'reviews.php?delete=' + reviewDeleteId;

}


/* ==================== OUTSIDE CLICK ==================== */

document
    .getElementById('reviewDeleteModal')
    .addEventListener('click', function (e) {

        if (e.target === this) {
            closeReviewDeleteModal();
        }

    });


/* ==================== ESC KEY ==================== */

document.addEventListener('keydown', function (e) {

    if (e.key === 'Escape') {
        closeReviewDeleteModal();
    }

});

</script>


<?php include '../includes/admin-footer.php'; ?>