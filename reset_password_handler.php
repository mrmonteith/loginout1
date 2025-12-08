<?php
// reset_password_handler.php
ini_set('display_errors', 0);
error_reporting(E_ALL);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/classes/database.class.php';
require_once __DIR__ . '/includes/classes/user.class.php';
require_once __DIR__ . '/includes/password_reset.class.php';

session_start();

function dev_log($msg) {
    file_put_contents('/var/log/auth-starter/reset_debug.log', "[".date('c')."] " . $msg . PHP_EOL, FILE_APPEND);
}

dev_log('reset_password_handler start');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new RuntimeException('Invalid request method');
    }

    if (!isset($_POST['csrf']) || !isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        dev_log('CSRF mismatch on password handler');
        http_response_code(400);
        exit('Invalid request');
    }

    $token = $_POST['token'] ?? '';
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';

    if (empty($token) || empty($password) || $password !== $passwordConfirm) {
        dev_log('Invalid input on password handler');
        exit('Invalid input');
    }

    if (strlen($password) < 8) {
        exit('Password too short');
    }

    $db = new Database();
    $pdo = $db->getConnection();
    $pr = new PasswordReset($pdo);
    $userId = $pr->validateToken($token);
    if (!$userId) {
        exit('Invalid or expired token');
    }

    // Update password
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('UPDATE users SET password = :pw WHERE id = :id');
    $stmt->execute([':pw' => $hashed, ':id' => $userId]);

    // Invalidate token
    $pr->markUsed($token);

    // Optional: log the user in automatically
    // $_SESSION['user_id'] = $userId;

    dev_log('Password updated for user_id: ' . $userId);
    echo 'Password updated. You may now log in.';
    exit;

} catch (Throwable $e) {
    dev_log('Unhandled exception in reset_password_handler: ' . $e->getMessage());
    http_response_code(500);
    echo 'Internal error';
    exit;
}
