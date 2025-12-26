-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2025 at 01:15 PM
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
-- Database: `kvsp1gpt`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'sp1admin', 'admin@kvsp1', '2025-11-19 06:50:42');

-- --------------------------------------------------------

--
-- Table structure for table `information`
--

CREATE TABLE `information` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `date` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `file_path` varchar(500) DEFAULT NULL,
  `position` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `information`
--

INSERT INTO `information` (`id`, `category_id`, `title`, `date`, `description`, `file_path`, `position`, `created_at`) VALUES
(1, 1, 'Takwim Akademik Semester 1 2024', '', 'Takwim lengkap akademik untuk semester 1', 'uploads/takwim_sem1_2024.pdf', '', '2025-11-19 06:50:42'),
(2, 2, 'Karnival Sukan Tahunan KVSP1', '2024-04-15', 'Karnival sukan tahunan dengan pelbagai acara menarik', 'karnival_sukan.jpg', '', '2025-11-19 06:50:42'),
(3, 3, 'Dr. Ahmad bin Ismail', '', 'Pensyarah Matematik berpengalaman', 'uploads/ahmad_ismail.jpg', 'Pensyarah Matematik', '2025-11-19 06:50:42'),
(4, 4, 'Jadual Guru Bertugas Minggu 15', '', 'Senarai guru bertugas untuk minggu ini', 'jadual_minggu15.pdf', '', '2025-11-19 06:50:42'),
(5, 5, 'Pn. Siti Nor Aishah', '', 'Ketua Jabatan Sains dan Teknologi', 'siti_aishah.jpg', 'Ketua Jabatan Sains', '2025-11-19 06:50:42'),
(6, 6, 'Cuti Penggal Pertama', '2024-03-24', 'Cuti penggal pertama akan bermula', 'cuti_penggal.pdf', '', '2025-11-19 06:50:42'),
(8, 6, 'Kejayaan Inovasi ', '2025-11-19', 'Team KPD KVSP1 telah berjaya meraih 2 Emas dan 1 Anugerah Khas iaiatu Innovative Award.', 'uploads/1763538625_IIE25 (ANTARABANGSA) - EMAS (eKVote).png', '', '2025-11-19 07:50:25'),
(9, 1, 'Takwim Sesi 2 2025', '', 'Berikut ialah sesi pengajian sesi 2', 'uploads/1763541597_1. Takwim Pengajian Sesi 2025.pdf', '', '2025-11-19 08:39:57'),
(10, 2, 'Gambar Kolej', '2025-10-22', 'pencapaian kolej vokasional', 'uploads/1765194350_2IN1_B2G_PALETTE.png', '', '2025-12-08 11:45:50');

-- --------------------------------------------------------

--
-- Table structure for table `info_categories`
--

CREATE TABLE `info_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `info_categories`
--

INSERT INTO `info_categories` (`id`, `name`, `description`) VALUES
(1, 'takwim', 'Takwim Akademik Semester'),
(2, 'aktiviti', 'Aktiviti Kolej'),
(3, 'pensyarah', 'Maklumat Pensyarah'),
(4, 'guru_bertugas', 'Jadual Guru Bertugas'),
(5, 'pengurusan', 'Maklumat Pihak Pengurusan'),
(6, 'pencapaian', 'Pencapaian Penting'),
(7, 'peperiksaan', 'Maklumat Peperiksaan');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `information`
--
ALTER TABLE `information`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `info_categories`
--
ALTER TABLE `info_categories`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `information`
--
ALTER TABLE `information`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `info_categories`
--
ALTER TABLE `info_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `information`
--
ALTER TABLE `information`
  ADD CONSTRAINT `information_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `info_categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;