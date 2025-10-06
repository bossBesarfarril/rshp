<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Resepsionis</title>
</head>
<body>
    <h1>Selamat Datang, Resepsionis!</h1>
    
    <h2>Menu</h2>
    <ul>
        <li>
            <strong>Registrasi</strong> [cite: 73]
            <ul>
                <li><a href="registrasi_pemilik.php">Registrasi Pemilik</a></li> <li><a href="registrasi_pet.php">Registrasi Pet</a></li> </ul>
        </li>
        <li>
            <strong><a href="temu_dokter.php">Temu Dokter</a></strong> [cite: 76]
        </li>
    </ul>
    <h3>Form Registrasi Pemilik Baru</h3>
<form action="proses_registrasi_pemilik.php" method="POST">
    Nama: <input type="text" name="nama" required><br>
    Email: <input type="email" name="email" required><br>
    Password: <input type="password" name="password" required><br>
    Alamat: <textarea name="alamat"></textarea><br>
    Telepon: <input type="text" name="telepon"><br>
    <button type="submit">Daftarkan</button>
</form>
</body>
</html>