-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 03, 2026 at 06:56 AM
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
-- Database: `portofolio`
--

-- --------------------------------------------------------

--
-- Table structure for table `abouts`
--

CREATE TABLE `abouts` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT 'Membangun Solusi',
  `subtitle` varchar(255) DEFAULT 'Berbasis Data',
  `description` text DEFAULT NULL,
  `experience_years` varchar(50) DEFAULT '2+',
  `projects_count` varchar(50) DEFAULT '12+',
  `awards_count` varchar(50) DEFAULT '3+',
  `image_path` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `abouts`
--

INSERT INTO `abouts` (`id`, `title`, `subtitle`, `description`, `experience_years`, `projects_count`, `awards_count`, `image_path`, `updated_at`) VALUES
(1, 'Membangun Solusi', 'Berbasis Data', 'Sebagai mahasiswa Sistem Informasi Universitas Nahdlatul Ulama Surabaya, saya tidak hanya menulis kode, tetapi juga berperan aktif sebagai Asisten Dosen untuk mata kuliah Manajemen Basis Data dan Pemrograman beriorentasi objek. Fokus utama saya adalah menciptakan sistem informasi yang fungsional dan responsif untuk kebutuhan akademik maupun organisasi.', '2 +', '12+', '3+', 'about-1770040757.jpeg', '2026-02-02 06:59:17');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `identities`
--

CREATE TABLE `identities` (
  `id` int(11) NOT NULL,
  `badge` varchar(255) DEFAULT 'Portofolio Digital',
  `title` varchar(255) DEFAULT 'Selamat Datang di Ruang Digital',
  `name` varchar(255) DEFAULT 'M.MU''AFFA ADITYA',
  `description` text DEFAULT NULL,
  `resume_filename` varchar(255) DEFAULT 'M.MU''AFFA ADITYA-resume.pdf',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `identities`
--

INSERT INTO `identities` (`id`, `badge`, `title`, `name`, `description`, `resume_filename`, `updated_at`) VALUES
(1, 'Portofolio Digital', 'Selamat Datang di Ruang Digital', 'M.MU\'AFFA ADITYA', 'Saya adalah mahasiswa Universitas Nahdlatul Ulama Surabaya yang berdomisili di Sidoarjo, dengan minat dan\r\nfokus pada bidang pengembangan website dan aplikasi berbasis web. Saya terbiasa mengerjakan proyek\r\npembuatan website dan sistem informasi, baik untuk kebutuhan akademik, organisasi, maupun klien secara\r\nmandiri (freelance).', '1770039063-M.MUAFFA-ADITYA.pdf', '2026-02-02 06:31:03');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `tags` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `title`, `description`, `tags`, `created_at`, `updated_at`) VALUES
(1, 'Portofolio', 'Menghubungkan efisiensi sistem dengan inovasi teknologi. Saya adalah seorang Pengembang Web dan Analis Sistem yang berfokus pada pembangunan solusi digital fungsional menggunakan Laravel dan Tailwind CSS, serta berpengalaman dalam mengelola manajemen organisasi mahasiswa di bidang Sistem Informasi.', 'Laravel, Mysql, Tailwind, css', '2026-02-02 07:11:31', '2026-02-02 07:17:37');

-- --------------------------------------------------------

--
-- Table structure for table `project_images`
--

CREATE TABLE `project_images` (
  `id` int(11) NOT NULL,
  `project_id` int(11) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project_images`
--

INSERT INTO `project_images` (`id`, `project_id`, `image_path`) VALUES
(1, 1, '1770041491_6980b09316679.png'),
(2, 1, '1770041857_6980b201d435a.png');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `title`, `description`, `created_at`, `updated_at`) VALUES
(1, 'web development', '\"Membangun website custom yang responsif dan fungsional menggunakan Laravel dan Tailwind CSS, mulai dari landing page hingga sistem manajemen yang kompleks.\"', '2026-02-02 07:35:22', '2026-02-02 07:38:34'),
(2, 'Database Architecture & Design', '\"Merancang dan mengoptimalkan struktur basis data yang aman serta efisien menggunakan MySQL. Layanan ini mengandalkan kompetensi teknis sebagai Asisten Dosen untuk mata kuliah Sistem dan Manajemen Basis Data.\"', '2026-02-02 07:40:17', '2026-02-02 07:40:17'),
(3, 'Digital Project Management', '\"Mengelola siklus hidup pengembangan sistem informasi mulai dari analisis kebutuhan hingga tahap deployment. Layanan ini didukung oleh rekam jejak sebagai peraih penghargaan Project Management Awards (Best Project Manager & Best of Progress).\"', '2026-02-02 07:40:55', '2026-02-02 07:40:55');

-- --------------------------------------------------------

--
-- Table structure for table `service_headings`
--

CREATE TABLE `service_headings` (
  `id` int(11) NOT NULL,
  `quote_first` varchar(255) DEFAULT 'Great design is not just what it looks like,',
  `quote_highlight` varchar(255) DEFAULT 'it''s how it works.',
  `description` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service_headings`
--

INSERT INTO `service_headings` (`id`, `quote_first`, `quote_highlight`, `description`, `updated_at`) VALUES
(1, 'Great design is not just what it looks like,', 'it\'s how it works.', 'Layanan saya berfokus pada pembangunan sistem informasi.', '2026-02-02 07:38:51');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'muaffa aditya', 'muaffaaditya88@gmail.com', '$2y$10$HObXBk6TV2jPXXfY.P28POo3bBH65QeFNQ468ZnLuUGcCYnqQwMYS', NULL, '2026-02-02 11:29:21', '2026-02-02 11:29:21');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `abouts`
--
ALTER TABLE `abouts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `identities`
--
ALTER TABLE `identities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `project_images`
--
ALTER TABLE `project_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_id` (`project_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `service_headings`
--
ALTER TABLE `service_headings`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `abouts`
--
ALTER TABLE `abouts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `identities`
--
ALTER TABLE `identities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `project_images`
--
ALTER TABLE `project_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `service_headings`
--
ALTER TABLE `service_headings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `project_images`
--
ALTER TABLE `project_images`
  ADD CONSTRAINT `project_images_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
