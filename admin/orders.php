<?php
include '../config/db.php';
include '../includes/functions.php';
requireAdminLogin();

// ---------- STATUS UPDATE ----------
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {

    $order_id = (int)$_POST['order_id'];
    $new_status = sanitize($conn, $_POST['order_status']);

    $stmt = $conn->prepare("UPDATE orders SET order_status = ? WHERE order_id = ?");
    $stmt->bind_param("si", $new_status, $order_id);
    $stmt->execute();

    $_SESSION['order_toast'] = 'Order status updated successfully.';

    header("Location: orders.php");
    exit;
}

// ---------- MARK PAYMENT AS PAID ----------
if (isset($_GET['mark_paid'])) {

    $order_id = (int)$_GET['mark_paid'];

    $stmt = $conn->prepare("UPDATE orders SET payment_status = 'paid' WHERE order_id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();

    $_SESSION['order_toast'] = 'Payment marked as paid successfully.';

    header("Location: orders.php");
    exit;
}

// ---------- FILTER ----------
$filter = isset($_GET['status']) ? sanitize($conn, $_GET['status']) : '';

if (!empty($filter)) {

    $stmt = $conn->prepare("
        SELECT o.*, u.full_name
        FROM orders o
        JOIN users u ON o.user_id = u.user_id
        WHERE o.order_status = ?
        ORDER BY o.order_date DESC
    ");

    $stmt->bind_param("s", $filter);
    $stmt->execute();

    $orders = $stmt->get_result();

} else {

    $orders = $conn->query("
        SELECT o.*, u.full_name
        FROM orders o
        JOIN users u ON o.user_id = u.user_id
        ORDER BY o.order_date DESC
    ");
}

$statuses = [
    'pending',
    'confirmed',
    'preparing',
    'out-for-delivery',
    'delivered',
    'cancelled'
];

include '../includes/admin-header.php';
?>

<style>

.orders-page {
    width: 100%;
}

/* ==================== HEADER ==================== */

.orders-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 22px;
}

.orders-title h2 {
    margin: 0;
    font-family: 'DM Serif Display', serif;
    font-size: 30px;
    color: #4b2e1f;
}

.orders-title p {
    margin: 5px 0 0;
    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    color: #8a7567;
}

/* ==================== FILTERS ==================== */

.order-filters {
    display: flex;
    flex-wrap: wrap;
    gap: 7px;
    margin-bottom: 20px;
}

.order-filter {
    text-decoration: none;
    padding: 8px 13px;
    border-radius: 9px;
    border: 1px solid #e5d8ce;
    background: #fff;
    color: #765b4a;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    font-weight: 600;
    transition: 0.2s ease;
}

.order-filter:hover {
    background: #f8eee5;
    color: #8b5e3c;
}

.order-filter.active {
    background: #4b2e1f;
    border-color: #4b2e1f;
    color: #fff;
}

/* ==================== TABLE CARD ==================== */

.orders-card {
    background: #fff;
    border: 1px solid #eadfd5;
    border-radius: 16px;
    box-shadow: 0 7px 24px rgba(75, 46, 31, 0.06);
    overflow: hidden;
}

.orders-table-wrap {
    width: 100%;
    overflow-x: auto;
}

.orders-table {
    width: 100%;
    min-width: 950px;
    margin: 0;
    border-collapse: collapse;
}

.orders-table thead th {
    background: #faf6f2;
    border-bottom: 1px solid #eadfd5;
    padding: 14px 15px;
    color: #765b4a;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    white-space: nowrap;
}

.orders-table tbody td {
    padding: 15px;
    border-bottom: 1px solid #f0e8e2;
    color: #5f5148;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    vertical-align: middle;
}

.orders-table tbody tr:last-child td {
    border-bottom: none;
}

.orders-table tbody tr {
    transition: background 0.2s ease;
}

.orders-table tbody tr:hover {
    background: #fcf8f5;
}

/* ==================== ORDER ID ==================== */

.order-id {
    color: #4b2e1f;
    font-weight: 700;
    font-size: 12px;
}

/* ==================== CUSTOMER ==================== */

.customer-name {
    color: #4b2e1f;
    font-weight: 600;
    font-size: 12px;
}

/* ==================== PRICE ==================== */

.order-price {
    color: #8b5e3c;
    font-weight: 700;
    white-space: nowrap;
}

/* ==================== PAYMENT ==================== */

.payment-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 78px;
    padding: 6px 10px;
    border-radius: 20px;
    font-family: 'Poppins', sans-serif;
    font-size: 9px;
    font-weight: 700;
    text-transform: uppercase;
}

.payment-paid {
    background: #e9f7ef;
    color: #2d7a4f;
}

.payment-pending {
    background: #fff4df;
    color: #a66a00;
}

.mark-paid-btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    margin-top: 7px;
    padding: 0;
    border: none;
    background: transparent;
    color: #8b5e3c;
    font-family: 'Poppins', sans-serif;
    font-size: 9px;
    font-weight: 600;
    cursor: pointer;
}

.mark-paid-btn:hover {
    color: #4b2e1f;
    text-decoration: underline;
}

/* ==================== STATUS FORM ==================== */

.status-form {
    display: flex;
    align-items: center;
    gap: 6px;
    min-width: 250px;
}

.status-select {
    height: 35px;
    border: 1px solid #dfd2c8;
    border-radius: 8px;
    padding: 0 30px 0 10px;
    background: #fff;
    color: #5f5148;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    outline: none;
    box-shadow: none;
}

.status-select:focus {
    border-color: #b78b69;
    box-shadow: 0 0 0 3px rgba(139, 94, 60, 0.08);
}

.update-status-btn {
    height: 35px;
    padding: 0 12px;
    border: none;
    border-radius: 8px;
    background: #4b2e1f;
    color: #fff;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s ease;
}

.update-status-btn:hover {
    background: #6a4330;
}

/* ==================== DATE ==================== */

.order-date {
    color: #7d6b60;
    white-space: nowrap;
    font-size: 10px;
}

/* ==================== VIEW BUTTON ==================== */

.view-order-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 34px;
    padding: 0 12px;
    border-radius: 8px;
    background: #f8eee5;
    border: 1px solid #e6d4c4;
    color: #8b5e3c;
    text-decoration: none;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    font-weight: 600;
    transition: 0.2s ease;
    white-space: nowrap;
}

.view-order-btn:hover {
    background: #8b5e3c;
    color: #fff;
}

/* ==================== EMPTY ==================== */

.empty-orders {
    text-align: center;
    padding: 60px 20px;
}

.empty-orders i {
    display: block;
    font-size: 35px;
    color: #cbb8aa;
    margin-bottom: 12px;
}

.empty-orders h5 {
    margin: 0 0 5px;
    color: #4b2e1f;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
}

.empty-orders p {
    margin: 0;
    color: #97867b;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
}

/* ==================== BACK BUTTON ==================== */

.back-dashboard {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    width: fit-content;
    margin: 20px auto 0;
    padding: 10px 17px;
    background: #f8eee5;
    border: 1px solid #e5d2c1;
    border-radius: 9px;
    color: #8b5e3c;
    text-decoration: none;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    font-weight: 600;
    transition: 0.2s ease;
}

.back-dashboard:hover {
    background: #8b5e3c;
    color: #fff;
}

/* ==================== MODAL ==================== */

.order-modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(45, 27, 18, 0.48);
    backdrop-filter: blur(4px);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    padding: 20px;
}

.order-modal-overlay.show {
    display: flex;
}

.order-modal {
    width: 100%;
    max-width: 390px;
    background: #fff;
    border-radius: 17px;
    padding: 27px;
    text-align: center;
    box-shadow: 0 18px 55px rgba(45, 27, 18, 0.2);
}

.order-modal-icon {
    width: 52px;
    height: 52px;
    margin: 0 auto 14px;
    border-radius: 50%;
    background: #f8eee5;
    color: #8b5e3c;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
}

.order-modal h4 {
    margin: 0 0 7px;
    color: #4b2e1f;
    font-family: 'DM Serif Display', serif;
    font-size: 22px;
}

.order-modal p {
    margin: 0;
    color: #85756b;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    line-height: 1.6;
}

.order-modal-actions {
    display: flex;
    justify-content: center;
    gap: 9px;
    margin-top: 21px;
}

.modal-cancel,
.modal-confirm {
    height: 36px;
    padding: 0 15px;
    border-radius: 8px;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    font-weight: 600;
    cursor: pointer;
}

.modal-cancel {
    background: #f7f2ee;
    border: 1px solid #e5d8ce;
    color: #765b4a;
}

.modal-confirm {
    background: #4b2e1f;
    border: 1px solid #4b2e1f;
    color: #fff;
}

/* ==================== TOAST ==================== */

.order-toast {
    position: fixed;
    top: 85px;
    right: 25px;
    z-index: 10000;
    min-width: 270px;
    padding: 13px 17px;
    border-radius: 10px;
    background: #4b2e1f;
    color: #fff;
    box-shadow: 0 8px 25px rgba(45, 27, 18, 0.2);
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 9px;
    animation: orderToastIn 0.3s ease;
}

.order-toast i {
    font-size: 15px;
}

@keyframes orderToastIn {
    from {
        opacity: 0;
        transform: translateY(-8px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ==================== RESPONSIVE ==================== */

@media (max-width: 768px) {

    .orders-header {
        align-items: flex-start;
    }

    .orders-title h2 {
        font-size: 25px;
    }

    .order-filters {
        gap: 6px;
    }

    .order-filter {
        font-size: 9px;
        padding: 7px 10px;
    }

    .order-toast {
        left: 15px;
        right: 15px;
        top: 75px;
        min-width: auto;
    }
}

</style>

<div class="orders-page">

    <div class="orders-header">

        <div class="orders-title">
            <h2>Orders</h2>
            <p>Manage customer orders and update their status.</p>
        </div>

    </div>

    <!-- FILTERS -->
    <div class="order-filters">

        <a href="orders.php"
           class="order-filter <?php echo empty($filter) ? 'active' : ''; ?>">
            All
        </a>

        <?php foreach ($statuses as $s): ?>

            <a href="orders.php?status=<?php echo urlencode($s); ?>"
               class="order-filter <?php echo $filter == $s ? 'active' : ''; ?>">

                <?php echo ucfirst(str_replace('-', ' ', $s)); ?>

            </a>

        <?php endforeach; ?>

    </div>

    <!-- ORDERS -->
    <div class="orders-card">

        <div class="orders-table-wrap">

            <?php if ($orders && $orders->num_rows > 0): ?>

                <table class="orders-table">

                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php while ($order = $orders->fetch_assoc()): ?>

                            <tr>

                                <td>
                                    <span class="order-id">
                                        #<?php echo $order['order_id']; ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="customer-name">
                                        <?php echo htmlspecialchars($order['full_name']); ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="order-price">
                                        <?php echo formatPrice($order['total_amount']); ?>
                                    </span>
                                </td>

                                <td>

                                    <?php if ($order['payment_status'] == 'paid'): ?>

                                        <span class="payment-pill payment-paid">
                                            <i class="bi bi-check-circle-fill me-1"></i>
                                            Paid
                                        </span>

                                    <?php else: ?>

                                        <span class="payment-pill payment-pending">
                                            <i class="bi bi-clock-fill me-1"></i>
                                            Pending
                                        </span>

                                        <button
                                            type="button"
                                            class="mark-paid-btn"
                                            onclick="openPaidModal(<?php echo $order['order_id']; ?>)">
                                            <i class="bi bi-check2-circle"></i>
                                            Mark as Paid
                                        </button>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <form method="POST"
                                          action="orders.php"
                                          class="status-form">

                                        <input
                                            type="hidden"
                                            name="order_id"
                                            value="<?php echo $order['order_id']; ?>">

                                        <select
                                            name="order_status"
                                            class="status-select">

                                            <?php foreach ($statuses as $s): ?>

                                                <option
                                                    value="<?php echo $s; ?>"
                                                    <?php echo $order['order_status'] == $s ? 'selected' : ''; ?>>

                                                    <?php echo ucfirst(str_replace('-', ' ', $s)); ?>

                                                </option>

                                            <?php endforeach; ?>

                                        </select>

                                        <button
                                            type="submit"
                                            name="update_status"
                                            class="update-status-btn">

                                            Update

                                        </button>

                                    </form>

                                </td>

                                <td>

                                    <span class="order-date">

                                        <?php
                                        echo date(
                                            'd M Y',
                                            strtotime($order['order_date'])
                                        );
                                        ?>

                                    </span>

                                </td>

                                <td>

                                    <a
                                        href="order-details.php?id=<?php echo $order['order_id']; ?>"
                                        class="view-order-btn">

                                        <i class="bi bi-eye-fill"></i>
                                        View

                                    </a>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    </tbody>

                </table>

            <?php else: ?>

                <div class="empty-orders">

                    <i class="bi bi-receipt"></i>

                    <h5>No Orders Found</h5>

                    <p>
                        There are no orders available for this filter.
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </div>

    <a href="dashboard.php" class="back-dashboard">
        <i class="bi bi-arrow-left"></i>
        Back to Dashboard
    </a>

</div>


<!-- ==================== PAYMENT MODAL ==================== -->

<div class="order-modal-overlay" id="paidModal">

    <div class="order-modal">

        <div class="order-modal-icon">
            <i class="bi bi-cash-coin"></i>
        </div>

        <h4>Mark Payment as Paid?</h4>

        <p>
            Confirm that the cash/payment has been received for this order.
        </p>

        <div class="order-modal-actions">

            <button
                type="button"
                class="modal-cancel"
                onclick="closePaidModal()">
                Cancel
            </button>

            <a
                href="#"
                id="confirmPaidLink"
                class="modal-confirm"
                style="display:flex;align-items:center;justify-content:center;text-decoration:none;">
                Confirm
            </a>

        </div>

    </div>

</div>


<!-- ==================== TOAST ==================== -->

<?php if (isset($_SESSION['order_toast'])): ?>

    <div class="order-toast" id="orderToast">

        <i class="bi bi-check-circle-fill"></i>

        <?php
        echo htmlspecialchars($_SESSION['order_toast']);
        unset($_SESSION['order_toast']);
        ?>

    </div>

<?php endif; ?>


<script>

function openPaidModal(orderId) {

    document.getElementById('confirmPaidLink').href =
        'orders.php?mark_paid=' + orderId;

    document.getElementById('paidModal').classList.add('show');
}

function closePaidModal() {

    document.getElementById('paidModal').classList.remove('show');
}

document.getElementById('paidModal').addEventListener('click', function(e) {

    if (e.target === this) {
        closePaidModal();
    }

});

setTimeout(function() {

    const toast = document.getElementById('orderToast');

    if (toast) {
        toast.style.opacity = '0';
        toast.style.transition = '0.3s ease';

        setTimeout(function() {
            toast.remove();
        }, 300);
    }

}, 3000);

</script>

<?php include '../includes/admin-footer.php'; ?>