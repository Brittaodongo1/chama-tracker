<?php
require __DIR__ . '/db.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }

// 1. Retrieve
$member_id = filter_var($_POST['member_id'] ?? '', FILTER_VALIDATE_INT);
$amount    = $_POST['amount'] ?? '';
$type      = $_POST['contribution_type'] ?? '';
$method    = $_POST['payment_method'] ?? '';
$mpesa     = strtoupper(trim($_POST['mpesa_code'] ?? ''));
$date      = $_POST['contribution_date'] ?? '';
$notes     = trim($_POST['notes'] ?? '');

// 2. Validate
$errors = [];
if (!$member_id)                                            $errors[] = 'Select a member.';
if (!is_numeric($amount) || $amount < 1 || $amount > 1000000) $errors[] = 'Amount must be between 1 and 1,000,000.';
if (!in_array($type, ['Monthly Savings','Welfare','Fine','Other'], true)) $errors[] = 'Select a contribution type.';
if (!in_array($method, ['M-Pesa','Cash','Bank'], true))     $errors[] = 'Select a payment method.';
if ($method === 'M-Pesa' && !preg_match('/^[A-Z0-9]{10}$/', $mpesa)) $errors[] = 'M-Pesa code must be 10 letters/numbers.';
if (!valid_past_date($date))                                $errors[] = 'Enter a valid date (not in the future).';
if (strlen($notes) > 255)                                   $errors[] = 'Notes are too long (max 255).';
if ($errors) show_result(false, 'Could not save contribution', $errors, 'index.php', 'Back to form');

$amount = (float)$amount;
if ($method !== 'M-Pesa') $mpesa = null;
if ($notes === '') $notes = null;

try {
    $conn = db();

    // Make sure the member exists
    $chk = $conn->prepare("SELECT full_name FROM members WHERE id = ?");
    $chk->bind_param('i', $member_id);
    $chk->execute();
    $row = $chk->get_result()->fetch_assoc();
    $chk->close();
    if (!$row) show_result(false, 'Could not save contribution', ['That member does not exist.'], 'index.php', 'Back to form');

    // 4. Insert with prepared statement
    $stmt = $conn->prepare(
        "INSERT INTO contributions (member_id, amount, contribution_type, payment_method, mpesa_code, contribution_date, notes)
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param('idsssss', $member_id, $amount, $type, $method, $mpesa, $date, $notes);
    $stmt->execute();
    $stmt->close();

    show_result(true, 'Contribution saved!',
        ['KES ' . number_format($amount, 2) . ' recorded for ' . $row['full_name'] . '.'],
        'index.php', 'Record another');
} catch (mysqli_sql_exception $ex) {
    error_log($ex->getMessage());
    show_result(false, 'Could not save contribution', ['Database error. Please try again later.'], 'index.php', 'Back to form');
}