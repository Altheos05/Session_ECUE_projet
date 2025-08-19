-- Migration adaptée pour le système de revue académique Session ECUE
-- Améliorations API OAuth2.0, rate limiting, webhooks, etc.

-- Table pour les clés d'idempotence (déjà créée mais on s'assure)
CREATE TABLE IF NOT EXISTS `idempotency_keys` (
  `id` int NOT NULL AUTO_INCREMENT,
  `key_hash` varchar(64) NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_key` (`key_hash`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table pour les webhooks (déjà créée mais on s'assure)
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

-- Table pour les validations d'articles (adaptée pour le système académique)
CREATE TABLE IF NOT EXISTS `article_validations` (
  `id` varchar(50) NOT NULL,
  `article_id` int NOT NULL,
  `validated_by` int NOT NULL,
  `decision` enum('approved', 'rejected', 'revision_required') NOT NULL,
  `comment` text,
  `attachments` json DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_article` (`article_id`),
  KEY `idx_validator` (`validated_by`),
  FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE,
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

-- Table pour les signalements de commentaires (adaptée pour les évaluations)
CREATE TABLE IF NOT EXISTS `evaluation_flags` (
  `id` int NOT NULL AUTO_INCREMENT,
  `evaluation_id` int NOT NULL,
  `flagged_by` int NOT NULL,
  `reason` enum('spam', 'inappropriate', 'offensive', 'bias', 'other') NOT NULL,
  `description` text,
  `status` enum('pending', 'reviewed', 'dismissed') DEFAULT 'pending',
  `reviewed_by` int DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_evaluation` (`evaluation_id`),
  KEY `idx_status` (`status`),
  FOREIGN KEY (`evaluation_id`) REFERENCES `evaluations` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`flagged_by`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`reviewed_by`) REFERENCES `utilisateurs` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Ajout de colonnes pour améliorer les articles
ALTER TABLE `articles` 
ADD COLUMN IF NOT EXISTS `keywords` varchar(500) AFTER `doi`,
ADD COLUMN IF NOT EXISTS `language` enum('fr', 'en', 'es', 'de') DEFAULT 'fr' AFTER `keywords`,
ADD COLUMN IF NOT EXISTS `etag` varchar(50) GENERATED ALWAYS AS (CONCAT(id, '-', UNIX_TIMESTAMP(submitted_at))) STORED;

-- Index pour améliorer les performances
CREATE INDEX IF NOT EXISTS idx_articles_keywords ON articles(keywords);
CREATE INDEX IF NOT EXISTS idx_articles_language ON articles(language);
CREATE INDEX IF NOT EXISTS idx_articles_etag ON articles(etag);
CREATE INDEX IF NOT EXISTS idx_articles_status ON articles(statut);

-- Index pour la messagerie interne
CREATE INDEX IF NOT EXISTS idx_messagerie_expediteur ON messagerie_interne(expediteur_id);
CREATE INDEX IF NOT EXISTS idx_messagerie_destinataire ON messagerie_interne(destinataire_id);
CREATE INDEX IF NOT EXISTS idx_messagerie_article ON messagerie_interne(article_id);
CREATE INDEX IF NOT EXISTS idx_messagerie_lu ON messagerie_interne(lu_at);

-- Table pour les sessions utilisateur (sécurité améliorée)
CREATE TABLE IF NOT EXISTS `user_sessions` (
  `id` varchar(128) NOT NULL,
  `user_id` int NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `last_activity` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `expires_at` timestamp NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_expires` (`expires_at`),
  KEY `idx_last_activity` (`last_activity`),
  FOREIGN KEY (`user_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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

-- Nettoyage automatique des sessions expirées
CREATE EVENT IF NOT EXISTS cleanup_expired_sessions
ON SCHEDULE EVERY 1 HOUR
DO
  DELETE FROM user_sessions WHERE expires_at < NOW();

-- Confirmation
SELECT 'Migration académique appliquée avec succès!' as status;
