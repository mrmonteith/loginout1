<?php
// reset_request.php
require_once __DIR__ . '/includes/config.php';
session_start();

// Determine where "Home" should point: dashboard if logged in, otherwise login
$homeLink = isset($_SESSION['user_id']) ? 'dashboard.php' : 'login.php';

// Ensure a CSRF token exists
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

$sent = isset($_GET['sent']);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Password reset</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body { font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; padding: 24px; }
    .container { max-width: 520px; margin: 0 auto; }
    header { margin-bottom: 18px; }
    a { color: #0366d6; text-decoration: none; }
    a:hover { text-decoration: underline; }
    form { margin-top: 12px; }
    label { display:block; margin-bottom:6px; font-weight:600; }
    input[type="email"] { width:100%; padding:8px; box-sizing:border-box; margin-bottom:12px; }
    button { padding:8px 14px; }
    .meta { margin-top:12px; color:#555; font-size:0.95rem; }
  </style>
</head>
<body>
  <div class="container">
    <header>
      <nav>
        <a href="<?php echo htmlspecialchars($homeLink, ENT_QUOTES); ?>">Home</a>
      </nav>
    </header>

    <h1>Reset your password</h1>

    <?php if ($sent): ?>
      <p>If an account with that email exists, a reset link has been sent.</p>
      <p class="meta"><a href="<?php echo htmlspecialchars($homeLink, ENT_QUOTES); ?>">← Back to home</a></p>
    <?php else: ?>
      <p>Enter the email address for your account and we'll send a link to reset your password.</p>

      <form action="reset_request_handler.php" method="post" novalidate>
        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($_SESSION['csrf'], ENT_QUOTES); ?>">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" required autocomplete="email" placeholder="you@example.com">
        <button type="submit">Send reset link</button>
      </form>

      <p class="meta"><a href="<?php echo htmlspecialchars($homeLink, ENT_QUOTES); ?>">← Back to home</a></p>
    <?php endif; ?>
  </div>
</body>
</html>
