<?php
require_once __DIR__ . '/../../controllers/AuthController.php';

$page_title = 'Login — Mganic Technology';
$err = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  (new AuthController())->login();
}

require __DIR__ . '/../layouts/header.php';
?>
<div class="row justify-content-center mt-4">
  <div class="col-12 col-md-7 col-lg-5">
    <div class="glass rounded-4 p-4">
      <h1 class="h4 fw-black">Login</h1>
      <div class="text-white-50 mb-3">Welcome back.</div>

      <form method="POST" action="/blog/index.php?path=auth/login">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />

        <div class="mb-3">
          <label class="form-label text-white-50">Email</label>
          <input class="form-control glass" type="email" name="email" required />
        </div>
        <div class="mb-3">
          <label class="form-label text-white-50">Password</label>
          <input class="form-control glass" type="password" name="password" required />
        </div>
        <button class="btn btn-neon w-100" type="submit">Login</button>

        <div class="text-white-50 mt-3 small">
          <a class="neon-text" href="/blog/index.php?path=auth/reset">Forgot password?</a>
        </div>

      </form>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>

