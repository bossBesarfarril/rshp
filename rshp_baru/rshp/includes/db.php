<?php
// Koneksi PDO singleton. Semua query wajib prepared statements.
// Kegagalan koneksi melempar Exception dengan pesan Bahasa Indonesia.

declare(strict_types=1);
require_once __DIR__ . '/config.php';

function getPDO(): PDO {
	static $pdo = null;
	if ($pdo instanceof PDO) {
		return $pdo;
	}

	$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
	$options = [
		PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
		PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
		PDO::ATTR_EMULATE_PREPARES => false,
	];

	try {
		$pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
	} catch (PDOException $e) {
		throw new RuntimeException('Gagal koneksi database: ' . $e->getMessage());
	}

	return $pdo;
}


