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

$stmt = mysqli_prepare($koneksi, "SELECT * FROM pengaduan WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$pengaduan = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$pengaduan) {
    die("Data pengaduan tidak ditemukan.");
}

$boleh_edit = ($role === 'admin' || ((int)$pengaduan['user_id'] === $user_id && $pengaduan['status'] === 'Menunggu'));
if (!$boleh_edit) {
    header("Location: pengaduan.php");
    exit;
}

$kategori_list = ambil_kategori($koneksi);
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul       = trim($_POST['judul'] ?? '');
    $kategori_id = (int)($_POST['kategori_id'] ?? 0);
    $lokasi      = trim($_POST['lokasi'] ?? '');
    $isi         = trim($_POST['isi'] ?? '');
    $status      = $pengaduan['status'];

    if ($role === 'admin' && isset($_POST['status']) && in_array($_POST['status'], semua_status(), true)) {
        $status = $_POST['status'];
    }

    if ($kategori_id <= 0 || $judul === '' || $isi === '') {
        $error = "Kategori, judul, dan isi pengaduan wajib diisi.";
    } elseif (strlen($judul) < 5) {
        $error = "Judul pengaduan minimal 5 karakter.";
    } elseif (strlen($isi) < 15) {
        $error = "Isi pengaduan minimal 15 karakter.";
    } else {
        $stmt_up = mysqli_prepare($koneksi, "UPDATE pengaduan SET kategori_id = ?, judul = ?, isi = ?, lokasi = ?, status = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt_up, "issssi", $kategori_id, $judul, $isi, $lokasi, $status, $id);
        $berhasil = mysqli_stmt_execute($stmt_up);
        mysqli_stmt_close($stmt_up);

        if ($berhasil) {
            header("Location: pengaduan.php?notif=edit");
            exit;
        } else {
            $error = "Gagal menyimpan perubahan.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengaduan | LAPOR TC ITS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include("includes/navbar.php"); ?>

    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card card-hangat">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h4 class="mb-0 fw-semibold">Edit Pengaduan</h4>
                        <code><?php echo htmlspecialchars($pengaduan['kode_tiket']); ?></code>
                    </div>
                    <div class="card-body p-4">
                        <?php if ($error !== '') : ?>
                            <div class="alert alert-danger py-2 small"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>

                        <div id="jsErrorPengaduan" class="alert alert-danger py-2 small d-none"></div>

                        <form method="POST" id="formPengaduan">
                            <div class="mb-3">
                                <label for="judul" class="form-label">Judul Pengaduan</label>
                                <input type="text" class="form-control" id="judul" name="judul" value="<?php echo htmlspecialchars($pengaduan['judul']); ?>" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="kategori_id" class="form-label">Kategori</label>
                                    <select class="form-select" id="kategori_id" name="kategori_id" required>
                                        <?php foreach ($kategori_list as $k) : ?>
                                            <option value="<?php echo (int)$k['id']; ?>" <?php echo (int)$pengaduan['kategori_id'] === (int)$k['id'] ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($k['nama_kategori']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="lokasi" class="form-label">Lokasi Kejadian</label>
                                    <input type="text" class="form-control" id="lokasi" name="lokasi" value="<?php echo htmlspecialchars($pengaduan['lokasi']); ?>">
                                </div>
                            </div>

                            <?php if ($role === 'admin') : ?>
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" name="status">
                                        <?php foreach (semua_status() as $st) : ?>
                                            <option value="<?php echo $st; ?>" <?php echo $pengaduan['status'] === $st ? 'selected' : ''; ?>>
                                                <?php echo $st; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            <?php endif; ?>

                            <div class="mb-3">
                                <label for="isi" class="form-label">Isi Pengaduan</label>
                                <textarea class="form-control" id="isi" name="isi" rows="5" required><?php echo htmlspecialchars($pengaduan['isi']); ?></textarea>
                                <div class="form-text d-flex justify-content-between">
                                    <span>Minimal 15 karakter</span>
                                    <span id="hitungKarakter">0 karakter</span>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-utama">Simpan Perubahan</button>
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
