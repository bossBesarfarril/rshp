<?php
// proses_login.php
session_start();
include "dbconnection.php"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // cek user berdasarkan email
    $sql = "SELECT * FROM user WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // verifikasi password dengan hash bcrypt
        if (password_verify($password, $row['password'])) {
            // simpan ke session
            $_SESSION['iduser'] = $row['iduser'];
            $_SESSION['nama']   = $row['nama'];
            $_SESSION['email']  = $row['email'];

            // redirect ke dashboard
            header("Location: admin/dashboard.php");
            exit;
        } else {
            header("Location:("Location: login.html?error=Password salah!");
");
            exit;
        }
    } else {
        header("Location: ../rshp_html/login.php?error=Email tidak ditemukan!");
        exit;
    }
}
?>