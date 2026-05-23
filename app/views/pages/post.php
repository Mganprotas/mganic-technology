\<?php
require_once __DIR__ . '/../../controllers/BlogController.php';
$blog = new BlogController();

$page_title = 'Post — Mganic Technology';

if (!preg_match('#^post/([a-zA-Z0-9\-]+)$#', 'post/' . ($_GET['slug'] ?? ''))) {
  // no-op
}

// slug is in the router path, but we don't have it here; parse from REQUEST_URI
$req = $_SERVER['REQUEST_URI'] ?? '';
$slug = '';
if (preg_match('#path=post/([a-zA-Z0-9\-]+)#', $req, $m)) {
  $slug = $m[1];
} elseif (preg_match('#/post/([a-zA-Z0-9\-]+)#', $req, $m)) {
  $slug = $m[1];
}
$slug = (string)$slug;

$post = $blog->getPostBySlug($slug);
if (!$post) {
  http_response_code(404);
  require __DIR__ . '/../errors/404.php';
  return;
}

$pdo = Database::instance();
$stmtComments = $pdo->prepare('SELECT c.*, u.username FROM comments c LEFT JOIN users u ON u.id=c.user_id WHERE post_id=? ORDER BY created_at DESC');
$stmtComments->execute([(int)$post['id']]);
$comments = $stmtComments->fetchAll();

// Check like state
$liked = false;
if (is_logged_in()) {
  $likeCheck = $pdo->prepare('SELECT 1 FROM likes WHERE user_id=? AND post_id=? LIMIT 1');
  $likeCheck->execute([current_user_id(), (int)$post['id']]);
  $liked = (bool)$likeCheck->fetch();
}

require __DIR__ . '/../layouts/header.php';
?>

<article class="mt-4">
  <div class="glass rounded-4 p-4">
    <div class="d-flex flex-wrap gap-2 align-items-center">
      <span class="badge text-bg-dark border border-1" style="border-color: rgba(57,255,221,.35) !important;">#<?= e($post['category_name']) ?></span>
      <span class="text-white-50 small">By <?= e($post['author_name']) ?> • <?= e($post['created_at'] ?? '') ?></span>
    </div>
    <h1 class="fw-black mt-3" style="letter-spacing:-.02em;"><?= e($post['title']) ?></h1>

    <?php if (($post['media_type'] ?? 'image') === 'video'): ?>
      <video controls playsinline class="w-100 mt-3" style="max-height: 360px; object-fit: cover; border-radius: 1rem; background:#000;" aria-label="Post video">
        <?php if (!empty($post['video'])): ?>
          <source src="<?= e($post['video']) ?>" />
        <?php endif; ?>
        Your browser does not support the video tag.
      </video>
    <?php else: ?>
      <img src="<?= e($post['image'] ?? '/blog/public/images/placeholder.jpg') ?>" class="w-100 mt-3" style="max-height: 360px; object-fit: cover; border-radius: 1rem;" alt="Post image" />
    <?php endif; ?>

    <div class="mt-4" style="white-space: pre-line;"><?= nl2br(e($post['content'])) ?></div>


    <div id="likes-widget" class="d-flex flex-wrap gap-2 mt-4 align-items-center">
      <form id="like-form" method="POST" action="/blog/app/actions/like_ajax.php" data-action="like">
        <input type="hidden" name="post_id" value="<?= (int)$post['id'] ?>" />
        <input type="hidden" name="slug" value="<?= e($post['slug']) ?>" />
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
        <button id="like-button" class="btn <?= $liked ? 'btn-neon' : 'glass btn-outline-light' ?>" type="submit" aria-label="Like this post">
          <?= $liked ? 'Liked ❤️' : 'Like ♡' ?>
        </button>
      </form>

      <div class="text-white-50">❤️ Likes: <b id="likes-count"><?= (int)$post['likes'] ?></b> • 👁 Views: <b><?= (int)$post['views'] ?></b></div>
    </div>
  </div>

  <section class="mt-4">
    <h2 class="h5 fw-bold">Comments</h2>

    <div class="glass rounded-4 p-4 mt-3">
      <form id="comment-form" method="POST" action="/blog/app/actions/comment_ajax.php" data-action="comment">
        <input type="hidden" name="post_id" value="<?= (int)$post['id'] ?>" />
        <input type="hidden" name="slug" value="<?= e($post['slug']) ?>" />
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
        <div class="mb-3">
          <textarea class="form-control glass" name="message" rows="3" placeholder="Write a respectful comment…" required></textarea>
        </div>
        <button id="comment-submit" class="btn btn-neon" type="submit">Post Comment</button>
        <div id="comment-inline-error" class="text-danger mt-2" style="display:none"></div>
      </form>

    </div>

    <div id="comments-widget" class="mt-3" aria-live="polite">
      <?php foreach($comments as $c): ?>
        <div class="glass rounded-4 p-3 mb-3">
          <div class="d-flex justify-content-between gap-2">
            <div class="fw-bold"><?= e($c['username'] ?? 'User') ?></div>
            <div class="text-white-50 small"><?= e($c['created_at'] ?? '') ?></div>
          </div>
          <div class="mt-2"><?= nl2br(e($c['message'])) ?></div>
        </div>
      <?php endforeach; ?>

      <?php if (empty($comments)): ?>
        <div class="text-white-50">No comments yet. Be the first!</div>
      <?php endif; ?>
    </div>
  </section>
</article>


<?php require __DIR__ . '/../layouts/footer.php'; ?>

