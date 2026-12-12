<?php
// Send the user back to index.php with a message
function back($status, $msg = '') {
    header('Location: index.php?status=' . $status . '&m=' . urlencode($msg));
    exit;
}

// 1. Only accept form submissions
if ($_SERVER['REQUEST_METHOD'] !== 'POST') back('error', 'Invalid request.');

// 2. Retrieve the data
$name   = trim($_POST['member_name'] ?? '');
$phone  = preg_replace('/\s+/', '', $_POST['phone'] ?? '');
$chama  = trim($_POST['chama_name'] ?? '');
$month  = $_POST['month_paid'] ?? '';
$amount = $_POST['amount'] ?? '';
$method = $_POST['payment_method'] ?? '';
$code   = strtoupper(trim($_POST['mpesa_code'] ?? ''));
$date   = $_POST['payment_date'] ?? '';
$notes  = trim($_POST['notes'] ?? '');

// 3. Validate on the server
$months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
$d = DateTime::createFromFormat('Y-m-d', $date);

if (!preg_match("/^[A-Za-z][A-Za-z .'-]{2,79}$/", $name)) back('error', 'Invalid name.');
if (!preg_match('/^(\+?254|0)[17]\d{8}$/', $phone))        back('error', 'Invalid phone number.');
if (strlen($chama) < 3 || strlen($chama) > 80)             back('error', 'Invalid chama name.');
if (!in_array($month, $months, true))                      back('error', 'Invalid month.');
if (!is_numeric($amount) || $amount <= 0)                  back('error', 'Amount must be more than 0.');
if (!in_array($method, ['M-Pesa','Cash','Bank'], true))    back('error', 'Invalid payment method.');
if ($method === 'M-Pesa' && !preg_match('/^[A-Z0-9]{10}$/', $code)) back('error', 'Invalid M-Pesa code.');
if (!$d || $d->format('Y-m-d') !== $date || $d > new DateTime('today')) back('error', 'Invalid date.');
if (strlen($notes) > 200)                                  back('error', 'Notes too long.');

// Only keep the code if the method is M-Pesa
$codeV  = ($method === 'M-Pesa') ? $code : null;
$notesV = ($notes !== '') ? $notes : null;
$amount = (float)$amount;

// 4. Connect to MySQL
$cfg = require __DIR__ . '/config.php';
mysqli_report(MYSQLI_REPORT_OFF);
$db = new mysqli($cfg['host'], $cfg['user'], $cfg['pass'], $cfg['name']);
if ($db->connect_errno) back('error', 'Could not connect to the database.');

// 5. Save using a prepared statement (safe from SQL injection)
$stmt = $db->prepare('INSERT INTO contributions
  (member_name, phone, chama_name, month_paid, amount, payment_method, mpesa_code, payment_date, notes)
  VALUES (?,?,?,?,?,?,?,?,?)');
if (!$stmt) back('error', 'Database error.');

// s = string, d = decimal number
$stmt->bind_param('ssssdssss', $name, $phone, $chama, $month, $amount, $method, $codeV, $date, $notesV);

// 6. Success or error message
if ($stmt->execute()) back('ok');
back('error', 'Could not save. Please try again.');
