<?php
// src/lib/db.php
$config = require __DIR__ . '/../config.php';

function getPDO(): PDO
{
    static $pdo = null;
    if ($pdo) return $pdo;
    $c = $GLOBALS['config'] ?? $config;
    $db = $c['DB'];
    $dsn = "mysql:host={$db['host']};dbname={$db['dbname']};charset={$db['charset']}";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    $pdo = new PDO($dsn, $db['user'], $db['pass'], $options);
    return $pdo;
}
