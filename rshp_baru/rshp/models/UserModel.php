<?php
// Model User: operasi CRUD user dan pencarian by email/id.
// Gunakan prepared statements untuk keamanan.

declare(strict_types=1);

class UserModel {
	private PDO $pdo;

	/** Konstruktor: terima instance PDO untuk koneksi. */
	public function __construct(PDO $pdo) {
		$this->pdo = $pdo;
	}

	/** Cari user berdasarkan email. */
	public function findByEmail(string $email): ?array {
		$sql = "SELECT * FROM users WHERE email = ?";
		$stmt = $this->pdo->prepare($sql);
		$stmt->execute([$email]);
		$row = $stmt->fetch();
		return $row ?: null;
	}

	/** Cari user berdasarkan id. */
	public function findById(int $id): ?array {
		$sql = "SELECT * FROM users WHERE id = ?";
		$stmt = $this->pdo->prepare($sql);
		$stmt->execute([$id]);
		$row = $stmt->fetch();
		return $row ?: null;
	}

	/** Ambil semua user. */
	public function all(): array {
		$sql = "SELECT * FROM users ORDER BY id DESC";
		$stmt = $this->pdo->query($sql);
		return $stmt->fetchAll();
	}

	/** Buat user baru: nama, email, password (plain). */
	public function create(array $data): int {
		$name = trim($data['name'] ?? $data['nama'] ?? '');
		$email = trim($data['email'] ?? '');
		$passwordPlain = (string)($data['password'] ?? '');
		if ($name === '' || $email === '' || $passwordPlain === '') {
			throw new InvalidArgumentException('Nama, email, dan password wajib diisi.');
		}
		$hash = password_hash($passwordPlain, PASSWORD_DEFAULT);
		$sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
		$stmt = $this->pdo->prepare($sql);
		$stmt->execute([$name, $email, $hash]);
		return (int)$this->pdo->lastInsertId();
	}

	/** Update user: nama dan email. */
	public function update(int $id, array $data): bool {
		$name = trim($data['name'] ?? $data['nama'] ?? '');
		$email = trim($data['email'] ?? '');
		if ($name === '' || $email === '') {
			throw new InvalidArgumentException('Nama dan email wajib diisi.');
		}
		$sql = "UPDATE users SET name = ?, email = ? WHERE id = ?";
		$stmt = $this->pdo->prepare($sql);
		return $stmt->execute([$name, $email, $id]);
	}

	/** Reset password user menjadi '123456' (di-hash). */
	public function resetPassword(int $id): bool {
		$newHash = password_hash('123456', PASSWORD_DEFAULT);
		$sql = "UPDATE users SET password = ? WHERE id = ?";
		$stmt = $this->pdo->prepare($sql);
		return $stmt->execute([$newHash, $id]);
	}

	/** Hapus user. */
	public function delete(int $id): bool {
		$sql = "DELETE FROM users WHERE id = ?";
		$stmt = $this->pdo->prepare($sql);
		return $stmt->execute([$id]);
	}
}


