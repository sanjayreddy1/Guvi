<?php
require "db.php";
require "redis.php";

$data = json_decode(file_get_contents("php://input"), true);

$stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
$stmt->execute([$data["email"]]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($data["password"], $user["password"])) {
    $token = bin2hex(random_bytes(16));
    $redis->setex($token, 3600, $user["id"]);
    echo json_encode(["token"=>$token]);
} else {
    http_response_code(401);
}
