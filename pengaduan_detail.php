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

$stmt = mysqli_prepare($koneksi, "SELECT p.*, k.nama_kategori, u.nama AS pelapor
    FROM pengaduan p
    JOIN kategori k ON p.kategori_id = k.id
    JOIN users u ON p.user_id = u.id
    WHERE p.id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$pengaduan = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$pengaduan) {
    die("Data pengaduan tidak ditemukan.");
}

if ($role !== 'admin' && (int)$pengaduan['user_id'] !== $user_id) {
    header("Location: pengaduan.php");
    exit;
}

$error = "";
$sukses = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $role === 'admin') {
    $isi_tanggapan  = trim($_POST['isi_tanggapan'] ?? '');
    $status_setelah = $_POST['status_setelah'] ?? 'Menunggu';

    if ($isi_tanggapan === '' || !in_array($status_setelah, semua_status(), true)) {
        $error = "Isi tanggapan dan status wajib diisi.";
    } else {
        $stmt_t = mysqli_prepare($koneksi, "INSERT INTO tanggapan (pengaduan_id, admin_id, isi_tanggapan, status_setelah) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt_t, "iiss", $id, $user_id, $isi_tanggapan, $status_setelah);
        $ok_t = mysqli_stmt_execute($stmt_t);
        mysqli_stmt_close($stmt_t);

        $stmt_u = mysqli_prepare($koneksi, "UPDATE pengaduan SET status = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt_u, "si", $status_setelah, $id);
        $ok_u = mysqli_stmt_execute($stmt_u);
        mysqli_stmt_close($stmt_u);

        if ($ok_t && $ok_u) {
            $pengaduan['status'] = $status_setelah;
            $sukses = "Tanggapan dan status tindak lanjut berhasil disimpan.";
        } else {
            $error = "Gagal menyimpan tanggapan.";
        }
    }
}

$stmt_riwayat = mysqli_prepare($koneksi, "SELECT t.*, u.nama AS nama_admin
    FROM tanggapan t
    JOIN users u ON t.admin_id = u.id
    WHERE t.pengaduan_id = ?
    ORDER BY t.id DESC");
mysqli_stmt_bind_param($stmt_riwayat, "i", $id);
mysqli_stmt_execute($stmt_riwayat);
$res_riwayat = mysqli_stmt_get_result($stmt_riwayat);
$riwayat_tanggapan = [];
while ($r = mysqli_fetch_assoc($res_riwayat)) {
    $riwayat_tanggapan[] = $r;
}
mysqli_stmt_close($stmt_riwayat);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengaduan | LAPOR TC ITS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include("includes/navbar.php"); ?>

    <div class="container pb-5">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card card-hangat mb-4">
                    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <code class="me-2"><?php echo htmlspecialchars($pengaduan['kode_tiket']); ?></code>
                            <span class="badge <?php echo badge_status($pengaduan['status']); ?>"><?php echo htmlspecialchars($pengaduan['status']); ?></span>
                        </div>
                        <a href="pengaduan.php" class="btn btn-sm btn-outline-secondary">Kembali</a>
                    </div>
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-2"><?php echo htmlspecialchars($pengaduan['judul']); ?></h4>
                        <div class="small text-muted mb-3">
                            <span>Kategori: <span class="badge badge-kategori"><?php echo htmlspecialchars($pengaduan['nama_kategori']); ?></span></span>
                            <span class="mx-2">|</span>
                            <span>Pelapor: <strong><?php echo htmlspecialchars($pengaduan['pelapor']); ?></strong></span>
                            <span class="mx-2">|</span>
                            <span><?php echo date('d/m/Y H:i', strtotime($pengaduan['dibuat_pada'])); ?></span>
                        </div>

                        <?php if ($pengaduan['lokasi'] !== '') : ?>
                            <div class="mb-3 small">
                                <strong>Lokasi:</strong> <?php echo htmlspecialchars($pengaduan['lokasi']); ?>
                            </div>
                        <?php endif; ?>

                        <div class="p-3 rounded bg-light border">
                            <?php echo nl2br(htmlspecialchars($pengaduan['isi'])); ?>
                        </div>
                    </div>
                </div>

                <div class="card card-hangat">
                    <div class="card-header py-3">
                        <h5 class="mb-0 fw-semibold">Riwayat Tanggapan</h5>
                    </div>
                    <div class="card-body p-4">
                        <?php if (empty($riwayat_tanggapan)) : ?>
                            <p class="text-muted mb-0">Belum ada tanggapan dari petugas.</p>
                        <?php else : ?>
                            <div class="d-flex flex-column gap-3">
                                <?php foreach ($riwayat_tanggapan as $t) : ?>
                                    <div class="kotak-tanggapan">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <strong class="small"><?php echo htmlspecialchars($t['nama_admin']); ?></strong>
                                            <span class="badge <?php echo badge_status($t['status_setelah']); ?>"><?php echo htmlspecialchars($t['status_setelah']); ?></span>
                                        </div>
                                        <div class="small text-muted mb-2"><?php echo date('d/m/Y H:i', strtotime($t['dibuat_pada'])); ?></div>
                                        <div><?php echo nl2br(htmlspecialchars($t['isi_tanggapan'])); ?></div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <?php if ($role === 'admin') : ?>
                <div class="col-lg-5">
                    <div class="card card-hangat">
                        <div class="card-header py-3">
                            <h5 class="mb-0 fw-semibold">Tindak Lanjut &amp; Tanggapan</h5>
                        </div>
                        <div class="card-body p-4">
                            <?php if ($error !== '') : ?>
                                <div class="alert alert-danger py-2 small"><?php echo htmlspecialchars($error); ?></div>
                            <?php elseif ($sukses !== '') : ?>
                                <div class="alert alert-success py-2 small"><?php echo htmlspecialchars($sukses); ?></div>
                            <?php endif; ?>

                            <form method="POST">
                                <div class="mb-3">
                                    <label for="status_setelah" class="form-label">Status Tindak Lanjut</label>
                                    <select class="form-select" id="status_setelah" name="status_setelah" required>
                                        <?php foreach (semua_status() as $st) : ?>
                                            <option value="<?php echo $st; ?>" <?php echo $pengaduan['status'] === $st ? 'selected' : ''; ?>>
                                                <?php echo $st; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="isi_tanggapan" class="form-label">Isi Tanggapan</label>
                                    <textarea class="form-control" id="isi_tanggapan" name="isi_tanggapan" rows="4" placeholder="Tulis hasil pengecekan atau tanggapan..." required></textarea>
                                </div>

                                <button type="submit" class="btn btn-utama w-100">Simpan Tanggapan</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/script.js"></script>
</body>
</html>
