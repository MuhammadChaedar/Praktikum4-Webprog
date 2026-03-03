<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");

include_once '../config/database.php';
include_once '../models/barang.php';

$database = new Database();
$db = $database->getConnection();
$barang = new Barang($db);

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id)) {
    $barang->id = $data->id;
    $barang->kode_barang = $data->kode_barang;
    $barang->nama_barang = $data->nama_barang;
    $barang->stok = $data->stok;

    if($barang->update()) {
        http_response_code(200);
        echo json_encode(["message" => "Data barang berhasil diperbarui."]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Gagal memperbarui data."]);
    }
}