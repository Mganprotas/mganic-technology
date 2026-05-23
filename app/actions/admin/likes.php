<?php

declare(strict_types=1);

require __DIR__ . '/../../bootstrap.php';

AuthMiddleware::requireAdmin();
require_once __DIR__ . '/../../db/Database.php';

$pdo = Database::instance();

$mode = (string)($_GET['mode'] ?? 'list');
$id = (int)($_GET['id'] ?? 0); // comment id is not used here
$postId = (int)($_GET['post_id'] ?? 0);
$userId = isset($_GET['user_id']) ? (int)$_GET['user_id'] : null;

// POST handler: unlike (delete row)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $csrf = (string)($_POST['csrf_token'] ?? '');
  if (!verify_csrf($csrf)) {
    http_response_code(400);
    echo 'Invalid CSRF';
    exit;
  }

  if ($mode === 'unlike' && $postId > 0) {
    if ($userId === null) {
      // Guest like
      $stmt = $pdo->prepare('DELETE FROM likes WHERE post_id=? AND user_id IS NULL');
      $stmt->execute([$postId]);
    } else {
      $stmt = $pdo->prepare('DELETE FROM likes WHERE post_id=? AND user_id=?');
      $stmt->execute([$postId, $userId]);
    }

    redirect('/blog/index.php?path=admin-likes&post_id=' . $postId);
  }
}

// List
$qPostId = (int)($_GET['post_id'] ?? 0);

$sql = 'SELECT l.post_id, l.user_id, l.created_at, bp.title AS post_title, u.username AS username '
     . 'FROM likes l '
     . 'LEFT JOIN blog_posts bp ON bp.id=l.post_id '
     . 'LEFT JOIN users u ON u.id=l.user_id ';

$params = [];
if ($qPostId > 0) {
  $sql .= ' WHERE l.post_id = ? ';
  $params[] = $qPostId;
}

$sql .= ' ORDER BY l.created_at DESC LIMIT 500';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$likes = $stmt->fetchAll();

$page_title = 'Admin: Likes — Mganic Technology';
require __DIR__ . '/../../views/layouts/header.php';

?>

<div class="mt-4">
  <h1 class="h3 fw-black">Admin: Manage Likes</h1>
  <div class="text-white-50">Anyone can like; admin can unlike (delete like records).</div>

  <div class="glass rounded-4 p-4 mt-3">
    <div class="fw-bold">Total</div>
    <div class="text-white-50 small mt-1"><?= (int)count($likes) ?></div>

    <hr />

    <div class="table-responsive mt-2">
      <table class="table table-dark align-middle">
        <thead>
          <tr>
            <th>Post</th>
            <th>User</th>
            <th>Time</th>
            <th style="width: 220px;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($likes) === 0): ?>
            <tr><td colspan="4" class="text-white-50">No likes found.</td></tr>
          <?php endif; ?>

          <?php foreach ($likes as $l): ?>
            <tr>
              <td class="small"><?= e($l['post_title'] ?? '—') ?></td>
              <td class="small"><?= e($l['username'] ?? 'Guest') ?></td>
              <td class="small text-white-50"><?= e($l['created_at'] ?? '') ?></td>
              <td>
                <form method="POST" action="/blog/app/actions/admin/likes.php?mode=unlike&post_id=<?= (int)$l['post_id'] ?><?= ($l['user_id'] === null ? '' : '&user_id=' . (int)$l['user_id']) ?>" onsubmit="return confirm('Remove this like?');">
                  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
                  <button class="btn btn-sm btn-outline-light" type="submit">Unlike</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../../views/layouts/footer.php'; ?>

