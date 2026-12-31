<?php
session_start();
include 'koneksi.php';

$isAdmin = isset($_SESSION['admin']) && $_SESSION['admin'] === true;
$isUser  = isset($_SESSION['user_id']);
$userId  = $isUser ? (int) $_SESSION['user_id'] : 0;

$userNama = '';
if ($isUser) {
    if (!empty($_SESSION['nama'])) {
        $userNama = $_SESSION['nama'];
    } elseif (!empty($_SESSION['user_nama'])) {
        $userNama = $_SESSION['user_nama'];
    } else {
        $qUser = mysqli_query($conn, "SELECT nama FROM users WHERE id = $userId LIMIT 1");
        if ($rUser = mysqli_fetch_assoc($qUser)) {
            $userNama = $rUser['nama'];
            $_SESSION['nama'] = $userNama;
        }
    }
}

function formatTanggal($datetime) {
    $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $ts = strtotime($datetime);
    return date('d', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y, H:i', $ts);
}

$slug = isset($_GET['menu']) ? mysqli_real_escape_string($conn, $_GET['menu']) : '';
$query = $slug
    ? "SELECT * FROM resep WHERE slug = '$slug' LIMIT 1"
    : "SELECT * FROM resep ORDER BY id ASC LIMIT 1";
$result = mysqli_query($conn, $query);
$resep = mysqli_fetch_assoc($result);

if (!$resep) {
    $fallback = mysqli_query($conn, "SELECT * FROM resep ORDER BY id ASC LIMIT 1");
    $resep = mysqli_fetch_assoc($fallback);
}

$resepSlug   = mysqli_real_escape_string($conn, $resep['slug']);
$bahanList   = array_filter(array_map('trim', explode("\n", $resep['bahan'])));
$langkahList = array_filter(array_map('trim', explode("\n", $resep['langkah'])));

// === HAPUS KOMENTAR RESEP ===
if (isset($_GET['hapus_komentar']) && ($isAdmin || $isUser)) {
    $idK = (int) $_GET['hapus_komentar'];
    $qC = mysqli_query($conn, "SELECT user_id FROM komentar_resep WHERE id = $idK");
    if ($rC = mysqli_fetch_assoc($qC)) {
        if ($isAdmin || ($isUser && (int) $rC['user_id'] === $userId)) {
            mysqli_query($conn, "DELETE FROM komentar_resep WHERE id = $idK");
        }
    }
    header("Location: resep.php?menu=" . urlencode($resep['slug']) . "#komentar");
    exit();
}

// === KIRIM KOMENTAR RESEP ===
$komentarSukses = "";
$komentarError  = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_komentar'])) {
    if (!$isAdmin && !$isUser) {
        $komentarError = "Silakan login dulu untuk menulis komentar.";
    } else {
        $isi = trim($_POST['pesan_komentar'] ?? '');
        if (empty($isi)) {
            $komentarError = "Komentar tidak boleh kosong!";
        } else {
            $isi_s = mysqli_real_escape_string($conn, $isi);
            if ($isAdmin) {
                mysqli_query($conn, "INSERT INTO komentar_resep (resep_slug, user_id, nama, is_admin, pesan) VALUES ('$resepSlug', NULL, 'ADMIN', 1, '$isi_s')");
            } else {
                $nama_s = mysqli_real_escape_string($conn, $userNama);
                mysqli_query($conn, "INSERT INTO komentar_resep (resep_slug, user_id, nama, is_admin, pesan) VALUES ('$resepSlug', $userId, '$nama_s', 0, '$isi_s')");
            }
            header("Location: resep.php?menu=" . urlencode($resep['slug']) . "&k=ok#komentar");
            exit();
        }
    }
}
if (isset($_GET['k']) && $_GET['k'] === 'ok') {
    $komentarSukses = "Komentar kamu berhasil dikirim!";
}

$qKomentar = mysqli_query($conn, "
    SELECT k.*, COALESCE(u.nama, k.nama) AS tampil_nama
    FROM komentar_resep k
    LEFT JOIN users u ON k.user_id = u.id
    WHERE k.resep_slug = '$resepSlug'
    ORDER BY k.id DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resep Kita - <?php echo htmlspecialchars($resep['judul']); ?></title>
    <link rel="stylesheet" href="style.css?v=15">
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
                <a href="katalog.php" class="active">Resep Makanan</a>
                <a href="tentang.php">Tentang Kami</a>
                <a href="diskusi.php">Forum Diskusi</a>
                <?php if ($isAdmin): ?>
                    <a href="admin/dashboard.php" style="color: #d95e16; border-top: 2px solid #d95e16; margin-top: 0.8rem; padding-top: 0.8rem;">← Panel Admin</a>
                <?php endif; ?>
            </nav>
        </aside>

        <main class="main">
            <div class="content-box" style="margin-bottom: 1.5rem;">
                <a href="katalog.php" class="btn-kembali">← Kembali ke Semua Resep</a>

                <div class="detail-header">
                    <h2 id="judulResep" style="margin-bottom: 0;">Resep <?php echo htmlspecialchars($resep['judul']); ?></h2>
                    <button type="button" class="btn-fav-detail" data-slug="<?php echo htmlspecialchars($resep['slug']); ?>">
                        <span class="fav-icon">🤍</span> <span class="fav-text">Favorit</span>
                    </button>
                </div>

                <div class="resep-badges">
                    <span class="resep-badge">⏱ <?php echo htmlspecialchars($resep['waktu']); ?></span>
                    <span class="resep-badge">🍽 <?php echo htmlspecialchars($resep['porsi']); ?></span>
                    <span class="resep-badge">⭐ <?php echo htmlspecialchars($resep['kesulitan']); ?></span>
                </div>

                <img id="imgResep" src="<?php echo htmlspecialchars($resep['gambar']); ?>" alt="<?php echo htmlspecialchars($resep['judul']); ?>" class="detail-img">

                <h3>Bahan-bahan:</h3>
                <ul class="checklist" id="listBahan">
                    <?php foreach ($bahanList as $item): ?>
                        <li>
                            <label>
                                <input type="checkbox" class="check-item">
                                <span><?php echo htmlspecialchars($item); ?></span>
                            </label>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <h3>Langkah Pembuatan:</h3>
                <ol class="checklist checklist-steps" id="listLangkah">
                    <?php foreach ($langkahList as $step): ?>
                        <li>
                            <label>
                                <input type="checkbox" class="check-item">
                                <span><?php echo htmlspecialchars($step); ?></span>
                            </label>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </div>

            <div class="content-box" id="komentar">
                <h3 style="margin-top: 0;">Catatan &amp; Ulasan (<?php echo mysqli_num_rows($qKomentar); ?>)</h3>
                <p style="font-size: 0.88rem; color: #6b4423; margin-bottom: 0.9rem;">Sudah coba resep ini? Bagikan hasil percobaan atau catatan takaran versimu di sini.</p>

                <?php if ($komentarSukses): ?><div class="sukses"><?php echo $komentarSukses; ?></div><?php endif; ?>
                <?php if ($komentarError): ?><div class="error" style="margin-bottom: 0.7rem;"><?php echo $komentarError; ?></div><?php endif; ?>

                <?php if (!$isAdmin && !$isUser): ?>
                    <div class="auth-prompt" style="margin-bottom: 1rem;">
                        <p>Login dulu kalau mau meninggalkan catatan atau ulasan pada resep ini.</p>
                        <div class="auth-prompt-actions">
                            <a href="login.php" class="btn-auth-primary">Login</a>
                            <a href="register.php" class="btn-auth-secondary">Daftar Akun</a>
                        </div>
                    </div>
                <?php else: ?>
                    <form action="resep.php?menu=<?php echo urlencode($resep['slug']); ?>" method="POST" style="margin-bottom: 1.2rem;">
                        <input type="hidden" name="kirim_komentar" value="1">
                        <div class="form-group">
                            <textarea name="pesan_komentar" rows="2" required placeholder="Contoh: Tadi aku kurangin gulanya dikit, hasilnya pas banget!"></textarea>
                        </div>
                        <button type="submit">Kirim Ulasan</button>
                    </form>
                <?php endif; ?>

                <?php if (mysqli_num_rows($qKomentar) === 0): ?>
                    <p style="color: #6b4423; font-style: italic; font-size: 0.9rem;">Belum ada ulasan untuk resep ini.</p>
                <?php else: ?>
                    <div class="diskusi-list">
                        <?php while ($k = mysqli_fetch_assoc($qKomentar)):
                            $kSaya = $isUser && ((int) $k['user_id'] === $userId);
                        ?>
                            <div class="diskusi-item <?php echo $k['is_admin'] ? 'diskusi-admin' : ($kSaya ? 'diskusi-saya' : ''); ?>">
                                <div class="diskusi-header">
                                    <div class="diskusi-meta">
                                        <?php if ($k['is_admin']): ?>
                                            <span class="badge-admin">ADMIN</span>
                                        <?php elseif ($kSaya): ?>
                                            <span class="nama-saya"><?php echo htmlspecialchars($k['tampil_nama']); ?></span>
                                            <span class="tag-kamu">(Kamu)</span>
                                        <?php else: ?>
                                            <strong><?php echo htmlspecialchars($k['tampil_nama']); ?></strong>
                                        <?php endif; ?>
                                        <small class="diskusi-waktu"><?php echo formatTanggal($k['tanggal']); ?></small>
                                    </div>
                                    <?php if ($isAdmin || $kSaya): ?>
                                        <a href="resep.php?menu=<?php echo urlencode($resep['slug']); ?>&hapus_komentar=<?php echo (int) $k['id']; ?>" class="btn-hapus" onclick="return confirm('Hapus ulasan ini?');">Hapus</a>
                                    <?php endif; ?>
                                </div>
                                <p class="diskusi-pesan"><?php echo nl2br(htmlspecialchars($k['pesan'])); ?></p>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script src="script.js?v=11"></script>
</body>
</html>