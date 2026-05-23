<?php

declare(strict_types=1);

require_once __DIR__ . '/../../bootstrap.php';
AuthMiddleware::requireAdmin();

require_once __DIR__ . '/../../db/Database.php';
require_once __DIR__ . '/../../helpers.php';

$pdo = Database::instance();

// Count unread messages
$countStmt = $pdo->query("SELECT COUNT(*) AS c FROM contact_messages WHERE status <> 'read' OR status IS NULL");
$row = $countStmt->fetch();
$unread = (int)($row['c'] ?? 0);

header('Content-Type: application/json; charset=utf-8');
echo json_encode(['ok' => true, 'unread' => $unread]);
exit;

