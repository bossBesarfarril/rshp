<?php
// Model Role: mengambil daftar role dan mendapatkan role by id.
// Sederhana sesuai kebutuhan.

declare(strict_types=1);

class RoleModel {
	private PDO $pdo;

	public function __construct(PDO $pdo) {
		$this->pdo = $pdo;
	}

	/** Ambil semua role. */
	public function all(): array {
		$sql = "SELECT * FROM roles ORDER BY id ASC";
		$stmt = $this->pdo->query($sql);
		return $stmt->fetchAll();
	}

	/** Ambil role by id. */
	public function findById(int $id): ?array {
		$sql = "SELECT * FROM roles WHERE id = ?";
		$stmt = $this->pdo->prepare($sql);
		$stmt->execute([$id]);
		$row = $stmt->fetch();
		return $row ?: null;
	}
}


