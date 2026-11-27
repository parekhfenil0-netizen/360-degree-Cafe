<?php
include '../config/db.php';
include '../includes/functions.php';
requireAdminLogin();

$error = '';

/* ==================== DELETE COUPON ==================== */

if (isset($_GET['delete'])) {

    $id = (int)$_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM coupons WHERE coupon_id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $_SESSION['coupon_toast'] = 'Coupon deleted successfully.';
    } else {
        $_SESSION['coupon_toast'] = 'Unable to delete coupon.';
    }

    $stmt->close();

    header("Location: coupons.php");
    exit;
}


/* ==================== TOGGLE STATUS ==================== */

if (isset($_GET['toggle'])) {

    $id = (int)$_GET['toggle'];

    $stmt = $conn->prepare("
        UPDATE coupons
        SET status = IF(status='active','inactive','active')
        WHERE coupon_id = ?
    ");

    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    $_SESSION['coupon_toast'] = 'Coupon status updated.';

    header("Location: coupons.php");
    exit;
}


/* ==================== FETCH COUPONS ==================== */

$coupons = $conn->query("
    SELECT *
    FROM coupons
    ORDER BY coupon_id DESC
");


/* ==================== STATS ==================== */

$totalCoupons = 0;
$activeCoupons = 0;
$inactiveCoupons = 0;

while ($row = $coupons->fetch_assoc()) {

    $totalCoupons++;

    if ($row['status'] === 'active') {
        $activeCoupons++;
    } else {
        $inactiveCoupons++;
    }
}

$coupons->data_seek(0);


include '../includes/admin-header.php';
?>

<style>

/* ==================== PAGE ==================== */

.coupon-page {
    width: 100%;
}


/* ==================== PAGE HEADER ==================== */

.coupon-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 25px;
}

.coupon-title-area h1 {
    margin: 0;
    font-family: 'DM Serif Display', serif;
    font-size: 30px;
    color: #4b2e1f;
}

.coupon-title-area p {
    margin: 6px 0 0;
    color: #8d7b70;
    font-family: 'Poppins', sans-serif;
    font-size: 12px;
}


/* ==================== ADD BUTTON ==================== */

.add-coupon-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 11px 18px;
    background: #8b5e3c;
    color: #fff;
    border: 1px solid #8b5e3c;
    border-radius: 9px;
    text-decoration: none;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    font-weight: 600;
    transition: 0.25s ease;
}

.add-coupon-btn i {
    font-size: 14px;
}

.add-coupon-btn:hover {
    background: #6f472d;
    border-color: #6f472d;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 7px 16px rgba(139, 94, 60, 0.20);
}


/* ==================== STATS ==================== */

.coupon-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-bottom: 22px;
}

.coupon-stat {
    background: #fff;
    border: 1px solid #eadfd5;
    border-radius: 14px;
    padding: 17px 18px;
    display: flex;
    align-items: center;
    gap: 13px;
    transition: 0.25s ease;
}

.coupon-stat:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 22px rgba(75, 46, 31, 0.08);
    border-color: #d8c4b3;
}

.coupon-stat-icon {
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

.coupon-stat-icon i {
    font-size: 19px;
}

.coupon-stat small {
    display: block;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    color: #9a8980;
    margin-bottom: 2px;
}

.coupon-stat strong {
    display: block;
    font-family: 'Poppins', sans-serif;
    font-size: 20px;
    color: #4b2e1f;
}


/* ==================== TABLE CARD ==================== */

.coupon-table-card {
    background: #fff;
    border: 1px solid #eadfd5;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(75, 46, 31, 0.05);
}

.coupon-table-header {
    padding: 17px 20px;
    border-bottom: 1px solid #eee3da;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.coupon-table-header h3 {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    font-weight: 600;
    color: #4b2e1f;
}

.coupon-table-header span {
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    color: #9a8980;
}


/* ==================== TABLE ==================== */

.coupon-table-wrap {
    width: 100%;
    overflow-x: auto;
}

.coupon-table {
    width: 100%;
    min-width: 850px;
    border-collapse: collapse;
    margin: 0;
}

.coupon-table thead th {
    padding: 13px 18px;
    background: #fcf8f4;
    color: #8a7567;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    border-bottom: 1px solid #eadfd5;
    white-space: nowrap;
}

.coupon-table tbody td {
    padding: 15px 18px;
    border-bottom: 1px solid #f1e9e3;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    color: #66564c;
    vertical-align: middle;
}

.coupon-table tbody tr {
    transition: 0.2s ease;
}

.coupon-table tbody tr:hover {
    background: #fdf9f5;
}

.coupon-table tbody tr:last-child td {
    border-bottom: none;
}


/* ==================== COUPON CODE ==================== */

.coupon-code {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 10px;
    background: #f8eee5;
    border: 1px solid #ead8c8;
    border-radius: 7px;
    color: #7b5134;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.5px;
    transition: 0.2s ease;
}

.coupon-code i {
    font-size: 12px;
}

.coupon-table tbody tr:hover .coupon-code {
    background: #8b5e3c;
    border-color: #8b5e3c;
    color: #fff;
}


/* ==================== TYPE ==================== */

.discount-type {
    font-size: 11px;
    font-weight: 500;
    color: #66564c;
}


/* ==================== VALUE ==================== */

.discount-value {
    font-size: 12px;
    font-weight: 700;
    color: #4b2e1f;
}


/* ==================== MIN ORDER ==================== */

.min-order {
    font-size: 11px;
    color: #66564c;
    font-weight: 500;
}


/* ==================== VALID DATE ==================== */

.valid-date {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #6d5c52;
    white-space: nowrap;
}

.valid-date i {
    color: #8b5e3c;
    font-size: 12px;
}


/* ==================== STATUS ==================== */

.coupon-status {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-width: 100px;
    padding: 7px 12px;
    border-radius: 20px;
    text-decoration: none;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    font-weight: 600;
    transition: 0.2s ease;
}

.coupon-status.active {
    background: #edf8f0;
    color: #438052;
    border: 1px solid #d4ead9;
}

.coupon-status.inactive {
    background: #f3f1f0;
    color: #81766f;
    border: 1px solid #e2ddda;
}

.coupon-status:hover {
    background: #8b5e3c;
    border-color: #8b5e3c;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 5px 12px rgba(139, 94, 60, 0.15);
}


/* ==================== ACTION ==================== */

.coupon-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}

.coupon-action {
    height: 36px;
    padding: 0 12px;
    border-radius: 9px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    text-decoration: none;
    border: 1px solid transparent;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s ease;
}

.coupon-action i {
    font-size: 13px;
}

.delete-action {
    color: #b94a48;
    background: #fdf0ef;
    border-color: #f1d3d1;
}

.delete-action:hover {
    background: #b94a48;
    color: #fff;
    border-color: #b94a48;
    transform: translateY(-2px);
    box-shadow: 0 5px 12px rgba(185, 74, 72, 0.18);
}


/* ==================== EMPTY ==================== */

.coupon-empty {
    text-align: center;
    padding: 55px 20px !important;
}

.coupon-empty i {
    display: block;
    font-size: 35px;
    color: #c9b5a5;
    margin-bottom: 10px;
}

.coupon-empty strong {
    display: block;
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    color: #6d5c52;
    margin-bottom: 4px;
}

.coupon-empty span {
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    color: #a29288;
}


/* ==================== DELETE MODAL ==================== */

.coupon-modal-overlay {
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

.coupon-modal-overlay.show {
    display: flex;
}

.coupon-modal {
    width: 100%;
    max-width: 390px;
    background: #fff;
    border-radius: 17px;
    padding: 28px;
    text-align: center;
    box-shadow: 0 20px 60px rgba(43, 28, 20, 0.22);
    animation: couponModalIn 0.2s ease;
}

@keyframes couponModalIn {
    from {
        opacity: 0;
        transform: scale(0.94) translateY(8px);
    }

    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

.coupon-modal-icon {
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

.coupon-modal-icon i {
    font-size: 23px;
}

.coupon-modal h3 {
    margin: 0 0 7px;
    font-family: 'DM Serif Display', serif;
    font-size: 23px;
    color: #4b2e1f;
}

.coupon-modal p {
    margin: 0 auto 22px;
    max-width: 290px;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    line-height: 1.7;
    color: #8d7b70;
}

.coupon-modal-actions {
    display: flex;
    justify-content: center;
    gap: 10px;
}

.modal-cancel,
.modal-delete {
    min-width: 105px;
    height: 38px;
    border-radius: 9px;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s ease;
}

.modal-cancel {
    background: #f7f2ee;
    border: 1px solid #e4d8cf;
    color: #745f52;
}

.modal-cancel:hover {
    background: #eee4dc;
}

.modal-delete {
    background: #b94a48;
    border: 1px solid #b94a48;
    color: #fff;
}

.modal-delete:hover {
    background: #963b39;
    border-color: #963b39;
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(185, 74, 72, 0.20);
}


/* ==================== TOAST ==================== */

.coupon-toast {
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
    animation: toastIn 0.3s ease;
}

.coupon-toast i {
    font-size: 16px;
    color: #e4c39b;
}

@keyframes toastIn {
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

@media (max-width: 900px) {

    .coupon-stats {
        grid-template-columns: repeat(3, 1fr);
    }

}

@media (max-width: 700px) {

    .coupon-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .add-coupon-btn {
        width: 100%;
    }

    .coupon-stats {
        grid-template-columns: 1fr;
    }

    .coupon-stat {
        padding: 14px 16px;
    }

    .coupon-table-header {
        padding: 15px;
    }

    .coupon-table thead th,
    .coupon-table tbody td {
        padding: 12px 14px;
    }

    .coupon-modal {
        padding: 23px 20px;
    }

}

</style>


<div class="coupon-page">

    <!-- ==================== HEADER ==================== -->

    <div class="coupon-header">

        <div class="coupon-title-area">
            <h1>Coupons</h1>
            <p>Manage discount coupons and promotional offers.</p>
        </div>

        <a href="coupon-add.php" class="add-coupon-btn">
            <i class="bi bi-plus-lg"></i>
            Add Coupon
        </a>

    </div>


    <!-- ==================== STATS ==================== -->

    <div class="coupon-stats">

        <div class="coupon-stat">

            <div class="coupon-stat-icon">
                <i class="bi bi-ticket-perforated-fill"></i>
            </div>

            <div>
                <small>Total Coupons</small>
                <strong><?php echo $totalCoupons; ?></strong>
            </div>

        </div>


        <div class="coupon-stat">

            <div class="coupon-stat-icon">
                <i class="bi bi-check-circle-fill"></i>
            </div>

            <div>
                <small>Active Coupons</small>
                <strong><?php echo $activeCoupons; ?></strong>
            </div>

        </div>


        <div class="coupon-stat">

            <div class="coupon-stat-icon">
                <i class="bi bi-pause-circle-fill"></i>
            </div>

            <div>
                <small>Inactive Coupons</small>
                <strong><?php echo $inactiveCoupons; ?></strong>
            </div>

        </div>

    </div>


    <!-- ==================== TABLE ==================== -->

    <div class="coupon-table-card">

        <div class="coupon-table-header">

            <h3>All Coupons</h3>

            <span>
                <?php echo $totalCoupons; ?> coupon<?php echo $totalCoupons != 1 ? 's' : ''; ?>
            </span>

        </div>


        <div class="coupon-table-wrap">

            <table class="coupon-table">

                <thead>

                    <tr>
                        <th>Coupon Code</th>
                        <th>Type</th>
                        <th>Value</th>
                        <th>Min Order</th>
                        <th>Valid Till</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>

                </thead>


                <tbody>

                    <?php if ($totalCoupons === 0): ?>

                        <tr>
                            <td colspan="7" class="coupon-empty">

                                <i class="bi bi-ticket-perforated"></i>

                                <strong>No coupons found</strong>

                                <span>Create your first coupon to offer discounts to customers.</span>

                            </td>
                        </tr>

                    <?php else: ?>

                        <?php while ($c = $coupons->fetch_assoc()): ?>

                            <tr>

                                <!-- CODE -->

                                <td>

                                    <span class="coupon-code">

                                        <i class="bi bi-ticket-perforated-fill"></i>

                                        <?php echo htmlspecialchars($c['code']); ?>

                                    </span>

                                </td>


                                <!-- TYPE -->

                                <td>

                                    <span class="discount-type">

                                        <?php echo ucfirst(htmlspecialchars($c['discount_type'])); ?>

                                    </span>

                                </td>


                                <!-- VALUE -->

                                <td>

                                    <span class="discount-value">

                                        <?php

                                        if ($c['discount_type'] == 'flat') {

                                            echo formatPrice($c['discount_value']);

                                        } else {

                                            echo htmlspecialchars($c['discount_value']) . '%';

                                        }

                                        ?>

                                    </span>

                                </td>


                                <!-- MIN ORDER -->

                                <td>

                                    <span class="min-order">

                                        <?php echo formatPrice($c['min_order_amount']); ?>

                                    </span>

                                </td>


                                <!-- VALID TILL -->

                                <td>

                                    <span class="valid-date">

                                        <i class="bi bi-calendar3"></i>

                                        <?php echo date('d M Y', strtotime($c['valid_to'])); ?>

                                    </span>

                                </td>


                                <!-- STATUS -->

                                <td>

                                    <a
                                        href="coupons.php?toggle=<?php echo (int)$c['coupon_id']; ?>"
                                        class="coupon-status <?php echo $c['status'] == 'active' ? 'active' : 'inactive'; ?>"
                                    >

                                        <i class="bi <?php echo $c['status'] == 'active' ? 'bi-check-circle-fill' : 'bi-dash-circle-fill'; ?>"></i>

                                        <?php echo ucfirst(htmlspecialchars($c['status'])); ?>

                                    </a>

                                </td>


                                <!-- ACTION -->

                                <td>

                                    <div class="coupon-actions">

                                        <button
                                            type="button"
                                            class="coupon-action delete-action"
                                            onclick="openCouponDeleteModal(<?php echo (int)$c['coupon_id']; ?>)"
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

<div class="coupon-modal-overlay" id="couponDeleteModal">

    <div class="coupon-modal">

        <div class="coupon-modal-icon">

            <i class="bi bi-trash3-fill"></i>

        </div>

        <h3>Delete Coupon?</h3>

        <p>
            Are you sure you want to delete this coupon?
            This action cannot be undone.
        </p>

        <div class="coupon-modal-actions">

            <button
                type="button"
                class="modal-cancel"
                onclick="closeCouponDeleteModal()"
            >
                Cancel
            </button>

            <button
                type="button"
                class="modal-delete"
                onclick="confirmCouponDelete()"
            >
                Delete
            </button>

        </div>

    </div>

</div>


<?php

/* ==================== TOAST ==================== */

if (isset($_SESSION['coupon_toast'])):

    $couponToast = $_SESSION['coupon_toast'];

    unset($_SESSION['coupon_toast']);

?>

<div class="coupon-toast" id="couponToast">

    <i class="bi bi-check-circle-fill"></i>

    <span>
        <?php echo htmlspecialchars($couponToast); ?>
    </span>

</div>

<script>

setTimeout(function () {

    const toast = document.getElementById('couponToast');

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

let couponDeleteId = null;


/* ==================== OPEN MODAL ==================== */

function openCouponDeleteModal(id) {

    couponDeleteId = id;

    document
        .getElementById('couponDeleteModal')
        .classList.add('show');

}


/* ==================== CLOSE MODAL ==================== */

function closeCouponDeleteModal() {

    couponDeleteId = null;

    document
        .getElementById('couponDeleteModal')
        .classList.remove('show');

}


/* ==================== CONFIRM DELETE ==================== */

function confirmCouponDelete() {

    if (!couponDeleteId) {
        return;
    }

    window.location.href =
        'coupons.php?delete=' + couponDeleteId;

}


/* ==================== OUTSIDE CLICK ==================== */

document
    .getElementById('couponDeleteModal')
    .addEventListener('click', function (e) {

        if (e.target === this) {
            closeCouponDeleteModal();
        }

    });


/* ==================== ESC KEY ==================== */

document.addEventListener('keydown', function (e) {

    if (e.key === 'Escape') {
        closeCouponDeleteModal();
    }

});

</script>


<?php include '../includes/admin-footer.php'; ?>