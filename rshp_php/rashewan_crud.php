<?php
// ras_hewan.php
require_once 'classes/JenisHewan.php';
// Misalkan kamu punya header.php dan footer.php untuk template
// include 'layout/header.php'; 

$data_hewan = JenisHewan::helper_fetch_all_with_ras_from_db();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Ras Hewan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-4">
        <h2>Manajemen Ras Hewan</h2>
        
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Jenis</th>
                    <th>Ras</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data_hewan as $id_jenis => $jenis): ?>
                    <tr>
                        <td style="vertical-align: top;">
                            <strong><?php echo htmlspecialchars($jenis['nama_jenis_hewan']); ?></strong>
                        </td>
                        
                        <td>
                            <?php if (!empty($jenis['ras'])): ?>
                                <ul class="list-unstyled">
                                    <?php foreach ($jenis['ras'] as $ras): ?>
                                        <li>
                                            <?php echo htmlspecialchars($ras['nama_ras']); ?>
                                            <a href="edit_ras.php?id=<?php echo $ras['idras_hewan']; ?>" class="ms-2 text-decoration-none">update</a>
                                            <a href="hapus_ras.php?id=<?php echo $ras['idras_hewan']; ?>" onclick="return confirm('Yakin ingin menghapus?');" class="ms-1 text-decoration-none">delete</a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <span class="text-muted">Belum ada ras untuk jenis ini.</span>
                            <?php endif; ?>
                        </td>
                        
                        <td style="vertical-align: top;">
                            <a href="tambah_ras.php?id_jenis=<?php echo $id_jenis; ?>">Tambah Ras</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <a href="tambah_jenis.php" class="btn btn-primary">Tambah Jenis Hewan Baru</a>
    </div>
</body>
</html>

<?php // include 'layout/footer.php'; ?>