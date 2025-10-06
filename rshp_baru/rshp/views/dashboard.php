<?php
// Halaman dashboard ringkas dengan tautan cepat ke modul utama.
// Menggunakan komponen kartu Bootstrap.

declare(strict_types=1);
require_once __DIR__ . '/../includes/header.php';
?>
<div class="row g-3">
	<div class="col-md-3">
		<div class="card h-100 shadow-sm">
			<div class="card-body">
				<h5 class="card-title">Users</h5>
				<p class="card-text">Kelola akun pengguna.</p>
				<a href="<?= e(base_url('?action=users_list')) ?>" class="btn btn-primary">Lihat</a>
			</div>
		</div>
	</div>
	<div class="col-md-3">
		<div class="card h-100 shadow-sm">
			<div class="card-body">
				<h5 class="card-title">Pemilik</h5>
				<p class="card-text">Data pemilik hewan.</p>
				<a href="<?= e(base_url('?action=pemilik_list')) ?>" class="btn btn-primary">Lihat</a>
			</div>
		</div>
	</div>
	<div class="col-md-3">
		<div class="card h-100 shadow-sm">
			<div class="card-body">
				<h5 class="card-title">Hewan</h5>
				<p class="card-text">Data hewan peliharaan.</p>
				<a href="<?= e(base_url('?action=pet_list')) ?>" class="btn btn-primary">Lihat</a>
			</div>
		</div>
	</div>
	<div class="col-md-3">
		<div class="card h-100 shadow-sm">
			<div class="card-body">
				<h5 class="card-title">Rekam Medis</h5>
				<p class="card-text">Catatan medis hewan.</p>
				<a href="<?= e(base_url('?action=rekam_view')) ?>" class="btn btn-primary">Lihat</a>
			</div>
		</div>
	</div>
</div>
<?php
require_once __DIR__ . '/../includes/footer.php';


