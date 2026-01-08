<?php
require "config.php";

$data = json_decode(file_get_contents("php://input"), true);

$id = $data["id"] ?? 0;
$status = $data["status"] ?? "";

if (!$id || !$status) {
  echo json_encode(["error" => "Missing data"]);
  exit;
}

$stmt = $conn->prepare(
  "UPDATE tasks SET status = ? WHERE id = ?"
);
$stmt->bind_param("si", $status, $id);
$stmt->execute();

echo json_encode(["success" => true]);
