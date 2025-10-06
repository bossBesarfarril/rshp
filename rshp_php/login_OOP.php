<?php
session_start();
require_once "../User.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    $userObj = new User();
    $user = $userObj->getUserByEmail($email);

    if ($user) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['iduser'] = $user['iduser'];
            $_SESSION['nama']   = $user['nama'];
            $_SESSION['email']  = $user['email'];
            $_SESSION['role']   = $user['role_id'];

            header("Location: ../admin/dashboard.php");
            exit;
        } else {
            header("Location: ../login.html?error=Password salah!");
            exit;
        }
    } else {
        header("Location: ../login.html?error=Email tidak ditemukan!");
        exit;
    }
}
?>
