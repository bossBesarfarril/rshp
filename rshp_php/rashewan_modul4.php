<?php
// classes/RasHewan.php

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/Respon.php';

class RasHewan {
    private int $idras;
    private string $nama_ras;
    private int $idjenis_hewan;
    private $conn;
    
    public function __construct() {
        $this->conn = Koneksi::getInstance()->getConnection();
    }
    
    // Constructor-like setter
    public function set_data(string $nama_ras, int $idjenis_hewan, int $idras = 0): void {
        $this->nama_ras = $nama_ras;
        $this->idjenis_hewan = $idjenis_hewan;
        $this->idras = $idras;
    }

    // Insert ke database
    public function insert_db(): Respon {
        $stmt = $this->conn->prepare("INSERT INTO ras_hewan (nama_ras, idjenis_hewan) VALUES (?, ?)");
        $stmt->bind_param("si", $this->nama_ras, $this->idjenis_hewan);
        if ($stmt->execute()) {
            return new Respon(true, "Ras hewan berhasil ditambahkan.");
        } else {
            return new Respon(false, "Gagal menambahkan ras hewan: " . $stmt->error);
        }
    }
    
    // Update data di database
    public function update_db(): Respon {
        $stmt = $this->conn->prepare("UPDATE ras_hewan SET nama_ras = ?, idjenis_hewan = ? WHERE idras_hewan = ?");
        $stmt->bind_param("sii", $this->nama_ras, $this->idjenis_hewan, $this->idras);
        if ($stmt->execute()) {
            return new Respon(true, "Ras hewan berhasil diperbarui.");
        } else {
            return new Respon(false, "Gagal memperbarui ras hewan: " . $stmt->error);
        }
    }

    // Hapus data dari database
    public function delete_db(int $id): Respon {
        $stmt = $this->conn->prepare("DELETE FROM ras_hewan WHERE idras_hewan = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            return new Respon(true, "Ras hewan berhasil dihapus.");
        } else {
            return new Respon(false, "Gagal menghapus ras hewan: " . $stmt->error);
        }
    }
    
    // Mengambil satu data ras berdasarkan ID
    public static function get_by_id(int $id): ?array {
        $conn = Koneksi::getInstance()->getConnection();
        $stmt = $conn->prepare("SELECT * FROM ras_hewan WHERE idras_hewan = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows > 0 ? $result->fetch_assoc() : null;
    }
}
?>