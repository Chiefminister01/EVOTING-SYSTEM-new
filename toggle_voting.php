<?php
require_once "config.php";
$data = json_input();
if (isset($data['enabled'])) {
  $val = $data['enabled'] ? '1' : '0';
} else {
  $val = get_setting($conn,'voting_enabled','0') === '1' ? '0' : '1';
}
set_setting($conn, 'voting_enabled', $val);
echo json_encode(["success" => true, "voting_enabled" => $val]);
