-- =====================================================
-- SEEDER TEST SIMPLE - Budget Participatif Municipal
-- Test avec données minimales pour identifier le problème
-- =====================================================

-- Désactiver temporairement les vérifications de clés étrangères
SET FOREIGN_KEY_CHECKS = 0;

-- Vider les tables
DELETE FROM commentaires;
DELETE FROM votes;
DELETE FROM notifications;
DELETE FROM documents_utilisateur;
DELETE FROM projets;
DELETE FROM configuration_budget;
DELETE FROM utilisateurs;

-- Réinitialiser les auto-increment
ALTER TABLE commentaires AUTO_INCREMENT = 1;
ALTER TABLE votes AUTO_INCREMENT = 1;
ALTER TABLE notifications AUTO_INCREMENT = 1;
ALTER TABLE documents_utilisateur AUTO_INCREMENT = 1;
ALTER TABLE projets AUTO_INCREMENT = 1;
ALTER TABLE configuration_budget AUTO_INCREMENT = 1;
ALTER TABLE utilisateurs AUTO_INCREMENT = 1;

-- Test 1: Insérer un seul utilisateur admin
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, telephone, quartier, role, statut, date_inscription, date_validation) VALUES
('Admin', 'Test', 'admin@test.ci', 'password123', '0123456789', 'Centre', 'administrateur', 'actif', NOW(), NOW());

-- Vérifier l'insertion
SELECT 'Test utilisateur admin' as test, COUNT(*) as count FROM utilisateurs;

-- Test 2: Insérer configuration budget
INSERT INTO configuration_budget (budget_total, budget_utilise, annee_budgetaire, statut, date_creation, cree_par) VALUES
(10000000.00, 0.00, 2024, 'actif', NOW(), 1);

-- Vérifier l'insertion
SELECT 'Test configuration budget' as test, COUNT(*) as count FROM configuration_budget;

-- Test 3: Insérer un citoyen
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, telephone, quartier, role, statut, date_inscription, date_validation) VALUES
('Doe', 'John', 'john@test.ci', 'password123', '0987654321', 'Adjame', 'citoyen', 'actif', NOW(), NOW());

-- Vérifier l'insertion
SELECT 'Test total utilisateurs' as test, COUNT(*) as count FROM utilisateurs;

-- Test 4: Insérer un projet simple
INSERT INTO projets (titre, description, cout_estime, utilisateur_id, statut, date_soumission, nombre_votes, nombre_commentaires) VALUES
('Projet Test', 'Description du projet test', 1000000.00, 2, 'valide', NOW(), 0, 0);

-- Vérifier l'insertion
SELECT 'Test projet' as test, COUNT(*) as count FROM projets;

-- Test 5: Insérer un vote
INSERT INTO votes (utilisateur_id, projet_id, date_vote, adresse_ip) VALUES
(2, 1, NOW(), '192.168.1.1');

-- Vérifier l'insertion
SELECT 'Test vote' as test, COUNT(*) as count FROM votes;

-- Réactiver les vérifications de clés étrangères
SET FOREIGN_KEY_CHECKS = 1;

-- Résumé final
SELECT 'RÉSUMÉ FINAL' as section;
SELECT 'Utilisateurs' as table_name, COUNT(*) as total FROM utilisateurs;
SELECT 'Projets' as table_name, COUNT(*) as total FROM projets;
SELECT 'Votes' as table_name, COUNT(*) as total FROM votes;
SELECT 'Configuration' as table_name, COUNT(*) as total FROM configuration_budget;

-- Test de structure des tables
SHOW TABLES;
DESCRIBE utilisateurs;
