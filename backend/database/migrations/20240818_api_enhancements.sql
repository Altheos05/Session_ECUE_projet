-- Migration pour les améliorations API OAuth2.0, rate limiting, webhooks, etc.

-- Table pour les clés d'idempotence
CREATE TABLE IF NOT EXISTS `idempotency_keys` (
  `id` int NOT NULL AUTO_INCREMENT,
  `key_hash` varchar(64) NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_key` (`key_hash`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table pour les webhooks
CREATE TABLE IF NOT EXISTS `webhooks` (
  `id` int NOT NULL AUTO_INCREMENT,
  `event` varchar(100) NOT NULL,
  `callback_url` varchar(500) NOT NULL,
  `secret` varchar(255) DEFAULT NULL,
  `active` boolean DEFAULT TRUE,
  `created_by` int NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_event` (`event`),
  KEY `idx_active` (`active`),
  FOREIGN KEY (`created_by`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table pour les validations de projets (traçabilité améliorée)
CREATE TABLE IF NOT EXISTS `project_validations` (
  `id` varchar(50) NOT NULL,
  `projet_id` int NOT NULL,
  `validated_by` int NOT NULL,
  `decision` enum('approved', 'rejected') NOT NULL,
  `comment` text,
  `attachments` json DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_projet` (`projet_id`),
  KEY `idx_validator` (`validated_by`),
  FOREIGN KEY (`projet_id`) REFERENCES `projets` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`validated_by`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table pour le rate limiting (alternative simple à Redis)
CREATE TABLE IF NOT EXISTS `rate_limits` (
  `id` int NOT NULL AUTO_INCREMENT,
  `identifier` varchar(100) NOT NULL,
  `request_count` int DEFAULT 1,
  `window_start` timestamp DEFAULT CURRENT_TIMESTAMP,
  `expires_at` timestamp NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_identifier` (`identifier`),
  KEY `idx_expires` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table pour les signalements de commentaires
CREATE TABLE IF NOT EXISTS `comment_flags` (
  `id` int NOT NULL AUTO_INCREMENT,
  `comment_id` int NOT NULL,
  `flagged_by` int NOT NULL,
  `reason` enum('spam', 'inappropriate', 'offensive', 'other') NOT NULL,
  `description` text,
  `status` enum('pending', 'reviewed', 'dismissed') DEFAULT 'pending',
  `reviewed_by` int DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_comment` (`comment_id`),
  KEY `idx_status` (`status`),
  FOREIGN KEY (`comment_id`) REFERENCES `commentaires` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`flagged_by`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`reviewed_by`) REFERENCES `utilisateurs` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Ajout de colonnes pour améliorer les projets
ALTER TABLE `projets` 
ADD COLUMN IF NOT EXISTS `quartier` varchar(100) AFTER `cout_estime`,
ADD COLUMN IF NOT EXISTS `categorie` enum('infrastructure', 'environnement', 'social', 'culture', 'sport') AFTER `quartier`,
ADD COLUMN IF NOT EXISTS `etag` varchar(50) GENERATED ALWAYS AS (CONCAT(id, '-', UNIX_TIMESTAMP(date_soumission))) STORED;

-- Index pour améliorer les performances (après ajout des colonnes)
CREATE INDEX IF NOT EXISTS idx_projets_quartier ON projets(quartier);
CREATE INDEX IF NOT EXISTS idx_projets_categorie ON projets(categorie);
CREATE INDEX IF NOT EXISTS idx_projets_etag ON projets(etag);

-- Nettoyage automatique des clés d'idempotence expirées
CREATE EVENT IF NOT EXISTS cleanup_idempotency_keys
ON SCHEDULE EVERY 1 HOUR
DO
  DELETE FROM idempotency_keys WHERE created_at < DATE_SUB(NOW(), INTERVAL 24 HOUR);

-- Nettoyage automatique des rate limits expirés
CREATE EVENT IF NOT EXISTS cleanup_rate_limits
ON SCHEDULE EVERY 5 MINUTE
DO
  DELETE FROM rate_limits WHERE expires_at < NOW();
