<?php
// ==========================================
// ADMIN ROUTER / INDEX
// 360 Degree Cafe Website
// ==========================================

include '../config/db.php';
include '../includes/functions.php';

if (isAdminLoggedIn()) {
    header("Location: dashboard.php");
    exit;
} else {
    header("Location: admin-login.php");
    exit;
}
?>
