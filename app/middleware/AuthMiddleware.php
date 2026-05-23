<?php
declare(strict_types=1);

require_once __DIR__ . '/../helpers.php';

// Guard against accidental double-includes.
if (!class_exists('AuthMiddleware', false)) {
    class AuthMiddleware {
        public static function requireLogin(): void {
            if (!is_logged_in()) {
                redirect('/blog/index.php?path=auth/login');
            }
        }

        public static function requireAdmin(): void {
            self::requireLogin();
            if (($_SESSION['is_admin'] ?? 0) !== 1) {
                http_response_code(403);
                echo 'Forbidden';
                exit;
            }
        }
    }
}


