<?php
require_once "Database.php";

class JenisHewan extends Database {

    public function getAll() {
        $stmt = $this->conn->query("SELECT * FROM jenis_hewan");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM jenis_hewan WHERE idjenis_hewan = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($nama) {
        $stmt = $this->conn->prepare("INSERT INTO jenis_hewan (nama_jenis_hewan) VALUES (?)");
        return $stmt->execute([$nama]);
    }

    public function update($id, $nama) {
        $stmt = $this->conn->prepare("UPDATE jenis_hewan SET nama_jenis_hewan = ? WHERE idjenis_hewan = ?");
        return $stmt->execute([$nama, $id]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM jenis_hewan WHERE idjenis_hewan = ?");
        return $stmt->execute([$id]);
    }
}
?>
