<?php
include '../config/db.php';
include '../includes/functions.php';
requireAdminLogin();


/* ==================== UPDATE STATUS ==================== */

if (isset($_GET['status']) && isset($_GET['id'])) {

    $id = (int)$_GET['id'];
    $status = sanitize($conn, $_GET['status']);

    $allowedStatuses = ['pending', 'read', 'replied'];

    if (in_array($status, $allowedStatuses)) {

        $stmt = $conn->prepare("
            UPDATE contact_queries
            SET status = ?
            WHERE query_id = ?
        ");

        $stmt->bind_param("si", $status, $id);

        if ($stmt->execute()) {
            $_SESSION['contact_toast'] = 'Query status updated successfully.';
        }

        $stmt->close();
    }

    header("Location: contact-queries.php");
    exit;
}


/* ==================== FETCH QUERIES ==================== */

$queries = $conn->query("
    SELECT *
    FROM contact_queries
    ORDER BY created_at DESC
");


/* ==================== STATS ==================== */

$totalQueries = 0;
$pendingQueries = 0;
$readQueries = 0;
$repliedQueries = 0;

while ($row = $queries->fetch_assoc()) {

    $totalQueries++;

    if ($row['status'] == 'pending') {
        $pendingQueries++;
    } elseif ($row['status'] == 'read') {
        $readQueries++;
    } elseif ($row['status'] == 'replied') {
        $repliedQueries++;
    }
}

$queries->data_seek(0);


include '../includes/admin-header.php';
?>

<style>

/* ==================== PAGE ==================== */

.contact-query-page {
    width: 100%;
}


/* ==================== HEADER ==================== */

.contact-query-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 25px;
}

.contact-query-title h1 {
    margin: 0;
    font-family: 'DM Serif Display', serif;
    font-size: 30px;
    color: #4b2e1f;
}

.contact-query-title p {
    margin: 6px 0 0;
    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    color: #8d7b70;
}


/* ==================== STATS ==================== */

.contact-query-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    margin-bottom: 22px;
}

.contact-query-stat {
    background: #fff;
    border: 1px solid #eadfd5;
    border-radius: 14px;
    padding: 17px;
    display: flex;
    align-items: center;
    gap: 12px;
    transition: 0.25s ease;
}

.contact-query-stat:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 22px rgba(75, 46, 31, 0.08);
    border-color: #d8c4b3;
}

.contact-query-stat-icon {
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

.contact-query-stat-icon i {
    font-size: 18px;
}

.contact-query-stat small {
    display: block;
    font-family: 'Poppins', sans-serif;
    font-size: 9px;
    color: #9a8980;
    margin-bottom: 2px;
}

.contact-query-stat strong {
    display: block;
    font-family: 'Poppins', sans-serif;
    font-size: 19px;
    color: #4b2e1f;
}


/* ==================== TABLE CARD ==================== */

.contact-query-table-card {
    background: #fff;
    border: 1px solid #eadfd5;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(75, 46, 31, 0.05);
}

.contact-query-table-header {
    padding: 17px 20px;
    border-bottom: 1px solid #eee3da;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.contact-query-table-header h3 {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    font-weight: 600;
    color: #4b2e1f;
}

.contact-query-table-header span {
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    color: #9a8980;
}


/* ==================== TABLE ==================== */

.contact-query-table-wrap {
    width: 100%;
    overflow-x: auto;
}

.contact-query-table {
    width: 100%;
    min-width: 1050px;
    border-collapse: collapse;
}

.contact-query-table thead th {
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

.contact-query-table tbody td {
    padding: 15px 18px;
    border-bottom: 1px solid #f1e9e3;
    color: #66564c;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    vertical-align: middle;
}

.contact-query-table tbody tr {
    transition: 0.2s ease;
}

.contact-query-table tbody tr:hover {
    background: #fdf9f5;
}

.contact-query-table tbody tr:last-child td {
    border-bottom: none;
}


/* ==================== CUSTOMER ==================== */

.contact-customer {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 150px;
}

.contact-avatar {
    width: 38px;
    height: 38px;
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

.contact-customer:hover .contact-avatar {
    background: #8b5e3c;
    color: #fff;
    transform: scale(1.08);
    box-shadow: 0 5px 12px rgba(139, 94, 60, 0.16);
}

.contact-customer-name {
    font-size: 12px;
    font-weight: 600;
    color: #4b2e1f;
}


/* ==================== EMAIL ==================== */

.contact-email {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    color: #66564c;
    white-space: nowrap;
}

.contact-email i {
    color: #8b5e3c;
    font-size: 12px;
}


/* ==================== SUBJECT ==================== */

.contact-subject {
    max-width: 180px;
    color: #4b2e1f;
    font-size: 11px;
    font-weight: 600;
}


/* ==================== MESSAGE ==================== */

.contact-message {
    max-width: 300px;
    line-height: 1.6;
    color: #75655b;
}

.contact-message i {
    color: #b99d87;
    margin-right: 5px;
}


/* ==================== STATUS ==================== */

.contact-status {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-width: 88px;
    padding: 7px 11px;
    border-radius: 20px;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    font-weight: 600;
    white-space: nowrap;
    transition: 0.2s ease;
}

.contact-status:hover {
    transform: translateY(-2px);
}

.contact-status.pending {
    background: #fff7e5;
    border: 1px solid #f1dfb6;
    color: #98722b;
}

.contact-status.read {
    background: #edf5fb;
    border: 1px solid #d3e5f2;
    color: #477797;
}

.contact-status.replied {
    background: #edf8f0;
    border: 1px solid #d4ead9;
    color: #438052;
}


/* ==================== DATE ==================== */

.contact-date {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
    color: #76665d;
}

.contact-date i {
    color: #8b5e3c;
    font-size: 12px;
}


/* ==================== ACTION ==================== */

.contact-action-btn {
    height: 36px;
    padding: 0 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    border-radius: 9px;
    background: #edf8f0;
    border: 1px solid #d4ead9;
    color: #438052;
    text-decoration: none;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    font-weight: 600;
    white-space: nowrap;
    transition: 0.2s ease;
}

.contact-action-btn i {
    font-size: 13px;
}

.contact-action-btn:hover {
    background: #438052;
    border-color: #438052;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 5px 12px rgba(67, 128, 82, 0.18);
}


/* ==================== REPLIED LABEL ==================== */

.contact-replied-label {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 36px;
    padding: 0 12px;
    border-radius: 9px;
    background: #f7f3ef;
    border: 1px solid #e4dcd5;
    color: #88786e;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    font-weight: 600;
}

.contact-replied-label i {
    font-size: 13px;
    color: #6e9b78;
}


/* ==================== EMPTY ==================== */

.contact-empty {
    text-align: center;
    padding: 55px 20px !important;
}

.contact-empty i {
    display: block;
    font-size: 36px;
    color: #c9b5a5;
    margin-bottom: 10px;
}

.contact-empty strong {
    display: block;
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    color: #6d5c52;
    margin-bottom: 4px;
}

.contact-empty span {
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    color: #a29288;
}


/* ==================== TOAST ==================== */

.contact-toast {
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
    animation: contactToastIn 0.3s ease;
}

.contact-toast i {
    font-size: 16px;
    color: #e4c39b;
}

@keyframes contactToastIn {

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

@media (max-width: 1000px) {

    .contact-query-stats {
        grid-template-columns: repeat(2, 1fr);
    }

}

@media (max-width: 650px) {

    .contact-query-stats {
        grid-template-columns: 1fr;
    }

    .contact-query-table-header {
        padding: 15px;
    }

    .contact-query-table thead th,
    .contact-query-table tbody td {
        padding: 12px 14px;
    }

}

</style>


<div class="contact-query-page">

    <!-- ==================== HEADER ==================== -->

    <div class="contact-query-header">

        <div class="contact-query-title">

            <h1>Contact Queries</h1>

            <p>
                Manage customer messages and contact requests.
            </p>

        </div>

    </div>


    <!-- ==================== STATS ==================== -->

    <div class="contact-query-stats">

        <div class="contact-query-stat">

            <div class="contact-query-stat-icon">
                <i class="bi bi-chat-left-text-fill"></i>
            </div>

            <div>

                <small>Total Queries</small>

                <strong>
                    <?php echo $totalQueries; ?>
                </strong>

            </div>

        </div>


        <div class="contact-query-stat">

            <div class="contact-query-stat-icon">
                <i class="bi bi-hourglass-split"></i>
            </div>

            <div>

                <small>Pending</small>

                <strong>
                    <?php echo $pendingQueries; ?>
                </strong>

            </div>

        </div>


        <div class="contact-query-stat">

            <div class="contact-query-stat-icon">
                <i class="bi bi-envelope-open-fill"></i>
            </div>

            <div>

                <small>Read</small>

                <strong>
                    <?php echo $readQueries; ?>
                </strong>

            </div>

        </div>


        <div class="contact-query-stat">

            <div class="contact-query-stat-icon">
                <i class="bi bi-check-circle-fill"></i>
            </div>

            <div>

                <small>Replied</small>

                <strong>
                    <?php echo $repliedQueries; ?>
                </strong>

            </div>

        </div>

    </div>


    <!-- ==================== TABLE ==================== -->

    <div class="contact-query-table-card">

        <div class="contact-query-table-header">

            <h3>Customer Messages</h3>

            <span>

                <?php echo $totalQueries; ?>

                quer<?php echo $totalQueries != 1 ? 'ies' : 'y'; ?>

            </span>

        </div>


        <div class="contact-query-table-wrap">

            <table class="contact-query-table">

                <thead>

                    <tr>

                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>

                    </tr>

                </thead>


                <tbody>

                    <?php if ($totalQueries === 0): ?>

                        <tr>

                            <td colspan="7" class="contact-empty">

                                <i class="bi bi-chat-left-text"></i>

                                <strong>No contact queries found</strong>

                                <span>
                                    Customer messages will appear here.
                                </span>

                            </td>

                        </tr>

                    <?php else: ?>


                        <?php while ($q = $queries->fetch_assoc()): ?>

                            <?php

                            $customerName = $q['name'];

                            $initial = strtoupper(
                                substr(trim($customerName), 0, 1)
                            );

                            $status = strtolower($q['status']);

                            $message = $q['message'];

                            if (strlen($message) > 60) {
                                $message = substr($message, 0, 60) . '...';
                            }

                            ?>

                            <tr>

                                <!-- NAME -->

                                <td>

                                    <div class="contact-customer">

                                        <div class="contact-avatar">

                                            <?php echo htmlspecialchars($initial); ?>

                                        </div>

                                        <div class="contact-customer-name">

                                            <?php echo htmlspecialchars($customerName); ?>

                                        </div>

                                    </div>

                                </td>


                                <!-- EMAIL -->

                                <td>

                                    <span class="contact-email">

                                        <i class="bi bi-envelope-fill"></i>

                                        <?php echo htmlspecialchars($q['email']); ?>

                                    </span>

                                </td>


                                <!-- SUBJECT -->

                                <td>

                                    <div class="contact-subject">

                                        <?php echo htmlspecialchars($q['subject']); ?>

                                    </div>

                                </td>


                                <!-- MESSAGE -->

                                <td>

                                    <div class="contact-message">

                                        <i class="bi bi-quote"></i>

                                        <?php echo htmlspecialchars($message); ?>

                                    </div>

                                </td>


                                <!-- STATUS -->

                                <td>

                                    <span class="contact-status <?php echo htmlspecialchars($status); ?>">

                                        <?php if ($status == 'replied'): ?>

                                            <i class="bi bi-check-circle-fill"></i>

                                        <?php elseif ($status == 'read'): ?>

                                            <i class="bi bi-envelope-open-fill"></i>

                                        <?php else: ?>

                                            <i class="bi bi-clock-fill"></i>

                                        <?php endif; ?>

                                        <?php echo ucfirst(htmlspecialchars($status)); ?>

                                    </span>

                                </td>


                                <!-- DATE -->

                                <td>

                                    <span class="contact-date">

                                        <i class="bi bi-calendar3"></i>

                                        <?php echo date('d M Y', strtotime($q['created_at'])); ?>

                                    </span>

                                </td>


                                <!-- ACTION -->

                                <td>

                                    <?php if ($status == 'replied'): ?>

                                        <span class="contact-replied-label">

                                            <i class="bi bi-check2"></i>

                                            Replied

                                        </span>

                                    <?php else: ?>

                                        <a
                                            href="contact-queries.php?id=<?php echo (int)$q['query_id']; ?>&status=replied"
                                            class="contact-action-btn"
                                        >

                                            <i class="bi bi-check-lg"></i>

                                            Mark Replied

                                        </a>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>


<?php

/* ==================== TOAST ==================== */

if (isset($_SESSION['contact_toast'])):

    $contactToast = $_SESSION['contact_toast'];

    unset($_SESSION['contact_toast']);

?>

<div class="contact-toast" id="contactToast">

    <i class="bi bi-check-circle-fill"></i>

    <span>
        <?php echo htmlspecialchars($contactToast); ?>
    </span>

</div>

<script>

setTimeout(function () {

    const toast = document.getElementById('contactToast');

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


<?php include '../includes/admin-footer.php'; ?>