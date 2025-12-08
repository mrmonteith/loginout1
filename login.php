<?php
// login.php
require_once __DIR__ . '/includes/config.php';
session_start();

// Optionally show a message if redirected after logout or other actions
$message = $_GET['m'] ?? '';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Login</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body { font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; padding: 24px; }
    .container { max-width: 420px; margin: 0 auto; }
    header { margin-bottom: 18px; }
    label { display:block; margin-bottom:6px; font-weight:600; }
    input[type="text"], input[type="password"] { width:100%; padding:8px; box-sizing:border-box; margin-bottom:12px; }
    button { padding:8px 14px; }
    .links { margin-top:10px; }
    a { color: #0366d6; text-decoration: none; }
    a:hover { text-decoration: underline; }
    .msg { color: #2b6; margin-bottom:12px; }
  </style>
</head>
<body>
  <div class="container">
    <header>
      <nav>
        <a href="index.php">Home</a>
      </nav>
    </header>

    <h1>Log in</h1>

    <?php if ($message): ?>
      <div class="msg"><?php echo htmlspecialchars($message, ENT_QUOTES); ?></div>
    <?php endif; ?>

    <form action="login_handler.php" method="post" novalidate>
      <label for="username">Username or email</label>
      <input id="username" name="username" type="text" required autocomplete="username" placeholder="username or email">

      <label for="password">Password</label>
      <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="password">

      <div class="links">
        <small><a href="reset_request.php">Forgot password?</a></small>
      </div>

      <div style="margin-top:12px;">
        <button type="submit">Log in</button>
      </div>
    </form>

    <p style="margin-top:18px;"><a href="login.php">← Back to home</a></p>
  </div>
</body>
</html>
