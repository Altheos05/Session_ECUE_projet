-- Script de configuration de la base de données pour Session ECUE Projet
-- À exécuter en tant qu'utilisateur root MariaDB

-- Création de la base de données
CREATE DATABASE IF NOT EXISTS session_ecue_db 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- Création d'un utilisateur dédié pour l'application
-- Remplacez 'votre_mot_de_passe' par un mot de passe sécurisé
CREATE USER IF NOT EXISTS 'session_ecue_user'@'localhost' IDENTIFIED BY 'session_ecue_pass_2024!';

-- Attribution des permissions à l'utilisateur
GRANT ALL PRIVILEGES ON session_ecue_db.* TO 'session_ecue_user'@'localhost';

-- Actualisation des privilèges
FLUSH PRIVILEGES;

-- Affichage de confirmation
SELECT 'Base de données et utilisateur créés avec succès!' as status;

-- Sélectionner la base de données pour la suite
USE session_ecue_db;
