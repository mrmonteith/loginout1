<?php
# logout.php - log the user out and redirect to login
# Created by: Michael Monteith
# Updated: 12/08/2025

/*
Logout Page
- Uses the User class logout() method when possible.
- If headers have already been sent, falls back to manual session cleanup and shows a link.
*/

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/classes/database.class.php';
require_once __DIR__ . '/includes/classes/user.class.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    $db = (new Database())->getConnection();
    $user = new User($db);
} catch (Exception $e) {
    // If Database/User cannot be instantiated, still attempt to clear the session below.
    $user = null;
}

// If headers are not sent and User::logout is available, use it (it handles session cleanup and redirect).
if (!headers_sent() && $user !== null && method_exists($user, 'logout')) {
    $user->logout(); // This should call header("Location: login.php") and exit.
    exit;
}

// Fallback: manual session cleanup and a simple HTML response (useful if headers already sent).
$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Logged Out</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <style>
        body { font-family: Arial, sans-serif; max-width: 640px; margin: 48px auto; padding: 0 16px; text-align: center; }
        a.button { display: inline-block; margin-top: 16px; padding: 10px 16px; background:#0078d4; color:#fff; text-decoration:none; border-radius:4px; }
    </style>
</head>
<body>
    <h1>You are logged out</h1>
    <p>Your session has been cleared. <a href="login.php">Click here to log in again</a>.</p>
    <p>If your browser does not redirect automatically, use the link above.</p>
    <a class="button" href="login.php">Go to Login</a>
</body>
</html>
