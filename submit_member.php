<?php
require __DIR__ . '/db.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: members.php'); exit; }

// 1. Retrieve
$name   = trim($_POST['full_name'] ?? '');
$phone  = trim($_POST['phone'] ?? '');
$email  = trim($_POST['email'] ?? '');
$role   = $_POST['role'] ?? '';
$joined = $_POST['date_joined'] ?? '';

// 2. Validate
$errors = [];
if (!preg_match("/^[A-Za-z .'-]{3,100}$/", $name))        $errors[] = 'Enter a valid full name (letters only, min 3).';
if (!preg_match('/^(\+254|0)[17]\d{8}$/', $phone))        $errors[] = 'Enter a valid Kenyan phone number.';
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email address.';
if (!in_array($role, ['Member','Chairperson','Secretary','Treasurer'], true)) $errors[] = 'Select a valid role.';
if (!valid_past_date($joined))                            $errors[] = 'Enter a valid date joined (not in the future).';
if ($errors) show_result(false, 'Registration failed', $errors, 'members.php', 'Back to form');

$email = $email === '' ? null : $email;

// 3 & 4. Connect and insert with a prepared statement
try {
    $stmt = db()->prepare("INSERT INTO members (full_name, phone, email, role, date_joined) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param('sssss', $name, $phone, $email, $role, $joined);
    $stmt->execute();
    $stmt->close();
    show_result(true, 'Member registered!', [$name . ' is now part of the chama.'], 'members.php', 'Add another member');
} catch (mysqli_sql_exception $ex) {
    $msg = ($ex->getCode() == 1062) ? 'A member with that phone number already exists.'
                                    : 'Database error. Please try again later.';
    error_log($ex->getMessage());
    show_result(false, 'Registration failed', [$msg], 'members.php', 'Back to form');
}