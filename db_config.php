<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "saveby_db";

$conn = new mysqli($host, $user, $pass, $db);
header('Content-Type: application/json');

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Koneksi Gagal"]));
}
?>