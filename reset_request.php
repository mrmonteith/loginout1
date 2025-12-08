<?php
// reset_request.php
require_once __DIR__ . '/includes/config.php';
session_start();
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
$sent = isset($_GET['sent']);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Password reset</title>
</head>
<body>
  <h1>Reset your password</h1>
  <?php if ($sent): ?>
    <p>If an account with that email exists, a reset link has been sent.</p>
  <?php else: ?>
    <form action="reset_request_handler.php" method="post">
      <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($_SESSION['csrf']); ?>">
      <label for="email">Email</label>
      <input id="email" name="email" type="email" required>
      <button type="submit">Send reset link</button>
    </form>
  <?php endif; ?>
</body>
</html>
