<?php
// Form edit user: nama, email, dan tombol reset password.
// Tidak mengubah password kecuali via reset.

declare(strict_types=1);
/** @var array|null $user */
require_once __DIR__ . '/../../includes/header.php';
?>
<h2 class="h5 mb-3">Edit User</h2>
<?php if (!$user): ?>
	<div class="alert alert-danger">User tidak ditemukan.</div>
<?php else: ?>
	<form method="post" action="<?= e(base_url('?action=users_edit&id=' . urlencode((string)$user['id']))) ?>" class="row g-3">
		<div class="col-md-6">
			<label class="form-label">Nama</label>
			<input type="text" name="name" class="form-control" required value="<?= e($user['name'] ?? $user['nama'] ?? '') ?>">
		</div>
		<div class="col-md-6">
			<label class="form-label">Email</label>
			<input type="email" name="email" class="form-control" required value="<?= e($user['email'] ?? '') ?>">
		</div>
		<div class="col-12 d-flex gap-2">
			<button type="submit" class="btn btn-primary">Update</button>
			<a href="<?= e(base_url('?action=users_list')) ?>" class="btn btn-secondary">Kembali</a>
			<a href="<?= e(base_url('?action=reset_password&id=' . urlencode((string)$user['id']))) ?>" class="btn btn-warning" onclick="return confirm('Reset password ke 123456?')">Reset Password</a>
		</div>
	</form>
<?php endif; ?>
<?php
require_once __DIR__ . '/../../includes/footer.php';


