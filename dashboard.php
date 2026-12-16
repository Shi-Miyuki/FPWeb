<?php
include_once("config/koneksi.php");
include_once("config/auth.php");

cek_login();

$user_id = (int)$_SESSION['user_id'];
$role    = $_SESSION['role'];
$pesan   = $_GET['pesan'] ?? '';

if ($role === 'admin') {
    $stat_sql = "SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN status = 'Menunggu' THEN 1 ELSE 0 END) AS menunggu,
        SUM(CASE WHEN status = 'Diproses' THEN 1 ELSE 0 END) AS diproses,
        SUM(CASE WHEN status = 'Selesai' THEN 1 ELSE 0 END) AS selesai
        FROM pengaduan";
    $stat = mysqli_fetch_assoc(mysqli_query($koneksi, $stat_sql));

    $q_terbaru = mysqli_query($koneksi, "SELECT p.id, p.kode_tiket, p.judul, p.status, p.dibuat_pada, k.nama_kategori, u.nama AS pelapor
        FROM pengaduan p
        JOIN kategori k ON p.kategori_id = k.id
        JOIN users u ON p.user_id = u.id
        ORDER BY p.id DESC LIMIT 5");
} else {
    $stmt_stat = mysqli_prepare($koneksi, "SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN status = 'Menunggu' THEN 1 ELSE 0 END) AS menunggu,
        SUM(CASE WHEN status = 'Diproses' THEN 1 ELSE 0 END) AS diproses,
        SUM(CASE WHEN status = 'Selesai' THEN 1 ELSE 0 END) AS selesai
        FROM pengaduan WHERE user_id = ?");
    mysqli_stmt_bind_param($stmt_stat, "i", $user_id);
    mysqli_stmt_execute($stmt_stat);
    $stat = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_stat));
    mysqli_stmt_close($stmt_stat);

    $stmt_terbaru = mysqli_prepare($koneksi, "SELECT p.id, p.kode_tiket, p.judul, p.status, p.dibuat_pada, k.nama_kategori, u.nama AS pelapor
        FROM pengaduan p
        JOIN kategori k ON p.kategori_id = k.id
        JOIN users u ON p.user_id = u.id
        WHERE p.user_id = ?
        ORDER BY p.id DESC LIMIT 5");
    mysqli_stmt_bind_param($stmt_terbaru, "i", $user_id);
    mysqli_stmt_execute($stmt_terbaru);
    $q_terbaru = mysqli_stmt_get_result($stmt_terbaru);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | LAPOR TC ITS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include("includes/navbar.php"); ?>

    <div class="container pb-5">
        <?php if ($pesan === 'akses_ditolak') : ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                Halaman tersebut hanya bisa diakses oleh admin.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card card-hangat mb-4">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3 p-4">
                <div>
                    <h4 class="fw-bold mb-1">Selamat datang, <?php echo htmlspecialchars($_SESSION['nama']); ?></h4>
                    <p class="text-muted mb-0">
                        <?php if ($role === 'admin') : ?>
                            Kelola laporan masuk, berikan tanggapan, dan perbarui status tindak lanjut di Departemen Teknik Informatika ITS.
                        <?php else : ?>
                            Sampaikan keluhan atau aspirasi terkait fasilitas dan perkuliahan di Teknik Informatika ITS.
                        <?php endif; ?>
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="pengaduan_tambah.php" class="btn btn-utama">+ Buat Pengaduan</a>
                    <a href="pengaduan.php" class="btn btn-gelap">Lihat Semua</a>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="card card-hangat stat-card stat-gelap">
                    <div class="card-body">
                        <div class="text-muted small">Total Pengaduan</div>
                        <div class="fs-3 fw-bold"><?php echo (int)($stat['total'] ?? 0); ?></div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card card-hangat stat-card">
                    <div class="card-body">
                        <div class="text-muted small">Menunggu</div>
                        <div class="fs-3 fw-bold"><?php echo (int)($stat['menunggu'] ?? 0); ?></div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card card-hangat stat-card stat-proses">
                    <div class="card-body">
                        <div class="text-muted small">Diproses</div>
                        <div class="fs-3 fw-bold"><?php echo (int)($stat['diproses'] ?? 0); ?></div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card card-hangat stat-card stat-selesai">
                    <div class="card-body">
                        <div class="text-muted small">Selesai</div>
                        <div class="fs-3 fw-bold"><?php echo (int)($stat['selesai'] ?? 0); ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-hangat">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-semibold">Pengaduan Terbaru</h5>
                <a href="pengaduan.php" class="btn btn-sm btn-outline-secondary">Semua Data</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle tabel-hangat mb-0">
                        <thead>
                            <tr>
                                <th class="ps-3">Tiket</th>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <?php if ($role === 'admin') : ?>
                                    <th>Pelapor</th>
                                <?php endif; ?>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th class="pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($q_terbaru) === 0) : ?>
                                <tr>
                                    <td colspan="<?php echo $role === 'admin' ? 7 : 6; ?>" class="text-center text-muted py-4">
                                        Belum ada data pengaduan.
                                    </td>
                                </tr>
                            <?php else : ?>
                                <?php while ($row = mysqli_fetch_assoc($q_terbaru)) : ?>
                                    <tr>
                                        <td class="ps-3"><code><?php echo htmlspecialchars($row['kode_tiket']); ?></code></td>
                                        <td><?php echo htmlspecialchars($row['judul']); ?></td>
                                        <td><span class="badge badge-kategori"><?php echo htmlspecialchars($row['nama_kategori']); ?></span></td>
                                        <?php if ($role === 'admin') : ?>
                                            <td><?php echo htmlspecialchars($row['pelapor']); ?></td>
                                        <?php endif; ?>
                                        <td class="small text-muted"><?php echo date('d/m/Y', strtotime($row['dibuat_pada'])); ?></td>
                                        <td><span class="badge <?php echo badge_status($row['status']); ?>"><?php echo htmlspecialchars($row['status']); ?></span></td>
                                        <td class="pe-3">
                                            <a href="pengaduan_detail.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-sm btn-outline-dark">Detail</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/script.js"></script>
</body>
</html>
