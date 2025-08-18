-- Script pour corriger la table manquante
-- La table 'business_rules' semble être référencée dans le code mais n'existe pas
-- Elle correspond probablement à la table 'regles_metier' dans le schéma

-- Option 1: Créer un alias de table (vue) pour la compatibilité
CREATE OR REPLACE VIEW business_rules AS 
SELECT * FROM regles_metier;

-- Option 2: Si la table regles_metier n'existe pas non plus, la créer
CREATE TABLE IF NOT EXISTS regles_metier (
  id int NOT NULL AUTO_INCREMENT,
  nom varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  description text COLLATE utf8mb4_unicode_ci,
  condition_json text COLLATE utf8mb4_unicode_ci NOT NULL,
  action_json text COLLATE utf8mb4_unicode_ci NOT NULL,
  actif tinyint(1) DEFAULT '1',
  date_creation datetime DEFAULT CURRENT_TIMESTAMP,
  derniere_modification datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
