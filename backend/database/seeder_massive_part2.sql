-- =====================================================
-- SEEDER MASSIF PARTIE 2 - Plus d'utilisateurs et projets
-- =====================================================

SET AUTOCOMMIT = 1;
SET FOREIGN_KEY_CHECKS = 0;

-- CITOYENS YOPOUGON (50 utilisateurs)
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, telephone, quartier, role, statut, date_inscription, date_validation) VALUES
('Koné', 'Fatima', 'fatima.kone1@gmail.com', 'pass123', '+225 05 22 33 44 01', 'Yopougon', 'citoyen', 'actif', '2024-03-01 08:00:00', '2024-03-03 10:00:00'),
('Traoré', 'Adama', 'adama.traore1@yahoo.fr', 'pass123', '+225 07 22 33 44 02', 'Yopougon', 'citoyen', 'actif', '2024-03-01 09:00:00', '2024-03-03 11:00:00'),
('Ouattara', 'Mariama', 'mariama.ouattara1@hotmail.com', 'pass123', '+225 01 22 33 44 03', 'Yopougon', 'citoyen', 'actif', '2024-03-01 10:00:00', '2024-03-03 12:00:00'),
('Sanogo', 'Sekou', 'sekou.sanogo1@moov.ci', 'pass123', '+225 05 22 33 44 04', 'Yopougon', 'citoyen', 'actif', '2024-03-01 11:00:00', '2024-03-03 13:00:00'),
('Keita', 'Aissata', 'aissata.keita1@orange.ci', 'pass123', '+225 07 22 33 44 05', 'Yopougon', 'citoyen', 'actif', '2024-03-01 12:00:00', '2024-03-03 14:00:00'),
('Doumbia', 'Moussa', 'moussa.doumbia1@gmail.com', 'pass123', '+225 01 22 33 44 06', 'Yopougon', 'citoyen', 'actif', '2024-03-01 13:00:00', '2024-03-03 15:00:00'),
('Camara', 'Djénéba', 'djeneba.camara1@yahoo.fr', 'pass123', '+225 05 22 33 44 07', 'Yopougon', 'citoyen', 'actif', '2024-03-01 14:00:00', '2024-03-03 16:00:00'),
('Touré', 'Souleymane', 'souleymane.toure1@hotmail.com', 'pass123', '+225 07 22 33 44 08', 'Yopougon', 'citoyen', 'actif', '2024-03-01 15:00:00', '2024-03-03 17:00:00'),
('Diallo', 'Hawa', 'hawa.diallo1@moov.ci', 'pass123', '+225 01 22 33 44 09', 'Yopougon', 'citoyen', 'actif', '2024-03-01 16:00:00', '2024-03-03 18:00:00'),
('Fofana', 'Ibrahim', 'ibrahim.fofana1@orange.ci', 'pass123', '+225 05 22 33 44 10', 'Yopougon', 'citoyen', 'actif', '2024-03-02 08:00:00', '2024-03-04 10:00:00'),
('Sylla', 'Fatou', 'fatou.sylla1@gmail.com', 'pass123', '+225 07 22 33 44 11', 'Yopougon', 'citoyen', 'actif', '2024-03-02 09:00:00', '2024-03-04 11:00:00'),
('Cissé', 'Adama', 'adama.cisse1@yahoo.fr', 'pass123', '+225 01 22 33 44 12', 'Yopougon', 'citoyen', 'actif', '2024-03-02 10:00:00', '2024-03-04 12:00:00'),
('Kone', 'Mariam', 'mariam.kone1@hotmail.com', 'pass123', '+225 05 22 33 44 13', 'Yopougon', 'citoyen', 'actif', '2024-03-02 11:00:00', '2024-03-04 13:00:00'),
('Dembélé', 'Ousmane', 'ousmane.dembele1@moov.ci', 'pass123', '+225 07 22 33 44 14', 'Yopougon', 'citoyen', 'actif', '2024-03-02 12:00:00', '2024-03-04 14:00:00'),
('Bagayoko', 'Safiatou', 'safiatou.bagayoko1@orange.ci', 'pass123', '+225 01 22 33 44 15', 'Yopougon', 'citoyen', 'actif', '2024-03-02 13:00:00', '2024-03-04 15:00:00'),
('Maiga', 'Modibo', 'modibo.maiga1@gmail.com', 'pass123', '+225 05 22 33 44 16', 'Yopougon', 'citoyen', 'actif', '2024-03-02 14:00:00', '2024-03-04 16:00:00'),
('Sissoko', 'Aminata', 'aminata.sissoko1@yahoo.fr', 'pass123', '+225 07 22 33 44 17', 'Yopougon', 'citoyen', 'actif', '2024-03-02 15:00:00', '2024-03-04 17:00:00'),
('Dao', 'Sekou', 'sekou.dao1@hotmail.com', 'pass123', '+225 01 22 33 44 18', 'Yopougon', 'citoyen', 'actif', '2024-03-02 16:00:00', '2024-03-04 18:00:00'),
('Keita', 'Mariama', 'mariama.keita1@moov.ci', 'pass123', '+225 05 22 33 44 19', 'Yopougon', 'citoyen', 'actif', '2024-03-03 08:00:00', '2024-03-05 10:00:00'),
('Doumbia', 'Brahima', 'brahima.doumbia1@orange.ci', 'pass123', '+225 07 22 33 44 20', 'Yopougon', 'citoyen', 'actif', '2024-03-03 09:00:00', '2024-03-05 11:00:00'),
('Camara', 'Hawa', 'hawa.camara1@gmail.com', 'pass123', '+225 01 22 33 44 21', 'Yopougon', 'citoyen', 'actif', '2024-03-03 10:00:00', '2024-03-05 12:00:00'),
('Touré', 'Adama', 'adama.toure1@yahoo.fr', 'pass123', '+225 05 22 33 44 22', 'Yopougon', 'citoyen', 'actif', '2024-03-03 11:00:00', '2024-03-05 13:00:00'),
('Diarra', 'Souleymane', 'souleymane.diarra1@hotmail.com', 'pass123', '+225 07 22 33 44 23', 'Yopougon', 'citoyen', 'actif', '2024-03-03 12:00:00', '2024-03-05 14:00:00'),
('Coulibaly', 'Fatou', 'fatou.coulibaly1@moov.ci', 'pass123', '+225 01 22 33 44 24', 'Yopougon', 'citoyen', 'actif', '2024-03-03 13:00:00', '2024-03-05 15:00:00'),
('N\'Guessan', 'Moussa', 'moussa.nguessan1@orange.ci', 'pass123', '+225 05 22 33 44 25', 'Yopougon', 'citoyen', 'actif', '2024-03-03 14:00:00', '2024-03-05 16:00:00'),
('Bamba', 'Aïcha', 'aicha.bamba1@gmail.com', 'pass123', '+225 07 22 33 44 26', 'Yopougon', 'citoyen', 'actif', '2024-03-03 15:00:00', '2024-03-05 17:00:00'),
('Yao', 'Koffi', 'koffi.yao1@yahoo.fr', 'pass123', '+225 01 22 33 44 27', 'Yopougon', 'citoyen', 'actif', '2024-03-03 16:00:00', '2024-03-05 18:00:00'),
('Diouf', 'Akissi', 'akissi.diouf1@hotmail.com', 'pass123', '+225 05 22 33 44 28', 'Yopougon', 'citoyen', 'actif', '2024-03-04 08:00:00', '2024-03-06 10:00:00'),
('Koné', 'Mariama', 'mariama.kone1@moov.ci', 'pass123', '+225 07 22 33 44 29', 'Yopougon', 'citoyen', 'actif', '2024-03-04 09:00:00', '2024-03-06 11:00:00'),
('Traoré', 'Brahima', 'brahima.traore1@orange.ci', 'pass123', '+225 01 22 33 44 30', 'Yopougon', 'citoyen', 'actif', '2024-03-04 10:00:00', '2024-03-06 12:00:00'),
('Ouattara', 'Djénéba', 'djeneba.ouattara1@gmail.com', 'pass123', '+225 05 22 33 44 31', 'Yopougon', 'citoyen', 'actif', '2024-03-04 11:00:00', '2024-03-06 13:00:00'),
('Sanogo', 'Alassane', 'alassane.sanogo1@yahoo.fr', 'pass123', '+225 07 22 33 44 32', 'Yopougon', 'citoyen', 'actif', '2024-03-04 12:00:00', '2024-03-06 14:00:00'),
('Keita', 'Safiatou', 'safiatou.keita1@hotmail.com', 'pass123', '+225 01 22 33 44 33', 'Yopougon', 'citoyen', 'actif', '2024-03-04 13:00:00', '2024-03-06 15:00:00'),
('Doumbia', 'Moussa', 'moussa.doumbia2@moov.ci', 'pass123', '+225 05 22 33 44 34', 'Yopougon', 'citoyen', 'actif', '2024-03-04 14:00:00', '2024-03-06 16:00:00'),
('Camara', 'Aicha', 'aicha.camara1@orange.ci', 'pass123', '+225 07 22 33 44 35', 'Yopougon', 'citoyen', 'actif', '2024-03-04 15:00:00', '2024-03-06 17:00:00'),
('Touré', 'Souleymane', 'souleymane.toure2@gmail.com', 'pass123', '+225 01 22 33 44 36', 'Yopougon', 'citoyen', 'actif', '2024-03-04 16:00:00', '2024-03-06 18:00:00'),
('Diallo', 'Hawa', 'hawa.diallo2@yahoo.fr', 'pass123', '+225 05 22 33 44 37', 'Yopougon', 'citoyen', 'actif', '2024-03-05 08:00:00', '2024-03-07 10:00:00'),
('Fofana', 'Ibrahim', 'ibrahim.fofana2@hotmail.com', 'pass123', '+225 07 22 33 44 38', 'Yopougon', 'citoyen', 'actif', '2024-03-05 09:00:00', '2024-03-07 11:00:00'),
('Sylla', 'Fatou', 'fatou.sylla2@moov.ci', 'pass123', '+225 01 22 33 44 39', 'Yopougon', 'citoyen', 'actif', '2024-03-05 10:00:00', '2024-03-07 12:00:00'),
('Cissé', 'Adama', 'adama.cisse2@orange.ci', 'pass123', '+225 05 22 33 44 40', 'Yopougon', 'citoyen', 'actif', '2024-03-05 11:00:00', '2024-03-07 13:00:00'),
('Kone', 'Mariam', 'mariam.kone2@gmail.com', 'pass123', '+225 07 22 33 44 41', 'Yopougon', 'citoyen', 'actif', '2024-03-05 12:00:00', '2024-03-07 14:00:00'),
('Dembélé', 'Ousmane', 'ousmane.dembele2@yahoo.fr', 'pass123', '+225 01 22 33 44 42', 'Yopougon', 'citoyen', 'actif', '2024-03-05 13:00:00', '2024-03-07 15:00:00'),
('Bagayoko', 'Safiatou', 'safiatou.bagayoko2@hotmail.com', 'pass123', '+225 05 22 33 44 43', 'Yopougon', 'citoyen', 'actif', '2024-03-05 14:00:00', '2024-03-07 16:00:00'),
('Maiga', 'Modibo', 'modibo.maiga2@moov.ci', 'pass123', '+225 07 22 33 44 44', 'Yopougon', 'citoyen', 'actif', '2024-03-05 15:00:00', '2024-03-07 17:00:00'),
('Sissoko', 'Aminata', 'aminata.sissoko2@orange.ci', 'pass123', '+225 01 22 33 44 45', 'Yopougon', 'citoyen', 'actif', '2024-03-05 16:00:00', '2024-03-07 18:00:00'),
('Dao', 'Sekou', 'sekou.dao2@gmail.com', 'pass123', '+225 05 22 33 44 46', 'Yopougon', 'citoyen', 'actif', '2024-03-06 08:00:00', '2024-03-08 10:00:00'),
('Keita', 'Mariama', 'mariama.keita2@yahoo.fr', 'pass123', '+225 07 22 33 44 47', 'Yopougon', 'citoyen', 'actif', '2024-03-06 09:00:00', '2024-03-08 11:00:00'),
('Doumbia', 'Brahima', 'brahima.doumbia2@hotmail.com', 'pass123', '+225 01 22 33 44 48', 'Yopougon', 'citoyen', 'actif', '2024-03-06 10:00:00', '2024-03-08 12:00:00'),
('Camara', 'Hawa', 'hawa.camara2@moov.ci', 'pass123', '+225 05 22 33 44 49', 'Yopougon', 'citoyen', 'actif', '2024-03-06 11:00:00', '2024-03-08 13:00:00'),
('Touré', 'Adama', 'adama.toure2@orange.ci', 'pass123', '+225 07 22 33 44 50', 'Yopougon', 'citoyen', 'actif', '2024-03-06 12:00:00', '2024-03-08 14:00:00');

COMMIT;

-- CITOYENS EN ATTENTE (30 utilisateurs)
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, telephone, quartier, role, statut, date_inscription) VALUES
('Pending', 'User1', 'pending1@gmail.com', 'pass123', '+225 05 99 11 22 01', 'Marcory', 'citoyen', 'en_attente', '2024-07-01 08:00:00'),
('Pending', 'User2', 'pending2@yahoo.fr', 'pass123', '+225 07 99 11 22 02', 'Treichville', 'citoyen', 'en_attente', '2024-07-01 09:00:00'),
('Pending', 'User3', 'pending3@hotmail.com', 'pass123', '+225 01 99 11 22 03', 'Cocody', 'citoyen', 'en_attente', '2024-07-01 10:00:00'),
('Pending', 'User4', 'pending4@moov.ci', 'pass123', '+225 05 99 11 22 04', 'Koumassi', 'citoyen', 'en_attente', '2024-07-01 11:00:00'),
('Pending', 'User5', 'pending5@orange.ci', 'pass123', '+225 07 99 11 22 05', 'Abobo', 'citoyen', 'en_attente', '2024-07-01 12:00:00'),
('Pending', 'User6', 'pending6@gmail.com', 'pass123', '+225 01 99 11 22 06', 'Port-Bouët', 'citoyen', 'en_attente', '2024-07-01 13:00:00'),
('Pending', 'User7', 'pending7@yahoo.fr', 'pass123', '+225 05 99 11 22 07', 'Attécoubé', 'citoyen', 'en_attente', '2024-07-01 14:00:00'),
('Pending', 'User8', 'pending8@hotmail.com', 'pass123', '+225 07 99 11 22 08', 'Marcory', 'citoyen', 'en_attente', '2024-07-01 15:00:00'),
('Pending', 'User9', 'pending9@moov.ci', 'pass123', '+225 01 99 11 22 09', 'Treichville', 'citoyen', 'en_attente', '2024-07-01 16:00:00'),
('Pending', 'User10', 'pending10@orange.ci', 'pass123', '+225 05 99 11 22 10', 'Cocody', 'citoyen', 'en_attente', '2024-07-02 08:00:00'),
('Pending', 'User11', 'pending11@gmail.com', 'pass123', '+225 07 99 11 22 11', 'Koumassi', 'citoyen', 'en_attente', '2024-07-02 09:00:00'),
('Pending', 'User12', 'pending12@yahoo.fr', 'pass123', '+225 01 99 11 22 12', 'Abobo', 'citoyen', 'en_attente', '2024-07-02 10:00:00'),
('Pending', 'User13', 'pending13@hotmail.com', 'pass123', '+225 05 99 11 22 13', 'Port-Bouët', 'citoyen', 'en_attente', '2024-07-02 11:00:00'),
('Pending', 'User14', 'pending14@moov.ci', 'pass123', '+225 07 99 11 22 14', 'Attécoubé', 'citoyen', 'en_attente', '2024-07-02 12:00:00'),
('Pending', 'User15', 'pending15@orange.ci', 'pass123', '+225 01 99 11 22 15', 'Marcory', 'citoyen', 'en_attente', '2024-07-02 13:00:00'),
('Pending', 'User16', 'pending16@gmail.com', 'pass123', '+225 05 99 11 22 16', 'Treichville', 'citoyen', 'en_attente', '2024-07-02 14:00:00'),
('Pending', 'User17', 'pending17@yahoo.fr', 'pass123', '+225 07 99 11 22 17', 'Cocody', 'citoyen', 'en_attente', '2024-07-02 15:00:00'),
('Pending', 'User18', 'pending18@hotmail.com', 'pass123', '+225 01 99 11 22 18', 'Koumassi', 'citoyen', 'en_attente', '2024-07-02 16:00:00'),
('Pending', 'User19', 'pending19@moov.ci', 'pass123', '+225 05 99 11 22 19', 'Abobo', 'citoyen', 'en_attente', '2024-07-03 08:00:00'),
('Pending', 'User20', 'pending20@orange.ci', 'pass123', '+225 07 99 11 22 20', 'Port-Bouët', 'citoyen', 'en_attente', '2024-07-03 09:00:00'),
('Pending', 'User21', 'pending21@gmail.com', 'pass123', '+225 01 99 11 22 21', 'Attécoubé', 'citoyen', 'en_attente', '2024-07-03 10:00:00'),
('Pending', 'User22', 'pending22@yahoo.fr', 'pass123', '+225 05 99 11 22 22', 'Marcory', 'citoyen', 'en_attente', '2024-07-03 11:00:00'),
('Pending', 'User23', 'pending23@hotmail.com', 'pass123', '+225 07 99 11 22 23', 'Treichville', 'citoyen', 'en_attente', '2024-07-03 12:00:00'),
('Pending', 'User24', 'pending24@moov.ci', 'pass123', '+225 01 99 11 22 24', 'Cocody', 'citoyen', 'en_attente', '2024-07-03 13:00:00'),
('Pending', 'User25', 'pending25@orange.ci', 'pass123', '+225 05 99 11 22 25', 'Koumassi', 'citoyen', 'en_attente', '2024-07-03 14:00:00'),
('Pending', 'User26', 'pending26@gmail.com', 'pass123', '+225 07 99 11 22 26', 'Abobo', 'citoyen', 'en_attente', '2024-07-03 15:00:00'),
('Pending', 'User27', 'pending27@yahoo.fr', 'pass123', '+225 01 99 11 22 27', 'Port-Bouët', 'citoyen', 'en_attente', '2024-07-03 16:00:00'),
('Pending', 'User28', 'pending28@hotmail.com', 'pass123', '+225 05 99 11 22 28', 'Attécoubé', 'citoyen', 'en_attente', '2024-07-04 08:00:00'),
('Pending', 'User29', 'pending29@moov.ci', 'pass123', '+225 07 99 11 22 29', 'Marcory', 'citoyen', 'en_attente', '2024-07-04 09:00:00'),
('Pending', 'User30', 'pending30@orange.ci', 'pass123', '+225 01 99 11 22 30', 'Treichville', 'citoyen', 'en_attente', '2024-07-04 10:00:00');

COMMIT;

-- VÉRIFICATIONS
SELECT 'PARTIE 2 TERMINÉE' as resultat;
SELECT 'Total utilisateurs' as etape, COUNT(*) as count FROM utilisateurs;
SELECT 'Citoyens Yopougon' as etape, COUNT(*) as count FROM utilisateurs WHERE quartier = 'Yopougon';
SELECT 'Citoyens en attente' as etape, COUNT(*) as count FROM utilisateurs WHERE statut = 'en_attente';

SET FOREIGN_KEY_CHECKS = 1;
