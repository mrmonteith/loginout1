<?php
# auth.php - authentication guard include
# Created by: Michael Monteith
# Updated: 12/8/25

/*
Auth Guard:
◦ Starts/resumes session.
◦ Checks if user is logged in.
◦ Redirects to login.php if not authenticated.
*/

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
