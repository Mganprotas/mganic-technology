<?php
require_once __DIR__ . '/../../controllers/AuthController.php';

$page_title = 'Register — Mganic Technology';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  (new AuthController())->register();
}

require __DIR__ . '/../layouts/header.php';
?>
<div class="row justify-content-center mt-4">
  <div class="col-12 col-md-7 col-lg-5">
    <div class="glass rounded-4 p-4">
      <h1 class="h4 fw-black">Registration disabled</h1>
      <div class="text-white-50 mb-3">Only the admin account can log in.</div>

      <div class="text-white-50 mb-3">Use the admin reset-password page if needed.</div>

      <div class="d-flex gap-2">
        <a class="btn btn-neon" href="/blog/index.php?path=auth/login">Go to Login</a>
        <a class="btn glass" href="/blog/index.php?path=auth/reset">Reset password</a>
      </div>

      <form method="POST" action="/blog/index.php?path=auth/register" style="display:none">

        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />

        <div class="mb-3">
          <label class="form-label text-white-50">Username</label>
          <input class="form-control glass" name="username" required />
        </div>
        <div class="mb-3">
          <label class="form-label text-white-50">Email</label>
          <input class="form-control glass" type="email" name="email" required />
        </div>
        <div class="mb-3">
          <label class="form-label text-white-50">Password</label>
          <input class="form-control glass" type="password" name="password" minlength="6" required />
        </div>
        <div class="mb-3">
          <label class="form-label text-white-50">Profile picture (URL)</label>
          <input class="form-control glass" name="profile_picture" placeholder="/blog/public/images/default-avatar.png" />
        </div>

        <button class="btn btn-neon w-100" type="submit">Register</button>

        <div class="text-white-50 mt-3 small">
          Already have an account? <a class="neon-text" href="/blog/index.php?path=auth/login">Login</a>
        </div>
      </form>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>

