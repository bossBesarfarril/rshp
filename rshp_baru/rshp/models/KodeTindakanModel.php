<?php
// Model Kode Tindakan: daftar kode tindakan/layanan klinik.
// Dipakai untuk referensi jika diperlukan.

declare(strict_types=1);

class KodeTindakanModel {
	private PDO $pdo;

	public function __construct(PDO $pdo) {
		$this->pdo = $pdo;
	}

	/** Ambil semua kode tindakan. */
	public function all(): array {
		$sql = "SELECT * FROM kode_tindakan ORDER BY kode ASC";
		$stmt = $this->pdo->query($sql);
		return $stmt->fetchAll();
	}
}


