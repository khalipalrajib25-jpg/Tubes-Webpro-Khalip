-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 31, 2026 at 08:27 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_resep`
--

-- --------------------------------------------------------

--
-- Table structure for table `komentar_resep`
--

CREATE TABLE `komentar_resep` (
  `id` int(11) NOT NULL,
  `resep_slug` varchar(100) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `pesan` text NOT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `resep`
--

CREATE TABLE `resep` (
  `id` int(11) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `kategori` enum('makanan','camilan','minuman') NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `waktu` varchar(50) NOT NULL DEFAULT '20 Menit',
  `porsi` varchar(50) NOT NULL DEFAULT '2 Porsi',
  `kesulitan` varchar(50) NOT NULL DEFAULT 'Mudah',
  `bahan` text NOT NULL,
  `langkah` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `resep`
--

INSERT INTO `resep` (`id`, `slug`, `judul`, `kategori`, `gambar`, `waktu`, `porsi`, `kesulitan`, `bahan`, `langkah`, `created_at`) VALUES
(1, 'ayam-goreng', 'Ayam Goreng Crispy', 'makanan', 'Gambar/ayam goreng crispy.jpg', '35 Menit', '4 Porsi', 'Sedang', '500g Daging Ayam\n250g Tepung Terigu Berbumbu\n1 sdt Bawang Putih Bubuk\nMinyak Goreng', 'Bumbui ayam dan diamkan 15 menit.\nBalur ke tepung kering, celup air es, balur tepung lagi.\nGoreng hingga cokelat keemasan.', '2026-12-28 13:36:53'),
(2, 'mie-goreng', 'Mie Goreng Telor', 'makanan', 'Gambar/mie goreng telor.jpg', '15 Menit', '1 Porsi', 'Mudah', '1 bungkus Mie Telor\n1 butir Telur Ayam\n2 siung Bawang Merah & Putih\nKecap Manis & Garam', 'Rebus mie hingga matang lalu tiriskan.\nTumis bumbu halus dan orak-arik telur.\nMasukkan mie dan kecap, aduk hingga merata.', '2026-12-28 13:36:53'),
(3, 'nasi-goreng', 'Nasi Goreng Spesial', 'makanan', 'Gambar/nasing goreng spesial.jpg', '15 Menit', '1 Porsi', 'Mudah', '1 piring Nasi Dingin\n1 butir Telur Ceplok\nKecap Manis & Garam\nKerupuk Pelengkap', 'Tumis bumbu halus sampai harum.\nMasukkan nasi dan kecap, aduk rata.\nSajikan hangat dengan telur ceplok.', '2026-12-28 13:36:53'),
(4, 'soto-ayam', 'Soto Ayam Lamongan', 'makanan', 'Gambar/soto ayam.jpg', '45 Menit', '4 Porsi', 'Sedang', '500g Dada Ayam\n1.5L Air\n1 batang Serai & 2 lembar Daun Jeruk\nBumbu halus (bawang, kunyit, jahe)\nSoun, kol, telur rebus, & jeruk nipis', 'Rebus ayam sampai empuk, angkat lalu suwir.\nTumis bumbu halus bersama serai dan daun jeruk, masukkan ke kuah kaldu.\nSajikan soun, kol, ayam suwir, dan telur rebus lalu siram kuah panas.', '2026-12-28 13:36:53'),
(5, 'ayam-geprek', 'Ayam Geprek Sambal Bawang', 'makanan', 'Gambar/ayam geprek.jpg', '20 Menit', '2 Porsi', 'Mudah', '2 potong Ayam Goreng Crispy\n10 buah Cabai Rawit Merah\n3 siung Bawang Putih\nGaram & Kaldu Bubuk secukupnya\n2 sdm Minyak Goreng Panas', 'Ulek kasar cabai rawit, bawang putih, garam, dan kaldu bubuk.\nSiram ulekan sambal dengan minyak goreng panas, aduk rata.\nLetakkan ayam goreng di atas sambal lalu geprek hingga merata.', '2026-12-28 13:36:53'),
(6, 'tahu-tempe-bacem', 'Tahu Tempe Bacem', 'makanan', 'Gambar/tahu tempe bacem.jpg', '40 Menit', '4 Porsi', 'Mudah', '1 papan Tempe & 6 potong Tahu\n500ml Air Kelapa / Air Biasa\n3 sdm Gula Merah & 2 sdm Kecap Manis\n2 lembar Daun Salam & 1 sdt Ketumbar\nBawang merah & bawang putih halus', 'Masukkan tahu, tempe, semua bumbu, dan air kelapa ke dalam wajan.\nMasak dengan api kecil hingga bumbu meresap dan air menyusut.\nGoreng sebentar di minyak panas sampai kecokelatan lalu sajikan.', '2026-12-28 13:36:53'),
(7, 'pancake', 'Pancake Pisang', 'camilan', 'Gambar/pancakage.jpg', '15 Menit', '2 Porsi', 'Mudah', '1 buah Pisang Halus\n100g Tepung Terigu\n150ml Susu Cair\nMadu / Sirup', 'Aduk rata semua bahan adonan.\nTuang 1 sendok sayur ke teflon panas.\nMasak hingga matang dan sajikan dengan madu.', '2026-12-28 13:36:53'),
(8, 'pisang-goreng', 'Pisang Goreng Crispy', 'camilan', 'Gambar/pisang goreng.jpg', '20 Menit', '3 Porsi', 'Mudah', '1 sisir Pisang Kepok\n100g Tepung Terigu\n2 sdm Tepung Beras\n1 sdm Gula Pasir & sejumput Garam\nAir es secukupnya', 'Belah pisang bentuk kipas sesuai selera.\nCampur tepung terigu, tepung beras, gula, garam, dan air hingga mengental.\nCelupkan pisang ke adonan lalu goreng hingga garing keemasan.', '2026-12-28 13:36:53'),
(9, 'risoles-mayo', 'Risoles Mayo', 'camilan', 'Gambar/risoles mayo.jpg', '35 Menit', '5 Porsi', 'Sedang', '10 lembar Kulit Risoles\nMayones & Saus Sambal secukupnya\n2 butir Telur Rebus (potong)\n4 potong Smoked Beef / Sosis\nTepung panir & kocokan telur', 'Isi kulit risoles dengan smoked beef, telur rebus, mayones, dan saus.\nLipat rapi menyerupai amplop, celupkan ke telur lalu balur tepung panir.\nGoreng dengan api sedang hingga kuning keemasan dan tiriskan.', '2026-12-28 13:36:53'),
(10, 'es-teh-lemon', 'Es Teh Lemon Segar', 'minuman', 'Gambar/es teh lemon.jpg', '10 Menit', '2 Gelas', 'Mudah', '2 kantong Teh Hitam\n250ml Air Panas\n1 buah Lemon (peras & iris tipis)\n3 sdm Gula Pasir / Madu\nEs Batu secukupnya', 'Seduh kantong teh dan gula dengan air panas hingga larut, lalu diamkan agak hangat.\nSiapkan gelas berisi es batu dan irisan buah lemon.\nTuang air teh dan perasan air lemon ke dalam gelas, aduk rata dan sajikan dingin.', '2026-12-28 13:36:53'),
(11, 'es-kopi-susu', 'Es Kopi Susu Gula Aren', 'minuman', 'Gambar/es kopi susu.jpg', '5 Menit', '1 Gelas', 'Mudah', '2 sdt Kopi Bubuk Hitam (tanpa ampas)\n50ml Air Panas\n30ml Gula Aren Cair\n120ml Susu UHT Full Cream\nEs Batu secukupnya', 'Seduh kopi bubuk dengan air panas, aduk rata dan sisihkan.\nTuang gula aren cair ke dasar gelas, lalu masukkan es batu hingga penuh.\nTuang susu UHT perlahan, kemudian tambahkan seduhan kopi di bagian paling atas.', '2026-12-28 13:36:53'),
(12, 'jus-alpukat', 'Jus Alpukat Cokelat', 'minuman', 'Gambar/jus alpukat.jpg', '10 Menit', '1 Gelas', 'Mudah', '1 buah Alpukat Matang\n150ml Susu UHT / Air Dingin\n2 sdm Susu Kental Manis Putih\nSusu Kental Manis Cokelat secukupnya\nEs Batu secukupnya', 'Blender daging alpukat, susu, SKM putih, dan es batu hingga halus.\nTuangkan SKM cokelat memutar di bagian dinding dalam gelas.\nTuang jus alpukat ke dalam gelas dan sajikan dingin.', '2026-12-28 13:36:53'),
(13, 'wedang-jahe', 'Wedang Jahe Hangat', 'minuman', 'Gambar/wedang jahe.jpg', '15 Menit', '2 Gelas', 'Mudah', '1 ruas besar Jahe (bakar & memarkan)\r\n400ml Air\r\n2 sdm Gula Merah sisir\r\n1 batang Serai (memarkan)\r\n1 lembar Daun Pandan', 'Rebus air bersama jahe, serai, dan daun pandan hingga harum.\r\nMasukkan gula merah dan masak sampai larut sempurna.\r\nSaring ke dalam gelas dan nikmati selagi hangat.', '2026-12-28 13:36:53'),
(14, 'es-cokelat', 'Es Cokelat Klasik', 'minuman', 'Gambar/es cokelat.jpg', '5 Menit', '1 Gelas', 'Mudah', '3 sdm Bubuk Cokelat\r\n2 sdm Gula Pasir\r\n50ml Air Panas\r\n150ml Susu UHT Full Cream\r\nEs Batu secukupnya', 'Larutkan bubuk cokelat dan gula pasir dengan air panas hingga tidak menggumpal.\r\nSiapkan gelas berisi es batu secukupnya.\r\nTuang susu UHT dan campuran cokelat, aduk rata sebelum diminum.', '2026-12-28 13:36:53'),
(15, 'es-jeruk-nipis', 'Es Jeruk Nipis Madu', 'minuman', 'Gambar/es jeruk nipis.jpg', '5 Menit', '1 Gelas', 'Mudah', '2 buah Jeruk Nipis\n2 sdm Madu Murni\n250ml Air Dingin\nEs Batu secukupnya', 'Peras air jeruk nipis ke dalam gelas lalu buang bijinya.\nTambahkan madu dan air dingin, aduk sampai tercampur rata.\nMasukkan es batu dan irisan tipis jeruk nipis sebagai hiasan.', '2026-12-28 13:36:53');

-- --------------------------------------------------------

--
-- Table structure for table `saran_likes`
--

CREATE TABLE `saran_likes` (
  `id` int(11) NOT NULL,
  `saran_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `saran_resep`
--

CREATE TABLE `saran_resep` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `pesan` text NOT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_admin` tinyint(1) DEFAULT 0,
  `parent_id` int(11) DEFAULT NULL,
  `is_pinned` tinyint(1) NOT NULL DEFAULT 0,
  `kategori` varchar(30) NOT NULL DEFAULT 'Umum'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `saran_resep`
--

INSERT INTO `saran_resep` (`id`, `user_id`, `nama`, `email`, `pesan`, `tanggal`, `is_admin`, `parent_id`, `is_pinned`, `kategori`) VALUES
(6, NULL, 'Admin', 'admin@resepkita.local', 'Selamat datang di website resep kita harap memberikan resep dengan bijak dan sopan!', '2026-12-27 13:33:47', 1, NULL, 1, 'Umum'),
(10, NULL, 'ADMIN', '', 'Baik ka', '2026-12-31 06:54:01', 1, 9, 0, 'Request Resep');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `created_at`) VALUES
(1, 'Muhamad Khalip Al Rajib', 'khalipalrajib@gmail.com', '$2y$10$6/MHVYCXUnsPRgr5.sDNluOoWru.WR5HjMFZqq65LmynmVNmmALmm', '2026-12-31 07:11:10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `komentar_resep`
--
ALTER TABLE `komentar_resep`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `resep`
--
ALTER TABLE `resep`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `saran_likes`
--
ALTER TABLE `saran_likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unik_like` (`saran_id`,`user_id`);

--
-- Indexes for table `saran_resep`
--
ALTER TABLE `saran_resep`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_saran_user` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `komentar_resep`
--
ALTER TABLE `komentar_resep`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `resep`
--
ALTER TABLE `resep`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `saran_likes`
--
ALTER TABLE `saran_likes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `saran_resep`
--
ALTER TABLE `saran_resep`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `saran_resep`
--
ALTER TABLE `saran_resep`
  ADD CONSTRAINT `fk_saran_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
