<?php

declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
startAuthSession();

if (isset($_SESSION['user_id'])) {
    authRedirect('index.php');
}

$isRegister = false;
$email = '';
$error = '';
$notice = $_SESSION['auth_notice'] ?? '';
unset($_SESSION['auth_notice']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim(authInput('email')));
    $password = authInput('password');

    if (!validAuthToken()) {
        $error = 'Your form has expired. Please try again.';
    } elseif (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)
        || $password === '' || strlen($password) > 72 || str_contains($password, "\0")) {
        $error = 'Incorrect email or password.';
    } else {
        try {
            if (authenticateCustomer($email, $password)) {
                authRedirect('index.php');
            }
            $error = 'Incorrect email or password.';
        } catch (PDOException $exception) {
            error_log('Explore Saudi login database error: ' . $exception->getCode());
            $error = 'Login is temporarily unavailable. Please try again later.';
        }
    }
}

require __DIR__ . '/includes/auth-form.php';
