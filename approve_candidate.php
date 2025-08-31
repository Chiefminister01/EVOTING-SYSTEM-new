<?php
require_once "config.php";
$data = json_input();

if (!isset($data['id'])) {
  echo json_encode(["success" => false, "message" => "Invalid input"]);
  exit;
}

$id = intval($data['id']);
$stmt = $conn->prepare("UPDATE candidates SET approved=1 WHERE id=?");
$stmt->bind_param('i', $id);

if ($stmt->execute()) {
  echo json_encode(["success" => true, "message" => "Approved"]);
} else {
  echo json_encode(["success" => false, "message" => "Approval failed"]);
}
