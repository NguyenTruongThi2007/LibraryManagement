<?php
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $config = require __DIR__ . '/database.local.php';
        $pdo = new PDO('mysql:host=' . $config['host'] . ';dbname=' . $config['name'] . ';charset=utf8mb4', $config['user'], $config['password'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]);
    }
    return $pdo;
}
