<?php
include_once("config/koneksi.php");
include_once("config/auth.php");

if (!empty($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";
$nama = "";
$username = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama       = trim($_POST['nama'] ?? '');
    $username   = trim($_POST['username'] ?? '');
    $password   = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi_password'] ?? '';

    if ($nama === '' || $username === '' || $password === '') {
        $error = "Semua kolom wajib diisi.";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter.";
    } elseif ($password !== $konfirmasi) {
        $error = "Konfirmasi password tidak cocok.";
    } else {
        $stmt_cek = mysqli_prepare($koneksi, "SELECT id FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt_cek, "s", $username);
        mysqli_stmt_execute($stmt_cek);
        mysqli_stmt_store_result($stmt_cek);
        $sudah_ada = mysqli_stmt_num_rows($stmt_cek) > 0;
        mysqli_stmt_close($stmt_cek);

        if ($sudah_ada) {
            $error = "Username sudah dipakai, silakan pilih yang lain.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $role = 'user';
            $stmt_simpan = mysqli_prepare($koneksi, "INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt_simpan, "ssss", $nama, $username, $hash, $role);
            $berhasil = mysqli_stmt_execute($stmt_simpan);
            mysqli_stmt_close($stmt_simpan);

            if ($berhasil) {
                header("Location: login.php?pesan=register_sukses");
                exit;
            } else {
                $error = "Gagal mendaftarkan akun.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | LAPOR TC ITS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="login-page">
        <div class="login-box">
            <h4 class="fw-bold mb-1">Buat Akun Baru</h4>
            <p class="text-muted small mb-4">Daftar akun mahasiswa/pelapor Departemen Teknik Informatika ITS.</p>

            <?php if ($error !== '') : ?>
                <div class="alert alert-danger py-2 small"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div id="jsErrorRegister" class="alert alert-danger py-2 small d-none"></div>

            <form method="POST" id="formRegister">
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama" name="nama" value="<?php echo htmlspecialchars($nama); ?>" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" placeholder="Contoh: ahmad12" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password" name="password" placeholder="Minimal 6 karakter" required>
                        <button type="button" class="btn btn-outline-secondary btn-sm toggle-password" data-target="password">Lihat</button>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="konfirmasi_password" class="form-label">Ulangi Password</label>
                    <input type="password" class="form-control" id="konfirmasi_password" name="konfirmasi_password" placeholder="Ketik ulang password" required>
                </div>

                <button type="submit" class="btn btn-utama w-100 fw-semibold">Daftar</button>
            </form>

            <div class="text-center mt-3 small">
                Sudah punya akun? <a href="login.php">Kembali ke login</a>
            </div>
            <div class="text-center mt-2 small">
                <a href="index.php" class="text-muted">Kembali ke halaman utama</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/script.js"></script>
</body>
</html>
