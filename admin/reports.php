<?php
include '../config/db.php';
include '../includes/functions.php';
requireAdminLogin();

$from = isset($_GET['from']) ? sanitize($conn, $_GET['from']) : date('Y-m-01');
$to   = isset($_GET['to']) ? sanitize($conn, $_GET['to']) : date('Y-m-d');

if ($from > $to) {
    $temp = $from;
    $from = $to;
    $to = $temp;
}

// ---------- DAILY SALES ----------
$sql = "SELECT DATE(order_date) AS sale_date,
               COUNT(*) AS total_orders,
               SUM(total_amount) AS total_sales
        FROM orders
        WHERE payment_status = 'paid'
        AND DATE(order_date) BETWEEN ? AND ?
        GROUP BY DATE(order_date)
        ORDER BY sale_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $from, $to);
$stmt->execute();
$report = $stmt->get_result();

// ---------- TOTALS ----------
$total_sql = "SELECT COUNT(*) AS c,
                     COALESCE(SUM(total_amount), 0) AS s
              FROM orders
              WHERE payment_status = 'paid'
              AND DATE(order_date) BETWEEN ? AND ?";

$stmt2 = $conn->prepare($total_sql);
$stmt2->bind_param("ss", $from, $to);
$stmt2->execute();
$totals = $stmt2->get_result()->fetch_assoc();

// ---------- TOP SELLING ITEMS ----------
$top_sql = "SELECT m.item_name,
                   SUM(oi.quantity) AS total_qty
            FROM order_items oi
            JOIN menu_items m ON oi.item_id = m.item_id
            JOIN orders o ON oi.order_id = o.order_id
            WHERE o.payment_status = 'paid'
            AND DATE(o.order_date) BETWEEN ? AND ?
            GROUP BY oi.item_id, m.item_name
            ORDER BY total_qty DESC
            LIMIT 5";

$stmt3 = $conn->prepare($top_sql);
$stmt3->bind_param("ss", $from, $to);
$stmt3->execute();
$top_items = $stmt3->get_result();

include '../includes/admin-header.php';
?>

<style>
/* ================= REPORTS PAGE ================= */

.reports-page {
    animation: reportFade .45s ease;
}

@keyframes reportFade {
    from {
        opacity: 0;
        transform: translateY(8px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Header */

.reports-heading {
    margin-bottom: 24px;
}

.reports-heading h2 {
    font-family: "DM Serif Display", serif;
    font-size: 32px;
    color: #3b2418;
    margin: 0 0 6px;
}

.reports-heading p {
    margin: 0;
    color: #8a7568;
    font-size: 14px;
}

/* Filter */

.report-filter {
    background: #fff;
    border: 1px solid #eadfd6;
    border-radius: 18px;
    padding: 20px;
    margin-bottom: 24px;
    box-shadow: 0 8px 24px rgba(71, 45, 31, .05);
}

.filter-title {
    font-size: 14px;
    font-weight: 700;
    color: #4b3023;
    margin-bottom: 14px;
}

.filter-row {
    display: flex;
    align-items: end;
    gap: 14px;
}

.filter-field {
    flex: 1;
}

.filter-field label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: #806b5e;
    margin-bottom: 6px;
}

.filter-field input {
    height: 44px;
    border: 1px solid #dfd2c8;
    border-radius: 10px;
    font-size: 13px;
    color: #3f2a20;
    background: #fffdfb;
}

.filter-field input:focus {
    border-color: #b88a5a;
    box-shadow: 0 0 0 3px rgba(184, 138, 90, .12);
}

.filter-btn {
    height: 44px;
    padding: 0 22px;
    border: 0;
    border-radius: 10px;
    background: #3d281d;
    color: #fff;
    font-size: 13px;
    font-weight: 600;
    transition: .25s ease;
}

.filter-btn:hover {
    background: #b47a45;
    transform: translateY(-2px);
}

/* KPI Cards */

.report-stat-card {
    background: #fff;
    border: 1px solid #eadfd6;
    border-radius: 18px;
    padding: 22px;
    height: 100%;
    position: relative;
    overflow: hidden;
    box-shadow: 0 8px 24px rgba(71, 45, 31, .05);
    transition: .28s ease;
}

.report-stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 30px rgba(71, 45, 31, .10);
    border-color: #d9c1ad;
}

.report-stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    background: #f5e8dc;
    color: #8a5935;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
    margin-bottom: 16px;
    transition: .25s ease;
}

.report-stat-card:hover .report-stat-icon {
    transform: scale(1.08) rotate(-3deg);
}

.report-stat-label {
    font-size: 12px;
    color: #927d70;
    font-weight: 600;
    margin-bottom: 5px;
}

.report-stat-value {
    font-family: "DM Serif Display", serif;
    font-size: 29px;
    color: #3b2418;
    line-height: 1.1;
}

/* Main cards */

.report-card {
    background: #fff;
    border: 1px solid #eadfd6;
    border-radius: 18px;
    box-shadow: 0 8px 24px rgba(71, 45, 31, .05);
    overflow: hidden;
    height: 100%;
}

.report-card-header {
    padding: 20px 22px;
    border-bottom: 1px solid #eee3db;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.report-card-title {
    display: flex;
    align-items: center;
    gap: 10px;
}

.report-card-title .icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: #f5e8dc;
    color: #8a5935;
    display: flex;
    align-items: center;
    justify-content: center;
}

.report-card-title h5 {
    margin: 0;
    font-size: 15px;
    font-weight: 700;
    color: #432b1e;
}

.report-card-title small {
    display: block;
    color: #9a8679;
    font-size: 11px;
    margin-top: 2px;
}

.report-card-body {
    padding: 0;
}

/* Tables */

.report-table {
    margin: 0;
}

.report-table thead th {
    background: #fcf8f5;
    color: #806b5e;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .5px;
    border: 0;
    padding: 14px 18px;
    white-space: nowrap;
}

.report-table tbody td {
    padding: 15px 18px;
    border-color: #f0e6df;
    color: #51392c;
    font-size: 13px;
    vertical-align: middle;
}

.report-table tbody tr {
    transition: background .2s ease;
}

.report-table tbody tr:hover {
    background: #fcf7f2;
}

.date-cell {
    display: flex;
    align-items: center;
    gap: 9px;
    font-weight: 600;
}

.date-icon {
    width: 30px;
    height: 30px;
    border-radius: 8px;
    background: #f7eee7;
    color: #98653f;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
}

.order-count {
    display: inline-flex;
    min-width: 34px;
    height: 28px;
    padding: 0 9px;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    background: #f4eee9;
    color: #624535;
    font-weight: 700;
}

.sales-amount {
    color: #6d4428;
    font-weight: 700;
}

.item-name {
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 600;
}

.item-rank {
    width: 29px;
    height: 29px;
    border-radius: 8px;
    background: #f5e8dc;
    color: #8b5b39;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 700;
    transition: .2s ease;
}

.report-table tbody tr:hover .item-rank {
    transform: scale(1.08);
    background: #ead7c6;
}

/* Empty state */

.report-empty {
    padding: 45px 20px;
    text-align: center;
    color: #9b877a;
}

.report-empty i {
    font-size: 34px;
    display: block;
    margin-bottom: 10px;
    color: #cbb7a7;
}

.report-empty p {
    margin: 0;
    font-size: 13px;
}

/* Responsive */

@media (max-width: 767px) {
    .reports-heading h2 {
        font-size: 27px;
    }

    .filter-row {
        flex-direction: column;
        align-items: stretch;
    }

    .filter-btn {
        width: 100%;
    }

    .report-card-header {
        padding: 17px;
    }

    .report-table {
        min-width: 550px;
    }

    .report-card-body {
        overflow-x: auto;
    }
}
</style>

<div class="reports-page">

    <!-- PAGE HEADING -->
    <div class="reports-heading">
        <h2>Sales Reports</h2>
        <p>Track your café sales, orders and best-selling items.</p>
    </div>

    <!-- DATE FILTER -->
    <div class="report-filter">

        <div class="filter-title">
            <i class="bi bi-funnel me-1"></i>
            Filter Sales Report
        </div>

        <form method="GET" action="reports.php">

            <div class="filter-row">

                <div class="filter-field">
                    <label>From Date</label>
                    <input
                        type="date"
                        name="from"
                        class="form-control"
                        value="<?php echo htmlspecialchars($from); ?>"
                    >
                </div>

                <div class="filter-field">
                    <label>To Date</label>
                    <input
                        type="date"
                        name="to"
                        class="form-control"
                        value="<?php echo htmlspecialchars($to); ?>"
                    >
                </div>

                <button type="submit" class="filter-btn">
                    <i class="bi bi-search me-1"></i>
                    Apply Filter
                </button>

            </div>

        </form>

    </div>

    <!-- STAT CARDS -->
    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="report-stat-card">

                <div class="report-stat-icon">
                    <i class="bi bi-receipt-cutoff"></i>
                </div>

                <div class="report-stat-label">
                    TOTAL PAID ORDERS
                </div>

                <div class="report-stat-value">
                    <?php echo (int)($totals['c'] ?? 0); ?>
                </div>

            </div>
        </div>

        <div class="col-md-6">
            <div class="report-stat-card">

                <div class="report-stat-icon">
                    <i class="bi bi-currency-rupee"></i>
                </div>

                <div class="report-stat-label">
                    TOTAL SALES
                </div>

                <div class="report-stat-value">
                    <?php echo formatPrice($totals['s'] ?? 0); ?>
                </div>

            </div>
        </div>

    </div>

    <!-- REPORT TABLES -->
    <div class="row g-4">

        <!-- DAILY SALES -->
        <div class="col-lg-7">

            <div class="report-card">

                <div class="report-card-header">

                    <div class="report-card-title">

                        <div class="icon">
                            <i class="bi bi-bar-chart-line"></i>
                        </div>

                        <div>
                            <h5>Daily Sales</h5>
                            <small>Sales performance by date</small>
                        </div>

                    </div>

                    <i class="bi bi-calendar3 text-muted"></i>

                </div>

                <div class="report-card-body">

                    <?php if ($report->num_rows > 0): ?>

                        <table class="table report-table">

                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Orders</th>
                                    <th>Sales</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php while ($row = $report->fetch_assoc()): ?>

                                    <tr>

                                        <td>
                                            <div class="date-cell">

                                                <span class="date-icon">
                                                    <i class="bi bi-calendar-event"></i>
                                                </span>

                                                <?php
                                                echo date(
                                                    'd M Y',
                                                    strtotime($row['sale_date'])
                                                );
                                                ?>

                                            </div>
                                        </td>

                                        <td>
                                            <span class="order-count">
                                                <?php echo (int)$row['total_orders']; ?>
                                            </span>
                                        </td>

                                        <td>
                                            <span class="sales-amount">
                                                <?php echo formatPrice($row['total_sales']); ?>
                                            </span>
                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            </tbody>

                        </table>

                    <?php else: ?>

                        <div class="report-empty">
                            <i class="bi bi-bar-chart"></i>
                            <p>No sales found for the selected date range.</p>
                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>

        <!-- TOP SELLING ITEMS -->
        <div class="col-lg-5">

            <div class="report-card">

                <div class="report-card-header">

                    <div class="report-card-title">

                        <div class="icon">
                            <i class="bi bi-trophy"></i>
                        </div>

                        <div>
                            <h5>Top Selling Items</h5>
                            <small>Best performers in selected period</small>
                        </div>

                    </div>

                    <i class="bi bi-stars text-muted"></i>

                </div>

                <div class="report-card-body">

                    <?php if ($top_items->num_rows > 0): ?>

                        <table class="table report-table">

                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Qty Sold</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php
                                $rank = 1;
                                while ($item = $top_items->fetch_assoc()):
                                ?>

                                    <tr>

                                        <td>

                                            <div class="item-name">

                                                <span class="item-rank">
                                                    <?php echo $rank; ?>
                                                </span>

                                                <span>
                                                    <?php
                                                    echo htmlspecialchars(
                                                        $item['item_name']
                                                    );
                                                    ?>
                                                </span>

                                            </div>

                                        </td>

                                        <td>

                                            <span class="order-count">
                                                <?php echo (int)$item['total_qty']; ?>
                                            </span>

                                        </td>

                                    </tr>

                                <?php
                                $rank++;
                                endwhile;
                                ?>

                            </tbody>

                        </table>

                    <?php else: ?>

                        <div class="report-empty">
                            <i class="bi bi-trophy"></i>
                            <p>No selling item data available.</p>
                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include '../includes/admin-footer.php'; ?>