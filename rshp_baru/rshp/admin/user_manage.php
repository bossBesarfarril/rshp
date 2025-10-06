<?php
// Halaman admin ringkas untuk manajemen user.
// Hanya shortcut ke daftar dan tambah user.

declare(strict_types=1);
require_once __DIR__ . '/../includes/header.php';
?>
<h2 class="h5 mb-3">Admin - Manajemen User</h2>
<div class="list-group">
	<a class="list-group-item list-group-item-action" href="<?= e(base_url('?action=users_list')) ?>">Daftar Users</a>
	<a class="list-group-item list-group-item-action" href="<?= e(base_url('?action=users_create')) ?>">Tambah User</a>
</div>
<?php
require_once __DIR__ . '/../includes/footer.php';


