<?php
include_once("config/koneksi.php");
include_once("config/auth.php");

if (!empty($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$stat = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT
    COUNT(*) AS total,
    SUM(CASE WHEN status = 'Menunggu' THEN 1 ELSE 0 END) AS menunggu,
    SUM(CASE WHEN status = 'Diproses' THEN 1 ELSE 0 END) AS diproses,
    SUM(CASE WHEN status = 'Selesai' THEN 1 ELSE 0 END) AS selesai
    FROM pengaduan"));

$q_terbaru = mysqli_query($koneksi, "SELECT p.kode_tiket, p.judul, p.lokasi, p.status, p.dibuat_pada, k.nama_kategori
    FROM pengaduan p
    JOIN kategori k ON p.kategori_id = k.id
    ORDER BY p.id DESC LIMIT 6");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LAPOR TC ITS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-utama sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">LAPOR TC ITS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuDepan">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menuDepan">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#sambutan">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#panel-laporan">Status Laporan</a>
                    </li>
                </ul>
                <div class="d-flex gap-2">
                    <a href="login.php" class="btn btn-sm btn-outline-warning">Masuk</a>
                    <a href="register.php" class="btn btn-sm btn-utama">Daftar</a>
                </div>
            </div>
        </div>
    </nav>

    <section id="sambutan" class="panel-sambutan">
        <div class="container">
            <div class="hero-card">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <span class="hero-badge">Departemen Teknik Informatika ITS</span>
                        <h1 class="display-6 fw-bold mb-3">Selamat Datang di LAPOR TC ITS</h1>
                        <p class="text-light opacity-75 mb-4">
                            Portal pengaduan dan aspirasi untuk menyampaikan keluhan fasilitas laboratorium, ruang kelas, perkuliahan, maupun layanan administrasi di lingkungan Teknik Informatika ITS.
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="login.php" class="btn btn-utama px-4">Masuk</a>
                            <a href="register.php" class="btn btn-outline-light px-4">Daftar Akun</a>
                            <a href="#panel-laporan" class="btn btn-outline-warning px-4">Lihat Status Laporan</a>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="panel-langkah">
                                    <div class="fw-semibold text-warning mb-1">1. Kirim Laporan</div>
                                    <div class="small text-light opacity-75">Login atau daftar akun mahasiswa, lalu tulis keluhan sesuai kategori dan lokasi.</div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="panel-langkah">
                                    <div class="fw-semibold text-warning mb-1">2. Ditindaklanjuti Departemen</div>
                                    <div class="small text-light opacity-75">Admin departemen memeriksa aduan dan memberikan tanggapan resmi.</div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="panel-langkah">
                                    <div class="fw-semibold text-warning mb-1">3. Pantau Status</div>
                                    <div class="small text-light opacity-75">Scroll ke bawah untuk melihat ringkasan status dan laporan terbaru secara langsung.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="panel-laporan" class="panel-laporan">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
                <div>
                    <h3 class="fw-bold mb-1">Status &amp; Daftar Laporan Terkini</h3>
                    <p class="text-muted mb-0">Rekap laporan yang sudah masuk di Departemen Teknik Informatika ITS.</p>
                </div>
                <a href="login.php" class="btn btn-utama">Masuk untuk Buat Laporan</a>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="card card-hangat stat-card stat-gelap">
                        <div class="card-body">
                            <div class="text-muted small">Total Laporan</div>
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
                    <h5 class="mb-0 fw-semibold">Daftar Laporan Masuk</h5>
                    <a href="#sambutan" class="btn btn-sm btn-outline-secondary">Kembali ke Atas</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle tabel-hangat mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-3">Tiket</th>
                                    <th>Judul Laporan</th>
                                    <th>Kategori</th>
                                    <th>Lokasi</th>
                                    <th>Tanggal</th>
                                    <th class="pe-3">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($q_terbaru) === 0) : ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">Belum ada laporan masuk.</td>
                                    </tr>
                                <?php else : ?>
                                    <?php while ($row = mysqli_fetch_assoc($q_terbaru)) : ?>
                                        <tr>
                                            <td class="ps-3"><code><?php echo htmlspecialchars($row['kode_tiket']); ?></code></td>
                                            <td class="fw-semibold"><?php echo htmlspecialchars($row['judul']); ?></td>
                                            <td><span class="badge badge-kategori"><?php echo htmlspecialchars($row['nama_kategori']); ?></span></td>
                                            <td class="small text-muted"><?php echo $row['lokasi'] !== '' ? htmlspecialchars($row['lokasi']) : '-'; ?></td>
                                            <td class="small text-muted"><?php echo date('d/m/Y', strtotime($row['dibuat_pada'])); ?></td>
                                            <td class="pe-3"><span class="badge <?php echo badge_status($row['status']); ?>"><?php echo htmlspecialchars($row['status']); ?></span></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
