<?php
require __DIR__ . '/db.php';
if (is_logged_in()) { header('Location: index.php'); exit; }
$title = 'Login';
$page  = 'login';
include __DIR__ . '/header.php';
?>
<section class="card">
  <h1>Log In</h1>
  <p class="sub">Use the phone number and password you signed up with.</p>

  <form id="loginForm" action="submit_login.php" method="POST" novalidate>
    <div class="field">
      <label for="phone">Phone</label>
      <input type="tel" id="phone" name="phone" placeholder="0712345678">
      <small class="error"></small>
    </div>

    <div class="field">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" placeholder="Your password">
      <small class="error"></small>
    </div>

    <button type="submit">Log in</button>
  </form>
  <p class="sub">No account yet? <a href="signup.php">Sign up</a></p>
</section>
<?php include __DIR__ . '/footer.php'; ?>
