<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function cek_login($hanya_admin = false) {
    if (empty($_SESSION['user_id'])) {
        header("Location: login.php?pesan=belum_login");
        exit;
    }

    if ($hanya_admin && ($_SESSION['role'] ?? '') !== 'admin') {
        header("Location: dashboard.php?pesan=akses_ditolak");
        exit;
    }
}

function badge_status($status) {
    if ($status === 'Diproses') {
        return 'badge-diproses';
    }
    if ($status === 'Selesai') {
        return 'badge-selesai';
    }
    if ($status === 'Ditolak') {
        return 'badge-ditolak';
    }
    return 'badge-menunggu';
}

function semua_status() {
    return ['Menunggu', 'Diproses', 'Selesai', 'Ditolak'];
}

function ambil_kategori($koneksi) {
    $data = [];
    $q = mysqli_query($koneksi, "SELECT id, nama_kategori, keterangan FROM kategori ORDER BY nama_kategori ASC");
    while ($row = mysqli_fetch_assoc($q)) {
        $data[] = $row;
    }
    return $data;
}
