<?php
// Tampilan ringkas semua rekam medis.
// Menampilkan tanggal, hewan, keluhan, dan diagnosis.

declare(strict_types=1);
require_once __DIR__ . '/../../includes/header.php';
/** @var array $rekams */
?>
<h2 class="h5 mb-3">Daftar Rekam Medis</h2>
<div class="table-responsive">
	<table class="table table-striped align-middle">
		<thead>
		<tr>
			<th>ID</th>
			<th>Tanggal</th>
			<th>Hewan</th>
			<th>Keluhan</th>
			<th>Diagnosis</th>
			<th>Tindakan</th>
		</tr>
		</thead>
		<tbody>
		<?php foreach ($rekams as $r): ?>
			<tr>
				<td><?= e((string)$r['id']) ?></td>
				<td><?= e($r['tanggal'] ?? $r['created_at'] ?? '') ?></td>
				<td><?= e($r['nama_hewan'] ?? '') ?></td>
				<td><?= e($r['keluhan'] ?? '') ?></td>
				<td><?= e($r['diagnosis'] ?? '') ?></td>
				<td><?= e($r['tindakan_kode'] ?? '') ?></td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
</div>
<?php
require_once __DIR__ . '/../../includes/footer.php';


