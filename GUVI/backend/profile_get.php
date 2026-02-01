<?php
require "db.php";
$userId = include "auth_check.php";

$stmt = $pdo->prepare("SELECT age,dob,contact FROM users WHERE id=?");
$stmt->execute([$userId]);

echo json_encode($stmt->fetch());
