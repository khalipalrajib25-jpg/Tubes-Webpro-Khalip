<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php");
    exit();
}
include '../koneksi.php';

$sukses = "";
$error = "";
$editData = null;

function buatSlug($teks) {
    $slug = strtolower(trim($teks));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    return trim($slug, '-');
}

// === HAPUS ===
if (isset($_GET['hapus'])) {
    $idHapus = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM resep WHERE id = $idHapus");
    header("Location: resep.php?status=hapus");
    exit();
}

// === MODE EDIT ===
if (isset($_GET['edit'])) {
    $idEdit = (int) $_GET['edit'];
    $qEdit = mysqli_query($conn, "SELECT * FROM resep WHERE id = $idEdit");
    $editData = mysqli_fetch_assoc($qEdit);
}

// === TAMBAH / UPDATE ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idPost    = isset($_POST['id']) ? (int) $_POST['id'] : 0;
    $judul     = trim($_POST['judul']);
    $kategori  = $_POST['kategori'];
    $waktu     = trim($_POST['waktu']) ?: '20 Menit';
    $porsi     = trim($_POST['porsi']) ?: '2 Porsi';
    $kesulitan = trim($_POST['kesulitan']) ?: 'Mudah';
    $bahan     = trim($_POST['bahan']);
    $langkah   = trim($_POST['langkah']);
    $gambarLama = trim($_POST['gambar_lama']);

    if (empty($judul) || empty($bahan) || empty($langkah)) {
        $error = "Judul, bahan, dan langkah wajib diisi!";
    } else {
        $gambarPath = $gambarLama;

        // Upload foto baru jika dipilih
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            if (!in_array($ext, $allowed)) {
                $error = "Format foto harus jpg, jpeg, png, atau webp!";
            } else {
                $namaFile = buatSlug($judul) . '-' . time() . '.' . $ext;
                $tujuan = '../Gambar/' . $namaFile;
                if (move_uploaded_file($_FILES['gambar']['tmp_name'], $tujuan)) {
                    $gambarPath = 'Gambar/' . $namaFile;
                } else {
                    $error = "Gagal mengupload foto ke folder Gambar/.";
                }
            }
        }

        if (empty($error)) {
            $judul_s     = mysqli_real_escape_string($conn, $judul);
            $kat_s       = mysqli_real_escape_string($conn, $kategori);
            $waktu_s     = mysqli_real_escape_string($conn, $waktu);
            $porsi_s     = mysqli_real_escape_string($conn, $porsi);
            $kesulitan_s = mysqli_real_escape_string($conn, $kesulitan);
            $bahan_s     = mysqli_real_escape_string($conn, $bahan);
            $langkah_s   = mysqli_real_escape_string($conn, $langkah);
            $gambar_s    = mysqli_real_escape_string($conn, $gambarPath ?: 'Gambar/ayam goreng crispy.jpg');

            if ($idPost > 0) {
                $sql = "UPDATE resep SET judul='$judul_s', kategori='$kat_s', gambar='$gambar_s', waktu='$waktu_s', porsi='$porsi_s', kesulitan='$kesulitan_s', bahan='$bahan_s', langkah='$langkah_s' WHERE id=$idPost";
                mysqli_query($conn, $sql);
                header("Location: resep.php?status=update");
                exit();
            } else {
                $slug = buatSlug($judul);
                $cekSlug = mysqli_query($conn, "SELECT id FROM resep WHERE slug = '$slug'");
                if (mysqli_num_rows($cekSlug) > 0) $slug .= '-' . time();
                $sql = "INSERT INTO resep (slug, judul, kategori, gambar, waktu, porsi, kesulitan, bahan, langkah) VALUES ('$slug', '$judul_s', '$kat_s', '$gambar_s', '$waktu_s', '$porsi_s', '$kesulitan_s', '$bahan_s', '$langkah_s')";
                mysqli_query($conn, $sql);
                header("Location: resep.php?status=tambah");
                exit();
            }
        }
    }
}

if (isset($_GET['status'])) {
    if ($_GET['status'] === 'tambah') $sukses = "Resep baru berhasil ditambahkan!";
    elseif ($_GET['status'] === 'update') $sukses = "Resep berhasil diperbarui!";
    elseif ($_GET['status'] === 'hapus') $sukses = "Resep berhasil dihapus.";
}

$semuaResep = mysqli_query($conn, "SELECT * FROM resep ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Kelola Resep</title>
    <link rel="stylesheet" href="../style.css?v=13">
</head>
<body>
    <div class="container">
        <aside class="sidebar">
            <h2>Admin Panel</h2>
            <nav class="nav-menu">
                <a href="dashboard.php">Dashboard</a>
                <a href="resep.php" class="active">Kelola Resep</a>
                <a href="../katalog.php">Lihat Katalog</a>
                <a href="../diskusi.php">Forum Diskusi</a>
                <a href="logout.php" style="color: #c9302c;">Logout</a>
            </nav>
        </aside>

        <main class="main">
            <div class="content-box" style="max-width: 900px; margin-bottom: 1.5rem;">
                <h2><?php echo $editData ? 'Edit Resep' : 'Tambah Resep Baru'; ?></h2>
                <?php if ($sukses): ?><div class="sukses"><?php echo $sukses; ?></div><?php endif; ?>
                <?php if ($error): ?><div class="error" style="margin-bottom: 0.8rem;"><?php echo $error; ?></div><?php endif; ?>

                <form action="resep.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $editData['id'] ?? 0; ?>">
                    <input type="hidden" name="gambar_lama" value="<?php echo htmlspecialchars($editData['gambar'] ?? ''); ?>">

                    <div class="form-group">
                        <label>Judul Resep</label>
                        <input type="text" name="judul" required value="<?php echo htmlspecialchars($editData['judul'] ?? ''); ?>" placeholder="Contoh: Rendang Daging">
                    </div>

                    <div class="form-grid-4">
                        <div class="form-group">
                            <label>Kategori</label>
                            <select name="kategori">
                                <?php $kat = $editData['kategori'] ?? 'makanan'; ?>
                                <option value="makanan" <?php echo $kat === 'makanan' ? 'selected' : ''; ?>>Makanan Berat</option>
                                <option value="camilan" <?php echo $kat === 'camilan' ? 'selected' : ''; ?>>Camilan</option>
                                <option value="minuman" <?php echo $kat === 'minuman' ? 'selected' : ''; ?>>Minuman</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Waktu</label>
                            <input type="text" name="waktu" value="<?php echo htmlspecialchars($editData['waktu'] ?? '20 Menit'); ?>">
                        </div>
                        <div class="form-group">
                            <label>Porsi</label>
                            <input type="text" name="porsi" value="<?php echo htmlspecialchars($editData['porsi'] ?? '2 Porsi'); ?>">
                        </div>
                        <div class="form-group">
                            <label>Tingkat</label>
                            <select name="kesulitan">
                                <?php $lvl = $editData['kesulitan'] ?? 'Mudah'; ?>
                                <option value="Mudah" <?php echo $lvl === 'Mudah' ? 'selected' : ''; ?>>Mudah</option>
                                <option value="Sedang" <?php echo $lvl === 'Sedang' ? 'selected' : ''; ?>>Sedang</option>
                                <option value="Sulit" <?php echo $lvl === 'Sulit' ? 'selected' : ''; ?>>Sulit</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Upload Foto Resep <?php echo $editData ? '(kosongkan jika tidak ganti foto)' : ''; ?></label>
                        <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp">
                    </div>

                    <div class="form-group">
                        <label>Bahan-bahan (satu baris per bahan)</label>
                        <textarea name="bahan" rows="4" required placeholder="500g Daging Ayam&#10;2 siung Bawang Putih"><?php echo htmlspecialchars($editData['bahan'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Langkah Pembuatan (satu baris per langkah)</label>
                        <textarea name="langkah" rows="4" required placeholder="Tumis bumbu sampai harum.&#10;Masukkan bahan utama dan masak hingga matang."><?php echo htmlspecialchars($editData['langkah'] ?? ''); ?></textarea>
                    </div>

                    <div style="display: flex; gap: 0.6rem;">
                        <button type="submit"><?php echo $editData ? 'Simpan Perubahan' : 'Tambah Resep'; ?></button>
                        <?php if ($editData): ?>
                            <a href="resep.php" class="btn-auth-secondary" style="white-space: nowrap; display: flex; align-items: center;">Batal</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <div class="content-box" style="max-width: 900px;">
                <h3 style="margin-top: 0;">Daftar Semua Resep (<?php echo mysqli_num_rows($semuaResep); ?>)</h3>
                <div class="admin-resep-list">
                    <?php while ($r = mysqli_fetch_assoc($semuaResep)): ?>
                        <div class="admin-resep-item">
                            <img src="../<?php echo htmlspecialchars($r['gambar']); ?>" alt="<?php echo htmlspecialchars($r['judul']); ?>">
                            <div class="admin-resep-info">
                                <strong><?php echo htmlspecialchars($r['judul']); ?></strong>
                                <small><?php echo ucfirst($r['kategori']); ?> · <?php echo htmlspecialchars($r['waktu']); ?> · <?php echo htmlspecialchars($r['porsi']); ?></small>
                            </div>
                            <div class="diskusi-aksi">
                                <a href="resep.php?edit=<?php echo $r['id']; ?>" class="btn-edit">Edit</a>
                                <a href="resep.php?hapus=<?php echo $r['id']; ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus resep ini?');">Hapus</a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>