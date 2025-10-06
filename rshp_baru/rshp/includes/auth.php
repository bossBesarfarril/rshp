<?php
// Fungsi autentikasi sederhana: login, logout, cek sesi, reset password.
// Menggunakan password_hash dan password_verify.

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/../models/UserModel.php';

function isLoggedIn(): bool {
	return isset($_SESSION['user_id']) && is_numeric($_SESSION['user_id']);
}

function currentUserId(): ?int {
	return isLoggedIn() ? (int)$_SESSION['user_id'] : null;
}

function requireLogin(): void {
	if (!isLoggedIn()) {
		set_flash('warning', 'Silakan login terlebih dahulu.');
		header('Location: ' . base_url());
		exit;
	}
}

function login(string $email, string $password): bool {
	$pdo = getPDO();
	$userModel = new UserModel($pdo);

	$user = $userModel->findByEmail($email);
	if (!$user) {
		return false;
	}
	if (!password_verify($password, $user['password'])) {
		return false;
	}
	$_SESSION['user_id'] = (int)$user['id'];
	$_SESSION['user_email'] = $user['email'];
	$_SESSION['user_name'] = $user['name'] ?? $user['nama'] ?? 'User';
	return true;
}

function logout(): void {
	unset($_SESSION['user_id'], $_SESSION['user_email'], $_SESSION['user_name']);
	session_regenerate_id(true);
}

function resetPasswordFor(int $userId): bool {
	$pdo = getPDO();
	$userModel = new UserModel($pdo);
	return $userModel->resetPassword($userId);
}


