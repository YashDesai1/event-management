-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 27, 2025 at 06:47 AM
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
-- Database: `event`
--

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `email`, `password`, `created_at`, `last_login`, `is_active`) VALUES
(1, 'jay@gmail.com', '$2y$10$7IMIxFpsNQ.rV00Q1gJQwu3Zl9xujbIQVmSD.wnictXN8xeKwlXMi', '2025-10-04 02:29:53', '2025-10-08 12:35:50', 1),
(2, 'rajabhai@gmail.com', '$2y$10$yxUqpMyVmpSrhKfKUiOjc.atC0TTeDhR7Am8TlT.9/IAcxju8g0ha', '2025-10-04 03:02:27', '2025-10-09 16:36:09', 1),
(3, 'mukund@gmail.com', '$2y$10$uOjbW4lTRokWlXZ1jPfRae3trI3/9cVUC6quS22FiDNi79OncovkS', '2025-10-08 12:55:50', '2025-10-09 13:47:12', 1),
(4, 'nihar@gmail.com', '$2y$10$fuXX.tyF8f.Z7qxH874vbe./NcfaDDb2LlwXo7pTG2kuT.LlflFm.', '2025-10-09 13:09:58', '2025-10-09 16:44:22', 1),
(5, 'yash@gmail.com', '$2y$10$aJcDOwAGvSNU.s5kvPnky.2fLJ6Ng8id3BU2uYiEePUmwstk2sZSy', '2025-10-09 16:20:50', '2025-10-11 02:43:07', 1),
(6, 'ayushi@gmail.com', '$2y$10$QrlBhr4X88/0/maK/ihd4.N1QNfSVMHZqlM1Mc8bt0CwynR1RFl9u', '2025-10-09 16:22:41', '2025-10-09 16:22:41', 1),
(7, 'bharatsir@gmail.copm', '$2y$10$NigyPGK0n99U5FdnNPBtXeFACu.XhF5ddzuUZvP6qxd6aH0ceQLkC', '2025-10-11 03:06:31', '2025-11-19 10:14:50', 1),
(8, 'meet@gmail.com', '$2y$10$Y/dsewM.ngAbvuMzp.lu/.5VXcK9o76VrXILcWVIj1vl8d7HFrZUy', '2025-10-14 07:50:56', '2025-10-14 07:50:56', 1),
(9, 'het@gmail.com', '$2y$10$Rv2K2kFkt4qD3tFnAE4Pt.dtQsz3ojv6i5NmZc8EkyIj/u09c90xW', '2025-10-14 07:52:37', '2025-10-14 07:52:37', 1),
(10, 'parth@gmail.com', '$2y$10$3.ycYfbLBWZbvZubt7bq2e6oxJxCGlvFyEnlIaFSN2g0nXjtorQUm', '2025-11-19 09:58:40', '2025-11-19 09:58:40', 1),
(11, 'abc@gmail.com', '$2y$10$HDOwDaKxuDQmFL.J9ni2fe6DwLsK1LmYWNqtgzeM1g3KUC3XIinQS', '2025-12-27 05:47:12', '2025-12-27 05:47:12', 1);

-- --------------------------------------------------------

--
-- Table structure for table `newevent`
--

CREATE TABLE `newevent` (
  `id` int(11) NOT NULL,
  `event_name` varchar(255) NOT NULL,
  `event_date` date NOT NULL,
  `description` text DEFAULT NULL,
  `location` varchar(255) NOT NULL,
  `capacity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `status` enum('planning','active','registration-open','sold-out','completed') DEFAULT 'planning',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `newevent`
--

INSERT INTO `newevent` (`id`, `event_name`, `event_date`, `description`, `location`, `capacity`, `price`, `status`, `created_at`, `updated_at`) VALUES
(2, 'Tech Conference', '2025-12-06', 'A premier conference for tech enthusiasts and professionals. Featuring keynote speakers, workshops on AI, and networking sessions.', 'Pramukh Swami Auditorium, Rajkot', 500, 1500.00, 'planning', '2025-10-04 02:48:56', '2025-10-04 02:48:56'),
(3, 'Music Concert', '2025-11-22', 'An enchanting evening of live Sufi and folk fusion music under the stars.\r\n\r\n', ' Race Course Ground, Rajkot', 1200, 750.00, 'registration-open', '2025-10-04 02:50:33', '2025-10-04 02:50:33'),
(4, ' Food Festival', '2025-11-08', 'Explore the authentic and delicious street food from all over the Saurashtra region in one place. A treat for all food lovers.', 'Shastri Maidan, Rajkot', 2000, 100.00, 'active', '2025-10-04 02:51:42', '2025-10-04 02:51:42'),
(5, 'Business Workshop', '2025-10-25', 'A full-day intensive workshop on SEO, Social Media Marketing, and Content Strategy for small business owners and students.', 'The Fern Residency, Rajkot', 75, 3000.00, 'registration-open', '2025-10-04 02:52:33', '2025-10-04 02:52:33'),
(6, 'Art Exhibition', '2026-11-07', 'A vibrant exhibition showcasing handmade crafts, paintings, and sculptures from local artists across Gujarat', ' Shyamaprasad Mukherjee Art Gallery', 300, 500.00, 'planning', '2025-10-04 02:53:25', '2025-10-04 02:53:25'),
(7, 'Sports Event', '2026-02-08', 'The annual city marathon with 5k, 10k, and 21k categories. Run for a healthier Rajkot', 'Race Course Ring Road, Rajkot', 3500, 800.00, 'planning', '2025-10-04 02:54:08', '2025-10-04 02:54:08'),
(8, 'Charity Event', '2025-10-18', ' A family fun fair with games, food, and entertainment. All proceeds will be donated to local orphanages for Diwali celebrations.', 'Rotary Dolls Museum Ground, Rajkot', 600, 150.00, 'active', '2025-10-04 02:54:53', '2025-10-04 02:54:53'),
(9, 'Book Fair', '2025-10-20', 'A week-long fair for book lovers. Meet renowned authors, discover new books, and enjoy great discounts from various publishers.', 'Balbhavan Ground, Rajkot', 1500, 200.00, 'planning', '2025-10-04 02:55:36', '2025-10-04 02:55:36'),
(10, 'Wellness Retreat', '2025-11-02', 'A refreshing one-day retreat focused on wellness. Includes guided yoga, meditation sessions, and a healthy sattvic lunch.', 'Aji Dam Garden, Rajkot', 100, 500.00, 'registration-open', '2025-10-04 02:56:28', '2025-10-04 02:56:28'),
(11, 'Automobile Expo', '2026-11-10', ' A two-day expo showcasing the latest cars and motorcycles. Featuring test drives, vintage car displays, and accessory stalls.\r\n', 'NSIC Ground, Aji Industrial Area', 2500, 250.00, 'planning', '2025-10-04 02:57:17', '2025-10-04 02:57:17'),
(12, 'Comedy Show', '2025-11-02', 'Get ready for an evening of non-stop laughter. Featuring three of Gujarat\'s best stand-up comedians. Limited seats available.', 'Hemu Gadhvi Hall, Rajkot', 400, 499.00, 'registration-open', '2025-10-04 02:58:29', '2025-10-04 02:58:29'),
(13, 'Photography Workshop', '2025-11-16', 'Learn to click professional-quality photos from your mobile phone. This 3-hour workshop covers composition, lighting, and editing, followed by a photo-walk.', 'Pradyuman Park & Zoo, Rajkot', 30, 999.00, 'planning', '2025-10-04 02:59:11', '2025-10-04 02:59:11'),
(14, 'bithday', '2025-10-22', 'celebrate bday', 'rajkot', 50, 500.00, 'registration-open', '2025-10-06 05:25:22', '2025-10-06 05:25:22'),
(15, 'bithday', '2025-10-31', 'celebrate bday', 'rajkot', 50, 500.00, 'registration-open', '2025-10-06 05:25:41', '2025-10-06 05:25:41'),
(16, ' Food Festival', '2025-09-02', 'Explore the authentic and delicious street food from all over the Saurashtra region in one place. A treat for all food lovers.', 'Shastri Maidan, Rajkot', 2000, 100.00, 'active', '2025-10-09 13:12:47', '2025-10-09 13:12:47'),
(17, ' Food Festival', '2025-10-29', 'Explore the authentic and delicious street food from all over the Saurashtra region in one place. A treat for all food lovers.', 'Shastri Maidan, Rajkot', 2000, 100.00, 'active', '2025-10-09 13:14:18', '2025-10-09 13:14:18'),
(18, 'business expo', '2025-10-28', 'hkashckah', 'rajkot', 20, 500.00, 'planning', '2025-10-11 03:12:57', '2025-10-11 03:12:57'),
(19, 'business expo', '2025-10-28', 'hkashckah', 'rajkot', 20, 1000.00, 'planning', '2025-10-11 03:13:11', '2025-10-11 03:13:11'),
(20, 'marriage aniversary', '2025-11-28', 'please attend the marriage\r\n', 'Ahamdabad', 500, 1000.00, 'planning', '2025-11-19 02:01:42', '2025-11-19 02:01:42');

-- --------------------------------------------------------

--
-- Table structure for table `registrations`
--

CREATE TABLE `registrations` (
  `id` int(11) NOT NULL,
  `event_name` varchar(255) NOT NULL,
  `registration_type` enum('individual','group','corporate') NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `company` varchar(255) DEFAULT NULL,
  `job_title` varchar(255) DEFAULT NULL,
  `dietary_restrictions` text DEFAULT NULL,
  `registration_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','paid','confirmed','cancelled') DEFAULT 'pending',
  `amount_paid` decimal(10,2) DEFAULT 0.00,
  `payment_method` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registrations`
--

INSERT INTO `registrations` (`id`, `event_name`, `registration_type`, `first_name`, `last_name`, `email`, `phone`, `company`, `job_title`, `dietary_restrictions`, `registration_date`, `status`, `amount_paid`, `payment_method`) VALUES
(3, 'Business Workshop', 'individual', 'rajabhai', 'thakur', 'rajabhai@gmail.com', '8899665548', '', '', '', '2025-10-04 03:03:22', 'confirmed', 3000.00, 'netbanking'),
(4, 'Tech Conference', 'group', 'rajabhai', 'thakur', 'rajabhai@gmail.com', '8899665548', '', '', '', '2025-10-04 03:04:00', 'confirmed', 1500.00, 'card'),
(7, 'Wellness Retreat', 'individual', 'nihar', 'koriya', 'nihar@gmail.com', '9789725625', '', '', '', '2025-10-09 13:23:23', 'confirmed', 500.00, NULL),
(8, 'Sports Event', 'individual', 'nihar', 'koriya', 'nihar@gmail.com', '963466595', '', '', '', '2025-10-09 13:33:47', 'paid', 800.00, NULL),
(9, 'Photography Workshop', 'group', 'bharatbhai', 'pipadiya', 'bharatsir@gmail.copm', '963466595', '', '', '', '2025-10-11 03:09:08', 'confirmed', 999.00, NULL),
(11, 'marriage aniversary', 'individual', 'bharatbhai', 'pipadiya', 'bharatsir@gmail.copm', '9789725625', '', '', '', '2025-11-19 06:23:48', 'pending', 1000.00, NULL),
(12, 'marriage aniversary', 'individual', 'parth', 'khanpara', 'parth@gmail.com', '9569954512', '', '', '', '2025-11-19 10:07:49', 'paid', 1000.00, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `newevent`
--
ALTER TABLE `newevent`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `newevent`
--
ALTER TABLE `newevent`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `registrations`
--
ALTER TABLE `registrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
