<?php
require_once 'User.php';

// Tugas 2: Class Pemilik harus extends Class User
class Pemilik extends User {
    public $idpemilik;
    public $alamat;
    public $telepon;

    // Tugas 3: Method Overriding untuk set_data_user
    // Kita tambahkan parameter untuk alamat dan telepon
    public function set_data_pemilik(int $iduser, string $nama, string $email, string $alamat, string $telepon, int $idpemilik = 0) {
        // Panggil fungsi asli dari parent class
        parent::set_data_user($iduser, $nama, $email);
        $this->idpemilik = $idpemilik;
        $this->alamat = $alamat;
        $this->telepon = $telepon;
    }

    // Tugas 3: Method Overriding untuk create
    // Prosesnya: 1. Buat data di tabel user. 2. Ambil iduser baru. 3. Buat data di tabel pemilik.
    public function create(): bool {
        // 1. Panggil create dari parent (Class User) untuk menyimpan ke tabel 'user'
        $userCreated = parent::create();

        if ($userCreated && $this->iduser > 0) {
            // 2. Jika user berhasil dibuat, simpan data ke tabel 'pemilik'
            $dbconn = new DBconnection();
            $query = "INSERT INTO pemilik (iduser, alamat, telepon) VALUES ($this->iduser, '$this->alamat', '$this->telepon')";
            $result = $dbconn->send_query($query);
            $dbconn->close_connection();
            return $result->status;
        }
        return false; // Gagal membuat user
    }
    
    // Tugas 3: Method Overriding untuk get_user_by_id
    // Sesuai instruksi: gunakan id_pemilik untuk proses pencarian [cite: 38]
    public function get_pemilik_by_id(int $idpemilik): Respon {
        $this->idpemilik = $idpemilik;
        $dbconn = new DBconnection();
        // Query dengan JOIN untuk mengambil data dari tabel 'pemilik' dan 'user'
        $query = "SELECT p.*, u.nama, u.email 
                  FROM pemilik p 
                  JOIN user u ON p.iduser = u.iduser 
                  WHERE p.idpemilik = $this->idpemilik";
        $result = $dbconn->send_query($query);
        $dbconn->close_connection();

        if ($result->status == true && count($result->data) > 0) {
            $data = $result->data[0];
            $this->set_data_pemilik($data['iduser'], $data['nama'], $data['email'], $data['alamat'], $data['telepon'], $data['idpemilik']);
            return new Respon(true, "Pemilik found", []);
        } else {
            return new Respon(false, "Pemilik not found", []);
        }
    }
}