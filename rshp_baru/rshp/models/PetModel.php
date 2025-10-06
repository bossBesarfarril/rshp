<?php
// Model Hewan Peliharaan: data hewan milik pemilik.
// Fokus list dasar untuk tampilan.

declare(strict_types=1);

class PetModel {
	private PDO $pdo;

	public function __construct(PDO $pdo) {
		$this->pdo = $pdo;
	}

	/** Ambil semua hewan beserta nama pemilik jika ada. */
	public function all(): array {
		$sql = "SELECT p.*, pm.nama AS pemilik_nama
		        FROM pets p
		        LEFT JOIN pemilik pm ON pm.id = p.pemilik_id
		        ORDER BY p.id DESC";
		$stmt = $this->pdo->query($sql);
		return $stmt->fetchAll();
	}
}


