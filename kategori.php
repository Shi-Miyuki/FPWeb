<?php
include_once("config/koneksi.php");
include_once("config/auth.php");

cek_login(true);

$error  = "";
$sukses = "";

if (isset($_GET['hapus'])) {
    $id_hapus = (int)$_GET['hapus'];
    $stmt_cek = mysqli_prepare($koneksi, "SELECT COUNT(*) AS dipakai FROM pengaduan WHERE kategori_id = ?");
    mysqli_stmt_bind_param($stmt_cek, "i", $id_hapus);
    mysqli_stmt_execute($stmt_cek);
    $cek = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_cek));
    mysqli_stmt_close($stmt_cek);

    if ((int)$cek['dipakai'] > 0) {
        $error = "Kategori tidak bisa dihapus karena masih dipakai oleh data pengaduan.";
    } else {
        $stmt_del = mysqli_prepare($koneksi, "DELETE FROM kategori WHERE id = ?");
        mysqli_stmt_bind_param($stmt_del, "i", $id_hapus);
        mysqli_stmt_execute($stmt_del);
        mysqli_stmt_close($stmt_del);
        $sukses = "Kategori berhasil dihapus.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_edit       = (int)($_POST['id'] ?? 0);
    $nama_kategori = trim($_POST['nama_kategori'] ?? '');
    $keterangan    = trim($_POST['keterangan'] ?? '');

    if ($nama_kategori === '') {
        $error = "Nama kategori wajib diisi.";
    } elseif ($id_edit > 0) {
        $stmt_up = mysqli_prepare($koneksi, "UPDATE kategori SET nama_kategori = ?, keterangan = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt_up, "ssi", $nama_kategori, $keterangan, $id_edit);
        if (mysqli_stmt_execute($stmt_up)) {
            $sukses = "Kategori berhasil diperbarui.";
        } else {
            $error = "Gagal memperbarui kategori (nama mungkin sudah ada).";
        }
        mysqli_stmt_close($stmt_up);
    } else {
        $stmt_in = mysqli_prepare($koneksi, "INSERT INTO kategori (nama_kategori, keterangan) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt_in, "ss", $nama_kategori, $keterangan);
        if (mysqli_stmt_execute($stmt_in)) {
            $sukses = "Kategori baru berhasil ditambahkan.";
        } else {
            $error = "Gagal menambahkan kategori (nama mungkin sudah ada).";
        }
        mysqli_stmt_close($stmt_in);
    }
}

$data_edit = null;
if (isset($_GET['edit'])) {
    $id_get = (int)$_GET['edit'];
    $stmt_e = mysqli_prepare($koneksi, "SELECT * FROM kategori WHERE id = ?");
    mysqli_stmt_bind_param($stmt_e, "i", $id_get);
    mysqli_stmt_execute($stmt_e);
    $data_edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_e));
    mysqli_stmt_close($stmt_e);
}

$kategori_list = ambil_kategori($koneksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori | LAPOR TC ITS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include("includes/navbar.php"); ?>

    <div class="container pb-5">
        <?php if ($error !== '') : ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($error); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php elseif ($sukses !== '') : ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($sukses); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card card-hangat">
                    <div class="card-header py-3">
                        <h5 class="mb-0 fw-semibold"><?php echo $data_edit ? 'Edit Kategori' : 'Tambah Kategori'; ?></h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="id" value="<?php echo $data_edit ? (int)$data_edit['id'] : 0; ?>">

                            <div class="mb-3">
                                <label for="nama_kategori" class="form-label">Nama Kategori</label>
                                <input type="text" class="form-control" id="nama_kategori" name="nama_kategori" value="<?php echo $data_edit ? htmlspecialchars($data_edit['nama_kategori']) : ''; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <textarea class="form-control" id="keterangan" name="keterangan" rows="3"><?php echo $data_edit ? htmlspecialchars($data_edit['keterangan']) : ''; ?></textarea>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-utama"><?php echo $data_edit ? 'Simpan' : 'Tambah'; ?></button>
                                <?php if ($data_edit) : ?>
                                    <a href="kategori.php" class="btn btn-outline-secondary">Batal</a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card card-hangat">
                    <div class="card-header py-3">
                        <h5 class="mb-0 fw-semibold">Kategori Pelaporan Teknik Informatika ITS</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle tabel-hangat mb-0">
                                <thead>
                                    <tr>
                                        <th class="ps-3">No</th>
                                        <th>Kategori</th>
                                        <th>Keterangan</th>
                                        <th class="pe-3">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($kategori_list as $k) : ?>
                                        <tr>
                                            <td class="ps-3"><?php echo $no++; ?></td>
                                            <td class="fw-semibold"><?php echo htmlspecialchars($k['nama_kategori']); ?></td>
                                            <td class="small text-muted"><?php echo htmlspecialchars($k['keterangan']); ?></td>
                                            <td class="pe-3">
                                                <div class="d-flex gap-1">
                                                    <a href="kategori.php?edit=<?php echo (int)$k['id']; ?>" class="btn btn-sm btn-utama">Edit</a>
                                                    <a href="kategori.php?hapus=<?php echo (int)$k['id']; ?>" class="btn btn-sm btn-danger konfirmasi-hapus" data-pesan="Hapus kategori ini?">Hapus</a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/script.js"></script>
</body>
</html>
