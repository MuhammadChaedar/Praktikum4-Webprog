<?php
class Barang {
    private $conn;
    private $table_name = "barang";

    public $id;
    public $kode_barang;
    public $nama_barang;
    public $stok;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Method Create
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (kode_barang, nama_barang, stok) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        if ($stmt->execute([$this->kode_barang, $this->nama_barang, $this->stok])) {
            return true;
        }
        return false;
    }

    // Method Update
    public function update() {
    $query = "UPDATE " . $this->table_name . " SET kode_barang = ?, nama_barang = ?, stok = ? WHERE id = ?";
    $stmt = $this->conn->prepare($query);
    if ($stmt->execute([$this->kode_barang, $this->nama_barang, $this->stok, $this->id])) {
        return true;
    }
    return false;
}
    // Method Delete
    public function delete() {
    $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
    $stmt = $this->conn->prepare($query);
    if ($stmt->execute([$this->id])) {
        return true;
    }
    return false;
}   

    // Method Read
    public function read() {
        $query = "SELECT * FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}