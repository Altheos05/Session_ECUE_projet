 -- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : jeu. 31 juil. 2025 à 14:25
-- Version du serveur : 9.1.0
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `ecue_projet`
--
CREATE DATABASE IF NOT EXISTS `ecue_projet` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `ecue_projet`;

-- --------------------------------------------------------

--
-- Structure de la table `demandes`
--

DROP TABLE IF EXISTS `demandes`;
CREATE TABLE IF NOT EXISTS `demandes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `organisme_id` int DEFAULT NULL,
  `utilisateur_id` int DEFAULT NULL,
  `instructeur_charge` int DEFAULT NULL COMMENT 'ID de l''instructeur assigné automatiquement',
  `titre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `objectifs` text COLLATE utf8mb4_unicode_ci COMMENT 'Objectifs du projet',
  `beneficiaires` text COLLATE utf8mb4_unicode_ci COMMENT 'Bénéficiaires du projet',
  `duree_projet` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Durée estimée du projet',
  `lieu_realisation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Lieu de réalisation du projet',
  `statut` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT 'brouillon' COMMENT 'brouillon, deposé, en_instruction, validé, rejeté, en_attente_commission',
  `budget_demande` decimal(15,2) DEFAULT NULL,
  `priorite` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'normale',
  `cree_le` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `mis_a_jour_le` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `organisme_id` (`organisme_id`),
  KEY `utilisateur_id` (`utilisateur_id`),
  KEY `instructeur_charge` (`instructeur_charge`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `demandes`
--

INSERT INTO `demandes` (`id`, `organisme_id`, `utilisateur_id`, `instructeur_charge`, `titre`, `description`, `objectifs`, `beneficiaires`, `duree_projet`, `lieu_realisation`, `statut`, `budget_demande`, `priorite`, `cree_le`, `mis_a_jour_le`) VALUES
(1, 2, 2, 1, 'Projet de forage de puits', 'Forage de 5 puits dans la région du Sassandra-Marahoué.', NULL, NULL, NULL, NULL, 'deposé', 25000000.00, 'normale', '2025-07-30 21:59:07', '2025-07-30 21:59:07'),
(2, 2, 2, 1, 'Réhabilitation école primaire', 'Réhabilitation de l\'école primaire de Gagnoa.', NULL, NULL, NULL, NULL, 'en_instruction', 75000000.00, 'normale', '2025-07-30 21:59:07', '2025-07-30 21:59:07'),
(3, 1, 2, 1, 'Subvention équipement agricole', 'Achat de tracteurs pour la coopérative de Daloa.', NULL, NULL, NULL, NULL, 'validé', 120000000.00, 'normale', '2025-07-30 21:59:07', '2025-07-30 21:59:07'),
(4, 1, 2, 1, 'Projet de reboisement', 'Reboisement de 100 hectares de forêt classée.', NULL, NULL, NULL, NULL, 'rejeté', 45000000.00, 'normale', '2025-07-30 21:59:07', '2025-07-30 21:59:07'),
(5, 2, 2, 1, 'Construction centre de santé', 'Construction d\'un centre de santé à Man.', NULL, NULL, NULL, NULL, 'en_attente_commission', 250000000.00, 'normale', '2025-07-30 21:59:07', '2025-07-30 21:59:07'),
(15, 2, 2, 1, 'Réfection routes en plastique recyclé', 'Projet pilote de réfection de routes.', NULL, NULL, NULL, NULL, 'deposé', 180000000.00, 'normale', '2025-07-30 21:59:07', '2025-07-30 21:59:07'),
(21, 1, 2, 1, 'Hôpital éco-responsable', 'Construction d\'un hôpital utilisant des matériaux durables.', NULL, NULL, NULL, NULL, 'en_instruction', 450000000.00, 'normale', '2025-07-30 21:59:07', '2025-07-30 21:59:07'),
(27, 2, 2, 1, 'Micro-grids villages isolés', 'Installation de micro-réseaux électriques solaires.', NULL, NULL, NULL, NULL, 'validé', 320000000.00, 'normale', '2025-07-30 21:59:07', '2025-07-30 21:59:07');

-- --------------------------------------------------------

--
-- Structure de la table `demandes_changement_role`
--

DROP TABLE IF EXISTS `demandes_changement_role`;
CREATE TABLE IF NOT EXISTS `demandes_changement_role` (
  `id` int NOT NULL AUTO_INCREMENT,
  `utilisateur_id` int NOT NULL,
  `role_actuel` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role_demande` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `justification` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `statut` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'en_attente' COMMENT 'en_attente, approuve, rejete',
  `traite_par` int DEFAULT NULL COMMENT 'ID de l''admin qui a traité la demande',
  `commentaire_admin` text COLLATE utf8mb4_unicode_ci COMMENT 'Commentaire de l''admin',
  `cree_le` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `traite_le` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `utilisateur_id` (`utilisateur_id`),
  KEY `traite_par` (`traite_par`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `demande_historique`
--

DROP TABLE IF EXISTS `demande_historique`;
CREATE TABLE IF NOT EXISTS `demande_historique` (
  `id` int NOT NULL AUTO_INCREMENT,
  `demande_id` int DEFAULT NULL,
  `utilisateur_id` int DEFAULT NULL,
  `ancien_statut` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nouveau_statut` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `commentaire` text COLLATE utf8mb4_unicode_ci,
  `modifie_le` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `demande_id` (`demande_id`),
  KEY `utilisateur_id` (`utilisateur_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `demande_historique`
--

INSERT INTO `demande_historique` (`id`, `demande_id`, `utilisateur_id`, `ancien_statut`, `nouveau_statut`, `commentaire`, `modifie_le`) VALUES
(1, 1, 2, 'brouillon', 'deposé', 'Dossier complet, soumis.', '2025-07-30 21:59:07'),
(2, 2, 2, 'deposé', 'en_instruction', 'Accepté pour instruction.', '2025-07-30 21:59:07'),
(3, 3, 1, 'en_instruction', 'validé', 'Avis favorable.', '2025-07-30 21:59:07'),
(4, 4, 1, 'deposé', 'rejeté', 'Dossier incomplet.', '2025-07-30 21:59:07'),
(5, 5, 2, 'deposé', 'en_attente_commission', 'Instruction terminée.', '2025-07-30 21:59:07');

-- --------------------------------------------------------

--
-- Structure de la table `demande_versions`
--

DROP TABLE IF EXISTS `demande_versions`;
CREATE TABLE IF NOT EXISTS `demande_versions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `demande_id` int NOT NULL,
  `titre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `budget_demande` decimal(15,2) DEFAULT NULL,
  `version_creee_le` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `modifie_par_utilisateur_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `demande_id` (`demande_id`),
  KEY `modifie_par_utilisateur_id` (`modifie_par_utilisateur_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `enveloppes_budgetaires`
--

DROP TABLE IF EXISTS `enveloppes_budgetaires`;
CREATE TABLE IF NOT EXISTS `enveloppes_budgetaires` (
  `id` int NOT NULL AUTO_INCREMENT,
  `organisme_id` int NOT NULL,
  `annee` year NOT NULL,
  `montant_total` decimal(15,2) NOT NULL,
  `montant_utilise` decimal(15,2) DEFAULT '0.00',
  PRIMARY KEY (`id`),
  UNIQUE KEY `organisme_annee` (`organisme_id`,`annee`)
) ENGINE=InnoDB AUTO_INCREMENT=50 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `enveloppes_budgetaires`
--

INSERT INTO `enveloppes_budgetaires` (`id`, `organisme_id`, `annee`, `montant_total`, `montant_utilise`) VALUES
(4, 1, '2025', 50000000000.00, 120000000.00),
(5, 2, '2025', 75000000000.00, 320000000.00),
(6, 3, '2025', 25000000000.00, 0.00),
(7, 4, '2025', 40000000000.00, 0.00),
(8, 5, '2025', 15000000000.00, 0.00),
(9, 6, '2025', 20000000000.00, 0.00),
(10, 7, '2025', 30000000000.00, 0.00),
(11, 8, '2025', 60000000000.00, 0.00),
(12, 9, '2025', 45000000000.00, 0.00),
(13, 10, '2025', 80000000000.00, 0.00),
(14, 11, '2025', 35000000000.00, 0.00),
(15, 12, '2025', 20000000000.00, 0.00),
(16, 13, '2025', 25000000000.00, 0.00),
(17, 14, '2025', 15000000000.00, 0.00),
(18, 15, '2025', 12000000000.00, 0.00),
(19, 16, '2025', 8000000000.00, 0.00),
(20, 17, '2025', 18000000000.00, 0.00),
(21, 18, '2025', 10000000000.00, 0.00),
(22, 19, '2025', 22000000000.00, 0.00),
(23, 20, '2025', 15000000000.00, 0.00),
(24, 31, '2025', 5000000000.00, 0.00),
(25, 32, '2025', 8000000000.00, 0.00),
(26, 33, '2025', 6000000000.00, 0.00),
(27, 34, '2025', 10000000000.00, 0.00),
(28, 35, '2025', 3000000000.00, 0.00),
(29, 36, '2025', 2000000000.00, 0.00),
(30, 41, '2025', 8000000000.00, 0.00),
(31, 42, '2025', 6000000000.00, 0.00),
(32, 43, '2025', 5000000000.00, 0.00),
(33, 44, '2025', 12000000000.00, 0.00),
(34, 45, '2025', 10000000000.00, 0.00),
(35, 46, '2025', 8000000000.00, 0.00),
(36, 47, '2025', 50000000000.00, 0.00),
(37, 48, '2025', 15000000000.00, 0.00),
(38, 49, '2025', 5000000000.00, 0.00),
(39, 50, '2025', 3000000000.00, 0.00),
(40, 51, '2025', 2500000000.00, 0.00),
(41, 52, '2025', 4000000000.00, 0.00),
(42, 53, '2025', 3500000000.00, 0.00),
(43, 54, '2025', 2000000000.00, 0.00),
(44, 55, '2025', 1800000000.00, 0.00),
(45, 56, '2025', 2200000000.00, 0.00),
(46, 57, '2025', 2800000000.00, 0.00),
(47, 58, '2025', 1500000000.00, 0.00),
(48, 59, '2025', 1700000000.00, 0.00),
(49, 60, '2025', 2100000000.00, 0.00);

-- --------------------------------------------------------

--
-- Structure de la table `historique_operations`
--

DROP TABLE IF EXISTS `historique_operations`;
CREATE TABLE IF NOT EXISTS `historique_operations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `utilisateur_id` int NOT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `details` text COLLATE utf8mb4_unicode_ci,
  `date_operation` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `utilisateur_id` (`utilisateur_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` int NOT NULL AUTO_INCREMENT,
  `utilisateur_id` int DEFAULT NULL,
  `demande_id` int DEFAULT NULL,
  `message` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `est_lu` tinyint(1) DEFAULT '0',
  `cree_le` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `utilisateur_id` (`utilisateur_id`),
  KEY `demande_id` (`demande_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `notifications`
--

INSERT INTO `notifications` (`id`, `utilisateur_id`, `demande_id`, `message`, `est_lu`, `cree_le`) VALUES
(1, 4, 15, 'Votre demande \"Réfection routes en plastique recyclé\" a été déposée.', 0, '2025-07-30 21:59:07'),
(2, 5, 21, 'Votre demande \"Hôpital éco-responsable\" est passée en instruction.', 0, '2025-07-30 21:59:07'),
(3, 6, 27, 'Votre demande \"Micro-grids villages isolés\" a été acceptée.', 0, '2025-07-30 21:59:07');

-- --------------------------------------------------------

--
-- Structure de la table `organismes`
--

DROP TABLE IF EXISTS `organismes`;
CREATE TABLE IF NOT EXISTS `organismes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'ministère, collectivité, agence, organisation',
  `cree_le` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=80 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `organismes`
--

INSERT INTO `organismes` (`id`, `nom`, `type`, `cree_le`) VALUES
(1, 'Ministère de la Santé, de l\'Hygiène Publique et de la Couverture Maladie Universelle', 'ministère', '2025-07-30 21:59:07'),
(2, 'Ministère de l\'Education Nationale et de l\'Alphabétisation', 'ministère', '2025-07-30 21:59:07'),
(3, 'Ministère de l\'Enseignement Supérieur et de la Recherche Scientifique', 'ministère', '2025-07-30 21:59:07'),
(4, 'Ministère de l\'Agriculture et du Développement Rural', 'ministère', '2025-07-30 21:59:07'),
(5, 'Ministère des Ressources Animales et Halieutiques', 'ministère', '2025-07-30 21:59:07'),
(6, 'Ministère des Eaux et Forêts', 'ministère', '2025-07-30 21:59:07'),
(7, 'Ministère de l\'Environnement et du Développement Durable', 'ministère', '2025-07-30 21:59:07'),
(8, 'Ministère des Mines, du Pétrole et de l\'Energie', 'ministère', '2025-07-30 21:59:07'),
(9, 'Ministère des Transports', 'ministère', '2025-07-30 21:59:07'),
(10, 'Ministère de l\'Equipement et de l\'Entretien Routier', 'ministère', '2025-07-30 21:59:07'),
(11, 'Ministère de la Construction, du Logement et de l\'Urbanisme', 'ministère', '2025-07-30 21:59:07'),
(12, 'Ministère de l\'Industrie et de la Promotion du Secteur Privé', 'ministère', '2025-07-30 21:59:07'),
(13, 'Ministère du Commerce et de l\'Industrie', 'ministère', '2025-07-30 21:59:07'),
(14, 'Ministère de l\'Artisanat et de la Promotion des Petites et Moyennes Entreprises', 'ministère', '2025-07-30 21:59:07'),
(15, 'Ministère du Tourisme et des Loisirs', 'ministère', '2025-07-30 21:59:07'),
(16, 'Ministère de la Culture et de la Francophonie', 'ministère', '2025-07-30 21:59:07'),
(17, 'Ministère de la Jeunesse et des Sports', 'ministère', '2025-07-30 21:59:07'),
(18, 'Ministère de la Femme, de la Famille et de l\'Enfant', 'ministère', '2025-07-30 21:59:07'),
(19, 'Ministère de l\'Emploi et de la Protection Sociale', 'ministère', '2025-07-30 21:59:07'),
(20, 'Ministère de la Fonction Publique et de la Modernisation de l\'Administration', 'ministère', '2025-07-30 21:59:07'),
(21, 'Ministère de l\'Intérieur et de la Sécurité', 'ministère', '2025-07-30 21:59:07'),
(22, 'Ministère de la Défense', 'ministère', '2025-07-30 21:59:07'),
(23, 'Ministère de la Justice et des Droits de l\'Homme', 'ministère', '2025-07-30 21:59:07'),
(24, 'Ministère des Affaires Etrangères', 'ministère', '2025-07-30 21:59:07'),
(25, 'Ministère de l\'Intégration Africaine et des Ivoiriens de l\'Extérieur', 'ministère', '2025-07-30 21:59:07'),
(26, 'Ministère du Plan et du Développement', 'ministère', '2025-07-30 21:59:07'),
(27, 'Ministère du Budget et du Portefeuille de l\'Etat', 'ministère', '2025-07-30 21:59:07'),
(28, 'Ministère de la Communication et des Médias', 'ministère', '2025-07-30 21:59:07'),
(29, 'Ministère de la Réconciliation Nationale et de la Cohésion Sociale', 'ministère', '2025-07-30 21:59:07'),
(30, 'Ministère des Droits de l\'Homme et des Libertés Publiques', 'ministère', '2025-07-30 21:59:07'),
(31, 'Caisse Nationale de Prévoyance Sociale (CNPS)', 'organisation', '2025-07-30 21:59:07'),
(32, 'Compagnie Ivoirienne d\'Electricité (CIE)', 'organisation', '2025-07-30 21:59:07'),
(33, 'Société de Distribution d\'Eau de Côte d\'Ivoire (SODECI)', 'organisation', '2025-07-30 21:59:07'),
(34, 'Port Autonome d\'Abidjan (PAA)', 'organisation', '2025-07-30 21:59:07'),
(35, 'Agence Nationale de l\'Environnement (ANDE)', 'agence', '2025-07-30 21:59:07'),
(36, 'Agence Nationale de la Formation Professionnelle (AGEFOP)', 'agence', '2025-07-30 21:59:07'),
(37, 'Institut National de la Statistique (INS)', 'organisation', '2025-07-30 21:59:07'),
(38, 'Chambre de Commerce et d\'Industrie de Côte d\'Ivoire (CCI-CI)', 'organisation', '2025-07-30 21:59:07'),
(39, 'Conseil du Café-Cacao', 'organisation', '2025-07-30 21:59:07'),
(40, 'Office National de la Population (ONP)', 'organisation', '2025-07-30 21:59:07'),
(41, 'Agence Ivoirienne de Développement Rural (ANADER)', 'agence', '2025-07-30 21:59:07'),
(42, 'Centre National de Recherche Agronomique (CNRA)', 'organisation', '2025-07-30 21:59:07'),
(43, 'Université Félix Houphouët-Boigny', 'organisation', '2025-07-30 21:59:07'),
(44, 'Université Alassane Ouattara', 'organisation', '2025-07-30 21:59:07'),
(45, 'Institut National Polytechnique Félix Houphouët-Boigny (INPHB)', 'organisation', '2025-07-30 21:59:07'),
(46, 'CHU de Cocody', 'organisation', '2025-07-30 21:59:07'),
(47, 'CHU de Treichville', 'organisation', '2025-07-30 21:59:07'),
(48, 'CHU de Bouaké', 'organisation', '2025-07-30 21:59:07'),
(49, 'District Autonome d\'Abidjan', 'collectivité', '2025-07-30 21:59:07'),
(50, 'District Autonome de Yamoussoukro', 'collectivité', '2025-07-30 21:59:07'),
(51, 'Conseil Régional du Sassandra-Marahoué', 'collectivité', '2025-07-30 21:59:07'),
(52, 'Conseil Régional des Montagnes', 'collectivité', '2025-07-30 21:59:07'),
(53, 'Conseil Régional du Gbôklé', 'collectivité', '2025-07-30 21:59:07'),
(54, 'Conseil Régional du Haut-Sassandra', 'collectivité', '2025-07-30 21:59:07'),
(55, 'Conseil Régional de la Marahoué', 'collectivité', '2025-07-30 21:59:07'),
(56, 'Conseil Régional du Tonkpi', 'collectivité', '2025-07-30 21:59:07'),
(57, 'Conseil Régional du Cavally', 'collectivité', '2025-07-30 21:59:07'),
(58, 'Conseil Régional du Guémon', 'collectivité', '2025-07-30 21:59:07'),
(59, 'Conseil Régional du Worodougou', 'collectivité', '2025-07-30 21:59:07'),
(60, 'Conseil Régional du Bafing', 'collectivité', '2025-07-30 21:59:07'),
(61, 'Conseil Régional du Kabadougou', 'collectivité', '2025-07-30 21:59:07'),
(62, 'Conseil Régional du Denguélé', 'collectivité', '2025-07-30 21:59:07'),
(63, 'Conseil Régional du Folon', 'collectivité', '2025-07-30 21:59:07'),
(64, 'Conseil Régional du Tchologo', 'collectivité', '2025-07-30 21:59:07'),
(65, 'Conseil Régional de la Bagoué', 'collectivité', '2025-07-30 21:59:07'),
(66, 'Conseil Régional du Poro', 'collectivité', '2025-07-30 21:59:07'),
(67, 'Conseil Régional de l\'Hambol', 'collectivité', '2025-07-30 21:59:07'),
(68, 'Conseil Régional du Béré', 'collectivité', '2025-07-30 21:59:07'),
(69, 'Conseil Régional du Bounkani', 'collectivité', '2025-07-30 21:59:07'),
(70, 'Conseil Régional du Gontougo', 'collectivité', '2025-07-30 21:59:07'),
(71, 'Conseil Régional de l\'Indénié-Djuablin', 'collectivité', '2025-07-30 21:59:07'),
(72, 'Conseil Régional du Moronou', 'collectivité', '2025-07-30 21:59:07'),
(73, 'Conseil Régional du Sud-Comoé', 'collectivité', '2025-07-30 21:59:07'),
(74, 'Conseil Régional de l\'Agnéby-Tiassa', 'collectivité', '2025-07-30 21:59:07'),
(75, 'Conseil Régional des Grands-Ponts', 'collectivité', '2025-07-30 21:59:07'),
(76, 'Conseil Régional de la Mé', 'collectivité', '2025-07-30 21:59:07'),
(77, 'Conseil Régional du Lôh-Djiboua', 'collectivité', '2025-07-30 21:59:07'),
(78, 'Conseil Régional du Nawa', 'collectivité', '2025-07-30 21:59:07'),
(79, 'Conseil Régional du San-Pédro', 'collectivité', '2025-07-30 21:59:07');

-- --------------------------------------------------------

--
-- Structure de la table `pieces_jointes`
--

DROP TABLE IF EXISTS `pieces_jointes`;
CREATE TABLE IF NOT EXISTS `pieces_jointes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `demande_id` int DEFAULT NULL,
  `nom_fichier` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `chemin_fichier` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type_fichier` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `taille_fichier` int DEFAULT NULL,
  `cree_le` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `demande_id` (`demande_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `regles_metier`
--

DROP TABLE IF EXISTS `regles_metier`;
CREATE TABLE IF NOT EXISTS `regles_metier` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `condition_json` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `action_json` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `actif` tinyint(1) DEFAULT '1',
  `date_creation` datetime DEFAULT CURRENT_TIMESTAMP,
  `derniere_modification` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

DROP TABLE IF EXISTS `utilisateurs`;
CREATE TABLE IF NOT EXISTS `utilisateurs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `organisme_id` int DEFAULT NULL,
  `prenom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nom_famille` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mot_de_passe` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Haché',
  `telephone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '+225' COMMENT 'Numéro de téléphone avec indicatif ivoirien (+225) fixe',
  `recto_identite_path` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Chemin vers le fichier recto de la pièce d''identité (PDF uniquement)',
  `verso_identite_path` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Chemin vers le fichier verso de la pièce d''identité (PDF uniquement)',
  `role` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT 'demandeur' COMMENT 'demandeur, instructeur, commission, admin',
  `actif` tinyint(1) NOT NULL DEFAULT '1',
  `demande_changement_role_en_cours` tinyint(1) DEFAULT '0' COMMENT 'Indique si une demande de changement de rôle est en cours',
  `cree_le` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `organisme_id` (`organisme_id`)
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `organisme_id`, `prenom`, `nom_famille`, `email`, `mot_de_passe`, `telephone`, `recto_identite_path`, `verso_identite_path`, `role`, `actif`, `demande_changement_role_en_cours`, `cree_le`) VALUES
(1, 1, 'Administrateur', 'Système', 'admin@subventions.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 02 03 04 05', NULL, NULL, 'admin', 1, 0, '2025-07-30 21:59:07'),
(2, 1, 'Admin', 'ECUE', 'admin@ecue.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 02 03 04 05', NULL, NULL, 'admin', 1, 0, '2025-07-30 21:59:07'),
(3, 1, 'Kouadio', 'Sangaré', 'kouadio.sangare@sante.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 12 34 56 78', NULL, NULL, 'instructeur', 1, 0, '2025-07-30 21:59:07'),
(4, 1, 'Awa', 'Koné', 'awa.kone@sante.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 98 76 54 32', NULL, NULL, 'demandeur', 1, 0, '2025-07-30 21:59:07'),
(5, 1, 'Mamadou', 'Traoré', 'mamadou.traore@sante.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 23 45 67 89', NULL, NULL, 'commission', 1, 0, '2025-07-30 21:59:07'),
(6, 2, 'Fatou', 'Diabaté', 'fatou.diabate@education.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 11 22 33 44', NULL, NULL, 'instructeur', 1, 0, '2025-07-30 21:59:07'),
(7, 2, 'Yacine', 'Ouattara', 'yacine.ouattara@education.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 55 66 77 88', NULL, NULL, 'demandeur', 1, 0, '2025-07-30 21:59:07'),
(8, 2, 'Brahima', 'Coulibaly', 'brahima.coulibaly@education.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 99 88 77 66', NULL, NULL, 'demandeur', 1, 0, '2025-07-30 21:59:07'),
(9, 3, 'Adjoua', 'Yao', 'adjoua.yao@mesrs.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 44 55 66 77', NULL, NULL, 'instructeur', 1, 0, '2025-07-30 21:59:07'),
(10, 3, 'Seydou', 'Bamba', 'seydou.bamba@mesrs.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 33 22 11 00', NULL, NULL, 'demandeur', 1, 0, '2025-07-30 21:59:07'),
(11, 4, 'Aminata', 'Touré', 'aminata.toure@agriculture.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 88 99 00 11', NULL, NULL, 'instructeur', 1, 0, '2025-07-30 21:59:07'),
(12, 4, 'Ibrahim', 'Doumbia', 'ibrahim.doumbia@agriculture.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 22 33 44 55', NULL, NULL, 'demandeur', 1, 0, '2025-07-30 21:59:07'),
(13, 4, 'Mariam', 'Konaté', 'mariam.konate@agriculture.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 66 77 88 99', NULL, NULL, 'demandeur', 1, 0, '2025-07-30 21:59:07'),
(14, 5, 'Souleymane', 'Cissé', 'souleymane.cisse@mirah.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 55 44 33 22', NULL, NULL, 'instructeur', 1, 0, '2025-07-30 21:59:07'),
(15, 5, 'Aïcha', 'Kanté', 'aicha.kante@mirah.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 11 00 99 88', NULL, NULL, 'demandeur', 1, 0, '2025-07-30 21:59:07'),
(16, 6, 'Bakary', 'Fofana', 'bakary.fofana@eauxforets.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 00 11 22 33', NULL, NULL, 'instructeur', 1, 0, '2025-07-30 21:59:07'),
(17, 6, 'Hawa', 'Diallo', 'hawa.diallo@eauxforets.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 77 66 55 44', NULL, NULL, 'demandeur', 1, 0, '2025-07-30 21:59:07'),
(18, 7, 'Abou', 'Sylla', 'abou.sylla@environnement.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 22 11 00 99', NULL, NULL, 'instructeur', 1, 0, '2025-07-30 21:59:07'),
(19, 7, 'Kadiatou', 'Camara', 'kadiatou.camara@environnement.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 88 77 66 55', NULL, NULL, 'demandeur', 1, 0, '2025-07-30 21:59:07'),
(20, 8, 'Moussa', 'Dembélé', 'moussa.dembele@mines.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 33 44 55 66', NULL, NULL, 'instructeur', 1, 0, '2025-07-30 21:59:07'),
(21, 8, 'Salimata', 'Keita', 'salimata.keita@mines.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 99 00 11 22', NULL, NULL, 'demandeur', 1, 0, '2025-07-30 21:59:07'),
(22, 9, 'Lassana', 'Ouédraogo', 'lassana.ouedraogo@transports.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 66 55 44 33', NULL, NULL, 'instructeur', 1, 0, '2025-07-30 21:59:07'),
(23, 9, 'Nana', 'Sawadogo', 'nana.sawadogo@transports.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 00 99 88 77', NULL, NULL, 'demandeur', 1, 0, '2025-07-30 21:59:07'),
(24, 10, 'Drissa', 'Koné', 'drissa.kone@equipement.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 11 00 99 88', NULL, NULL, 'instructeur', 1, 0, '2025-07-30 21:59:07'),
(25, 10, 'Assétou', 'Traoré', 'assetou.traore@equipement.gouv.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 44 33 22 11', NULL, NULL, 'demandeur', 1, 0, '2025-07-30 21:59:07'),
(26, 31, 'Jean-Baptiste', 'Kouassi', 'jb.kouassi@cnps.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 20 30 40 50', NULL, NULL, 'demandeur', 1, 0, '2025-07-30 21:59:07'),
(27, 32, 'Marie-Claire', 'Ahoussi', 'mc.ahoussi@cie.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 60 70 80 90', NULL, NULL, 'demandeur', 1, 0, '2025-07-30 21:59:07'),
(28, 33, 'Patrice', 'N\'Guessan', 'patrice.nguessan@sodeci.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 10 20 30 40', NULL, NULL, 'demandeur', 1, 0, '2025-07-30 21:59:07'),
(29, 34, 'Evelyne', 'Brou', 'evelyne.brou@portabidjan.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 50 60 70 80', NULL, NULL, 'demandeur', 1, 0, '2025-07-30 21:59:07'),
(30, 47, 'Henriette', 'Dagri', 'henriette.dagri@abidjan.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 90 80 70 60', NULL, NULL, 'demandeur', 1, 0, '2025-07-30 21:59:07'),
(31, 48, 'Robert', 'Beugré', 'robert.beugre@yamoussoukro.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 40 30 20 10', NULL, NULL, 'demandeur', 1, 0, '2025-07-30 21:59:07'),
(32, 49, 'Akissi', 'Kouamé', 'akissi.kouame@sassandra.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 80 70 60 50', NULL, NULL, 'demandeur', 1, 0, '2025-07-30 21:59:07'),
(33, 41, 'Professeur', 'Konaté', 'prof.konate@univ-fhb.edu.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 70 60 50 40', NULL, NULL, 'demandeur', 1, 0, '2025-07-30 21:59:07'),
(34, 42, 'Docteur', 'Yoboué', 'dr.yoboue@univ-ao.edu.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 30 20 10 00', NULL, NULL, 'demandeur', 1, 0, '2025-07-30 21:59:07'),
(35, 43, 'Ingénieur', 'Akoto', 'ing.akoto@inphb.edu.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 60 50 40 30', NULL, NULL, 'demandeur', 1, 0, '2025-07-30 21:59:07'),
(36, 44, 'Docteur', 'Assi', 'dr.assi@chu-cocody.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 50 40 30 20', NULL, NULL, 'demandeur', 1, 0, '2025-07-30 21:59:07'),
(37, 45, 'Infirmière', 'Gbané', 'inf.gbane@chu-treichville.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 20 10 00 99', NULL, NULL, 'demandeur', 1, 0, '2025-07-30 21:59:07'),
(38, 46, 'Pharmacien', 'Dago', 'pharm.dago@chu-bouake.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 40 30 20 10', NULL, NULL, 'demandeur', 1, 0, '2025-07-30 21:59:07'),
(39, NULL, 'Samuel', 'Kouadio', 'kouadiosamuel954@gmail.com', '$2y$10$A9V6/Lk5JoWIVIqKhgPFUOLuqA5Ahx/GBm7XDvji86AourTpZRy2q', '+2250140147979', NULL, NULL, 'demandeur', 1, 0, '2025-07-31 08:15:58');

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `demandes`
--
ALTER TABLE `demandes`
  ADD CONSTRAINT `demandes_ibfk_1` FOREIGN KEY (`organisme_id`) REFERENCES `organismes` (`id`),
  ADD CONSTRAINT `demandes_ibfk_2` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`),
  ADD CONSTRAINT `demandes_ibfk_3` FOREIGN KEY (`instructeur_charge`) REFERENCES `utilisateurs` (`id`);

--
-- Contraintes pour la table `demandes_changement_role`
--
ALTER TABLE `demandes_changement_role`
  ADD CONSTRAINT `demandes_changement_role_ibfk_1` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`),
  ADD CONSTRAINT `demandes_changement_role_ibfk_2` FOREIGN KEY (`traite_par`) REFERENCES `utilisateurs` (`id`);

--
-- Contraintes pour la table `demande_historique`
--
ALTER TABLE `demande_historique`
  ADD CONSTRAINT `demande_historique_ibfk_1` FOREIGN KEY (`demande_id`) REFERENCES `demandes` (`id`),
  ADD CONSTRAINT `demande_historique_ibfk_2` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`);

--
-- Contraintes pour la table `demande_versions`
--
ALTER TABLE `demande_versions`
  ADD CONSTRAINT `demande_versions_ibfk_1` FOREIGN KEY (`demande_id`) REFERENCES `demandes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `demande_versions_ibfk_2` FOREIGN KEY (`modifie_par_utilisateur_id`) REFERENCES `utilisateurs` (`id`);

--
-- Contraintes pour la table `enveloppes_budgetaires`
--
ALTER TABLE `enveloppes_budgetaires`
  ADD CONSTRAINT `enveloppes_budgetaires_ibfk_1` FOREIGN KEY (`organisme_id`) REFERENCES `organismes` (`id`);

--
-- Contraintes pour la table `historique_operations`
--
ALTER TABLE `historique_operations`
  ADD CONSTRAINT `historique_operations_ibfk_1` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`);

--
-- Contraintes pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`),
  ADD CONSTRAINT `notifications_ibfk_2` FOREIGN KEY (`demande_id`) REFERENCES `demandes` (`id`);

--
-- Contraintes pour la table `pieces_jointes`
--
ALTER TABLE `pieces_jointes`
  ADD CONSTRAINT `pieces_jointes_ibfk_1` FOREIGN KEY (`demande_id`) REFERENCES `demandes` (`id`);

--
-- Contraintes pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD CONSTRAINT `utilisateurs_ibfk_1` FOREIGN KEY (`organisme_id`) REFERENCES `organismes` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
