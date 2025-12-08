<?php
// reset_request_handler.php
ini_set('display_errors', 0);
error_reporting(E_ALL);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/classes/database.class.php';
require_once __DIR__ . '/includes/classes/user.class.php';
require_once __DIR__ . '/includes/password_reset.class.php';

session_start();

// Simple dev logging helper
function dev_log($msg) {
    file_put_contents('/var/log/auth-starter/reset_debug.log', "[".date('c')."] " . $msg . PHP_EOL, FILE_APPEND);
}

dev_log('reset_request_handler start');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new RuntimeException('Invalid request method');
    }

    if (!isset($_POST['csrf']) || !isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        dev_log('CSRF mismatch');
        header('Location: reset_request.php?sent=1');
        exit;
    }

    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    if (!$email) {
        dev_log('Invalid email submitted');
        header('Location: reset_request.php?sent=1');
        exit;
    }

    $db = new Database();
    $pdo = $db->getConnection();
    if (!($pdo instanceof PDO)) {
        throw new RuntimeException('Database connection failed');
    }

    $userClass = new User($pdo);

    // Always respond the same to avoid enumeration
    $user = null;
    try {
        $user = $userClass->getByEmail($email);
    } catch (Throwable $e) {
        dev_log('getByEmail error: ' . $e->getMessage());
    }

    if ($user) {
        $pr = new PasswordReset($pdo);
        $token = $pr->createToken((int)$user['id'], 3600);

        // Build reset URL - ensure HTTPS in production
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $resetUrl = sprintf('http://%s/auth-starter/reset_password.php?token=%s', $host, urlencode($token));

        // DEV: write email to a file for inspection
        $subject = 'Password reset request';
        $message = "Hello,\n\nA password reset was requested for your account. If you did not request this, ignore this email.\n\nReset link (valid 1 hour):\n$resetUrl\n\n";
        $logEntry = "To: {$email}\nSubject: {$subject}\n\n{$message}\n---\n";
        file_put_contents('/var/log/auth-starter/reset_emails.log', $logEntry, FILE_APPEND);
        dev_log('Reset email written to /var/log/auth-starter/reset_emails.log for ' . $email);
    } else {
        dev_log('No user found for email: ' . $email);
    }

    header('Location: reset_request.php?sent=1');
    exit;

} catch (Throwable $e) {
    dev_log('Unhandled exception: ' . $e->getMessage());
    // Generic response
    header('Location: reset_request.php?sent=1');
    exit;
}
