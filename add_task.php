<?php
require "config.php";

$data = json_decode(file_get_contents("php://input"), true);

$user_id = $data["user_id"] ?? 0;
$title = $data["title"] ?? "";

if (!$user_id || !$title) {
  echo json_encode(["error" => "Missing data"]);
  exit;
}

$stmt = $conn->prepare(
  "INSERT INTO tasks (user_id, title, status) VALUES (?, ?, 'pending')"
);
$stmt->bind_param("is", $user_id, $title);
$stmt->execute();

echo json_encode(["success" => true]);
