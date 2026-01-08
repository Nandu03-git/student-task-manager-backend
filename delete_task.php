<?php
require "config.php";

$data = json_decode(file_get_contents("php://input"), true);
$id = $data["id"] ?? 0;

$stmt = $conn->prepare("DELETE FROM tasks WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

echo json_encode(["success" => true]);
