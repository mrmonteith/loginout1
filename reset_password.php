<?php
// reset_password.php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/classes/database.class.php';
require_once __DIR__ . '/includes/password_reset.class.php';

session_start();

$token = $_GET['token'] ?? '';
if (!$token) {
    http_response_code(400);
    echo 'Invalid token';
    exit;
}

$db = new Database();
$pdo = $db->getConnection();
$pr = new PasswordReset($pdo);
$userId = $pr->validateToken($token);
if (!$userId) {
    echo 'Invalid or expired token';
    exit;
}

if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Set new password</title>
</head>
<body>
  <h1>Set a new password</h1>
  <form action="reset_password_handler.php" method="post">
    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($_SESSION['csrf']); ?>">
    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
    <label for="password">New password</label>
    <input id="password" name="password" type="password" minlength="8" required>
    <label for="password_confirm">Confirm password</label>
    <input id="password_confirm" name="password_confirm" type="password" minlength="8" required>
    <button type="submit">Change password</button>
  </form>
</body>
</html>
