<?php

declare(strict_types=1);

function connectDatabase(): PDO
{
    $host = getenv('EXPLORE_SAUDI_DB_HOST') ?: '127.0.0.1';
    $port = getenv('EXPLORE_SAUDI_DB_PORT') ?: '3306';
    $username = getenv('EXPLORE_SAUDI_DB_USER') ?: 'root';
    $password = getenv('EXPLORE_SAUDI_DB_PASSWORD');

    return new PDO(
        "mysql:host={$host};port={$port};dbname=explore_saudi;charset=utf8mb4",
        $username,
        $password === false ? '' : $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
}
