<?php
class DBConnection {
    private $host = "localhost";
    private $user = "admin@gmail.com";
    private $pass = "123456";
    private $db   = "web_rshp";
    protected $conn;

    public function __construct() {
        $this->conn = new mysql($this->host, $this->user, $this->pass, $this->db);
        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }
    }

    public function getConnection() {
        return $this->conn;
    }
}
?>
