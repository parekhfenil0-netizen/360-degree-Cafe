<?php
include '../config/db.php';
include '../includes/functions.php';

if (!isset($_SESSION['staff_id'])) {
    header("Location: /360degree/staff/staff-login.php");
    exit;
}

$staff_id = $_SESSION['staff_id'];

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: assigned-orders.php");
    exit;
}

$order_id = isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0;

if ($order_id <= 0) {
    setMessage('error', 'Invalid order.');
    header("Location: assigned-orders.php");
    exit;
}


// =====================================================
// PICK UP ORDER
// =====================================================

if (isset($_POST['pickup_order'])) {

    $sql = "UPDATE orders
            SET assigned_staff_id = ?,
                order_status = 'preparing'
            WHERE order_id = ?
            AND assigned_staff_id IS NULL";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $staff_id, $order_id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {

        setMessage(
            'success',
            'Order picked up successfully!'
        );

    } else {

        setMessage(
            'error',
            'This order has already been picked up by another staff member.'
        );
    }

    header("Location: assigned-orders.php");
    exit;
}


// =====================================================
// UPDATE ORDER STATUS
// =====================================================

if (isset($_POST['update_status'])) {

    $new_status = isset($_POST['order_status'])
        ? sanitize($conn, $_POST['order_status'])
        : '';

    $allowed_statuses = [
        'preparing',
        'out-for-delivery',
        'delivered'
    ];

    if (!in_array($new_status, $allowed_statuses)) {

        setMessage(
            'error',
            'Invalid order status.'
        );

        header("Location: assigned-orders.php");
        exit;
    }

    $sql = "UPDATE orders
            SET order_status = ?
            WHERE order_id = ?
            AND assigned_staff_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sii", $new_status, $order_id, $staff_id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {

        $display_status = ucfirst(
            str_replace('-', ' ', $new_status)
        );

        setMessage(
            'success',
            'Order status updated to ' . $display_status . '.'
        );

    } else {

        setMessage(
            'error',
            'Unable to update this order.'
        );
    }

    header("Location: assigned-orders.php");
    exit;
}


header("Location: assigned-orders.php");
exit;
?>