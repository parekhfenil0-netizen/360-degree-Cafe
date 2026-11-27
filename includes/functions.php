<?php
// ==========================================
// COMMON FUNCTIONS FILE
// 360 Degree Cafe Website
// ==========================================

session_start();


// ---------- 1. INPUT SANITIZE FUNCTION ----------

function sanitize($conn, $data) {

    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    $data = $conn->real_escape_string($data);

    return $data;
}


// ---------- 2. EMAIL VALIDATION ----------

function isValidEmail($email) {

    return filter_var(
        $email,
        FILTER_VALIDATE_EMAIL
    );
}


// ---------- 3. PHONE VALIDATION ----------

function isValidPhone($phone) {

    return preg_match(
        '/^[0-9]{10}$/',
        $phone
    );
}


// ---------- 4. CHECK USER LOGIN ----------

function isUserLoggedIn() {

    return isset($_SESSION['user_id']);
}


// ---------- 5. CHECK ADMIN LOGIN ----------

function isAdminLoggedIn() {

    return isset($_SESSION['admin_id']);
}


// ---------- 6. CHECK STAFF LOGIN ----------

function isStaffLoggedIn() {

    return isset($_SESSION['staff_id']);
}


// ---------- 7. REQUIRE USER LOGIN ----------

function requireUserLogin() {

    if (!isUserLoggedIn()) {

        header(
            "Location: /360degree/login.php"
        );

        exit;
    }
}


// ---------- 8. REQUIRE ADMIN LOGIN ----------

function requireAdminLogin() {

    if (!isAdminLoggedIn()) {

        header(
            "Location: /360degree/admin/admin-login.php"
        );

        exit;
    }
}


// ---------- 9. REQUIRE STAFF LOGIN ----------

function requireStaffLogin() {

    if (!isStaffLoggedIn()) {

        header(
            "Location: /360degree/staff/staff-login.php"
        );

        exit;
    }
}


// ---------- 10. SHOW ERROR/SUCCESS MESSAGE ----------

function setMessage($type, $message) {

    $_SESSION['msg_type'] = $type;

    $_SESSION['msg_text'] = $message;
}


function showMessage() {

    if (isset($_SESSION['msg_text'])) {

        $type = $_SESSION['msg_type'];

        $text = $_SESSION['msg_text'];

        $alertType =
            ($type == 'success')
            ? 'success'
            : 'danger';

        echo "
        <div
            class='alert alert-$alertType custom-auto-alert'
            id='autoAlert'
        >
            $text
        </div>
        ";

        unset($_SESSION['msg_type']);

        unset($_SESSION['msg_text']);
    }
}


// ---------- 11. FORMAT PRICE ----------

function formatPrice($amount) {

    return "₹" . number_format(
        $amount,
        2
    );
}


// ---------- 12. GET CART COUNT ----------

function getCartCount($conn, $user_id) {

    $sql = "
        SELECT SUM(quantity) AS total
        FROM cart
        WHERE user_id = ?
    ";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "i",
        $user_id
    );

    $stmt->execute();

    $result = $stmt->get_result();

    $row = $result->fetch_assoc();

    return $row['total']
        ? $row['total']
        : 0;
}

?>