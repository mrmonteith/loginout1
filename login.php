<?php
# login.php
# Created by: Michael Monteith
# Updated: 12/08/2025

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/classes/user.class.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Defensive: ensure $pdo exists before constructing User
if (!isset($pdo) || !($pdo instanceof PDO)) {
    error_log('login.php: PDO instance not available when constructing User');
    // Show a generic server error to the user
    $error = 'Server error';
} else {
    $user = new User($pdo);
    $error = '';
}

$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if (!isset($user)) {
        // No $user because PDO was missing
        $error = 'Server error';
    } elseif ($username === '' || $password === '') {
        $error = 'Missing credentials';
    } else {
        try {
            if ($user->login($username, $password)) {
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Invalid username or password';
            }
        } catch (Throwable $e) {
            error_log('login.php exception: ' . $e->getMessage());
            $error = 'Server error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login — Loginout1</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <style>
        body { font-family: Arial, sans-serif; max-width: 520px; margin: 40px auto; padding: 0 16px; }
        form { display: flex; flex-direction: column; gap: 8px; }
        label { font-weight: 600; }
        input[type="text"], input[type="password"] { padding: 8px; font-size: 1rem; width:100%; box-sizing:border-box; }
        button { padding: 10px 14px; font-size: 1rem; cursor: pointer; }
        .error { color: #b00020; margin-bottom:12px; }
    </style>
</head>
<body>
    <h2>Login</h2>

    <?php if (!empty($error)): ?>
        <p class="error"><?php echo htmlspecialchars($error, ENT_QUOTES); ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <div>
            <label for="username">Username or email</label><br>
            <input id="username" type="text" name="username" placeholder="Username or email" required
                   value="<?php echo htmlspecialchars($username ?? '', ENT_QUOTES); ?>">
        </div>

        <div>
            <label for="password">Password</label><br>
            <input id="password" type="password" name="password" placeholder="Password" required>
        </div>

        <div style="margin-top:10px;">
            <button type="submit">Log In</button>
        </div>

        <div style="margin-top:12px;">
            <small><a href="reset_request.php">Forgot password?</a></small>
        </div>
    </form>
</body>
</html>
