<?php
require "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$stmt = $pdo->prepare(
  "INSERT INTO users (name,email,password) VALUES (?,?,?)"
);

$stmt->execute([
  $data["name"],
  $data["email"],
  password_hash($data["password"], PASSWORD_BCRYPT)
]);

echo json_encode(["status"=>"success"]);
