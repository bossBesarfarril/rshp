<?php
// tambah_ras.php
require_once 'classes/RasHewan.php';
require_once 'classes/JenisHewan.php';

$semua_jenis = JenisHewan::helper_fetch_all_jenis_hewan_from_db();
$id_jenis_terpilih = isset($_GET['id_jenis']) ? (int)$_GET['id_jenis'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_ras = $_POST['nama_ras'];
    $id_jenis = $_POST['idjenis_hewan'];

    $ras = new RasHewan();
    $ras->set_data($nama_ras, $id_jenis);
    $respon = $ras->insert_db();
    
    // Redirect dengan pesan sukses atau error
    header('Location: ras_hewan.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Ras Hewan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h2>Tambah Ras Hewan Baru</h2>
    <form method="POST" action="tambah_ras.php">
        <div class="mb-3">
            <label for="idjenis_hewan" class="form-label">Jenis Hewan</label>
            <select class="form-select" id="idjenis_hewan" name="idjenis_hewan" required>
                <?php foreach ($semua_jenis as $jenis): ?>
                    <option value="<?php echo $jenis['idjenis_hewan']; ?>" <?php echo ($jenis['idjenis_hewan'] == $id_jenis_terpilih) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($jenis['nama_jenis_hewan']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="nama_ras" class="form-label">Nama Ras</label>
            <input type="text" class="form-control" id="nama_ras" name="nama_ras" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="ras_hewan.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>