<?php
// Model Rekam Medis: menampilkan ringkas rekam medis hewan.
// Fokus view dasar sesuai kebutuhan.

declare(strict_types=1);

class RekamMedisModel {
	private PDO $pdo;

	public function __construct(PDO $pdo) {
		$this->pdo = $pdo;
	}

	/** Ambil semua rekam medis singkat bergabung dengan data hewan. */
	public function all(): array {
		$sql = "SELECT rm.*, p.nama AS nama_hewan
		        FROM rekam_medis rm
		        LEFT JOIN pets p ON p.id = rm.pet_id
		        ORDER BY rm.id DESC";
		$stmt = $this->pdo->query($sql);
		return $stmt->fetchAll();
	}
}


