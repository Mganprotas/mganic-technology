<?php declare(strict_types=1); ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="Mganic Technology — Making technology simple, fun, and useful for everyone." />
  <title><?= e($page_title ?? 'Mganic Technology') ?></title>
  <link rel="icon" href="<?= htmlspecialchars(asset_url('images/favicon.png'), ENT_QUOTES, 'UTF-8') ?>" />

  <!-- Bootstrap (CDN) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

  <link rel="stylesheet" href="<?= htmlspecialchars(asset_url('assets/style.css'), ENT_QUOTES, 'UTF-8') ?>" />
</head>
<body>
  <div id="pageLoader"><div class="spinner"></div></div>

  <nav class="navbar navbar-expand-lg navbar-dark bg-transparent py-3">
    <div class="container">
      <a class="navbar-brand fw-black" href="<?= htmlspecialchars(route_url('index.php?path=home'), ENT_QUOTES, 'UTF-8') ?>" aria-label="Mganic Technology">
        <span class="brand-word">
          <span class="neon-text">Mganic</span>
          <span class="brand-word-suffix">Technology</span>
        </span>
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample" aria-controls="navbarsExample" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarsExample">
        <div class="w-100 d-flex align-items-lg-center">
          <ul class="navbar-nav gap-lg-2">
            <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars(route_url('index.php?path=home'), ENT_QUOTES, 'UTF-8') ?>">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars(route_url('index.php?path=about'), ENT_QUOTES, 'UTF-8') ?>">About</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars(route_url('index.php?path=blog'), ENT_QUOTES, 'UTF-8') ?>">Blog</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars(route_url('index.php?path=ai-tools'), ENT_QUOTES, 'UTF-8') ?>">AI Tools</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars(route_url('index.php?path=funny-tech-facts'), ENT_QUOTES, 'UTF-8') ?>">Funny Tech Facts</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars(route_url('index.php?path=cybersecurity'), ENT_QUOTES, 'UTF-8') ?>">Cybersecurity</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars(route_url('index.php?path=contact'), ENT_QUOTES, 'UTF-8') ?>">Contact</a></li>
          </ul>

          <div class="d-flex align-items-center gap-2 ms-lg-auto mt-3 mt-lg-0 flex-wrap">
            <form class="d-flex w-100" method="GET" action="<?= htmlspecialchars(route_url('index.php'), ENT_QUOTES, 'UTF-8') ?>">
              <input type="hidden" name="path" value="blog" />
              <input class="form-control form-control-sm glass" name="q" placeholder="Search posts" aria-label="Search" />
            </form>

            <?php if (is_logged_in()): ?>
            <a class="btn btn-sm glass" href="<?= htmlspecialchars(route_url('index.php?path=dashboard'), ENT_QUOTES, 'UTF-8') ?>">Dashboard</a>
            <a class="btn btn-sm btn-outline-light" href="<?= htmlspecialchars(route_url('index.php?path=auth/logout'), ENT_QUOTES, 'UTF-8') ?>">Logout</a>
          <?php else: ?>
            <a class="btn btn-sm glass" href="<?= htmlspecialchars(route_url('index.php?path=auth/login'), ENT_QUOTES, 'UTF-8') ?>">Login</a>
          <?php endif; ?>

            <button id="themeToggle" class="btn btn-sm btn-outline-neon glass" type="button" aria-label="Toggle theme" style="min-height:42px;">
              🎙/☀️
            </button>

          </div>
        </div>
      </div>
    </div>
  </nav>

  <main class="container pb-5">


