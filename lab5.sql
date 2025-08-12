-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 02, 2025 at 02:05 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lab5`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `genres`
--

CREATE TABLE `genres` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `genres`
--

INSERT INTO `genres` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'tenetur', '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(2, 'dolorem', '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(3, 'odio', '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(4, 'sunt', '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(5, 'et', '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(6, 'quidem', '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(7, 'sint', '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(8, 'vel', '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(9, 'eius', '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(10, 'eos', '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(11, 'magnam', '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(12, 'illo', '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(13, 'tempore', '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(14, 'assumenda', '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(15, 'incidunt', '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(16, 'nihil', '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(17, 'delectus', '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(18, 'inventore', '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(19, 'necessitatibus', '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(20, 'eum', '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(21, 'dolor', '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(22, 'sed', '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(23, 'doloremque', '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(24, 'aut', '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(25, 'rerum', '2025-08-01 18:44:00', '2025-08-01 18:44:00');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_08_02_014023_create_genres_table', 1),
(5, '2025_08_02_014023_create_movies_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `movies`
--

CREATE TABLE `movies` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `poster` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `intro` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `release_date` date NOT NULL,
  `genre_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `movies`
--

INSERT INTO `movies` (`id`, `title`, `poster`, `intro`, `release_date`, `genre_id`, `created_at`, `updated_at`) VALUES
(1, 'dás', 'posters/6Xj7rKavE7qnPCG5Fx0LtazElCUCbAxrXUx5k1yd.jpg', 'Quas rerum nostrum repellat vero. Consectetur suscipit omnis ipsa minima velit ut et.', '2025-08-30', 14, '2025-08-01 18:44:00', '2025-08-01 19:01:11'),
(2, 'Ipsa perspiciatis impedit fuga.', 'https://via.placeholder.com/300x400.png/00ddcc?text=movies+Faker+deleniti', 'Qui placeat quia assumenda alias unde. Aut veniam sit quas possimus eum.', '2027-07-01', 7, '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(3, 'Impedit qui sequi a dolores.', 'https://via.placeholder.com/300x400.png/00aa88?text=movies+Faker+qui', 'Dignissimos cum earum vitae in ab et magnam. Sit exercitationem autem autem consequatur.', '2026-04-13', 8, '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(4, 'Aut illo omnis voluptatibus.', 'https://via.placeholder.com/300x400.png/00ffdd?text=movies+Faker+alias', 'Non qui enim nihil ea. Quasi ad ratione odit quo qui cupiditate consequatur.', '2027-03-12', 9, '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(5, 'Cum commodi reiciendis perferendis.', 'https://via.placeholder.com/300x400.png/0011ff?text=movies+Faker+ullam', 'Rerum error inventore aliquam. Architecto numquam nulla omnis debitis.', '2025-12-07', 10, '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(6, 'Quia sunt excepturi culpa aspernatur.', 'https://via.placeholder.com/300x400.png/00ff44?text=movies+Faker+cum', 'Veniam omnis qui autem. Adipisci illo nisi fuga natus ut cupiditate officiis.', '2026-08-21', 11, '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(7, 'Impedit unde.', 'https://via.placeholder.com/300x400.png/00ee22?text=movies+Faker+qui', 'Iure autem at ipsam. Non rerum non et ut totam et. Iste qui nisi at eos.', '2027-07-10', 12, '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(8, 'Excepturi fugit quidem rem.', 'https://via.placeholder.com/300x400.png/00aa55?text=movies+Faker+quaerat', 'Dolorem quia et et consequatur saepe. Provident nisi dolorum neque.', '2026-01-24', 13, '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(9, 'Facere dolorem consequuntur magni.', 'https://via.placeholder.com/300x400.png/0000bb?text=movies+Faker+officia', 'Ad iusto suscipit quis eaque. Nulla non ea amet numquam sint similique iste.', '2027-02-17', 14, '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(10, 'Vel tempore sed fugiat.', 'https://via.placeholder.com/300x400.png/00dd00?text=movies+Faker+qui', 'Doloremque eos id beatae delectus. Sed voluptates magni tempora quas architecto sint et.', '2027-03-18', 15, '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(11, 'Sit qui sit.', 'https://via.placeholder.com/300x400.png/001122?text=movies+Faker+delectus', 'Ea aliquam omnis autem libero. Rerum non a explicabo omnis commodi.', '2026-03-25', 16, '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(12, 'Ut aut aliquam sed.', 'https://via.placeholder.com/300x400.png/005511?text=movies+Faker+et', 'Magnam dicta sint numquam alias aut laboriosam. Et et et eligendi. Aut veniam laboriosam quo modi.', '2027-05-06', 17, '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(13, 'Autem dolor exercitationem.', 'https://via.placeholder.com/300x400.png/00cc88?text=movies+Faker+natus', 'Exercitationem dolor aut quia sit quae voluptas. Natus eos accusantium sint sunt.', '2026-12-01', 18, '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(14, 'Illum ut eligendi.', 'https://via.placeholder.com/300x400.png/0000bb?text=movies+Faker+distinctio', 'Dolorum dignissimos eos autem non. Soluta enim repellendus cum dolores.', '2027-07-01', 19, '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(15, 'Eius nulla sequi.', 'https://via.placeholder.com/300x400.png/003377?text=movies+Faker+qui', 'Libero nisi laborum aut nisi eius. Asperiores maxime et voluptas porro eos.', '2026-02-11', 20, '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(16, 'Earum iusto veniam velit.', 'https://via.placeholder.com/300x400.png/00cc11?text=movies+Faker+in', 'Reprehenderit distinctio eum excepturi. Eos amet voluptatem vel rerum fugiat cum.', '2026-04-16', 21, '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(17, 'Ducimus earum.', 'https://via.placeholder.com/300x400.png/00cc77?text=movies+Faker+et', 'Aspernatur dicta et provident laborum. Harum consequatur culpa ullam voluptatibus omnis.', '2026-12-12', 22, '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(18, 'Consectetur harum rerum.', 'https://via.placeholder.com/300x400.png/0077aa?text=movies+Faker+aut', 'Ratione id pariatur repudiandae. Quaerat sunt veniam qui enim quisquam temporibus accusamus ut.', '2026-01-05', 23, '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(19, 'Velit itaque ut et.', 'https://via.placeholder.com/300x400.png/00bb55?text=movies+Faker+iusto', 'Voluptates tempore sequi impedit eum ad voluptatem. Occaecati amet suscipit sit officia quia nisi.', '2026-11-03', 24, '2025-08-01 18:44:00', '2025-08-01 18:44:00'),
(20, 'Quae amet ut.', 'https://via.placeholder.com/300x400.png/00ff77?text=movies+Faker+quasi', 'Dicta a corporis eos sed. Sed voluptatum sapiente omnis provident qui aut.', '2026-03-13', 25, '2025-08-01 18:44:00', '2025-08-01 18:44:00');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('ixF0M49SsmiaAZnBuweIXzKpccVQeDlG2fQi0fD2', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVFZ3RENLYWgwY1dRMHNwUTJZNnVTY1NjbmtkMm1tb3pwQnZpTUpZSSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjg6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9tb3ZpZXMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1754100072);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `genres`
--
ALTER TABLE `genres`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `movies_title_unique` (`title`),
  ADD KEY `movies_genre_id_foreign` (`genre_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `genres`
--
ALTER TABLE `genres`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `movies`
--
ALTER TABLE `movies`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `movies`
--
ALTER TABLE `movies`
  ADD CONSTRAINT `movies_genre_id_foreign` FOREIGN KEY (`genre_id`) REFERENCES `genres` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
