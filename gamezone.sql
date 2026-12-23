-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 23, 2026 at 10:31 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gamezone`
--

-- --------------------------------------------------------

--
-- Table structure for table `games`
--

CREATE TABLE `games` (
  `id` int(11) NOT NULL,
  `game_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `min_players` int(11) DEFAULT 2,
  `max_players` int(11) DEFAULT 2,
  `status` enum('active','inactive') DEFAULT 'active',
  `game_category` varchar(100) DEFAULT 'Arcade',
  `game_mode` enum('single','multiplayer','both') DEFAULT 'both',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `games`
--

INSERT INTO `games` (`id`, `game_name`, `description`, `image`, `min_players`, `max_players`, `status`, `game_category`, `game_mode`, `created_at`) VALUES
(1, 'Subway Runner', 'Run, jump and avoid obstacles in this endless runner game.', NULL, 1, 1, 'active', 'Arcade', 'single', '2026-12-23 06:24:27'),
(2, 'Temple Adventure', 'Explore the temple and avoid dangerous obstacles.', NULL, 1, 1, 'active', 'Adventure', 'single', '2026-12-23 06:24:27'),
(3, 'Candy Crush Puzzle', 'Match colorful candies and complete puzzles.', NULL, 1, 1, 'active', 'Puzzle', 'single', '2026-12-23 06:24:27'),
(4, 'Arrow Escape', 'Solve arrow direction puzzles and escape.', NULL, 1, 1, 'active', 'Puzzle', 'single', '2026-12-23 06:24:27'),
(5, 'Car Racing', 'Enjoy exciting car racing challenges.', NULL, 1, 2, 'active', 'Racing', 'both', '2026-12-23 06:24:27'),
(6, 'Carrom Board', 'Play carrom with your friends.', NULL, 2, 2, 'active', 'Board', 'multiplayer', '2026-12-23 06:24:27'),
(7, 'Chess Master', 'Play a strategic chess match.', NULL, 2, 2, 'active', 'Board', 'multiplayer', '2026-12-23 06:24:27'),
(8, 'Ludo Battle', 'Play Ludo with other players.', NULL, 2, 4, 'active', 'Board', 'multiplayer', '2026-12-23 06:24:27'),
(9, 'Bubble Shooter', 'Shoot bubbles and match the same colors.', NULL, 1, 1, 'active', 'Puzzle', 'single', '2026-12-23 06:24:27'),
(10, '2048 Puzzle', 'Combine numbers and reach 2048.', NULL, 1, 1, 'active', 'Puzzle', 'single', '2026-12-23 06:24:27');

-- --------------------------------------------------------

--
-- Table structure for table `game_history`
--

CREATE TABLE `game_history` (
  `id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `score` int(11) DEFAULT 0,
  `result` enum('win','lose','draw') DEFAULT 'draw',
  `played_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `room_code` varchar(20) NOT NULL,
  `game_id` int(11) NOT NULL,
  `host_id` int(11) NOT NULL,
  `max_players` int(11) DEFAULT 2,
  `status` enum('waiting','playing','finished') DEFAULT 'waiting',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `room_players`
--

CREATE TABLE `room_players` (
  `id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `score` int(11) DEFAULT 0,
  `joined_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `total_points` int(11) DEFAULT 0,
  `games_played` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `profile_image`, `total_points`, `games_played`, `created_at`) VALUES
(1, 'Aachal', 'achaldane9756@gmail.com', '$2y$10$XL0qcFjVgDdxJpjUvRUDweZjBgGLfe/qf9tujRMVJEmOGOglQHq0i', NULL, 0, 0, '2026-12-23 06:07:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `game_history`
--
ALTER TABLE `game_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `room_id` (`room_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `room_code` (`room_code`),
  ADD KEY `game_id` (`game_id`),
  ADD KEY `host_id` (`host_id`);

--
-- Indexes for table `room_players`
--
ALTER TABLE `room_players`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_room_player` (`room_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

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
-- AUTO_INCREMENT for table `games`
--
ALTER TABLE `games`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `game_history`
--
ALTER TABLE `game_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `room_players`
--
ALTER TABLE `room_players`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `game_history`
--
ALTER TABLE `game_history`
  ADD CONSTRAINT `game_history_ibfk_1` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`),
  ADD CONSTRAINT `game_history_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `rooms`
--
ALTER TABLE `rooms`
  ADD CONSTRAINT `rooms_ibfk_1` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`),
  ADD CONSTRAINT `rooms_ibfk_2` FOREIGN KEY (`host_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `room_players`
--
ALTER TABLE `room_players`
  ADD CONSTRAINT `room_players_ibfk_1` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `room_players_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
