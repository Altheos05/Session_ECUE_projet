<?php
/**
 * Simple Database Setup - Execute this to create all required tables
 */

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'budget_participatif_municipal';

try {
    // Connect and create database
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$database`");
    
    echo "Database created/selected\n";
    
    // Create tables with minimal structure
    $tables = [
        "CREATE TABLE IF NOT EXISTS `utilisateurs` (
            `id` int AUTO_INCREMENT PRIMARY KEY,
            `nom` varchar(100) NOT NULL,
            `prenom` varchar(100) NOT NULL,
            `email` varchar(255) UNIQUE NOT NULL,
            `mot_de_passe` varchar(255) NOT NULL,
            `telephone` varchar(20) NOT NULL,
            `quartier` varchar(100),
            `role` enum('citoyen', 'municipalite', 'administrateur') DEFAULT 'citoyen',
            `statut` enum('en_attente', 'actif', 'suspendu') DEFAULT 'en_attente',
            `nombre_avertissements` int DEFAULT 0,
            `date_inscription` timestamp DEFAULT CURRENT_TIMESTAMP,
            `date_validation` timestamp NULL
        )",
        
        "CREATE TABLE IF NOT EXISTS `projets` (
            `id` int AUTO_INCREMENT PRIMARY KEY,
            `utilisateur_id` int NOT NULL,
            `titre` varchar(255) NOT NULL,
            `description` text NOT NULL,
            `cout_estime` decimal(15,2) NOT NULL,
            `statut` enum('soumis', 'en_verification', 'valide', 'refuse') DEFAULT 'soumis',
            `date_soumission` timestamp DEFAULT CURRENT_TIMESTAMP,
            `nombre_votes` int DEFAULT 0,
            `nombre_commentaires` int DEFAULT 0
        )",
        
        "CREATE TABLE IF NOT EXISTS `votes` (
            `id` int AUTO_INCREMENT PRIMARY KEY,
            `utilisateur_id` int NOT NULL,
            `projet_id` int NOT NULL,
            `date_vote` timestamp DEFAULT CURRENT_TIMESTAMP,
            `adresse_ip` varchar(45) NOT NULL,
            UNIQUE KEY `unique_vote` (`utilisateur_id`, `projet_id`)
        )",
        
        "CREATE TABLE IF NOT EXISTS `commentaires` (
            `id` int AUTO_INCREMENT PRIMARY KEY,
            `projet_id` int NOT NULL,
            `utilisateur_id` int NOT NULL,
            `contenu` text NOT NULL,
            `date_commentaire` timestamp DEFAULT CURRENT_TIMESTAMP,
            `statut` enum('actif', 'modere', 'supprime') DEFAULT 'actif'
        )",
        
        "CREATE TABLE IF NOT EXISTS `notifications` (
            `id` int AUTO_INCREMENT PRIMARY KEY,
            `utilisateur_id` int NOT NULL,
            `type` enum('validation_compte', 'avertissement', 'suspension', 'projet_valide', 'projet_refuse', 'nouveau_commentaire') NOT NULL,
            `titre` varchar(255) NOT NULL,
            `message` text NOT NULL,
            `lu` boolean DEFAULT FALSE,
            `date_creation` timestamp DEFAULT CURRENT_TIMESTAMP
        )",
        
        "CREATE TABLE IF NOT EXISTS `journal_activite` (
            `id` int AUTO_INCREMENT PRIMARY KEY,
            `utilisateur_id` int,
            `type_operation` varchar(100) NOT NULL,
            `description` text NOT NULL,
            `date_operation` timestamp DEFAULT CURRENT_TIMESTAMP
        )",
        
        "CREATE TABLE IF NOT EXISTS `configuration_budget` (
            `id` int AUTO_INCREMENT PRIMARY KEY,
            `budget_total` decimal(15,2) NOT NULL,
            `budget_utilise` decimal(15,2) DEFAULT 0,
            `annee_budgetaire` year NOT NULL,
            `statut` enum('actif', 'clos') DEFAULT 'actif',
            `date_creation` timestamp DEFAULT CURRENT_TIMESTAMP,
            `cree_par` int NOT NULL
        )"
    ];
    
    foreach ($tables as $sql) {
        $pdo->exec($sql);
    }
    
    echo "Tables created\n";
    
    // Insert test data
    $pdo->exec("INSERT IGNORE INTO `utilisateurs` (`id`, `nom`, `prenom`, `email`, `mot_de_passe`, `telephone`, `quartier`, `role`, `statut`, `date_validation`) VALUES 
        (1, 'Kouassi', 'Jean', 'jean.kouassi@email.ci', '\$2y\$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 02 03 04', 'Cocody', 'citoyen', 'actif', NOW()),
        (2, 'Admin', 'Système', 'admin@mairie.ci', '\$2y\$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 00 00 00 00', NULL, 'administrateur', 'actif', NOW()),
        (3, 'Kouassi', 'Marie', 'marie.kouassi@mairie.ci', '\$2y\$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 02 03 04', NULL, 'municipalite', 'actif', NOW())");
    
    $pdo->exec("INSERT IGNORE INTO `projets` (`id`, `utilisateur_id`, `titre`, `description`, `cout_estime`, `statut`, `nombre_votes`) VALUES 
        (1, 1, 'Rénovation du marché de Cocody', 'Projet de rénovation complète du marché municipal de Cocody pour améliorer les conditions de vente des commerçants.', 15000000.00, 'valide', 25),
        (2, 1, 'Construction école primaire', 'Construction d\'une nouvelle école primaire dans le quartier de Yopougon pour réduire la surcharge des classes existantes.', 35000000.00, 'valide', 42)");
    
    $pdo->exec("INSERT IGNORE INTO `configuration_budget` (`budget_total`, `annee_budgetaire`, `cree_par`) VALUES 
        (50000000.00, YEAR(NOW()), 2)");
    
    $pdo->exec("INSERT IGNORE INTO `notifications` (`utilisateur_id`, `type`, `titre`, `message`, `lu`) VALUES 
        (1, 'projet_valide', 'Projet validé', 'Votre projet \"Rénovation du marché de Cocody\" a été validé par la municipalité.', FALSE)");
    
    echo "Test data inserted\n";
    echo "Setup complete! Database is ready.\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
