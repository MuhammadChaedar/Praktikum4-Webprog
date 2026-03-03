<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE");

include_once '../config/database.php';
include_once '../models/barang.php';

$database = new Database();
$db = $database->getConnection();
$barang = new Barang($db);

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id)) {
    $barang->id = $data->id;
    if($barang->delete()) {
        http_response_code(200);
        echo json_encode(["message" => "Barang berhasil dihapus."]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Gagal menghapus barang."]);
    }
}