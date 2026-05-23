<?php

declare(strict_types=1);

require __DIR__ . '/../../bootstrap.php';

AuthMiddleware::requireAdmin();
require_once __DIR__ . '/../../db/Database.php';

$pdo = Database::instance();

$mode = (string)($_GET['mode'] ?? 'list');
$id = (int)($_GET['id'] ?? 0);
$postId = (int)($_GET['post_id'] ?? 0);

// POST handlers: edit/delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $csrf = (string)($_POST['csrf_token'] ?? '');
  if (!verify_csrf($csrf)) {
    http_response_code(400);
    echo 'Invalid CSRF';
    exit;
  }

  if ($mode === 'delete' && $id > 0) {
    $stmt = $pdo->prepare('DELETE FROM comments WHERE id=?');
    $stmt->execute([$id]);

    // Redirect back
    $redirect = '/blog/index.php?path=admin-comments';
    if ($postId > 0) {
      $redirect .= '&post_id=' . $postId;
    }
    redirect($redirect);
  }

  if ($mode === 'edit' && $id > 0) {
    $message = trim((string)($_POST['message'] ?? ''));
    if ($message === '') {
      http_response_code(400);
      echo 'Message required';
      exit;
    }

    $stmt = $pdo->prepare('UPDATE comments SET message=? WHERE id=?');
    $stmt->execute([$message, $id]);

    $redirect = '/blog/index.php?path=admin-comments';
    if ($postId > 0) {
      $redirect .= '&post_id=' . $postId;
    }
    redirect($redirect);
  }
}

// List + optional edit
$qPostId = (int)($_GET['post_id'] ?? 0);

$params = [];
$sql = 'SELECT c.*, u.username AS username, bp.title AS post_title FROM comments c '
     . 'LEFT JOIN users u ON u.id=c.user_id '
     . 'LEFT JOIN blog_posts bp ON bp.id=c.post_id ';

if ($qPostId > 0) {
  $sql .= ' WHERE c.post_id = ? ';
  $params[] = $qPostId;
}

$sql .= ' ORDER BY c.created_at DESC LIMIT 500';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$comments = $stmt->fetchAll();

$editing = null;
if ($mode === 'edit' && $id > 0) {
  $stmt = $pdo->prepare('SELECT c.*, bp.title AS post_title FROM comments c '
    . 'LEFT JOIN blog_posts bp ON bp.id=c.post_id WHERE c.id=? LIMIT 1');
  $stmt->execute([$id]);
  $editing = $stmt->fetch();
}

$page_title = 'Admin: Comments — Mganic Technology';
require __DIR__ . '/../../views/layouts/header.php';

?>

<div class="mt-4">
  <h1 class="h3 fw-black">Admin: Manage Comments</h1>
  <div class="text-white-50">Delete and edit comments submitted by anyone.</div>

  <div class="glass rounded-4 p-4 mt-3">
    <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between">
      <div>
        <div class="fw-bold">Total</div>
        <div class="text-white-50 small"><?= (int)count($comments) ?></div>
      </div>
    </div>

    <?php if ($editing): ?>
      <hr />
      <h2 class="h5 fw-bold mt-3">Edit Comment</h2>
      <form method="POST" action="/blog/app/actions/admin/comments.php?mode=edit&id=<?= (int)$editing['id'] ?>&post_id=<?= (int)($editing['post_id'] ?? 0) ?>">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
        <div class="mb-3 mt-3">
          <label class="form-label text-white-50">Message</label>
          <textarea class="form-control glass" name="message" rows="4" required><?= e($editing['message'] ?? '') ?></textarea>
        </div>
        <button class="btn btn-neon" type="submit">Save</button>
        <a class="btn glass ms-2" href="/blog/index.php?path=admin-comments">Cancel</a>
      </form>
    <?php endif; ?>

    <hr />

    <div class="table-responsive mt-2">
      <table class="table table-dark align-middle">
        <thead>
          <tr>
            <th>Post</th>
            <th>User</th>
            <th>Message</th>
            <th>Time</th>
            <th style="width: 240px;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($comments) === 0): ?>
            <tr><td colspan="5" class="text-white-50">No comments found.</td></tr>
          <?php endif; ?>

          <?php foreach ($comments as $c): ?>
            <tr>
              <td class="small"><?= e($c['post_title'] ?? '—') ?></td>
              <td class="small"><?= e($c['username'] ?? 'Guest') ?></td>
              <td style="max-width: 420px;">
                <div class="small"><?= nl2br(e((string)($c['message'] ?? ''))) ?></div>
              </td>
              <td class="small text-white-50"><?= e($c['created_at'] ?? '') ?></td>
              <td>
                <div class="d-flex flex-wrap gap-2">
                  <a class="btn btn-sm glass" href="/blog/app/actions/admin/comments.php?mode=edit&id=<?= (int)$c['id'] ?>">Edit</a>
                  <form method="POST" action="/blog/app/actions/admin/comments.php?mode=delete&id=<?= (int)$c['id'] ?>&post_id=<?= (int)($c['post_id'] ?? 0) ?>" onsubmit="return confirm('Delete this comment?');">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
                    <button class="btn btn-sm btn-outline-light" type="submit">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../../views/layouts/footer.php'; ?>

