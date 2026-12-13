<?php
require __DIR__ . '/db.php';
if (is_logged_in()) { header('Location: index.php'); exit; }
$title = 'Sign Up';
$page  = 'signup';
include __DIR__ . '/header.php';
?>
<section class="card">
  <h1>Create Account</h1>
  <p class="sub">Sign up as a chama member, then log in with your phone number. If the treasurer already registered you, sign up with the same full name and phone number to set your password.</p>

  <form id="signupForm" action="submit_signup.php" method="POST" novalidate>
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

    <div class="row">
      <div class="field">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="At least 8 characters">
        <small class="error"></small>
      </div>
      <div class="field">
        <label for="confirm_password">Confirm password</label>
        <input type="password" id="confirm_password" name="confirm_password" placeholder="Repeat password">
        <small class="error"></small>
      </div>
    </div>

    <button type="submit">Sign up</button>
  </form>
  <p class="sub">Already registered? <a href="login.php">Log in</a></p>
</section>
<?php include __DIR__ . '/footer.php'; ?>
