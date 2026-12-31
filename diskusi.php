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

$daftarTopik = ['Request Resep', 'Tips Masak', 'Tanya Jawab', 'Umum'];
$sukses = "";
$error  = "";

function formatTanggal($datetime) {
    $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $ts = strtotime($datetime);
    return date('d', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y, H:i', $ts);
}

function classTopik($topik) {
    if ($topik === 'Request Resep') return 'topik-request';
    if ($topik === 'Tips Masak') return 'topik-tips';
    if ($topik === 'Tanya Jawab') return 'topik-tanya';
    return 'topik-umum';
}

// === AKSI: PIN / UNPIN (KHUSUS ADMIN) ===
if ($isAdmin && isset($_GET['pin'])) {
    $idPin = (int) $_GET['pin'];
    mysqli_query($conn, "UPDATE saran_resep SET is_pinned = IF(is_pinned = 1, 0, 1) WHERE id = $idPin");
    header("Location: diskusi.php");
    exit();
}

// === AKSI: HAPUS PESAN (ADMIN ATAU PEMILIK) ===
if (isset($_GET['hapus']) && ($isAdmin || $isUser)) {
    $idHapus = (int) $_GET['hapus'];
    $qCek = mysqli_query($conn, "SELECT user_id FROM saran_resep WHERE id = $idHapus");
    if ($rowCek = mysqli_fetch_assoc($qCek)) {
        if ($isAdmin || ($isUser && (int) $rowCek['user_id'] === $userId)) {
            mysqli_query($conn, "DELETE FROM saran_likes WHERE saran_id = $idHapus OR saran_id IN (SELECT id FROM saran_resep WHERE parent_id = $idHapus)");
            mysqli_query($conn, "DELETE FROM saran_resep WHERE parent_id = $idHapus");
            mysqli_query($conn, "DELETE FROM saran_resep WHERE id = $idHapus");
        }
    }
    header("Location: diskusi.php?status=hapus");
    exit();
}

// === AKSI: TOGGLE SUKA / DUKUNG ===
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_like'])) {
    if (!$isUser) {
        header("Location: login.php");
        exit();
    }
    $saranId = (int) $_POST['saran_id'];
    $cekLike = mysqli_query($conn, "SELECT id FROM saran_likes WHERE saran_id = $saranId AND user_id = $userId");
    if (mysqli_num_rows($cekLike) > 0) {
        mysqli_query($conn, "DELETE FROM saran_likes WHERE saran_id = $saranId AND user_id = $userId");
    } else {
        mysqli_query($conn, "INSERT INTO saran_likes (saran_id, user_id) VALUES ($saranId, $userId)");
    }
    header("Location: diskusi.php#pesan-" . $saranId);
    exit();
}

// === AKSI: KIRIM PESAN BARU / BALASAN ===
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_pesan'])) {
    if (!$isAdmin && !$isUser) {
        $error = "Silakan login dulu untuk ikut berdiskusi.";
    } else {
        $pesan    = trim($_POST['pesan'] ?? '');
        $parentId = !empty($_POST['parent_id']) ? (int) $_POST['parent_id'] : null;
        $kategori = in_array($_POST['kategori'] ?? '', $daftarTopik) ? $_POST['kategori'] : 'Umum';
        $isPinned = ($isAdmin && isset($_POST['is_pinned']) && $parentId === null) ? 1 : 0;

        if (empty($pesan)) {
            $error = "Pesan tidak boleh kosong!";
        } else {
            $pesan_s = mysqli_real_escape_string($conn, $pesan);
            $kat_s   = mysqli_real_escape_string($conn, $kategori);
            $parentSql = $parentId ? $parentId : "NULL";

            if ($isAdmin) {
                $sql = "INSERT INTO saran_resep (user_id, nama, is_admin, pesan, parent_id, is_pinned, kategori)
                        VALUES (NULL, 'ADMIN', 1, '$pesan_s', $parentSql, $isPinned, '$kat_s')";
            } else {
                $nama_s = mysqli_real_escape_string($conn, $userNama);
                $sql = "INSERT INTO saran_resep (user_id, nama, is_admin, pesan, parent_id, is_pinned, kategori)
                        VALUES ($userId, '$nama_s', 0, '$pesan_s', $parentSql, 0, '$kat_s')";
            }

            if (mysqli_query($conn, $sql)) {
                header("Location: diskusi.php?status=kirim" . ($parentId ? "#pesan-" . $parentId : ""));
                exit();
            } else {
                $error = "Gagal mengirim pesan: " . mysqli_error($conn);
            }
        }
    }
}

if (isset($_GET['status'])) {
    if ($_GET['status'] === 'kirim') $sukses = "Pesan berhasil dikirim!";
    elseif ($_GET['status'] === 'hapus') $sukses = "Pesan berhasil dihapus.";
}

// === AMBIL SEMUA PESAN + JUMLAH LIKE ===
$filterTopik = isset($_GET['topik']) ? trim($_GET['topik']) : 'semua';
$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';

$qAll = "
    SELECT s.*,
           COALESCE(u.nama, s.nama) AS tampil_nama,
           (SELECT COUNT(*) FROM saran_likes sl WHERE sl.saran_id = s.id) AS total_like,
           (SELECT COUNT(*) FROM saran_likes sl2 WHERE sl2.saran_id = s.id AND sl2.user_id = $userId) AS sudah_like
    FROM saran_resep s
    LEFT JOIN users u ON s.user_id = u.id
    ORDER BY s.is_pinned DESC, s.id DESC
";
$resAll = mysqli_query($conn, $qAll);

$pesanUtama = [];
$balasanByParent = [];

while ($row = mysqli_fetch_assoc($resAll)) {
    if (!empty($row['parent_id'])) {
        $balasanByParent[(int) $row['parent_id']][] = $row;
    } else {
        $pesanUtama[] = $row;
    }
}

foreach ($balasanByParent as $pid => $arr) {
    $balasanByParent[$pid] = array_reverse($arr);
}

$pesanTampil = array_filter($pesanUtama, function($row) use ($filterTopik, $cari, $balasanByParent) {
    $cocokTopik = ($filterTopik === 'semua') || ($row['kategori'] === $filterTopik);
    if (!$cocokTopik) return false;
    if ($cari === '') return true;

    $kw = mb_strtolower($cari);
    if (mb_strpos(mb_strtolower($row['pesan']), $kw) !== false) return true;
    if (mb_strpos(mb_strtolower($row['tampil_nama']), $kw) !== false) return true;
    if (!empty($balasanByParent[(int) $row['id']])) {
        foreach ($balasanByParent[(int) $row['id']] as $rep) {
            if (mb_strpos(mb_strtolower($rep['pesan']), $kw) !== false) return true;
        }
    }
    return false;
});
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resep Kita - Forum Diskusi</title>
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
                <a href="katalog.php">Resep Makanan</a>
                <a href="tentang.php">Tentang Kami</a>
                <a href="diskusi.php" class="active">Forum Diskusi</a>
                <?php if ($isAdmin): ?>
                    <a href="admin/dashboard.php" style="color: #d95e16; border-top: 2px solid #d95e16; margin-top: 0.8rem; padding-top: 0.8rem;">← Panel Admin</a>
                <?php endif; ?>
            </nav>
        </aside>

        <main class="main">
            <div class="content-box" style="margin-bottom: 1.5rem;">
                <div class="forum-topbar">
                    <h2 style="margin-bottom: 0.25rem;">Forum Diskusi &amp; Request Resep</h2>
                    <?php if ($isAdmin): ?>
                        <div class="user-status"><span class="badge-admin">ADMIN</span> <span>|</span> <a href="admin/logout.php">Logout</a></div>
                    <?php elseif ($isUser): ?>
                        <div class="user-status">Hai, <strong><?php echo htmlspecialchars($userNama); ?></strong> <span>|</span> <a href="logout.php">Logout</a></div>
                    <?php endif; ?>
                </div>
                <p style="font-size: 0.92rem; color: #6b4423; margin-bottom: 1rem;">Bagikan tips masak, tanyakan resep, atau usulkan menu baru di sini.</p>

                <?php if ($sukses): ?><div class="sukses"><?php echo $sukses; ?></div><?php endif; ?>
                <?php if ($error): ?><div class="error" style="margin-bottom: 0.8rem;"><?php echo $error; ?></div><?php endif; ?>

                <?php if (!$isAdmin && !$isUser): ?>
                    <div class="auth-prompt">
                        <p>Login atau daftar dulu supaya kamu bisa ikut berdiskusi, membalas pesan, dan mendukung request resep.</p>
                        <div class="auth-prompt-actions">
                            <a href="login.php" class="btn-auth-primary">Login</a>
                            <a href="register.php" class="btn-auth-secondary">Daftar Akun</a>
                        </div>
                    </div>
                <?php else: ?>
                    <form action="diskusi.php" method="POST">
                        <input type="hidden" name="kirim_pesan" value="1">
                        <div class="form-group">
                            <label for="kategori">Pilih Topik</label>
                            <select name="kategori" id="kategori">
                                <?php foreach ($daftarTopik as $t): ?>
                                    <option value="<?php echo $t; ?>"><?php echo $t; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="pesan">Tulis Pesan</label>
                            <textarea name="pesan" id="pesan" rows="3" required placeholder="Contoh: Min, boleh tambahin resep seblak bandung dong!"></textarea>
                        </div>
                        <?php if ($isAdmin): ?>
                            <label class="pin-checkbox">
                                <input type="checkbox" name="is_pinned" value="1">
                                Sematkan (Pin) pengumuman ini di paling atas
                            </label>
                        <?php endif; ?>
                        <button type="submit">Kirim ke Forum</button>
                    </form>
                <?php endif; ?>
            </div>

            <div class="content-box">
                <h3 style="margin-top: 0;">Daftar Diskusi (<?php echo count($pesanTampil); ?>)</h3>

                <form method="GET" action="diskusi.php" class="forum-search-row">
                    <input type="hidden" name="topik" value="<?php echo htmlspecialchars($filterTopik); ?>">
                    <input type="text" name="cari" value="<?php echo htmlspecialchars($cari); ?>" placeholder="Cari obrolan atau nama..." class="forum-search-input">
                    <button type="submit" class="btn-forum-search">Cari</button>
                    <?php if ($cari !== ''): ?>
                        <a href="diskusi.php?topik=<?php echo urlencode($filterTopik); ?>" class="btn-auth-secondary" style="padding: 0.5rem 0.8rem;">Reset</a>
                    <?php endif; ?>
                </form>

                <div class="forum-filter-tabs">
                    <a href="diskusi.php?topik=semua<?php echo $cari !== '' ? '&cari=' . urlencode($cari) : ''; ?>" class="forum-tab <?php echo $filterTopik === 'semua' ? 'active' : ''; ?>">Semua</a>
                    <?php foreach ($daftarTopik as $t): ?>
                        <a href="diskusi.php?topik=<?php echo urlencode($t); ?><?php echo $cari !== '' ? '&cari=' . urlencode($cari) : ''; ?>" class="forum-tab <?php echo $filterTopik === $t ? 'active' : ''; ?>"><?php echo $t; ?></a>
                    <?php endforeach; ?>
                </div>

                <?php if (count($pesanTampil) === 0): ?>
                    <p style="color: #6b4423; font-style: italic; font-size: 0.92rem;">Tidak ada diskusi yang cocok. Coba kata kunci atau topik lain.</p>
                <?php else: ?>
                    <div class="diskusi-list">
                        <?php foreach ($pesanTampil as $row):
                            $idPesan = (int) $row['id'];
                            $milikSaya = $isUser && ((int) $row['user_id'] === $userId);
                            $kelasItem = 'diskusi-item';
                            if ($row['is_admin']) $kelasItem .= ' diskusi-admin';
                            elseif ($milikSaya) $kelasItem .= ' diskusi-saya';
                            if ($row['is_pinned']) $kelasItem .= ' diskusi-pinned';
                        ?>
                            <div class="<?php echo $kelasItem; ?>" id="pesan-<?php echo $idPesan; ?>">
                                <div class="diskusi-header">
                                    <div class="diskusi-meta">
                                        <?php if ($row['is_pinned']): ?>
                                            <span class="badge-pin">📌 Disematkan</span>
                                        <?php endif; ?>
                                        <?php if ($row['is_admin']): ?>
                                            <span class="badge-admin">ADMIN</span>
                                        <?php elseif ($milikSaya): ?>
                                            <span class="nama-saya"><?php echo htmlspecialchars($row['tampil_nama']); ?></span>
                                            <span class="tag-kamu">(Kamu)</span>
                                        <?php else: ?>
                                            <strong><?php echo htmlspecialchars($row['tampil_nama']); ?></strong>
                                        <?php endif; ?>
                                        <span class="badge-topik <?php echo classTopik($row['kategori']); ?>"><?php echo htmlspecialchars($row['kategori']); ?></span>
                                        <small class="diskusi-waktu"><?php echo formatTanggal($row['tanggal']); ?></small>
                                    </div>

                                    <div class="diskusi-aksi">
                                        <?php if ($isAdmin): ?>
                                            <a href="diskusi.php?pin=<?php echo $idPesan; ?>" class="btn-pin-aksi"><?php echo $row['is_pinned'] ? 'Lepas Pin' : 'Pin'; ?></a>
                                        <?php endif; ?>
                                        <?php if ($milikSaya): ?>
                                            <a href="edit_diskusi.php?id=<?php echo $idPesan; ?>" class="btn-edit">Edit</a>
                                        <?php endif; ?>
                                        <?php if ($isAdmin || $milikSaya): ?>
                                            <a href="diskusi.php?hapus=<?php echo $idPesan; ?>" class="btn-hapus" onclick="return confirm('Hapus pesan ini beserta semua balasannya?');">Hapus</a>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <p class="diskusi-pesan"><?php echo nl2br(htmlspecialchars($row['pesan'])); ?></p>

                                <div class="diskusi-footer-aksi">
                                    <form action="diskusi.php" method="POST" style="display: inline;">
                                        <input type="hidden" name="toggle_like" value="1">
                                        <input type="hidden" name="saran_id" value="<?php echo $idPesan; ?>">
                                        <button type="submit" class="btn-like <?php echo $row['sudah_like'] ? 'liked' : ''; ?>" title="Dukung">
                                            👍 <span><?php echo (int) $row['total_like']; ?></span>
                                        </button>
                                    </form>
                                    <?php if ($isAdmin || $isUser): ?>
                                        <button type="button" class="btn-reply-toggle" onclick="toggleReplyForm(<?php echo $idPesan; ?>)">💬 Balas</button>
                                    <?php endif; ?>
                                </div>

                                <?php if ($isAdmin || $isUser): ?>
                                    <form action="diskusi.php" method="POST" class="reply-form" id="reply-form-<?php echo $idPesan; ?>" style="display: none;">
                                        <input type="hidden" name="kirim_pesan" value="1">
                                        <input type="hidden" name="parent_id" value="<?php echo $idPesan; ?>">
                                        <input type="hidden" name="kategori" value="<?php echo htmlspecialchars($row['kategori']); ?>">
                                        <textarea name="pesan" rows="2" required placeholder="Tulis balasan untuk <?php echo htmlspecialchars($row['tampil_nama']); ?>..."></textarea>
                                        <div class="reply-form-actions">
                                            <button type="submit" class="btn-reply-send">Kirim Balasan</button>
                                            <button type="button" class="btn-reply-cancel" onclick="toggleReplyForm(<?php echo $idPesan; ?>)">Batal</button>
                                        </div>
                                    </form>
                                <?php endif; ?>

                                <?php if (!empty($balasanByParent[$idPesan])): ?>
                                    <div class="reply-list">
                                        <?php foreach ($balasanByParent[$idPesan] as $rep):
                                            $repSaya = $isUser && ((int) $rep['user_id'] === $userId);
                                        ?>
                                            <div class="reply-item <?php echo $rep['is_admin'] ? 'reply-admin' : ($repSaya ? 'reply-saya' : ''); ?>">
                                                <div class="diskusi-header" style="margin-bottom: 0.25rem;">
                                                    <div class="diskusi-meta">
                                                        <?php if ($rep['is_admin']): ?>
                                                            <span class="badge-admin">ADMIN</span>
                                                        <?php elseif ($repSaya): ?>
                                                            <span class="nama-saya"><?php echo htmlspecialchars($rep['tampil_nama']); ?></span>
                                                            <span class="tag-kamu">(Kamu)</span>
                                                        <?php else: ?>
                                                            <strong><?php echo htmlspecialchars($rep['tampil_nama']); ?></strong>
                                                        <?php endif; ?>
                                                        <small class="diskusi-waktu"><?php echo formatTanggal($rep['tanggal']); ?></small>
                                                    </div>
                                                    <?php if ($isAdmin || $repSaya): ?>
                                                        <a href="diskusi.php?hapus=<?php echo (int) $rep['id']; ?>" class="btn-hapus" style="padding: 0.18rem 0.5rem; font-size: 0.72rem;" onclick="return confirm('Hapus balasan ini?');">Hapus</a>
                                                    <?php endif; ?>
                                                </div>
                                                <p class="diskusi-pesan" style="font-size: 0.88rem;"><?php echo nl2br(htmlspecialchars($rep['pesan'])); ?></p>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script>
        function toggleReplyForm(id) {
            const form = document.getElementById('reply-form-' + id);
            if (!form) return;
            form.style.display = (form.style.display === 'none' || form.style.display === '') ? 'block' : 'none';
            if (form.style.display === 'block') {
                const ta = form.querySelector('textarea');
                if (ta) ta.focus();
            }
        }
    </script>
</body>
</html>