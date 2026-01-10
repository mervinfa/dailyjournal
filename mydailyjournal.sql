-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 10, 2026 at 08:20 AM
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
-- Database: `mydailyjournal`
--

-- --------------------------------------------------------

--
-- Table structure for table `article`
--

CREATE TABLE `article` (
  `id` int(11) NOT NULL,
  `judul` text CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `isi` text CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `gambar` text CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `tanggal` datetime DEFAULT NULL,
  `username` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `article`
--

INSERT INTO `article` (`id`, `judul`, `isi`, `gambar`, `tanggal`, `username`) VALUES
(1, 'Perpustakaan Kampus', 'This book provides a clear and structured explanation of the main concepts presented in each chapter.', '20260110135754.png', '2026-01-10 13:57:54', 'danny'),
(2, 'Ruang kelas', 'The contents of this book offer practical insights supported by real-world examples.', '20260110135837.jpeg', '2026-01-10 13:58:37', 'danny'),
(3, 'Kelompok Belajar saya', 'This book presents detailed explanations designed to help readers understand the topic easily.', '20260110135713.jpg', '2026-01-10 13:57:13', 'danny'),
(4, 'Auditorium', 'The book delivers comprehensive information that guides readers step-by-step through the subject matter.', '20260110135930.jpeg', '2026-01-10 13:59:30', 'danny'),
(22, 'Taman', 'This book summarizes key ideas in a concise and easy-to-understand manner.', '20260110135727.jpg', '2026-01-10 13:57:27', 'danny'),
(28, 'Ruang Lab', 'This book summarizes key ideas in a concise and easy-to-understand manner.', '20251211112613.jpg', '2025-12-11 11:26:13', 'admin'),
(31, 'irsyad', 'apalah', '20251211112638.jpg', '2025-12-11 11:26:38', 'admin'),
(32, 'belajar jquery', 'isi dari jquery', '20251218093512.jpeg', '2025-12-18 09:35:12', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `judul` text CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `gambar` text CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `tanggal` datetime DEFAULT NULL,
  `username` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `judul`, `gambar`, `tanggal`, `username`) VALUES
(28, 'GOSLING', '20251211112613.jpg', '2026-01-10 12:02:35', 'admin'),
(31, 'BATMAN', '20251211112638.jpg', '2026-01-10 12:02:24', 'admin'),
(32, 'DANTE', '20251218093512.jpeg', '2026-01-10 12:02:16', 'admin'),
(33, 'GUTS', '20260109000031.jpg', '2026-01-10 12:02:06', 'admin'),
(34, 'Scuderia Ferrari', '20260110120012.jpeg', '2026-01-10 12:00:12', 'admin'),
(35, 'KANYE', '20260110120311.jpg', '2026-01-10 12:03:11', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` text NOT NULL,
  `foto` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `password`, `foto`) VALUES
(1, 'admin', 'e10adc3949ba59abbe56e057f20f883e', '20260110124734.jpg'),
(3, 'danny', '21232f297a57a5a743894a0e4a801fc3', '20260110124924.png'),
(4, 'kanye', 'e10adc3949ba59abbe56e057f20f883e', '20260110125107.jpg'),
(5, 'batman', 'e10adc3949ba59abbe56e057f20f883e', '20260110125201.png'),
(6, 'guts', 'e10adc3949ba59abbe56e057f20f883e', '20260110125242.jpg'),
(7, 'mclovin', 'e10adc3949ba59abbe56e057f20f883e', '20260110125308.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `article`
--
ALTER TABLE `article`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `article`
--
ALTER TABLE `article`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
