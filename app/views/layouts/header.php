<?php declare(strict_types=1); ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="Mganic Technology — Making technology simple, fun, and useful for everyone." />
  <title><?= e($page_title ?? 'Mganic Technology') ?></title>
  <link rel="icon" href="/blog/public/images/favicon.png" />

  <!-- Bootstrap (CDN) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

  <link rel="stylesheet" href="/blog/public/assets/style.css" />
</head>
<body>
  <div id="pageLoader"><div class="spinner"></div></div>

  <nav class="navbar navbar-expand-lg navbar-dark bg-transparent py-3">
    <div class="container">
      <a class="navbar-brand fw-black" href="/blog/index.php?path=home" aria-label="Mganic Technology">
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
            <li class="nav-item"><a class="nav-link" href="/blog/index.php?path=home">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="/blog/index.php?path=about">About</a></li>
            <li class="nav-item"><a class="nav-link" href="/blog/index.php?path=blog">Blog</a></li>
            <li class="nav-item"><a class="nav-link" href="/blog/index.php?path=ai-tools">AI Tools</a></li>
            <li class="nav-item"><a class="nav-link" href="/blog/index.php?path=funny-tech-facts">Funny Tech Facts</a></li>
            <li class="nav-item"><a class="nav-link" href="/blog/index.php?path=cybersecurity">Cybersecurity</a></li>
            <li class="nav-item"><a class="nav-link" href="/blog/index.php?path=contact">Contact</a></li>
          </ul>

          <div class="d-flex align-items-center gap-2 ms-lg-auto mt-3 mt-lg-0 flex-wrap">
            <form class="d-flex w-100" method="GET" action="/blog/index.php">
              <input type="hidden" name="path" value="blog" />
              <input class="form-control form-control-sm glass" name="q" placeholder="Search posts" aria-label="Search" />
            </form>

            <?php if (is_logged_in()): ?>
            <a class="btn btn-sm glass" href="/blog/index.php?path=dashboard">Dashboard</a>
            <a class="btn btn-sm btn-outline-light" href="/blog/index.php?path=auth/logout">Logout</a>
          <?php else: ?>
            <a class="btn btn-sm glass" href="/blog/index.php?path=auth/login">Login</a>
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


