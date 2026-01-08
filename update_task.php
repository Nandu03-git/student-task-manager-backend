<?php
require "config.php";

$data = json_decode(file_get_contents("php://input"), true);

$id = $data["id"] ?? 0;
$title = $data["title"] ?? "";

if (!$id || !$title) {
  echo json_encode(["error" => "Missing data"]);
  exit;
}

$stmt = $conn->prepare(
  "UPDATE tasks SET title = ? WHERE id = ?"
);
$stmt->bind_param("si", $title, $id);
$stmt->execute();

echo json_encode(["success" => true]);
