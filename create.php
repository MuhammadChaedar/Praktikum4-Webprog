<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once '../config/database.php';
include_once '../models/barang.php';

$database = new Database();
$db = $database->getConnection();
$barang = new Barang($db);

// Ambil data input JSON [cite: 448]
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->kode_barang) && !empty($data->nama_barang) && isset($data->stok)) {
    $barang->kode_barang = $data->kode_barang;
    $barang->nama_barang = $data->nama_barang;
    $barang->stok = $data->stok;

    if($barang->create()) {
        http_response_code(201);
        echo json_encode(["message" => "Barang berhasil ditambahkan."]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Gagal menambahkan barang."]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "Data tidak lengkap."]);
}