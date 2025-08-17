-- =====================================================
-- SEEDER SQL - Budget Participatif Municipal - PARTIE 3
-- Commentaires et Notifications
-- =====================================================

-- =====================================================
-- COMMENTAIRES
-- =====================================================

INSERT INTO commentaires (projet_id, utilisateur_id, contenu, date_commentaire, statut) VALUES
-- Commentaires pour "Rénovation du marché d'Adjamé"
(1, 5, 'Excellente initiative ! Ce marché a vraiment besoin d\'être modernisé. J\'espère que les travaux incluront aussi l\'amélioration des toilettes publiques.', '2024-02-10 15:45:00', 'actif'),
(1, 6, 'Je soutiens ce projet. Il faudrait aussi prévoir des espaces de stationnement pour les clients qui viennent en voiture.', '2024-02-11 12:20:00', 'actif'),
(1, 8, 'Très bonne idée ! Pourrait-on aussi installer des panneaux solaires pour réduire les coûts d\'électricité ?', '2024-02-12 16:30:00', 'actif'),

-- Commentaires pour "Construction d'un terrain de sport à Yopougon"
(2, 4, 'Parfait pour nos jeunes ! Il serait bien d\'organiser des tournois réguliers une fois le terrain construit.', '2024-02-15 11:30:00', 'actif'),
(2, 7, 'Bonne initiative. Pensez-vous qu\'il sera possible d\'ajouter des vestiaires et des douches ?', '2024-02-16 14:15:00', 'actif'),
(2, 9, 'Ce projet va vraiment aider à occuper sainement nos enfants. Je vote pour !', '2024-02-17 09:45:00', 'actif'),

-- Commentaires pour "Installation de fontaines publiques à Marcory"
(3, 7, 'Très nécessaire ! L\'accès à l\'eau potable est un vrai problème dans notre quartier.', '2024-02-20 16:20:00', 'actif'),
(3, 9, 'Excellente idée. Il faudra prévoir la maintenance régulière de ces fontaines.', '2024-02-22 10:30:00', 'actif'),

-- Commentaires pour "Aménagement d'un parc pour enfants à Treichville"
(4, 5, 'Nos enfants ont besoin d\'espaces de jeux sécurisés. Ce projet est prioritaire !', '2024-02-25 15:20:00', 'actif'),
(4, 8, 'Bonne idée ! Il faudrait aussi prévoir des bancs pour les parents qui surveillent leurs enfants.', '2024-02-26 11:45:00', 'actif'),

-- Commentaires pour "Centre de formation numérique à Abobo"
(6, 5, 'Formation numérique est essentielle pour nos jeunes. Ce centre va créer des opportunités d\'emploi.', '2024-03-08 16:30:00', 'actif'),
(6, 7, 'Excellente initiative ! Pourrait-on y ajouter des formations en entrepreneuriat ?', '2024-03-09 13:20:00', 'actif'),

-- Commentaires pour "Éclairage public à Port-Bouët"
(7, 8, 'Sécurité nocturne est très importante. Ces lampadaires solaires sont une excellente solution écologique.', '2024-03-12 16:15:00', 'actif'),
(7, 10, 'Parfait ! Il faudra aussi sensibiliser la population à ne pas vandaliser ces équipements.', '2024-03-13 11:30:00', 'actif');

-- =====================================================
-- NOTIFICATIONS
-- =====================================================

INSERT INTO notifications (utilisateur_id, titre, message, type, lu, date_creation) VALUES
-- Notifications de validation de compte
(4, 'Compte validé', 'Félicitations ! Votre compte a été validé par la municipalité. Vous pouvez maintenant participer pleinement au budget participatif.', 'validation_compte', 1, '2024-02-03 16:00:00'),
(5, 'Compte validé', 'Félicitations ! Votre compte a été validé par la municipalité. Vous pouvez maintenant participer pleinement au budget participatif.', 'validation_compte', 1, '2024-02-07 09:30:00'),
(6, 'Compte validé', 'Félicitations ! Votre compte a été validé par la municipalité. Vous pouvez maintenant participer pleinement au budget participatif.', 'validation_compte', 1, '2024-02-12 14:20:00'),
(7, 'Compte validé', 'Félicitations ! Votre compte a été validé par la municipalité. Vous pouvez maintenant participer pleinement au budget participatif.', 'validation_compte', 1, '2024-02-17 10:45:00'),
(8, 'Compte validé', 'Félicitations ! Votre compte a été validé par la municipalité. Vous pouvez maintenant participer pleinement au budget participatif.', 'validation_compte', 1, '2024-02-22 15:15:00'),

-- Notifications de validation de projets
(4, 'Projet validé', 'Votre projet "Rénovation du marché d\'Adjamé" a été validé et est maintenant ouvert aux votes des citoyens.', 'projet_valide', 1, '2024-02-08 14:30:00'),
(5, 'Projet validé', 'Votre projet "Construction d\'un terrain de sport à Yopougon" a été validé et est maintenant ouvert aux votes des citoyens.', 'projet_valide', 1, '2024-02-12 11:45:00'),
(6, 'Projet validé', 'Votre projet "Installation de fontaines publiques à Marcory" a été validé et est maintenant ouvert aux votes des citoyens.', 'projet_valide', 1, '2024-02-17 16:20:00'),
(7, 'Projet validé', 'Votre projet "Aménagement d\'un parc pour enfants à Treichville" a été validé et est maintenant ouvert aux votes des citoyens.', 'projet_valide', 1, '2024-02-22 10:15:00'),
(8, 'Projet validé', 'Votre projet "Réhabilitation de la voirie à Koumassi" a été validé et est maintenant ouvert aux votes des citoyens.', 'projet_valide', 1, '2024-02-27 15:50:00'),

-- Notifications de nouveaux votes
(4, 'Nouveau vote', 'Votre projet "Rénovation du marché d\'Adjamé" a reçu un nouveau vote. Total actuel : 10 votes.', 'nouveau_commentaire', 0, '2024-02-14 17:30:00'),
(5, 'Nouveau vote', 'Votre projet "Construction d\'un terrain de sport à Yopougon" a reçu un nouveau vote. Total actuel : 8 votes.', 'nouveau_commentaire', 0, '2024-02-18 14:10:00'),
(6, 'Nouveau vote', 'Votre projet "Installation de fontaines publiques à Marcory" a reçu un nouveau vote. Total actuel : 7 votes.', 'nouveau_commentaire', 0, '2024-02-23 09:25:00'),
(7, 'Nouveau vote', 'Votre projet "Aménagement d\'un parc pour enfants à Treichville" a reçu un nouveau vote. Total actuel : 6 votes.', 'nouveau_commentaire', 0, '2024-02-27 15:25:00'),

-- Notifications de nouveaux commentaires
(4, 'Nouveau commentaire', 'Votre projet "Rénovation du marché d\'Adjamé" a reçu un nouveau commentaire de Seydou Koné.', 'nouveau_commentaire', 0, '2024-02-10 15:45:00'),
(5, 'Nouveau commentaire', 'Votre projet "Construction d\'un terrain de sport à Yopougon" a reçu un nouveau commentaire de Aminata Traoré.', 'nouveau_commentaire', 0, '2024-02-15 11:30:00'),
(6, 'Nouveau commentaire', 'Votre projet "Installation de fontaines publiques à Marcory" a reçu un nouveau commentaire de Moussa Bamba.', 'nouveau_commentaire', 0, '2024-02-20 16:20:00'),

-- Notifications système pour les agents municipaux
(2, 'Nouveaux comptes à valider', '3 nouveaux comptes citoyens sont en attente de validation. Consultez la section gestion des utilisateurs.', 'validation_compte', 0, '2024-03-25 17:00:00'),
(3, 'Nouveaux projets soumis', '3 nouveaux projets ont été soumis et sont en attente d\'instruction. Consultez la section validation des projets.', 'projet_valide', 0, '2024-03-25 17:30:00'),

-- Notifications pour les citoyens en attente
(14, 'Inscription reçue', 'Votre inscription a été reçue. Vos documents sont en cours de vérification par la municipalité. Vous recevrez une notification dès validation.', 'validation_compte', 0, '2024-03-20 14:30:00'),
(15, 'Inscription reçue', 'Votre inscription a été reçue. Vos documents sont en cours de vérification par la municipalité. Vous recevrez une notification dès validation.', 'validation_compte', 0, '2024-03-22 11:45:00'),
(16, 'Inscription reçue', 'Votre inscription a été reçue. Vos documents sont en cours de vérification par la municipalité. Vous recevrez une notification dès validation.', 'validation_compte', 0, '2024-03-25 16:20:00');

-- =====================================================
-- CONFIGURATION BUDGET
-- =====================================================

-- Configuration du budget municipal pour l'année en cours
INSERT INTO configuration_budget (budget_total, budget_utilise, annee_budgetaire, statut, date_creation, cree_par) VALUES
(50000000, 26700000, 2024, 'actif', '2024-01-01 08:00:00', 1);

-- =====================================================
-- STATISTIQUES ADDITIONNELLES
-- =====================================================

-- Mise à jour des statistiques pour cohérence
-- Total projets : 13 (8 validés, 2 en instruction, 3 soumis)
-- Total votes : 65 votes répartis sur les projets validés
-- Total utilisateurs : 16 (1 admin, 2 municipalité, 10 citoyens actifs, 3 en attente)
-- Budget utilisé : 66,900,000 FCFA (somme des projets validés)
-- Budget restant : 23,100,000 FCFA

-- Fin du seeder - Partie 3
