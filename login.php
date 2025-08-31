<?php
require_once "config.php";

$data = json_input();
if (!isset($data['username'], $data['password'])) {
  echo json_encode(["success" => false, "message" => "Invalid input"]);
  exit;
}

$username = $data['username'];
$password = $data['password'];

$stmt = $conn->prepare("SELECT username, role FROM users WHERE username=? AND password=?");
$stmt->bind_param('ss', $username, $password);
$stmt->execute();
$res = $stmt->get_result();

if ($user = $res->fetch_assoc()) {
  echo json_encode(["success" => true, "username" => $user['username'], "role" => $user['role']]);
} else {
  echo json_encode(["success" => false, "message" => "Invalid credentials"]);
}
