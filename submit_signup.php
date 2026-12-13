<?php
require __DIR__ . '/db.php';
if (is_logged_in()) { header('Location: index.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: signup.php'); exit; }

// 1. Retrieve
$name     = trim($_POST['full_name'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$email    = trim($_POST['email'] ?? '');
$role     = $_POST['role'] ?? '';
$joined   = $_POST['date_joined'] ?? '';
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm_password'] ?? '';

// 2. Validate
$errors = [];
if (!preg_match("/^[A-Za-z .'-]{3,100}$/", $name))        $errors[] = 'Enter a valid full name (letters only, min 3).';
if (!preg_match('/^(\+254|0)[17]\d{8}$/', $phone))        $errors[] = 'Enter a valid Kenyan phone number.';
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email address.';
if (!in_array($role, ['Member','Chairperson','Secretary','Treasurer'], true)) $errors[] = 'Select a valid role.';
if (!valid_past_date($joined))                            $errors[] = 'Enter a valid date joined (not in the future).';
if (strlen($password) < 8)                                $errors[] = 'Password must be at least 8 characters.';
if ($confirm !== $password)                               $errors[] = 'Passwords do not match.';
if ($errors) show_result(false, 'Sign up failed', $errors, 'signup.php', 'Back to form');

$email = $email === '' ? null : $email;

// 3 & 4. Connect and insert with a prepared statement (or set a password on a
// member the treasurer already registered), then log the member in
try {
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $chk = db()->prepare("SELECT id, full_name, password_hash FROM members WHERE phone = ?");
    $chk->bind_param('s', $phone);
    $chk->execute();
    $existing = $chk->get_result()->fetch_assoc();
    $chk->close();

    if ($existing && empty($existing['password_hash'])) {
        if (strcasecmp(trim($existing['full_name']), $name) !== 0) {
            show_result(false, 'Sign up failed', ['That phone number is registered under a different name.'], 'signup.php', 'Back to form');
        }
        $stmt = db()->prepare("UPDATE members SET email = ?, password_hash = ?, role = ?, date_joined = ? WHERE id = ?");
        $existingId = (int)$existing['id'];
        $stmt->bind_param('ssssi', $email, $hash, $role, $joined, $existingId);
        $stmt->execute();
        $memberId = $existingId;
        $stmt->close();
    } elseif ($existing) {
        show_result(false, 'Sign up failed', ['A member with that phone number already exists. Try logging in.'], 'login.php', 'Go to login');
    } else {
        $stmt = db()->prepare("INSERT INTO members (full_name, phone, email, password_hash, role, date_joined) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('ssssss', $name, $phone, $email, $hash, $role, $joined);
        $stmt->execute();
        $memberId = $stmt->insert_id;
        $stmt->close();
    }

    session_regenerate_id(true);
    $_SESSION['member_id'] = $memberId;
    $_SESSION['member_name'] = $name;
    header('Location: index.php');
    exit;
} catch (mysqli_sql_exception $ex) {
    $msg = ($ex->getCode() == 1062) ? 'A member with that phone number already exists. Try logging in.'
                                    : 'Database error. Please try again later.';
    $backUrl = ($ex->getCode() == 1062) ? 'login.php' : 'signup.php';
    $backText = ($ex->getCode() == 1062) ? 'Go to login' : 'Back to form';
    error_log($ex->getMessage());
    show_result(false, 'Sign up failed', [$msg], $backUrl, $backText);
}
