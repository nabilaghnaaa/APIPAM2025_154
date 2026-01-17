<?php
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $product_id = $_POST['product_id'] ?? null;

    if ($product_id == null) {
        echo json_encode([
            "status" => "error",
            "message" => "product_id tidak ditemukan"
        ]);
        exit;
    }

    $query = "DELETE FROM products WHERE product_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $product_id);

    if ($stmt->execute()) {
        echo json_encode([
            "status" => "success",
            "message" => "Produk berhasil dihapus"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Gagal menghapus produk"
        ]);
    }
}
?>
