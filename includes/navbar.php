<?php
$halaman = basename($_SERVER['PHP_SELF']);
$role    = $_SESSION['role'] ?? '';
$nama    = $_SESSION['nama'] ?? '';
?>
<nav class="navbar navbar-expand-lg navbar-dark navbar-utama mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">LAPOR TC ITS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuUtama">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo $halaman === 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo in_array($halaman, ['pengaduan.php', 'pengaduan_detail.php', 'pengaduan_edit.php']) ? 'active' : ''; ?>" href="pengaduan.php">Daftar Pengaduan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $halaman === 'pengaduan_tambah.php' ? 'active' : ''; ?>" href="pengaduan_tambah.php">Buat Pengaduan</a>
                </li>
                <?php if ($role === 'admin') : ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $halaman === 'kategori.php' ? 'active' : ''; ?>" href="kategori.php">Kategori</a>
                    </li>
                <?php endif; ?>
            </ul>
            <div class="d-flex align-items-center gap-2 text-light">
                <span class="small"><?php echo htmlspecialchars($nama); ?></span>
                <span class="badge badge-role"><?php echo $role === 'admin' ? 'Admin' : 'Mahasiswa'; ?></span>
                <a href="logout.php" class="btn btn-sm btn-outline-warning ms-2">Logout</a>
            </div>
        </div>
    </div>
</nav>
