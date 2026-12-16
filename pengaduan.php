<?php
include_once("config/koneksi.php");
include_once("config/auth.php");

cek_login();

$user_id       = (int)$_SESSION['user_id'];
$role          = $_SESSION['role'];
$cari          = trim($_GET['cari'] ?? '');
$kategori_id   = isset($_GET['kategori']) && $_GET['kategori'] !== '' ? (int)$_GET['kategori'] : 0;
$status_filter = trim($_GET['status'] ?? '');
$notif         = $_GET['notif'] ?? '';

$kategori_list = ambil_kategori($koneksi);

$sql = "SELECT p.*, k.nama_kategori, u.nama AS pelapor
        FROM pengaduan p
        JOIN kategori k ON p.kategori_id = k.id
        JOIN users u ON p.user_id = u.id";

$where  = [];
$types  = "";
$params = [];

if ($role !== 'admin') {
    $where[]  = "p.user_id = ?";
    $types   .= "i";
    $params[] = $user_id;
}

if ($cari !== '') {
    $where[]  = "(p.judul LIKE ? OR p.isi LIKE ? OR p.kode_tiket LIKE ? OR p.lokasi LIKE ? OR u.nama LIKE ?)";
    $types   .= "sssss";
    $like     = "%" . $cari . "%";
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

if ($kategori_id > 0) {
    $where[]  = "p.kategori_id = ?";
    $types   .= "i";
    $params[] = $kategori_id;
}

if ($status_filter !== '' && in_array($status_filter, semua_status(), true)) {
    $where[]  = "p.status = ?";
    $types   .= "s";
    $params[] = $status_filter;
}

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " ORDER BY p.id DESC";

$daftar_pengaduan = [];
if (!empty($params)) {
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, $types, ...$params);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($res)) {
        $daftar_pengaduan[] = $row;
    }
    mysqli_stmt_close($stmt);
} else {
    $res = mysqli_query($koneksi, $sql);
    while ($row = mysqli_fetch_assoc($res)) {
        $daftar_pengaduan[] = $row;
    }
}

$pesan_notif = [
    'tambah' => 'Pengaduan baru berhasil dikirim.',
    'edit'   => 'Data pengaduan berhasil diperbarui.',
    'hapus'  => 'Pengaduan berhasil dihapus.',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pengaduan | LAPOR TC ITS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include("includes/navbar.php"); ?>

    <div class="container pb-5">
        <?php if (isset($pesan_notif[$notif])) : ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $pesan_notif[$notif]; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card card-hangat">
            <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h4 class="mb-0 fw-semibold">Daftar Pengaduan</h4>
                <a href="pengaduan_tambah.php" class="btn btn-utama btn-sm">+ Buat Pengaduan</a>
            </div>
            <div class="card-body">
                <form method="GET" class="row g-2 mb-3">
                    <div class="col-md-4">
                        <input type="text" name="cari" class="form-control form-control-sm" placeholder="Cari tiket, judul, lokasi, pelapor..." value="<?php echo htmlspecialchars($cari); ?>">
                    </div>
                    <div class="col-sm-4 col-md-3">
                        <select name="kategori" class="form-select form-select-sm">
                            <option value="">Semua Kategori</option>
                            <?php foreach ($kategori_list as $k) : ?>
                                <option value="<?php echo (int)$k['id']; ?>" <?php echo $kategori_id === (int)$k['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($k['nama_kategori']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-4 col-md-2">
                        <select name="status" class="form-select form-select-sm">
                            <option value="">Semua Status</option>
                            <?php foreach (semua_status() as $st) : ?>
                                <option value="<?php echo $st; ?>" <?php echo $status_filter === $st ? 'selected' : ''; ?>>
                                    <?php echo $st; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-gelap btn-sm">Cari</button>
                        <?php if ($cari !== '' || $kategori_id > 0 || $status_filter !== '') : ?>
                            <a href="pengaduan.php" class="btn btn-outline-secondary btn-sm">Reset</a>
                        <?php endif; ?>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover align-middle tabel-hangat mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tiket</th>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <?php if ($role === 'admin') : ?>
                                    <th>Pelapor</th>
                                <?php endif; ?>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($daftar_pengaduan)) : ?>
                                <tr>
                                    <td colspan="<?php echo $role === 'admin' ? 8 : 7; ?>" class="text-center text-muted py-4">
                                        Tidak ada pengaduan yang ditemukan.
                                    </td>
                                </tr>
                            <?php else : ?>
                                <?php $no = 1; ?>
                                <?php foreach ($daftar_pengaduan as $row) : ?>
                                    <?php $boleh_ubah = ($role === 'admin' || ((int)$row['user_id'] === $user_id && $row['status'] === 'Menunggu')); ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><code><?php echo htmlspecialchars($row['kode_tiket']); ?></code></td>
                                        <td>
                                            <div class="fw-semibold"><?php echo htmlspecialchars($row['judul']); ?></div>
                                            <?php if ($row['lokasi'] !== '') : ?>
                                                <div class="small text-muted"><?php echo htmlspecialchars($row['lokasi']); ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td><span class="badge badge-kategori"><?php echo htmlspecialchars($row['nama_kategori']); ?></span></td>
                                        <?php if ($role === 'admin') : ?>
                                            <td><?php echo htmlspecialchars($row['pelapor']); ?></td>
                                        <?php endif; ?>
                                        <td><span class="badge <?php echo badge_status($row['status']); ?>"><?php echo htmlspecialchars($row['status']); ?></span></td>
                                        <td class="small text-muted"><?php echo date('d/m/Y', strtotime($row['dibuat_pada'])); ?></td>
                                        <td>
                                            <div class="d-flex flex-wrap gap-1">
                                                <a href="pengaduan_detail.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-sm btn-outline-dark">Detail</a>
                                                <?php if ($boleh_ubah) : ?>
                                                    <a href="pengaduan_edit.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-sm btn-utama">Edit</a>
                                                    <a href="pengaduan_hapus.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-sm btn-danger konfirmasi-hapus" data-pesan="Yakin ingin menghapus pengaduan ini?">Hapus</a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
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
