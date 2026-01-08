<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require "config.php";


$data = json_decode(file_get_contents("php://input"), true);

$email = $data["email"] ?? "";
$password = $data["password"] ?? "";

if (!$email || !$password) {
  echo json_encode(["error" => "Email and password required"]);
  exit;
}

$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
  echo json_encode(["error" => "Invalid credentials"]);
  exit;
}

if (!password_verify($password, $user["password"])) {
  echo json_encode(["error" => "Invalid credentials"]);
  exit;
}

echo json_encode([
  "success" => true,
  "user_id" => $user["id"],
  "email" => $user["email"]
]);
