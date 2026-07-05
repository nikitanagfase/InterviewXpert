<?php
// ============================================================
//  InterviewXpert – Database Configuration
//  Edit the values below to match your XAMPP/phpMyAdmin setup
// ============================================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Default XAMPP username
define('DB_PASS', 'Panda5');            // Default XAMPP password (empty)
define('DB_NAME', 'interviewxpert');

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die('<div style="font-family:Arial;padding:40px;background:#fee2e2;color:#991b1b;border-radius:8px;margin:20px;">
        <h2>&#9888; Database Connection Failed</h2>
        <p><strong>Error:</strong> ' . mysqli_connect_error() . '</p>
        <p>Please check your XAMPP server is running and the database <strong>interviewxpert</strong> exists.</p>
        <p>Run the SQL script in <code>database/interviewxpert.sql</code> via phpMyAdmin.</p>
    </div>');
}

// Set charset
mysqli_set_charset($conn, 'utf8mb4');

// Session start (called once here)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ---- Helper functions ----

function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

function sanitize($conn, $data) {
    return mysqli_real_escape_string($conn, trim(htmlspecialchars($data)));
}

function redirect($url) {
    header('Location: ' . $url);
    exit();
}
?>
