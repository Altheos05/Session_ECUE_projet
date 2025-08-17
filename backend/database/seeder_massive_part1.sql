-- =====================================================
-- SEEDER MASSIF PARTIE 1 - Utilisateurs et Configuration
-- Budget Participatif Municipal - Données volumineuses
-- =====================================================

SET AUTOCOMMIT = 1;
SET FOREIGN_KEY_CHECKS = 0;
SET UNIQUE_CHECKS = 0;

-- Vider les tables
DELETE FROM commentaires;
DELETE FROM votes;
DELETE FROM notifications;
DELETE FROM documents_utilisateur;
DELETE FROM projets;
DELETE FROM configuration_budget;
DELETE FROM utilisateurs;
COMMIT;

-- Réinitialiser auto-increment
ALTER TABLE utilisateurs AUTO_INCREMENT = 1;
ALTER TABLE projets AUTO_INCREMENT = 1;
ALTER TABLE votes AUTO_INCREMENT = 1;
ALTER TABLE commentaires AUTO_INCREMENT = 1;
ALTER TABLE notifications AUTO_INCREMENT = 1;
ALTER TABLE documents_utilisateur AUTO_INCREMENT = 1;
ALTER TABLE configuration_budget AUTO_INCREMENT = 1;
COMMIT;

-- ADMINISTRATEURS ET MUNICIPALITÉ (5 utilisateurs)
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, telephone, quartier, role, statut, date_inscription, date_validation) VALUES
('Admin', 'Système', 'admin@budget-participatif.ci', 'admin123', '+225 07 12 34 56 78', 'Centre-ville', 'administrateur', 'actif', '2024-01-01 08:00:00', '2024-01-01 08:00:00'),
('Kouassi', 'Marie-Claire', 'marie.kouassi@mairie-abidjan.ci', 'marie123', '+225 05 23 45 67 89', 'Plateau', 'municipalite', 'actif', '2024-01-15 09:00:00', '2024-01-15 09:00:00'),
('Diabaté', 'Ibrahim', 'ibrahim.diabate@mairie-abidjan.ci', 'ibrahim123', '+225 01 34 56 78 90', 'Cocody', 'municipalite', 'actif', '2024-01-20 10:00:00', '2024-01-20 10:00:00'),
('N\'Guessan', 'Adjoua', 'adjoua.nguessan@mairie-abidjan.ci', 'adjoua123', '+225 07 45 67 89 01', 'Treichville', 'municipalite', 'actif', '2024-01-25 11:00:00', '2024-01-25 11:00:00'),
('Bamba', 'Souleymane', 'souleymane.bamba@mairie-abidjan.ci', 'souleymane123', '+225 05 56 78 90 12', 'Yopougon', 'municipalite', 'actif', '2024-01-30 12:00:00', '2024-01-30 12:00:00');

-- CITOYENS ACTIFS ADJAMÉ (50 utilisateurs)
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, telephone, quartier, role, statut, date_inscription, date_validation) VALUES
('Traoré', 'Aminata', 'aminata.traore1@gmail.com', 'pass123', '+225 07 11 22 33 01', 'Adjamé', 'citoyen', 'actif', '2024-02-01 08:00:00', '2024-02-03 10:00:00'),
('Koné', 'Seydou', 'seydou.kone1@yahoo.fr', 'pass123', '+225 05 11 22 33 02', 'Adjamé', 'citoyen', 'actif', '2024-02-01 09:00:00', '2024-02-03 11:00:00'),
('Ouattara', 'Fatou', 'fatou.ouattara1@hotmail.com', 'pass123', '+225 01 11 22 33 03', 'Adjamé', 'citoyen', 'actif', '2024-02-01 10:00:00', '2024-02-03 12:00:00'),
('Sanogo', 'Bakary', 'bakary.sanogo1@yahoo.fr', 'pass123', '+225 07 11 22 33 04', 'Adjamé', 'citoyen', 'actif', '2024-02-01 11:00:00', '2024-02-03 13:00:00'),
('Keita', 'Salimata', 'salimata.keita1@hotmail.com', 'pass123', '+225 05 11 22 33 05', 'Adjamé', 'citoyen', 'actif', '2024-02-01 12:00:00', '2024-02-03 14:00:00'),
('Doumbia', 'Lassana', 'lassana.doumbia1@gmail.com', 'pass123', '+225 01 11 22 33 06', 'Adjamé', 'citoyen', 'actif', '2024-02-01 13:00:00', '2024-02-03 15:00:00'),
('Camara', 'Fatoumata', 'fatoumata.camara1@orange.ci', 'pass123', '+225 07 11 22 33 07', 'Adjamé', 'citoyen', 'actif', '2024-02-01 14:00:00', '2024-02-03 16:00:00'),
('Touré', 'Mamadou', 'mamadou.toure1@yahoo.fr', 'pass123', '+225 05 11 22 33 08', 'Adjamé', 'citoyen', 'actif', '2024-02-01 15:00:00', '2024-02-03 17:00:00'),
('Diallo', 'Aissata', 'aissata.diallo1@gmail.com', 'pass123', '+225 01 11 22 33 09', 'Adjamé', 'citoyen', 'actif', '2024-02-01 16:00:00', '2024-02-03 18:00:00'),
('Fofana', 'Moussa', 'moussa.fofana1@moov.ci', 'pass123', '+225 07 11 22 33 10', 'Adjamé', 'citoyen', 'actif', '2024-02-02 08:00:00', '2024-02-04 10:00:00'),
('Sylla', 'Mariam', 'mariam.sylla1@orange.ci', 'pass123', '+225 05 11 22 33 11', 'Adjamé', 'citoyen', 'actif', '2024-02-02 09:00:00', '2024-02-04 11:00:00'),
('Cissé', 'Aboubacar', 'aboubacar.cisse1@yahoo.fr', 'pass123', '+225 01 11 22 33 12', 'Adjamé', 'citoyen', 'actif', '2024-02-02 10:00:00', '2024-02-04 12:00:00'),
('Kone', 'Awa', 'awa.kone1@gmail.com', 'pass123', '+225 07 11 22 33 13', 'Adjamé', 'citoyen', 'actif', '2024-02-02 11:00:00', '2024-02-04 13:00:00'),
('Dembélé', 'Sekou', 'sekou.dembele1@hotmail.com', 'pass123', '+225 05 11 22 33 14', 'Adjamé', 'citoyen', 'actif', '2024-02-02 12:00:00', '2024-02-04 14:00:00'),
('Bah', 'Kadiatou', 'kadiatou.bah1@moov.ci', 'pass123', '+225 01 11 22 33 15', 'Adjamé', 'citoyen', 'actif', '2024-02-02 13:00:00', '2024-02-04 15:00:00'),
('Sacko', 'Ibrahima', 'ibrahima.sacko1@orange.ci', 'pass123', '+225 07 11 22 33 16', 'Adjamé', 'citoyen', 'actif', '2024-02-02 14:00:00', '2024-02-04 16:00:00'),
('Traoré', 'Rokia', 'rokia.traore1@gmail.com', 'pass123', '+225 05 11 22 33 17', 'Adjamé', 'citoyen', 'actif', '2024-02-02 15:00:00', '2024-02-04 17:00:00'),
('Coulibaly', 'Dramane', 'dramane.coulibaly1@yahoo.fr', 'pass123', '+225 01 11 22 33 18', 'Adjamé', 'citoyen', 'actif', '2024-02-02 16:00:00', '2024-02-04 18:00:00'),
('Sidibé', 'Hawa', 'hawa.sidibe1@hotmail.com', 'pass123', '+225 07 11 22 33 19', 'Adjamé', 'citoyen', 'actif', '2024-02-03 08:00:00', '2024-02-05 10:00:00'),
('Konaté', 'Ousmane', 'ousmane.konate1@moov.ci', 'pass123', '+225 05 11 22 33 20', 'Adjamé', 'citoyen', 'actif', '2024-02-03 09:00:00', '2024-02-05 11:00:00'),
('Diarra', 'Aminata', 'aminata.diarra1@orange.ci', 'pass123', '+225 01 11 22 33 21', 'Adjamé', 'citoyen', 'actif', '2024-02-03 10:00:00', '2024-02-05 12:00:00'),
('Bagayoko', 'Souleymane', 'souleymane.bagayoko1@gmail.com', 'pass123', '+225 07 11 22 33 22', 'Adjamé', 'citoyen', 'actif', '2024-02-03 11:00:00', '2024-02-05 13:00:00'),
('Maiga', 'Fatoumata', 'fatoumata.maiga1@yahoo.fr', 'pass123', '+225 05 11 22 33 23', 'Adjamé', 'citoyen', 'actif', '2024-02-03 12:00:00', '2024-02-05 14:00:00'),
('Sissoko', 'Modibo', 'modibo.sissoko1@hotmail.com', 'pass123', '+225 01 11 22 33 24', 'Adjamé', 'citoyen', 'actif', '2024-02-03 13:00:00', '2024-02-05 15:00:00'),
('Dao', 'Mariam', 'mariam.dao1@moov.ci', 'pass123', '+225 07 11 22 33 25', 'Adjamé', 'citoyen', 'actif', '2024-02-03 14:00:00', '2024-02-05 16:00:00'),
('Bamba', 'Moussa', 'moussa.bamba1@gmail.com', 'pass123', '+225 05 11 22 33 26', 'Adjamé', 'citoyen', 'actif', '2024-02-03 15:00:00', '2024-02-05 17:00:00'),
('Coulibaly', 'Aïcha', 'aicha.coulibaly1@orange.ci', 'pass123', '+225 01 11 22 33 27', 'Adjamé', 'citoyen', 'actif', '2024-02-03 16:00:00', '2024-02-05 18:00:00'),
('N\'Guessan', 'Koffi', 'koffi.nguessan1@moov.ci', 'pass123', '+225 07 11 22 33 28', 'Adjamé', 'citoyen', 'actif', '2024-02-04 08:00:00', '2024-02-06 10:00:00'),
('Diouf', 'Mariama', 'mariama.diouf1@gmail.com', 'pass123', '+225 05 11 22 33 29', 'Adjamé', 'citoyen', 'actif', '2024-02-04 09:00:00', '2024-02-06 11:00:00'),
('Yao', 'Akissi', 'akissi.yao1@gmail.com', 'pass123', '+225 01 11 22 33 30', 'Adjamé', 'citoyen', 'actif', '2024-02-04 10:00:00', '2024-02-06 12:00:00'),
('Koné', 'Brahima', 'brahima.kone1@yahoo.fr', 'pass123', '+225 07 11 22 33 31', 'Adjamé', 'citoyen', 'actif', '2024-02-04 11:00:00', '2024-02-06 13:00:00'),
('Traoré', 'Djénéba', 'djeneba.traore1@hotmail.com', 'pass123', '+225 05 11 22 33 32', 'Adjamé', 'citoyen', 'actif', '2024-02-04 12:00:00', '2024-02-06 14:00:00'),
('Ouattara', 'Alassane', 'alassane.ouattara1@moov.ci', 'pass123', '+225 01 11 22 33 33', 'Adjamé', 'citoyen', 'actif', '2024-02-04 13:00:00', '2024-02-06 15:00:00'),
('Diabaté', 'Safiatou', 'safiatou.diabate1@orange.ci', 'pass123', '+225 07 11 22 33 34', 'Adjamé', 'citoyen', 'actif', '2024-02-04 14:00:00', '2024-02-06 16:00:00'),
('Sangaré', 'Moussa', 'moussa.sangare1@gmail.com', 'pass123', '+225 05 11 22 33 35', 'Adjamé', 'citoyen', 'actif', '2024-02-04 15:00:00', '2024-02-06 17:00:00'),
('Konaté', 'Aicha', 'aicha.konate1@yahoo.fr', 'pass123', '+225 01 11 22 33 36', 'Adjamé', 'citoyen', 'actif', '2024-02-04 16:00:00', '2024-02-06 18:00:00'),
('Dembélé', 'Adama', 'adama.dembele1@hotmail.com', 'pass123', '+225 07 11 22 33 37', 'Adjamé', 'citoyen', 'actif', '2024-02-05 08:00:00', '2024-02-07 10:00:00'),
('Fofana', 'Mariam', 'mariam.fofana1@moov.ci', 'pass123', '+225 05 11 22 33 38', 'Adjamé', 'citoyen', 'actif', '2024-02-05 09:00:00', '2024-02-07 11:00:00'),
('Cissé', 'Seydou', 'seydou.cisse1@orange.ci', 'pass123', '+225 01 11 22 33 39', 'Adjamé', 'citoyen', 'actif', '2024-02-05 10:00:00', '2024-02-07 12:00:00'),
('Diallo', 'Fatou', 'fatou.diallo1@gmail.com', 'pass123', '+225 07 11 22 33 40', 'Adjamé', 'citoyen', 'actif', '2024-02-05 11:00:00', '2024-02-07 13:00:00'),
('Sylla', 'Ibrahim', 'ibrahim.sylla1@yahoo.fr', 'pass123', '+225 05 11 22 33 41', 'Adjamé', 'citoyen', 'actif', '2024-02-05 12:00:00', '2024-02-07 14:00:00'),
('Bagayoko', 'Aminata', 'aminata.bagayoko1@hotmail.com', 'pass123', '+225 01 11 22 33 42', 'Adjamé', 'citoyen', 'actif', '2024-02-05 13:00:00', '2024-02-07 15:00:00'),
('Maiga', 'Souleymane', 'souleymane.maiga1@moov.ci', 'pass123', '+225 07 11 22 33 43', 'Adjamé', 'citoyen', 'actif', '2024-02-05 14:00:00', '2024-02-07 16:00:00'),
('Sissoko', 'Hawa', 'hawa.sissoko1@orange.ci', 'pass123', '+225 05 11 22 33 44', 'Adjamé', 'citoyen', 'actif', '2024-02-05 15:00:00', '2024-02-07 17:00:00'),
('Dao', 'Ousmane', 'ousmane.dao1@gmail.com', 'pass123', '+225 01 11 22 33 45', 'Adjamé', 'citoyen', 'actif', '2024-02-05 16:00:00', '2024-02-07 18:00:00'),
('Keita', 'Djénéba', 'djeneba.keita1@yahoo.fr', 'pass123', '+225 07 11 22 33 46', 'Adjamé', 'citoyen', 'actif', '2024-02-06 08:00:00', '2024-02-08 10:00:00'),
('Doumbia', 'Modibo', 'modibo.doumbia1@hotmail.com', 'pass123', '+225 05 11 22 33 47', 'Adjamé', 'citoyen', 'actif', '2024-02-06 09:00:00', '2024-02-08 11:00:00'),
('Camara', 'Safiatou', 'safiatou.camara1@moov.ci', 'pass123', '+225 01 11 22 33 48', 'Adjamé', 'citoyen', 'actif', '2024-02-06 10:00:00', '2024-02-08 12:00:00'),
('Touré', 'Brahima', 'brahima.toure1@orange.ci', 'pass123', '+225 07 11 22 33 49', 'Adjamé', 'citoyen', 'actif', '2024-02-06 11:00:00', '2024-02-08 13:00:00'),
('Diarra', 'Mariam', 'mariam.diarra1@gmail.com', 'pass123', '+225 05 11 22 33 50', 'Adjamé', 'citoyen', 'actif', '2024-02-06 12:00:00', '2024-02-08 14:00:00');

COMMIT;

-- CONFIGURATION BUDGET
INSERT INTO configuration_budget (budget_total, budget_utilise, annee_budgetaire, statut, date_creation, cree_par) VALUES
(100000000.00, 0.00, 2024, 'actif', '2024-01-01 08:00:00', 1);

COMMIT;

-- VÉRIFICATIONS
SELECT 'PARTIE 1 TERMINÉE' as resultat;
SELECT 'Utilisateurs insérés' as etape, COUNT(*) as count FROM utilisateurs;
SELECT 'Configuration budget' as etape, COUNT(*) as count FROM configuration_budget;
SELECT 'Citoyens Adjamé' as etape, COUNT(*) as count FROM utilisateurs WHERE quartier = 'Adjamé';

-- Réactiver les contraintes
SET FOREIGN_KEY_CHECKS = 1;
SET UNIQUE_CHECKS = 1;
