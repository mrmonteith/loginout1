<?php
# login.php
# Created by: Michael Monteith
# Updated: 12/08/2025

/*
Login Page (login.php)
- Collects username and password.
- Instantiates the User class and calls the login method.
*/

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/classes/database.class.php';
require_once __DIR__ . '/includes/classes/user.class.php';

// Ensure session is started (defensive; User may also start session in constructor)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$db = (new Database())->getConnection();
$user = new User($db);

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($user->login($username, $password)) {
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password.";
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
        input[type="text"], input[type="password"] { padding: 8px; font-size: 1rem; }
        button { padding: 10px 14px; font-size: 1rem; cursor: pointer; }
        .error { color: #b00020; }
    </style>
</head>
<body>
    <h2>Login</h2>

    <?php if ($error): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <div>
            <label for="username">Username</label><br>
            <input id="username" type="text" name="username" placeholder="Username" required
                   value="<?php echo htmlspecialchars($username); ?>">
        </div>

        <div>
            <label for="password">Password</label><br>
            <input id="password" type="password" name="password" placeholder="Password" required>
        </div>

        <div>
            <button type="submit">Log In</button>
        </div>
    </form>
</body>
</html>
