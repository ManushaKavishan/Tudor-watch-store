<?php
// Database connection (XAMPP defaults). Import database.sql first.
session_start();

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'tudor_db');

function db() {
    static $conn = null;
    if ($conn === null) {
        mysqli_report(MYSQLI_REPORT_OFF);
        $conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_errno) { $conn = false; }
        else { $conn->set_charset('utf8mb4'); }
    }
    return $conn;
}

function flash($msg = null, $type = 'error') {
    if ($msg !== null) { $_SESSION['flash'] = ['msg' => $msg, 'type' => $type]; return null; }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
