<?php
require_once "config.php";

$res = $conn->query("SELECT id, name, party, approved, votes FROM candidates ORDER BY votes DESC, name ASC");
$rows = [];
$total = 0;
while ($r = $res->fetch_assoc()) {
  $rows[] = $r;
  $total += intval($r['votes']);
}
echo json_encode([
  "success" => true,
  "totalVotes" => $total,
  "candidates" => $rows,
  "voting_enabled" => get_setting($conn,'voting_enabled','0'),
  "results_visible" => get_setting($conn,'results_visible','0')
]);
