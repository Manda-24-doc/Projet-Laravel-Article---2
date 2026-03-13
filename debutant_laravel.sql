-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : lun. 21 juil. 2025 à 19:35
-- Version du serveur : 8.0.31
-- Version de PHP : 8.1.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `debutant_laravel`
--

-- --------------------------------------------------------

--
-- Structure de la table `articles`
--

DROP TABLE IF EXISTS `articles`;
CREATE TABLE IF NOT EXISTS `articles` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `titre` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contenu` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `articles`
--

INSERT INTO `articles` (`id`, `titre`, `contenu`, `created_at`, `updated_at`, `user_id`) VALUES
(1, 'L\'amour', 'Quels cœurs ils ont pour sacrifier sa toute sa vie', '2025-07-07 17:20:45', '2025-07-07 17:20:45', 3),
(2, 'Emmanuel Macron', 'Le visite d\'Emmanuel Macron à Madagascar.', '2025-07-07 17:21:31', '2025-07-07 17:21:31', 3),
(3, 'Laliga', 'FCB a un coup de chance !!', '2025-07-07 17:22:02', '2025-07-07 17:22:02', 3),
(4, 'CAN', 'Madagascar au quart de finale', '2025-07-07 17:22:25', '2025-07-07 17:22:25', 3),
(5, 'CHAN', 'Le Barea de Mada est le premier passant dans la phase de son poule', '2025-07-07 17:23:20', '2025-07-07 17:23:20', 3),
(6, 'Le risque', 'C\'est dur mais il faut gagner', '2025-07-07 17:24:41', '2025-07-07 17:24:41', 2),
(7, 'Squid Game', 'Squid Game saison 4 en cours...', '2025-07-07 17:25:12', '2025-07-07 17:25:12', 2),
(8, 'Film Malok\'ila', 'Ce film est trés populaire à Tananarive', '2025-07-07 17:26:06', '2025-07-07 17:26:06', 2),
(9, 'Champions League', 'Real de Madrid a perdu son espoir', '2025-07-07 17:26:41', '2025-07-07 17:26:41', 2);

-- --------------------------------------------------------

--
-- Structure de la table `article_category`
--

DROP TABLE IF EXISTS `article_category`;
CREATE TABLE IF NOT EXISTS `article_category` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `article_id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `article_category_article_id_foreign` (`article_id`),
  KEY `article_category_category_id_foreign` (`category_id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `article_category`
--

INSERT INTO `article_category` (`id`, `article_id`, `category_id`, `created_at`, `updated_at`) VALUES
(1, 1, 4, '2025-07-07 17:20:45', '2025-07-07 17:20:45'),
(2, 2, 3, '2025-07-07 17:21:31', '2025-07-07 17:21:31'),
(3, 3, 1, '2025-07-07 17:22:02', '2025-07-07 17:22:02'),
(4, 4, 2, '2025-07-07 17:22:25', '2025-07-07 17:22:25'),
(5, 5, 1, '2025-07-07 17:23:20', '2025-07-07 17:23:20'),
(6, 6, 4, '2025-07-07 17:24:42', '2025-07-07 17:24:42'),
(7, 7, 1, '2025-07-07 17:25:12', '2025-07-07 17:25:12'),
(8, 8, 2, '2025-07-07 17:26:06', '2025-07-07 17:26:06'),
(9, 9, 4, '2025-07-07 17:26:41', '2025-07-07 17:26:41');

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Viva Live', '2025-07-07 20:17:50', '2025-07-07 20:17:50'),
(2, 'Le journal Mada', '2025-07-07 20:18:11', '2025-07-07 20:18:11'),
(3, 'Midi Madagascar', '2025-07-07 20:18:38', '2025-07-07 20:18:38'),
(4, 'Flash journal', '2025-07-07 20:18:58', '2025-07-07 20:18:58');

-- --------------------------------------------------------

--
-- Structure de la table `clients`
--

DROP TABLE IF EXISTS `clients`;
CREATE TABLE IF NOT EXISTS `clients` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `pseudo` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mot_de_passe` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `clients_email_unique` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `clients`
--

INSERT INTO `clients` (`id`, `pseudo`, `email`, `mot_de_passe`, `created_at`, `updated_at`) VALUES
(1, 'inconnu', 'inconnu@gmail.com', '$2y$12$CstUbmFoa.U7nUdwSFdnEejvWhLtHHf3D98p3mrPDIAt4LmzQAKkC', '2025-07-07 17:27:18', '2025-07-07 17:27:18');

-- --------------------------------------------------------

--
-- Structure de la table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_04_15_181623_create_articles_table', 1),
(6, '2025_04_18_143309_create_profiles_table', 1),
(7, '2025_04_18_145129_add_user_id_to_articles_table', 1),
(8, '2025_04_18_174755_create_categories_table', 1),
(9, '2025_04_18_175012_create_article_category_table', 1),
(10, '2025_04_22_154410_add_user_id_to_articles_table', 1),
(11, '2025_04_23_155151_add_fulltext_index_to_articles', 1),
(12, '2025_05_22_150205_update_article_category_foreign_keys', 1),
(13, '2025_06_12_184728_add_photo_to_profiles_table', 1),
(14, '2025_06_13_141958_create_clients_table', 1),
(15, '2025_07_07_192419_create_reactions_table', 1);

-- --------------------------------------------------------

--
-- Structure de la table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `profiles`
--

DROP TABLE IF EXISTS `profiles`;
CREATE TABLE IF NOT EXISTS `profiles` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED NOT NULL,
  `bio` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `profiles_user_id_foreign` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `profiles`
--

INSERT INTO `profiles` (`id`, `user_id`, `bio`, `phone`, `created_at`, `updated_at`) VALUES
(1, 1, 'Je suis Manda Nandresy Dev Laravel Full stack', '0202244390', '2025-07-07 17:14:20', '2025-07-07 17:14:20'),
(2, 3, 'Je suis root, je suis là pour vous aider.', '0025544582', '2025-07-07 17:14:49', '2025-07-07 17:14:49'),
(3, 2, 'Je suis Nandresy Dev Laravel', '0255589755', '2025-07-07 17:24:16', '2025-07-07 17:24:16');

-- --------------------------------------------------------

--
-- Structure de la table `reactions`
--

DROP TABLE IF EXISTS `reactions`;
CREATE TABLE IF NOT EXISTS `reactions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `article_id` bigint UNSIGNED NOT NULL,
  `client_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reactions_article_id_foreign` (`article_id`),
  KEY `reactions_client_id_foreign` (`client_id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `reactions`
--

INSERT INTO `reactions` (`id`, `article_id`, `client_id`, `created_at`, `updated_at`) VALUES
(4, 9, 1, '2025-07-09 12:18:28', '2025-07-09 12:18:28'),
(5, 5, 1, '2025-07-09 12:18:43', '2025-07-09 12:18:43');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Manda', 'manda@gmail.com', NULL, '$2y$12$XM899m15s/Td8B.SCLoV5OcpRxzwaAkeElVgkoQktgdxcyuClfQKi', NULL, '2025-07-07 16:46:48', '2025-07-07 16:46:48'),
(2, 'Nandresy', 'nandresy@gmail.com', NULL, '$2y$12$dotFkUj6BH6Bglav5X4wJeKYtsEf/9p8Vo0YN60M0jR7wEnHDHwza', NULL, '2025-07-07 16:47:20', '2025-07-07 16:47:20'),
(3, 'root', 'root@gmail.com', NULL, '$2y$12$wDigY3ckfPv0B3n75X7A4Oj74JSmWXOpR08ELwfwXWgSkQ0Kx0WUK', NULL, '2025-07-07 16:47:41', '2025-07-07 16:47:41');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `articles`
--
ALTER TABLE `articles` ADD FULLTEXT KEY `articles_titre_contenu_fulltext` (`titre`,`contenu`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
