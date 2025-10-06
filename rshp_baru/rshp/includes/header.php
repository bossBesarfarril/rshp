<?php
// Header HTML umum dengan Bootstrap 5 via CDN.
// Dipakai di semua halaman untuk konsistensi UI.

declare(strict_types=1);
require_once __DIR__ . '/config.php';
?>
<!doctype html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= e(APP_NAME) ?></title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
	<div class="container">
		<a class="navbar-brand" href="<?= e(base_url('?action=dashboard')) ?>"><?= e(APP_NAME) ?></a>
		<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
			<span class="navbar-toggler-icon"></span>
		</button>
		<div class="collapse navbar-collapse" id="navbarNav">
			<ul class="navbar-nav me-auto">
				<li class="nav-item"><a class="nav-link" href="<?= e(base_url('?action=dashboard')) ?>">Dashboard</a></li>
				<li class="nav-item"><a class="nav-link" href="<?= e(base_url('?action=users_list')) ?>">Users</a></li>
				<li class="nav-item"><a class="nav-link" href="<?= e(base_url('?action=pemilik_list')) ?>">Pemilik</a></li>
				<li class="nav-item"><a class="nav-link" href="<?= e(base_url('?action=pet_list')) ?>">Hewan</a></li>
				<li class="nav-item"><a class="nav-link" href="<?= e(base_url('?action=rekam_view')) ?>">Rekam Medis</a></li>
			</ul>
			<ul class="navbar-nav">
				<?php if (!empty($_SESSION['user_name'])): ?>
					<li class="nav-item">
						<span class="navbar-text me-3">Halo, <?= e($_SESSION['user_name']) ?></span>
					</li>
					<li class="nav-item">
						<a class="btn btn-outline-light btn-sm" href="<?= e(base_url('?action=logout')) ?>">Logout</a>
					</li>
				<?php endif; ?>
			</ul>
		</div>
	</div>
</nav>

<main class="container my-4">
	<?php foreach (get_flashes() as $flash): ?>
		<div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
			<?= e($flash['message']) ?>
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
		</div>
	<?php endforeach; ?>


