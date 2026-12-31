<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php");
    exit();
}

$sukses = "";
$errPesan = "";

// Hapus pesan siapa pun
if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    if (mysqli_query($conn, "DELETE FROM saran_resep WHERE id = $id_hapus")) {
        header("Location: dashboard.php?status=hapus");
        exit();
    }
}

if (isset($_GET['status']) && $_GET['status'] == 'hapus') {
    $sukses = "Pesan berhasil dihapus.";
}

// Kirim pesan sebagai Admin
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pesan = trim($_POST['pesan']);
    if (empty($pesan)) {
        $errPesan = "Pesan wajib diisi!";
    } else {
        $pesan_safe = mysqli_real_escape_string($conn, $pesan);
        $query = "INSERT INTO saran_resep (nama, email, pesan, is_admin) VALUES ('Admin', 'admin@resepkita.local', '$pesan_safe', 1)";
        if (mysqli_query($conn, $query)) {
            $sukses = "Pesan berhasil dikirim sebagai Admin!";
        } else {
            $errPesan = "Gagal menyimpan: " . mysqli_error($conn);
        }
    }
}

$result = mysqli_query($conn, "SELECT * FROM saran_resep ORDER BY id DESC");
$total = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Resep Kita - Dashboard</title>
    <link rel="stylesheet" href="../style.css?v=9">
</head>
<body>
    <div class="container">
        <aside class="sidebar">
            <h2>Panel Admin</h2>
            <nav class="nav-menu">
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="resep.php">Kelola Resep</a>
            <a href="../katalog.php">Lihat Katalog</a>
            <a href="../diskusi.php">Forum Diskusi</a>
            <a href="logout.php" style="color: #c9302c;">Logout</a>
            </nav>
        </aside>

        <main class="main">
            <div class="content-box" style="margin-bottom: 1.5rem;">
                <h2>Kirim Pengumuman / Balasan <span class="badge-admin">ADMIN</span></h2>
                <br>
                <?php if ($sukses): ?><div class="sukses"><?php echo $sukses; ?></div><?php endif; ?>
                <?php if ($errPesan): ?><div class="error" style="margin-bottom: 0.5rem;"><?php echo $errPesan; ?></div><?php endif; ?>

                <form action="dashboard.php" method="POST">
                    <div class="form-group">
                        <label>Pesan Admin</label>
                        <textarea name="pesan" rows="3" placeholder="Tulis balasan atau pengumuman..."></textarea>
                    </div>
                    <button type="submit">Kirim sebagai Admin</button>
                </form>
            </div>

            <div class="content-box">
                <h3 style="margin-bottom: 1rem;">Semua Pesan Masuk (<?php echo $total; ?>)</h3>

                <?php if ($total == 0): ?>
                    <p style="color: #6b4423; font-style: italic;">Belum ada pesan diskusi.</p>
                <?php else: ?>
                    <div class="diskusi-list">
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <div class="<?php echo $row['is_admin'] ? 'diskusi-item diskusi-admin' : 'diskusi-item'; ?>">
                                <div class="diskusi-header">
                                    <div>
                                        <?php if ($row['is_admin']): ?>
                                            <span class="badge-admin">ADMIN</span>
                                        <?php else: ?>
                                            <strong><?php echo htmlspecialchars($row['nama']); ?></strong>
                                            <small style="color: #777; margin-left: 0.4rem;">(<?php echo htmlspecialchars($row['email']); ?>)</small>
                                        <?php endif; ?>
                                    </div>
                                    <div class="diskusi-aksi">
                                        <a href="../edit_diskusi.php?id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                                        <a href="dashboard.php?hapus=<?php echo $row['id']; ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus pesan ini?');">Hapus</a>
                                    </div>
                                </div>
                                <p class="diskusi-pesan"><?php echo nl2br(htmlspecialchars($row['pesan'])); ?></p>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>