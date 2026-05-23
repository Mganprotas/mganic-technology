<?php
declare(strict_types=1);

require __DIR__ . '/../../bootstrap.php';

AuthMiddleware::requireAdmin();
require_once __DIR__ . '/../../db/Database.php';

$pdo = Database::instance();

// Handle create/edit/delete
$mode = $_GET['mode'] ?? '';
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $csrf = (string)($_POST['csrf_token'] ?? '');
  if (!verify_csrf($csrf)) {
    http_response_code(400);
    echo 'Invalid CSRF';
    exit;
  }

  $title = trim((string)($_POST['title'] ?? ''));
  $slug = trim((string)($_POST['slug'] ?? ''));
  $content = trim((string)($_POST['content'] ?? ''));
  $mediaType = trim((string)($_POST['media_type'] ?? 'image'));
  if ($mediaType !== 'video') {
    $mediaType = 'image';
  }

  $image = trim((string)($_POST['image'] ?? ''));
  $video = trim((string)($_POST['video'] ?? ''));

  // Backward compatibility: admin may submit only image without media_type
  if ($mediaType === 'video' && $video === '' && empty($_FILES['video_file']['tmp_name'] ?? '')) {
    // leave finalVideo as null; DB row will be created with media_type=video
  }

  // Optional file upload: if provided, admin can upload a post image

  $uploadedImagePath = '';
  if (!empty($_FILES['image_file']['tmp_name'] ?? '') && $mediaType === 'image') {

    if (!function_exists('move_uploaded_file')) {
      // no-op
    }
    $tmp = (string)$_FILES['image_file']['tmp_name'];
    $name = (string)($_FILES['image_file']['name'] ?? '');
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','webp','gif'];
    if (in_array($ext, $allowed, true)) {
      $destDir = __DIR__ . '/../../../public/uploads/posts';
      if (!is_dir($destDir)) {
        mkdir($destDir, 0775, true);
      }
      $safe = 'post_' . current_user_id() . '_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
      $dest = $destDir . '/' . $safe;
      if (move_uploaded_file($tmp, $dest)) {
        $uploadedImagePath = '/blog/public/uploads/posts/' . $safe;
      }
    }
  }

  // Optional file upload: if provided, admin can upload a post video
  $uploadedVideoPath = '';
  if (!empty($_FILES['video_file']['tmp_name'] ?? '') && $mediaType === 'video') {
    $tmp = (string)$_FILES['video_file']['tmp_name'];
    $name = (string)($_FILES['video_file']['name'] ?? '');
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    $allowed = ['mp4','webm','ogg','mov','m4v'];
    if (in_array($ext, $allowed, true)) {
      $destDir = __DIR__ . '/../../../public/uploads/posts';
      if (!is_dir($destDir)) {
        mkdir($destDir, 0775, true);
      }
      $safe = 'post_' . current_user_id() . '_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
      $dest = $destDir . '/' . $safe;
      if (move_uploaded_file($tmp, $dest)) {
        $uploadedVideoPath = '/blog/public/uploads/posts/' . $safe;
      }
    }
  }

  $category_id = (int)($_POST['category_id'] ?? 0);
  $postId = (int)($_POST['post_id'] ?? 0);

  if ($title === '' || $slug === '' || $content === '' || $category_id <= 0) {

    http_response_code(400);
    echo 'Missing fields';
    exit;
  }

  $finalImage = $mediaType === 'image' ? ($uploadedImagePath ?: ($image !== '' ? $image : null)) : null;
  $finalVideo = $mediaType === 'video' ? ($uploadedVideoPath ?: ($video !== '' ? $video : null)) : null;

  if ($mode === 'edit' && $postId > 0) {
    $stmt = $pdo->prepare('UPDATE blog_posts SET title=?, slug=?, content=?, media_type=?, image=?, video=?, category_id=?, updated_at=CURRENT_TIMESTAMP WHERE id=?');
    $stmt->execute([$title, $slug, $content, $mediaType, $finalImage, $finalVideo, $category_id, $postId]);
  } else {
    $stmt = $pdo->prepare('INSERT INTO blog_posts (title,slug,content,media_type,image,video,category_id,author_id,created_at,updated_at) VALUES (?,?,?,?,?,?,?,?,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP)');
    $stmt->execute([$title, $slug, $content, $mediaType, $finalImage, $finalVideo, $category_id, current_user_id()]);
  }


  redirect('/blog/app/actions/admin/posts.php');
}

if ($mode === 'delete' && $id > 0) {
  $stmt = $pdo->prepare('DELETE FROM blog_posts WHERE id=?');
  $stmt->execute([$id]);
  redirect('/blog/app/actions/admin/posts.php');
}

$categories = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();

$editing = null;
if ($mode === 'edit' && $id > 0) {
  $stmt = $pdo->prepare('SELECT * FROM blog_posts WHERE id=? LIMIT 1');
  $stmt->execute([$id]);
  $editing = $stmt->fetch();
}

$posts = $pdo->query('SELECT bp.*, c.name AS category_name FROM blog_posts bp LEFT JOIN categories c ON c.id=bp.category_id ORDER BY bp.created_at DESC LIMIT 200')->fetchAll();

$page_title = 'Admin Posts — Mganic Technology';
require __DIR__ . '/../../views/layouts/header.php';
?>
<div class="mt-4">
  <h1 class="h3 fw-black">Admin: Manage Posts</h1>
  <div class="text-white-50">Create, edit, delete blog posts.</div>

  <div class="glass rounded-4 p-4 mt-3">
    <h2 class="h5 fw-bold"><?= $editing ? 'Edit Post' : 'Create New Post' ?></h2>
    <form method="POST" enctype="multipart/form-data" action="/blog/app/actions/admin/posts.php?mode=<?= e($mode) ?>&id=<?= (int)$id ?>">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
      <input type="hidden" name="post_id" value="<?= (int)($editing['id'] ?? 0) ?>" />

      <div class="row g-3">

        <div class="col-12 col-md-6">
          <label class="form-label text-white-50">Title</label>
          <input class="form-control glass" name="title" required value="<?= e($editing['title'] ?? '') ?>" />
        </div>
        <div class="col-12 col-md-6">
          <label class="form-label text-white-50">Slug</label>
          <input class="form-control glass" name="slug" required value="<?= e($editing['slug'] ?? '') ?>" />
          <div class="small text-white-50 mt-1">Use letters, numbers and hyphens</div>
        </div>
        <div class="col-12">
          <label class="form-label text-white-50">Content</label>
          <textarea class="form-control glass" name="content" rows="5" required><?= e($editing['content'] ?? '') ?></textarea>
        </div>
        <div class="col-12 col-md-6">
          <label class="form-label text-white-50">Category</label>
          <select class="form-select glass" name="category_id" required>
            <option value="">Select</option>
            <?php foreach($categories as $c): ?>
              <option value="<?= (int)$c['id'] ?>" <?= (($editing['category_id'] ?? 0) == (int)$c['id']) ? 'selected' : '' ?>><?= e($c['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-12 col-md-4">
          <label class="form-label text-white-50">Media Type</label>
          <select class="form-select glass" name="media_type" required>
            <option value="image" <?= (($editing['media_type'] ?? 'image') === 'image') ? 'selected' : '' ?>>Image</option>
            <option value="video" <?= (($editing['media_type'] ?? 'image') === 'video') ? 'selected' : '' ?>>Video</option>
          </select>
        </div>

        <div class="col-12 col-md-4">
          <label class="form-label text-white-50">Image URL (fallback)</label>
          <input class="form-control glass" name="image" value="<?= e($editing['image'] ?? '/blog/public/images/placeholder.jpg') ?>" />
          <div class="small text-white-50 mt-1">Used for image posts.</div>
        </div>

        <div class="col-12 col-md-4">
          <label class="form-label text-white-50">Video URL (fallback)</label>
          <input class="form-control glass" name="video" value="<?= e($editing['video'] ?? '') ?>" placeholder="/blog/public/uploads/posts/your-video.mp4" />
          <div class="small text-white-50 mt-1">Used for video posts.</div>
        </div>

        <div class="col-12 col-md-6">
          <label class="form-label text-white-50">Or upload Image file</label>
          <input class="form-control glass" type="file" name="image_file" accept="image/*" />
          <div class="small text-white-50 mt-1">If uploaded (and Media Type is Image), it will override the Image URL.</div>
        </div>

        <div class="col-12 col-md-6">
          <label class="form-label text-white-50">Or upload Video file</label>
          <input class="form-control glass" type="file" name="video_file" accept="video/*" />
          <div class="small text-white-50 mt-1">If uploaded (and Media Type is Video), it will override the Video URL.</div>
        </div>

        <div class="col-12">
          <button class="btn btn-neon" type="submit">Save</button>
          <?php if ($editing): ?>
            <a class="btn glass ms-2" href="/blog/app/actions/admin/posts.php">Cancel</a>
          <?php endif; ?>
        </div>
      </div>
    </form>
  </div>

  <div class="mt-4">
    <h2 class="h5 fw-bold">All Posts</h2>
    <div class="table-responsive mt-2">
      <table class="table table-dark align-middle">
        <thead>
          <tr>
            <th>Title</th>
            <th>Category</th>
            <th>Likes</th>
            <th>Views</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($posts as $p): ?>
            <tr>
              <td><?= e($p['title']) ?></td>
              <td class="text-white-50"><?= e($p['category_name']) ?></td>
              <td><?= (int)$p['likes'] ?></td>
              <td><?= (int)$p['views'] ?></td>
              <td>
                <div class="d-flex gap-2">
                  <a class="btn btn-sm glass" href="/blog/app/actions/admin/posts.php?mode=edit&id=<?= (int)$p['id'] ?>">Edit</a>
                  <a class="btn btn-sm btn-outline-light" href="/blog/app/actions/admin/posts.php?mode=delete&id=<?= (int)$p['id'] ?>" onclick="return confirm('Delete this post?')">Delete</a>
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