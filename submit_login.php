<?php
require __DIR__ . '/db.php';
if (is_logged_in()) { header('Location: index.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: login.php'); exit; }

// 1. Retrieve
$phone    = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';

// 2. Verify against the stored password hash
try {
    $stmt = db()->prepare("SELECT id, full_name, password_hash FROM members WHERE phone = ?");
    $stmt->bind_param('s', $phone);
    $stmt->execute();
    $member = $stmt->get_result()->fetch_assoc();
    $stmt->close();
} catch (mysqli_sql_exception $ex) {
    error_log($ex->getMessage());
    show_result(false, 'Login failed', ['Database error. Please try again later.'], 'login.php', 'Back to form');
}

if ($member && empty($member['password_hash'])) {
    show_result(false, 'Login failed', ['This account has no password yet. Sign up with the same phone number and full name to set one.'], 'signup.php', 'Go to sign up');
}

if (!$member || !password_verify($password, $member['password_hash'])) {
    show_result(false, 'Login failed', ['Invalid phone number or password.'], 'login.php', 'Back to form');
}

session_regenerate_id(true);
$_SESSION['member_id'] = (int)$member['id'];
$_SESSION['member_name'] = $member['full_name'];
header('Location: index.php');
exit;
