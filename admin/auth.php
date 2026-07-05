<?php
require_once '../config.php';

// ⚠️ Change this to your actual correct option column name in the questions table
define('CORRECT_ANS_COL', 'correct_option');

function requireAdmin() {
    if (!isset($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
}
?>