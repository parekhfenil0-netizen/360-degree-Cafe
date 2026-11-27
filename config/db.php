<?php
// ==========================================
// DATABASE CONNECTION FILE
// 365 Degree Cafe Website
// ==========================================

// Database credentials
$db_host = "localhost";      // Server name (XAMPP me hamesha localhost)
$db_user = "root";           // Default XAMPP username
$db_pass = "";               // Default XAMPP me password khaali hota hai
$db_name = "360degree_db";   // Tumhara database name (jo import kiya tha)

// Connection banate hain
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Agar connection fail ho jaye to error dikhao aur script rok do
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Character set UTF-8 set karna (Hindi/special characters ke liye zaroori)
$conn->set_charset("utf8mb4");
?>