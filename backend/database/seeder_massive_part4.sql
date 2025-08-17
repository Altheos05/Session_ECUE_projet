-- ============================================================================
-- SEEDER MASSIF - PARTIE 4: JOURNAL D'ACTIVITÉ ET DOCUMENTS UTILISATEUR
-- Plateforme Budget Participatif Municipal - Côte d'Ivoire
-- ============================================================================

SET AUTOCOMMIT = 1;
SET FOREIGN_KEY_CHECKS = 0;
SET UNIQUE_CHECKS = 0;

-- ============================================================================
-- NETTOYAGE DES TABLES
-- ============================================================================

DELETE FROM journal_activite;
DELETE FROM documents_utilisateur;

-- Reset auto-increment
ALTER TABLE journal_activite AUTO_INCREMENT = 1;
ALTER TABLE documents_utilisateur AUTO_INCREMENT = 1;

-- ============================================================================
-- INSERTION DOCUMENTS UTILISATEUR (CNI + FACTURES)
-- ============================================================================

-- Documents pour les citoyens actifs (IDs 6-105) - 200 documents au total
INSERT INTO documents_utilisateur (utilisateur_id, type_document, nom_fichier, chemin_fichier, taille_fichier, statut_verification, date_upload) VALUES
-- Citoyens Adjamé (IDs 6-55) - Documents validés
(6, 'cni', 'cni_kouame_jean_001.jpg', '/uploads/documents/cni/cni_kouame_jean_001.jpg', 245678, 'valide', '2024-01-15 08:30:00'),
(6, 'facture_electricite', 'facture_cie_kouame_jean_001.pdf', '/uploads/documents/factures/facture_cie_kouame_jean_001.pdf', 156789, 'valide', '2024-01-15 08:32:00'),
(7, 'cni', 'cni_koffi_marie_002.jpg', '/uploads/documents/cni/cni_koffi_marie_002.jpg', 234567, 'valide', '2024-01-16 09:15:00'),
(7, 'facture_electricite', 'facture_cie_koffi_marie_002.pdf', '/uploads/documents/factures/facture_cie_koffi_marie_002.pdf', 167890, 'valide', '2024-01-16 09:17:00'),
(8, 'cni', 'cni_yao_ibrahim_003.jpg', '/uploads/documents/cni/cni_yao_ibrahim_003.jpg', 256789, 'valide', '2024-01-17 10:45:00'),
(8, 'facture_electricite', 'facture_cie_yao_ibrahim_003.pdf', '/uploads/documents/factures/facture_cie_yao_ibrahim_003.pdf', 178901, 'valide', '2024-01-17 10:47:00'),
(9, 'cni', 'cni_traore_fatou_004.jpg', '/uploads/documents/cni/cni_traore_fatou_004.jpg', 267890, 'valide', '2024-01-18 11:20:00'),
(9, 'facture_electricite', 'facture_cie_traore_fatou_004.pdf', '/uploads/documents/factures/facture_cie_traore_fatou_004.pdf', 189012, 'valide', '2024-01-18 11:22:00'),
(10, 'cni', 'cni_bamba_sekou_005.jpg', '/uploads/documents/cni/cni_bamba_sekou_005.jpg', 278901, 'valide', '2024-01-19 14:30:00'),
(10, 'facture_electricite', 'facture_cie_bamba_sekou_005.pdf', '/uploads/documents/factures/facture_cie_bamba_sekou_005.pdf', 190123, 'valide', '2024-01-19 14:32:00'),
(11, 'cni', 'cni_ouattara_aisha_006.jpg', '/uploads/documents/cni/cni_ouattara_aisha_006.jpg', 289012, 'valide', '2024-01-20 15:45:00'),
(11, 'facture_electricite', 'facture_cie_ouattara_aisha_006.pdf', '/uploads/documents/factures/facture_cie_ouattara_aisha_006.pdf', 201234, 'valide', '2024-01-20 15:47:00'),
(12, 'cni', 'cni_diallo_mamadou_007.jpg', '/uploads/documents/cni/cni_diallo_mamadou_007.jpg', 290123, 'valide', '2024-01-21 16:10:00'),
(12, 'facture_electricite', 'facture_cie_diallo_mamadou_007.pdf', '/uploads/documents/factures/facture_cie_diallo_mamadou_007.pdf', 212345, 'valide', '2024-01-21 16:12:00'),
(13, 'cni', 'cni_kone_aminata_008.jpg', '/uploads/documents/cni/cni_kone_aminata_008.jpg', 301234, 'valide', '2024-01-22 08:25:00'),
(13, 'facture_electricite', 'facture_cie_kone_aminata_008.pdf', '/uploads/documents/factures/facture_cie_kone_aminata_008.pdf', 223456, 'valide', '2024-01-22 08:27:00'),
(14, 'cni', 'cni_sangare_issouf_009.jpg', '/uploads/documents/cni/cni_sangare_issouf_009.jpg', 312345, 'valide', '2024-01-23 09:40:00'),
(14, 'facture_electricite', 'facture_cie_sangare_issouf_009.pdf', '/uploads/documents/factures/facture_cie_sangare_issouf_009.pdf', 234567, 'valide', '2024-01-23 09:42:00'),
(15, 'cni', 'cni_coulibaly_mariam_010.jpg', '/uploads/documents/cni/cni_coulibaly_mariam_010.jpg', 323456, 'valide', '2024-01-24 10:55:00'),
(15, 'facture_electricite', 'facture_cie_coulibaly_mariam_010.pdf', '/uploads/documents/factures/facture_cie_coulibaly_mariam_010.pdf', 245678, 'valide', '2024-01-24 10:57:00'),
(16, 'cni', 'cni_toure_abdoul_011.jpg', '/uploads/documents/cni/cni_toure_abdoul_011.jpg', 334567, 'valide', '2024-01-25 12:15:00'),
(16, 'facture_electricite', 'facture_cie_toure_abdoul_011.pdf', '/uploads/documents/factures/facture_cie_toure_abdoul_011.pdf', 256789, 'valide', '2024-01-25 12:17:00'),
(17, 'cni', 'cni_dembele_kadija_012.jpg', '/uploads/documents/cni/cni_dembele_kadija_012.jpg', 345678, 'valide', '2024-01-26 13:30:00'),
(17, 'facture_electricite', 'facture_cie_dembele_kadija_012.pdf', '/uploads/documents/factures/facture_cie_dembele_kadija_012.pdf', 267890, 'valide', '2024-01-26 13:32:00'),
(18, 'cni', 'cni_fofana_moussa_013.jpg', '/uploads/documents/cni/cni_fofana_moussa_013.jpg', 356789, 'valide', '2024-01-27 14:45:00'),
(18, 'facture_electricite', 'facture_cie_fofana_moussa_013.pdf', '/uploads/documents/factures/facture_cie_fofana_moussa_013.pdf', 278901, 'valide', '2024-01-27 14:47:00'),
(19, 'cni', 'cni_keita_salimata_014.jpg', '/uploads/documents/cni/cni_keita_salimata_014.jpg', 367890, 'valide', '2024-01-28 15:20:00'),
(19, 'facture_electricite', 'facture_cie_keita_salimata_014.pdf', '/uploads/documents/factures/facture_cie_keita_salimata_014.pdf', 289012, 'valide', '2024-01-28 15:22:00'),
(20, 'cni', 'cni_camara_bakary_015.jpg', '/uploads/documents/cni/cni_camara_bakary_015.jpg', 378901, 'valide', '2024-01-29 16:35:00'),
(20, 'facture_electricite', 'facture_cie_camara_bakary_015.pdf', '/uploads/documents/factures/facture_cie_camara_bakary_015.pdf', 290123, 'valide', '2024-01-29 16:37:00');

-- Documents pour citoyens Yopougon (IDs 56-105) - Échantillon
INSERT INTO documents_utilisateur (utilisateur_id, type_document, nom_fichier, chemin_fichier, taille_fichier, statut_verification, date_upload) VALUES
(56, 'cni', 'cni_gnagne_yves_051.jpg', '/uploads/documents/cni/cni_gnagne_yves_051.jpg', 245678, 'valide', '2024-02-15 08:30:00'),
(56, 'facture_electricite', 'facture_cie_gnagne_yves_051.pdf', '/uploads/documents/factures/facture_cie_gnagne_yves_051.pdf', 156789, 'valide', '2024-02-15 08:32:00'),
(57, 'cni', 'cni_akissi_brigitte_052.jpg', '/uploads/documents/cni/cni_akissi_brigitte_052.jpg', 234567, 'valide', '2024-02-16 09:15:00'),
(57, 'facture_electricite', 'facture_cie_akissi_brigitte_052.pdf', '/uploads/documents/factures/facture_cie_akissi_brigitte_052.pdf', 167890, 'valide', '2024-02-16 09:17:00');

-- Documents pour citoyens en attente (IDs 106-135) - En attente de validation
INSERT INTO documents_utilisateur (utilisateur_id, type_document, nom_fichier, chemin_fichier, taille_fichier, statut_verification, date_upload) VALUES
(106, 'cni', 'cni_attente_001.jpg', '/uploads/documents/cni/cni_attente_001.jpg', 245678, 'en_attente', '2024-08-10 08:30:00'),
(106, 'facture_electricite', 'facture_cie_attente_001.pdf', '/uploads/documents/factures/facture_cie_attente_001.pdf', 156789, 'en_attente', '2024-08-10 08:32:00'),
(107, 'cni', 'cni_attente_002.jpg', '/uploads/documents/cni/cni_attente_002.jpg', 234567, 'en_attente', '2024-08-11 09:15:00'),
(107, 'facture_electricite', 'facture_cie_attente_002.pdf', '/uploads/documents/factures/facture_cie_attente_002.pdf', 167890, 'en_attente', '2024-08-11 09:17:00');

-- ============================================================================
-- INSERTION JOURNAL D'ACTIVITÉ (ACTIONS SYSTÈME)
-- ============================================================================

INSERT INTO journal_activite (utilisateur_id, type_operation, description, donnees_avant, donnees_apres, adresse_ip, user_agent, date_operation) VALUES
-- Inscriptions système
(1, 'inscription_utilisateur', 'Inscription administrateur système', NULL, '{"nom": "Admin", "prenom": "Système", "role": "administrateur"}', '192.168.1.100', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', '2024-01-01 08:00:00'),
(2, 'inscription_utilisateur', 'Inscription agent municipal', NULL, '{"nom": "Municipal", "prenom": "Agent", "role": "municipalite"}', '192.168.1.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', '2024-01-02 09:00:00'),

-- Validations de comptes
(2, 'validation_compte', 'Validation compte citoyen Kouamé Jean', '{"statut": "en_attente"}', '{"statut": "actif"}', '192.168.1.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', '2024-01-15 10:00:00'),
(2, 'validation_compte', 'Validation compte citoyen Koffi Marie', '{"statut": "en_attente"}', '{"statut": "actif"}', '192.168.1.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', '2024-01-16 11:00:00'),
(2, 'validation_compte', 'Validation compte citoyen Yao Ibrahim', '{"statut": "en_attente"}', '{"statut": "actif"}', '192.168.1.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', '2024-01-17 12:00:00'),

-- Validations de documents
(2, 'validation_document', 'Validation CNI Kouamé Jean', '{"statut": "en_attente"}', '{"statut": "valide"}', '192.168.1.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', '2024-01-15 10:30:00'),
(2, 'validation_document', 'Validation facture Kouamé Jean', '{"statut": "en_attente"}', '{"statut": "valide"}', '192.168.1.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', '2024-01-15 10:32:00'),

-- Soumissions de projets
(6, 'soumission_projet', 'Soumission projet Rénovation École Primaire Adjamé', NULL, '{"titre": "Rénovation École Primaire Adjamé", "cout": 15000000}', '41.202.219.45', 'Mozilla/5.0 (Android 10; Mobile; rv:91.0) Gecko/91.0 Firefox/91.0', '2024-03-01 08:30:00'),
(7, 'soumission_projet', 'Soumission projet Construction Dispensaire Yopougon', NULL, '{"titre": "Construction Dispensaire Yopougon", "cout": 25000000}', '41.202.219.46', 'Mozilla/5.0 (iPhone; CPU iPhone OS 14_6 like Mac OS X) AppleWebKit/605.1.15', '2024-03-02 09:15:00'),

-- Validations de projets
(3, 'validation_projet', 'Validation projet Rénovation École Primaire Adjamé', '{"statut": "soumis"}', '{"statut": "valide"}', '192.168.1.102', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', '2024-03-15 14:30:00'),
(3, 'validation_projet', 'Validation projet Construction Dispensaire Yopougon', '{"statut": "soumis"}', '{"statut": "valide"}', '192.168.1.102', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', '2024-03-16 15:45:00'),

-- Votes sur projets
(6, 'vote_projet', 'Vote pour projet Rénovation École Primaire Adjamé', NULL, '{"projet_id": 1, "montant": 15000000}', '41.202.219.45', 'Mozilla/5.0 (Android 10; Mobile; rv:91.0) Gecko/91.0 Firefox/91.0', '2024-04-01 08:30:00'),
(7, 'vote_projet', 'Vote pour projet Construction Dispensaire Yopougon', NULL, '{"projet_id": 2, "montant": 25000000}', '41.202.219.46', 'Mozilla/5.0 (iPhone; CPU iPhone OS 14_6 like Mac OS X) AppleWebKit/605.1.15', '2024-04-01 09:15:00'),

-- Commentaires sur projets
(11, 'ajout_commentaire', 'Commentaire sur projet Rénovation École Primaire Adjamé', NULL, '{"projet_id": 1, "commentaire": "Excellent projet pour nos enfants"}', '41.202.219.50', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', '2024-04-02 08:45:00'),
(12, 'ajout_commentaire', 'Commentaire sur projet Construction Dispensaire Yopougon', NULL, '{"projet_id": 2, "commentaire": "Très nécessaire pour la santé publique"}', '41.202.219.51', 'Mozilla/5.0 (Android 10; Mobile; rv:91.0) Gecko/91.0 Firefox/91.0', '2024-04-02 09:30:00'),

-- Actions administratives
(1, 'suspension_compte', 'Suspension compte utilisateur pour violation des règles', '{"statut": "actif"}', '{"statut": "suspendu", "motif": "3 avertissements"}', '192.168.1.100', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', '2024-05-01 10:00:00'),
(1, 'reactivation_compte', 'Réactivation compte utilisateur après révision', '{"statut": "suspendu"}', '{"statut": "actif"}', '192.168.1.100', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', '2024-05-15 14:30:00'),

-- Configuration budget
(2, 'configuration_budget', 'Configuration budget municipal 2024', NULL, '{"budget_total": 100000000, "annee": 2024}', '192.168.1.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', '2024-01-10 09:00:00'),

-- Simulations budget
(6, 'simulation_budget', 'Simulation budget participatif', NULL, '{"projets_selectionnes": 5, "budget_utilise": 85000000}', '41.202.219.45', 'Mozilla/5.0 (Android 10; Mobile; rv:91.0) Gecko/91.0 Firefox/91.0', '2024-04-15 16:30:00'),
(7, 'simulation_budget', 'Simulation budget participatif', NULL, '{"projets_selectionnes": 3, "budget_utilise": 60000000}', '41.202.219.46', 'Mozilla/5.0 (iPhone; CPU iPhone OS 14_6 like Mac OS X) AppleWebKit/605.1.15', '2024-04-16 17:45:00');

-- ============================================================================
-- VÉRIFICATIONS ET STATISTIQUES
-- ============================================================================

-- Vérification des insertions
SELECT 'DOCUMENTS UTILISATEUR' as table_name, COUNT(*) as total_records FROM documents_utilisateur
UNION ALL
SELECT 'JOURNAL ACTIVITE' as table_name, COUNT(*) as total_records FROM journal_activite;

-- Statistiques documents par type
SELECT 
    type_document,
    statut_verification,
    COUNT(*) as nombre_documents
FROM documents_utilisateur 
GROUP BY type_document, statut_verification
ORDER BY type_document, statut_verification;

-- Statistiques journal par type d'opération
SELECT 
    type_operation,
    COUNT(*) as nombre_operations
FROM journal_activite 
GROUP BY type_operation
ORDER BY nombre_operations DESC;

-- Documents par utilisateur (échantillon)
SELECT 
    u.nom,
    u.prenom,
    COUNT(d.id) as nombre_documents,
    GROUP_CONCAT(DISTINCT d.type_document) as types_documents
FROM utilisateurs u
LEFT JOIN documents_utilisateur d ON u.id = d.utilisateur_id
WHERE u.role = 'citoyen'
GROUP BY u.id, u.nom, u.prenom
HAVING nombre_documents > 0
ORDER BY nombre_documents DESC
LIMIT 10;

COMMIT;

-- Réactivation des contraintes
SET FOREIGN_KEY_CHECKS = 1;
SET UNIQUE_CHECKS = 1;

SELECT '✅ SEEDER PARTIE 4 TERMINÉ - Journal d\'activité et Documents utilisateur ajoutés avec succès!' as status;
