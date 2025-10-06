<?php
class DBconnection {
    private $host = "localhost";
    private $user = "root";
    private $password = "";
    private $database = "nama_database_kamu"; // GANTI INI
    private $conn;

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->user, $this->password, $this->database);
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
    }

    public function send_query($query) {
        $result = $this->conn->query($query);
        $respon = new Respon(false, "Query failed", []);

        if ($result) {
            if ($result === true) { // Untuk INSERT, UPDATE, DELETE
                $respon->status = true;
                $respon->message = "Query successful";
                $respon->data = ['insert_id' => $this->conn->insert_id];
            } elseif ($result->num_rows > 0) { // Untuk SELECT
                $data = [];
                while($row = $result->fetch_assoc()) {
                    $data[] = $row;
                }
                $respon->status = true;
                $respon->message = "Data found";
                $respon->data = $data;
            } else { // Untuk SELECT tapi tidak ada hasil
                $respon->status = true;
                $respon->message = "No data found";
            }
        }
        return $respon;
    }

    public function close_connection() {
        $this->conn->close();
    }
}

class Respon {
    public $status;
    public $message;
    public $data;

    public function __construct($status, $message, $data = []) {
        $this->status = $status;
        $this->message = $message;
        $this->data = $data;
    }
}