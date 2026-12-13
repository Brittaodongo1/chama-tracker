<?php
require __DIR__ . '/db.php';
require_login();
$title = 'Add Member';
$page  = 'member';
include __DIR__ . '/header.php';
?>
<section class="card">
  <h1>Register a Member</h1>
  <p class="sub">Add a new person to your chama.</p>

  <form id="memberForm" action="submit_member.php" method="POST" novalidate>
    <div class="field">
      <label for="full_name">Full name</label>
      <input type="text" id="full_name" name="full_name" placeholder="Test Member">
      <small class="error"></small>
    </div>

    <div class="row">
      <div class="field">
        <label for="phone">Phone</label>
        <input type="tel" id="phone" name="phone" placeholder="0712345678">
        <small class="error"></small>
      </div>
      <div class="field">
        <label for="email">Email (optional)</label>
        <input type="email" id="email" name="email" placeholder="name@example.com">
        <small class="error"></small>
      </div>
    </div>

    <div class="row">
      <div class="field">
        <label for="role">Role</label>
        <select id="role" name="role">
          <option value="">-- Select role --</option>
          <option>Member</option>
          <option>Chairperson</option>
          <option>Secretary</option>
          <option>Treasurer</option>
        </select>
        <small class="error"></small>
      </div>
      <div class="field">
        <label for="date_joined">Date joined</label>
        <input type="date" id="date_joined" name="date_joined">
        <small class="error"></small>
      </div>
    </div>

    <button type="submit">Register member</button>
  </form>
</section>
<?php include __DIR__ . '/footer.php'; ?>