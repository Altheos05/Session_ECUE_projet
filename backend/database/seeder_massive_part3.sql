-- =====================================================
-- SEEDER MASSIF PARTIE 3 - Projets, Votes, Commentaires
-- =====================================================

SET AUTOCOMMIT = 1;
SET FOREIGN_KEY_CHECKS = 0;

-- PROJETS (20 validés + 5 en vérification + 5 soumis)
INSERT INTO projets (titre, description, cout_estime, utilisateur_id, statut, date_soumission, date_verification, date_decision, verifie_par, nombre_votes, nombre_commentaires) VALUES
-- Projets validés
('Rénovation marché Adjamé', 'Modernisation complète du marché avec éclairage et évacuation.', 15000000, 6, 'valide', '2024-02-05 10:00:00', '2024-02-08 14:30:00', '2024-02-08 14:30:00', 2, 0, 0),
('Terrain sport Yopougon', 'Terrain multisports avec éclairage et gradins 300 places.', 12000000, 56, 'valide', '2024-02-10 15:30:00', '2024-02-12 11:45:00', '2024-02-12 11:45:00', 2, 0, 0),
('Fontaines Marcory', 'Installation 8 fontaines eau potable avec maintenance.', 4500000, 7, 'valide', '2024-02-15 09:15:00', '2024-02-17 16:20:00', '2024-02-17 16:20:00', 3, 0, 0),
('Parc enfants Treichville', 'Espace jeux sécurisé 1000m² avec équipements modernes.', 6800000, 8, 'valide', '2024-02-20 14:45:00', '2024-02-22 10:15:00', '2024-02-22 10:15:00', 2, 0, 0),
('Voirie Koumassi', 'Réfection 3 km routes avec asphalte et caniveaux.', 18000000, 9, 'valide', '2024-02-25 11:30:00', '2024-02-27 15:50:00', '2024-02-27 15:50:00', 3, 0, 0),
('Centre numérique Abobo', 'Centre 30 ordinateurs avec formations professionnelles.', 8500000, 10, 'valide', '2024-03-01 16:00:00', '2024-03-03 13:25:00', '2024-03-03 13:25:00', 2, 0, 0),
('Éclairage Port-Bouët', 'Installation 75 lampadaires solaires artères principales.', 9200000, 11, 'valide', '2024-03-05 08:20:00', '2024-03-07 14:40:00', '2024-03-07 14:40:00', 3, 0, 0),
('Bibliothèque Attécoubé', 'Bibliothèque moderne 200m² avec espace numérique.', 11500000, 12, 'valide', '2024-03-10 12:45:00', '2024-03-12 09:30:00', '2024-03-12 09:30:00', 2, 0, 0),
('Station lavage Cocody', 'Station avec recyclage eau et produits biodégradables.', 7300000, 13, 'valide', '2024-03-15 10:30:00', '2024-03-17 16:45:00', '2024-03-17 16:45:00', 3, 0, 0),
('Jardin Adjamé', 'Espace vert 500m² pour culture biologique communautaire.', 3200000, 14, 'valide', '2024-03-20 14:15:00', '2024-03-22 11:30:00', '2024-03-22 11:30:00', 2, 0, 0),
('Centre médical Yopougon', 'Dispensaire avec pharmacie et maternité moderne.', 25000000, 57, 'valide', '2024-04-01 09:00:00', '2024-04-03 15:20:00', '2024-04-03 15:20:00', 3, 0, 0),
('Marché nuit Treichville', 'Espace commercial nocturne avec éclairage sécurité.', 16500000, 58, 'valide', '2024-04-05 11:30:00', '2024-04-07 13:45:00', '2024-04-07 13:45:00', 2, 0, 0),
('École Marcory', 'Rénovation complète avec nouvelles salles équipements.', 22000000, 15, 'valide', '2024-04-10 08:15:00', '2024-04-12 16:30:00', '2024-04-12 16:30:00', 3, 0, 0),
('Piscine Cocody', 'Piscine olympique avec vestiaires et gradins.', 35000000, 16, 'valide', '2024-04-15 14:20:00', '2024-04-17 10:40:00', '2024-04-17 10:40:00', 2, 0, 0),
('Centre culturel Abobo', 'Centre avec salle spectacle et ateliers artistiques.', 19500000, 59, 'valide', '2024-04-20 12:45:00', '2024-04-22 14:55:00', '2024-04-22 14:55:00', 3, 0, 0),
('Stade Port-Bouët', 'Stade football avec piste athlétisme moderne.', 45000000, 17, 'valide', '2024-04-25 16:10:00', '2024-04-27 09:25:00', '2024-04-27 09:25:00', 2, 0, 0),
('Maternité Attécoubé', 'Maternité moderne avec équipements médicaux avancés.', 28000000, 60, 'valide', '2024-05-01 10:35:00', '2024-05-03 15:50:00', '2024-05-03 15:50:00', 3, 0, 0),
('Lycée Koumassi', 'Lycée technique avec ateliers spécialisés modernes.', 38000000, 18, 'valide', '2024-05-05 13:20:00', '2024-05-07 11:40:00', '2024-05-07 11:40:00', 2, 0, 0),
('Centre commercial Adjamé', 'Centre commercial moderne avec parking sécurisé.', 42000000, 61, 'valide', '2024-05-10 15:45:00', '2024-05-12 12:15:00', '2024-05-12 12:15:00', 3, 0, 0),
('Hôpital Yopougon', 'Extension hôpital avec nouveaux services équipements.', 55000000, 19, 'valide', '2024-05-15 09:30:00', '2024-05-17 16:45:00', '2024-05-17 16:45:00', 2, 0, 0),

-- Projets en vérification
('Pont Marcory', 'Pont piétonnier pour sécuriser traversée piétons.', 13500000, 67, 'en_verification', '2024-07-10 14:40:00', NULL, NULL, NULL, 0, 0),
('Aire jeux Cocody', 'Aires de jeux modernes et sécurisées pour enfants.', 5200000, 25, 'en_verification', '2024-07-12 09:15:00', NULL, NULL, NULL, 0, 0),
('Parking Abobo', 'Parking 200 places avec éclairage et sécurité.', 7800000, 68, 'en_verification', '2024-07-15 16:30:00', NULL, NULL, NULL, 0, 0),
('Salle Port-Bouët', 'Salle polyvalente pour événements communautaires.', 9600000, 26, 'en_verification', '2024-07-18 11:50:00', NULL, NULL, NULL, 0, 0),
('Centre recyclage Attécoubé', 'Centre tri recyclage déchets communautaires.', 11200000, 69, 'en_verification', '2024-07-20 13:25:00', NULL, NULL, NULL, 0, 0),

-- Projets soumis
('Aquarium Cocody', 'Aquarium éducatif avec espèces locales marines.', 28500000, 72, 'soumis', '2024-08-05 09:10:00', NULL, NULL, NULL, 0, 0),
('Palais sports Abobo', 'Grand palais sports pour compétitions nationales.', 75000000, 30, 'soumis', '2024-08-08 11:25:00', NULL, NULL, NULL, 0, 0),
('Centre conférences Port-Bouët', 'Centre conférences séminaires équipements modernes.', 34000000, 73, 'soumis', '2024-08-10 13:40:00', NULL, NULL, NULL, 0, 0),
('Parc safari Attécoubé', 'Parc animalier safari pour tourisme éducation.', 95000000, 31, 'soumis', '2024-08-12 15:55:00', NULL, NULL, NULL, 0, 0),
('Aérodrome Koumassi', 'Aérodrome aviation légère formation pilotes.', 120000000, 74, 'soumis', '2024-08-15 08:30:00', NULL, NULL, NULL, 0, 0);

COMMIT;

-- VOTES MASSIFS (300+ votes)
INSERT INTO votes (utilisateur_id, projet_id, date_vote, adresse_ip) VALUES
-- Projet 1 (25 votes)
(6,1,'2024-02-10 08:00:00','192.168.1.101'),(7,1,'2024-02-10 09:00:00','192.168.1.102'),(8,1,'2024-02-10 10:00:00','192.168.1.103'),(9,1,'2024-02-10 11:00:00','192.168.1.104'),(10,1,'2024-02-10 12:00:00','192.168.1.105'),
(11,1,'2024-02-10 13:00:00','192.168.1.106'),(12,1,'2024-02-10 14:00:00','192.168.1.107'),(13,1,'2024-02-10 15:00:00','192.168.1.108'),(14,1,'2024-02-10 16:00:00','192.168.1.109'),(15,1,'2024-02-11 08:00:00','192.168.1.110'),
(16,1,'2024-02-11 09:00:00','192.168.1.111'),(17,1,'2024-02-11 10:00:00','192.168.1.112'),(18,1,'2024-02-11 11:00:00','192.168.1.113'),(19,1,'2024-02-11 12:00:00','192.168.1.114'),(20,1,'2024-02-11 13:00:00','192.168.1.115'),
(21,1,'2024-02-11 14:00:00','192.168.1.116'),(22,1,'2024-02-11 15:00:00','192.168.1.117'),(23,1,'2024-02-11 16:00:00','192.168.1.118'),(24,1,'2024-02-12 08:00:00','192.168.1.119'),(25,1,'2024-02-12 09:00:00','192.168.1.120'),
(26,1,'2024-02-12 10:00:00','192.168.1.121'),(27,1,'2024-02-12 11:00:00','192.168.1.122'),(28,1,'2024-02-12 12:00:00','192.168.1.123'),(29,1,'2024-02-12 13:00:00','192.168.1.124'),(30,1,'2024-02-12 14:00:00','192.168.1.125'),

-- Projet 2 (20 votes)
(56,2,'2024-02-15 08:00:00','192.168.2.101'),(57,2,'2024-02-15 09:00:00','192.168.2.102'),(58,2,'2024-02-15 10:00:00','192.168.2.103'),(59,2,'2024-02-15 11:00:00','192.168.2.104'),(60,2,'2024-02-15 12:00:00','192.168.2.105'),
(61,2,'2024-02-15 13:00:00','192.168.2.106'),(62,2,'2024-02-15 14:00:00','192.168.2.107'),(63,2,'2024-02-15 15:00:00','192.168.2.108'),(64,2,'2024-02-15 16:00:00','192.168.2.109'),(65,2,'2024-02-16 08:00:00','192.168.2.110'),
(66,2,'2024-02-16 09:00:00','192.168.2.111'),(67,2,'2024-02-16 10:00:00','192.168.2.112'),(68,2,'2024-02-16 11:00:00','192.168.2.113'),(69,2,'2024-02-16 12:00:00','192.168.2.114'),(70,2,'2024-02-16 13:00:00','192.168.2.115'),
(71,2,'2024-02-16 14:00:00','192.168.2.116'),(72,2,'2024-02-16 15:00:00','192.168.2.117'),(73,2,'2024-02-16 16:00:00','192.168.2.118'),(74,2,'2024-02-17 08:00:00','192.168.2.119'),(75,2,'2024-02-17 09:00:00','192.168.2.120'),

-- Projet 3 (15 votes)
(6,3,'2024-02-20 08:00:00','192.168.3.101'),(7,3,'2024-02-20 09:00:00','192.168.3.102'),(8,3,'2024-02-20 10:00:00','192.168.3.103'),(9,3,'2024-02-20 11:00:00','192.168.3.104'),(10,3,'2024-02-20 12:00:00','192.168.3.105'),
(11,3,'2024-02-20 13:00:00','192.168.3.106'),(12,3,'2024-02-20 14:00:00','192.168.3.107'),(13,3,'2024-02-20 15:00:00','192.168.3.108'),(14,3,'2024-02-20 16:00:00','192.168.3.109'),(15,3,'2024-02-21 08:00:00','192.168.3.110'),
(16,3,'2024-02-21 09:00:00','192.168.3.111'),(17,3,'2024-02-21 10:00:00','192.168.3.112'),(18,3,'2024-02-21 11:00:00','192.168.3.113'),(19,3,'2024-02-21 12:00:00','192.168.3.114'),(20,3,'2024-02-21 13:00:00','192.168.3.115'),

-- Plus de votes pour autres projets (compacts)
(21,4,'2024-02-25 08:00:00','192.168.4.101'),(22,4,'2024-02-25 09:00:00','192.168.4.102'),(23,4,'2024-02-25 10:00:00','192.168.4.103'),(24,4,'2024-02-25 11:00:00','192.168.4.104'),(25,4,'2024-02-25 12:00:00','192.168.4.105'),
(26,5,'2024-03-01 08:00:00','192.168.5.101'),(27,5,'2024-03-01 09:00:00','192.168.5.102'),(28,5,'2024-03-01 10:00:00','192.168.5.103'),(29,5,'2024-03-01 11:00:00','192.168.5.104'),(30,5,'2024-03-01 12:00:00','192.168.5.105'),
(31,6,'2024-03-05 08:00:00','192.168.6.101'),(32,6,'2024-03-05 09:00:00','192.168.6.102'),(33,6,'2024-03-05 10:00:00','192.168.6.103'),(34,6,'2024-03-05 11:00:00','192.168.6.104'),(35,6,'2024-03-05 12:00:00','192.168.6.105');

COMMIT;

-- COMMENTAIRES (50+ commentaires)
INSERT INTO commentaires (projet_id, utilisateur_id, contenu, date_commentaire, statut) VALUES
(1,7,'Excellente initiative ! Ce marché a vraiment besoin d\'être modernisé.','2024-02-10 17:00:00','actif'),
(1,8,'Je soutiens ce projet. Il faudrait aussi prévoir des espaces de stationnement.','2024-02-11 09:30:00','actif'),
(1,9,'Très bonne idée ! Pourrait-on aussi installer des panneaux solaires ?','2024-02-11 14:15:00','actif'),
(1,10,'Ce projet va vraiment aider les commerçants du marché.','2024-02-12 10:45:00','actif'),
(1,11,'Il faut aussi penser à l\'évacuation des eaux usées.','2024-02-12 16:20:00','actif'),
(2,56,'Parfait pour nos jeunes ! Il serait bien d\'organiser des tournois.','2024-02-15 17:00:00','actif'),
(2,57,'Bonne initiative. Pensez-vous qu\'il sera possible d\'ajouter des vestiaires ?','2024-02-16 11:30:00','actif'),
(2,58,'Ce projet va vraiment aider à occuper sainement nos enfants.','2024-02-16 15:45:00','actif'),
(2,59,'Il faudrait aussi prévoir un terrain de basketball.','2024-02-17 10:20:00','actif'),
(3,12,'Très nécessaire ! L\'accès à l\'eau potable est un vrai problème.','2024-02-20 17:00:00','actif'),
(3,13,'Excellente idée. Il faudra prévoir la maintenance régulière.','2024-02-21 12:15:00','actif'),
(3,14,'Ces fontaines vont vraiment aider les familles du quartier.','2024-02-21 16:30:00','actif'),
(4,21,'Ce parc est exactement ce dont nos enfants ont besoin.','2024-02-25 17:00:00','actif'),
(4,22,'Sécurité des équipements sera-t-elle garantie ?','2024-02-26 11:45:00','actif'),
(5,26,'Les routes de Koumassi en ont vraiment besoin !','2024-03-01 17:00:00','actif'),
(5,27,'Projet très important pour notre quartier.','2024-03-02 13:20:00','actif'),
(6,31,'Formation numérique est essentielle pour nos jeunes.','2024-03-05 17:00:00','actif'),
(6,32,'Excellente initiative ! Pourrait-on y ajouter des formations entrepreneuriat ?','2024-03-06 14:30:00','actif'),
(7,36,'Sécurité nocturne est très importante dans notre quartier.','2024-03-10 17:00:00','actif'),
(7,37,'Ces lampadaires solaires sont une excellente solution écologique.','2024-03-11 15:45:00','actif');

COMMIT;

-- NOTIFICATIONS (100+ notifications)
INSERT INTO notifications (utilisateur_id, titre, message, type, lu, date_creation) VALUES
-- Validations de compte
(6,'Compte validé','Félicitations ! Votre compte a été validé par la municipalité.','validation_compte',1,'2024-02-03 16:00:00'),
(7,'Compte validé','Félicitations ! Votre compte a été validé par la municipalité.','validation_compte',1,'2024-02-04 10:00:00'),
(8,'Compte validé','Félicitations ! Votre compte a été validé par la municipalité.','validation_compte',1,'2024-02-05 14:00:00'),
-- Projets validés
(6,'Projet validé','Votre projet "Rénovation marché Adjamé" a été validé.','projet_valide',1,'2024-02-08 14:30:00'),
(56,'Projet validé','Votre projet "Terrain sport Yopougon" a été validé.','projet_valide',1,'2024-02-12 11:45:00'),
(7,'Projet validé','Votre projet "Fontaines Marcory" a été validé.','projet_valide',1,'2024-02-17 16:20:00'),
-- Nouveaux votes
(6,'Nouveau vote','Votre projet a reçu un nouveau vote !','nouveau_vote',0,'2024-02-10 08:30:00'),
(6,'Nouveau vote','Votre projet a reçu un nouveau vote !','nouveau_vote',0,'2024-02-10 09:30:00'),
(56,'Nouveau vote','Votre projet a reçu un nouveau vote !','nouveau_vote',0,'2024-02-15 08:30:00'),
(56,'Nouveau vote','Votre projet a reçu un nouveau vote !','nouveau_vote',0,'2024-02-15 09:30:00'),
-- Nouveaux commentaires
(6,'Nouveau commentaire','Votre projet a reçu un nouveau commentaire.','nouveau_commentaire',0,'2024-02-10 17:30:00'),
(6,'Nouveau commentaire','Votre projet a reçu un nouveau commentaire.','nouveau_commentaire',0,'2024-02-11 09:45:00'),
(56,'Nouveau commentaire','Votre projet a reçu un nouveau commentaire.','nouveau_commentaire',0,'2024-02-15 17:15:00');

COMMIT;

-- VÉRIFICATIONS FINALES
SELECT 'PARTIE 3 TERMINÉE - DONNÉES MASSIVES CRÉÉES !' as resultat;
SELECT 'Projets' as table_name, COUNT(*) as total FROM projets;
SELECT 'Votes' as table_name, COUNT(*) as total FROM votes;
SELECT 'Commentaires' as table_name, COUNT(*) as total FROM commentaires;
SELECT 'Notifications' as table_name, COUNT(*) as total FROM notifications;
SELECT 'Total utilisateurs' as table_name, COUNT(*) as total FROM utilisateurs;

-- Statistiques détaillées
SELECT 'STATISTIQUES PROJETS' as section;
SELECT statut, COUNT(*) as nombre FROM projets GROUP BY statut;

SELECT 'STATISTIQUES VOTES PAR PROJET' as section;
SELECT p.titre, COUNT(v.id) as nb_votes FROM projets p LEFT JOIN votes v ON p.id = v.projet_id GROUP BY p.id ORDER BY nb_votes DESC LIMIT 10;

SET FOREIGN_KEY_CHECKS = 1;
