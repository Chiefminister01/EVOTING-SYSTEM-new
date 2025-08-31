<?php
require_once "config.php";
$data = json_input();
if (isset($data['visible'])) {
  $val = $data['visible'] ? '1' : '0';
} else {
  $val = get_setting($conn,'results_visible','0') === '1' ? '0' : '1';
}
set_setting($conn, 'results_visible', $val);
echo json_encode(["success" => true, "results_visible" => $val]);
