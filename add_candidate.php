<?php
require_once "config.php";
$data = json_input();

if (!isset($data['name']) || !isset($data['party'])) {
  echo json_encode(["success" => false, "message" => "Invalid input"]);
  exit;
}

$name  = trim($data['name']);
$party = trim($data['party']);
if ($name === '' || $party === '') {
  echo json_encode(["success" => false, "message" => "Name/Party required"]);
  exit;
}

$stmt = $conn->prepare("INSERT INTO candidates (name, party, approved, votes) VALUES (?,?,0,0)");
$stmt->bind_param('ss', $name, $party);

if ($stmt->execute()) {
  echo json_encode(["success" => true, "message" => "Candidate added"]);
} else {
  echo json_encode(["success" => false, "message" => "Add failed"]);
}
