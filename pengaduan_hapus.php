<?php
include_once("config/koneksi.php");
include_once("config/auth.php");

cek_login();

$id      = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = (int)$_SESSION['user_id'];
$role    = $_SESSION['role'];

if ($id <= 0) {
    header("Location: pengaduan.php");
    exit;
}

$stmt = mysqli_prepare($koneksi, "SELECT user_id, status FROM pengaduan WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$pengaduan = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$pengaduan) {
    header("Location: pengaduan.php");
    exit;
}

$boleh_hapus = ($role === 'admin' || ((int)$pengaduan['user_id'] === $user_id && $pengaduan['status'] === 'Menunggu'));
if (!$boleh_hapus) {
    header("Location: pengaduan.php");
    exit;
}

$stmt_del = mysqli_prepare($koneksi, "DELETE FROM pengaduan WHERE id = ?");
mysqli_stmt_bind_param($stmt_del, "i", $id);
mysqli_stmt_execute($stmt_del);
mysqli_stmt_close($stmt_del);

header("Location: pengaduan.php?notif=hapus");
exit;
