<?php
session_start();
include 'koneksi.php';

$isAdmin = isset($_SESSION['admin']) && $_SESSION['admin'] === true;
$isUser  = isset($_SESSION['user_id']);
$userId  = $isUser ? (int) $_SESSION['user_id'] : 0;
$id      = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$result = mysqli_query($conn, "SELECT * FROM saran_resep WHERE id = $id");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    header("Location: diskusi.php");
    exit();
}

$milikSendiri = $isUser && !$row['is_admin'] && ((int) $row['user_id'] === $userId);
if (!$isAdmin && !$milikSendiri) {
    header("Location: diskusi.php?status=ditolak");
    exit();
}

$errPesan = "";
$pesan = $row['pesan'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_post = (int) $_POST['id'];
    $pesan   = trim($_POST['pesan']);

    if ($id_post !== $id) {
        header("Location: diskusi.php?status=ditolak");
        exit();
    }

    if (empty($pesan)) {
        $errPesan = "Pesan wajib diisi!";
    } else {
        $pesan_safe = mysqli_real_escape_string($conn, $pesan);
        $query = "UPDATE saran_resep SET pesan='$pesan_safe' WHERE id=$id_post";

        if (mysqli_query($conn, $query)) {
            header("Location: diskusi.php?status=update");
            exit();
        } else {
            $errPesan = "Gagal memperbarui data: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resep Kita - Edit Diskusi</title>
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
            <div class="content-box">
                <a href="diskusi.php" class="btn-kembali">← Kembali ke Forum Diskusi</a>
                <h2 style="margin-bottom: 1rem;">Edit Pesan Diskusi</h2>

                <form action="edit_diskusi.php?id=<?php echo $id; ?>" method="POST">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                    <div class="form-group">
                        <label>Pesan / Diskusi</label>
                        <textarea name="pesan" rows="4" class="<?php echo $errPesan ? 'input-error' : ''; ?>"><?php echo htmlspecialchars($pesan); ?></textarea>
                        <small class="error"><?php echo $errPesan; ?></small>
                    </div>

                    <button type="submit">Simpan Perubahan</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>