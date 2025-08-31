<?php
require_once "config.php";

$res = $conn->query("SELECT id, name, party, approved, votes FROM candidates ORDER BY id DESC");
$out = [];
while ($row = $res->fetch_assoc()) $out[] = $row;

echo json_encode(["success" => true, "candidates" => $out]);
