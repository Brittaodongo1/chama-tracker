<?php
$page  = $page  ?? '';
$title = $title ?? 'Chama Tracker';
function nav_class($name, $page) { return $name === $page ? 'active' : ''; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> | Chama Tracker</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
  <div class="brand">&#129689; Chama Tracker</div>
  <nav>
    <a class="<?= nav_class('contribution', $page) ?>" href="index.php">Contribute</a>
    <a class="<?= nav_class('member', $page) ?>" href="members.php">Add Member</a>
    <a class="<?= nav_class('loan', $page) ?>" href="loans.php">Apply Loan</a>
    <a class="<?= nav_class('view', $page) ?>" href="view.php">Dashboard</a>
  </nav>
</header>
<main>