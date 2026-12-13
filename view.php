<?php
require __DIR__ . '/db.php';
require_login();
$title = 'Dashboard';
$page  = 'view';
$conn  = db();

$totalMembers = $conn->query("SELECT COUNT(*) c FROM members")->fetch_assoc()['c'];
$totalSaved   = $conn->query("SELECT COALESCE(SUM(amount),0) s FROM contributions")->fetch_assoc()['s'];
$loanOut      = $conn->query("SELECT COALESCE(SUM(total_repayable),0) s FROM loans WHERE status='Approved'")->fetch_assoc()['s'];

$perMember = $conn->query(
    "SELECT m.full_name, m.role, COALESCE(SUM(c.amount),0) AS total
     FROM members m LEFT JOIN contributions c ON c.member_id = m.id
     GROUP BY m.id ORDER BY total DESC"
)->fetch_all(MYSQLI_ASSOC);

$recent = $conn->query(
    "SELECT m.full_name, c.amount, c.contribution_type, c.payment_method, c.contribution_date
     FROM contributions c JOIN members m ON m.id = c.member_id
     ORDER BY c.contribution_date DESC, c.id DESC LIMIT 10"
)->fetch_all(MYSQLI_ASSOC);

$loans = $conn->query(
    "SELECT m.full_name, l.amount, l.total_repayable, l.repayment_months, l.status, l.application_date
     FROM loans l JOIN members m ON m.id = l.member_id
     ORDER BY l.application_date DESC, l.id DESC LIMIT 10"
)->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/header.php';
?>
<section class="stats">
  <div class="stat"><span>Members</span><strong><?= (int)$totalMembers ?></strong></div>
  <div class="stat"><span>Total contributions</span><strong>KES <?= number_format($totalSaved, 2) ?></strong></div>
  <div class="stat"><span>Approved loans (to repay)</span><strong>KES <?= number_format($loanOut, 2) ?></strong></div>
</section>

<section class="card wide">
  <h2>Savings per member</h2>
  <div class="table-wrap"><table>
    <tr><th>Member</th><th>Role</th><th>Total saved (KES)</th></tr>
    <?php foreach ($perMember as $r): ?>
      <tr><td><?= e($r['full_name']) ?></td><td><?= e($r['role']) ?></td><td><?= number_format($r['total'], 2) ?></td></tr>
    <?php endforeach; ?>
    <?php if (!$perMember): ?><tr><td colspan="3">No members yet.</td></tr><?php endif; ?>
  </table></div>
</section>

<section class="card wide">
  <h2>Recent contributions</h2>
  <div class="table-wrap"><table>
    <tr><th>Date</th><th>Member</th><th>Type</th><th>Method</th><th>Amount (KES)</th></tr>
    <?php foreach ($recent as $r): ?>
      <tr><td><?= e($r['contribution_date']) ?></td><td><?= e($r['full_name']) ?></td>
          <td><?= e($r['contribution_type']) ?></td><td><?= e($r['payment_method']) ?></td>
          <td><?= number_format($r['amount'], 2) ?></td></tr>
    <?php endforeach; ?>
    <?php if (!$recent): ?><tr><td colspan="5">No contributions yet.</td></tr><?php endif; ?>
  </table></div>
</section>

<section class="card wide">
  <h2>Loans</h2>
  <div class="table-wrap"><table>
    <tr><th>Date</th><th>Member</th><th>Amount</th><th>To repay</th><th>Months</th><th>Status</th></tr>
    <?php foreach ($loans as $r): ?>
      <tr><td><?= e($r['application_date']) ?></td><td><?= e($r['full_name']) ?></td>
          <td><?= number_format($r['amount'], 2) ?></td><td><?= number_format($r['total_repayable'], 2) ?></td>
          <td><?= (int)$r['repayment_months'] ?></td>
          <td><span class="badge <?= strtolower(e($r['status'])) ?>"><?= e($r['status']) ?></span></td></tr>
    <?php endforeach; ?>
    <?php if (!$loans): ?><tr><td colspan="6">No loans yet.</td></tr><?php endif; ?>
  </table></div>
</section>
<?php include __DIR__ . '/footer.php'; ?>