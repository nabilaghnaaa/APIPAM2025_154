<?php
include 'db_config.php';

$user_id = $_GET['user_id'];

$sql = "SELECT * FROM products 
        WHERE user_id = '$user_id'
        AND status NOT IN ('CONSUMED','WASTED')
        ORDER BY expired_date ASC";

$result = $conn->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode([
    "status" => "success",
    "data" => $data
]);
?>
