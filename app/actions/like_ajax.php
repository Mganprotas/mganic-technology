<?php
require __DIR__ . '/../../app/bootstrap.php';
require_once __DIR__ . '/../controllers/LikeController.php';

header('Content-Type: application/json; charset=utf-8');

$postId = post_int('post_id', 0);
$slug = post_str('slug', '');

if ($postId <= 0 || $slug === '') {
  json_error(400, 'Bad request');
}

require_csrf_from_post();
require_ajax_login();

$result = (new LikeController())->toggleAjax($postId);

echo json_encode([
  'ok' => true,
  'post_id' => $postId,

  'slug' => $slug,
  'liked' => $result['liked'],
  'likes' => $result['likes'],
]);




