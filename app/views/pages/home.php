<?php
require_once __DIR__ . '/../../controllers/BlogController.php';
$blog = new BlogController();

$page_title = 'Home — Mganic Technology';
$trending = $blog->getTrending(5);
$latest = $blog->getLatest(8);
$categories = $blog->getCategories();

require __DIR__ . '/../layouts/header.php';
?>

<section class="mt-4">
  <div class="hero-bg glass position-relative p-4 p-md-5 overflow-hidden">
    <div class="tech-grid"></div>
    <div class="row g-4 align-items-center position-relative">
      <div class="col-12 col-lg-7">
        <h1 class="display-6 fw-black">
          Making technology simple, fun, and useful for everyone.
        </h1>
        <p class="lead text-white-50 mb-4">
          Smartphone tech • AI tools • Funny facts • Cybersecurity awareness • Tech news • Tutorials.
        </p>
        <div class="d-flex flex-wrap gap-2">
          <a class="btn btn-neon px-4" href="/blog/index.php?path=blog">Read Latest Posts</a>
          <a class="btn glass px-4" href="/blog/index.php?path=cybersecurity">Learn Cybersecurity</a>
        </div>
        <div class="mt-3 text-white-50 small">Neon UI • Glass cards • Dark mode • Mobile-first</div>
      </div>
      <div class="col-12 col-lg-5">
        <div class="glass rounded-4 p-4">
          <div class="fw-bold">Today’s Pulse</div>
          <div class="row g-3 mt-2">
            <div class="col-6">
              <div class="glass rounded-4 p-3 text-center">
                <div class="fw-black">⚡</div>
                <div class="small text-white-50">Trending</div>
              </div>
            </div>
            <div class="col-6">
              <div class="glass rounded-4 p-3 text-center">
                <div class="fw-black">🛡️</div>
                <div class="small text-white-50">Secure Tips</div>
              </div>
            </div>
            <div class="col-6">
              <div class="glass rounded-4 p-3 text-center">
                <div class="fw-black">🤖</div>
                <div class="small text-white-50">AI Tools</div>
              </div>
            </div>
            <div class="col-6">
              <div class="glass rounded-4 p-3 text-center">
                <div class="fw-black">📱</div>
                <div class="small text-white-50">Smartphones</div>
              </div>
            </div>
          </div>
          <div class="mt-3">
            <img class="img-fluid" style="border-radius: 1rem;" src="/blog/public/images/tech-banner.jpg" alt="Technology" />
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="mt-5">
  <div class="d-flex align-items-center justify-content-between">
    <h2 class="h4 fw-bold">Trending posts</h2>
    <a class="text-white-50 text-decoration-none" href="/blog/index.php?path=blog">View all</a>
  </div>
  <div class="row g-4 mt-2">
    <?php foreach($trending as $p): ?>
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card-hover glass rounded-4 p-3 h-100">
          <a class="text-decoration-none text-reset" href="/blog/index.php?path=post/<?= e($p['slug']) ?>">
            <img src="<?= e($p['image'] ?? '/blog/public/images/placeholder.jpg') ?>" class="w-100" style="height: 170px; object-fit: cover; border-radius: .9rem;" alt="Post" />
            <div class="mt-3 small text-white-50">Category: <?= e($p['category_name']) ?></div>
            <div class="fw-bold mt-2"><?= e($p['title']) ?></div>
            <div class="text-white-50 small mt-2">❤️ <?= (int)$p['likes'] ?> • 👁 <?= (int)$p['views'] ?></div>
          </a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="mt-5">
  <div class="d-flex align-items-center justify-content-between">
    <h2 class="h4 fw-bold">Latest blog posts</h2>
    <span class="text-white-50 small">Fresh reads</span>
  </div>

  <div class="row g-4 mt-2">
    <?php foreach($latest as $p): ?>
      <div class="col-12 col-md-6 col-lg-3">
        <div class="card-hover glass rounded-4 p-3 h-100">
          <a class="text-decoration-none text-reset" href="/blog/index.php?path=post/<?= e($p['slug']) ?>">
            <img src="<?= e($p['image'] ?? '/blog/public/images/placeholder.jpg') ?>" class="w-100" style="height: 150px; object-fit: cover; border-radius: .9rem;" alt="Post" />
            <div class="mt-3 small text-white-50"><?= e($p['category_name']) ?></div>
            <div class="fw-bold mt-2" style="font-size: .98rem; line-height:1.25;"><?= e($p['title']) ?></div>
          </a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="mt-5">
  <h2 class="h4 fw-bold">Categories</h2>
  <div class="row g-3 mt-2">
    <?php foreach($categories as $c): ?>
      <div class="col-6 col-md-4 col-lg-3">
        <a class="text-decoration-none" href="/blog/index.php?path=blog&category=<?= urlencode($c['name']) ?>">
          <div class="glass rounded-4 p-3 card-hover h-100" style="overflow:hidden;">
            <?php if (!empty($c['image'])): ?>
              <img src="<?= e($c['image']) ?>" alt="<?= e($c['name']) ?>" style="width:100%;height:92px;object-fit:cover;border-radius:.6rem;" />
              <div class="text-white-50 small mt-2">/ <?= e($c['name']) ?></div>
            <?php elseif (!empty($c['video'])): ?>
              <div class="w-100" style="height:92px;border-radius:.6rem;background:#0b0f16;display:flex;align-items:center;justify-content:center;">
                <span class="neon-text fw-bold">▶</span>
              </div>
              <div class="text-white-50 small mt-2">/ <?= e($c['name']) ?></div>
            <?php else: ?>
              <div class="fw-bold neon-text">⌁</div>
              <div class="text-white-50 small mt-2">/ <?= e($c['name']) ?></div>
            <?php endif; ?>
          </div>
        </a>
      </div>
    <?php endforeach; ?>
  </div>

</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>

