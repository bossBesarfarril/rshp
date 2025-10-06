<?php
require_once '../config/DBconnection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $idpet = $_POST['idpet'];
    $idrole_user = $_POST['idrole_user'];
    $status = $_POST['status'];

    $dbconn = new DBconnection();

    // Logika untuk menghitung no_urut [cite: 78, 79]
    // 1. Hitung jumlah antrian hari ini
    $query_count = "SELECT COUNT(idreservasi_dokter) as total_antrian FROM temu_dokter WHERE DATE(waktu_daftar) = CURDATE()";
    $result_count = $dbconn->send_query($query_count);
    
    $no_urut_baru = 1; // Default jika ini yang pertama
    if ($result_count->status && count($result_count->data) > 0) {
        $no_urut_baru = $result_count->data[0]['total_antrian'] + 1;
    }

    // 2. Insert data baru dengan no_urut yang sudah dihitung
    $query_insert = "INSERT INTO temu_dokter (no_urut, status, idpet, idrole_user) 
                     VALUES ($no_urut_baru, '$status', $idpet, $idrole_user)";
    
    $result_insert = $dbconn->send_query($query_insert);

    if ($result_insert->status) {
        echo "Pendaftaran temu dokter berhasil! Pet mendapatkan nomor urut: " . $no_urut_baru;
    } else {
        echo "Pendaftaran temu dokter gagal.";
    }
    
    $dbconn->close_connection();
    echo '<br><a href="home.php">Kembali ke Home</a>';
}