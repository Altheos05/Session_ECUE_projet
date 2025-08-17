-- =====================================================
-- SEEDER SQL UNIQUE - Budget Participatif Municipal
-- Exécution en une seule fois pour éviter les erreurs FK
-- =====================================================

SET FOREIGN_KEY_CHECKS = 0;

-- Vider complètement toutes les tables (TRUNCATE ignore les FK avec FOREIGN_KEY_CHECKS = 0)
TRUNCATE TABLE commentaires;
TRUNCATE TABLE votes;
TRUNCATE TABLE notifications;
TRUNCATE TABLE documents_utilisateur;
TRUNCATE TABLE projets;
TRUNCATE TABLE configuration_budget;
TRUNCATE TABLE utilisateurs;

-- UTILISATEURS
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, telephone, quartier, role, statut, date_inscription, date_validation) VALUES
('Admin', 'Système', 'admin@budget-participatif.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 12 34 56 78', 'Centre-ville', 'administrateur', 'actif', '2024-01-01 08:00:00', '2024-01-01 08:00:00'),
('Kouassi', 'Marie-Claire', 'marie.kouassi@mairie-abidjan.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 23 45 67 89', 'Plateau', 'municipalite', 'actif', '2024-01-15 09:00:00', '2024-01-15 09:00:00'),
('Diabaté', 'Ibrahim', 'ibrahim.diabate@mairie-abidjan.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 34 56 78 90', 'Cocody', 'municipalite', 'actif', '2024-01-20 10:00:00', '2024-01-20 10:00:00'),
('Traoré', 'Aminata', 'aminata.traore@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 11 22 33 44', 'Adjamé', 'citoyen', 'actif', '2024-02-01 14:30:00', '2024-02-03 16:00:00'),
('Koné', 'Seydou', 'seydou.kone@yahoo.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 55 66 77 88', 'Yopougon', 'citoyen', 'actif', '2024-02-05 11:15:00', '2024-02-07 09:30:00'),
('Ouattara', 'Fatou', 'fatou.ouattara@hotmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 99 88 77 66', 'Marcory', 'citoyen', 'actif', '2024-02-10 16:45:00', '2024-02-12 14:20:00'),
('Bamba', 'Moussa', 'moussa.bamba@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 44 33 22 11', 'Treichville', 'citoyen', 'actif', '2024-02-15 13:00:00', '2024-02-17 10:45:00'),
('Coulibaly', 'Aïcha', 'aicha.coulibaly@orange.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 12 34 56 78', 'Koumassi', 'citoyen', 'actif', '2024-02-20 09:30:00', '2024-02-22 15:15:00'),
('N\'Guessan', 'Koffi', 'koffi.nguessan@moov.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 87 65 43 21', 'Abobo', 'citoyen', 'actif', '2024-02-25 12:20:00', '2024-02-27 11:00:00'),
('Diouf', 'Mariama', 'mariama.diouf@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 98 76 54 32', 'Port-Bouët', 'citoyen', 'actif', '2024-03-01 08:45:00', '2024-03-03 16:30:00'),
('Sanogo', 'Bakary', 'bakary.sanogo@yahoo.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 21 43 65 87', 'Attécoubé', 'citoyen', 'actif', '2024-03-05 15:10:00', '2024-03-07 13:45:00'),
('Keita', 'Salimata', 'salimata.keita@hotmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 56 78 90 12', 'Cocody', 'citoyen', 'actif', '2024-03-10 10:25:00', '2024-03-12 14:50:00'),
('Doumbia', 'Lassana', 'lassana.doumbia@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 13 24 35 46', 'Adjamé', 'citoyen', 'actif', '2024-03-15 17:00:00', '2024-03-17 09:15:00'),
('Yao', 'Akissi', 'akissi.yao@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 77 88 99 00', 'Yopougon', 'citoyen', 'en_attente', '2024-03-20 14:30:00'),
('Touré', 'Mamadou', 'mamadou.toure@yahoo.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 11 22 33 44', 'Marcory', 'citoyen', 'en_attente', '2024-03-22 11:45:00'),
('Camara', 'Fatoumata', 'fatoumata.camara@orange.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 55 44 33 22', 'Treichville', 'citoyen', 'en_attente', '2024-03-25 16:20:00');

-- DOCUMENTS
INSERT INTO documents_utilisateur (utilisateur_id, type_document, nom_fichier, chemin_fichier, taille_fichier, statut_verification, date_upload) VALUES
(4, 'cni', 'cni_aminata_traore.pdf', '/uploads/documents/cni_aminata_traore.pdf', 245760, 'valide', '2024-02-01 14:35:00'),
(4, 'facture_electricite', 'facture_aminata_traore.pdf', '/uploads/documents/facture_aminata_traore.pdf', 156432, 'valide', '2024-02-01 14:36:00'),
(5, 'cni', 'cni_seydou_kone.pdf', '/uploads/documents/cni_seydou_kone.pdf', 289345, 'valide', '2024-02-05 11:20:00'),
(5, 'facture_electricite', 'facture_seydou_kone.pdf', '/uploads/documents/facture_seydou_kone.pdf', 178923, 'valide', '2024-02-05 11:21:00'),
(14, 'cni', 'cni_akissi_yao.pdf', '/uploads/documents/cni_akissi_yao.pdf', 234567, 'en_attente', '2024-03-20 14:35:00'),
(14, 'facture_electricite', 'facture_akissi_yao.pdf', '/uploads/documents/facture_akissi_yao.pdf', 167890, 'en_attente', '2024-03-20 14:36:00');

-- PROJETS
INSERT INTO projets (titre, description, cout_estime, utilisateur_id, statut, date_soumission, date_verification, date_decision, verifie_par) VALUES
('Rénovation du marché d\'Adjamé', 'Modernisation des infrastructures du grand marché d\'Adjamé avec amélioration de l\'éclairage, des allées et des systèmes d\'évacuation des eaux usées.', 15000000, 4, 'valide', '2024-02-05 10:00:00', '2024-02-08 14:30:00', '2024-02-08 14:30:00', 2),
('Construction d\'un terrain de sport à Yopougon', 'Aménagement d\'un terrain multisports (football, basketball) avec éclairage nocturne et gradins pour 200 personnes.', 8500000, 5, 'valide', '2024-02-10 15:30:00', '2024-02-12 11:45:00', '2024-02-12 11:45:00', 2),
('Installation de fontaines publiques à Marcory', 'Installation de 5 fontaines d\'eau potable dans les zones densément peuplées de Marcory.', 3200000, 6, 'valide', '2024-02-15 09:15:00', '2024-02-17 16:20:00', '2024-02-17 16:20:00', 3),
('Station de lavage écologique à Cocody', 'Installation d\'une station de lavage de véhicules utilisant un système de recyclage d\'eau.', 5400000, 12, 'en_verification', '2024-03-15 10:30:00'),
('Rénovation de l\'école primaire de Yopougon', 'Réfection des toitures, peinture des salles de classe et installation de nouveaux tableaux.', 11500000, 5, 'soumis', '2024-03-20 09:00:00');

-- VOTES
INSERT INTO votes (utilisateur_id, projet_id, date_vote, adresse_ip) VALUES
(4, 1, '2024-02-10 09:15:00', '192.168.1.101'),
(5, 1, '2024-02-10 14:30:00', '192.168.1.102'),
(6, 1, '2024-02-11 11:45:00', '192.168.1.103'),
(4, 2, '2024-02-15 10:20:00', '192.168.1.101'),
(5, 2, '2024-02-15 14:15:00', '192.168.1.102'),
(6, 2, '2024-02-16 09:30:00', '192.168.1.103'),
(4, 3, '2024-02-20 09:45:00', '192.168.1.101'),
(5, 3, '2024-02-20 13:20:00', '192.168.1.102');

-- COMMENTAIRES
INSERT INTO commentaires (projet_id, utilisateur_id, contenu, date_commentaire, statut) VALUES
(1, 5, 'Excellente initiative ! Ce marché a vraiment besoin d\'être modernisé.', '2024-02-10 15:45:00', 'actif'),
(1, 6, 'Je soutiens ce projet. Il faudrait aussi prévoir des espaces de stationnement.', '2024-02-11 12:20:00', 'actif'),
(2, 4, 'Parfait pour nos jeunes ! Il serait bien d\'organiser des tournois réguliers.', '2024-02-15 11:30:00', 'actif'),
(2, 7, 'Bonne initiative. Pensez-vous qu\'il sera possible d\'ajouter des vestiaires ?', '2024-02-16 14:15:00', 'actif');

-- NOTIFICATIONS
INSERT INTO notifications (utilisateur_id, titre, message, type, lu, date_creation) VALUES
(4, 'Compte validé', 'Félicitations ! Votre compte a été validé par la municipalité.', 'validation_compte', 1, '2024-02-03 16:00:00'),
(5, 'Compte validé', 'Félicitations ! Votre compte a été validé par la municipalité.', 'validation_compte', 1, '2024-02-07 09:30:00'),
(4, 'Projet validé', 'Votre projet "Rénovation du marché d\'Adjamé" a été validé.', 'projet_valide', 1, '2024-02-08 14:30:00'),
(5, 'Projet validé', 'Votre projet "Construction d\'un terrain de sport à Yopougon" a été validé.', 'projet_valide', 1, '2024-02-12 11:45:00'),
(4, 'Nouveau commentaire', 'Votre projet a reçu un nouveau commentaire.', 'nouveau_commentaire', 0, '2024-02-10 15:45:00'),
(14, 'Inscription reçue', 'Votre inscription a été reçue. Vos documents sont en cours de vérification.', 'validation_compte', 0, '2024-03-20 14:30:00');

-- CONFIGURATION BUDGET
INSERT INTO configuration_budget (budget_total, budget_utilise, annee_budgetaire, statut, date_creation, cree_par) VALUES
(50000000, 26700000, 2024, 'actif', '2024-01-01 08:00:00', 1);

SET FOREIGN_KEY_CHECKS = 1;

-- VÉRIFICATIONS
SELECT 'DONNÉES INSÉRÉES AVEC SUCCÈS' as resultat;
SELECT COUNT(*) as total_utilisateurs FROM utilisateurs;
SELECT COUNT(*) as total_projets FROM projets;
SELECT COUNT(*) as total_votes FROM votes;
SELECT COUNT(*) as total_commentaires FROM commentaires;
SELECT COUNT(*) as total_notifications FROM notifications;
