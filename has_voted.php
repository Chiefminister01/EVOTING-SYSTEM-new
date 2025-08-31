<?php
require_once "config.php";
$data = json_input();

if (!isset($data['voter'])) {
  echo json_encode(["success" => false, "message" => "Invalid input"]);
  exit;
}

$voter = trim($data['voter']);
$stmt = $conn->prepare("SELECT id FROM votes WHERE voter=?");
$stmt->bind_param('s', $voter);
$stmt->execute();
$has = $stmt->get_result()->num_rows > 0;

echo json_encode(["success" => true, "hasVoted" => $has]);
