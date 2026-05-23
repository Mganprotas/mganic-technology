<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db/Database.php';
require_once __DIR__ . '/../helpers.php';

class AuthController {
    private function send_reset_link(string $email, string $token): void {
        // Demo implementation: show link in the response.
        // In production, send this via email.
        $link = '/blog/index.php?path=auth/reset&token=' . urlencode($token);
        echo 'Reset link (demo): <a href="' . e($link) . '">' . e($link) . '</a>';
    }

    public function login(): void {

        $email = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $token = (string)($_POST['csrf_token'] ?? '');

        if (!verify_csrf($token)) {
            http_response_code(400);
            echo 'Invalid CSRF token';
            return;
        }

        $pdo = Database::instance();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? AND is_admin = 1 LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, (string)$user['password_hash'])) {
            http_response_code(401);
            echo 'Invalid credentials';
            return;
        }


        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['username'] = (string)$user['username'];
        $_SESSION['is_admin'] = (int)$user['is_admin'];

        redirect('/blog/index.php?path=dashboard');
    }

    public function register(): void {
        http_response_code(403);
        echo 'Registration is disabled. Contact the admin to get access.';
        return;
    }

    public function register_disabled(): void {

        $username = trim((string)($_POST['username'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $profilePicture = (string)($_POST['profile_picture'] ?? '');
        $token = (string)($_POST['csrf_token'] ?? '');

        if (!verify_csrf($token)) {
            http_response_code(400);
            echo 'Invalid CSRF token';
            return;
        }

        if ($username === '' || $email === '' || strlen($password) < 6) {
            http_response_code(400);
            echo 'Invalid input';
            return;
        }

        $pdo = Database::instance();

        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? OR username = ? LIMIT 1');
        $stmt->execute([$email, $username]);
        if ($stmt->fetch()) {
            http_response_code(409);
            echo 'User already exists';
            return;
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare('INSERT INTO users (username,email,password_hash,profile_picture,is_admin) VALUES (?,?,?,?,0)');
        $stmt->execute([
            $username,
            $email,
            $hash,
            $profilePicture ?: '/blog/public/images/default-avatar.png'
        ]);

        redirect('/blog/index.php?path=auth/login');
    }

    public function reset_request(): void {
        $email = trim((string)($_POST['email'] ?? ''));
        $token = (string)($_POST['csrf_token'] ?? '');

        if (!verify_csrf($token)) {
            http_response_code(400);
            echo 'Invalid CSRF token';
            return;
        }

        if ($email === '') {
            http_response_code(400);
            echo 'Email required';
            return;
        }

        $pdo = Database::instance();

        // Only allow admin email resets
        $stmt = $pdo->prepare('SELECT email FROM users WHERE email = ? AND is_admin = 1 LIMIT 1');
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        // Always show same response to avoid account enumeration
        if (!$admin) {
            echo 'If the email exists, you will receive a reset link shortly.';
            return;
        }

        $rawToken = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $rawToken);
        $expiresAt = date('Y-m-d H:i:s', time() + 60 * 30); // 30 minutes

        $ins = $pdo->prepare('INSERT INTO password_resets (email, token_hash, expires_at) VALUES (?,?,?)');
        $ins->execute([$email, $tokenHash, $expiresAt]);

        $this->send_reset_link($email, $rawToken);
    }

    public function reset_confirm(): void {
        $token = (string)($_POST['token'] ?? '');
        $newPassword = (string)($_POST['password'] ?? '');
        $confirm = (string)($_POST['password_confirm'] ?? '');
        $csrf = (string)($_POST['csrf_token'] ?? '');

        if (!verify_csrf($csrf)) {
            http_response_code(400);
            echo 'Invalid CSRF token';
            return;
        }

        if ($token === '' || $newPassword === '' || $confirm === '' || $newPassword !== $confirm) {
            http_response_code(400);
            echo 'Invalid input';
            return;
        }

        $pdo = Database::instance();
        $tokenHash = hash('sha256', $token);

        $stmt = $pdo->prepare('SELECT email, expires_at FROM password_resets WHERE token_hash = ? ORDER BY created_at DESC LIMIT 1');
        $stmt->execute([$tokenHash]);
        $row = $stmt->fetch();

        if (!$row) {
            http_response_code(400);
            echo 'Invalid or expired token';
            return;
        }

        if (strtotime((string)$row['expires_at']) < time()) {
            http_response_code(400);
            echo 'Invalid or expired token';
            return;
        }

        $hash = password_hash($newPassword, PASSWORD_BCRYPT);

        $upd = $pdo->prepare('UPDATE users SET password_hash = ? WHERE email = ? AND is_admin = 1');
        $upd->execute([$hash, $row['email']]);

        // Invalidate token
        $del = $pdo->prepare('DELETE FROM password_resets WHERE token_hash = ?');
        $del->execute([$tokenHash]);

        redirect('/blog/index.php?path=auth/login');
    }

    public function logout(): void {

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'] ?? '/',
                $params['domain'] ?? '',
                (bool)($params['secure'] ?? false),
                (bool)($params['httponly'] ?? true)
            );
        }
        session_destroy();
        redirect('/blog/index.php?path=home');
    }
}

