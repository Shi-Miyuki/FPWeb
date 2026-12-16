# Laporan Tugas Akhir Pemrograman Web
Topik 9: Complaint Management (Sistem Pengaduan dan Aspirasi Departemen Teknik Informatika ITS)

## 1. Gambaran Umum Aplikasi
Aplikasi ini dibuat sebagai sistem pengaduan dan aspirasi sederhana bernama **LAPOR TC ITS** untuk lingkungan Departemen Teknik Informatika ITS. Mahasiswa dapat menyampaikan keluhan atau aspirasi terkait laboratorium, ruang kelas, perkuliahan, maupun layanan administrasi departemen, serta memantau status penanganannya. Di sisi pengelola, admin departemen dapat menindaklanjuti setiap laporan masuk dengan memberikan tanggapan dan memperbarui status hingga selesai.

## 2. Teknologi yang Digunakan
- **Front End**: HTML5, CSS (`assets/style.css`), Bootstrap 5.3, dan JavaScript (`assets/script.js`).
- **Back End**: PHP Native dengan ekstensi MySQLi dan prepared statement.
- **Database**: MySQL (`db_pengaduan`).

## 3. Rancangan Database
Database `db_pengaduan` terdiri dari empat tabel utama yang saling terhubung:
1. `users`: menyimpan data akun (`id`, `nama`, `username`, `password`, `role`, `dibuat_pada`). Password disimpan dalam bentuk hash menggunakan `password_hash()`.
2. `kategori`: menyimpan daftar kategori pengaduan (`id`, `nama_kategori`, `keterangan`).
3. `pengaduan`: menyimpan data laporan (`id`, `kode_tiket`, `user_id`, `kategori_id`, `judul`, `isi`, `lokasi`, `status`, `dibuat_pada`, `diperbarui_pada`).
4. `tanggapan`: menyimpan riwayat tanggapan admin beserta status tindak lanjut (`id`, `pengaduan_id`, `admin_id`, `isi_tanggapan`, `status_setelah`, `dibuat_pada`).

## 4. Daftar Halaman dan Fungsi
- `index.php`: halaman depan sebelum login dengan 2 panel (panel sambutan di atas dan panel ringkasan status serta daftar laporan terbaru saat di-scroll ke bawah).
- `login.php` & `register.php`: halaman masuk dan pendaftaran akun mahasiswa/pelapor dengan verifikasi `password_verify()` serta validasi JavaScript.
- `logout.php`: menghapus session pengguna saat keluar.
- `dashboard.php`: menampilkan ringkasan jumlah pengaduan (`Total`, `Menunggu`, `Diproses`, `Selesai`) dan daftar pengaduan terbaru dari database.
- `pengaduan.php`: menampilkan daftar pengaduan lengkap dengan pencarian kata kunci, filter kategori, dan filter status.
- `pengaduan_tambah.php`: form pengiriman pengaduan baru dengan kode tiket otomatis (`ADU-TAHUN-XXXX`) dan penghitung karakter JavaScript.
- `pengaduan_detail.php`: menampilkan rincian laporan, riwayat tanggapan, serta form tindak lanjut dan perubahan status khusus admin.
- `pengaduan_edit.php` & `pengaduan_hapus.php`: mengubah dan menghapus data pengaduan (dengan dialog konfirmasi JavaScript).
- `kategori.php`: halaman khusus admin untuk menambah, mengubah, dan menghapus kategori pengaduan.

## 5. Validasi dan Keamanan
- Seluruh query berparameter menggunakan `mysqli_prepare()` dan `mysqli_stmt_bind_param()` untuk mencegah SQL injection.
- Output teks ke halaman HTML diamankan dengan `htmlspecialchars()`.
- Halaman internal dijaga melalui fungsi `cek_login()` di `config/auth.php` sehingga hanya pengguna terautentikasi dan role yang berhak yang dapat mengakses fitur tertentu.
- Validasi sisi klien diterapkan pada `assets/script.js` (panjang password, kecocokan konfirmasi password, panjang judul dan isi pengaduan, toggle tampilkan password, serta konfirmasi hapus).

## 6. Pembagian Pengerjaan
- **Dikerjakan Sendiri:** Pemilihan topik (Complaint Management), penentuan alur fitur, pemilihan referensi warna, penyiapan database MySQL lokal, pengujian aplikasi di browser, pengambilan screenshot, dan video demonstrasi.
- **Dibantu AI:** Penyusunan kode aplikasi (PHP, SQL, CSS, JavaScript) dan draf dokumentasi berdasarkan rancangan serta spesifikasi yang ditentukan.
