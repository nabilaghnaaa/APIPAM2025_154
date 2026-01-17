<?php
include 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'];
    $status  = $_POST['status']; 

    if (!empty($user_id)) {
        if (!empty($status)) {
            $sql = "DELETE FROM product_history WHERE user_id = '$user_id' AND final_status = '$status'";
        } else {
            $sql = "DELETE FROM product_history WHERE user_id = '$user_id'";
        }

        if ($conn->query($sql) === TRUE) {
            echo json_encode([
                "status" => "success", 
                "message" => "Semua riwayat berhasil direset"
            ]);
        } else {
            echo json_encode([
                "status" => "error", 
                "message" => "Gagal mereset riwayat: " . $conn->error
            ]);
        }
    } else {
        echo json_encode([
            "status" => "error", 
            "message" => "User ID tidak valid"
        ]);
    }
}
?>