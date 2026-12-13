<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require __DIR__ . '/config.php';

function db() {
    global $DB_HOST, $DB_USER, $DB_PASS, $DB_NAME;
    static $conn = null;
    if ($conn === null) {
        $conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
        $conn->set_charset('utf8mb4');
    }
    return $conn;
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function is_logged_in() {
    return !empty($_SESSION['member_id']);
}

function current_member_name() {
    return $_SESSION['member_name'] ?? '';
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function members_list() {
    return db()->query("SELECT id, full_name FROM members ORDER BY full_name")
               ->fetch_all(MYSQLI_ASSOC);
}

function valid_past_date($d) {
    $dt = DateTime::createFromFormat('Y-m-d', $d);
    return $dt && $dt->format('Y-m-d') === $d && $dt <= new DateTime('today');
}

// Shows a success/error page and stops the script.
function show_result($ok, $heading, array $messages, $backUrl, $backText) {
    $title = $heading;
    $page = '';
    include __DIR__ . '/header.php';
    echo '<section class="card msg ' . ($ok ? 'ok' : 'bad') . '">';
    echo '<div class="icon">' . ($ok ? '&#10004;' : '&#10006;') . '</div>';
    echo '<h1>' . e($heading) . '</h1>';
    foreach ($messages as $m) echo '<p>' . e($m) . '</p>';
    echo '<p><a class="btn-link" href="' . e($backUrl) . '">&larr; ' . e($backText) . '</a> ';
    echo '<a class="btn-link" href="view.php">View dashboard</a></p></section>';
    include __DIR__ . '/footer.php';
    exit;
}