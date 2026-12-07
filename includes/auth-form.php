<?php
if (!isset($isRegister)) {
    http_response_code(404);
    exit;
}
$title = $isRegister ? 'Create an Account' : 'Log In';
require_once __DIR__ . '/assets.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> | Explore Saudi</title>
    <link rel="stylesheet" href="<?= versionedAsset('style.css') ?>">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="index.php">Explore <span>Saudi</span></a>
        <nav class="site-nav" aria-label="Main navigation">
            <a href="index.php">Home</a>
            <a href="index.php#destinations">Destinations</a>
            <a href="login.php"<?= $isRegister ? '' : ' aria-current="page"' ?>>Log In</a>
            <a href="register.php" class="nav-register"<?= $isRegister ? ' aria-current="page"' : '' ?>>Register</a>
        </nav>
    </div>
</header>
<main class="container auth-page">
    <section class="card auth-card" aria-labelledby="auth-title">
        <h1 id="auth-title"><?= $title ?></h1>
        <?php if ($error !== ''): ?>
            <p class="auth-error" role="alert"><?= authEscape($error) ?></p>
        <?php endif; ?>
        <?php if ($notice !== ''): ?>
            <p role="status"><?= authEscape($notice) ?></p>
        <?php endif; ?>
        <form method="post" class="auth-form">
            <input type="hidden" name="csrf_token" value="<?= authEscape(authToken()) ?>">
            <?php if ($isRegister): ?>
                <label for="full_name">Full name</label>
                <input id="full_name" name="full_name" autocomplete="name" maxlength="120" required value="<?= authEscape($name) ?>">
            <?php endif; ?>
            <label for="email">Email address</label>
            <input id="email" name="email" type="email" autocomplete="email" maxlength="254" required value="<?= authEscape($email) ?>">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" autocomplete="<?= $isRegister ? 'new-password' : 'current-password' ?>"<?= $isRegister ? ' minlength="8"' : '' ?> maxlength="72" required>
            <?php if ($isRegister): ?>
                <label for="confirm_password">Confirm password</label>
                <input id="confirm_password" name="confirm_password" type="password" autocomplete="new-password" minlength="8" maxlength="72" required>
            <?php endif; ?>
            <button class="btn" type="submit"><?= $title ?></button>
        </form>
        <?php if ($isRegister): ?>
            <p>Already registered? <a href="login.php">Log in</a>.</p>
        <?php else: ?>
            <p>New to Explore Saudi? <a href="register.php">Create an account</a>.</p>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
