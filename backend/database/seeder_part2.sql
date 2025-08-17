-- =====================================================
-- SEEDER SQL - Budget Participatif Municipal - PARTIE 2
-- Projets, Votes, Commentaires et Notifications
-- =====================================================

-- =====================================================
-- PROJETS
-- =====================================================

-- Projets validés et en cours de vote
INSERT INTO projets (titre, description, cout_estime, utilisateur_id, statut, date_soumission, date_verification, date_decision, verifie_par) VALUES
('Rénovation du marché d\'Adjamé', 'Modernisation des infrastructures du grand marché d\'Adjamé avec amélioration de l\'éclairage, des allées et des systèmes d\'évacuation des eaux usées.', 15000000, 4, 'valide', '2024-02-05 10:00:00', '2024-02-08 14:30:00', '2024-02-08 14:30:00', 2),
('Construction d\'un terrain de sport à Yopougon', 'Aménagement d\'un terrain multisports (football, basketball) avec éclairage nocturne et gradins pour 200 personnes dans le quartier Yopougon Sideci.', 8500000, 5, 'valide', '2024-02-10 15:30:00', '2024-02-12 11:45:00', '2024-02-12 11:45:00', 2),
('Installation de fontaines publiques à Marcory', 'Installation de 5 fontaines d\'eau potable dans les zones densément peuplées de Marcory pour faciliter l\'accès à l\'eau potable.', 3200000, 6, 'valide', '2024-02-15 09:15:00', '2024-02-17 16:20:00', '2024-02-17 16:20:00', 3),
('Aménagement d\'un parc pour enfants à Treichville', 'Création d\'un espace de jeux sécurisé avec balançoires, toboggans et aires de repos pour les familles du quartier Treichville Zone 3.', 4800000, 7, 'valide', '2024-02-20 14:45:00', '2024-02-22 10:15:00', '2024-02-22 10:15:00', 2),
('Réhabilitation de la voirie à Koumassi', 'Réfection de 2 km de routes dans le quartier Koumassi avec pose d\'asphalte, création de caniveaux et amélioration de la signalisation.', 12000000, 8, 'valide', '2024-02-25 11:30:00', '2024-02-27 15:50:00', '2024-02-27 15:50:00', 3),
('Centre de formation numérique à Abobo', 'Création d\'un centre équipé de 20 ordinateurs pour la formation aux outils informatiques et à l\'entrepreneuriat numérique des jeunes.', 6700000, 9, 'valide', '2024-03-01 16:00:00', '2024-03-03 13:25:00', '2024-03-03 13:25:00', 2),
('Éclairage public à Port-Bouët', 'Installation de 50 lampadaires solaires le long des principales artères de Port-Bouët pour améliorer la sécurité nocturne.', 7500000, 10, 'valide', '2024-03-05 08:20:00', '2024-03-07 14:40:00', '2024-03-07 14:40:00', 3),
('Bibliothèque communautaire à Attécoubé', 'Construction d\'une bibliothèque de 150m² avec espace de lecture, salle informatique et programmes d\'alphabétisation pour adultes.', 9200000, 11, 'valide', '2024-03-10 12:45:00', '2024-03-12 09:30:00', '2024-03-12 09:30:00', 2);

-- Projets en cours de vérification
INSERT INTO projets (titre, description, cout_estime, utilisateur_id, statut, date_soumission) VALUES
('Station de lavage écologique à Cocody', 'Installation d\'une station de lavage de véhicules utilisant un système de recyclage d\'eau et des produits biodégradables.', 5400000, 12, 'en_verification', '2024-03-15 10:30:00'),
('Jardin communautaire à Adjamé', 'Aménagement d\'un espace vert de 500m² pour la culture de légumes biologiques par les habitants du quartier avec système d\'irrigation.', 2800000, 13, 'en_verification', '2024-03-18 14:15:00');

-- Projets soumis récemment
INSERT INTO projets (titre, description, cout_estime, utilisateur_id, statut, date_soumission) VALUES
('Rénovation de l\'école primaire de Yopougon', 'Réfection des toitures, peinture des salles de classe et installation de nouveaux tableaux dans l\'école primaire publique de Yopougon Niangon.', 11500000, 5, 'soumis', '2024-03-20 09:00:00'),
('Création d\'un centre de santé communautaire', 'Construction d\'un dispensaire avec pharmacie, salle de consultation et maternité pour améliorer l\'accès aux soins de santé primaires.', 18000000, 6, 'soumis', '2024-03-22 16:30:00'),
('Aménagement d\'un marché de nuit', 'Création d\'un espace commercial nocturne avec éclairage, sécurité et facilités sanitaires pour dynamiser l\'économie locale.', 13200000, 7, 'soumis', '2024-03-25 11:20:00');

-- =====================================================
-- VOTES
-- =====================================================

-- Votes pour les projets validés
INSERT INTO votes (utilisateur_id, projet_id, date_vote, adresse_ip) VALUES
-- Votes pour "Rénovation du marché d'Adjamé" (projet_id = 1)
(4, 1, '2024-02-10 09:15:00', '192.168.1.101'),
(5, 1, '2024-02-10 14:30:00', '192.168.1.102'),
(6, 1, '2024-02-11 11:45:00', '192.168.1.103'),
(7, 1, '2024-02-11 16:20:00', '192.168.1.104'),
(8, 1, '2024-02-12 10:30:00', '192.168.1.105'),
(9, 1, '2024-02-12 15:45:00', '192.168.1.106'),
(10, 1, '2024-02-13 08:20:00', '192.168.1.107'),
(11, 1, '2024-02-13 13:50:00', '192.168.1.108'),
(12, 1, '2024-02-14 09:10:00', '192.168.1.109'),
(13, 1, '2024-02-14 17:30:00', '192.168.1.110'),

-- Votes pour "Construction d'un terrain de sport à Yopougon" (projet_id = 2)
(4, 2, '2024-02-15 10:20:00', '192.168.1.101'),
(5, 2, '2024-02-15 14:15:00', '192.168.1.102'),
(6, 2, '2024-02-16 09:30:00', '192.168.1.103'),
(7, 2, '2024-02-16 16:45:00', '192.168.1.104'),
(8, 2, '2024-02-17 11:20:00', '192.168.1.105'),
(9, 2, '2024-02-17 15:30:00', '192.168.1.106'),
(10, 2, '2024-02-18 08:45:00', '192.168.1.107'),
(11, 2, '2024-02-18 14:10:00', '192.168.1.108'),

-- Votes pour "Installation de fontaines publiques à Marcory" (projet_id = 3)
(4, 3, '2024-02-20 09:45:00', '192.168.1.101'),
(5, 3, '2024-02-20 13:20:00', '192.168.1.102'),
(6, 3, '2024-02-21 10:15:00', '192.168.1.103'),
(7, 3, '2024-02-21 15:40:00', '192.168.1.104'),
(8, 3, '2024-02-22 11:30:00', '192.168.1.105'),
(9, 3, '2024-02-22 16:50:00', '192.168.1.106'),
(10, 3, '2024-02-23 09:25:00', '192.168.1.107'),

-- Votes pour "Aménagement d'un parc pour enfants à Treichville" (projet_id = 4)
(5, 4, '2024-02-25 10:30:00', '192.168.1.102'),
(6, 4, '2024-02-25 14:45:00', '192.168.1.103'),
(7, 4, '2024-02-26 09:20:00', '192.168.1.104'),
(8, 4, '2024-02-26 16:15:00', '192.168.1.105'),
(9, 4, '2024-02-27 11:40:00', '192.168.1.106'),
(10, 4, '2024-02-27 15:25:00', '192.168.1.107'),

-- Votes pour "Réhabilitation de la voirie à Koumassi" (projet_id = 5)
(4, 5, '2024-03-01 08:30:00', '192.168.1.101'),
(6, 5, '2024-03-01 13:45:00', '192.168.1.103'),
(7, 5, '2024-03-02 10:20:00', '192.168.1.104'),
(8, 5, '2024-03-02 15:35:00', '192.168.1.105'),
(9, 5, '2024-03-03 09:50:00', '192.168.1.106'),
(10, 5, '2024-03-03 14:15:00', '192.168.1.107'),
(11, 5, '2024-03-04 11:30:00', '192.168.1.108'),
(12, 5, '2024-03-04 16:45:00', '192.168.1.109'),
(13, 5, '2024-03-05 08:20:00', '192.168.1.110'),

-- Votes pour "Centre de formation numérique à Abobo" (projet_id = 6)
(4, 6, '2024-03-08 09:15:00', '192.168.1.101'),
(5, 6, '2024-03-08 14:30:00', '192.168.1.102'),
(6, 6, '2024-03-09 10:45:00', '192.168.1.103'),
(7, 6, '2024-03-09 16:20:00', '192.168.1.104'),
(8, 6, '2024-03-10 11:35:00', '192.168.1.105'),

-- Votes pour "Éclairage public à Port-Bouët" (projet_id = 7)
(4, 7, '2024-03-12 08:45:00', '192.168.1.101'),
(5, 7, '2024-03-12 13:20:00', '192.168.1.102'),
(6, 7, '2024-03-13 09:35:00', '192.168.1.103'),
(7, 7, '2024-03-13 15:50:00', '192.168.1.104'),
(8, 7, '2024-03-14 10:25:00', '192.168.1.105'),
(9, 7, '2024-03-14 16:40:00', '192.168.1.106'),

-- Votes pour "Bibliothèque communautaire à Attécoubé" (projet_id = 8)
(4, 8, '2024-03-18 09:30:00', '192.168.1.101'),
(5, 8, '2024-03-18 14:15:00', '192.168.1.102'),
(6, 8, '2024-03-19 10:50:00', '192.168.1.103'),
(7, 8, '2024-03-19 16:25:00', '192.168.1.104');
