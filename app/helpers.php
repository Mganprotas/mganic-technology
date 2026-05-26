<?php
declare(strict_types=1);

if (!function_exists('e')) {
    function e(string $s): string {
        return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('redirect')) {
    function redirect(string $url): void {
        header('Location: ' . $url);
        exit;
    }
}

if (!function_exists('base_path')) {
    /**
     * Returns the URL base where this app is mounted.
     * - If served from the domain root, returns "".
     * - If served from /blog, returns "/blog".
     */
    function base_path(): string {
        static $base = null;
        if ($base !== null) {
            return $base;
        }

        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        // SCRIPT_NAME looks like: /blog/index.php or /index.php
        if (preg_match('#^(/[^/]+)/index\.php$#', (string)$scriptName, $m)) {
            $base = (string)$m[1];
        } else {
            $base = '';
        }

        return $base;
    }
}

if (!function_exists('asset_url')) {
    function asset_url(string $pathFromPublic): string {
        $pathFromPublic = ltrim($pathFromPublic, '/');
        return base_path() . '/public/' . $pathFromPublic;
    }
}

if (!function_exists('route_url')) {
    /** Create internal links: route_url('index.php?path=home') */
    function route_url(string $relative): string {
        $relative = ltrim($relative, '/');
        return base_path() . '/' . $relative;
    }
}


if (!function_exists('is_logged_in')) {
    function is_logged_in(): bool {
        return isset($_SESSION['user_id']);
    }
}


if (!function_exists('current_user_id')) {
    function current_user_id(): ?int {
        return $_SESSION['user_id'] ?? null;
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('verify_csrf')) {
    function verify_csrf(string $token): bool {
        return isset($_SESSION['csrf_token']) && hash_equals((string)$_SESSION['csrf_token'], $token);
    }
}


if (!function_exists('json_error')) {
    function json_error(int $status, string $error): void {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'error' => $error]);
        exit;
    }
}

if (!function_exists('post_int')) {
    function post_int(string $key, int $default = 0): int {
        return (int)($_POST[$key] ?? $default);
    }
}

if (!function_exists('post_str')) {
    function post_str(string $key, string $default = ''): string {
        return trim((string)($_POST[$key] ?? $default));
    }
}

if (!function_exists('require_csrf_from_post')) {
    function require_csrf_from_post(): void {
        $token = post_str('csrf_token', '');
        if (!verify_csrf($token)) {
            json_error(400, 'Invalid CSRF token');
        }
    }
}

if (!function_exists('require_ajax_login')) {
    function require_ajax_login(): void {
        if (!is_logged_in()) {
            json_error(401, 'Auth required');
        }
    }
}





