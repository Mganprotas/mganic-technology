<?php
declare(strict_types=1);

require_once __DIR__ . '/../db/Database.php';
require_once __DIR__ . '/../helpers.php';

class CommentController {
    public function add(int $postId): void {
        $message = trim((string)($_POST['message'] ?? ''));

        $token = (string)($_POST['csrf_token'] ?? '');

        if (!verify_csrf($token)) {
            http_response_code(400);
            echo 'Invalid CSRF token';
            return;
        }
        if ($message === '') {
            http_response_code(400);
            echo 'Message required';
            return;
        }

        $pdo = Database::instance();
        $stmt = $pdo->prepare('INSERT INTO comments (user_id, post_id, message) VALUES (?,?,?)');
        $stmt->execute([current_user_id(), $postId, $message]);

        redirect('/blog/index.php?path=post/' . urlencode((string)($_POST['slug'] ?? '')));
    }
}

