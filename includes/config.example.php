<?php
/**
 * config.example.php
 * Copy this to includes/config.php and fill in your environment-specific values.
 *
 * - Keep this file out of version control if it will contain secrets.
 * - Use environment variables or a secrets manager in production.
 */

# Database connection settings
define('DB_HOST', 'localhost');        // e.g. localhost or 127.0.0.1
define('DB_NAME', 'your_database');    // replace with your DB name
define('DB_USER', 'your_db_user');     // replace with your DB user
define('DB_PASS', 'your_db_password'); // replace with your DB password

# App settings
define('APP_ENV', 'development');      // development | production
define('APP_DEBUG', true);             // true for dev (logs), false for prod

# Logging / error handling (safe defaults)
if (defined('APP_DEBUG') && APP_DEBUG) {
    ini_set('display_errors', '0');   // keep display off for web requests; use logs
    ini_set('log_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
}

/*
 * Database wiring
 * The project uses includes/classes/database.class.php which reads DB_* constants.
 * This block creates a $pdo variable for the rest of the app to use.
 *
 * If your project already creates $pdo elsewhere, you can remove or comment this block.
 */
require_once __DIR__ . '/classes/database.class.php';

try {
    $database = new Database();        // Database uses DB_HOST, DB_NAME, DB_USER, DB_PASS
    $pdo = $database->getConnection(); // $pdo becomes available to pages that require this config
} catch (Throwable $e) {
    error_log('includes/config.php: Database init failed: ' . $e->getMessage());
    // In development you may echo a short message, but never expose credentials or stack traces.
    // echo 'Database connection error';
}
