<?php
// config.php
header('Content-Type: application/json; charset=utf-8');

$host = "localhost";
$user = "root";     // XAMPP default
$pass = "";         // XAMPP default
$db   = "voting_system";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  http_response_code(500);
  echo json_encode(["success" => false, "message" => "DB connection failed"]);
  exit;
}
$conn->set_charset('utf8mb4');

function json_input(): array {
  $raw = file_get_contents('php://input');
  if (!$raw) return [];
  $data = json_decode($raw, true);
  return is_array($data) ? $data : [];
}

function get_setting(mysqli $conn, string $key, $default = '0') {
  $stmt = $conn->prepare("SELECT value FROM settings WHERE `key`=?");
  $stmt->bind_param('s', $key);
  $stmt->execute();
  $res = $stmt->get_result();
  if ($row = $res->fetch_assoc()) return $row['value'];
  return $default;
}

function set_setting(mysqli $conn, string $key, string $value) {
  $stmt = $conn->prepare("INSERT INTO settings (`key`,`value`) VALUES (?,?) ON DUPLICATE KEY UPDATE `value`=VALUES(`value`)");
  $stmt->bind_param('ss', $key, $value);
  return $stmt->execute();
}
