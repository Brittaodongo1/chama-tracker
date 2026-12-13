<?php
require __DIR__ . '/db.php';
require_login();
$title = 'Record Contribution';
$page  = 'contribution';
$members = members_list();
include __DIR__ . '/header.php';
?>
<section class="card">
  <h1>Record a Contribution</h1>
  <p class="sub">Log a payment made by a chama member.</p>

  <form id="contributionForm" action="submit_contribution.php" method="POST" novalidate>
    <div class="field">
      <label for="member_id">Member</label>
      <select id="member_id" name="member_id">
        <option value="">-- Select member --</option>
        <?php foreach ($members as $m): ?>
          <option value="<?= (int)$m['id'] ?>"><?= e($m['full_name']) ?></option>
        <?php endforeach; ?>
      </select>
      <small class="error"></small>
    </div>

    <div class="row">
      <div class="field">
        <label for="amount">Amount (KES)</label>
        <input type="number" id="amount" name="amount" min="1" step="0.01" placeholder="1000">
        <small class="error"></small>
      </div>
      <div class="field">
        <label for="contribution_date">Date paid</label>
        <input type="date" id="contribution_date" name="contribution_date">
        <small class="error"></small>
      </div>
    </div>

    <div class="field">
      <label for="contribution_type">Contribution type</label>
      <select id="contribution_type" name="contribution_type">
        <option value="">-- Select type --</option>
        <option>Monthly Savings</option>
        <option>Welfare</option>
        <option>Fine</option>
        <option>Other</option>
      </select>
      <small class="error"></small>
    </div>

    <div class="field">
      <span class="label">Payment method</span>
      <label class="inline"><input type="radio" name="payment_method" value="M-Pesa"> M-Pesa</label>
      <label class="inline"><input type="radio" name="payment_method" value="Cash"> Cash</label>
      <label class="inline"><input type="radio" name="payment_method" value="Bank"> Bank</label>
      <small class="error"></small>
    </div>

    <div class="field hidden" id="mpesaBox">
      <label for="mpesa_code">M-Pesa code</label>
      <input type="text" id="mpesa_code" name="mpesa_code" maxlength="10" placeholder="e.g. TEST123ABC">
      <small class="error"></small>
    </div>

    <div class="field">
      <label for="notes">Notes (optional) <span class="counter" data-for="notes" data-max="255">0/255</span></label>
      <textarea id="notes" name="notes" rows="3" maxlength="255"></textarea>
      <small class="error"></small>
    </div>

    <button type="submit">Save contribution</button>
  </form>
</section>
<?php include __DIR__ . '/footer.php'; ?>