<?php
// Konfigurasi dasar aplikasi dan sesi. Digunakan untuk koneksi DB dan konstanta global.
// Semua komentar singkat dalam Bahasa Indonesia.

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

// Konstanta koneksi database
define('DB_HOST', 'localhost');
define('DB_NAME', 'web_rshp');
define('DB_USER', 'root');
define('DB_PASS', '');

// Konstanta aplikasi
define('APP_NAME', 'rshp');
define('APP_PHP_VERSION_REQUIRED', '8.3.16');

// Helper flash message sederhana
if (!function_exists('set_flash')) {
	function set_flash(string $type, string $message): void {
		$_SESSION['flash'][] = ['type' => $type, 'message' => $message];
	}
}
if (!function_exists('get_flashes')) {
	function get_flashes(): array {
		$flashes = $_SESSION['flash'] ?? [];
		unset($_SESSION['flash']);
		return $flashes;
	}
}

// Helper sanitasi output
if (!function_exists('e')) {
	function e(?string $value): string {
		return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
	}
}

// Helper base path untuk include
if (!defined('BASE_PATH')) {
	define('BASE_PATH', dirname(__DIR__));
}

// URL helper sederhana (asumsi Laragon di http://localhost/rshp/public/)
if (!function_exists('base_url')) {
	function base_url(string $path = ''): string {
		$base = '/rshp/public/index.php';
		if ($path !== '') {
			return $base . $path;
		}
		return $base;
	}
}


