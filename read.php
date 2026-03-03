<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

include_once '../config/database.php';
include_once '../models/barang.php';

$database = new Database();
$db = $database->getConnection();

$barang = new Barang($db);
$stmt = $barang->read();
$num = $stmt->rowCount();

if($num > 0) {
    $barang_arr = array();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        extract($row);
        $barang_item = array(
            "id" => $id,
            "kode_barang" => $kode_barang,
            "nama_barang" => $nama_barang,
            "stok" => $stok
        );
        array_push($barang_arr, $barang_item);
    }
    http_response_code(200);
    echo json_encode($barang_arr);
} else {
    http_response_code(404);
    echo json_encode(array("message" => "Data tidak ditemukan."));
}
?>