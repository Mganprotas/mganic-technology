<?php

declare(strict_types=1);

require_once __DIR__ . '/../../controllers/AuthController.php';

$page_title = 'Reset Password — Mganic Technology';
$err = null;

$token = (string)($_GET['token'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  (new AuthController())->reset_confirm();
}

require __DIR__ . '/../layouts/header.php';
?>

<div class="row justify-content-center mt-4">
  <div class="col-12 col-md-7 col-lg-5">
    <div class="glass rounded-4 p-4">
      <h1 class="h4 fw-black">Set a new password</h1>
      <div class="text-white-50 mb-3">Choose a strong password for your admin account.</div>

      <form method="POST" action="/blog/index.php?path=auth/reset&token=<?= e($token) ?>">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
        <input type="hidden" name="token" value="<?= e($token) ?>" />

        <div class="mb-3">
          <label class="form-label text-white-50">New password</label>
          <input class="form-control glass" type="password" name="password" minlength="6" required />
        </div>

        <div class="mb-3">
          <label class="form-label text-white-50">Confirm password</label>
          <input class="form-control glass" type="password" name="password_confirm" minlength="6" required />
        </div>

        <?php if ($err): ?>
          <div class="alert alert-danger"><?= e($err) ?></div>
        <?php endif; ?>

        <button class="btn btn-neon w-100" type="submit">Reset password</button>

        <div class="text-white-50 mt-3 small">
          <a class="neon-text" href="/blog/index.php?path=auth/login">Back to login</a>
        </div>
      </form>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>

