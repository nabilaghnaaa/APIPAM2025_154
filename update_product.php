<?php
include 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $product_id   = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $expired_date = $_POST['expired_date'];
    $quantity     = $_POST['quantity'];
    $location     = $_POST['location'];
    $photo_url    = $_POST['photo_url'];
    $category     = $_POST['category'];
    $unit = $_POST['unit'];

    $sql = "UPDATE products SET 
            product_name = '$product_name', 
            expired_date = '$expired_date', 
            quantity = '$quantity', 
            location = '$location', 
            photo_url = '$photo_url',
            category = '$category'
            WHERE product_id = '$product_id'";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
}
?>
