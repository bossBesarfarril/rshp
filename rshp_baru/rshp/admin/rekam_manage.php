<?php
// Halaman admin ringkas untuk rekam medis.
// Shortcut ke tampilan rekam medis.

declare(strict_types=1);
require_once __DIR__ . '/../includes/header.php';
?>
<h2 class="h5 mb-3">Admin - Rekam Medis</h2>
<div class="list-group">
	<a class="list-group-item list-group-item-action" href="<?= e(base_url('?action=rekam_view')) ?>">Lihat Rekam Medis</a>
</div>
<?php
require_once __DIR__ . '/../includes/footer.php';


