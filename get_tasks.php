<?php
require "config.php";

$user_id = $_GET["user_id"] ?? 0;

$stmt = $conn->prepare(
  "SELECT id, title, status FROM tasks WHERE user_id = ?"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$tasks = [];

while ($row = $result->fetch_assoc()) {
  $tasks[] = $row;
}

echo json_encode($tasks);
