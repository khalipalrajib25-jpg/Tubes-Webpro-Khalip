<?php
session_start();
include 'koneksi.php';

if (isset($_SESSION['user_id'])) {
    header("Location: diskusi.php");
    exit();
}

$error = "";
$nama = $email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama  = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    if (empty($nama) || empty($email) || empty($pass)) {
        $error = "Semua kolom wajib diisi!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid!";
    } elseif (strlen($pass) < 6) {
        $error = "Password minimal 6 karakter!";
    } else {
        $email_safe = mysqli_real_escape_string($conn, $email);
        $cek = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email_safe'");

        if (mysqli_num_rows($cek) > 0) {
            $error = "Email ini sudah terdaftar. Silakan login saja!";
        } else {
            $nama_safe = mysqli_real_escape_string($conn, $nama);
            $pass_hash = password_hash($pass, PASSWORD_DEFAULT);

            $query = "INSERT INTO users (nama, email, password) VALUES ('$nama_safe', '$email_safe', '$pass_hash')";
            if (mysqli_query($conn, $query)) {
                $_SESSION['user_id']    = mysqli_insert_id($conn);
                $_SESSION['user_nama']  = $nama;
                $_SESSION['user_email'] = $email;
                header("Location: diskusi.php");
                exit();
            } else {
                $error = "Gagal mendaftar: " . mysqli_error($conn);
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
    <title>Resep Kita - Daftar Akun</title>
    <link rel="stylesheet" href="style.css?v=11">
</head>
<body>
    <div class="container">
        <aside class="sidebar">
            <div class="brand-logo">
            <svg viewBox="0 0 64 64" fill="none" stroke="#d95e16" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M18 46h28v-8c6-1.5 10-7 10-13.5C56 17.5 50.5 12 43.5 12c-2.2 0-4.3.6-6.1 1.6C35.8 9.7 32.1 7 27.8 7c-5.8 0-10.5 4.7-10.5 10.5 0 .6.1 1.2.2 1.8C12 20.6 8 25.5 8 31.3 8 37.5 12.4 42.7 18 44v2z"/>
                <path d="M18 46c4-2.2 9.5-3.2 14-3.2s10 1 14 3.2"/>
                <path d="M21 51h22"/>
            </svg>
            <h2>Resep Kita</h2>
        </div>
            <nav class="nav-menu">
                <a href="index.php">Beranda</a>
                <a href="katalog.php">Resep Makanan</a>
                <a href="tentang.php">Tentang Kami</a>
                <a href="diskusi.php">Forum Diskusi</a>
                <?php if (isset($_SESSION['admin']) && $_SESSION['admin'] === true): ?>
                    <a href="admin/dashboard.php" style="color: #d95e16; border-top: 2px solid #d95e16; margin-top: 0.8rem; padding-top: 0.8rem;">← Panel Admin</a>
                <?php endif; ?>
            </nav>
        </aside>

        <main class="main">
            <div class="content-box" style="max-width: 440px;">
                <a href="diskusi.php" class="btn-kembali">← Kembali ke Forum Diskusi</a>
                <h2 style="margin-bottom: 0.4rem;">Daftar Akun Diskusi</h2>
                <p style="font-size: 0.85rem; color: #6b4423; margin-bottom: 1rem;">
                    Cukup daftar sekali untuk kirim, edit, dan hapus pesanmu sendiri.
                </p>

                <?php if ($error): ?>
                    <div class="error" style="margin-bottom: 0.8rem; font-size: 0.85rem;"><?php echo $error; ?></div>
                <?php endif; ?>

                <form action="register.php" method="POST">
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" value="<?php echo htmlspecialchars($nama); ?>" required placeholder="Masukkan namamu...">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required placeholder="Masukkan email...">
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" required placeholder="Minimal 6 karakter">
                    </div>
                    <button type="submit">Daftar & Masuk</button>
                </form>

                <p style="margin-top: 1rem; text-align: center; font-size: 0.85rem;">
                    Sudah punya akun? <a href="login.php" style="color: #d95e16; font-weight: bold;">Login di sini</a>
                </p>
            </div>
        </main>
    </div>
</body>
</html>