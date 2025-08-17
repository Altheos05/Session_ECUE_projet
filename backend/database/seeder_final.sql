-- =====================================================
-- SEEDER SQL FINAL - Budget Participatif Municipal
-- Version qui fonctionne avec toutes les contraintes FK
-- =====================================================

-- Désactiver temporairement les vérifications de clés étrangères
SET FOREIGN_KEY_CHECKS = 0;

-- Supprimer toutes les données dans l'ordre correct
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

-- =====================================================
-- INSERTION DES DONNÉES
-- =====================================================

-- UTILISATEURS (dans l'ordre : admin, municipalité, citoyens)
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
('Yao', 'Akissi', 'akissi.yao@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 05 77 88 99 00', 'Yopougon', 'citoyen', 'en_attente', '2024-03-20 14:30:00'),
('Touré', 'Mamadou', 'mamadou.toure@yahoo.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 11 22 33 44', 'Marcory', 'citoyen', 'en_attente', '2024-03-22 11:45:00'),
('Camara', 'Fatoumata', 'fatoumata.camara@orange.ci', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 07 55 44 33 22', 'Treichville', 'citoyen', 'en_attente', '2024-03-25 16:20:00');

-- CONFIGURATION BUDGET (après utilisateurs car dépend de cree_par)
INSERT INTO configuration_budget (budget_total, budget_utilise, annee_budgetaire, statut, date_creation, cree_par) VALUES
(50000000.00, 0.00, 2024, 'actif', '2024-01-01 08:00:00', 1);

-- DOCUMENTS UTILISATEUR
INSERT INTO documents_utilisateur (utilisateur_id, type_document, nom_fichier, chemin_fichier, taille_fichier, statut_verification, date_upload) VALUES
(4, 'cni', 'cni_aminata_traore.pdf', '/uploads/documents/cni_aminata_traore.pdf', 245760, 'valide', '2024-02-01 14:35:00'),
(4, 'facture_electricite', 'facture_aminata_traore.pdf', '/uploads/documents/facture_aminata_traore.pdf', 156432, 'valide', '2024-02-01 14:36:00'),
(5, 'cni', 'cni_seydou_kone.pdf', '/uploads/documents/cni_seydou_kone.pdf', 289345, 'valide', '2024-02-05 11:20:00'),
(5, 'facture_electricite', 'facture_seydou_kone.pdf', '/uploads/documents/facture_seydou_kone.pdf', 178923, 'valide', '2024-02-05 11:21:00'),
(6, 'cni', 'cni_fatou_ouattara.pdf', '/uploads/documents/cni_fatou_ouattara.pdf', 267891, 'valide', '2024-02-10 16:50:00'),
(6, 'facture_electricite', 'facture_fatou_ouattara.pdf', '/uploads/documents/facture_fatou_ouattara.pdf', 145678, 'valide', '2024-02-10 16:51:00');

-- PROJETS
INSERT INTO projets (titre, description, cout_estime, utilisateur_id, statut, date_soumission, date_verification, date_decision, verifie_par, nombre_votes, nombre_commentaires) VALUES
('Rénovation du marché d\'Adjamé', 'Modernisation des infrastructures du grand marché d\'Adjamé avec amélioration de l\'éclairage, des allées et des systèmes d\'évacuation des eaux usées.', 15000000.00, 4, 'valide', '2024-02-05 10:00:00', '2024-02-08 14:30:00', '2024-02-08 14:30:00', 2, 5, 2),
('Construction d\'un terrain de sport à Yopougon', 'Aménagement d\'un terrain multisports (football, basketball) avec éclairage nocturne et gradins pour 200 personnes dans le quartier Yopougon Sideci.', 8500000.00, 5, 'valide', '2024-02-10 15:30:00', '2024-02-12 11:45:00', '2024-02-12 11:45:00', 2, 4, 1),
('Installation de fontaines publiques à Marcory', 'Installation de 5 fontaines d\'eau potable dans les zones densément peuplées de Marcory pour faciliter l\'accès à l\'eau potable.', 3200000.00, 6, 'valide', '2024-02-15 09:15:00', '2024-02-17 16:20:00', '2024-02-17 16:20:00', 3, 3, 1),
('Aménagement d\'un parc pour enfants à Treichville', 'Création d\'un espace de jeux sécurisé avec balançoires, toboggans et aires de repos pour les familles du quartier Treichville Zone 3.', 4800000.00, 7, 'en_verification', '2024-02-20 14:45:00', NULL, NULL, NULL, 0, 0),
('Centre de formation numérique à Abobo', 'Création d\'un centre équipé de 20 ordinateurs pour la formation aux outils informatiques et à l\'entrepreneuriat numérique des jeunes.', 6700000.00, 9, 'soumis', '2024-03-01 16:00:00', NULL, NULL, NULL, 0, 0);

-- VOTES (après projets)
INSERT INTO votes (utilisateur_id, projet_id, date_vote, adresse_ip) VALUES
-- Votes pour "Rénovation du marché d'Adjamé" (projet_id = 1)
(4, 1, '2024-02-10 09:15:00', '192.168.1.101'),
(5, 1, '2024-02-10 14:30:00', '192.168.1.102'),
(6, 1, '2024-02-11 11:45:00', '192.168.1.103'),
(7, 1, '2024-02-11 16:20:00', '192.168.1.104'),
(8, 1, '2024-02-12 10:30:00', '192.168.1.105'),

-- Votes pour "Construction d'un terrain de sport à Yopougon" (projet_id = 2)
(4, 2, '2024-02-15 10:20:00', '192.168.1.101'),
(5, 2, '2024-02-15 14:15:00', '192.168.1.102'),
(6, 2, '2024-02-16 09:30:00', '192.168.1.103'),
(7, 2, '2024-02-16 16:45:00', '192.168.1.104'),

-- Votes pour "Installation de fontaines publiques à Marcory" (projet_id = 3)
(4, 3, '2024-02-20 09:45:00', '192.168.1.101'),
(5, 3, '2024-02-20 13:20:00', '192.168.1.102'),
(6, 3, '2024-02-21 10:15:00', '192.168.1.103');

-- COMMENTAIRES (après projets et utilisateurs)
INSERT INTO commentaires (projet_id, utilisateur_id, contenu, date_commentaire, statut) VALUES
-- Commentaires pour "Rénovation du marché d'Adjamé"
(1, 5, 'Excellente initiative ! Ce marché a vraiment besoin d\'être modernisé. J\'espère que les travaux incluront aussi l\'amélioration des toilettes publiques.', '2024-02-10 15:45:00', 'actif'),
(1, 6, 'Je soutiens ce projet. Il faudrait aussi prévoir des espaces de stationnement pour les clients qui viennent en voiture.', '2024-02-11 12:20:00', 'actif'),

-- Commentaires pour "Construction d'un terrain de sport à Yopougon"
(2, 4, 'Parfait pour nos jeunes ! Il serait bien d\'organiser des tournois réguliers une fois le terrain construit.', '2024-02-15 11:30:00', 'actif'),

-- Commentaires pour "Installation de fontaines publiques à Marcory"
(3, 7, 'Très nécessaire ! L\'accès à l\'eau potable est un vrai problème dans notre quartier.', '2024-02-20 16:20:00', 'actif');

-- NOTIFICATIONS (après utilisateurs)
INSERT INTO notifications (utilisateur_id, titre, message, type, lu, date_creation) VALUES
-- Notifications de validation de compte
(4, 'Compte validé', 'Félicitations ! Votre compte a été validé par la municipalité. Vous pouvez maintenant participer pleinement au budget participatif.', 'validation_compte', 1, '2024-02-03 16:00:00'),
(5, 'Compte validé', 'Félicitations ! Votre compte a été validé par la municipalité. Vous pouvez maintenant participer pleinement au budget participatif.', 'validation_compte', 1, '2024-02-07 09:30:00'),
(6, 'Compte validé', 'Félicitations ! Votre compte a été validé par la municipalité. Vous pouvez maintenant participer pleinement au budget participatif.', 'validation_compte', 1, '2024-02-12 14:20:00'),

-- Notifications de validation de projets
(4, 'Projet validé', 'Votre projet "Rénovation du marché d\'Adjamé" a été validé et est maintenant ouvert aux votes des citoyens.', 'projet_valide', 1, '2024-02-08 14:30:00'),
(5, 'Projet validé', 'Votre projet "Construction d\'un terrain de sport à Yopougon" a été validé et est maintenant ouvert aux votes des citoyens.', 'projet_valide', 1, '2024-02-12 11:45:00'),
(6, 'Projet validé', 'Votre projet "Installation de fontaines publiques à Marcory" a été validé et est maintenant ouvert aux votes des citoyens.', 'projet_valide', 1, '2024-02-17 16:20:00'),

-- Notifications de nouveaux votes
(4, 'Nouveau vote', 'Votre projet "Rénovation du marché d\'Adjamé" a reçu un nouveau vote !', 'nouveau_vote', 0, '2024-02-12 10:35:00'),
(5, 'Nouveau vote', 'Votre projet "Construction d\'un terrain de sport à Yopougon" a reçu un nouveau vote !', 'nouveau_vote', 0, '2024-02-16 16:50:00');

-- Réactiver les vérifications de clés étrangères
SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================
-- VÉRIFICATIONS
-- =====================================================

SELECT 'SEEDER EXÉCUTÉ AVEC SUCCÈS !' as resultat;

SELECT 
    'Utilisateurs' as table_name,
    COUNT(*) as total_records,
    SUM(CASE WHEN role = 'citoyen' AND statut = 'actif' THEN 1 ELSE 0 END) as citoyens_actifs,
    SUM(CASE WHEN role = 'citoyen' AND statut = 'en_attente' THEN 1 ELSE 0 END) as citoyens_en_attente,
    SUM(CASE WHEN role = 'municipalite' THEN 1 ELSE 0 END) as agents_municipaux,
    SUM(CASE WHEN role = 'administrateur' THEN 1 ELSE 0 END) as administrateurs
FROM utilisateurs;

SELECT 
    'Projets' as table_name,
    COUNT(*) as total_records,
    SUM(CASE WHEN statut = 'valide' THEN 1 ELSE 0 END) as projets_valides,
    SUM(CASE WHEN statut = 'en_verification' THEN 1 ELSE 0 END) as projets_en_verification,
    SUM(CASE WHEN statut = 'soumis' THEN 1 ELSE 0 END) as projets_soumis,
    CONCAT(FORMAT(SUM(cout_estime), 0), ' FCFA') as cout_total_projets
FROM projets;

SELECT 
    'Votes' as table_name,
    COUNT(*) as total_votes,
    COUNT(DISTINCT utilisateur_id) as votants_uniques,
    COUNT(DISTINCT projet_id) as projets_votes
FROM votes;

SELECT 
    'Commentaires' as table_name,
    COUNT(*) as total_commentaires,
    SUM(CASE WHEN statut = 'actif' THEN 1 ELSE 0 END) as commentaires_actifs
FROM commentaires;

SELECT 
    'Notifications' as table_name,
    COUNT(*) as total_notifications,
    SUM(CASE WHEN lu = 1 THEN 1 ELSE 0 END) as notifications_lues,
    SUM(CASE WHEN lu = 0 THEN 1 ELSE 0 END) as notifications_non_lues
FROM notifications;

SELECT 
    'Documents' as table_name,
    COUNT(*) as total_documents,
    SUM(CASE WHEN statut_verification = 'valide' THEN 1 ELSE 0 END) as documents_valides,
    SUM(CASE WHEN statut_verification = 'en_attente' THEN 1 ELSE 0 END) as documents_en_attente
FROM documents_utilisateur;

SELECT 
    'Budget' as table_name,
    CONCAT(FORMAT(budget_total, 0), ' FCFA') as budget_total,
    CONCAT(FORMAT(budget_utilise, 0), ' FCFA') as budget_utilise,
    annee_budgetaire,
    statut
FROM configuration_budget;
