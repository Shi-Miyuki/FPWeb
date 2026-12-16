CREATE DATABASE IF NOT EXISTS db_pengaduan;
USE db_pengaduan;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO users (nama, username, password, role) VALUES
('Admin Departemen TI', 'admin', '$2y$12$P.nl29ZhjvESt.wvP4dfduahYfLttMX4jgoA7NlciIqjm11rQ073a', 'admin'),
('Budi Santoso', 'budi', '$2y$12$A8jEh45NsPY7Zji8KuvA1.glemGFTwu8fODEWd0YpTBDQlJSPFBbi', 'user');

CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(60) NOT NULL UNIQUE,
    keterangan VARCHAR(150) NOT NULL DEFAULT ''
);

INSERT IGNORE INTO kategori (nama_kategori, keterangan) VALUES
('Laboratorium & Perangkat', 'Komputer lab, jaringan Wi-Fi, proyektor, dan perangkat praktikum'),
('Ruang Kelas & Gedung', 'AC ruang kelas IF, kursi, papan tulis, listrik, dan fasilitas gedung'),
('Akademik & Perkuliahan', 'Jadwal kuliah, FRS/KRS, praktikum, tugas akhir, dan nilai'),
('Layanan Administrasi', 'Pelayanan TU departemen, surat-menyurat, dan kemahasiswaan'),
('Lingkungan & Kebersihan', 'Area parkir, toilet, musholla, kebersihan, dan ketertiban gedung');

CREATE TABLE IF NOT EXISTS pengaduan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_tiket VARCHAR(20) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    kategori_id INT NOT NULL,
    judul VARCHAR(150) NOT NULL,
    isi TEXT NOT NULL,
    lokasi VARCHAR(120) NOT NULL DEFAULT '',
    status ENUM('Menunggu', 'Diproses', 'Selesai', 'Ditolak') NOT NULL DEFAULT 'Menunggu',
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS tanggapan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pengaduan_id INT NOT NULL,
    admin_id INT NOT NULL,
    isi_tanggapan TEXT NOT NULL,
    status_setelah ENUM('Menunggu', 'Diproses', 'Selesai', 'Ditolak') NOT NULL,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pengaduan_id) REFERENCES pengaduan(id) ON DELETE CASCADE,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT IGNORE INTO pengaduan (kode_tiket, user_id, kategori_id, judul, isi, lokasi, status)
SELECT 'ADU-2026-0001', u.id, k.id, 'PC Meja 7 Lab NCC Tidak Mau Booting', 'Saat praktikum pemrograman web tadi pagi, PC di meja 7 hanya menyala sebentar lalu mati lagi.', 'Lab NCC Lantai 3', 'Diproses'
FROM users u, kategori k
WHERE u.username = 'budi' AND k.nama_kategori = 'Laboratorium & Perangkat'
LIMIT 1;

INSERT IGNORE INTO pengaduan (kode_tiket, user_id, kategori_id, judul, isi, lokasi, status)
SELECT 'ADU-2026-0002', u.id, k.id, 'AC Ruang IF-105 Kurang Dingin', 'AC di ruang IF-105 hanya mengeluarkan angin dan terasa panas saat kelas siang penuh.', 'Ruang IF-105 Lantai 1', 'Menunggu'
FROM users u, kategori k
WHERE u.username = 'budi' AND k.nama_kategori = 'Ruang Kelas & Gedung'
LIMIT 1;

INSERT IGNORE INTO tanggapan (pengaduan_id, admin_id, isi_tanggapan, status_setelah)
SELECT p.id, u.id, 'Laporan sudah diterima, asisten lab dan teknisi dijadwalkan mengecek perangkat hari ini.', 'Diproses'
FROM pengaduan p, users u
WHERE p.kode_tiket = 'ADU-2026-0001' AND u.username = 'admin'
AND NOT EXISTS (SELECT 1 FROM tanggapan WHERE pengaduan_id = p.id)
LIMIT 1;
