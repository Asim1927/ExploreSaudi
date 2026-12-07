<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

function startAuthSession(): void
{
    $secure = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

    session_start([
        'use_strict_mode' => 1,
        'cookie_httponly' => true,
        'cookie_secure' => $secure,
        'cookie_samesite' => 'Lax',
    ]);
}

function authToken(): string
{
    return $_SESSION['auth_token'] ??= bin2hex(random_bytes(32));
}

function validAuthToken(): bool
{
    return isset($_SESSION['auth_token'], $_POST['csrf_token'])
        && is_string($_POST['csrf_token'])
        && hash_equals($_SESSION['auth_token'], $_POST['csrf_token']);
}

function authInput(string $field): string
{
    $value = $_POST[$field] ?? '';
    return is_string($value) ? $value : '';
}

function authRedirect(string $page): void
{
    header('Location: ' . $page, true, 303);
    exit;
}

function createCustomer(string $name, string $email, string $password): void
{
    $statement = connectDatabase()->prepare(
        'INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)'
    );
    $statement->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
}

function authenticateCustomer(string $email, string $password): bool
{
    $statement = connectDatabase()->prepare(
        'SELECT id, full_name, password_hash, role FROM users WHERE email = ?'
    );
    $statement->execute([$email]);
    $user = $statement->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION = [
        'user_id' => (int) $user['id'],
        'user_name' => $user['full_name'],
        'user_role' => $user['role'],
    ];
    return true;
}

function authEscape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
