<?php
require_once "config.php";

$conn->begin_transaction();
try {
  $conn->query("TRUNCATE TABLE votes");
  $conn->query("TRUNCATE TABLE candidates");
  set_setting($conn, 'voting_enabled', '0');
  set_setting($conn, 'results_visible', '0');
  $conn->commit();
  echo json_encode(["success" => true, "message" => "Election reset"]);
} catch (Exception $e) {
  $conn->rollback();
  echo json_encode(["success" => false, "message" => "Reset failed"]);
}
