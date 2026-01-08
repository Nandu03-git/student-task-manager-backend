<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "student_tasks");

if ($conn->connect_error) {
  echo json_encode(["error" => "Database connection failed"]);
  exit;
}
