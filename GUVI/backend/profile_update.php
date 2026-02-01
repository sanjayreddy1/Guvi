<?php
require "db.php";
$userId = include "auth_check.php";

$data = json_decode(file_get_contents("php://input"), true);

$stmt = $pdo->prepare(
  "UPDATE users SET age=?, dob=?, contact=? WHERE id=?"
);
$stmt->execute([
  $data["age"],
  $data["dob"],
  $data["contact"],
  $userId
]);

echo json_encode(["status"=>"updated"]);
