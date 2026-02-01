<?php
require "redis.php";

$headers = getallheaders();
$token = $headers["Authorization"] ?? "";

$userId = $redis->get($token);

if (!$userId) {
  http_response_code(401);
  exit;
}

echo $userId;
