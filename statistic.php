<?php
include 'db_config.php';

$user_id = $_GET['user_id'];

$consumed = $conn->query("SELECT COUNT(*) total FROM product_history 
                           WHERE user_id='$user_id' AND final_status='CONSUMED'")
                           ->fetch_assoc()['total'];

$wasted = $conn->query("SELECT COUNT(*) total FROM product_history 
                         WHERE user_id='$user_id' AND final_status='WASTED'")
                         ->fetch_assoc()['total'];

echo json_encode([
  "status"=>"success",
  "data"=>[
    "totalConsumed"=>(int)$consumed,
    "totalWasted"=>(int)$wasted
  ]
]);
?>
