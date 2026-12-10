<?php
require_once 'includes/config.php';
$back = $_SERVER['HTTP_REFERER'] ?? 'index.php';
$email = trim($_POST['email'] ?? '');
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { flash('Enter a valid email to subscribe.'); header("Location: $back"); exit; }
$conn = db();
if (!$conn) { flash('Database not available.'); header("Location: $back"); exit; }
$stmt = $conn->prepare('INSERT IGNORE INTO newsletter (email) VALUES (?)');
$stmt->bind_param('s', $email);
$stmt->execute();
flash('Thanks for subscribing!', 'success');
header("Location: $back");
