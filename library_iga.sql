-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mer. 28 mai 2025 à 15:32
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `library_iga`
--

-- --------------------------------------------------------

--
-- Structure de la table `avis`
--

CREATE TABLE `avis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `livre_id` bigint(20) UNSIGNED NOT NULL,
  `note` int(11) NOT NULL,
  `commentaire` text NOT NULL,
  `date_avis` date NOT NULL DEFAULT curdate(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `avis`
--

INSERT INTO `avis` (`id`, `user_id`, `livre_id`, `note`, `commentaire`, `date_avis`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 3, 'NNNNN', '2025-05-21', '2025-05-21 09:46:47', '2025-05-21 09:46:47'),
(2, 1, 2, 5, 'LLLL', '2025-05-21', '2025-05-21 09:47:07', '2025-05-21 09:47:07');

-- --------------------------------------------------------

--
-- Structure de la table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `emprunts`
--

CREATE TABLE `emprunts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `livre_id` bigint(20) UNSIGNED NOT NULL,
  `date_emprunt` date NOT NULL,
  `date_retour_prevue` date NOT NULL,
  `date_retour_effective` date DEFAULT NULL,
  `penalite` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `emprunts`
--

INSERT INTO `emprunts` (`id`, `user_id`, `livre_id`, `date_emprunt`, `date_retour_prevue`, `date_retour_effective`, `penalite`, `created_at`, `updated_at`) VALUES
(1, 1, 2, '2025-05-20', '2025-06-03', NULL, 0, '2025-05-20 21:51:14', '2025-05-20 21:51:14'),
(3, 1, 3, '2025-05-20', '2025-06-03', '2025-06-01', 0, '2025-05-20 21:51:43', '2025-05-23 10:33:26'),
(4, 1, 4, '2025-05-20', '2025-06-03', NULL, 0, '2025-05-20 21:52:35', '2025-05-20 21:52:35'),
(5, 1, 2, '2025-05-21', '2025-06-04', NULL, 0, '2025-05-21 09:58:01', '2025-05-21 09:58:01'),
(6, 1, 2, '2025-05-21', '2025-06-04', NULL, 0, '2025-05-21 09:58:05', '2025-05-21 09:58:05'),
(7, 1, 2, '2025-05-21', '2025-06-04', NULL, 0, '2025-05-21 09:59:19', '2025-05-21 09:59:19'),
(8, 1, 5, '2025-05-21', '2025-06-04', NULL, 0, '2025-05-21 10:03:01', '2025-05-21 10:03:01'),
(9, 1, 4, '2025-05-21', '2025-06-04', NULL, 0, '2025-05-21 10:07:04', '2025-05-21 10:07:04'),
(10, 1, 3, '2025-05-21', '2025-06-04', NULL, 0, '2025-05-21 10:13:52', '2025-05-21 10:13:52'),
(11, 1, 3, '2025-05-21', '2025-06-04', NULL, 0, '2025-05-21 10:18:00', '2025-05-21 10:18:00'),
(12, 1, 5, '2025-05-21', '2025-06-04', NULL, 0, '2025-05-21 10:31:17', '2025-05-21 10:31:17'),
(13, 1, 4, '2025-05-21', '2025-06-04', NULL, 0, '2025-05-21 11:27:39', '2025-05-21 11:27:39'),
(14, 1, 3, '2025-05-21', '2025-06-04', NULL, 0, '2025-05-21 11:44:54', '2025-05-21 11:44:54');

-- --------------------------------------------------------

--
-- Structure de la table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `historique__lectures`
--

CREATE TABLE `historique__lectures` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `livre_id` bigint(20) UNSIGNED NOT NULL,
  `date_lecture` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `livres`
--

CREATE TABLE `livres` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `titre` varchar(255) NOT NULL,
  `auteur` varchar(255) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `disponible` tinyint(1) NOT NULL DEFAULT 1,
  `quantite` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `description` varchar(255) NOT NULL DEFAULT 'Aucune description'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `livres`
--

INSERT INTO `livres` (`id`, `titre`, `auteur`, `photo`, `disponible`, `quantite`, `created_at`, `updated_at`, `description`) VALUES
(2, 'its end with us', 'Colleen Hoover', 'livres/1cYnkMke6hRF924Nq2n2Vj6Ck01ypAzEyCAxgADw.jpg', 1, 5, '2025-05-20 20:47:22', '2025-05-21 09:59:19', '\"Lily, une entrepreneure déterminée, tombe amoureuse de Ryle, un neurochirurgien charmant. Mais quand son premier amour, Atlas, réapparaît, son passé et son présent entrent en collision, la forçant à faire des choix déchirants.\"'),
(3, 'Think Fast And Slow', 'Daniel Kahneman', 'livres/d7ZBhF48g0UIwPXGWEqL7tjW1d1lEJmrWZbT1eym.jpg', 1, 3, '2025-05-20 20:56:38', '2025-05-21 11:44:54', '\"Ouvrage fondateur en psychologie comportementale démontrant comment nos choix sont influencés par deux modes de pensée : l\'automatique (rapide, émotionnel) et le réfléchi (lent, logique), avec exemples concrets sur les biais cognitifs.\"'),
(4, 'The Success Principles', 'Jack Canfield', 'livres/CRT3HZLDhysuftoNsLcTaUcXGef6iELZ9VhNLFeJ.jpg', 1, 5, '2025-05-20 20:59:00', '2025-05-21 11:27:39', '\"Les 67 principes éprouvés pour atteindre ses objectifs personnels et professionnels.\"'),
(5, 'Méditations', 'Marc Aurèle', 'livres/4zeD3OCI8ishzck6GK7gg74nyodHgNR97iz3UXGF.jpg', 1, 9, '2025-05-20 21:01:31', '2025-05-21 10:31:17', '\"Recueil de pensées stoïciennes écrit par l\'empereur romain. Conseils pratiques pour garder le contrôle de soi, accepter l\'adversité et vivre en accord avec la nature et la raison.\"'),
(7, 'Superintelligence', 'Nick Bostrom', 'livres/QIRC9eGRWJ5WlbnMKOIQ3DXOV9JgjNqeQg9mgmeO.jpg', 1, 17, '2025-05-21 13:12:44', '2025-05-21 13:12:44', 'Superintelligence explore les implications futures de l\'intelligence artificielle (IA) si elle dépasse l\'intelligence humaine. Nick Bostrom, philosophe et expert en risques existentiels.'),
(8, 'Life 3.0', 'Max Tegmark', 'livres/4v3CRc3sRY6I8ZJg61Jz9CO89oVGhtkGqp14fiLe.jpg', 1, 13, '2025-05-21 13:17:02', '2025-05-21 13:17:02', 'Une exploration fascinante des futurs possibles avec l\'IA, des scénarios optimistes aux risques existentiels, et comment façonner un avenir où humains et machines coexistent.'),
(10, 'Artificial Intelligence: A Guide for Thinking Humans', 'Melanie Mitchell', 'livres/yinok8NPTFer5MWXOszZXtQ4J1p2Im8KR95mxXm7.jpg', 1, 12, '2025-05-21 13:22:32', '2025-05-21 13:22:32', 'Une exploration lucide et accessible des capacités réelles de l\'IA, démystifiant à la fois les fantasmes médiatiques et les craintes excessives.'),
(11, 'L\'Art de la Guerre', 'Sun Tzu', 'livres/OqXL3OJrLjs1QDzWJEBaJTxpfq37It3HBvuasIht.jpg', 1, 1, '2025-05-21 13:26:07', '2025-05-21 13:26:07', 'Le plus célèbre traité de stratégie militaire au monde, dont les principes intemporels s\'appliquent aujourd\'hui aux affaires, à la politique et à la vie personnelle.'),
(12, 'Les Quatre Accords Toltèques', 'Don Miguel Ruiz', 'livres/b0R2ixNWjyDgx0Y2DaX7QXhIuaLWRUguyPNLEkm3.jpg', 1, 2, '2025-05-21 13:28:06', '2025-05-21 13:28:06', 'Un guide de sagesse ancestrale toltèque condensé en 4 principes puissants pour transformer sa vie en libérant l\'esprit des croyances limitantes.'),
(14, 'Python Crash Course', 'Eric Matthes', 'livres/zDuhOc9puePKWtVQx8Ka0g8DiztLyXJgD0k0mXY8.jpg', 1, 8, '2025-05-21 13:33:55', '2025-05-21 13:33:55', 'Le meilleur manuel pratique pour maîtriser Python en créant des projets concrets – parfait pour coder une bibliothèque digitale dès les bases.'),
(15, 'Automate the Boring Stuff with Python', 'Al Sweigart', 'livres/uuzmbJTaLY6zzxjzxgluoKW6PtNoKhsXa7IEoJX0.jpg', 1, 1, '2025-05-21 13:35:42', '2025-05-24 07:29:28', 'Le guide ultime pour utiliser Python afin d\'automatiser les tâches répétitives du quotidien – idéal pour gérer des collections numériques ou traiter des données bibliographiques.'),
(16, 'Zéro à Un', 'Peter Thiel', 'livres/eufss6VjJi8oDH1MITrQZajAZD8lLrWeWnNp4KKm.jpg', 1, 2, '2025-05-21 13:37:00', '2025-05-22 15:35:22', 'Le manifeste iconoclaste du cofondateur de PayPal qui explique pourquoi les vrais progrès viennent des startups créant des monopoles sur des innovations radicales (passer de 0 à 1), pas des copies améliorées'),
(17, 'Dune', 'Frank Herbert', 'livres/cJ4mixR5UVbQBINheOq15kelBdZMVQvat41mdj5N.jpg', 1, 1, '2025-05-21 13:41:02', '2025-05-21 13:41:02', 'Dune de Frank Herbert est un roman de science-fiction publié en 1965, souvent considéré comme l\'une des plus grandes œuvres du genre. Situé dans un futur lointain, il suit le jeune Paul Atréides'),
(18, 'description sur Start with Why', 'Simon Sinek', 'livres/7niEecVi48ewYvuFw8b8ILoC22g9iMam9TAVKV7a.jpg', 1, 2, '2025-05-21 13:44:11', '2025-05-21 13:44:11', '\"Start with Why\" de Simon Sinek explique l\'importance de commencer par le \"pourquoi\" pour inspirer et motiver, tant au niveau personnel que professionnel.'),
(19, 'Data Science for Beginners', 'Andrew Park', 'livres/9QijXTO0cTEGJ0b4P2rM62mRNSvcux1NpSVAsoQt.jpg', 1, 10, '2025-05-21 13:46:33', '2025-05-24 07:29:49', 'Ce livre propose une approche progressive, idéale pour ceux qui n\'ont aucune expérience préalable en programmation ou en analyse de données.'),
(20, 'The New Librarianship Field Guide', 'R. David Lankes', 'livres/ybInHmFh8e28zIWLNSiDcmFMpiq5YHSuXg0p98Bp.jpg', 1, 3, '2025-05-21 13:48:16', '2025-05-24 07:29:37', 'un ouvrage essentiel pour repenser le rôle des bibliothécaires dans la société contemporaine. Publié en 2016 par le MIT Press, ce guide propose une vision radicale et positive de la profession.'),
(21, 'Deep Work', 'Cal Newport', 'livres/m26NOUQnQNyfKO7FBgLOedxRLikocIx0GrGHQojZ.jpg', 1, 6, '2025-05-21 13:50:00', '2025-05-21 13:50:00', 'un ouvrage incontournable pour ceux qui cherchent à exceller dans un environnement professionnel saturé de distractions.'),
(22, 'La Semaine de 4 Heures', 'Timothy Ferriss', 'livres/y6MBvz1Se0dnLdMXo2dhJvlwlcyQr37Sb6XKbStm.jpg', 1, 3, '2025-05-21 13:51:07', '2025-05-21 13:51:07', 'un ouvrage audacieux qui propose une révision radicale du modèle traditionnel de travail.'),
(23, 'Human Compatible', 'Stuart Russell', 'livres/pqHqyrSLyXJeO9rQerdQEPW8LcwiKBEPnobV4ZpV.jpg', 1, 2, '2025-05-21 13:54:36', '2025-05-21 13:54:36', 'un ouvrage majeur de l\'informaticien Stuart Russell, publié en 2019. Dans ce livre, Russell explore les enjeux éthiques'),
(24, 'Rebooting AI', 'Gary Marcus', 'livres/vcpjEgoKXnIezj71Y2hhCGN3c7VWF8UwCtDWbAGI.jpg', 1, 5, '2025-05-21 13:56:29', '2025-05-23 22:18:21', 'un ouvrage de Gary Marcus et Ernest Davis, publié en 2019, qui offre une analyse critique de l\'état actuel de l\'intelligence artificielle (IA)');

-- --------------------------------------------------------

--
-- Structure de la table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_05_09_202738_create_livres_table', 1),
(5, '2025_05_09_203013_create_emprunts_table', 1),
(6, '2025_05_13_102614_create_avis_table', 1),
(7, '2025_05_13_102824_create_historique__lectures_table', 1),
(8, '2025_05_20_112158_make_description_required_in_livres_table', 2),
(9, '2025_05_20_114332_add_default_description_to_livres_table', 2),
(10, '2025_05_20_115628_update_disponible_default_in_livres_table', 2),
(11, '2025_05_20_120413_modify_date_avis_in_avis_table', 2),
(12, '2025_05_20_121527_add_niveau_and_site_to_users_table', 2),
(13, '2025_05_20_183333_add_site_and_niveau_to_users_table', 3),
(14, '2025_05_20_183655_add_site_and_niveau_and_photo_to_users_table', 3);

-- --------------------------------------------------------

--
-- Structure de la table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'etudiant',
  `niveau` varchar(255) DEFAULT NULL,
  `site` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `type`, `niveau`, `site`, `remember_token`, `created_at`, `updated_at`, `photo`) VALUES
(1, 'ahmed', 'ahmedm3eaych@gmail.com', NULL, '$2y$12$vmf8DTkFy1YfkeOtFBgOhuoht.5HXH88MT1legcvfpOS.xTGwmj7G', 'etudiant', '5GE', '2mars', NULL, '2025-05-20 18:00:40', '2025-05-20 18:00:40', 'users/tptPgpVd0lHkLDnb6pfniSVGBpMzXDTkb44WrAKk.jpg'),
(2, 'ikram', 'attikram@gmail.com', NULL, '$2y$12$PExZPJHe8RdtCjnwMBWaE.dZJwLBRSamXp1mnUQJV10kbEqXppnfO', 'admin', NULL, NULL, NULL, '2025-05-20 18:03:07', '2025-05-20 18:03:07', NULL),
(3, 'salma salimi', 'salmasalimi@gmail.com', NULL, '$2y$12$/Rlg1zB2SvNYIKjX1yqCyedZphpiL9yM2g6pBfp01rrDOmtvtrbEW', 'etudiant', NULL, NULL, NULL, '2025-05-20 21:05:28', '2025-05-20 21:05:28', NULL),
(5, 'adam', 'adamadmin@gmail.com', NULL, '$2y$12$Pf5Tga3RtG7Krrd.aCvbJ.obSL3sRUYit3vWc/HTPFafzQgpOZD6q', 'admin', NULL, NULL, NULL, '2025-05-23 10:02:27', '2025-05-23 10:02:27', NULL);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `avis`
--
ALTER TABLE `avis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `avis_user_id_foreign` (`user_id`),
  ADD KEY `avis_livre_id_foreign` (`livre_id`);

--
-- Index pour la table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Index pour la table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Index pour la table `emprunts`
--
ALTER TABLE `emprunts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `emprunts_user_id_foreign` (`user_id`),
  ADD KEY `emprunts_livre_id_foreign` (`livre_id`);

--
-- Index pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Index pour la table `historique__lectures`
--
ALTER TABLE `historique__lectures`
  ADD PRIMARY KEY (`id`),
  ADD KEY `historique__lectures_user_id_foreign` (`user_id`),
  ADD KEY `historique__lectures_livre_id_foreign` (`livre_id`);

--
-- Index pour la table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Index pour la table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `livres`
--
ALTER TABLE `livres`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Index pour la table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `avis`
--
ALTER TABLE `avis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `emprunts`
--
ALTER TABLE `emprunts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `historique__lectures`
--
ALTER TABLE `historique__lectures`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `livres`
--
ALTER TABLE `livres`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT pour la table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `avis`
--
ALTER TABLE `avis`
  ADD CONSTRAINT `avis_livre_id_foreign` FOREIGN KEY (`livre_id`) REFERENCES `livres` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `avis_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `emprunts`
--
ALTER TABLE `emprunts`
  ADD CONSTRAINT `emprunts_livre_id_foreign` FOREIGN KEY (`livre_id`) REFERENCES `livres` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `emprunts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `historique__lectures`
--
ALTER TABLE `historique__lectures`
  ADD CONSTRAINT `historique__lectures_livre_id_foreign` FOREIGN KEY (`livre_id`) REFERENCES `livres` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `historique__lectures_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
