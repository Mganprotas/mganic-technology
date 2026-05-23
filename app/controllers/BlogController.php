<?php
declare(strict_types=1);

require_once __DIR__ . '/../db/Database.php';
require_once __DIR__ . '/../helpers.php';

class BlogController {
    public function getTrending(int $limit = 5): array {
        $pdo = Database::instance();
        $sql = 'SELECT bp.*, c.name AS category_name, u.username AS author_name
                FROM blog_posts bp
                LEFT JOIN categories c ON c.id = bp.category_id
                LEFT JOIN users u ON u.id = bp.author_id
                ORDER BY bp.likes DESC, bp.views DESC
                LIMIT ' . (int)$limit;
        return $pdo->query($sql)->fetchAll();
    }

    public function getLatest(int $limit = 8): array {
        $pdo = Database::instance();
        $sql = 'SELECT bp.*, c.name AS category_name, u.username AS author_name
                FROM blog_posts bp
                LEFT JOIN categories c ON c.id = bp.category_id
                LEFT JOIN users u ON u.id = bp.author_id
                ORDER BY bp.created_at DESC
                LIMIT ' . (int)$limit;
        return $pdo->query($sql)->fetchAll();
    }

    public function getCategories(): array {
        $pdo = Database::instance();
        $stmt = $pdo->query('SELECT * FROM categories ORDER BY name');
        return $stmt->fetchAll();
    }

    public function getPostBySlug(string $slug): ?array {
        $pdo = Database::instance();
        $stmt = $pdo->prepare('SELECT bp.*, c.name AS category_name, u.username AS author_name
                               FROM blog_posts bp
                               LEFT JOIN categories c ON c.id = bp.category_id
                               LEFT JOIN users u ON u.id = bp.author_id
                               WHERE bp.slug = ? LIMIT 1');
        $stmt->execute([$slug]);
        $post = $stmt->fetch();
        if (!$post) return null;

        // Increment views
        $upd = $pdo->prepare('UPDATE blog_posts SET views = views + 1 WHERE id = ?');
        $upd->execute([(int)$post['id']]);
        return $post;
    }

    public function getPostsByCategory(string $categoryName, int $limit = 10): array {
        $pdo = Database::instance();
        $stmt = $pdo->prepare('SELECT bp.*, c.name AS category_name, u.username AS author_name
                               FROM blog_posts bp
                               LEFT JOIN categories c ON c.id = bp.category_id
                               LEFT JOIN users u ON u.id = bp.author_id
                               WHERE c.name = ?
                               ORDER BY bp.created_at DESC
                               LIMIT ?');
        $stmt->bindValue(1, $categoryName);
        $stmt->bindValue(2, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function search(string $q, int $limit = 12): array {
        $pdo = Database::instance();
        $like = '%' . $q . '%';
        $stmt = $pdo->prepare('SELECT bp.*, c.name AS category_name, u.username AS author_name
                               FROM blog_posts bp
                               LEFT JOIN categories c ON c.id = bp.category_id
                               LEFT JOIN users u ON u.id = bp.author_id
                               WHERE bp.title LIKE ? OR bp.content LIKE ?
                               ORDER BY bp.created_at DESC
                               LIMIT ?');
        $stmt->bindValue(1, $like);
        $stmt->bindValue(2, $like);
        $stmt->bindValue(3, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}

