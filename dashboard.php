<?php
# dashboard.php - protected dashboard page
# Created by: Michael Monteith
# Updated: 12/8/25

/*
Protected Page (dashboard.php):
◦ Requires authentication.
◦ Uses auth.php include to enforce login.
*/

require_once __DIR__ . '/includes/auth.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>
    <h1>Welcome to the Dashboard!</h1>

    <?php if (isset($_SESSION['username'])): ?>
        <p>Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
    <?php endif; ?>

    <p>This is a protected area. Only logged‑in users can see this content.</p>

    <a href="logout.php">Log Out</a>
</body>
</html>
