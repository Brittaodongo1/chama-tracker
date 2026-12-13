<?php
require __DIR__ . '/db.php';
require_login();
$title = 'Loan Application';
$page  = 'loan';
$members = members_list();
include __DIR__ . '/header.php';
?>
<section class="card">
  <h1>Loan Application</h1>
  <p class="sub">Flat interest of <?= (int)LOAN_INTEREST ?>% applies to all loans.</p>

  <form id="loanForm" action="submit_loan.php" method="POST" data-rate="<?= (float)LOAN_INTEREST ?>" novalidate>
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
        <label for="amount">Loan amount (KES)</label>
        <input type="number" id="amount" name="amount" min="500" step="0.01" placeholder="5000">
        <small class="error"></small>
      </div>
      <div class="field">
        <label for="repayment_months">Repayment period</label>
        <select id="repayment_months" name="repayment_months">
          <option value="">-- Months --</option>
          <?php for ($i = 1; $i <= 12; $i++): ?>
            <option value="<?= $i ?>"><?= $i ?> month<?= $i > 1 ? 's' : '' ?></option>
          <?php endfor; ?>
        </select>
        <small class="error"></small>
      </div>
    </div>

    <div class="calc" id="loanCalc">
      <div><span>Interest</span><strong id="calcInterest">KES 0</strong></div>
      <div><span>Total to repay</span><strong id="calcTotal">KES 0</strong></div>
      <div><span>Per month</span><strong id="calcMonthly">KES 0</strong></div>
    </div>

    <div class="field">
      <label for="application_date">Application date</label>
      <input type="date" id="application_date" name="application_date">
      <small class="error"></small>
    </div>

    <div class="field">
      <label for="purpose">Purpose of loan <span class="counter" data-for="purpose" data-max="255">0/255</span></label>
      <textarea id="purpose" name="purpose" rows="3" maxlength="255"></textarea>
      <small class="error"></small>
    </div>

    <button type="submit">Submit application</button>
  </form>
</section>
<?php include __DIR__ . '/footer.php'; ?>