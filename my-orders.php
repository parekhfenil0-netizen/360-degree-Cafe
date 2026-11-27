<?php
include 'config/db.php';
include 'includes/functions.php';

requireUserLogin();

$user_id = $_SESSION['user_id'];


// =====================================================
// ALL ORDERS FETCH
// =====================================================

$sql = "SELECT * 
        FROM orders 
        WHERE user_id = ? 
        ORDER BY order_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$orders_result = $stmt->get_result();


// =====================================================
// CHECK WHETHER REVIEW EXISTS
// =====================================================

function hasReview($conn, $user_id, $order_id)
{
    $sql = "SELECT review_id
            FROM reviews
            WHERE user_id = ?
            AND order_id = ?
            LIMIT 1";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $user_id, $order_id);
    $stmt->execute();

    $result = $stmt->get_result();

    return $result->num_rows > 0;
}


// =====================================================
// STATUS BADGE
// =====================================================

function statusBadge($status)
{
    $colors = [
        'pending' => 'secondary',
        'confirmed' => 'info',
        'preparing' => 'primary',
        'out-for-delivery' => 'warning',
        'delivered' => 'success',
        'cancelled' => 'danger'
    ];

    $color = $colors[$status] ?? 'secondary';

    return "<span class='order-status status-$color'>" .
        ucfirst(str_replace('-', ' ', $status)) .
        "</span>";
}


include 'includes/header.php';

?>

<style>

/* =====================================================
   MY ORDERS PAGE
===================================================== */

.my-orders-page {
    padding: 45px 0 70px;
    background: #f8f4ee;
    min-height: 75vh;
}


/* =====================================================
   HEADING
===================================================== */

.orders-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 30px;
}

.orders-title-area h1 {
    margin: 0;
    font-family: "DM Serif Display", serif;
    color: #3b2418;
    font-size: 38px;
}

.orders-title-area p {
    margin: 7px 0 0;
    color: #806f64;
    font-size: 14px;
}

.orders-menu-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: #4b2e20;
    color: #fff;
    text-decoration: none;
    padding: 11px 19px;
    border-radius: 9px;
    font-size: 14px;
    font-weight: 600;
    transition: .25s ease;
}

.orders-menu-btn:hover {
    background: #c69b63;
    color: #fff;
    transform: translateY(-2px);
}


/* =====================================================
   MAIN CARD
===================================================== */

.orders-card {
    background: #fff;
    border-radius: 18px;
    overflow: hidden;
    border: 1px solid #eadfd4;
    box-shadow: 0 12px 35px rgba(70, 42, 26, .08);
}


/* =====================================================
   TABLE
===================================================== */

.orders-table {
    width: 100%;
    border-collapse: collapse;
    margin: 0;
}

.orders-table thead {
    background: #4b2e20;
}

.orders-table thead th {
    color: #fff;
    padding: 17px 20px;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: .7px;
    text-transform: uppercase;
    border: none;
    white-space: nowrap;
}

.orders-table tbody tr {
    border-bottom: 1px solid #eee5dc;
    transition: background .2s ease;
}

.orders-table tbody tr:last-child {
    border-bottom: none;
}

.orders-table tbody tr:hover {
    background: #fcf9f5;
}

.orders-table tbody td {
    padding: 18px 20px;
    color: #49362b;
    font-size: 14px;
    vertical-align: middle;
}


/* =====================================================
   ORDER ID
===================================================== */

.order-id {
    font-weight: 700;
    color: #4b2e20;
}

.order-id span {
    color: #b68b59;
}


/* =====================================================
   DATE
===================================================== */

.order-date {
    color: #76655a;
    white-space: nowrap;
}

.order-date i {
    margin-right: 6px;
    color: #b68b59;
}


/* =====================================================
   TOTAL
===================================================== */

.order-total {
    font-weight: 700;
    color: #3b2418;
    white-space: nowrap;
}


/* =====================================================
   PAYMENT
===================================================== */

.payment-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 11px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 600;
}

.payment-paid {
    background: #e6f4ea;
    color: #24733b;
}

.payment-pending {
    background: #fff1d9;
    color: #946019;
}


/* =====================================================
   ORDER STATUS
===================================================== */

.order-status {
    display: inline-block;
    padding: 7px 12px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 600;
    text-transform: capitalize;
}

.status-secondary {
    background: #eee;
    color: #555;
}

.status-info {
    background: #e1f2f8;
    color: #26758d;
}

.status-primary {
    background: #e8e5f7;
    color: #55449a;
}

.status-warning {
    background: #fff0d3;
    color: #9a681d;
}

.status-success {
    background: #e3f4e8;
    color: #28763e;
}

.status-danger {
    background: #fbe4e4;
    color: #a73535;
}


/* =====================================================
   ACTION BUTTONS
===================================================== */

.action-buttons {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.track-btn,
.review-btn,
.review-done {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 8px 13px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    white-space: nowrap;
    transition: .25s ease;
}


/* Track */

.track-btn {
    background: #4b2e20;
    color: #fff;
}

.track-btn:hover {
    background: #c69b63;
    color: #fff;
    transform: translateY(-2px);
}


/* Review */

.review-btn {
    background: #c69b63;
    color: #fff;
}

.review-btn:hover {
    background: #4b2e20;
    color: #fff;
    transform: translateY(-2px);
}


/* Review Already */

.review-done {
    background: #e5f3e8;
    color: #28733d;
}


/* =====================================================
   EMPTY ORDERS
===================================================== */

.empty-orders {
    text-align: center;
    padding: 70px 20px;
}

.empty-icon {
    width: 75px;
    height: 75px;
    margin: 0 auto 20px;
    border-radius: 50%;
    background: #f3e8dc;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #8a6045;
    font-size: 30px;
}

.empty-orders h3 {
    margin: 0 0 8px;
    color: #3b2418;
    font-family: "DM Serif Display", serif;
    font-size: 25px;
}

.empty-orders p {
    color: #817066;
    font-size: 14px;
    margin-bottom: 22px;
}

.browse-menu-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: #4b2e20;
    color: #fff;
    text-decoration: none;
    padding: 11px 21px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
    transition: .25s ease;
}

.browse-menu-btn:hover {
    background: #c69b63;
    color: #fff;
    transform: translateY(-2px);
}


/* =====================================================
   MOBILE
===================================================== */

@media (max-width: 768px) {

    .my-orders-page {
        padding: 30px 0 50px;
    }

    .orders-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .orders-title-area h1 {
        font-size: 31px;
    }

    .orders-menu-btn {
        width: 100%;
        justify-content: center;
    }

    .orders-card {
        border-radius: 13px;
    }

    .orders-table {
        min-width: 900px;
    }

    .table-scroll {
        overflow-x: auto;
    }

}

</style>


<div class="my-orders-page">

    <div class="container">


        <!-- =================================================
             PAGE HEADING
        ================================================== -->

        <div class="orders-heading">

            <div class="orders-title-area">

                <h1>
                    My Orders
                </h1>

                <p>
                    View your previous orders, track them and share your feedback.
                </p>

            </div>


            <a
                href="menu.php"
                class="orders-menu-btn"
            >

                <i class="bi bi-cup-hot-fill"></i>

                Browse Menu

            </a>

        </div>


        <?php if ($orders_result->num_rows > 0): ?>


            <div class="orders-card">

                <div class="table-scroll">

                    <table class="orders-table">

                        <thead>

                            <tr>

                                <th>
                                    Order ID
                                </th>

                                <th>
                                    Date
                                </th>

                                <th>
                                    Total
                                </th>

                                <th>
                                    Payment
                                </th>

                                <th>
                                    Status
                                </th>

                                <th>
                                    Action
                                </th>

                            </tr>

                        </thead>


                        <tbody>


                        <?php while ($order = $orders_result->fetch_assoc()): ?>


                            <tr>


                                <!-- ORDER ID -->

                                <td>

                                    <div class="order-id">

                                        <span>#</span>

                                        <?php
                                        echo $order['order_id'];
                                        ?>

                                    </div>

                                </td>


                                <!-- DATE -->

                                <td>

                                    <div class="order-date">

                                        <i class="bi bi-calendar3"></i>

                                        <?php
                                        echo date(
                                            'd M Y, h:i A',
                                            strtotime($order['order_date'])
                                        );
                                        ?>

                                    </div>

                                </td>


                                <!-- TOTAL -->

                                <td>

                                    <div class="order-total">

                                        <?php
                                        echo formatPrice(
                                            $order['total_amount']
                                        );
                                        ?>

                                    </div>

                                </td>


                                <!-- PAYMENT -->

                                <td>

                                    <?php if ($order['payment_status'] == 'paid'): ?>

                                        <span class="payment-status payment-paid">

                                            <i class="bi bi-check-circle-fill"></i>

                                            Paid

                                        </span>

                                    <?php else: ?>

                                        <span class="payment-status payment-pending">

                                            <i class="bi bi-clock-fill"></i>

                                            <?php
                                            echo ucfirst(
                                                $order['payment_status']
                                            );
                                            ?>

                                        </span>

                                    <?php endif; ?>

                                </td>


                                <!-- STATUS -->

                                <td>

                                    <?php
                                    echo statusBadge(
                                        $order['order_status']
                                    );
                                    ?>

                                </td>


                                <!-- ACTION -->

                                <td>

                                    <div class="action-buttons">


                                        <!-- TRACK -->

                                        <a
                                            href="order-track.php?order_id=<?php echo $order['order_id']; ?>"
                                            class="track-btn"
                                        >

                                            <i class="bi bi-geo-alt-fill"></i>

                                            Track

                                        </a>


                                        <?php if ($order['order_status'] == 'delivered'): ?>


                                            <?php
                                            $already_reviewed = hasReview(
                                                $conn,
                                                $user_id,
                                                $order['order_id']
                                            );
                                            ?>


                                            <?php if (!$already_reviewed): ?>

                                                <!-- WRITE REVIEW -->

                                                <a
                                                    href="review.php?order_id=<?php echo $order['order_id']; ?>"
                                                    class="review-btn"
                                                >

                                                    <i class="bi bi-star-fill"></i>

                                                    Write Review

                                                </a>

                                            <?php else: ?>

                                                <!-- REVIEW DONE -->

                                                <span class="review-done">

                                                    <i class="bi bi-check-circle-fill"></i>

                                                    Reviewed

                                                </span>

                                            <?php endif; ?>


                                        <?php endif; ?>


                                    </div>

                                </td>


                            </tr>


                        <?php endwhile; ?>


                        </tbody>

                    </table>

                </div>

            </div>


        <?php else: ?>


            <!-- =================================================
                 EMPTY STATE
            ================================================== -->

            <div class="orders-card">

                <div class="empty-orders">

                    <div class="empty-icon">

                        <i class="bi bi-bag-x-fill"></i>

                    </div>


                    <h3>
                        No Orders Yet
                    </h3>


                    <p>
                        You haven't placed any orders yet.
                        Explore our menu and order your favourite food.
                    </p>


                    <a
                        href="menu.php"
                        class="browse-menu-btn"
                    >

                        <i class="bi bi-cup-hot-fill"></i>

                        Browse Menu

                    </a>

                </div>

            </div>


        <?php endif; ?>


    </div>

</div>


<?php include 'includes/footer.php'; ?>