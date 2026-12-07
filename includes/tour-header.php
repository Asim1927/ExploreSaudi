<?php
if (!isset($pageTitle)) {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/assets.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= authEscape($pageTitle) ?> | Explore Saudi</title>
    <link rel="stylesheet" href="<?= versionedAsset('style.css') ?>">
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="index.php">Explore <span>Saudi</span></a>
        <nav class="site-nav" aria-label="Main navigation">
            <a href="index.php">Home</a>
            <a href="tours.php"<?= $pageTitle === 'Explore Tours' ? ' aria-current="page"' : '' ?>>Explore Tours</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="bookings.php"<?= $pageTitle === 'My Bookings' ? ' aria-current="page"' : '' ?>>My Bookings</a>
                <?php if (($_SESSION['user_role'] ?? '') === 'admin'): ?>
                    <a href="admin.php"<?= $pageTitle === 'Tour Administration' ? ' aria-current="page"' : '' ?>>Admin</a>
                <?php endif; ?>
                <form action="logout.php" method="post">
                    <input type="hidden" name="csrf_token" value="<?= authEscape(authToken()) ?>">
                    <button class="nav-register" type="submit">Log Out</button>
                </form>
            <?php else: ?>
                <a href="login.php">Log In</a>
                <a href="register.php" class="nav-register">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
