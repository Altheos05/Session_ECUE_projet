-- =====================================================
-- SEEDER SQL - Budget Participatif Municipal - PARTIE 1
-- Données réalistes pour la Côte d'Ivoire
-- =====================================================

-- Vider les tables dans l'ordre correct (contraintes FK)
SET FOREIGN_KEY_CHECKS = 0;

-- Supprimer les données dans l'ordre inverse des dépendances
DELETE FROM commentaires;
DELETE FROM votes;
DELETE FROM notifications;
DELETE FROM documents_utilisateur;
DELETE FROM projets;
DELETE FROM utilisateurs;
DELETE FROM configuration_budget;
DELETE FROM journal_activite;

-- Réinitialiser les auto-increment
ALTER TABLE commentaires AUTO_INCREMENT = 1;
ALTER TABLE votes AUTO_INCREMENT = 1;
ALTER TABLE notifications AUTO_INCREMENT = 1;
ALTER TABLE documents_utilisateur AUTO_INCREMENT = 1;
ALTER TABLE projets AUTO_INCREMENT = 1;
ALTER TABLE utilisateurs AUTO_INCREMENT = 1;
ALTER TABLE configuration_budget AUTO_INCREMENT = 1;
ALTER TABLE journal_activite AUTO_INCREMENT = 1;

SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================
-- UTILISATEURS
-- =====================================================

-- Administrateur système
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, telephone, quartier, role, statut, date_inscription, date_validation) VALUES
('Admin', 'Système', 'admin@budget-participatif.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 12 34 56 78', 'Centre-ville', 'administrateur', 'actif', '2024-01-01 08:00:00', '2024-01-01 08:00:00');

-- Agents municipaux
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, telephone, quartier, role, statut, date_inscription, date_validation) VALUES
('Kouassi', 'Marie-Claire', 'marie.kouassi@mairie-abidjan.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 23 45 67 89', 'Plateau', 'municipalite', 'actif', '2024-01-15 09:00:00', '2024-01-15 09:00:00'),
('Diabaté', 'Ibrahim', 'ibrahim.diabate@mairie-abidjan.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 34 56 78 90', 'Cocody', 'municipalite', 'actif', '2024-01-20 10:00:00', '2024-01-20 10:00:00');

-- Citoyens actifs
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, telephone, quartier, role, statut, date_inscription, date_validation) VALUES
('Traoré', 'Aminata', 'aminata.traore@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 11 22 33 44', 'Adjamé', 'citoyen', 'actif', '2024-02-01 14:30:00', '2024-02-03 16:00:00'),
('Koné', 'Seydou', 'seydou.kone@yahoo.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 55 66 77 88', 'Yopougon', 'citoyen', 'actif', '2024-02-05 11:15:00', '2024-02-07 09:30:00'),
('Ouattara', 'Fatou', 'fatou.ouattara@hotmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 99 88 77 66', 'Marcory', 'citoyen', 'actif', '2024-02-10 16:45:00', '2024-02-12 14:20:00'),
('Bamba', 'Moussa', 'moussa.bamba@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 44 33 22 11', 'Treichville', 'citoyen', 'actif', '2024-02-15 13:00:00', '2024-02-17 10:45:00'),
('Coulibaly', 'Aïcha', 'aicha.coulibaly@orange.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 12 34 56 78', 'Koumassi', 'citoyen', 'actif', '2024-02-20 09:30:00', '2024-02-22 15:15:00'),
('N\'Guessan', 'Koffi', 'koffi.nguessan@moov.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 87 65 43 21', 'Abobo', 'citoyen', 'actif', '2024-02-25 12:20:00', '2024-02-27 11:00:00'),
('Diouf', 'Mariama', 'mariama.diouf@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 98 76 54 32', 'Port-Bouët', 'citoyen', 'actif', '2024-03-01 08:45:00', '2024-03-03 16:30:00'),
('Sanogo', 'Bakary', 'bakary.sanogo@yahoo.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 21 43 65 87', 'Attécoubé', 'citoyen', 'actif', '2024-03-05 15:10:00', '2024-03-07 13:45:00'),
('Keita', 'Salimata', 'salimata.keita@hotmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 56 78 90 12', 'Cocody', 'citoyen', 'actif', '2024-03-10 10:25:00', '2024-03-12 14:50:00'),
('Doumbia', 'Lassana', 'lassana.doumbia@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 13 24 35 46', 'Adjamé', 'citoyen', 'actif', '2024-03-15 17:00:00', '2024-03-17 09:15:00');

-- Citoyens en attente de validation
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, telephone, quartier, role, statut, date_inscription) VALUES
('Yao', 'Akissi', 'akissi.yao@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 77 88 99 00', 'Yopougon', 'citoyen', 'en_attente', '2024-03-20 14:30:00'),
('Touré', 'Mamadou', 'mamadou.toure@yahoo.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 11 22 33 44', 'Marcory', 'citoyen', 'en_attente', '2024-03-22 11:45:00'),
('Camara', 'Fatoumata', 'fatoumata.camara@orange.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 55 44 33 22', 'Treichville', 'citoyen', 'en_attente', '2024-03-25 16:20:00');

-- =====================================================
-- DOCUMENTS JUSTIFICATIFS
-- =====================================================

-- Documents pour les citoyens actifs (validés)
INSERT INTO documents_utilisateur (utilisateur_id, type_document, nom_fichier, chemin_fichier, taille_fichier, statut_verification, date_upload) VALUES
(4, 'cni', 'cni_aminata_traore.pdf', '/uploads/documents/cni_aminata_traore.pdf', 245760, 'valide', '2024-02-01 14:35:00'),
(4, 'facture_electricite', 'facture_aminata_traore.pdf', '/uploads/documents/facture_aminata_traore.pdf', 156432, 'valide', '2024-02-01 14:36:00'),
(5, 'cni', 'cni_seydou_kone.pdf', '/uploads/documents/cni_seydou_kone.pdf', 289345, 'valide', '2024-02-05 11:20:00'),
(5, 'facture_electricite', 'facture_seydou_kone.pdf', '/uploads/documents/facture_seydou_kone.pdf', 178923, 'valide', '2024-02-05 11:21:00'),
(6, 'cni', 'cni_fatou_ouattara.pdf', '/uploads/documents/cni_fatou_ouattara.pdf', 267891, 'valide', '2024-02-10 16:50:00'),
(6, 'facture_electricite', 'facture_fatou_ouattara.pdf', '/uploads/documents/facture_fatou_ouattara.pdf', 145678, 'valide', '2024-02-10 16:51:00');

-- Documents pour les citoyens en attente
INSERT INTO documents_utilisateur (utilisateur_id, type_document, nom_fichier, chemin_fichier, taille_fichier, statut_verification, date_upload) VALUES
(14, 'cni', 'cni_akissi_yao.pdf', '/uploads/documents/cni_akissi_yao.pdf', 234567, 'en_attente', '2024-03-20 14:35:00'),
(14, 'facture_electricite', 'facture_akissi_yao.pdf', '/uploads/documents/facture_akissi_yao.pdf', 167890, 'en_attente', '2024-03-20 14:36:00'),
(15, 'cni', 'cni_mamadou_toure.pdf', '/uploads/documents/cni_mamadou_toure.pdf', 298765, 'en_attente', '2024-03-22 11:50:00'),
(15, 'facture_electricite', 'facture_mamadou_toure.pdf', '/uploads/documents/facture_mamadou_toure.pdf', 189432, 'en_attente', '2024-03-22 11:51:00');
