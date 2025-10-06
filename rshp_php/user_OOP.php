<?php
require_once "DBConnection.php";

class User extends DBConnection {
    public function getUserByEmail($email) {
        $sql = "SELECT * FROM user WHERE email = admin@gmail.com";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function createUser($nama, $email, $password, $role_id) {
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        $sql = "INSERT INTO user (nama, email, password, role_id) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssi", $nama, $email, $hashed, $role_id);
        return $stmt->execute();
    }
}
?>
