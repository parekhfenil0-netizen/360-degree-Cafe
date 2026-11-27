<?php
include '../config/db.php';
include '../includes/functions.php';
requireAdminLogin();

// ---------- BLOCK / UNBLOCK USER ----------
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];

    $conn->query("
        UPDATE users 
        SET status = IF(status='active','blocked','active') 
        WHERE user_id = $id
    ");

    $_SESSION['user_toast'] = 'User status updated successfully.';
    header("Location: users.php");
    exit;
}

$users = $conn->query("SELECT * FROM users ORDER BY user_id DESC");

// ---------- COUNTS ----------
$totalUsers = 0;
$activeUsers = 0;
$blockedUsers = 0;

$countResult = $conn->query("
    SELECT 
        COUNT(*) AS total,
        SUM(status = 'active') AS active,
        SUM(status = 'blocked') AS blocked
    FROM users
");

if ($countResult) {
    $counts = $countResult->fetch_assoc();
    $totalUsers = $counts['total'];
    $activeUsers = $counts['active'];
    $blockedUsers = $counts['blocked'];
}

include '../includes/admin-header.php';
?>

<style>
    .users-page {
        width: 100%;
    }

    /* ---------- PAGE HEADER ---------- */

    .users-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .users-title {
        margin: 0;
        font-family: 'DM Serif Display', serif;
        font-size: 30px;
        color: #4b2e1f;
    }

    .users-subtitle {
        margin: 5px 0 0;
        color: #8d7666;
        font-family: 'Poppins', sans-serif;
        font-size: 12px;
    }

    /* ---------- STATS ---------- */

    .user-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 22px;
    }

    .user-stat-card {
        background: #fff;
        border: 1px solid #eadfd5;
        border-radius: 14px;
        padding: 17px 19px;
        display: flex;
        align-items: center;
        gap: 13px;
        transition: 0.2s ease;
    }

    .user-stat-card:hover {
        box-shadow: 0 7px 18px rgba(75, 46, 31, 0.08);
        border-color: #dcc8b8;
    }

    .user-stat-icon {
        width: 43px;
        height: 43px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .total-icon {
        background: #f5eadf;
        color: #8b5e3c;
    }

    .active-icon {
        background: #edf7ef;
        color: #4f8a5b;
    }

    .blocked-icon {
        background: #fdf0ef;
        color: #b94a48;
    }

    .user-stat-label {
        font-family: 'Poppins', sans-serif;
        font-size: 10px;
        color: #967f70;
        margin-bottom: 2px;
    }

    .user-stat-number {
        font-family: 'Poppins', sans-serif;
        font-size: 20px;
        font-weight: 700;
        color: #4b2e1f;
    }

    /* ---------- TABLE CARD ---------- */

    .users-card {
        background: #fff;
        border: 1px solid #eadfd5;
        border-radius: 15px;
        overflow: hidden;
    }

    .users-card-header {
        padding: 17px 20px;
        border-bottom: 1px solid #eee3da;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .users-card-title {
        margin: 0;
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        font-weight: 700;
        color: #4b2e1f;
    }

    .users-count {
        background: #f8eee5;
        color: #8b5e3c;
        border-radius: 20px;
        padding: 5px 11px;
        font-family: 'Poppins', sans-serif;
        font-size: 10px;
        font-weight: 600;
    }

    .users-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .users-table {
        width: 100%;
        margin: 0;
        border-collapse: collapse;
        min-width: 900px;
    }

    .users-table thead th {
        background: #fcf8f4;
        color: #8b7464;
        font-family: 'Poppins', sans-serif;
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        padding: 13px 16px;
        border-bottom: 1px solid #eee3da;
        white-space: nowrap;
    }

    .users-table tbody td {
        padding: 12px 16px;
        font-family: 'Poppins', sans-serif;
        font-size: 12px;
        color: #665247;
        border-bottom: 1px solid #f1e9e2;
        vertical-align: middle;
        white-space: nowrap;
    }

    .users-table tbody tr {
        transition: background 0.2s ease;
    }

    .users-table tbody tr:hover {
        background: #fdf9f5;
    }

    .users-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* ---------- USER NAME ---------- */

    .user-name {
        color: #4b2e1f;
        font-size: 13px;
        font-weight: 600;
    }

    .user-email {
        color: #77665b;
        font-size: 11px;
    }

    .user-phone,
    .user-city {
        color: #6f5b4e;
        font-size: 11px;
    }

    /* ---------- STATUS ---------- */

    .user-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 90px;
        padding: 7px 12px;
        border-radius: 20px;
        font-family: 'Poppins', sans-serif;
        font-size: 10px;
        font-weight: 600;
    }

    .active-status {
        background: #edf7ef;
        color: #4f8a5b;
    }

    .blocked-status {
        background: #fdf0ef;
        color: #b94a48;
    }

    .status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        margin-right: 6px;
        background: currentColor;
    }

    /* ---------- ACTION ---------- */

    .user-action {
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

    .user-action i {
        font-size: 13px;
    }

    .block-action {
        color: #b94a48;
        background: #fdf0ef;
        border-color: #f1d3d1;
    }

    .block-action:hover {
        background: #b94a48;
        color: #fff;
    }

    .unblock-action {
        color: #4f8a5b;
        background: #edf7ef;
        border-color: #d4ead8;
    }

    .unblock-action:hover {
        background: #4f8a5b;
        color: #fff;
    }

    /* ---------- BACK BUTTON ---------- */

    .back-dashboard {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-top: 18px;
        padding: 9px 14px;
        border: 1px solid #dccfc5;
        border-radius: 9px;
        color: #6d5749;
        background: #fff;
        text-decoration: none;
        font-family: 'Poppins', sans-serif;
        font-size: 11px;
        font-weight: 600;
        transition: 0.2s ease;
    }

    .back-dashboard:hover {
        background: #f8eee5;
        color: #8b5e3c;
        border-color: #d5bda9;
    }

    /* ---------- DELETE/BLOCK MODAL ---------- */

    .user-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(46, 29, 20, 0.45);
        backdrop-filter: blur(4px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        padding: 20px;
    }

    .user-modal-overlay.show {
        display: flex;
    }

    .user-modal {
        width: 100%;
        max-width: 400px;
        background: #fff;
        border-radius: 17px;
        padding: 28px;
        text-align: center;
        box-shadow: 0 20px 50px rgba(50, 30, 20, 0.2);
        animation: modalShow 0.2s ease;
    }

    @keyframes modalShow {
        from {
            opacity: 0;
            transform: scale(0.95);
        }

        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .modal-icon {
        width: 54px;
        height: 54px;
        border-radius: 50%;
        background: #fdf0ef;
        color: #b94a48;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size: 22px;
    }

    .modal-title {
        margin: 0 0 7px;
        font-family: 'DM Serif Display', serif;
        color: #4b2e1f;
        font-size: 23px;
    }

    .modal-text {
        margin: 0 0 22px;
        color: #806e62;
        font-family: 'Poppins', sans-serif;
        font-size: 12px;
        line-height: 1.6;
    }

    .modal-buttons {
        display: flex;
        gap: 10px;
    }

    .modal-btn {
        flex: 1;
        height: 40px;
        border-radius: 9px;
        font-family: 'Poppins', sans-serif;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s ease;
    }

    .cancel-modal {
        background: #fff;
        color: #6d5749;
        border: 1px solid #d9ccc2;
    }

    .cancel-modal:hover {
        background: #f7f1ec;
    }

    .confirm-modal {
        background: #b94a48;
        color: #fff;
        border: 1px solid #b94a48;
    }

    .confirm-modal:hover {
        background: #9f3d3b;
    }

    /* ---------- TOAST ---------- */

    .user-toast {
        position: fixed;
        top: 85px;
        right: 25px;
        z-index: 10000;
        background: #fff;
        border: 1px solid #dfd1c6;
        border-left: 4px solid #8b5e3c;
        border-radius: 10px;
        padding: 12px 17px;
        min-width: 260px;
        box-shadow: 0 10px 30px rgba(55, 35, 24, 0.13);
        color: #5c473a;
        font-family: 'Poppins', sans-serif;
        font-size: 11px;
        font-weight: 500;
        animation: toastIn 0.25s ease;
    }

    @keyframes toastIn {
        from {
            opacity: 0;
            transform: translateX(20px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    /* ---------- RESPONSIVE ---------- */

    @media (max-width: 900px) {
        .user-stats {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .users-title {
            font-size: 25px;
        }

        .users-header {
            align-items: flex-start;
        }

        .users-card-header {
            padding: 14px;
        }

        .user-modal {
            padding: 23px;
        }
    }
</style>

<div class="users-page">

    <!-- PAGE HEADER -->
    <div class="users-header">
        <div>
            <h2 class="users-title">Users</h2>
            <p class="users-subtitle">
                Manage registered customers and their account status.
            </p>
        </div>
    </div>

    <!-- STATS -->
    <div class="user-stats">

        <div class="user-stat-card">
            <div class="user-stat-icon total-icon">
                <i class="bi bi-people-fill"></i>
            </div>
            <div>
                <div class="user-stat-label">TOTAL USERS</div>
                <div class="user-stat-number">
                    <?php echo $totalUsers; ?>
                </div>
            </div>
        </div>

        <div class="user-stat-card">
            <div class="user-stat-icon active-icon">
                <i class="bi bi-person-check-fill"></i>
            </div>
            <div>
                <div class="user-stat-label">ACTIVE USERS</div>
                <div class="user-stat-number">
                    <?php echo $activeUsers; ?>
                </div>
            </div>
        </div>

        <div class="user-stat-card">
            <div class="user-stat-icon blocked-icon">
                <i class="bi bi-person-x-fill"></i>
            </div>
            <div>
                <div class="user-stat-label">BLOCKED USERS</div>
                <div class="user-stat-number">
                    <?php echo $blockedUsers; ?>
                </div>
            </div>
        </div>

    </div>

    <!-- USERS TABLE -->
    <div class="users-card">

        <div class="users-card-header">
            <h3 class="users-card-title">
                Registered Users
            </h3>

            <span class="users-count">
                <?php echo $totalUsers; ?> Users
            </span>
        </div>

        <div class="users-table-wrap">

            <table class="users-table">

                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>City</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($users && $users->num_rows > 0): ?>

                        <?php while ($user = $users->fetch_assoc()): ?>

                            <tr>

                                <td>
                                    <div class="user-name">
                                        <?php echo htmlspecialchars($user['full_name']); ?>
                                    </div>
                                </td>

                                <td>
                                    <div class="user-email">
                                        <?php echo htmlspecialchars($user['email']); ?>
                                    </div>
                                </td>

                                <td>
                                    <div class="user-phone">
                                        <?php echo htmlspecialchars($user['phone'] ?? '-'); ?>
                                    </div>
                                </td>

                                <td>
                                    <div class="user-city">
                                        <?php echo htmlspecialchars($user['city'] ?? '-'); ?>
                                    </div>
                                </td>

                                <td>

                                    <?php if ($user['status'] == 'active'): ?>

                                        <span class="user-status active-status">
                                            <span class="status-dot"></span>
                                            Active
                                        </span>

                                    <?php else: ?>

                                        <span class="user-status blocked-status">
                                            <span class="status-dot"></span>
                                            Blocked
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>
                                    <?php
                                    echo !empty($user['created_at'])
                                        ? date('d M Y', strtotime($user['created_at']))
                                        : '-';
                                    ?>
                                </td>

                                <td>

                                    <?php if ($user['status'] == 'active'): ?>

                                        <button
                                            type="button"
                                            class="user-action block-action"
                                            onclick="openUserModal(
                                                <?php echo $user['user_id']; ?>,
                                                'Block User',
                                                'Are you sure you want to block this user?',
                                                'bi-person-x-fill'
                                            )"
                                        >
                                            <i class="bi bi-person-x-fill"></i>
                                            Block
                                        </button>

                                    <?php else: ?>

                                        <button
                                            type="button"
                                            class="user-action unblock-action"
                                            onclick="openUserModal(
                                                <?php echo $user['user_id']; ?>,
                                                'Unblock User',
                                                'Are you sure you want to unblock this user?',
                                                'bi-person-check-fill'
                                            )"
                                        >
                                            <i class="bi bi-person-check-fill"></i>
                                            Unblock
                                        </button>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" style="text-align:center; padding:35px;">
                                No users found.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

    <a href="dashboard.php" class="back-dashboard">
        <i class="bi bi-arrow-left"></i>
        Back to Dashboard
    </a>

</div>

<!-- ---------- CONFIRM MODAL ---------- -->

<div class="user-modal-overlay" id="userModal">

    <div class="user-modal">

        <div class="modal-icon">
            <i class="bi bi-person-x-fill" id="modalIcon"></i>
        </div>

        <h3 class="modal-title" id="modalTitle">
            Block User
        </h3>

        <p class="modal-text" id="modalText">
            Are you sure you want to block this user?
        </p>

        <div class="modal-buttons">

            <button
                type="button"
                class="modal-btn cancel-modal"
                onclick="closeUserModal()"
            >
                Cancel
            </button>

            <button
                type="button"
                class="modal-btn confirm-modal"
                onclick="confirmUserAction()"
            >
                Confirm
            </button>

        </div>

    </div>

</div>

<!-- ---------- TOAST ---------- -->

<?php if (isset($_SESSION['user_toast'])): ?>

    <div class="user-toast" id="userToast">
        <i class="bi bi-check-circle-fill"></i>
        <?php echo htmlspecialchars($_SESSION['user_toast']); ?>
    </div>

    <?php unset($_SESSION['user_toast']); ?>

<?php endif; ?>

<script>

let selectedUserId = null;

function openUserModal(id, title, text, icon) {

    selectedUserId = id;

    document.getElementById("modalTitle").innerText = title;
    document.getElementById("modalText").innerText = text;

    document.getElementById("modalIcon").className = "bi " + icon;

    document.getElementById("userModal").classList.add("show");
}

function closeUserModal() {

    selectedUserId = null;

    document.getElementById("userModal").classList.remove("show");
}

function confirmUserAction() {

    if (selectedUserId) {
        window.location.href = "users.php?toggle=" + selectedUserId;
    }

}

document.getElementById("userModal").addEventListener("click", function(e) {

    if (e.target === this) {
        closeUserModal();
    }

});

setTimeout(function() {

    const toast = document.getElementById("userToast");

    if (toast) {
        toast.style.opacity = "0";
        toast.style.transform = "translateX(20px)";

        setTimeout(function() {
            toast.remove();
        }, 300);
    }

}, 3000);

</script>

<?php include '../includes/admin-footer.php'; ?>