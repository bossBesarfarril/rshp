<?php
// config.php

define('DB_HOST', 'localhost');
define('DB_USER', 'admin@gmail.com'); 
define('DB_PASS', '123456');     
define('DB_NAME', 'web_rshp'); 

class Koneksi {
    private static $instance = null;
    private $conn;

    private function __construct() {
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }
    }

    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new Koneksi();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->conn;
    }
}
?>