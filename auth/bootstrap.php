<?php
declare(strict_types=1);

session_start();

// Setup CSRF token once
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Database connection (change credentials here!)
$pdo = new PDO(
    'mysql:host=localhost;dbname=ledger;charset=utf8mb4',
    'root',
    getenv('MYSQL_TOKEN'),
    [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]
);
