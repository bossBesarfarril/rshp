<?php
// Form tambah user: nama, email, password.
// Password akan di-hash pada penyimpanan.

declare(strict_types=1);
require_once __DIR__ . '/../../includes/header.php';
?>
<h2 class="h5 mb-3">Tambah User</h2>
<form method="post" action="<?= e(base_url('?action=users_create')) ?>" class="row g-3">
	<div class="col-md-6">
		<label class="form-label">Nama</label>
		<input type="text" name="name" class="form-control" required>
	</div>
	<div class="col-md-6">
		<label class="form-label">Email</label>
		<input type="email" name="email" class="form-control" required>
	</div>
	<div class="col-md-6">
		<label class="form-label">Password</label>
		<input type="password" name="password" class="form-control" required>
	</div>
	<div class="col-12">
		<button type="submit" class="btn btn-primary">Simpan</button>
		<a href="<?= e(base_url('?action=users_list')) ?>" class="btn btn-secondary">Batal</a>
	</div>
</form>
<?php
require_once __DIR__ . '/../../includes/footer.php';


