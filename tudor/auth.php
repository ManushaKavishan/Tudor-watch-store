<?php
require_once 'includes/config.php';
$action = $_GET['action'] ?? '';

if ($action === 'logout') {
    session_destroy();
    session_start();
    flash('You have been logged out.', 'success');
    header('Location: login.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: login.php'); exit; }

$conn = db();
if (!$conn) { flash('Database not available. Import database.sql and check includes/config.php.'); header('Location: login.php'); exit; }

$email = trim($_POST['email'] ?? '');
$pass  = $_POST['password'] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $pass === '') {
    flash('Please enter a valid email and password.'); header('Location: login.php'); exit;
}

if ($action === 'register') {
    $name = trim($_POST['name'] ?? '');
    if ($name === '' || strlen($pass) < 6 || $pass !== ($_POST['confirm'] ?? '')) {
        flash('Check your name, and use matching passwords of 6+ characters.');
        header('Location: login.php'); exit;
    }
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $stmt = $conn->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
    $stmt->bind_param('sss', $name, $email, $hash);
    if ($stmt->execute()) flash('Account created. You can log in now.', 'success');
    else flash($conn->errno === 1062 ? 'That email is already registered.' : 'Registration failed. Try again.');
    header('Location: login.php'); exit;
}

if ($action === 'login') {
    $stmt = $conn->prepare('SELECT name, password FROM users WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if ($row && password_verify($pass, $row['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = $row['name'];
        flash('Welcome back, ' . $row['name'] . '!', 'success');
        header('Location: index.php'); exit;
    }
    flash('Incorrect email or password.');
    header('Location: login.php'); exit;
}

header('Location: login.php');
