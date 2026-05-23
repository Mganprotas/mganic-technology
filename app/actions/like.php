<?php
require __DIR__ . '/../../app/bootstrap.php';
require_once __DIR__ . '/../controllers/LikeController.php';

$postId = (int)($_POST['post_id'] ?? 0);
$slug = (string)($_POST['slug'] ?? '');

if ($postId <= 0 || $slug === '') {
  http_response_code(400);
  echo 'Bad request';
  exit;
}

(new LikeController())->toggle($postId, $slug);


