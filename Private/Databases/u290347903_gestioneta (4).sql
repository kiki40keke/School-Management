-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mer. 20 sep. 2023 à 00:50
-- Version du serveur : 10.4.28-MariaDB
-- Version de PHP : 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `u290347903_gestioneta`
--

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
('eta12345', 'Offrir des formations professionnelles de qualité supérieure, adaptées aux besoins du marché et des apprenants, dans un environnement propice à l\'apprentissage et à l\'épanouissement personnel.', '<p>Favoriser l\'acquisition de connaissances théoriques et pratiques pertinentes pour chaque domaine d\'étude, et encourager le développement des compétences professionnelles chez chaque apprenant.<br></p>', 'Être reconnus comme l\'une des meilleures écoles professionnelles en offrant des programmes de formation de qualité supérieure, adaptés aux besoins du marché, et en préparant des professionnels hautement qualifiés et compétents pour des carrières réussies.', '<div>L’Ecole de technologie Avancée (ETA), a été créée en juin 2015, par son Président Directeur Général, en l’occurrence Monsieur Shevens JACQUES, jeune dynamique et expérimenté, formé en administration Publique et diplômé en Communication sociale et entrepreneuriat. Cette institution de formation avait avant tout, comme mission et objectif, d’offrir des séances de formation sous forme de séminaires dans plusieurs domaines comme : la Technologie, l’entrepreneuriat, la gestion des ressources humaines, la planification et gestion de projet etc.</div><div><br></div><div>D’octobre 2015 à mai 2016, ETA a pu former, en partenariat avec deux (2) autres institutions, plus de 5000 jeunes écoliers et écolières sur l’importance de la technologie principalement dans les lycées et plusieurs quartiers de la zone métropolitaine de Port-au-Prince. De ces formations, ces jeunes ont reçu un certificat de formation. En conséquence, vu le nombre de demandes après chaque séance de formation, le PDG avait décidé d’ouvrir un centre de formation durant les vacances surtout pour dispenser des cours de base en informatique bureautique, cuisine et pâtisserie, dépannage d’ordinateur, carrelage, plomberie, auto-école, cosmétologie, infographie et dépannage cellulaire.</div><div>Quelques mois plus tard, notamment en octobre 2016, ETA va lancer officiellement sa première session, avec des cours en Hôtellerie et le tourisme et d’autres disciplines comme la communication et journalisme, l’entrepreneuriat et les langues vivantes dont l’anglais et l’espagnol. Aujourd’hui, la qualité de notre formation,  a permis à ETA d’avoir une place de choix entant qu’école professionnelle avec une forte demande.</div>', '<p>Nous croyons que chaque étudiant est unique et possède un potentiel immense. Notre école professionnelle s\'engage donc à offrir une éducation de qualité, qui tient compte des besoins individuels de chaque étudiant. Nous sommes convaincus que la clé de la réussite est de développer non seulement les compétences académiques, mais aussi les compétences pratiques et les aptitudes sociales. C\'est pourquoi notre devise est \"Savoir, agir, réussir\". Nous encourageons nos étudiants à appliquer leurs connaissances à des projets concrets, à travailler en équipe et à développer leur confiance en eux. Nous sommes fiers de voir nos diplômés réussir dans leur carrière et devenir des leaders dans leur communauté.</p><p>Notre école professionnelle s\'engage également à offrir un environnement d\'apprentissage inclusif et respectueux, où tous les étudiants sont encouragés à explorer leur créativité et leur curiosité. Nous sommes convaincus que l\'apprentissage doit être une expérience enrichissante et stimulante, qui inspire les étudiants à poursuivre leurs rêves et à réaliser leur potentiel. Nous nous efforçons de fournir les ressources et les soutiens nécessaires pour que chaque étudiant puisse atteindre ses objectifs. Nous sommes fiers d\'être une école qui valorise la diversité et l\'inclusion, et nous sommes déterminés à aider nos étudiants à devenir des citoyens du monde responsables et bien informés.<br><br></p>', 'img/379160presentation308458.jpg', 'img/459426philosophie994488.JPG');

-- --------------------------------------------------------

--
-- Structure de la table `admission_request`
--

CREATE TABLE `admission_request` (
  `id_admission_request` varchar(60) NOT NULL,
  `first_name_admission_request` varchar(80) DEFAULT NULL,
  `last_name_admission_request` varchar(80) DEFAULT NULL,
  `tel_admission_request` varchar(40) DEFAULT NULL,
  `email_admission_request` varchar(80) DEFAULT NULL,
  `address_admission_request` varchar(300) DEFAULT NULL,
  `id_vacation` int(11) DEFAULT NULL,
  `id_program` varchar(50) DEFAULT NULL,
  `notice_admission_request` varchar(300) DEFAULT NULL,
  `marketing_about` enum('Google','Médias sociaux','Agent de marketing','Amis') DEFAULT NULL,
  `course_online` enum('oui','non') DEFAULT NULL,
  `already_student` enum('probable','non') DEFAULT NULL,
  `registration_date_admission_request` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `admission_request`
--

INSERT INTO `admission_request` (`id_admission_request`, `first_name_admission_request`, `last_name_admission_request`, `tel_admission_request`, `email_admission_request`, `address_admission_request`, `id_vacation`, `id_program`, `notice_admission_request`, `marketing_about`, `course_online`, `already_student`, `registration_date_admission_request`) VALUES
('73173', 'essai', 'essaie', '38214903', 'kelykenskylaguerre@gmail.com', 'Delmas 33', 1, 'Prog-7661304', 'hhsh s sjsjjsjss  ssjsjsjjs ssjsjsjjs s sssjsjs s sjsjsjsjs s ssjsjs sssksks sskks', 'Google', 'non', 'non', '2023-09-04 17:19:48');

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
('ETA-7336-A-4357', 2, 'Directeur General', '', 'doc/ETA7336A4357983057.pdf', 'img/ETA7336A4357220037.png', b'1', '2023-05-08 23:22:42'),
('ETA-8077-A-0781', 4, 'Responsable des affaires académiques', NULL, 'doc/ETA8077A0781625974.pdf', 'img/ETA8077A0781648011.png', b'1', '2023-05-08 23:38:16');

-- --------------------------------------------------------

--
-- Structure de la table `affiliate_course`
--

CREATE TABLE `affiliate_course` (
  `id_course_program` int(11) NOT NULL,
  `id_session_program` int(11) DEFAULT NULL,
  `id_course` varchar(50) DEFAULT NULL,
  `registration_date_course_affiliate` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `affiliate_course`
--

INSERT INTO `affiliate_course` (`id_course_program`, `id_session_program`, `id_course`, `registration_date_course_affiliate`) VALUES
(1, 3, 'Course-4765067', '2023-06-12 07:49:58'),
(2, 3, 'Course-1945854', '2023-06-12 12:41:53'),
(4, 5, 'Course-4765067', '2023-06-12 12:50:49'),
(5, 5, 'Course-1945854', '2023-06-12 12:51:10'),
(6, 5, 'Course-143975', '2023-06-12 13:24:08'),
(7, 7, 'Course-7525819', '2023-06-16 21:17:07'),
(8, 9, 'Course-4008191', '2023-06-16 21:22:28'),
(9, 9, 'Course-447765', '2023-06-16 21:22:47'),
(10, 11, 'Course-3247144', '2023-06-16 21:45:23'),
(11, 11, 'Course-5513425', '2023-06-16 21:45:37'),
(13, 1, 'Course-1680981', '2023-06-16 23:33:39'),
(14, 3, 'Course-6703197', '2023-07-01 22:26:39'),
(15, 3, 'Course-8529996', '2023-07-01 22:27:00'),
(17, 1, 'Course-6703197', '2023-08-23 14:16:49'),
(21, 3, 'Course-1680981', '2023-09-14 09:42:31'),
(22, 3, 'Course-447765', '2023-09-14 09:43:01');

-- --------------------------------------------------------

--
-- Structure de la table `affiliation_student`
--

CREATE TABLE `affiliation_student` (
  `id_affiliation_student` varchar(60) NOT NULL,
  `id_student` varchar(60) DEFAULT NULL,
  `id_group_session` int(11) DEFAULT NULL,
  `id_program` varchar(50) DEFAULT NULL,
  `enabled_student` bit(1) DEFAULT NULL,
  `registration_date_affiliation` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `affiliation_student`
--

INSERT INTO `affiliation_student` (`id_affiliation_student`, `id_student`, `id_group_session`, `id_program`, `enabled_student`, `registration_date_affiliation`) VALUES
('37559', 'ETA-0144-E-3557', 1, 'Prog-3754619', b'1', '2023-09-08'),
('42872', 'ETA-3578-E-3270', 1, 'Prog-3754619', b'1', '2023-09-01'),
('52468', 'ETA-5016-E-0440', 1, 'Prog-3754619', b'1', '2023-09-14'),
('65855', 'ETA-9140-E-8407', 1, 'Prog-3754619', b'1', '2023-09-09'),
('87635', 'ETA-9425-E-1650', 1, 'Prog-3754619', b'1', '2023-09-05'),
('89534', 'ETA-2386-E-8864', 1, 'Prog-3754619', b'1', '2023-09-01'),
('97059', 'ETA-8785-E-8847', 1, 'Prog-3754619', b'1', '2023-09-02');

-- --------------------------------------------------------

--
-- Structure de la table `assignement_course_teacher`
--

CREATE TABLE `assignement_course_teacher` (
  `id_affiliate` int(11) NOT NULL,
  `id_teacher` varchar(60) DEFAULT NULL,
  `id_course_program` int(11) DEFAULT NULL,
  `id_group_session` int(11) DEFAULT NULL,
  `registration_date_affiliate` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `assignement_course_teacher`
--

INSERT INTO `assignement_course_teacher` (`id_affiliate`, `id_teacher`, `id_course_program`, `id_group_session`, `registration_date_affiliate`) VALUES
(5, 'ETA-5559-P-4995', 6, 1, '2023-06-12 13:28:19'),
(7, 'ETA-5559-P-4995', 5, 1, '2023-06-16 16:37:41'),
(8, 'ETA-9520-P-3510', 9, 1, '2023-06-16 21:23:16'),
(10, 'ETA-0800-P-4027', 8, 1, '2023-06-16 21:26:21'),
(11, 'ETA-3035-P-9165', 10, 2, '2023-06-16 21:47:42');

-- --------------------------------------------------------

--
-- Structure de la table `awards`
--

CREATE TABLE `awards` (
  `id_awards` varchar(60) NOT NULL,
  `id_course_program` int(11) DEFAULT NULL,
  `id_group_session` int(11) DEFAULT NULL,
  `registration_date_awards` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `awards`
--

INSERT INTO `awards` (`id_awards`, `id_course_program`, `id_group_session`, `registration_date_awards`) VALUES
('awards-2359659', 15, 1, '2023-09-14'),
('awards-3757140', 1, 1, '2023-09-14'),
('awards-6587984', 2, 1, '2023-09-14'),
('awards-7674364', 21, 1, '2023-09-14'),
('awards-8018894', 14, 1, '2023-09-14'),
('awards-88824', 22, 1, '2023-09-14');

-- --------------------------------------------------------

--
-- Structure de la table `classroom`
--

CREATE TABLE `classroom` (
  `id_classroom` int(11) NOT NULL,
  `name_classroom` varchar(255) DEFAULT NULL,
  `registration_date_classroom` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `classroom`
--

INSERT INTO `classroom` (`id_classroom`, `name_classroom`, `registration_date_classroom`) VALUES
(1, 'Zaphira', '2023-05-21 15:31:22'),
(2, 'Diamant noir', '2023-06-12 14:57:11');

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
  `id_course` varchar(50) NOT NULL,
  `name_course` varchar(150) DEFAULT NULL,
  `registration_date_course` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `course`
--

INSERT INTO `course` (`id_course`, `name_course`, `registration_date_course`) VALUES
('Course-143975', 'Comptabilité I', '2023-06-08 22:48:50'),
('Course-1680981', 'Statistique', '2023-06-16 23:31:15'),
('Course-1780929', 'Access', '2023-06-16 21:19:49'),
('Course-1945854', 'Gestion des PME', '2023-06-11 17:50:26'),
('Course-2636711', 'Protocole', '2023-06-16 23:32:33'),
('Course-3010253', 'Entrepeunariat', '2023-07-01 22:25:13'),
('Course-3247144', 'Circuit électrique', '2023-06-16 21:44:02'),
('Course-4008191', 'Initiation a l\'informatique', '2023-06-16 21:19:22'),
('Course-447765', 'Word', '2023-06-16 21:20:01'),
('Course-4765067', 'espagnole', '2023-06-11 22:22:27'),
('Course-5513425', 'Analogie', '2023-06-16 21:44:31'),
('Course-6469744', 'Excel', '2023-06-16 21:20:11'),
('Course-6703197', 'Math financière', '2023-07-01 22:25:30'),
('Course-6944476', 'Methodologie', '2023-06-09 17:09:29'),
('Course-7525819', 'anglais', '2023-06-11 22:21:20'),
('Course-8038916', 'PowerPoint', '2023-06-16 21:20:24'),
('Course-8529996', 'Français Commerciale', '2023-06-16 21:20:36');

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
  `picture_emp` text DEFAULT NULL,
  `statut_emp` bit(1) DEFAULT NULL,
  `registration_date_emp` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `employee`
--

INSERT INTO `employee` (`id_emp`, `id_person`, `function_emp`, `description_emp`, `url_cv_emp`, `picture_emp`, `statut_emp`, `registration_date_emp`) VALUES
('ETA-6835-M-2036', 24, 'Gerant lakou', '', NULL, NULL, b'1', '2023-07-24 16:25:53'),
('ETA-7513-M-2578', 25, 'secrétaire financier', '', '', 'img/ETA7513M2578453816.webp', b'1', '2023-07-23 17:43:16');

-- --------------------------------------------------------

--
-- Structure de la table `evaluation`
--

CREATE TABLE `evaluation` (
  `id_evaluation` varchar(60) NOT NULL,
  `id_awards` varchar(60) DEFAULT NULL,
  `type_evaluation` enum('Intra','Final','Reprise') DEFAULT NULL,
  `registration_date_evaluation` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `evaluation`
--

INSERT INTO `evaluation` (`id_evaluation`, `id_awards`, `type_evaluation`, `registration_date_evaluation`) VALUES
('awards-2359659-Final', 'awards-2359659', 'Final', '2023-09-14'),
('awards-2359659-Intra', 'awards-2359659', 'Intra', '2023-09-14'),
('awards-3757140-Final', 'awards-3757140', 'Final', '2023-09-14'),
('awards-3757140-Intra', 'awards-3757140', 'Intra', '2023-09-14'),
('awards-6587984-Final', 'awards-6587984', 'Final', '2023-09-14'),
('awards-6587984-Intra', 'awards-6587984', 'Intra', '2023-09-14'),
('awards-7674364-Final', 'awards-7674364', 'Final', '2023-09-14'),
('awards-8018894-Final', 'awards-8018894', 'Final', '2023-09-14'),
('awards-8018894-Intra', 'awards-8018894', 'Intra', '2023-09-14'),
('awards-88824-Final', 'awards-88824', 'Final', '2023-09-14'),
('awards-88824-Intra', 'awards-88824', 'Intra', '2023-09-14');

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

--
-- Déchargement des données de la table `fee_program`
--

INSERT INTO `fee_program` (`id_fee_program`, `id_program`, `id_session_promo`, `registration_fee`, `entrance_fee`, `enabled_month_fee`, `session_or_month_fee`, `total_fee_program`, `details_fee_program`, `registration_date_fee_program`) VALUES
(1, 'Prog-3754619', 1, 1000.00, 4000.00, 'oui', 1000.00, 20000.00, '<p>ce frais sera remplis par le sueur de tes front</p>', '2023-05-23 15:43:36'),
(3, 'Prog-1517671', 1, 300.00, 500.00, 'oui', 200.00, 7000.00, '<p>les details sont on a juste besoin de faire un faux pas</p>', '2023-08-23 10:36:56');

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
(7, 'Groupe de danse dans la graduation en 2021', 'img/953919gallery163222.jpg', '2023-05-09 13:05:25'),
(8, 'Madame Jacques Sheevens', 'img/850781gallery563546.JPG', '2023-06-18 07:26:36'),
(9, 'Pratique étudiants de cuisine', 'img/283091gallery752298.jpg', '2023-06-18 07:27:09'),
(10, 'Pratique étudiants de cuisine', 'img/36171gallery487601.jpg', '2023-06-18 07:27:23'),
(11, 'Pratique étudiants de cuisine', 'img/562051gallery36125.jpg', '2023-06-18 07:27:33'),
(12, 'graduation', 'img/859697gallery961371.jpg', '2023-06-18 07:28:05'),
(13, 'Passation de flambeau', 'img/219327gallery621895.jpg', '2023-06-18 07:28:35'),
(14, 'Passation de flambeau', 'img/843673gallery388739.jpg', '2023-06-18 07:28:47'),
(15, 'Danseuse de Graduation', 'img/415911gallery780174.jpg', '2023-06-18 07:29:25'),
(16, 'Pratique Informatique avec le Professeur Kely Kensky Laguerre', 'img/345095gallery413754.JPG', '2023-06-18 07:30:01'),
(17, 'Pratique Informatique Word', 'img/722285gallery302518.JPG', '2023-06-18 07:30:18'),
(18, 'Pratique Informatique', 'img/868196gallery860110.JPG', '2023-06-18 07:30:33'),
(19, 'Graduation', 'img/761945gallery147681.JPG', '2023-06-18 07:30:50'),
(20, 'Graduation', 'img/927133gallery667144.JPG', '2023-06-18 07:31:04'),
(21, 'Graduation', 'img/994719gallery10881.JPG', '2023-06-18 07:31:27'),
(22, 'ETA 4eme Promotion', 'img/528210gallery917406.jpg', '2023-06-18 07:32:06'),
(23, 'Graduation', 'img/786401gallery35465.jpg', '2023-06-18 07:32:45');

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

--
-- Déchargement des données de la table `group_session`
--

INSERT INTO `group_session` (`id_group_session`, `id_session_promo`, `id_vacation`, `group_session_number`) VALUES
(1, 1, 1, 1),
(2, 1, 2, 1),
(3, 1, 3, 1),
(4, 1, 4, 1),
(5, 1, 4, 2);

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
(2, '1239767890', 'JACQUES', 'Shevens', 'Masculin', 'Marié(e)', 'Inconnu', '48367589', NULL, 'infoetadm@gmail.com', 'delmas 51 rue dodo', 42, NULL, 53, '2007-06-14', 'non', '2023-05-08 23:22:41'),
(4, '0987612345', 'Jocelyn', 'Fleuridor', 'Masculin', 'Célibataire', 'A+', '37219528', NULL, 'fleu@gmail.com', 'delmas 66 rue bois', 51, NULL, 49, '2002-03-15', 'non', '2023-05-08 23:38:15'),
(5, '2345611109', 'Laguerre', 'Kely Kensky', 'Masculin', 'Célibataire', 'Inconnu', '38214803', NULL, 'laguerrekelly.k@gmail.com', '12, rue de l’union mais gâté, Haïti', 39, NULL, 39, '1998-03-30', 'oui', '2023-05-08 23:41:57'),
(9, '9834571200', 'Jonas', 'Compère', 'Masculin', 'Marié(e)', 'A+', '50493993', '', 'toto@gmail.com', 'delmas 85 rue kiki', 53, '', 53, '2018-05-01', 'oui', '2023-05-24 09:59:37'),
(19, '0101010101', 'rkrkrkr', 'krkrkr', 'Féminin', 'Divorcé(e)', 'A-', '23456789', '', 'eju@hdj.com', 'rjjr rjrjrj rrjrrk rkrrl', 53, '', 53, '2018-05-03', 'oui', '2023-05-31 17:48:01'),
(22, '3456187831', 'begom', 'dema', 'Masculin', 'Divorcé(e)', 'A-', '34567809', '', 'lolo@hotmail.com', 'delmas 78 rue 32', 53, '', 53, '2018-05-10', 'oui', '2023-06-02 08:09:42'),
(23, '4571284931', 'siso', 'kiko', 'Masculin', 'Marié(e)', 'B+', '25681203', '', 'kis@hotmail.com', 'petion ville rue lamarre', 52, '', 49, '2018-01-17', 'oui', '2023-06-02 08:36:16'),
(24, '2637277810', 'akaza', 'doma', 'Masculin', 'Divorcé(e)', 'B+', '24678901', NULL, 'kelykenskylaguerre@gmail.com', 'dj ddkdkd dkdkdkd dkdkdkd ddkkdkdd  ddkkd', 53, NULL, 53, '2018-05-31', 'oui', '2023-06-02 09:15:24'),
(25, '1272829199', 'doma', 'akaza', 'Féminin', 'Marié(e)', 'Inconnu', '34567890', NULL, 'akaza@gmail.com', 'petion ville rue lamarre', 49, NULL, 53, '2018-05-09', 'oui', '2023-06-02 09:28:54'),
(26, '6472878291', 'mona', 'zizi', 'Masculin', 'Divorcé(e)', 'A-', '23456789', '', 'deo@gmail.com', 'kima zone rural', 53, '', 53, '2018-06-01', 'oui', '2023-06-02 15:49:56'),
(44, NULL, 'Jean', 'Steeve', 'Masculin', 'Célibataire', 'A+', '34567801', NULL, 'steve@gmail.com', 'delmas 334 # 28', 53, NULL, 50, '2013-09-05', 'oui', '2023-09-14 10:05:16'),
(45, '3478901821', 'Guerrier', 'Donald', 'Masculin', 'Célibataire', 'B-', '45678901', NULL, 'guerrier@gmail.com', 'delmas 56 # 21', 52, NULL, 51, '2009-03-14', 'non', '2023-09-14 10:09:04'),
(46, NULL, 'Pierre', 'Michel', 'Masculin', 'Divorcé(e)', 'AB+', '56789012', NULL, 'michel@gmail.com', 'dilo god dkdkkd', 50, NULL, 53, '2006-07-05', 'oui', '2023-09-14 10:12:49'),
(47, NULL, 'Dara', 'Marc', 'Masculin', 'Célibataire', 'A+', '34567809', NULL, 'dara@yahoo.com', 'Delmas fdjdd', 39, NULL, 50, '2010-07-22', 'non', '2023-09-14 10:24:08'),
(48, NULL, 'JACQUES', 'Darla', 'Féminin', 'Divorcé(e)', 'B+', '45789231', NULL, 'darla@gmail.com', 'Delmas 33 rue', 39, NULL, 50, '2013-09-12', 'oui', '2023-09-14 10:26:26'),
(49, NULL, 'bella', 'Thara', 'Masculin', 'Célibataire', 'A+', '34567891', NULL, 'bella@gmail.com', 'Delmas 578', 39, NULL, 49, '2013-09-05', 'non', '2023-09-14 10:30:00'),
(50, NULL, 'JACQUES', 'Esther', 'Féminin', 'Célibataire', 'B-', '45678905', NULL, 'esther@gmail.com', 'Delmas 335', 39, NULL, 50, '2013-09-12', 'oui', '2023-09-14 10:34:25');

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
('Prog-4227981', 9, 3, 'Cuisine et pâtisserie', '<p>pas de description et vous savez&nbsp;</p>', '<p>pas de description et vous savez&nbsp;<br></p>', '<p>pas de description et vous savez&nbsp;<br></p>', 'img/Prog4227981377415.jpg', 'pas de description et vous savez', b'1', '2023-06-18 07:49:08'),
('Prog-5233865', 4, 9, 'Electricité bâtiment', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog5233865323712.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:46:58'),
('Prog-5236107', 4, 9, 'Plomberie', '<p>dk dkddddddddddddddddddddd&nbsp; dkdkd</p>', '<p>djjs sjsjssssssssss ssksskss skssss</p>', '<p>sss s sssjsssssssssss ssjssjssjsjs</p>', 'img/Prog5236107329767.jpg', 'ssb s sshshhss ssssjsjsjsjsjs ssjjsjjjss sss', b'1', '2023-06-18 07:52:36'),
('Prog-5892928', 6, 12, 'Comptabilité informatisée', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog5892928484307.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:13:47'),
('Prog-6193877', 4, 13, 'Maquillage professionnel', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog6193877119555.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 11:03:40'),
('Prog-6339906', 6, 10, 'Hôtellerie et tourisme', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog6339906471827.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:56:40'),
('Prog-6366967', 8, 5, 'Secrétariat trilingue', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog6366967968888.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:49:48'),
('Prog-6800182', 4, 6, 'Carrelage', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog6800182842219.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:31:50'),
('Prog-7286526', 8, 1, 'Techniques Supérieures en Informatiques', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog7286526554843.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:35:29'),
('Prog-7661304', 4, 1, 'Informatique Bureautique', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog7661304302486.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:10:41'),
('Prog-9354519', 5, 8, ' Entrepreneuriat et gestion d’entreprise', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', '<p>ce programme n\'a pas de description<br></p>', 'img/Prog9354519149458.jpg', 'ce programme n&#039;a pas de description', b'1', '2023-05-09 10:42:23'),
('Prog-9599333', 7, 7, 'Marketing et relations publiques', '<p>shss s sjsjsjss sjjsjs ssjjsjss sjsjsjsjjs sjsjsjsss sjsjs</p>', '<p>sashhss shjssjsjs sjsjsjs sjsjsss sskks</p>', '<p>ssjsss&nbsp; ssjssjjjs ssskksss sskkksss ksks s s</p>', 'img/Prog9599333601214.jpg', 'sslss skskskskss ssksksss sksksskss s  ss', b'1', '2023-06-18 07:57:58'),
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
(8, 24, '2023-05-02 10:39:55'),
(9, 9, '2023-06-18 10:09:00');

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
  `id_rating` varchar(60) NOT NULL,
  `id_evaluation` varchar(60) DEFAULT NULL,
  `id_student` varchar(60) DEFAULT NULL,
  `value_rating` double DEFAULT NULL,
  `registration_date_rating` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `rating`
--

INSERT INTO `rating` (`id_rating`, `id_evaluation`, `id_student`, `value_rating`, `registration_date_rating`) VALUES
('rating-1282706', 'awards-88824-Final', 'ETA-8785-E-8847', 78, '2023-09-14'),
('rating-1354977', 'awards-2359659-Intra', 'ETA-9425-E-1650', 58, '2023-09-14'),
('rating-1422709', 'awards-88824-Intra', 'ETA-8785-E-8847', 70, '2023-09-14'),
('rating-1835570', 'awards-2359659-Intra', 'ETA-5016-E-0440', 45, '2023-09-14'),
('rating-1838740', 'awards-88824-Final', 'ETA-0144-E-3557', 10, '2023-09-14'),
('rating-1934482', 'awards-88824-Intra', 'ETA-5016-E-0440', 70, '2023-09-14'),
('rating-197002', 'awards-88824-Intra', 'ETA-9425-E-1650', 100, '2023-09-14'),
('rating-1981716', 'awards-6587984-Intra', 'ETA-2386-E-8864', 90, '2023-09-14'),
('rating-2003097', 'awards-3757140-Final', 'ETA-9425-E-1650', 70, '2023-09-14'),
('rating-2060044', 'awards-6587984-Final', 'ETA-8785-E-8847', 45, '2023-09-14'),
('rating-2167578', 'awards-3757140-Final', 'ETA-2386-E-8864', 67, '2023-09-14'),
('rating-2481195', 'awards-88824-Final', 'ETA-9140-E-8407', 58, '2023-09-14'),
('rating-2539841', 'awards-88824-Final', 'ETA-5016-E-0440', 73, '2023-09-14'),
('rating-2612155', 'awards-3757140-Final', 'ETA-5016-E-0440', 100, '2023-09-14'),
('rating-2866912', 'awards-2359659-Final', 'ETA-9425-E-1650', 69, '2023-09-14'),
('rating-2888115', 'awards-2359659-Intra', 'ETA-0144-E-3557', 67, '2023-09-14'),
('rating-3119212', 'awards-3757140-Intra', 'ETA-5016-E-0440', 56, '2023-09-14'),
('rating-3134831', 'awards-6587984-Intra', 'ETA-9140-E-8407', 15, '2023-09-14'),
('rating-3342722', 'awards-2359659-Final', 'ETA-2386-E-8864', 90, '2023-09-14'),
('rating-3510134', 'awards-8018894-Intra', 'ETA-8785-E-8847', 85, '2023-09-14'),
('rating-3526123', 'awards-6587984-Final', 'ETA-9140-E-8407', 67, '2023-09-14'),
('rating-3532251', 'awards-88824-Intra', 'ETA-2386-E-8864', 59, '2023-09-14'),
('rating-360200', 'awards-2359659-Final', 'ETA-3578-E-3270', 60, '2023-09-14'),
('rating-3623003', 'awards-88824-Intra', 'ETA-9140-E-8407', 94, '2023-09-14'),
('rating-3773230', 'awards-6587984-Final', 'ETA-9425-E-1650', 78, '2023-09-14'),
('rating-3846321', 'awards-2359659-Final', 'ETA-8785-E-8847', 82, '2023-09-14'),
('rating-3977296', 'awards-2359659-Intra', 'ETA-2386-E-8864', 60, '2023-09-14'),
('rating-3992548', 'awards-2359659-Final', 'ETA-5016-E-0440', 48, '2023-09-14'),
('rating-4119158', 'awards-7674364-Final', 'ETA-0144-E-3557', 79, '2023-09-14'),
('rating-4355537', 'awards-8018894-Final', 'ETA-9140-E-8407', 100, '2023-09-14'),
('rating-4447551', 'awards-8018894-Intra', 'ETA-9140-E-8407', 12, '2023-09-14'),
('rating-4595491', 'awards-2359659-Intra', 'ETA-9140-E-8407', 80, '2023-09-14'),
('rating-4775842', 'awards-8018894-Intra', 'ETA-5016-E-0440', 90, '2023-09-14'),
('rating-4782537', 'awards-2359659-Final', 'ETA-9140-E-8407', 33, '2023-09-14'),
('rating-4927740', 'awards-88824-Final', 'ETA-9425-E-1650', 89, '2023-09-14'),
('rating-5005100', 'awards-88824-Intra', 'ETA-0144-E-3557', 69, '2023-09-14'),
('rating-5013928', 'awards-3757140-Intra', 'ETA-2386-E-8864', 78, '2023-09-14'),
('rating-5014032', 'awards-8018894-Final', 'ETA-5016-E-0440', 56, '2023-09-14'),
('rating-5051835', 'awards-6587984-Intra', 'ETA-8785-E-8847', 34, '2023-09-14'),
('rating-5115188', 'awards-3757140-Final', 'ETA-8785-E-8847', 95, '2023-09-14'),
('rating-5167665', 'awards-8018894-Final', 'ETA-9425-E-1650', 68, '2023-09-14'),
('rating-5460576', 'awards-3757140-Final', 'ETA-9140-E-8407', 30, '2023-09-14'),
('rating-5984285', 'awards-8018894-Final', 'ETA-3578-E-3270', 41, '2023-09-14'),
('rating-6072411', 'awards-6587984-Intra', 'ETA-9425-E-1650', 60, '2023-09-14'),
('rating-6107028', 'awards-2359659-Final', 'ETA-0144-E-3557', 90, '2023-09-14'),
('rating-6255007', 'awards-88824-Intra', 'ETA-3578-E-3270', 90, '2023-09-14'),
('rating-6368301', 'awards-2359659-Intra', 'ETA-8785-E-8847', 70, '2023-09-14'),
('rating-6538755', 'awards-7674364-Final', 'ETA-9425-E-1650', 78, '2023-09-14'),
('rating-6592945', 'awards-8018894-Intra', 'ETA-3578-E-3270', 78, '2023-09-14'),
('rating-6661134', 'awards-8018894-Intra', 'ETA-0144-E-3557', 100, '2023-09-14'),
('rating-6681983', 'awards-3757140-Intra', 'ETA-9425-E-1650', 58, '2023-09-14'),
('rating-6910957', 'awards-8018894-Intra', 'ETA-2386-E-8864', 44, '2023-09-14'),
('rating-6997860', 'awards-7674364-Final', 'ETA-8785-E-8847', 100, '2023-09-14'),
('rating-7015931', 'awards-88824-Final', 'ETA-3578-E-3270', 60, '2023-09-14'),
('rating-7166619', 'awards-3757140-Final', 'ETA-0144-E-3557', 70, '2023-09-14'),
('rating-7483869', 'awards-8018894-Intra', 'ETA-9425-E-1650', 83, '2023-09-14'),
('rating-7535589', 'awards-7674364-Final', 'ETA-9140-E-8407', 56, '2023-09-14'),
('rating-7551348', 'awards-6587984-Final', 'ETA-2386-E-8864', 90, '2023-09-14'),
('rating-777502', 'awards-3757140-Intra', 'ETA-9140-E-8407', 100, '2023-09-14'),
('rating-7966608', 'awards-6587984-Final', 'ETA-5016-E-0440', 71, '2023-09-14'),
('rating-8297069', 'awards-3757140-Intra', 'ETA-3578-E-3270', 90, '2023-09-14'),
('rating-8570703', 'awards-7674364-Final', 'ETA-5016-E-0440', 92, '2023-09-14'),
('rating-8889737', 'awards-8018894-Final', 'ETA-2386-E-8864', 90, '2023-09-14'),
('rating-8940309', 'awards-6587984-Intra', 'ETA-0144-E-3557', 80, '2023-09-14'),
('rating-9024118', 'awards-7674364-Final', 'ETA-2386-E-8864', 79, '2023-09-14'),
('rating-9144356', 'awards-3757140-Intra', 'ETA-8785-E-8847', 13, '2023-09-14'),
('rating-9154948', 'awards-6587984-Final', 'ETA-0144-E-3557', 100, '2023-09-14'),
('rating-9502055', 'awards-6587984-Intra', 'ETA-5016-E-0440', 70, '2023-09-14'),
('rating-9515820', 'awards-3757140-Final', 'ETA-3578-E-3270', 56, '2023-09-14'),
('rating-9809684', 'awards-88824-Final', 'ETA-2386-E-8864', 92, '2023-09-14'),
('rating-9827583', 'awards-8018894-Final', 'ETA-0144-E-3557', 84, '2023-09-14'),
('rating-990178', 'awards-2359659-Intra', 'ETA-3578-E-3270', 100, '2023-09-14'),
('rating-9915950', 'awards-7674364-Final', 'ETA-3578-E-3270', 77, '2023-09-14'),
('rating-999849', 'awards-6587984-Final', 'ETA-3578-E-3270', 78, '2023-09-14');

-- --------------------------------------------------------

--
-- Structure de la table `register_user`
--

CREATE TABLE `register_user` (
  `id_user` int(11) NOT NULL,
  `email_person` varchar(80) DEFAULT NULL,
  `id_role` varchar(1) DEFAULT NULL,
  `code` int(11) DEFAULT NULL,
  `date_expiration` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `role_user`
--

CREATE TABLE `role_user` (
  `id_role` varchar(1) NOT NULL,
  `role` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `role_user`
--

INSERT INTO `role_user` (`id_role`, `role`) VALUES
('A', 'Administrateur'),
('M', 'Employé');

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
  `end_time` time DEFAULT NULL,
  `registration_date_schedule` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `schedule`
--

INSERT INTO `schedule` (`id_schedule`, `id_affiliate`, `id_classroom`, `day_of_week`, `start_time`, `end_time`, `registration_date_schedule`) VALUES
(3, 5, 1, 'Lundi', '08:00:00', '10:00:00', '2023-06-16 16:56:27'),
(4, 5, 2, 'Mardi', '10:00:00', '12:00:00', '2023-06-16 16:57:27'),
(5, 7, 2, 'Mercredi', '09:00:00', '11:00:00', '2023-06-16 17:51:42'),
(8, 8, 1, 'Mercredi', '08:00:00', '10:00:00', '2023-06-16 21:24:03'),
(10, 10, 2, 'Vendredi', '14:00:00', '16:00:00', '2023-06-16 21:27:07'),
(11, 7, 1, 'Lundi', '10:00:00', '12:00:00', '2023-06-16 21:40:40'),
(12, 11, 1, 'Jeudi', '08:00:00', '10:00:00', '2023-06-16 21:48:18');

-- --------------------------------------------------------

--
-- Structure de la table `select_country`
--

CREATE TABLE `select_country` (
  `id_select_country` int(11) NOT NULL,
  `id_country` int(11) DEFAULT NULL,
  `id_person` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `select_country`
--

INSERT INTO `select_country` (`id_select_country`, `id_country`, `id_person`) VALUES
(4, 2, 4),
(5, 4, 4),
(8, 4, 25),
(9, 6, 25),
(30, 2, 44),
(31, 4, 44),
(32, 4, 47),
(33, 4, 50),
(34, 1, 2),
(35, 3, 2);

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

--
-- Déchargement des données de la table `session_program`
--

INSERT INTO `session_program` (`id_session_program`, `id_program`, `number_session_program`, `registration_date_session_program`) VALUES
(1, 'Prog-1367153', 1, '2023-05-23 19:44:40'),
(3, 'Prog-3754619', 1, '2023-06-03 19:41:05'),
(5, 'Prog-3069317', 1, '2023-06-12 12:50:25'),
(6, 'Prog-3069317', 2, '2023-06-12 12:50:29'),
(7, 'Prog-2520256', 1, '2023-06-16 21:16:44'),
(8, 'Prog-2520256', 2, '2023-06-16 21:16:47'),
(9, 'Prog-7286526', 1, '2023-06-16 21:21:35'),
(10, 'Prog-7286526', 2, '2023-06-16 21:21:38'),
(11, 'Prog-5233865', 1, '2023-06-16 21:43:23'),
(12, 'Prog-5233865', 2, '2023-06-16 21:43:26'),
(15, 'Prog-1367153', 2, '2023-08-23 13:54:26');

-- --------------------------------------------------------

--
-- Structure de la table `session_promotion`
--

CREATE TABLE `session_promotion` (
  `id_session_promo` int(11) NOT NULL,
  `start_session` date DEFAULT NULL,
  `registration_date_session` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `session_promotion`
--

INSERT INTO `session_promotion` (`id_session_promo`, `start_session`, `registration_date_session`) VALUES
(1, '2023-05-28', '2023-05-22 19:11:41'),
(4, '2023-10-17', '2023-09-18 19:51:15');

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
('eta12345', 'https://web.facebook.com/ecoletechnologie', 'https://www.instagram.com/ecoletechnologie/', 'https://twitter.com/home?lang=fr', 'https://www.linkedin.com/feed/', 'https://www.youtube.com/channel/UCxsNos2dbihfsR2wH657AuQ', 'https://github.com/', 'https://vimeo.com/fr/');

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

--
-- Déchargement des données de la table `student`
--

INSERT INTO `student` (`id_student`, `id_person`, `study_level_student`, `last_school_student`, `statut_student`, `picture_student`, `registration_date_student`) VALUES
('ETA-0144-E-3557', 48, 'Maîtrise (Master\'s)', 'Falculte banan', b'1', 'img\\ETA0144E355773735.webp', '2023-09-14 10:26:26'),
('ETA-2386-E-8864', 45, 'Doctorat (PhD)', 'Falculte banan', b'1', 'img\\ETA2386E8864906330.webp', '2023-09-14 10:09:04'),
('ETA-3578-E-3270', 47, 'Diplôme d\'études professionnelles (DEP)', 'Falculte banan', b'1', 'img\\ETA3578E3270480651.webp', '2023-09-14 10:24:08'),
('ETA-5016-E-0440', 44, 'Diplôme d\'études secondaires', 'le monde des saint', b'1', 'img\\ETA5016E0440808401.webp', '2023-09-14 10:05:16'),
('ETA-8785-E-8847', 46, 'Bachelor\'s Degree (Licence)', 'Falculte banan', b'1', 'img\\ETA8785E8847219745.webp', '2023-09-14 10:12:49'),
('ETA-9140-E-8407', 50, 'Diplôme d\'études secondaires', 'le monde des saint', b'1', 'img\\ETA9140E8407709504.webp', '2023-09-14 10:34:25'),
('ETA-9425-E-1650', 49, 'Diplôme d\'études secondaires', 'le monde des saint', b'1', 'img\\ETA9425E1650973506.webp', '2023-09-14 10:30:00');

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

--
-- Déchargement des données de la table `teacher`
--

INSERT INTO `teacher` (`id_teacher`, `id_person`, `description_teacher`, `url_cv_teacher`, `picture_teacher`, `statut_teacher`, `registration_date_teacher`) VALUES
('ETA-0800-P-4027', 24, 'professeur avec code diviser', NULL, NULL, 1, '2023-06-02 09:15:24'),
('ETA-3035-P-9165', 22, 'les missions  d&#039;un peof', NULL, NULL, 1, '2023-06-02 08:09:42'),
('ETA-3564-P-4253', 23, 'exemple idmember', NULL, NULL, 1, '2023-06-02 08:36:16'),
('ETA-5289-P-5789', 19, 'je e eekekeke eeekkekee ekekeke ekeke', NULL, NULL, 0, '2023-05-31 17:48:01'),
('ETA-5559-P-4995', 4, 'c&#039;est un bon professeur', 'doc/ETA5559P4995515736.pdf', 'img/ETA5559P4995369860.webp', 1, '2023-06-12 13:20:32'),
('ETA-7484-P-2196', 26, 'nouveau professeur avec parametre dehors', NULL, NULL, 1, '2023-06-02 15:49:57'),
('ETA-7580-P-0992', 9, '', NULL, NULL, 1, '2023-05-24 09:59:38'),
('ETA-9520-P-3510', 25, 'code error diviser', NULL, NULL, 1, '2023-06-02 09:28:55');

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
(7, 'Sonia Olivier', 'Hôtellerie et tourisme', 'Grâce à mon diplôme en hôtellerie et tourisme, j&#039;ai acquis les compétences et les connaissances nécessaires pour réussir dans ce domaine en constante évolution. Les stages pratiques et les cours théoriques m&#039;ont permis de développer ma capacité à travailler en équipe, à communiquer efficacement avec les clients et à gérer les situations difficiles avec calme et professionnalisme. J&#039;ai également appris à m&#039;adapter rapidement aux changements et à résoudre les problèmes de manière créative. Mon diplôme en hôtellerie et tourisme m&#039;a ouvert les portes de nombreuses opportunités professionnelles passionnantes, et je suis fier de faire partie de cette industrie dynamique.', 'img\\testimonialSoniaOlivier526714.JPG', '2023-05-09 12:39:43'),
(8, 'Compère Jonas', 'Technique Douanière', 'La formation en Technique Douanière m&#039;a ouvert de nombreuses portes professionnelles dans le domaine du commerce international, en me dotant des compétences pratiques et théoriques nécessaires pour travailler efficacement dans le secteur de la douane et de la logistique.', 'img/testimonialCompreJonas260290.JPG', '2023-05-09 12:40:36'),
(9, 'Fortin Bernadine', 'Cuisine et pâtisserie', 'Je suis diplômé de la filière de Cuisine et Pâtisserie de cette école et je peux dire sans hésitation que j&#039;ai reçu une formation de haut niveau. Les cours sont très pratiques et les professeurs sont des experts dans leur domaine. J&#039;ai appris des techniques culinaires avancées ainsi que des compétences en gestion de cuisine, qui m&#039;ont permis de progresser rapidement dans ma carrière. De plus, l&#039;école dispose d&#039;un équipement de cuisine moderne et des partenariats avec des restaurants et des hôtels de renom, qui offrent des opportunités d&#039;apprentissage et de travail. Je recommande fortement cette filière à tous ceux qui aspirent à une carrière réussie dans l&#039;industrie de la restauration et de la pâtisserie.', 'img/testimonialFortinBernadine691872.JPG', '2023-05-09 12:41:17');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `id_person` int(11) DEFAULT NULL,
  `username` varchar(60) DEFAULT NULL,
  `password` text DEFAULT NULL,
  `id_role` varchar(1) DEFAULT NULL,
  `token` text NOT NULL,
  `statut` bit(1) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id_user`, `id_person`, `username`, `password`, `id_role`, `token`, `statut`, `created_at`) VALUES
(3, 24, 'Kely', '$2y$10$IHquMKvv7.650TF7iY2Vju4VHtt16NpLj6Fr.GT9f.ZzWxlUOEehm', 'M', '95a3829eae9d322d6b15c025ae2b99b2d65de5e96d5942f29d8075c0121f7afa', b'1', '2023-09-30 18:34:02'),
(4, 2, 'Shevens', '$2y$10$xV.HlhrmhRUdZcjOd5jaHuxX8EMV6IxGqtyFahXyRq/3Ys9GrabKy', 'A', 'd92c3f006431c27da6b6934d30c90a4d68bf6de6ca253ae8eda1ebe3d842ecf5', b'1', '2023-09-15 17:06:19');

-- --------------------------------------------------------

--
-- Structure de la table `user_confirm`
--

CREATE TABLE `user_confirm` (
  `id_code` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `code` int(11) DEFAULT NULL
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
-- Index pour la table `affiliate_course`
--
ALTER TABLE `affiliate_course`
  ADD PRIMARY KEY (`id_course_program`),
  ADD KEY `fk_course_affiliate_session_program` (`id_session_program`),
  ADD KEY `fk_course_session_affiliate` (`id_course`);

--
-- Index pour la table `affiliation_student`
--
ALTER TABLE `affiliation_student`
  ADD PRIMARY KEY (`id_affiliation_student`),
  ADD KEY `fk_aff_etud` (`id_student`),
  ADD KEY `fk_aff_group` (`id_group_session`),
  ADD KEY `fk_aff_prog` (`id_program`);

--
-- Index pour la table `assignement_course_teacher`
--
ALTER TABLE `assignement_course_teacher`
  ADD PRIMARY KEY (`id_affiliate`),
  ADD KEY `fk_assignement_course_teacher_group_session` (`id_group_session`),
  ADD KEY `fk_assignement_course_teacher_course` (`id_course_program`),
  ADD KEY `fk_assignement_course_teacher_teacher` (`id_teacher`);

--
-- Index pour la table `awards`
--
ALTER TABLE `awards`
  ADD PRIMARY KEY (`id_awards`),
  ADD KEY `fk_awards_group_session` (`id_group_session`),
  ADD KEY `fk_awards_course` (`id_course_program`);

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
  ADD KEY `fk_commune_departement` (`id_departement`);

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
  ADD UNIQUE KEY `name_course` (`name_course`),
  ADD KEY `name_course_2` (`name_course`);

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
-- Index pour la table `register_user`
--
ALTER TABLE `register_user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email_person` (`email_person`),
  ADD KEY `fk_role_users` (`id_role`);

--
-- Index pour la table `role_user`
--
ALTER TABLE `role_user`
  ADD PRIMARY KEY (`id_role`);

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
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `fk_per_users` (`id_person`),
  ADD KEY `fk_role_user_use` (`id_role`);

--
-- Index pour la table `user_confirm`
--
ALTER TABLE `user_confirm`
  ADD PRIMARY KEY (`id_code`),
  ADD KEY `fk_user_confirm` (`id_user`);

--
-- Index pour la table `vacation`
--
ALTER TABLE `vacation`
  ADD PRIMARY KEY (`id_vacation`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `affiliate_course`
--
ALTER TABLE `affiliate_course`
  MODIFY `id_course_program` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT pour la table `assignement_course_teacher`
--
ALTER TABLE `assignement_course_teacher`
  MODIFY `id_affiliate` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT pour la table `classroom`
--
ALTER TABLE `classroom`
  MODIFY `id_classroom` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `country_visited`
--
ALTER TABLE `country_visited`
  MODIFY `id_country` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT pour la table `fee_program`
--
ALTER TABLE `fee_program`
  MODIFY `id_fee_program` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `galery`
--
ALTER TABLE `galery`
  MODIFY `id_picture_galery` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT pour la table `group_session`
--
ALTER TABLE `group_session`
  MODIFY `id_group_session` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `pays_visiter`
--
ALTER TABLE `pays_visiter`
  MODIFY `id_pays` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `personn`
--
ALTER TABLE `personn`
  MODIFY `id_person` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT pour la table `program_duration`
--
ALTER TABLE `program_duration`
  MODIFY `id_program_duration` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `program_type`
--
ALTER TABLE `program_type`
  MODIFY `id_program_type` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT pour la table `register_user`
--
ALTER TABLE `register_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `schedule`
--
ALTER TABLE `schedule`
  MODIFY `id_schedule` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT pour la table `select_country`
--
ALTER TABLE `select_country`
  MODIFY `id_select_country` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT pour la table `session_program`
--
ALTER TABLE `session_program`
  MODIFY `id_session_program` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT pour la table `session_promotion`
--
ALTER TABLE `session_promotion`
  MODIFY `id_session_promo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `testimonial`
--
ALTER TABLE `testimonial`
  MODIFY `id_testimonial` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `user_confirm`
--
ALTER TABLE `user_confirm`
  MODIFY `id_code` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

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
  ADD CONSTRAINT `fk_admission_request_prog` FOREIGN KEY (`id_program`) REFERENCES `program` (`id_program`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_vacation_admission_request` FOREIGN KEY (`id_vacation`) REFERENCES `vacation` (`id_vacation`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `admnistration`
--
ALTER TABLE `admnistration`
  ADD CONSTRAINT `fk_per_admin` FOREIGN KEY (`id_person`) REFERENCES `personn` (`id_person`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `affiliate_course`
--
ALTER TABLE `affiliate_course`
  ADD CONSTRAINT `fk_course_affiliate_session_program` FOREIGN KEY (`id_session_program`) REFERENCES `session_program` (`id_session_program`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_course_session_affiliate` FOREIGN KEY (`id_course`) REFERENCES `course` (`id_course`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `affiliation_student`
--
ALTER TABLE `affiliation_student`
  ADD CONSTRAINT `fk_aff_etud` FOREIGN KEY (`id_student`) REFERENCES `student` (`id_student`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_aff_group` FOREIGN KEY (`id_group_session`) REFERENCES `group_session` (`id_group_session`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_aff_prog` FOREIGN KEY (`id_program`) REFERENCES `program` (`id_program`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `assignement_course_teacher`
--
ALTER TABLE `assignement_course_teacher`
  ADD CONSTRAINT `fk_assignement_course_teacher_course` FOREIGN KEY (`id_course_program`) REFERENCES `affiliate_course` (`id_course_program`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_assignement_course_teacher_group_session` FOREIGN KEY (`id_group_session`) REFERENCES `group_session` (`id_group_session`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_assignement_course_teacher_teacher` FOREIGN KEY (`id_teacher`) REFERENCES `teacher` (`id_teacher`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `awards`
--
ALTER TABLE `awards`
  ADD CONSTRAINT `fk_awards_course` FOREIGN KEY (`id_course_program`) REFERENCES `affiliate_course` (`id_course_program`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_awards_group_session` FOREIGN KEY (`id_group_session`) REFERENCES `group_session` (`id_group_session`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `commune`
--
ALTER TABLE `commune`
  ADD CONSTRAINT `commune_ibfk_1` FOREIGN KEY (`id_departement`) REFERENCES `departement` (`id_departement`),
  ADD CONSTRAINT `fk_commune_departement` FOREIGN KEY (`id_departement`) REFERENCES `departement` (`id_departement`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `contact`
--
ALTER TABLE `contact`
  ADD CONSTRAINT `fk_about_contact` FOREIGN KEY (`id_eta`) REFERENCES `about` (`id_eta`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `employee`
--
ALTER TABLE `employee`
  ADD CONSTRAINT `fk_per_emp` FOREIGN KEY (`id_person`) REFERENCES `personn` (`id_person`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `evaluation`
--
ALTER TABLE `evaluation`
  ADD CONSTRAINT `fk_awards_evaluation` FOREIGN KEY (`id_awards`) REFERENCES `awards` (`id_awards`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `fee_program`
--
ALTER TABLE `fee_program`
  ADD CONSTRAINT `fk_fee_program_program` FOREIGN KEY (`id_program`) REFERENCES `program` (`id_program`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_fee_program_session_promotion` FOREIGN KEY (`id_session_promo`) REFERENCES `session_promotion` (`id_session_promo`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `group_session`
--
ALTER TABLE `group_session`
  ADD CONSTRAINT `fk_session_promotion_group_session` FOREIGN KEY (`id_session_promo`) REFERENCES `session_promotion` (`id_session_promo`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_vacation_group_session` FOREIGN KEY (`id_vacation`) REFERENCES `vacation` (`id_vacation`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `personn`
--
ALTER TABLE `personn`
  ADD CONSTRAINT `fk_personn_commune` FOREIGN KEY (`city_person`) REFERENCES `commune` (`id_commune`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_personn_commune_palce` FOREIGN KEY (`place_of_birth_person`) REFERENCES `commune` (`id_commune`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `program`
--
ALTER TABLE `program`
  ADD CONSTRAINT `fk_prog_duration` FOREIGN KEY (`id_program_duration`) REFERENCES `program_duration` (`id_program_duration`),
  ADD CONSTRAINT `fk_prog_type` FOREIGN KEY (`id_program_type`) REFERENCES `program_type` (`id_program_type`);

--
-- Contraintes pour la table `rating`
--
ALTER TABLE `rating`
  ADD CONSTRAINT `fk_rating_evaluation` FOREIGN KEY (`id_evaluation`) REFERENCES `evaluation` (`id_evaluation`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_rating_student` FOREIGN KEY (`id_student`) REFERENCES `student` (`id_student`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `register_user`
--
ALTER TABLE `register_user`
  ADD CONSTRAINT `fk_per_register_user` FOREIGN KEY (`email_person`) REFERENCES `personn` (`email_person`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_role_users` FOREIGN KEY (`id_role`) REFERENCES `role_user` (`id_role`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `schedule`
--
ALTER TABLE `schedule`
  ADD CONSTRAINT `fk_affiliation_course_classroom` FOREIGN KEY (`id_affiliate`) REFERENCES `assignement_course_teacher` (`id_affiliate`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_schedule_classroom` FOREIGN KEY (`id_classroom`) REFERENCES `classroom` (`id_classroom`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `select_country`
--
ALTER TABLE `select_country`
  ADD CONSTRAINT `fk_select_country_country_visited` FOREIGN KEY (`id_country`) REFERENCES `country_visited` (`id_country`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_select_country_personn` FOREIGN KEY (`id_person`) REFERENCES `personn` (`id_person`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `session_program`
--
ALTER TABLE `session_program`
  ADD CONSTRAINT `fk_session_program_program` FOREIGN KEY (`id_program`) REFERENCES `program` (`id_program`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `socialmedia`
--
ALTER TABLE `socialmedia`
  ADD CONSTRAINT `fk_about_socialmedia` FOREIGN KEY (`id_eta`) REFERENCES `about` (`id_eta`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `student`
--
ALTER TABLE `student`
  ADD CONSTRAINT `fk_etud_per` FOREIGN KEY (`id_person`) REFERENCES `personn` (`id_person`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `teacher`
--
ALTER TABLE `teacher`
  ADD CONSTRAINT `fk_person_teacher` FOREIGN KEY (`id_person`) REFERENCES `personn` (`id_person`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_per_users` FOREIGN KEY (`id_person`) REFERENCES `personn` (`id_person`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_role_user_use` FOREIGN KEY (`id_role`) REFERENCES `role_user` (`id_role`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `user_confirm`
--
ALTER TABLE `user_confirm`
  ADD CONSTRAINT `fk_user_confirm` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
