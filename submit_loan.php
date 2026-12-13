<?php
require __DIR__ . '/db.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: loans.php'); exit; }

// 1. Retrieve
$member_id = filter_var($_POST['member_id'] ?? '', FILTER_VALIDATE_INT);
$amount    = $_POST['amount'] ?? '';
$months    = filter_var($_POST['repayment_months'] ?? '', FILTER_VALIDATE_INT);
$purpose   = trim($_POST['purpose'] ?? '');
$date      = $_POST['application_date'] ?? '';

// 2. Validate
$errors = [];
if (!$member_id)                                              $errors[] = 'Select a member.';
if (!is_numeric($amount) || $amount < 500 || $amount > 500000) $errors[] = 'Loan amount must be between 500 and 500,000.';
if (!$months || $months < 1 || $months > 12)                  $errors[] = 'Choose a repayment period of 1-12 months.';
if (strlen($purpose) < 5 || strlen($purpose) > 255)           $errors[] = 'Purpose must be 5-255 characters.';
if (!valid_past_date($date))                                  $errors[] = 'Enter a valid application date (not in the future).';
if ($errors) show_result(false, 'Application failed', $errors, 'loans.php', 'Back to form');

// Interest is always calculated on the server (never trust the browser)
$amount = (float)$amount;
$rate   = (float)LOAN_INTEREST;
$total  = round($amount * (1 + $rate / 100), 2);

try {
    $conn = db();

    $chk = $conn->prepare("SELECT full_name FROM members WHERE id = ?");
    $chk->bind_param('i', $member_id);
    $chk->execute();
    $row = $chk->get_result()->fetch_assoc();
    $chk->close();
    if (!$row) show_result(false, 'Application failed', ['That member does not exist.'], 'loans.php', 'Back to form');

    $stmt = $conn->prepare(
        "INSERT INTO loans (member_id, amount, interest_rate, repayment_months, total_repayable, purpose, application_date)
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param('iddidss', $member_id, $amount, $rate, $months, $total, $purpose, $date);
    $stmt->execute();
    $stmt->close();

    show_result(true, 'Loan application submitted!', [
        $row['full_name'] . ' applied for KES ' . number_format($amount, 2) . '.',
        'Total to repay: KES ' . number_format($total, 2) . ' over ' . $months . ' month(s). Status: Pending.'
    ], 'loans.php', 'New application');
} catch (mysqli_sql_exception $ex) {
    error_log($ex->getMessage());
    show_result(false, 'Application failed', ['Database error. Please try again later.'], 'loans.php', 'Back to form');
}