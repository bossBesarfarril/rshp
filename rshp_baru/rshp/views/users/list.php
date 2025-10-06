<?php
// Daftar user: tabel sederhana id, nama, email, aksi.
// Tombol tambah, edit, dan hapus.

declare(strict_types=1);
require_once __DIR__ . '/../../includes/header.php';
/** @var array $users */
?>
<div class="d-flex justify-content-between align-items-center mb-3">
	<h2 class="h5 mb-0">Daftar Users</h2>
	<a href="<?= e(base_url('?action=users_create')) ?>" class="btn btn-success btn-sm">Tambah User</a>
</div>

<div class="table-responsive">
	<table class="table table-striped align-middle">
		<thead>
		<tr>
			<th>ID</th>
			<th>Nama</th>
			<th>Email</th>
			<th>Aksi</th>
		</tr>
		</thead>
		<tbody>
		<?php foreach ($users as $u): ?>
			<tr>
				<td><?= e((string)$u['id']) ?></td>
				<td><?= e($u['name'] ?? $u['nama'] ?? '') ?></td>
				<td><?= e($u['email'] ?? '') ?></td>
				<td>
					<a href="<?= e(base_url('?action=users_edit&id=' . urlencode((string)$u['id']))) ?>" class="btn btn-primary btn-sm">Edit</a>
					<a href="<?= e(base_url('?action=reset_password&id=' . urlencode((string)$u['id']))) ?>" class="btn btn-warning btn-sm" onclick="return confirm('Reset password ke 123456?')">Reset PW</a>
					<a href="<?= e(base_url('?action=users_delete&id=' . urlencode((string)$u['id']))) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus user ini?')">Hapus</a>
				</td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
</div>

<?php
require_once __DIR__ . '/../../includes/footer.php';


