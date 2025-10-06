<?php
// Daftar pemilik hewan: tabel ringkas.
// Menampilkan nama, kontak, dan info lain bila ada.

declare(strict_types=1);
require_once __DIR__ . '/../../includes/header.php';
/** @var array $pemilik */
?>
<h2 class="h5 mb-3">Daftar Pemilik</h2>
<div class="table-responsive">
	<table class="table table-striped align-middle">
		<thead>
		<tr>
			<th>ID</th>
			<th>Nama</th>
			<th>Alamat</th>
			<th>Telepon</th>
		</tr>
		</thead>
		<tbody>
		<?php foreach ($pemilik as $p): ?>
			<tr>
				<td><?= e((string)$p['id']) ?></td>
				<td><?= e($p['nama'] ?? $p['name'] ?? '') ?></td>
				<td><?= e($p['alamat'] ?? '') ?></td>
				<td><?= e($p['telp'] ?? $p['telepon'] ?? '') ?></td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
</div>
<?php
require_once __DIR__ . '/../../includes/footer.php';


