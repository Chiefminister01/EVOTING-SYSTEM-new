<?php
require_once "config.php";
$data = json_input();

if (!isset($data['candidate_id'], $data['voter'])) {
  echo json_encode(["success" => false, "message" => "Invalid input"]);
  exit;
}

if (get_setting($conn, 'voting_enabled', '0') !== '1') {
  echo json_encode(["success" => false, "message" => "Voting is currently closed"]);
  exit;
}

$candidate_id = intval($data['candidate_id']);
$voter = trim($data['voter']);

# check candidate approved
$stmtA = $conn->prepare("SELECT approved FROM candidates WHERE id=?");
$stmtA->bind_param('i', $candidate_id);
$stmtA->execute();
$resA = $stmtA->get_result();
$rowA = $resA->fetch_assoc();
if (!$rowA || intval($rowA['approved']) !== 1) {
  echo json_encode(["success" => false, "message" => "Candidate not available"]);
  exit;
}

# has this voter already voted?
$stmt = $conn->prepare("SELECT id FROM votes WHERE voter=?");
$stmt->bind_param('s', $voter);
$stmt->execute();
$already = $stmt->get_result()->num_rows > 0;

if ($already) {
  echo json_encode(["success" => false, "message" => "You have already voted"]);
  exit;
}

$conn->begin_transaction();
try {
  $stmt1 = $conn->prepare("INSERT INTO votes (voter, candidate_id) VALUES (?,?)");
  $stmt1->bind_param('si', $voter, $candidate_id);
  $stmt1->execute();

  $stmt2 = $conn->prepare("UPDATE candidates SET votes = votes + 1 WHERE id=?");
  $stmt2->bind_param('i', $candidate_id);
  $stmt2->execute();

  $conn->commit();
  echo json_encode(["success" => true, "message" => "Vote recorded"]);
} catch (Exception $e) {
  $conn->rollback();
  echo json_encode(["success" => false, "message" => "Vote failed"]);
}
