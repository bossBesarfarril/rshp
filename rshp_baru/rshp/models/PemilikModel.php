<?php
// Model Pemilik: mengelola data pemilik hewan.
// Fokus list dasar untuk tampilan.

declare(strict_types=1);

class PemilikModel {
	private PDO $pdo;

	public function __construct(PDO $pdo) {
		$this->pdo = $pdo;
	}

	/** Ambil semua pemilik. */
	public function all(): array {
		$sql = "SELECT * FROM pemilik ORDER BY id DESC";
		$stmt = $this->pdo->query($sql);
		return $stmt->fetchAll();
	}
}


