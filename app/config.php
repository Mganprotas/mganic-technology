<?php
declare(strict_types=1);

// --- Database (MySQL) ---
// Edit these values to match your MySQL server.
// Example: XAMPP default user is usually `root` with empty password.
$DB_HOST = (string)($_ENV['DB_HOST'] ?? getenv('DB_HOST') ?: '127.0.0.1');
$DB_NAME = (string)($_ENV['DB_NAME'] ?? getenv('DB_NAME') ?: 'mganic_technology');
$DB_USER = (string)($_ENV['DB_USER'] ?? getenv('DB_USER') ?: 'root');
$DB_PASS = (string)($_ENV['DB_PASS'] ?? getenv('DB_PASS') ?: '');
$DB_CHARSET = (string)($_ENV['DB_CHARSET'] ?? getenv('DB_CHARSET') ?: 'utf8mb4');

// --- App ---
if (!defined('APP_NAME')) {
    define('APP_NAME', 'Mganic Technology');
}
if (!defined('APP_TAGLINE')) {
    define('APP_TAGLINE', 'Making technology simple, fun, and useful for everyone.');
}

// Recommended: change in production
if (!defined('SESSION_COOKIE_NAME')) {
    define('SESSION_COOKIE_NAME', 'mganic_session');
}

