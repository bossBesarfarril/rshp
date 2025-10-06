<?php
// Front controller: routing aksi dan memuat view terkait.
// Mengelola login, logout, dashboard, users CRUD, list pemilik/hewan, rekam medis.

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/RoleModel.php';
require_once __DIR__ . '/../models/PemilikModel.php';
require_once __DIR__ . '/../models/PetModel.php';
require_once __DIR__ . '/../models/RekamMedisModel.php';
require_once __DIR__ . '/../models/KodeTindakanModel.php';

$action = $_GET['action'] ?? '';
$pdo = null;

try {
	$pdo = getPDO();
} catch (Throwable $e) {
	echo '<pre style="color:red">Kesalahan koneksi DB: ' . e($e->getMessage()) . '</pre>';
	exit;
}

// Redirect default: jika belum login -> login, jika sudah -> dashboard
if ($action === '') {
	if (!isLoggedIn()) {
		require_once __DIR__ . '/../views/auth/login.php';
		exit;
	}
	$action = 'dashboard';
}

// Routing sederhana berdasarkan action
switch ($action) {
	case 'login':
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$email = trim($_POST['email'] ?? '');
			$password = (string)($_POST['password'] ?? '');
			if ($email === '' || $password === '') {
				set_flash('danger', 'Email dan password wajib diisi.');
				header('Location: ' . base_url());
				exit;
			}
			if (login($email, $password)) {
				set_flash('success', 'Login berhasil.');
				header('Location: ' . base_url('?action=dashboard'));
				exit;
			}
			set_flash('danger', 'Email atau password salah.');
			header('Location: ' . base_url());
			exit;
		}
		// Jika GET, tampilkan form login
		require_once __DIR__ . '/../views/auth/login.php';
		break;

	case 'logout':
		logout();
		set_flash('success', 'Anda telah logout.');
		header('Location: ' . base_url());
		break;

	case 'dashboard':
		requireLogin();
		require_once __DIR__ . '/../views/dashboard.php';
		break;

	case 'users_list':
		requireLogin();
		$userModel = new UserModel($pdo);
		$users = $userModel->all();
		require_once __DIR__ . '/../views/users/list.php';
		break;

	case 'users_create':
		requireLogin();
		$userModel = new UserModel($pdo);
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			try {
				$userModel->create([
					'name' => trim($_POST['name'] ?? ''),
					'email' => trim($_POST['email'] ?? ''),
					'password' => (string)($_POST['password'] ?? ''),
				]);
				set_flash('success', 'User berhasil ditambahkan.');
				header('Location: ' . base_url('?action=users_list'));
				exit;
			} catch (Throwable $e) {
				set_flash('danger', 'Gagal menambahkan user: ' . $e->getMessage());
			}
		}
		require_once __DIR__ . '/../views/users/create.php';
		break;

	case 'users_edit':
		requireLogin();
		$userModel = new UserModel($pdo);
		$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
		$user = $id > 0 ? $userModel->findById($id) : null;
		if (!$user) {
			set_flash('danger', 'User tidak ditemukan.');
			header('Location: ' . base_url('?action=users_list'));
			exit;
		}
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			try {
				$userModel->update($id, [
					'name' => trim($_POST['name'] ?? ''),
					'email' => trim($_POST['email'] ?? ''),
				]);
				set_flash('success', 'User berhasil diperbarui.');
				header('Location: ' . base_url('?action=users_list'));
				exit;
			} catch (Throwable $e) {
				set_flash('danger', 'Gagal memperbarui user: ' . $e->getMessage());
			}
		}
		require_once __DIR__ . '/../views/users/edit.php';
		break;

	case 'users_delete':
		requireLogin();
		$userModel = new UserModel($pdo);
		$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
		if ($id > 0) {
			try {
				$userModel->delete($id);
				set_flash('success', 'User berhasil dihapus.');
			} catch (Throwable $e) {
				set_flash('danger', 'Gagal menghapus user: ' . $e->getMessage());
			}
		}
		header('Location: ' . base_url('?action=users_list'));
		break;

	case 'reset_password':
		requireLogin();
		$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
		if ($id > 0) {
			if (resetPasswordFor($id)) {
				set_flash('success', 'Password direset ke 123456.');
			} else {
				set_flash('danger', 'Gagal reset password.');
			}
		}
		header('Location: ' . base_url('?action=users_list'));
		break;

	case 'pemilik_list':
		requireLogin();
		$pemilikModel = new PemilikModel($pdo);
		try {
			$pemilik = $pemilikModel->all();
		} catch (Throwable $e) {
			$pemilik = [];
			set_flash('danger', 'Gagal mengambil data pemilik: ' . $e->getMessage());
		}
		require_once __DIR__ . '/../views/pemilik/list.php';
		break;

	case 'pet_list':
		requireLogin();
		$petModel = new PetModel($pdo);
		try {
			$pets = $petModel->all();
		} catch (Throwable $e) {
			$pets = [];
			set_flash('danger', 'Gagal mengambil data hewan: ' . $e->getMessage());
		}
		require_once __DIR__ . '/../views/pet/list.php';
		break;

	case 'rekam_view':
		requireLogin();
		$rekamModel = new RekamMedisModel($pdo);
		try {
			$rekams = $rekamModel->all();
		} catch (Throwable $e) {
			$rekams = [];
			set_flash('danger', 'Gagal mengambil data rekam medis: ' . $e->getMessage());
		}
		require_once __DIR__ . '/../views/rekam_medis/view.php';
		break;

	default:
		http_response_code(404);
		echo '<!doctype html><html><body><h1>404</h1><p>Aksi tidak ditemukan.</p></body></html>';
		break;
}


