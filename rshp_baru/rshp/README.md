# rshp - Sistem Rekam Medis Hewan (PHP)

Aplikasi sederhana untuk mengelola user, pemilik, hewan, dan rekam medis klinik hewan. Dibuat untuk berjalan di Laragon (Windows) / Apache + MySQL (MariaDB kompatibel).

## Fitur
- Login sesi dengan `password_hash` / `password_verify`
- CRUD User (buat, edit, hapus, reset password)
- Daftar Pemilik, Hewan, dan Rekam Medis (read-only ringkas)
- UI Bootstrap 5 via CDN
- PDO + prepared statements

## Persyaratan
- PHP 8.3.16
- MySQL/MariaDB
- Laragon (disarankan di Windows)

## Instalasi Singkat
1. Salin folder `rshp` ke `C:\laragon\www\rshp` (atau `laragon\www` Anda).
2. Start Laragon, jalankan Apache & MySQL.
3. Import database `kuliah_wf_2025` menggunakan phpMyAdmin atau CLI:
   - phpMyAdmin: Import file SQL yang disediakan (rujuk file SQL yang diunggah).
   - CLI: `mysql -u root < C:\path\to\kuliah_wf_2025.sql`
4. Cek kredensial DB di `rshp/includes/config.php` (default user `root`, password kosong).
5. Buka `http://localhost/rshp/public/index.php`.
6. Login:
   - Default: admin `admin@mail.com` dengan password `123456` (bila ada sesuai dump), atau
   - Gunakan akun admin yang sudah ada di dump SQL.
   - Jika tidak tahu password, akses menu Users dan klik Reset PW pada user admin untuk set ke `123456`.

## Catatan Skema
Aplikasi mengasumsikan tabel umum:
- `users(id, name, email, password, ...)`
- `roles(id, name)`
- `pemilik(id, nama, alamat, telp, ...)`
- `pets(id, pemilik_id, nama, jenis, ras, gender, ...)`
- `rekam_medis(id, pet_id, tanggal, keluhan, diagnosis, tindakan_kode, ...)`
- `kode_tindakan(kode, nama, biaya, ...)`

Jika dump Anda menggunakan nama kolom berbeda, sesuaikan query di folder `models/`.

## Keamanan
- Semua query memakai prepared statements.
- Output disanitasi dengan `htmlspecialchars`.
- Reset password mengatur password ke literal `123456` (di-hash).

## Struktur
- `public/index.php`: router sederhana
- `includes/`: config, koneksi, auth, header/footer
- `models/`: akses database
- `views/`: tampilan Bootstrap

## Lisensi
Untuk penggunaan edukasi/praktik.
