<?php
declare(strict_types=1);

// Avoid warnings when bootstrap is included multiple times.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require __DIR__ . '/config.php';
require __DIR__ . '/helpers.php';
require_once __DIR__ . '/db/Database.php';
require __DIR__ . '/middleware/AuthMiddleware.php';

// Ensure DB schema exists
require __DIR__ . '/db/migrate.php';

// Simple view render helper (avoid redeclare when bootstrap.php is included multiple times)
if (!function_exists('render')) {
    function render(string $view, array $data = []): void {
        extract($data);
        require __DIR__ . '/views/' . $view;
    }
}


