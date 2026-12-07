<?php

declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
startAuthSession();

if (isset($_SESSION['user_id'])) {
    authRedirect('index.php');
}

$isRegister = true;
$name = '';
$email = '';
$error = '';
$notice = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim(authInput('full_name'));
    $email = strtolower(trim(authInput('email')));
    $password = authInput('password');

    if (!validAuthToken()) {
        $error = 'Your form has expired. Please try again.';
    } elseif ($name === '' || mb_strlen($name, 'UTF-8') > 120) {
        $error = 'Enter a name of up to 120 characters.';
    } elseif (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address.';
    } elseif (strlen($password) < 8 || strlen($password) > 72 || str_contains($password, "\0")) {
        $error = 'Use a password between 8 and 72 bytes.';
    } elseif ($password !== authInput('confirm_password')) {
        $error = 'The passwords do not match.';
    } else {
        try {
            createCustomer($name, $email, $password);
            $_SESSION['auth_notice'] = 'Your account is ready. Log in to continue.';
            authRedirect('login.php');
        } catch (PDOException $exception) {
            if ((int) ($exception->errorInfo[1] ?? 0) === 1062) {
                $error = 'An account with this email already exists.';
            } else {
                error_log('Explore Saudi registration database error: ' . $exception->getCode());
                $error = 'Registration is temporarily unavailable. Please try again later.';
            }
        }
    }
}

require __DIR__ . '/includes/auth-form.php';
