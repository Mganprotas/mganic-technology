<?php

declare(strict_types=1);

require_once __DIR__ . '/../../bootstrap.php';

AuthMiddleware::requireAdmin();

require_once __DIR__ . '/../../db/Database.php';
require_once __DIR__ . '/../../helpers.php';

$pdo = Database::instance();

$mode = (string)($_GET['mode'] ?? 'list');
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = (string)($_POST['csrf_token'] ?? '');
    if (!verify_csrf($csrf)) {
        http_response_code(400);
        echo 'Invalid CSRF';
        exit;
    }

    if ($mode === 'delete' && $id > 0) {
        $stmt = $pdo->prepare('DELETE FROM contact_messages WHERE id=?');
        $stmt->execute([$id]);
        redirect('/blog/index.php?path=admin-messages');
    }

    if ($mode === 'mark-read' && $id > 0) {
        $stmt = $pdo->prepare('UPDATE contact_messages SET status=? WHERE id=?');
        $stmt->execute(['read', $id]);
        redirect('/blog/index.php?path=admin-messages');
    }
}

// List
$messages = $pdo->query('SELECT * FROM contact_messages ORDER BY status ASC, created_at DESC LIMIT 500')->fetchAll();

$page_title = 'Admin Messages — Mganic Technology';
require __DIR__ . '/../../views/layouts/header.php';

?>

<div class="mt-4">
  <h1 class="h3 fw-black">Admin: Customer Messages</h1>
  <div class="text-white-50">Messages left from the Contact page.</div>

  <div class="glass rounded-4 p-4 mt-3">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
      <div>
        <div class="fw-bold">Inbox</div>
        <div class="small text-white-50">Total: <?= count($messages) ?></div>
      </div>
    </div>

    <div class="table-responsive mt-3">
      <table class="table table-dark align-middle">
        <thead>
          <tr>
            <th>Status</th>
            <th>From</th>
            <th>Message</th>
            <th>Phone</th>

            <th>Time</th>
            <th style="width: 240px;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($messages) === 0): ?>
            <tr><td colspan="6" class="text-white-50">No messages yet.</td></tr>

          <?php endif; ?>

          <?php foreach ($messages as $m): ?>
            <tr>
              <td>
                <?php if (($m['status'] ?? '') === 'read'): ?>
                  <span class="badge text-bg-success">Read</span>
                <?php else: ?>
                  <span class="badge text-bg-warning">Unread</span>
                <?php endif; ?>
              </td>
              <td>
                <div class="fw-bold"><?= e((string)($m['name'] ?? '')) ?></div>
                <div class="small text-white-50"><?= e((string)($m['email'] ?? '')) ?></div>
              </td>
              <td style="min-width: 420px;">
                <div class="small" style="white-space: normal; word-break: break-word;">
                  <?= nl2br(e((string)($m['message'] ?? ''))) ?>
                </div>
              </td>
              <td class="small text-white-50"> 
                <?= e((string)($m['phone'] ?? '')) ?>
              </td>
              <td class="small text-white-50">
                <?= e((string)($m['created_at'] ?? '')) ?>
              </td>
              <td>
                <div class="d-flex flex-wrap gap-2">
                  <?php if (($m['status'] ?? '') !== 'read'): ?>
                    <form method="POST" action="/blog/app/actions/admin/messages.php?mode=mark-read&id=<?= (int)$m['id'] ?>" onsubmit="return confirm('Mark this message as read?');">
                      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
                      <button class="btn btn-sm btn-outline-neon" type="submit">Mark read</button>
                    </form>
                  <?php endif; ?>

                  <form method="POST" action="/blog/app/actions/admin/messages.php?mode=delete&id=<?= (int)$m['id'] ?>" onsubmit="return confirm('Delete this message?');">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
                    <button class="btn btn-sm btn-outline-light" type="submit">Delete</button>
                  </form>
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

