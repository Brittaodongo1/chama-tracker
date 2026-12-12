<?php
// Read the message sent back by submit.php (if any)
$status = $_GET['status'] ?? '';
$text   = $_GET['m'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Chama Tracker – Record Contributions</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>🤝 Chama Tracker</h1>
  <p>Record your monthly contribution. No more lost notebooks.</p>
</header>

<main class="card">
  <?php if ($status === 'ok'): ?>
    <div class="alert success">✅ Contribution recorded. Asante!</div>
  <?php elseif ($status === 'error'): ?>
    <div class="alert error">⚠️ <?= htmlspecialchars($text) ?></div>
  <?php endif; ?>

  <form id="chamaForm" action="submit.php" method="post" novalidate>

    <div class="field">
      <label for="member_name">Member name</label>
      <input type="text" id="member_name" name="member_name" placeholder="e.g. Mary Achieng">
      <small class="err"></small>
    </div>

    <div class="field">
      <label for="phone">Phone number</label>
      <input type="tel" id="phone" name="phone" placeholder="0712345678">
      <small class="err"></small>
    </div>

    <div class="field">
      <label for="chama_name">Chama name</label>
      <input type="text" id="chama_name" name="chama_name" placeholder="e.g. Umoja Women Group">
      <small class="err"></small>
    </div>

    <div class="field">
      <label for="month_paid">Month paid for</label>
      <select id="month_paid" name="month_paid">
        <option value="">-- Select month --</option>
        <option>January</option><option>February</option><option>March</option>
        <option>April</option><option>May</option><option>June</option>
        <option>July</option><option>August</option><option>September</option>
        <option>October</option><option>November</option><option>December</option>
      </select>
      <small class="err"></small>
    </div>

    <div class="field">
      <label for="amount">Amount (KES)</label>
      <input type="number" id="amount" name="amount" min="1" step="1" placeholder="2000">
      <div class="bar"><div id="barFill"></div></div>
      <small id="target">Monthly target: KES 2,000</small>
      <small class="err"></small>
    </div>

    <div class="field">
      <span class="lbl">Payment method</span>
      <div class="choices">
        <label><input type="radio" name="payment_method" value="M-Pesa"> M-Pesa</label>
        <label><input type="radio" name="payment_method" value="Cash"> Cash</label>
        <label><input type="radio" name="payment_method" value="Bank"> Bank</label>
      </div>
      <small class="err"></small>
    </div>

    <!-- This box is shown only when M-Pesa is chosen (see script.js) -->
    <div class="field" id="codeBox" hidden>
      <label for="mpesa_code">M-Pesa transaction code</label>
      <input type="text" id="mpesa_code" name="mpesa_code" maxlength="10" placeholder="e.g. QJK7X2ABCD">
      <small class="err"></small>
    </div>

    <div class="field">
      <label for="payment_date">Date paid</label>
      <input type="date" id="payment_date" name="payment_date">
      <small class="err"></small>
    </div>

    <div class="field">
      <label for="notes">Notes (optional)</label>
      <textarea id="notes" name="notes" rows="2" maxlength="200"></textarea>
    </div>

    <button type="submit">Save contribution</button>
  </form>
</main>

<footer>Student project · use fictional data only</footer>
<script src="script.js"></script>
</body>
</html>
