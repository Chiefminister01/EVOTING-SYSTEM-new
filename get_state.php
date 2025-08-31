<?php
require_once "config.php";
echo json_encode([
  "success" => true,
  "voting_enabled" => get_setting($conn,'voting_enabled','0'),
  "results_visible" => get_setting($conn,'results_visible','0')
]);
