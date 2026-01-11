<?php
// Database configuration
define('DB_HOST', 'sql.freedb.tech');
define('DB_USER', 'freedb_shinoos');
define('DB_PASS', 'N7JNp?EWdZC$&yS');
define('DB_NAME', 'freedb_shinoos');

// Connect to database
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        // Return null instead of dying to prevent page crash
        return null;
    }
    
    return $conn;
}

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>
