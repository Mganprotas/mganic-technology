<?php
require_once __DIR__ . '/../../controllers/BlogController.php';
$blog = new BlogController();

$page_title = 'Blog — Mganic Technology';
$q = trim((string)($_GET['q'] ?? ''));
$category = trim((string)($_GET['category'] ?? ''));

$posts = [];
if ($q !== '') {
  $posts = $blog->search($q);
} elseif ($category !== '') {
  $posts = $blog->getPostsByCategory($category, 20);
} else {
  $posts = $blog->getLatest(12);
}

require __DIR__ . '/../layouts/header.php';
?>

<div class="mt-4">
  <h1 class="h3 fw-bold">Blog</h1>
  <div class="text-white-50">Search and explore technology posts.</div>

  <?php if ($q !== ''): ?>
    <div class="glass rounded-4 p-3 mt-3">Showing results for <span class="neon-text fw-bold">"<?= e($q) ?>"</span></div>
  <?php elseif ($category !== ''): ?>
    <div class="glass rounded-4 p-3 mt-3">Category: <span class="neon-text fw-bold"><?= e($category) ?></span></div>
  <?php endif; ?>

  <div class="row g-4 mt-2">
    <?php foreach($posts as $p): ?>
      <div class="col-12 col-md-6 col-lg-4">
        <div class="glass rounded-4 p-3 card-hover h-100">
          <a class="text-decoration-none text-reset" href="/blog/index.php?path=post/<?= e($p['slug']) ?>">
            <img src="<?= e($p['image'] ?? '/blog/public/images/placeholder.jpg') ?>" class="w-100" style="height: 190px; object-fit: cover; border-radius: .9rem;" alt="Post" />
            <div class="small text-white-50 mt-3"><?= e($p['category_name']) ?></div>
            <div class="fw-bold mt-2"><?= e($p['title']) ?></div>
            <div class="small text-white-50 mt-2">❤️ <?= (int)$p['likes'] ?> • 👁 <?= (int)$p['views'] ?></div>
          </a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <?php if (empty($posts)): ?>
    <div class="glass rounded-4 p-4 mt-4 text-white-50">No posts found.</div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>

