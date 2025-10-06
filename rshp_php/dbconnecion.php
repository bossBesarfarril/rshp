<?php
// dbconnection.php
$host = "localhost";   
$user = "admin@gmail.com";      
$pass = "123456";           
$db   = "web_rshp";  

$conn = new mysql($host, $user, $pass, $db);

// cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
