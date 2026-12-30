-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 28, 2026 at 06:08 AM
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
-- Database: `pranita_portfolio`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `email`, `password_hash`, `created_at`) VALUES
(1, 'piyapatil@2502', 'piyapatil2502@gmail.com', '$2y$10$Mo/m0HbpDlCsOBhBbQzei.NcvH4rB379YWi6lAwvo8pH0CM4qzAqa', '2026-12-24 18:45:01');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `status` enum('unread','read') DEFAULT 'unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `technologies` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `github_link` varchar(500) DEFAULT NULL,
  `live_link` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `title`, `description`, `technologies`, `image`, `github_link`, `live_link`, `created_at`) VALUES
(1, 'Rangrej Institute', 'A web-based application developed to manage computer courses, student registration and user authentication.', 'HTML5, CSS3, JavaScript, PHP, MySQL', 'rangrej-institute.png', 'https://github.com/pranita1308', '', '2026-12-24 18:51:57'),
(2, 'Personal Portfolio Website', 'A responsive portfolio website featuring dynamic project management, an admin dashboard, dark and light modes, and a database-connected contact form.', 'HTML5, CSS3, JavaScript, PHP, MySQL', 'portfolio.jpg', 'https://github.com/pranita1308', '', '2026-12-24 18:58:36'),
(3, 'Event Crafter – Event Management System', 'A web-based event management application designed to simplify event planning, registration and booking through a responsive user interface.', 'PHP, MySQL, HTML5, CSS3, JavaScript', 'event-management.jpg', 'https://github.com/pranita1308', '', '2026-12-24 19:09:11'),
(4, 'Nexus – EV Charging Website', 'A responsive electric vehicle charging website designed to provide users with information about EV charging services, charging stations and sustainable transportation solutions through a user-friendly interface.', 'HTML, CSS, JavaScript, PHP, MySQL', 'nexus-ev.jpg', 'https://github.com/pranita1308', '', '2026-12-24 19:10:32'),
(5, 'Cafe Management Website', 'A responsive café website designed to showcase food and beverage menus, café services and product information. The application focuses on an attractive user interface, smooth navigation and an improved customer experience.', 'HTML5, CSS3, JavaScript, PHP, MySQL', 'cafe-management.jpg', 'https://github.com/pranita1308', '', '2026-12-24 19:11:45'),
(6, 'Audiology Management System', 'A web-based audiology application developed using PHP and Python through the Common Gateway Interface (CGI). The project integrates multiple backend technologies to process audiology-related information and provide an interactive web interface.', 'PHP, Python (CGI), HTML5, CSS3, JavaScript, MySQL', 'audiology.jpg', 'https://github.com/pranita1308', '', '2026-12-24 19:12:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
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
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
