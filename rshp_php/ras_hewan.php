<?php
require_once "Database.php";

class RasHewan extends Database {

    public function getAll() {
        $sql = "SELECT r.idras_hewan, r.nama_ras, j.nama_jenis_hewan 
                FROM ras_hewan r 
                JOIN jenis_hewan j ON r.idjenis_hewan = j.idjenis_hewan";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM ras_hewan WHERE idras_hewan = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($nama_ras, $idjenis) {
        $stmt = $this->conn->prepare("INSERT INTO ras_hewan (nama_ras, idjenis_hewan) VALUES (?, ?)");
        return $stmt->execute([$nama_ras, $idjenis]);
    }

    public function update($id, $nama_ras, $idjenis) {
        $stmt = $this->conn->prepare("UPDATE ras_hewan SET nama_ras = ?, idjenis_hewan = ? WHERE idras_hewan = ?");
        return $stmt->execute([$nama_ras, $idjenis, $id]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM ras_hewan WHERE idras_hewan = ?");
        return $stmt->execute([$id]);
    }
}
?>
