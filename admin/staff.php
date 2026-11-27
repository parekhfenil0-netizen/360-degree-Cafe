<?php
include '../config/db.php';
include '../includes/functions.php';
requireAdminLogin();

$errors = [];

// ---------- ADD NEW STAFF ----------
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_staff'])) {

    $name = sanitize($conn, $_POST['name']);
    $email = sanitize($conn, $_POST['email']);
    $phone = sanitize($conn, $_POST['phone']);
    $salary = (float)$_POST['salary'];
    $password = $_POST['password'];

    if (empty($name) || empty($email) || empty($password)) {
        $errors[] = "Name, email and password are required.";
    }

    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    if (empty($errors)) {

        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO staff
                (name, email, phone, password, role, salary)
                VALUES (?, ?, ?, ?, 'delivery', ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssssd",
            $name,
            $email,
            $phone,
            $hashed,
            $salary
        );

        if ($stmt->execute()) {

            $_SESSION['staff_toast'] =
                'Staff member added successfully.';

            header("Location: staff.php");
            exit;

        } else {

            $errors[] =
                "This email is already registered to another staff member.";
        }
    }
}


// ---------- UPDATE SALARY ----------
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_salary'])) {

    $staff_id = (int)$_POST['staff_id'];
    $salary = (float)$_POST['salary'];

    $sql = "UPDATE staff
            SET salary = ?
            WHERE staff_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("di", $salary, $staff_id);
    $stmt->execute();

    $_SESSION['staff_toast'] =
        'Salary updated successfully.';

    header("Location: staff.php");
    exit;
}


// ---------- DELETE STAFF ----------
if (isset($_GET['delete'])) {

    $id = (int)$_GET['delete'];

    $stmt = $conn->prepare(
        "DELETE FROM staff WHERE staff_id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $_SESSION['staff_toast'] =
        'Staff member removed successfully.';

    header("Location: staff.php");
    exit;
}


// ---------- FETCH STAFF ----------
$staff_list = $conn->query(
    "SELECT * FROM staff
     ORDER BY staff_id DESC"
);


// ---------- STAFF STATS ----------
$total_staff = 0;
$total_salary = 0;

$staff_data = [];

while ($staff = $staff_list->fetch_assoc()) {

    $staff_data[] = $staff;

    $total_staff++;

    $total_salary += (float)$staff['salary'];
}


include '../includes/admin-header.php';
?>

<style>

/* ================= PAGE ================= */

.staff-page {
    width: 100%;
}


/* ================= HEADER ================= */

.staff-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 22px;
}

.staff-heading {
    display: flex;
    align-items: center;
    gap: 14px;
}

.staff-heading-icon {
    width: 48px;
    height: 48px;
    border-radius: 13px;
    background: #f8eee5;
    color: #8b5e3c;
    border: 1px solid #ead8c8;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
    transition: 0.25s ease;
}

.staff-heading:hover .staff-heading-icon {
    background: #8b5e3c;
    color: #fff;
    transform: translateY(-3px);
    box-shadow: 0 8px 18px rgba(139, 94, 60, 0.22);
}

.staff-title {
    margin: 0;
    font-family: 'DM Serif Display', serif;
    font-size: 28px;
    color: #4b2e1f;
}

.staff-subtitle {
    margin: 3px 0 0;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    color: #91837a;
}


/* ================= ERROR ================= */

.staff-error {
    background: #fdf0ef;
    border: 1px solid #f1d3d1;
    border-left: 4px solid #b94a48;
    border-radius: 11px;
    padding: 13px 16px;
    margin-bottom: 20px;
    color: #91413f;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
}

.staff-error ul {
    padding-left: 18px;
    margin: 0;
}

.staff-error li {
    margin-bottom: 3px;
}

.staff-error li:last-child {
    margin-bottom: 0;
}


/* ================= STATS ================= */

.staff-stats {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
    margin-bottom: 22px;
}

.staff-stat {
    background: #fff;
    border: 1px solid #eadfd5;
    border-radius: 14px;
    padding: 18px 20px;
    display: flex;
    align-items: center;
    gap: 14px;
    transition: 0.25s ease;
}

.staff-stat:hover {
    transform: translateY(-4px);
    border-color: #d7c1af;
    box-shadow: 0 10px 25px rgba(75, 46, 31, 0.09);
}

.staff-stat-icon {
    width: 45px;
    height: 45px;
    border-radius: 12px;
    background: #f8eee5;
    color: #8b5e3c;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
}

.staff-stat-icon.salary {
    background: #edf7ef;
    color: #4d8a5c;
}

.staff-stat-label {
    margin: 0 0 3px;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 0.45px;
    font-weight: 600;
    color: #93867d;
}

.staff-stat-number {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    font-size: 22px;
    font-weight: 700;
    color: #4b2e1f;
}


/* ================= MAIN GRID ================= */

.staff-grid {
    display: grid;
    grid-template-columns: 340px minmax(0, 1fr);
    gap: 20px;
    align-items: start;
}


/* ================= CARD ================= */

.staff-card {
    background: #fff;
    border: 1px solid #eadfd5;
    border-radius: 17px;
    overflow: hidden;
    box-shadow: 0 7px 24px rgba(75, 46, 31, 0.055);
}

.staff-card-header {
    padding: 18px 20px;
    border-bottom: 1px solid #eee4dc;
}

.staff-card-title {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    font-weight: 700;
    color: #4b2e1f;
}

.staff-card-subtitle {
    margin: 4px 0 0;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    color: #978a81;
}

.staff-form {
    padding: 20px;
}


/* ================= FORM ================= */

.staff-label {
    display: block;
    margin-bottom: 7px;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    font-weight: 600;
    color: #66574e;
}

.staff-input {
    width: 100%;
    height: 39px;
    padding: 8px 11px;
    border: 1px solid #dfd2c8;
    border-radius: 8px;
    background: #fff;
    color: #51443c;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    outline: none;
    transition: 0.2s ease;
}

.staff-input:hover {
    border-color: #c7ad98;
}

.staff-input:focus {
    border-color: #a78367;
    box-shadow: 0 0 0 3px rgba(139, 94, 60, 0.08);
}

.staff-help {
    display: block;
    margin-top: 6px;
    color: #9b8d84;
    font-family: 'Poppins', sans-serif;
    font-size: 9px;
}


/* ================= ADD BUTTON ================= */

.add-staff-btn {
    width: 100%;
    height: 40px;
    border: 1px solid #8b5e3c;
    border-radius: 9px;
    background: #8b5e3c;
    color: #fff;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    cursor: pointer;
    transition: 0.2s ease;
}

.add-staff-btn:hover {
    background: #70482f;
    border-color: #70482f;
    transform: translateY(-2px);
    box-shadow: 0 7px 15px rgba(139, 94, 60, 0.22);
}


/* ================= LIST HEADER ================= */

.staff-list-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.staff-count {
    background: #f8eee5;
    color: #8b5e3c;
    border: 1px solid #ead8c8;
    padding: 6px 10px;
    border-radius: 20px;
    font-family: 'Poppins', sans-serif;
    font-size: 9px;
    font-weight: 600;
}


/* ================= TABLE ================= */

.staff-table-wrap {
    width: 100%;
    overflow-x: auto;
}

.staff-table {
    width: 100%;
    min-width: 850px;
    border-collapse: collapse;
}

.staff-table thead th {
    background: #fcf8f4;
    padding: 14px 15px;
    border-bottom: 1px solid #eadfd5;
    color: #786b62;
    font-family: 'Poppins', sans-serif;
    font-size: 9px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.45px;
    white-space: nowrap;
}

.staff-table tbody td {
    padding: 13px 15px;
    border-bottom: 1px solid #f1e9e3;
    color: #5e5149;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    vertical-align: middle;
}

.staff-table tbody tr {
    transition: background 0.2s ease;
}

.staff-table tbody tr:hover {
    background: #fcf8f4;
}

.staff-table tbody tr:last-child td {
    border-bottom: none;
}


/* ================= STAFF NAME ================= */

.staff-name-cell {
    display: flex;
    align-items: center;
    gap: 9px;
}

.staff-avatar {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: #f8eee5;
    color: #8b5e3c;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: 700;
    flex-shrink: 0;
    transition: 0.2s ease;
}

.staff-name-cell:hover .staff-avatar {
    background: #8b5e3c;
    color: #fff;
    transform: scale(1.08);
}

.staff-name {
    color: #4b2e1f;
    font-size: 11px;
    font-weight: 600;
}


/* ================= EMAIL ================= */

.staff-email {
    color: #71635a;
}


/* ================= PHONE ================= */

.staff-phone {
    display: flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
}

.staff-phone i {
    color: #a78367;
}


/* ================= SALARY ================= */

.salary-form {
    display: flex;
    align-items: center;
    gap: 7px;
}

.salary-input {
    width: 105px;
    height: 34px;
    padding: 7px 9px;
    border: 1px solid #dfd2c8;
    border-radius: 7px;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    color: #5b4d44;
    outline: none;
    transition: 0.2s ease;
}

.salary-input:hover,
.salary-input:focus {
    border-color: #b99576;
    box-shadow: 0 0 0 3px rgba(139, 94, 60, 0.06);
}

.save-salary-btn {
    height: 34px;
    padding: 0 10px;
    border-radius: 8px;
    border: 1px solid #ead8c8;
    background: #f8eee5;
    color: #8b5e3c;
    font-family: 'Poppins', sans-serif;
    font-size: 9px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    cursor: pointer;
    transition: 0.2s ease;
}

.save-salary-btn:hover {
    background: #8b5e3c;
    color: #fff;
    border-color: #8b5e3c;
    transform: translateY(-2px);
    box-shadow: 0 5px 12px rgba(139, 94, 60, 0.18);
}


/* ================= REMOVE ================= */

.remove-staff-btn {
    height: 34px;
    padding: 0 11px;
    border-radius: 8px;
    border: 1px solid #f1d3d1;
    background: #fdf0ef;
    color: #b94a48;
    font-family: 'Poppins', sans-serif;
    font-size: 9px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    cursor: pointer;
    transition: 0.2s ease;
}

.remove-staff-btn:hover {
    background: #b94a48;
    color: #fff;
    border-color: #b94a48;
    transform: translateY(-2px);
    box-shadow: 0 5px 12px rgba(185, 74, 72, 0.18);
}


/* ================= EMPTY ================= */

.empty-staff {
    padding: 55px 20px;
    text-align: center;
}

.empty-staff-icon {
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

.empty-staff-title {
    margin: 0 0 5px;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    font-weight: 700;
    color: #4b2e1f;
}

.empty-staff-text {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    color: #978a81;
}


/* ================= MODAL ================= */

.staff-modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(45, 31, 22, 0.45);
    backdrop-filter: blur(4px);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 10000;
    padding: 20px;
}

.staff-modal-overlay.show {
    display: flex;
}

.staff-modal {
    width: 100%;
    max-width: 390px;
    background: #fff;
    border: 1px solid #eadfd5;
    border-radius: 17px;
    padding: 25px;
    text-align: center;
    box-shadow: 0 20px 60px rgba(45, 31, 22, 0.22);
    animation: staffModalIn 0.25s ease;
}

@keyframes staffModalIn {

    from {
        opacity: 0;
        transform: translateY(12px) scale(0.97);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }

}

.staff-modal-icon {
    width: 55px;
    height: 55px;
    margin: 0 auto 14px;
    border-radius: 50%;
    background: #fdf0ef;
    color: #b94a48;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
}

.staff-modal-title {
    margin: 0 0 6px;
    font-family: 'DM Serif Display', serif;
    font-size: 22px;
    color: #4b2e1f;
}

.staff-modal-text {
    margin: 0 auto 20px;
    max-width: 290px;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    line-height: 1.6;
    color: #8d8077;
}

.staff-modal-actions {
    display: flex;
    justify-content: center;
    gap: 9px;
}

.staff-modal-btn {
    height: 36px;
    padding: 0 15px;
    border-radius: 8px;
    border: 1px solid transparent;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s ease;
}

.cancel-staff-delete {
    background: #f8f4f1;
    border-color: #e5dcd5;
    color: #6d6057;
}

.cancel-staff-delete:hover {
    background: #ebe3dc;
}

.confirm-staff-delete {
    background: #b94a48;
    border-color: #b94a48;
    color: #fff;
}

.confirm-staff-delete:hover {
    background: #983c3a;
    border-color: #983c3a;
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(185, 74, 72, 0.2);
}


/* ================= TOAST ================= */

.staff-toast {
    position: fixed;
    top: 85px;
    right: 25px;
    z-index: 9999;
    min-width: 280px;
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
    font-size: 10px;
    font-weight: 600;
    color: #5b4b42;
    animation: staffToastIn 0.3s ease;
}

.staff-toast i {
    color: #4d8a5c;
    font-size: 17px;
}

@keyframes staffToastIn {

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

    .staff-grid {
        grid-template-columns: 1fr;
    }

}

@media (max-width: 700px) {

    .staff-title {
        font-size: 24px;
    }

    .staff-stats {
        grid-template-columns: 1fr;
    }

    .staff-card-header {
        padding: 16px;
    }

    .staff-form {
        padding: 16px;
    }

    .staff-toast {
        left: 15px;
        right: 15px;
        min-width: auto;
    }

    .staff-modal-actions {
        flex-direction: column;
    }

    .staff-modal-btn {
        width: 100%;
    }

}

</style>


<div class="staff-page">

    <!-- ================= HEADER ================= -->

    <div class="staff-header">

        <div class="staff-heading">

            <div class="staff-heading-icon">
                <i class="bi bi-person-badge-fill"></i>
            </div>

            <div>

                <h1 class="staff-title">
                    Manage Staff
                </h1>

                <p class="staff-subtitle">
                    Manage café staff and delivery personnel
                </p>

            </div>

        </div>

    </div>


    <!-- ================= ERRORS ================= -->

    <?php if (!empty($errors)): ?>

        <div class="staff-error">

            <ul>

                <?php foreach ($errors as $e): ?>

                    <li>
                        <?php echo htmlspecialchars($e); ?>
                    </li>

                <?php endforeach; ?>

            </ul>

        </div>

    <?php endif; ?>


    <!-- ================= STATS ================= -->

    <div class="staff-stats">

        <div class="staff-stat">

            <div class="staff-stat-icon">
                <i class="bi bi-people-fill"></i>
            </div>

            <div>

                <p class="staff-stat-label">
                    Total Staff
                </p>

                <p class="staff-stat-number">
                    <?php echo $total_staff; ?>
                </p>

            </div>

        </div>


        <div class="staff-stat">

            <div class="staff-stat-icon salary">
                <i class="bi bi-cash-stack"></i>
            </div>

            <div>

                <p class="staff-stat-label">
                    Monthly Salary Payout
                </p>

                <p class="staff-stat-number">
                    <?php echo formatPrice($total_salary); ?>
                </p>

            </div>

        </div>

    </div>


    <!-- ================= MAIN CONTENT ================= -->

    <div class="staff-grid">


        <!-- ================= ADD STAFF ================= -->

        <div class="staff-card">

            <div class="staff-card-header">

                <h3 class="staff-card-title">
                    Add Staff / Delivery Person
                </h3>

                <p class="staff-card-subtitle">
                    Create a new staff login account
                </p>

            </div>


            <form
                method="POST"
                action="staff.php"
                class="staff-form"
            >

                <div style="margin-bottom:17px;">

                    <label class="staff-label">
                        Full Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="staff-input"
                        placeholder="Enter full name"
                        required
                    >

                </div>


                <div style="margin-bottom:17px;">

                    <label class="staff-label">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="staff-input"
                        placeholder="Email used for login"
                        required
                    >

                </div>


                <div style="margin-bottom:17px;">

                    <label class="staff-label">
                        Phone
                    </label>

                    <input
                        type="text"
                        name="phone"
                        class="staff-input"
                        maxlength="10"
                        placeholder="Enter phone number"
                    >

                </div>


                <div style="margin-bottom:17px;">

                    <label class="staff-label">
                        Monthly Salary (₹)
                    </label>

                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        name="salary"
                        class="staff-input"
                        value="0"
                    >

                </div>


                <div style="margin-bottom:20px;">

                    <label class="staff-label">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="staff-input"
                        placeholder="Minimum 6 characters"
                        minlength="6"
                        required
                    >

                    <small class="staff-help">
                        Password will be used for staff login.
                    </small>

                </div>


                <button
                    type="submit"
                    name="add_staff"
                    class="add-staff-btn"
                >
                    <i class="bi bi-person-plus-fill"></i>
                    Add Staff
                </button>

            </form>

        </div>


        <!-- ================= STAFF LIST ================= -->

        <div class="staff-card">

            <div class="staff-card-header staff-list-header">

                <div>

                    <h3 class="staff-card-title">
                        Staff List
                    </h3>

                    <p class="staff-card-subtitle">
                        Manage staff salary and accounts
                    </p>

                </div>

                <span class="staff-count">
                    <?php echo $total_staff; ?> Staff
                </span>

            </div>


            <div class="staff-table-wrap">

                <?php if ($total_staff > 0): ?>

                    <table class="staff-table">

                        <thead>

                            <tr>

                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Salary (₹)</th>
                                <th>Action</th>

                            </tr>

                        </thead>


                        <tbody>

                            <?php foreach ($staff_data as $staff): ?>

                                <tr>

                                    <!-- NAME -->

                                    <td>

                                        <div class="staff-name-cell">

                                            <div class="staff-avatar">

                                                <?php
                                                echo strtoupper(
                                                    substr(
                                                        $staff['name'],
                                                        0,
                                                        1
                                                    )
                                                );
                                                ?>

                                            </div>

                                            <span class="staff-name">

                                                <?php
                                                echo htmlspecialchars(
                                                    $staff['name']
                                                );
                                                ?>

                                            </span>

                                        </div>

                                    </td>


                                    <!-- EMAIL -->

                                    <td>

                                        <span class="staff-email">

                                            <?php
                                            echo htmlspecialchars(
                                                $staff['email']
                                            );
                                            ?>

                                        </span>

                                    </td>


                                    <!-- PHONE -->

                                    <td>

                                        <div class="staff-phone">

                                            <i class="bi bi-telephone-fill"></i>

                                            <?php
                                            echo htmlspecialchars(
                                                $staff['phone'] ?: 'N/A'
                                            );
                                            ?>

                                        </div>

                                    </td>


                                    <!-- SALARY -->

                                    <td>

                                        <form
                                            method="POST"
                                            action="staff.php"
                                            class="salary-form"
                                        >

                                            <input
                                                type="hidden"
                                                name="staff_id"
                                                value="<?php echo (int)$staff['staff_id']; ?>"
                                            >

                                            <input
                                                type="number"
                                                step="0.01"
                                                min="0"
                                                name="salary"
                                                value="<?php echo htmlspecialchars($staff['salary']); ?>"
                                                class="salary-input"
                                            >

                                            <button
                                                type="submit"
                                                name="update_salary"
                                                class="save-salary-btn"
                                            >
                                                <i class="bi bi-check2"></i>
                                                Save
                                            </button>

                                        </form>

                                    </td>


                                    <!-- ACTION -->

                                    <td>

                                        <button
                                            type="button"
                                            class="remove-staff-btn"
                                            onclick="openStaffDeleteModal(
                                                <?php echo (int)$staff['staff_id']; ?>
                                            )"
                                        >
                                            <i class="bi bi-trash3-fill"></i>
                                            Remove
                                        </button>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                <?php else: ?>

                    <div class="empty-staff">

                        <div class="empty-staff-icon">
                            <i class="bi bi-person-x"></i>
                        </div>

                        <h3 class="empty-staff-title">
                            No Staff Members
                        </h3>

                        <p class="empty-staff-text">
                            Add your first staff member using the form.
                        </p>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>

</div>


<!-- ================= DELETE MODAL ================= -->

<div
    class="staff-modal-overlay"
    id="staffDeleteModal"
>

    <div class="staff-modal">

        <div class="staff-modal-icon">
            <i class="bi bi-trash3-fill"></i>
        </div>

        <h3 class="staff-modal-title">
            Remove Staff Member?
        </h3>

        <p class="staff-modal-text">
            Are you sure you want to remove this staff member?
            This action cannot be undone.
        </p>

        <div class="staff-modal-actions">

            <button
                type="button"
                class="staff-modal-btn cancel-staff-delete"
                onclick="closeStaffDeleteModal()"
            >
                Cancel
            </button>

            <button
                type="button"
                class="staff-modal-btn confirm-staff-delete"
                onclick="confirmStaffDelete()"
            >
                <i class="bi bi-trash3-fill"></i>
                Remove Staff
            </button>

        </div>

    </div>

</div>


<!-- ================= TOAST ================= -->

<?php if (isset($_SESSION['staff_toast'])): ?>

    <div
        class="staff-toast"
        id="staffToast"
    >

        <i class="bi bi-check-circle-fill"></i>

        <span>
            <?php
            echo htmlspecialchars(
                $_SESSION['staff_toast']
            );
            ?>
        </span>

    </div>

<?php
unset($_SESSION['staff_toast']);
endif;
?>


<script>

let staffDeleteId = null;


// ---------- OPEN DELETE MODAL ----------

function openStaffDeleteModal(id) {

    staffDeleteId = id;

    document
        .getElementById('staffDeleteModal')
        .classList.add('show');
}


// ---------- CLOSE DELETE MODAL ----------

function closeStaffDeleteModal() {

    staffDeleteId = null;

    document
        .getElementById('staffDeleteModal')
        .classList.remove('show');
}


// ---------- CONFIRM DELETE ----------

function confirmStaffDelete() {

    if (staffDeleteId !== null) {

        window.location.href =
            'staff.php?delete=' + staffDeleteId;

    }

}


// ---------- OUTSIDE CLICK ----------

document
    .getElementById('staffDeleteModal')
    .addEventListener('click', function(e) {

        if (e.target === this) {
            closeStaffDeleteModal();
        }

    });


// ---------- ESC KEY ----------

document.addEventListener('keydown', function(e) {

    if (e.key === 'Escape') {
        closeStaffDeleteModal();
    }

});


// ---------- TOAST ----------

setTimeout(function() {

    const toast =
        document.getElementById('staffToast');

    if (toast) {

        toast.style.opacity = '0';
        toast.style.transform = 'translateY(-10px)';
        toast.style.transition = '0.3s ease';

        setTimeout(function() {
            toast.remove();
        }, 300);

    }

}, 3000);

</script>


<?php include '../includes/admin-footer.php'; ?>