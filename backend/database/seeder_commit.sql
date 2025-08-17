-- =====================================================
-- SEEDER AVEC COMMIT EXPLICITE - Budget Participatif Municipal
-- Force les transactions et affiche les résultats
-- =====================================================

-- Activer l'autocommit et forcer les transactions
SET AUTOCOMMIT = 1;
SET FOREIGN_KEY_CHECKS = 0;

-- Afficher la base de données actuelle
SELECT DATABASE() as base_actuelle;

-- Vider les tables
DELETE FROM commentaires;
DELETE FROM votes;
DELETE FROM notifications;
DELETE FROM documents_utilisateur;
DELETE FROM projets;
DELETE FROM configuration_budget;
DELETE FROM utilisateurs;
COMMIT;

-- Réinitialiser les auto-increment
ALTER TABLE utilisateurs AUTO_INCREMENT = 1;
ALTER TABLE projets AUTO_INCREMENT = 1;
ALTER TABLE votes AUTO_INCREMENT = 1;
ALTER TABLE commentaires AUTO_INCREMENT = 1;
ALTER TABLE notifications AUTO_INCREMENT = 1;
ALTER TABLE documents_utilisateur AUTO_INCREMENT = 1;
ALTER TABLE configuration_budget AUTO_INCREMENT = 1;
COMMIT;

-- ÉTAPE 1: Insérer l'administrateur
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, telephone, quartier, role, statut, date_inscription, date_validation) VALUES
('Admin', 'Système', 'admin@budget-participatif.ci', 'admin123', '+225 07 12 34 56 78', 'Centre-ville', 'administrateur', 'actif', '2024-01-01 08:00:00', '2024-01-01 08:00:00');
COMMIT;

-- Vérification immédiate
SELECT 'ÉTAPE 1 - Admin inséré' as etape, COUNT(*) as count FROM utilisateurs WHERE role = 'administrateur';

-- ÉTAPE 2: Insérer un agent municipal
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, telephone, quartier, role, statut, date_inscription, date_validation) VALUES
('Kouassi', 'Marie-Claire', 'marie.kouassi@mairie-abidjan.ci', 'marie123', '+225 05 23 45 67 89', 'Plateau', 'municipalite', 'actif', '2024-01-15 09:00:00', '2024-01-15 09:00:00');
COMMIT;

-- Vérification immédiate
SELECT 'ÉTAPE 2 - Municipal inséré' as etape, COUNT(*) as count FROM utilisateurs WHERE role = 'municipalite';

-- ÉTAPE 3: Insérer des citoyens
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, telephone, quartier, role, statut, date_inscription, date_validation) VALUES
('Traoré', 'Aminata', 'aminata.traore@gmail.com', 'aminata123', '+225 07 11 22 33 44', 'Adjamé', 'citoyen', 'actif', '2024-02-01 14:30:00', '2024-02-03 16:00:00'),
('Koné', 'Seydou', 'seydou.kone@yahoo.fr', 'seydou123', '+225 05 55 66 77 88', 'Yopougon', 'citoyen', 'actif', '2024-02-05 11:15:00', '2024-02-07 09:30:00'),
('Ouattara', 'Fatou', 'fatou.ouattara@hotmail.com', 'fatou123', '+225 01 99 88 77 66', 'Marcory', 'citoyen', 'actif', '2024-02-10 16:45:00', '2024-02-12 14:20:00');
COMMIT;

-- Vérification immédiate
SELECT 'ÉTAPE 3 - Citoyens insérés' as etape, COUNT(*) as count FROM utilisateurs WHERE role = 'citoyen';

-- ÉTAPE 4: Configuration budget
INSERT INTO configuration_budget (budget_total, budget_utilise, annee_budgetaire, statut, date_creation, cree_par) VALUES
(50000000.00, 0.00, 2024, 'actif', '2024-01-01 08:00:00', 1);
COMMIT;

-- Vérification immédiate
SELECT 'ÉTAPE 4 - Budget configuré' as etape, COUNT(*) as count FROM configuration_budget;

-- ÉTAPE 5: Projets
INSERT INTO projets (titre, description, cout_estime, utilisateur_id, statut, date_soumission, date_verification, date_decision, verifie_par, nombre_votes, nombre_commentaires) VALUES
('Rénovation du marché d\'Adjamé', 'Modernisation des infrastructures du grand marché d\'Adjamé avec amélioration de l\'éclairage, des allées et des systèmes d\'évacuation des eaux usées.', 15000000.00, 3, 'valide', '2024-02-05 10:00:00', '2024-02-08 14:30:00', '2024-02-08 14:30:00', 2, 0, 0),
('Construction d\'un terrain de sport à Yopougon', 'Aménagement d\'un terrain multisports (football, basketball) avec éclairage nocturne et gradins pour 200 personnes.', 8500000.00, 4, 'valide', '2024-02-10 15:30:00', '2024-02-12 11:45:00', '2024-02-12 11:45:00', 2, 0, 0),
('Installation de fontaines publiques à Marcory', 'Installation de 5 fontaines d\'eau potable dans les zones densément peuplées de Marcory.', 3200000.00, 5, 'valide', '2024-02-15 09:15:00', '2024-02-17 16:20:00', '2024-02-17 16:20:00', 2, 0, 0);
COMMIT;

-- Vérification immédiate
SELECT 'ÉTAPE 5 - Projets insérés' as etape, COUNT(*) as count FROM projets;

-- ÉTAPE 6: Votes
INSERT INTO votes (utilisateur_id, projet_id, date_vote, adresse_ip) VALUES
(3, 1, '2024-02-10 09:15:00', '192.168.1.101'),
(4, 1, '2024-02-10 14:30:00', '192.168.1.102'),
(5, 1, '2024-02-11 11:45:00', '192.168.1.103'),
(3, 2, '2024-02-15 10:20:00', '192.168.1.101'),
(4, 2, '2024-02-15 14:15:00', '192.168.1.102'),
(5, 3, '2024-02-20 09:45:00', '192.168.1.103');
COMMIT;

-- Vérification immédiate
SELECT 'ÉTAPE 6 - Votes insérés' as etape, COUNT(*) as count FROM votes;

-- ÉTAPE 7: Commentaires
INSERT INTO commentaires (projet_id, utilisateur_id, contenu, date_commentaire, statut) VALUES
(1, 4, 'Excellente initiative ! Ce marché a vraiment besoin d\'être modernisé.', '2024-02-10 15:45:00', 'actif'),
(2, 3, 'Parfait pour nos jeunes ! Il serait bien d\'organiser des tournois réguliers.', '2024-02-15 11:30:00', 'actif');
COMMIT;

-- Vérification immédiate
SELECT 'ÉTAPE 7 - Commentaires insérés' as etape, COUNT(*) as count FROM commentaires;

-- ÉTAPE 8: Notifications
INSERT INTO notifications (utilisateur_id, titre, message, type, lu, date_creation) VALUES
(3, 'Compte validé', 'Félicitations ! Votre compte a été validé par la municipalité.', 'validation_compte', 1, '2024-02-03 16:00:00'),
(4, 'Compte validé', 'Félicitations ! Votre compte a été validé par la municipalité.', 'validation_compte', 1, '2024-02-07 09:30:00'),
(3, 'Projet validé', 'Votre projet "Rénovation du marché d\'Adjamé" a été validé.', 'projet_valide', 1, '2024-02-08 14:30:00');
COMMIT;

-- Vérification immédiate
SELECT 'ÉTAPE 8 - Notifications insérées' as etape, COUNT(*) as count FROM notifications;

-- Réactiver les vérifications de clés étrangères
SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================
-- RÉSUMÉ FINAL COMPLET
-- =====================================================

SELECT '========== RÉSUMÉ FINAL ==========' as section;

SELECT 
    'Utilisateurs' as table_name,
    COUNT(*) as total_records,
    SUM(CASE WHEN role = 'administrateur' THEN 1 ELSE 0 END) as administrateurs,
    SUM(CASE WHEN role = 'municipalite' THEN 1 ELSE 0 END) as municipalite,
    SUM(CASE WHEN role = 'citoyen' THEN 1 ELSE 0 END) as citoyens
FROM utilisateurs;

SELECT 
    'Projets' as table_name,
    COUNT(*) as total_records,
    SUM(CASE WHEN statut = 'valide' THEN 1 ELSE 0 END) as projets_valides,
    CONCAT(FORMAT(SUM(cout_estime), 0), ' FCFA') as cout_total
FROM projets;

SELECT 'Votes' as table_name, COUNT(*) as total_records FROM votes;
SELECT 'Commentaires' as table_name, COUNT(*) as total_records FROM commentaires;
SELECT 'Notifications' as table_name, COUNT(*) as total_records FROM notifications;
SELECT 'Configuration Budget' as table_name, COUNT(*) as total_records FROM configuration_budget;

-- Test de quelques données spécifiques
SELECT 'Détail utilisateurs:' as info;
SELECT id, nom, prenom, email, role, statut FROM utilisateurs ORDER BY id;

SELECT 'Détail projets:' as info;
SELECT id, titre, cout_estime, statut FROM projets ORDER BY id;

SELECT 'SEEDER TERMINÉ AVEC SUCCÈS !' as resultat;
