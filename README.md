# LAPOR TC ITS (Complaint Management Departemen Teknik Informatika ITS)

Aplikasi web sederhana untuk mengelola pengaduan dan aspirasi di lingkungan Departemen Teknik Informatika ITS menggunakan PHP Native, MySQLi, Bootstrap 5, CSS, dan JavaScript.

## Fitur Utama
- Autentikasi pengguna (daftar akun, login, dan logout) dengan `password_hash()` dan `password_verify()`.
- Pembagian peran antara Admin (petugas) dan Pelapor (user).
- Dashboard publik sederhana sebelum login (`index.php`) dan dashboard pengguna setelah login (`dashboard.php`).
- CRUD data pengaduan (buat, lihat detail, ubah, dan hapus).
- Pencarian dan filter pengaduan berdasarkan kata kunci, kategori, dan status.
- Tanggapan petugas dan pembaruan status tindak lanjut pada halaman detail pengaduan.
- CRUD kategori pengaduan khusus admin.
- Validasi form dan interaksi menggunakan JavaScript (`assets/script.js`).

## Struktur Folder
- `assets/` — File CSS dan JavaScript (`style.css`, `script.js`)
- `config/` — Koneksi database dan proteksi session (`koneksi.php`, `auth.php`)
- `includes/` — Komponen tampilan bersama (`navbar.php`)
- Folder utama — Halaman aplikasi (`index.php`, `login.php`, `register.php`, `logout.php`, `dashboard.php`, `pengaduan.php`, `pengaduan_tambah.php`, `pengaduan_detail.php`, `pengaduan_edit.php`, `pengaduan_hapus.php`, `kategori.php`), `database.sql`, `README.md`, dan `LAPORAN.md`

## Kebutuhan Sistem
- PHP 8.x dengan ekstensi `mysqli`
- MySQL / MariaDB (XAMPP, Laragon, atau MySQL Server)
- Browser web

## Petunjuk Instalasi
1. Salin folder `Final Project` ke direktori server web (misalnya `htdocs` jika memakai XAMPP), atau jalankan langsung dengan built-in server PHP.
2. Buka `config/koneksi.php` dan sesuaikan `$host`, `$user`, dan `$pass` dengan konfigurasi MySQL di komputer Anda.
3. Import file `database.sql` ke MySQL (atau langsung jalankan aplikasi karena `config/koneksi.php` sudah menyiapkan database `db_pengaduan`, tabel, dan data contoh secara otomatis saat pertama kali dibuka).
4. Jalankan server lokal dari folder project:
   ```bash
   php -S localhost:8000
   ```
5. Buka browser dan akses `http://localhost:8000`.

## Akun Contoh
- Admin Departemen: username `admin`, password `admin123`
- Mahasiswa: username `budi`, password `budi123`

## Petunjuk Penggunaan Singkat
1. Masuk menggunakan akun contoh atau daftar akun baru melalui menu **Daftar di sini**.
2. Untuk pelapor, buka **Buat Pengaduan** untuk mengirim keluhan, lalu pantau tanggapan petugas di menu **Daftar Pengaduan** -> **Detail**. Pengaduan berstatus `Menunggu` masih dapat diubah atau dihapus oleh pelapor.
3. Untuk admin, buka halaman **Detail** pada pengaduan yang masuk untuk menulis tanggapan dan mengubah status tindak lanjut, atau buka menu **Kategori** untuk menambah dan mengelola kategori pengaduan.
