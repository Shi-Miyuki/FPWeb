<?php
include_once("config/koneksi.php");
include_once("config/auth.php");

cek_login();

$kategori_list = ambil_kategori($koneksi);
$error         = "";
$judul         = "";
$lokasi        = "";
$isi           = "";
$kategori_id   = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id     = (int)$_SESSION['user_id'];
    $kategori_id = (int)($_POST['kategori_id'] ?? 0);
    $judul       = trim($_POST['judul'] ?? '');
    $lokasi      = trim($_POST['lokasi'] ?? '');
    $isi         = trim($_POST['isi'] ?? '');

    if ($kategori_id <= 0 || $judul === '' || $isi === '') {
        $error = "Kategori, judul, dan isi pengaduan wajib diisi.";
    } elseif (strlen($judul) < 5) {
        $error = "Judul pengaduan minimal 5 karakter.";
    } elseif (strlen($isi) < 15) {
        $error = "Isi pengaduan minimal 15 karakter.";
    } else {
        $row = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COALESCE(MAX(id), 0) + 1 AS urut FROM pengaduan"));
        $kode_tiket = sprintf("ADU-%s-%04d", date("Y"), (int)$row['urut']);

        $stmt = mysqli_prepare($koneksi, "INSERT INTO pengaduan (kode_tiket, user_id, kategori_id, judul, isi, lokasi) VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "siisss", $kode_tiket, $user_id, $kategori_id, $judul, $isi, $lokasi);
        $berhasil = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if ($berhasil) {
            header("Location: pengaduan.php?notif=tambah");
            exit;
        } else {
            $error = "Gagal mengirim pengaduan.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pengaduan | LAPOR TC ITS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include("includes/navbar.php"); ?>

    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card card-hangat">
                    <div class="card-header py-3">
                        <h4 class="mb-0 fw-semibold">Buat Pengaduan Baru</h4>
                    </div>
                    <div class="card-body p-4">
                        <?php if ($error !== '') : ?>
                            <div class="alert alert-danger py-2 small"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>

                        <div id="jsErrorPengaduan" class="alert alert-danger py-2 small d-none"></div>

                        <form method="POST" id="formPengaduan">
                            <div class="mb-3">
                                <label for="judul" class="form-label">Judul Pengaduan</label>
                                <input type="text" class="form-control" id="judul" name="judul" value="<?php echo htmlspecialchars($judul); ?>" placeholder="Ringkasan keluhan atau aspirasi" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="kategori_id" class="form-label">Kategori</label>
                                    <select class="form-select" id="kategori_id" name="kategori_id" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        <?php foreach ($kategori_list as $k) : ?>
                                            <option value="<?php echo (int)$k['id']; ?>" <?php echo $kategori_id === (int)$k['id'] ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($k['nama_kategori']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="lokasi" class="form-label">Lokasi Kejadian</label>
                                    <input type="text" class="form-control" id="lokasi" name="lokasi" value="<?php echo htmlspecialchars($lokasi); ?>" placeholder="Opsional, misal: Ruang IF-105, Lab NCC">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="isi" class="form-label">Isi Pengaduan</label>
                                <textarea class="form-control" id="isi" name="isi" rows="5" placeholder="Jelaskan kronologi atau detail pengaduan..." required><?php echo htmlspecialchars($isi); ?></textarea>
                                <div class="form-text d-flex justify-content-between">
                                    <span>Minimal 15 karakter</span>
                                    <span id="hitungKarakter">0 karakter</span>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-utama">Kirim Pengaduan</button>
                                <a href="pengaduan.php" class="btn btn-outline-secondary">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/script.js"></script>
</body>
</html>
