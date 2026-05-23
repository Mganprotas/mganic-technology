<?php
declare(strict_types=1);

require __DIR__ . '/../../bootstrap.php';
AuthMiddleware::requireAdmin();
require_once __DIR__ . '/../../db/Database.php';
$pdo = Database::instance();

$mode = $_GET['mode'] ?? '';
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $token = (string)($_POST['csrf_token'] ?? '');
  if (!verify_csrf($token)) { http_response_code(400); echo 'Bad CSRF'; exit; }
  $name = trim((string)($_POST['name'] ?? ''));
  if ($name === '') { http_response_code(400); echo 'Name required'; exit; }

  // Preserve existing media on edit unless a new file is uploaded
  $existingImage = null;
  $existingVideo = null;
  if ($mode === 'edit' && $id > 0) {
    $stmt = $pdo->prepare('SELECT image, video FROM categories WHERE id=? LIMIT 1');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    $existingImage = $row['image'] ?? null;
    $existingVideo = $row['video'] ?? null;
  }

  $uploadedImagePath = $existingImage;
  $uploadedVideoPath = $existingVideo;

  // Image upload
  if (!empty($_FILES['image_file']['tmp_name'] ?? '')) {
    $tmp = (string)$_FILES['image_file']['tmp_name'];
    $nameFile = (string)($_FILES['image_file']['name'] ?? '');
    $ext = strtolower(pathinfo($nameFile, PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','webp','gif'];
    if (in_array($ext, $allowed, true)) {
      $destDir = __DIR__ . '/../../../public/uploads/categories/images';
      if (!is_dir($destDir)) {
        mkdir($destDir, 0775, true);
      }
      $safe = 'cat_' . current_user_id() . '_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
      $dest = $destDir . '/' . $safe;
      if (move_uploaded_file($tmp, $dest)) {
        $uploadedImagePath = '/blog/public/uploads/categories/images/' . $safe;
      }
    }
  }

  // Video upload
  if (!empty($_FILES['video_file']['tmp_name'] ?? '')) {
    $tmp = (string)$_FILES['video_file']['tmp_name'];
    $nameFile = (string)($_FILES['video_file']['name'] ?? '');
    $ext = strtolower(pathinfo($nameFile, PATHINFO_EXTENSION));
    $allowed = ['mp4','webm','ogg'];
    if (in_array($ext, $allowed, true)) {
      $destDir = __DIR__ . '/../../../public/uploads/categories/videos';
      if (!is_dir($destDir)) {
        mkdir($destDir, 0775, true);
      }
      $safe = 'cat_' . current_user_id() . '_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
      $dest = $destDir . '/' . $safe;
      if (move_uploaded_file($tmp, $dest)) {
        $uploadedVideoPath = '/blog/public/uploads/categories/videos/' . $safe;
      }
    }
  }

  if ($mode === 'edit' && $id > 0) {
    $stmt = $pdo->prepare('UPDATE categories SET name=?, image=?, video=? WHERE id=?');
    $stmt->execute([$name, $uploadedImagePath ?: null, $uploadedVideoPath ?: null, $id]);
  } else {
    $stmt = $pdo->prepare('INSERT INTO categories (name, image, video) VALUES (?,?,?)');
    $stmt->execute([$name, $uploadedImagePath ?: null, $uploadedVideoPath ?: null]);
  }
  redirect('/blog/app/actions/admin/categories.php');
}


if ($mode === 'delete' && $id > 0) {
  $stmt = $pdo->prepare('DELETE FROM categories WHERE id=?');
  $stmt->execute([$id]);
  redirect('/blog/app/actions/admin/categories.php');
}

$cats = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();
$editing = null;
if ($mode === 'edit' && $id > 0) {
  $stmt = $pdo->prepare('SELECT * FROM categories WHERE id=? LIMIT 1');
  $stmt->execute([$id]);
  $editing = $stmt->fetch();
}

$page_title = 'Admin Categories — Mganic Technology';
require __DIR__ . '/../../views/layouts/header.php';
?>
<div class="mt-4">
  <h1 class="h3 fw-black">Admin: Manage Categories</h1>
  <div class="text-white-50">Create, edit, delete categories.</div>

  <div class="glass rounded-4 p-4 mt-3">
    <h2 class="h5 fw-bold"><?= $editing ? 'Edit Category' : 'Create Category' ?></h2>
    <form method="POST" enctype="multipart/form-data" action="/blog/app/actions/admin/categories.php?mode=<?= e($mode) ?>&id=<?= (int)$id ?>">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
      <input type="hidden" name="id" value="<?= (int)($editing['id'] ?? 0) ?>" />

      <div class="mb-3">
        <label class="form-label text-white-50">Name</label>
        <input class="form-control glass" name="name" required value="<?= e($editing['name'] ?? '') ?>" />
      </div>

      <div class="mb-3">
        <label class="form-label text-white-50">Category Image (upload)</label>
        <input class="form-control glass" type="file" name="image_file" accept="image/*" />
        <?php if (!empty($editing['image'])): ?>
          <div class="small text-white-50 mt-2">Current:</div>
          <img src="<?= e($editing['image']) ?>" alt="Category image" style="width:120px;height:80px;object-fit:cover;border-radius:.6rem;margin-top:.25rem;" />
        <?php endif; ?>
      </div>

      <div class="mb-3">
        <label class="form-label text-white-50">Category Video (upload)</label>
        <input class="form-control glass" type="file" name="video_file" accept="video/*" />
        <?php if (!empty($editing['video'])): ?>
          <div class="small text-white-50 mt-2">Current:</div>
          <video src="<?= e($editing['video']) ?>" controls style="width:220px;max-width:100%;border-radius:.6rem;margin-top:.25rem;background:#000;"></video>
        <?php endif; ?>
      </div>

      <button class="btn btn-neon" type="submit">Save</button>
      <?php if ($editing): ?>
        <a class="btn glass ms-2" href="/blog/app/actions/admin/categories.php">Cancel</a>
      <?php endif; ?>
    </form>
  </div>


  <div class="mt-4">
    <h2 class="h5 fw-bold">All Categories</h2>
    <div class="row g-3 mt-2">
      <?php foreach($cats as $c): ?>
        <div class="col-12 col-md-6 col-lg-4">
          <div class="glass rounded-4 p-3">
            <div class="fw-bold neon-text"><?= e($c['name']) ?></div>
            <div class="d-flex gap-2 mt-3">
              <a class="btn btn-sm glass" href="/blog/app/actions/admin/categories.php?mode=edit&id=<?= (int)$c['id'] ?>">Edit</a>
              <a class="btn btn-sm btn-outline-light" href="/blog/app/actions/admin/categories.php?mode=delete&id=<?= (int)$c['id'] ?>" onclick="return confirm('Delete this category?')">Delete</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../../views/layouts/footer.php';?>

