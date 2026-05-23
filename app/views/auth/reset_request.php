<?php

declare(strict_types=1);

require_once __DIR__ . '/../../controllers/AuthController.php';

$page_title = 'Reset Password — Mganic Technology';
$err = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  (new AuthController())->reset_request();
}

require __DIR__ . '/../layouts/header.php';
?>

<div class="row justify-content-center mt-4">
  <div class="col-12 col-md-7 col-lg-5">
    <div class="glass rounded-4 p-4">
      <h1 class="h4 fw-black">Reset password</h1>
      <div class="text-white-50 mb-3">Enter the admin email to receive a reset link.</div>

      <form method="POST" action="/blog/index.php?path=auth/reset">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />

        <div class="mb-3">
          <label class="form-label text-white-50">Email</label>
          <input class="form-control glass" type="email" name="email" required />
        </div>

        <button class="btn btn-neon w-100" type="submit">Send reset link</button>

        <div class="text-white-50 mt-3 small">
          Remembered your password? <a class="neon-text" href="/blog/index.php?path=auth/login">Back to login</a>
        </div>
      </form>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>

