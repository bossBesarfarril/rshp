<?php
// Footer HTML dan pemanggilan script Bootstrap.
// Menutup container dan dokumen HTML.

declare(strict_types=1);
?>
</main>
<footer class="bg-light border-top py-3 mt-auto">
	<div class="container text-center">
		<small>&copy; <?= e(date('Y')) ?> <?= e(APP_NAME) ?> - Sistem Rekam Medis Hewan</small>
	</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>


