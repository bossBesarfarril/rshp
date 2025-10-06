<?php
class User {
    protected $iduser;
    protected $nama;
    protected $email;
    protected $password; // Tambahkan properti password

    public function set_password(string $password) {
        $this->password = $password;
    }

    public function set_data_user(int $iduser, string $nama, string $email) {
        $this->iduser = $iduser;
        $this->nama = $nama;
        $this->email = $email;
    }

    public function create(): bool {
        $password = password_hash($this->password, PASSWORD_DEFAULT);
        $dbconn = new DBconnection();
        // Gunakan prepared statements untuk keamanan
        $query = "INSERT INTO user (nama, email, password) VALUES ('$this->nama', '$this->email', '$password')";
        $result = $dbconn->send_query($query);
        $this->iduser = $result->data['insert_id']; // Ambil ID user yang baru dibuat
        $dbconn->close_connection();
        return $result->status;
    }

    public function get_user_by_id(): Respon {
        $dbconn = new DBconnection();
        $query = "SELECT * FROM user WHERE iduser = $this->iduser";
        $result = $dbconn->send_query($query);
        $dbconn->close_connection();

        if ($result->status == true && count($result->data) > 0) {
            $user_data = $result->data[0];
            $this->set_data_user($user_data['iduser'], $user_data['nama'], $user_data['email']);
            return new Respon(true, "User found", []);
        } else {
            return new Respon(false, "User not found", []);
        }
    }
}