-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 29, 2025 at 04:02 AM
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
-- Database: `simbs`
--

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `penulis` varchar(255) NOT NULL,
  `tahun_terbit` year(4) NOT NULL,
  `halaman` int(11) DEFAULT NULL,
  `bahasa` varchar(20) DEFAULT 'Indonesia',
  `sinopsis` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `kategori_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id`, `judul`, `penulis`, `tahun_terbit`, `halaman`, `bahasa`, `sinopsis`, `gambar`, `kategori_id`, `created_at`) VALUES
(131, 'Laskar Pelangi', 'Andrea Hirata', '2005', 302, 'Indonesia', 'Kisah inspiratif anak Belitung mengejar mimpi', 'uploads/1764382402_692a56c235f47.jpg', 20, '2025-11-29 02:13:22'),
(132, 'Bumi Manusia', 'Pramoedya Ananta Toer', '1980', 440, 'Indonesia', 'Kisah Minke melawan kolonialisme Belanda', 'uploads/1764382503_692a5727247cd.jpg', 81, '2025-11-29 02:15:03'),
(133, 'The Da Vinci Code', 'Dan Brown', '2003', 689, 'Inggris', 'Misteri simbolisme dan konspirasi Vatikan', 'uploads/1764382707_692a57f339d0f.jpg', 34, '2025-11-29 02:18:27'),
(134, 'Harry Potter Philosopher Stone', 'J.K. Rowling', '1997', 223, 'Inggris', 'Petualangan sihir Harry Potter pertama', 'uploads/1764382815_692a585fdd8d3.jpg', 34, '2025-11-29 02:20:15'),
(137, 'Steve Jobs', 'Walter Isaacson', '2011', 656, 'Inggris', 'Biografi CEO Apple revolusioner', 'uploads/1764385195_692a61ab8dae4.jpg', 68, '2025-11-29 02:59:55'),
(138, 'How to Win Friends', 'Dale Carnegie', '1936', 291, 'Inggris', 'Pengembangan diri klasik komunikasi', 'uploads/1764385298_692a6212bb0e3.jpg', 36, '2025-11-29 03:01:38');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`, `deskripsi`, `created_at`) VALUES
(18, 'Horor', 'Cerita menyeramkan dan menakutkan', '2025-11-28 18:30:05'),
(20, 'Fantasi', 'Dunia khayalan dengan sihir dan mitologi', '2025-11-28 18:30:05'),
(29, 'Sains', 'Konsep ilmiah dan penemuan', '2025-11-28 18:30:05'),
(34, 'Misteri', 'Pemecahan kejahatan dan teka-teki', '2025-11-28 18:30:05'),
(36, 'Pengembangan Diri', 'Motivasi dan panduan peningkatan diri', '2025-11-28 18:30:05'),
(41, 'Buku Anak-anak', 'Buku untuk anak berdasarkan kelompuk usia', '2025-11-28 18:30:05'),
(45, 'Buku Referensi', 'Kamus, ensiklopedia, atlas untuk info spesifik', '2025-11-28 18:30:05'),
(47, 'Aksi/Petualangan', 'Adegan berbahaya dan mendebarkan', '2025-11-28 18:30:05'),
(52, 'Buku Hobi dan Keterampilan', 'Panduan hobi: memasak, berkebun, kerajinan', '2025-11-28 18:30:05'),
(58, 'Romansa', 'Kisah percintaan dan hubungan emosional', '2025-11-28 18:30:05'),
(68, 'Biografi', 'Kisah hidup orang ditulis oleh orang lain', '2025-11-28 18:30:05'),
(75, 'Memoar', 'Catatan pribadi pengalaman penulis', '2025-11-28 18:30:05'),
(81, 'Sejarah', 'Peristiwa masa lalu dan kronologi', '2025-11-28 18:30:05');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `email`, `username`, `password`, `created_at`) VALUES
(1, 'rifaa@gmail.com', 'rifaa', '$2y$10$pwi6q002kaj.auPTa8h5fuVshNE2viFFHQJFZmbeZkgZ/KWBcQxe2', '2025-11-28 17:42:43');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama_kategori` (`nama_kategori`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=139;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=519;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `buku`
--
ALTER TABLE `buku`
  ADD CONSTRAINT `buku_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
