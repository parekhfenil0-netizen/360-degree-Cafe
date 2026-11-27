<?php
include 'config/db.php';
include 'includes/functions.php';

requireUserLogin();

$user_id = $_SESSION['user_id'];

$sql = "SELECT reservation_id, table_number, reservation_date, reservation_time, guests
        FROM reservations
        WHERE user_id = ?
        ORDER BY reservation_id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

include 'includes/header.php';
?>

<style>
.my-reservation-page {
    padding: 35px 0 60px;
    background: #faf7f2;
    min-height: 75vh;
}

.reservation-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    gap: 20px;
}

.reservation-heading h1 {
    font-family: "DM Serif Display", serif;
    color: #3b2418;
    font-size: 38px;
    margin: 0;
}

.reservation-heading p {
    color: #8a7568;
    margin: 7px 0 0;
    font-size: 14px;
}

.new-reservation-btn {
    background: #4b2e21;
    color: #fff !important;
    text-decoration: none;
    padding: 12px 20px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    transition: .25s;
}

.new-reservation-btn:hover {
    background: #c79a63;
    color: #fff !important;
    transform: translateY(-2px);
}

.reservation-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.reservation-card {
    background: #fff;
    border: 1px solid #eadfd5;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(59, 36, 24, .07);
    transition: .3s;
}

.reservation-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 35px rgba(59, 36, 24, .12);
}

.reservation-card-header {
    background: #4b2e21;
    color: #fff;
    padding: 16px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.reservation-number {
    font-size: 14px;
    font-weight: 600;
}

.reservation-number i {
    color: #e4bd82;
    margin-right: 7px;
}

.reservation-status {
    background: #e4bd82;
    color: #3b2418;
    padding: 5px 11px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
}

.reservation-card-body {
    padding: 20px;
}

.reservation-info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 14px;
}

.reservation-info {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px;
    background: #faf7f2;
    border-radius: 11px;
}

.reservation-info-icon {
    width: 38px;
    height: 38px;
    min-width: 38px;
    border-radius: 10px;
    background: #ead9c7;
    color: #4b2e21;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
}

.reservation-info small {
    display: block;
    color: #9a887d;
    font-size: 11px;
    margin-bottom: 2px;
}

.reservation-info strong {
    display: block;
    color: #3b2418;
    font-size: 14px;
}

.reservation-card-footer {
    padding: 15px 20px;
    border-top: 1px solid #eee4dc;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.reservation-footer-text {
    color: #8a7568;
    font-size: 12px;
}

.book-again-btn {
    text-decoration: none;
    color: #4b2e21;
    border: 1px solid #4b2e21;
    padding: 8px 14px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    transition: .25s;
}

.book-again-btn:hover {
    background: #4b2e21;
    color: #fff;
}

.empty-reservation {
    background: #fff;
    border: 1px solid #eadfd5;
    border-radius: 20px;
    text-align: center;
    padding: 65px 20px;
    box-shadow: 0 8px 25px rgba(59, 36, 24, .06);
}

.empty-reservation-icon {
    width: 75px;
    height: 75px;
    margin: 0 auto 18px;
    border-radius: 50%;
    background: #ead9c7;
    color: #4b2e21;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
}

.empty-reservation h3 {
    font-family: "DM Serif Display", serif;
    color: #3b2418;
    font-size: 27px;
    margin-bottom: 8px;
}

.empty-reservation p {
    color: #8a7568;
    font-size: 14px;
    margin-bottom: 22px;
}

@media (max-width: 768px) {
    .my-reservation-page {
        padding: 25px 0 45px;
    }

    .reservation-top {
        align-items: flex-start;
        flex-direction: column;
    }

    .reservation-heading h1 {
        font-size: 31px;
    }

    .new-reservation-btn {
        width: 100%;
        text-align: center;
    }

    .reservation-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 480px) {
    .reservation-info-grid {
        grid-template-columns: 1fr;
    }

    .reservation-card-header {
        padding: 14px 15px;
    }

    .reservation-card-body {
        padding: 15px;
    }

    .reservation-card-footer {
        padding: 13px 15px;
    }
}
</style>

<div class="my-reservation-page">

    <div class="container">

        <div class="reservation-top">

            <div class="reservation-heading">
                <h1>My Reservations</h1>
                <p>View and manage your café table reservations.</p>
            </div>

            <a href="reservation.php" class="new-reservation-btn">
                <i class="bi bi-plus-circle me-2"></i>
                New Reservation
            </a>

        </div>

        <?php if ($result->num_rows > 0): ?>

            <div class="reservation-grid">

                <?php while ($reservation = $result->fetch_assoc()): ?>

                    <div class="reservation-card">

                        <div class="reservation-card-header">

                            <div class="reservation-number">
                                <i class="bi bi-calendar-check"></i>
                                Reservation #<?php echo $reservation['reservation_id']; ?>
                            </div>

                            <span class="reservation-status">
                                Reserved
                            </span>

                        </div>

                        <div class="reservation-card-body">

                            <div class="reservation-info-grid">

                                <div class="reservation-info">
                                    <div class="reservation-info-icon">
                                        <i class="bi bi-calendar3"></i>
                                    </div>

                                    <div>
                                        <small>Date</small>
                                        <strong>
                                            <?php
                                            echo date(
                                                'd M Y',
                                                strtotime($reservation['reservation_date'])
                                            );
                                            ?>
                                        </strong>
                                    </div>
                                </div>

                                <div class="reservation-info">
                                    <div class="reservation-info-icon">
                                        <i class="bi bi-clock"></i>
                                    </div>

                                    <div>
                                        <small>Time</small>
                                        <strong>
                                            <?php
                                            echo date(
                                                'h:i A',
                                                strtotime($reservation['reservation_time'])
                                            );
                                            ?>
                                        </strong>
                                    </div>
                                </div>

                                <div class="reservation-info">
                                    <div class="reservation-info-icon">
                                        <i class="bi bi-people"></i>
                                    </div>

                                    <div>
                                        <small>Guests</small>
                                        <strong>
                                            <?php echo (int)$reservation['guests']; ?>
                                            <?php echo ((int)$reservation['guests'] == 1) ? 'Guest' : 'Guests'; ?>
                                        </strong>
                                    </div>
                                </div>

                                <div class="reservation-info">
                                    <div class="reservation-info-icon">
                                        <i class="bi bi-grid-3x3-gap"></i>
                                    </div>

                                    <div>
                                        <small>Table</small>

                                        <strong>
                                            <?php
                                            if (!empty($reservation['table_number'])) {
                                                echo 'Table ' . (int)$reservation['table_number'];
                                            } else {
                                                echo 'Any Table';
                                            }
                                            ?>
                                        </strong>

                                    </div>
                                </div>

                            </div>

                        </div>

                        <div class="reservation-card-footer">

                            <span class="reservation-footer-text">
                                <i class="bi bi-cup-hot me-1"></i>
                                360 Degree Cafe
                            </span>

                            <a href="reservation.php" class="book-again-btn">
                                Book Again
                            </a>

                        </div>

                    </div>

                <?php endwhile; ?>

            </div>

        <?php else: ?>

            <div class="empty-reservation">

                <div class="empty-reservation-icon">
                    <i class="bi bi-calendar-x"></i>
                </div>

                <h3>No Reservations Yet</h3>

                <p>
                    You haven't booked a table yet. Reserve your table and enjoy your time at 360 Degree Cafe.
                </p>

                <a href="reservation.php" class="new-reservation-btn">
                    <i class="bi bi-calendar-plus me-2"></i>
                    Reserve a Table
                </a>

            </div>

        <?php endif; ?>

    </div>

</div>

<?php include 'includes/footer.php'; ?>