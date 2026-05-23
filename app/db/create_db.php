<?php

declare(strict_types=1);

require_once __DIR__ . '/../config.php';

$DB_HOST = $GLOBALS['DB_HOST'] ?? null;
$DB_NAME = $GLOBALS['DB_NAME'] ?? null;
$DB_USER = $GLOBALS['DB_USER'] ?? null;
$DB_PASS = $GLOBALS['DB_PASS'] ?? null;

// If config is loaded normally, these should be available as globals.
// But on some runtimes, they may not be populated into $GLOBALS as expected.
if ($DB_HOST === null) {
    require_once __DIR__ . '/../config.php';
}

// Reload with local variables
require_once __DIR__ . '/../config.php';

try {
    $dsn = sprintf('mysql:host=%s;charset=%s', (string)$DB_HOST, (string)($DB_CHARSET ?: 'utf8mb4'));
    $pdo = new PDO($dsn, (string)$DB_USER, (string)$DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . str_replace('`', '``', (string)$DB_NAME) . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    echo "Database ensured: " . htmlspecialchars((string)$DB_NAME, ENT_QUOTES, 'UTF-8');
} catch (Throwable $e) {
    http_response_code(500);
    echo 'DB create failed: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
}

