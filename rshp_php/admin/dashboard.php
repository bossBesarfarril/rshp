<?php
session_start();

// cek apakah user sudah login
if (!isset($_SESSION['iduser'])) {
    header("Location: ../login.html?error=Silakan login dulu!");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dashboard RSHP</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f4f9f9; margin:0; padding:20px; }
        .container { background:white; padding:20px; border-radius:8px; box-shadow:0px 2px 6px rgba(0,0,0,0.1); width:600px; margin:auto; margin-top:50px; }
        h2 { color:#006699; }
        a { text-decoration:none; color:#006699; font-weight:bold; }
        a:hover { text-decoration:underline; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Selamat Datang, <?= $_SESSION['nama']; ?>!</h2>
        <p>Email Anda: <?= $_SESSION['email']; ?></p>
        <p>Anda berhasil login ke sistem RSHP UNAIR 🎉</p>
        <a href="logout.php">Logout</a>
    </div>
</body>
</html>
