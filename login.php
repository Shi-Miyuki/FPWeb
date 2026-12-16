<?php
include_once("config/koneksi.php");
include_once("config/auth.php");

if (!empty($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = "Username dan password wajib diisi.";
    } else {
        $stmt = mysqli_prepare($koneksi, "SELECT id, nama, username, password, role FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);
        $user_data = mysqli_fetch_assoc($hasil);
        mysqli_stmt_close($stmt);

        if ($user_data && password_verify($password, $user_data['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']  = (int)$user_data['id'];
            $_SESSION['nama']     = $user_data['nama'];
            $_SESSION['username'] = $user_data['username'];
            $_SESSION['role']     = $user_data['role'];

            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Username atau password salah.";
        }
    }
}

$pesan = $_GET['pesan'] ?? '';
$info_pesan = [
    'belum_login'     => ['warning', 'Silakan login terlebih dahulu untuk melanjutkan.'],
    'logout'          => ['success', 'Anda sudah keluar dari sistem.'],
    'register_sukses' => ['success', 'Akun berhasil dibuat, silakan login.'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | LAPOR TC ITS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="login-page">
        <div class="login-box">
            <h4 class="fw-bold mb-1">LAPOR TC ITS</h4>
            <p class="text-muted small mb-4">Masuk untuk menyampaikan atau mengelola laporan Departemen Teknik Informatika ITS.</p>

            <?php if ($error !== '') : ?>
                <div class="alert alert-danger py-2 small"><?php echo htmlspecialchars($error); ?></div>
            <?php elseif (isset($info_pesan[$pesan])) : ?>
                <div class="alert alert-<?php echo $info_pesan[$pesan][0]; ?> py-2 small"><?php echo $info_pesan[$pesan][1]; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                        <button type="button" class="btn btn-outline-secondary btn-sm toggle-password" data-target="password">Lihat</button>
                    </div>
                </div>

                <button type="submit" class="btn btn-utama w-100 fw-semibold">Masuk</button>
            </form>

            <div class="text-center mt-3 small">
                Belum punya akun? <a href="register.php">Daftar di sini</a>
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
