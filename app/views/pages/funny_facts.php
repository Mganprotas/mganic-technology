<?php
require_once __DIR__ . '/../../controllers/BlogController.php';
$blog = new BlogController();
$posts = $blog->getPostsByCategory('Funny Tech Facts', 20);
$page_title = 'Funny Tech Facts — Mganic Technology';
require __DIR__ . '/../layouts/header.php';
?>
<div class="mt-4">
  <h1 class="fw-black">Funny Tech Facts</h1>
  <div class="text-white-50">Lighthearted tech stories you’ll remember.</div>
  <div class="row g-4 mt-2">
    <?php foreach($posts as $p): ?>
      <div class="col-12 col-md-6 col-lg-4">
        <div class="glass rounded-4 p-3 card-hover h-100">
          <a class="text-decoration-none text-reset" href="/blog/index.php?path=post/<?= e($p['slug']) ?>">
            <img src="<?= e($p['image'] ?? '/blog/public/images/placeholder.jpg') ?>" class="w-100" style="height: 180px; object-fit: cover; border-radius: .9rem;" alt="Post" />
            <div class="fw-bold mt-3"><?= e($p['title']) ?></div>
          </a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>

