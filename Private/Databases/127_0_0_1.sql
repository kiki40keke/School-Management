 -- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 15 mai 2023 à 19:51
-- Version du serveur : 10.4.27-MariaDB
-- Version de PHP : 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `blog`
--
CREATE DATABASE IF NOT EXISTS `blog` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `blog`;

-- --------------------------------------------------------

--
-- Structure de la table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `author` varchar(255) NOT NULL,
  `comment` text NOT NULL,
  `comment_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `comments`
--

INSERT INTO `comments` (`id`, `post_id`, `author`, `comment`, `comment_date`) VALUES
(1, 1, 'Mathieu', 'Preum\'s', '2022-03-03 13:00:42'),
(2, 1, 'Sam', 'Quelqu\'un a un avis là-dessus ? Je ne sais pas quoi en penser.', '2022-03-03 13:01:42'),
(3, 1, 'kiki', 'lele', '2023-01-18 18:01:56'),
(4, 1, 'mara', 'i am comment', '2023-01-20 09:31:18'),
(5, 2, 'lolo', 'En plus d’une excellente formation, vous bénéficierez d’un stage et emploi assurés par AREP qui favorisera votre intégration au marché du travail', '2023-03-03 21:30:44');

-- --------------------------------------------------------

--
-- Structure de la table `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `creation_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `posts`
--

INSERT INTO `posts` (`id`, `title`, `content`, `creation_date`) VALUES
(1, 'Bienvenue sur le blog de l\'AVBN !', 'Je vous souhaite à toutes et à tous la bienvenue sur le blog qui parlera de... l\'Association de VolleyBall de Nuelly !', '2022-02-17 16:28:41'),
(2, 'L\'AVBN à la conquête du monde !', 'C\'est officiel, le club a annoncé à la radio hier soir \"J\'ai l\'intention de conquérir le monde !\".\r\nIl a en outre précisé que le monde serait à sa botte en moins de temps qu\'il n\'en fallait pour dire \"Association de VolleyBall de Nuelly\". Pas dur, ceci dit entre nous...', '2022-02-17 16:28:42');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- Base de données : `ecoleeta`
--
CREATE DATABASE IF NOT EXISTS `ecoleeta` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `ecoleeta`;

-- --------------------------------------------------------

--
-- Structure de la table `about`
--

CREATE TABLE `about` (
  `id_eta` varchar(100) NOT NULL,
  `mission` text DEFAULT NULL,
  `objective` text DEFAULT NULL,
  `vision` text DEFAULT NULL,
  `presentation` text DEFAULT NULL,
  `philosophy` text DEFAULT NULL,
  `image_presentation` text DEFAULT NULL,
  `image_philosophie` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `account_student`
--

CREATE TABLE `account_student` (
  `id_account_student` int(11) NOT NULL,
  `id_affiliation_student` int(11) DEFAULT NULL,
  `payment_student` decimal(10,2) DEFAULT NULL,
  `payment_note` varchar(300) DEFAULT NULL,
  `registration_date_payment` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `admission_request`
--

CREATE TABLE `admission_request` (
  `id_admission_request` int(11) NOT NULL,
  `first_name_admission_request` varchar(80) DEFAULT NULL,
  `last_name_admission_request` varchar(80) DEFAULT NULL,
  `sexe_admission_request` enum('Masculin','Féminin','Non Binaire') DEFAULT NULL,
  `tel_admission_request` varchar(40) DEFAULT NULL,
  `email_admission_request` varchar(80) DEFAULT NULL,
  `address_admission_request` varchar(300) DEFAULT NULL,
  `city_admission_request` int(11) DEFAULT NULL,
  `already_student` enum('probable','non') DEFAULT NULL,
  `registration_date_admission_request` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `admnistration`
--

CREATE TABLE `admnistration` (
  `id_admin` varchar(100) NOT NULL,
  `id_emp` varchar(60) DEFAULT NULL,
  `role_admin` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `affiliation_course`
--

CREATE TABLE `affiliation_course` (
  `id_affiliate` int(11) NOT NULL,
  `id_teacher` varchar(60) DEFAULT NULL,
  `id_course` int(11) DEFAULT NULL,
  `id_group_session` int(11) DEFAULT NULL,
  `hourly_rate` int(11) DEFAULT NULL,
  `registration_date_affiliate` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `affiliation_student`
--

CREATE TABLE `affiliation_student` (
  `id_affiliation_student` int(11) NOT NULL,
  `id_student` varchar(60) DEFAULT NULL,
  `id_group_session` int(11) DEFAULT NULL,
  `id_program` varchar(50) DEFAULT NULL,
  `enabled_student` bit(1) DEFAULT NULL,
  `registration_date_affiliation` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `awards`
--

CREATE TABLE `awards` (
  `id_awards` int(11) NOT NULL,
  `id_course` int(11) DEFAULT NULL,
  `id_group_session` int(11) DEFAULT NULL,
  `registration_date_awards` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `block_student`
--

CREATE TABLE `block_student` (
  `id_block_student` int(11) NOT NULL,
  `id_affiliation_student` int(11) DEFAULT NULL,
  `notice_block_student` varchar(255) DEFAULT NULL,
  `registration_date_unlock_student` datetime DEFAULT NULL,
  `registration_date_block_student` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `classroom`
--

CREATE TABLE `classroom` (
  `id_classroom` int(11) NOT NULL,
  `name_classroom` varchar(255) DEFAULT NULL,
  `registration_date_classroom` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `commune`
--

CREATE TABLE `commune` (
  `id_commune` int(11) NOT NULL,
  `nom_commune` varchar(50) DEFAULT NULL,
  `id_departement` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `contact`
--

CREATE TABLE `contact` (
  `id_eta` varchar(100) DEFAULT NULL,
  `adress` varchar(300) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `segond_phone` varchar(20) DEFAULT NULL,
  `email_domain` varchar(150) DEFAULT NULL,
  `email_gmail` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `country_visited`
--

CREATE TABLE `country_visited` (
  `id_country` int(11) NOT NULL,
  `country` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `course`
--

CREATE TABLE `course` (
  `id_course` int(11) NOT NULL,
  `id_session_program` int(11) DEFAULT NULL,
  `name_course` varchar(100) DEFAULT NULL,
  `registration_date_course` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `departement`
--

CREATE TABLE `departement` (
  `id_departement` int(11) NOT NULL,
  `nom_departement` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `employee`
--

CREATE TABLE `employee` (
  `id_emp` varchar(60) NOT NULL,
  `id_person` int(11) DEFAULT NULL,
  `function_emp` varchar(120) DEFAULT NULL,
  `description_emp` text DEFAULT NULL,
  `url_cv_emp` text DEFAULT NULL,
  `statut_emp` bit(1) DEFAULT NULL,
  `picture_emp` text DEFAULT NULL,
  `registration_date_emp` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `evaluation`
--

CREATE TABLE `evaluation` (
  `id_evaluation` int(11) NOT NULL,
  `id_awards` int(11) DEFAULT NULL,
  `type_evaluation` enum('intra','final') DEFAULT NULL,
  `type_activite` enum('examen','devoir') DEFAULT NULL,
  `coefficient` int(11) DEFAULT NULL,
  `registration_date_evaluation` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `fee_program`
--

CREATE TABLE `fee_program` (
  `id_fee_program` int(11) NOT NULL,
  `id_program` varchar(50) DEFAULT NULL,
  `id_session_promo` int(11) DEFAULT NULL,
  `registration_fee` decimal(10,2) DEFAULT NULL,
  `entrance_fee` decimal(10,2) DEFAULT NULL,
  `enabled_month_fee` enum('oui','non') DEFAULT NULL,
  `session_or_month_fee` decimal(10,2) DEFAULT NULL,
  `total_fee_program` decimal(10,2) DEFAULT NULL,
  `details_fee_program` varchar(255) DEFAULT NULL,
  `registration_date_fee_program` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `galery`
--

CREATE TABLE `galery` (
  `id_picture_galery` int(11) NOT NULL,
  `title_picture_galery` varchar(100) DEFAULT NULL,
  `short_description_picture_galery` varchar(255) DEFAULT NULL,
  `picture_galery` text DEFAULT NULL,
  `registration_date_picture_galery` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `group_session`
--

CREATE TABLE `group_session` (
  `id_group_session` int(11) NOT NULL,
  `id_session_promo` int(11) DEFAULT NULL,
  `id_vacation` int(11) DEFAULT NULL,
  `group_session_number` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `personn`
--

CREATE TABLE `personn` (
  `id_person` int(11) NOT NULL,
  `nif_or_cin_person` varchar(60) DEFAULT NULL,
  `first_name_person` varchar(60) DEFAULT NULL,
  `last_name_person` varchar(60) DEFAULT NULL,
  `sexe_person` enum('Masculin','Féminin','Non Binaire') DEFAULT NULL,
  `civil_status_person` enum('Célibataire','Marié(e)','Divorcé(e)','Veuf/veuve','Union libre','Ne pas préciser') DEFAULT NULL,
  `blood_type_person` enum('A+','A-','B+','B-','AB+','AB-','O+','O-','Inconnu') DEFAULT NULL,
  `tel_person` varchar(40) DEFAULT NULL,
  `segond_tel_person` varchar(40) DEFAULT NULL,
  `email_person` varchar(80) DEFAULT NULL,
  `address_person` varchar(300) DEFAULT NULL,
  `city_person` int(11) DEFAULT NULL,
  `tel_ref_person` varchar(40) DEFAULT NULL,
  `place_of_birth_person` int(11) DEFAULT NULL,
  `date_of_birth_person` date DEFAULT NULL,
  `valid_passport_person` bit(1) DEFAULT NULL,
  `registration_date_person` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `program`
--

CREATE TABLE `program` (
  `id_program` varchar(50) NOT NULL,
  `id_program_duration` int(11) DEFAULT NULL,
  `id_program_type` int(11) DEFAULT NULL,
  `name_program` varchar(150) DEFAULT NULL,
  `profile_program` text DEFAULT NULL,
  `description_program` text DEFAULT NULL,
  `course_grid_program` text DEFAULT NULL,
  `picture_program` text DEFAULT NULL,
  `seo_program` text DEFAULT NULL,
  `statut_program` bit(1) DEFAULT NULL,
  `registration_date_program` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `program_duration`
--

CREATE TABLE `program_duration` (
  `id_program_duration` int(11) NOT NULL,
  `range_program_duration` int(11) DEFAULT NULL,
  `registration_date_program_duration` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `program_type`
--

CREATE TABLE `program_type` (
  `id_program_type` int(11) NOT NULL,
  `title_program_type` varchar(100) DEFAULT NULL,
  `registration_date_program_type` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `rating`
--

CREATE TABLE `rating` (
  `id_rating` int(11) NOT NULL,
  `id_evaluation` int(11) DEFAULT NULL,
  `id_student` varchar(60) DEFAULT NULL,
  `value_rating` decimal(3,2) DEFAULT NULL,
  `registration_date_rating` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `schedule`
--

CREATE TABLE `schedule` (
  `id_schedule` int(11) NOT NULL,
  `id_affiliate` int(11) DEFAULT NULL,
  `id_classroom` int(11) DEFAULT NULL,
  `day_of_week` enum('Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche') DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `range_time` int(11) DEFAULT NULL,
  `registration_date_schedule` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `select_country`
--

CREATE TABLE `select_country` (
  `id_select_country` int(11) NOT NULL,
  `id_country` int(11) DEFAULT NULL,
  `id_person` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `session_program`
--

CREATE TABLE `session_program` (
  `id_session_program` int(11) NOT NULL,
  `id_program` varchar(50) DEFAULT NULL,
  `number_session_program` int(11) DEFAULT NULL,
  `registration_date_session_program` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `session_promotion`
--

CREATE TABLE `session_promotion` (
  `id_session_promo` int(11) NOT NULL,
  `start_session` date DEFAULT NULL,
  `registration_date_session` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `socialmedia`
--

CREATE TABLE `socialmedia` (
  `id_eta` varchar(100) DEFAULT NULL,
  `facebook` varchar(200) DEFAULT NULL,
  `instagram` varchar(200) DEFAULT NULL,
  `twitter` varchar(200) DEFAULT NULL,
  `linkedin` varchar(200) DEFAULT NULL,
  `youtube` varchar(200) DEFAULT NULL,
  `github` varchar(200) DEFAULT NULL,
  `vimeo` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `student`
--

CREATE TABLE `student` (
  `id_student` varchar(60) NOT NULL,
  `id_person` int(11) DEFAULT NULL,
  `study_level_student` enum('Diplôme d''études secondaires','Certificat d''études professionnelles (CEP)','Diplôme d''études professionnelles (DEP)','Bachelor''s Degree (Licence)','Maîtrise (Master''s)','Doctorat (PhD)') DEFAULT NULL,
  `last_school_student` varchar(255) DEFAULT NULL,
  `statut_student` bit(1) DEFAULT NULL,
  `picture_student` text DEFAULT NULL,
  `registration_date_student` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `teacher`
--

CREATE TABLE `teacher` (
  `id_teacher` varchar(60) NOT NULL,
  `id_person` int(11) DEFAULT NULL,
  `description_teacher` text DEFAULT NULL,
  `url_cv_teacher` text DEFAULT NULL,
  `picture_teacher` text DEFAULT NULL,
  `statut_teacher` tinyint(1) DEFAULT NULL,
  `registration_date_teacher` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `testimonial`
--

CREATE TABLE `testimonial` (
  `id_testimonial` int(11) NOT NULL,
  `name_testimonial` varchar(150) DEFAULT NULL,
  `profession_testimonial` varchar(100) DEFAULT NULL,
  `description_testimonial` varchar(300) DEFAULT NULL,
  `image_testimonial` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `user_employee`
--

CREATE TABLE `user_employee` (
  `id_user_emp` int(11) NOT NULL,
  `id_emp` varchar(60) DEFAULT NULL,
  `password_user_emp` varchar(20) DEFAULT NULL,
  `statut_user_emp` bit(1) DEFAULT NULL,
  `registration_date_user_emp` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `user_student`
--

CREATE TABLE `user_student` (
  `id_user_student` int(11) NOT NULL,
  `id_student` varchar(60) DEFAULT NULL,
  `password_user_student` varchar(20) DEFAULT NULL,
  `statut_user_student` bit(1) DEFAULT NULL,
  `registration_date_user_student` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `vacation`
--

CREATE TABLE `vacation` (
  `id_vacation` int(11) NOT NULL,
  `name_vaction` enum('Matin','Median','Soir','Week-end') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`id_eta`);

--
-- Index pour la table `account_student`
--
ALTER TABLE `account_student`
  ADD PRIMARY KEY (`id_account_student`),
  ADD KEY `fk_account_student_affiliation_student` (`id_affiliation_student`);

--
-- Index pour la table `admission_request`
--
ALTER TABLE `admission_request`
  ADD PRIMARY KEY (`id_admission_request`),
  ADD KEY `fk_admission_request_commune` (`city_admission_request`);

--
-- Index pour la table `admnistration`
--
ALTER TABLE `admnistration`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `id_emp` (`id_emp`),
  ADD KEY `role_admin` (`role_admin`);

--
-- Index pour la table `affiliation_course`
--
ALTER TABLE `affiliation_course`
  ADD PRIMARY KEY (`id_affiliate`),
  ADD KEY `fk_affiliation_course_group_session` (`id_group_session`),
  ADD KEY `fk_affiliation_course_cours` (`id_course`),
  ADD KEY `fk_affiliation_course_teacher` (`id_teacher`);

--
-- Index pour la table `affiliation_student`
--
ALTER TABLE `affiliation_student`
  ADD PRIMARY KEY (`id_affiliation_student`),
  ADD KEY `fk_aff_etud` (`id_student`),
  ADD KEY `fk_aff_group` (`id_group_session`),
  ADD KEY `fk_aff_prog` (`id_program`);

--
-- Index pour la table `awards`
--
ALTER TABLE `awards`
  ADD PRIMARY KEY (`id_awards`),
  ADD KEY `fk_awards_group_session` (`id_group_session`),
  ADD KEY `fk_awards_course` (`id_course`);

--
-- Index pour la table `block_student`
--
ALTER TABLE `block_student`
  ADD PRIMARY KEY (`id_block_student`),
  ADD KEY `fk_block_student_affiliation_student` (`id_affiliation_student`);

--
-- Index pour la table `classroom`
--
ALTER TABLE `classroom`
  ADD PRIMARY KEY (`id_classroom`);

--
-- Index pour la table `commune`
--
ALTER TABLE `commune`
  ADD PRIMARY KEY (`id_commune`),
  ADD KEY `id_departement` (`id_departement`);

--
-- Index pour la table `contact`
--
ALTER TABLE `contact`
  ADD KEY `fk_about_contact` (`id_eta`);

--
-- Index pour la table `country_visited`
--
ALTER TABLE `country_visited`
  ADD PRIMARY KEY (`id_country`);

--
-- Index pour la table `course`
--
ALTER TABLE `course`
  ADD PRIMARY KEY (`id_course`),
  ADD KEY `fk_course_session_program` (`id_session_program`);

--
-- Index pour la table `departement`
--
ALTER TABLE `departement`
  ADD PRIMARY KEY (`id_departement`);

--
-- Index pour la table `employee`
--
ALTER TABLE `employee`
  ADD PRIMARY KEY (`id_emp`),
  ADD UNIQUE KEY `id_person` (`id_person`),
  ADD KEY `id_person_2` (`id_person`);

--
-- Index pour la table `evaluation`
--
ALTER TABLE `evaluation`
  ADD PRIMARY KEY (`id_evaluation`),
  ADD KEY `fk_awards_evaluation` (`id_awards`);

--
-- Index pour la table `fee_program`
--
ALTER TABLE `fee_program`
  ADD PRIMARY KEY (`id_fee_program`),
  ADD KEY `fk_fee_program_program` (`id_program`),
  ADD KEY `fk_fee_program_session_promotion` (`id_session_promo`);

--
-- Index pour la table `galery`
--
ALTER TABLE `galery`
  ADD PRIMARY KEY (`id_picture_galery`);

--
-- Index pour la table `group_session`
--
ALTER TABLE `group_session`
  ADD PRIMARY KEY (`id_group_session`),
  ADD KEY `fk_session_promotion_group_session` (`id_session_promo`),
  ADD KEY `fk_vacation_group_session` (`id_vacation`);

--
-- Index pour la table `personn`
--
ALTER TABLE `personn`
  ADD PRIMARY KEY (`id_person`),
  ADD UNIQUE KEY `nif_or_cin_person` (`nif_or_cin_person`),
  ADD UNIQUE KEY `email_person` (`email_person`),
  ADD KEY `fk_personn_commune` (`city_person`),
  ADD KEY `fk_personn_commune_palce` (`place_of_birth_person`),
  ADD KEY `nif_or_cin_person_2` (`nif_or_cin_person`),
  ADD KEY `email_person_2` (`email_person`);

--
-- Index pour la table `program`
--
ALTER TABLE `program`
  ADD PRIMARY KEY (`id_program`),
  ADD UNIQUE KEY `name_program` (`name_program`),
  ADD KEY `name_program_2` (`name_program`),
  ADD KEY `fk_for_dur` (`id_program_duration`),
  ADD KEY `fk_for_typ` (`id_program_type`);

--
-- Index pour la table `program_duration`
--
ALTER TABLE `program_duration`
  ADD PRIMARY KEY (`id_program_duration`),
  ADD UNIQUE KEY `range_program_duration` (`range_program_duration`),
  ADD KEY `range_program_duration_2` (`range_program_duration`);

--
-- Index pour la table `program_type`
--
ALTER TABLE `program_type`
  ADD PRIMARY KEY (`id_program_type`),
  ADD UNIQUE KEY `title_program_type` (`title_program_type`),
  ADD KEY `title_program_type_2` (`title_program_type`);

--
-- Index pour la table `rating`
--
ALTER TABLE `rating`
  ADD PRIMARY KEY (`id_rating`),
  ADD KEY `fk_rating_evaluation` (`id_evaluation`),
  ADD KEY `fk_rating_student` (`id_student`);

--
-- Index pour la table `schedule`
--
ALTER TABLE `schedule`
  ADD PRIMARY KEY (`id_schedule`),
  ADD KEY `fk_schedule_classroom` (`id_classroom`),
  ADD KEY `fk_affiliation_course_classroom` (`id_affiliate`);

--
-- Index pour la table `select_country`
--
ALTER TABLE `select_country`
  ADD PRIMARY KEY (`id_select_country`),
  ADD KEY `fk_select_country_country_visited` (`id_country`),
  ADD KEY `fk_select_country_personn` (`id_person`);

--
-- Index pour la table `session_program`
--
ALTER TABLE `session_program`
  ADD PRIMARY KEY (`id_session_program`),
  ADD KEY `fk_session_program_program` (`id_program`);

--
-- Index pour la table `session_promotion`
--
ALTER TABLE `session_promotion`
  ADD PRIMARY KEY (`id_session_promo`),
  ADD UNIQUE KEY `start_session` (`start_session`),
  ADD KEY `start_session_2` (`start_session`);

--
-- Index pour la table `socialmedia`
--
ALTER TABLE `socialmedia`
  ADD KEY `fk_about_socialmedia` (`id_eta`);

--
-- Index pour la table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`id_student`),
  ADD UNIQUE KEY `id_person` (`id_person`),
  ADD KEY `id_person_2` (`id_person`);

--
-- Index pour la table `teacher`
--
ALTER TABLE `teacher`
  ADD PRIMARY KEY (`id_teacher`),
  ADD UNIQUE KEY `id_person` (`id_person`),
  ADD KEY `id_person_2` (`id_person`);

--
-- Index pour la table `testimonial`
--
ALTER TABLE `testimonial`
  ADD PRIMARY KEY (`id_testimonial`);

--
-- Index pour la table `user_employee`
--
ALTER TABLE `user_employee`
  ADD PRIMARY KEY (`id_user_emp`),
  ADD KEY `fk_emp_user_employee` (`id_emp`);

--
-- Index pour la table `user_student`
--
ALTER TABLE `user_student`
  ADD PRIMARY KEY (`id_user_student`),
  ADD KEY `fk_user_student_etud` (`id_student`);

--
-- Index pour la table `vacation`
--
ALTER TABLE `vacation`
  ADD PRIMARY KEY (`id_vacation`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `account_student`
--
ALTER TABLE `account_student`
  MODIFY `id_account_student` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `admission_request`
--
ALTER TABLE `admission_request`
  MODIFY `id_admission_request` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `affiliation_course`
--
ALTER TABLE `affiliation_course`
  MODIFY `id_affiliate` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `affiliation_student`
--
ALTER TABLE `affiliation_student`
  MODIFY `id_affiliation_student` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `awards`
--
ALTER TABLE `awards`
  MODIFY `id_awards` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `block_student`
--
ALTER TABLE `block_student`
  MODIFY `id_block_student` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `classroom`
--
ALTER TABLE `classroom`
  MODIFY `id_classroom` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `country_visited`
--
ALTER TABLE `country_visited`
  MODIFY `id_country` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `course`
--
ALTER TABLE `course`
  MODIFY `id_course` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `evaluation`
--
ALTER TABLE `evaluation`
  MODIFY `id_evaluation` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `fee_program`
--
ALTER TABLE `fee_program`
  MODIFY `id_fee_program` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `galery`
--
ALTER TABLE `galery`
  MODIFY `id_picture_galery` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `group_session`
--
ALTER TABLE `group_session`
  MODIFY `id_group_session` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `personn`
--
ALTER TABLE `personn`
  MODIFY `id_person` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `program_duration`
--
ALTER TABLE `program_duration`
  MODIFY `id_program_duration` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `program_type`
--
ALTER TABLE `program_type`
  MODIFY `id_program_type` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `rating`
--
ALTER TABLE `rating`
  MODIFY `id_rating` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `schedule`
--
ALTER TABLE `schedule`
  MODIFY `id_schedule` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `select_country`
--
ALTER TABLE `select_country`
  MODIFY `id_select_country` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `session_program`
--
ALTER TABLE `session_program`
  MODIFY `id_session_program` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `session_promotion`
--
ALTER TABLE `session_promotion`
  MODIFY `id_session_promo` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `testimonial`
--
ALTER TABLE `testimonial`
  MODIFY `id_testimonial` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `user_employee`
--
ALTER TABLE `user_employee`
  MODIFY `id_user_emp` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `user_student`
--
ALTER TABLE `user_student`
  MODIFY `id_user_student` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `vacation`
--
ALTER TABLE `vacation`
  MODIFY `id_vacation` int(11) NOT NULL AUTO_INCREMENT;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `account_student`
--
ALTER TABLE `account_student`
  ADD CONSTRAINT `fk_account_student_affiliation_student` FOREIGN KEY (`id_affiliation_student`) REFERENCES `affiliation_student` (`id_affiliation_student`);

--
-- Contraintes pour la table `admission_request`
--
ALTER TABLE `admission_request`
  ADD CONSTRAINT `fk_admission_request_commune` FOREIGN KEY (`city_admission_request`) REFERENCES `commune` (`id_commune`);

--
-- Contraintes pour la table `admnistration`
--
ALTER TABLE `admnistration`
  ADD CONSTRAINT `fk_emp_adm` FOREIGN KEY (`id_emp`) REFERENCES `employee` (`id_emp`);

--
-- Contraintes pour la table `affiliation_course`
--
ALTER TABLE `affiliation_course`
  ADD CONSTRAINT `fk_affiliation_course_cours` FOREIGN KEY (`id_course`) REFERENCES `course` (`id_course`),
  ADD CONSTRAINT `fk_affiliation_course_group_session` FOREIGN KEY (`id_group_session`) REFERENCES `group_session` (`id_group_session`),
  ADD CONSTRAINT `fk_affiliation_course_teacher` FOREIGN KEY (`id_teacher`) REFERENCES `teacher` (`id_teacher`);

--
-- Contraintes pour la table `affiliation_student`
--
ALTER TABLE `affiliation_student`
  ADD CONSTRAINT `fk_aff_etud` FOREIGN KEY (`id_student`) REFERENCES `student` (`id_student`),
  ADD CONSTRAINT `fk_aff_group` FOREIGN KEY (`id_group_session`) REFERENCES `group_session` (`id_group_session`),
  ADD CONSTRAINT `fk_aff_prog` FOREIGN KEY (`id_program`) REFERENCES `program` (`id_program`);

--
-- Contraintes pour la table `awards`
--
ALTER TABLE `awards`
  ADD CONSTRAINT `fk_awards_course` FOREIGN KEY (`id_course`) REFERENCES `course` (`id_course`),
  ADD CONSTRAINT `fk_awards_group_session` FOREIGN KEY (`id_group_session`) REFERENCES `group_session` (`id_group_session`);

--
-- Contraintes pour la table `block_student`
--
ALTER TABLE `block_student`
  ADD CONSTRAINT `fk_block_student_affiliation_student` FOREIGN KEY (`id_affiliation_student`) REFERENCES `affiliation_student` (`id_affiliation_student`);

--
-- Contraintes pour la table `commune`
--
ALTER TABLE `commune`
  ADD CONSTRAINT `commune_ibfk_1` FOREIGN KEY (`id_departement`) REFERENCES `departement` (`id_departement`);

--
-- Contraintes pour la table `contact`
--
ALTER TABLE `contact`
  ADD CONSTRAINT `fk_about_contact` FOREIGN KEY (`id_eta`) REFERENCES `about` (`id_eta`);

--
-- Contraintes pour la table `course`
--
ALTER TABLE `course`
  ADD CONSTRAINT `fk_course_session_program` FOREIGN KEY (`id_session_program`) REFERENCES `session_program` (`id_session_program`);

--
-- Contraintes pour la table `employee`
--
ALTER TABLE `employee`
  ADD CONSTRAINT `fk_per_emp` FOREIGN KEY (`id_person`) REFERENCES `personn` (`id_person`);

--
-- Contraintes pour la table `evaluation`
--
ALTER TABLE `evaluation`
  ADD CONSTRAINT `fk_awards_evaluation` FOREIGN KEY (`id_awards`) REFERENCES `awards` (`id_awards`);

--
-- Contraintes pour la table `fee_program`
--
ALTER TABLE `fee_program`
  ADD CONSTRAINT `fk_fee_program_program` FOREIGN KEY (`id_program`) REFERENCES `program` (`id_program`),
  ADD CONSTRAINT `fk_fee_program_session_promotion` FOREIGN KEY (`id_session_promo`) REFERENCES `session_promotion` (`id_session_promo`);

--
-- Contraintes pour la table `group_session`
--
ALTER TABLE `group_session`
  ADD CONSTRAINT `fk_session_promotion_group_session` FOREIGN KEY (`id_session_promo`) REFERENCES `session_promotion` (`id_session_promo`),
  ADD CONSTRAINT `fk_vacation_group_session` FOREIGN KEY (`id_vacation`) REFERENCES `vacation` (`id_vacation`);

--
-- Contraintes pour la table `personn`
--
ALTER TABLE `personn`
  ADD CONSTRAINT `fk_personn_commune` FOREIGN KEY (`city_person`) REFERENCES `commune` (`id_commune`),
  ADD CONSTRAINT `fk_personn_commune_palce` FOREIGN KEY (`place_of_birth_person`) REFERENCES `commune` (`id_commune`);

--
-- Contraintes pour la table `program`
--
ALTER TABLE `program`
  ADD CONSTRAINT `fk_for_dur` FOREIGN KEY (`id_program_duration`) REFERENCES `program_duration` (`id_program_duration`),
  ADD CONSTRAINT `fk_for_typ` FOREIGN KEY (`id_program_type`) REFERENCES `program_type` (`id_program_type`);

--
-- Contraintes pour la table `rating`
--
ALTER TABLE `rating`
  ADD CONSTRAINT `fk_rating_evaluation` FOREIGN KEY (`id_evaluation`) REFERENCES `evaluation` (`id_evaluation`),
  ADD CONSTRAINT `fk_rating_student` FOREIGN KEY (`id_student`) REFERENCES `student` (`id_student`);

--
-- Contraintes pour la table `schedule`
--
ALTER TABLE `schedule`
  ADD CONSTRAINT `fk_affiliation_course_classroom` FOREIGN KEY (`id_affiliate`) REFERENCES `affiliation_course` (`id_affiliate`),
  ADD CONSTRAINT `fk_schedule_classroom` FOREIGN KEY (`id_classroom`) REFERENCES `classroom` (`id_classroom`);

--
-- Contraintes pour la table `select_country`
--
ALTER TABLE `select_country`
  ADD CONSTRAINT `fk_select_country_country_visited` FOREIGN KEY (`id_country`) REFERENCES `country_visited` (`id_country`),
  ADD CONSTRAINT `fk_select_country_personn` FOREIGN KEY (`id_person`) REFERENCES `personn` (`id_person`);

--
-- Contraintes pour la table `session_program`
--
ALTER TABLE `session_program`
  ADD CONSTRAINT `fk_session_program_program` FOREIGN KEY (`id_program`) REFERENCES `program` (`id_program`);

--
-- Contraintes pour la table `socialmedia`
--
ALTER TABLE `socialmedia`
  ADD CONSTRAINT `fk_about_socialmedia` FOREIGN KEY (`id_eta`) REFERENCES `about` (`id_eta`);

--
-- Contraintes pour la table `student`
--
ALTER TABLE `student`
  ADD CONSTRAINT `fk_etud_per` FOREIGN KEY (`id_person`) REFERENCES `personn` (`id_person`);

--
-- Contraintes pour la table `teacher`
--
ALTER TABLE `teacher`
  ADD CONSTRAINT `fk_person_teacher` FOREIGN KEY (`id_person`) REFERENCES `personn` (`id_person`);

--
-- Contraintes pour la table `user_employee`
--
ALTER TABLE `user_employee`
  ADD CONSTRAINT `fk_emp_user_employee` FOREIGN KEY (`id_emp`) REFERENCES `employee` (`id_emp`);

--
-- Contraintes pour la table `user_student`
--
ALTER TABLE `user_student`
  ADD CONSTRAINT `fk_user_student_etud` FOREIGN KEY (`id_student`) REFERENCES `student` (`id_student`);
--
-- Base de données : `ecommerce`
--
CREATE DATABASE IF NOT EXISTS `ecommerce` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `ecommerce`;

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

CREATE TABLE `categories` (
  `idcategories` int(11) NOT NULL,
  `idgenre` int(11) DEFAULT NULL,
  `catalog` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`idcategories`, `idgenre`, `catalog`) VALUES
(1, 1, 'T-shirt'),
(2, 1, 'Robes'),
(3, 1, 'Legging'),
(4, 1, 'Chemises de nuit'),
(5, 1, 'lingerie'),
(8, 1, 'jupe'),
(9, 1, 'Jeans'),
(10, 1, 'maillot de bain'),
(11, 2, 'T-shirt'),
(12, 2, 'Short'),
(13, 2, 'Jogging'),
(14, 2, 'Survetement'),
(15, 2, 'Sousvetement'),
(17, 2, 'Chemises'),
(18, 2, 'Costume'),
(19, 2, 'Jeans'),
(20, 1, 'Combinaison');

-- --------------------------------------------------------

--
-- Structure de la table `client`
--

CREATE TABLE `client` (
  `IdClient` varchar(20) NOT NULL,
  `NomComplet` varchar(40) DEFAULT NULL,
  `Email` varchar(80) DEFAULT NULL,
  `Username` varchar(30) DEFAULT NULL,
  `Password` varchar(20) DEFAULT NULL,
  `DateCreation` varchar(40) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `client`
--

INSERT INTO `client` (`IdClient`, `NomComplet`, `Email`, `Username`, `Password`, `DateCreation`) VALUES
('Client-1071', 'Pierre Jean Samuel', 'Pierre.jnsamuel@yahoo.fr', 'Sam', '12345', '21/02/2022 16:01:38'),
('Client-2600', 'Laguerre kelly Kensky', 'laguerrekelly.k@gmail.com', 'kiki40', 'kiki41', '10/22/2021 7:45:28 AM'),
('Client-269', 'Joseph Stravinshi', 'JosephStravinshi@gmail.com', 'Vinshi', 'vin120', '10/28/2021 1:14:11 PM'),
('Client-4833', 'Pierre Jean Samuel', 'Pierre.jnsamuel@yahoo.fr', 'Sam', '12345', '21/02/2022 16:01:38'),
('Client-607', 'Alabre Steeven', 'AlabreSteeven@gmail.com', 'steeve', 'ala123', '10/28/2021 1:15:23 PM'),
('Client-919', 'Jean Mara', 'JeanMara@gmail.com', 'Mara', 'mama', '10/30/2021 1:02:44 PM');

-- --------------------------------------------------------

--
-- Structure de la table `couleurselectionner`
--

CREATE TABLE `couleurselectionner` (
  `idproduit` varchar(20) DEFAULT NULL,
  `couleur` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `couleurselectionner`
--

INSERT INTO `couleurselectionner` (`idproduit`, `couleur`) VALUES
('Produit-6750', 'Rouge'),
('Produit-6750', 'Blanc'),
('Produit-6750', 'Jaune'),
('Produit-6750', 'Noir'),
('Produit-7437', 'Bleu'),
('Produit-7437', 'Blanc'),
('Produit-7437', 'Jaune'),
('Produit-7437', 'Noir'),
('Produit-4039', 'Bleu'),
('Produit-4039', 'Marron'),
('Produit-4039', 'Jaune'),
('Produit-4039', 'Noir'),
('Produit-9978', 'Bleu'),
('Produit-9978', 'Blanc'),
('Produit-9978', 'Marron'),
('Produit-9978', 'Jaune'),
('Produit-9978', 'Noir'),
('Produit-9978', 'Mauve'),
('Produit-8944', 'Bleu'),
('Produit-8944', 'Blanc'),
('Produit-8944', 'Marron'),
('Produit-8944', 'Jaune'),
('Produit-8944', 'Noir'),
('Produit-8944', 'Mauve'),
('Produit-9810', 'Bleu'),
('Produit-9810', 'Rouge'),
('Produit-9810', 'Blanc'),
('Produit-9810', 'Marron'),
('Produit-9810', 'Jaune'),
('Produit-9810', 'Noir'),
('Produit-9810', 'Mauve'),
('Produit-9810', 'Rose'),
('Produit-9810', 'Gris'),
('Produit-9810', 'Creme'),
('Produit-3859', 'Bleu'),
('Produit-3859', 'Rouge'),
('Produit-3859', 'Blanc'),
('Produit-3859', 'Marron'),
('Produit-3859', 'Jaune'),
('Produit-3859', 'Noir'),
('Produit-3859', 'Mauve'),
('Produit-3859', 'Rose'),
('Produit-3859', 'Gris'),
('Produit-3859', 'Creme'),
('Produit-4025', 'Bleu'),
('Produit-4025', 'Rouge'),
('Produit-4025', 'Blanc'),
('Produit-4025', 'Marron'),
('Produit-4025', 'Jaune'),
('Produit-4025', 'Noir'),
('Produit-4025', 'Mauve'),
('Produit-4025', 'Rose'),
('Produit-4025', 'Gris'),
('Produit-4025', 'Creme'),
('Produit-3469', 'Blanc'),
('Produit-3469', 'Marron'),
('Produit-3469', 'Jaune'),
('Produit-3469', 'Noir'),
('Produit-3469', 'Mauve'),
('Produit-3469', 'Gris'),
('Produit-3469', 'Creme'),
('Produit-463', 'Blanc'),
('Produit-463', 'Marron'),
('Produit-463', 'Jaune'),
('Produit-463', 'Noir'),
('Produit-463', 'Mauve'),
('Produit-463', 'Gris'),
('Produit-463', 'Creme'),
('Produit-453', 'Blanc'),
('Produit-453', 'Marron'),
('Produit-453', 'Jaune'),
('Produit-453', 'Noir'),
('Produit-453', 'Mauve'),
('Produit-453', 'Gris'),
('Produit-453', 'Creme'),
('Produit-2310', 'Blanc'),
('Produit-2310', 'Marron'),
('Produit-2310', 'Jaune'),
('Produit-2310', 'Noir'),
('Produit-2310', 'Mauve'),
('Produit-2310', 'Gris'),
('Produit-2310', 'Creme'),
('Produit-4453', 'Blanc'),
('Produit-4453', 'Marron'),
('Produit-4453', 'Jaune'),
('Produit-4453', 'Noir'),
('Produit-4453', 'Mauve'),
('Produit-4453', 'Gris'),
('Produit-4453', 'Creme'),
('Produit-5667', 'Bleu'),
('Produit-5667', 'Blanc'),
('Produit-5667', 'Marron'),
('Produit-5667', 'Noir'),
('Produit-5667', 'Gris'),
('Produit-8636', 'Bleu'),
('Produit-8636', 'Blanc'),
('Produit-8636', 'Marron'),
('Produit-8636', 'Noir'),
('Produit-8636', 'Gris'),
('Produit-6784', 'Bleu'),
('Produit-6784', 'Blanc'),
('Produit-6784', 'Marron'),
('Produit-6784', 'Noir'),
('Produit-6784', 'Gris'),
('Produit-4615', 'Bleu'),
('Produit-4615', 'Blanc'),
('Produit-4615', 'Marron'),
('Produit-4615', 'Noir'),
('Produit-4615', 'Gris'),
('Produit-2241', 'Bleu'),
('Produit-2241', 'Blanc'),
('Produit-2241', 'Marron'),
('Produit-2241', 'Noir'),
('Produit-2241', 'Gris'),
('Produit-5633', 'Bleu'),
('Produit-5633', 'Rouge'),
('Produit-5633', 'Blanc'),
('Produit-5633', 'Marron'),
('Produit-5633', 'Jaune'),
('Produit-5633', 'Noir'),
('Produit-5633', 'Mauve'),
('Produit-5633', 'Gris'),
('Produit-651', 'Bleu'),
('Produit-651', 'Rouge'),
('Produit-651', 'Blanc'),
('Produit-651', 'Marron'),
('Produit-651', 'Jaune'),
('Produit-651', 'Noir'),
('Produit-651', 'Mauve'),
('Produit-651', 'Gris'),
('Produit-4099', 'Bleu'),
('Produit-4099', 'Rouge'),
('Produit-4099', 'Blanc'),
('Produit-4099', 'Marron'),
('Produit-4099', 'Jaune'),
('Produit-4099', 'Noir'),
('Produit-4099', 'Mauve'),
('Produit-4099', 'Gris'),
('Produit-7373', 'Bleu'),
('Produit-7373', 'Rouge'),
('Produit-7373', 'Blanc'),
('Produit-7373', 'Marron'),
('Produit-7373', 'Jaune'),
('Produit-7373', 'Noir'),
('Produit-7373', 'Mauve'),
('Produit-7373', 'Gris'),
('Produit-3090', 'Bleu'),
('Produit-3090', 'Rouge'),
('Produit-3090', 'Blanc'),
('Produit-3090', 'Marron'),
('Produit-3090', 'Jaune'),
('Produit-3090', 'Noir'),
('Produit-3090', 'Mauve'),
('Produit-3090', 'Gris'),
('Produit-6126', 'Bleu'),
('Produit-6126', 'Rouge'),
('Produit-6126', 'Blanc'),
('Produit-6126', 'Marron'),
('Produit-6126', 'Jaune'),
('Produit-6126', 'Noir'),
('Produit-6126', 'Mauve'),
('Produit-6126', 'Rose'),
('Produit-6126', 'Gris'),
('Produit-6126', 'Creme'),
('Produit-5604', 'Bleu'),
('Produit-5604', 'Rouge'),
('Produit-5604', 'Blanc'),
('Produit-5604', 'Marron'),
('Produit-5604', 'Jaune'),
('Produit-5604', 'Noir'),
('Produit-5604', 'Mauve'),
('Produit-5604', 'Rose'),
('Produit-5604', 'Gris'),
('Produit-5604', 'Creme'),
('Produit-5802', 'Bleu'),
('Produit-5802', 'Rouge'),
('Produit-5802', 'Blanc'),
('Produit-5802', 'Marron'),
('Produit-5802', 'Jaune'),
('Produit-5802', 'Noir'),
('Produit-5802', 'Mauve'),
('Produit-5802', 'Rose'),
('Produit-5802', 'Gris'),
('Produit-5802', 'Creme'),
('Produit-2250', 'Bleu'),
('Produit-2250', 'Rouge'),
('Produit-2250', 'Blanc'),
('Produit-2250', 'Marron'),
('Produit-2250', 'Jaune'),
('Produit-2250', 'Noir'),
('Produit-2250', 'Mauve'),
('Produit-2250', 'Rose'),
('Produit-2250', 'Gris'),
('Produit-2250', 'Creme'),
('Produit-1270', 'Bleu'),
('Produit-1270', 'Rouge'),
('Produit-1270', 'Blanc'),
('Produit-1270', 'Marron'),
('Produit-1270', 'Jaune'),
('Produit-1270', 'Noir'),
('Produit-1270', 'Mauve'),
('Produit-1270', 'Rose'),
('Produit-1270', 'Gris'),
('Produit-1270', 'Creme'),
('Produit-9325', 'Bleu'),
('Produit-9325', 'Blanc'),
('Produit-9325', 'Marron'),
('Produit-9325', 'Jaune'),
('Produit-9325', 'Noir'),
('Produit-9325', 'Mauve'),
('Produit-9325', 'Gris'),
('Produit-9325', 'Creme'),
('Produit-4823', 'Bleu'),
('Produit-4823', 'Blanc'),
('Produit-4823', 'Marron'),
('Produit-4823', 'Jaune'),
('Produit-4823', 'Noir'),
('Produit-4823', 'Mauve'),
('Produit-4823', 'Gris'),
('Produit-4823', 'Creme'),
('Produit-7148', 'Bleu'),
('Produit-7148', 'Blanc'),
('Produit-7148', 'Marron'),
('Produit-7148', 'Jaune'),
('Produit-7148', 'Noir'),
('Produit-7148', 'Mauve'),
('Produit-7148', 'Gris'),
('Produit-7148', 'Creme'),
('Produit-7259', 'Bleu'),
('Produit-7259', 'Blanc'),
('Produit-7259', 'Marron'),
('Produit-7259', 'Jaune'),
('Produit-7259', 'Noir'),
('Produit-7259', 'Mauve'),
('Produit-7259', 'Gris'),
('Produit-7259', 'Creme'),
('Produit-9267', 'Bleu'),
('Produit-9267', 'Blanc'),
('Produit-9267', 'Marron'),
('Produit-9267', 'Noir'),
('Produit-9267', 'Mauve'),
('Produit-9267', 'Gris'),
('Produit-1003', 'Bleu'),
('Produit-1003', 'Blanc'),
('Produit-1003', 'Marron'),
('Produit-1003', 'Noir'),
('Produit-1003', 'Mauve'),
('Produit-1003', 'Gris'),
('Produit-7613', 'Bleu'),
('Produit-7613', 'Blanc'),
('Produit-7613', 'Marron'),
('Produit-7613', 'Noir'),
('Produit-7613', 'Mauve'),
('Produit-7613', 'Gris'),
('Produit-7887', 'Bleu'),
('Produit-7887', 'Blanc'),
('Produit-7887', 'Marron'),
('Produit-7887', 'Noir'),
('Produit-7887', 'Mauve'),
('Produit-7887', 'Gris'),
('Produit-2513', 'Bleu'),
('Produit-2513', 'Blanc'),
('Produit-2513', 'Marron'),
('Produit-2513', 'Noir'),
('Produit-2513', 'Mauve'),
('Produit-2513', 'Gris'),
('Produit-4272', 'Bleu'),
('Produit-4272', 'Blanc'),
('Produit-4272', 'Marron'),
('Produit-4272', 'Jaune'),
('Produit-4272', 'Noir'),
('Produit-4272', 'Mauve'),
('Produit-4272', 'Rose'),
('Produit-4272', 'Gris'),
('Produit-1734', 'Bleu'),
('Produit-1734', 'Blanc'),
('Produit-1734', 'Marron'),
('Produit-1734', 'Jaune'),
('Produit-1734', 'Noir'),
('Produit-1734', 'Mauve'),
('Produit-1734', 'Rose'),
('Produit-1734', 'Gris'),
('Produit-5694', 'Bleu'),
('Produit-5694', 'Blanc'),
('Produit-5694', 'Marron'),
('Produit-5694', 'Jaune'),
('Produit-5694', 'Noir'),
('Produit-5694', 'Mauve'),
('Produit-5694', 'Rose'),
('Produit-5694', 'Gris'),
('Produit-3526', 'Bleu'),
('Produit-3526', 'Blanc'),
('Produit-3526', 'Marron'),
('Produit-3526', 'Jaune'),
('Produit-3526', 'Noir'),
('Produit-3526', 'Mauve'),
('Produit-3526', 'Rose'),
('Produit-3526', 'Gris'),
('Produit-1064', 'Bleu'),
('Produit-1064', 'Blanc'),
('Produit-1064', 'Marron'),
('Produit-1064', 'Jaune'),
('Produit-1064', 'Noir'),
('Produit-1064', 'Mauve'),
('Produit-1064', 'Rose'),
('Produit-1064', 'Gris'),
('Produit-9861', 'Rouge'),
('Produit-9861', 'Blanc'),
('Produit-9861', 'Noir'),
('Produit-9861', 'Mauve'),
('Produit-9861', 'Rose'),
('Produit-9861', 'Creme'),
('Produit-3123', 'Rouge'),
('Produit-3123', 'Blanc'),
('Produit-3123', 'Noir'),
('Produit-3123', 'Mauve'),
('Produit-3123', 'Rose'),
('Produit-3123', 'Creme'),
('Produit-4968', 'Rouge'),
('Produit-4968', 'Blanc'),
('Produit-4968', 'Noir'),
('Produit-4968', 'Mauve'),
('Produit-4968', 'Rose'),
('Produit-4968', 'Creme'),
('Produit-5094', 'Bleu'),
('Produit-5094', 'Rouge'),
('Produit-5094', 'Blanc'),
('Produit-5094', 'Noir'),
('Produit-5094', 'Mauve'),
('Produit-5094', 'Rose'),
('Produit-5094', 'Creme'),
('Produit-6699', 'Bleu'),
('Produit-6699', 'Rouge'),
('Produit-6699', 'Blanc'),
('Produit-6699', 'Noir'),
('Produit-6699', 'Mauve'),
('Produit-6699', 'Rose'),
('Produit-6699', 'Creme'),
('Produit-5170', 'Bleu'),
('Produit-5170', 'Rouge'),
('Produit-5170', 'Blanc'),
('Produit-5170', 'Jaune'),
('Produit-5170', 'Noir'),
('Produit-5170', 'Mauve'),
('Produit-5170', 'Rose'),
('Produit-2194', 'Bleu'),
('Produit-2194', 'Rouge'),
('Produit-2194', 'Blanc'),
('Produit-2194', 'Jaune'),
('Produit-2194', 'Noir'),
('Produit-2194', 'Mauve'),
('Produit-2194', 'Rose'),
('Produit-2076', 'Bleu'),
('Produit-2076', 'Rouge'),
('Produit-2076', 'Blanc'),
('Produit-2076', 'Jaune'),
('Produit-2076', 'Noir'),
('Produit-2076', 'Mauve'),
('Produit-2076', 'Rose'),
('Produit-9761', 'Bleu'),
('Produit-9761', 'Rouge'),
('Produit-9761', 'Blanc'),
('Produit-9761', 'Jaune'),
('Produit-9761', 'Noir'),
('Produit-9761', 'Mauve'),
('Produit-9761', 'Rose'),
('Produit-6021', 'Bleu'),
('Produit-6021', 'Rouge'),
('Produit-6021', 'Blanc'),
('Produit-6021', 'Jaune'),
('Produit-6021', 'Noir'),
('Produit-6021', 'Mauve'),
('Produit-6021', 'Rose'),
('Produit-9665', 'Bleu'),
('Produit-9665', 'Rouge'),
('Produit-9665', 'Blanc'),
('Produit-9665', 'Jaune'),
('Produit-9665', 'Noir'),
('Produit-9665', 'Mauve'),
('Produit-9665', 'Rose'),
('Produit-7529', 'Bleu'),
('Produit-7529', 'Rouge'),
('Produit-7529', 'Blanc'),
('Produit-7529', 'Jaune'),
('Produit-7529', 'Noir'),
('Produit-7529', 'Mauve'),
('Produit-7529', 'Rose'),
('Produit-9602', 'Bleu'),
('Produit-9602', 'Rouge'),
('Produit-9602', 'Blanc'),
('Produit-9602', 'Jaune'),
('Produit-9602', 'Noir'),
('Produit-9602', 'Mauve'),
('Produit-9602', 'Rose'),
('Produit-4207', 'Bleu'),
('Produit-4207', 'Rouge'),
('Produit-4207', 'Blanc'),
('Produit-4207', 'Jaune'),
('Produit-4207', 'Noir'),
('Produit-4207', 'Mauve'),
('Produit-4207', 'Rose'),
('Produit-7041', 'Bleu'),
('Produit-7041', 'Rouge'),
('Produit-7041', 'Blanc'),
('Produit-7041', 'Noir'),
('Produit-7041', 'Mauve'),
('Produit-7041', 'Rose'),
('Produit-3781', 'Bleu'),
('Produit-3781', 'Rouge'),
('Produit-3781', 'Blanc'),
('Produit-3781', 'Noir'),
('Produit-3781', 'Mauve'),
('Produit-3781', 'Rose'),
('Produit-4110', 'Bleu'),
('Produit-4110', 'Rouge'),
('Produit-4110', 'Blanc'),
('Produit-4110', 'Noir'),
('Produit-4110', 'Mauve'),
('Produit-4110', 'Rose'),
('Produit-3261', 'Bleu'),
('Produit-3261', 'Rouge'),
('Produit-3261', 'Blanc'),
('Produit-3261', 'Noir'),
('Produit-3261', 'Mauve'),
('Produit-3261', 'Rose'),
('Produit-8430', 'Bleu'),
('Produit-8430', 'Rouge'),
('Produit-8430', 'Blanc'),
('Produit-8430', 'Noir'),
('Produit-8430', 'Mauve'),
('Produit-8430', 'Rose'),
('Produit-8430', 'Creme'),
('Produit-995', 'Bleu'),
('Produit-995', 'Rouge'),
('Produit-995', 'Blanc'),
('Produit-995', 'Noir'),
('Produit-995', 'Mauve'),
('Produit-995', 'Rose'),
('Produit-995', 'Creme'),
('Produit-8444', 'Bleu'),
('Produit-8444', 'Rouge'),
('Produit-8444', 'Blanc'),
('Produit-8444', 'Noir'),
('Produit-8444', 'Mauve'),
('Produit-8444', 'Rose'),
('Produit-8444', 'Creme'),
('Produit-8849', 'Bleu'),
('Produit-8849', 'Rouge'),
('Produit-8849', 'Blanc'),
('Produit-8849', 'Noir'),
('Produit-8849', 'Mauve'),
('Produit-8849', 'Rose'),
('Produit-8849', 'Creme'),
('Produit-8490', 'Bleu'),
('Produit-8490', 'Rouge'),
('Produit-8490', 'Blanc'),
('Produit-8490', 'Noir'),
('Produit-8490', 'Mauve'),
('Produit-8490', 'Rose'),
('Produit-8490', 'Creme'),
('Produit-6627', 'Rouge'),
('Produit-6627', 'Blanc'),
('Produit-6627', 'Noir'),
('Produit-6627', 'Mauve'),
('Produit-6627', 'Rose'),
('Produit-6627', 'Gris'),
('Produit-5364', 'Rouge'),
('Produit-5364', 'Blanc'),
('Produit-5364', 'Noir'),
('Produit-5364', 'Mauve'),
('Produit-5364', 'Rose'),
('Produit-5364', 'Gris'),
('Produit-7306', 'Rouge'),
('Produit-7306', 'Blanc'),
('Produit-7306', 'Noir'),
('Produit-7306', 'Mauve'),
('Produit-7306', 'Rose'),
('Produit-7306', 'Gris'),
('Produit-9565', 'Rouge'),
('Produit-9565', 'Blanc'),
('Produit-9565', 'Noir'),
('Produit-9565', 'Mauve'),
('Produit-9565', 'Rose'),
('Produit-9565', 'Gris'),
('Produit-8661', 'Bleu'),
('Produit-8661', 'Rouge'),
('Produit-8661', 'Blanc'),
('Produit-8661', 'Jaune'),
('Produit-8661', 'Mauve'),
('Produit-8661', 'Rose'),
('Produit-8661', 'Gris'),
('Produit-7365', 'Bleu'),
('Produit-7365', 'Rouge'),
('Produit-7365', 'Blanc'),
('Produit-7365', 'Jaune'),
('Produit-7365', 'Mauve'),
('Produit-7365', 'Rose'),
('Produit-7365', 'Gris'),
('Produit-387', 'Bleu'),
('Produit-387', 'Rouge'),
('Produit-387', 'Blanc'),
('Produit-387', 'Jaune'),
('Produit-387', 'Mauve'),
('Produit-387', 'Rose'),
('Produit-387', 'Gris'),
('Produit-6474', 'Bleu'),
('Produit-6474', 'Rouge'),
('Produit-6474', 'Blanc'),
('Produit-6474', 'Jaune'),
('Produit-6474', 'Mauve'),
('Produit-6474', 'Rose'),
('Produit-6474', 'Gris'),
('Produit-3368', 'Bleu'),
('Produit-3368', 'Rouge'),
('Produit-3368', 'Blanc'),
('Produit-3368', 'Jaune'),
('Produit-3368', 'Mauve'),
('Produit-3368', 'Rose'),
('Produit-3368', 'Gris'),
('Produit-6656', 'Bleu'),
('Produit-6656', 'Blanc'),
('Produit-6656', 'Marron'),
('Produit-6656', 'Noir'),
('Produit-6656', 'Rose'),
('Produit-6646', 'Bleu'),
('Produit-6646', 'Blanc'),
('Produit-6646', 'Marron'),
('Produit-6646', 'Noir'),
('Produit-6646', 'Rose'),
('Produit-3529', 'Bleu'),
('Produit-3529', 'Blanc'),
('Produit-3529', 'Marron'),
('Produit-3529', 'Noir'),
('Produit-3529', 'Rose'),
('Produit-7870', 'Bleu'),
('Produit-7870', 'Blanc'),
('Produit-7870', 'Marron'),
('Produit-7870', 'Noir'),
('Produit-7870', 'Rose'),
('Produit-5767', 'Bleu'),
('Produit-5767', 'Blanc'),
('Produit-5767', 'Marron'),
('Produit-5767', 'Noir'),
('Produit-5767', 'Rose'),
('Produit-192', 'Bleu'),
('Produit-192', 'Rouge'),
('Produit-192', 'Blanc'),
('Produit-192', 'Noir'),
('Produit-192', 'Mauve'),
('Produit-192', 'Rose'),
('Produit-8687', 'Bleu'),
('Produit-8687', 'Rouge'),
('Produit-8687', 'Blanc'),
('Produit-8687', 'Marron'),
('Produit-8687', 'Noir'),
('Produit-6957', 'Rouge'),
('Produit-6957', 'Blanc'),
('Produit-6957', 'Gris'),
('Produit-6957', 'Creme');

-- --------------------------------------------------------

--
-- Structure de la table `livraison`
--

CREATE TABLE `livraison` (
  `idlivraison` varchar(40) NOT NULL,
  `idreservation` varchar(30) DEFAULT NULL,
  `nom` varchar(30) DEFAULT NULL,
  `nif` varchar(30) DEFAULT NULL,
  `datelivraison` varchar(90) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `livraison`
--

INSERT INTO `livraison` (`idlivraison`, `idreservation`, `nom`, `nif`, `datelivraison`) VALUES
('livrai-443816', 'reser-35404', 'kii', '6665454', '21/02/2022 16:35:37'),
('livrai-463393', 'reser-41779', 'Laguerre Kelly', '777383838', '17/02/2022 15:56:40'),
('livrai-674561', 'reser-52163', 'gerna', '123345', '21/02/2022 16:41:55'),
('livrai-738658', 'reser-12145', '', '', '');

-- --------------------------------------------------------

--
-- Structure de la table `paiement`
--

CREATE TABLE `paiement` (
  `idpaiement` varchar(30) NOT NULL,
  `idreservation` varchar(30) DEFAULT NULL,
  `nomcarte` varchar(30) DEFAULT NULL,
  `numcarte` varchar(30) DEFAULT NULL,
  `cvc` varchar(30) DEFAULT NULL,
  `datecarte` varchar(50) DEFAULT NULL,
  `datepaiement` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `paiement`
--

INSERT INTO `paiement` (`idpaiement`, `idreservation`, `nomcarte`, `numcarte`, `cvc`, `datecarte`, `datepaiement`) VALUES
('paie-1950', 'reser-41779', 'kiki', '83838', '838383', '2022-07', '17/02/2022 15:54:04'),
('paie-4470', 'reser-35404', 'Sam', '123456', '123', '2022-05', '21/02/2022 16:03:50');

-- --------------------------------------------------------

--
-- Structure de la table `paiementuti`
--

CREATE TABLE `paiementuti` (
  `idpaiementuti` varchar(30) NOT NULL,
  `idreservation` varchar(30) DEFAULT NULL,
  `nom` varchar(30) DEFAULT NULL,
  `nif` varchar(30) DEFAULT NULL,
  `datepaiement` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `paiementuti`
--

INSERT INTO `paiementuti` (`idpaiementuti`, `idreservation`, `nom`, `nif`, `datepaiement`) VALUES
('paieuti-5782', 'reser-12145', 'jjdjjd', '777272772', '17/02/2022 15:55:52'),
('paieuti-8729', 'reser-52163', 'gerna', '123345', '21/02/2022 16:40:12');

-- --------------------------------------------------------

--
-- Structure de la table `panier`
--

CREATE TABLE `panier` (
  `Idpanier` varchar(30) NOT NULL,
  `IdClient` varchar(20) DEFAULT NULL,
  `idproduit` varchar(20) DEFAULT NULL,
  `taills` varchar(30) DEFAULT NULL,
  `couleurs` varchar(30) DEFAULT NULL,
  `quantite` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `panier`
--

INSERT INTO `panier` (`Idpanier`, `IdClient`, `idproduit`, `taills`, `couleurs`, `quantite`) VALUES
('Pan-2615133', 'Client-607', 'Produit-4272', 'Large', 'Jaune', 8),
('Pan-3643582', 'Client-607', 'Produit-7437', 'Medium', 'Blanc', 3),
('Pan-3697953', 'Client-607', 'Produit-4823', 'Medium', 'Jaune', 3),
('Pan-6124803', 'Client-269', 'Produit-2310', 'Large', 'Gris', 7),
('Pan-7110540', 'Client-2600', 'Produit-453', 'Medium', 'Marron', 3),
('Pan-7339347', 'Client-269', 'Produit-463', 'Medium', 'Marron', 3),
('Pan-7681598', 'Client-269', 'Produit-6021', 'Large', 'Bleu', 6),
('Pan-8191402', 'Client-2600', 'Produit-453', 'Medium', 'Marron', 3);

-- --------------------------------------------------------

--
-- Structure de la table `produit`
--

CREATE TABLE `produit` (
  `idproduit` varchar(20) NOT NULL,
  `libelle` varchar(130) DEFAULT NULL,
  `genre` varchar(35) DEFAULT NULL,
  `catalog` varchar(50) DEFAULT NULL,
  `url` varchar(150) DEFAULT NULL,
  `prix` float DEFAULT NULL,
  `description` varchar(500) DEFAULT NULL,
  `dateenredistrement` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `produit`
--

INSERT INTO `produit` (`idproduit`, `libelle`, `genre`, `catalog`, `url`, `prix`, `description`, `dateenredistrement`) VALUES
('Produit-1003', 'Jeans', 'Homme', 'Jeans', '~/Image/je2.jpg', 186, 'Pantalon jeans pour garcon avec belle allure', '10/22/2021 8:24:22 AM'),
('Produit-1064', 'maillot ', 'Femme', 'T-shirt', '~/Image/tshrit5.jpg', 85, 'des vêtements de tous les jours de haute qualité et durables sur lesquels vous pouvez compter. Notre gamme de vêtements pour femmes comprend des chandails en cachemire, des vestes en polaire et en dunte, et plus encore, y compris des options de taille plus. Notre taille constante élimine les conjectures des achats, et chaque pièce est mise à l’épreuve pour maintenir les normes les plus élevées en matière de qualité et de confort.', '10/22/2021 8:27:38 AM'),
('Produit-1270', 'Chemise', 'Homme', 'Chemises', '~/Image/chemhom5.jpg', 221, 'Chemise pour garcon avec belle allure', '10/22/2021 8:19:57 AM'),
('Produit-1734', 'maillot ', 'Femme', 'T-shirt', '~/Image/tshrit2.jpg', 85, 'des vêtements de tous les jours de haute qualité et durables sur lesquels vous pouvez compter. Notre gamme de vêtements pour femmes comprend des chandails en cachemire, des vestes en polaire et en dunte, et plus encore, y compris des options de taille plus. Notre taille constante élimine les conjectures des achats, et chaque pièce est mise à l’épreuve pour maintenir les normes les plus élevées en matière de qualité et de confort.', '10/22/2021 8:26:55 AM'),
('Produit-192', 'Chemise de nuit', 'Femme', 'Chemises de nuit', '~/Image/bootstrap-women-ware5.jpg', 90, 'Cette chemise de nuit en satin chemise col V est l’une des lingeries les plus populaires et classiques d’Avidlove. Le tissu doux touche comme le lisse soyeux, très doux et confortable à porter.\nLe style A-line, les bonnets en dentelle pure, les sangles entrecroisées réglables, un dos bas et un design ourlet court sont classiques et peuvent inspirer un flirt sensuel et votre vraie beauté.', '10/22/2021 8:36:35 AM'),
('Produit-2076', 'Legging', 'Femme', 'Legging', '~/Image/leg3.jpg', 82, 'pantalon de yoga flare pour femmes pantalon capri pantalon cargo femme\nFermeture du cordon de serrage\nCe pantalon Lounge confort en polyester+coton. Se sent doux et léger contre la peau. Ce pantalon est façonné à la taille et lâche à l’ouverture de la jambe, regard affaissé.', '10/22/2021 8:31:13 AM'),
('Produit-2194', 'Legging', 'Femme', 'Legging', '~/Image/leg2.jpg', 82, 'Ces leggings de yoga légers, solides, camouflage, léopard, tie dye et motifs amusants apporteront des couleurs dans votre vie. Conçu avec un matériau doux et sans tracas qui s’adapte comme une seconde peau - parfait pour le yoga, l’entraînement, la salle de sport et se prélasser dans la maison.\n\nIls ne sont pas à l’épreuve de la vue et du squat, et la poche s’adapte au smartphone 6 « , iPhone plus, galaxy s9 + avec de la place à revendre.', '10/22/2021 8:31:04 AM'),
('Produit-2241', 'Jogging', 'Homme', 'Survetement', '~/Image/suv5.jpg', 195, 'Matériel de qualité supérieure. Fait de 100% polyester. Le tissu ultra doux et le côté intérieur en polaire vous offrent un confort optimal.', '10/22/2021 8:14:48 AM'),
('Produit-2250', 'Chemise', 'Homme', 'Chemises', '~/Image/chemhom4.jpg', 221, 'Chemise pour garcon avec belle allure', '10/22/2021 8:19:43 AM'),
('Produit-2310', 'Jogging', 'Homme', 'Jogging', '~/Image/jog4.jpg', 135, 'Ces pantalons de piste pour hommes ont des rayures audacieuses à 3 bandes sur la jambe et un badge adidas de sport sur la hanche pour vous aider à vous démarquer. Les fermetures à glissière de cheville facilitent leur encaissage ou leur enlever sur vos baskets, et les poches zippées avant peuvent contenir vos essentiels.', '10/22/2021 8:11:27 AM'),
('Produit-2513', 'Jeans', 'Homme', 'Jeans', '~/Image/je5.jpg', 186, 'Pantalon jeans pour garcon avec belle allure', '10/22/2021 8:24:58 AM'),
('Produit-3090', 'Sousvetement', 'Homme', 'Sousvetement', '~/Image/sv5.jpg', 195, 'Sousvetement pour garcon coton 100%', '10/22/2021 8:17:12 AM'),
('Produit-3123', 'Robe', 'Femme', 'Robes', '~/Image/robe2.jpg', 85, 'Vous donnant un espace confortable, ce qui vous permet de passer une bonne nuit et un temps confortable à l’intérieur. Hotouch Robe Kimono Courte Femme convient à de nombreuses occasions. Complément parfait à votre routine matinale, plans de soirée détendus, pour la fête de la douche, du cadeau de la Saint-Valentin pour femme, robe de demoiselle d’honneur, fête de poule, matin de mariage, douche nuptiale, jour de spa, cadeau d’anniversaire pour elle', '10/22/2021 8:28:41 AM'),
('Produit-3261', 'Chemise de nuit', 'Femme', 'Chemises de nuit', '~/Image/bootstrap-women-ware1.jpg', 98, 'Cette chemise de nuit en satin chemise col V est l’une des lingeries les plus populaires et classiques d’Avidlove. Le tissu doux touche comme le lisse soyeux, très doux et confortable à porter.\nLe style A-line, les bonnets en dentelle pure, les sangles entrecroisées réglables, un dos bas et un design ourlet court sont classiques et peuvent inspirer un flirt sensuel et votre vraie beauté.', '10/22/2021 8:37:07 AM'),
('Produit-3368', 'Maillot de Bain', 'Femme', 'maillot de bain', '~/Image/mb5.jpg', 93, ' maillot de bain une pièce avec la forme la plus douce sur la plage, avec une technologie de contrôle avancée, un rembourrage aux contours légers et un évitement allover qui écume chaque courbe. Ce maillot de bain pin up une pièce ajoutera une touche de charme à votre garde-robe. Une sélection et un design minutieux vous rendront à l’aise, élégant et sexy', '10/22/2021 8:43:17 AM'),
('Produit-3469', 'Jogging', 'Homme', 'Jogging', '~/Image/jog1.jpg', 135, 'Ces pantalons de piste pour hommes ont des rayures audacieuses à 3 bandes sur la jambe et un badge adidas de sport sur la hanche pour vous aider à vous démarquer. Les fermetures à glissière de cheville facilitent leur encaissage ou leur enlever sur vos baskets, et les poches zippées avant peuvent contenir vos essentiels.', '10/22/2021 8:10:30 AM'),
('Produit-3526', 'maillot ', 'Femme', 'T-shirt', '~/Image/tshrit4.jpg', 85, 'des vêtements de tous les jours de haute qualité et durables sur lesquels vous pouvez compter. Notre gamme de vêtements pour femmes comprend des chandails en cachemire, des vestes en polaire et en dunte, et plus encore, y compris des options de taille plus. Notre taille constante élimine les conjectures des achats, et chaque pièce est mise à l’épreuve pour maintenir les normes les plus élevées en matière de qualité et de confort.', '10/22/2021 8:27:18 AM'),
('Produit-3529', 'Combinaison', 'Femme', 'Combinaison', '~/Image/comb3.jpg', 356, 'Femme Sexy tres Combinees ', '10/22/2021 8:48:02 AM'),
('Produit-3781', 'Chemise de nuit', 'Femme', 'Chemises de nuit', '~/Image/bootstrap-women-ware3.jpg', 98, 'Cette chemise de nuit en satin chemise col V est l’une des lingeries les plus populaires et classiques d’Avidlove. Le tissu doux touche comme le lisse soyeux, très doux et confortable à porter.\nLe style A-line, les bonnets en dentelle pure, les sangles entrecroisées réglables, un dos bas et un design ourlet court sont classiques et peuvent inspirer un flirt sensuel et votre vraie beauté.', '10/22/2021 8:36:50 AM'),
('Produit-3859', 'Pantalon Court', 'Homme', 'Short', '~/Image/sh2.jpg', 90, 'Ce short cargo classique est construit avec des matériaux durables conçus pour un confort et une respirabilité durables. Fabriqué avec une cuisse ajustée et détendue, ce short cargo confortable se trouve à la taille naturelle et dispose d’un siège et d’une cuisse détendus.', '10/22/2021 8:09:01 AM'),
('Produit-387', 'Maillot de Bain', 'Femme', 'maillot de bain', '~/Image/mb3.jpg', 93, ' maillot de bain une pièce avec la forme la plus douce sur la plage, avec une technologie de contrôle avancée, un rembourrage aux contours légers et un évitement allover qui écume chaque courbe. Ce maillot de bain pin up une pièce ajoutera une touche de charme à votre garde-robe. Une sélection et un design minutieux vous rendront à l’aise, élégant et sexy', '10/22/2021 8:42:52 AM'),
('Produit-4025', 'Pantalon Court', 'Homme', 'Short', '~/Image/sh3.jpg', 90, 'Ce short cargo classique est construit avec des matériaux durables conçus pour un confort et une respirabilité durables. Fabriqué avec une cuisse ajustée et détendue, ce short cargo confortable se trouve à la taille naturelle et dispose d’un siège et d’une cuisse détendus.', '10/22/2021 8:09:13 AM'),
('Produit-4039', 'maillot', 'Homme', 'T-shirt', '~/Image/th3.jpg', 90, 'Le t-shirt Essential pour homme offre le confort, le style et la performance qui s’adaptent à votre mode de vie actif. Ce t-shirt est doté de notre technologie d’évacuation de l’humidité Dri-Power, d’une protection contre les odeurs pour garder le tissu frais et d’une cote UPF 30+ pour vous protéger des rayons UV nocifs. Ce tee est une garde-robe indispensable, offrant à la fois le style et le confort du coton avec les avantages de la performance.', '10/22/2021 8:01:55 AM'),
('Produit-4099', 'Sousvetement', 'Homme', 'Sousvetement', '~/Image/sv3.jpg', 195, 'Sousvetement pour garcon coton 100%', '10/22/2021 8:16:40 AM'),
('Produit-4110', 'Chemise de nuit', 'Femme', 'Chemises de nuit', '~/Image/bootstrap-women-ware2.jpg', 98, 'Cette chemise de nuit en satin chemise col V est l’une des lingeries les plus populaires et classiques d’Avidlove. Le tissu doux touche comme le lisse soyeux, très doux et confortable à porter.\nLe style A-line, les bonnets en dentelle pure, les sangles entrecroisées réglables, un dos bas et un design ourlet court sont classiques et peuvent inspirer un flirt sensuel et votre vraie beauté.', '10/22/2021 8:36:57 AM'),
('Produit-4207', 'Lingerie', 'Femme', 'lingerie', '~/Image/ling5.jpg', 67, '40% Polyamide/35% Polyester/15% Coton/10% Élasthanne\nImporté\nFermeture à crochet et à œil\nLavage à la main seulement\nTECHNOLOGIE MAGICLIFT: Une bande rembourrée soulève, forme et supporte sans fil.\nMINIMIZER: Le soutien-gorge minimise la silhouette complète réduit la taille du buste d’une tasse.\nAJUSTEMENT PERSONNALISÉ: Les sangles réglables et la fermeture à crochet et à œil avec 3 colonnes et 3 rangées augmentent avec la taille.', '10/22/2021 8:33:04 AM'),
('Produit-4272', 'maillot ', 'Femme', 'T-shirt', '~/Image/tshrit1.jpg', 85, 'des vêtements de tous les jours de haute qualité et durables sur lesquels vous pouvez compter. Notre gamme de vêtements pour femmes comprend des chandails en cachemire, des vestes en polaire et en dunte, et plus encore, y compris des options de taille plus. Notre taille constante élimine les conjectures des achats, et chaque pièce est mise à l’épreuve pour maintenir les normes les plus élevées en matière de qualité et de confort.', '10/22/2021 8:26:38 AM'),
('Produit-4453', 'Jogging', 'Homme', 'Jogging', '~/Image/jog5.jpg', 135, 'Ces pantalons de piste pour hommes ont des rayures audacieuses à 3 bandes sur la jambe et un badge adidas de sport sur la hanche pour vous aider à vous démarquer. Les fermetures à glissière de cheville facilitent leur encaissage ou leur enlever sur vos baskets, et les poches zippées avant peuvent contenir vos essentiels.', '10/22/2021 8:12:07 AM'),
('Produit-453', 'Jogging', 'Homme', 'Jogging', '~/Image/jog3.jpg', 135, 'Ces pantalons de piste pour hommes ont des rayures audacieuses à 3 bandes sur la jambe et un badge adidas de sport sur la hanche pour vous aider à vous démarquer. Les fermetures à glissière de cheville facilitent leur encaissage ou leur enlever sur vos baskets, et les poches zippées avant peuvent contenir vos essentiels.', '10/22/2021 8:11:08 AM'),
('Produit-4615', 'Jogging', 'Homme', 'Survetement', '~/Image/suv4.jpg', 195, 'Matériel de qualité supérieure. Fait de 100% polyester. Le tissu ultra doux et le côté intérieur en polaire vous offrent un confort optimal.', '10/22/2021 8:14:34 AM'),
('Produit-463', 'Jogging', 'Homme', 'Jogging', '~/Image/jog2.jpg', 135, 'Ces pantalons de piste pour hommes ont des rayures audacieuses à 3 bandes sur la jambe et un badge adidas de sport sur la hanche pour vous aider à vous démarquer. Les fermetures à glissière de cheville facilitent leur encaissage ou leur enlever sur vos baskets, et les poches zippées avant peuvent contenir vos essentiels.', '10/22/2021 8:10:56 AM'),
('Produit-4823', 'Costume', 'Homme', 'Costume', '~/Image/cos2.jpg', 678, 'Costume pour garcon avec belle allure', '10/22/2021 8:22:15 AM'),
('Produit-4968', 'Robe', 'Femme', 'Robes', '~/Image/robe4.jpg', 97, 'Vous donnant un espace confortable, ce qui vous permet de passer une bonne nuit et un temps confortable à l’intérieur. Hotouch Robe Kimono Courte Femme convient à de nombreuses occasions. Complément parfait à votre routine matinale, plans de soirée détendus, pour la fête de la douche, du cadeau de la Saint-Valentin pour femme, robe de demoiselle d’honneur, fête de poule, matin de mariage, douche nuptiale, jour de spa, cadeau d’anniversaire pour elle', '10/22/2021 8:28:56 AM'),
('Produit-5094', 'Robe', 'Femme', 'Robes', '~/Image/robe3.jpg', 97, 'Robes de mariée à manches longues pour femmes En dentelle corset A-Line pour mariée Taille Plus avec train paillettes Robes de bal de mariée', '10/22/2021 8:29:36 AM'),
('Produit-5170', 'Legging', 'Femme', 'Legging', '~/Image/leg1.jpg', 82, ' Ces leggings de yoga légers, solides, camouflage, léopard, tie dye et motifs amusants apporteront des couleurs dans votre vie. Conçu avec un matériau doux et sans tracas qui s’adapte comme une seconde peau - parfait pour le yoga, l’entraînement, la salle de sport et se prélasser dans la maison.\n\nIls ne sont pas à l’épreuve de la vue et du squat, et la poche s’adapte au smartphone 6 « , iPhone plus, galaxy s9 + avec de la place à revendre.', '10/22/2021 8:30:56 AM'),
('Produit-5364', 'Jeans Femme', 'Femme', 'Jeans', '~/Image/jeans2.jpg', 178, 'Type de coupe: Pantalon maigre Longueur: Pantalon long Type: Effilé / Carotte Sexe: Femme / Femmes / Filles Tissu: Le tissu a un peu d’étirement Style: Moderne, Mode, Décontracté, Chic Convient pour le printemps, l’hiver ou l’automne Parfait pour accompagner un pull, un haut de tunique ou un service de t-shirt:', '10/22/2021 8:40:47 AM'),
('Produit-5604', 'Chemise', 'Homme', 'Chemises', '~/Image/chemhom2.jpg', 221, 'Chemise pour garcon avec belle allure', '10/22/2021 8:19:16 AM'),
('Produit-5633', 'Sousvetement', 'Homme', 'Sousvetement', '~/Image/sv1.jpg', 195, 'Sousvetement pour garcon coton 100%', '10/22/2021 8:16:10 AM'),
('Produit-5667', 'Jogging', 'Homme', 'Survetement', '~/Image/suv1.jpg', 195, 'Matériel de qualité supérieure. Fait de 100% polyester. Le tissu ultra doux et le côté intérieur en polaire vous offrent un confort optimal.', '10/22/2021 8:13:51 AM'),
('Produit-5694', 'maillot ', 'Femme', 'T-shirt', '~/Image/tshrit3.jpg', 85, 'des vêtements de tous les jours de haute qualité et durables sur lesquels vous pouvez compter. Notre gamme de vêtements pour femmes comprend des chandails en cachemire, des vestes en polaire et en dunte, et plus encore, y compris des options de taille plus. Notre taille constante élimine les conjectures des achats, et chaque pièce est mise à l’épreuve pour maintenir les normes les plus élevées en matière de qualité et de confort.', '10/22/2021 8:27:06 AM'),
('Produit-5767', 'Combinaison', 'Femme', 'Combinaison', '~/Image/comb5.jpg', 356, 'Femme Sexy tres Combinees ', '10/22/2021 8:48:21 AM'),
('Produit-5802', 'Chemise', 'Homme', 'Chemises', '~/Image/chemhom3.jpg', 221, 'Chemise pour garcon avec belle allure', '10/22/2021 8:19:27 AM'),
('Produit-6021', 'Lingerie', 'Femme', 'lingerie', '~/Image/ling2.jpg', 67, '76% Polyamide / 12% Élasthanne / 10% Viscose / 2% Coton\nImporté\nLavage à la main seulement\nL’un des best-sellers de Cosabella ! Never Say Never est connu pour sa dentelle florale innovante avec un bord festonné qui repose doucement sur la peau en évitant toute irritation.\nPanneau d’entrejambe ouvert audacieux.\nCouverture complète à l’arrière.', '10/22/2021 8:32:18 AM'),
('Produit-6126', 'Chemise', 'Homme', 'Chemises', '~/Image/chemhom.jpg', 221, 'Chemise pour garcon avec belle allure', '10/22/2021 8:19:01 AM'),
('Produit-6474', 'Maillot de Bain', 'Femme', 'maillot de bain', '~/Image/mb4.jpg', 93, ' maillot de bain une pièce avec la forme la plus douce sur la plage, avec une technologie de contrôle avancée, un rembourrage aux contours légers et un évitement allover qui écume chaque courbe. Ce maillot de bain pin up une pièce ajoutera une touche de charme à votre garde-robe. Une sélection et un design minutieux vous rendront à l’aise, élégant et sexy', '10/22/2021 8:43:03 AM'),
('Produit-651', 'Sousvetement', 'Homme', 'Sousvetement', '~/Image/sv2.jpg', 195, 'Sousvetement pour garcon coton 100%', '10/22/2021 8:16:25 AM'),
('Produit-6627', 'Jeans Femme', 'Femme', 'Jeans', '~/Image/jeans1.jpg', 178, 'Type de coupe: Pantalon maigre Longueur: Pantalon long Type: Effilé / Carotte Sexe: Femme / Femmes / Filles Tissu: Le tissu a un peu d’étirement Style: Moderne, Mode, Décontracté, Chic Convient pour le printemps, l’hiver ou l’automne Parfait pour accompagner un pull, un haut de tunique ou un service de t-shirt:', '10/22/2021 8:40:36 AM'),
('Produit-6646', 'Combinaison', 'Femme', 'Combinaison', '~/Image/comb2.jpg', 356, 'Femme Sexy tres Combinees ', '10/22/2021 8:47:53 AM'),
('Produit-6656', 'Combinaison', 'Femme', 'Combinaison', '~/Image/comb1.jpg', 356, 'Femme Sexy tres Combinees ', '10/22/2021 8:47:43 AM'),
('Produit-6699', 'Robe', 'Femme', 'Robes', '~/Image/robe5.jpg', 97, 'Vous donnant un espace confortable, ce qui vous permet de passer une bonne nuit et un temps confortable à l’intérieur. Hotouch Robe Kimono Courte Femme convient à de nombreuses occasions. Complément parfait à votre routine matinale, plans de soirée détendus, pour la fête de la douche, du cadeau de la Saint-Valentin pour femme, robe de demoiselle d’honneur, fête de poule, matin de mariage, douche nuptiale, jour de spa, cadeau d’anniversaire pour elle', '10/22/2021 8:29:52 AM'),
('Produit-6750', 'maillot', 'Homme', 'T-shirt', '~/Image/th1.jpg', 90, 'Le t-shirt Essential pour homme offre le confort, le style et la performance qui s’adaptent à votre mode de vie actif. Ce t-shirt est doté de notre technologie d’évacuation de l’humidité Dri-Power, d’une protection contre les odeurs pour garder le tissu frais et d’une cote UPF 30+ pour vous protéger des rayons UV nocifs. Ce tee est une garde-robe indispensable, offrant à la fois le style et le confort du coton avec les avantages de la performance.', '10/22/2021 8:00:19 AM'),
('Produit-6784', 'Jogging', 'Homme', 'Survetement', '~/Image/suv3.jpg', 195, 'Matériel de qualité supérieure. Fait de 100% polyester. Le tissu ultra doux et le côté intérieur en polaire vous offrent un confort optimal.', '10/22/2021 8:14:23 AM'),
('Produit-6957', 'mayo', 'Homme', 'T-shirt', '~/Image/angelique.jpg', 35, 'bel mayo', '21/02/2022 16:06:29'),
('Produit-7041', 'Chemise de nuit', 'Femme', 'Chemises de nuit', '~/Image/bootstrap-women-ware4.jpg', 98, 'Cette chemise de nuit en satin chemise col V est l’une des lingeries les plus populaires et classiques d’Avidlove. Le tissu doux touche comme le lisse soyeux, très doux et confortable à porter.\nLe style A-line, les bonnets en dentelle pure, les sangles entrecroisées réglables, un dos bas et un design ourlet court sont classiques et peuvent inspirer un flirt sensuel et votre vraie beauté.', '10/22/2021 8:36:43 AM'),
('Produit-7148', 'Costume', 'Homme', 'Costume', '~/Image/cos3.jpg', 678, 'Costume pour garcon avec belle allure', '10/22/2021 8:22:26 AM'),
('Produit-7259', 'Costume', 'Homme', 'Costume', '~/Image/cos5.jpg', 678, 'Costume pour garcon avec belle allure', '10/22/2021 8:22:44 AM'),
('Produit-7306', 'Jeans Femme', 'Femme', 'Jeans', '~/Image/jeans3.jpg', 178, 'Type de coupe: Pantalon maigre Longueur: Pantalon long Type: Effilé / Carotte Sexe: Femme / Femmes / Filles Tissu: Le tissu a un peu d’étirement Style: Moderne, Mode, Décontracté, Chic Convient pour le printemps, l’hiver ou l’automne Parfait pour accompagner un pull, un haut de tunique ou un service de t-shirt:', '10/22/2021 8:40:59 AM'),
('Produit-7365', 'Maillot de Bain', 'Femme', 'maillot de bain', '~/Image/mb2.jpg', 93, ' maillot de bain une pièce avec la forme la plus douce sur la plage, avec une technologie de contrôle avancée, un rembourrage aux contours légers et un évitement allover qui écume chaque courbe. Ce maillot de bain pin up une pièce ajoutera une touche de charme à votre garde-robe. Une sélection et un design minutieux vous rendront à l’aise, élégant et sexy', '10/22/2021 8:42:41 AM'),
('Produit-7373', 'Sousvetement', 'Homme', 'Sousvetement', '~/Image/sv4.jpg', 195, 'Sousvetement pour garcon coton 100%', '10/22/2021 8:16:55 AM'),
('Produit-7437', 'maillot', 'Homme', 'T-shirt', '~/Image/th2.jpg', 90, 'Le t-shirt Essential pour homme offre le confort, le style et la performance qui s’adaptent à votre mode de vie actif. Ce t-shirt est doté de notre technologie d’évacuation de l’humidité Dri-Power, d’une protection contre les odeurs pour garder le tissu frais et d’une cote UPF 30+ pour vous protéger des rayons UV nocifs. Ce tee est une garde-robe indispensable, offrant à la fois le style et le confort du coton avec les avantages de la performance.', '10/22/2021 8:01:32 AM'),
('Produit-7529', 'Lingerie', 'Femme', 'lingerie', '~/Image/ling4.jpg', 67, '40% Polyamide/35% Polyester/15% Coton/10% Élasthanne\nImporté\nFermeture à crochet et à œil\nLavage à la main seulement\nTECHNOLOGIE MAGICLIFT: Une bande rembourrée soulève, forme et supporte sans fil.\nMINIMIZER: Le soutien-gorge minimise la silhouette complète réduit la taille du buste d’une tasse.\nAJUSTEMENT PERSONNALISÉ: Les sangles réglables et la fermeture à crochet et à œil avec 3 colonnes et 3 rangées augmentent avec la taille.', '10/22/2021 8:32:38 AM'),
('Produit-7613', 'Jeans', 'Homme', 'Jeans', '~/Image/je3.jpg', 186, 'Pantalon jeans pour garcon avec belle allure', '10/22/2021 8:24:34 AM'),
('Produit-7870', 'Combinaison', 'Femme', 'Combinaison', '~/Image/comb4.jpg', 356, 'Femme Sexy tres Combinees ', '10/22/2021 8:48:11 AM'),
('Produit-7887', 'Jeans', 'Homme', 'Jeans', '~/Image/je4.jpg', 186, 'Pantalon jeans pour garcon avec belle allure', '10/22/2021 8:24:47 AM'),
('Produit-8430', 'Jupe', 'Femme', 'jupe', '~/Image/jupe1.jpg', 145, 'Lavage à la main, fer à repasser à basse température si nécessaire\nCette jupe peut être votre vêtement décontracté, vêtement de plage, vêtement de voyage de vacances. « Topdress » est une marque déposée aux États-Unis et protégée par la loi américaine (87177847)', '10/22/2021 8:38:29 AM'),
('Produit-8444', 'Jupe', 'Femme', 'jupe', '~/Image/jupe3.jpg', 145, 'Lavage à la main, fer à repasser à basse température si nécessaire\nCette jupe peut être votre vêtement décontracté, vêtement de plage, vêtement de voyage de vacances. « Topdress » est une marque déposée aux États-Unis et protégée par la loi américaine (87177847)', '10/22/2021 8:38:51 AM'),
('Produit-8490', 'Jupe', 'Femme', 'jupe', '~/Image/jupe5.jpg', 145, 'Lavage à la main, fer à repasser à basse température si nécessaire\nCette jupe peut être votre vêtement décontracté, vêtement de plage, vêtement de voyage de vacances. « Topdress » est une marque déposée aux États-Unis et protégée par la loi américaine (87177847)', '10/22/2021 8:39:11 AM'),
('Produit-8636', 'Jogging', 'Homme', 'Survetement', '~/Image/suv2.jpg', 195, 'Matériel de qualité supérieure. Fait de 100% polyester. Le tissu ultra doux et le côté intérieur en polaire vous offrent un confort optimal.', '10/22/2021 8:14:10 AM'),
('Produit-8661', 'Maillot de Bain', 'Femme', 'maillot de bain', '~/Image/mb1.jpg', 93, ' maillot de bain une pièce avec la forme la plus douce sur la plage, avec une technologie de contrôle avancée, un rembourrage aux contours légers et un évitement allover qui écume chaque courbe. Ce maillot de bain pin up une pièce ajoutera une touche de charme à votre garde-robe. Une sélection et un design minutieux vous rendront à l’aise, élégant et sexy', '10/22/2021 8:42:29 AM'),
('Produit-8687', 'Legging', 'Femme', 'Legging', '~/Image/leg4.jpg', 87, 'Ces leggings de yoga légers, solides, camouflage, léopard, tie dye et motifs amusants apporteront des couleurs dans votre vie. Conçu avec un matériau doux et sans tracas qui s’adapte comme une seconde peau - parfait pour le yoga, l’entraînement, la salle de sport et se prélasser dans la maison.\r\n\r\nIls ne sont pas à l’épreuve de la vue et du squat, et la poche s’adapte au smartphone 6 « , iPhone plus, galaxy s9 + avec de la place à revendre.', '10/30/2021 9:29:42 AM'),
('Produit-8849', 'Jupe', 'Femme', 'jupe', '~/Image/jupe4.jpg', 145, 'Lavage à la main, fer à repasser à basse température si nécessaire\nCette jupe peut être votre vêtement décontracté, vêtement de plage, vêtement de voyage de vacances. « Topdress » est une marque déposée aux États-Unis et protégée par la loi américaine (87177847)', '10/22/2021 8:39:00 AM'),
('Produit-8944', 'maillot', 'Homme', 'T-shirt', '~/Image/th5.jpg', 90, 'Le t-shirt Essential pour homme offre le confort, le style et la performance qui s’adaptent à votre mode de vie actif. Ce t-shirt est doté de notre technologie d’évacuation de l’humidité Dri-Power, d’une protection contre les odeurs pour garder le tissu frais et d’une cote UPF 30+ pour vous protéger des rayons UV nocifs. Ce tee est une garde-robe indispensable, offrant à la fois le style et le confort du coton avec les avantages de la performance.', '10/22/2021 8:03:08 AM'),
('Produit-9267', 'Jeans', 'Homme', 'Jeans', '~/Image/je1.jpg', 186, 'Pantalon jeans pour garcon avec belle allure', '10/22/2021 8:24:11 AM'),
('Produit-9325', 'Costume', 'Homme', 'Costume', '~/Image/cos1.jpg', 678, 'Costume pour garcon avec belle allure', '10/22/2021 8:22:03 AM'),
('Produit-9565', 'Jeans Femme', 'Femme', 'Jeans', '~/Image/jeans4.jpg', 178, 'Type de coupe: Pantalon maigre Longueur: Pantalon long Type: Effilé / Carotte Sexe: Femme / Femmes / Filles Tissu: Le tissu a un peu d’étirement Style: Moderne, Mode, Décontracté, Chic Convient pour le printemps, l’hiver ou l’automne Parfait pour accompagner un pull, un haut de tunique ou un service de t-shirt:', '10/22/2021 8:41:12 AM'),
('Produit-9602', 'Lingerie', 'Femme', 'lingerie', '~/Image/ling4.jpg', 67, '40% Polyamide/35% Polyester/15% Coton/10% Élasthanne\nImporté\nFermeture à crochet et à œil\nLavage à la main seulement\nTECHNOLOGIE MAGICLIFT: Une bande rembourrée soulève, forme et supporte sans fil.\nMINIMIZER: Le soutien-gorge minimise la silhouette complète réduit la taille du buste d’une tasse.\nAJUSTEMENT PERSONNALISÉ: Les sangles réglables et la fermeture à crochet et à œil avec 3 colonnes et 3 rangées augmentent avec la taille.', '10/22/2021 8:32:46 AM'),
('Produit-9665', 'Lingerie', 'Femme', 'lingerie', '~/Image/ling3.jpg', 67, '76% Polyamide / 12% Élasthanne / 10% Viscose / 2% Coton\nImporté\nLavage à la main seulement\nL’un des best-sellers de Cosabella ! Never Say Never est connu pour sa dentelle florale innovante avec un bord festonné qui repose doucement sur la peau en évitant toute irritation.\nPanneau d’entrejambe ouvert audacieux.\nCouverture complète à l’arrière.', '10/22/2021 8:32:28 AM'),
('Produit-9761', 'Lingerie', 'Femme', 'lingerie', '~/Image/ling1.jpg', 67, '76% Polyamide / 12% Élasthanne / 10% Viscose / 2% Coton\nImporté\nLavage à la main seulement\nL’un des best-sellers de Cosabella ! Never Say Never est connu pour sa dentelle florale innovante avec un bord festonné qui repose doucement sur la peau en évitant toute irritation.\nPanneau d’entrejambe ouvert audacieux.\nCouverture complète à l’arrière.', '10/22/2021 8:32:09 AM'),
('Produit-9810', 'Pantalon Court', 'Homme', 'Short', '~/Image/sh1.jpg', 90, 'Ce short cargo classique est construit avec des matériaux durables conçus pour un confort et une respirabilité durables. Fabriqué avec une cuisse ajustée et détendue, ce short cargo confortable se trouve à la taille naturelle et dispose d’un siège et d’une cuisse détendus.', '10/22/2021 8:08:43 AM'),
('Produit-9861', 'Robe', 'Femme', 'Robes', '~/Image/robe1.jpg', 85, 'Vous donnant un espace confortable, ce qui vous permet de passer une bonne nuit et un temps confortable à l’intérieur. Hotouch Robe Kimono Courte Femme convient à de nombreuses occasions. Complément parfait à votre routine matinale, plans de soirée détendus, pour la fête de la douche, du cadeau de la Saint-Valentin pour femme, robe de demoiselle d’honneur, fête de poule, matin de mariage, douche nuptiale, jour de spa, cadeau d’anniversaire pour elle', '10/22/2021 8:28:32 AM'),
('Produit-995', 'Jupe', 'Femme', 'jupe', '~/Image/jupe2.jpg', 145, 'Lavage à la main, fer à repasser à basse température si nécessaire\nCette jupe peut être votre vêtement décontracté, vêtement de plage, vêtement de voyage de vacances. « Topdress » est une marque déposée aux États-Unis et protégée par la loi américaine (87177847)', '10/22/2021 8:38:39 AM'),
('Produit-9978', 'maillot', 'Homme', 'T-shirt', '~/Image/th4.jpg', 90, 'Le t-shirt Essential pour homme offre le confort, le style et la performance qui s’adaptent à votre mode de vie actif. Ce t-shirt est doté de notre technologie d’évacuation de l’humidité Dri-Power, d’une protection contre les odeurs pour garder le tissu frais et d’une cote UPF 30+ pour vous protéger des rayons UV nocifs. Ce tee est une garde-robe indispensable, offrant à la fois le style et le confort du coton avec les avantages de la performance.', '10/22/2021 8:02:48 AM');

-- --------------------------------------------------------

--
-- Structure de la table `produitgenre`
--

CREATE TABLE `produitgenre` (
  `idgenre` int(11) NOT NULL,
  `genre` varchar(25) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `produitgenre`
--

INSERT INTO `produitgenre` (`idgenre`, `genre`) VALUES
(1, 'Femme'),
(2, 'Homme');

-- --------------------------------------------------------

--
-- Structure de la table `produitreserver`
--

CREATE TABLE `produitreserver` (
  `idproduitreserver` int(11) NOT NULL,
  `idreservation` varchar(30) DEFAULT NULL,
  `idproduit` varchar(20) DEFAULT NULL,
  `quantite` int(11) DEFAULT NULL,
  `prix` float DEFAULT NULL,
  `couleurs` varchar(30) DEFAULT NULL,
  `taills` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `produitreserver`
--

INSERT INTO `produitreserver` (`idproduitreserver`, `idreservation`, `idproduit`, `quantite`, `prix`, `couleurs`, `taills`) VALUES
(4798, 'reser-97162', 'Produit-463', 1, 135, 'Blanc', 'Large'),
(18719, 'reser-1802', 'Produit-2194', 6, 82, 'Bleu', 'Large'),
(26035, 'reser-1802', 'Produit-3261', 1, 98, 'Bleu', 'X-Large'),
(32146, 'reser-1802', 'Produit-8944', 4, 90, 'Jaune', 'Small'),
(37177, 'reser-19542', 'Produit-3469', 1, 135, 'Blanc', 'Large'),
(39372, 'reser-12145', 'Produit-5170', 1, 82, 'Bleu', 'Large'),
(49821, 'reser-41779', 'Produit-3526', 1, 85, 'Bleu', 'X-Large'),
(50499, 'reser-1802', 'Produit-9810', 6, 90, 'Gris', 'Medium'),
(54449, 'reser-19542', 'Produit-3469', 1, 135, 'Blanc', 'Large'),
(57460, 'reser-1802', 'Produit-651', 6, 195, 'Blanc', 'Medium'),
(58284, 'reser-19542', 'Produit-3469', 1, 135, 'Blanc', 'Large'),
(65963, 'reser-19542', 'Produit-3469', 1, 135, 'Blanc', 'Large'),
(75918, 'reser-52163', 'Produit-453', 7, 135, 'Blanc', 'Medium'),
(79648, 'reser-1802', 'Produit-5694', 3, 85, 'Bleu', 'X-Large'),
(88886, 'reser-1802', 'Produit-3090', 3, 195, 'Noir', 'Large'),
(93447, 'reser-1802', 'Produit-8944', 4, 90, 'Jaune', 'Small'),
(102098, 'reser-35404', 'Produit-463', 4, 135, 'Blanc', 'Medium'),
(106692, 'reser-79465', 'Produit-3469', 2, 135, 'Blanc', 'Medium'),
(107601, 'reser-1802', 'Produit-3368', 5, 93, 'Bleu', 'Large');

-- --------------------------------------------------------

--
-- Structure de la table `reservation`
--

CREATE TABLE `reservation` (
  `idreservation` varchar(30) NOT NULL,
  `IdClient` varchar(20) DEFAULT NULL,
  `quantiteproduit` int(11) DEFAULT NULL,
  `prixtotal` float DEFAULT NULL,
  `payer` int(11) DEFAULT NULL,
  `delivrer` int(11) DEFAULT NULL,
  `datereserver` varchar(60) DEFAULT NULL,
  `finreservation` varchar(60) DEFAULT NULL,
  `etatreservation` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `reservation`
--

INSERT INTO `reservation` (`idreservation`, `IdClient`, `quantiteproduit`, `prixtotal`, `payer`, `delivrer`, `datereserver`, `finreservation`, `etatreservation`) VALUES
('reser-12145', 'Client-2600', 1, 82, 1, 0, '17/02/2022 15:54:31', '24/02/2022 15:54:31', 'actif'),
('reser-1802', 'Client-2600', 38, 4325, 0, 0, '17/02/2022 15:03:39', '24/02/2022 15:03:39', 'inactif'),
('reser-19542', 'Client-2600', 4, 540, 0, 0, '17/02/2022 16:32:25', '24/02/2022 16:32:25', 'actif'),
('reser-35404', 'Client-1071', 4, 540, 1, 1, '21/02/2022 16:02:49', '28/02/2022 16:02:49', 'actif'),
('reser-41779', 'Client-2600', 1, 85, 1, 1, '17/02/2022 15:53:19', '24/02/2022 15:53:19', 'actif'),
('reser-52163', 'Client-1071', 7, 945, 1, 1, '21/02/2022 16:38:02', '28/02/2022 16:38:02', 'actif'),
('reser-79465', 'Client-1071', 2, 270, 0, 0, '21/02/2022 16:19:41', '28/02/2022 16:19:41', 'actif'),
('reser-97162', 'Client-2600', 1, 135, 0, 0, '21/02/2022 15:58:46', '28/02/2022 15:58:46', 'actif');

-- --------------------------------------------------------

--
-- Structure de la table `stock`
--

CREATE TABLE `stock` (
  `Idstock` varchar(20) NOT NULL,
  `idproduit` varchar(20) DEFAULT NULL,
  `quantite` int(11) DEFAULT NULL,
  `datestock` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `stock`
--

INSERT INTO `stock` (`Idstock`, `idproduit`, `quantite`, `datestock`) VALUES
('stock-1062', 'Produit-9665', 100, '10/22/2021 8:32:28 AM'),
('stock-1164', 'Produit-7259', 100, '10/22/2021 8:22:44 AM'),
('stock-1204', 'Produit-2076', 100, '10/22/2021 8:31:13 AM'),
('stock-1277', 'Produit-7373', 100, '10/22/2021 8:16:55 AM'),
('stock-1278', 'Produit-9325', 100, '10/22/2021 8:22:03 AM'),
('stock-131', 'Produit-1003', 100, '10/22/2021 8:24:22 AM'),
('stock-1378', 'Produit-2250', 100, '10/22/2021 8:19:43 AM'),
('stock-1438', 'Produit-2310', 100, '10/22/2021 8:11:27 AM'),
('stock-1533', 'Produit-453', 93, '10/22/2021 8:11:08 AM'),
('stock-1555', 'Produit-9602', 100, '10/22/2021 8:32:46 AM'),
('stock-156', 'Produit-4615', 100, '10/22/2021 8:14:34 AM'),
('stock-1666', 'Produit-6126', 100, '10/22/2021 8:19:01 AM'),
('stock-1668', 'Produit-8636', 100, '10/22/2021 8:14:10 AM'),
('stock-1709', 'Produit-7041', 100, '10/22/2021 8:36:43 AM'),
('stock-1713', 'Produit-9761', 100, '10/22/2021 8:32:09 AM'),
('stock-1743', 'Produit-9267', 100, '10/22/2021 8:24:11 AM'),
('stock-1764', 'Produit-4272', 100, '10/22/2021 8:26:38 AM'),
('stock-1774', 'Produit-7870', 100, '10/22/2021 8:48:11 AM'),
('stock-1984', 'Produit-5364', 100, '10/22/2021 8:40:47 AM'),
('stock-2186', 'Produit-6646', 100, '10/22/2021 8:47:53 AM'),
('stock-226', 'Produit-8687', 100, '10/30/2021 9:29:44 AM'),
('stock-2287', 'Produit-5667', 100, '10/22/2021 8:13:51 AM'),
('stock-2330', 'Produit-6474', 100, '10/22/2021 8:43:04 AM'),
('stock-2781', 'Produit-5604', 100, '10/22/2021 8:19:16 AM'),
('stock-2905', 'Produit-7365', 100, '10/22/2021 8:42:41 AM'),
('stock-2947', 'Produit-995', 100, '10/22/2021 8:38:39 AM'),
('stock-2987', 'Produit-3859', 100, '10/22/2021 8:09:01 AM'),
('stock-3015', 'Produit-1064', 100, '10/22/2021 8:27:38 AM'),
('stock-3153', 'Produit-7613', 100, '10/22/2021 8:24:34 AM'),
('stock-3227', 'Produit-4099', 100, '10/22/2021 8:16:40 AM'),
('stock-3293', 'Produit-7437', 100, '10/22/2021 8:01:33 AM'),
('stock-3294', 'Produit-5802', 100, '10/22/2021 8:19:27 AM'),
('stock-3367', 'Produit-651', 94, '10/22/2021 8:16:25 AM'),
('stock-3577', 'Produit-6957', 0, '21/02/2022 16:06:29'),
('stock-3684', 'Produit-3368', 95, '10/22/2021 8:43:17 AM'),
('stock-383', 'Produit-8430', 100, '10/22/2021 8:38:29 AM'),
('stock-3922', 'Produit-9810', 94, '10/22/2021 8:08:43 AM'),
('stock-3984', 'Produit-8444', 100, '10/22/2021 8:38:51 AM'),
('stock-4096', 'Produit-192', 100, '10/22/2021 8:36:35 AM'),
('stock-4354', 'Produit-4039', 100, '10/22/2021 8:01:55 AM'),
('stock-443', 'Produit-8490', 100, '10/22/2021 8:39:11 AM'),
('stock-4485', 'Produit-3090', 97, '10/22/2021 8:17:12 AM'),
('stock-4640', 'Produit-7148', 100, '10/22/2021 8:22:26 AM'),
('stock-4706', 'Produit-7529', 100, '10/22/2021 8:32:38 AM'),
('stock-4991', 'Produit-6627', 100, '10/22/2021 8:40:36 AM'),
('stock-5075', 'Produit-3123', 100, '10/22/2021 8:28:41 AM'),
('stock-5106', 'Produit-9565', 100, '10/22/2021 8:41:12 AM'),
('stock-5213', 'Produit-3261', 99, '10/22/2021 8:37:07 AM'),
('stock-5379', 'Produit-7887', 100, '10/22/2021 8:24:47 AM'),
('stock-5401', 'Produit-9861', 100, '10/22/2021 8:28:32 AM'),
('stock-5518', 'Produit-9978', 100, '10/22/2021 8:02:48 AM'),
('stock-5544', 'Produit-2513', 100, '10/22/2021 8:24:58 AM'),
('stock-560', 'Produit-6656', 100, '10/22/2021 8:47:43 AM'),
('stock-5912', 'Produit-6784', 100, '10/22/2021 8:14:23 AM'),
('stock-5938', 'Produit-1270', 100, '10/22/2021 8:19:57 AM'),
('stock-5976', 'Produit-4025', 100, '10/22/2021 8:09:13 AM'),
('stock-6010', 'Produit-5694', 97, '10/22/2021 8:27:06 AM'),
('stock-603', 'Produit-6699', 100, '10/22/2021 8:29:52 AM'),
('stock-6061', 'Produit-4110', 100, '10/22/2021 8:36:57 AM'),
('stock-6159', 'Produit-4207', 100, '10/22/2021 8:33:04 AM'),
('stock-6497', 'Produit-3781', 100, '10/22/2021 8:36:50 AM'),
('stock-6579', 'Produit-4453', 100, '10/22/2021 8:12:07 AM'),
('stock-6847', 'Produit-5767', 100, '10/22/2021 8:48:21 AM'),
('stock-7045', 'Produit-5094', 100, '10/22/2021 8:29:36 AM'),
('stock-7101', 'Produit-6021', 100, '10/22/2021 8:32:18 AM'),
('stock-711', 'Produit-5170', 99, '10/22/2021 8:30:56 AM'),
('stock-7273', 'Produit-1734', 100, '10/22/2021 8:26:55 AM'),
('stock-7432', 'Produit-3529', 100, '10/22/2021 8:48:02 AM'),
('stock-7585', 'Produit-5633', 100, '10/22/2021 8:16:10 AM'),
('stock-7734', 'Produit-2194', 94, '10/22/2021 8:31:04 AM'),
('stock-7780', 'Produit-2241', 100, '10/22/2021 8:14:48 AM'),
('stock-7830', 'Produit-6750', 100, '10/22/2021 8:00:19 AM'),
('stock-802', 'Produit-8849', 100, '10/22/2021 8:39:00 AM'),
('stock-8727', 'Produit-4823', 100, '10/22/2021 8:22:15 AM'),
('stock-8871', 'Produit-4968', 100, '10/22/2021 8:28:56 AM'),
('stock-897', 'Produit-8944', 92, '10/22/2021 8:03:08 AM'),
('stock-9065', 'Produit-3526', 99, '10/22/2021 8:27:18 AM'),
('stock-9184', 'Produit-8661', 100, '10/22/2021 8:42:29 AM'),
('stock-9258', 'Produit-7306', 100, '10/22/2021 8:40:59 AM'),
('stock-9514', 'Produit-387', 100, '10/22/2021 8:42:52 AM'),
('stock-9590', 'Produit-463', 95, '10/22/2021 8:10:56 AM'),
('stock-961', 'Produit-3469', 94, '10/22/2021 8:10:30 AM');

-- --------------------------------------------------------

--
-- Structure de la table `tailleselectionner`
--

CREATE TABLE `tailleselectionner` (
  `idproduit` varchar(20) DEFAULT NULL,
  `taille` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `tailleselectionner`
--

INSERT INTO `tailleselectionner` (`idproduit`, `taille`) VALUES
('Produit-6750', 'X-Large'),
('Produit-6750', 'Large'),
('Produit-7437', 'Large'),
('Produit-7437', 'Medium'),
('Produit-4039', 'Large'),
('Produit-4039', 'Medium'),
('Produit-4039', 'Small'),
('Produit-9978', 'Large'),
('Produit-9978', 'Medium'),
('Produit-9978', 'Small'),
('Produit-8944', 'Large'),
('Produit-8944', 'Medium'),
('Produit-8944', 'Small'),
('Produit-9810', 'X-Large'),
('Produit-9810', 'Large'),
('Produit-9810', 'Medium'),
('Produit-9810', 'Small'),
('Produit-3859', 'X-Large'),
('Produit-3859', 'Large'),
('Produit-3859', 'Medium'),
('Produit-3859', 'Small'),
('Produit-4025', 'X-Large'),
('Produit-4025', 'Large'),
('Produit-4025', 'Medium'),
('Produit-4025', 'Small'),
('Produit-3469', 'Large'),
('Produit-3469', 'Medium'),
('Produit-3469', 'Small'),
('Produit-463', 'Large'),
('Produit-463', 'Medium'),
('Produit-463', 'Small'),
('Produit-453', 'Large'),
('Produit-453', 'Medium'),
('Produit-453', 'Small'),
('Produit-2310', 'Large'),
('Produit-2310', 'Medium'),
('Produit-2310', 'Small'),
('Produit-4453', 'Large'),
('Produit-4453', 'Medium'),
('Produit-4453', 'Small'),
('Produit-5667', 'Medium'),
('Produit-5667', 'Small'),
('Produit-8636', 'Medium'),
('Produit-8636', 'Small'),
('Produit-6784', 'Medium'),
('Produit-6784', 'Small'),
('Produit-4615', 'Medium'),
('Produit-4615', 'Small'),
('Produit-2241', 'Medium'),
('Produit-2241', 'Small'),
('Produit-5633', 'X-Large'),
('Produit-5633', 'Large'),
('Produit-5633', 'Medium'),
('Produit-5633', 'Small'),
('Produit-651', 'X-Large'),
('Produit-651', 'Large'),
('Produit-651', 'Medium'),
('Produit-651', 'Small'),
('Produit-4099', 'X-Large'),
('Produit-4099', 'Large'),
('Produit-4099', 'Medium'),
('Produit-4099', 'Small'),
('Produit-7373', 'X-Large'),
('Produit-7373', 'Large'),
('Produit-7373', 'Medium'),
('Produit-7373', 'Small'),
('Produit-3090', 'X-Large'),
('Produit-3090', 'Large'),
('Produit-3090', 'Medium'),
('Produit-3090', 'Small'),
('Produit-6126', 'Large'),
('Produit-6126', 'Medium'),
('Produit-6126', 'Small'),
('Produit-5604', 'Large'),
('Produit-5604', 'Medium'),
('Produit-5604', 'Small'),
('Produit-5802', 'Large'),
('Produit-5802', 'Medium'),
('Produit-5802', 'Small'),
('Produit-2250', 'Large'),
('Produit-2250', 'Medium'),
('Produit-2250', 'Small'),
('Produit-1270', 'Large'),
('Produit-1270', 'Medium'),
('Produit-1270', 'Small'),
('Produit-9325', 'Large'),
('Produit-9325', 'Medium'),
('Produit-9325', 'Small'),
('Produit-4823', 'Large'),
('Produit-4823', 'Medium'),
('Produit-4823', 'Small'),
('Produit-7148', 'Large'),
('Produit-7148', 'Medium'),
('Produit-7148', 'Small'),
('Produit-7259', 'Large'),
('Produit-7259', 'Medium'),
('Produit-7259', 'Small'),
('Produit-9267', 'Large'),
('Produit-9267', 'Medium'),
('Produit-9267', 'Small'),
('Produit-1003', 'Large'),
('Produit-1003', 'Medium'),
('Produit-1003', 'Small'),
('Produit-7613', 'Large'),
('Produit-7613', 'Medium'),
('Produit-7613', 'Small'),
('Produit-7887', 'Large'),
('Produit-7887', 'Medium'),
('Produit-7887', 'Small'),
('Produit-2513', 'Large'),
('Produit-2513', 'Medium'),
('Produit-2513', 'Small'),
('Produit-4272', 'X-Large'),
('Produit-4272', 'Large'),
('Produit-4272', 'Medium'),
('Produit-4272', 'Small'),
('Produit-1734', 'X-Large'),
('Produit-1734', 'Large'),
('Produit-1734', 'Medium'),
('Produit-1734', 'Small'),
('Produit-5694', 'X-Large'),
('Produit-5694', 'Large'),
('Produit-5694', 'Medium'),
('Produit-5694', 'Small'),
('Produit-3526', 'X-Large'),
('Produit-3526', 'Large'),
('Produit-3526', 'Medium'),
('Produit-3526', 'Small'),
('Produit-1064', 'X-Large'),
('Produit-1064', 'Large'),
('Produit-1064', 'Medium'),
('Produit-1064', 'Small'),
('Produit-9861', 'Medium'),
('Produit-9861', 'Small'),
('Produit-3123', 'Medium'),
('Produit-3123', 'Small'),
('Produit-4968', 'Medium'),
('Produit-4968', 'Small'),
('Produit-5094', 'Medium'),
('Produit-5094', 'Small'),
('Produit-6699', 'Medium'),
('Produit-6699', 'Small'),
('Produit-5170', 'Large'),
('Produit-5170', 'Medium'),
('Produit-5170', 'Small'),
('Produit-2194', 'Large'),
('Produit-2194', 'Medium'),
('Produit-2194', 'Small'),
('Produit-2076', 'Large'),
('Produit-2076', 'Medium'),
('Produit-2076', 'Small'),
('Produit-9761', 'Large'),
('Produit-9761', 'Medium'),
('Produit-9761', 'Small'),
('Produit-6021', 'Large'),
('Produit-6021', 'Medium'),
('Produit-6021', 'Small'),
('Produit-9665', 'Large'),
('Produit-9665', 'Medium'),
('Produit-9665', 'Small'),
('Produit-7529', 'Large'),
('Produit-7529', 'Medium'),
('Produit-7529', 'Small'),
('Produit-9602', 'Large'),
('Produit-9602', 'Medium'),
('Produit-9602', 'Small'),
('Produit-4207', 'Large'),
('Produit-4207', 'Medium'),
('Produit-4207', 'Small'),
('Produit-7041', 'X-Large'),
('Produit-7041', 'Large'),
('Produit-7041', 'Medium'),
('Produit-7041', 'Small'),
('Produit-3781', 'X-Large'),
('Produit-3781', 'Large'),
('Produit-3781', 'Medium'),
('Produit-3781', 'Small'),
('Produit-4110', 'X-Large'),
('Produit-4110', 'Large'),
('Produit-4110', 'Medium'),
('Produit-4110', 'Small'),
('Produit-3261', 'X-Large'),
('Produit-3261', 'Large'),
('Produit-3261', 'Medium'),
('Produit-3261', 'Small'),
('Produit-8430', 'Large'),
('Produit-8430', 'Medium'),
('Produit-995', 'Large'),
('Produit-995', 'Medium'),
('Produit-8444', 'Large'),
('Produit-8444', 'Medium'),
('Produit-8849', 'Large'),
('Produit-8849', 'Medium'),
('Produit-8490', 'Large'),
('Produit-8490', 'Medium'),
('Produit-6627', 'Large'),
('Produit-6627', 'Medium'),
('Produit-5364', 'Large'),
('Produit-5364', 'Medium'),
('Produit-7306', 'Large'),
('Produit-7306', 'Medium'),
('Produit-9565', 'Large'),
('Produit-9565', 'Medium'),
('Produit-8661', 'Large'),
('Produit-8661', 'Medium'),
('Produit-8661', 'Small'),
('Produit-7365', 'Large'),
('Produit-7365', 'Medium'),
('Produit-7365', 'Small'),
('Produit-387', 'Large'),
('Produit-387', 'Medium'),
('Produit-387', 'Small'),
('Produit-6474', 'Large'),
('Produit-6474', 'Medium'),
('Produit-6474', 'Small'),
('Produit-3368', 'Large'),
('Produit-3368', 'Medium'),
('Produit-3368', 'Small'),
('Produit-6656', 'Large'),
('Produit-6656', 'Medium'),
('Produit-6656', 'Small'),
('Produit-6646', 'Large'),
('Produit-6646', 'Medium'),
('Produit-6646', 'Small'),
('Produit-3529', 'Large'),
('Produit-3529', 'Medium'),
('Produit-3529', 'Small'),
('Produit-7870', 'Large'),
('Produit-7870', 'Medium'),
('Produit-7870', 'Small'),
('Produit-5767', 'Large'),
('Produit-5767', 'Medium'),
('Produit-5767', 'Small'),
('Produit-192', 'X-Large'),
('Produit-192', 'Large'),
('Produit-192', 'Medium'),
('Produit-192', 'Small'),
('Produit-8687', 'Large'),
('Produit-8687', 'Medium'),
('Produit-8687', 'Small'),
('Produit-6957', 'Medium'),
('Produit-6957', 'Small');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `Idutilisateur` varchar(20) NOT NULL,
  `NomComplet` varchar(40) DEFAULT NULL,
  `Email` varchar(80) DEFAULT NULL,
  `role` varchar(30) DEFAULT NULL,
  `Username` varchar(30) DEFAULT NULL,
  `Password` varchar(20) DEFAULT NULL,
  `DateCreation` varchar(40) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`Idutilisateur`, `NomComplet`, `Email`, `role`, `Username`, `Password`, `DateCreation`) VALUES
('Utilisateur-1564', 'Laguerre kelly Kensky', 'laguerrekelly.k@gmail.com', 'Administrateur', 'keke', 'kiki', '10/25/2021 1:11:16 PM'),
('Utilisateur-1588', 'Pierre Jean', 'Pierre.samuel@yahoo.fr', 'Administrateur', 'Sam1', '12345', '21/02/2022 16:09:10');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`idcategories`),
  ADD KEY `fk_lcm` (`idgenre`);

--
-- Index pour la table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`IdClient`);

--
-- Index pour la table `couleurselectionner`
--
ALTER TABLE `couleurselectionner`
  ADD KEY `fk_jcm` (`idproduit`);

--
-- Index pour la table `livraison`
--
ALTER TABLE `livraison`
  ADD PRIMARY KEY (`idlivraison`),
  ADD KEY `fk_reserlivraison` (`idreservation`);

--
-- Index pour la table `paiement`
--
ALTER TABLE `paiement`
  ADD PRIMARY KEY (`idpaiement`),
  ADD KEY `fk_reserpaiment` (`idreservation`);

--
-- Index pour la table `paiementuti`
--
ALTER TABLE `paiementuti`
  ADD PRIMARY KEY (`idpaiementuti`),
  ADD KEY `fk_reserpaimentuti` (`idreservation`);

--
-- Index pour la table `panier`
--
ALTER TABLE `panier`
  ADD PRIMARY KEY (`Idpanier`),
  ADD KEY `fk_stock` (`idproduit`),
  ADD KEY `fk_client` (`IdClient`);

--
-- Index pour la table `produit`
--
ALTER TABLE `produit`
  ADD PRIMARY KEY (`idproduit`);

--
-- Index pour la table `produitgenre`
--
ALTER TABLE `produitgenre`
  ADD PRIMARY KEY (`idgenre`);

--
-- Index pour la table `produitreserver`
--
ALTER TABLE `produitreserver`
  ADD PRIMARY KEY (`idproduitreserver`),
  ADD KEY `fk_reserpoduit` (`idreservation`);

--
-- Index pour la table `reservation`
--
ALTER TABLE `reservation`
  ADD PRIMARY KEY (`idreservation`);

--
-- Index pour la table `stock`
--
ALTER TABLE `stock`
  ADD PRIMARY KEY (`Idstock`),
  ADD KEY `fk_l` (`idproduit`);

--
-- Index pour la table `tailleselectionner`
--
ALTER TABLE `tailleselectionner`
  ADD KEY `fk_kcm` (`idproduit`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`Idutilisateur`);

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `fk_lcm` FOREIGN KEY (`idgenre`) REFERENCES `produitgenre` (`idgenre`);

--
-- Contraintes pour la table `couleurselectionner`
--
ALTER TABLE `couleurselectionner`
  ADD CONSTRAINT `fk_jcm` FOREIGN KEY (`idproduit`) REFERENCES `produit` (`idproduit`);

--
-- Contraintes pour la table `livraison`
--
ALTER TABLE `livraison`
  ADD CONSTRAINT `fk_reserlivraison` FOREIGN KEY (`idreservation`) REFERENCES `reservation` (`idreservation`);

--
-- Contraintes pour la table `paiement`
--
ALTER TABLE `paiement`
  ADD CONSTRAINT `fk_reserpaiment` FOREIGN KEY (`idreservation`) REFERENCES `reservation` (`idreservation`);

--
-- Contraintes pour la table `paiementuti`
--
ALTER TABLE `paiementuti`
  ADD CONSTRAINT `fk_reserpaimentuti` FOREIGN KEY (`idreservation`) REFERENCES `reservation` (`idreservation`);

--
-- Contraintes pour la table `panier`
--
ALTER TABLE `panier`
  ADD CONSTRAINT `fk_client` FOREIGN KEY (`IdClient`) REFERENCES `client` (`IdClient`),
  ADD CONSTRAINT `fk_stock` FOREIGN KEY (`idproduit`) REFERENCES `produit` (`idproduit`);

--
-- Contraintes pour la table `produitreserver`
--
ALTER TABLE `produitreserver`
  ADD CONSTRAINT `fk_reserpoduit` FOREIGN KEY (`idreservation`) REFERENCES `reservation` (`idreservation`);

--
-- Contraintes pour la table `stock`
--
ALTER TABLE `stock`
  ADD CONSTRAINT `fk_l` FOREIGN KEY (`idproduit`) REFERENCES `produit` (`idproduit`);

--
-- Contraintes pour la table `tailleselectionner`
--
ALTER TABLE `tailleselectionner`
  ADD CONSTRAINT `fk_kcm` FOREIGN KEY (`idproduit`) REFERENCES `produit` (`idproduit`);
--
-- Base de données : `educasystem`
--
CREATE DATABASE IF NOT EXISTS `educasystem` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `educasystem`;

-- --------------------------------------------------------

--
-- Structure de la table `administration`
--

CREATE TABLE `administration` (
  `id` int(11) NOT NULL,
  `identifiant` text NOT NULL,
  `pass` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `administration`
--

INSERT INTO `administration` (`id`, `identifiant`, `pass`) VALUES
(1, 'cols1234', 'cols1234');

-- --------------------------------------------------------

--
-- Structure de la table `agent`
--

CREATE TABLE `agent` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `numero_identite` varchar(15) NOT NULL,
  `mail` varchar(255) NOT NULL,
  `tel` varchar(15) NOT NULL,
  `acces` int(11) NOT NULL,
  `ecoleid` varchar(10) NOT NULL,
  `identifiant` varchar(10) NOT NULL,
  `pass` text NOT NULL,
  `adresse` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `agent`
--

INSERT INTO `agent` (`id`, `nom`, `numero_identite`, `mail`, `tel`, `acces`, `ecoleid`, `identifiant`, `pass`, `adresse`, `date`) VALUES
(1, 'jk', '778', 'augustincols@groupnitro.com', '1234567890', 1, '', '', '', '', '2021-06-05 23:15:39'),
(2, 'jhejf', '997', 'augustinclos@groupnitro.com', '12345678', 1, '3gb,.t.w', 'JHEJ670001', 'pass1234', '', '2021-07-23 10:02:01'),
(3, 'go', '998989', 'augustincols45@gmail.com', '887', 1, 'rf.thtiy', 'GO662485', 'pass1234', 'kkk', '2021-07-23 10:08:15'),
(4, 'AUGUSTIN', '123456789', 'augustin@gmail.com', '3456789', 1, 'rf.thtiy', 'AUGU510720', 'pass1234', 'kkk', '2021-07-23 10:10:06');

-- --------------------------------------------------------

--
-- Structure de la table `annee`
--

CREATE TABLE `annee` (
  `id` int(11) NOT NULL,
  `annee` varchar(20) NOT NULL,
  `statut` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `annee`
--

INSERT INTO `annee` (`id`, `annee`, `statut`) VALUES
(1, '0', 0),
(2, '2019', 0);

-- --------------------------------------------------------

--
-- Structure de la table `assignation`
--

CREATE TABLE `assignation` (
  `id` int(11) NOT NULL,
  `profid` bigint(20) NOT NULL,
  `salleid` varchar(11) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `statut` int(11) NOT NULL,
  `nom_e` text NOT NULL,
  `ecoleid` varchar(255) NOT NULL,
  `nom_prof` text NOT NULL,
  `prenom_prof` varchar(250) NOT NULL,
  `assignation_id` varchar(20) NOT NULL,
  `nivo` int(11) NOT NULL,
  `salle` text NOT NULL,
  `classe` text NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `assignation`
--

INSERT INTO `assignation` (`id`, `profid`, `salleid`, `date`, `statut`, `nom_e`, `ecoleid`, `nom_prof`, `prenom_prof`, `assignation_id`, `nivo`, `salle`, `classe`) VALUES
(113, 6543, '098079', '2021-06-06 12:57:09', 0, 'OKA ', '3gb,.t.w', 'AUGUSTIN', 'Cols', 'b7W9ct', 25, 'krey', 'NSI'),
(114, 6543, '578801', '2021-06-06 20:51:48', 0, 'OKA ', '3gb,.t.w', 'AUGUSTIN', 'Cols', 'qaI7Kn', 25, 'c', 'NSI'),
(119, 1234567, '193221', '2021-07-31 22:34:40', 0, 'Ether', 'rf.thtiy', 'AUGUSTIN Cols', 'augustin', 'Iy80Vm', 26, 'Mathematique', 'Niveau 1'),
(120, 9876543, '761600', '2021-12-19 02:30:15', 0, 'Ether', 'rf.thtiy', 'augu', 'a', 'Tu52ZQ', 26, 'Mathematique', 'Niveau 1');

-- --------------------------------------------------------

--
-- Structure de la table `avis_ecole`
--

CREATE TABLE `avis_ecole` (
  `id` int(11) NOT NULL,
  `ecoleid` varchar(25) NOT NULL,
  `sujet` text NOT NULL,
  `contenue` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `nivoid` varchar(35) NOT NULL,
  `niveau` text NOT NULL,
  `acces` int(11) NOT NULL,
  `aviid` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `avis_ecole`
--

INSERT INTO `avis_ecole` (`id`, `ecoleid`, `sujet`, `contenue`, `date`, `nivoid`, `niveau`, `acces`, `aviid`) VALUES
(1, 'kvCe9hb1', 'Bienvenue ', 'Bienvenue Sur EDUCA-SYSTEM ', '2021-02-28 15:07:35', '18', 'Test', 0, 497072),
(2, '80xdKNgt', 'Bienvenue', 'Bienvenue sur EDUCA-SYSTEM', '2021-03-26 00:33:01', '1', 'FSI III', 0, 238895),
(3, '3gb,.t.w', 'aucu', 'vfhufhwfhwuif', '2021-06-08 06:57:12', '25', 'NSI', 0, 34577);

-- --------------------------------------------------------

--
-- Structure de la table `classe`
--

CREATE TABLE `classe` (
  `id` int(11) NOT NULL,
  `classe` varchar(20) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `statut` int(11) DEFAULT NULL,
  `ecoleid` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `classe`
--

INSERT INTO `classe` (`id`, `classe`, `date`, `statut`, `ecoleid`) VALUES
(26, 'Niveau 1', '2021-07-23 10:11:56', 1, 'rf.thtiy'),
(25, 'NSI', '2021-06-06 12:38:18', 1, '3gb,.t.w');

-- --------------------------------------------------------

--
-- Structure de la table `connexion`
--

CREATE TABLE `connexion` (
  `id` int(11) NOT NULL,
  `ip` varchar(25) NOT NULL,
  `identifiant` varchar(10) NOT NULL,
  `ecoleid` varchar(250) NOT NULL,
  `action` varchar(250) NOT NULL,
  `date_enreg` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `connexion`
--

INSERT INTO `connexion` (`id`, `ip`, `identifiant`, `ecoleid`, `action`, `date_enreg`) VALUES
(1, '', 'HJAU7307', 'rf.thtiy', 'Deconnexion', '0000-00-00 00:00:00'),
(2, '::1', 'HJAU7307', 'rf.thtiy', 'Deconnexion', '0000-00-00 00:00:00'),
(3, '::1', 'HJAU7307', 'rf.thtiy', 'Deconnexion', '0000-00-00 00:00:00'),
(4, '::1', 'HJAU7307', 'rf.thtiy', 'Deconnexion', '0000-00-00 00:00:00'),
(5, '::1', 'HJAU7307', 'rf.thtiy', 'Deconnexion', '0000-00-00 00:00:00'),
(6, '::1', 'HJAU7307', 'rf.thtiy', 'Deconnexion', '0000-00-00 00:00:00'),
(7, '::1', 'HJAU7307', 'rf.thtiy', 'Deconnexion', '0000-00-00 00:00:00'),
(8, '::1', 'HJAU7307', 'rf.thtiy', 'Deconnexion', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Structure de la table `cours`
--

CREATE TABLE `cours` (
  `id` int(11) NOT NULL,
  `titre` varchar(255) NOT NULL,
  `classe` text NOT NULL,
  `salleid` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `statut` int(11) DEFAULT NULL,
  `ecoleid` varchar(255) NOT NULL,
  `video` text DEFAULT NULL,
  `notes` text NOT NULL,
  `profid` bigint(20) NOT NULL,
  `coursid` varchar(11) NOT NULL,
  `salle` text NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `cours`
--

INSERT INTO `cours` (`id`, `titre`, `classe`, `salleid`, `date`, `statut`, `ecoleid`, `video`, `notes`, `profid`, `coursid`, `salle`) VALUES
(3, 'j', 'NSI', '098079', '2021-06-08 08:07:04', 0, '3gb,.t.w', 'https://docs.google.com/document/d/16dfSpAISvE9M_aNJII3x0JNAXx9xGs7lhcDcUTDIhdQ/edit?usp=sharing', '', 6543, 'Y5BeKJ', 'krey'),
(4, 'MAth aplique', 'Niveau 1', '761600', '2021-07-24 14:15:51', 1, 'rf.thtiy', 'https://docs.google.com/document/d/16dfSpAISvE9M_aNJII3x0JNAXx9xGs7lhcDcUTDIhdQ/edit?usp=sharing', '', 2147483647, '6j8sTn', 'Mathematique'),
(5, 'hh', 'Niveau 1', '761600', '2021-07-24 14:17:04', 1, 'rf.thtiy', 'https://docs.google.com/document/d/16dfSpAISvE9M_aNJII3x0JNAXx9xGs7lhcDcUTDIhdQ/edit?usp=sharing', '', 12345678990, 'D71B38', 'Mathematique');

-- --------------------------------------------------------

--
-- Structure de la table `demande`
--

CREATE TABLE `demande` (
  `id` int(11) NOT NULL,
  `mail` varchar(255) NOT NULL,
  `tel` varchar(255) NOT NULL,
  `etablissement` varchar(255) NOT NULL,
  `adresse` text NOT NULL,
  `nom` varchar(255) NOT NULL,
  `date_enreg` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `statut` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `demande`
--

INSERT INTO `demande` (`id`, `mail`, `tel`, `etablissement`, `adresse`, `nom`, `date_enreg`, `statut`) VALUES
(1, 'augustincols@gmail.com', '46532603', 'UNITECH', 'Delmas 34', 'Dorestan', '0000-00-00 00:00:00', 0);

-- --------------------------------------------------------

--
-- Structure de la table `dev`
--

CREATE TABLE `dev` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `numero` int(11) NOT NULL,
  `ecoleid` varchar(255) NOT NULL,
  `url` text NOT NULL,
  `note` int(11) DEFAULT NULL,
  `note2` text NOT NULL,
  `salleid` int(11) NOT NULL,
  `nivo` varchar(255) NOT NULL,
  `eleveid` int(11) NOT NULL,
  `statut` int(11) DEFAULT NULL,
  `statut1` int(11) DEFAULT NULL,
  `devid` varchar(8) NOT NULL,
  `salle` text NOT NULL,
  `numero1` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `dev`
--

INSERT INTO `dev` (`id`, `nom`, `prenom`, `date`, `numero`, `ecoleid`, `url`, `note`, `note2`, `salleid`, `nivo`, `eleveid`, `statut`, `statut1`, `devid`, `salle`, `numero1`) VALUES
(1, 'Au', 'i', '2021-11-23 14:22:14', 1234567, 'rf.thtiy', 'aaa', 45, '\r\n\r\n', 0, 'Niveau 1', 614, NULL, 1, 'aMWUl6', 'Mathematique', 43799235);

-- --------------------------------------------------------

--
-- Structure de la table `devoir`
--

CREATE TABLE `devoir` (
  `id` int(11) NOT NULL,
  `titre` varchar(255) NOT NULL,
  `liens` text NOT NULL,
  `salleid` int(11) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `ecoleid` varchar(255) NOT NULL,
  `remise` date NOT NULL,
  `acces` int(11) DEFAULT NULL,
  `profid` varchar(15) NOT NULL,
  `devid` varchar(11) NOT NULL,
  `niveau` varchar(255) NOT NULL,
  `nivo` int(11) NOT NULL,
  `matiere` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `devoir`
--

INSERT INTO `devoir` (`id`, `titre`, `liens`, `salleid`, `date`, `ecoleid`, `remise`, `acces`, `profid`, `devid`, `niveau`, `nivo`, `matiere`) VALUES
(3, 'm', 'dokimantasyon Ajan(e-stock).pdf', 98079, '2021-06-08 08:08:22', '3gb,.t.w', '2021-06-07', 0, '6543a', 'bAG0eh', 'NSI', 25, 'krey'),
(4, 'nn', 'Liste de presence.docx', 98079, '2021-06-08 08:08:16', '3gb,.t.w', '2021-06-07', 0, '6543a', 'b8L351', 'NSI', 25, 'krey'),
(5, 'arithmetique', 'dokimantasyon Ajan(e-stock).pdf', 761600, '2021-11-23 14:31:30', 'rf.thtiy', '2021-07-28', 0, '12345678990', 'B4zmF9', 'Niveau 1', 26, 'Mathematique'),
(6, 'jou', 'dokimantasyon Ajan(e-stock).pdf', 193221, '2021-11-23 14:41:01', 'rf.thtiy', '2021-08-06', 0, '1234567', 'eyT14P', 'Niveau 1', 26, 'Mathematique');

-- --------------------------------------------------------

--
-- Structure de la table `discussion`
--

CREATE TABLE `discussion` (
  `id` int(11) NOT NULL,
  `ecoleid` varchar(255) NOT NULL,
  `salleid` int(11) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `nom` varchar(255) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `contenue` text NOT NULL,
  `profid` int(11) NOT NULL,
  `eleveid` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `discussion`
--

INSERT INTO `discussion` (`id`, `ecoleid`, `salleid`, `date`, `nom`, `prenom`, `contenue`, `profid`, `eleveid`) VALUES
(1, 'kvCe9hb1', 491470, '2021-02-28 15:18:17', 'Augustin', 'Cols', 'Bienvenue les eleves', 12, 0),
(2, 'kvCe9hb1', 267164, '2021-03-24 14:20:39', 'Augustin', 'Cols', 'Bonjour', 12, 0),
(3, '3gb,.t.w', 98079, '2021-06-06 20:27:05', 'AUGUSTIN', 'Cols', 'kkj', 36, 0),
(4, '3gb,.t.w', 98079, '2021-06-06 20:27:17', 'AUGUSTIN', 'Cols', 'krey la komanse timoun', 36, 0),
(5, 'rf.thtiy', 761600, '2021-07-24 14:18:54', 'AUGUSTIN', 'Claudio', 'krey la komanse timoun', 38, 0),
(6, 'rf.thtiy', 193221, '2021-07-31 23:32:38', 'hjg', 'augustin', 'Bienvenue l', 0, 0),
(7, 'rf.thtiy', 193221, '2021-12-19 01:48:34', 'Au', 'i', 'jhk', 0, 0),
(8, '', 761600, '2021-12-19 02:31:17', 'augu', 'a', ' \r\nete vre \r\n\r\n\r\n\r\n', 41, 0),
(9, '', 761600, '2021-12-19 02:31:32', 'augu', 'a', ' tibef la\r\n\r\n\r\n\r\n', 41, 0),
(10, '', 761600, '2021-12-19 02:31:50', 'augu', 'a', ' koii\r\njugutu\r\njguhh\r\nkhug\r\n\r\n\r\n\r\n\r\n', 41, 0),
(11, 'rf.thtiy', 193221, '2022-06-20 16:19:51', 'Au', 'i', 'welcome', 0, 0),
(12, 'rf.thtiy', 193221, '2022-06-20 16:20:10', 'Au', 'i', ' E krek ti bef', 0, 0),
(13, 'rf.thtiy', 193221, '2022-06-20 16:24:38', 'Au', 'i', 'ok ti zanmi', 0, 0),
(14, 'rf.thtiy', 193221, '2022-06-22 04:51:06', 'hjg', 'augustin', ' E krek ti bef', 0, 0),
(15, 'rf.thtiy', 193221, '2022-06-22 04:51:37', 'hjg', 'augustin', 'boom', 0, 0);

-- --------------------------------------------------------

--
-- Structure de la table `document`
--

CREATE TABLE `document` (
  `id` int(11) NOT NULL,
  `titre` text NOT NULL,
  `salleid` varchar(15) NOT NULL,
  `ecoleid` varchar(15) NOT NULL,
  `liens` text NOT NULL,
  `profid` varchar(255) NOT NULL,
  `acces` int(11) NOT NULL,
  `docid` varchar(255) NOT NULL,
  `niveau` varchar(255) NOT NULL,
  `nivo` varchar(255) NOT NULL,
  `matiere` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `document`
--

INSERT INTO `document` (`id`, `titre`, `salleid`, `ecoleid`, `liens`, `profid`, `acces`, `docid`, `niveau`, `nivo`, `matiere`, `date`) VALUES
(1, 'mk', '193221', 'rf.thtiy', 'dokimantasyon Ajan(e-stock).pdf', '1234567', 0, 'tk8Jwe', 'Niveau 1', '26', 'Mathematique', '2021-07-31 22:49:52');

-- --------------------------------------------------------

--
-- Structure de la table `economat`
--

CREATE TABLE `economat` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `identifiant` varchar(15) NOT NULL,
  `montant_payer` float NOT NULL,
  `balance` float NOT NULL,
  `observation` text NOT NULL,
  `devise` varchar(10) NOT NULL,
  `responsableid` varchar(15) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `date_enreg` date NOT NULL,
  `ecoleid` varchar(15) NOT NULL,
  `periode` text NOT NULL,
  `periodeid` varchar(255) NOT NULL,
  `nivo` varchar(250) NOT NULL,
  `nivoid` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `economat`
--

INSERT INTO `economat` (`id`, `nom`, `prenom`, `identifiant`, `montant_payer`, `balance`, `observation`, `devise`, `responsableid`, `date`, `date_enreg`, `ecoleid`, `periode`, `periodeid`, `nivo`, `nivoid`) VALUES
(1, 'hb', 'Junior Eric', '', 0, 0, '', '', '', '0000-00-00 00:00:00', '0000-00-00', '', '', '', '', ''),
(2, 'hb', 'Junior Eric', 'hb', 6, 1, '', '', 'AUS30766', '0000-00-00 00:00:00', '0000-00-00', '', '', '', '', ''),
(3, 'hb', 'Junior Eric', 'hb', 5, 0, '', '', 'AUS30766', '2021-06-12 08:27:17', '2021-06-12', '3gb,.t.w', '', '', '', ''),
(4, 'hb', 'Junior Eric', 'hb', 5, 3, '', '', 'AUS30766', '2021-06-12 08:28:17', '2021-06-12', '3gb,.t.w', '', '', '', ''),
(5, 'hb', 'Junior Eric', 'hb', 5, 3, '', '', 'AUS30766', '2021-06-12 08:33:05', '2021-06-12', '3gb,.t.w', '', '', '', ''),
(6, 'dgfhj', 'kjio', 'DGKJ0322', 1, 0, '', '', 'AUS30766', '2021-06-12 08:48:34', '2021-06-12', '3gb,.t.w', '', '', '', ''),
(7, 'dgfhj', 'kjio', 'DGKJ0322', 1, 0, '', '', 'AUS30766', '2021-06-12 08:53:24', '2021-06-12', '3gb,.t.w', 'bhui', '150654943', '', ''),
(8, 'hjg', 'augustin', 'HJAU7307', 82, 4, '', '', 'AUCO26578', '2021-07-26 11:48:18', '2021-07-26', 'rf.thtiy', 'Periode 1', '941552935', '', ''),
(9, 'hjg', 'augustin', 'HJAU7307', 0, 0, '', '', '', '2021-12-27 01:10:47', '0000-00-00', '', '', '', '', ''),
(10, 'hjg', 'augustin', 'HJAU7307', 890, 67890, '', '', 'AUCO26578', '2021-12-27 01:11:41', '2021-12-27', 'rf.thtiy', 'Periode 1', '941552935', '', ''),
(11, 'hjg', 'augustin', 'HJAU7307', 45.9, 55.78, '', '', 'AUCO26578', '2021-12-27 01:23:12', '2021-12-27', 'rf.thtiy', 'Periode 1', '941552935', '', ''),
(12, 'hjg', 'augustin', 'HJAU7307', 45.9, 55.78, '', '', 'AUCO26578', '2021-12-27 01:23:53', '2021-12-27', 'rf.thtiy', 'Periode 1', '941552935', '', ''),
(13, 'hjg', 'augustin', 'HJAU7307', 45.9, 55.76, '', '', 'AUCO26578', '2021-12-27 01:28:22', '2021-12-27', 'rf.thtiy', 'Periode 1', '941552935', 'Niveau 1', '26'),
(14, 'hjg', 'augustin', 'HJAU7307', 567.78, 55.78, '', '', 'AUCO26578', '2021-12-27 01:29:18', '2021-12-27', 'rf.thtiy', 'aPeriode 1', '73445867', 'Niveau 1', '26');

-- --------------------------------------------------------

--
-- Structure de la table `eleve`
--

CREATE TABLE `eleve` (
  `id` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `tel` int(11) NOT NULL,
  `pass` text NOT NULL,
  `statut` int(11) DEFAULT NULL,
  `mail` text NOT NULL,
  `identifiant` varchar(20) NOT NULL,
  `sexe` varchar(10) NOT NULL,
  `classeid` text NOT NULL,
  `ecoleid` varchar(255) NOT NULL,
  `numero` int(11) NOT NULL,
  `nivo` int(11) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `enregistreur_id` varchar(15) NOT NULL,
  `date_enreg` date NOT NULL,
  `qrcode` varchar(255) NOT NULL,
  `acces` int(11) NOT NULL,
  `educa_acces` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `eleve`
--

INSERT INTO `eleve` (`id`, `nom`, `prenom`, `tel`, `pass`, `statut`, `mail`, `identifiant`, `sexe`, `classeid`, `ecoleid`, `numero`, `nivo`, `date`, `enregistreur_id`, `date_enreg`, `qrcode`, `acces`, `educa_acces`) VALUES
(610, 'dgfhj', 'kjio', 1234567890, 'pass1234', 0, 'augustinclos@groupnitro.com', 'DGKJ0322', 'Masculin', 'NSI', '3gb,.t.w', 25599958, 25, '2021-06-06 20:58:46', 'JHEJ670001', '2021-06-06', 'DGKJ0322.png', 0, 0),
(609, 'hb', 'Junior Eric', 123456, 'pass1234', 0, 'nbjn@gmaiil.com', 'HBJU6203', 'Feminin', 'NSI', '3gb,.t.w', 18536844, 25, '2021-06-06 20:44:30', 'JHEJ670001', '2021-06-06', 'HBJU6203.png', 0, 0),
(611, 'hjg', 'augustin', 5666, 'pass12345', 0, 'augustincols@gmail.com', 'HJAU7307', 'Masculin', 'Niveau 1', 'rf.thtiy', 80935427, 26, '2022-06-21 18:34:47', 'AUGU510720', '2021-07-23', 'HJAU7307.png', 1, 0),
(612, 'Au', 'i', 36232110, 'pass12345', 0, 'juniormaximecesar2828@gmail.com', 'AUI3943', 'Masculin', 'Niveau 1', 'rf.thtiy', 78814516, 26, '2022-06-20 15:07:44', 'AUGU510720', '2021-10-27', 'AUI3943.png', 1, 0),
(613, 'Au', 'i', 36232110, 'pass1234', 0, 'juniormaximecesar2828@gmail.com', 'AUI5195', 'Masculin', 'Niveau 1', 'rf.thtiy', 74693554, 26, '2021-10-29 14:29:39', 'AUGU510720', '2021-10-27', 'AUI5195.png', 1, 0),
(614, 'Au', 'i', 36232110, 'admin1234', 0, 'juniormaximecesar2828@gmail.com', 'AUI4245', 'Masculin', 'Niveau 1', 'rf.thtiy', 43799235, 26, '2021-12-19 01:47:00', 'AUGU510720', '2021-10-27', 'AUI4245.png', 1, 0);

-- --------------------------------------------------------

--
-- Structure de la table `employer`
--

CREATE TABLE `employer` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `sexe` varchar(15) NOT NULL,
  `numero_identite` bigint(20) NOT NULL,
  `mail` varchar(255) NOT NULL,
  `tel` varchar(15) NOT NULL,
  `poste` text NOT NULL,
  `posteid` varchar(15) NOT NULL,
  `ecoleid` varchar(15) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `qrcode` varchar(20) NOT NULL,
  `acces` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `employer`
--

INSERT INTO `employer` (`id`, `nom`, `prenom`, `sexe`, `numero_identite`, `mail`, `tel`, `poste`, `posteid`, `ecoleid`, `date`, `qrcode`, `acces`) VALUES
(1, 'AUGUSTIN', 'aasduio', '', 0, '', '', '', '', '', '2021-06-07 10:50:13', '0', 0),
(2, 'AUGUSTIN', 'aasduio', 'Masculin', 456, '', '', '', '', '', '2021-06-07 10:51:01', '0', 0),
(3, 'AUGUSTIN', 'augustin', 'Masculin', 67890, 'augustincols@groupnitro.com', '22', 'Superviseur', '799TZ9', '3gb,.t.w', '2021-06-09 22:09:46', '0', 0),
(4, 'AUGUSTIN', 's', 'Feminin', 1234567890, 'augustincols@groupnitro.com', '7', 'Superviseur', '799TZ9', '3gb,.t.w', '2021-06-07 11:21:18', '1234567890', 1),
(5, 'Augustin', '3', 'Masculin', 90, 'augustincols@groupnitro.com', '855', 'Superviseur', '799TZ9', '3gb,.t.w', '2021-06-07 16:24:47', '90.png', 0),
(6, 'AUGUSTIN', 'Cols Rithchy', 'Masculin', 12346789, 'augustincols@groupnitro.com', '1234567', 'Informaticien', 'a0mzPh', 'rf.thtiy', '2021-07-23 11:24:12', '12346789.png', 0),
(7, 'revolus', 'jeandany', 'Masculin', 56789, 'jeandanyrevolutionnaire@gmail.com', '+50948021482', 'enternet', '73p2lX', 'm,fb70kg', '2021-08-28 17:49:54', '56789.png', 1);

-- --------------------------------------------------------

--
-- Structure de la table `etablissement`
--

CREATE TABLE `etablissement` (
  `id` int(11) NOT NULL,
  `nom_e` varchar(255) NOT NULL,
  `nom_d` varchar(255) NOT NULL,
  `mail` varchar(255) NOT NULL,
  `tel` varchar(20) NOT NULL,
  `pass` text NOT NULL,
  `adresse` text NOT NULL,
  `ecoleid` varchar(255) NOT NULL,
  `date_enreg` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `acces` int(11) DEFAULT NULL,
  `date_y` date NOT NULL,
  `identifiant` varchar(15) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `etablissement`
--

INSERT INTO `etablissement` (`id`, `nom_e`, `nom_d`, `mail`, `tel`, `pass`, `adresse`, `ecoleid`, `date_enreg`, `acces`, `date_y`, `identifiant`) VALUES
(10, 'Ether', 'AUGUSTIN', 'mail', '4567890', 'pass1234', 'n', 'rf.thtiy', '2021-10-30 13:33:08', 1, '0000-00-00', 'AUGU718026'),
(9, 'OKA ', 'NUMA', 'mail', '998', 'pass1234', 'jj', '3gb,.t.w', '2021-06-05 13:49:54', 1, '0000-00-00', 'NUMA025703'),
(11, 'enternet', 'jeandany revolus', 'mail', '+50948021482', 'pass1234', 'delmas32 rue nathan', 'm,fb70kg', '2021-08-28 16:09:09', 1, '0000-00-00', 'JEAN853819'),
(12, '', '2020', 'mail', '', 'admin1234', '', '1kdh6bhm', '2021-12-27 01:55:51', NULL, '0000-00-00', '2020492158');

-- --------------------------------------------------------

--
-- Structure de la table `infopalmares`
--

CREATE TABLE `infopalmares` (
  `id` int(11) NOT NULL,
  `ecoleid` varchar(15) NOT NULL,
  `info` text NOT NULL,
  `infoid` varchar(15) NOT NULL,
  `acces` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `infopalmares`
--

INSERT INTO `infopalmares` (`id`, `ecoleid`, `info`, `infoid`, `acces`) VALUES
(2, '3gb,.t.w', 'Session I', '437Dtfy9', 0),
(3, '3gb,.t.w', 'Mois', 'wOs3u652', 0),
(4, '3gb,.t.w', 'Versement 1', '9gjyWFMY', 0),
(5, '3gb,.t.w', 'kk', 'Ais85u94', 0),
(6, '3gb,.t.w', 'h', 'NOmzLSpZ', 0),
(7, '3gb,.t.w', 'n', 'lG1957Fr', 0),
(8, '3gb,.t.w', 'bhui', '8hD57a7g', 0),
(9, '3gb,.t.w', 'k', '86Kiq9k5', 0),
(10, '3gb,.t.w', 'j', '247sC26Y', 0),
(11, '3gb,.t.w', 'hljh', 'EwLba90v', 0),
(12, '3gb,.t.w', 'aa', 'fD27E1HK', 0),
(13, '3gb,.t.w', 'aa', 'MVH74E5Z', 0),
(14, 'rf.thtiy', 'etape 1', 'sBfHR46F', 0);

-- --------------------------------------------------------

--
-- Structure de la table `matiere`
--

CREATE TABLE `matiere` (
  `id` int(11) NOT NULL,
  `matiere` varchar(255) NOT NULL,
  `ecoleid` varchar(30) NOT NULL,
  `mat_id` int(11) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `matiere`
--

INSERT INTO `matiere` (`id`, `matiere`, `ecoleid`, `mat_id`, `date`) VALUES
(1, 'PHP', '80xdKNgt', 52935784, '2021-02-04 14:44:10'),
(4, 'Anglais', 'jkd8GwPV', 37855140, '2021-02-25 13:20:18'),
(7, 'Sciences Sociales', 'jkd8GwPV', 92580028, '2021-02-25 13:20:56'),
(10, 'Communication Francaise', 'jkd8GwPV', 1965480, '2021-02-26 14:56:25'),
(11, 'Biologie', 'jkd8GwPV', 77900126, '2021-02-26 15:01:24'),
(12, 'Chimie', 'jkd8GwPV', 26388145, '2021-02-26 15:03:12'),
(13, 'SVTE', 'jkd8GwPV', 64305076, '2021-02-26 15:51:53'),
(14, 'Methodologie', 'jkd8GwPV', 81339957, '2021-02-26 15:54:58'),
(15, 'Sciences Physiques', 'jkd8GwPV', 89284607, '2021-02-26 16:09:12'),
(16, 'Mathematiques', 'jkd8GwPV', 50758104, '2021-02-26 16:10:43'),
(17, 'Analyse', 'jkd8GwPV', 49673415, '2021-02-26 16:11:01'),
(18, 'Francais', 'jkd8GwPV', 75071950, '2021-02-26 16:25:35'),
(19, 'Francais', 'jkd8GwPV', 17893927, '2021-02-26 16:57:22'),
(20, 'Matiere 1', 'jkd8GwPV', 62914550, '2021-02-28 14:47:06'),
(21, 'Matiere 2', 'jkd8GwPV', 36924844, '2021-02-28 14:47:20'),
(22, 'Matiere 3', 'jkd8GwPV', 96751352, '2021-02-28 14:47:33'),
(23, 'Mat 1', 'kvCe9hb1', 77426211, '2021-02-28 15:04:24'),
(24, 'Mat 2', 'kvCe9hb1', 10893687, '2021-02-28 15:04:35'),
(26, 'Vidéographie', 'sveWjaXg', 35449198, '2021-03-23 19:31:40'),
(27, 'Infographie', 'kvCe9hb1', 34646170, '2021-03-24 13:57:21'),
(28, 'Programation V.B', '80xdKNgt', 65124612, '2021-03-24 16:01:38'),
(29, 'Montage Video ', 'sveWjaXg', 15032513, '2021-03-24 16:35:51'),
(30, 'Linux', '80xdKNgt', 62481560, '2021-03-26 08:59:33'),
(31, 'Oracle BDD', '80xdKNgt', 23139041, '2021-03-26 09:00:01'),
(32, 'S.I', '80xdKNgt', 16058371, '2021-03-26 09:02:38'),
(33, 'UML', '80xdKNgt', 5703683, '2021-03-27 00:13:51'),
(34, 'Notion de base sur les réseaux ', '80xdKNgt', 75002463, '2021-03-27 00:18:39'),
(35, 'Analyse et Modélisation', '80xdKNgt', 69115198, '2021-03-27 00:24:26'),
(36, 'Programmation web /Serveur 1 ', '80xdKNgt', 69396702, '2021-03-27 00:26:05'),
(38, 'c', '3gb,.t.w', 92740351, '2021-06-04 21:44:31'),
(39, 'krey', '3gb,.t.w', 48193034, '2021-06-04 23:41:43'),
(40, 'Mathematique', 'rf.thtiy', 51439782, '2021-07-24 13:48:27'),
(41, 'Chimie', 'rf.thtiy', 59884904, '2021-07-24 14:04:58');

-- --------------------------------------------------------

--
-- Structure de la table `message`
--

CREATE TABLE `message` (
  `id` int(11) NOT NULL,
  `nom` varchar(20) NOT NULL,
  `mail` varchar(250) NOT NULL,
  `message` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `statut` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `palmacontenu`
--

CREATE TABLE `palmacontenu` (
  `id` int(11) NOT NULL,
  `palmaid` int(11) NOT NULL,
  `ecoleid` varchar(25) NOT NULL,
  `salleid` int(11) NOT NULL,
  `nom` varchar(250) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `info` text NOT NULL,
  `salle` text NOT NULL,
  `nivo` text NOT NULL,
  `nivoid` int(11) NOT NULL,
  `note` int(11) NOT NULL,
  `eleveid` int(11) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `profid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `palmacontenu`
--

INSERT INTO `palmacontenu` (`id`, `palmaid`, `ecoleid`, `salleid`, `nom`, `prenom`, `info`, `salle`, `nivo`, `nivoid`, `note`, `eleveid`, `date`, `profid`) VALUES
(25, 63832704, 'rf.thtiy', 193221, 'hjg', 'augustin', 'etape 1', 'Mathematique', 'Niveau 1', 26, 7, 80935427, '2021-11-23 15:17:28', 1234567);

-- --------------------------------------------------------

--
-- Structure de la table `palmares`
--

CREATE TABLE `palmares` (
  `id` int(11) NOT NULL,
  `salleid` int(11) NOT NULL,
  `ecoleid` varchar(25) NOT NULL,
  `info` text NOT NULL,
  `profid` bigint(20) NOT NULL,
  `salle` text NOT NULL,
  `nivo` text NOT NULL,
  `nivoid` int(11) NOT NULL,
  `annee` varchar(25) NOT NULL,
  `palmaid` varchar(30) NOT NULL,
  `note` int(11) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `palmares`
--

INSERT INTO `palmares` (`id`, `salleid`, `ecoleid`, `info`, `profid`, `salle`, `nivo`, `nivoid`, `annee`, `palmaid`, `note`, `date`) VALUES
(30, 98079, '3gb,.t.w', '437Dtfy9', 6543, 'krey', 'NSI', 25, '2020-2021', '61145046', 8, '2021-06-06 23:19:46'),
(31, 578801, '3gb,.t.w', '437Dtfy9', 6543, 'c', 'NSI', 25, '2020-2021', '05791908', 5, '2021-06-06 23:26:09'),
(32, 98079, '3gb,.t.w', '437Dtfy9', 6543, 'krey', 'NSI', 25, '2020-2021', '62457351', 4, '2021-06-06 23:26:25'),
(33, 98079, '3gb,.t.w', 'Session I', 6543, 'krey', 'NSI', 25, '2020-2021', '11406305', 4, '2021-06-06 23:27:15'),
(34, 761600, 'rf.thtiy', 'etape 1', 2147483647, 'Mathematique', 'Niveau 1', 26, '2020-2021', '68153495', 79, '2021-07-24 14:20:34'),
(35, 761600, 'rf.thtiy', 'etape 1', 2147483647, 'Mathematique', 'Niveau 1', 26, '2020-2021', '78415125', 899, '2021-07-24 14:21:24'),
(36, 761600, 'rf.thtiy', 'etape 1', 12345678990, 'Mathematique', 'Niveau 1', 26, '2020-2021', '63926093', 900, '2021-07-24 14:22:28'),
(37, 193221, 'rf.thtiy', 'etape 1', 1234567, 'Mathematique', 'Niveau 1', 26, '2020-2021', '63832704', 11, '2021-07-31 22:55:03'),
(38, 193221, 'rf.thtiy', '', 1234567, 'Mathematique', 'Niveau 1', 26, '2021-2022', '97207419', 3, '2021-12-18 17:46:19'),
(39, 193221, 'rf.thtiy', '', 1234567, 'Mathematique', 'Niveau 1', 26, '2021-2022', '23932628', 2, '2021-12-18 17:50:18'),
(40, 193221, 'rf.thtiy', '', 1234567, 'Mathematique', 'Niveau 1', 26, '2021-2022', '79869315', 2, '2021-12-18 17:57:42'),
(41, 193221, 'rf.thtiy', '', 1234567, 'Mathematique', 'Niveau 1', 26, '2021-2022', '68470494', 9, '2021-12-18 17:59:28'),
(42, 193221, 'rf.thtiy', '', 1234567, 'Mathematique', 'Niveau 1', 26, '2021-2022', '47573688', 7, '2021-12-18 17:59:47'),
(43, 193221, 'rf.thtiy', '', 1234567, 'Mathematique', 'Niveau 1', 26, '2021-2022', '14732903', 8, '2021-12-18 18:00:30'),
(44, 193221, 'rf.thtiy', '', 1234567, 'Mathematique', 'Niveau 1', 26, '2021-2022', '32508765', 8, '2021-12-18 18:01:35'),
(45, 193221, 'rf.thtiy', '', 1234567, 'Mathematique', 'Niveau 1', 26, '2021-2022', '94973688', 9, '2021-12-18 18:02:51');

-- --------------------------------------------------------

--
-- Structure de la table `periode_paiement`
--

CREATE TABLE `periode_paiement` (
  `id` int(11) NOT NULL,
  `periode` text NOT NULL,
  `periodeid` int(11) NOT NULL,
  `ecoleid` varchar(15) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `periode_paiement`
--

INSERT INTO `periode_paiement` (`id`, `periode`, `periodeid`, `ecoleid`, `date`) VALUES
(2, 'bhui', 150654943, '3gb,.t.w', '2021-06-09 10:39:39'),
(3, 'k', 434590130, '3gb,.t.w', '2021-06-09 10:40:08'),
(4, 'j', 273063724, '3gb,.t.w', '2021-06-09 10:40:46'),
(6, 'lop', 495037705, '3gb,.t.w', '2021-06-09 10:51:36'),
(7, 'Periode 1', 941552935, 'rf.thtiy', '2021-07-26 11:18:05'),
(8, 'aPeriode 1', 73445867, 'rf.thtiy', '2021-12-26 12:42:47');

-- --------------------------------------------------------

--
-- Structure de la table `poste`
--

CREATE TABLE `poste` (
  `id` int(11) NOT NULL,
  `poste` text NOT NULL,
  `ecoleid` varchar(15) NOT NULL,
  `posteid` varchar(15) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `poste`
--

INSERT INTO `poste` (`id`, `poste`, `ecoleid`, `posteid`, `date`) VALUES
(1, 'Superviseur', '3gb,.t.w', '799TZ9', '2021-06-07 07:23:59'),
(2, 'Informaticien', 'rf.thtiy', 'a0mzPh', '2021-07-23 11:22:54'),
(3, 'Poste 1', 'm,fb70kg', 'B6IDU8', '2021-08-28 16:11:50'),
(4, 'informaticien', 'm,fb70kg', '73p2lX', '2021-08-28 16:13:17'),
(5, 'enternet', 'm,fb70kg', 'K2ber3', '2021-08-28 16:21:16');

-- --------------------------------------------------------

--
-- Structure de la table `poste_presence`
--

CREATE TABLE `poste_presence` (
  `id` int(11) NOT NULL,
  `poste` varchar(255) NOT NULL,
  `posteid` varchar(20) NOT NULL,
  `pass` text NOT NULL,
  `ecoleid` varchar(20) NOT NULL,
  `identifiant` varchar(255) NOT NULL,
  `acces` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `poste_presence`
--

INSERT INTO `poste_presence` (`id`, `poste`, `posteid`, `pass`, `ecoleid`, `identifiant`, `acces`) VALUES
(1, 'enternet', '6878066173', 'pass1234', 'm,fb70kg', 'EN78946', 1),
(2, 'jujaxax', '9071242683', 'pass1234', 'm,fb70kg', 'JU82958', 0),
(3, 'Poste1', '0638747354', 'pass1234', 'rf.thtiy', 'PO26672', 1),
(4, 'Poste1', '6481524217', 'pass1234', 'rf.thtiy', 'PO70396', 1);

-- --------------------------------------------------------

--
-- Structure de la table `prof`
--

CREATE TABLE `prof` (
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `mail` varchar(150) NOT NULL,
  `pass` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `id` int(11) NOT NULL,
  `tel` int(11) NOT NULL,
  `sexe` varchar(10) NOT NULL,
  `identifiant` varchar(20) NOT NULL,
  `ecoleid` text NOT NULL,
  `acces` int(11) DEFAULT NULL,
  `numero` varchar(14) NOT NULL,
  `qrcode` varchar(30) NOT NULL,
  `badge` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `prof`
--

INSERT INTO `prof` (`nom`, `prenom`, `mail`, `pass`, `date`, `id`, `tel`, `sexe`, `identifiant`, `ecoleid`, `acces`, `numero`, `qrcode`, `badge`) VALUES
('huvup', 'knv', 'augustincols23@gmail.com', 'pass1234', '2021-06-07 11:15:51', 37, 877, 'Homme', 'HUKN4069', '3gb,.t.w', 1, '3456789', '3456789.png', 0),
('AUGUSTIN', 'Cols', 'augustincols@groupnitro.com', 'pass1234', '2021-06-06 12:39:41', 36, 544, 'Homme', 'AUCO0397', '3gb,.t.w', 1, '6543a', '6543a.png', 0),
('AUGUSTIN Cols', 'augustin', 'augustincols@gmail.com', 'pass12345', '2021-12-19 02:26:26', 39, 12345678, 'Homme', 'AUAU5683', 'rf.thtiy', 0, '1234567', '1234567.png', 0),
('revolus', 'jeandany', 'jeandanyrevolutionnaire@gmail.com', 'pass123456', '2022-06-22 04:54:58', 40, 2147483647, 'Homme', 'REJE2488', 'm,fb70kg', 1, '354444', '354444.png', 1),
('augu', 'a', 'augustin@gmail.com', 'pass12345', '2022-01-29 11:11:26', 41, 1234567890, 'Homme', 'AUA6356', 'rf.thtiy', 1, '9876543', '9876543.png', 1),
('Augustin', 'Cols', 'augustincols23@gmail.com', 'pass12345', '2022-01-29 11:11:26', 42, 1234567890, 'Homme', 'AUCO4014', 'rf.thtiy', 1, '9876543', '9876543.png', 1);

-- --------------------------------------------------------

--
-- Structure de la table `proffpass`
--

CREATE TABLE `proffpass` (
  `id` int(11) NOT NULL,
  `mail` varchar(250) NOT NULL,
  `identifiant` varchar(20) NOT NULL,
  `code_recup` varchar(25) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `ecoleid` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `proffpass`
--

INSERT INTO `proffpass` (`id`, `mail`, `identifiant`, `code_recup`, `date`, `ecoleid`) VALUES
(2, 'augustincols@gmail.com', 'AUCO2980', '02363429', '2021-03-24 14:50:02', 'kvCe9hb1');

-- --------------------------------------------------------

--
-- Structure de la table `rapport_connexion`
--

CREATE TABLE `rapport_connexion` (
  `id` int(11) NOT NULL,
  `ecoleid` varchar(255) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `operation` varchar(255) NOT NULL,
  `nom_ecole` text NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `rapport_user`
--

CREATE TABLE `rapport_user` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `ecoleid` varchar(255) NOT NULL,
  `operation` varchar(255) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `qui` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `rapport_user`
--

INSERT INTO `rapport_user` (`id`, `nom`, `prenom`, `ecoleid`, `operation`, `date`, `qui`) VALUES
(1, 'Lovenski', 'cols', '80xdKNgt', 'connexion', '2021-02-04 21:12:40', 'prof'),
(2, 'Lovenski', 'cols', '80xdKNgt', 'deconnexion', '2021-02-04 21:15:11', 'prof'),
(3, 'Arboite', ' Kerdavid', 'jkd8GwPV', 'connexion', '2021-02-26 15:43:41', 'prof'),
(4, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-02-28 15:10:49', 'prof'),
(5, 'Gedeon', 'Jephte', 'jkd8GwPV', 'connexion', '2021-02-28 16:17:22', 'prof'),
(6, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-02-28 16:23:24', 'prof'),
(7, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-02-28 16:54:42', 'prof'),
(8, 'Pyram', 'Nahomie', 'jkd8GwPV', 'connexion', '2021-03-01 12:59:26', 'prof'),
(9, 'Pyram', 'Nahomie', 'jkd8GwPV', 'connexion', '2021-03-01 12:59:48', 'prof'),
(10, 'Pyram', 'Nahomie', 'jkd8GwPV', 'connexion', '2021-03-05 14:05:47', 'prof'),
(11, 'Pyram', 'Nahomie', 'jkd8GwPV', 'connexion', '2021-03-05 14:06:14', 'prof'),
(12, 'Doasainvil', 'Madsen', 'jkd8GwPV', 'connexion', '2021-03-05 14:37:58', 'prof'),
(13, 'Doasainvil', 'Madsen', 'jkd8GwPV', 'connexion', '2021-03-05 14:38:57', 'prof'),
(14, 'Pyram', 'Nahomie', 'jkd8GwPV', 'connexion', '2021-03-05 14:41:08', 'prof'),
(15, 'Pyram', 'Nahomie', 'jkd8GwPV', 'connexion', '2021-03-06 11:56:45', 'prof'),
(16, 'Pyram', 'Nahomie', 'jkd8GwPV', 'connexion', '2021-03-06 11:58:04', 'prof'),
(17, 'Pyram', 'Nahomie', 'jkd8GwPV', 'connexion', '2021-03-06 12:03:41', 'prof'),
(18, 'Pyram', 'Nahomie', 'jkd8GwPV', 'connexion', '2021-03-06 12:09:51', 'prof'),
(19, 'Pyram', 'Nahomie', 'jkd8GwPV', 'connexion', '2021-03-06 12:18:12', 'prof'),
(20, 'Pyram', 'Nahomie', 'jkd8GwPV', 'connexion', '2021-03-06 12:42:14', 'prof'),
(21, 'Gedeon', 'Jephte', 'jkd8GwPV', 'connexion', '2021-03-06 12:48:24', 'prof'),
(22, 'Gedeon', 'Jephte', 'jkd8GwPV', 'connexion', '2021-03-06 12:49:10', 'prof'),
(23, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-03-06 12:51:51', 'prof'),
(24, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-03-06 12:52:04', 'prof'),
(25, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-03-06 12:52:20', 'prof'),
(26, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-03-06 12:52:23', 'prof'),
(27, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-03-06 12:52:26', 'prof'),
(28, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-03-06 12:53:21', 'prof'),
(29, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-03-06 12:56:15', 'prof'),
(30, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-03-06 12:56:46', 'prof'),
(31, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-03-06 12:57:04', 'prof'),
(32, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-03-06 12:57:14', 'prof'),
(33, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-03-06 12:57:38', 'prof'),
(34, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-03-06 12:57:56', 'prof'),
(35, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-03-06 12:58:36', 'prof'),
(36, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-03-06 12:59:12', 'prof'),
(37, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-03-06 12:59:18', 'prof'),
(38, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-03-06 13:04:17', 'prof'),
(39, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-03-06 13:04:53', 'prof'),
(40, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-03-06 13:10:22', 'prof'),
(41, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-03-06 13:41:49', 'prof'),
(42, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-03-06 14:12:47', 'prof'),
(43, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-03-06 14:16:15', 'prof'),
(44, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-03-06 14:17:53', 'prof'),
(45, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-03-06 14:18:10', 'prof'),
(46, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-03-06 14:29:08', 'prof'),
(47, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-03-06 14:30:23', 'prof'),
(48, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-03-06 14:43:07', 'prof'),
(49, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-03-06 14:43:51', 'prof'),
(50, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-03-08 12:04:57', 'prof'),
(51, 'Metelus', 'Pierre Richard', 'jkd8GwPV', 'connexion', '2021-03-08 13:56:13', 'prof'),
(52, 'Metelus', 'Pierre Richard', 'jkd8GwPV', 'deconnexion', '2021-03-08 14:00:19', 'prof'),
(53, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-03-11 23:14:18', 'prof'),
(54, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-03-14 13:24:58', 'prof'),
(55, 'Augustin', 'Cols', 'kvCe9hb1', 'connexion', '2021-03-24 14:14:40', 'prof'),
(56, 'Augustin', 'Cols', 'kvCe9hb1', 'deconnexion', '2021-03-24 14:24:39', 'prof'),
(57, 'Ulysse', 'Richardson', 'sveWjaXg', 'connexion', '2021-03-24 16:39:59', 'prof'),
(58, 'Augustin', 'Cols', '80xdKNgt', 'connexion', '2021-04-24 10:44:12', 'prof');

-- --------------------------------------------------------

--
-- Structure de la table `recuperationeta`
--

CREATE TABLE `recuperationeta` (
  `id` int(11) NOT NULL,
  `mail` varchar(250) NOT NULL,
  `recu` text NOT NULL,
  `ecoleid` varchar(20) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `identifiant` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `recuperationeta`
--

INSERT INTO `recuperationeta` (`id`, `mail`, `recu`, `ecoleid`, `date`, `identifiant`) VALUES
(4, 'mail', '67743814', 'rf.thtiy', '2021-10-25 19:31:27', ''),
(10, 'mail', '80883453', 'm,fb70kg', '2021-10-25 19:44:55', ''),
(11, 'mail', '99465721', 'm,fb70kg', '2021-11-23 05:22:14', 'JEAN853819');

-- --------------------------------------------------------

--
-- Structure de la table `recuperationetudiant`
--

CREATE TABLE `recuperationetudiant` (
  `id` int(11) NOT NULL,
  `identifiant` varchar(30) NOT NULL,
  `code` int(11) NOT NULL,
  `ecoleid` text NOT NULL,
  `mail` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `recuperationetudiant`
--

INSERT INTO `recuperationetudiant` (`id`, `identifiant`, `code`, `ecoleid`, `mail`) VALUES
(5, 'DGKJ0322', 9719682, '3gb,.t.w', 'augustinclos@groupnitro.com');

-- --------------------------------------------------------

--
-- Structure de la table `recuperationprof`
--

CREATE TABLE `recuperationprof` (
  `id` int(11) NOT NULL,
  `mail` varchar(255) NOT NULL,
  `identifiant` varchar(10) NOT NULL,
  `code` varchar(20) NOT NULL,
  `ecoleid` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `recuperationprof`
--

INSERT INTO `recuperationprof` (`id`, `mail`, `identifiant`, `code`, `ecoleid`) VALUES
(1, 'augustincols@groupnitro.com', 'AUCO0397', '39615604', '3gb,.t.w');

-- --------------------------------------------------------

--
-- Structure de la table `resp_economat`
--

CREATE TABLE `resp_economat` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `numero_identite` bigint(20) NOT NULL,
  `identifiant` varchar(15) NOT NULL,
  `pass` text NOT NULL,
  `ecoleid` varchar(15) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `acces` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `resp_economat`
--

INSERT INTO `resp_economat` (`id`, `nom`, `prenom`, `numero_identite`, `identifiant`, `pass`, `ecoleid`, `date`, `acces`) VALUES
(1, 'AUGUSTIN', 'augustin', 0, 'AUAU83589', 'pass1234', '3gb,.t.w', '2021-06-09 09:48:16', 0),
(2, 'AUGUSTIN', 'augustin', 0, 'AUAU80620', 'pass1234', '3gb,.t.w', '2021-06-09 09:48:51', 0),
(4, 'AUGUSTIN', 's', 1234567890, 'AUS30766', 'pass1234', '3gb,.t.w', '2021-06-10 00:05:55', 1),
(5, 'AUGUSTIN', 'Cols Rithchy', 12346789, 'AUCO26578', 'pass1234', 'rf.thtiy', '2021-07-26 11:19:30', 1);

-- --------------------------------------------------------

--
-- Structure de la table `salle`
--

CREATE TABLE `salle` (
  `id` int(11) NOT NULL,
  `matiere` text NOT NULL,
  `ecoleid` varchar(255) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `statut` int(11) DEFAULT NULL,
  `classeid` text NOT NULL,
  `salleid` varchar(50) NOT NULL,
  `classe` varchar(255) NOT NULL,
  `visioid` varchar(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `salle`
--

INSERT INTO `salle` (`id`, `matiere`, `ecoleid`, `date`, `statut`, `classeid`, `salleid`, `classe`, `visioid`) VALUES
(123, 'Mathematique', 'rf.thtiy', '2021-07-31 22:34:30', NULL, '26', '193221', 'Niveau 1', '6CDrW0OecJbdgHN3uSm5L1k5VfB2ZP'),
(119, 'c', '3gb,.t.w', '2021-06-06 20:51:33', NULL, '25', '578801', 'NSI', '5PIpN8SGd253jxB23tDZ1UQlzEJ0Hs'),
(122, 'Mathematique', 'rf.thtiy', '2021-07-24 14:14:05', NULL, '26', '761600', 'Niveau 1', 'PClnq7mFk58Z3r1BK1T42c6XG4xRoN'),
(118, 'krey', '3gb,.t.w', '2021-06-06 12:38:32', NULL, '25', '098079', 'NSI', 'yoeJUGX2zE56M3sbLc4FHCj7m1A09f');

-- --------------------------------------------------------

--
-- Structure de la table `scan_eleve`
--

CREATE TABLE `scan_eleve` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `identifiant` varchar(15) NOT NULL,
  `nivo` text NOT NULL,
  `nivoid` varchar(15) NOT NULL,
  `posteid` varchar(15) NOT NULL,
  `ecoleid` varchar(15) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `date_enreg` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `scan_employer`
--

CREATE TABLE `scan_employer` (
  `nom` varchar(255) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `numero_identite` bigint(20) NOT NULL,
  `poste` text NOT NULL,
  `posteid` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `id` int(11) NOT NULL,
  `ecoleid` varchar(15) NOT NULL,
  `date_energ` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `scan_prof`
--

CREATE TABLE `scan_prof` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `numero_identite` bigint(20) NOT NULL,
  `ecoleid` varchar(15) NOT NULL,
  `date_enreg` date NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `posteid` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `securite`
--

CREATE TABLE `securite` (
  `id` int(11) NOT NULL,
  `ip` varchar(25) NOT NULL,
  `identifiant` varchar(25) NOT NULL,
  `ecoleid` varchar(25) NOT NULL,
  `date_enreg` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `userpass`
--

CREATE TABLE `userpass` (
  `id` int(11) NOT NULL,
  `identifiant` varchar(50) NOT NULL,
  `recu` text NOT NULL,
  `ecoleid` varchar(25) NOT NULL,
  `mail` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `userpass`
--

INSERT INTO `userpass` (`id`, `identifiant`, `recu`, `ecoleid`, `mail`) VALUES
(2, 'LAWE3616', '59671405', 'jkd8GwPV', 'dominiquesavio@gmail.com'),
(4, 'FRMA9724', '22699584', 'jkd8GwPV', 'dominiquesavio@gmail.com'),
(8, 'AUCO1042', '61822794', 'kvCe9hb1', 'augustin@gmail.com'),
(9, 'JEMA7055', '69124787', 'jkd8GwPV', 'dominiquesavio@gmail.com'),
(25, 'AUCO3701', '70446193', 'kvCe9hb1', 'augustincols@gmail.com'),
(28, 'JODA8513', '67505296', 'jkd8GwPV', 'dominiquesavio@gmail.com');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `administration`
--
ALTER TABLE `administration`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `agent`
--
ALTER TABLE `agent`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `annee`
--
ALTER TABLE `annee`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `assignation`
--
ALTER TABLE `assignation`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `avis_ecole`
--
ALTER TABLE `avis_ecole`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `classe`
--
ALTER TABLE `classe`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `connexion`
--
ALTER TABLE `connexion`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `cours`
--
ALTER TABLE `cours`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `demande`
--
ALTER TABLE `demande`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `dev`
--
ALTER TABLE `dev`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `devoir`
--
ALTER TABLE `devoir`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `discussion`
--
ALTER TABLE `discussion`
  ADD PRIMARY KEY (`id`);
ALTER TABLE `discussion` ADD FULLTEXT KEY `contenue` (`contenue`);
ALTER TABLE `discussion` ADD FULLTEXT KEY `nom` (`nom`,`prenom`);

--
-- Index pour la table `document`
--
ALTER TABLE `document`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `economat`
--
ALTER TABLE `economat`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `eleve`
--
ALTER TABLE `eleve`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `numero` (`numero`),
  ADD KEY `numero_2` (`numero`);

--
-- Index pour la table `employer`
--
ALTER TABLE `employer`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `etablissement`
--
ALTER TABLE `etablissement`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `infopalmares`
--
ALTER TABLE `infopalmares`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `matiere`
--
ALTER TABLE `matiere`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `message`
--
ALTER TABLE `message`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `palmacontenu`
--
ALTER TABLE `palmacontenu`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `palmares`
--
ALTER TABLE `palmares`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `palmaid` (`palmaid`);

--
-- Index pour la table `periode_paiement`
--
ALTER TABLE `periode_paiement`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `poste`
--
ALTER TABLE `poste`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `poste_presence`
--
ALTER TABLE `poste_presence`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `prof`
--
ALTER TABLE `prof`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `proffpass`
--
ALTER TABLE `proffpass`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `rapport_connexion`
--
ALTER TABLE `rapport_connexion`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `rapport_user`
--
ALTER TABLE `rapport_user`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `recuperationeta`
--
ALTER TABLE `recuperationeta`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `recuperationetudiant`
--
ALTER TABLE `recuperationetudiant`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `recuperationprof`
--
ALTER TABLE `recuperationprof`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `resp_economat`
--
ALTER TABLE `resp_economat`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `salle`
--
ALTER TABLE `salle`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `scan_eleve`
--
ALTER TABLE `scan_eleve`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `scan_employer`
--
ALTER TABLE `scan_employer`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `scan_prof`
--
ALTER TABLE `scan_prof`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `securite`
--
ALTER TABLE `securite`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `userpass`
--
ALTER TABLE `userpass`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `administration`
--
ALTER TABLE `administration`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `agent`
--
ALTER TABLE `agent`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `annee`
--
ALTER TABLE `annee`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `assignation`
--
ALTER TABLE `assignation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=121;

--
-- AUTO_INCREMENT pour la table `avis_ecole`
--
ALTER TABLE `avis_ecole`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `classe`
--
ALTER TABLE `classe`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT pour la table `connexion`
--
ALTER TABLE `connexion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `cours`
--
ALTER TABLE `cours`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `demande`
--
ALTER TABLE `demande`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `dev`
--
ALTER TABLE `dev`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `devoir`
--
ALTER TABLE `devoir`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `discussion`
--
ALTER TABLE `discussion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT pour la table `document`
--
ALTER TABLE `document`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `economat`
--
ALTER TABLE `economat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT pour la table `eleve`
--
ALTER TABLE `eleve`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=615;

--
-- AUTO_INCREMENT pour la table `employer`
--
ALTER TABLE `employer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `etablissement`
--
ALTER TABLE `etablissement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT pour la table `infopalmares`
--
ALTER TABLE `infopalmares`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT pour la table `matiere`
--
ALTER TABLE `matiere`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT pour la table `message`
--
ALTER TABLE `message`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `palmacontenu`
--
ALTER TABLE `palmacontenu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT pour la table `palmares`
--
ALTER TABLE `palmares`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT pour la table `periode_paiement`
--
ALTER TABLE `periode_paiement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `poste`
--
ALTER TABLE `poste`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `poste_presence`
--
ALTER TABLE `poste_presence`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `prof`
--
ALTER TABLE `prof`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT pour la table `proffpass`
--
ALTER TABLE `proffpass`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `rapport_connexion`
--
ALTER TABLE `rapport_connexion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `rapport_user`
--
ALTER TABLE `rapport_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT pour la table `recuperationeta`
--
ALTER TABLE `recuperationeta`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `recuperationetudiant`
--
ALTER TABLE `recuperationetudiant`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `recuperationprof`
--
ALTER TABLE `recuperationprof`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `resp_economat`
--
ALTER TABLE `resp_economat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `salle`
--
ALTER TABLE `salle`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=124;

--
-- AUTO_INCREMENT pour la table `scan_eleve`
--
ALTER TABLE `scan_eleve`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `scan_employer`
--
ALTER TABLE `scan_employer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `scan_prof`
--
ALTER TABLE `scan_prof`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `securite`
--
ALTER TABLE `securite`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `userpass`
--
ALTER TABLE `userpass`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;
--
-- Base de données : `eshop`
--
CREATE DATABASE IF NOT EXISTS `eshop` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `eshop`;

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

CREATE TABLE `categories` (
  `idcategories` int(11) NOT NULL,
  `idgenre` int(11) DEFAULT NULL,
  `catalog` varchar(30) DEFAULT NULL,
  `type` varchar(40) NOT NULL,
  `urlcategorie` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`idcategories`, `idgenre`, `catalog`, `type`, `urlcategorie`) VALUES
(296853, 1, 'Hauts', 'Vêtement', 'imagesproduit/296853-1.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `client`
--

CREATE TABLE `client` (
  `IdClient` varchar(20) NOT NULL,
  `NomComplet` varchar(40) DEFAULT NULL,
  `Email` varchar(80) DEFAULT NULL,
  `Username` varchar(30) DEFAULT NULL,
  `phone` varchar(50) NOT NULL,
  `genre` varchar(50) NOT NULL,
  `adresse` varchar(100) NOT NULL,
  `Password` varchar(20) DEFAULT NULL,
  `DateCreation` varchar(40) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `client`
--

INSERT INTO `client` (`IdClient`, `NomComplet`, `Email`, `Username`, `phone`, `genre`, `adresse`, `Password`, `DateCreation`) VALUES
('Clients-369508', 'Mara Laguerre', 'mama@yahoo.fr', 'mama', '+50938214803', 'Feminin', 'delmas 51 rue laval', '1234', '31-08-22 06:45:51'),
('Clients-905588', 'mufa lasi', 'mustafaaktas@st.medipol.edu.tr', 'lala', '+50938214803', 'Masculin', 'mustafaaktas@st.medipol.edu.tr', 'kiki40', '09-09-22 01:59:27');

-- --------------------------------------------------------

--
-- Structure de la table `couleur`
--

CREATE TABLE `couleur` (
  `idcouleur` int(11) NOT NULL,
  `nomcouleur` varchar(40) DEFAULT NULL,
  `couleur` varchar(40) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `couleur`
--

INSERT INTO `couleur` (`idcouleur`, `nomcouleur`, `couleur`) VALUES
(1, 'Noir', 'background: #0b090c;'),
(2, 'Blanc', ' background: #ffffff;'),
(3, 'Rouge', 'background: #ed1c24;'),
(4, 'Bleu', 'background: #20315f;'),
(5, 'Jaune', 'background: #FFFF00;'),
(6, 'Gris', 'background: #e5e5e5;');

-- --------------------------------------------------------

--
-- Structure de la table `couleurselectionner`
--

CREATE TABLE `couleurselectionner` (
  `idproduit` varchar(20) DEFAULT NULL,
  `nomcouleur` varchar(50) NOT NULL,
  `couleur` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `couleurselectionner`
--

INSERT INTO `couleurselectionner` (`idproduit`, `nomcouleur`, `couleur`) VALUES
('Produits-288919', 'Noir', 'background: #0b090c;'),
('Produits-288919', 'Rouge', 'background: #ed1c24;'),
('Produits-288919', 'Bleu', 'background: #20315f;'),
('Produits-139276', 'Rouge', 'background: #ed1c24;'),
('Produits-139276', 'Bleu', 'background: #20315f;'),
('Produits-139276', 'Jaune', 'background: #FFFF00;');

-- --------------------------------------------------------

--
-- Structure de la table `livraison`
--

CREATE TABLE `livraison` (
  `idlivraison` varchar(40) NOT NULL,
  `idreservation` varchar(30) DEFAULT NULL,
  `nom` varchar(30) DEFAULT NULL,
  `nif` varchar(30) DEFAULT NULL,
  `datelivraison` varchar(90) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `paiement`
--

CREATE TABLE `paiement` (
  `idpaiement` varchar(30) NOT NULL,
  `idreservation` varchar(30) DEFAULT NULL,
  `nomcarte` varchar(30) DEFAULT NULL,
  `numcarte` varchar(30) DEFAULT NULL,
  `cvc` varchar(30) DEFAULT NULL,
  `datecarte` varchar(50) DEFAULT NULL,
  `datepaiement` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `paiementuti`
--

CREATE TABLE `paiementuti` (
  `idpaiementuti` varchar(30) NOT NULL,
  `idreservation` varchar(30) DEFAULT NULL,
  `nom` varchar(30) DEFAULT NULL,
  `nif` varchar(30) DEFAULT NULL,
  `datepaiement` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `panier`
--

CREATE TABLE `panier` (
  `Idpanier` varchar(30) NOT NULL,
  `IdClient` varchar(20) DEFAULT NULL,
  `idproduit` varchar(20) DEFAULT NULL,
  `taills` varchar(30) DEFAULT NULL,
  `couleurs` varchar(30) DEFAULT NULL,
  `quantite` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `produit`
--

CREATE TABLE `produit` (
  `idproduit` varchar(20) NOT NULL,
  `libelle` varchar(130) DEFAULT NULL,
  `idsouscategories` int(11) NOT NULL,
  `url` varchar(150) DEFAULT NULL,
  `url1` varchar(300) NOT NULL,
  `url2` varchar(300) NOT NULL,
  `texturl` varchar(300) NOT NULL,
  `prix` float DEFAULT NULL,
  `prixma` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `carateristiques` text NOT NULL,
  `motcle` text NOT NULL,
  `label` varchar(100) NOT NULL,
  `statut` varchar(50) NOT NULL,
  `dateenregistrement` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `produit`
--

INSERT INTO `produit` (`idproduit`, `libelle`, `idsouscategories`, `url`, `url1`, `url2`, `texturl`, `prix`, `prixma`, `description`, `carateristiques`, `motcle`, `label`, `statut`, `dateenregistrement`) VALUES
('Produits-139276', 'Top', 898020, 'imagesproduit/Produits-139276-1.jpg', 'imagesproduit/Produits-139276-2.jpg', 'imagesproduit/Produits-139276-3.jpg', 'Top', 8, 9, 'Vous donnant un espace confortable, ce qui vous permet de passer une bonne nuit et un temps confortable à l’intérieur. Hotouch Robe Kimono Courte Femme convient à de nombreuses occasions. Complément parfait à votre routine matinale, plans de soirée détendus, pour la fête de la douche, du cadeau de la Saint-Valentin pour femme, robe de demoiselle d’honneur, fête de poule, matin de mariage, douche nuptiale, jour de spa, cadeau d’anniversaire pour elle', '<p><b>cet habit est different des autres&nbsp;</b></p><ul><li><b>coton 20%</b></li><li><b>piece: solide</b></li></ul>', 'T-shirt', 'Vente', 'Actif', '31-10-22 01:46:29'),
('Produits-288919', 'belle maillot', 898020, 'imagesproduit/Produits-288919-1.jpg', 'imagesproduit/Produits-288919-2.jpg', 'imagesproduit/Produits-288919-3.jpg', 'maillot', 9, 10, 'des vêtements de tous les jours de haute qualité et durables sur lesquels vous pouvez compter. Notre gamme de vêtements pour femmes comprend des chandails en cachemire, des vestes en polaire et en dunte, et plus encore, y compris des options de taille plus. Notre taille constante élimine les conjectures des achats, et chaque pièce est mise à l’épreuve pour maintenir les normes les plus élevées en matière de qualité et de confort.', '<p><br></p><table class=\"table table-bordered\"><tbody><tr><td>coton</td><td>50%</td></tr><tr><td>Polynésie</td><td>30%</td></tr></tbody></table><p><br></p>', 'Mariage', 'Vente', 'Actif', '31-10-22 01:26:51');

-- --------------------------------------------------------

--
-- Structure de la table `produitgenre`
--

CREATE TABLE `produitgenre` (
  `idgenre` int(11) NOT NULL,
  `genre` varchar(25) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `produitgenre`
--

INSERT INTO `produitgenre` (`idgenre`, `genre`) VALUES
(1, 'Femme'),
(2, 'Homme'),
(3, 'Fille'),
(4, 'Garçon');

-- --------------------------------------------------------

--
-- Structure de la table `produitreserver`
--

CREATE TABLE `produitreserver` (
  `idproduitreserver` int(11) NOT NULL,
  `idreservation` varchar(30) DEFAULT NULL,
  `idproduit` varchar(20) DEFAULT NULL,
  `quantite` int(11) DEFAULT NULL,
  `prix` float DEFAULT NULL,
  `couleurs` varchar(30) DEFAULT NULL,
  `taills` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `reservation`
--

CREATE TABLE `reservation` (
  `idreservation` varchar(30) NOT NULL,
  `IdClient` varchar(20) DEFAULT NULL,
  `quantiteproduit` int(11) DEFAULT NULL,
  `prixtotal` float DEFAULT NULL,
  `payer` int(11) DEFAULT NULL,
  `delivrer` int(11) DEFAULT NULL,
  `datereserver` varchar(60) DEFAULT NULL,
  `finreservation` varchar(60) DEFAULT NULL,
  `etatreservation` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `souscategories`
--

CREATE TABLE `souscategories` (
  `idsouscategories` int(11) NOT NULL,
  `idcategories` int(11) DEFAULT NULL,
  `souscatalog` varchar(100) DEFAULT NULL,
  `urlsouscategories` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `souscategories`
--

INSERT INTO `souscategories` (`idsouscategories`, `idcategories`, `souscatalog`, `urlsouscategories`) VALUES
(898020, 296853, 'T-shirt', 'imagesproduit/898020-1.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `stock`
--

CREATE TABLE `stock` (
  `Idstock` varchar(20) NOT NULL,
  `idproduit` varchar(20) DEFAULT NULL,
  `quantite` int(11) DEFAULT NULL,
  `datestock` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `stock`
--

INSERT INTO `stock` (`Idstock`, `idproduit`, `quantite`, `datestock`) VALUES
('Stock-595682', 'Produits-288919', 0, '31-10-22 01:26:51'),
('Stock-907907', 'Produits-139276', 8, '31-10-22 01:46:29');

-- --------------------------------------------------------

--
-- Structure de la table `taille`
--

CREATE TABLE `taille` (
  `idtaille` int(11) NOT NULL,
  `categories` varchar(60) DEFAULT NULL,
  `taille` varchar(40) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `taille`
--

INSERT INTO `taille` (`idtaille`, `categories`, `taille`) VALUES
(1, 'Vêtement', 'XX-S'),
(2, 'Vêtement', 'X-S'),
(3, 'Vêtement', 'S'),
(4, 'Vêtement', 'M'),
(5, 'Vêtement', 'L'),
(6, 'Vêtement', 'X-L'),
(7, 'Vêtement', 'XX-L'),
(8, 'Chaussures', '3.5'),
(9, 'Chaussures', '4.5'),
(10, 'Chaussures', '4'),
(11, 'Chaussures', '5'),
(12, 'Chaussures', '6');

-- --------------------------------------------------------

--
-- Structure de la table `tailleselectionner`
--

CREATE TABLE `tailleselectionner` (
  `idproduit` varchar(20) DEFAULT NULL,
  `taille` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `tailleselectionner`
--

INSERT INTO `tailleselectionner` (`idproduit`, `taille`) VALUES
('Produits-288919', 'XX-S'),
('Produits-288919', 'X-S'),
('Produits-139276', 'L'),
('Produits-139276', 'X-L');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `Idutilisateur` varchar(20) NOT NULL,
  `NomComplet` varchar(40) DEFAULT NULL,
  `Email` varchar(80) DEFAULT NULL,
  `role` varchar(30) DEFAULT NULL,
  `Username` varchar(30) DEFAULT NULL,
  `Password` varchar(500) DEFAULT NULL,
  `statut` int(11) DEFAULT NULL,
  `codereset` int(11) NOT NULL,
  `DateCreation` varchar(40) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`Idutilisateur`, `NomComplet`, `Email`, `role`, `Username`, `Password`, `statut`, `codereset`, `DateCreation`) VALUES
('utilisateur-317122', 'Mara Widney', 'mama@gmail.com', 'Administrateur', 'Mama', '$2y$10$sM1yxPwwHq1ZnKO3zDg8TOgOZ46iV93acDL0VPR524F/o9BpsF2wC', 1, 0, '2022-10-29'),
('utilisateur-390112', 'Laguerre Kelly', 'laguerrekelly.k@gmail.com', 'Administrateur', 'Kiki', '$2y$10$HJzb.X.oMXaCx9KP9bAYXu.MLzs2n2oyLCf0f7lB7SVBkReXglGGe', 1, 0, '2022-10-30'),
('utilisateur-504199', 'Esproduit', 'Info@esproduits.com', 'Administrateur', 'Es', '$2y$10$gOZu7D7jshoDEGRa6SCJXeVnfB9UN7BwkyikVgF9ydhAfJaGAugRG', 1, 0, '2022-10-08');

-- --------------------------------------------------------

--
-- Structure de la table `wishlist`
--

CREATE TABLE `wishlist` (
  `Idwishlist` varchar(40) NOT NULL,
  `IdClient` varchar(20) NOT NULL,
  `idproduit` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`idcategories`),
  ADD KEY `fk_lcm` (`idgenre`);

--
-- Index pour la table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`IdClient`),
  ADD UNIQUE KEY `uni_emailclient` (`Email`);

--
-- Index pour la table `couleur`
--
ALTER TABLE `couleur`
  ADD PRIMARY KEY (`idcouleur`);

--
-- Index pour la table `couleurselectionner`
--
ALTER TABLE `couleurselectionner`
  ADD KEY `fk_jcm` (`idproduit`);

--
-- Index pour la table `livraison`
--
ALTER TABLE `livraison`
  ADD PRIMARY KEY (`idlivraison`),
  ADD KEY `fk_reserlivraison` (`idreservation`);

--
-- Index pour la table `paiement`
--
ALTER TABLE `paiement`
  ADD PRIMARY KEY (`idpaiement`),
  ADD KEY `fk_reserpaiment` (`idreservation`);

--
-- Index pour la table `paiementuti`
--
ALTER TABLE `paiementuti`
  ADD PRIMARY KEY (`idpaiementuti`),
  ADD KEY `fk_reserpaimentuti` (`idreservation`);

--
-- Index pour la table `panier`
--
ALTER TABLE `panier`
  ADD PRIMARY KEY (`Idpanier`),
  ADD KEY `fk_stock` (`idproduit`),
  ADD KEY `fk_client` (`IdClient`);

--
-- Index pour la table `produit`
--
ALTER TABLE `produit`
  ADD PRIMARY KEY (`idproduit`),
  ADD KEY `idsouscategories` (`idsouscategories`),
  ADD KEY `idsouscategories_2` (`idsouscategories`);

--
-- Index pour la table `produitgenre`
--
ALTER TABLE `produitgenre`
  ADD PRIMARY KEY (`idgenre`);

--
-- Index pour la table `produitreserver`
--
ALTER TABLE `produitreserver`
  ADD PRIMARY KEY (`idproduitreserver`),
  ADD KEY `fk_reserpoduit` (`idreservation`);

--
-- Index pour la table `reservation`
--
ALTER TABLE `reservation`
  ADD PRIMARY KEY (`idreservation`);

--
-- Index pour la table `souscategories`
--
ALTER TABLE `souscategories`
  ADD PRIMARY KEY (`idsouscategories`),
  ADD KEY `fk_idcategorie` (`idcategories`);

--
-- Index pour la table `stock`
--
ALTER TABLE `stock`
  ADD PRIMARY KEY (`Idstock`),
  ADD KEY `fk_l` (`idproduit`);

--
-- Index pour la table `taille`
--
ALTER TABLE `taille`
  ADD PRIMARY KEY (`idtaille`);

--
-- Index pour la table `tailleselectionner`
--
ALTER TABLE `tailleselectionner`
  ADD KEY `fk_kcm` (`idproduit`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`Idutilisateur`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Index pour la table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`Idwishlist`),
  ADD KEY `idclient` (`IdClient`),
  ADD KEY `idprod` (`idproduit`);

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `fk_lcm` FOREIGN KEY (`idgenre`) REFERENCES `produitgenre` (`idgenre`);

--
-- Contraintes pour la table `couleurselectionner`
--
ALTER TABLE `couleurselectionner`
  ADD CONSTRAINT `fk_jcm` FOREIGN KEY (`idproduit`) REFERENCES `produit` (`idproduit`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `livraison`
--
ALTER TABLE `livraison`
  ADD CONSTRAINT `fk_reserlivraison` FOREIGN KEY (`idreservation`) REFERENCES `reservation` (`idreservation`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `paiement`
--
ALTER TABLE `paiement`
  ADD CONSTRAINT `fk_reserpaiment` FOREIGN KEY (`idreservation`) REFERENCES `reservation` (`idreservation`);

--
-- Contraintes pour la table `paiementuti`
--
ALTER TABLE `paiementuti`
  ADD CONSTRAINT `fk_reserpaimentuti` FOREIGN KEY (`idreservation`) REFERENCES `reservation` (`idreservation`);

--
-- Contraintes pour la table `panier`
--
ALTER TABLE `panier`
  ADD CONSTRAINT `fk_client` FOREIGN KEY (`IdClient`) REFERENCES `client` (`IdClient`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_stock` FOREIGN KEY (`idproduit`) REFERENCES `produit` (`idproduit`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `produit`
--
ALTER TABLE `produit`
  ADD CONSTRAINT `prodsouscad` FOREIGN KEY (`idsouscategories`) REFERENCES `souscategories` (`idsouscategories`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `produitreserver`
--
ALTER TABLE `produitreserver`
  ADD CONSTRAINT `fk_reserpoduit` FOREIGN KEY (`idreservation`) REFERENCES `reservation` (`idreservation`);

--
-- Contraintes pour la table `souscategories`
--
ALTER TABLE `souscategories`
  ADD CONSTRAINT `fk_idcategorie` FOREIGN KEY (`idcategories`) REFERENCES `categories` (`idcategories`),
  ADD CONSTRAINT `fk_lsocm` FOREIGN KEY (`idcategories`) REFERENCES `categories` (`idcategories`);

--
-- Contraintes pour la table `stock`
--
ALTER TABLE `stock`
  ADD CONSTRAINT `fk_l` FOREIGN KEY (`idproduit`) REFERENCES `produit` (`idproduit`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `tailleselectionner`
--
ALTER TABLE `tailleselectionner`
  ADD CONSTRAINT `fk_kcm` FOREIGN KEY (`idproduit`) REFERENCES `produit` (`idproduit`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `wicli` FOREIGN KEY (`IdClient`) REFERENCES `client` (`IdClient`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `wipro` FOREIGN KEY (`idproduit`) REFERENCES `produit` (`idproduit`) ON DELETE CASCADE ON UPDATE CASCADE;
--
-- Base de données : `esproduit`
--
CREATE DATABASE IF NOT EXISTS `esproduit` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `esproduit`;

-- --------------------------------------------------------

--
-- Structure de la table `category`
--

CREATE TABLE `category` (
  `idcategory` varchar(70) NOT NULL,
  `id_gender` int(11) DEFAULT NULL,
  `id_type` int(11) DEFAULT NULL,
  `catalog` varchar(255) DEFAULT NULL,
  `urlcategorie` text DEFAULT NULL,
  `dateCreationcategory` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `category`
--

INSERT INTO `category` (`idcategory`, `id_gender`, `id_type`, `catalog`, `urlcategorie`, `dateCreationcategory`) VALUES
('Category-9231003', 1, 1, 'Haut', 'img/Category9231003982644.jpg', '2023-02-27 09:54:37');

-- --------------------------------------------------------

--
-- Structure de la table `color`
--

CREATE TABLE `color` (
  `id_color` int(11) NOT NULL,
  `name_color` varchar(40) DEFAULT NULL,
  `code_color` varchar(40) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `color`
--

INSERT INTO `color` (`id_color`, `name_color`, `code_color`) VALUES
(1, 'Noir', 'background: #0b090c;'),
(2, 'Blanc', ' background: #ffffff;'),
(3, 'Rouge', 'background: #ed1c24;'),
(4, 'Bleu', 'background: #20315f;'),
(5, 'Jaune', 'background: #FFFF00;'),
(6, 'Gris', 'background: #e5e5e5;');

-- --------------------------------------------------------

--
-- Structure de la table `product`
--

CREATE TABLE `product` (
  `id_product` varchar(70) NOT NULL,
  `libelle_product` varchar(255) DEFAULT NULL,
  `idsubcategory` varchar(70) DEFAULT NULL,
  `price_product` decimal(10,2) DEFAULT NULL,
  `fake_price_product` decimal(10,2) DEFAULT NULL,
  `description_product` text DEFAULT NULL,
  `specification_product` text DEFAULT NULL,
  `id_label` int(11) NOT NULL,
  `seo_description_product` varchar(255) DEFAULT NULL,
  `url_image_product1` text DEFAULT NULL,
  `url_image_product2` text DEFAULT NULL,
  `url_image_product3` text DEFAULT NULL,
  `statut_product` bit(1) DEFAULT NULL,
  `dateupdate_product` datetime DEFAULT NULL,
  `datecreated_product` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `productcolor`
--

CREATE TABLE `productcolor` (
  `id_product` varchar(70) DEFAULT NULL,
  `id_color` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `productgender`
--

CREATE TABLE `productgender` (
  `id_gender` int(11) NOT NULL,
  `gender` varchar(25) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `productgender`
--

INSERT INTO `productgender` (`id_gender`, `gender`) VALUES
(1, 'Femme'),
(2, 'Homme'),
(3, 'Fille'),
(4, 'Garçon');

-- --------------------------------------------------------

--
-- Structure de la table `productlabel`
--

CREATE TABLE `productlabel` (
  `id_label` int(11) NOT NULL,
  `label` varchar(25) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `productlabel`
--

INSERT INTO `productlabel` (`id_label`, `label`) VALUES
(1, 'new'),
(2, 'hot'),
(3, 'sale'),
(4, 'none');

-- --------------------------------------------------------

--
-- Structure de la table `productsize`
--

CREATE TABLE `productsize` (
  `id_product` varchar(70) DEFAULT NULL,
  `id_size` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `size`
--

CREATE TABLE `size` (
  `id_size` int(11) NOT NULL,
  `id_type` int(11) DEFAULT NULL,
  `name_size` varchar(40) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `size`
--

INSERT INTO `size` (`id_size`, `id_type`, `name_size`) VALUES
(1, 1, 'XX-S'),
(2, 1, 'X-S'),
(3, 1, 'S'),
(4, 1, 'M'),
(5, 1, 'L'),
(6, 1, 'X-L'),
(7, 1, 'XX-L'),
(8, 2, '3.5'),
(9, 2, '4.5'),
(10, 2, '4'),
(11, 2, '5'),
(12, 2, '6');

-- --------------------------------------------------------

--
-- Structure de la table `stock`
--

CREATE TABLE `stock` (
  `id_stock` int(11) NOT NULL,
  `id_product` varchar(70) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `datestock` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `subcategory`
--

CREATE TABLE `subcategory` (
  `idsubcategory` varchar(70) NOT NULL,
  `idcategory` varchar(70) DEFAULT NULL,
  `name_subcategory` varchar(255) DEFAULT NULL,
  `url_subcategory` text DEFAULT NULL,
  `datecreation_subcategory` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `subcategory`
--

INSERT INTO `subcategory` (`idsubcategory`, `idcategory`, `name_subcategory`, `url_subcategory`, `datecreation_subcategory`) VALUES
('SubCategory-2933510', 'Category-9231003', 'Tshirt', 'img/SubCategory2933510476822.jpg', '2023-02-27 09:55:10');

-- --------------------------------------------------------

--
-- Structure de la table `typecategory`
--

CREATE TABLE `typecategory` (
  `id_type` int(11) NOT NULL,
  `name_type` varchar(255) DEFAULT NULL,
  `datecreated` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `typecategory`
--

INSERT INTO `typecategory` (`id_type`, `name_type`, `datecreated`) VALUES
(1, 'Vêtement', '2023-01-01 00:00:00'),
(2, 'Chaussures', '2023-02-01 00:00:00'),
(3, 'Autres', '2023-02-01 00:00:00');

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

CREATE TABLE `user` (
  `idutilisateur` varchar(50) NOT NULL,
  `nomComplet` varchar(255) DEFAULT NULL,
  `role` enum('Administrator','User') DEFAULT NULL,
  `email` varchar(80) DEFAULT NULL,
  `password` text DEFAULT NULL,
  `statut` bit(1) DEFAULT NULL,
  `codereset` int(11) DEFAULT NULL,
  `dateCreation` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`idcategory`),
  ADD KEY `fk_cat_genre` (`id_gender`),
  ADD KEY `fk_cat_type` (`id_type`);

--
-- Index pour la table `color`
--
ALTER TABLE `color`
  ADD PRIMARY KEY (`id_color`);

--
-- Index pour la table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id_product`),
  ADD KEY `fk_pro_sub` (`idsubcategory`),
  ADD KEY `fk_pro_label` (`id_label`);

--
-- Index pour la table `productcolor`
--
ALTER TABLE `productcolor`
  ADD KEY `fk_color_pro` (`id_product`),
  ADD KEY `fk_color_color` (`id_color`);

--
-- Index pour la table `productgender`
--
ALTER TABLE `productgender`
  ADD PRIMARY KEY (`id_gender`);

--
-- Index pour la table `productlabel`
--
ALTER TABLE `productlabel`
  ADD PRIMARY KEY (`id_label`);

--
-- Index pour la table `productsize`
--
ALTER TABLE `productsize`
  ADD KEY `fk_size_pro` (`id_product`),
  ADD KEY `fk_size_size` (`id_size`);

--
-- Index pour la table `size`
--
ALTER TABLE `size`
  ADD PRIMARY KEY (`id_size`),
  ADD KEY `fk_ta_type` (`id_type`);

--
-- Index pour la table `stock`
--
ALTER TABLE `stock`
  ADD PRIMARY KEY (`id_stock`),
  ADD KEY `fk_sto_pro` (`id_product`);

--
-- Index pour la table `subcategory`
--
ALTER TABLE `subcategory`
  ADD PRIMARY KEY (`idsubcategory`),
  ADD KEY `fk_sub_cat` (`idcategory`);

--
-- Index pour la table `typecategory`
--
ALTER TABLE `typecategory`
  ADD PRIMARY KEY (`id_type`);

--
-- Index pour la table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`idutilisateur`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `color`
--
ALTER TABLE `color`
  MODIFY `id_color` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `productgender`
--
ALTER TABLE `productgender`
  MODIFY `id_gender` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `productlabel`
--
ALTER TABLE `productlabel`
  MODIFY `id_label` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `size`
--
ALTER TABLE `size`
  MODIFY `id_size` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT pour la table `stock`
--
ALTER TABLE `stock`
  MODIFY `id_stock` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `typecategory`
--
ALTER TABLE `typecategory`
  MODIFY `id_type` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `category`
--
ALTER TABLE `category`
  ADD CONSTRAINT `fk_cat_genre` FOREIGN KEY (`id_gender`) REFERENCES `productgender` (`id_gender`),
  ADD CONSTRAINT `fk_cat_type` FOREIGN KEY (`id_type`) REFERENCES `typecategory` (`id_type`);

--
-- Contraintes pour la table `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `fk_pro_label` FOREIGN KEY (`id_label`) REFERENCES `productlabel` (`id_label`),
  ADD CONSTRAINT `fk_pro_sub` FOREIGN KEY (`idsubcategory`) REFERENCES `subcategory` (`idsubcategory`);

--
-- Contraintes pour la table `productcolor`
--
ALTER TABLE `productcolor`
  ADD CONSTRAINT `fk_color_color` FOREIGN KEY (`id_color`) REFERENCES `color` (`id_color`),
  ADD CONSTRAINT `fk_color_pro` FOREIGN KEY (`id_product`) REFERENCES `product` (`id_product`);

--
-- Contraintes pour la table `productsize`
--
ALTER TABLE `productsize`
  ADD CONSTRAINT `fk_size_pro` FOREIGN KEY (`id_product`) REFERENCES `product` (`id_product`),
  ADD CONSTRAINT `fk_size_size` FOREIGN KEY (`id_size`) REFERENCES `size` (`id_size`);

--
-- Contraintes pour la table `size`
--
ALTER TABLE `size`
  ADD CONSTRAINT `fk_ta_type` FOREIGN KEY (`id_type`) REFERENCES `typecategory` (`id_type`);

--
-- Contraintes pour la table `stock`
--
ALTER TABLE `stock`
  ADD CONSTRAINT `fk_sto_pro` FOREIGN KEY (`id_product`) REFERENCES `product` (`id_product`);

--
-- Contraintes pour la table `subcategory`
--
ALTER TABLE `subcategory`
  ADD CONSTRAINT `fk_sub_cat` FOREIGN KEY (`idcategory`) REFERENCES `category` (`idcategory`);
--
-- Base de données : `gestioneta`
--
CREATE DATABASE IF NOT EXISTS `gestioneta` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `gestioneta`;

-- --------------------------------------------------------

--
-- Structure de la table `about`
--

CREATE TABLE `about` (
  `id_eta` varchar(100) NOT NULL,
  `mission` text DEFAULT NULL,
  `objective` text DEFAULT NULL,
  `vision` text DEFAULT NULL,
  `presentation` text DEFAULT NULL,
  `philosophy` text DEFAULT NULL,
  `image_presentation` text DEFAULT NULL,
  `image_philosophie` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `about`
--

INSERT INTO `about` (`id_eta`, `mission`, `objective`, `vision`, `presentation`, `philosophy`, `image_presentation`, `image_philosophie`) VALUES
('eta12345', 'Offrir des formations professionnelles de qualité supérieure, adaptées aux besoins du marché et des apprenants, dans un environnement propice à l\'apprentissage et à l\'épanouissement personnel.', 'Favoriser l\'acquisition de connaissances théoriques et pratiques pertinentes pour chaque domaine d\'étude, et encourager le développement des compétences professionnelles chez chaque apprenant.', 'Être reconnus comme l\'une des meilleures écoles professionnelles en offrant des programmes de formation de qualité supérieure, adaptés aux besoins du marché, et en préparant des professionnels hautement qualifiés et compétents pour des carrières réussies.', '<div>L’Ecole de technologie Avancée (ETA), a été créée en juin 2015, par son Président Directeur Général, en l’occurrence Monsieur Shevens JACQUES, jeune dynamique et expérimenté, formé en administration Publique et diplômé en Communication sociale et entrepreneuriat. Cette institution de formation avait avant tout, comme mission et objectif, d’offrir des séances de formation sous forme de séminaires dans plusieurs domaines comme : la Technologie, l’entrepreneuriat, la gestion des ressources humaines, la planification et gestion de projet etc.</div><div><br></div><div>D’octobre 2015 à mai 2016, ETA a pu former, en partenariat avec deux (2) autres institutions, plus de 5000 jeunes écoliers et écolières sur l’importance de la technologie principalement dans les lycées et plusieurs quartiers de la zone métropolitaine de Port-au-Prince. De ces formations, ces jeunes ont reçu un certificat de formation. En conséquence, vu le nombre de demandes après chaque séance de formation, le PDG avait décidé d’ouvrir un centre de formation durant les vacances surtout pour dispenser des cours de base en informatique bureautique, cuisine et pâtisserie, dépannage d’ordinateur, carrelage, plomberie, auto-école, cosmétologie, infographie et dépannage cellulaire.</div><div>Quelques mois plus tard, notamment en octobre 2016, ETA va lancer officiellement sa première session, avec des cours en Hôtellerie et le tourisme et d’autres disciplines comme la communication et journalisme, l’entrepreneuriat et les langues vivantes dont l’anglais et l’espagnol. Aujourd’hui, la qualité de notre formation,  a permis à ETA d’avoir une place de choix entant qu’école professionnelle avec une forte demande.</div>', '<p>Nous croyons que chaque étudiant est unique et possède un potentiel immense. Notre école professionnelle s\'engage donc à offrir une éducation de qualité, qui tient compte des besoins individuels de chaque étudiant. Nous sommes convaincus que la clé de la réussite est de développer non seulement les compétences académiques, mais aussi les compétences pratiques et les aptitudes sociales. C\'est pourquoi notre devise est \"Savoir, agir, réussir\". Nous encourageons nos étudiants à appliquer leurs connaissances à des projets concrets, à travailler en équipe et à développer leur confiance en eux. Nous sommes fiers de voir nos diplômés réussir dans leur carrière et devenir des leaders dans leur communauté.</p><p>Notre école professionnelle s\'engage également à offrir un environnement d\'apprentissage inclusif et respectueux, où tous les étudiants sont encouragés à explorer leur créativité et leur curiosité. Nous sommes convaincus que l\'apprentissage doit être une expérience enrichissante et stimulante, qui inspire les étudiants à poursuivre leurs rêves et à réaliser leur potentiel. Nous nous efforçons de fournir les ressources et les soutiens nécessaires pour que chaque étudiant puisse atteindre ses objectifs. Nous sommes fiers d\'être une école qui valorise la diversité et l\'inclusion, et nous sommes déterminés à aider nos étudiants à devenir des citoyens du monde responsables et bien informés.<br><br></p>', 'img/379160presentation308458.jpg', 'img/459426philosophie994488.JPG');

-- --------------------------------------------------------

--
-- Structure de la table `admission_request`
--

CREATE TABLE `admission_request` (
  `id_admission_request` int(11) NOT NULL,
  `first_name_admission_request` varchar(80) DEFAULT NULL,
  `last_name_admission_request` varchar(80) DEFAULT NULL,
  `tel_admission_request` varchar(40) DEFAULT NULL,
  `email_admission_request` varchar(80) DEFAULT NULL,
  `address_admission_request` varchar(300) DEFAULT NULL,
  `id_vacation` int(11) DEFAULT NULL,
  `id_program` varchar(50) DEFAULT NULL,
  `notice_admission_request` varchar(300) DEFAULT NULL,
  `marketing_about` enum('Google','Médias sociaux','Agent de marketing','Amis') DEFAULT NULL,
  `course_online` enum('oui,non') DEFAULT NULL,
  `already_student` enum('probable','non') DEFAULT NULL,
  `registration_date_admission_request` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `admnistration`
--

CREATE TABLE `admnistration` (
  `id_admin` varchar(60) NOT NULL,
  `id_person` int(11) DEFAULT NULL,
  `function_admin` varchar(120) DEFAULT NULL,
  `description_admin` text DEFAULT NULL,
  `url_cv_admin` text DEFAULT NULL,
  `picture_admin` text DEFAULT NULL,
  `statut_admin` bit(1) DEFAULT NULL,
  `registration_date_admin` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `admnistration`
--

INSERT INTO `admnistration` (`id_admin`, `id_person`, `function_admin`, `description_admin`, `url_cv_admin`, `picture_admin`, `statut_admin`, `registration_date_admin`) VALUES
('ETA-1808-A-0644', 5, 'Responsable informatique et technique', NULL, 'doc/ETA1808A0644350911.pdf', 'img/ETA1808A0644512306.jpg', b'1', '2023-05-08 23:41:57'),
('ETA-7336-A-4357', 2, 'Directeur General', NULL, 'doc/ETA7336A4357983057.pdf', 'img/ETA7336A4357220037.png', b'1', '2023-05-08 23:22:42'),
('ETA-8077-A-0781', 4, 'Responsable des affaires académiques', NULL, 'doc/ETA8077A0781625974.pdf', 'img/ETA8077A0781648011.png', b'1', '2023-05-08 23:38:16'),
('ETA-8583-A-3405', 3, 'Responsable discipline et les  relations étudiants', NULL, 'doc/ETA8583A3405528215.pdf', 'img/ETA8583A3405201921.png', b'1', '2023-05-08 23:35:18');

-- --------------------------------------------------------

--
-- Structure de la table `affiliation_course`
--

CREATE TABLE `affiliation_course` (
  `id_affiliate` int(11) NOT NULL,
  `id_teacher` varchar(60) DEFAULT NULL,
  `id_course` int(11) DEFAULT NULL,
  `id_group_session` int(11) DEFAULT NULL,
  `hourly_rate` int(11) DEFAULT NULL,
  `registration_date_affiliate` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `affiliation_student`
--

CREATE TABLE `affiliation_student` (
  `id_affiliation_student` int(11) NOT NULL,
  `id_student` varchar(60) DEFAULT NULL,
  `id_group_session` int(11) DEFAULT NULL,
  `id_program` varchar(50) DEFAULT NULL,
  `enabled_student` bit(1) DEFAULT NULL,
  `registration_date_affiliation` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `awards`
--

CREATE TABLE `awards` (
  `id_awards` int(11) NOT NULL,
  `id_course` int(11) DEFAULT NULL,
  `id_group_session` int(11) DEFAULT NULL,
  `registration_date_awards` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `classroom`
--

CREATE TABLE `classroom` (
  `id_classroom` int(11) NOT NULL,
  `name_classroom` varchar(255) DEFAULT NULL,
  `registration_date_classroom` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `commune`
--

CREATE TABLE `commune` (
  `id_commune` int(11) NOT NULL,
  `nom_commune` varchar(50) DEFAULT NULL,
  `id_departement` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `commune`
--

INSERT INTO `commune` (`id_commune`, `nom_commune`, `id_departement`) VALUES
(1, 'Desdunes', 1),
(2, 'Dessalines', 1),
(3, 'Gonaïves', 1),
(4, 'Ennery', 1),
(5, 'Marmelade', 1),
(6, 'Saint-Marc', 1),
(7, 'Verrettes', 1),
(8, 'Hinche', 2),
(9, 'Cerca-la-Source', 2),
(10, 'Mirebalais', 2),
(11, 'Lascahobas', 2),
(12, 'Belladère', 2),
(13, 'Saut-d\'Eau', 2),
(14, 'Anse d\'Hainault', 3),
(15, 'Corail', 3),
(16, 'Jérémie', 3),
(17, 'Moron', 3),
(18, 'Abricots', 3),
(19, 'Bonbon', 3),
(20, 'Miragoâne', 4),
(21, 'Petite-Rivière-de-Nippes', 4),
(22, 'Fonds-des-Nègres', 4),
(23, 'Anse-à-Veau', 4),
(24, 'Cap-Haïtien', 5),
(25, 'Limonade', 5),
(26, 'Quartier-Morin', 5),
(27, 'Acul-du-Nord', 5),
(28, 'Plaisance', 5),
(29, 'Milot', 5),
(30, 'Fort-Liberté', 6),
(31, 'Ouanaminthe', 6),
(32, 'Trou-du-Nord', 6),
(33, 'Ferrier', 6),
(34, 'Perches', 6),
(35, 'Port-de-Paix', 7),
(36, 'Saint-Louis-du-Nord', 7),
(37, 'Môle-Saint-Nicolas', 7),
(38, 'Baie-de-Henne', 7),
(39, 'Port-au-Prince', 8),
(40, 'Carrefour', 8),
(41, 'Pétion-Ville', 8),
(42, 'Delmas', 8),
(43, 'Cité Soleil', 8),
(44, 'Les Cayes', 9),
(45, 'Chantal', 9),
(46, 'Port-Salut', 9),
(47, 'Saint-Louis-du-Sud', 9),
(48, 'Bainet', 10),
(49, 'Belle-Anse', 10),
(50, 'Jacmel', 10),
(51, 'Marigot', 10),
(52, 'Cayes-Jacmel', 10),
(53, 'Inconnu', 11);

-- --------------------------------------------------------

--
-- Structure de la table `contact`
--

CREATE TABLE `contact` (
  `id_eta` varchar(100) DEFAULT NULL,
  `adress` varchar(300) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `segond_phone` varchar(20) DEFAULT NULL,
  `email_domain` varchar(150) DEFAULT NULL,
  `email_gmail` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `contact`
--

INSERT INTO `contact` (`id_eta`, `adress`, `phone`, `segond_phone`, `email_domain`, `email_gmail`) VALUES
('eta12345', '#3, Entrée Delmas 75, à l’étage.', '48367589', '32281371', 'contact@eta-edu.org', 'infoetadm@gmail.com');

-- --------------------------------------------------------

--
-- Structure de la table `country_visited`
--

CREATE TABLE `country_visited` (
  `id_country` int(11) NOT NULL,
  `country` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `country_visited`
--

INSERT INTO `country_visited` (`id_country`, `country`) VALUES
(1, 'Afrique du Sud'),
(2, 'Allemagne'),
(3, 'Argentine'),
(4, 'Australie'),
(5, 'Bolivie'),
(6, 'Brésil'),
(7, 'Cambodge'),
(8, 'Canada'),
(9, 'Chili'),
(10, 'Chine'),
(11, 'Colombie'),
(12, 'Corée du Sud'),
(13, 'Costa Rica'),
(14, 'Croatie'),
(15, 'Cuba'),
(16, 'Danemark'),
(17, 'Dubai'),
(18, 'Équateur'),
(19, 'Espagne'),
(20, 'États-Unis'),
(21, 'Finlande'),
(22, 'France'),
(23, 'Grèce'),
(24, 'Guatemala'),
(25, 'Honduras'),
(26, 'Inde'),
(27, 'Indonésie'),
(28, 'Islande'),
(29, 'Italie'),
(30, 'Japon'),
(31, 'Kenya'),
(32, 'Malaisie'),
(33, 'Mexique'),
(34, 'Nicaragua'),
(35, 'Népal'),
(36, 'Norvège'),
(37, 'Nouvelle-Zélande'),
(38, 'Pays-Bas'),
(39, 'Panama'),
(40, 'Paraguay'),
(41, 'Pérou'),
(42, 'Philippines'),
(43, 'Pologne'),
(44, 'Porto Rico'),
(45, 'Portugal'),
(46, 'République Dominicaine'),
(47, 'Russie'),
(48, 'Salvador'),
(49, 'Singapour'),
(50, 'Suède'),
(51, 'Suisse'),
(52, 'Tanzanie'),
(53, 'Thaïlande'),
(54, 'Turquie'),
(55, 'Uruguay'),
(56, 'Ukraine'),
(57, 'Vietnam'),
(58, 'Venezuela'),
(59, 'Zambie'),
(60, 'Zimbabwe');

-- --------------------------------------------------------

--
-- Structure de la table `course`
--

CREATE TABLE `course` (
  `id_course` int(11) NOT NULL,
  `id_session_program` int(11) DEFAULT NULL,
  `name_course` varchar(100) DEFAULT NULL,
  `registration_date_course` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `departement`
--

CREATE TABLE `departement` (
  `id_departement` int(11) NOT NULL,
  `nom_departement` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `departement`
--

INSERT INTO `departement` (`id_departement`, `nom_departement`) VALUES
(1, 'Artibonite'),
(2, 'Centre'),
(3, 'Grand\'Anse'),
(4, 'Nippes'),
(5, 'Nord'),
(6, 'Nord-Est'),
(7, 'Nord-Ouest'),
(8, 'Ouest'),
(9, 'Sud'),
(10, 'Sud-Est'),
(11, 'Inconnu');

-- --------------------------------------------------------

--
-- Structure de la table `employee`
--

CREATE TABLE `employee` (
  `id_emp` varchar(60) NOT NULL,
  `id_person` int(11) DEFAULT NULL,
  `function_emp` varchar(120) DEFAULT NULL,
  `description_emp` text DEFAULT NULL,
  `url_cv_emp` text DEFAULT NULL,
  `statut_emp` bit(1) DEFAULT NULL,
  `picture_emp` text DEFAULT NULL,
  `registration_date_emp` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `evaluation`
--

CREATE TABLE `evaluation` (
  `id_evaluation` int(11) NOT NULL,
  `id_awards` int(11) DEFAULT NULL,
  `type_evaluation` enum('intra','final') DEFAULT NULL,
  `type_activite` enum('examen','devoir') DEFAULT NULL,
  `coefficient` int(11) DEFAULT NULL,
  `registration_date_evaluation` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `fee_program`
--

CREATE TABLE `fee_program` (
  `id_fee_program` int(11) NOT NULL,
  `id_program` varchar(50) DEFAULT NULL,
  `id_session_promo` int(11) DEFAULT NULL,
  `registration_fee` decimal(10,2) DEFAULT NULL,
  `entrance_fee` decimal(10,2) DEFAULT NULL,
  `enabled_month_fee` enum('oui','non') DEFAULT NULL,
  `session_or_month_fee` decimal(10,2) DEFAULT NULL,
  `total_fee_program` decimal(10,2) DEFAULT NULL,
  `details_fee_program` varchar(255) DEFAULT NULL,
  `registration_date_fee_program` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `galery`
--

CREATE TABLE `galery` (
  `id_picture_galery` int(11) NOT NULL,
  `title_picture_galery` varchar(200) DEFAULT NULL,
  `picture_galery` text DEFAULT NULL,
  `registration_date_picture_galery` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `galery`
--

INSERT INTO `galery` (`id_picture_galery`, `title_picture_galery`, `picture_galery`, `registration_date_picture_galery`) VALUES
(2, 'Remis de chèque au lauréat', 'img/775129gallery291325.JPG', '2023-05-09 13:00:38'),
(3, 'Pratique étudiants de cuisine', 'img/690183gallery899949.jpg', '2023-05-09 13:01:43'),
(4, 'graduation promotion 2021', 'img/311122gallery308491.jpg', '2023-05-09 13:02:23'),
(5, 'Graduation promotion 2021', 'img/160376gallery522372.jpg', '2023-05-09 13:03:22'),
(6, 'Directeur Sheevens Jacques et sa femme', 'img/926052gallery497058.jpg', '2023-05-09 13:04:30'),
(7, 'Groupe de danse dans la graduation en 2021', 'img/953919gallery163222.jpg', '2023-05-09 13:05:25');

-- --------------------------------------------------------

--
-- Structure de la table `group_session`
--

CREATE TABLE `group_session` (
  `id_group_session` int(11) NOT NULL,
  `id_session_promo` int(11) DEFAULT NULL,
  `id_vacation` int(11) DEFAULT NULL,
  `group_session_number` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `pays_visiter`
--

CREATE TABLE `pays_visiter` (
  `id_pays` int(11) NOT NULL,
  `pays` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `personn`
--

CREATE TABLE `personn` (
  `id_person` int(11) NOT NULL,
  `nif_or_cin_person` varchar(60) DEFAULT NULL,
  `first_name_person` varchar(60) DEFAULT NULL,
  `last_name_person` varchar(60) DEFAULT NULL,
  `sexe_person` enum('Masculin','Féminin','Non Binaire') DEFAULT NULL,
  `civil_status_person` enum('Célibataire','Marié(e)','Divorcé(e)','Veuf/veuve','Union libre','Ne pas préciser') DEFAULT NULL,
  `blood_type_person` enum('A+','A-','B+','B-','AB+','AB-','O+','O-','Inconnu') DEFAULT NULL,
  `tel_person` varchar(40) DEFAULT NULL,
  `segond_tel_person` varchar(40) DEFAULT NULL,
  `email_person` varchar(80) DEFAULT NULL,
  `address_person` varchar(300) DEFAULT NULL,
  `city_person` int(11) DEFAULT NULL,
  `tel_ref_person` varchar(40) DEFAULT NULL,
  `place_of_birth_person` int(11) DEFAULT NULL,
  `date_of_birth_person` date DEFAULT NULL,
  `valid_passport_person` enum('oui','non') DEFAULT NULL,
  `registration_date_person` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `personn`
--

INSERT INTO `personn` (`id_person`, `nif_or_cin_person`, `first_name_person`, `last_name_person`, `sexe_person`, `civil_status_person`, `blood_type_person`, `tel_person`, `segond_tel_person`, `email_person`, `address_person`, `city_person`, `tel_ref_person`, `place_of_birth_person`, `date_of_birth_person`, `valid_passport_person`, `registration_date_person`) VALUES
(1, '9875869595', 'Fleuridor', 'Jocelyn', 'Masculin', 'Marié(e)', 'Inconnu', '37219528', NULL, 'fleuri@gmail.com', 'delmas 34 rue chabonniere', 42, NULL, 53, '2007-06-22', 'non', '2023-05-08 23:16:16'),
(2, '1234567890', 'JACQUES', 'Shevens', 'Masculin', 'Marié(e)', 'Inconnu', '48367589', NULL, 'shevensjacques@gmail.com', 'delmas 51 rue dodo', 42, NULL, 53, '2007-06-14', 'non', '2023-05-08 23:22:41'),
(3, '0987654321', 'Saint-Hilaire', 'Robenson', 'Masculin', 'Union libre', 'Inconnu', '37721600', NULL, 'roben@gmail.com', 'petion ville rue lamarre', 52, NULL, 53, '2000-06-16', 'non', '2023-05-08 23:35:18'),
(4, '0987612345', 'Fleuridor', 'Jocelyn', 'Masculin', 'Célibataire', 'Inconnu', '37219528', NULL, 'fleu@gmail.com', 'delmas 66 rue bois', 42, NULL, 53, '2002-03-15', 'non', '2023-05-08 23:38:15'),
(5, '2345611109', 'Laguerre', 'Kely', 'Masculin', 'Célibataire', 'Inconnu', '38214803', NULL, 'laguerrekelly.k@gmail.com', '12, rue de l’union mais gâté, Haïti', 39, NULL, 39, '1998-03-30', 'oui', '2023-05-08 23:41:57');

-- --------------------------------------------------------

--
-- Structure de la table `program`
--

CREATE TABLE `program` (
  `id_program` varchar(50) NOT NULL,
  `id_program_duration` int(11) DEFAULT NULL,
  `id_program_type` int(11) DEFAULT NULL,
  `name_program` varchar(150) DEFAULT NULL,
  `profile_program` text DEFAULT NULL,
  `description_program` text DEFAULT NULL,
  `course_grid_program` text DEFAULT NULL,
  `picture_program` text DEFAULT NULL,
  `seo_program` text DEFAULT NULL,
  `statut_program` bit(1) DEFAULT NULL,
  `registration_date_program` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `program`
--

INSERT INTO `program` (`id_program`, `id_program_duration`, `id_program_type`, `name_program`, `profile_program`, `description_program`, `course_grid_program`, `picture_program`, `seo_program`, `statut_program`, `registration_date_program`) VALUES
('Prog-1367153', 7, 7, 'Communication et journalisme', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog1367153550405.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:39:19'),
('Prog-1517671', 5, 5, 'Technique bancaires', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog1517671671217.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:09:58'),
('Prog-2520256', 5, 11, 'Technique douanière', 'ce programme n\'a pas de description', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog252025671076.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 11:00:15'),
('Prog-3069317', 7, 5, 'Assistance Administrative', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog3069317247236.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:08:50'),
('Prog-3377193', 8, 4, 'Secrétariat diplomatique', 'ce programme n\'a pas de description', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog3377193433369.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:07:43'),
('Prog-3754619', 8, 8, 'Gestion des affaires', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog3754619393773.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 11:07:11'),
('Prog-4106631', 8, 2, 'Gestion hôtelière', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog4106631153951.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:12:20'),
('Prog-5233865', 4, 9, 'Electricité bâtiment', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog5233865323712.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:46:58'),
('Prog-5892928', 6, 5, 'Comptabilité informatisée', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog5892928484307.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:13:47'),
('Prog-6193877', 4, 13, 'Maquillage', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog6193877119555.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 11:03:40'),
('Prog-6339906', 6, 10, 'Hôtellerie et tourisme', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog6339906471827.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:56:40'),
('Prog-6366967', 8, 5, 'Secrétariat trilingue', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog6366967968888.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:49:48'),
('Prog-6800182', 4, 6, 'Carrelage', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog6800182842219.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:31:50'),
('Prog-7286526', 8, 1, 'Technique supérieur en Informatique', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog7286526554843.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:35:29'),
('Prog-7661304', 4, 1, 'Informatique Bureautique', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog7661304302486.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:10:41'),
('Prog-9354519', 5, 8, 'Entreprenariat', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog9354519149458.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:42:23'),
('Prog-9650658', 5, 1, 'Informatique d&#039;entreprise', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog9650658915373.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:29:24');

-- --------------------------------------------------------

--
-- Structure de la table `program_duration`
--

CREATE TABLE `program_duration` (
  `id_program_duration` int(11) NOT NULL,
  `range_program_duration` int(11) DEFAULT NULL,
  `registration_date_program_duration` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `program_duration`
--

INSERT INTO `program_duration` (`id_program_duration`, `range_program_duration`, `registration_date_program_duration`) VALUES
(4, 6, '2023-05-02 10:38:56'),
(5, 10, '2023-05-02 10:39:09'),
(6, 12, '2023-05-02 10:39:16'),
(7, 18, '2023-05-02 10:39:49'),
(8, 24, '2023-05-02 10:39:55');

-- --------------------------------------------------------

--
-- Structure de la table `program_type`
--

CREATE TABLE `program_type` (
  `id_program_type` int(11) NOT NULL,
  `title_program_type` varchar(100) DEFAULT NULL,
  `registration_date_program_type` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `program_type`
--

INSERT INTO `program_type` (`id_program_type`, `title_program_type`, `registration_date_program_type`) VALUES
(1, 'Informatique', '2023-04-28 17:33:33'),
(2, 'Hôtellerie', '2023-04-28 17:33:49'),
(3, 'Pâtisserie', '2023-04-28 17:33:59'),
(4, 'Diplomatie ', '2023-05-08 16:29:16'),
(5, 'Administration', '2023-05-08 17:18:35'),
(6, 'Construction', '2023-05-09 10:26:35'),
(7, 'Communication', '2023-05-09 10:38:09'),
(8, 'Affaires', '2023-05-09 10:41:20'),
(9, 'Bâtiment', '2023-05-09 10:45:16'),
(10, 'Tourisme', '2023-05-09 10:51:38'),
(11, 'Commerce', '2023-05-09 10:57:49'),
(12, 'Comptabilité', '2023-05-09 10:58:51'),
(13, 'Beauté', '2023-05-09 11:02:04');

-- --------------------------------------------------------

--
-- Structure de la table `rating`
--

CREATE TABLE `rating` (
  `id_rating` int(11) NOT NULL,
  `id_evaluation` int(11) DEFAULT NULL,
  `id_student` varchar(60) DEFAULT NULL,
  `value_rating` decimal(3,2) DEFAULT NULL,
  `registration_date_rating` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `schedule`
--

CREATE TABLE `schedule` (
  `id_schedule` int(11) NOT NULL,
  `id_affiliate` int(11) DEFAULT NULL,
  `id_classroom` int(11) DEFAULT NULL,
  `day_of_week` enum('Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche') DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `range_time` int(11) DEFAULT NULL,
  `registration_date_schedule` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `select_country`
--

CREATE TABLE `select_country` (
  `id_select_country` int(11) NOT NULL,
  `id_country` int(11) DEFAULT NULL,
  `id_person` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `session_program`
--

CREATE TABLE `session_program` (
  `id_session_program` int(11) NOT NULL,
  `id_program` varchar(50) DEFAULT NULL,
  `number_session_program` int(11) DEFAULT NULL,
  `registration_date_session_program` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `session_promotion`
--

CREATE TABLE `session_promotion` (
  `id_session_promo` int(11) NOT NULL,
  `start_session` date DEFAULT NULL,
  `registration_date_session` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `socialmedia`
--

CREATE TABLE `socialmedia` (
  `id_eta` varchar(100) DEFAULT NULL,
  `url_facebook` varchar(200) DEFAULT NULL,
  `url_instagram` varchar(200) DEFAULT NULL,
  `url_twitter` varchar(200) DEFAULT NULL,
  `url_linkedin` varchar(200) DEFAULT NULL,
  `url_youtube` varchar(200) DEFAULT NULL,
  `url_github` varchar(200) DEFAULT NULL,
  `url_vimeo` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `socialmedia`
--

INSERT INTO `socialmedia` (`id_eta`, `url_facebook`, `url_instagram`, `url_twitter`, `url_linkedin`, `url_youtube`, `url_github`, `url_vimeo`) VALUES
('eta12345', 'https://web.facebook.com/ecoletechnologie', 'https://www.instagram.com/', 'https://twitter.com/home?lang=fr', 'https://www.linkedin.com/feed/', 'https://www.youtube.com/', 'https://github.com/', 'https://vimeo.com/fr/');

-- --------------------------------------------------------

--
-- Structure de la table `student`
--

CREATE TABLE `student` (
  `id_student` varchar(60) NOT NULL,
  `id_person` int(11) DEFAULT NULL,
  `study_level_student` enum('Diplôme d''études secondaires','Certificat d''études professionnelles (CEP)','Diplôme d''études professionnelles (DEP)','Bachelor''s Degree (Licence)','Maîtrise (Master''s)','Doctorat (PhD)') DEFAULT NULL,
  `last_school_student` varchar(255) DEFAULT NULL,
  `statut_student` bit(1) DEFAULT NULL,
  `picture_student` text DEFAULT NULL,
  `registration_date_student` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `teacher`
--

CREATE TABLE `teacher` (
  `id_teacher` varchar(60) NOT NULL,
  `id_person` int(11) DEFAULT NULL,
  `description_teacher` text DEFAULT NULL,
  `url_cv_teacher` text DEFAULT NULL,
  `picture_teacher` text DEFAULT NULL,
  `statut_teacher` tinyint(1) DEFAULT NULL,
  `registration_date_teacher` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `testimonial`
--

CREATE TABLE `testimonial` (
  `id_testimonial` int(11) NOT NULL,
  `name_testimonial` varchar(150) DEFAULT NULL,
  `profession_testimonial` varchar(100) DEFAULT NULL,
  `description_testimonial` varchar(1000) DEFAULT NULL,
  `image_testimonial` text DEFAULT NULL,
  `registration_date_testimonial` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `testimonial`
--

INSERT INTO `testimonial` (`id_testimonial`, `name_testimonial`, `profession_testimonial`, `description_testimonial`, `image_testimonial`, `registration_date_testimonial`) VALUES
(7, 'Sonia Olivier', 'Technicien en Informatique', 'Grâce à mon diplôme en hôtellerie et tourisme, j&#039;ai acquis les compétences et les connaissances nécessaires pour réussir dans ce domaine en constante évolution. Les stages pratiques et les cours théoriques m&#039;ont permis de développer ma capacité à travailler en équipe, à communiquer efficacement avec les clients et à gérer les situations difficiles avec calme et professionnalisme. J&#039;ai également appris à m&#039;adapter rapidement aux changements et à résoudre les problèmes de manière créative. Mon diplôme en hôtellerie et tourisme m&#039;a ouvert les portes de nombreuses opportunités professionnelles passionnantes, et je suis fier de faire partie de cette industrie dynamique.', 'img/testimonialSoniaOlivier156510.JPG', '2023-05-09 12:39:43'),
(8, 'Compère Jonas', 'Technique Douanière', 'La formation en Technique Douanière m&#039;a ouvert de nombreuses portes professionnelles dans le domaine du commerce international, en me dotant des compétences pratiques et théoriques nécessaires pour travailler efficacement dans le secteur de la douane et de la logistique.', 'img/testimonialCompreJonas260290.JPG', '2023-05-09 12:40:36'),
(9, 'Fortin Bernadine', 'Cuisine et pâtisserie', 'Je suis diplômé de la filière de Cuisine et Pâtisserie de cette école et je peux dire sans hésitation que j&#039;ai reçu une formation de haut niveau. Les cours sont très pratiques et les professeurs sont des experts dans leur domaine. J&#039;ai appris des techniques culinaires avancées ainsi que des compétences en gestion de cuisine, qui m&#039;ont permis de progresser rapidement dans ma carrière. De plus, l&#039;école dispose d&#039;un équipement de cuisine moderne et des partenariats avec des restaurants et des hôtels de renom, qui offrent des opportunités d&#039;apprentissage et de travail. Je recommande fortement cette filière à tous ceux qui aspirent à une carrière réussie dans l&#039;industrie de la restauration et de la pâtisserie.', 'img/testimonialFortinBernadine691872.JPG', '2023-05-09 12:41:17');

-- --------------------------------------------------------

--
-- Structure de la table `user_admnistration`
--

CREATE TABLE `user_admnistration` (
  `id_user_admin` int(11) NOT NULL,
  `id_admin` varchar(60) DEFAULT NULL,
  `password_user_admin` text DEFAULT NULL,
  `statut_user_admin` bit(1) DEFAULT NULL,
  `registration_date_user_admin` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `user_employee`
--

CREATE TABLE `user_employee` (
  `id_user_emp` int(11) NOT NULL,
  `id_emp` varchar(60) DEFAULT NULL,
  `password_user_emp` varchar(20) DEFAULT NULL,
  `statut_user_emp` bit(1) DEFAULT NULL,
  `registration_date_user_emp` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `vacation`
--

CREATE TABLE `vacation` (
  `id_vacation` int(11) NOT NULL,
  `name_vaction` enum('Matin','Median','Soir','Week-end') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `vacation`
--

INSERT INTO `vacation` (`id_vacation`, `name_vaction`) VALUES
(1, 'Matin'),
(2, 'Median'),
(3, 'Soir'),
(4, 'Week-end');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`id_eta`);

--
-- Index pour la table `admission_request`
--
ALTER TABLE `admission_request`
  ADD PRIMARY KEY (`id_admission_request`),
  ADD KEY `fk_vacation_admission_request` (`id_vacation`),
  ADD KEY `fk_admission_request_prog` (`id_program`);

--
-- Index pour la table `admnistration`
--
ALTER TABLE `admnistration`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `id_person` (`id_person`),
  ADD KEY `id_person_2` (`id_person`);

--
-- Index pour la table `affiliation_course`
--
ALTER TABLE `affiliation_course`
  ADD PRIMARY KEY (`id_affiliate`),
  ADD KEY `fk_affiliation_course_group_session` (`id_group_session`),
  ADD KEY `fk_affiliation_course_cours` (`id_course`),
  ADD KEY `fk_affiliation_course_teacher` (`id_teacher`);

--
-- Index pour la table `affiliation_student`
--
ALTER TABLE `affiliation_student`
  ADD PRIMARY KEY (`id_affiliation_student`),
  ADD KEY `fk_aff_etud` (`id_student`),
  ADD KEY `fk_aff_group` (`id_group_session`),
  ADD KEY `fk_aff_prog` (`id_program`);

--
-- Index pour la table `awards`
--
ALTER TABLE `awards`
  ADD PRIMARY KEY (`id_awards`),
  ADD KEY `fk_awards_group_session` (`id_group_session`),
  ADD KEY `fk_awards_course` (`id_course`);

--
-- Index pour la table `classroom`
--
ALTER TABLE `classroom`
  ADD PRIMARY KEY (`id_classroom`);

--
-- Index pour la table `commune`
--
ALTER TABLE `commune`
  ADD PRIMARY KEY (`id_commune`),
  ADD KEY `id_departement` (`id_departement`);

--
-- Index pour la table `contact`
--
ALTER TABLE `contact`
  ADD KEY `fk_about_contact` (`id_eta`);

--
-- Index pour la table `country_visited`
--
ALTER TABLE `country_visited`
  ADD PRIMARY KEY (`id_country`);

--
-- Index pour la table `course`
--
ALTER TABLE `course`
  ADD PRIMARY KEY (`id_course`),
  ADD KEY `fk_course_session_program` (`id_session_program`);

--
-- Index pour la table `departement`
--
ALTER TABLE `departement`
  ADD PRIMARY KEY (`id_departement`);

--
-- Index pour la table `employee`
--
ALTER TABLE `employee`
  ADD PRIMARY KEY (`id_emp`),
  ADD UNIQUE KEY `id_person` (`id_person`),
  ADD KEY `id_person_2` (`id_person`);

--
-- Index pour la table `evaluation`
--
ALTER TABLE `evaluation`
  ADD PRIMARY KEY (`id_evaluation`),
  ADD KEY `fk_awards_evaluation` (`id_awards`);

--
-- Index pour la table `fee_program`
--
ALTER TABLE `fee_program`
  ADD PRIMARY KEY (`id_fee_program`),
  ADD KEY `fk_fee_program_program` (`id_program`),
  ADD KEY `fk_fee_program_session_promotion` (`id_session_promo`);

--
-- Index pour la table `galery`
--
ALTER TABLE `galery`
  ADD PRIMARY KEY (`id_picture_galery`);

--
-- Index pour la table `group_session`
--
ALTER TABLE `group_session`
  ADD PRIMARY KEY (`id_group_session`),
  ADD KEY `fk_session_promotion_group_session` (`id_session_promo`),
  ADD KEY `fk_vacation_group_session` (`id_vacation`);

--
-- Index pour la table `pays_visiter`
--
ALTER TABLE `pays_visiter`
  ADD PRIMARY KEY (`id_pays`);

--
-- Index pour la table `personn`
--
ALTER TABLE `personn`
  ADD PRIMARY KEY (`id_person`),
  ADD UNIQUE KEY `nif_or_cin_person` (`nif_or_cin_person`),
  ADD UNIQUE KEY `email_person` (`email_person`),
  ADD KEY `fk_personn_commune` (`city_person`),
  ADD KEY `fk_personn_commune_palce` (`place_of_birth_person`),
  ADD KEY `nif_or_cin_person_2` (`nif_or_cin_person`),
  ADD KEY `email_person_2` (`email_person`);

--
-- Index pour la table `program`
--
ALTER TABLE `program`
  ADD PRIMARY KEY (`id_program`),
  ADD UNIQUE KEY `name_program` (`name_program`),
  ADD KEY `name_program_2` (`name_program`),
  ADD KEY `fk_for_dur` (`id_program_duration`),
  ADD KEY `fk_for_typ` (`id_program_type`);

--
-- Index pour la table `program_duration`
--
ALTER TABLE `program_duration`
  ADD PRIMARY KEY (`id_program_duration`),
  ADD UNIQUE KEY `range_program_duration` (`range_program_duration`),
  ADD KEY `range_program_duration_2` (`range_program_duration`);

--
-- Index pour la table `program_type`
--
ALTER TABLE `program_type`
  ADD PRIMARY KEY (`id_program_type`),
  ADD UNIQUE KEY `title_program_type` (`title_program_type`),
  ADD KEY `title_program_type_2` (`title_program_type`);

--
-- Index pour la table `rating`
--
ALTER TABLE `rating`
  ADD PRIMARY KEY (`id_rating`),
  ADD KEY `fk_rating_evaluation` (`id_evaluation`),
  ADD KEY `fk_rating_student` (`id_student`);

--
-- Index pour la table `schedule`
--
ALTER TABLE `schedule`
  ADD PRIMARY KEY (`id_schedule`),
  ADD KEY `fk_schedule_classroom` (`id_classroom`),
  ADD KEY `fk_affiliation_course_classroom` (`id_affiliate`);

--
-- Index pour la table `select_country`
--
ALTER TABLE `select_country`
  ADD PRIMARY KEY (`id_select_country`),
  ADD KEY `fk_select_country_country_visited` (`id_country`),
  ADD KEY `fk_select_country_personn` (`id_person`);

--
-- Index pour la table `session_program`
--
ALTER TABLE `session_program`
  ADD PRIMARY KEY (`id_session_program`),
  ADD KEY `fk_session_program_program` (`id_program`);

--
-- Index pour la table `session_promotion`
--
ALTER TABLE `session_promotion`
  ADD PRIMARY KEY (`id_session_promo`),
  ADD UNIQUE KEY `start_session` (`start_session`),
  ADD KEY `start_session_2` (`start_session`);

--
-- Index pour la table `socialmedia`
--
ALTER TABLE `socialmedia`
  ADD KEY `fk_about_socialmedia` (`id_eta`);

--
-- Index pour la table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`id_student`),
  ADD UNIQUE KEY `id_person` (`id_person`),
  ADD KEY `id_person_2` (`id_person`);

--
-- Index pour la table `teacher`
--
ALTER TABLE `teacher`
  ADD PRIMARY KEY (`id_teacher`),
  ADD UNIQUE KEY `id_person` (`id_person`),
  ADD KEY `id_person_2` (`id_person`);

--
-- Index pour la table `testimonial`
--
ALTER TABLE `testimonial`
  ADD PRIMARY KEY (`id_testimonial`);

--
-- Index pour la table `user_admnistration`
--
ALTER TABLE `user_admnistration`
  ADD PRIMARY KEY (`id_user_admin`),
  ADD KEY `fk_admin_user_user_admnistration` (`id_admin`);

--
-- Index pour la table `user_employee`
--
ALTER TABLE `user_employee`
  ADD PRIMARY KEY (`id_user_emp`),
  ADD KEY `fk_emp_user_employee` (`id_emp`);

--
-- Index pour la table `vacation`
--
ALTER TABLE `vacation`
  ADD PRIMARY KEY (`id_vacation`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `admission_request`
--
ALTER TABLE `admission_request`
  MODIFY `id_admission_request` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `affiliation_course`
--
ALTER TABLE `affiliation_course`
  MODIFY `id_affiliate` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `affiliation_student`
--
ALTER TABLE `affiliation_student`
  MODIFY `id_affiliation_student` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `awards`
--
ALTER TABLE `awards`
  MODIFY `id_awards` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `classroom`
--
ALTER TABLE `classroom`
  MODIFY `id_classroom` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `country_visited`
--
ALTER TABLE `country_visited`
  MODIFY `id_country` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT pour la table `course`
--
ALTER TABLE `course`
  MODIFY `id_course` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `evaluation`
--
ALTER TABLE `evaluation`
  MODIFY `id_evaluation` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `fee_program`
--
ALTER TABLE `fee_program`
  MODIFY `id_fee_program` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `galery`
--
ALTER TABLE `galery`
  MODIFY `id_picture_galery` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `group_session`
--
ALTER TABLE `group_session`
  MODIFY `id_group_session` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `pays_visiter`
--
ALTER TABLE `pays_visiter`
  MODIFY `id_pays` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `personn`
--
ALTER TABLE `personn`
  MODIFY `id_person` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `program_duration`
--
ALTER TABLE `program_duration`
  MODIFY `id_program_duration` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `program_type`
--
ALTER TABLE `program_type`
  MODIFY `id_program_type` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `rating`
--
ALTER TABLE `rating`
  MODIFY `id_rating` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `schedule`
--
ALTER TABLE `schedule`
  MODIFY `id_schedule` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `select_country`
--
ALTER TABLE `select_country`
  MODIFY `id_select_country` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `session_program`
--
ALTER TABLE `session_program`
  MODIFY `id_session_program` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `session_promotion`
--
ALTER TABLE `session_promotion`
  MODIFY `id_session_promo` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `testimonial`
--
ALTER TABLE `testimonial`
  MODIFY `id_testimonial` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `user_admnistration`
--
ALTER TABLE `user_admnistration`
  MODIFY `id_user_admin` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `user_employee`
--
ALTER TABLE `user_employee`
  MODIFY `id_user_emp` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `vacation`
--
ALTER TABLE `vacation`
  MODIFY `id_vacation` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `admission_request`
--
ALTER TABLE `admission_request`
  ADD CONSTRAINT `fk_admission_request_prog` FOREIGN KEY (`id_program`) REFERENCES `program` (`id_program`),
  ADD CONSTRAINT `fk_vacation_admission_request` FOREIGN KEY (`id_vacation`) REFERENCES `vacation` (`id_vacation`);

--
-- Contraintes pour la table `admnistration`
--
ALTER TABLE `admnistration`
  ADD CONSTRAINT `fk_per_admin` FOREIGN KEY (`id_person`) REFERENCES `personn` (`id_person`);

--
-- Contraintes pour la table `affiliation_course`
--
ALTER TABLE `affiliation_course`
  ADD CONSTRAINT `fk_affiliation_course_cours` FOREIGN KEY (`id_course`) REFERENCES `course` (`id_course`),
  ADD CONSTRAINT `fk_affiliation_course_group_session` FOREIGN KEY (`id_group_session`) REFERENCES `group_session` (`id_group_session`),
  ADD CONSTRAINT `fk_affiliation_course_teacher` FOREIGN KEY (`id_teacher`) REFERENCES `teacher` (`id_teacher`);

--
-- Contraintes pour la table `affiliation_student`
--
ALTER TABLE `affiliation_student`
  ADD CONSTRAINT `fk_aff_etud` FOREIGN KEY (`id_student`) REFERENCES `student` (`id_student`),
  ADD CONSTRAINT `fk_aff_group` FOREIGN KEY (`id_group_session`) REFERENCES `group_session` (`id_group_session`),
  ADD CONSTRAINT `fk_aff_prog` FOREIGN KEY (`id_program`) REFERENCES `program` (`id_program`);

--
-- Contraintes pour la table `awards`
--
ALTER TABLE `awards`
  ADD CONSTRAINT `fk_awards_course` FOREIGN KEY (`id_course`) REFERENCES `course` (`id_course`),
  ADD CONSTRAINT `fk_awards_group_session` FOREIGN KEY (`id_group_session`) REFERENCES `group_session` (`id_group_session`);

--
-- Contraintes pour la table `commune`
--
ALTER TABLE `commune`
  ADD CONSTRAINT `commune_ibfk_1` FOREIGN KEY (`id_departement`) REFERENCES `departement` (`id_departement`);

--
-- Contraintes pour la table `contact`
--
ALTER TABLE `contact`
  ADD CONSTRAINT `fk_about_contact` FOREIGN KEY (`id_eta`) REFERENCES `about` (`id_eta`);

--
-- Contraintes pour la table `course`
--
ALTER TABLE `course`
  ADD CONSTRAINT `fk_course_session_program` FOREIGN KEY (`id_session_program`) REFERENCES `session_program` (`id_session_program`);

--
-- Contraintes pour la table `employee`
--
ALTER TABLE `employee`
  ADD CONSTRAINT `fk_per_emp` FOREIGN KEY (`id_person`) REFERENCES `personn` (`id_person`);

--
-- Contraintes pour la table `evaluation`
--
ALTER TABLE `evaluation`
  ADD CONSTRAINT `fk_awards_evaluation` FOREIGN KEY (`id_awards`) REFERENCES `awards` (`id_awards`);

--
-- Contraintes pour la table `fee_program`
--
ALTER TABLE `fee_program`
  ADD CONSTRAINT `fk_fee_program_program` FOREIGN KEY (`id_program`) REFERENCES `program` (`id_program`),
  ADD CONSTRAINT `fk_fee_program_session_promotion` FOREIGN KEY (`id_session_promo`) REFERENCES `session_promotion` (`id_session_promo`);

--
-- Contraintes pour la table `group_session`
--
ALTER TABLE `group_session`
  ADD CONSTRAINT `fk_session_promotion_group_session` FOREIGN KEY (`id_session_promo`) REFERENCES `session_promotion` (`id_session_promo`),
  ADD CONSTRAINT `fk_vacation_group_session` FOREIGN KEY (`id_vacation`) REFERENCES `vacation` (`id_vacation`);

--
-- Contraintes pour la table `personn`
--
ALTER TABLE `personn`
  ADD CONSTRAINT `fk_personn_commune` FOREIGN KEY (`city_person`) REFERENCES `commune` (`id_commune`),
  ADD CONSTRAINT `fk_personn_commune_palce` FOREIGN KEY (`place_of_birth_person`) REFERENCES `commune` (`id_commune`);

--
-- Contraintes pour la table `program`
--
ALTER TABLE `program`
  ADD CONSTRAINT `fk_for_dur` FOREIGN KEY (`id_program_duration`) REFERENCES `program_duration` (`id_program_duration`),
  ADD CONSTRAINT `fk_for_typ` FOREIGN KEY (`id_program_type`) REFERENCES `program_type` (`id_program_type`);

--
-- Contraintes pour la table `rating`
--
ALTER TABLE `rating`
  ADD CONSTRAINT `fk_rating_evaluation` FOREIGN KEY (`id_evaluation`) REFERENCES `evaluation` (`id_evaluation`),
  ADD CONSTRAINT `fk_rating_student` FOREIGN KEY (`id_student`) REFERENCES `student` (`id_student`);

--
-- Contraintes pour la table `schedule`
--
ALTER TABLE `schedule`
  ADD CONSTRAINT `fk_affiliation_course_classroom` FOREIGN KEY (`id_affiliate`) REFERENCES `affiliation_course` (`id_affiliate`),
  ADD CONSTRAINT `fk_schedule_classroom` FOREIGN KEY (`id_classroom`) REFERENCES `classroom` (`id_classroom`);

--
-- Contraintes pour la table `select_country`
--
ALTER TABLE `select_country`
  ADD CONSTRAINT `fk_select_country_country_visited` FOREIGN KEY (`id_country`) REFERENCES `country_visited` (`id_country`),
  ADD CONSTRAINT `fk_select_country_personn` FOREIGN KEY (`id_person`) REFERENCES `personn` (`id_person`);

--
-- Contraintes pour la table `session_program`
--
ALTER TABLE `session_program`
  ADD CONSTRAINT `fk_session_program_program` FOREIGN KEY (`id_program`) REFERENCES `program` (`id_program`);

--
-- Contraintes pour la table `socialmedia`
--
ALTER TABLE `socialmedia`
  ADD CONSTRAINT `fk_about_socialmedia` FOREIGN KEY (`id_eta`) REFERENCES `about` (`id_eta`);

--
-- Contraintes pour la table `student`
--
ALTER TABLE `student`
  ADD CONSTRAINT `fk_etud_per` FOREIGN KEY (`id_person`) REFERENCES `personn` (`id_person`);

--
-- Contraintes pour la table `teacher`
--
ALTER TABLE `teacher`
  ADD CONSTRAINT `fk_person_teacher` FOREIGN KEY (`id_person`) REFERENCES `personn` (`id_person`);

--
-- Contraintes pour la table `user_admnistration`
--
ALTER TABLE `user_admnistration`
  ADD CONSTRAINT `fk_admin_user_user_admnistration` FOREIGN KEY (`id_admin`) REFERENCES `admnistration` (`id_admin`);

--
-- Contraintes pour la table `user_employee`
--
ALTER TABLE `user_employee`
  ADD CONSTRAINT `fk_emp_user_employee` FOREIGN KEY (`id_emp`) REFERENCES `employee` (`id_emp`);
--
-- Base de données : `gestionuniversite`
--
CREATE DATABASE IF NOT EXISTS `gestionuniversite` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `gestionuniversite`;

-- --------------------------------------------------------

--
-- Structure de la table `ancienpaiment`
--

CREATE TABLE `ancienpaiment` (
  `codepc` varchar(20) DEFAULT NULL,
  `Id_Opt` varchar(20) DEFAULT NULL,
  `fraisInscription` int(11) DEFAULT NULL,
  `fraisDentres` int(11) DEFAULT NULL,
  `fraisSession` int(11) DEFAULT NULL,
  `Dateenreg` varchar(50) DEFAULT NULL,
  `dateenregmodif` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `ancienpaiment`
--

INSERT INTO `ancienpaiment` (`codepc`, `Id_Opt`, `fraisInscription`, `fraisDentres`, `fraisSession`, `Dateenreg`, `dateenregmodif`) VALUES
('Paie-Options-4078', 'Options-4078', 250, 2520, 4500, '2022/04/19', '2022/05/26'),
('Paie-Options-4078', 'Options-4078', 250, 2520, 4500, '2022/04/19', '2022/05/26'),
('Paie-Options-4078', 'Options-4078', 250, 2580, 4500, '2022/04/19', '2022/05/26'),
('Paie-Options-7680', 'Options-7680', 300, 1000, 2000, '2022/05/26', '2022/05/26'),
('Paie-Options-4078', 'Options-4078', 44, 44, 44, '2022/04/19', '2022/05/26'),
('Paie-Options-7680', 'Options-7680', 44, 44, 44, '2022/05/26', '2022/05/26'),
('Paie-Options-7680', 'Options-7680', 500, 3000, 2000, '2022/05/26', '2022/06/01'),
('Paie-Options-7680', 'Options-7680', 500, 3000, 2000, '2022/05/26', '2022/06/01'),
('Paie-Options-7680', 'Options-7680', 500, 3000, 2000, '2022/05/26', '2022/06/01'),
('Paie-Options-7680', 'Options-7680', 505, 3000, 2000, '2022/05/26', '2022/06/01'),
('Paie-Options-7680', 'Options-7680', 505, 3000, 2050, '2022/05/26', '2022/06/01'),
('Paie-Options-2144', 'Options-2144', 700, 2000, 3000, '2022/06/05', '2022/06/05'),
('Paie-Options-5009', 'Options-5009', 1500, 2000, 300, '2022/06/06', '2022/06/06'),
('Paie-Options-5245', 'Options-5245', 800, 2000, 2500, '2022/06/10', '2022/06/10'),
('Paie-Options-9828', 'Options-9828', 300, 2500, 1000, '2022/04/15', '2022/07/27'),
('Paie-Options-9828', 'Options-9828', 350, 2500, 1000, '2022/04/15', '2022/07/27'),
('Paie-Options-1165', 'Options-1165', 300, 1000, 2000, '2022/04/18', '2022/07/28');

-- --------------------------------------------------------

--
-- Structure de la table `comptepaiment`
--

CREATE TABLE `comptepaiment` (
  `CodeCompte` varchar(30) NOT NULL,
  `Id_Opt` varchar(20) DEFAULT NULL,
  `Id_Etud` varchar(20) DEFAULT NULL,
  `fraisInscription` double DEFAULT NULL,
  `fraisDentres` double DEFAULT NULL,
  `fraisSession` double DEFAULT NULL,
  `solde` double DEFAULT NULL,
  `Dateenreg` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `comptepaiment`
--

INSERT INTO `comptepaiment` (`CodeCompte`, `Id_Opt`, `Id_Etud`, `fraisInscription`, `fraisDentres`, `fraisSession`, `solde`, `Dateenreg`) VALUES
('Compte-1025', 'Options-9828', 'Etud-6418', 300, 2500, 1000, 0, '2022/04/28'),
('Compte-13057', 'Options-9828', 'Etud-4795', 300, 2500, 1000, 0, '2022/04/28'),
('Compte-15502', 'Options-9828', 'Etud-8327', 300, 2500, 1000, 0, '2022/04/28'),
('Compte-16526', 'Options-9828', 'Etud-1085', 300, 2500, 1000, 0, '2022/04/28'),
('Compte-16698', 'Options-9828', 'Etud-2071', 300, 2500, 1000, 0, '2022/04/28'),
('Compte-16750', 'Options-9828', 'Etud-10521', 300, 2500, 1000, 0, '2022/04/28'),
('Compte-18524', 'Options-9593', 'Etud-10661', 250, 2500, 4500, 0, '2022/05/03'),
('Compte-20072', 'Options-9828', 'Etud-2168', 300, 2500, 1000, 4800, '2022/04/28'),
('Compte-21501', 'Options-5245', 'Etud-6264', 850, 2000, 2500, 0, '2022/07/21'),
('Compte-22069', 'Options-1165', 'Etud-1286', 300, 1000, 2000, 0, '2022/06/10'),
('Compte-22154', 'Options-9828', 'Etud-10949', 300, 2500, 1000, 0, '2022/04/28'),
('Compte-25410', 'Options-9828', 'Etud-2380', 300, 2500, 1000, 0, '2022/06/01'),
('Compte-26100', 'Options-9828', 'Etud-1156', 300, 2500, 1000, 0, '2022/04/28'),
('Compte-2753', 'Options-9828', 'Etud-6839', 300, 2500, 1000, 0, '2022/04/28'),
('Compte-28329', 'Options-9828', 'Etud-5638', 300, 2500, 1000, 0, '2022/04/28'),
('Compte-28351', 'Options-9828', 'Etud-10265', 300, 2500, 1000, 0, '2022/04/28'),
('Compte-30043', 'Options-9593', 'Etud-834', 250, 2500, 4500, 0, '2022/07/21'),
('Compte-30060', 'Options-4078', 'Etud-449', 500, 3000, 2000, 0, '2022/07/27'),
('Compte-30273', 'Options-1165', 'Etud-5732', 300, 1000, 2000, 5000, '2022/07/29'),
('Compte-31471', 'Options-9828', 'Etud-1024', 300, 2500, 1000, 0, '2022/04/28'),
('Compte-31846', 'Options-1165', 'Etud-2481', 300, 1000, 2000, 0, '2022/06/25'),
('Compte-34828', 'Options-9828', 'Etud-2252', 300, 2500, 1000, 7800, '2022/04/28'),
('Compte-41650', 'Options-6610', 'Etud-10215', 250, 2500, 4500, 0, '2022/05/16'),
('Compte-46456', 'Options-9828', 'Etud-9972', 300, 2500, 1000, 0, '2022/04/26'),
('Compte-52899', 'Options-9828', 'Etud-10696', 300, 2500, 1000, 0, '2022/04/28'),
('Compte-55130', 'Options-9828', 'Etud-3700', 300, 2500, 1000, 0, '2022/04/28'),
('Compte-56855', 'Options-2144', 'Etud-5720', 700, 2000, 3000, 0, '2022/07/27'),
('Compte-5768', 'Options-9828', 'Etud-6872', 300, 2500, 1000, 0, '2022/04/28'),
('Compte-60089', 'Options-1165', 'Etud-5509', 300, 1000, 2000, 0, '2022/05/16'),
('Compte-62873', 'Options-1165', 'Etud-10861', 300, 1000, 2000, 0, '2022/07/21'),
('Compte-63101', 'Options-1165', 'Etud-4640', 300, 1000, 2000, 0, '2022/06/12'),
('Compte-64402', 'Options-812', 'Etud-10112', 500, 2500, 4500, 0, '2022/07/21'),
('Compte-66886', 'Options-9828', 'Etud-4022', 300, 2500, 1000, 0, '2022/04/28'),
('Compte-72196', 'Options-6610', 'Etud-3334', 250, 2500, 4500, 0, '2022/05/16'),
('Compte-74664', 'Options-4078', 'Etud-2583', 500, 3000, 2000, 0, '2022/07/28'),
('Compte-76502', 'Options-9828', 'Etud-4664', 300, 2500, 1000, 0, '2022/04/16'),
('Compte-81677', 'Options-1165', 'Etud-1095', 300, 1000, 2000, 0, '2022/06/29'),
('Compte-82218', 'Options-9828', 'Etud-5154', 300, 2500, 1000, 0, '2022/04/28'),
('Compte-8769', 'Options-9828', 'Etud-1195', 300, 2500, 1000, 0, '2022/04/28'),
('Compte-89259', 'Options-6610', 'Etud-1378', 250, 2500, 4500, 0, '2022/05/16'),
('Compte-89386', 'Options-9828', 'Etud-7231', 300, 2500, 1000, 0, '2022/04/28'),
('Compte-89389', 'Options-9828', 'Etud-6181', 300, 2500, 1000, 0, '2022/04/28'),
('Compte-9446', 'Options-9828', 'Etud-8778', 300, 2500, 1000, 0, '2022/04/28'),
('Compte-97756', 'Options-9828', 'Etud-229', 300, 2500, 1000, 0, '2022/04/28');

-- --------------------------------------------------------

--
-- Structure de la table `connexion`
--

CREATE TABLE `connexion` (
  `code` varchar(15) NOT NULL,
  `nommachine` varchar(100) NOT NULL,
  `Dateenreg` varchar(65) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `connexion`
--

INSERT INTO `connexion` (`code`, `nommachine`, `Dateenreg`) VALUES
('DoJh-5919', '127.0.0.1', '2022/07/29 15:29:42'),
('LaKe-79109', '169.254.207.223', '2022/07/29 16:25:04'),
('jiij-45406', '169.254.207.223', '2022/07/29 16:37:10'),
('DoJh-5919', '169.254.207.223', '2022/07/29 16:41:31'),
('Dues-81526', '169.254.207.223', '2022/07/29 16:57:43'),
('LaKe-79109', '169.254.207.223', '2022/07/29 17:09:41'),
('AlSt-55057', '192.168.43.168', '2022/08/04 13:37:39'),
('LaKe-79109', '127.0.0.1', '2022/12/29 19:40:34');

-- --------------------------------------------------------

--
-- Structure de la table `cours`
--

CREATE TABLE `cours` (
  `Id_Cours` varchar(20) NOT NULL,
  `Id_Opt` varchar(20) DEFAULT NULL,
  `codeniv` int(11) DEFAULT NULL,
  `codesession` int(11) DEFAULT NULL,
  `Nom_Cours` varchar(100) DEFAULT NULL,
  `Dateenreg` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `cours`
--

INSERT INTO `cours` (`Id_Cours`, `Id_Opt`, `codeniv`, `codesession`, `Nom_Cours`, `Dateenreg`) VALUES
('Cours-0', 'Options-9828', 1, 2, 'Statisques 2', '2022/04/14'),
('Cours-109', 'Options-9828', 1, 1, 'Architectures des ordinateurs', '2022/04/14'),
('Cours-110', 'Options-1165', 4, 2, 'Xml', '2022/06/06'),
('Cours-1274', 'Options-4227', 2, 2, 'Macroéconomie II', '2022/04/26'),
('Cours-14', 'Options-9828', 1, 2, 'Programmation Fondamentale', '2022/04/14'),
('Cours-141', 'Options-5009', 2, 2, 'Transport', '2022/04/26'),
('Cours-1420', 'Options-9828', 3, 2, 'Système Information 2', '2022/04/14'),
('Cours-149', 'Options-1165', 4, 1, 'Principes du design I', '2022/04/26'),
('Cours-16', 'Options-9828', 1, 1, 'Comptabilité 1', '2022/04/14'),
('Cours-1670', 'Options-9828', 2, 2, 'Système Exploitation 2', '2022/04/14'),
('Cours-18', 'Options-9828', 1, 2, 'Programmation C', '2022/04/14'),
('Cours-1814', 'Options-1165', 3, 2, 'Sciences graphiques II', '2022/04/26'),
('Cours-193', 'Options-5245', 1, 1, 'Math', '2022/06/10'),
('Cours-1945', 'Options-4227', 4, 2, 'Méthodes quantitatives', '2022/04/26'),
('Cours-1999', 'Options-1165', 2, 1, 'Éléments des machines', '2022/04/26'),
('Cours-201', 'Options-9828', 3, 1, 'CFBD 1', '2022/04/14'),
('Cours-2063', 'Options-9828', 3, 1, 'Système Information 1', '2022/04/14'),
('Cours-2228', 'Options-9828', 3, 2, 'Recherche Opérationelle 2', '2022/04/14'),
('Cours-2271', 'Options-9593', 3, 2, 'biotechnologies', '2022/04/26'),
('Cours-23', 'Options-9828', 1, 2, 'Calcul Intégrale', '2022/04/14'),
('Cours-2303', 'Options-5009', 3, 2, 'Construction Civile', '2022/04/26'),
('Cours-2378', 'Options-9828', 2, 2, 'Principes Administration', '2022/04/14'),
('Cours-2584', 'Options-1165', 5, 1, 'Mécanique des fluides I', '2022/04/26'),
('Cours-2679', 'Options-9828', 2, 1, 'Système Exploitation 1', '2022/04/14'),
('Cours-2710', 'Options-4227', 3, 1, 'Économie internationale', '2022/04/26'),
('Cours-2730', 'Options-9828', 2, 1, 'HTML', '2022/04/14'),
('Cours-2905', 'Options-9593', 2, 1, 'sciences de la santé', '2022/04/26'),
('Cours-3086', 'Options-6610', 2, 1, 'Sociologie Du Droit', '2022/04/26'),
('Cours-3167', 'Options-5009', 1, 1, 'Mécanique des Sols', '2022/04/26'),
('Cours-3260', 'Options-9828', 2, 1, 'Ms-Excel', '2022/04/14'),
('Cours-3277', 'Options-9593', 1, 1, 'techniques de santé animale', '2022/04/26'),
('Cours-3454', 'Options-1165', 2, 2, 'Analyse structurelle', '2022/04/26'),
('Cours-3520', 'Options-9828', 3, 1, 'Recherche Opérationelle 1', '2022/04/14'),
('Cours-3635', 'Options-5009', 5, 1, 'Organisation de Chantier', '2022/04/26'),
('Cours-3662', 'Options-4227', 5, 2, 'Économétrie I', '2022/04/26'),
('Cours-3689', 'Options-9593', 1, 1, 'Biologie Medicale', '2022/05/25'),
('Cours-37', 'Options-9828', 1, 1, 'Algèbre de Boole', '2022/04/14'),
('Cours-3714', 'Options-9828', 4, 2, 'Oracle 2', '2022/06/06'),
('Cours-3739', 'Options-9828', 2, 1, 'Programmation C2', '2022/04/14'),
('Cours-3805', 'Options-1165', 4, 2, 'Oracle 2', '2022/06/06'),
('Cours-4004', 'Options-9828', 2, 2, 'PHP', '2022/04/14'),
('Cours-4009', 'Options-9828', 4, 1, 'Oracle', '2022/06/06'),
('Cours-41', 'Options-9828', 1, 1, 'Analyse Mathématique', '2022/04/14'),
('Cours-4189', 'Options-233', 1, 2, 'expériences et méthodes II', '2022/04/26'),
('Cours-4328', 'Options-9593', 2, 2, 'techniques d\'hygiène dentaire', '2022/04/26'),
('Cours-4437', 'Options-4078', 5, 2, 'Principes de Gestion', '2022/04/26'),
('Cours-4541', 'Options-233', 3, 2, 'Organisations industrielles II', '2022/04/26'),
('Cours-472', 'Options-9828', 2, 1, 'Assembleur', '2022/04/14'),
('Cours-4809', 'Options-9593', 4, 2, 'techniques d\'analyses biomédicales', '2022/04/26'),
('Cours-4895', 'Options-233', 2, 2, 'informatique décisionnelles II', '2022/04/26'),
('Cours-4910', 'Options-1165', 1, 2, 'Mécanique appliquée', '2022/04/26'),
('Cours-4939', 'Options-4078', 1, 1, 'Gestion de Trésorerie I', '2022/04/26'),
('Cours-4943', 'Options-4078', 5, 1, 'Microéconomie', '2022/04/26'),
('Cours-4980', 'Options-1165', 1, 1, 'procédés de fabrication', '2022/04/26'),
('Cours-50', 'Options-9828', 1, 1, 'Anglais', '2022/04/14'),
('Cours-51', 'Options-9828', 1, 1, 'Ms Windows/Dos', '2022/04/14'),
('Cours-5133', 'Options-5009', 3, 1, 'Irrigation', '2022/04/26'),
('Cours-5141', 'Options-9828', 5, 1, 'JavaScript', '2022/06/06'),
('Cours-5226', 'Options-5009', 1, 2, 'Routes', '2022/04/26'),
('Cours-5349', 'Options-9828', 2, 1, 'Concepts Objet', '2022/04/14'),
('Cours-5364', 'Options-9828', 3, 2, 'VB.NET 2', '2022/04/14'),
('Cours-5425', 'Options-4078', 2, 2, 'Inférence Statistique II', '2022/04/26'),
('Cours-5461', 'Options-9828', 2, 2, 'Programmation C++', '2022/04/14'),
('Cours-5670', 'Options-6610', 4, 2, 'Français Et Communication.', '2022/04/26'),
('Cours-5847', 'Options-233', 2, 1, 'informatique décisionnelles I', '2022/04/26'),
('Cours-5900', 'Options-233', 4, 1, 'Automatismes I', '2022/04/26'),
('Cours-5933', 'Options-5009', 5, 2, 'Probabilités', '2022/04/26'),
('Cours-6017', 'Options-6610', 1, 2, 'Droit Pénal', '2022/04/26'),
('Cours-607', 'Options-9828', 3, 2, 'MySQL 2', '2022/04/14'),
('Cours-6073', 'Options-9828', 2, 1, 'Analyse Numérique 1', '2022/04/14'),
('Cours-6241', 'Options-9828', 2, 2, 'Structure de Données', '2022/04/14'),
('Cours-6298', 'Options-9828', 2, 2, 'Infographie', '2022/04/14'),
('Cours-6351', 'Options-6610', 2, 2, 'Comptabilité', '2022/04/26'),
('Cours-636', 'Options-4078', 1, 2, 'Comptabilité de l\'assurance', '2022/04/26'),
('Cours-6371', 'Options-1165', 4, 2, 'Principes du design II', '2022/04/26'),
('Cours-6398', 'Options-4078', 3, 2, 'Planification et Contrôle Budgétaire I', '2022/04/26'),
('Cours-6410', 'Options-9593', 4, 1, 'techniques d\'électrophysiologie', '2022/04/26'),
('Cours-650', 'Options-4227', 4, 1, 'Économie publique', '2022/04/26'),
('Cours-6523', 'Options-9828', 3, 2, 'Réseaux 2', '2022/04/14'),
('Cours-6580', 'Options-6610', 3, 1, 'Histoire Du Droit.', '2022/04/26'),
('Cours-66', 'Options-9828', 1, 2, 'Ms-Word', '2022/04/14'),
('Cours-6702', 'Options-9828', 3, 1, 'PHP 2', '2022/04/14'),
('Cours-69', 'Options-9828', 1, 2, 'Algèbre Linéaire 2', '2022/04/14'),
('Cours-6921', 'Options-6610', 1, 1, 'Droit Civil', '2022/04/26'),
('Cours-6923', 'Options-5009', 2, 1, 'Hydrologie', '2022/04/26'),
('Cours-6944', 'Options-4227', 5, 1, 'Économie du tourisme', '2022/04/26'),
('Cours-6956', 'Options-9828', 3, 1, 'VB.NET 1', '2022/04/14'),
('Cours-6973', 'Options-233', 1, 1, 'expériences et méthodes', '2022/04/26'),
('Cours-6976', 'Options-5009', 4, 1, 'Drainage', '2022/04/26'),
('Cours-72', 'Options-9828', 1, 1, 'Statisques 1', '2022/04/14'),
('Cours-737', 'Options-9828', 2, 2, 'Ms-Access', '2022/04/14'),
('Cours-74', 'Options-9828', 1, 2, 'Dépannage 1', '2022/04/14'),
('Cours-7484', 'Options-9828', 2, 2, 'Analyse Numérique 2', '2022/04/14'),
('Cours-7559', 'Options-9828', 3, 2, 'Java 2', '2022/04/14'),
('Cours-7798', 'Options-5009', 1, 2, 'Calcul des Structures', '2022/04/26'),
('Cours-7803', 'Options-4227', 2, 1, 'Macroéconomie I', '2022/04/26'),
('Cours-7997', 'Options-6610', 5, 2, 'Procédure Commerciale', '2022/04/26'),
('Cours-80', 'Options-9828', 1, 2, 'Comptabilité 2', '2022/04/14'),
('Cours-8010', 'Options-4078', 5, 2, 'Sociologie Générale', '2022/04/26'),
('Cours-8067', 'Options-9828', 2, 1, 'Français1', '2022/04/14'),
('Cours-815', 'Options-233', 5, 2, 'Bilan personnel d\'activités', '2022/04/26'),
('Cours-8193', 'Options-9828', 3, 1, 'MySQL 1', '2022/04/14'),
('Cours-8251', 'Options-4078', 4, 2, 'Vérification', '2022/04/26'),
('Cours-8310', 'Options-4078', 1, 1, 'Comptabilité Financière', '2022/04/26'),
('Cours-835', 'Options-233', 3, 1, 'Organisations industrielles I', '2022/04/26'),
('Cours-8452', 'Options-9593', 5, 1, 'techniques d\'inhalothérapie', '2022/04/26'),
('Cours-8544', 'Options-9828', 2, 2, 'EAN', '2022/04/14'),
('Cours-8598', 'Options-9828', 3, 1, 'Langage Formel', '2022/04/14'),
('Cours-8629', 'Options-9828', 2, 1, 'Dépannage 2', '2022/04/14'),
('Cours-87', 'Options-9828', 2, 2, 'Français2', '2022/04/14'),
('Cours-8702', 'Options-4078', 3, 1, 'Gestion de Trésorerie II', '2022/04/26'),
('Cours-8712', 'Options-9828', 4, 2, 'Systeme repartis Java', '2022/07/29'),
('Cours-8745', 'Options-4227', 3, 2, 'droit et économie', '2022/04/26'),
('Cours-8822', 'Options-4227', 1, 1, 'Microéconomie', '2022/04/26'),
('Cours-8826', 'Options-9828', 3, 1, 'Réseaux 1', '2022/04/14'),
('Cours-8887', 'Options-233', 4, 2, 'Automatismes II', '2022/04/26'),
('Cours-8918', 'Options-6610', 5, 1, 'Sécurité Sociale', '2022/04/26'),
('Cours-8952', 'Options-4078', 2, 1, 'Inférence Statistique I', '2022/04/26'),
('Cours-9018', 'Options-6610', 4, 1, 'Economie Politique.', '2022/04/26'),
('Cours-9064', 'Options-9593', 3, 1, 'soins préhospitaliers d\'urgence', '2022/04/26'),
('Cours-91', 'Options-9828', 1, 1, 'Algèbre Linéaire ', '2022/04/14'),
('Cours-9183', 'Options-1165', 3, 1, 'Sciences graphiques I', '2022/04/26'),
('Cours-9234', 'Options-9828', 3, 2, 'CFBD 2', '2022/04/14'),
('Cours-9255', 'Options-5009', 1, 1, 'Vibrations', '2022/04/26'),
('Cours-9359', 'Options-9828', 4, 1, 'Asp.Net', '2022/06/06'),
('Cours-9372', 'Options-4227', 5, 1, 'Méthodologie et histoire', '2022/04/26'),
('Cours-940', 'Options-9828', 5, 1, 'Android', '2022/06/06'),
('Cours-9537', 'Options-5009', 4, 2, 'Fondations', '2022/04/26'),
('Cours-9558', 'Options-9828', 3, 1, 'Java 1', '2022/04/14'),
('Cours-9580', 'Options-9593', 5, 2, 'techniques de radiodiagnostic', '2022/04/26'),
('Cours-9626', 'Options-4227', 1, 2, 'Microéconomie II', '2022/04/26'),
('Cours-9640', 'Options-6610', 3, 2, 'Statistique.', '2022/04/26'),
('Cours-9781', 'Options-4078', 4, 1, 'Planification et Contrôle Budgétaire II', '2022/04/26'),
('Cours-9864', 'Options-9828', 2, 1, 'Circuits Electriques', '2022/04/14'),
('Cours-9929', 'Options-9593', 1, 2, 'lettres et arts', '2022/04/26'),
('Cours-9933', 'Options-1165', 5, 2, 'Mécanique des fluides II', '2022/04/26'),
('Cours-9970', 'Options-233', 5, 1, 'Programmation linéaire', '2022/04/26'),
('Cours-9977', 'Options-5009', 2, 2, 'Dessin', '2022/04/26'),
('Cours-9978', 'Options-9828', 3, 2, 'UML', '2022/04/14');

-- --------------------------------------------------------

--
-- Structure de la table `coursselects`
--

CREATE TABLE `coursselects` (
  `codecs` varchar(10) NOT NULL,
  `Id_prof` varchar(60) DEFAULT NULL,
  `Id_Cours` varchar(20) DEFAULT NULL,
  `Vacations` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `coursselects`
--

INSERT INTO `coursselects` (`codecs`, `Id_prof`, `Id_Cours`, `Vacations`) VALUES
('Cs-1068558', 'Prof-165406', 'Cours-5461', 'Matin'),
('Cs-637031', 'Prof-663332', 'Cours-8712', 'Matin');

-- --------------------------------------------------------

--
-- Structure de la table `employe`
--

CREATE TABLE `employe` (
  `code` varchar(15) NOT NULL,
  `fonction` varchar(20) DEFAULT NULL,
  `salaire` float NOT NULL,
  `DateEmbauche` date DEFAULT NULL,
  `urldoc` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `employe`
--

INSERT INTO `employe` (`code`, `fonction`, `salaire`, `DateEmbauche`, `urldoc`) VALUES
('LaKe-79109', 'Coordonnateur', 4800, '2022-04-27', 'src//resources//CvLaKe-79109.pdf'),
('DoJh-5919', 'Secretaire', 3500, '2022-04-28', 'src//resources//CvDoJh-5919.pdf'),
('12cv-72595', 'Comptable', 4500, '2022-07-28', 'src//resources//CV12cv-72595.pdf'),
('JoSy-49755', 'Coordonnateur', 5600, '2022-07-28', 'src//resources//CVJoSy-49755.pdf'),
('AlSt-55057', 'Administrateur', 5000, '2022-07-29', 'src//resources//CVAlSt-55057.pdf'),
('jiij-45406', 'Administrateur', 4500, '2022-07-29', 'src//resources//CVjiij-45406.pdf'),
('DuSt-39221', 'Administrateur', 4600, '2022-07-29', 'src//resources//CvDuSt-39221.pdf'),
('Dues-81526', 'Gestionnaire RH', 5700, '2022-07-29', 'src//resources//CVDues-81526.pdf'),
('DuSt-81308', 'Administrateur', 4500, '2022-07-29', 'src//resources//CVDuSt-81308.pdf'),
('PiMa-12864', 'Administrateur', 4800, '2022-07-29', 'src//resources//CVPiMa-12864.pdf');

-- --------------------------------------------------------

--
-- Structure de la table `etudiant`
--

CREATE TABLE `etudiant` (
  `Id_Etud` varchar(20) NOT NULL,
  `Nom_Etud` varchar(20) DEFAULT NULL,
  `Prenom_Etud` varchar(20) DEFAULT NULL,
  `sexe` varchar(10) DEFAULT NULL,
  `datNaiss` varchar(90) DEFAULT NULL,
  `nif` varchar(40) DEFAULT NULL,
  `adresse` varchar(70) DEFAULT NULL,
  `email` varchar(70) DEFAULT NULL,
  `phone` varchar(35) DEFAULT NULL,
  `nomResponsable` varchar(25) DEFAULT NULL,
  `numeroRefference` varchar(35) DEFAULT NULL,
  `NomVacation` varchar(30) DEFAULT NULL,
  `Id_Opt` varchar(20) DEFAULT NULL,
  `datEnregistr` varchar(50) DEFAULT NULL,
  `promotion` varchar(30) DEFAULT NULL,
  `codeniv` int(11) DEFAULT NULL,
  `urlphoto` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `etudiant`
--

INSERT INTO `etudiant` (`Id_Etud`, `Nom_Etud`, `Prenom_Etud`, `sexe`, `datNaiss`, `nif`, `adresse`, `email`, `phone`, `nomResponsable`, `numeroRefference`, `NomVacation`, `Id_Opt`, `datEnregistr`, `promotion`, `codeniv`, `urlphoto`) VALUES
('Etud-10112', 'Homma', 'Homme', 'Masculin', '2000/12/31', '666-636-3636', 'Amerique', 'Homme@gmail.com', '+5096262-6262', 'Male', '+509 3737-3737', 'Matin', 'Options-812', '2022/07/21', '2022', 1, 'src//resources//ImgEtud-10112.jpeg'),
('Etud-10215', 'Louis', 'Donalso', 'Masculin', '2000/12/31', '999-220-2020', 'delmas 84', 'LouisGoredson@gmail.com', '+5093883-8383', 'Laguerre', '+509 2920-2020', 'Matin', 'Options-6610', '2022/05/16', '2022', 1, 'src//resources//ImgEtud-10215.jpeg'),
('Etud-1024', 'Mesidor', 'Jilot', 'Masculin', '2000/12/31', '555-555-6412', 'imti', 'imti@gmail.com', '+5095555-5555', 'imti', '+509 4444-4444', 'Week-End', 'Options-9828', '2022/04/28', '2022', 1, 'src//resources//ImgEtud-1024.jpeg'),
('Etud-10265', 'Valmond', 'Nelby', 'Masculin', '2000/12/31', '555-555-3466', 'imti', 'imti@gmail.com', '+5095555-5555', 'imti', '+509 4444-4444', 'Week-End', 'Options-9828', '2022/04/28', '2022', 1, 'src//resources//ImgEtud-10265.jpeg'),
('Etud-10521', 'Louis', 'Jamesley', 'Masculin', '2000/12/31', '555-555-5555', 'imti', 'imti@gmail.com', '+5095555-5555', 'imti', '+509 4444-4444', 'Week-End', 'Options-9828', '2022/04/28', '2022', 1, 'src//resources//ImgEtud-10521.jpeg'),
('Etud-10661', 'belnu', 'mathieu', 'Masculin', '2000/12/31', '545-555-5555', 'Infirmieres', 'Alabre@yahoo.com', '+5092333-3344', 'kiki', '+509 2222-2222', 'Matin', 'Options-9593', '2022/05/03', '2022', 1, 'src//resources//ImgEtud-10661.jpeg'),
('Etud-10696', 'Belonne', 'My Love', 'Feminin', '2000/12/31', '222-222-8728', 'Imti', 'Moi@gmail.com', '+5092828-2828', 'Kelly', '+509 2222-2222', 'Matin', 'Options-9828', '2022/04/28', '2022', 1, 'src//resources//ImgEtud-10696.jpg'),
('Etud-1085', 'Bonhomme', 'Fellanda', 'Feminin', '2000/12/31', '222-222-2222', 'Imti', 'Moi@gmail.com', '+5092828-2828', 'Kelly', '+509 2222-2222', 'Matin', 'Options-9828', '2022/04/28', '2022', 1, 'src//resources//ImgEtud-1085.jpg'),
('Etud-10861', 'Uzumaki', 'Tengen', 'Masculin', '2000/12/31', '393-939-3939', 'Demon Slayer', 'ten@gmail.com', '+5097383-8838', 'Mayori', '+509 8383-8383', 'Matin', 'Options-1165', '2022/07/21', '2022', 1, 'src//resources//ImgEtud-10861.jpeg'),
('Etud-10949', 'Rock', 'Nadie Glianta', 'Feminin', '2000/12/31', '222-222-1954', 'Imti', 'Moi@gmail.com', '+5092828-2828', 'Judesse', '+509 2222-2222', 'Soir', 'Options-9828', '2022/04/28', '2022', 1, 'src//resources//ImgEtud-10949.jpg'),
('Etud-1095', 'Akimichi', 'Choji', 'Masculin', '2000/12/31', '883-399-3939', 'Konoha', 'choji@gmail.com', '+5093333-3333', 'Choza', '+509 9939-3939', 'Matin', 'Options-1165', '2022/06/29', '2022', 1, 'src//resources//ImgEtud-1095.jpeg'),
('Etud-1156', 'Bijoux', 'Darren', 'Feminin', '2000/12/31', '222-222-7881', 'Imti', 'Moi@gmail.com', '+5092828-2828', 'Judesse', '+509 2222-2222', 'Matin', 'Options-9828', '2022/04/28', '2022', 1, 'src//resources//ImgEtud-1156.jpg'),
('Etud-1195', 'Gilot', 'Natalie', 'Feminin', '2000/12/31', '222-222-3971', 'Imti', 'Moi@gmail.com', '+5092828-2828', 'Judesse', '+509 2222-2222', 'Soir', 'Options-9828', '2022/04/28', '2022', 1, 'src//resources//ImgEtud-1195.jpg'),
('Etud-1286', 'Bella', 'Monica', 'Feminin', '1990/02/06', '888-229-2929', 'jdjdjd', 'Mina@gmai', '+5092622-7256', 'Mina', '+509 3535-5353', 'Matin', 'Options-1165', '2022/06/10', '2023', 1, 'src//resources//ImgEtud-1286.jpg'),
('Etud-1378', 'Jean', 'Kenley', 'Masculin', '2000/08/24', '878-882-8882', 'kafou', 'Kensley@jjj.com', '+5099999-2929', 'Bily', '+509 7677-1771', 'Matin', 'Options-6610', '2022/05/16', '2022', 1, 'src//resources//ImgEtud-1378.jpeg'),
('Etud-2071', 'Geneus', 'Emmanuel', 'Masculin', '2000/12/31', '222-222-8888', 'Imti', 'Moi@gmail.com', '+5092828-2828', 'Judesse', '+509 2222-2222', 'Soir', 'Options-9828', '2022/04/28', '2022', 1, NULL),
('Etud-2168', 'Nicolas', 'Cathy', 'Feminin', '2000/12/31', '222-222-2828', 'Imti', 'Moi@gmail.com', '+5092828-2828', 'Kelly', '+509 2222-2222', 'Matin', 'Options-9828', '2022/04/28', '2022', 1, 'src//resources//ImgEtud-2168.jpg'),
('Etud-2252', 'Nazaire', 'Peterson', 'Masculin', '2000/12/31', '111-111-1111', 'Imti', 'Moi@gmail.com', '+5092828-2828', 'Kelly', '+509 2222-2222', 'Matin', 'Options-9828', '2022/04/28', '2022', 2, NULL),
('Etud-229', 'Hypolite', 'Milouise', 'Feminin', '2000/12/31', '555-555-1234', 'imti', 'imti@gmail.com', '+5095555-5555', 'imti', '+509 4444-4444', 'Week-End', 'Options-9828', '2022/04/28', '2022', 1, 'src//resources//ImgEtud-229.jpeg'),
('Etud-2380', 'Gejeana', 'omelusa', 'Feminin', '2000/12/31', '333-333-3333', 'delmas 83', 'gege@yahoo.fr', '+5093333-3333', 'kiki', '+509 2222-2222', 'Matin', 'Options-9828', '2022/06/01', '2022', 1, 'src//resources//ImgEtud-2380.jpeg'),
('Etud-2481', 'Uzumaki', 'Naruto', 'Masculin', '2000/12/31', '858-595-9599', 'Village de Konoha', 'Uzumaki@gmail.com', '+5095959-9595', 'Jiraiya', '+509 0505-0505', 'Matin', 'Options-1165', '2022/06/25', '2022', 1, NULL),
('Etud-2583', 'Joseph', 'Stravinshi', 'Masculin', '1994/12/20', '123-456-7345', 'Paco', 'vin@gmail.com', '+5091234-5667', 'sdfghj', '+509 3232-6485', 'Matin', 'Options-4078', '2022/07/28', '2022', 1, 'src//resources//ImgEtud-2583.jpg'),
('Etud-3334', 'Dona', 'Marco', 'Masculin', '1994/08/16', '727-882-8282', 'Kafou 55', 'Dona@yahoo.fr', '+5093999-3939', 'Mama', '+509 2882-2992', 'Matin', 'Options-6610', '2022/05/16', '2022', 1, NULL),
('Etud-3700', 'Joseph', 'Snaïder', 'Masculin', '2000/12/31', '222-222-2627', 'Imti', 'Moi@gmail.com', '+5092828-2828', 'Kelly', '+509 2222-2222', 'Matin', 'Options-9828', '2022/04/28', '2022', 1, NULL),
('Etud-4022', 'Regis', 'Lovely', 'Feminin', '2000/12/31', '555-555-5432', 'imti', 'imti@gmail.com', '+5095555-5555', 'imti', '+509 4444-4444', 'Week-End', 'Options-9828', '2022/04/28', '2022', 1, 'src//resources//ImgEtud-4022.jpeg'),
('Etud-449', 'Omachu', 'picollo', 'Feminin', '2000/12/11', '773-838-3838', 'delmas 83', 'kiki@gmail.com', '+5099999-0000', 'liloi', '+509 8889-9999', 'Matin', 'Options-4078', '2022/07/27', '2022', 1, 'src//resources//ImgEtud-449.jpeg'),
('Etud-4640', 'Berline', 'Micanor', 'Feminin', '2000/01/01', '489-393-020-2', 'fffcxfdgdxsfdvx', 'Be@gmail.com', '+5093833-3838', 'Lalouche', '+509 3475-7884', 'Matin', 'Options-1165', '2022/06/12', '2022', 1, 'src//resources//ImgEtud-4640.jpeg'),
('Etud-4664', 'amour', 'Vania', 'Feminin', '2000/12/31', '222-222-9292', 'delmas 83', '98dupuysteph@gmail.com', '+5099000-2002', 'jp', '+509 7738-3393', 'Median', 'Options-9828', '2022/04/16', '2022', 1, 'src//resources//ImgEtud-4664.jpeg'),
('Etud-4795', 'Casimir', 'Jean Verdy', 'Masculin', '2000/12/31', '222-222-2278', 'Imti', 'Moi@gmail.com', '+5092828-2828', 'Kelly', '+509 2222-2222', 'Matin', 'Options-9828', '2022/04/28', '2022', 1, NULL),
('Etud-5154', 'Louis', 'Marie - Ange', 'Feminin', '2000/12/31', '222-222-6166', 'Imti', 'Moi@gmail.com', '+5092828-2828', 'Judesse', '+509 2222-2222', 'Matin', 'Options-9828', '2022/04/28', '2022', 1, 'src//resources//ImgEtud-5154.jpeg'),
('Etud-5509', 'Pierre', 'Louis Joas Mona', 'Masculin', '2000/12/31', '838-333-9939', 'bele 35', 'Joas@yahoo.com', '+5099399-9999', 'Laguerre', '+509 3737-3373', 'Matin', 'Options-1165', '2022/05/16', '2022', 1, NULL),
('Etud-5638', 'Francois', 'J\'fen Christian', 'Masculin', '2000/12/31', '222-222-2929', 'Imti', 'Moi@gmail.com', '+5092828-2828', 'Judesse', '+509 2222-2222', 'Soir', 'Options-9828', '2022/04/28', '2022', 1, NULL),
('Etud-5720', 'dave', 'charles', 'Masculin', '2000/12/31', '324-444-5555', 'tabarre', 'dave@gmail.com', '+5094444-4444', 'kelly', '+509 6666-6666', 'Median', 'Options-2144', '2022/07/27', '2022', 1, 'null'),
('Etud-5732', 'Pierre-Jean', 'Marcadieu', 'Masculin', '1995/12/06', '999-393-9933', 'delmas91', 'marcadieu14@gmail.co', '+5095252-5252', 'Pierre Jean', '+509 3726-8190', 'Matin', 'Options-1165', '2022/07/29', '2022', 1, 'src//resources//ImgEtud-5732.jpg'),
('Etud-6181', 'Toussaint', 'Marie Deulimène', 'Feminin', '2000/12/31', '222-222-2224', 'Imti', 'Moi@gmail.com', '+5092828-2828', 'Kelly', '+509 2222-2222', 'Matin', 'Options-9828', '2022/04/28', '2022', 1, 'src//resources//ImgEtud-6181.jpeg'),
('Etud-6264', 'Uzumaki', 'Mito', 'Feminin', '2000/12/31', '393-973-7373', 'Konoah', 'mito@gmail.com', '+5097383-8838', 'Hashirama', '+509 8383-8383', 'Median', 'Options-5245', '2022/07/21', '2022', 1, 'src//resources//ImgEtud-6264.jpeg'),
('Etud-6418', 'Telisma', 'Dina', 'Feminin', '2000/12/31', '222-222-2882', 'Imti', 'Moi@gmail.com', '+5092828-2828', 'Kelly', '+509 2222-2222', 'Matin', 'Options-9828', '2022/04/28', '2022', 1, 'src//resources//ImgEtud-6418.jpeg'),
('Etud-6839', 'Délicieux', 'Milca', 'Feminin', '2000/12/31', '222-222-2788', 'Imti', 'Moi@gmail.com', '+5092828-2828', 'Kelly', '+509 2222-2222', 'Matin', 'Options-9828', '2022/04/28', '2022', 1, 'src//resources//ImgEtud-6839.jpeg'),
('Etud-6872', 'Pierre Charles', 'Michelson John Kelly', 'Masculin', '2000/12/31', '555-555-5321', 'imti', 'imti@gmail.com', '+5095555-5555', 'imti', '+509 4444-4444', 'Week-End', 'Options-9828', '2022/04/28', '2022', 1, NULL),
('Etud-7231', 'Fortune', 'Lordly', 'Feminin', '2000/12/31', '222-222-2233', 'Imti', 'Moi@gmail.com', '+5092828-2828', 'Kelly', '+509 2222-2222', 'Matin', 'Options-9828', '2022/04/28', '2022', 1, 'src//resources//ImgEtud-7231.jpeg'),
('Etud-8327', 'Narcisse', 'Velandina', 'Feminin', '2000/12/31', '555-555-6124', 'imti', 'imti@gmail.com', '+5095555-5555', 'imti', '+509 4444-4444', 'Week-End', 'Options-9828', '2022/04/28', '2022', 1, 'src//resources//ImgEtud-8327.jpeg'),
('Etud-834', 'Pierre', 'Darline', 'Feminin', '2000/12/31', '272-727-2772', 'delmas', 'Dada@hotmail.com', '+5098288-2828', 'Dada', '+509 6466-6464', 'Soir', 'Options-9593', '2022/07/21', '2022', 1, 'src//resources//ImgEtud-834.jpeg'),
('Etud-8778', 'Borge', 'Rubens', 'Masculin', '2000/12/31', '555-555-8222', 'imti', 'imti@gmail.com', '+5095555-5555', 'imti', '+509 4444-4444', 'Week-End', 'Options-9828', '2022/04/28', '2022', 1, NULL),
('Etud-9972', 'Laguerre', 'tania', 'Feminin', '2000/12/31', '177-727-2727', 'Delmas 66 rue pelerin', 'tata@gmail.com', '+5092727-2727', 'melanie', '+509 2272-7277', 'Median', 'Options-9828', '2022/04/26', '2022', 1, 'src//resources//ImgEtud-9972.jpeg');

-- --------------------------------------------------------

--
-- Structure de la table `evaluationsnormal`
--

CREATE TABLE `evaluationsnormal` (
  `codeEvaluationsNormal` varchar(30) NOT NULL,
  `Codepalmares` varchar(30) DEFAULT NULL,
  `TypesNormal` varchar(10) DEFAULT NULL,
  `DescriptionsNormal` varchar(60) DEFAULT NULL,
  `CoeficientNormal` int(11) DEFAULT NULL,
  `DateEvaluationsNormal` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `evaluationsnormal`
--

INSERT INTO `evaluationsnormal` (`codeEvaluationsNormal`, `Codepalmares`, `TypesNormal`, `DescriptionsNormal`, `CoeficientNormal`, `DateEvaluationsNormal`) VALUES
('EvNor-1014539', 'Palm-5733', 'Final', 'Examen', 100, '2022/06/24'),
('EvNor-1053290', 'Palm-120280', 'Final', 'Examen', 100, '2022/06/22'),
('EvNor-1095612', 'Palm-757827', 'Final', 'Examen', 100, '2022/06/24'),
('EvNor-156606', 'Palm-161216', 'Final', 'Examen', 100, '2022/06/24'),
('EvNor-185646', 'Palm-138562', 'Final', 'Examen', 100, '2022/06/24'),
('EvNor-255391', 'Palm-52680', 'Final', 'Examen', 100, '2022/06/24'),
('EvNor-28511', 'Palm-463036', 'Final', 'Examen', 100, '2022/06/22'),
('EvNor-310298', 'Palm-1014289', 'Final', 'Examen', 100, '2022/06/24'),
('EvNor-354714', 'Palm-478887', 'Final', 'Examen', 100, '2022/06/24'),
('EvNor-357756', 'Palm-141397', 'Final', 'Examen', 100, '2022/06/24'),
('EvNor-381167', 'Palm-677683', 'Final', 'Examen', 100, '2022/06/24'),
('EvNor-385919', 'Palm-644149', 'Final', 'Examen', 100, '2022/06/24'),
('EvNor-412792', 'Palm-717511', 'Final', 'Examen', 100, '2022/06/24'),
('EvNor-490209', 'Palm-264118', 'Final', 'Examen', 100, '2022/06/24'),
('EvNor-551447', 'Palm-827464', 'Final', 'Examen', 100, '2022/06/22'),
('EvNor-564801', 'Palm-401856', 'Final', 'Examen', 100, '2022/06/24'),
('EvNor-653834', 'Palm-18781', 'Final', 'Examen', 100, '2022/06/24'),
('EvNor-686597', 'Palm-96152', 'Intra', 'Examen', 40, '2022/06/20'),
('EvNor-69069', 'Palm-8576', 'Final', 'Examen', 100, '2022/06/24'),
('EvNor-691869', 'Palm-1031399', 'Final', 'Examen', 100, '2022/06/24'),
('EvNor-695193', 'Palm-48945', 'Final', 'Examen', 100, '2022/06/22'),
('EvNor-731662', 'Palm-311073', 'Final', 'Examen', 100, '2022/06/22'),
('EvNor-771753', 'Palm-735739', 'Final', 'Examen', 100, '2022/06/22'),
('EvNor-889525', 'Palm-96152', 'Final', 'Examen', 60, '2022/06/20'),
('EvNor-93780', 'Palm-341364', 'Final', 'Examen', 100, '2022/06/24'),
('EvNor-974798', 'Palm-800431', 'Final', 'Examen', 100, '2022/06/24'),
('EvNor-984250', 'Palm-330253', 'Final', 'Examen', 100, '2022/06/22');

-- --------------------------------------------------------

--
-- Structure de la table `evaluationsreprise`
--

CREATE TABLE `evaluationsreprise` (
  `codeEvaluationsReprise` varchar(30) NOT NULL,
  `Codepalmares` varchar(30) DEFAULT NULL,
  `SerieRepises` varchar(10) DEFAULT NULL,
  `TypeReprise` varchar(60) DEFAULT NULL,
  `CoeficientEvaluationsReprise` int(11) DEFAULT NULL,
  `DateEvaluationsReprise` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `fonction`
--

CREATE TABLE `fonction` (
  `idfonction` int(11) NOT NULL,
  `nomfonction` varchar(50) DEFAULT NULL,
  `salaire_minimum` int(11) DEFAULT NULL,
  `salaire_maximum` int(11) DEFAULT NULL,
  `dateajout` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `fonction`
--

INSERT INTO `fonction` (`idfonction`, `nomfonction`, `salaire_minimum`, `salaire_maximum`, `dateajout`) VALUES
(1, 'Administrateur', 4500, 7000, '2022-06-12'),
(2, 'Coordonnateur', 5000, 8000, '2022-06-12'),
(3, 'Comptable', 4500, 6500, '2022-06-12'),
(4, 'Secretaire', 3000, 5000, '2022-06-12'),
(5, 'Gestionnaire RH', 3050, 6000, '2022-06-12'),
(6, 'Menagere', 1500, 2500, '2022-06-12'),
(7, 'Agent de securite', 2000, 3000, '2022-06-12');

-- --------------------------------------------------------

--
-- Structure de la table `niveaux`
--

CREATE TABLE `niveaux` (
  `codeniv` int(11) NOT NULL,
  `Niveau` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `niveaux`
--

INSERT INTO `niveaux` (`codeniv`, `Niveau`) VALUES
(1, 'Niveau 1'),
(2, 'Niveau 2'),
(3, 'Niveau 3'),
(4, 'Niveau 4'),
(5, 'Niveau 5');

-- --------------------------------------------------------

--
-- Structure de la table `nivoetudiants`
--

CREATE TABLE `nivoetudiants` (
  `codenietud` varchar(10) NOT NULL,
  `Id_Etud` varchar(10) DEFAULT NULL,
  `codeniv` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `nivoetudiants`
--

INSERT INTO `nivoetudiants` (`codenietud`, `Id_Etud`, `codeniv`) VALUES
('Niv-1138', 'Etud-10696', 1),
('Niv-1699', 'Etud-1286', 1),
('Niv-1742', 'Etud-1085', 1),
('Niv-206', 'Etud-5720', 1),
('Niv-2215', 'Etud-4640', 1),
('Niv-2267', 'Etud-8327', 1),
('Niv-2765', 'Etud-449', 1),
('Niv-2924', 'Etud-9972', 1),
('Niv-3290', 'Etud-6181', 1),
('Niv-3429', 'Etud-3700', 1),
('Niv-3434', 'Etud-4664', 1),
('Niv-3603', 'Etud-6418', 1),
('Niv-3674', 'Etud-1378', 1),
('Niv-3790', 'Etud-5154', 1),
('Niv-413', 'Etud-3334', 1),
('Niv-4141', 'Etud-7231', 1),
('Niv-4191', 'Etud-5732', 1),
('Niv-4355', 'Etud-6264', 1),
('Niv-4571', 'Etud-10112', 1),
('Niv-4718', 'Etud-2252', 2),
('Niv-4825', 'Etud-229', 1),
('Niv-5129', 'Etud-1195', 1),
('Niv-5290', 'Etud-6839', 1),
('Niv-5683', 'Etud-10265', 1),
('Niv-5816', 'Etud-1156', 1),
('Niv-5880', 'Etud-5638', 1),
('Niv-5889', 'Etud-2168', 1),
('Niv-5988', 'Etud-10521', 1),
('Niv-6085', 'Etud-10861', 1),
('Niv-6206', 'Etud-2481', 1),
('Niv-6313', 'Etud-1095', 1),
('Niv-6378', 'Etud-1024', 1),
('Niv-6890', 'Etud-2583', 1),
('Niv-7111', 'Etud-834', 1),
('Niv-7629', 'Etud-10215', 1),
('Niv-7744', 'Etud-2252', 1),
('Niv-7905', 'Etud-6872', 1),
('Niv-8170', 'Etud-5509', 1),
('Niv-8268', 'Etud-10661', 1),
('Niv-845', 'Etud-4022', 1),
('Niv-8636', 'Etud-8778', 1),
('Niv-8939', 'Etud-10949', 1),
('Niv-9021', 'Etud-4795', 1),
('Niv-9244', 'Etud-2071', 1),
('Niv-966', 'Etud-2380', 1);

-- --------------------------------------------------------

--
-- Structure de la table `notesnormal`
--

CREATE TABLE `notesnormal` (
  `codenotnormal` varchar(30) NOT NULL,
  `codeEvaluationsNormal` varchar(30) DEFAULT NULL,
  `Id_Etud` varchar(20) DEFAULT NULL,
  `notenormal` double DEFAULT NULL,
  `Dateenregnormal` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `notesnormal`
--

INSERT INTO `notesnormal` (`codenotnormal`, `codeEvaluationsNormal`, `Id_Etud`, `notenormal`, `Dateenregnormal`) VALUES
('Notes-1018265', 'EvNor-889525', 'Etud-6181', 59, '2022/06/20'),
('Notes-1033861', 'EvNor-889525', 'Etud-1085', 45, '2022/06/20'),
('Notes-1039779', 'EvNor-28511', 'Etud-2252', 55, '2022/06/22'),
('Notes-110766', 'EvNor-1053290', 'Etud-1156', 34, '2022/07/28'),
('Notes-118527', 'EvNor-974798', 'Etud-2252', 85, '2022/06/24'),
('Notes-170416', 'EvNor-1053290', 'Etud-4795', 78, '2022/07/28'),
('Notes-196935', 'EvNor-1053290', 'Etud-1085', 34, '2022/07/28'),
('Notes-233982', 'EvNor-1053290', 'Etud-10696', 21, '2022/07/28'),
('Notes-339171', 'EvNor-686597', 'Etud-10696', 34, '2022/06/20'),
('Notes-348340', 'EvNor-255391', 'Etud-2252', 78, '2022/06/24'),
('Notes-350482', 'EvNor-691869', 'Etud-2252', 90, '2022/06/24'),
('Notes-356260', 'EvNor-889525', 'Etud-10696', 55, '2022/06/20'),
('Notes-384618', 'EvNor-1014539', 'Etud-2252', 100, '2022/06/24'),
('Notes-397023', 'EvNor-686597', 'Etud-3700', 26, '2022/06/20'),
('Notes-430404', 'EvNor-1053290', 'Etud-2252', 88, '2022/06/22'),
('Notes-464820', 'EvNor-1095612', 'Etud-2252', 79, '2022/06/24'),
('Notes-465420', 'EvNor-686597', 'Etud-2252', 30, '2022/06/22'),
('Notes-520853', 'EvNor-695193', 'Etud-2252', 65, '2022/06/22'),
('Notes-552918', 'EvNor-1053290', 'Etud-2380', 34, '2022/07/28'),
('Notes-570577', 'EvNor-1053290', 'Etud-6181', 65, '2022/07/28'),
('Notes-579158', 'EvNor-551447', 'Etud-2252', 75, '2022/06/22'),
('Notes-59910', 'EvNor-731662', 'Etud-2252', 93, '2022/06/22'),
('Notes-641065', 'EvNor-771753', 'Etud-2252', 75, '2022/06/22'),
('Notes-643906', 'EvNor-686597', 'Etud-6181', 33, '2022/06/20'),
('Notes-651848', 'EvNor-185646', 'Etud-2252', 99, '2022/06/24'),
('Notes-67957', 'EvNor-357756', 'Etud-2252', 67, '2022/06/24'),
('Notes-69666', 'EvNor-984250', 'Etud-2252', 55, '2022/06/22'),
('Notes-769803', 'EvNor-686597', 'Etud-1085', 24, '2022/06/20'),
('Notes-869567', 'EvNor-889525', 'Etud-2252', 55, '2022/06/22'),
('Notes-898717', 'EvNor-1053290', 'Etud-2168', 40, '2022/07/28'),
('Notes-994865', 'EvNor-69069', 'Etud-2252', 75, '2022/06/24');

-- --------------------------------------------------------

--
-- Structure de la table `notesreprises`
--

CREATE TABLE `notesreprises` (
  `codenotreprise` varchar(30) NOT NULL,
  `codeEvaluationsReprise` varchar(30) DEFAULT NULL,
  `Id_Etud` varchar(20) DEFAULT NULL,
  `notereprise` float DEFAULT NULL,
  `Dateenregreprise` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `options`
--

CREATE TABLE `options` (
  `Id_Opt` varchar(20) NOT NULL,
  `Nom_Opt` varchar(30) DEFAULT NULL,
  `Dateenreg` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `options`
--

INSERT INTO `options` (`Id_Opt`, `Nom_Opt`, `Dateenreg`) VALUES
('Options-1165', 'Genie Mecanique', '2022/04/18'),
('Options-1841', 'Laboratoire Medicale', '2022/07/28'),
('Options-2144', 'Chimie Medecine', '2022/06/04'),
('Options-233', 'Genie Industrielle', '2022/04/18'),
('Options-4078', 'Sciences Comptables', '2022/04/17'),
('Options-4227', 'Sciences Economie', '2022/04/18'),
('Options-5009', 'Genie Civil', '2022/04/26'),
('Options-5245', 'Genie Electronique', '2022/06/10'),
('Options-6610', 'Sciences Judiriques', '2022/04/18'),
('Options-7680', 'Inteligence Artificielle', '2022/05/25'),
('Options-812', 'Chimie Industrielle', '2022/06/04'),
('Options-9593', 'Sciences Infirmieres', '2022/04/18'),
('Options-9828', 'Sciences Informatiques', '2022/04/14');

-- --------------------------------------------------------

--
-- Structure de la table `paiment`
--

CREATE TABLE `paiment` (
  `codepc` varchar(20) NOT NULL,
  `Id_Opt` varchar(20) DEFAULT NULL,
  `fraisInscription` int(11) DEFAULT NULL,
  `fraisDentres` int(11) DEFAULT NULL,
  `fraisSession` int(11) DEFAULT NULL,
  `Dateenreg` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `paiment`
--

INSERT INTO `paiment` (`codepc`, `Id_Opt`, `fraisInscription`, `fraisDentres`, `fraisSession`, `Dateenreg`) VALUES
('Paie-Options-1165', 'Options-1165', 300, 1000, 2000, '2022/04/18'),
('Paie-Options-1841', 'Options-1841', 200, 3000, 1500, '2022/07/28'),
('Paie-Options-2144', 'Options-2144', 700, 2000, 3000, '2022/06/05'),
('Paie-Options-233', 'Options-233', 200, 300, 4500, '2022/04/18'),
('Paie-Options-4078', 'Options-4078', 500, 3000, 2000, '2022/04/19'),
('Paie-Options-4227', 'Options-4227', 250, 2500, 4500, '2022/04/19'),
('Paie-Options-5009', 'Options-5009', 1500, 2000, 300, '2022/06/06'),
('Paie-Options-5245', 'Options-5245', 850, 2000, 2500, '2022/06/10'),
('Paie-Options-6610', 'Options-6610', 250, 2500, 4500, '2022/04/19'),
('Paie-Options-7680', 'Options-7680', 505, 3000, 2050, '2022/05/26'),
('Paie-Options-812', 'Options-812', 500, 2500, 4500, '2022/06/05'),
('Paie-Options-9593', 'Options-9593', 250, 2500, 4500, '2022/04/19'),
('Paie-Options-9828', 'Options-9828', 350, 2500, 1500, '2022/04/15');

-- --------------------------------------------------------

--
-- Structure de la table `palmares`
--

CREATE TABLE `palmares` (
  `Codepalmares` varchar(30) NOT NULL,
  `Id_Opt` varchar(20) DEFAULT NULL,
  `Id_Cours` varchar(20) DEFAULT NULL,
  `NomVacation` varchar(30) DEFAULT NULL,
  `Coeficienttotal` int(11) DEFAULT NULL,
  `Promotion` varchar(50) DEFAULT NULL,
  `Datepalmares` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `palmares`
--

INSERT INTO `palmares` (`Codepalmares`, `Id_Opt`, `Id_Cours`, `NomVacation`, `Coeficienttotal`, `Promotion`, `Datepalmares`) VALUES
('Palm-1014289', 'Options-9828', 'Cours-8067', 'Matin', 100, '2022', '2022/06/24'),
('Palm-1031399', 'Options-9828', 'Cours-18', 'Matin', 100, '2022', '2022/06/24'),
('Palm-120280', 'Options-9828', 'Cours-41', 'Matin', 100, '2022', '2022/06/22'),
('Palm-138562', 'Options-9828', 'Cours-74', 'Matin', 100, '2022', '2022/06/24'),
('Palm-141397', 'Options-9828', 'Cours-80', 'Matin', 100, '2022', '2022/06/24'),
('Palm-161216', 'Options-9828', 'Cours-6073', 'Matin', 100, '2022', '2022/06/24'),
('Palm-18781', 'Options-9828', 'Cours-2679', 'Matin', 100, '2022', '2022/06/24'),
('Palm-21953', 'Options-1165', 'Cours-4980', 'Median', 100, '2022', '2022/07/14'),
('Palm-264118', 'Options-9828', 'Cours-5349', 'Matin', 100, '2022', '2022/06/24'),
('Palm-268484', 'Options-5009', 'Cours-3167', 'Matin', 100, '2022', '2022/07/28'),
('Palm-311073', 'Options-9828', 'Cours-72', 'Matin', 100, '2022', '2022/06/22'),
('Palm-330253', 'Options-9828', 'Cours-91', 'Matin', 100, '2022', '2022/06/22'),
('Palm-341364', 'Options-9828', 'Cours-3739', 'Matin', 100, '2022', '2022/06/24'),
('Palm-401856', 'Options-9828', 'Cours-3260', 'Matin', 100, '2022', '2022/06/24'),
('Palm-463036', 'Options-9828', 'Cours-51', 'Matin', 100, '2022', '2022/06/22'),
('Palm-478887', 'Options-9828', 'Cours-9864', 'Matin', 100, '2022', '2022/06/24'),
('Palm-48945', 'Options-9828', 'Cours-50', 'Matin', 100, '2022', '2022/06/22'),
('Palm-52680', 'Options-9828', 'Cours-69', 'Matin', 100, '2022', '2022/06/24'),
('Palm-5733', 'Options-9828', 'Cours-0', 'Matin', 100, '2022', '2022/06/24'),
('Palm-644149', 'Options-9828', 'Cours-2730', 'Matin', 100, '2022', '2022/06/24'),
('Palm-661460', 'Options-9828', 'Cours-472', 'Matin', 100, '2022', '2022/06/24'),
('Palm-677683', 'Options-9828', 'Cours-201', 'Matin', 100, '2022', '2022/06/24'),
('Palm-717511', 'Options-9828', 'Cours-8629', 'Matin', 100, '2022', '2022/06/24'),
('Palm-735739', 'Options-9828', 'Cours-16', 'Matin', 100, '2022', '2022/06/22'),
('Palm-757827', 'Options-9828', 'Cours-14', 'Matin', 100, '2022', '2022/06/24'),
('Palm-800431', 'Options-9828', 'Cours-23', 'Matin', 100, '2022', '2022/06/24'),
('Palm-827464', 'Options-9828', 'Cours-37', 'Matin', 100, '2022', '2022/06/22'),
('Palm-8576', 'Options-9828', 'Cours-66', 'Matin', 100, '2022', '2022/06/24'),
('Palm-96152', 'Options-9828', 'Cours-109', 'Matin', 100, '2022', '2022/06/20');

-- --------------------------------------------------------

--
-- Structure de la table `personne`
--

CREATE TABLE `personne` (
  `code` varchar(15) NOT NULL,
  `nom` varchar(30) NOT NULL,
  `prenom` varchar(40) NOT NULL,
  `sexe` varchar(10) DEFAULT NULL,
  `nif` varchar(15) DEFAULT NULL,
  `adresse` varchar(100) DEFAULT NULL,
  `telephone` varchar(15) DEFAULT NULL,
  `email` varchar(25) DEFAULT NULL,
  `dateNaissance` varchar(50) DEFAULT NULL,
  `Statut` varchar(20) DEFAULT NULL,
  `urlphoto` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `personne`
--

INSERT INTO `personne` (`code`, `nom`, `prenom`, `sexe`, `nif`, `adresse`, `telephone`, `email`, `dateNaissance`, `Statut`, `urlphoto`) VALUES
('12cv-72595', '12345eeeee', 'cv666', 'Masculin', '123-456-7845', 'Thomassin', '(+509)3456-7856', 'tikababy@gmail.com', '2000/12/31', 'Celibataire ', 'src//resources//Img12cv-72595.jpg'),
('AlSt-55057', 'Alabre', 'Steven', 'Masculin', '199-348-3280', 'Sarthe', '(+509)3628-0179', 'alabresteven@gmail.com', '2000/12/15', 'Celibataire ', 'src//resources//ImgAlSt-55057.jpg'),
('DoJh-5919', 'Dorlus', 'Jhon Peter', 'Masculin', '929-292-2929', 'carrefour peyan 33', '(+509)2772-7272', 'Jp@yahoo.fr', '1989/12/13', 'Celibataire ', 'src//resources//ImgDoJh-5919.jpg'),
('Dues-81526', 'Dupuy', 'estephane', 'Masculin', '208-188-9880', 'nbjjhjhkl', '(+509)8770-9808', '9iknhjlknjk@gmail.com', '2000/12/31', 'Celibataire ', 'src//resources//ImgDues-81526.jpg'),
('DuSt-39221', 'Dupuy', 'Stefane', 'Masculin', '708-089-0809', 'hhhkl;lklkkl', '(+509)7870-9797', 'hjjakljs@gmail.com', '2000/12/31', 'Celibataire ', 'src//resources//ImgDuSt-39221.jpeg'),
('DuSt-81308', 'Dupuy', 'Stephane', 'Masculin', '112-333-4455', 'canape-vert', '(+509)9462-6937', 'steph@gmail.com', '2000/12/31', 'Celibataire ', 'src//resources//ImgDuSt-81308.jpg'),
('jiij-45406', 'jid', 'ijoiodxa', 'Masculin', '485-729-0809', 'jnhnvcjsndz', '(+509)7831-7472', 'njmj@gmail.com', '2000/12/31', 'Celibataire ', 'src//resources//Imgjiij-45406.jpg'),
('JoSy-49755', 'Joseph', 'Sytravinshi', 'Masculin', '123-456-5678', '1,rue jacques 1er,Delmas 31', '(+509)3746-2157', 'vinshijoseph@gmail.com', '1994/10/20', 'Celibataire ', 'src//resources//ImgJoSy-49755.jpeg'),
('LaKe-79109', 'Laguerre', 'Kellyda', 'Masculin', '282-828-8288', 'Delmas 33 rue nabussan', '(+509)3477-8889', 'lala@yahoo.fr', '1988/04/14', 'Celibataire ', 'src//resources//ImgLaKe-79109.jpeg'),
('PiMa-12864', 'Pierre-Jean', 'Marcadieu', 'Masculin', '272-727-7727', 'delmas 33', '(+509)7383-8383', 'marca@gmail.com', '2000/12/31', 'Celibataire ', 'src//resources//ImgPiMa-12864.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `professeur`
--

CREATE TABLE `professeur` (
  `Id_prof` varchar(60) NOT NULL,
  `Matricule_prof` varchar(60) DEFAULT NULL,
  `Nom_prof` varchar(40) DEFAULT NULL,
  `Prenom_prof` varchar(40) DEFAULT NULL,
  `Sexe_prof` varchar(59) DEFAULT NULL,
  `Tel_prof` varchar(40) DEFAULT NULL,
  `Email_prof` varchar(80) DEFAULT NULL,
  `Adresse_prof` varchar(120) DEFAULT NULL,
  `NumrefProf` varchar(120) DEFAULT NULL,
  `DateNaissance_prof` varchar(120) DEFAULT NULL,
  `professionprof` varchar(120) DEFAULT NULL,
  `Etat_prof` varchar(120) DEFAULT NULL,
  `DateInscription_prof` varchar(70) DEFAULT NULL,
  `urlphoto` varchar(300) DEFAULT NULL,
  `urldoc` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `professeur`
--

INSERT INTO `professeur` (`Id_prof`, `Matricule_prof`, `Nom_prof`, `Prenom_prof`, `Sexe_prof`, `Tel_prof`, `Email_prof`, `Adresse_prof`, `NumrefProf`, `DateNaissance_prof`, `professionprof`, `Etat_prof`, `DateInscription_prof`, `urlphoto`, `urldoc`) VALUES
('Prof-165406', '123-456-7456', 'Joseph', 'Stravinshi', 'Masculin', '(+509)3746-2157', 'vinshijoseph09@gmail.com', '1,rue Jacques 1er,Delmas 31', '(+509)3232-6485', '1994/12/20', 'Informaticien', 'Actif', '2022/07/28', 'src//resources//ImgProf-165406.jpg', 'src//resources//CVProf-165406.pdf'),
('Prof-663332', '666-677-8888', 'JEAN-PIERRE', 'MARCADIEU', 'Masculin', '(+509)4118-8197', 'marcadieu14@gmail.com', 'Delmas 91', '(+509)2726-8197', '1990/06/23', 'Informaticien', 'Actif', '2022/07/29', 'src//resources//ImgProf-663332.png', 'src//resources//CVProf-663332.pdf');

-- --------------------------------------------------------

--
-- Structure de la table `sessionx`
--

CREATE TABLE `sessionx` (
  `codesession` int(11) NOT NULL,
  `NomSession` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `sessionx`
--

INSERT INTO `sessionx` (`codesession`, `NomSession`) VALUES
(1, 'Session 1'),
(2, 'Session 2');

-- --------------------------------------------------------

--
-- Structure de la table `tantative`
--

CREATE TABLE `tantative` (
  `ID` int(10) NOT NULL,
  `NomUser` varchar(20) NOT NULL,
  `DatEnregistr` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `tantative`
--

INSERT INTO `tantative` (`ID`, `NomUser`, `DatEnregistr`) VALUES
(1, 'vinshi', '2022-07-29 03:15:17'),
(2, 'jp', '2022-07-29 13:29:10'),
(3, 'Steph', '2022-07-29 13:48:36'),
(10, 'kiki', '2022-07-29 14:40:06'),
(11, 'kiki', '2022-07-29 14:40:22'),
(12, 'kiki', '2022-12-30 00:40:18');

-- --------------------------------------------------------

--
-- Structure de la table `transacrionsetudiants`
--

CREATE TABLE `transacrionsetudiants` (
  `codedepot` varchar(30) NOT NULL,
  `CodeCompte` varchar(30) DEFAULT NULL,
  `montant` double DEFAULT NULL,
  `Dateenreg` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `transacrionsetudiants`
--

INSERT INTO `transacrionsetudiants` (`codedepot`, `CodeCompte`, `montant`, `Dateenreg`) VALUES
('Tr-1373', 'Compte-30273', 5000, '2022/07/29'),
('Tr-2165', 'Compte-76502', 2000, '2022/06/06'),
('Tr-2745', 'Compte-22069', 300, '2022/06/10'),
('Tr-2841', 'Compte-34828', 3000, '2022/07/28'),
('Tr-2918', 'Compte-76502', 1800, '2022/06/06'),
('Tr-3947', 'Compte-20072', 100, '2022/06/22'),
('Tr-487', 'Compte-76502', 7000, '2022/06/13'),
('Tr-4930', 'Compte-60089', 3300, '2022/06/10'),
('Tr-5518', 'Compte-20072', 2000, '2022/06/22'),
('Tr-6281', 'Compte-22069', 3000, '2022/06/10'),
('Tr-6625', 'Compte-20072', 2000, '2022/06/22'),
('Tr-6827', 'Compte-76502', 3800, '2022/06/13'),
('Tr-7413', 'Compte-20072', 700, '2022/06/22'),
('Tr-75', 'Compte-76502', 7000, '2022/06/13'),
('Tr-8345', 'Compte-46456', 3800, '2022/06/07'),
('Tr-8863', 'Compte-34828', 4800, '2022/06/23'),
('Tr-9566', 'Compte-46456', 3800, '2022/06/07'),
('Tr-9769', 'Compte-76502', 7000, '2022/06/13');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `code` varchar(15) NOT NULL,
  `nomUtilisateur` varchar(50) NOT NULL,
  `MotPasse` varchar(20) NOT NULL,
  `etat` smallint(3) NOT NULL,
  `Dateenreg` varchar(65) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`code`, `nomUtilisateur`, `MotPasse`, `etat`, `Dateenreg`) VALUES
('AlSt-55057', 'Alabre10', '12345', 1, '2022/07/29'),
('DoJh-5919', 'Jp', 'Jp1234', 1, '2022/04/28'),
('LaKe-79109', 'kiki', 'kiki40', 1, '2022/04/28'),
('Dues-81526', 'Steph', '12345', 1, '2022/07/29'),
('jiij-45406', 'test', '12345', 0, '2022/07/29'),
('JoSy-49755', 'vinshi', '0000vin', 1, '2022/07/28');

-- --------------------------------------------------------

--
-- Structure de la table `vacations`
--

CREATE TABLE `vacations` (
  `codevacation` int(11) NOT NULL,
  `NomVacation` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `vacations`
--

INSERT INTO `vacations` (`codevacation`, `NomVacation`) VALUES
(1, 'Matin'),
(2, 'Median'),
(3, 'Soir'),
(4, 'Week-End');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `ancienpaiment`
--
ALTER TABLE `ancienpaiment`
  ADD KEY `AncienPaiment` (`codepc`);

--
-- Index pour la table `comptepaiment`
--
ALTER TABLE `comptepaiment`
  ADD PRIMARY KEY (`CodeCompte`),
  ADD KEY `ComptePaiment` (`Id_Opt`),
  ADD KEY `compteetu` (`Id_Etud`);

--
-- Index pour la table `connexion`
--
ALTER TABLE `connexion`
  ADD KEY `FK_cooconex` (`code`);

--
-- Index pour la table `cours`
--
ALTER TABLE `cours`
  ADD PRIMARY KEY (`Id_Cours`),
  ADD KEY `opt_fk_f` (`Id_Opt`),
  ADD KEY `niv_fk_f` (`codeniv`),
  ADD KEY `ses_fk_f` (`codesession`);

--
-- Index pour la table `coursselects`
--
ALTER TABLE `coursselects`
  ADD PRIMARY KEY (`codecs`),
  ADD KEY `courcs_fk_f` (`Id_prof`),
  ADD KEY `courcs_fk_cs` (`Id_Cours`);

--
-- Index pour la table `employe`
--
ALTER TABLE `employe`
  ADD KEY `FK_code` (`code`);

--
-- Index pour la table `etudiant`
--
ALTER TABLE `etudiant`
  ADD PRIMARY KEY (`Id_Etud`),
  ADD KEY `etumopt_fk` (`Id_Opt`),
  ADD KEY `nivetud` (`codeniv`);

--
-- Index pour la table `evaluationsnormal`
--
ALTER TABLE `evaluationsnormal`
  ADD PRIMARY KEY (`codeEvaluationsNormal`),
  ADD KEY `evalpalm_fk` (`Codepalmares`);

--
-- Index pour la table `evaluationsreprise`
--
ALTER TABLE `evaluationsreprise`
  ADD PRIMARY KEY (`codeEvaluationsReprise`),
  ADD KEY `evalrpalm_fk` (`Codepalmares`);

--
-- Index pour la table `fonction`
--
ALTER TABLE `fonction`
  ADD PRIMARY KEY (`idfonction`);

--
-- Index pour la table `niveaux`
--
ALTER TABLE `niveaux`
  ADD PRIMARY KEY (`codeniv`);

--
-- Index pour la table `nivoetudiants`
--
ALTER TABLE `nivoetudiants`
  ADD PRIMARY KEY (`codenietud`),
  ADD KEY `nivcous` (`codeniv`),
  ADD KEY `nivetu` (`Id_Etud`);

--
-- Index pour la table `notesnormal`
--
ALTER TABLE `notesnormal`
  ADD PRIMARY KEY (`codenotnormal`),
  ADD KEY `notesevaln_fk` (`codeEvaluationsNormal`),
  ADD KEY `noteetu_fk` (`Id_Etud`);

--
-- Index pour la table `notesreprises`
--
ALTER TABLE `notesreprises`
  ADD PRIMARY KEY (`codenotreprise`),
  ADD KEY `notesevalre_fk` (`codeEvaluationsReprise`),
  ADD KEY `noteretu_fk` (`Id_Etud`);

--
-- Index pour la table `options`
--
ALTER TABLE `options`
  ADD PRIMARY KEY (`Id_Opt`);

--
-- Index pour la table `paiment`
--
ALTER TABLE `paiment`
  ADD PRIMARY KEY (`codepc`),
  ADD KEY `paiement` (`Id_Opt`);

--
-- Index pour la table `palmares`
--
ALTER TABLE `palmares`
  ADD PRIMARY KEY (`Codepalmares`),
  ADD KEY `palmopt_fk` (`Id_Opt`),
  ADD KEY `palmcours_fk` (`Id_Cours`);

--
-- Index pour la table `personne`
--
ALTER TABLE `personne`
  ADD PRIMARY KEY (`code`);

--
-- Index pour la table `professeur`
--
ALTER TABLE `professeur`
  ADD PRIMARY KEY (`Id_prof`);

--
-- Index pour la table `sessionx`
--
ALTER TABLE `sessionx`
  ADD PRIMARY KEY (`codesession`);

--
-- Index pour la table `tantative`
--
ALTER TABLE `tantative`
  ADD PRIMARY KEY (`ID`);

--
-- Index pour la table `transacrionsetudiants`
--
ALTER TABLE `transacrionsetudiants`
  ADD PRIMARY KEY (`codedepot`),
  ADD KEY `Transetu` (`CodeCompte`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`nomUtilisateur`),
  ADD KEY `FK_coode` (`code`);

--
-- Index pour la table `vacations`
--
ALTER TABLE `vacations`
  ADD PRIMARY KEY (`codevacation`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `tantative`
--
ALTER TABLE `tantative`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `ancienpaiment`
--
ALTER TABLE `ancienpaiment`
  ADD CONSTRAINT `AncienPaiment` FOREIGN KEY (`codepc`) REFERENCES `paiment` (`codepc`);

--
-- Contraintes pour la table `comptepaiment`
--
ALTER TABLE `comptepaiment`
  ADD CONSTRAINT `ComptePaiment` FOREIGN KEY (`Id_Opt`) REFERENCES `options` (`Id_Opt`),
  ADD CONSTRAINT `compteetu` FOREIGN KEY (`Id_Etud`) REFERENCES `etudiant` (`Id_Etud`);

--
-- Contraintes pour la table `connexion`
--
ALTER TABLE `connexion`
  ADD CONSTRAINT `FK_cooconex` FOREIGN KEY (`code`) REFERENCES `personne` (`code`);

--
-- Contraintes pour la table `cours`
--
ALTER TABLE `cours`
  ADD CONSTRAINT `niv_fk_f` FOREIGN KEY (`codeniv`) REFERENCES `niveaux` (`codeniv`),
  ADD CONSTRAINT `opt_fk_f` FOREIGN KEY (`Id_Opt`) REFERENCES `options` (`Id_Opt`),
  ADD CONSTRAINT `ses_fk_f` FOREIGN KEY (`codesession`) REFERENCES `sessionx` (`codesession`);

--
-- Contraintes pour la table `coursselects`
--
ALTER TABLE `coursselects`
  ADD CONSTRAINT `courcs_fk_cs` FOREIGN KEY (`Id_Cours`) REFERENCES `cours` (`Id_Cours`),
  ADD CONSTRAINT `courcs_fk_f` FOREIGN KEY (`Id_prof`) REFERENCES `professeur` (`Id_prof`);

--
-- Contraintes pour la table `employe`
--
ALTER TABLE `employe`
  ADD CONSTRAINT `FK_code` FOREIGN KEY (`code`) REFERENCES `personne` (`code`);

--
-- Contraintes pour la table `etudiant`
--
ALTER TABLE `etudiant`
  ADD CONSTRAINT `etumopt_fk` FOREIGN KEY (`Id_Opt`) REFERENCES `options` (`Id_Opt`),
  ADD CONSTRAINT `nivetud` FOREIGN KEY (`codeniv`) REFERENCES `niveaux` (`codeniv`);

--
-- Contraintes pour la table `evaluationsnormal`
--
ALTER TABLE `evaluationsnormal`
  ADD CONSTRAINT `evalpalm_fk` FOREIGN KEY (`Codepalmares`) REFERENCES `palmares` (`Codepalmares`);

--
-- Contraintes pour la table `evaluationsreprise`
--
ALTER TABLE `evaluationsreprise`
  ADD CONSTRAINT `evalrpalm_fk` FOREIGN KEY (`Codepalmares`) REFERENCES `palmares` (`Codepalmares`);

--
-- Contraintes pour la table `nivoetudiants`
--
ALTER TABLE `nivoetudiants`
  ADD CONSTRAINT `nivcous` FOREIGN KEY (`codeniv`) REFERENCES `niveaux` (`codeniv`),
  ADD CONSTRAINT `nivetu` FOREIGN KEY (`Id_Etud`) REFERENCES `etudiant` (`Id_Etud`);

--
-- Contraintes pour la table `notesnormal`
--
ALTER TABLE `notesnormal`
  ADD CONSTRAINT `noteetu_fk` FOREIGN KEY (`Id_Etud`) REFERENCES `etudiant` (`Id_Etud`),
  ADD CONSTRAINT `notesevaln_fk` FOREIGN KEY (`codeEvaluationsNormal`) REFERENCES `evaluationsnormal` (`codeEvaluationsNormal`);

--
-- Contraintes pour la table `notesreprises`
--
ALTER TABLE `notesreprises`
  ADD CONSTRAINT `noteretu_fk` FOREIGN KEY (`Id_Etud`) REFERENCES `etudiant` (`Id_Etud`),
  ADD CONSTRAINT `notesevalre_fk` FOREIGN KEY (`codeEvaluationsReprise`) REFERENCES `evaluationsreprise` (`codeEvaluationsReprise`);

--
-- Contraintes pour la table `paiment`
--
ALTER TABLE `paiment`
  ADD CONSTRAINT `paiement` FOREIGN KEY (`Id_Opt`) REFERENCES `options` (`Id_Opt`);

--
-- Contraintes pour la table `palmares`
--
ALTER TABLE `palmares`
  ADD CONSTRAINT `palmcours_fk` FOREIGN KEY (`Id_Cours`) REFERENCES `cours` (`Id_Cours`),
  ADD CONSTRAINT `palmopt_fk` FOREIGN KEY (`Id_Opt`) REFERENCES `options` (`Id_Opt`);

--
-- Contraintes pour la table `transacrionsetudiants`
--
ALTER TABLE `transacrionsetudiants`
  ADD CONSTRAINT `Transetu` FOREIGN KEY (`CodeCompte`) REFERENCES `comptepaiment` (`CodeCompte`);

--
-- Contraintes pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD CONSTRAINT `FK_coode` FOREIGN KEY (`code`) REFERENCES `personne` (`code`);
--
-- Base de données : `minibank`
--
CREATE DATABASE IF NOT EXISTS `minibank` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `minibank`;

-- --------------------------------------------------------

--
-- Structure de la table `account`
--

CREATE TABLE `account` (
  `account_number` char(8) NOT NULL,
  `customer_id` varchar(60) DEFAULT NULL,
  `id_currency` int(11) DEFAULT NULL,
  `account_name` varchar(255) DEFAULT NULL,
  `account_type` enum('Courant','Épargne','Prêt') DEFAULT NULL,
  `account_balance` decimal(10,2) DEFAULT NULL,
  `account_status` bit(1) DEFAULT NULL,
  `account_date_of_created` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `account`
--

INSERT INTO `account` (`account_number`, `customer_id`, `id_currency`, `account_name`, `account_type`, `account_balance`, `account_status`, `account_date_of_created`) VALUES
('04774938', 'customer_2211542', 1, 'mola', 'Prêt', '0.00', b'1', '2023-02-05 11:11:31'),
('19306040', 'customer_9769304', 1, 'doosayd', 'Courant', '0.00', b'1', '2023-02-03 15:52:26'),
('26422901', 'customer_8852492', 1, 'kelly', 'Courant', '19530.00', b'1', '2023-02-06 09:55:43'),
('29502857', 'customer_5059256', 2, 'mona', 'Courant', '590.00', b'1', '2023-02-03 23:33:07'),
('50881337', 'customer_5059256', 1, 'kolia', 'Prêt', '0.00', b'1', '2023-02-05 11:19:20'),
('68677431', 'customer_2211542', 1, 'Kiki', 'Courant', '10810.30', b'1', '2023-02-03 23:31:06'),
('70569643', 'customer_222329', 2, 'molia', 'Épargne', '30.00', b'1', '2023-02-05 22:32:23'),
('71194558', 'customer_9605952', 1, 'jean', 'Courant', '30.00', b'1', '2023-02-06 09:22:16'),
('90678973', 'customer_9769304', 2, 'moka lala', 'Courant', '100.00', b'1', '2023-02-03 15:42:53'),
('93984408', 'customer_5059256', 1, 'unsamoh', 'Courant', '500.00', b'1', '2023-02-06 09:59:11');

-- --------------------------------------------------------

--
-- Structure de la table `currency`
--

CREATE TABLE `currency` (
  `id_currency` int(11) NOT NULL,
  `name_currency` varchar(255) DEFAULT NULL,
  `short_name_currency` varchar(30) DEFAULT NULL,
  `date_created_currency` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `currency`
--

INSERT INTO `currency` (`id_currency`, `name_currency`, `short_name_currency`, `date_created_currency`) VALUES
(1, 'gourde', 'htg', '2011-11-23 00:00:00'),
(2, 'Dollars', 'usd', '2023-02-03 10:49:00'),
(3, 'Euro', 'Eur', '2023-02-06 09:36:54'),
(4, 'Peso', 'pes', '2023-02-06 09:46:43'),
(5, 'Dollar Canadien', 'Can', '2023-02-06 09:56:57');

-- --------------------------------------------------------

--
-- Structure de la table `currency_rate`
--

CREATE TABLE `currency_rate` (
  `id_currency_rate` int(11) NOT NULL,
  `strong_currency` int(11) DEFAULT NULL,
  `low_currency` int(11) DEFAULT NULL,
  `value_currency_rate` decimal(10,2) DEFAULT NULL,
  `exchange_currency_status` bit(1) DEFAULT NULL,
  `date_created_currency_rate` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `currency_rate`
--

INSERT INTO `currency_rate` (`id_currency_rate`, `strong_currency`, `low_currency`, `value_currency_rate`, `exchange_currency_status`, `date_created_currency_rate`) VALUES
(1, 2, 1, '148.30', b'1', '2023-02-03 12:05:54'),
(2, 1, 2, '0.67', b'1', '2023-02-03 16:16:55'),
(3, 1, 3, '0.90', b'1', '2023-02-06 09:37:17'),
(4, 3, 1, '150.00', b'1', '2023-02-06 09:37:29'),
(5, 1, 5, '1.20', b'1', '2023-02-06 09:57:20');

-- --------------------------------------------------------

--
-- Structure de la table `customer`
--

CREATE TABLE `customer` (
  `customer_id` varchar(60) NOT NULL,
  `customer_first_name` varchar(255) DEFAULT NULL,
  `customer_last_name` varchar(255) DEFAULT NULL,
  `customer_address` varchar(255) DEFAULT NULL,
  `customer_phone_number` varchar(255) DEFAULT NULL,
  `customer_email` varchar(255) DEFAULT NULL,
  `customer_nif` varchar(255) DEFAULT NULL,
  `customer_sex` varchar(255) DEFAULT NULL,
  `customer_profession` varchar(255) DEFAULT NULL,
  `customer_status` bit(1) DEFAULT NULL,
  `customer_date_of_birth` date DEFAULT NULL,
  `customer_date_of_created` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `customer`
--

INSERT INTO `customer` (`customer_id`, `customer_first_name`, `customer_last_name`, `customer_address`, `customer_phone_number`, `customer_email`, `customer_nif`, `customer_sex`, `customer_profession`, `customer_status`, `customer_date_of_birth`, `customer_date_of_created`) VALUES
('customer_2211542', 'Kiki', 'laguerre', 'jaceye le minicap cdgee fr ddjd djjjdj', '+50947839939', 'kiki@gmail.com', '009-787-838-3', 'Masculin', 'Medecin', b'1', '1995-02-23', '2023-02-03 23:31:06'),
('customer_222329', 'micheline', 'lacombe', 'kdkd dkdkkdkdd kdkdd dkdkkd dkdkdkd dkddkdk dddkddkdkdkd ddkkdkd ddkkdkkd dkdkdkd', '+50934567809', 'mimi@gmail.com', '932-093-902-0', 'Masculin', 'Commercant', b'1', '2004-08-09', '2023-02-05 22:32:23'),
('customer_5059256', 'mona', 'jean', 'nabussan rue delmas 51 # 12', '+50944839939', 'lolo@gmail.com', '109-787-838-3', 'Masculin', 'Medecin', b'1', '1995-05-22', '2023-02-03 23:33:06'),
('customer_8852492', 'Laguerre', 'Kelly', 'delmas 33 rue labo', '+50934844949', 'laguerre@gmail.com', '883-833-939-9', 'Masculin', 'Commercant', b'1', '2002-02-21', '2023-02-06 09:55:42'),
('customer_9605952', 'alabre', 'jean', 'delmas 33 rue 5', '+50935562662', 'alabre@gmail.com', '929-292-002-0', 'Masculin', 'Commercant', b'1', '1997-02-19', '2023-02-06 09:22:16'),
('customer_9769304', 'moka', 'delilo', 'jfifd dkdkkd dkdkdd djjddj djdjjd djdjjd djdjjd djdjdj djdjdjd djjdjd', '+50934757585', 'moka@gmail.com', '949-494-949-4', 'Feminin', 'Commercant', b'1', '2004-02-03', '2023-02-03 15:42:53');

-- --------------------------------------------------------

--
-- Structure de la table `employee`
--

CREATE TABLE `employee` (
  `employee_id` varchar(60) NOT NULL,
  `employee_first_name` varchar(255) DEFAULT NULL,
  `employee_last_name` varchar(255) DEFAULT NULL,
  `employee_address` varchar(255) DEFAULT NULL,
  `employee_phone_number` varchar(255) DEFAULT NULL,
  `employee_email` varchar(255) DEFAULT NULL,
  `employee_nif` varchar(255) DEFAULT NULL,
  `employee_sex` varchar(255) DEFAULT NULL,
  `employee_function` varchar(255) DEFAULT NULL,
  `employee_status` bit(1) DEFAULT NULL,
  `employee_date_of_birth` date DEFAULT NULL,
  `employee_date_of_created` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `employee`
--

INSERT INTO `employee` (`employee_id`, `employee_first_name`, `employee_last_name`, `employee_address`, `employee_phone_number`, `employee_email`, `employee_nif`, `employee_sex`, `employee_function`, `employee_status`, `employee_date_of_birth`, `employee_date_of_created`) VALUES
('employee_7501544', 'kikoi', 'olowie', 'lil a voit derriere bpeswio', '+50938282882', 'kiki@gmail.com', '892-929-292-9', 'Feminin', 'Commercant', b'1', '1999-02-24', '2023-02-05 13:27:16');

-- --------------------------------------------------------

--
-- Structure de la table `exchange`
--

CREATE TABLE `exchange` (
  `exchange_id` int(11) NOT NULL,
  `exchange_strong_currency` int(11) DEFAULT NULL,
  `exchange_low_currency` int(11) DEFAULT NULL,
  `exchange_value_currency_rate` decimal(10,2) DEFAULT NULL,
  `exchange_rate_currency` decimal(5,2) DEFAULT NULL,
  `exchange_date_created` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `exchange`
--

INSERT INTO `exchange` (`exchange_id`, `exchange_strong_currency`, `exchange_low_currency`, `exchange_value_currency_rate`, `exchange_rate_currency`, `exchange_date_created`) VALUES
(1, 2, 1, '300.00', '148.29', '2023-02-03 17:02:54'),
(2, 2, 1, '70.00', '148.29', '2023-02-04 22:16:51');

-- --------------------------------------------------------

--
-- Structure de la table `fee`
--

CREATE TABLE `fee` (
  `fee_id` int(11) NOT NULL,
  `fee_min_amount` int(11) DEFAULT NULL,
  `fee_max_amount` int(11) DEFAULT NULL,
  `fee_value` int(11) DEFAULT NULL,
  `fee_date_created` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `fee`
--

INSERT INTO `fee` (`fee_id`, `fee_min_amount`, `fee_max_amount`, `fee_value`, `fee_date_created`) VALUES
(3, 30, 99, 0, '2023-02-03 22:24:00'),
(4, 100, 249, 0, '2023-02-03 22:25:18'),
(5, 250, 499, 15, '2023-02-03 22:27:08'),
(6, 500, 1000, 30, '2023-02-06 10:01:09'),
(7, 10000, 30000, 1000, '2023-02-06 10:05:53');

-- --------------------------------------------------------

--
-- Structure de la table `loan`
--

CREATE TABLE `loan` (
  `loan_id` int(11) NOT NULL,
  `account_number` char(8) DEFAULT NULL,
  `loan_amount` decimal(10,2) DEFAULT NULL,
  `loan_interest_rate` decimal(5,2) DEFAULT NULL,
  `loan_start_date` date DEFAULT NULL,
  `loan_end_date` date DEFAULT NULL,
  `loan_created` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `loan`
--

INSERT INTO `loan` (`loan_id`, `account_number`, `loan_amount`, `loan_interest_rate`, `loan_start_date`, `loan_end_date`, `loan_created`) VALUES
(2, '04774938', '2000.00', '0.17', '2023-02-05', '2023-08-30', '2023-02-05 11:11:31'),
(3, '50881337', '2000.00', '0.24', '2023-02-05', '2023-05-30', '2023-02-05 11:19:20');

-- --------------------------------------------------------

--
-- Structure de la table `transaction`
--

CREATE TABLE `transaction` (
  `transaction_id` int(11) NOT NULL,
  `account_number` char(8) DEFAULT NULL,
  `transaction_type` enum('Dépôt','Retrait','Transfert') DEFAULT NULL,
  `transaction_amount` decimal(10,2) DEFAULT NULL,
  `transaction_date_created` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `transaction`
--

INSERT INTO `transaction` (`transaction_id`, `account_number`, `transaction_type`, `transaction_amount`, `transaction_date_created`) VALUES
(1, '90678973', 'Dépôt', '30.00', '2023-02-03 15:42:53'),
(2, '19306040', 'Dépôt', '900.00', '2023-02-03 15:52:26'),
(3, '68677431', 'Dépôt', '30.00', '2023-02-03 23:31:06'),
(4, '29502857', 'Dépôt', '30.00', '2023-02-03 23:33:07'),
(5, '19306040', 'Dépôt', '43000.00', '2023-02-04 18:02:13'),
(6, '19306040', 'Retrait', '1000.00', '2023-02-04 18:34:41'),
(7, '19306040', 'Retrait', '400.00', '2023-02-04 19:33:12'),
(8, '68677431', 'Dépôt', '400.00', '2023-02-04 19:33:12'),
(9, '29502857', 'Dépôt', '700.00', '2023-02-04 21:49:32'),
(10, '29502857', 'Retrait', '70.00', '2023-02-04 22:16:08'),
(11, '90678973', 'Dépôt', '70.00', '2023-02-04 22:16:08'),
(12, '29502857', 'Retrait', '70.00', '2023-02-04 22:16:51'),
(13, '68677431', 'Dépôt', '70.00', '2023-02-04 22:16:52'),
(14, '19306040', 'Retrait', '280.00', '2023-02-04 23:16:58'),
(15, '19306040', 'Dépôt', '220.00', '2023-02-04 23:20:28'),
(16, '19306040', 'Retrait', '220.00', '2023-02-04 23:20:52'),
(17, '19306040', 'Retrait', '220.00', '2023-02-04 23:23:49'),
(18, '19306040', 'Retrait', '303.00', '2023-02-04 23:25:26'),
(20, '19306040', 'Retrait', '30000.00', '2023-02-05 11:57:16'),
(21, '50881337', 'Dépôt', '30000.00', '2023-02-05 11:57:17'),
(22, '19306040', 'Retrait', '11000.00', '2023-02-05 12:06:16'),
(23, '50881337', 'Dépôt', '11000.00', '2023-02-05 12:06:16'),
(24, '70569643', 'Dépôt', '30.00', '2023-02-05 22:32:23'),
(25, '71194558', 'Dépôt', '30.00', '2023-02-06 09:22:16'),
(26, '26422901', 'Dépôt', '30.00', '2023-02-06 09:55:43'),
(27, '93984408', 'Dépôt', '500.00', '2023-02-06 09:59:11'),
(28, '19306040', 'Dépôt', '500.00', '2023-02-06 10:02:56'),
(29, '19306040', 'Dépôt', '20500.00', '2023-02-06 10:08:33'),
(30, '19306040', 'Retrait', '21500.00', '2023-02-06 10:09:18'),
(31, '19306040', 'Retrait', '19500.00', '2023-02-06 10:10:47'),
(32, '26422901', 'Dépôt', '19500.00', '2023-02-06 10:10:47');

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `employee_id` varchar(60) DEFAULT NULL,
  `user_pseudo` varchar(255) DEFAULT NULL,
  `user_password` varchar(255) DEFAULT NULL,
  `user_statut` bit(1) DEFAULT NULL,
  `user_date_created` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `user`
--

INSERT INTO `user` (`user_id`, `employee_id`, `user_pseudo`, `user_password`, `user_statut`, `user_date_created`) VALUES
(1, 'employee_7501544', 'kiki', 'Kiki40@kiki40', b'1', '2023-02-06 09:06:01');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `account`
--
ALTER TABLE `account`
  ADD PRIMARY KEY (`account_number`),
  ADD UNIQUE KEY `account_name` (`account_name`),
  ADD KEY `account_name_2` (`account_name`),
  ADD KEY `fk_acc_cur` (`id_currency`),
  ADD KEY `fk_acc_cus` (`customer_id`);

--
-- Index pour la table `currency`
--
ALTER TABLE `currency`
  ADD PRIMARY KEY (`id_currency`),
  ADD UNIQUE KEY `name_currency` (`name_currency`),
  ADD UNIQUE KEY `short_name_currency` (`short_name_currency`),
  ADD KEY `name_currency_2` (`name_currency`),
  ADD KEY `short_name_currency_2` (`short_name_currency`);

--
-- Index pour la table `currency_rate`
--
ALTER TABLE `currency_rate`
  ADD PRIMARY KEY (`id_currency_rate`),
  ADD KEY `fk_cru_cur` (`strong_currency`),
  ADD KEY `fk_crus_cur` (`low_currency`);

--
-- Index pour la table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`customer_id`),
  ADD UNIQUE KEY `customer_email` (`customer_email`),
  ADD UNIQUE KEY `customer_nif` (`customer_nif`),
  ADD KEY `customer_email_2` (`customer_email`),
  ADD KEY `customer_nif_2` (`customer_nif`);

--
-- Index pour la table `employee`
--
ALTER TABLE `employee`
  ADD PRIMARY KEY (`employee_id`),
  ADD UNIQUE KEY `employee_email` (`employee_email`),
  ADD UNIQUE KEY `employee_nif` (`employee_nif`),
  ADD KEY `employee_email_2` (`employee_email`),
  ADD KEY `employee_nif_2` (`employee_nif`);

--
-- Index pour la table `exchange`
--
ALTER TABLE `exchange`
  ADD PRIMARY KEY (`exchange_id`),
  ADD KEY `exchange_strong_currency` (`exchange_strong_currency`),
  ADD KEY `exchange_low_currency` (`exchange_low_currency`);

--
-- Index pour la table `fee`
--
ALTER TABLE `fee`
  ADD PRIMARY KEY (`fee_id`),
  ADD UNIQUE KEY `fee_min_amount` (`fee_min_amount`),
  ADD UNIQUE KEY `fee_max_amount` (`fee_max_amount`),
  ADD KEY `fee_min_amount_2` (`fee_min_amount`),
  ADD KEY `fee_max_amount_2` (`fee_max_amount`);

--
-- Index pour la table `loan`
--
ALTER TABLE `loan`
  ADD PRIMARY KEY (`loan_id`),
  ADD KEY `account_number` (`account_number`);

--
-- Index pour la table `transaction`
--
ALTER TABLE `transaction`
  ADD PRIMARY KEY (`transaction_id`),
  ADD KEY `account_number` (`account_number`);

--
-- Index pour la table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `user_pseudo` (`user_pseudo`),
  ADD KEY `employee_id` (`employee_id`),
  ADD KEY `user_pseudo_2` (`user_pseudo`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `currency`
--
ALTER TABLE `currency`
  MODIFY `id_currency` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `currency_rate`
--
ALTER TABLE `currency_rate`
  MODIFY `id_currency_rate` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `exchange`
--
ALTER TABLE `exchange`
  MODIFY `exchange_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `fee`
--
ALTER TABLE `fee`
  MODIFY `fee_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `loan`
--
ALTER TABLE `loan`
  MODIFY `loan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `transaction`
--
ALTER TABLE `transaction`
  MODIFY `transaction_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT pour la table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `account`
--
ALTER TABLE `account`
  ADD CONSTRAINT `fk_acc_cur` FOREIGN KEY (`id_currency`) REFERENCES `currency` (`id_currency`),
  ADD CONSTRAINT `fk_acc_cus` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`customer_id`);

--
-- Contraintes pour la table `currency_rate`
--
ALTER TABLE `currency_rate`
  ADD CONSTRAINT `fk_cru_cur` FOREIGN KEY (`strong_currency`) REFERENCES `currency` (`id_currency`),
  ADD CONSTRAINT `fk_crus_cur` FOREIGN KEY (`low_currency`) REFERENCES `currency` (`id_currency`);

--
-- Contraintes pour la table `exchange`
--
ALTER TABLE `exchange`
  ADD CONSTRAINT `exchange_ibfk_1` FOREIGN KEY (`exchange_strong_currency`) REFERENCES `currency` (`id_currency`),
  ADD CONSTRAINT `exchange_ibfk_2` FOREIGN KEY (`exchange_low_currency`) REFERENCES `currency` (`id_currency`);

--
-- Contraintes pour la table `loan`
--
ALTER TABLE `loan`
  ADD CONSTRAINT `loan_ibfk_1` FOREIGN KEY (`account_number`) REFERENCES `account` (`account_number`);

--
-- Contraintes pour la table `transaction`
--
ALTER TABLE `transaction`
  ADD CONSTRAINT `transaction_ibfk_1` FOREIGN KEY (`account_number`) REFERENCES `account` (`account_number`);

--
-- Contraintes pour la table `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `user_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employee` (`employee_id`);
--
-- Base de données : `phpmyadmin`
--
CREATE DATABASE IF NOT EXISTS `phpmyadmin` DEFAULT CHARACTER SET utf8 COLLATE utf8_bin;
USE `phpmyadmin`;

-- --------------------------------------------------------

--
-- Structure de la table `pma__bookmark`
--

CREATE TABLE `pma__bookmark` (
  `id` int(10) UNSIGNED NOT NULL,
  `dbase` varchar(255) NOT NULL DEFAULT '',
  `user` varchar(255) NOT NULL DEFAULT '',
  `label` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '',
  `query` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Bookmarks';

-- --------------------------------------------------------

--
-- Structure de la table `pma__central_columns`
--

CREATE TABLE `pma__central_columns` (
  `db_name` varchar(64) NOT NULL,
  `col_name` varchar(64) NOT NULL,
  `col_type` varchar(64) NOT NULL,
  `col_length` text DEFAULT NULL,
  `col_collation` varchar(64) NOT NULL,
  `col_isNull` tinyint(1) NOT NULL,
  `col_extra` varchar(255) DEFAULT '',
  `col_default` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Central list of columns';

-- --------------------------------------------------------

--
-- Structure de la table `pma__column_info`
--

CREATE TABLE `pma__column_info` (
  `id` int(5) UNSIGNED NOT NULL,
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `table_name` varchar(64) NOT NULL DEFAULT '',
  `column_name` varchar(64) NOT NULL DEFAULT '',
  `comment` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '',
  `mimetype` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '',
  `transformation` varchar(255) NOT NULL DEFAULT '',
  `transformation_options` varchar(255) NOT NULL DEFAULT '',
  `input_transformation` varchar(255) NOT NULL DEFAULT '',
  `input_transformation_options` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Column information for phpMyAdmin';

-- --------------------------------------------------------

--
-- Structure de la table `pma__designer_settings`
--

CREATE TABLE `pma__designer_settings` (
  `username` varchar(64) NOT NULL,
  `settings_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Settings related to Designer';

-- --------------------------------------------------------

--
-- Structure de la table `pma__export_templates`
--

CREATE TABLE `pma__export_templates` (
  `id` int(5) UNSIGNED NOT NULL,
  `username` varchar(64) NOT NULL,
  `export_type` varchar(10) NOT NULL,
  `template_name` varchar(64) NOT NULL,
  `template_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Saved export templates';

-- --------------------------------------------------------

--
-- Structure de la table `pma__favorite`
--

CREATE TABLE `pma__favorite` (
  `username` varchar(64) NOT NULL,
  `tables` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Favorite tables';

-- --------------------------------------------------------

--
-- Structure de la table `pma__history`
--

CREATE TABLE `pma__history` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(64) NOT NULL DEFAULT '',
  `db` varchar(64) NOT NULL DEFAULT '',
  `table` varchar(64) NOT NULL DEFAULT '',
  `timevalue` timestamp NOT NULL DEFAULT current_timestamp(),
  `sqlquery` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='SQL history for phpMyAdmin';

-- --------------------------------------------------------

--
-- Structure de la table `pma__navigationhiding`
--

CREATE TABLE `pma__navigationhiding` (
  `username` varchar(64) NOT NULL,
  `item_name` varchar(64) NOT NULL,
  `item_type` varchar(64) NOT NULL,
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Hidden items of navigation tree';

-- --------------------------------------------------------

--
-- Structure de la table `pma__pdf_pages`
--

CREATE TABLE `pma__pdf_pages` (
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `page_nr` int(10) UNSIGNED NOT NULL,
  `page_descr` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='PDF relation pages for phpMyAdmin';

-- --------------------------------------------------------

--
-- Structure de la table `pma__recent`
--

CREATE TABLE `pma__recent` (
  `username` varchar(64) NOT NULL,
  `tables` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Recently accessed tables';

--
-- Déchargement des données de la table `pma__recent`
--

INSERT INTO `pma__recent` (`username`, `tables`) VALUES
('root', '[{\"db\":\"gestioneta\",\"table\":\"galery\"},{\"db\":\"gestioneta\",\"table\":\"testimonial\"},{\"db\":\"gestioneta\",\"table\":\"program_type\"},{\"db\":\"gestioneta\",\"table\":\"program\"},{\"db\":\"gestioneta\",\"table\":\"admnistration\"},{\"db\":\"gestioneta\",\"table\":\"fee_program\"},{\"db\":\"gestioneta\",\"table\":\"session_program\"},{\"db\":\"gestioneta\",\"table\":\"course\"},{\"db\":\"gestioneta\",\"table\":\"admission_request\"},{\"db\":\"gestioneta\",\"table\":\"program_duration\"}]');

-- --------------------------------------------------------

--
-- Structure de la table `pma__relation`
--

CREATE TABLE `pma__relation` (
  `master_db` varchar(64) NOT NULL DEFAULT '',
  `master_table` varchar(64) NOT NULL DEFAULT '',
  `master_field` varchar(64) NOT NULL DEFAULT '',
  `foreign_db` varchar(64) NOT NULL DEFAULT '',
  `foreign_table` varchar(64) NOT NULL DEFAULT '',
  `foreign_field` varchar(64) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Relation table';

-- --------------------------------------------------------

--
-- Structure de la table `pma__savedsearches`
--

CREATE TABLE `pma__savedsearches` (
  `id` int(5) UNSIGNED NOT NULL,
  `username` varchar(64) NOT NULL DEFAULT '',
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `search_name` varchar(64) NOT NULL DEFAULT '',
  `search_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Saved searches';

-- --------------------------------------------------------

--
-- Structure de la table `pma__table_coords`
--

CREATE TABLE `pma__table_coords` (
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `table_name` varchar(64) NOT NULL DEFAULT '',
  `pdf_page_number` int(11) NOT NULL DEFAULT 0,
  `x` float UNSIGNED NOT NULL DEFAULT 0,
  `y` float UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Table coordinates for phpMyAdmin PDF output';

-- --------------------------------------------------------

--
-- Structure de la table `pma__table_info`
--

CREATE TABLE `pma__table_info` (
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `table_name` varchar(64) NOT NULL DEFAULT '',
  `display_field` varchar(64) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Table information for phpMyAdmin';

-- --------------------------------------------------------

--
-- Structure de la table `pma__table_uiprefs`
--

CREATE TABLE `pma__table_uiprefs` (
  `username` varchar(64) NOT NULL,
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL,
  `prefs` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Tables'' UI preferences';

-- --------------------------------------------------------

--
-- Structure de la table `pma__tracking`
--

CREATE TABLE `pma__tracking` (
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL,
  `version` int(10) UNSIGNED NOT NULL,
  `date_created` datetime NOT NULL,
  `date_updated` datetime NOT NULL,
  `schema_snapshot` text NOT NULL,
  `schema_sql` text DEFAULT NULL,
  `data_sql` longtext DEFAULT NULL,
  `tracking` set('UPDATE','REPLACE','INSERT','DELETE','TRUNCATE','CREATE DATABASE','ALTER DATABASE','DROP DATABASE','CREATE TABLE','ALTER TABLE','RENAME TABLE','DROP TABLE','CREATE INDEX','DROP INDEX','CREATE VIEW','ALTER VIEW','DROP VIEW') DEFAULT NULL,
  `tracking_active` int(1) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Database changes tracking for phpMyAdmin';

-- --------------------------------------------------------

--
-- Structure de la table `pma__userconfig`
--

CREATE TABLE `pma__userconfig` (
  `username` varchar(64) NOT NULL,
  `timevalue` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `config_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='User preferences storage for phpMyAdmin';

--
-- Déchargement des données de la table `pma__userconfig`
--

INSERT INTO `pma__userconfig` (`username`, `timevalue`, `config_data`) VALUES
('root', '2023-05-15 17:31:40', '{\"Console\\/Mode\":\"collapse\",\"lang\":\"fr\",\"NavigationWidth\":276}');

-- --------------------------------------------------------

--
-- Structure de la table `pma__usergroups`
--

CREATE TABLE `pma__usergroups` (
  `usergroup` varchar(64) NOT NULL,
  `tab` varchar(64) NOT NULL,
  `allowed` enum('Y','N') NOT NULL DEFAULT 'N'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='User groups with configured menu items';

-- --------------------------------------------------------

--
-- Structure de la table `pma__users`
--

CREATE TABLE `pma__users` (
  `username` varchar(64) NOT NULL,
  `usergroup` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Users and their assignments to user groups';

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `pma__bookmark`
--
ALTER TABLE `pma__bookmark`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `pma__central_columns`
--
ALTER TABLE `pma__central_columns`
  ADD PRIMARY KEY (`db_name`,`col_name`);

--
-- Index pour la table `pma__column_info`
--
ALTER TABLE `pma__column_info`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `db_name` (`db_name`,`table_name`,`column_name`);

--
-- Index pour la table `pma__designer_settings`
--
ALTER TABLE `pma__designer_settings`
  ADD PRIMARY KEY (`username`);

--
-- Index pour la table `pma__export_templates`
--
ALTER TABLE `pma__export_templates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `u_user_type_template` (`username`,`export_type`,`template_name`);

--
-- Index pour la table `pma__favorite`
--
ALTER TABLE `pma__favorite`
  ADD PRIMARY KEY (`username`);

--
-- Index pour la table `pma__history`
--
ALTER TABLE `pma__history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `username` (`username`,`db`,`table`,`timevalue`);

--
-- Index pour la table `pma__navigationhiding`
--
ALTER TABLE `pma__navigationhiding`
  ADD PRIMARY KEY (`username`,`item_name`,`item_type`,`db_name`,`table_name`);

--
-- Index pour la table `pma__pdf_pages`
--
ALTER TABLE `pma__pdf_pages`
  ADD PRIMARY KEY (`page_nr`),
  ADD KEY `db_name` (`db_name`);

--
-- Index pour la table `pma__recent`
--
ALTER TABLE `pma__recent`
  ADD PRIMARY KEY (`username`);

--
-- Index pour la table `pma__relation`
--
ALTER TABLE `pma__relation`
  ADD PRIMARY KEY (`master_db`,`master_table`,`master_field`),
  ADD KEY `foreign_field` (`foreign_db`,`foreign_table`);

--
-- Index pour la table `pma__savedsearches`
--
ALTER TABLE `pma__savedsearches`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `u_savedsearches_username_dbname` (`username`,`db_name`,`search_name`);

--
-- Index pour la table `pma__table_coords`
--
ALTER TABLE `pma__table_coords`
  ADD PRIMARY KEY (`db_name`,`table_name`,`pdf_page_number`);

--
-- Index pour la table `pma__table_info`
--
ALTER TABLE `pma__table_info`
  ADD PRIMARY KEY (`db_name`,`table_name`);

--
-- Index pour la table `pma__table_uiprefs`
--
ALTER TABLE `pma__table_uiprefs`
  ADD PRIMARY KEY (`username`,`db_name`,`table_name`);

--
-- Index pour la table `pma__tracking`
--
ALTER TABLE `pma__tracking`
  ADD PRIMARY KEY (`db_name`,`table_name`,`version`);

--
-- Index pour la table `pma__userconfig`
--
ALTER TABLE `pma__userconfig`
  ADD PRIMARY KEY (`username`);

--
-- Index pour la table `pma__usergroups`
--
ALTER TABLE `pma__usergroups`
  ADD PRIMARY KEY (`usergroup`,`tab`,`allowed`);

--
-- Index pour la table `pma__users`
--
ALTER TABLE `pma__users`
  ADD PRIMARY KEY (`username`,`usergroup`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `pma__bookmark`
--
ALTER TABLE `pma__bookmark`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `pma__column_info`
--
ALTER TABLE `pma__column_info`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `pma__export_templates`
--
ALTER TABLE `pma__export_templates`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `pma__history`
--
ALTER TABLE `pma__history`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `pma__pdf_pages`
--
ALTER TABLE `pma__pdf_pages`
  MODIFY `page_nr` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `pma__savedsearches`
--
ALTER TABLE `pma__savedsearches`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- Base de données : `portfolio_darla`
--
CREATE DATABASE IF NOT EXISTS `portfolio_darla` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `portfolio_darla`;

-- --------------------------------------------------------

--
-- Structure de la table `about`
--

CREATE TABLE `about` (
  `iddarla` int(11) NOT NULL,
  `nom_complet` varchar(50) DEFAULT NULL,
  `metier` varchar(100) DEFAULT NULL,
  `specialite` varchar(150) DEFAULT NULL,
  `profil` text DEFAULT NULL,
  `education` text DEFAULT NULL,
  `experience` text DEFAULT NULL,
  `notes_sup` text DEFAULT NULL,
  `url_profil2` text NOT NULL,
  `url_profil` text DEFAULT NULL,
  `url_cv` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `about`
--

INSERT INTO `about` (`iddarla`, `nom_complet`, `metier`, `specialite`, `profil`, `education`, `experience`, `notes_sup`, `url_profil2`, `url_profil`, `url_cv`) VALUES
(9012, 'Darla Kenyatha Joseph', 'Informaticien', 'Programmeur/Gestionnaire', '<p>&nbsp;portfolio ci-dessous présente différents \r\nprojets, devoirs et conception personnel dans le domaine de l’art et de l’architecture. Ainsi vous verrez \r\ndans les pages suivantes un mélange de style et d’interprétation dépendant à la fois du projet, de son \r\ncontexte réel ou fictif, des atteintes du professeur et \r\naussi des contraintes rencontrées lors de la conception. Sur ce, le portfolio en question présentera des \r\nplans en 2 dimensions, des modélisations 3D, des \r\nmodèles de décorations d’intérieurs, des études sur \r\ncertains projet et pour finir des dessins artistiques et \r\nDAO.</p>', 'Université GOC\r\nFaculté d’aménagement, d’Architecture et des \r\narts visuels : Licence en Architecture\r\n2016-2021', 'Architecture et Rédaction de projet\r\nBethel CONSTRUCTION Group / 2018-2020\r\nFaites des propositions architecturales en construction bâtiment, réaménagement et \r\nRénovation pour les clientèles de la dites entreprise.', 'Ce portfolio est l’expression qu’aujourd\'hui il \nfaut penser autrement, de voir la ville comme cet ensemble indissociable, de le voir au', 'imagesproduit/photoDarlaKenyathaJosephportrait262311.jpg', 'imagesproduit/photoDarlaKenyathaJosephprofil787782.jpg', 'imagesproduit/CvDarlaKenyathaJoseph498886.pdf');

-- --------------------------------------------------------

--
-- Structure de la table `categoryprojects`
--

CREATE TABLE `categoryprojects` (
  `idcategory` int(11) NOT NULL,
  `titre_category` varchar(100) DEFAULT NULL,
  `date_insert_categoryproject` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `categoryprojects`
--

INSERT INTO `categoryprojects` (`idcategory`, `titre_category`, `date_insert_categoryproject`) VALUES
(3, 'Maison', '2022-12-10 10:09:48'),
(4, 'Lolakf', '2022-12-20 15:15:18');

-- --------------------------------------------------------

--
-- Structure de la table `commentaire_project`
--

CREATE TABLE `commentaire_project` (
  `id_commentaire` int(11) NOT NULL,
  `id_project` int(11) NOT NULL,
  `name_commentaire` varchar(80) DEFAULT NULL,
  `email_commentaire` varchar(50) DEFAULT NULL,
  `description_commentaire` varchar(300) DEFAULT NULL,
  `date_insert_commentaire` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `contact`
--

CREATE TABLE `contact` (
  `iddarla` int(11) NOT NULL,
  `phone` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `facebook` varchar(100) DEFAULT NULL,
  `linkdin` varchar(100) DEFAULT NULL,
  `instagram` varchar(100) DEFAULT NULL,
  `twitter` varchar(100) NOT NULL,
  `adressee` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `contact`
--

INSERT INTO `contact` (`iddarla`, `phone`, `email`, `facebook`, `linkdin`, `instagram`, `twitter`, `adressee`) VALUES
(9012, '50938214903', 'laguerrekelly.k@gmail.com', 'https://facebook.com', 'https://linkdin.com', 'https://instagram.com', 'https://twitter.com', 'Delmas 33, petite place cazeauImpasse Lincoln#2');

-- --------------------------------------------------------

--
-- Structure de la table `langues`
--

CREATE TABLE `langues` (
  `id_langue` int(11) NOT NULL,
  `langue` varchar(30) DEFAULT NULL,
  `statut` smallint(6) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `langues`
--

INSERT INTO `langues` (`id_langue`, `langue`, `statut`) VALUES
(1, 'Français', 0),
(2, 'Anglais', 1),
(3, 'Espagnol', 0),
(4, 'Portugais', 0),
(5, 'Allemand', 1),
(6, 'Russe', 0),
(7, 'Créole', 0);

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

CREATE TABLE `messages` (
  `id_contact` int(11) NOT NULL,
  `name_contact` varchar(50) DEFAULT NULL,
  `email_contact` varchar(80) DEFAULT NULL,
  `subject_contact` varchar(80) DEFAULT NULL,
  `message_contact` varchar(300) DEFAULT NULL,
  `date_contact` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `messages`
--

INSERT INTO `messages` (`id_contact`, `name_contact`, `email_contact`, `subject_contact`, `message_contact`, `date_contact`) VALUES
(14, 'Kelly Kensky Laguerre', 'laguerrekelly.k@gmail.com', 'les gens meurent chaque jour chaque pas de la', 'kdkd dkjdkkd djdjddjd djdjdjd djddjd djdjdjdjd djdjdjdjd ddjhdhhd ddhhdhd dhdhdhdh', '2022-12-12 11:29:46'),
(15, 'jshdhd', 'mama@gmail.com', 'j\'aime les messages', 'hdhd d dhdhhd dhdhhdd hdhdhdd dhdhdhdd ddhhd', '2022-12-12 11:36:02'),
(16, 'jshdhd', 'mama@gmail.com', 'Mon kiki', 'hshsjsj ssjjsjs sjsjsjs sjsjjsjs sjsjs', '2022-12-12 11:36:39');

-- --------------------------------------------------------

--
-- Structure de la table `projects`
--

CREATE TABLE `projects` (
  `id_project` int(11) NOT NULL,
  `idcategory` int(11) NOT NULL,
  `name_project` varchar(100) DEFAULT NULL,
  `libelle_project` text DEFAULT NULL,
  `url_project` text DEFAULT NULL,
  `slide_project1` text DEFAULT NULL,
  `slide_project2` text DEFAULT NULL,
  `slide_project3` text DEFAULT NULL,
  `date_creation_project` date DEFAULT NULL,
  `date_insert_project` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `projects`
--

INSERT INTO `projects` (`id_project`, `idcategory`, `name_project`, `libelle_project`, `url_project`, `slide_project1`, `slide_project2`, `slide_project3`, `date_creation_project`, `date_insert_project`) VALUES
(18, 3, 'Maison Darla', ' portfolio ci-dessous présente différents projets, devoirs et conception personnel dans le domaine de l’art et de l’architecture. Ainsi vous verrez dans les pages suivantes un mélange de style et d’interprétation dépendant à la fois du projet, de son contexte réel ou fictif, des atteintes du professeur et aussi des contraintes rencontrées lors de la conception. Sur ce, le portfolio en question présentera des plans en 2 dimensions, des modélisations 3D, des modèles de décorations d’intérieurs, des études sur certains projet et pour finir des dessins artistiques et DAO', 'imagesproduit/projetMaisonDarla3652061.pdf', 'imagesproduit/slideMaisonDarla31857451.jpg', 'imagesproduit/slideMaisonDarla32930649.jpg', 'imagesproduit/slideMaisonDarla33446671.jpg', '2020-12-25', '2022-12-10 10:19:30'),
(19, 4, 'Maison lolo', 'jsjs sjsjjsjs sjsj', 'imagesproduit/projetMaisonlolo4486911.pdf', 'imagesproduit/slideMaisonlolo41614381.jpg', 'imagesproduit/slideMaisonlolo42950935.jpg', 'imagesproduit/slideMaisonlolo43358194.jpg', '2022-12-20', '2022-12-20 15:32:11');

-- --------------------------------------------------------

--
-- Structure de la table `services`
--

CREATE TABLE `services` (
  `id_services` int(11) NOT NULL,
  `name_services` varchar(40) DEFAULT NULL,
  `description_service` text DEFAULT NULL,
  `url_image_service1` text NOT NULL,
  `url_image_service2` text NOT NULL,
  `url_image_service3` text NOT NULL,
  `date_insert_service` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `sliders`
--

CREATE TABLE `sliders` (
  `id_slide` int(11) NOT NULL,
  `titre_slide` varchar(100) DEFAULT NULL,
  `url_slide` text DEFAULT NULL,
  `statut` smallint(6) DEFAULT NULL,
  `sujet_slide` varchar(100) NOT NULL,
  `message_slide` varchar(300) NOT NULL,
  `date_insert_slide` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `sliders`
--

INSERT INTO `sliders` (`id_slide`, `titre_slide`, `url_slide`, `statut`, `sujet_slide`, `message_slide`, `date_insert_slide`) VALUES
(1, 'Darla en mini jupe', 'imagesproduit/1slide.jpg', 1, 'Les meilleurs services d&#039;architecture et de décoration intérieure', 'Les meilleurs services d&#039;architecture et de décoration intérieure dans mon domaine', '0000-00-00'),
(2, 'Darla en Casque', 'imagesproduit/2slide.jpg', 1, 'Les meilleurs services d&#039;architecture et de décoration intérieure du marche', 'Les meilleurs services d&#039;architecture et de décoration intérieure du marche dans mon domaine', '0000-00-00'),
(3, 'Darla Souriant', 'imagesproduit/3slide.jpg', 1, 'Les meilleurs services d&#039;architecture et de décoration intérieure du salon', 'Les meilleurs services d&#039;architecture et de décoration intérieure du salon dans mon domaine', '0000-00-00');

-- --------------------------------------------------------

--
-- Structure de la table `testimonials`
--

CREATE TABLE `testimonials` (
  `id_testimonial` int(11) NOT NULL,
  `name_company` varchar(100) DEFAULT NULL,
  `descriptions_tetstimonial` varchar(300) DEFAULT NULL,
  `url_image_company` text DEFAULT NULL,
  `date_insertion` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `testimonials`
--

INSERT INTO `testimonials` (`id_testimonial`, `name_company`, `descriptions_tetstimonial`, `url_image_company`, `date_insertion`) VALUES
(7, 'Unasmoh', 'je vais a l&#039;unasmoh', 'imagesproduit/testimonialUnasmoh464512.png', '2022-12-20 17:04:27');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `iddarla` int(11) NOT NULL,
  `username_darla` varchar(30) DEFAULT NULL,
  `password_darla` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`iddarla`, `username_darla`, `password_darla`) VALUES
(9012, 'Darla12', '$2y$10$sJe77cC8yW1lQWku4eZhou3ofG5vNaOtbYssKQQr8LqLp2btn8Qti');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`iddarla`);

--
-- Index pour la table `categoryprojects`
--
ALTER TABLE `categoryprojects`
  ADD PRIMARY KEY (`idcategory`),
  ADD UNIQUE KEY `titre_category` (`titre_category`);

--
-- Index pour la table `commentaire_project`
--
ALTER TABLE `commentaire_project`
  ADD PRIMARY KEY (`id_commentaire`),
  ADD KEY `fl_comment_proj` (`id_project`);

--
-- Index pour la table `contact`
--
ALTER TABLE `contact`
  ADD KEY `fk_contact_id` (`iddarla`);

--
-- Index pour la table `langues`
--
ALTER TABLE `langues`
  ADD PRIMARY KEY (`id_langue`);

--
-- Index pour la table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id_contact`);

--
-- Index pour la table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id_project`),
  ADD UNIQUE KEY `name_project` (`name_project`),
  ADD KEY `fk_project_id` (`idcategory`);

--
-- Index pour la table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id_services`),
  ADD UNIQUE KEY `name_services` (`name_services`);

--
-- Index pour la table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id_slide`);

--
-- Index pour la table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id_testimonial`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD KEY `fk_about_id` (`iddarla`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `categoryprojects`
--
ALTER TABLE `categoryprojects`
  MODIFY `idcategory` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `commentaire_project`
--
ALTER TABLE `commentaire_project`
  MODIFY `id_commentaire` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT pour la table `langues`
--
ALTER TABLE `langues`
  MODIFY `id_langue` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `messages`
--
ALTER TABLE `messages`
  MODIFY `id_contact` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT pour la table `projects`
--
ALTER TABLE `projects`
  MODIFY `id_project` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT pour la table `services`
--
ALTER TABLE `services`
  MODIFY `id_services` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id_slide` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id_testimonial` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `commentaire_project`
--
ALTER TABLE `commentaire_project`
  ADD CONSTRAINT `fl_comment_proj` FOREIGN KEY (`id_project`) REFERENCES `projects` (`id_project`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `contact`
--
ALTER TABLE `contact`
  ADD CONSTRAINT `fk_contact_id` FOREIGN KEY (`iddarla`) REFERENCES `about` (`iddarla`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `fk_project_id` FOREIGN KEY (`idcategory`) REFERENCES `categoryprojects` (`idcategory`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD CONSTRAINT `fk_about_id` FOREIGN KEY (`iddarla`) REFERENCES `about` (`iddarla`) ON DELETE CASCADE ON UPDATE CASCADE;
--
-- Base de données : `portfolio_kelly`
--
CREATE DATABASE IF NOT EXISTS `portfolio_kelly` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `portfolio_kelly`;

-- --------------------------------------------------------

--
-- Structure de la table `about`
--

CREATE TABLE `about` (
  `idperson` int(11) NOT NULL,
  `nom_complet` varchar(50) DEFAULT NULL,
  `sexe` varchar(100) DEFAULT NULL,
  `nationalite` varchar(100) DEFAULT NULL,
  `metier` varchar(100) DEFAULT NULL,
  `profil` text DEFAULT NULL,
  `url_profil_large` text DEFAULT NULL,
  `url_profil_meduim` text DEFAULT NULL,
  `url_profil_small` text DEFAULT NULL,
  `objectifcarrirere` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `about`
--

INSERT INTO `about` (`idperson`, `nom_complet`, `sexe`, `nationalite`, `metier`, `profil`, `url_profil_large`, `url_profil_meduim`, `url_profil_small`, `objectifcarrirere`) VALUES
(8000, 'Darla Kenyatha Joseph', 'Masculin', 'Haitien', 'Informaticien &amp; homme d&#039;affaire', 'Le portfolio ci-dessous présente différents projets, devoirs et conception personnel dans le domaine de l’art et de l’architecture. Ainsi vous verrez \r\ndans les pages suivantes un mélange de style et d’interprétation dépendant à la fois du projet, de son \r\ncontexte réel ou fictif, des atteintes du professeur et \r\naussi des contraintes rencontrées lors de la conception. Sur ce, le portfolio en question présentera des \r\nplans en 2 dimensions, des modélisations 3D, des \r\nmodèles de décorations d’intérieurs, des études sur \r\ncertains projet et pour finir des dessins artistiques et \r\nDAO.', 'img/photoDarlaKenyathaJosephlarge744874.jpg', 'img/photoDarlaKenyathaJosephmeduim931457.jpg', 'img/photoDarlaKenyathaJosephsmall342690.jpg', 'Concepteur graphique innovant et respectueux des délais, ayant plus de 3 ans d&#039;expérience dans la conception et le développement de matériel de marketing numérique et imprimé centré sur l&#039;utilisateur, du concept initial au livrable final soigné.');

-- --------------------------------------------------------

--
-- Structure de la table `categoryprojects`
--

CREATE TABLE `categoryprojects` (
  `idcategory` int(11) NOT NULL,
  `titre_category` varchar(100) DEFAULT NULL,
  `date_insert_categoryproject` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `categoryprojects`
--

INSERT INTO `categoryprojects` (`idcategory`, `titre_category`, `date_insert_categoryproject`) VALUES
(1, 'Maison', '2022-12-16 13:53:51');

-- --------------------------------------------------------

--
-- Structure de la table `competences`
--

CREATE TABLE `competences` (
  `idcompetences` int(11) NOT NULL,
  `nom_competence` varchar(50) DEFAULT NULL,
  `niveau` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `competences`
--

INSERT INTO `competences` (`idcompetences`, `nom_competence`, `niveau`) VALUES
(3, 'Danse', 80),
(4, 'Bwe gwog', 100),
(5, 'travay', 89);

-- --------------------------------------------------------

--
-- Structure de la table `contact`
--

CREATE TABLE `contact` (
  `idperson` int(11) NOT NULL,
  `phone` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `facebook` varchar(100) DEFAULT NULL,
  `linkdin` varchar(100) DEFAULT NULL,
  `instagram` varchar(100) DEFAULT NULL,
  `adressee` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `contact`
--

INSERT INTO `contact` (`idperson`, `phone`, `email`, `facebook`, `linkdin`, `instagram`, `adressee`) VALUES
(8000, '50938214903', 'laguerrekelly.k@gmail.com', 'https://facebook.com', 'https://linkdin.com', 'https://instagram.com/kiki', 'Delmas 33, petite place cazeauImpasse Lincoln#2');

-- --------------------------------------------------------

--
-- Structure de la table `educations`
--

CREATE TABLE `educations` (
  `ideducation` int(11) NOT NULL,
  `nom_education` varchar(100) DEFAULT NULL,
  `intervalle_commencement_education` varchar(50) DEFAULT NULL,
  `intervalle_finissement_education` varchar(50) DEFAULT NULL,
  `etablissement_education` varchar(100) DEFAULT NULL,
  `description_education` varchar(160) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `educations`
--

INSERT INTO `educations` (`ideducation`, `nom_education`, `intervalle_commencement_education`, `intervalle_finissement_education`, `etablissement_education`, `description_education`) VALUES
(1, 'Inforrmatique', '2022-02', 'à nos jours', 'unasmoh', 'ca c&#039;est un formation'),
(3, 'Maison de la chalade', '2022-01', '2022-11', 'notre dame', 'je vais bien');

-- --------------------------------------------------------

--
-- Structure de la table `experiences`
--

CREATE TABLE `experiences` (
  `idexperience` int(11) NOT NULL,
  `titre_experience` varchar(50) DEFAULT NULL,
  `intervalle_commencement_experience` varchar(50) DEFAULT NULL,
  `intervalle_finissement_experience` varchar(50) DEFAULT NULL,
  `etablissement_experience` varchar(100) DEFAULT NULL,
  `description_experience` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `experiences`
--

INSERT INTO `experiences` (`idexperience`, `titre_experience`, `intervalle_commencement_experience`, `intervalle_finissement_experience`, `etablissement_experience`, `description_experience`) VALUES
(2, 'Designer', '2022-06', 'à nos jours', 'Studio Mappa', '<ul><li>le lala&nbsp;</li><li>lade jjf</li></ul>');

-- --------------------------------------------------------

--
-- Structure de la table `langues`
--

CREATE TABLE `langues` (
  `id_langue` int(11) NOT NULL,
  `langue` varchar(30) DEFAULT NULL,
  `statut` smallint(6) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `langues`
--

INSERT INTO `langues` (`id_langue`, `langue`, `statut`) VALUES
(1, 'Français', 0),
(2, 'Anglais', 0),
(3, 'Espagnol', 1),
(4, 'Portugais', 0),
(5, 'Allemand', 0),
(6, 'Russe', 0),
(7, 'Créole', 0);

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

CREATE TABLE `messages` (
  `id_contact` int(11) NOT NULL,
  `name_contact` varchar(50) DEFAULT NULL,
  `email_contact` varchar(80) DEFAULT NULL,
  `subject_contact` varchar(80) DEFAULT NULL,
  `message_contact` varchar(300) DEFAULT NULL,
  `date_contact` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `projects`
--

CREATE TABLE `projects` (
  `id_project` int(11) NOT NULL,
  `idcategory` int(11) NOT NULL,
  `name_project` varchar(100) DEFAULT NULL,
  `libelle_project` text DEFAULT NULL,
  `imgproject` text DEFAULT NULL,
  `imgproject1` text NOT NULL,
  `imgproject2` text NOT NULL,
  `date_creation_project` datetime DEFAULT NULL,
  `date_insert_project` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `projects`
--

INSERT INTO `projects` (`id_project`, `idcategory`, `name_project`, `libelle_project`, `imgproject`, `imgproject1`, `imgproject2`, `date_creation_project`, `date_insert_project`) VALUES
(7, 1, 'Laguerre', 'kkd dsdkdkd dkdkdkd dkdkkdkd dkdkdkdk', 'img/Image1Laguerre64004.jpg', 'img/Image2Laguerre909283.jpg', 'img/Image3Laguerre705948.jpg', '2023-01-14 00:00:00', '2023-01-21 15:46:12');

-- --------------------------------------------------------

--
-- Structure de la table `services`
--

CREATE TABLE `services` (
  `id_services` int(11) NOT NULL,
  `name_services` varchar(40) DEFAULT NULL,
  `description_service` text DEFAULT NULL,
  `date_insert_service` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `services`
--

INSERT INTO `services` (`id_services`, `name_services`, `description_service`, `date_insert_service`) VALUES
(1, 'decoration', 'tres belle les decosol tres belle les decosol tres belle les decosol tres belle les decosol tres belle les decosol tres belle les decosol tres belle les decosol tres belle les decosol', '2022-12-16 22:42:25');

-- --------------------------------------------------------

--
-- Structure de la table `testimonials`
--

CREATE TABLE `testimonials` (
  `id_testimonial` int(11) NOT NULL,
  `name_company` varchar(100) DEFAULT NULL,
  `name_responsable` varchar(100) DEFAULT NULL,
  `descriptions_tetstimonial` varchar(300) DEFAULT NULL,
  `url_image_company` text DEFAULT NULL,
  `date_insertion` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `testimonials`
--

INSERT INTO `testimonials` (`id_testimonial`, `name_company`, `name_responsable`, `descriptions_tetstimonial`, `url_image_company`, `date_insertion`) VALUES
(2, 'Unasmoh', 'Kelly', 'les choses sont faites', 'img/temoignageUnasmoh937982.jpg', '2022-12-19 07:49:13');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `idperson` int(11) NOT NULL,
  `username_person` varchar(30) DEFAULT NULL,
  `password_person` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`idperson`, `username_person`, `password_person`) VALUES
(8000, 'Kiki40', '$2y$10$sJe77cC8yW1lQWku4eZhou3ofG5vNaOtbYssKQQr8LqLp2btn8Qti');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`idperson`);

--
-- Index pour la table `categoryprojects`
--
ALTER TABLE `categoryprojects`
  ADD PRIMARY KEY (`idcategory`),
  ADD UNIQUE KEY `titre_category` (`titre_category`);

--
-- Index pour la table `competences`
--
ALTER TABLE `competences`
  ADD PRIMARY KEY (`idcompetences`);

--
-- Index pour la table `contact`
--
ALTER TABLE `contact`
  ADD KEY `fk_contact_id` (`idperson`);

--
-- Index pour la table `educations`
--
ALTER TABLE `educations`
  ADD PRIMARY KEY (`ideducation`);

--
-- Index pour la table `experiences`
--
ALTER TABLE `experiences`
  ADD PRIMARY KEY (`idexperience`);

--
-- Index pour la table `langues`
--
ALTER TABLE `langues`
  ADD PRIMARY KEY (`id_langue`);

--
-- Index pour la table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id_contact`);

--
-- Index pour la table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id_project`),
  ADD UNIQUE KEY `name_project` (`name_project`),
  ADD KEY `fk_project_id` (`idcategory`);

--
-- Index pour la table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id_services`),
  ADD UNIQUE KEY `name_services` (`name_services`);

--
-- Index pour la table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id_testimonial`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD KEY `fk_about_id` (`idperson`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `categoryprojects`
--
ALTER TABLE `categoryprojects`
  MODIFY `idcategory` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `competences`
--
ALTER TABLE `competences`
  MODIFY `idcompetences` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `educations`
--
ALTER TABLE `educations`
  MODIFY `ideducation` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `experiences`
--
ALTER TABLE `experiences`
  MODIFY `idexperience` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `langues`
--
ALTER TABLE `langues`
  MODIFY `id_langue` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `messages`
--
ALTER TABLE `messages`
  MODIFY `id_contact` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `projects`
--
ALTER TABLE `projects`
  MODIFY `id_project` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `services`
--
ALTER TABLE `services`
  MODIFY `id_services` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id_testimonial` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `contact`
--
ALTER TABLE `contact`
  ADD CONSTRAINT `fk_contact_id` FOREIGN KEY (`idperson`) REFERENCES `about` (`idperson`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `fk_project_id` FOREIGN KEY (`idcategory`) REFERENCES `categoryprojects` (`idcategory`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD CONSTRAINT `fk_about_id` FOREIGN KEY (`idperson`) REFERENCES `about` (`idperson`) ON DELETE CASCADE ON UPDATE CASCADE;
--
-- Base de données : `portfolio_kensky`
--
CREATE DATABASE IF NOT EXISTS `portfolio_kensky` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `portfolio_kensky`;

-- --------------------------------------------------------

--
-- Structure de la table `about`
--

CREATE TABLE `about` (
  `idperson` int(11) NOT NULL,
  `nom_complet` varchar(50) DEFAULT NULL,
  `sexe` varchar(100) DEFAULT NULL,
  `nationalite` varchar(100) DEFAULT NULL,
  `metier` varchar(100) DEFAULT NULL,
  `profil` text DEFAULT NULL,
  `url_profil_large` text DEFAULT NULL,
  `url_profil_meduim` text DEFAULT NULL,
  `url_profil_small` text DEFAULT NULL,
  `objectifcarrirere` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `about`
--

INSERT INTO `about` (`idperson`, `nom_complet`, `sexe`, `nationalite`, `metier`, `profil`, `url_profil_large`, `url_profil_meduim`, `url_profil_small`, `objectifcarrirere`) VALUES
(8000, 'Kely Kensky Laguerre', 'Masculin', 'Haitien', 'Informaticien &amp; technicien en affaires', 'Le portfolio ci-dessous présente différents projets, devoirs et conception personnel dans le domaine de l’art et de l’architecture. Ainsi vous verrez \r\ndans les pages suivantes un mélange de style et d’interprétation dépendant à la fois du projet, de son \r\ncontexte réel ou fictif, des atteintes du professeur et \r\naussi des contraintes rencontrées lors de la conception. Sur ce, le portfolio en question présentera des \r\nplans en 2 dimensions, des modélisations 3D, des \r\nmodèles de décorations d’intérieurs, des études sur \r\ncertains projet et pour finir des dessins artistiques et \r\nDAO.', 'img/photoKelyKenskyLaguerrelarge227469.jpg', 'img/photoKelyKenskyLaguerremeduim682746.jpg', 'img/photoKelyKenskyLaguerresmall518056.jpg', 'Concepteur graphique innovant et respectueux des délais, ayant plus de 3 ans d&#039;expérience dans la conception et le développement de matériel de marketing numérique et imprimé centré sur l&#039;utilisateur, du concept initial au livrable final soigné.');

-- --------------------------------------------------------

--
-- Structure de la table `categoryprojects`
--

CREATE TABLE `categoryprojects` (
  `idcategory` int(11) NOT NULL,
  `titre_category` varchar(100) DEFAULT NULL,
  `date_insert_categoryproject` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `categoryprojects`
--

INSERT INTO `categoryprojects` (`idcategory`, `titre_category`, `date_insert_categoryproject`) VALUES
(1, 'Maison', '2022-12-16 13:53:51');

-- --------------------------------------------------------

--
-- Structure de la table `competences`
--

CREATE TABLE `competences` (
  `idcompetences` int(11) NOT NULL,
  `nom_competence` varchar(50) DEFAULT NULL,
  `niveau` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `competences`
--

INSERT INTO `competences` (`idcompetences`, `nom_competence`, `niveau`) VALUES
(6, 'Java', 80),
(7, 'Php', 90),
(8, 'Node.Js', 70),
(9, 'UML', 100),
(10, 'SQL', 90);

-- --------------------------------------------------------

--
-- Structure de la table `contact`
--

CREATE TABLE `contact` (
  `idperson` int(11) NOT NULL,
  `phone` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `facebook` varchar(100) DEFAULT NULL,
  `linkdin` varchar(100) DEFAULT NULL,
  `instagram` varchar(100) DEFAULT NULL,
  `github` text NOT NULL,
  `gmail` text NOT NULL,
  `adressee` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `contact`
--

INSERT INTO `contact` (`idperson`, `phone`, `email`, `facebook`, `linkdin`, `instagram`, `github`, `gmail`, `adressee`) VALUES
(8000, '50938214903', 'info@kellylaguerre.me', 'https://facebook.com', 'https://linkdin.com', 'https://instagram.com/kiki', 'https://discord.com', 'laguerrekelly.k@gmail.com', 'Delmas 33, petite place cazeauImpasse Lincoln#2');

-- --------------------------------------------------------

--
-- Structure de la table `educations`
--

CREATE TABLE `educations` (
  `ideducation` int(11) NOT NULL,
  `nom_education` varchar(100) DEFAULT NULL,
  `intervalle_commencement_education` varchar(50) DEFAULT NULL,
  `intervalle_finissement_education` varchar(50) DEFAULT NULL,
  `etablissement_education` varchar(100) DEFAULT NULL,
  `description_education` varchar(160) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `educations`
--

INSERT INTO `educations` (`ideducation`, `nom_education`, `intervalle_commencement_education`, `intervalle_finissement_education`, `etablissement_education`, `description_education`) VALUES
(1, 'Inforrmatique', '2022-02', 'à nos jours', 'unasmoh', 'ca c&#039;est un formation'),
(3, 'Maison de la chalade', '2022-01', '2022-11', 'notre dame', 'je vais bien');

-- --------------------------------------------------------

--
-- Structure de la table `experiences`
--

CREATE TABLE `experiences` (
  `idexperience` int(11) NOT NULL,
  `titre_experience` varchar(50) DEFAULT NULL,
  `intervalle_commencement_experience` varchar(50) DEFAULT NULL,
  `intervalle_finissement_experience` varchar(50) DEFAULT NULL,
  `etablissement_experience` varchar(100) DEFAULT NULL,
  `description_experience` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `experiences`
--

INSERT INTO `experiences` (`idexperience`, `titre_experience`, `intervalle_commencement_experience`, `intervalle_finissement_experience`, `etablissement_experience`, `description_experience`) VALUES
(2, 'Designer', '2022-06', 'à nos jours', 'Studio Mappa', '<ul><li>le lala&nbsp;</li><li>lade jjf</li></ul>');

-- --------------------------------------------------------

--
-- Structure de la table `langues`
--

CREATE TABLE `langues` (
  `id_langue` int(11) NOT NULL,
  `langue` varchar(30) DEFAULT NULL,
  `statut` smallint(6) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `langues`
--

INSERT INTO `langues` (`id_langue`, `langue`, `statut`) VALUES
(1, 'Français', 1),
(2, 'Anglais', 1),
(3, 'Espagnol', 0),
(4, 'Portugais', 0),
(5, 'Allemand', 0),
(6, 'Russe', 0),
(7, 'Créole', 1);

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

CREATE TABLE `messages` (
  `id_contact` int(11) NOT NULL,
  `name_contact` varchar(50) DEFAULT NULL,
  `email_contact` varchar(80) DEFAULT NULL,
  `subject_contact` varchar(80) DEFAULT NULL,
  `message_contact` varchar(300) DEFAULT NULL,
  `date_contact` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `projects`
--

CREATE TABLE `projects` (
  `id_project` int(11) NOT NULL,
  `idcategory` int(11) NOT NULL,
  `name_project` varchar(100) DEFAULT NULL,
  `client_project` varchar(100) DEFAULT NULL,
  `lien_project` text DEFAULT NULL,
  `libelle_project` text DEFAULT NULL,
  `imgproject` text DEFAULT NULL,
  `imgproject1` text NOT NULL,
  `imgproject2` text NOT NULL,
  `date_creation_project` datetime DEFAULT NULL,
  `date_insert_project` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `projects`
--

INSERT INTO `projects` (`id_project`, `idcategory`, `name_project`, `client_project`, `lien_project`, `libelle_project`, `imgproject`, `imgproject1`, `imgproject2`, `date_creation_project`, `date_insert_project`) VALUES
(8, 1, 'la maison forr', 'kolalol', 'https://facebook.com', 'k  jjj d djdjd djdjd djdjdjd djdjdjd djdjjd djdjdjd djdjdjd djd djdjdd', 'img/Image1lamaisonforr227773.jpg', 'img/Image2lamaisonforr843533.jpg', 'img/Image3lamaisonforr892741.jpg', '2023-01-19 00:00:00', '2023-01-22 23:48:54'),
(9, 1, 'Maison decoratif', 'kolalol', 'https://facebook.com', 'krkr rrj rrjjrjrjr rjrrjrjr jrjjr rr  rrjrjjr', 'img/Image1Maisondecoratif370183.jpg', 'img/Image2Maisondecoratif140864.jpg', 'img/Image3Maisondecoratif487741.jpg', '2023-01-02 00:00:00', '2023-01-22 23:53:12'),
(10, 1, 'la maison de rara', NULL, NULL, 'kk kdkdk ddsdkdkdd dkkdd', 'img/Image1lamaisonderara177252.jpg', 'img/Image2lamaisonderara509285.jpg', 'img/Image3lamaisonderara522046.jpg', '2023-01-11 00:00:00', '2023-01-22 23:54:00');

-- --------------------------------------------------------

--
-- Structure de la table `services`
--

CREATE TABLE `services` (
  `id_services` int(11) NOT NULL,
  `name_services` varchar(40) DEFAULT NULL,
  `description_service` text DEFAULT NULL,
  `date_insert_service` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `services`
--

INSERT INTO `services` (`id_services`, `name_services`, `description_service`, `date_insert_service`) VALUES
(1, 'decoration', 'tres belle les decosol tres belle les decosol tres belle les decosol tres belle les decosol tres belle les decosol tres belle les decosol tres belle les decosol tres belle les decosol', '2022-12-16 22:42:25');

-- --------------------------------------------------------

--
-- Structure de la table `testimonials`
--

CREATE TABLE `testimonials` (
  `id_testimonial` int(11) NOT NULL,
  `name_company` varchar(100) DEFAULT NULL,
  `name_responsable` varchar(100) DEFAULT NULL,
  `descriptions_tetstimonial` varchar(300) DEFAULT NULL,
  `url_image_company` text DEFAULT NULL,
  `date_insertion` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `testimonials`
--

INSERT INTO `testimonials` (`id_testimonial`, `name_company`, `name_responsable`, `descriptions_tetstimonial`, `url_image_company`, `date_insertion`) VALUES
(3, 'Entrepreneur', 'Kiki De', 'Enim nisi quem export duis labore cillum quae magna enim sint quorum nulla quem veniam duis minim tempor labore quem eram duis noster aute amet eram fore quis sint minim.', 'img/temoignageEntrepreneur692902.jpg', '2023-01-30 08:00:47'),
(4, 'Gestionnaire', 'Widney', 'Export tempor illum tamen malis malis eram quae irure esse labore quem cillum quid cillum eram malis quorum velit fore eram velit sunt aliqua noster fugiat irure amet legam anim culpa.', 'img/temoignageGestionnaire637714.jpg', '2023-01-30 08:01:22'),
(5, 'Unasmoh', 'Kelly', 'Magnam dolores commodi suscipit. Necessitatibus eius consequatur ex aliquid fuga eum quidem. Sit sint consectetur velit. Quisquam quos quisquam cupiditate. Et nemo qui impedit suscipit alias ea. Quia fugiat sit in iste officiis commodi quidem hic quas.', 'img/temoignageUnasmoh593459.jpg', '2023-01-30 08:03:05');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `idperson` int(11) NOT NULL,
  `username_person` varchar(30) DEFAULT NULL,
  `password_person` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`idperson`, `username_person`, `password_person`) VALUES
(8000, 'Kiki40', '$2y$10$sJe77cC8yW1lQWku4eZhou3ofG5vNaOtbYssKQQr8LqLp2btn8Qti');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`idperson`);

--
-- Index pour la table `categoryprojects`
--
ALTER TABLE `categoryprojects`
  ADD PRIMARY KEY (`idcategory`),
  ADD UNIQUE KEY `titre_category` (`titre_category`);

--
-- Index pour la table `competences`
--
ALTER TABLE `competences`
  ADD PRIMARY KEY (`idcompetences`);

--
-- Index pour la table `contact`
--
ALTER TABLE `contact`
  ADD KEY `fk_contact_id` (`idperson`);

--
-- Index pour la table `educations`
--
ALTER TABLE `educations`
  ADD PRIMARY KEY (`ideducation`);

--
-- Index pour la table `experiences`
--
ALTER TABLE `experiences`
  ADD PRIMARY KEY (`idexperience`);

--
-- Index pour la table `langues`
--
ALTER TABLE `langues`
  ADD PRIMARY KEY (`id_langue`);

--
-- Index pour la table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id_contact`);

--
-- Index pour la table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id_project`),
  ADD UNIQUE KEY `name_project` (`name_project`),
  ADD KEY `fk_project_id` (`idcategory`);

--
-- Index pour la table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id_services`),
  ADD UNIQUE KEY `name_services` (`name_services`);

--
-- Index pour la table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id_testimonial`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD KEY `fk_about_id` (`idperson`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `categoryprojects`
--
ALTER TABLE `categoryprojects`
  MODIFY `idcategory` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `competences`
--
ALTER TABLE `competences`
  MODIFY `idcompetences` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `educations`
--
ALTER TABLE `educations`
  MODIFY `ideducation` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `experiences`
--
ALTER TABLE `experiences`
  MODIFY `idexperience` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `langues`
--
ALTER TABLE `langues`
  MODIFY `id_langue` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `messages`
--
ALTER TABLE `messages`
  MODIFY `id_contact` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `projects`
--
ALTER TABLE `projects`
  MODIFY `id_project` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `services`
--
ALTER TABLE `services`
  MODIFY `id_services` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id_testimonial` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `contact`
--
ALTER TABLE `contact`
  ADD CONSTRAINT `fk_contact_id` FOREIGN KEY (`idperson`) REFERENCES `about` (`idperson`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `fk_project_id` FOREIGN KEY (`idcategory`) REFERENCES `categoryprojects` (`idcategory`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD CONSTRAINT `fk_about_id` FOREIGN KEY (`idperson`) REFERENCES `about` (`idperson`) ON DELETE CASCADE ON UPDATE CASCADE;
--
-- Base de données : `school_db`
--
CREATE DATABASE IF NOT EXISTS `school_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `school_db`;

-- --------------------------------------------------------

--
-- Structure de la table `answered_tests`
--

CREATE TABLE `answered_tests` (
  `id` bigint(20) NOT NULL,
  `user_id` varchar(60) NOT NULL,
  `test_id` varchar(60) NOT NULL,
  `submitted` tinyint(1) NOT NULL DEFAULT 0,
  `submitted_date` datetime DEFAULT NULL,
  `marked` tinyint(1) NOT NULL DEFAULT 0,
  `marked_by` varchar(60) DEFAULT NULL,
  `marked_date` datetime DEFAULT NULL,
  `score` tinyint(3) NOT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `answered_tests`
--

INSERT INTO `answered_tests` (`id`, `user_id`, `test_id`, `submitted`, `submitted_date`, `marked`, `marked_by`, `marked_date`, `score`, `date`) VALUES
(1, 'guy.dude', 'V7CYsLnUdFHihrKfu7l3BFp0Un0KqJ5tWGeBtqyVZoFotTAWallpUABQXSow', 1, '2021-10-25 22:13:04', 1, 'vibe.peters', '2021-10-20 20:26:01', 50, '2021-10-09 11:02:49'),
(2, 'guy.dude', 'tYsz2AbcrLlx8koaNxpk6acmWQR9Rzuy4PNIWNi2W0iD3m48PKr4EbhgHpD9', 1, '2021-10-25 11:36:53', 1, 'vibe.peters', '2021-10-25 12:09:25', 67, '2021-10-25 11:35:51'),
(3, 'jane.mandawa', 'tYsz2AbcrLlx8koaNxpk6acmWQR9Rzuy4PNIWNi2W0iD3m48PKr4EbhgHpD9', 1, '2021-10-25 12:49:21', 1, 'vibe.peters', '2021-10-25 12:50:48', 100, '2021-10-25 12:49:13'),
(4, 'jane.mandawa', 'f4cYnDsCMZiAk2pffQ7GcExrSYmN5FvEqBO1KDVudOHlSKo3IWyrubziRQWy', 1, '2021-11-02 20:16:53', 0, NULL, NULL, 0, '2021-11-02 20:16:18'),
(5, 'guy.dude', 'f4cYnDsCMZiAk2pffQ7GcExrSYmN5FvEqBO1KDVudOHlSKo3IWyrubziRQWy', 1, '2021-11-02 20:17:51', 1, 'vibe.peters', '2021-11-04 13:20:29', 80, '2021-11-02 20:17:23'),
(6, 'female.banda', 'Xa7onu8jPGMnBJHu7dTYnYKIqIHx5UWMHnGZskxsDTbYRMOHf76Lgi8dvx68', 1, '2021-11-22 11:38:24', 1, 'man.human', '2021-11-22 11:41:53', 50, '2021-11-22 11:37:30'),
(7, 'student.banda', 'Xa7onu8jPGMnBJHu7dTYnYKIqIHx5UWMHnGZskxsDTbYRMOHf76Lgi8dvx68', 1, '2021-11-22 11:39:40', 1, 'man.human', '2021-11-22 11:41:22', 100, '2021-11-22 11:39:17');

-- --------------------------------------------------------

--
-- Structure de la table `answers`
--

CREATE TABLE `answers` (
  `id` bigint(20) NOT NULL,
  `user_id` varchar(60) NOT NULL,
  `test_id` varchar(60) NOT NULL,
  `question_id` int(11) NOT NULL,
  `answer` text DEFAULT NULL,
  `date` datetime NOT NULL,
  `answer_mark` tinyint(1) NOT NULL DEFAULT 0,
  `answer_comment` varchar(1024) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `answers`
--

INSERT INTO `answers` (`id`, `user_id`, `test_id`, `question_id`, `answer`, `date`, `answer_mark`, `answer_comment`) VALUES
(1, 'guy.dude', 'V7CYsLnUdFHihrKfu7l3BFp0Un0KqJ5tWGeBtqyVZoFotTAWallpUABQXSow', 1, 'photothynthesis', '2021-10-03 18:15:53', 1, ''),
(2, 'guy.dude', 'V7CYsLnUdFHihrKfu7l3BFp0Un0KqJ5tWGeBtqyVZoFotTAWallpUABQXSow', 2, '1964', '2021-10-03 18:15:53', 2, ''),
(3, 'guy.dude', 'V7CYsLnUdFHihrKfu7l3BFp0Un0KqJ5tWGeBtqyVZoFotTAWallpUABQXSow', 4, 'here is another answer', '2021-10-03 18:15:53', 1, ''),
(4, 'guy.dude', 'V7CYsLnUdFHihrKfu7l3BFp0Un0KqJ5tWGeBtqyVZoFotTAWallpUABQXSow', 5, '2 point answer', '2021-10-03 18:15:54', 1, ''),
(5, 'guy.dude', 'V7CYsLnUdFHihrKfu7l3BFp0Un0KqJ5tWGeBtqyVZoFotTAWallpUABQXSow', 6, 'an answer', '2021-10-03 18:15:54', 2, ''),
(6, 'guy.dude', 'V7CYsLnUdFHihrKfu7l3BFp0Un0KqJ5tWGeBtqyVZoFotTAWallpUABQXSow', 7, 'another answer', '2021-10-03 18:15:54', 2, ''),
(7, 'guy.dude', 'V7CYsLnUdFHihrKfu7l3BFp0Un0KqJ5tWGeBtqyVZoFotTAWallpUABQXSow', 8, 'another answer', '2021-10-03 18:15:54', 2, ''),
(8, 'guy.dude', 'V7CYsLnUdFHihrKfu7l3BFp0Un0KqJ5tWGeBtqyVZoFotTAWallpUABQXSow', 9, 'B', '2021-10-05 20:12:12', 1, ''),
(9, 'guy.dude', 'tYsz2AbcrLlx8koaNxpk6acmWQR9Rzuy4PNIWNi2W0iD3m48PKr4EbhgHpD9', 10, '4', '2021-10-25 11:35:51', 1, ''),
(10, 'guy.dude', 'tYsz2AbcrLlx8koaNxpk6acmWQR9Rzuy4PNIWNi2W0iD3m48PKr4EbhgHpD9', 11, 'green', '2021-10-25 11:35:52', 2, ''),
(11, 'guy.dude', 'tYsz2AbcrLlx8koaNxpk6acmWQR9Rzuy4PNIWNi2W0iD3m48PKr4EbhgHpD9', 12, 'A', '2021-10-25 11:35:52', 1, ''),
(12, 'jane.mandawa', 'tYsz2AbcrLlx8koaNxpk6acmWQR9Rzuy4PNIWNi2W0iD3m48PKr4EbhgHpD9', 10, '4', '2021-10-25 12:49:13', 1, ''),
(13, 'jane.mandawa', 'tYsz2AbcrLlx8koaNxpk6acmWQR9Rzuy4PNIWNi2W0iD3m48PKr4EbhgHpD9', 11, 'red', '2021-10-25 12:49:13', 1, ''),
(14, 'jane.mandawa', 'tYsz2AbcrLlx8koaNxpk6acmWQR9Rzuy4PNIWNi2W0iD3m48PKr4EbhgHpD9', 12, 'A', '2021-10-25 12:49:13', 1, ''),
(15, 'jane.mandawa', 'f4cYnDsCMZiAk2pffQ7GcExrSYmN5FvEqBO1KDVudOHlSKo3IWyrubziRQWy', 13, 'B', '2021-11-02 20:16:19', 0, ''),
(16, 'jane.mandawa', 'f4cYnDsCMZiAk2pffQ7GcExrSYmN5FvEqBO1KDVudOHlSKo3IWyrubziRQWy', 14, 'B', '2021-11-02 20:16:19', 0, ''),
(17, 'jane.mandawa', 'f4cYnDsCMZiAk2pffQ7GcExrSYmN5FvEqBO1KDVudOHlSKo3IWyrubziRQWy', 15, 'NO', '2021-11-02 20:16:19', 0, ''),
(18, 'jane.mandawa', 'f4cYnDsCMZiAk2pffQ7GcExrSYmN5FvEqBO1KDVudOHlSKo3IWyrubziRQWy', 16, 'it produces rain', '2021-11-02 20:16:40', 0, ''),
(19, 'jane.mandawa', 'f4cYnDsCMZiAk2pffQ7GcExrSYmN5FvEqBO1KDVudOHlSKo3IWyrubziRQWy', 17, 'NO', '2021-11-02 20:16:40', 0, ''),
(20, 'guy.dude', 'f4cYnDsCMZiAk2pffQ7GcExrSYmN5FvEqBO1KDVudOHlSKo3IWyrubziRQWy', 13, 'B', '2021-11-02 20:17:23', 1, ''),
(21, 'guy.dude', 'f4cYnDsCMZiAk2pffQ7GcExrSYmN5FvEqBO1KDVudOHlSKo3IWyrubziRQWy', 14, 'C', '2021-11-02 20:17:24', 1, ''),
(22, 'guy.dude', 'f4cYnDsCMZiAk2pffQ7GcExrSYmN5FvEqBO1KDVudOHlSKo3IWyrubziRQWy', 15, 'no', '2021-11-02 20:17:24', 1, ''),
(23, 'guy.dude', 'f4cYnDsCMZiAk2pffQ7GcExrSYmN5FvEqBO1KDVudOHlSKo3IWyrubziRQWy', 16, 'rain cycle', '2021-11-02 20:17:46', 2, ''),
(24, 'guy.dude', 'f4cYnDsCMZiAk2pffQ7GcExrSYmN5FvEqBO1KDVudOHlSKo3IWyrubziRQWy', 17, 'Yes', '2021-11-02 20:17:46', 1, ''),
(25, 'female.banda', 'Xa7onu8jPGMnBJHu7dTYnYKIqIHx5UWMHnGZskxsDTbYRMOHf76Lgi8dvx68', 18, 'electricity', '2021-11-22 11:37:30', 1, ''),
(26, 'female.banda', 'Xa7onu8jPGMnBJHu7dTYnYKIqIHx5UWMHnGZskxsDTbYRMOHf76Lgi8dvx68', 19, 'omo', '2021-11-22 11:37:31', 1, ''),
(27, 'female.banda', 'Xa7onu8jPGMnBJHu7dTYnYKIqIHx5UWMHnGZskxsDTbYRMOHf76Lgi8dvx68', 20, 'C', '2021-11-22 11:37:51', 2, ''),
(28, 'female.banda', 'Xa7onu8jPGMnBJHu7dTYnYKIqIHx5UWMHnGZskxsDTbYRMOHf76Lgi8dvx68', 21, 'photosynthesis is how we take photos', '2021-11-22 11:38:11', 2, ''),
(29, 'student.banda', 'Xa7onu8jPGMnBJHu7dTYnYKIqIHx5UWMHnGZskxsDTbYRMOHf76Lgi8dvx68', 18, 'electricity', '2021-11-22 11:39:17', 1, ''),
(30, 'student.banda', 'Xa7onu8jPGMnBJHu7dTYnYKIqIHx5UWMHnGZskxsDTbYRMOHf76Lgi8dvx68', 19, 'omo', '2021-11-22 11:39:17', 1, ''),
(31, 'student.banda', 'Xa7onu8jPGMnBJHu7dTYnYKIqIHx5UWMHnGZskxsDTbYRMOHf76Lgi8dvx68', 20, 'A', '2021-11-22 11:39:18', 1, ''),
(32, 'student.banda', 'Xa7onu8jPGMnBJHu7dTYnYKIqIHx5UWMHnGZskxsDTbYRMOHf76Lgi8dvx68', 21, 'its the way plants make food', '2021-11-22 11:39:36', 1, '');

-- --------------------------------------------------------

--
-- Structure de la table `classes`
--

CREATE TABLE `classes` (
  `id` int(11) NOT NULL,
  `class` varchar(30) NOT NULL,
  `user_id` varchar(60) NOT NULL,
  `school_id` varchar(60) NOT NULL,
  `class_id` varchar(60) NOT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `classes`
--

INSERT INTO `classes` (`id`, `class`, `user_id`, `school_id`, `class_id`, `date`) VALUES
(1, 'first class', 'eathorne.banda', '0PbzcOAALCLUytlGxNog9R3ZaG5rpvjeleQ3UHSWE81m00vLyqNGBEgK4waH', 'rbepYJscJY4upWdiQXFLmzHUKSFXJNZW9JVnNCbKmILz0k78KNDf2keiMU4C', '2018-08-18 17:14:19'),
(3, 'second class', 'eathorne.banda', '0PbzcOAALCLUytlGxNog9R3ZaG5rpvjeleQ3UHSWE81m00vLyqNGBEgK4waH', 'xrP2mcCVRukT3OsZaSQBddZB0D3xstpAoN0EznlTbJgTcLGBoLRRxjM7usEo', '2021-08-21 17:48:40'),
(4, 'General knowledge class', 'vibe.peters', '0PbzcOAALCLUytlGxNog9R3ZaG5rpvjeleQ3UHSWE81m00vLyqNGBEgK4waH', 'TwgTVOe0x9xC7hX9K2M8EVa8dwFR5O9mvC6gOhSvcVz3C9gJ3CKndyKQXmmh', '2021-10-25 10:51:39'),
(6, 'biology class', 'man.human', 'fOSajPRUvctvF1lqBXEkVfGtX3FKdjGS5DEoRRThJQc5XcM51u4TZV3Eo2br', 'wOkGTBbzBDEnswCI7jpzoWf7alU2bNPHmVXRSXCZwcjBTDHa1QnAMIFxjxjV', '2021-11-22 11:22:32');

-- --------------------------------------------------------

--
-- Structure de la table `class_lecturers`
--

CREATE TABLE `class_lecturers` (
  `id` int(11) NOT NULL,
  `user_id` varchar(60) NOT NULL,
  `class_id` varchar(60) NOT NULL,
  `disabled` tinyint(1) NOT NULL,
  `date` datetime NOT NULL,
  `school_id` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `class_lecturers`
--

INSERT INTO `class_lecturers` (`id`, `user_id`, `class_id`, `disabled`, `date`, `school_id`) VALUES
(1, 'vibe.peters', 'xrP2mcCVRukT3OsZaSQBddZB0D3xstpAoN0EznlTbJgTcLGBoLRRxjM7usEo', 0, '2021-09-04 12:57:35', '0PbzcOAALCLUytlGxNog9R3ZaG5rpvjeleQ3UHSWE81m00vLyqNGBEgK4waH'),
(2, 'vibe.peters', 'TwgTVOe0x9xC7hX9K2M8EVa8dwFR5O9mvC6gOhSvcVz3C9gJ3CKndyKQXmmh', 0, '2021-10-25 11:10:02', '0PbzcOAALCLUytlGxNog9R3ZaG5rpvjeleQ3UHSWE81m00vLyqNGBEgK4waH'),
(3, 'man.human', 'wOkGTBbzBDEnswCI7jpzoWf7alU2bNPHmVXRSXCZwcjBTDHa1QnAMIFxjxjV', 0, '2021-11-22 11:23:01', 'fOSajPRUvctvF1lqBXEkVfGtX3FKdjGS5DEoRRThJQc5XcM51u4TZV3Eo2br');

-- --------------------------------------------------------

--
-- Structure de la table `class_students`
--

CREATE TABLE `class_students` (
  `id` int(11) NOT NULL,
  `user_id` varchar(60) NOT NULL,
  `class_id` varchar(60) NOT NULL,
  `disabled` tinyint(1) NOT NULL,
  `date` datetime NOT NULL,
  `school_id` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `class_students`
--

INSERT INTO `class_students` (`id`, `user_id`, `class_id`, `disabled`, `date`, `school_id`) VALUES
(1, 'maria.jonnes', 'xrP2mcCVRukT3OsZaSQBddZB0D3xstpAoN0EznlTbJgTcLGBoLRRxjM7usEo', 0, '2021-08-27 11:20:52', '0PbzcOAALCLUytlGxNog9R3ZaG5rpvjeleQ3UHSWE81m00vLyqNGBEgK4waH'),
(3, 'guy.dude', 'xrP2mcCVRukT3OsZaSQBddZB0D3xstpAoN0EznlTbJgTcLGBoLRRxjM7usEo', 0, '2021-08-27 11:22:05', '0PbzcOAALCLUytlGxNog9R3ZaG5rpvjeleQ3UHSWE81m00vLyqNGBEgK4waH'),
(4, 'bob.marley', 'xrP2mcCVRukT3OsZaSQBddZB0D3xstpAoN0EznlTbJgTcLGBoLRRxjM7usEo', 0, '2021-08-27 11:26:47', '0PbzcOAALCLUytlGxNog9R3ZaG5rpvjeleQ3UHSWE81m00vLyqNGBEgK4waH'),
(6, 'guy.dude', 'TwgTVOe0x9xC7hX9K2M8EVa8dwFR5O9mvC6gOhSvcVz3C9gJ3CKndyKQXmmh', 0, '2021-10-25 11:16:05', '0PbzcOAALCLUytlGxNog9R3ZaG5rpvjeleQ3UHSWE81m00vLyqNGBEgK4waH'),
(7, 'jane.mandawa', 'TwgTVOe0x9xC7hX9K2M8EVa8dwFR5O9mvC6gOhSvcVz3C9gJ3CKndyKQXmmh', 0, '2021-10-25 11:16:12', '0PbzcOAALCLUytlGxNog9R3ZaG5rpvjeleQ3UHSWE81m00vLyqNGBEgK4waH'),
(8, 'female.banda', 'wOkGTBbzBDEnswCI7jpzoWf7alU2bNPHmVXRSXCZwcjBTDHa1QnAMIFxjxjV', 0, '2021-11-22 11:24:28', 'fOSajPRUvctvF1lqBXEkVfGtX3FKdjGS5DEoRRThJQc5XcM51u4TZV3Eo2br'),
(9, 'student.banda', 'wOkGTBbzBDEnswCI7jpzoWf7alU2bNPHmVXRSXCZwcjBTDHa1QnAMIFxjxjV', 0, '2021-11-22 11:24:44', 'fOSajPRUvctvF1lqBXEkVfGtX3FKdjGS5DEoRRThJQc5XcM51u4TZV3Eo2br');

-- --------------------------------------------------------

--
-- Structure de la table `class_tests`
--

CREATE TABLE `class_tests` (
  `id` int(11) NOT NULL,
  `user_id` varchar(60) NOT NULL,
  `class_id` varchar(60) NOT NULL,
  `disabled` tinyint(1) NOT NULL,
  `test` varchar(100) NOT NULL,
  `test_id` varchar(60) NOT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `schools`
--

CREATE TABLE `schools` (
  `id` int(11) NOT NULL,
  `school` varchar(30) NOT NULL,
  `school_id` varchar(60) NOT NULL,
  `date` datetime NOT NULL,
  `user_id` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `schools`
--

INSERT INTO `schools` (`id`, `school`, `school_id`, `date`, `user_id`) VALUES
(1, 'Gonda', '0PbzcOAALCLUytlGxNog9R3ZaG5rpvjeleQ3UHSWE81m00vLyqNGBEgK4waH', '2021-08-15 17:07:43', 'eathorne.banda'),
(3, 'Anoya', 'B89uW4lhacD4g1vA7UN5R9juDkBirvpcKXJ01U7zkvWoJHgyslizf98lf0s8', '2021-08-15 18:00:52', 'eathorne.banda'),
(4, 'New school', 'fOSajPRUvctvF1lqBXEkVfGtX3FKdjGS5DEoRRThJQc5XcM51u4TZV3Eo2br', '2021-11-22 11:12:02', 'eathorne.banda');

-- --------------------------------------------------------

--
-- Structure de la table `tests`
--

CREATE TABLE `tests` (
  `id` int(11) NOT NULL,
  `test_id` varchar(60) NOT NULL,
  `class_id` varchar(60) NOT NULL,
  `school_id` varchar(60) NOT NULL,
  `user_id` varchar(60) NOT NULL,
  `test` varchar(100) NOT NULL,
  `description` varchar(2048) NOT NULL,
  `date` datetime NOT NULL,
  `disabled` tinyint(1) NOT NULL DEFAULT 1,
  `editable` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `tests`
--

INSERT INTO `tests` (`id`, `test_id`, `class_id`, `school_id`, `user_id`, `test`, `description`, `date`, `disabled`, `editable`) VALUES
(1, 'V7CYsLnUdFHihrKfu7l3BFp0Un0KqJ5tWGeBtqyVZoFotTAWallpUABQXSow', 'xrP2mcCVRukT3OsZaSQBddZB0D3xstpAoN0EznlTbJgTcLGBoLRRxjM7usEo', '0PbzcOAALCLUytlGxNog9R3ZaG5rpvjeleQ3UHSWE81m00vLyqNGBEgK4waH', 'eathorne.banda', 'my first test', 'a description for my first test', '2021-09-11 20:59:35', 1, 0),
(4, 'PUGkgycdsNujSXwZZ7vUuIxCsSCAzgvR8D0R8UfzfMcG1yTFoFlSVOaBZWKv', 'xrP2mcCVRukT3OsZaSQBddZB0D3xstpAoN0EznlTbJgTcLGBoLRRxjM7usEo', '0PbzcOAALCLUytlGxNog9R3ZaG5rpvjeleQ3UHSWE81m00vLyqNGBEgK4waH', 'eathorne.banda', 'a second test', 'description for a second test just to see what happens', '2021-09-25 19:49:10', 0, 0),
(5, 'tYsz2AbcrLlx8koaNxpk6acmWQR9Rzuy4PNIWNi2W0iD3m48PKr4EbhgHpD9', 'TwgTVOe0x9xC7hX9K2M8EVa8dwFR5O9mvC6gOhSvcVz3C9gJ3CKndyKQXmmh', '0PbzcOAALCLUytlGxNog9R3ZaG5rpvjeleQ3UHSWE81m00vLyqNGBEgK4waH', 'vibe.peters', 'End of term grade 7', 'this is the end of term test for all grade 7s', '2021-10-25 11:16:47', 0, 0),
(6, 'f4cYnDsCMZiAk2pffQ7GcExrSYmN5FvEqBO1KDVudOHlSKo3IWyrubziRQWy', 'TwgTVOe0x9xC7hX9K2M8EVa8dwFR5O9mvC6gOhSvcVz3C9gJ3CKndyKQXmmh', '0PbzcOAALCLUytlGxNog9R3ZaG5rpvjeleQ3UHSWE81m00vLyqNGBEgK4waH', 'vibe.peters', 'Math test', 'grade 7 test in math', '2021-11-02 20:07:32', 0, 0),
(7, 'Xa7onu8jPGMnBJHu7dTYnYKIqIHx5UWMHnGZskxsDTbYRMOHf76Lgi8dvx68', 'wOkGTBbzBDEnswCI7jpzoWf7alU2bNPHmVXRSXCZwcjBTDHa1QnAMIFxjxjV', 'fOSajPRUvctvF1lqBXEkVfGtX3FKdjGS5DEoRRThJQc5XcM51u4TZV3Eo2br', 'man.human', 'end of 2021 test', 'some test description', '2021-11-22 11:25:14', 0, 0);

-- --------------------------------------------------------

--
-- Structure de la table `test_questions`
--

CREATE TABLE `test_questions` (
  `id` int(11) NOT NULL,
  `test_id` varchar(60) NOT NULL,
  `question` text NOT NULL,
  `comment` varchar(1024) NOT NULL,
  `image` varchar(500) DEFAULT NULL,
  `question_type` varchar(10) NOT NULL,
  `correct_answer` text DEFAULT NULL,
  `choices` text DEFAULT NULL,
  `date` datetime NOT NULL,
  `user_id` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `test_questions`
--

INSERT INTO `test_questions` (`id`, `test_id`, `question`, `comment`, `image`, `question_type`, `correct_answer`, `choices`, `date`, `user_id`) VALUES
(1, 'V7CYsLnUdFHihrKfu7l3BFp0Un0KqJ5tWGeBtqyVZoFotTAWallpUABQXSow', 'what is the process by which plants make energy from sunlight', '', NULL, 'subjective', NULL, NULL, '2021-09-16 19:12:39', 'eathorne.banda'),
(2, 'V7CYsLnUdFHihrKfu7l3BFp0Un0KqJ5tWGeBtqyVZoFotTAWallpUABQXSow', 'which year did Zambia get independence?', '', NULL, 'subjective', NULL, NULL, '2021-09-16 19:13:16', 'eathorne.banda'),
(4, 'V7CYsLnUdFHihrKfu7l3BFp0Un0KqJ5tWGeBtqyVZoFotTAWallpUABQXSow', 'here is another question with a comment', 'this question is worth 1 point', NULL, 'subjective', NULL, NULL, '2021-09-17 20:09:59', 'eathorne.banda'),
(5, 'V7CYsLnUdFHihrKfu7l3BFp0Un0KqJ5tWGeBtqyVZoFotTAWallpUABQXSow', 'a new question with an image', '2 points', NULL, 'subjective', NULL, NULL, '2021-09-17 20:17:42', 'eathorne.banda'),
(6, 'V7CYsLnUdFHihrKfu7l3BFp0Un0KqJ5tWGeBtqyVZoFotTAWallpUABQXSow', 'a test question with an image', 'a comment', 'uploads/1632059903_puzzles-quiz-7.png', 'subjective', NULL, NULL, '2021-09-17 20:26:50', 'eathorne.banda'),
(7, 'V7CYsLnUdFHihrKfu7l3BFp0Un0KqJ5tWGeBtqyVZoFotTAWallpUABQXSow', 'this is an objective question, which means it has a specific answer', '2 points', NULL, 'objective', 'an answer', NULL, '2021-09-19 14:48:50', 'eathorne.banda'),
(8, 'V7CYsLnUdFHihrKfu7l3BFp0Un0KqJ5tWGeBtqyVZoFotTAWallpUABQXSow', 'another objective question', '', NULL, 'objective', 'home', NULL, '2021-09-19 14:53:15', 'eathorne.banda'),
(9, 'V7CYsLnUdFHihrKfu7l3BFp0Un0KqJ5tWGeBtqyVZoFotTAWallpUABQXSow', 'what are young goats called?', 'this question is worth 1 point', NULL, 'multiple', 'B', '{\"A\":\"chidren\",\"B\":\"kids\",\"C\":\"monsters\"}', '2021-09-19 18:16:14', 'eathorne.banda'),
(10, 'tYsz2AbcrLlx8koaNxpk6acmWQR9Rzuy4PNIWNi2W0iD3m48PKr4EbhgHpD9', 'what is 2+2', '1 point', NULL, 'objective', '4', NULL, '2021-10-25 11:19:42', 'vibe.peters'),
(11, 'tYsz2AbcrLlx8koaNxpk6acmWQR9Rzuy4PNIWNi2W0iD3m48PKr4EbhgHpD9', 'what was john\'s favorite color', '2 points', NULL, 'subjective', NULL, NULL, '2021-10-25 11:20:30', 'vibe.peters'),
(12, 'tYsz2AbcrLlx8koaNxpk6acmWQR9Rzuy4PNIWNi2W0iD3m48PKr4EbhgHpD9', 'what is a young lion called', '', NULL, 'multiple', 'A', '{\"A\":\"Cub\",\"B\":\"Kid\",\"C\":\"Baby\"}', '2021-10-25 11:21:28', 'vibe.peters'),
(13, 'f4cYnDsCMZiAk2pffQ7GcExrSYmN5FvEqBO1KDVudOHlSKo3IWyrubziRQWy', 'what is 5 x 6', '', NULL, 'multiple', 'B', '{\"A\":\"12\",\"B\":\"30\"}', '2021-11-02 20:08:51', 'vibe.peters'),
(14, 'f4cYnDsCMZiAk2pffQ7GcExrSYmN5FvEqBO1KDVudOHlSKo3IWyrubziRQWy', 'what is 20 x 30', '', NULL, 'multiple', 'C', '{\"A\":\"100\",\"B\":\"300\",\"C\":\"600\"}', '2021-11-02 20:09:30', 'vibe.peters'),
(15, 'f4cYnDsCMZiAk2pffQ7GcExrSYmN5FvEqBO1KDVudOHlSKo3IWyrubziRQWy', 'can chickens fly?', '', NULL, 'objective', 'no', NULL, '2021-11-02 20:10:03', 'vibe.peters'),
(16, 'f4cYnDsCMZiAk2pffQ7GcExrSYmN5FvEqBO1KDVudOHlSKo3IWyrubziRQWy', 'explain the rain cycle', '', NULL, 'subjective', NULL, NULL, '2021-11-02 20:10:33', 'vibe.peters'),
(17, 'f4cYnDsCMZiAk2pffQ7GcExrSYmN5FvEqBO1KDVudOHlSKo3IWyrubziRQWy', 'is the sun a star?', '', NULL, 'objective', 'yes', NULL, '2021-11-02 20:11:00', 'vibe.peters'),
(18, 'Xa7onu8jPGMnBJHu7dTYnYKIqIHx5UWMHnGZskxsDTbYRMOHf76Lgi8dvx68', 'what do we use to light bulbs', '', NULL, 'objective', 'electricity', NULL, '2021-11-22 11:27:10', 'man.human'),
(19, 'Xa7onu8jPGMnBJHu7dTYnYKIqIHx5UWMHnGZskxsDTbYRMOHf76Lgi8dvx68', 'what product is this?', '', 'uploads/1637576863_20.jpg', 'objective', 'omo', NULL, '2021-11-22 11:27:43', 'man.human'),
(20, 'Xa7onu8jPGMnBJHu7dTYnYKIqIHx5UWMHnGZskxsDTbYRMOHf76Lgi8dvx68', 'how long ago was dinasaurs?', '', NULL, 'multiple', 'A', '{\"A\":\"200 million years ago\",\"B\":\"1 million years ago\",\"C\":\"2o trillion years ago\"}', '2021-11-22 11:29:29', 'man.human'),
(21, 'Xa7onu8jPGMnBJHu7dTYnYKIqIHx5UWMHnGZskxsDTbYRMOHf76Lgi8dvx68', 'describe photosynthesis', '', 'uploads/1637577004_Waterfall_2.jpg', 'subjective', NULL, NULL, '2021-11-22 11:30:04', 'man.human');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `firstname` varchar(20) NOT NULL,
  `lastname` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `date` datetime NOT NULL,
  `user_id` varchar(60) NOT NULL,
  `gender` varchar(6) NOT NULL,
  `school_id` varchar(60) NOT NULL,
  `rank` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `image` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `firstname`, `lastname`, `email`, `date`, `user_id`, `gender`, `school_id`, `rank`, `password`, `image`) VALUES
(1, 'Eathorne', 'Banda', 'eathorne@yahoo.com', '2021-08-10 19:08:58', 'eathorne.banda', 'male', 'fOSajPRUvctvF1lqBXEkVfGtX3FKdjGS5DEoRRThJQc5XcM51u4TZV3Eo2br', 'super_admin', '$2y$10$DfpqgNj.g4qKLJCVs9CC5esat5K0jMF49cx6wt4h0B8ZBzw6Ocrci', 'uploads/cardinal_1585485603.jpg'),
(2, 'Mary', 'Phiri', 'mary@yahoo.com', '2021-08-10 19:49:36', 'mary.phiri', 'female', '', 'super_admin', '$2y$10$QpP3dlDXgmxxv.WdhB1BseUk77iwCHZhu3CcH/RfdcCiHWr3uQmAy', ''),
(3, 'John', 'Tembo', 'john@yahoo.com', '2021-08-18 14:43:04', 'john.tembo', 'male', '0PbzcOAALCLUytlGxNog9R3ZaG5rpvjeleQ3UHSWE81m00vLyqNGBEgK4waH', 'admin', '$2y$10$tk8F2m/X8g.Ilh432vXggeYBKF7EuyRiKpuXg1atYrup6JxyuezBm', 'uploads/header100people.jpg'),
(4, 'Anna', 'Jones', 'anna@yahoo.com', '2021-08-18 15:02:29', 'anna.jonnes', 'female', '0PbzcOAALCLUytlGxNog9R3ZaG5rpvjeleQ3UHSWE81m00vLyqNGBEgK4waH', 'lecturer', '$2y$10$Co6UEpouAV1gFIuTMsB7IuJwZXsQ081kws.61r7GczrjRfDRzrBkW', ''),
(5, 'Vibe', 'Peters', 'vibe@yahoo.com', '2021-08-18 15:03:07', 'vibe.peters', 'male', '0PbzcOAALCLUytlGxNog9R3ZaG5rpvjeleQ3UHSWE81m00vLyqNGBEgK4waH', 'lecturer', '$2y$10$VzZvMzHH/fIC.MtC0OZxcuYUkTqvA2/PPy42OGSgZt/aDNFmp/rUK', ''),
(6, 'Bob', 'Marley', 'bob@yahoo.com', '2021-08-18 16:03:55', 'bob.marley', 'male', '0PbzcOAALCLUytlGxNog9R3ZaG5rpvjeleQ3UHSWE81m00vLyqNGBEgK4waH', 'student', '$2y$10$TC9IVVC7ChftDQpUiAJ1NuwKYtLJvuIdsP6BTb4enalnW7h/q4DAi', ''),
(7, 'Maria', 'Jonnes', 'maria@yahoo.com', '2021-08-18 16:06:27', 'maria.jonnes', 'female', '0PbzcOAALCLUytlGxNog9R3ZaG5rpvjeleQ3UHSWE81m00vLyqNGBEgK4waH', 'student', '$2y$10$4nmgjlK9WIxEswOibyl49elGbdeuKoaP/2hsPuKQdcxt3t3NPlVVe', ''),
(8, 'Jane', 'Mandawa', 'jane@yahoo.com', '2021-08-18 16:07:00', 'jane.mandawa', 'female', '0PbzcOAALCLUytlGxNog9R3ZaG5rpvjeleQ3UHSWE81m00vLyqNGBEgK4waH', 'student', '$2y$10$deWPI47s4OfH5c/b/cVqeOP3cGT2SQf6G7Vj1VBD6dRId6Lf44fjy', ''),
(9, 'Guy', 'Dude', 'guy@yahoo.com', '2021-08-21 18:26:48', 'guy.dude', 'male', '0PbzcOAALCLUytlGxNog9R3ZaG5rpvjeleQ3UHSWE81m00vLyqNGBEgK4waH', 'student', '$2y$10$DfpqgNj.g4qKLJCVs9CC5esat5K0jMF49cx6wt4h0B8ZBzw6Ocrci', ''),
(11, 'Carol', 'Jones', 'carol@yahoo.com', '2021-11-22 11:13:43', 'carol.jones', 'female', 'fOSajPRUvctvF1lqBXEkVfGtX3FKdjGS5DEoRRThJQc5XcM51u4TZV3Eo2br', 'admin', '$2y$10$OurQGUPBbsE0pU26VXqQ.eDcWQlLTfk0wY7c1mKaGJBSqMhoMS8Wu', ''),
(12, 'Man', 'human', 'man@yahoo.com', '2021-11-22 11:14:40', 'man.human', 'male', 'fOSajPRUvctvF1lqBXEkVfGtX3FKdjGS5DEoRRThJQc5XcM51u4TZV3Eo2br', 'lecturer', '$2y$10$clmR.o.S4aW0m1WioJfu7e8K7UL7DCvtV0JfpKhvevXPtkRyjd4qa', ''),
(13, 'student', 'banda', 'student@yahoo.com', '2021-11-22 11:23:42', 'student.banda', 'male', 'fOSajPRUvctvF1lqBXEkVfGtX3FKdjGS5DEoRRThJQc5XcM51u4TZV3Eo2br', 'student', '$2y$10$TYWC7aKoWyydXSG4EgA8retIIHXuZk1c1x9DwKazESKimK00mKBsG', ''),
(14, 'female', 'banda', 'female@yahoo.com', '2021-11-22 11:24:13', 'female.banda', 'female', 'fOSajPRUvctvF1lqBXEkVfGtX3FKdjGS5DEoRRThJQc5XcM51u4TZV3Eo2br', 'student', '$2y$10$vLxIqkPkmkHv39mMZ4oSMOtfXM8IBrfYYQSOAlH0nE9gz5sTkilb2', '');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `answered_tests`
--
ALTER TABLE `answered_tests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `test_id` (`test_id`),
  ADD KEY `submitted` (`submitted`),
  ADD KEY `marked` (`marked`),
  ADD KEY `marked_by` (`marked_by`),
  ADD KEY `date` (`date`),
  ADD KEY `score` (`score`);

--
-- Index pour la table `answers`
--
ALTER TABLE `answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `question_id` (`question_id`),
  ADD KEY `test_id` (`test_id`),
  ADD KEY `date` (`date`),
  ADD KEY `answer_mark` (`answer_mark`);

--
-- Index pour la table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `class` (`class`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `school_id` (`school_id`),
  ADD KEY `date` (`date`),
  ADD KEY `class_id` (`class_id`);

--
-- Index pour la table `class_lecturers`
--
ALTER TABLE `class_lecturers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `disabled` (`disabled`),
  ADD KEY `date` (`date`),
  ADD KEY `class_id` (`class_id`),
  ADD KEY `school_id` (`school_id`);

--
-- Index pour la table `class_students`
--
ALTER TABLE `class_students`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `disabled` (`disabled`),
  ADD KEY `date` (`date`),
  ADD KEY `class_id` (`class_id`),
  ADD KEY `school_id` (`school_id`);

--
-- Index pour la table `class_tests`
--
ALTER TABLE `class_tests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `test_id` (`test_id`),
  ADD KEY `date` (`date`),
  ADD KEY `disabled` (`disabled`),
  ADD KEY `test` (`test`),
  ADD KEY `class_id` (`class_id`);

--
-- Index pour la table `schools`
--
ALTER TABLE `schools`
  ADD PRIMARY KEY (`id`),
  ADD KEY `school` (`school`),
  ADD KEY `school_id` (`school_id`),
  ADD KEY `date` (`date`),
  ADD KEY `user_url` (`user_id`);

--
-- Index pour la table `tests`
--
ALTER TABLE `tests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `test_id` (`test_id`),
  ADD KEY `school_id` (`school_id`),
  ADD KEY `class_id` (`class_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `test` (`test`),
  ADD KEY `date` (`date`),
  ADD KEY `disabled` (`disabled`),
  ADD KEY `editable` (`editable`);

--
-- Index pour la table `test_questions`
--
ALTER TABLE `test_questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `test_id` (`test_id`),
  ADD KEY `test_type` (`question_type`),
  ADD KEY `date` (`date`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `firstname` (`firstname`),
  ADD KEY `lastname` (`lastname`),
  ADD KEY `date` (`date`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `school_id` (`school_id`),
  ADD KEY `gender` (`gender`),
  ADD KEY `rank` (`rank`),
  ADD KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `answered_tests`
--
ALTER TABLE `answered_tests`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `answers`
--
ALTER TABLE `answers`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT pour la table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `class_lecturers`
--
ALTER TABLE `class_lecturers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `class_students`
--
ALTER TABLE `class_students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `class_tests`
--
ALTER TABLE `class_tests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `schools`
--
ALTER TABLE `schools`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `tests`
--
ALTER TABLE `tests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `test_questions`
--
ALTER TABLE `test_questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
--
-- Base de données : `test`
--
CREATE DATABASE IF NOT EXISTS `test` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `test`;
--
-- Base de données : `u290347903_gestioneta`
--
CREATE DATABASE IF NOT EXISTS `u290347903_gestioneta` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `u290347903_gestioneta`;

-- --------------------------------------------------------

--
-- Structure de la table `about`
--

CREATE TABLE `about` (
  `id_eta` varchar(100) NOT NULL,
  `mission` text DEFAULT NULL,
  `objective` text DEFAULT NULL,
  `vision` text DEFAULT NULL,
  `presentation` text DEFAULT NULL,
  `philosophy` text DEFAULT NULL,
  `image_presentation` text DEFAULT NULL,
  `image_philosophie` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `about`
--

INSERT INTO `about` (`id_eta`, `mission`, `objective`, `vision`, `presentation`, `philosophy`, `image_presentation`, `image_philosophie`) VALUES
('eta12345', 'Offrir des formations professionnelles de qualité supérieure, adaptées aux besoins du marché et des apprenants, dans un environnement propice à l\'apprentissage et à l\'épanouissement personnel.', 'Favoriser l\'acquisition de connaissances théoriques et pratiques pertinentes pour chaque domaine d\'étude, et encourager le développement des compétences professionnelles chez chaque apprenant.', 'Être reconnus comme l\'une des meilleures écoles professionnelles en offrant des programmes de formation de qualité supérieure, adaptés aux besoins du marché, et en préparant des professionnels hautement qualifiés et compétents pour des carrières réussies.', '<div>L’Ecole de technologie Avancée (ETA), a été créée en juin 2015, par son Président Directeur Général, en l’occurrence Monsieur Shevens JACQUES, jeune dynamique et expérimenté, formé en administration Publique et diplômé en Communication sociale et entrepreneuriat. Cette institution de formation avait avant tout, comme mission et objectif, d’offrir des séances de formation sous forme de séminaires dans plusieurs domaines comme : la Technologie, l’entrepreneuriat, la gestion des ressources humaines, la planification et gestion de projet etc.</div><div><br></div><div>D’octobre 2015 à mai 2016, ETA a pu former, en partenariat avec deux (2) autres institutions, plus de 5000 jeunes écoliers et écolières sur l’importance de la technologie principalement dans les lycées et plusieurs quartiers de la zone métropolitaine de Port-au-Prince. De ces formations, ces jeunes ont reçu un certificat de formation. En conséquence, vu le nombre de demandes après chaque séance de formation, le PDG avait décidé d’ouvrir un centre de formation durant les vacances surtout pour dispenser des cours de base en informatique bureautique, cuisine et pâtisserie, dépannage d’ordinateur, carrelage, plomberie, auto-école, cosmétologie, infographie et dépannage cellulaire.</div><div>Quelques mois plus tard, notamment en octobre 2016, ETA va lancer officiellement sa première session, avec des cours en Hôtellerie et le tourisme et d’autres disciplines comme la communication et journalisme, l’entrepreneuriat et les langues vivantes dont l’anglais et l’espagnol. Aujourd’hui, la qualité de notre formation,  a permis à ETA d’avoir une place de choix entant qu’école professionnelle avec une forte demande.</div>', '<p>Nous croyons que chaque étudiant est unique et possède un potentiel immense. Notre école professionnelle s\'engage donc à offrir une éducation de qualité, qui tient compte des besoins individuels de chaque étudiant. Nous sommes convaincus que la clé de la réussite est de développer non seulement les compétences académiques, mais aussi les compétences pratiques et les aptitudes sociales. C\'est pourquoi notre devise est \"Savoir, agir, réussir\". Nous encourageons nos étudiants à appliquer leurs connaissances à des projets concrets, à travailler en équipe et à développer leur confiance en eux. Nous sommes fiers de voir nos diplômés réussir dans leur carrière et devenir des leaders dans leur communauté.</p><p>Notre école professionnelle s\'engage également à offrir un environnement d\'apprentissage inclusif et respectueux, où tous les étudiants sont encouragés à explorer leur créativité et leur curiosité. Nous sommes convaincus que l\'apprentissage doit être une expérience enrichissante et stimulante, qui inspire les étudiants à poursuivre leurs rêves et à réaliser leur potentiel. Nous nous efforçons de fournir les ressources et les soutiens nécessaires pour que chaque étudiant puisse atteindre ses objectifs. Nous sommes fiers d\'être une école qui valorise la diversité et l\'inclusion, et nous sommes déterminés à aider nos étudiants à devenir des citoyens du monde responsables et bien informés.<br><br></p>', 'img/379160presentation308458.jpg', 'img/459426philosophie994488.JPG');

-- --------------------------------------------------------

--
-- Structure de la table `admission_request`
--

CREATE TABLE `admission_request` (
  `id_admission_request` int(11) NOT NULL,
  `first_name_admission_request` varchar(80) DEFAULT NULL,
  `last_name_admission_request` varchar(80) DEFAULT NULL,
  `tel_admission_request` varchar(40) DEFAULT NULL,
  `email_admission_request` varchar(80) DEFAULT NULL,
  `address_admission_request` varchar(300) DEFAULT NULL,
  `id_vacation` int(11) DEFAULT NULL,
  `id_program` varchar(50) DEFAULT NULL,
  `notice_admission_request` varchar(300) DEFAULT NULL,
  `marketing_about` enum('Google','Médias sociaux','Agent de marketing','Amis') DEFAULT NULL,
  `course_online` enum('oui,non') DEFAULT NULL,
  `already_student` enum('probable','non') DEFAULT NULL,
  `registration_date_admission_request` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `admnistration`
--

CREATE TABLE `admnistration` (
  `id_admin` varchar(60) NOT NULL,
  `id_person` int(11) DEFAULT NULL,
  `function_admin` varchar(120) DEFAULT NULL,
  `description_admin` text DEFAULT NULL,
  `url_cv_admin` text DEFAULT NULL,
  `picture_admin` text DEFAULT NULL,
  `statut_admin` bit(1) DEFAULT NULL,
  `registration_date_admin` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `admnistration`
--

INSERT INTO `admnistration` (`id_admin`, `id_person`, `function_admin`, `description_admin`, `url_cv_admin`, `picture_admin`, `statut_admin`, `registration_date_admin`) VALUES
('ETA-1808-A-0644', 5, 'Responsable informatique et technique', NULL, 'doc/ETA1808A0644350911.pdf', 'img/ETA1808A0644512306.jpg', b'1', '2023-05-08 23:41:57'),
('ETA-7336-A-4357', 2, 'Directeur General', NULL, 'doc/ETA7336A4357983057.pdf', 'img/ETA7336A4357220037.png', b'1', '2023-05-08 23:22:42'),
('ETA-8077-A-0781', 4, 'Responsable des affaires académiques', NULL, 'doc/ETA8077A0781625974.pdf', 'img/ETA8077A0781648011.png', b'1', '2023-05-08 23:38:16'),
('ETA-8583-A-3405', 3, 'Responsable discipline et les  relations étudiants', NULL, 'doc/ETA8583A3405528215.pdf', 'img/ETA8583A3405201921.png', b'1', '2023-05-08 23:35:18');

-- --------------------------------------------------------

--
-- Structure de la table `affiliation_course`
--

CREATE TABLE `affiliation_course` (
  `id_affiliate` int(11) NOT NULL,
  `id_teacher` varchar(60) DEFAULT NULL,
  `id_course` int(11) DEFAULT NULL,
  `id_group_session` int(11) DEFAULT NULL,
  `hourly_rate` int(11) DEFAULT NULL,
  `registration_date_affiliate` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `affiliation_student`
--

CREATE TABLE `affiliation_student` (
  `id_affiliation_student` int(11) NOT NULL,
  `id_student` varchar(60) DEFAULT NULL,
  `id_group_session` int(11) DEFAULT NULL,
  `id_program` varchar(50) DEFAULT NULL,
  `enabled_student` bit(1) DEFAULT NULL,
  `registration_date_affiliation` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `awards`
--

CREATE TABLE `awards` (
  `id_awards` int(11) NOT NULL,
  `id_course` int(11) DEFAULT NULL,
  `id_group_session` int(11) DEFAULT NULL,
  `registration_date_awards` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `classroom`
--

CREATE TABLE `classroom` (
  `id_classroom` int(11) NOT NULL,
  `name_classroom` varchar(255) DEFAULT NULL,
  `registration_date_classroom` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `commune`
--

CREATE TABLE `commune` (
  `id_commune` int(11) NOT NULL,
  `nom_commune` varchar(50) DEFAULT NULL,
  `id_departement` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `commune`
--

INSERT INTO `commune` (`id_commune`, `nom_commune`, `id_departement`) VALUES
(1, 'Desdunes', 1),
(2, 'Dessalines', 1),
(3, 'Gonaïves', 1),
(4, 'Ennery', 1),
(5, 'Marmelade', 1),
(6, 'Saint-Marc', 1),
(7, 'Verrettes', 1),
(8, 'Hinche', 2),
(9, 'Cerca-la-Source', 2),
(10, 'Mirebalais', 2),
(11, 'Lascahobas', 2),
(12, 'Belladère', 2),
(13, 'Saut-d\'Eau', 2),
(14, 'Anse d\'Hainault', 3),
(15, 'Corail', 3),
(16, 'Jérémie', 3),
(17, 'Moron', 3),
(18, 'Abricots', 3),
(19, 'Bonbon', 3),
(20, 'Miragoâne', 4),
(21, 'Petite-Rivière-de-Nippes', 4),
(22, 'Fonds-des-Nègres', 4),
(23, 'Anse-à-Veau', 4),
(24, 'Cap-Haïtien', 5),
(25, 'Limonade', 5),
(26, 'Quartier-Morin', 5),
(27, 'Acul-du-Nord', 5),
(28, 'Plaisance', 5),
(29, 'Milot', 5),
(30, 'Fort-Liberté', 6),
(31, 'Ouanaminthe', 6),
(32, 'Trou-du-Nord', 6),
(33, 'Ferrier', 6),
(34, 'Perches', 6),
(35, 'Port-de-Paix', 7),
(36, 'Saint-Louis-du-Nord', 7),
(37, 'Môle-Saint-Nicolas', 7),
(38, 'Baie-de-Henne', 7),
(39, 'Port-au-Prince', 8),
(40, 'Carrefour', 8),
(41, 'Pétion-Ville', 8),
(42, 'Delmas', 8),
(43, 'Cité Soleil', 8),
(44, 'Les Cayes', 9),
(45, 'Chantal', 9),
(46, 'Port-Salut', 9),
(47, 'Saint-Louis-du-Sud', 9),
(48, 'Bainet', 10),
(49, 'Belle-Anse', 10),
(50, 'Jacmel', 10),
(51, 'Marigot', 10),
(52, 'Cayes-Jacmel', 10),
(53, 'Inconnu', 11);

-- --------------------------------------------------------

--
-- Structure de la table `contact`
--

CREATE TABLE `contact` (
  `id_eta` varchar(100) DEFAULT NULL,
  `adress` varchar(300) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `segond_phone` varchar(20) DEFAULT NULL,
  `email_domain` varchar(150) DEFAULT NULL,
  `email_gmail` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `contact`
--

INSERT INTO `contact` (`id_eta`, `adress`, `phone`, `segond_phone`, `email_domain`, `email_gmail`) VALUES
('eta12345', '#3, Entrée Delmas 75, à l’étage.', '48367589', '32281371', 'contact@eta-edu.org', 'infoetadm@gmail.com');

-- --------------------------------------------------------

--
-- Structure de la table `country_visited`
--

CREATE TABLE `country_visited` (
  `id_country` int(11) NOT NULL,
  `country` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `country_visited`
--

INSERT INTO `country_visited` (`id_country`, `country`) VALUES
(1, 'Afrique du Sud'),
(2, 'Allemagne'),
(3, 'Argentine'),
(4, 'Australie'),
(5, 'Bolivie'),
(6, 'Brésil'),
(7, 'Cambodge'),
(8, 'Canada'),
(9, 'Chili'),
(10, 'Chine'),
(11, 'Colombie'),
(12, 'Corée du Sud'),
(13, 'Costa Rica'),
(14, 'Croatie'),
(15, 'Cuba'),
(16, 'Danemark'),
(17, 'Dubai'),
(18, 'Équateur'),
(19, 'Espagne'),
(20, 'États-Unis'),
(21, 'Finlande'),
(22, 'France'),
(23, 'Grèce'),
(24, 'Guatemala'),
(25, 'Honduras'),
(26, 'Inde'),
(27, 'Indonésie'),
(28, 'Islande'),
(29, 'Italie'),
(30, 'Japon'),
(31, 'Kenya'),
(32, 'Malaisie'),
(33, 'Mexique'),
(34, 'Nicaragua'),
(35, 'Népal'),
(36, 'Norvège'),
(37, 'Nouvelle-Zélande'),
(38, 'Pays-Bas'),
(39, 'Panama'),
(40, 'Paraguay'),
(41, 'Pérou'),
(42, 'Philippines'),
(43, 'Pologne'),
(44, 'Porto Rico'),
(45, 'Portugal'),
(46, 'République Dominicaine'),
(47, 'Russie'),
(48, 'Salvador'),
(49, 'Singapour'),
(50, 'Suède'),
(51, 'Suisse'),
(52, 'Tanzanie'),
(53, 'Thaïlande'),
(54, 'Turquie'),
(55, 'Uruguay'),
(56, 'Ukraine'),
(57, 'Vietnam'),
(58, 'Venezuela'),
(59, 'Zambie'),
(60, 'Zimbabwe');

-- --------------------------------------------------------

--
-- Structure de la table `course`
--

CREATE TABLE `course` (
  `id_course` int(11) NOT NULL,
  `id_session_program` int(11) DEFAULT NULL,
  `name_course` varchar(100) DEFAULT NULL,
  `registration_date_course` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `departement`
--

CREATE TABLE `departement` (
  `id_departement` int(11) NOT NULL,
  `nom_departement` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `departement`
--

INSERT INTO `departement` (`id_departement`, `nom_departement`) VALUES
(1, 'Artibonite'),
(2, 'Centre'),
(3, 'Grand\'Anse'),
(4, 'Nippes'),
(5, 'Nord'),
(6, 'Nord-Est'),
(7, 'Nord-Ouest'),
(8, 'Ouest'),
(9, 'Sud'),
(10, 'Sud-Est'),
(11, 'Inconnu');

-- --------------------------------------------------------

--
-- Structure de la table `employee`
--

CREATE TABLE `employee` (
  `id_emp` varchar(60) NOT NULL,
  `id_person` int(11) DEFAULT NULL,
  `function_emp` varchar(120) DEFAULT NULL,
  `description_emp` text DEFAULT NULL,
  `url_cv_emp` text DEFAULT NULL,
  `statut_emp` bit(1) DEFAULT NULL,
  `picture_emp` text DEFAULT NULL,
  `registration_date_emp` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `evaluation`
--

CREATE TABLE `evaluation` (
  `id_evaluation` int(11) NOT NULL,
  `id_awards` int(11) DEFAULT NULL,
  `type_evaluation` enum('intra','final') DEFAULT NULL,
  `type_activite` enum('examen','devoir') DEFAULT NULL,
  `coefficient` int(11) DEFAULT NULL,
  `registration_date_evaluation` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `fee_program`
--

CREATE TABLE `fee_program` (
  `id_fee_program` int(11) NOT NULL,
  `id_program` varchar(50) DEFAULT NULL,
  `id_session_promo` int(11) DEFAULT NULL,
  `registration_fee` decimal(10,2) DEFAULT NULL,
  `entrance_fee` decimal(10,2) DEFAULT NULL,
  `enabled_month_fee` enum('oui','non') DEFAULT NULL,
  `session_or_month_fee` decimal(10,2) DEFAULT NULL,
  `total_fee_program` decimal(10,2) DEFAULT NULL,
  `details_fee_program` varchar(255) DEFAULT NULL,
  `registration_date_fee_program` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `galery`
--

CREATE TABLE `galery` (
  `id_picture_galery` int(11) NOT NULL,
  `title_picture_galery` varchar(200) DEFAULT NULL,
  `picture_galery` text DEFAULT NULL,
  `registration_date_picture_galery` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `galery`
--

INSERT INTO `galery` (`id_picture_galery`, `title_picture_galery`, `picture_galery`, `registration_date_picture_galery`) VALUES
(2, 'Remis de chèque au lauréat', 'img/775129gallery291325.JPG', '2023-05-09 13:00:38'),
(3, 'Pratique étudiants de cuisine', 'img/690183gallery899949.jpg', '2023-05-09 13:01:43'),
(4, 'graduation promotion 2021', 'img/311122gallery308491.jpg', '2023-05-09 13:02:23'),
(5, 'Graduation promotion 2021', 'img/160376gallery522372.jpg', '2023-05-09 13:03:22'),
(6, 'Directeur Sheevens Jacques et sa femme', 'img/926052gallery497058.jpg', '2023-05-09 13:04:30'),
(7, 'Groupe de danse dans la graduation en 2021', 'img/953919gallery163222.jpg', '2023-05-09 13:05:25');

-- --------------------------------------------------------

--
-- Structure de la table `group_session`
--

CREATE TABLE `group_session` (
  `id_group_session` int(11) NOT NULL,
  `id_session_promo` int(11) DEFAULT NULL,
  `id_vacation` int(11) DEFAULT NULL,
  `group_session_number` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `pays_visiter`
--

CREATE TABLE `pays_visiter` (
  `id_pays` int(11) NOT NULL,
  `pays` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `personn`
--

CREATE TABLE `personn` (
  `id_person` int(11) NOT NULL,
  `nif_or_cin_person` varchar(60) DEFAULT NULL,
  `first_name_person` varchar(60) DEFAULT NULL,
  `last_name_person` varchar(60) DEFAULT NULL,
  `sexe_person` enum('Masculin','Féminin','Non Binaire') DEFAULT NULL,
  `civil_status_person` enum('Célibataire','Marié(e)','Divorcé(e)','Veuf/veuve','Union libre','Ne pas préciser') DEFAULT NULL,
  `blood_type_person` enum('A+','A-','B+','B-','AB+','AB-','O+','O-','Inconnu') DEFAULT NULL,
  `tel_person` varchar(40) DEFAULT NULL,
  `segond_tel_person` varchar(40) DEFAULT NULL,
  `email_person` varchar(80) DEFAULT NULL,
  `address_person` varchar(300) DEFAULT NULL,
  `city_person` int(11) DEFAULT NULL,
  `tel_ref_person` varchar(40) DEFAULT NULL,
  `place_of_birth_person` int(11) DEFAULT NULL,
  `date_of_birth_person` date DEFAULT NULL,
  `valid_passport_person` enum('oui','non') DEFAULT NULL,
  `registration_date_person` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `personn`
--

INSERT INTO `personn` (`id_person`, `nif_or_cin_person`, `first_name_person`, `last_name_person`, `sexe_person`, `civil_status_person`, `blood_type_person`, `tel_person`, `segond_tel_person`, `email_person`, `address_person`, `city_person`, `tel_ref_person`, `place_of_birth_person`, `date_of_birth_person`, `valid_passport_person`, `registration_date_person`) VALUES
(1, '9875869595', 'Fleuridor', 'Jocelyn', 'Masculin', 'Marié(e)', 'Inconnu', '37219528', NULL, 'fleuri@gmail.com', 'delmas 34 rue chabonniere', 42, NULL, 53, '2007-06-22', 'non', '2023-05-08 23:16:16'),
(2, '1234567890', 'JACQUES', 'Shevens', 'Masculin', 'Marié(e)', 'Inconnu', '48367589', NULL, 'shevensjacques@gmail.com', 'delmas 51 rue dodo', 42, NULL, 53, '2007-06-14', 'non', '2023-05-08 23:22:41'),
(3, '0987654321', 'Saint-Hilaire', 'Robenson', 'Masculin', 'Union libre', 'Inconnu', '37721600', NULL, 'roben@gmail.com', 'petion ville rue lamarre', 52, NULL, 53, '2000-06-16', 'non', '2023-05-08 23:35:18'),
(4, '0987612345', 'Fleuridor', 'Jocelyn', 'Masculin', 'Célibataire', 'Inconnu', '37219528', NULL, 'fleu@gmail.com', 'delmas 66 rue bois', 42, NULL, 53, '2002-03-15', 'non', '2023-05-08 23:38:15'),
(5, '2345611109', 'Laguerre', 'Kely', 'Masculin', 'Célibataire', 'Inconnu', '38214803', NULL, 'laguerrekelly.k@gmail.com', '12, rue de l’union mais gâté, Haïti', 39, NULL, 39, '1998-03-30', 'oui', '2023-05-08 23:41:57');

-- --------------------------------------------------------

--
-- Structure de la table `program`
--

CREATE TABLE `program` (
  `id_program` varchar(50) NOT NULL,
  `id_program_duration` int(11) DEFAULT NULL,
  `id_program_type` int(11) DEFAULT NULL,
  `name_program` varchar(150) DEFAULT NULL,
  `profile_program` text DEFAULT NULL,
  `description_program` text DEFAULT NULL,
  `course_grid_program` text DEFAULT NULL,
  `picture_program` text DEFAULT NULL,
  `seo_program` text DEFAULT NULL,
  `statut_program` bit(1) DEFAULT NULL,
  `registration_date_program` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `program`
--

INSERT INTO `program` (`id_program`, `id_program_duration`, `id_program_type`, `name_program`, `profile_program`, `description_program`, `course_grid_program`, `picture_program`, `seo_program`, `statut_program`, `registration_date_program`) VALUES
('Prog-1367153', 7, 7, 'Communication et journalisme', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog1367153550405.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:39:19'),
('Prog-1517671', 5, 5, 'Technique bancaires', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog1517671671217.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:09:58'),
('Prog-2520256', 5, 11, 'Technique douanière', 'ce programme n\'a pas de description', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog252025671076.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 11:00:15'),
('Prog-3069317', 7, 5, 'Assistance Administrative', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog3069317247236.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:08:50'),
('Prog-3377193', 8, 4, 'Secrétariat diplomatique', 'ce programme n\'a pas de description', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog3377193433369.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:07:43'),
('Prog-3754619', 8, 8, 'Gestion des affaires', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog3754619393773.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 11:07:11'),
('Prog-4106631', 8, 2, 'Gestion hôtelière', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog4106631153951.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:12:20'),
('Prog-5233865', 4, 9, 'Electricité bâtiment', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog5233865323712.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:46:58'),
('Prog-5892928', 6, 5, 'Comptabilité informatisée', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog5892928484307.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:13:47'),
('Prog-6193877', 4, 13, 'Maquillage', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog6193877119555.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 11:03:40'),
('Prog-6339906', 6, 10, 'Hôtellerie et tourisme', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog6339906471827.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:56:40'),
('Prog-6366967', 8, 5, 'Secrétariat trilingue', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog6366967968888.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:49:48'),
('Prog-6800182', 4, 6, 'Carrelage', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog6800182842219.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:31:50'),
('Prog-7286526', 8, 1, 'Technique supérieur en Informatique', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog7286526554843.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:35:29'),
('Prog-7661304', 4, 1, 'Informatique Bureautique', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog7661304302486.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:10:41'),
('Prog-9354519', 5, 8, 'Entreprenariat', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog9354519149458.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:42:23'),
('Prog-9650658', 5, 1, 'Informatique d&#039;entreprise', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog9650658915373.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:29:24');

-- --------------------------------------------------------

--
-- Structure de la table `program_duration`
--

CREATE TABLE `program_duration` (
  `id_program_duration` int(11) NOT NULL,
  `range_program_duration` int(11) DEFAULT NULL,
  `registration_date_program_duration` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `program_duration`
--

INSERT INTO `program_duration` (`id_program_duration`, `range_program_duration`, `registration_date_program_duration`) VALUES
(4, 6, '2023-05-02 10:38:56'),
(5, 10, '2023-05-02 10:39:09'),
(6, 12, '2023-05-02 10:39:16'),
(7, 18, '2023-05-02 10:39:49'),
(8, 24, '2023-05-02 10:39:55');

-- --------------------------------------------------------

--
-- Structure de la table `program_type`
--

CREATE TABLE `program_type` (
  `id_program_type` int(11) NOT NULL,
  `title_program_type` varchar(100) DEFAULT NULL,
  `registration_date_program_type` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `program_type`
--

INSERT INTO `program_type` (`id_program_type`, `title_program_type`, `registration_date_program_type`) VALUES
(1, 'Informatique', '2023-04-28 17:33:33'),
(2, 'Hôtellerie', '2023-04-28 17:33:49'),
(3, 'Pâtisserie', '2023-04-28 17:33:59'),
(4, 'Diplomatie ', '2023-05-08 16:29:16'),
(5, 'Administration', '2023-05-08 17:18:35'),
(6, 'Construction', '2023-05-09 10:26:35'),
(7, 'Communication', '2023-05-09 10:38:09'),
(8, 'Affaires', '2023-05-09 10:41:20'),
(9, 'Bâtiment', '2023-05-09 10:45:16'),
(10, 'Tourisme', '2023-05-09 10:51:38'),
(11, 'Commerce', '2023-05-09 10:57:49'),
(12, 'Comptabilité', '2023-05-09 10:58:51'),
(13, 'Beauté', '2023-05-09 11:02:04');

-- --------------------------------------------------------

--
-- Structure de la table `rating`
--

CREATE TABLE `rating` (
  `id_rating` int(11) NOT NULL,
  `id_evaluation` int(11) DEFAULT NULL,
  `id_student` varchar(60) DEFAULT NULL,
  `value_rating` decimal(3,2) DEFAULT NULL,
  `registration_date_rating` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `schedule`
--

CREATE TABLE `schedule` (
  `id_schedule` int(11) NOT NULL,
  `id_affiliate` int(11) DEFAULT NULL,
  `id_classroom` int(11) DEFAULT NULL,
  `day_of_week` enum('Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche') DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `range_time` int(11) DEFAULT NULL,
  `registration_date_schedule` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `select_country`
--

CREATE TABLE `select_country` (
  `id_select_country` int(11) NOT NULL,
  `id_country` int(11) DEFAULT NULL,
  `id_person` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `session_program`
--

CREATE TABLE `session_program` (
  `id_session_program` int(11) NOT NULL,
  `id_program` varchar(50) DEFAULT NULL,
  `number_session_program` int(11) DEFAULT NULL,
  `registration_date_session_program` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `session_promotion`
--

CREATE TABLE `session_promotion` (
  `id_session_promo` int(11) NOT NULL,
  `start_session` date DEFAULT NULL,
  `registration_date_session` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `socialmedia`
--

CREATE TABLE `socialmedia` (
  `id_eta` varchar(100) DEFAULT NULL,
  `url_facebook` varchar(200) DEFAULT NULL,
  `url_instagram` varchar(200) DEFAULT NULL,
  `url_twitter` varchar(200) DEFAULT NULL,
  `url_linkedin` varchar(200) DEFAULT NULL,
  `url_youtube` varchar(200) DEFAULT NULL,
  `url_github` varchar(200) DEFAULT NULL,
  `url_vimeo` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `socialmedia`
--

INSERT INTO `socialmedia` (`id_eta`, `url_facebook`, `url_instagram`, `url_twitter`, `url_linkedin`, `url_youtube`, `url_github`, `url_vimeo`) VALUES
('eta12345', 'https://web.facebook.com/ecoletechnologie', 'https://www.instagram.com/', 'https://twitter.com/home?lang=fr', 'https://www.linkedin.com/feed/', 'https://www.youtube.com/', 'https://github.com/', 'https://vimeo.com/fr/');

-- --------------------------------------------------------

--
-- Structure de la table `student`
--

CREATE TABLE `student` (
  `id_student` varchar(60) NOT NULL,
  `id_person` int(11) DEFAULT NULL,
  `study_level_student` enum('Diplôme d''études secondaires','Certificat d''études professionnelles (CEP)','Diplôme d''études professionnelles (DEP)','Bachelor''s Degree (Licence)','Maîtrise (Master''s)','Doctorat (PhD)') DEFAULT NULL,
  `last_school_student` varchar(255) DEFAULT NULL,
  `statut_student` bit(1) DEFAULT NULL,
  `picture_student` text DEFAULT NULL,
  `registration_date_student` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `teacher`
--

CREATE TABLE `teacher` (
  `id_teacher` varchar(60) NOT NULL,
  `id_person` int(11) DEFAULT NULL,
  `description_teacher` text DEFAULT NULL,
  `url_cv_teacher` text DEFAULT NULL,
  `picture_teacher` text DEFAULT NULL,
  `statut_teacher` tinyint(1) DEFAULT NULL,
  `registration_date_teacher` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `testimonial`
--

CREATE TABLE `testimonial` (
  `id_testimonial` int(11) NOT NULL,
  `name_testimonial` varchar(150) DEFAULT NULL,
  `profession_testimonial` varchar(100) DEFAULT NULL,
  `description_testimonial` varchar(1000) DEFAULT NULL,
  `image_testimonial` text DEFAULT NULL,
  `registration_date_testimonial` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `testimonial`
--

INSERT INTO `testimonial` (`id_testimonial`, `name_testimonial`, `profession_testimonial`, `description_testimonial`, `image_testimonial`, `registration_date_testimonial`) VALUES
(7, 'Sonia Olivier', 'Technicien en Informatique', 'Grâce à mon diplôme en hôtellerie et tourisme, j&#039;ai acquis les compétences et les connaissances nécessaires pour réussir dans ce domaine en constante évolution. Les stages pratiques et les cours théoriques m&#039;ont permis de développer ma capacité à travailler en équipe, à communiquer efficacement avec les clients et à gérer les situations difficiles avec calme et professionnalisme. J&#039;ai également appris à m&#039;adapter rapidement aux changements et à résoudre les problèmes de manière créative. Mon diplôme en hôtellerie et tourisme m&#039;a ouvert les portes de nombreuses opportunités professionnelles passionnantes, et je suis fier de faire partie de cette industrie dynamique.', 'img/testimonialSoniaOlivier156510.JPG', '2023-05-09 12:39:43'),
(8, 'Compère Jonas', 'Technique Douanière', 'La formation en Technique Douanière m&#039;a ouvert de nombreuses portes professionnelles dans le domaine du commerce international, en me dotant des compétences pratiques et théoriques nécessaires pour travailler efficacement dans le secteur de la douane et de la logistique.', 'img/testimonialCompreJonas260290.JPG', '2023-05-09 12:40:36'),
(9, 'Fortin Bernadine', 'Cuisine et pâtisserie', 'Je suis diplômé de la filière de Cuisine et Pâtisserie de cette école et je peux dire sans hésitation que j&#039;ai reçu une formation de haut niveau. Les cours sont très pratiques et les professeurs sont des experts dans leur domaine. J&#039;ai appris des techniques culinaires avancées ainsi que des compétences en gestion de cuisine, qui m&#039;ont permis de progresser rapidement dans ma carrière. De plus, l&#039;école dispose d&#039;un équipement de cuisine moderne et des partenariats avec des restaurants et des hôtels de renom, qui offrent des opportunités d&#039;apprentissage et de travail. Je recommande fortement cette filière à tous ceux qui aspirent à une carrière réussie dans l&#039;industrie de la restauration et de la pâtisserie.', 'img/testimonialFortinBernadine691872.JPG', '2023-05-09 12:41:17');

-- --------------------------------------------------------

--
-- Structure de la table `user_admnistration`
--

CREATE TABLE `user_admnistration` (
  `id_user_admin` int(11) NOT NULL,
  `id_admin` varchar(60) DEFAULT NULL,
  `password_user_admin` text DEFAULT NULL,
  `statut_user_admin` bit(1) DEFAULT NULL,
  `registration_date_user_admin` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `user_employee`
--

CREATE TABLE `user_employee` (
  `id_user_emp` int(11) NOT NULL,
  `id_emp` varchar(60) DEFAULT NULL,
  `password_user_emp` varchar(20) DEFAULT NULL,
  `statut_user_emp` bit(1) DEFAULT NULL,
  `registration_date_user_emp` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `vacation`
--

CREATE TABLE `vacation` (
  `id_vacation` int(11) NOT NULL,
  `name_vaction` enum('Matin','Median','Soir','Week-end') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `vacation`
--

INSERT INTO `vacation` (`id_vacation`, `name_vaction`) VALUES
(1, 'Matin'),
(2, 'Median'),
(3, 'Soir'),
(4, 'Week-end');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`id_eta`);

--
-- Index pour la table `admission_request`
--
ALTER TABLE `admission_request`
  ADD PRIMARY KEY (`id_admission_request`),
  ADD KEY `fk_vacation_admission_request` (`id_vacation`),
  ADD KEY `fk_admission_request_prog` (`id_program`);

--
-- Index pour la table `admnistration`
--
ALTER TABLE `admnistration`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `id_person` (`id_person`),
  ADD KEY `id_person_2` (`id_person`);

--
-- Index pour la table `affiliation_course`
--
ALTER TABLE `affiliation_course`
  ADD PRIMARY KEY (`id_affiliate`),
  ADD KEY `fk_affiliation_course_group_session` (`id_group_session`),
  ADD KEY `fk_affiliation_course_cours` (`id_course`),
  ADD KEY `fk_affiliation_course_teacher` (`id_teacher`);

--
-- Index pour la table `affiliation_student`
--
ALTER TABLE `affiliation_student`
  ADD PRIMARY KEY (`id_affiliation_student`),
  ADD KEY `fk_aff_etud` (`id_student`),
  ADD KEY `fk_aff_group` (`id_group_session`),
  ADD KEY `fk_aff_prog` (`id_program`);

--
-- Index pour la table `awards`
--
ALTER TABLE `awards`
  ADD PRIMARY KEY (`id_awards`),
  ADD KEY `fk_awards_group_session` (`id_group_session`),
  ADD KEY `fk_awards_course` (`id_course`);

--
-- Index pour la table `classroom`
--
ALTER TABLE `classroom`
  ADD PRIMARY KEY (`id_classroom`);

--
-- Index pour la table `commune`
--
ALTER TABLE `commune`
  ADD PRIMARY KEY (`id_commune`),
  ADD KEY `id_departement` (`id_departement`);

--
-- Index pour la table `contact`
--
ALTER TABLE `contact`
  ADD KEY `fk_about_contact` (`id_eta`);

--
-- Index pour la table `country_visited`
--
ALTER TABLE `country_visited`
  ADD PRIMARY KEY (`id_country`);

--
-- Index pour la table `course`
--
ALTER TABLE `course`
  ADD PRIMARY KEY (`id_course`),
  ADD KEY `fk_course_session_program` (`id_session_program`);

--
-- Index pour la table `departement`
--
ALTER TABLE `departement`
  ADD PRIMARY KEY (`id_departement`);

--
-- Index pour la table `employee`
--
ALTER TABLE `employee`
  ADD PRIMARY KEY (`id_emp`),
  ADD UNIQUE KEY `id_person` (`id_person`),
  ADD KEY `id_person_2` (`id_person`);

--
-- Index pour la table `evaluation`
--
ALTER TABLE `evaluation`
  ADD PRIMARY KEY (`id_evaluation`),
  ADD KEY `fk_awards_evaluation` (`id_awards`);

--
-- Index pour la table `fee_program`
--
ALTER TABLE `fee_program`
  ADD PRIMARY KEY (`id_fee_program`),
  ADD KEY `fk_fee_program_program` (`id_program`),
  ADD KEY `fk_fee_program_session_promotion` (`id_session_promo`);

--
-- Index pour la table `galery`
--
ALTER TABLE `galery`
  ADD PRIMARY KEY (`id_picture_galery`);

--
-- Index pour la table `group_session`
--
ALTER TABLE `group_session`
  ADD PRIMARY KEY (`id_group_session`),
  ADD KEY `fk_session_promotion_group_session` (`id_session_promo`),
  ADD KEY `fk_vacation_group_session` (`id_vacation`);

--
-- Index pour la table `pays_visiter`
--
ALTER TABLE `pays_visiter`
  ADD PRIMARY KEY (`id_pays`);

--
-- Index pour la table `personn`
--
ALTER TABLE `personn`
  ADD PRIMARY KEY (`id_person`),
  ADD UNIQUE KEY `nif_or_cin_person` (`nif_or_cin_person`),
  ADD UNIQUE KEY `email_person` (`email_person`),
  ADD KEY `fk_personn_commune` (`city_person`),
  ADD KEY `fk_personn_commune_palce` (`place_of_birth_person`),
  ADD KEY `nif_or_cin_person_2` (`nif_or_cin_person`),
  ADD KEY `email_person_2` (`email_person`);

--
-- Index pour la table `program`
--
ALTER TABLE `program`
  ADD PRIMARY KEY (`id_program`),
  ADD UNIQUE KEY `name_program` (`name_program`),
  ADD KEY `name_program_2` (`name_program`),
  ADD KEY `fk_for_dur` (`id_program_duration`),
  ADD KEY `fk_for_typ` (`id_program_type`);

--
-- Index pour la table `program_duration`
--
ALTER TABLE `program_duration`
  ADD PRIMARY KEY (`id_program_duration`),
  ADD UNIQUE KEY `range_program_duration` (`range_program_duration`),
  ADD KEY `range_program_duration_2` (`range_program_duration`);

--
-- Index pour la table `program_type`
--
ALTER TABLE `program_type`
  ADD PRIMARY KEY (`id_program_type`),
  ADD UNIQUE KEY `title_program_type` (`title_program_type`),
  ADD KEY `title_program_type_2` (`title_program_type`);

--
-- Index pour la table `rating`
--
ALTER TABLE `rating`
  ADD PRIMARY KEY (`id_rating`),
  ADD KEY `fk_rating_evaluation` (`id_evaluation`),
  ADD KEY `fk_rating_student` (`id_student`);

--
-- Index pour la table `schedule`
--
ALTER TABLE `schedule`
  ADD PRIMARY KEY (`id_schedule`),
  ADD KEY `fk_schedule_classroom` (`id_classroom`),
  ADD KEY `fk_affiliation_course_classroom` (`id_affiliate`);

--
-- Index pour la table `select_country`
--
ALTER TABLE `select_country`
  ADD PRIMARY KEY (`id_select_country`),
  ADD KEY `fk_select_country_country_visited` (`id_country`),
  ADD KEY `fk_select_country_personn` (`id_person`);

--
-- Index pour la table `session_program`
--
ALTER TABLE `session_program`
  ADD PRIMARY KEY (`id_session_program`),
  ADD KEY `fk_session_program_program` (`id_program`);

--
-- Index pour la table `session_promotion`
--
ALTER TABLE `session_promotion`
  ADD PRIMARY KEY (`id_session_promo`),
  ADD UNIQUE KEY `start_session` (`start_session`),
  ADD KEY `start_session_2` (`start_session`);

--
-- Index pour la table `socialmedia`
--
ALTER TABLE `socialmedia`
  ADD KEY `fk_about_socialmedia` (`id_eta`);

--
-- Index pour la table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`id_student`),
  ADD UNIQUE KEY `id_person` (`id_person`),
  ADD KEY `id_person_2` (`id_person`);

--
-- Index pour la table `teacher`
--
ALTER TABLE `teacher`
  ADD PRIMARY KEY (`id_teacher`),
  ADD UNIQUE KEY `id_person` (`id_person`),
  ADD KEY `id_person_2` (`id_person`);

--
-- Index pour la table `testimonial`
--
ALTER TABLE `testimonial`
  ADD PRIMARY KEY (`id_testimonial`);

--
-- Index pour la table `user_admnistration`
--
ALTER TABLE `user_admnistration`
  ADD PRIMARY KEY (`id_user_admin`),
  ADD KEY `fk_admin_user_user_admnistration` (`id_admin`);

--
-- Index pour la table `user_employee`
--
ALTER TABLE `user_employee`
  ADD PRIMARY KEY (`id_user_emp`),
  ADD KEY `fk_emp_user_employee` (`id_emp`);

--
-- Index pour la table `vacation`
--
ALTER TABLE `vacation`
  ADD PRIMARY KEY (`id_vacation`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `admission_request`
--
ALTER TABLE `admission_request`
  MODIFY `id_admission_request` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `affiliation_course`
--
ALTER TABLE `affiliation_course`
  MODIFY `id_affiliate` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `affiliation_student`
--
ALTER TABLE `affiliation_student`
  MODIFY `id_affiliation_student` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `awards`
--
ALTER TABLE `awards`
  MODIFY `id_awards` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `classroom`
--
ALTER TABLE `classroom`
  MODIFY `id_classroom` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `country_visited`
--
ALTER TABLE `country_visited`
  MODIFY `id_country` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT pour la table `course`
--
ALTER TABLE `course`
  MODIFY `id_course` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `evaluation`
--
ALTER TABLE `evaluation`
  MODIFY `id_evaluation` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `fee_program`
--
ALTER TABLE `fee_program`
  MODIFY `id_fee_program` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `galery`
--
ALTER TABLE `galery`
  MODIFY `id_picture_galery` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `group_session`
--
ALTER TABLE `group_session`
  MODIFY `id_group_session` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `pays_visiter`
--
ALTER TABLE `pays_visiter`
  MODIFY `id_pays` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `personn`
--
ALTER TABLE `personn`
  MODIFY `id_person` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `program_duration`
--
ALTER TABLE `program_duration`
  MODIFY `id_program_duration` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `program_type`
--
ALTER TABLE `program_type`
  MODIFY `id_program_type` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `rating`
--
ALTER TABLE `rating`
  MODIFY `id_rating` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `schedule`
--
ALTER TABLE `schedule`
  MODIFY `id_schedule` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `select_country`
--
ALTER TABLE `select_country`
  MODIFY `id_select_country` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `session_program`
--
ALTER TABLE `session_program`
  MODIFY `id_session_program` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `session_promotion`
--
ALTER TABLE `session_promotion`
  MODIFY `id_session_promo` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `testimonial`
--
ALTER TABLE `testimonial`
  MODIFY `id_testimonial` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `user_admnistration`
--
ALTER TABLE `user_admnistration`
  MODIFY `id_user_admin` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `user_employee`
--
ALTER TABLE `user_employee`
  MODIFY `id_user_emp` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `vacation`
--
ALTER TABLE `vacation`
  MODIFY `id_vacation` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `admission_request`
--
ALTER TABLE `admission_request`
  ADD CONSTRAINT `fk_admission_request_prog` FOREIGN KEY (`id_program`) REFERENCES `program` (`id_program`),
  ADD CONSTRAINT `fk_vacation_admission_request` FOREIGN KEY (`id_vacation`) REFERENCES `vacation` (`id_vacation`);

--
-- Contraintes pour la table `admnistration`
--
ALTER TABLE `admnistration`
  ADD CONSTRAINT `fk_per_admin` FOREIGN KEY (`id_person`) REFERENCES `personn` (`id_person`);

--
-- Contraintes pour la table `affiliation_course`
--
ALTER TABLE `affiliation_course`
  ADD CONSTRAINT `fk_affiliation_course_cours` FOREIGN KEY (`id_course`) REFERENCES `course` (`id_course`),
  ADD CONSTRAINT `fk_affiliation_course_group_session` FOREIGN KEY (`id_group_session`) REFERENCES `group_session` (`id_group_session`),
  ADD CONSTRAINT `fk_affiliation_course_teacher` FOREIGN KEY (`id_teacher`) REFERENCES `teacher` (`id_teacher`);

--
-- Contraintes pour la table `affiliation_student`
--
ALTER TABLE `affiliation_student`
  ADD CONSTRAINT `fk_aff_etud` FOREIGN KEY (`id_student`) REFERENCES `student` (`id_student`),
  ADD CONSTRAINT `fk_aff_group` FOREIGN KEY (`id_group_session`) REFERENCES `group_session` (`id_group_session`),
  ADD CONSTRAINT `fk_aff_prog` FOREIGN KEY (`id_program`) REFERENCES `program` (`id_program`);

--
-- Contraintes pour la table `awards`
--
ALTER TABLE `awards`
  ADD CONSTRAINT `fk_awards_course` FOREIGN KEY (`id_course`) REFERENCES `course` (`id_course`),
  ADD CONSTRAINT `fk_awards_group_session` FOREIGN KEY (`id_group_session`) REFERENCES `group_session` (`id_group_session`);

--
-- Contraintes pour la table `commune`
--
ALTER TABLE `commune`
  ADD CONSTRAINT `commune_ibfk_1` FOREIGN KEY (`id_departement`) REFERENCES `departement` (`id_departement`);

--
-- Contraintes pour la table `contact`
--
ALTER TABLE `contact`
  ADD CONSTRAINT `fk_about_contact` FOREIGN KEY (`id_eta`) REFERENCES `about` (`id_eta`);

--
-- Contraintes pour la table `course`
--
ALTER TABLE `course`
  ADD CONSTRAINT `fk_course_session_program` FOREIGN KEY (`id_session_program`) REFERENCES `session_program` (`id_session_program`);

--
-- Contraintes pour la table `employee`
--
ALTER TABLE `employee`
  ADD CONSTRAINT `fk_per_emp` FOREIGN KEY (`id_person`) REFERENCES `personn` (`id_person`);

--
-- Contraintes pour la table `evaluation`
--
ALTER TABLE `evaluation`
  ADD CONSTRAINT `fk_awards_evaluation` FOREIGN KEY (`id_awards`) REFERENCES `awards` (`id_awards`);

--
-- Contraintes pour la table `fee_program`
--
ALTER TABLE `fee_program`
  ADD CONSTRAINT `fk_fee_program_program` FOREIGN KEY (`id_program`) REFERENCES `program` (`id_program`),
  ADD CONSTRAINT `fk_fee_program_session_promotion` FOREIGN KEY (`id_session_promo`) REFERENCES `session_promotion` (`id_session_promo`);

--
-- Contraintes pour la table `group_session`
--
ALTER TABLE `group_session`
  ADD CONSTRAINT `fk_session_promotion_group_session` FOREIGN KEY (`id_session_promo`) REFERENCES `session_promotion` (`id_session_promo`),
  ADD CONSTRAINT `fk_vacation_group_session` FOREIGN KEY (`id_vacation`) REFERENCES `vacation` (`id_vacation`);

--
-- Contraintes pour la table `personn`
--
ALTER TABLE `personn`
  ADD CONSTRAINT `fk_personn_commune` FOREIGN KEY (`city_person`) REFERENCES `commune` (`id_commune`),
  ADD CONSTRAINT `fk_personn_commune_palce` FOREIGN KEY (`place_of_birth_person`) REFERENCES `commune` (`id_commune`);

--
-- Contraintes pour la table `program`
--
ALTER TABLE `program`
  ADD CONSTRAINT `fk_for_dur` FOREIGN KEY (`id_program_duration`) REFERENCES `program_duration` (`id_program_duration`),
  ADD CONSTRAINT `fk_for_typ` FOREIGN KEY (`id_program_type`) REFERENCES `program_type` (`id_program_type`);

--
-- Contraintes pour la table `rating`
--
ALTER TABLE `rating`
  ADD CONSTRAINT `fk_rating_evaluation` FOREIGN KEY (`id_evaluation`) REFERENCES `evaluation` (`id_evaluation`),
  ADD CONSTRAINT `fk_rating_student` FOREIGN KEY (`id_student`) REFERENCES `student` (`id_student`);

--
-- Contraintes pour la table `schedule`
--
ALTER TABLE `schedule`
  ADD CONSTRAINT `fk_affiliation_course_classroom` FOREIGN KEY (`id_affiliate`) REFERENCES `affiliation_course` (`id_affiliate`),
  ADD CONSTRAINT `fk_schedule_classroom` FOREIGN KEY (`id_classroom`) REFERENCES `classroom` (`id_classroom`);

--
-- Contraintes pour la table `select_country`
--
ALTER TABLE `select_country`
  ADD CONSTRAINT `fk_select_country_country_visited` FOREIGN KEY (`id_country`) REFERENCES `country_visited` (`id_country`),
  ADD CONSTRAINT `fk_select_country_personn` FOREIGN KEY (`id_person`) REFERENCES `personn` (`id_person`);

--
-- Contraintes pour la table `session_program`
--
ALTER TABLE `session_program`
  ADD CONSTRAINT `fk_session_program_program` FOREIGN KEY (`id_program`) REFERENCES `program` (`id_program`);

--
-- Contraintes pour la table `socialmedia`
--
ALTER TABLE `socialmedia`
  ADD CONSTRAINT `fk_about_socialmedia` FOREIGN KEY (`id_eta`) REFERENCES `about` (`id_eta`);

--
-- Contraintes pour la table `student`
--
ALTER TABLE `student`
  ADD CONSTRAINT `fk_etud_per` FOREIGN KEY (`id_person`) REFERENCES `personn` (`id_person`);

--
-- Contraintes pour la table `teacher`
--
ALTER TABLE `teacher`
  ADD CONSTRAINT `fk_person_teacher` FOREIGN KEY (`id_person`) REFERENCES `personn` (`id_person`);

--
-- Contraintes pour la table `user_admnistration`
--
ALTER TABLE `user_admnistration`
  ADD CONSTRAINT `fk_admin_user_user_admnistration` FOREIGN KEY (`id_admin`) REFERENCES `admnistration` (`id_admin`);

--
-- Contraintes pour la table `user_employee`
--
ALTER TABLE `user_employee`
  ADD CONSTRAINT `fk_emp_user_employee` FOREIGN KEY (`id_emp`) REFERENCES `employee` (`id_emp`);
--
-- Base de données : `u553868397_darlaportfolio`
--
CREATE DATABASE IF NOT EXISTS `u553868397_darlaportfolio` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `u553868397_darlaportfolio`;

-- --------------------------------------------------------

--
-- Structure de la table `about`
--

CREATE TABLE `about` (
  `iddarla` int(11) NOT NULL,
  `nom_complet` varchar(50) DEFAULT NULL,
  `metier` varchar(100) DEFAULT NULL,
  `specialite` varchar(150) DEFAULT NULL,
  `profil` text DEFAULT NULL,
  `education` text DEFAULT NULL,
  `experience` text DEFAULT NULL,
  `notes_sup` text DEFAULT NULL,
  `url_profil2` text NOT NULL,
  `url_profil` text DEFAULT NULL,
  `url_cv` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `about`
--

INSERT INTO `about` (`iddarla`, `nom_complet`, `metier`, `specialite`, `profil`, `education`, `experience`, `notes_sup`, `url_profil2`, `url_profil`, `url_cv`) VALUES
(9012, 'Darla Kenyatha JOSEPH', 'Architecte', 'Architecture et Construction bâtiment', '<p class=\"MsoNormal\" style=\"text-align:justify;line-height:150%\"><span style=\"font-size:12.0pt;line-height:150%;font-family:\" times=\"\" new=\"\" roman\",serif\"=\"\">Douée\nen rédaction de projet et possédant une capacite à travailler en équipe, je possède\ndes connaissances en architecture plus particulièrement en dessin assisté par\nordinateur, post-production architecturale et <i>photorealistic architectural rendering</i>. Maitrisant le système de\npassation des marchés publics ainsi que le code national du bâtiment, je suis\nune architecte compétente avec une passion pour le style d’architecture\npost-moderne de l’après 1945. Intéressée par l’aménagement du territoire et le\ndesign urbain, j’aspire à être urbaniste dans le but de faire de l’architecture\nun pilier fondamentale pour la nouvelle société Haïtienne.<o:p></o:p></span></p><p class=\"MsoNormal\" style=\"text-align:justify;line-height:150%\"><span style=\"font-size:12.0pt;line-height:150%;font-family:\" times=\"\" new=\"\" roman\",serif\"=\"\">Rigoureuse\net responsable, je crois au changement ainsi qu’au développement durable a\ntravers une architecture d’équilibre, résiliente et d’intégration pour tous. Avec\npour objectif de concevoir une nouvelle architecture pour une nouvelle société\nje reprends les mots de Victor Hugo en disant que L\'architecture est le grand\nlivre de l\'humanité, l\'expression principale de l\'homme à ses divers états de\ndéveloppement, soit comme force, soit comme intelligence donc soyons plus\nintelligent et responsable pour la ville de demain. Et oui,</span><i><span style=\"font-size:12.0pt;line-height:\n150%;font-family:\" times=\"\" new=\"\" roman\",serif;mso-fareast-font-family:\"times=\"\" roman\";=\"\" mso-fareast-language:fr-ht\"=\"\"> </span></i><span style=\"font-size:12.0pt;\nline-height:150%;font-family:\" times=\"\" new=\"\" roman\",serif;mso-fareast-font-family:=\"\" \"times=\"\" roman\";mso-fareast-language:fr-ht\"=\"\">comme tout ce qui vit, une ville\npeut s’atrophier, se gangrener, dépérir, suffoquer, mourir. Elle peut aussi\ntuer. Mais elle peut aussi se penser, se développer, s’épanouir, devenir une\nœuvre délibérée de l’homme pour l’homme.... <i>Et\nsi on construisait la ville ?</i></span></p>', '<div style=\"line-height: 150%; margin: 0pt 0in 0pt 0.19in; text-indent: -0.19in; direction: ltr; unicode-bidi: embed;\"><b><font style=\"background-color: rgb(255, 255, 255);\" color=\"#7b3900\"><span style=\"font-size: 12pt;\"><span style=\"font-family: Arial;\">•</span></span><span style=\"font-size: 12pt;\" times=\"\" new=\"\" roman\";\"=\"\" century=\"\" schoolbook\";=\"\" font-variant-numeric:=\"\" normal;=\"\" font-variant-east-asian:=\"\" color:=\"\" rgb(165,=\"\" 100,=\"\" 78);=\"\" font-weight:=\"\" bold;\"=\"\">Université\r\nGOC</span></font></b></div><span style=\"font-family: \" times=\"\" new=\"\" roman\";\"=\"\">\r\n\r\n</span><p style=\"line-height: 150%; margin-top: 0pt; margin-bottom: 0pt; margin-right: 0in; direction: ltr; unicode-bidi: embed;\"><span style=\"font-size: 12pt; font-family: \" times=\"\" new=\"\" roman\";\"=\"\" century=\"\" schoolbook\";=\"\" font-variant-numeric:=\"\" normal;=\"\" font-variant-east-asian:=\"\" color:=\"\" rgb(38,=\"\" 38,=\"\" 38);=\"\" font-weight:=\"\" bold;=\"\" font-style:=\"\" italic;\"=\"\">Faculté\r\nd’aménagement, d’Architecture et des arts visuels&nbsp;: Licence en\r\nArchitecture</span></p><span style=\"font-family: \" times=\"\" new=\"\" roman\";\"=\"\">\r\n\r\n</span><p style=\"line-height: 150%; margin-top: 0pt; margin-bottom: 8pt; margin-right: 0in; direction: ltr; unicode-bidi: embed;\"><span style=\"font-size: 12pt; font-family: \" times=\"\" new=\"\" roman\";\"=\"\" century=\"\" schoolbook\";=\"\" font-variant-numeric:=\"\" normal;=\"\" font-variant-east-asian:=\"\" color:=\"\" rgb(38,=\"\" 38,=\"\" 38);\"=\"\"><u>2016-2021</u></span></p><span style=\"font-family: \" times=\"\" new=\"\" roman\";\"=\"\">\r\n\r\n</span><div style=\"line-height: 150%; margin: 0pt 0in 0pt 0.19in; text-indent: -0.19in; direction: ltr; unicode-bidi: embed;\"><font color=\"#7b3900\" style=\"background-color: rgb(255, 255, 255);\"><span style=\"font-size:12.0pt\"><span style=\"\" times=\"\" new=\"\" roman\";\"=\"\">•</span></span><span style=\"font-size: 12pt; font-family: \" times=\"\" new=\"\" roman\";\"=\"\" century=\"\" schoolbook\";=\"\" font-variant-numeric:=\"\" normal;=\"\" font-variant-east-asian:=\"\" color:=\"\" rgb(165,=\"\" 100,=\"\" 78);=\"\" font-weight:=\"\" bold;\"=\"\"><b>Université d’Etat d’Haïti</b></span></font></div><span style=\"font-family: \" times=\"\" new=\"\" roman\";\"=\"\">\r\n\r\n</span><p style=\"line-height: 150%; margin-top: 0pt; margin-bottom: 0pt; margin-right: 0in; direction: ltr; unicode-bidi: embed;\"><span style=\"font-size: 12pt; font-family: \" times=\"\" new=\"\" roman\";\"=\"\" century=\"\" schoolbook\";=\"\" font-variant-numeric:=\"\" normal;=\"\" font-variant-east-asian:=\"\" color:=\"\" rgb(38,=\"\" 38,=\"\" 38);=\"\" font-weight:=\"\" bold;=\"\" font-style:=\"\" italic;\"=\"\">Faculté\r\nde droits et des Sciences Economiques de Port-au-Prince&nbsp;: Diplôme en\r\nSciences Juridiques et certificat en passation de marchés publics</span></p><span style=\"font-family: \" times=\"\" new=\"\" roman\";\"=\"\">\r\n\r\n</span><p style=\"line-height: 150%; margin-top: 0pt; margin-bottom: 8pt; margin-right: 0in; direction: ltr; unicode-bidi: embed;\"><span style=\"font-size: 12pt; font-family: \" times=\"\" new=\"\" roman\";\"=\"\" century=\"\" schoolbook\";=\"\" font-variant-numeric:=\"\" normal;=\"\" font-variant-east-asian:=\"\" color:=\"\" rgb(38,=\"\" 38,=\"\" 38);\"=\"\"><u>2016-2020</u></span></p><span style=\"font-family: \" times=\"\" new=\"\" roman\";\"=\"\">\r\n\r\n</span><div style=\"line-height: 150%; margin: 0pt 0in 0pt 0.19in; text-indent: -0.19in; direction: ltr; unicode-bidi: embed;\"><font color=\"#7b3900\" style=\"background-color: rgb(255, 255, 255);\"><span style=\"font-size:12.0pt\"><span style=\"\" times=\"\" new=\"\" roman\";\"=\"\">•</span></span><span style=\"font-size: 12pt; font-family: \" times=\"\" new=\"\" roman\";\"=\"\" century=\"\" schoolbook\";=\"\" font-variant-numeric:=\"\" normal;=\"\" font-variant-east-asian:=\"\" color:=\"\" rgb(165,=\"\" 100,=\"\" 78);=\"\" font-weight:=\"\" bold;\"=\"\"><b>Collège\r\nSaint-Louis de Bourdon</b></span></font></div><span style=\"font-family: \" times=\"\" new=\"\" roman\";\"=\"\">\r\n\r\n</span><p style=\"line-height: 150%; margin-top: 0pt; margin-bottom: 0pt; margin-right: 0in; direction: ltr; unicode-bidi: embed;\"><span style=\"font-size: 12pt; font-family: \" times=\"\" new=\"\" roman\";\"=\"\" century=\"\" schoolbook\";=\"\" font-variant-numeric:=\"\" normal;=\"\" font-variant-east-asian:=\"\" color:=\"\" rgb(38,=\"\" 38,=\"\" 38);=\"\" font-weight:=\"\" bold;=\"\" font-style:=\"\" italic;\"=\"\">Diplôme\r\nde fin d’études secondaires</span></p><span style=\"font-family: \" times=\"\" new=\"\" roman\";\"=\"\">\r\n\r\n</span><p style=\"line-height: 150%; margin-top: 0pt; margin-bottom: 8pt; margin-right: 0in; direction: ltr; unicode-bidi: embed;\"><span style=\"font-size: 12pt; font-family: \" times=\"\" new=\"\" roman\";\"=\"\" century=\"\" schoolbook\";=\"\" font-variant-numeric:=\"\" normal;=\"\" font-variant-east-asian:=\"\" color:=\"\" rgb(38,=\"\" 38,=\"\" 38);\"=\"\"><u>2012-2016</u></span></p>', '<p style=\"language:fr-HT;line-height:150%;margin-top:0pt;margin-bottom:0pt;\r\nmargin-left:0in;margin-right:0in;text-indent:0in;text-align:justify;text-justify:\r\ninter-ideograph;direction:ltr;unicode-bidi:embed;vertical-align:baseline;\r\nmso-line-break-override:restrictions;word-break:normal;punctuation-wrap:simple\"><span style=\"font-size: 14pt; font-family: \" century=\"\" schoolbook\";=\"\" font-variant-numeric:=\"\" normal;=\"\" font-variant-east-asian:=\"\" color:=\"\" rgb(96,=\"\" 59,=\"\" 20);=\"\" vertical-align:=\"\" baseline;\"=\"\"><font color=\"#7b3900\">Architecture et Rédaction\r\nde projet</font></span></p>\r\n\r\n<p style=\"language:fr-HT;line-height:150%;margin-top:0pt;margin-bottom:0pt;\r\nmargin-left:0in;margin-right:0in;text-indent:0in;text-align:justify;text-justify:\r\ninter-ideograph;direction:ltr;unicode-bidi:embed;vertical-align:baseline;\r\nmso-line-break-override:restrictions;word-break:normal;punctuation-wrap:simple\"><span style=\"font-size: 12pt; font-family: \" century=\"\" schoolbook\";=\"\" font-variant-numeric:=\"\" normal;=\"\" font-variant-east-asian:=\"\" color:=\"\" rgb(145,=\"\" 88,=\"\" 31);=\"\" font-style:=\"\" italic;=\"\" vertical-align:=\"\" baseline;\"=\"\"><font color=\"#7b3900\">Bethel CONSTRUCTION Group /\r\n2018-2020</font></span></p>\r\n\r\n<p style=\"language:fr-HT;line-height:150%;margin-top:0pt;margin-bottom:0pt;\r\nmargin-left:0in;margin-right:0in;text-indent:0in;text-align:justify;text-justify:\r\ninter-ideograph;direction:ltr;unicode-bidi:embed;vertical-align:baseline;\r\nmso-line-break-override:restrictions;word-break:normal;punctuation-wrap:simple\"><span style=\"font-size: 12pt; font-family: \" century=\"\" schoolbook\";=\"\" font-variant-numeric:=\"\" normal;=\"\" font-variant-east-asian:=\"\" color:=\"\" rgb(38,=\"\" 38,=\"\" 38);=\"\" vertical-align:=\"\" baseline;\"=\"\">Faire des propositions architecturales en\r\nconstruction bâtiment, réaménagement et Rénovation pour les clientèles de la\r\ndites entreprise. </span></p>\r\n\r\n<div class=\"O0\" style=\"language:fr-HT;line-height:150%;margin-top:0pt;margin-bottom:\r\n0pt;margin-left:0in;margin-right:0in;text-indent:0in;text-align:justify;\r\ntext-justify:inter-ideograph;direction:ltr;unicode-bidi:embed;vertical-align:\r\nbaseline;mso-line-break-override:restrictions;word-break:normal;punctuation-wrap:\r\nsimple\"><span style=\"font-size:12.0pt\">•</span><span style=\"font-size: 12pt; font-family: \" century=\"\" schoolbook\";=\"\" font-variant-numeric:=\"\" normal;=\"\" font-variant-east-asian:=\"\" color:=\"\" rgb(38,=\"\" 38,=\"\" 38);=\"\" vertical-align:=\"\" baseline;\"=\"\">Architecture</span></div>\r\n\r\n<div class=\"O0\" style=\"language:fr-HT;line-height:150%;margin-top:0pt;margin-bottom:\r\n0pt;margin-left:0in;margin-right:0in;text-indent:0in;text-align:justify;\r\ntext-justify:inter-ideograph;direction:ltr;unicode-bidi:embed;vertical-align:\r\nbaseline;mso-line-break-override:restrictions;word-break:normal;punctuation-wrap:\r\nsimple\"><span style=\"font-size:12.0pt\">•</span><span style=\"font-size: 12pt; font-family: \" century=\"\" schoolbook\";=\"\" font-variant-numeric:=\"\" normal;=\"\" font-variant-east-asian:=\"\" color:=\"\" rgb(38,=\"\" 38,=\"\" 38);=\"\" vertical-align:=\"\" baseline;\"=\"\">Rédaction de la méthodologie de\r\nsoumission lors des appels d’offres.</span></div><div class=\"O0\" style=\"language:fr-HT;line-height:150%;margin-top:0pt;margin-bottom:\r\n0pt;margin-left:0in;margin-right:0in;text-indent:0in;text-align:justify;\r\ntext-justify:inter-ideograph;direction:ltr;unicode-bidi:embed;vertical-align:\r\nbaseline;mso-line-break-override:restrictions;word-break:normal;punctuation-wrap:\r\nsimple\"><span style=\"font-size: 12pt; font-family: \" century=\"\" schoolbook\";=\"\" font-variant-numeric:=\"\" normal;=\"\" font-variant-east-asian:=\"\" color:=\"\" rgb(38,=\"\" 38,=\"\" 38);=\"\" vertical-align:=\"\" baseline;\"=\"\"><br></span></div><div class=\"O0\" style=\"language:fr-HT;line-height:150%;margin-top:0pt;margin-bottom:\r\n0pt;margin-left:0in;margin-right:0in;text-indent:0in;text-align:justify;\r\ntext-justify:inter-ideograph;direction:ltr;unicode-bidi:embed;vertical-align:\r\nbaseline;mso-line-break-override:restrictions;word-break:normal;punctuation-wrap:\r\nsimple\"><span style=\"font-size: 12pt; font-family: \" century=\"\" schoolbook\";=\"\" font-variant-numeric:=\"\" normal;=\"\" font-variant-east-asian:=\"\" color:=\"\" rgb(38,=\"\" 38,=\"\" 38);=\"\" vertical-align:=\"\" baseline;\"=\"\"><p style=\"line-height: 150%; margin: 0pt 0in; text-indent: 0in; direction: ltr; unicode-bidi: embed; vertical-align: baseline; word-break: normal;\"><span style=\"font-size: 14pt; font-variant-numeric: normal; font-variant-east-asian: normal; color: rgb(96, 59, 20); vertical-align: baseline;\">Architecture et évaluation\r\ndu bâtiment dans le grand Sud</span></p>\r\n\r\n<p style=\"line-height: 150%; margin: 0pt 0in; text-indent: 0in; direction: ltr; unicode-bidi: embed; vertical-align: baseline; word-break: normal;\"><span style=\"font-size: 12pt; font-variant-numeric: normal; font-variant-east-asian: normal; color: rgb(145, 88, 31); font-style: italic; vertical-align: baseline;\">OIM / UNOPS / MYAMOTO /\r\nMTPTC/ 2021-2022</span></p>\r\n\r\n<p style=\"line-height: 150%; margin: 0pt 0in; text-indent: 0in; direction: ltr; unicode-bidi: embed; vertical-align: baseline; word-break: normal;\"><span style=\"font-size: 12pt; font-variant-numeric: normal; font-variant-east-asian: normal; vertical-align: baseline;\">Participation au programme d’Evaluation\r\ndu bâtiment dans le grand Sud (Cayes, Grand-Anse, Nippes) suite au séisme du 14\r\naout 2021. </span></p>\r\n\r\n<div class=\"O0\" style=\"line-height: 150%; margin: 0pt 0in; text-indent: 0in; direction: ltr; unicode-bidi: embed; vertical-align: baseline; word-break: normal;\"><span style=\"font-size:12.0pt\">•</span><span style=\"font-size: 12pt; font-variant-numeric: normal; font-variant-east-asian: normal; vertical-align: baseline;\">Mobilisation de la population sur les\r\ndangers de la mauvaise construction</span></div>\r\n\r\n<div class=\"O0\" style=\"line-height: 150%; margin: 0pt 0in; text-indent: 0in; direction: ltr; unicode-bidi: embed; vertical-align: baseline; word-break: normal;\"><span style=\"font-size:12.0pt\">•</span><span style=\"font-size: 12pt; font-variant-numeric: normal; font-variant-east-asian: normal; vertical-align: baseline;\">Evaluation rapide et détaillée </span></div>\r\n\r\n<div class=\"O0\" style=\"line-height: 150%; margin: 0pt 0in; text-indent: 0in; direction: ltr; unicode-bidi: embed; vertical-align: baseline; word-break: normal;\"><span style=\"font-size:12.0pt\">•</span><span style=\"font-size: 12pt; font-variant-numeric: normal; font-variant-east-asian: normal; vertical-align: baseline;\">Conseils techniques en fonction du guide\r\nde réparation de la MTPTC</span></div><div class=\"O0\" style=\"line-height: 150%; margin: 0pt 0in; text-indent: 0in; direction: ltr; unicode-bidi: embed; vertical-align: baseline; word-break: normal;\"><span style=\"font-size: 12pt; font-variant-numeric: normal; font-variant-east-asian: normal; vertical-align: baseline;\"><br></span></div><div class=\"O0\" style=\"line-height: 150%; margin: 0pt 0in; text-indent: 0in; direction: ltr; unicode-bidi: embed; vertical-align: baseline; word-break: normal;\"><span style=\"font-size: 12pt; font-variant-numeric: normal; font-variant-east-asian: normal; vertical-align: baseline;\"><p style=\"line-height: 150%; margin: 0pt 0in; text-indent: 0in; direction: ltr; unicode-bidi: embed; vertical-align: baseline; word-break: normal;\"><span style=\"font-size: 14pt; font-variant-numeric: normal; font-variant-east-asian: normal; color: rgb(96, 59, 20); vertical-align: baseline;\">Architecture et contrôle/\r\nexécution des passations de marchés publics </span></p>\r\n\r\n<p style=\"line-height: 150%; margin: 0pt 0in; text-indent: 0in; direction: ltr; unicode-bidi: embed; vertical-align: baseline; word-break: normal;\"><span style=\"font-size: 12pt; font-variant-numeric: normal; font-variant-east-asian: normal; color: rgb(145, 88, 31); font-style: italic; vertical-align: baseline;\">CNMP/juillet-octobre 2022</span></p>\r\n\r\n<div class=\"O0\" style=\"line-height: 150%; margin: 0pt 0in; text-indent: 0in; direction: ltr; unicode-bidi: embed; vertical-align: baseline; word-break: normal;\"><span style=\"font-size:12.0pt\">•</span><span style=\"font-size: 12pt; font-variant-numeric: normal; font-variant-east-asian: normal; vertical-align: baseline;\">Formation pour les organismes et\r\ninstitutions étatiques sur les passations de marchés publics</span></div>\r\n\r\n<div class=\"O0\" style=\"line-height: 150%; margin: 0pt 0in; text-indent: 0in; direction: ltr; unicode-bidi: embed; vertical-align: baseline; word-break: normal;\"><span style=\"font-size:12.0pt\">•</span><span style=\"font-size: 12pt; font-variant-numeric: normal; font-variant-east-asian: normal; vertical-align: baseline;\">Vérification finale des dossiers d’appels\r\nd’offres</span></div>\r\n\r\n<div class=\"O0\" style=\"line-height: 150%; margin: 0pt 0in; text-indent: 0in; direction: ltr; unicode-bidi: embed; vertical-align: baseline; word-break: normal;\"><span style=\"font-size:12.0pt\">•</span><span style=\"font-size: 12pt; font-variant-numeric: normal; font-variant-east-asian: normal; vertical-align: baseline;\">Contrôle a priori et apostériori des\r\npassations de marché.</span></div><div class=\"O0\" style=\"line-height: 150%; margin: 0pt 0in; text-indent: 0in; direction: ltr; unicode-bidi: embed; vertical-align: baseline; word-break: normal;\"><span style=\"font-size: 12pt; font-variant-numeric: normal; font-variant-east-asian: normal; vertical-align: baseline;\"><br></span></div><div class=\"O0\" style=\"line-height: 150%; margin: 0pt 0in; text-indent: 0in; direction: ltr; unicode-bidi: embed; vertical-align: baseline; word-break: normal;\"><span style=\"font-size: 12pt; font-variant-numeric: normal; font-variant-east-asian: normal; vertical-align: baseline;\"><p style=\"line-height: 150%; margin: 0pt 0in; text-indent: 0in; direction: ltr; unicode-bidi: embed; vertical-align: baseline; word-break: normal;\"><span style=\"font-size: 14pt; font-variant-numeric: normal; font-variant-east-asian: normal; color: rgb(96, 59, 20); vertical-align: baseline;\">Architecture et conception personnelle</span></p>\r\n\r\n<p style=\"line-height: 150%; margin: 0pt 0in; text-indent: 0in; direction: ltr; unicode-bidi: embed; vertical-align: baseline; word-break: normal;\"><span style=\"font-size: 12pt; font-variant-numeric: normal; font-variant-east-asian: normal; color: rgb(145, 88, 31); font-style: italic;\">2020-2022</span></p>\r\n\r\n<p style=\"line-height: 150%; margin: 0pt 0in; text-indent: 0in; direction: ltr; unicode-bidi: embed; vertical-align: baseline; word-break: normal;\"><span style=\"font-size: 12pt; text-indent: 0in;\">Projet Résidence privée de Tara’z</span><br></p>\r\n\r\n<p style=\"line-height: 150%; margin: 0pt 0in; text-indent: 0in; direction: ltr; unicode-bidi: embed; vertical-align: baseline; word-break: normal;\"><span style=\"font-size: 12pt; text-indent: 0in;\">Projet Presbytère de Gauthier</span><br></p>\r\n\r\n<p style=\"line-height: 150%; margin: 0pt 0in; text-indent: 0in; direction: ltr; unicode-bidi: embed; vertical-align: baseline; word-break: normal;\"><span style=\"font-size: 12pt; font-variant-numeric: normal; font-variant-east-asian: normal; vertical-align: baseline;\">Projet Centro de Salud de Gauthier</span></p>\r\n\r\n<p style=\"line-height: 150%; margin: 0pt 0in; text-indent: 0in; direction: ltr; unicode-bidi: embed; vertical-align: baseline; word-break: normal;\"><span style=\"font-size: 12pt; font-variant-numeric: normal; font-variant-east-asian: normal;\">Projet de la Fondation INVICTUS</span></p></span></div></span></div></span></div>', 'Ce portfolio est l’expression qu’aujourd\'hui il \nfaut penser autrement, de voir la ville comme cet ensemble indissociable, de le voir au', 'imagesproduit/photoDarlaKenyathaJOSEPHportrait253192.jpg', 'imagesproduit/photoDarlaKenyathaJOSEPHprofil240380.jpg', 'imagesproduit/CvDarlaKenyathaJOSEPH338870.pdf');

-- --------------------------------------------------------

--
-- Structure de la table `blog`
--

CREATE TABLE `blog` (
  `id_blog` int(11) NOT NULL,
  `name_blog` varchar(100) DEFAULT NULL,
  `libelle_blog` text DEFAULT NULL,
  `slide_blog1` text DEFAULT NULL,
  `slide_blog2` text DEFAULT NULL,
  `slide_blog3` text DEFAULT NULL,
  `autheur_blog` varchar(100) NOT NULL,
  `auteur_libelle_blog` text NOT NULL,
  `image_autheur_blog` text NOT NULL,
  `date_insert_blog` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `blog`
--

INSERT INTO `blog` (`id_blog`, `name_blog`, `libelle_blog`, `slide_blog1`, `slide_blog2`, `slide_blog3`, `autheur_blog`, `auteur_libelle_blog`, `image_autheur_blog`, `date_insert_blog`) VALUES
(4, 'Agir Seul', '<p>les gens agissent seul</p>', 'imagesproduit/DiapositiveAgirSeul1163072.jpg', 'imagesproduit/DiapositiveAgirSeul2826451.jpg', 'imagesproduit/DiapositiveAgirSeul3814863.jpg', 'kiki roro', 'l jrjrr rjrjrjjr fjfjfjjf f', 'imagesproduit/ImageAgirSeul4718983.jpg', '2022-12-22 22:52:53'),
(5, 'le deuxieme', '<div>Ce portfolio est l’expression qu’aujourd\'hui il faut penser autrement, de voir la ville comme cet ensemble indissociable, de le voir au<br></div>', 'imagesproduit/Diapositiveledeuxieme1427678.jpg', 'imagesproduit/Diapositiveledeuxieme2909205.jpg', 'imagesproduit/Diapositiveledeuxieme3848542.jpg', 'lolo lili', 'leooe ejejje eejejje ejejejeje ejejejj ejejejje ejejejej ejejejejeje eje', 'imagesproduit/Imageledeuxieme4999491.jpg', '2022-12-24 14:33:28'),
(6, 'le troisieme', '<p>Ce portfolio est l’expression qu’aujourd\'hui il faut penser autrement, de voir la ville comme cet ensemble indissociable, de le voir au<br></p>', 'imagesproduit/Diapositiveletroisieme1832636.jpg', 'imagesproduit/Diapositiveletroisieme2552476.jpg', 'imagesproduit/Diapositiveletroisieme3962635.jpg', 'lilo nana', 'kenw ejjje ejejeje eejjjeje eejeje ejejeje ejeej eejjeje ejejeje', 'imagesproduit/Imageletroisieme4994273.jpg', '2022-12-24 14:34:40'),
(7, 'le quatrieme', '<p>Ce portfolio est l’expression qu’aujourd\'hui il faut penser autrement, de voir la ville comme cet ensemble indissociable, de le voir au<br></p>', 'imagesproduit/Diapositivelequatrieme1173605.jpg', 'imagesproduit/Diapositivelequatrieme2618001.jpg', 'imagesproduit/Diapositivelequatrieme3360082.jpg', 'juju noiu', 'deeue e eejjeej eejjejee  ejejje eeejejeee ejeje ejejeje ejejej ejejeje', 'imagesproduit/Imagelequatrieme4940191.jpg', '2022-12-24 14:37:10');

-- --------------------------------------------------------

--
-- Structure de la table `categoryprojects`
--

CREATE TABLE `categoryprojects` (
  `idcategory` int(11) NOT NULL,
  `titre_category` varchar(100) DEFAULT NULL,
  `date_insert_categoryproject` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `categoryprojects`
--

INSERT INTO `categoryprojects` (`idcategory`, `titre_category`, `date_insert_categoryproject`) VALUES
(3, 'Maison', '2022-12-10 10:09:48'),
(4, 'Eglise', '2022-12-19 15:01:07');

-- --------------------------------------------------------

--
-- Structure de la table `commentaire_project`
--

CREATE TABLE `commentaire_project` (
  `id_commentaire` int(11) NOT NULL,
  `id_project` int(11) NOT NULL,
  `name_commentaire` varchar(80) DEFAULT NULL,
  `email_commentaire` varchar(50) DEFAULT NULL,
  `description_commentaire` varchar(300) DEFAULT NULL,
  `date_insert_commentaire` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `contact`
--

CREATE TABLE `contact` (
  `iddarla` int(11) NOT NULL,
  `phone` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `facebook` varchar(100) DEFAULT NULL,
  `linkdin` varchar(100) DEFAULT NULL,
  `instagram` varchar(100) DEFAULT NULL,
  `twitter` varchar(100) NOT NULL,
  `adressee` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `contact`
--

INSERT INTO `contact` (`iddarla`, `phone`, `email`, `facebook`, `linkdin`, `instagram`, `twitter`, `adressee`) VALUES
(9012, '+50948653118', 'kenya.joe16@gmail.com', 'https://web.facebook.com/darlakenyatha.joseph.92', 'https://www.linkedin.com/in/darla-kenyatha-joseph-72bb50211', 'https://www.instagram.com/darlakenyatha/', 'https://twitter.com/KenyathaJ0819', 'Delmas 33, petite place cazeauImpasse Lincoln#2');

-- --------------------------------------------------------

--
-- Structure de la table `langues`
--

CREATE TABLE `langues` (
  `id_langue` int(11) NOT NULL,
  `nom_langue` varchar(50) DEFAULT NULL,
  `maitrise_langue` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `langues`
--

INSERT INTO `langues` (`id_langue`, `nom_langue`, `maitrise_langue`) VALUES
(10, 'Grec', 30),
(11, 'Italien', 90);

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

CREATE TABLE `messages` (
  `id_contact` int(11) NOT NULL,
  `name_contact` varchar(50) DEFAULT NULL,
  `email_contact` varchar(80) DEFAULT NULL,
  `subject_contact` varchar(80) DEFAULT NULL,
  `message_contact` varchar(300) DEFAULT NULL,
  `date_contact` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `messages`
--

INSERT INTO `messages` (`id_contact`, `name_contact`, `email_contact`, `subject_contact`, `message_contact`, `date_contact`) VALUES
(14, 'Kelly Kensky', 'laguerrekelly.k@gmail.com', 'primero', 'je suis un primero et toi', '2022-12-12 14:25:04'),
(15, 'belpeyi', 'pyrrusphilome3108@gmail.com', 'non wap reve', 'je m\'aime aussi', '2022-12-19 16:02:04'),
(16, 'belpeyi', 'pyrrusphilome3108@gmail.com', 'non wap reve pi red', 'misye blofe', '2022-12-19 16:09:43'),
(17, 'belpeyi', 'pyrrusphilome3108@gmail.com', 'c bizarre', 'loll , c bon', '2022-12-19 16:10:55'),
(18, 'Fortin Bernadine', 'roben@gmail.com', 'je vefifie des choses', 'ok allons voir', '2023-05-12 14:31:13');

-- --------------------------------------------------------

--
-- Structure de la table `projects`
--

CREATE TABLE `projects` (
  `id_project` int(11) NOT NULL,
  `idcategory` int(11) NOT NULL,
  `name_project` varchar(100) DEFAULT NULL,
  `libelle_project` text DEFAULT NULL,
  `url_project` text DEFAULT NULL,
  `slide_project1` text DEFAULT NULL,
  `slide_project2` text DEFAULT NULL,
  `slide_project3` text DEFAULT NULL,
  `date_creation_project` date DEFAULT NULL,
  `date_insert_project` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `projects`
--

INSERT INTO `projects` (`id_project`, `idcategory`, `name_project`, `libelle_project`, `url_project`, `slide_project1`, `slide_project2`, `slide_project3`, `date_creation_project`, `date_insert_project`) VALUES
(18, 3, 'Maison De moi', ' portfolio ci-dessous présente différents projets, dev&#039;oirs et conception personnel dans le domaine de l’art et de l’architecture. Ainsi vous verrez dans les pages suivantes un mélange de style et d’interprétation dépendant à la fois du projet, de son contexte réel ou fictif, des atteintes du professeur et aussi des contraintes rencontrées lors de la conception. Sur ce, le portfolio en question présentera des plans en 2 dimensions, des modélisations 3D, des modèles de décorations d’intérieurs, des études sur certains projet et pour finir des dessins artistiques et DAO', 'imagesproduit/projetMaisonDemoi3.pdf', 'imagesproduit/slideMaisonDemoi31.jpg', 'imagesproduit/slideMaisonDemoi32.jpg', 'imagesproduit/slideMaisonDemoi33.jpg', '2020-12-25', '2022-12-10 10:19:30');

-- --------------------------------------------------------

--
-- Structure de la table `services`
--

CREATE TABLE `services` (
  `id_services` int(11) NOT NULL,
  `name_services` varchar(40) DEFAULT NULL,
  `description_service` text DEFAULT NULL,
  `url_image_service1` text NOT NULL,
  `url_image_service2` text NOT NULL,
  `url_image_service3` text NOT NULL,
  `date_insert_service` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `services`
--

INSERT INTO `services` (`id_services`, `name_services`, `description_service`, `url_image_service1`, `url_image_service2`, `url_image_service3`, `date_insert_service`) VALUES
(8, 'Decoration', 'les bons de la mama du mogoli du shishi', 'imagesproduit/ServiceDecoration1185864.jpg', 'imagesproduit/ServiceDecoration2545667.jpg', 'imagesproduit/ServiceDecoration3129292.jpg', '2022-12-24 19:13:55');

-- --------------------------------------------------------

--
-- Structure de la table `sliders`
--

CREATE TABLE `sliders` (
  `id_slide` int(11) NOT NULL,
  `titre_slide` varchar(100) DEFAULT NULL,
  `url_slide` text DEFAULT NULL,
  `statut` smallint(6) DEFAULT NULL,
  `sujet_slide` varchar(100) NOT NULL,
  `message_slide` varchar(300) NOT NULL,
  `date_insert_slide` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `sliders`
--

INSERT INTO `sliders` (`id_slide`, `titre_slide`, `url_slide`, `statut`, `sujet_slide`, `message_slide`, `date_insert_slide`) VALUES
(1, 'Darla en mini jupe', 'imagesproduit/1slide.jpg', 1, 'Les meilleurs services d&#039;architecture et de décoration intérieure', 'Les meilleurs services d&#039;architecture et de décoration intérieure dans mon domaine', '0000-00-00'),
(2, 'Darla en Casque', 'imagesproduit/2slide.jpg', 1, 'Les meilleurs services d&#039;architecture et de décoration intérieure du marche', 'Les meilleurs services d&#039;architecture et de décoration intérieure du marche dans mon domaine', '0000-00-00'),
(3, 'Darla Souriant', 'imagesproduit/3slide.jpg', 1, 'Les meilleurs services d&#039;architecture et de décoration intérieure du salon', 'Les meilleurs services d&#039;architecture et de décoration intérieure du salon dans mon domaine', '0000-00-00');

-- --------------------------------------------------------

--
-- Structure de la table `testimonials`
--

CREATE TABLE `testimonials` (
  `id_testimonial` int(11) NOT NULL,
  `name_company` varchar(100) DEFAULT NULL,
  `descriptions_tetstimonial` varchar(300) DEFAULT NULL,
  `url_image_company` text DEFAULT NULL,
  `date_insertion` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `testimonials`
--

INSERT INTO `testimonials` (`id_testimonial`, `name_company`, `descriptions_tetstimonial`, `url_image_company`, `date_insertion`) VALUES
(6, 'Kelly', 'les maisons sont horpair', 'imagesproduit/testimonialKelly889661.jpg', '2022-12-24 19:14:40'),
(7, 'Darla', 'le site est bon', 'imagesproduit/testimonialDarla501983.jpg', '2022-12-24 19:17:02');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `iddarla` int(11) NOT NULL,
  `username_darla` varchar(30) DEFAULT NULL,
  `password_darla` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`iddarla`, `username_darla`, `password_darla`) VALUES
(9012, 'Darla12', '$2y$10$sJe77cC8yW1lQWku4eZhou3ofG5vNaOtbYssKQQr8LqLp2btn8Qti');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`iddarla`);

--
-- Index pour la table `blog`
--
ALTER TABLE `blog`
  ADD PRIMARY KEY (`id_blog`);

--
-- Index pour la table `categoryprojects`
--
ALTER TABLE `categoryprojects`
  ADD PRIMARY KEY (`idcategory`),
  ADD UNIQUE KEY `titre_category` (`titre_category`);

--
-- Index pour la table `commentaire_project`
--
ALTER TABLE `commentaire_project`
  ADD PRIMARY KEY (`id_commentaire`),
  ADD KEY `fl_comment_proj` (`id_project`);

--
-- Index pour la table `contact`
--
ALTER TABLE `contact`
  ADD KEY `fk_contact_id` (`iddarla`);

--
-- Index pour la table `langues`
--
ALTER TABLE `langues`
  ADD PRIMARY KEY (`id_langue`);

--
-- Index pour la table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id_contact`);

--
-- Index pour la table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id_project`),
  ADD UNIQUE KEY `name_project` (`name_project`),
  ADD KEY `fk_project_id` (`idcategory`);

--
-- Index pour la table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id_services`),
  ADD UNIQUE KEY `name_services` (`name_services`);

--
-- Index pour la table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id_slide`);

--
-- Index pour la table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id_testimonial`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD KEY `fk_about_id` (`iddarla`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `blog`
--
ALTER TABLE `blog`
  MODIFY `id_blog` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `categoryprojects`
--
ALTER TABLE `categoryprojects`
  MODIFY `idcategory` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `commentaire_project`
--
ALTER TABLE `commentaire_project`
  MODIFY `id_commentaire` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT pour la table `langues`
--
ALTER TABLE `langues`
  MODIFY `id_langue` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `messages`
--
ALTER TABLE `messages`
  MODIFY `id_contact` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT pour la table `projects`
--
ALTER TABLE `projects`
  MODIFY `id_project` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT pour la table `services`
--
ALTER TABLE `services`
  MODIFY `id_services` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id_slide` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id_testimonial` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `commentaire_project`
--
ALTER TABLE `commentaire_project`
  ADD CONSTRAINT `fl_comment_proj` FOREIGN KEY (`id_project`) REFERENCES `projects` (`id_project`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `contact`
--
ALTER TABLE `contact`
  ADD CONSTRAINT `fk_contact_id` FOREIGN KEY (`iddarla`) REFERENCES `about` (`iddarla`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `fk_project_id` FOREIGN KEY (`idcategory`) REFERENCES `categoryprojects` (`idcategory`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD CONSTRAINT `fk_about_id` FOREIGN KEY (`iddarla`) REFERENCES `about` (`iddarla`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
