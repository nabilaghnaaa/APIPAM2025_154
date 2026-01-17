<?php
include 'db_config.php';

$user_id = $_GET['user_id'];
$status = $_GET['status'];

$result = $conn->query("SELECT * FROM product_history 
                         WHERE user_id='$user_id' AND final_status='$status'
                         ORDER BY action_date DESC");

$data = [];
while($row = $result->fetch_assoc()){
  $data[] = $row;
}

echo json_encode(["status"=>"success","data"=>$data]);
?>
