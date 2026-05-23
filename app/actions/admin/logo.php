<?php

declare(strict_types=1);

require_once __DIR__ . '/../../bootstrap.php';
AuthMiddleware::requireAdmin();

require_once __DIR__ . '/../../db/Database.php';

$pdo = Database::instance();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $csrf = (string)($_POST['csrf_token'] ?? '');
  if (!verify_csrf($csrf)) {
    http_response_code(400);
    echo 'Invalid CSRF';
    exit;
  }

  if (!empty($_FILES['logo_file']['tmp_name'] ?? '')) {
    $tmp = (string)$_FILES['logo_file']['tmp_name'];
    $name = (string)($_FILES['logo_file']['name'] ?? '');
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    $allowed = ['png','jpg','jpeg','gif','webp','svg'];

    if (in_array($ext, $allowed, true)) {
      $destDir = __DIR__ . '/../../../public/uploads/logos';
      if (!is_dir($destDir)) {
        mkdir($destDir, 0775, true);
      }

      // Keep svg allowed but treat as image-only; do not execute.
      $safe = 'logo_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
      $dest = $destDir . '/' . $safe;

      if (move_uploaded_file($tmp, $dest)) {
        $path = '/blog/public/uploads/logos/' . $safe;
        $stmt = $pdo->prepare('UPDATE site_settings SET site_logo_path = ?');
        $stmt->execute([$path]);

        // If update touched nothing (no settings row yet), insert one.
        if ($stmt->rowCount() === 0) {
          $ins = $pdo->prepare('INSERT INTO site_settings (site_logo_path) VALUES (?)');
          $ins->execute([$path]);
        }

        redirect('/blog/index.php?path=dashboard');
      }
    }
  }

  http_response_code(400);
  echo 'Invalid upload';
  exit;
}

$page_title = 'Admin: Logo — Mganic Technology';
require __DIR__ . '/../../views/layouts/header.php';
?>
<div class="mt-4">
  <h1 class="h3 fw-black">Admin: Upload Logo</h1>
  <div class="text-white-50">Upload a logo image. Only administrators can do this.</div>

  <div class="glass rounded-4 p-4 mt-3">
    <form method="POST" enctype="multipart/form-data" action="/blog/app/actions/admin/logo.php">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
      <div class="mb-3">
        <label class="form-label text-white-50">Logo file</label>
        <input class="form-control glass" type="file" name="logo_file" accept="image/*,image/svg+xml" required />
      </div>
      <button class="btn btn-neon" type="submit">Upload</button>
    </form>
  </div>
</div>
require __DIR__ . '/../../views/layouts/footer.php';

