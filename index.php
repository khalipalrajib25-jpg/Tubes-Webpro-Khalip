<?php
session_start();
include 'koneksi.php';

$isAdmin = isset($_SESSION['admin']) && $_SESSION['admin'] === true;

function formatTanggal($datetime) {
    $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $ts = strtotime($datetime);
    return date('d', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y, H:i', $ts);
}

// Hitung jumlah menu per kategori dari database
$counts = ['makanan' => 0, 'camilan' => 0, 'minuman' => 0];
$qCount = mysqli_query($conn, "SELECT kategori, COUNT(*) AS total FROM resep GROUP BY kategori");
while ($c = mysqli_fetch_assoc($qCount)) {
    $counts[$c['kategori']] = (int) $c['total'];
}

// Ambil 3 resep pilihan
$qPilihan = mysqli_query($conn, "SELECT slug, judul, gambar FROM resep WHERE slug IN ('soto-ayam', 'risoles-mayo', 'es-kopi-susu') LIMIT 3");
if (mysqli_num_rows($qPilihan) == 0) {
    $qPilihan = mysqli_query($conn, "SELECT slug, judul, gambar FROM resep ORDER BY id DESC LIMIT 3");
}

// Ambil 2 pesan terbaru dari forum diskusi
$query_terbaru = "
    SELECT s.*, COALESCE(u.nama, s.nama) AS tampil_nama
    FROM saran_resep s
    LEFT JOIN users u ON s.user_id = u.id
    ORDER BY s.id DESC
    LIMIT 2
";
$result_terbaru = mysqli_query($conn, $query_terbaru);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resep Kita - Beranda</title>
    <link rel="stylesheet" href="style.css?v=13">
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
                <a href="index.php" class="active">Beranda</a>
                <a href="katalog.php">Resep Makanan</a>
                <a href="tentang.php">Tentang Kami</a>
                <a href="diskusi.php">Forum Diskusi</a>
                <?php if ($isAdmin): ?>
                    <a href="admin/dashboard.php" style="color: #d95e16; border-top: 2px solid #d95e16; margin-top: 0.8rem; padding-top: 0.8rem;">← Panel Admin</a>
                <?php endif; ?>
            </nav>
        </aside>

        <main class="main">
            <section class="hero-banner">
                <h1>Mau masak apa hari ini?</h1>
                <p>Temukan resep rumahan praktis tanpa ribet—dari makanan berat, camilan sore, sampai minuman segar.</p>
                <a href="katalog.php" class="btn-hero">Jelajahi Semua Resep →</a>
            </section>

            <section class="home-section">
                <h3 class="home-title">Pilih Kategori</h3>
                <div class="shortcut-grid">
                    <a href="katalog.php?kategori=makanan" class="shortcut-card">
                        <strong>Makanan Berat</strong>
                        <span><?php echo $counts['makanan']; ?> menu</span>
                    </a>
                    <a href="katalog.php?kategori=camilan" class="shortcut-card">
                        <strong>Camilan</strong>
                        <span><?php echo $counts['camilan']; ?> menu</span>
                    </a>
                    <a href="katalog.php?kategori=minuman" class="shortcut-card">
                        <strong>Minuman</strong>
                        <span><?php echo $counts['minuman']; ?> menu</span>
                    </a>
                </div>
            </section>

            <section class="home-section">
                <div class="home-section-header">
                    <h3 class="home-title">Rekomendasi Menu Pilihan</h3>
                    <a href="katalog.php" class="link-lihat-semua">Lihat Semua →</a>
                </div>
                <div class="menu-grid">
                    <?php while ($r = mysqli_fetch_assoc($qPilihan)): ?>
                        <div class="card-wrap">
                            <a href="resep.php?menu=<?php echo urlencode($r['slug']); ?>" class="card">
                                <div class="card-img-box">
                                    <img src="<?php echo htmlspecialchars($r['gambar']); ?>" alt="<?php echo htmlspecialchars($r['judul']); ?>">
                                </div>
                                <div class="card-footer"><span><?php echo htmlspecialchars($r['judul']); ?></span></div>
                            </a>
                        </div>
                    <?php endwhile; ?>
                </div>
            </section>

            <section class="home-section">
                <div class="content-box" style="max-width: 100%;">
                    <div class="home-section-header" style="margin-bottom: 0.8rem;">
                        <h3 class="home-title" style="color: #4a2810; margin-bottom: 0;">Obrolan Terbaru dari Forum</h3>
                        <a href="diskusi.php" class="link-forum-home">Lihat Forum Diskusi →</a>
                    </div>

                    <?php if (mysqli_num_rows($result_terbaru) == 0): ?>
                        <p style="color: #6b4423; font-style: italic; font-size: 0.92rem;">Belum ada obrolan terbaru. Yuk mulai diskusi pertama!</p>
                    <?php else: ?>
                        <div class="diskusi-list">
                            <?php while ($row = mysqli_fetch_assoc($result_terbaru)): ?>
                                <div class="<?php echo $row['is_admin'] ? 'diskusi-item diskusi-admin' : 'diskusi-item'; ?>">
                                    <div class="diskusi-header">
                                        <div class="diskusi-meta">
                                            <?php if ($row['is_admin']): ?>
                                                <span class="badge-admin">ADMIN</span>
                                            <?php else: ?>
                                                <strong><?php echo htmlspecialchars($row['tampil_nama']); ?></strong>
                                            <?php endif; ?>
                                            <small class="diskusi-waktu"><?php echo formatTanggal($row['tanggal']); ?></small>
                                        </div>
                                    </div>
                                    <p class="diskusi-pesan"><?php echo nl2br(htmlspecialchars($row['pesan'])); ?></p>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </main>
    </div>
</body>
</html>