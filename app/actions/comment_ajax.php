<?php
require __DIR__ . '/../../app/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

$postId = post_int('post_id', 0);
$slug = post_str('slug', '');
$message = post_str('message', '');

if ($postId <= 0 || $slug === '') {
  json_error(400, 'Bad request');
}

if ($message === '') {
  json_error(400, 'Message required');
}

require_csrf_from_post();
require_ajax_login();

// Insert directly (CommentController redirects on success; AJAX needs JSON).
$pdo = Database::instance();
$stmt = $pdo->prepare('INSERT INTO comments (user_id, post_id, message) VALUES (?,?,?)');
$stmt->execute([current_user_id(), $postId, $message]);

// Return updated comments HTML.
$stmtComments = $pdo->prepare('SELECT c.*, u.username FROM comments c LEFT JOIN users u ON u.id=c.user_id WHERE post_id=? ORDER BY created_at DESC');
$stmtComments->execute([$postId]);
$comments = $stmtComments->fetchAll();

ob_start();
if (empty($comments)):
?>
  <div class="text-white-50">No comments yet. Be the first!</div>
<?php
else:
  foreach ($comments as $c):
?>
    <div class="glass rounded-4 p-3 mb-3">
      <div class="d-flex justify-content-between gap-2">
        <div class="fw-bold"><?= e($c['username'] ?? 'User') ?></div>
        <div class="text-white-50 small"><?= e($c['created_at'] ?? '') ?></div>
      </div>
      <div class="mt-2"><?= nl2br(e($c['message'])) ?></div>
    </div>
<?php
  endforeach;
endif;
$html = trim((string)ob_get_clean());

echo json_encode(['ok' => true, 'html' => $html]);



