<?php
declare(strict_types=1);

function databaseConfig(): array
{
    $config = require __DIR__ . '/config.php';
    if (!preg_match('/^[a-zA-Z0-9_]+$/D', $config['database'])) {
        throw new RuntimeException('Use letters, digits and underscores for the database name.');
    }
    return $config;
}

function connectDatabase(bool $selectDatabase = true): PDO
{
    $config = databaseConfig();
    $dsn = 'mysql:host=' . $config['host'] . ';port=' . $config['port'] . ';charset=utf8mb4';
    if ($selectDatabase) { $dsn .= ';dbname=' . $config['database']; }
    $pdo = new PDO($dsn, $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $pdo->exec("SET time_zone = '+00:00'");
    return $pdo;
}
