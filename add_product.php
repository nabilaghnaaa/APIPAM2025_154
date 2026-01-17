<?php 
include 'db_config.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') { 

    $user_id = $_POST['user_id']; 
    $product_name = $_POST['product_name']; 
    $expired_date = $_POST['expired_date']; 
    $quantity = $_POST['quantity']; 
    $unit = $_POST['unit'];
    $location = $_POST['location']; 
    $photo = $_POST['photo_url']; 
    $category = $_POST['category']; 

    $sql = "INSERT INTO products 
    (user_id, product_name, expired_date, quantity, unit, location, photo_url, category, status) 
    VALUES 
    ('$user_id', '$product_name', '$expired_date', '$quantity', '$unit', '$location', '$photo', '$category', 'ACTIVE')"; 

    if ($conn->query($sql) === TRUE) { 
        echo json_encode(["status" => "success", "message" => "Produk berhasil ditambahkan"]); 
    } else { 
        echo json_encode(["status" => "error", "message" => "Gagal: " . $conn->error]); 
    } 
} 
?>
