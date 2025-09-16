-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 15, 2025 at 03:50 PM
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
-- Database: `research_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `about`
--

CREATE TABLE `about` (
  `id` int(11) NOT NULL,
  `section_type` enum('hero','mission','stat','team') NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `image_url` varchar(500) DEFAULT NULL,
  `stat_number` varchar(20) DEFAULT NULL,
  `stat_label` varchar(100) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `position` varchar(100) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about`
--

INSERT INTO `about` (`id`, `section_type`, `title`, `content`, `image_url`, `stat_number`, `stat_label`, `name`, `position`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'hero', 'About Researches Website', 'Connecting researchers worldwide and advancing knowledge through collaboration', NULL, NULL, NULL, NULL, NULL, 0, 1, '2025-08-29 11:08:07', '2025-08-29 11:08:07'),
(2, 'mission', 'our dreams', 'Our Mission We believe that knowledge should be accessible to everyone. Our platform connects researchers, students, and professionals from around the world, fostering collaboration and innovation.  Through our comprehensive research database, we provide access to cutting-edge studies, academic papers, and groundbreaking discoveries across all fields of study.', 'uploads/about/1757343607_IMG_6449-removebg-preview.png', NULL, NULL, NULL, NULL, 0, 1, '2025-08-29 11:20:21', '2025-09-08 15:00:07'),
(3, 'stat', NULL, 'published', NULL, '12k+', 'research papers', NULL, NULL, 0, 1, '2025-08-29 11:25:19', '2025-08-29 11:25:19'),
(4, 'team', NULL, NULL, 'uploads/about/1757071388_IMG_6449-removebg-preview.png', NULL, NULL, 'sudais', 'founder and ceo', 0, 1, '2025-09-05 11:23:08', '2025-09-05 11:23:08'),
(5, 'team', NULL, NULL, 'uploads/about/1757071961_farhad.png', NULL, NULL, 'farhan khan', 'web designer', 0, 1, '2025-09-05 11:32:41', '2025-09-05 11:32:41'),
(6, 'stat', NULL, 'Pending', NULL, '10k', 'Thesis', NULL, NULL, 0, 1, '2025-09-05 11:42:59', '2025-09-05 11:42:59');

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `email`, `password`, `name`, `created_at`) VALUES
(1, 'admin@example.com', '$2y$10$ojmKcuIcUsoy0g6bFKShGuyAgXg/PR.wGb6jwCmk0/zXfr2QzNBqS', 'farhan khan', '2025-08-22 04:17:21');

-- --------------------------------------------------------

--
-- Table structure for table `authors`
--

CREATE TABLE `authors` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `institution` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `authors`
--

INSERT INTO `authors` (`id`, `name`, `email`, `institution`, `created_at`) VALUES
(1, 'sudais', 'sudais@gmail.com', 'it academy', '2025-08-22 07:22:24'),
(2, 'farhan', 'farhan@gmail.com', 'it academy', '2025-08-29 11:33:28');

-- --------------------------------------------------------

--
-- Table structure for table `blog_categories`
--

CREATE TABLE `blog_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blog_categories`
--

INSERT INTO `blog_categories` (`id`, `name`, `slug`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Technology', 'technology', 'Articles about technology trends and innovations', 1, '2025-09-03 14:41:20', '2025-09-03 14:41:20'),
(2, 'Science', 'science', 'Scientific discoveries and research', 1, '2025-09-03 14:41:20', '2025-09-03 14:41:20'),
(3, 'Healthcare', 'healthcare', 'Healthcare advancements and medical research', 1, '2025-09-03 14:41:20', '2025-09-03 14:41:20'),
(4, 'Education', 'education', 'Educational methodologies and learning research', 1, '2025-09-03 14:41:20', '2025-09-03 14:41:20'),
(5, 'Business', 'business', 'Business strategies and market research', 1, '2025-09-03 14:41:20', '2025-09-03 14:41:20');

-- --------------------------------------------------------

--
-- Table structure for table `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text NOT NULL,
  `content` longtext NOT NULL,
  `image_url` varchar(500) NOT NULL,
  `category_id` int(11) NOT NULL,
  `author_name` varchar(255) NOT NULL,
  `publish_date` date NOT NULL,
  `read_time` varchar(50) NOT NULL,
  `is_published` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blog_posts`
--

INSERT INTO `blog_posts` (`id`, `title`, `slug`, `excerpt`, `content`, `image_url`, `category_id`, `author_name`, `publish_date`, `read_time`, `is_published`, `created_at`, `updated_at`) VALUES
(2, 'technology', 'technology', 'Blockchain Technology:.', 'Discover how blockchain is transforming industries beyond finance, from supply chain management to digital identity. Learn about real-world applications and future possibilities.', '../uploads/blog/1756988731_IMG_6449-removebg-preview.png', 5, 'sudais', '2025-09-03', '5', 1, '2025-09-04 12:25:31', '2025-09-04 12:25:31'),
(3, 'Technology', 'technology', 'Blockchain Technology:...', 'is transforming industries beyond finance, from supply chain management to digital identity. Learn about real-world applications and future possibilities.', 'uploads/blog/1756991487_ChatGPT Image Jun 21, 2025, 06_56_13 AM.png', 5, 'sudais', '2025-09-24', '4', 1, '2025-09-04 13:11:27', '2025-09-04 13:11:27'),
(4, 'ai', 'ai', 'this is', 'ai is conver', 'uploads/blog/1757075440_IMG_6449-removebg-preview.png', 4, 'sudais', '2025-09-25', '1hr', 1, '2025-09-05 12:30:40', '2025-09-05 12:30:40'),
(5, 'ai', 'ai', 'this is', 'ai is conver', 'uploads/blog/1757075507_IMG_6449-removebg-preview.png', 4, 'sudais', '2025-09-25', '1hr', 1, '2025-09-05 12:31:47', '2025-09-05 12:31:47'),
(6, 'amazing tracks', 'amazing-tracks', 'this is an awesom', 'Fetches published blog posts with their category names', 'uploads/blog/1757075582_jeans.jpg', 3, 'khan', '2025-09-30', '8', 1, '2025-09-05 12:33:02', '2025-09-05 12:33:02');

-- --------------------------------------------------------

--
-- Table structure for table `contact_submissions`
--

CREATE TABLE `contact_submissions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `submission_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_submissions`
--

INSERT INTO `contact_submissions` (`id`, `user_id`, `first_name`, `last_name`, `email`, `phone`, `subject`, `message`, `submission_date`, `is_read`) VALUES
(1, 1, 'sudais', 'khan', 'sudais@gmail.com', '3230540199', 'research', 'this is so good', '2025-09-09 10:32:48', 0);

-- --------------------------------------------------------

--
-- Table structure for table `footer_content`
--

CREATE TABLE `footer_content` (
  `id` int(11) NOT NULL,
  `section_type` enum('company_info','quick_links','categories','contact_info') NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `link_url` varchar(500) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `footer_content`
--

INSERT INTO `footer_content` (`id`, `section_type`, `title`, `content`, `link_url`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'company_info', NULL, 'Connect with top researchers and access a vast library of academic resources. Share your knowledge and discover groundbreaking research.', NULL, 1, 1, '2025-08-29 11:50:08', '2025-08-29 11:50:08'),
(2, 'quick_links', 'Quick Links', 'Home', 'index.php', 1, 1, '2025-08-29 11:50:08', '2025-08-29 11:50:08'),
(3, 'quick_links', 'Quick Links', 'About Us', 'about.php', 2, 1, '2025-08-29 11:50:08', '2025-08-29 11:50:08'),
(4, 'quick_links', 'Quick Links', 'Researches', 'research.php', 3, 1, '2025-08-29 11:50:08', '2025-08-29 11:50:08'),
(5, 'quick_links', 'Quick Links', 'Blog', 'blog.php', 4, 1, '2025-08-29 11:50:08', '2025-08-29 11:50:08'),
(6, 'quick_links', 'Quick Links', 'Contact', 'contact.php', 5, 1, '2025-08-29 11:50:08', '2025-08-29 11:50:08'),
(7, 'categories', 'Categories', 'Technology', '#', 1, 1, '2025-08-29 11:50:08', '2025-08-29 11:50:08'),
(8, 'categories', 'Categories', 'Healthcare', '#', 2, 1, '2025-08-29 11:50:08', '2025-08-29 11:50:08'),
(9, 'categories', 'Categories', 'Science', '#', 3, 1, '2025-08-29 11:50:08', '2025-08-29 11:50:08'),
(10, 'categories', 'Categories', 'Education', '#', 4, 1, '2025-08-29 11:50:08', '2025-08-29 11:50:08'),
(11, 'categories', 'Categories', 'Business', '#', 5, 1, '2025-08-29 11:50:08', '2025-08-29 11:50:08'),
(12, 'contact_info', 'Contact Us', 'farhankhan@gmail.com', 'mailto:farhankhan@gmail.com', 1, 1, '2025-08-29 11:50:08', '2025-08-29 12:05:48'),
(13, 'contact_info', 'Contact Us', 'dir lower maidan', 'tel:dir lower maidan', 2, 1, '2025-08-29 11:50:08', '2025-08-29 12:05:48'),
(14, 'contact_info', 'Contact Us', '92 3230540199', '#', 3, 1, '2025-08-29 11:50:08', '2025-09-08 19:18:05');

-- --------------------------------------------------------

--
-- Table structure for table `hero_slider`
--

CREATE TABLE `hero_slider` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image_url` varchar(500) NOT NULL,
  `button_text` varchar(50) DEFAULT 'Get Started',
  `button_link` varchar(500) DEFAULT '#',
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hero_slider`
--

INSERT INTO `hero_slider` (`id`, `title`, `description`, `image_url`, `button_text`, `button_link`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES
(2, 'new', 'this is a new slider', 'uploads/hero/1757047187_ChatGPT Image Jun 21, 2025, 06_56_13 AM.png', 'Get Started', '#', 0, 1, '2025-09-05 04:39:47', '2025-09-05 04:39:47'),
(3, 'new slider', 'this is a nn', 'uploads/hero/1757050271_IMG_6449-removebg-preview.png', 'Get Started', '#link', 0, 1, '2025-09-05 05:31:11', '2025-09-05 05:31:11'),
(4, 'new ai tools', 'Village life is a symbol of simplicity, peace, and harmony with nature. Away from the chaos of urban\r\nareas, villages are places where life moves at a slower pace, and people live in close connection', 'uploads/hero/1757358922_card2.jpg', 'Get Started', '#', 0, 1, '2025-09-08 19:15:22', '2025-09-08 19:15:22');

-- --------------------------------------------------------

--
-- Table structure for table `popular_posts`
--

CREATE TABLE `popular_posts` (
  `id` int(11) NOT NULL,
  `blog_post_id` int(11) NOT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `research_papers`
--

CREATE TABLE `research_papers` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `professor` varchar(255) DEFAULT NULL,
  `publication_date` date DEFAULT NULL,
  `publisher` varchar(255) DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `upload_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `research_papers`
--

INSERT INTO `research_papers` (`id`, `title`, `author`, `description`, `category`, `professor`, `publication_date`, `publisher`, `file_path`, `image_path`, `upload_date`) VALUES
(1, 'ai', 'sudais', 'this is', 'Thesis', 'ahmad', NULL, NULL, 'uploads/files/1755838806_ract js tutorails link.pdf', 'uploads/images/1755838806_reacts19.png', '2025-08-22 05:00:06'),
(2, 'ai', 'sudais', 'this is', 'Thesis', 'ahmad', NULL, NULL, 'uploads/files/1755839313_ract js tutorails link.pdf', 'uploads/images/1755839313_reacts19.png', '2025-08-22 05:08:33'),
(3, 'a;gorithm', 'sudais', 'this ia a ', 'Research Paper', 'ahmad', '2025-08-14', 'khan', 'uploads/files/1757342792_village_life.pdf', 'uploads/images/1757307635_IMG_6449-removebg-preview.png', '2025-08-22 06:40:27'),
(4, 'ai', 'sudais', 'This thesis explores the evolving field of Artificial Intelligence (AI), focusing on the development of intelligent systems that can learn, reason, and adapt to complex environments. It examines key AI methodologies such as machine learning, deep learning, and natural language processing, while also analyzing their applications in areas including healthcare, education, business, and autonomous systems. In addition to technical advancements, the thesis addresses critical challenges such as data privacy, bias in algorithms, and the ethical implications of deploying AI at scale. By combining theoretical foundations with practical case studies, this research aims to contribute to a deeper understanding of how AI can be harnessed responsibly to drive innovation, improve decision-making, and shape the future of technology.', 'Thesis', 'jamal', NULL, NULL, 'uploads/files/68bef1c334d6d.pdf', 'uploads/images/68bef1c334ac9.png', '2025-09-08 15:09:55'),
(5, 'new technology', 'farhan', 'This thesis explores the evolving field of Artificial Intelligence (AI), focusing on the development of intelligent systems that can learn, reason, and adapt to complex environments. It examines key AI methodologies such as machine learning, deep learning, and natural language processing, while also analyzing their applications in areas including healthcare, education, business, and autonomous systems. In addition to technical advancements, the thesis addresses critical challenges such as data privacy, bias in algorithms, and the ethical implications of deploying AI at scale. By combining theoretical foundations with practical case studies, this research aims to contribute to a deeper understanding of how AI can be harnessed responsibly to drive innovation, improve decision-making, and shape the future of technology.', 'Research Paper', 'jamal', '2025-09-27', 'khan', 'uploads/files/68bef2f654ee1.pdf', 'uploads/images/68bef2f654c3a.jpg', '2025-09-08 15:15:02'),
(6, 'about knowlege', 'farhan', 'Knowledge is the foundation of human progress and understanding. It represents the collection of facts, information, and skills acquired through experience, education, and exploration. Knowledge empowers individuals to make informed decisions, solve problems, and innovate for the betterment of society. It is not only about learning what already exists but also about questioning, discovering, and creating new ideas. True knowledge goes beyond memorization — it encourages critical thinking, wisdom, and the ability to apply learning in real-life situations.', 'Research Paper', 'jamal', '2025-09-08', 'sudais khan', 'uploads/files/68c6c8a21a9df.pdf', 'uploads/images/68c6c8a21a2cc.png', '2025-09-14 13:52:34');

-- --------------------------------------------------------

--
-- Table structure for table `site_logo`
--

CREATE TABLE `site_logo` (
  `id` int(11) NOT NULL,
  `logo_path` varchar(500) NOT NULL,
  `alt_text` varchar(255) DEFAULT 'Site Logo',
  `is_active` tinyint(1) DEFAULT 1,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `site_logo`
--

INSERT INTO `site_logo` (`id`, `logo_path`, `alt_text`, `is_active`, `uploaded_at`) VALUES
(1, '../uploads/logo/1756469169_IMG_6449-removebg-preview.png', 'research webiste', 0, '2025-08-29 12:06:09'),
(2, 'uploads/logo/1756992013_ChatGPT Image Jun 21, 2025, 06_56_13 AM.png', 'research webiste', 0, '2025-09-04 13:20:13'),
(3, 'uploads/logo/1757348489_logo.png', 'research webiste', 1, '2025-09-08 16:21:29');

-- --------------------------------------------------------

--
-- Table structure for table `supervisors`
--

CREATE TABLE `supervisors` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `supervisors`
--

INSERT INTO `supervisors` (`id`, `name`, `email`, `department`, `created_at`) VALUES
(1, 'jamal', 'jamal@gmail.com', 'computer science', '2025-08-29 11:33:51');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `author_name` varchar(255) NOT NULL,
  `author_position` varchar(255) DEFAULT NULL,
  `content` text NOT NULL,
  `image_url` varchar(500) DEFAULT NULL,
  `rating` int(11) DEFAULT 5 CHECK (`rating` >= 1 and `rating` <= 5),
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `author_name`, `author_position`, `content`, `image_url`, `rating`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES
(4, 'ali kan', 'web designer', 'The carousel now automatically advances every 2 seconds as requested, with navigation arrows for manual control.', 'uploads/testimonials/1757050402_jeans.jpg', 5, 0, 1, '2025-09-05 05:33:22', '2025-09-05 05:33:22'),
(5, 'rahim', 'ceo', 'The code assumes that your database stores the full path to images, but you only need the filename to construct the correct path.', 'uploads/testimonials/1757050446_farhad.png', 5, 0, 1, '2025-09-05 05:34:06', '2025-09-05 05:34:06'),
(6, 'rahim', 'ceo', 'The code assumes that your database stores the full path to images, but you only need the filename to construct the correct path.', 'uploads/testimonials/1757069608_farhad.png', 5, 0, 1, '2025-09-05 10:53:28', '2025-09-05 10:53:28');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `reset_token` varchar(64) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `reset_token`, `reset_expires`, `created_at`, `updated_at`) VALUES
(1, 'sudais', 'sudais@gmail.com', '$2y$10$fkpR9yN1/z9GRnUcoef3lOIx01GPWWMTXzEbKIQ72dPXV7BuTud8i', 'user', NULL, NULL, '2025-09-05 03:32:11', '2025-09-05 03:32:11'),
(4, 'sudais khan', 'sudaiskhan@gmail.com', '$2y$10$0vPXvNsqfxMi1nZO/6cN5.Ls.Tx4aZdPzUJ7wiwhBRhUSsjMS7omC', 'user', NULL, NULL, '2025-09-08 18:48:10', '2025-09-08 18:48:10'),
(5, 'sudais tarani', 'sudaistarani@gmail.com', '$2y$10$VQfZi5h5RNt2hzvR9Q3sM.RICobxDRCHC6PY9ZKQFg1DPUDMNa6ye', 'user', NULL, NULL, '2025-09-09 09:54:45', '2025-09-09 10:09:22'),
(6, 'awais khan', 'awaiskhan@gmail.com', '$2y$10$aXWSWa/gnOyIgdJ2nZ3r2.8Wjwq3IrlsqDAjJcGknhX07hA.IzIA.', 'user', NULL, NULL, '2025-09-09 10:51:08', '2025-09-09 10:51:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `authors`
--
ALTER TABLE `authors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blog_categories`
--
ALTER TABLE `blog_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `contact_submissions`
--
ALTER TABLE `contact_submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `footer_content`
--
ALTER TABLE `footer_content`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hero_slider`
--
ALTER TABLE `hero_slider`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `popular_posts`
--
ALTER TABLE `popular_posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `blog_post_id` (`blog_post_id`);

--
-- Indexes for table `research_papers`
--
ALTER TABLE `research_papers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `site_logo`
--
ALTER TABLE `site_logo`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `supervisors`
--
ALTER TABLE `supervisors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about`
--
ALTER TABLE `about`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `authors`
--
ALTER TABLE `authors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `blog_categories`
--
ALTER TABLE `blog_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `contact_submissions`
--
ALTER TABLE `contact_submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `footer_content`
--
ALTER TABLE `footer_content`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `hero_slider`
--
ALTER TABLE `hero_slider`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `popular_posts`
--
ALTER TABLE `popular_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `research_papers`
--
ALTER TABLE `research_papers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `site_logo`
--
ALTER TABLE `site_logo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `supervisors`
--
ALTER TABLE `supervisors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD CONSTRAINT `blog_posts_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `blog_categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `contact_submissions`
--
ALTER TABLE `contact_submissions`
  ADD CONSTRAINT `contact_submissions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `popular_posts`
--
ALTER TABLE `popular_posts`
  ADD CONSTRAINT `popular_posts_ibfk_1` FOREIGN KEY (`blog_post_id`) REFERENCES `blog_posts` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
