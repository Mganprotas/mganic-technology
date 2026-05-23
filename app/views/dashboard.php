<?php
require_once __DIR__ . '/../../app/middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../app/db/Database.php';
require_once __DIR__ . '/../../app/helpers.php';

AuthMiddleware::requireLogin();

$pdo = Database::instance();
$userId = current_user_id();

$stmt = $pdo->prepare('SELECT * FROM users WHERE id=?');
$stmt->execute([$userId]);
$user = $stmt->fetch();

$isAdmin = ((int)($user['is_admin'] ?? 0) === 1);
$username = $user['username'] ?? 'User';
$email = $user['email'] ?? '';
$avatar = $user['profile_picture'] ?? '/blog/public/images/default-avatar.png';

$page_title = 'Dashboard — Mganic Technology';
require __DIR__ . '/layouts/header.php';
?>

<section class="container mt-4">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-9 col-xl-8">
      <div class="glass dashboard-card rounded-4 p-4 p-md-5">
        <div class="dashboard-hero d-flex align-items-center gap-3">
          <img class="dashboard-avatar" src="<?= e($avatar) ?>" alt="avatar" />
          <div>
            <div class="fw-black h4 mb-0">Welcome, <?= e($username) ?></div>
            <div class="text-white-50">Your account dashboard</div>
          </div>
        </div>

        <div class="dashboard-body mt-4">
          <div class="row g-3">
            <div class="col-12 col-md-6">
              <div class="glass rounded-4 p-3 h-100 dashboard-tile">
                <div class="fw-bold">Account</div>
                <div class="text-white-50 small mt-2">Email: <?= e($email) ?></div>
              </div>
            </div>
            <div class="col-12 col-md-6">
              <div class="glass rounded-4 p-3 h-100 dashboard-tile">
                <div class="fw-bold">Status</div>
                <div class="text-white-50 small mt-2">Role: <?= $isAdmin ? 'Admin' : 'User' ?></div>
              </div>
            </div>
          </div>

          <?php if ($isAdmin): ?>
            <div class="mt-4">
              <div class="dashboard-admin-header d-flex align-items-center justify-content-between gap-2">
                <div class="fw-bold">Admin Panel</div>
                <div class="text-white-50 small">Manage posts, categories, and messages</div>
              </div>

              <div class="dashboard-admin-actions mt-3 d-flex flex-wrap gap-2">
                <a class="btn btn-neon dashboard-admin-btn" href="/blog/app/actions/admin/posts.php">Admin: Manage Posts</a>
                <a class="btn glass dashboard-admin-btn" href="/blog/app/actions/admin/categories.php">Admin: Manage Categories</a>
                <a class="btn glass dashboard-admin-btn" href="/blog/index.php?path=admin-comments">Admin: Manage Comments</a>
                <a class="btn glass dashboard-admin-btn" href="/blog/index.php?path=admin-likes">Admin: Manage Likes</a>
                <a id="adminMessagesBtn" class="btn glass position-relative dashboard-admin-btn" href="/blog/index.php?path=admin-messages">
                  Admin: Messages
                  <span id="adminMessagesBadge" class="position-absolute top-0 start-100 translate-middle badge text-bg-neon" style="display:none;">0</span>
                </a>
              </div>

              <script>
                (async () => {
                  try {
                    const res = await fetch('/blog/app/actions/admin/messages_notify.php', { credentials: 'same-origin' });
                    const data = await res.json();
                    const badge = document.getElementById('adminMessagesBadge');
                    if (!badge) return;
                    const unread = Number(data?.unread ?? 0);

                    if (unread > 0) {
                      badge.textContent = unread;
                      badge.style.display = 'inline-block';

                      // Popup notification for admin (lightweight, no extra deps)
                      const toast = document.createElement('div');
                      toast.className = 'dashboard-toast';
                      toast.innerHTML = `<div style="font-weight:700;">New Contact Message</div><div style="font-size:13px;opacity:.85;">You have ${unread} unread message${unread === 1 ? '' : 's'}.</div>`;
                      document.body.appendChild(toast);

                      setTimeout(() => {
                        toast.style.transition = 'opacity 250ms ease';
                        toast.style.opacity = '0';
                        setTimeout(() => toast.remove(), 250);
                      }, 4500);
                    }
                  } catch (e) {
                    // ignore notifications failures
                  }
                })();
              </script>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/layouts/footer.php'; ?>



