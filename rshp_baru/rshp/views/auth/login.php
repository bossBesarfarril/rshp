<?php
// Halaman form login sederhana (email & password).
// Menampilkan flash message dari sesi.

declare(strict_types=1);
require_once __DIR__ . '/../../../includes/config.php';
?>
<!doctype html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Login - <?= e(APP_NAME) ?></title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body class="bg-light d-flex align-items-center" style="min-height: 100vh;">
<div class="container">
	<div class="row justify-content-center">
		<div class="col-md-5">
			<div class="card shadow-sm">
				<div class="card-body p-4">
					<h1 class="h4 mb-3 text-center">Login</h1>

					<?php foreach (get_flashes() as $flash): ?>
						<div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
							<?= e($flash['message']) ?>
							<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
						</div>
					<?php endforeach; ?>

					<form method="post" action="<?= e(base_url('?action=login')) ?>">
						<div class="mb-3">
							<label class="form-label">Email</label>
							<input type="email" name="email" class="form-control" required autocomplete="username">
						</div>
						<div class="mb-3">
							<label class="form-label">Password</label>
							<input type="password" name="password" class="form-control" required autocomplete="current-password">
						</div>
						<div class="d-grid">
							<button type="submit" class="btn btn-primary">Masuk</button>
						</div>
					</form>
					<hr>
					<p class="text-muted small mb-0">Aplikasi: <?= e(APP_NAME) ?>. PHP minimal <?= e(APP_PHP_VERSION_REQUIRED) ?>.</p>
				</div>
			</div>
		</div>
	</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>


