<?php
include '../config/db.php';
include '../includes/functions.php';
requireAdminLogin();

// ---------- UPDATE STATUS ----------
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {

    $res_id = (int)$_POST['reservation_id'];
    $status = sanitize($conn, $_POST['status']);

    $stmt = $conn->prepare("UPDATE reservations SET status = ? WHERE reservation_id = ?");
    $stmt->bind_param("si", $status, $res_id);
    $stmt->execute();

    $_SESSION['reservation_toast'] = 'Reservation status updated successfully.';

    header("Location: reservation.php");
    exit;
}

// ---------- FETCH RESERVATIONS ----------
$sql = "SELECT r.*, u.full_name, u.phone
        FROM reservations r
        JOIN users u ON r.user_id = u.user_id
        ORDER BY r.reservation_date DESC, r.reservation_time DESC";

$reservations = $conn->query($sql);

// ---------- STATS ----------
$total_reservations = 0;
$pending_count = 0;
$confirmed_count = 0;
$cancelled_count = 0;

$reservations_data = [];

while ($r = $reservations->fetch_assoc()) {

    $reservations_data[] = $r;

    $total_reservations++;

    if ($r['status'] == 'pending') {
        $pending_count++;
    } elseif ($r['status'] == 'confirmed') {
        $confirmed_count++;
    } elseif ($r['status'] == 'cancelled') {
        $cancelled_count++;
    }
}

include '../includes/admin-header.php';
?>

<style>

.reservation-page {
    width: 100%;
}

/* ================= HEADER ================= */

.reservation-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 25px;
}

.reservation-heading {
    display: flex;
    align-items: center;
    gap: 14px;
}

.reservation-heading-icon {
    width: 48px;
    height: 48px;
    border-radius: 13px;
    background: #f8eee5;
    color: #8b5e3c;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
    border: 1px solid #ead8c8;
    transition: 0.25s ease;
}

.reservation-heading:hover .reservation-heading-icon {
    background: #8b5e3c;
    color: #fff;
    transform: translateY(-3px);
    box-shadow: 0 7px 18px rgba(139, 94, 60, 0.22);
}

.reservation-title {
    margin: 0;
    font-family: 'DM Serif Display', serif;
    font-size: 28px;
    color: #4b2e1f;
}

.reservation-subtitle {
    margin: 3px 0 0;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    color: #8f8177;
}

/* ================= STATS ================= */

.reservation-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    margin-bottom: 22px;
}

.reservation-stat {
    background: #fff;
    border: 1px solid #eadfd5;
    border-radius: 14px;
    padding: 17px 18px;
    display: flex;
    align-items: center;
    gap: 13px;
    transition: 0.25s ease;
}

.reservation-stat:hover {
    transform: translateY(-4px);
    border-color: #d7c1af;
    box-shadow: 0 10px 25px rgba(75, 46, 31, 0.09);
}

.stat-icon {
    width: 43px;
    height: 43px;
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}

.stat-icon.total {
    background: #f8eee5;
    color: #8b5e3c;
}

.stat-icon.pending {
    background: #fff6df;
    color: #a47718;
}

.stat-icon.confirmed {
    background: #edf7ef;
    color: #4d8a5c;
}

.stat-icon.cancelled {
    background: #fdf0ef;
    color: #b94a48;
}

.stat-label {
    margin: 0 0 3px;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    color: #93867d;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
}

.stat-number {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    font-size: 22px;
    font-weight: 700;
    color: #4b2e1f;
}

/* ================= TABLE CARD ================= */

.reservation-card {
    background: #fff;
    border: 1px solid #eadfd5;
    border-radius: 17px;
    overflow: hidden;
    box-shadow: 0 7px 24px rgba(75, 46, 31, 0.055);
}

.reservation-card-header {
    padding: 18px 20px;
    border-bottom: 1px solid #eee4dc;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.reservation-card-title {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    font-weight: 700;
    color: #4b2e1f;
}

.reservation-count {
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    font-weight: 600;
    color: #8b5e3c;
    background: #f8eee5;
    border: 1px solid #ead8c8;
    padding: 6px 10px;
    border-radius: 20px;
}

.reservation-table-wrap {
    width: 100%;
    overflow-x: auto;
}

.reservation-table {
    width: 100%;
    min-width: 950px;
    border-collapse: collapse;
    margin: 0;
}

.reservation-table thead th {
    background: #fcf8f4;
    color: #786b62;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.45px;
    padding: 14px 15px;
    border-bottom: 1px solid #eadfd5;
    white-space: nowrap;
}

.reservation-table tbody td {
    padding: 14px 15px;
    border-bottom: 1px solid #f1e9e3;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    color: #5f5148;
    vertical-align: middle;
}

.reservation-table tbody tr {
    transition: background 0.2s ease;
}

.reservation-table tbody tr:hover {
    background: #fcf8f4;
}

.reservation-table tbody tr:last-child td {
    border-bottom: none;
}

/* ================= CUSTOMER ================= */

.customer-cell {
    display: flex;
    align-items: center;
    gap: 10px;
}

.customer-avatar {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: #f8eee5;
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

.customer-cell:hover .customer-avatar {
    background: #8b5e3c;
    color: #fff;
    transform: scale(1.08);
}

.customer-name {
    font-size: 11px;
    font-weight: 600;
    color: #4b2e1f;
}

/* ================= PHONE ================= */

.phone-cell {
    display: flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
}

.phone-cell i {
    color: #a78367;
    font-size: 12px;
}

/* ================= DATE TIME ================= */

.date-cell,
.time-cell {
    white-space: nowrap;
}

.date-cell i,
.time-cell i {
    color: #a78367;
    margin-right: 5px;
}

.date-text {
    font-weight: 600;
    color: #5b4c43;
}

.time-text {
    font-weight: 600;
    color: #8b5e3c;
}

/* ================= GUESTS ================= */

.guests-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #f8eee5;
    border: 1px solid #ead8c8;
    color: #8b5e3c;
    padding: 6px 9px;
    border-radius: 8px;
    font-size: 10px;
    font-weight: 600;
}

.guests-badge i {
    font-size: 11px;
}

/* ================= TABLE NUMBER ================= */

.table-number {
    font-weight: 700;
    color: #4b2e1f;
}

.any-table {
    color: #9b8d84;
    font-style: italic;
}

/* ================= STATUS FORM ================= */

.status-form {
    display: flex;
    align-items: center;
    gap: 7px;
}

.status-select {
    min-width: 125px;
    height: 34px;
    padding: 5px 28px 5px 10px;
    border: 1px solid #dfd2c8;
    border-radius: 8px;
    background-color: #fff;
    color: #5d4d43;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    font-weight: 600;
    outline: none;
    cursor: pointer;
    transition: 0.2s ease;
}

.status-select:hover,
.status-select:focus {
    border-color: #b99576;
    box-shadow: 0 0 0 3px rgba(139, 94, 60, 0.08);
}

.update-btn {
    height: 34px;
    padding: 0 12px;
    border: 1px solid #8b5e3c;
    border-radius: 8px;
    background: #8b5e3c;
    color: #fff;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    cursor: pointer;
    transition: 0.2s ease;
    white-space: nowrap;
}

.update-btn:hover {
    background: #70482f;
    border-color: #70482f;
    transform: translateY(-2px);
    box-shadow: 0 5px 12px rgba(139, 94, 60, 0.22);
}

/* ================= EMPTY ================= */

.empty-reservation {
    text-align: center;
    padding: 55px 20px;
}

.empty-icon {
    width: 58px;
    height: 58px;
    margin: 0 auto 12px;
    border-radius: 50%;
    background: #f8eee5;
    color: #a78367;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}

.empty-title {
    margin: 0 0 5px;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    font-weight: 700;
    color: #4b2e1f;
}

.empty-text {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    color: #978a81;
}

/* ================= TOAST ================= */

.reservation-toast {
    position: fixed;
    top: 85px;
    right: 25px;
    z-index: 9999;
    min-width: 270px;
    background: #fff;
    border: 1px solid #d8c9bd;
    border-left: 4px solid #8b5e3c;
    border-radius: 11px;
    padding: 13px 16px;
    box-shadow: 0 12px 30px rgba(75, 46, 31, 0.15);
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    font-weight: 600;
    color: #5b4b42;
    animation: reservationToastIn 0.3s ease;
}

.reservation-toast i {
    color: #4d8a5c;
    font-size: 17px;
}

@keyframes reservationToastIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ================= RESPONSIVE ================= */

@media (max-width: 1100px) {

    .reservation-stats {
        grid-template-columns: repeat(2, 1fr);
    }

}

@media (max-width: 700px) {

    .reservation-header {
        align-items: flex-start;
    }

    .reservation-title {
        font-size: 24px;
    }

    .reservation-stats {
        grid-template-columns: 1fr;
    }

    .reservation-card-header {
        padding: 15px;
    }

    .reservation-table thead th,
    .reservation-table tbody td {
        padding: 12px;
    }

    .reservation-toast {
        right: 15px;
        left: 15px;
        min-width: auto;
    }

}

</style>

<div class="reservation-page">

    <!-- ================= HEADER ================= -->

    <div class="reservation-header">

        <div class="reservation-heading">

            <div class="reservation-heading-icon">
                <i class="bi bi-calendar2-check-fill"></i>
            </div>

            <div>
                <h1 class="reservation-title">Table Reservations</h1>
                <p class="reservation-subtitle">
                    Manage and update customer table reservations
                </p>
            </div>

        </div>

    </div>


    <!-- ================= STATS ================= -->

    <div class="reservation-stats">

        <div class="reservation-stat">

            <div class="stat-icon total">
                <i class="bi bi-calendar2-event-fill"></i>
            </div>

            <div>
                <p class="stat-label">Total Reservations</p>
                <p class="stat-number"><?php echo $total_reservations; ?></p>
            </div>

        </div>


        <div class="reservation-stat">

            <div class="stat-icon pending">
                <i class="bi bi-hourglass-split"></i>
            </div>

            <div>
                <p class="stat-label">Pending</p>
                <p class="stat-number"><?php echo $pending_count; ?></p>
            </div>

        </div>


        <div class="reservation-stat">

            <div class="stat-icon confirmed">
                <i class="bi bi-check-circle-fill"></i>
            </div>

            <div>
                <p class="stat-label">Confirmed</p>
                <p class="stat-number"><?php echo $confirmed_count; ?></p>
            </div>

        </div>


        <div class="reservation-stat">

            <div class="stat-icon cancelled">
                <i class="bi bi-x-circle-fill"></i>
            </div>

            <div>
                <p class="stat-label">Cancelled</p>
                <p class="stat-number"><?php echo $cancelled_count; ?></p>
            </div>

        </div>

    </div>


    <!-- ================= RESERVATION TABLE ================= -->

    <div class="reservation-card">

        <div class="reservation-card-header">

            <h3 class="reservation-card-title">
                Reservation List
            </h3>

            <span class="reservation-count">
                <?php echo $total_reservations; ?> Reservations
            </span>

        </div>


        <div class="reservation-table-wrap">

            <?php if ($total_reservations > 0): ?>

                <table class="reservation-table">

                    <thead>

                        <tr>
                            <th>Customer</th>
                            <th>Phone</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Guests</th>
                            <th>Table</th>
                            <th>Status</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($reservations_data as $r): ?>

                            <tr>

                                <!-- CUSTOMER -->

                                <td>

                                    <div class="customer-cell">

                                        <div class="customer-avatar">
                                            <?php
                                            echo strtoupper(
                                                substr(
                                                    htmlspecialchars($r['full_name']),
                                                    0,
                                                    1
                                                )
                                            );
                                            ?>
                                        </div>

                                        <span class="customer-name">
                                            <?php echo htmlspecialchars($r['full_name']); ?>
                                        </span>

                                    </div>

                                </td>


                                <!-- PHONE -->

                                <td>

                                    <div class="phone-cell">

                                        <i class="bi bi-telephone-fill"></i>

                                        <?php
                                        echo htmlspecialchars(
                                            $r['phone'] ?: 'N/A'
                                        );
                                        ?>

                                    </div>

                                </td>


                                <!-- DATE -->

                                <td>

                                    <div class="date-cell">

                                        <i class="bi bi-calendar3"></i>

                                        <span class="date-text">
                                            <?php
                                            echo date(
                                                'd M Y',
                                                strtotime($r['reservation_date'])
                                            );
                                            ?>
                                        </span>

                                    </div>

                                </td>


                                <!-- TIME -->

                                <td>

                                    <div class="time-cell">

                                        <i class="bi bi-clock-fill"></i>

                                        <span class="time-text">
                                            <?php
                                            echo date(
                                                'h:i A',
                                                strtotime($r['reservation_time'])
                                            );
                                            ?>
                                        </span>

                                    </div>

                                </td>


                                <!-- GUESTS -->

                                <td>

                                    <span class="guests-badge">

                                        <i class="bi bi-people-fill"></i>

                                        <?php echo (int)$r['guests']; ?>

                                    </span>

                                </td>


                                <!-- TABLE -->

                                <td>

                                    <?php if (!empty($r['table_number'])): ?>

                                        <span class="table-number">
                                            Table <?php echo htmlspecialchars($r['table_number']); ?>
                                        </span>

                                    <?php else: ?>

                                        <span class="any-table">
                                            Any
                                        </span>

                                    <?php endif; ?>

                                </td>


                                <!-- STATUS -->

                                <td>

                                    <form
                                        method="POST"
                                        action="reservation.php"
                                        class="status-form"
                                    >

                                        <input
                                            type="hidden"
                                            name="reservation_id"
                                            value="<?php echo (int)$r['reservation_id']; ?>"
                                        >

                                        <select
                                            name="status"
                                            class="status-select"
                                        >

                                            <option
                                                value="pending"
                                                <?php echo $r['status'] == 'pending' ? 'selected' : ''; ?>
                                            >
                                                Pending
                                            </option>

                                            <option
                                                value="confirmed"
                                                <?php echo $r['status'] == 'confirmed' ? 'selected' : ''; ?>
                                            >
                                                Confirmed
                                            </option>

                                            <option
                                                value="cancelled"
                                                <?php echo $r['status'] == 'cancelled' ? 'selected' : ''; ?>
                                            >
                                                Cancelled
                                            </option>

                                        </select>

                                        <button
                                            type="submit"
                                            name="update_status"
                                            class="update-btn"
                                        >
                                            <i class="bi bi-check2"></i>
                                            Update
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            <?php else: ?>

                <div class="empty-reservation">

                    <div class="empty-icon">
                        <i class="bi bi-calendar-x"></i>
                    </div>

                    <h3 class="empty-title">
                        No Reservations Found
                    </h3>

                    <p class="empty-text">
                        There are currently no table reservations.
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>


<?php
// ---------- SUCCESS TOAST ----------
if (isset($_SESSION['reservation_toast'])):
?>

    <div class="reservation-toast" id="reservationToast">

        <i class="bi bi-check-circle-fill"></i>

        <span>
            <?php
            echo htmlspecialchars($_SESSION['reservation_toast']);
            ?>
        </span>

    </div>

<?php
unset($_SESSION['reservation_toast']);
endif;
?>


<script>

setTimeout(function () {

    const toast = document.getElementById('reservationToast');

    if (toast) {

        toast.style.opacity = '0';
        toast.style.transform = 'translateY(-10px)';
        toast.style.transition = '0.3s ease';

        setTimeout(function () {
            toast.remove();
        }, 300);

    }

}, 3000);

</script>


<?php include '../includes/admin-footer.php'; ?>