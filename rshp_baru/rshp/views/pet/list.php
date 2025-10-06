<?php
// Daftar hewan peliharaan: tabel ringkas.
// Menampilkan nama hewan dan pemilik.

declare(strict_types=1);
require_once __DIR__ . '/../../includes/header.php';
/** @var array $pets */
?>
<h2 class="h5 mb-3">Daftar Hewan</h2>
<div class="table-responsive">
	<table class="table table-striped align-middle">
		<thead>
		<tr>
			<th>ID</th>
			<th>Nama Hewan</th>
			<th>Jenis</th>
			<th>Ras</th>
			<th>Gender</th>
			<th>Pemilik</th>
		</tr>
		</thead>
		<tbody>
		<?php foreach ($pets as $h): ?>
			<tr>
				<td><?= e((string)$h['id']) ?></td>
				<td><?= e($h['nama'] ?? '') ?></td>
				<td><?= e($h['jenis'] ?? '') ?></td>
				<td><?= e($h['ras'] ?? '') ?></td>
				<td><?= e($h['gender'] ?? '') ?></td>
				<td><?= e($h['pemilik_nama'] ?? '') ?></td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
</div>
<?php
require_once __DIR__ . '/../../includes/footer.php';


