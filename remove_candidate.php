<?php
require_once "config.php";
$data = json_input();

if (!isset($data['id'])) {
  echo json_encode(["success" => false, "message" => "Invalid input"]);
  exit;
}

$id = intval($data['id']);
$stmt = $conn->prepare("DELETE FROM candidates WHERE id=?");
$stmt->bind_param('i', $id);

if ($stmt->execute()) {
  echo json_encode(["success" => true, "message" => "Removed"]);
} else {
  echo json_encode(["success" => false, "message" => "Remove failed"]);
}
