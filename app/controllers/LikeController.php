<?php
declare(strict_types=1);

require_once __DIR__ . '/../db/Database.php';
require_once __DIR__ . '/../helpers.php';

class LikeController {
    public function toggle(int $postId, string $slug): void {
        // Keep existing non-AJAX flow.
        $this->toggleInternal($postId);
        redirect('/blog/index.php?path=post/' . urlencode($slug));
    }

    /**
     * AJAX variant: returns state for rendering without redirects.
     *
     * @return array{liked: bool, likes: int}
     */
    public function toggleAjax(int $postId): array {
        $result = $this->toggleInternal($postId);
        return [
            'post_id' => $postId,
            'liked' => $result['liked'],
            'likes' => $result['likes'],
        ];
    }


    /**
     * @return array{liked: bool, likes: int}
     */
    private function toggleInternal(int $postId): array {
        $pdo = Database::instance();
        $userId = current_user_id();

        // This app uses authenticated users for likes (guests are not supported by the schema).
        if ($userId === null) {
            redirect('/blog/index.php?path=auth/login');
        }

        // Find existing like for this user/post.
        $check = $pdo->prepare('SELECT 1 FROM likes WHERE post_id = ? AND user_id = ? LIMIT 1');
        $check->execute([$postId, $userId]);
        $exists = (bool)$check->fetch();

        if ($exists) {
            $del = $pdo->prepare('DELETE FROM likes WHERE post_id = ? AND ((user_id IS NULL AND ? IS NULL) OR user_id = ?)');
            $del->execute([$postId, $userId, $userId]);
        } else {
            $ins = $pdo->prepare('INSERT INTO likes (user_id, post_id) VALUES (?, ?)');
            $ins->execute([$userId, $postId]);
        }

        // Recompute likes count + persist to blog_posts for consistency.
        $countStmt = $pdo->prepare('SELECT COUNT(*) AS c FROM likes WHERE post_id = ?');
        $countStmt->execute([$postId]);
        $likesCount = (int)($countStmt->fetch()['c'] ?? 0);

        $upd = $pdo->prepare('UPDATE blog_posts SET likes = ? WHERE id = ?');
        $upd->execute([$likesCount, $postId]);

        // Compute current liked state.
        $likeStateStmt = $pdo->prepare('SELECT 1 FROM likes WHERE post_id = ? AND user_id = ? LIMIT 1');
        $likeStateStmt->execute([$postId, $userId]);
        $liked = (bool)$likeStateStmt->fetch();

        return [
            'liked' => $liked,
            'likes' => $likesCount,
        ];
    }
}

