-- Base de données : Budget Participatif Municipal
-- Création du schéma complet avec tous les rôles et fonctionnalités

CREATE DATABASE IF NOT EXISTS `budget_participatif_municipal` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `budget_participatif_municipal`;

-- --------------------------------------------------------
-- Table des utilisateurs (citoyens, agents municipaux, administrateurs)
-- --------------------------------------------------------

DROP TABLE IF EXISTS `utilisateurs`;
CREATE TABLE `utilisateurs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL UNIQUE,
  `mot_de_passe` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telephone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quartier` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('citoyen', 'municipalite', 'administrateur') COLLATE utf8mb4_unicode_ci DEFAULT 'citoyen',
  `statut` enum('en_attente', 'actif', 'suspendu') COLLATE utf8mb4_unicode_ci DEFAULT 'en_attente',
  `nombre_avertissements` int DEFAULT 0,
  `date_inscription` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `date_validation` timestamp NULL DEFAULT NULL,
  `date_suspension` timestamp NULL DEFAULT NULL,
  `motif_suspension` text COLLATE utf8mb4_unicode_ci,
  `cree_par` int DEFAULT NULL COMMENT 'ID de l\'admin qui a créé l\'agent municipal',
  PRIMARY KEY (`id`),
  KEY `idx_role` (`role`),
  KEY `idx_statut` (`statut`),
  KEY `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table des documents justificatifs
-- --------------------------------------------------------

DROP TABLE IF EXISTS `documents_utilisateur`;
CREATE TABLE `documents_utilisateur` (
  `id` int NOT NULL AUTO_INCREMENT,
  `utilisateur_id` int NOT NULL,
  `type_document` enum('cni', 'facture_electricite') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nom_fichier` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `chemin_fichier` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `taille_fichier` int NOT NULL,
  `date_upload` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `statut_verification` enum('en_attente', 'valide', 'rejete') COLLATE utf8mb4_unicode_ci DEFAULT 'en_attente',
  PRIMARY KEY (`id`),
  KEY `utilisateur_id` (`utilisateur_id`),
  FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table des projets
-- --------------------------------------------------------

DROP TABLE IF EXISTS `projets`;
CREATE TABLE `projets` (
  `id` int NOT NULL AUTO_INCREMENT,
  `utilisateur_id` int NOT NULL,
  `titre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `cout_estime` decimal(15,2) NOT NULL COMMENT 'Coût en FCFA',
  `statut` enum('soumis', 'en_verification', 'valide', 'refuse') COLLATE utf8mb4_unicode_ci DEFAULT 'soumis',
  `motif_refus` text COLLATE utf8mb4_unicode_ci,
  `date_soumission` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `date_verification` timestamp NULL DEFAULT NULL,
  `date_decision` timestamp NULL DEFAULT NULL,
  `verifie_par` int DEFAULT NULL COMMENT 'ID de l\'agent municipal',
  `nombre_votes` int DEFAULT 0,
  `nombre_commentaires` int DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `utilisateur_id` (`utilisateur_id`),
  KEY `verifie_par` (`verifie_par`),
  KEY `idx_statut` (`statut`),
  FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`verifie_par`) REFERENCES `utilisateurs` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table des votes
-- --------------------------------------------------------

DROP TABLE IF EXISTS `votes`;
CREATE TABLE `votes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `utilisateur_id` int NOT NULL,
  `projet_id` int NOT NULL,
  `date_vote` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `adresse_ip` varchar(45) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_vote` (`utilisateur_id`, `projet_id`),
  KEY `projet_id` (`projet_id`),
  KEY `idx_ip` (`adresse_ip`),
  FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`projet_id`) REFERENCES `projets` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table des commentaires/feedbacks
-- --------------------------------------------------------

DROP TABLE IF EXISTS `commentaires`;
CREATE TABLE `commentaires` (
  `id` int NOT NULL AUTO_INCREMENT,
  `projet_id` int NOT NULL,
  `utilisateur_id` int NOT NULL,
  `contenu` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_commentaire` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `statut` enum('actif', 'modere', 'supprime') COLLATE utf8mb4_unicode_ci DEFAULT 'actif',
  `modere_par` int DEFAULT NULL COMMENT 'ID de l\'admin qui a modéré',
  `motif_moderation` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `projet_id` (`projet_id`),
  KEY `utilisateur_id` (`utilisateur_id`),
  KEY `modere_par` (`modere_par`),
  FOREIGN KEY (`projet_id`) REFERENCES `projets` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`modere_par`) REFERENCES `utilisateurs` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table des notifications
-- --------------------------------------------------------

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id` int NOT NULL AUTO_INCREMENT,
  `utilisateur_id` int NOT NULL,
  `type` enum('validation_compte', 'avertissement', 'suspension', 'projet_valide', 'projet_refuse', 'nouveau_commentaire') COLLATE utf8mb4_unicode_ci NOT NULL,
  `titre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `lu` boolean DEFAULT FALSE,
  `date_creation` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `date_lecture` timestamp NULL DEFAULT NULL,
  `donnees_supplementaires` json DEFAULT NULL COMMENT 'Données contextuelles',
  PRIMARY KEY (`id`),
  KEY `utilisateur_id` (`utilisateur_id`),
  KEY `idx_type` (`type`),
  KEY `idx_lu` (`lu`),
  FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table du journal d'activité (pour l'administrateur)
-- --------------------------------------------------------

DROP TABLE IF EXISTS `journal_activite`;
CREATE TABLE `journal_activite` (
  `id` int NOT NULL AUTO_INCREMENT,
  `utilisateur_id` int DEFAULT NULL,
  `type_operation` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `donnees_avant` json DEFAULT NULL,
  `donnees_apres` json DEFAULT NULL,
  `adresse_ip` varchar(45) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `date_operation` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `utilisateur_id` (`utilisateur_id`),
  KEY `idx_type` (`type_operation`),
  KEY `idx_date` (`date_operation`),
  FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table de configuration du budget municipal
-- --------------------------------------------------------

DROP TABLE IF EXISTS `configuration_budget`;
CREATE TABLE `configuration_budget` (
  `id` int NOT NULL AUTO_INCREMENT,
  `budget_total` decimal(15,2) NOT NULL COMMENT 'Budget total en FCFA',
  `budget_utilise` decimal(15,2) DEFAULT 0 COMMENT 'Budget déjà alloué',
  `annee_budgetaire` year NOT NULL,
  `statut` enum('actif', 'clos') COLLATE utf8mb4_unicode_ci DEFAULT 'actif',
  `date_creation` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `cree_par` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `cree_par` (`cree_par`),
  KEY `idx_annee` (`annee_budgetaire`),
  FOREIGN KEY (`cree_par`) REFERENCES `utilisateurs` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Insertion des données de base
-- --------------------------------------------------------

-- Administrateur par défaut
INSERT INTO `utilisateurs` (`nom`, `prenom`, `email`, `mot_de_passe`, `telephone`, `role`, `statut`, `date_validation`) 
VALUES ('Admin', 'Système', 'admin@mairie.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 00 00 00 00', 'administrateur', 'actif', NOW());

-- Agent municipal par défaut
INSERT INTO `utilisateurs` (`nom`, `prenom`, `email`, `mot_de_passe`, `telephone`, `role`, `statut`, `date_validation`, `cree_par`) 
VALUES ('Kouassi', 'Marie', 'marie.kouassi@mairie.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 02 03 04', 'municipalite', 'actif', NOW(), 1);

-- Configuration budget par défaut (50 millions FCFA)
INSERT INTO `configuration_budget` (`budget_total`, `annee_budgetaire`, `cree_par`) 
VALUES (50000000.00, YEAR(NOW()), 2);

-- --------------------------------------------------------
-- Index et optimisations
-- --------------------------------------------------------

-- Index pour les recherches fréquentes
CREATE INDEX idx_projets_statut_date ON projets(statut, date_soumission);
CREATE INDEX idx_votes_date ON votes(date_vote);
CREATE INDEX idx_notifications_non_lues ON notifications(utilisateur_id, lu, date_creation);
CREATE INDEX idx_journal_date_type ON journal_activite(date_operation, type_operation);

-- --------------------------------------------------------
-- Triggers pour maintenir la cohérence
-- --------------------------------------------------------

-- Trigger pour mettre à jour le nombre de votes
DELIMITER $$
CREATE TRIGGER update_vote_count_insert 
AFTER INSERT ON votes 
FOR EACH ROW 
BEGIN
    UPDATE projets SET nombre_votes = nombre_votes + 1 WHERE id = NEW.projet_id;
END$$

CREATE TRIGGER update_vote_count_delete 
AFTER DELETE ON votes 
FOR EACH ROW 
BEGIN
    UPDATE projets SET nombre_votes = nombre_votes - 1 WHERE id = OLD.projet_id;
END$$

-- Trigger pour mettre à jour le nombre de commentaires
CREATE TRIGGER update_comment_count_insert 
AFTER INSERT ON commentaires 
FOR EACH ROW 
BEGIN
    UPDATE projets SET nombre_commentaires = nombre_commentaires + 1 WHERE id = NEW.projet_id;
END$$

CREATE TRIGGER update_comment_count_delete 
AFTER DELETE ON commentaires 
FOR EACH ROW 
BEGIN
    UPDATE projets SET nombre_commentaires = nombre_commentaires - 1 WHERE id = OLD.projet_id;
END$$

DELIMITER ;
