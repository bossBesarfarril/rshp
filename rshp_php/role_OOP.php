<?php
require_once "DBConnection.php";

class Role extends DBConnection {
    public function getAllRoles() {
        $sql = "SELECT * FROM role";
        $result = $this->conn->query($sql);
        $roles = [];
        while ($row = $result->fetch_assoc()) {
            $roles[] = $row;
        }
        return $roles;
    }
}
?>
    