<?php
include 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = $_POST['product_id'];
    $status = $_POST['status'];

    $get = $conn->query("SELECT * FROM products WHERE product_id='$product_id'");
    $product = $get->fetch_assoc();

    if (!$product) {
        echo json_encode(["status" => "error", "message" => "Produk tidak ditemukan"]);
        exit;
    }

    if ($status == "OPENED") {
        $opened = isset($_POST['opened_date']) ? $_POST['opened_date'] : date('Y-m-d');
        $new_exp = $_POST['new_expired'];
        $storage = isset($_POST['storage_type']) ? $_POST['storage_type'] : 'Suhu Ruangan';

        $sql = "UPDATE products SET 
                status='OPENED', 
                opened_date='$opened', 
                storage_type='$storage', 
                expired_date='$new_exp' 
                WHERE product_id='$product_id'";
        
        if ($conn->query($sql)) {
            echo json_encode(["status" => "success"]);
        } else {
            echo json_encode(["status" => "error", "message" => $conn->error]);
        }
        exit;
    }

    if ($status == "CONSUMED" || $status == "WASTED") {
        $action_date = date('Y-m-d');
        $sql_history = "INSERT INTO product_history 
            (product_id, user_id, product_name, expired_date, quantity, location, photo_url, final_status, action_date)
            VALUES (
              '{$product['product_id']}',
              '{$product['user_id']}',
              '{$product['product_name']}',
              '{$product['expired_date']}',
              '{$product['quantity']}',
              '{$product['location']}',
              '{$product['photo_url']}',
              '$status',
              '$action_date'
            )";

        if ($conn->query($sql_history)) {
            $conn->query("UPDATE products SET status='$status' WHERE product_id='$product_id'");
            echo json_encode(["status" => "success"]);
        } else {
            echo json_encode(["status" => "error", "message" => $conn->error]);
        }
    }
}
?>