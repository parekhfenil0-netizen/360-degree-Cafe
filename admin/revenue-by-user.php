<?php
include '../config/db.php';
include '../includes/functions.php';
requireAdminLogin();

// ---------- REVENUE BY USER (sirf paid orders count honge) ----------
$sql = "SELECT u.user_id, u.full_name, u.email, u.phone,
               COUNT(o.order_id) as total_orders,
               SUM(o.total_amount) as total_spent
        FROM orders o
        JOIN users u ON o.user_id = u.user_id
        WHERE o.payment_status = 'paid'
        GROUP BY o.user_id
        ORDER BY total_spent DESC";
$revenue_data = $conn->query($sql);

$grand_total = $conn->query("SELECT SUM(total_amount) as s FROM orders WHERE payment_status='paid'")->fetch_assoc()['s'];

include '../includes/admin-header.php';
?>

<h2 class="mb-2">Revenue by Customer</h2>
<p class="text-muted mb-4">Breakdown of how much each customer has paid so far (based on completed/paid orders only).</p>

<div class="card p-3 mb-4" style="max-width:300px;">
    <small class="text-muted">Total Revenue Collected</small>
    <h3><?php echo formatPrice($grand_total ?? 0); ?></h3>
</div>

<div class="card p-3">
    <table class="table align-middle">
        <thead>
            <tr>
                <th>Customer</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Total Orders</th>
                <th>Total Paid</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($revenue_data->num_rows > 0): ?>
                <?php while ($row = $revenue_data->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo $row['total_orders']; ?></td>
                        <td class="fw-bold"><?php echo formatPrice($row['total_spent']); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-center text-muted">No paid orders yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<a href="dashboard.php" class="btn btn-outline-dark mt-3">← Back to Dashboard</a>

<?php include '../includes/admin-footer.php'; ?>
