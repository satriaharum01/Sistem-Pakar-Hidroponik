-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 18, 2022 at 01:36 PM
-- Server version: 10.4.11-MariaDB
-- PHP Version: 8.0.7

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hidroponik`
--

-- --------------------------------------------------------

--
-- Table structure for table `detail_hasil`
--

CREATE TABLE `detail_hasil` (
  `id_detail` int(11) NOT NULL,
  `id_gejala` int(11) NOT NULL,
  `id_hasil` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `detail_hasil`
--

INSERT INTO `detail_hasil` (`id_detail`, `id_gejala`, `id_hasil`) VALUES
(1, 1, 1),
(2, 1, 1),
(3, 1, 1),
(4, 1, 1),
(5, 1, 1),
(6, 1, 1),
(7, 1, 1),
(8, 1, 2),
(9, 1, 2),
(10, 1, 2),
(11, 1, 2),
(12, 1, 2),
(13, 1, 2),
(14, 1, 2),
(15, 2, 3),
(16, 3, 3),
(17, 7, 3),
(18, 17, 3),
(19, 0, 3),
(20, 0, 3),
(21, 0, 3),
(22, 2, 4),
(23, 3, 4),
(24, 7, 4),
(25, 17, 4),
(26, 0, 4),
(27, 0, 4),
(28, 0, 4),
(29, 2, 5),
(30, 3, 5),
(31, 7, 5),
(32, 17, 5),
(33, 0, 5),
(34, 0, 5),
(35, 0, 5),
(36, 2, 6),
(37, 3, 6),
(38, 7, 6),
(39, 17, 6),
(40, 0, 6),
(41, 0, 6),
(42, 0, 6),
(43, 2, 7),
(44, 3, 7),
(45, 7, 7),
(46, 17, 7),
(47, 0, 7),
(48, 0, 7),
(49, 0, 7),
(50, 1, 8),
(51, 2, 8),
(52, 3, 8),
(53, 4, 8),
(54, 5, 8),
(55, 6, 8),
(56, 7, 8),
(57, 3, 9),
(58, 4, 9),
(59, 6, 9),
(60, 8, 9),
(61, 5, 9),
(62, 7, 9),
(63, 20, 9),
(64, 1, 10),
(65, 4, 10),
(66, 20, 10),
(67, 0, 10),
(68, 0, 10),
(69, 0, 10),
(70, 0, 10),
(71, 1, 11),
(72, 4, 11),
(73, 20, 11),
(74, 0, 11),
(75, 0, 11),
(76, 0, 11),
(77, 0, 11),
(78, 3, 12),
(79, 9, 12),
(80, 4, 12),
(81, 13, 12),
(82, 18, 12),
(83, 20, 12),
(84, 0, 12),
(85, 2, 13),
(86, 3, 13),
(87, 7, 13),
(88, 17, 13),
(89, 4, 13),
(90, 0, 13),
(91, 0, 13),
(92, 1, 14),
(93, 4, 14),
(94, 20, 14),
(95, 0, 14),
(96, 0, 14),
(97, 0, 14),
(98, 0, 14),
(99, 3, 15),
(100, 9, 15),
(101, 4, 15),
(102, 15, 15),
(103, 11, 15),
(104, 0, 15),
(105, 0, 15),
(106, 1, 16),
(107, 4, 16),
(108, 20, 16),
(109, 0, 16),
(110, 0, 16),
(111, 0, 16),
(112, 0, 16),
(113, 3, 17),
(114, 7, 17),
(115, 4, 17),
(116, 0, 17),
(117, 0, 17),
(118, 0, 17),
(119, 0, 17);

-- --------------------------------------------------------

--
-- Table structure for table `gejala`
--

CREATE TABLE `gejala` (
  `id` int(11) NOT NULL,
  `kode` varchar(5) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `nilai` double NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `gejala`
--

INSERT INTO `gejala` (`id`, `kode`, `nama`, `nilai`) VALUES
(1, 'G1', 'Pembusukan pada batang', 0.9),
(2, 'G2', 'Batang berwarna coklat dan busuk', 0.9),
(3, 'G3', 'Pertumbuhan tanaman lambat', 0.5),
(4, 'G4', 'Tumbuhan menjadi kerdil', 0.8),
(5, 'G5', 'Tanaman menjadi layu', 0.6),
(6, 'G6', 'Daun memiliki bercak coklat', 0.7),
(7, 'G7', 'Warna daun menjadi gelap', 0.6),
(8, 'G8', 'Tepi daun berwana coklat ', 0.9),
(9, 'G9', 'Daun menjadi rontok', 0.5),
(10, 'G10', 'Tangkai daun kelihatan lancip ', 0.9),
(11, 'G11', 'Daun berwarna pucat ', 0.9),
(12, 'G12', 'Daun menjadi keriting', 0.5),
(13, 'G13', 'Daun hangus dan menggulung kebawah', 0.9),
(14, 'G14', 'Tanaman tumbuh tinggi tapi tidak kekar', 0.6),
(15, 'G15', 'Perkembangan akar kurang baik', 0.7),
(16, 'G16', 'Daun mudah terserang penyakit', 0.6),
(17, 'G17', 'Daun menjadi pecah-pecah ', 0.8),
(18, 'G18', 'Kegagalan dalam perkembangan', 0.5),
(19, 'G19', 'Bunga menjadi mati', 0.8),
(20, 'G20', 'Pada daun tua muncul bercak kuning', 0.7);

-- --------------------------------------------------------

--
-- Table structure for table `hasil`
--

CREATE TABLE `hasil` (
  `id_hasil` int(4) NOT NULL,
  `nilai` double NOT NULL,
  `id_penyakit` int(4) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `hasil`
--

INSERT INTO `hasil` (`id_hasil`, `nilai`, `id_penyakit`) VALUES
(1, 0.97, 8),
(2, 0.97, 8),
(3, 0.97, 8),
(4, 0.97, 8),
(5, 0.97, 8),
(6, 0.97, 8),
(7, 0.97, 8),
(8, 0.78, 8),
(9, 0.663, 2),
(10, 0.9, 6),
(11, 0.9, 6),
(12, 0.922, 12),
(13, 0.983, 8),
(14, 0.9, 6),
(15, 0.885, 1),
(16, 0.9, 6),
(17, 0.3, 8);

-- --------------------------------------------------------

--
-- Table structure for table `penyakit`
--

CREATE TABLE `penyakit` (
  `id` int(11) NOT NULL,
  `kode` varchar(5) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `solusi` varchar(250) NOT NULL,
  `fungsi` varchar(250) NOT NULL,
  `foto` varchar(50) NOT NULL DEFAULT 'none.jpg'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `penyakit`
--

INSERT INTO `penyakit` (`id`, `kode`, `nama`, `solusi`, `fungsi`, `foto`) VALUES
(1, 'N1', 'Nitrogen (N)', 'Dapat mengatasi dengan tambahkan pupuk nitrogen tunggal seperti pupuk urea dengan kandungan 46% pupuk ammonium 35% kombinasi nitrogen 21%sulfut 24%', 'Merangsang pertumbuhan vegatif pada tanaman secara keseluruhan, khususnya pertumbuhan akar batang dan daun.', 'nitrogen.jpg'),
(2, 'N2', 'Fosfor (P)', 'gunakan veretas yang efesien dalam menyerap fosfor dari tanah, gunakan pendekatan terpadu dengan pupuk mineral dan organik untuk menjaga keseimbangan tanaman.', 'untuk mengatur keseimbangan ion pada tanaman membentuk dinding sel dan asam nukleat ', 'fosfor.jpg'),
(3, 'N3', 'Kalium (K)', 'untuk mengatasi masalah bisa ditambahkan pupuk kcl atau dengan pupuk mop dengan kandungan k2o sekitar 60% dan chlorine sekitar 35%', 'sebagai aktivator enzim sekitar 80 yang aktivasinya memerlukan unsur k mencegah bunga dan buah agar tidak mudah gugur', 'kalium.jpg'),
(4, 'N4', 'Calsium (Ca)', 'ditambahkan kandungan fosfat sekitar 30% dan ca0 sekitar 45% dengan kandungan fosfat kalsium serta pupuk ssp 18% fosfat 25%', 'meningkatkan kualitas', 'kalsium.jpg'),
(5, 'N5', 'Magnesium (Mg)', 'pemberian MgSO4 sebanyak 2 kali dalam interval 10 hari masing-masing sebanyak 10 gram per liter air', 'berperan dalam pembentukan zat hijau daun dan juga berperan dalam transport Phosfat di tanaman', 'magnesium.jpg'),
(6, 'N6', 'Sulfur (S)', 'berikan sulfur pada persemaian bibit dengan menggunakan pupuk. Campurkan cairan sulfur 90%WDG semprotkan ke daun', 'berperan dalam pembentukan akar, membantu pertumbuhan anakan tanaman ', 'sulfur.jpg'),
(7, 'N7', 'Besi (Fe)', 'menyemprotkan fe EDTA sebanyak 1 gram/liter air hingga pulih membantu tanaman untuk memenuhi fe', 'pembentukan klorofil dan fotosintesis', 'zat_besi.jpg'),
(8, 'N8', 'Boron (B)', 'memberikan semprotan yang mengandung senyawa boron dengan jumlah yang disarankan 1,5 kg B/ha ', 'berfungsi untuk mengangkut karbohidrat ke dalam tubuh tanaman dan membantu bagian tanaman untuk tumbuh aktif ', 'boron.jpg'),
(9, 'N9', 'Mangan (Mn)  Edited', 'Menyemprotkan MnSO sebanyak 1 gram/liter air setiap pekan hingga tanaman pulih.', 'berperan penting untuk mempertahankan kondisi hijau daun pada daun yang tua.', 'mangan.jpg'),
(10, 'N10', 'Molibdenium (Mo)', 'Menambahkan pestisida, Herbisida Untuk mempertahankan kelangsungan hidup pada tanaman ', 'membantu mengikat nitrogen dan udara bebas dan mengaktifkan enzim Nitrogenase ', 'molibdenium.jpg'),
(11, 'N11', 'Tembaga (Cu)', 'menambahkan zat hijau cairan tembaga ke pada tanaman', 'berfungsi  dalam pembentukan zat hijau daun merupakan pembentukan beberapa jenis enzim ', 'tembaga.jpg'),
(12, 'N12', 'Seng (zn)', 'tambahkan cairan yang mengandung seng sempotkan ke daun-daun', 'berfungsi dalam pengaktifan beberapa jenis enzim pada tanaman, pemanjangan sel dan ruas batang.', 'seng.jpg'),
(15, 'N13', 'Asal Asal', 'Tidak Ada', 'Tidak Ada', 'bg2.JPG');

-- --------------------------------------------------------

--
-- Table structure for table `rule`
--

CREATE TABLE `rule` (
  `id` int(11) NOT NULL,
  `kode` varchar(5) NOT NULL,
  `penyakit` int(11) NOT NULL,
  `gejala` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `rule`
--

INSERT INTO `rule` (`id`, `kode`, `penyakit`, `gejala`) VALUES
(5, 'R2', 2, 4),
(6, 'R2', 2, 7),
(7, 'R2', 2, 9),
(8, 'R2', 2, 10),
(9, 'R2', 2, 15),
(10, 'R2', 2, 20),
(11, 'R3', 3, 9),
(12, 'R3', 3, 12),
(13, 'R3', 3, 13),
(14, 'R3', 3, 16),
(15, 'R3', 3, 17),
(16, 'R3', 3, 20),
(55, 'R4', 4, 3),
(18, 'R4', 4, 9),
(19, 'R4', 4, 12),
(20, 'R4', 4, 14),
(21, 'R4', 4, 15),
(22, 'R4', 4, 19),
(23, 'R4', 4, 20),
(24, 'R5', 5, 6),
(25, 'R5', 5, 8),
(26, 'R5', 5, 16),
(27, 'R5', 5, 20),
(28, 'R6', 6, 1),
(29, 'R6', 6, 4),
(30, 'R6', 6, 20),
(31, 'R7', 7, 11),
(32, 'R7', 7, 15),
(33, 'R7', 7, 20),
(34, 'R8', 8, 2),
(35, 'R8', 8, 3),
(36, 'R8', 8, 4),
(37, 'R8', 8, 7),
(38, 'R8', 8, 17),
(39, 'R9', 9, 20),
(40, 'R10', 10, 11),
(41, 'R9', 9, 3),
(42, 'R10', 10, 12),
(43, 'R10', 10, 13),
(44, 'R10', 10, 20),
(45, 'R11', 11, 4),
(46, 'R11', 11, 5),
(47, 'R11', 11, 19),
(48, 'R11', 11, 20),
(49, 'R12', 12, 3),
(50, 'R12', 12, 4),
(51, 'R12', 12, 9),
(52, 'R12', 12, 13),
(53, 'R12', 12, 18),
(54, 'R12', 12, 20),
(57, 'R2', 2, 8);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(4) NOT NULL,
  `user_name` varchar(100) DEFAULT NULL,
  `user_email` varchar(100) DEFAULT NULL,
  `user_password` varchar(200) DEFAULT NULL,
  `level` enum('Super Admin','Admin','Pangkalan') NOT NULL DEFAULT 'Pangkalan',
  `foto` varchar(50) NOT NULL DEFAULT 'default_profile.svg',
  `user_created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `user_name`, `user_email`, `user_password`, `level`, `foto`, `user_created_at`) VALUES
(1, 'satria', 'satria@gmail.com', '$2y$10$IyS6TDvuB6QAbhr82jbCz.0yvuMta6gXky3A3zodZ.0PJ9wPF1Lnm', 'Super Admin', 'default_profile.svg', '2022-03-08 07:38:36'),
(2, 'satria harumi', 'satria123@gmail.com', '$2y$10$qb.1pHgUJs2GIh8nsE/57u3NQmtXh/rlBV67tv025jiwY/1k1Rf.y', 'Super Admin', 'default_profile.svg', '2022-03-09 15:30:55'),
(3, 'okta', 'okta@gmail.com', '$2y$10$.zyv.mN4ewS36HGJcBDXWua88yylf2MwZRK3603IZfRfoNZhJEvHy', 'Admin', 'default_profile.svg', '2022-03-09 15:32:39');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_hasil`
--
ALTER TABLE `detail_hasil`
  ADD PRIMARY KEY (`id_detail`);

--
-- Indexes for table `gejala`
--
ALTER TABLE `gejala`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hasil`
--
ALTER TABLE `hasil`
  ADD PRIMARY KEY (`id_hasil`);

--
-- Indexes for table `penyakit`
--
ALTER TABLE `penyakit`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rule`
--
ALTER TABLE `rule`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `detail_hasil`
--
ALTER TABLE `detail_hasil`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=120;

--
-- AUTO_INCREMENT for table `gejala`
--
ALTER TABLE `gejala`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `hasil`
--
ALTER TABLE `hasil`
  MODIFY `id_hasil` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `penyakit`
--
ALTER TABLE `penyakit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `rule`
--
ALTER TABLE `rule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
