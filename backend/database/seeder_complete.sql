-- =====================================================
-- SEEDER SQL COMPLET - Budget Participatif Municipal
-- Données réalistes pour la Côte d'Ivoire
-- Exécuter ce fichier pour peupler entièrement la base
-- =====================================================

-- Exécuter les 3 parties du seeder dans l'ordre
-- Note: Exécutez manuellement chaque fichier dans phpMyAdmin ou votre client MySQL
-- 1. Exécutez d'abord seeder_part1.sql
-- 2. Puis seeder_part2.sql  
-- 3. Enfin seeder_part3.sql
-- Ou copiez-collez le contenu des 3 fichiers dans l'ordre ci-dessous

-- =====================================================
-- VÉRIFICATION DES DONNÉES INSÉRÉES
-- =====================================================

-- Afficher un résumé des données insérées
-- =====================================================
-- RÉSUMÉ ET VÉRIFICATIONS
-- =====================================================

SELECT 'RÉSUMÉ DES DONNÉES INSÉRÉES' as info;

SELECT 
    'Utilisateurs' as table_name,
    COUNT(*) as total_records,
    SUM(CASE WHEN role = 'citoyen' AND statut = 'actif' THEN 1 ELSE 0 END) as citoyens_actifs,
    SUM(CASE WHEN role = 'citoyen' AND statut = 'en_attente' THEN 1 ELSE 0 END) as citoyens_en_attente,
    SUM(CASE WHEN role = 'municipalite' THEN 1 ELSE 0 END) as agents_municipaux,
    SUM(CASE WHEN role = 'administrateur' THEN 1 ELSE 0 END) as administrateurs
FROM utilisateurs
UNION ALL
SELECT 
    'Projets' as table_name,
    COUNT(*) as total_records,
    SUM(CASE WHEN statut = 'valide' THEN 1 ELSE 0 END) as projets_valides,
    SUM(CASE WHEN statut = 'en_verification' THEN 1 ELSE 0 END) as projets_en_verification,
    SUM(CASE WHEN statut = 'soumis' THEN 1 ELSE 0 END) as projets_soumis,
    0 as unused_column
FROM projets
UNION ALL
SELECT 
    'Votes' as table_name,
    COUNT(*) as total_records,
    0, 0, 0, 0
FROM votes
UNION ALL
SELECT 
    'Commentaires' as table_name,
    COUNT(*) as total_records,
    SUM(CASE WHEN statut = 'actif' THEN 1 ELSE 0 END) as actifs,
    0, 0, 0
FROM commentaires
UNION ALL
SELECT 
    'Notifications' as table_name,
    COUNT(*) as total_records,
    SUM(CASE WHEN lu = 1 THEN 1 ELSE 0 END) as lues,
    SUM(CASE WHEN lu = 0 THEN 1 ELSE 0 END) as non_lues,
    0, 0
FROM notifications
UNION ALL
SELECT 
    'Documents' as table_name,
    COUNT(*) as total_records,
    SUM(CASE WHEN statut_verification = 'valide' THEN 1 ELSE 0 END) as valides,
    SUM(CASE WHEN statut_verification = 'en_attente' THEN 1 ELSE 0 END) as en_attente,
    0, 0
FROM documents_utilisateur;

-- Afficher les statistiques budgétaires
SELECT 'STATISTIQUES BUDGÉTAIRES' as info;

SELECT 
    'Budget Total' as type,
    CONCAT(FORMAT(50000000, 0), ' FCFA') as montant
UNION ALL
SELECT 
    'Budget Utilisé (projets validés)' as type,
    CONCAT(FORMAT(SUM(cout_estime), 0), ' FCFA') as montant
FROM projets WHERE statut = 'valide'
UNION ALL
SELECT 
    'Budget Restant' as type,
    CONCAT(FORMAT(50000000 - COALESCE(SUM(cout_estime), 0), 0), ' FCFA') as montant
FROM projets WHERE statut = 'valide';

-- Afficher les projets les plus votés
SELECT 'TOP 5 PROJETS LES PLUS VOTÉS' as info;

SELECT 
    p.titre,
    COUNT(v.id) as nombre_votes,
    CONCAT(FORMAT(p.cout_estime, 0), ' FCFA') as cout_estime,
    CONCAT(u.prenom, ' ', u.nom) as auteur
FROM projets p
LEFT JOIN votes v ON p.id = v.projet_id
LEFT JOIN utilisateurs u ON p.utilisateur_id = u.id
WHERE p.statut = 'valide'
GROUP BY p.id, p.titre, p.cout_estime, u.prenom, u.nom
ORDER BY nombre_votes DESC
LIMIT 5;

SELECT 'SEEDER EXÉCUTÉ AVEC SUCCÈS !' as resultat;
