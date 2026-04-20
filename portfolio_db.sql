-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 20, 2026 at 11:40 PM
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
-- Database: `portfolio_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(180) NOT NULL,
  `subject` varchar(220) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(150) NOT NULL,
  `category` varchar(80) NOT NULL,
  `description` text NOT NULL,
  `image_url` varchar(255) NOT NULL DEFAULT '',
  `grad_from` varchar(40) NOT NULL DEFAULT '#6c63ff',
  `grad_to` varchar(40) NOT NULL DEFAULT '#00e5ff',
  `tech_stack` varchar(255) NOT NULL,
  `live_url` varchar(255) DEFAULT NULL,
  `github_url` varchar(255) DEFAULT NULL,
  `featured` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` smallint(6) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `title`, `category`, `description`, `image_url`, `grad_from`, `grad_to`, `tech_stack`, `live_url`, `github_url`, `featured`, `sort_order`, `created_at`) VALUES
(1, 'EduManager', 'Full-Stack Web App', 'A streamlined management system designed to digitize school operations, focusing on student data organization, attendance tracking, and improved administrative efficiency.', 'assets/img/proj_edumanager.jpg', '#6c63ff', '#8b5cf6', 'PHP, MySQL, HTML/CSS, JavaScript, PDO', 'https://marwan-portfolio.infinityfreeapp.com/sections/home.html', 'https://github.com', 1, 1, '2026-04-17 16:58:50'),
(2, 'Blog Project', 'Full-Stack Web App', 'A professional digital platform for content creation and management, allowing users to easily publish and categorize articles with a focus on fast performance and user experience.', 'assets/img/proj_blog.jpg', '#0ea5e9', '#06b6d4', 'HTML, CSS, JavaScript, PHP, MySQL', 'https://marwan-portfolio.infinityfreeapp.com/sections/home.html', 'https://github.com', 1, 2, '2026-04-17 16:58:50'),
(3, 'MyStore Shopping Interface', 'Front-End', 'A functional e-commerce front-end with dynamic product filtering, search capabilities, interactive star ratings, and seamless product browsing powered by a JSON API.', 'assets/img/proj_mystore.jpg', '#f59e0b', '#ef4444', 'HTML, CSS, JavaScript, JSON API', 'https://marwan-portfolio.infinityfreeapp.com/sections/home.html', 'https://github.com', 1, 3, '2026-04-17 16:58:50'),
(4, 'Weather Lookup Tool', 'Front-End', 'A real-time weather dashboard that integrates the OpenWeatherMap API to display temperature, wind speed, and pressure with a live map view and beautiful animated weather cards.', 'assets/img/proj_weather.jpg', '#0891b2', '#0e7490', 'HTML, CSS, JavaScript, OpenWeatherMap API', 'https://marwan-portfolio.infinityfreeapp.com/sections/home.html', 'https://github.com', 0, 4, '2026-04-17 16:58:50'),
(5, '\"Launching Soon\" Landing Page', 'Front-End', 'A high-contrast event countdown page featuring a custom flip-clock animation and a responsive starry-night background — crafted to build anticipation.', 'assets/img/proj_launching.jpg', '#7c3aed', '#db2777', 'HTML, CSS/SASS, JavaScript', 'https://marwan-portfolio.infinityfreeapp.com/sections/home.html', 'https://github.com', 0, 5, '2026-04-17 16:58:50'),
(6, 'Loopstudios Interactive VR', 'Front-End', 'A creative landing page for a VR company using advanced CSS Grid layouts and responsive design to showcase immersive digital experiences with engaging hover effects.', 'assets/img/proj_loopstudios.jpg', '#1d4ed8', '#7c3aed', 'HTML, CSS Grid, JavaScript, SASS', 'https://marwan-portfolio.infinityfreeapp.com/sections/home.html', 'https://github.com', 0, 6, '2026-04-17 16:58:50'),
(7, 'Elzero Admin Dashboard', 'Front-End', 'A comprehensive management panel with interactive widgets, progress bars, attendance graphs, and data visualization tools designed for administrative tracking.', '', '#059669', '#0d9488', 'HTML, CSS, JavaScript, Chart.js', 'https://marwan-portfolio.infinityfreeapp.com/sections/home.html', 'https://github.com', 0, 7, '2026-04-17 16:58:50'),
(8, 'Bookmark Manager Promo', 'Front-End', 'A clean, corporate-style landing page for a browser extension featuring optimized call-to-action sections, tab interface previews, and a modern UI.', '', '#2563eb', '#0284c7', 'HTML, CSS, JavaScript', 'https://marwan-portfolio.infinityfreeapp.com/sections/home.html', 'https://github.com', 0, 8, '2026-04-17 16:58:50'),
(9, 'Khidmati Al-Raqmiya', 'Full-Stack Web App', 'A professional Arabic service marketplace for connecting users with local craftsmen through searchable categories and direct WhatsApp integration for instant communication.', '', '#b45309', '#d97706', 'PHP, MySQL, HTML, CSS, JavaScript, Arabic RTL', 'https://marwan-portfolio.infinityfreeapp.com/sections/home.html', 'https://github.com', 0, 9, '2026-04-17 16:58:50'),
(10, 'Dark Theme Calculator', 'Front-End', 'A sleek, modern web calculator utilizing neumorphic design principles and JavaScript logic for precise arithmetic operations — with soft shadow aesthetics.', '', '#374151', '#1f2937', 'HTML, CSS, JavaScript, Neumorphism', 'https://marwan-portfolio.infinityfreeapp.com/sections/home.html', 'https://github.com', 0, 10, '2026-04-17 16:58:50');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
