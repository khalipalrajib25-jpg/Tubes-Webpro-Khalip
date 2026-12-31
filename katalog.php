<?php
session_start();
include 'koneksi.php';

$result = mysqli_query($conn, "SELECT slug, judul, kategori, gambar FROM resep ORDER BY FIELD(kategori, 'makanan', 'camilan', 'minuman'), id ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resep Kita - Resep Makanan</title>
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
                <a href="index.php">Beranda</a>
                <a href="katalog.php" class="active">Resep Makanan</a>
                <a href="tentang.php">Tentang Kami</a>
                <a href="diskusi.php">Forum Diskusi</a>
                <?php if (isset($_SESSION['admin']) && $_SESSION['admin'] === true): ?>
                    <a href="admin/dashboard.php" style="color: #d95e16; border-top: 2px solid #d95e16; margin-top: 0.8rem; padding-top: 0.8rem;">← Panel Admin</a>
                <?php endif; ?>
            </nav>
        </aside>

        <main class="main">
            <div class="search-container">
                <input type="text" placeholder="Cari Resep..." class="search-input">
            </div>

            <div class="category-slider">
                <button class="cat-btn active" data-filter="semua">Semua Menu</button>
                <button class="cat-btn" data-filter="makanan">Makanan Berat</button>
                <button class="cat-btn" data-filter="camilan">Camilan</button>
                <button class="cat-btn" data-filter="minuman">Minuman</button>
                <button class="cat-btn" data-filter="favorit">Favorit</button>
            </div>

            <div class="menu-grid">
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="card-wrap" data-kategori="<?php echo htmlspecialchars($row['kategori']); ?>" data-slug="<?php echo htmlspecialchars($row['slug']); ?>">
                        <button type="button" class="btn-fav" data-slug="<?php echo htmlspecialchars($row['slug']); ?>" title="Simpan ke Favorit">🤍</button>
                        <a href="resep.php?menu=<?php echo urlencode($row['slug']); ?>" class="card">
                            <div class="card-img-box">
                                <img src="<?php echo htmlspecialchars($row['gambar']); ?>" alt="<?php echo htmlspecialchars($row['judul']); ?>">
                            </div>
                            <div class="card-footer"><span><?php echo htmlspecialchars($row['judul']); ?></span></div>
                        </a>
                    </div>
                <?php endwhile; ?>
            </div>

            <p id="pesanKosong" class="empty-message" style="display: none;">
                Yah, resep yang kamu cari tidak ditemukan. Coba kata kunci lain!
            </p>
        </main>
    </div>

    <script src="script.js?v=11"></script>
</body>
</html>