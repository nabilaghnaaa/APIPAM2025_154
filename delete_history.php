<?php
include 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $history_id = $_POST['history_id'];

    if (!empty($history_id)) {
        $sql = "DELETE FROM product_history WHERE history_id = '$history_id'";

        if ($conn->query($sql) === TRUE) {
            echo json_encode([
                "status" => "success", 
                "message" => "Riwayat berhasil dihapus"
            ]);
        } else {
            echo json_encode([
                "status" => "error", 
                "message" => "Gagal menghapus riwayat: " . $conn->error
            ]);
        }
    } else {
        echo json_encode([
            "status" => "error", 
            "message" => "ID Riwayat tidak ditemukan"
        ]);
    }
}
?>