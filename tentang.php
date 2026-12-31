<?php
session_start();
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resep Kita - Tentang Kami</title>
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
                <a href="tentang.php" class="active">Tentang Kami</a>
                <a href="diskusi.php">Forum Diskusi</a>
                <?php if (isset($_SESSION['admin']) && $_SESSION['admin'] === true): ?>
                    <a href="admin/dashboard.php" style="color: #d95e16; border-top: 2px solid #d95e16; margin-top: 0.8rem; padding-top: 0.8rem;">← Panel Admin</a>
                <?php endif; ?>
            </nav>
        </aside>

        <main class="main">
            <div class="content-box">
                <h2 style="margin-bottom: 0.6rem;">Tentang Resep Kita</h2>
                <p style="line-height: 1.7; margin-bottom: 1rem;">
                    Berawal dari satu pertanyaan sederhana setiap hari: <em>"Hari ini enaknya masak apa ya?"</em> <strong>Resep Kita</strong> hadir sebagai ruang buat siapa saja yang pengen masak enak di rumah tanpa ribet dan tanpa bahan yang susah dicari.
                </p>
                <p style="line-height: 1.7; margin-bottom: 1.2rem;">
                    Mau lagi butuh ide makan siang cepat, camilan sore buat teman santai, atau minuman segar pas cuaca lagi panas—semuanya dirangkum langsung dengan takaran yang jelas dan langkah yang gampang diikuti, bahkan buat pemula sekalipun.
                </p>

                <h3 style="margin-bottom: 0.5rem;">Apa yang Bisa Kamu Temukan di Sini?</h3>
                <ul style="line-height: 1.8; margin-bottom: 1.2rem;">
                    <li><strong>Menu Harian Praktis:</strong> Pilihan makanan berat, camilan, dan minuman segar yang cocok buat dapur rumah maupun anak kos.</li>
                    <li><strong>Panduan Anti Ribet:</strong> Bahan yang akrab di sekitar dan cara masak yang langsung ke intinya.</li>
                    <li><strong>Ruang Ngobrol Bareng:</strong> Punya tips masak, pertanyaan, atau mau request menu baru? Langsung mampir dan ngobrol di halaman <a href="diskusi.php" style="color: #d95e16; font-weight: bold;">Forum Diskusi</a>.</li>
                </ul>

                <div style="background-color: #fff3e6; border-left: 4px solid #d95e16; padding: 0.9rem 1rem; border-radius: 6px;">
                    <p style="line-height: 1.6; font-size: 0.92rem; margin: 0;">
                        <strong>Salam hangat dari dapur kami,</strong><br>
                        Tim Resep Kita — Karena masakan paling enak selalu punya cerita dari dapur sendiri.
                    </p>
                </div>
            </div>
        </main>
    </div>
</body>
</html>