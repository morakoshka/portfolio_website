-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 18, 2025 at 10:16 PM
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
-- Database: `portfolio_website_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `image_id` int(10) UNSIGNED DEFAULT NULL,
  `parent_id` int(10) UNSIGNED DEFAULT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `user_id`, `image_id`, `parent_id`, `content`, `created_at`) VALUES
(1, 1, NULL, NULL, 'purrito', '2025-11-03 16:58:56'),
(2, 2, NULL, NULL, 'comentario de prueba', '2025-11-03 17:00:35');

-- --------------------------------------------------------

--
-- Table structure for table `images`
--

CREATE TABLE `images` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `mime` varchar(100) NOT NULL,
  `data` longblob DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `title` varchar(255) DEFAULT NULL,
  `width` int(11) DEFAULT NULL,
  `height` int(11) DEFAULT NULL,
  `medium` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `filepath` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `images`
--

INSERT INTO `images` (`id`, `name`, `mime`, `data`, `created_at`, `title`, `width`, `height`, `medium`, `description`, `filepath`) VALUES
(8, 'AAAAAAAA NEW STYLE BABYYYY.jpg', 'image/jpeg', NULL, '2025-11-17 16:25:16', 'Witch Cat', 2149, 2355, 'Digital, mae in SAI', 'tried to experiment with a new style', 'uploads/1763396716-377830aa706c-AAAAAAAA_NEW_STYLE_BABYYYY.jpg'),
(9, 'ada.jpg', 'image/jpeg', NULL, '2025-11-17 16:26:34', 'Owl Lady', 3000, 3000, 'Digital', 'yup, Owl House lady, she\'s pretty cool!', 'uploads/1763396794-a8ca146b0d31-ada.jpg'),
(10, 'bao.jpg', 'image/jpeg', NULL, '2025-11-17 16:27:19', 'Chicken', 3000, 3000, 'Digital', 'Bird people!', 'uploads/1763396839-bd8c68f02a4f-bao.jpg'),
(11, 'battlefield.jpg', 'image/jpeg', NULL, '2025-11-17 16:28:22', 'Dictator Possum', 2205, 1872, 'Digital', 'inspired by some WWII propaganda', 'uploads/1763396902-306c0a7ee7d6-battlefield.jpg'),
(12, 'bunboy.jpg', 'image/jpeg', NULL, '2025-11-17 16:29:06', 'Bunny Butler', 2060, 2792, 'Digital', 'he\'s classy!', 'uploads/1763396946-f2d51b7381a4-bunboy.jpg'),
(13, 'cat.jpg', 'image/jpeg', NULL, '2025-11-17 16:30:07', 'Hippie Cat', 751, 899, 'Digital sketch', 'tried to experiment with my character, I like doing quick sketches like these honestly', 'uploads/1763397007-403c2f3aea79-cat.jpg'),
(14, 'colorus.jpg', 'image/jpeg', NULL, '2025-11-17 16:30:57', 'Psychedelic Cat', 2917, 2917, 'Digital painting', 'I love experimenting with saturated colors like these!', 'uploads/1763397057-bf2a2d11a2ca-colorus.jpg'),
(15, 'corve.png', 'image/png', NULL, '2025-11-17 16:51:17', 'Vrana', 2010, 2345, 'Digital sketch', 'crow man! I\'ve been experimenting with some creative writing and I\'d like to turn it into a comic in the future 🙏', 'uploads/1763398277-d64c18237690-corve.png'),
(16, 'cyan thing.jpg', 'image/jpeg', NULL, '2025-11-17 16:52:44', 'mindscape', 3000, 3000, 'Digital speedpaint', 'sometimes I love experimenting with colors and shapes, and this time I tried doing a speedpaint and push my limits', 'uploads/1763398364-82f04c92de9e-cyan_thing.jpg'),
(17, 'cycles.jpg', 'image/jpeg', NULL, '2025-11-17 16:54:25', 'Wolf Explosion', 1691, 3300, 'Digital painting', 'My main inspiration here was Beth Carver,her sculptures are bautiful! I love the textures and details, and the flow of her work.', 'uploads/1763398465-4a5b97b1aaa2-cycles.jpg'),
(18, 'dex.jpg', 'image/jpeg', NULL, '2025-11-17 17:01:34', 'DnD Tiefling', 1787, 1667, 'Digital colored sketch', 'tried DnD for the first time in my life, it\'s a fun game! I wish I could play it more often, this was my character: she\'s a paranormal detective who can see ghosts 👻', 'uploads/1763398894-a5c95052344d-dex.jpg'),
(19, 'dovah122020.jpg', 'image/jpeg', NULL, '2025-11-17 18:03:30', 'Headshot commission', 3000, 3000, 'Digital painting', 'Full color digital commission, thank you for the support!', 'uploads/1763402610-5a47e55c18a2-dovah122020.jpg'),
(20, 'HNI_0019.JPG', 'image/jpeg', NULL, '2025-11-17 18:05:14', 'Zoroark', 320, 240, 'DS Flipnote Studio', 'just a fun drawing I did when I got my first 3ds', 'uploads/1763402714-2d97acc538dc-HNI_0019.JPG'),
(21, 'HNI_0022.JPG', 'image/jpeg', NULL, '2025-11-17 18:07:45', 'more DS sketches', 320, 240, 'DS Flipnote Studio', 'drawing for a friend!', 'uploads/1763402865-ba31e1482b51-HNI_0022.JPG'),
(22, 'jinx.jpg', 'image/jpeg', NULL, '2025-11-18 03:00:13', 'Jinx Cat', 1344, 2166, 'Digital painting', 'Just for fun', 'uploads/1763434813-7ca2c5cd5800-jinx.jpg'),
(23, 'wynaut.jpg', 'image/jpeg', NULL, '2025-11-18 03:06:16', 'Wynaut!', 1593, 1853, 'Digital sketch', 'cuz wynaut!', 'uploads/1763435176-1a984c3cd539-wynaut.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(60) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password_hash`, `created_at`) VALUES
(1, 'tomthomatomato@gmail.com', '$2y$10$PnQThFFgd3mEcs1hnkARIOOnkAJqAefMoFeyiZY4mclojpL8iP5O.', '2025-11-03 16:58:34'),
(2, 'margaritas@margaritas.org', '$2y$10$nj0iF.yiZN40OxaKyn2UJ.tnrJ5pQKvAPgZAE2ztckucJeijpDkQK', '2025-11-03 17:00:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `image_id` (`image_id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Indexes for table `images`
--
ALTER TABLE `images`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `images`
--
ALTER TABLE `images`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`image_id`) REFERENCES `images` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `comments_ibfk_3` FOREIGN KEY (`parent_id`) REFERENCES `comments` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
