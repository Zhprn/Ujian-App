-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 02, 2025 at 01:12 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ujian_online`
--

-- --------------------------------------------------------

--
-- Table structure for table `mapel`
--

CREATE TABLE `mapel` (
  `id` int NOT NULL,
  `nama_mapel` varchar(100) NOT NULL,
  `durasi` int NOT NULL,
  `token` char(5) NOT NULL,
  `jadwal_mulai` date DEFAULT NULL,
  `jadwal_selesai` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `mapel`
--

INSERT INTO `mapel` (`id`, `nama_mapel`, `durasi`, `token`, `jadwal_mulai`, `jadwal_selesai`) VALUES
(2, 'PW', 90, 'AB23S', '2025-01-10', '2025-11-12');

-- --------------------------------------------------------

--
-- Table structure for table `nilai`
--

CREATE TABLE `nilai` (
  `id` int NOT NULL,
  `siswa_id` int NOT NULL,
  `mapel_id` int NOT NULL,
  `skor` decimal(5,2) NOT NULL,
  `benar` int NOT NULL,
  `salah` int NOT NULL,
  `kosong` int NOT NULL,
  `tanggal` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan_ujian`
--

CREATE TABLE `pengaturan_ujian` (
  `id` int NOT NULL,
  `mata_pelajaran` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `durasi` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `soal`
--

CREATE TABLE `soal` (
  `id` int NOT NULL,
  `mapel_id` int NOT NULL,
  `pertanyaan` text NOT NULL,
  `opsi_a` varchar(255) NOT NULL,
  `opsi_b` varchar(255) NOT NULL,
  `opsi_c` varchar(255) NOT NULL,
  `opsi_d` varchar(255) NOT NULL,
  `jawaban` enum('a','b','c','d') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `soal`
--

INSERT INTO `soal` (`id`, `mapel_id`, `pertanyaan`, `opsi_a`, `opsi_b`, `opsi_c`, `opsi_d`, `jawaban`) VALUES
(3, 2, 'Ibukota Indonesia adalah?', 'Jakarta', 'Bandung', 'Surabaya', 'Medan', 'a'),
(4, 2, 'Gunung tertinggi di Indonesia?', 'Merbabu', 'Semeru', 'Cartenz/Puncak Jaya', 'Rinjani', 'c'),
(5, 2, 'Lambang negara Indonesia adalah?', 'Garuda Pancasila', 'Singa Pancasila', 'Burung Rajawali', 'Merpati', 'a'),
(6, 2, 'Bapak Proklamator Indonesia?', 'Soekarno & Hatta', 'Soekarno & Sudirman', 'Soekarno & Sjahrir', 'Soekarno & Kartini', 'a'),
(7, 2, 'Pulau terbesar di Indonesia?', 'Sumatra', 'Jawa', 'Kalimantan', 'Sulawesi', 'c'),
(8, 2, 'Laut terluas di dunia?', 'Laut Cina Selatan', 'Laut Bering', 'Laut Arab', 'Laut Mediterania', 'b'),
(9, 2, 'Planet terbesar di tata surya?', 'Mars', 'Saturnus', 'Jupiter', 'Bumi', 'c'),
(10, 2, 'Hasil fotosintesis tumbuhan?', 'Oksigen & Glukosa', 'Nitrogen & Glukosa', 'Oksigen & Air', 'Karbon & Glukosa', 'a'),
(11, 2, 'Tokoh penemu bola lampu?', 'Alexander Graham Bell', 'Nikola Tesla', 'Thomas Alva Edison', 'Albert Einstein', 'c'),
(12, 2, 'Simbol kimia untuk emas?', 'Em', 'Au', 'Ag', 'Fe', 'b'),
(13, 2, '1 jam sama dengan berapa menit?', '30', '45', '60', '120', 'c'),
(14, 2, 'Hewan pemakan tumbuhan disebut?', 'Karnivora', 'Herbivora', 'Omnivora', 'Insektivora', 'b'),
(15, 2, 'Ibu kota Jepang adalah?', 'Tokyo', 'Seoul', 'Beijing', 'Bangkok', 'a'),
(16, 2, 'Suhu normal tubuh manusia?', '30°C', '35°C', '37°C', '40°C', 'c'),
(17, 2, 'Gunung berapi tertinggi di Jawa?', 'Merapi', 'Semeru', 'Sindoro', 'Lawu', 'b'),
(18, 2, 'Organ yang memompa darah?', 'Paru-paru', 'Jantung', 'Ginjal', 'Lambung', 'b'),
(19, 2, 'Pahlawan wanita dari Jepara?', 'Cut Nyak Dien', 'R.A Kartini', 'Martha Christina', 'Dewi Sartika', 'b'),
(20, 2, 'Sungai terpanjang di dunia?', 'Amazon', 'Nil', 'Yangtze', 'Mississippi', 'b'),
(21, 2, 'Negara dengan penduduk terbanyak?', 'India', 'Amerika Serikat', 'Cina', 'Indonesia', 'c'),
(22, 2, 'Bentuk bumi adalah?', 'Persegi', 'Datar', 'Bulat', 'Segitiga', 'c'),
(23, 2, 'Perubahan wujud dari cair ke gas?', 'Membeku', 'Menguap', 'Mencair', 'Menyublim', 'b'),
(24, 2, 'Presiden pertama Indonesia?', 'Soekarno', 'Suharto', 'Habibie', 'Gus Dur', 'a'),
(25, 2, 'Bahasa resmi PBB bukan?', 'Arab', 'Cina', 'Jepang', 'Spanyol', 'c'),
(26, 2, 'Warna primer adalah?', 'Merah, Kuning, Biru', 'Merah, Hijau, Biru', 'Merah, Biru, Hitam', 'Kuning, Hitam, Biru', 'a'),
(27, 2, 'Organ pernapasan manusia?', 'Jantung', 'Hati', 'Paru-paru', 'Lambung', 'c');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `nisn` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `kelas` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `username` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `password` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `role` enum('admin','siswa') COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `nisn`, `kelas`, `username`, `password`, `role`) VALUES
(2, 'Zhafran Amuri', NULL, NULL, 'admin', 'admin123', 'admin'),
(7, 'radhiyatan', '12345678', 'v', 'radhiyatan', '123456', 'siswa'),
(8, 'Lekpra', '123', '12', 'alex', '123', 'siswa'),
(9, 'Muhammad Zhafran Amuri ', '0086604774', 'XI PPLG 1', 'pran', 'eb7f6212f3c4c2b175e968080dd5eb17', 'admin'),
(10, 'zhafran amuri', NULL, NULL, 'zhapran', 'eb7f6212f3c4c2b175e968080dd5eb17', 'siswa');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `mapel`
--
ALTER TABLE `mapel`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nilai`
--
ALTER TABLE `nilai`
  ADD PRIMARY KEY (`id`),
  ADD KEY `siswa_id` (`siswa_id`),
  ADD KEY `mapel_id` (`mapel_id`);

--
-- Indexes for table `pengaturan_ujian`
--
ALTER TABLE `pengaturan_ujian`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `soal`
--
ALTER TABLE `soal`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mapel_id` (`mapel_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `mapel`
--
ALTER TABLE `mapel`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `nilai`
--
ALTER TABLE `nilai`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pengaturan_ujian`
--
ALTER TABLE `pengaturan_ujian`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `soal`
--
ALTER TABLE `soal`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `nilai`
--
ALTER TABLE `nilai`
  ADD CONSTRAINT `nilai_ibfk_1` FOREIGN KEY (`siswa_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `nilai_ibfk_2` FOREIGN KEY (`mapel_id`) REFERENCES `mapel` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `soal`
--
ALTER TABLE `soal`
  ADD CONSTRAINT `soal_ibfk_1` FOREIGN KEY (`mapel_id`) REFERENCES `mapel` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
