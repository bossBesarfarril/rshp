<?php
// classes/JenisHewan.php

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/Respon.php';

class JenisHewan {
    private int $idjenis;
    private string $nama_jenis;
    private $conn;

    public function __construct() {
        $this->conn = Koneksi::getInstance()->getConnection();
    }
    
    // Setter untuk mengisi data dari luar
    public function set_data(int $idjenis, string $nama_jenis): void {
        $this->idjenis = $idjenis;
        $this->nama_jenis = $nama_jenis;
    }

    // Insert data baru ke database
    public function insert_db(): Respon {
        // Cek nama ganda dulu
        if ($this->check_nama_ganda($this->nama_jenis) > 0) {
            return new Respon(false, "Nama jenis hewan sudah ada.");
        }

        $stmt = $this->conn->prepare("INSERT INTO jenis_hewan (nama_jenis_hewan) VALUES (?)");
        $stmt->bind_param("s", $this->nama_jenis);
        if ($stmt->execute()) {
            return new Respon(true, "Jenis hewan berhasil ditambahkan.");
        } else {
            return new Respon(false, "Gagal menambahkan jenis hewan: " . $stmt->error);
        }
    }
    
    // Update data di database
    public function update_db(): Respon {
        $stmt = $this->conn->prepare("UPDATE jenis_hewan SET nama_jenis_hewan = ? WHERE idjenis_hewan = ?");
        $stmt->bind_param("si", $this->nama_jenis, $this->idjenis);
        if ($stmt->execute()) {
            return new Respon(true, "Jenis hewan berhasil diperbarui.");
        } else {
            return new Respon(false, "Gagal memperbarui jenis hewan: " . $stmt->error);
        }
    }
    
    // Hapus data dari database
    public function delete_db(int $id): Respon {
        $stmt = $this->conn->prepare("DELETE FROM jenis_hewan WHERE idjenis_hewan = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            return new Respon(true, "Jenis hewan berhasil dihapus.");
        } else {
            return new Respon(false, "Gagal menghapus jenis hewan: " . $stmt->error);
        }
    }
    
    // Cek duplikasi nama
    private function check_nama_ganda(string $nama, int $exclude_id = 0): int {
        $sql = "SELECT COUNT(*) as total FROM jenis_hewan WHERE nama_jenis_hewan = ?";
        if ($exclude_id > 0) {
            $sql .= " AND idjenis_hewan != ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("si", $nama, $exclude_id);
        } else {
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $nama);
        }
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result['total'];
    }
    
    // Helper untuk mengambil semua data jenis hewan
    public static function helper_fetch_all_jenis_hewan_from_db(): array {
        $conn = Koneksi::getInstance()->getConnection();
        $result = $conn->query("SELECT * FROM jenis_hewan ORDER BY nama_jenis_hewan ASC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Helper untuk mengambil semua data jenis hewan beserta ras-nya
    public static function helper_fetch_all_with_ras_from_db(): array {
        $conn = Koneksi::getInstance()->getConnection();
        $sql = "SELECT jh.idjenis_hewan, jh.nama_jenis_hewan, rh.idras_hewan, rh.nama_ras 
                FROM jenis_hewan jh
                LEFT JOIN ras_hewan rh ON jh.idjenis_hewan = rh.idjenis_hewan
                ORDER BY jh.nama_jenis_hewan, rh.nama_ras";
        $result = $conn->query($sql);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[$row['idjenis_hewan']]['nama_jenis_hewan'] = $row['nama_jenis_hewan'];
            if ($row['idras_hewan']) {
                $data[$row['idjenis_hewan']]['ras'][] = [
                    'idras_hewan' => $row['idras_hewan'],
                    'nama_ras' => $row['nama_ras']
                ];
            }
        }
        return $data;
    }
    
    // Mengambil satu data berdasarkan ID
    public static function get_by_id(int $id): ?array {
        $conn = Koneksi::getInstance()->getConnection();
        $stmt = $conn->prepare("SELECT * FROM jenis_hewan WHERE idjenis_hewan = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows > 0 ? $result->fetch_assoc() : null;
    }
}
?>