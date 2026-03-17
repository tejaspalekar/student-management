<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'student_mgmt');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("<h3 style='color:red;font-family:sans-serif'>❌ DB Connection Failed: " . $conn->connect_error . "<br>Check DB_USER / DB_PASS in db.php and make sure MySQL is running in XAMPP.</h3>");
}

$conn->set_charset("utf8mb4");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireLogin() {
    if (!isset($_SESSION['admin_id'])) {
        header('Location: index.php');
        exit();
    }
}
?>