<?php
// ========== BASE URL CONFIGURATION ==========
// Change this based on your deployment environment
// Local: /biensproject/
// Production: / (if deployed to root) or /yourappname/

define('BASE_URL', '/biensproject/');
define('SHOP_URL', BASE_URL . 'shinoosshop/');

// Database connection
$host = "sql.freedb.tech";
$user = "freedb_shinoos";        // default XAMPP user
$pass = "N7JNp?EWdZC$&yS";            // default XAMPP password (empty)
$db   = "freedb_shinoos";       // 🔴 CHANGE to your actual database name

$dbConnected = false;
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    $dbError = "DB connection failed: " . $conn->connect_error;
    $dbConnected = false;
} else {
    $dbConnected = true;
}
?>
