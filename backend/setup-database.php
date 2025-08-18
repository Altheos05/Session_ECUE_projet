<?php
/**
 * Database Setup Script
 * Creates the database and tables for the municipal participatory budget platform
 */

// Database configuration
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'budget_participatif_municipal';

try {
    // Connect to MySQL server (without selecting database)
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✅ Connexion MySQL réussie\n";
    
    // Create database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "✅ Base de données '$database' créée/vérifiée\n";
    
    // Select the database
    $pdo->exec("USE `$database`");
    
    // Read and execute schema file
    $schemaPath = __DIR__ . '/../database/schema.sql';
    if (!file_exists($schemaPath)) {
        throw new Exception("Fichier schema.sql non trouvé: $schemaPath");
    }
    
    $sql = file_get_contents($schemaPath);
    
    // Remove the CREATE DATABASE and USE statements since we already did that
    $sql = preg_replace('/CREATE DATABASE.*?;/i', '', $sql);
    $sql = preg_replace('/USE `.*?`;/i', '', $sql);
    
    // Split SQL into individual statements and execute
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    foreach ($statements as $statement) {
        if (!empty($statement) && !preg_match('/^--/', $statement)) {
            try {
                $pdo->exec($statement);
            } catch (PDOException $e) {
                // Skip if table already exists or other non-critical errors
                if (strpos($e->getMessage(), 'already exists') === false) {
                    echo "⚠️  Avertissement: " . $e->getMessage() . "\n";
                }
            }
        }
    }
    
    echo "✅ Schéma de base de données créé avec succès\n";
    
    // Verify tables were created
    $result = $pdo->query("SHOW TABLES");
    $tables = $result->fetchAll(PDO::FETCH_COLUMN);
    
    echo "\n📋 Tables créées:\n";
    foreach ($tables as $table) {
        echo "  - $table\n";
    }
    
    // Add some test data
    echo "\n🔄 Ajout de données de test...\n";
    
    // Test user (citoyen)
    $pdo->exec("INSERT IGNORE INTO utilisateurs (id, nom, prenom, email, mot_de_passe, telephone, quartier, role, statut, date_validation) VALUES 
        (1, 'Kouassi', 'Jean', 'jean.kouassi@email.ci', '\$2y\$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+225 01 02 03 04', 'Cocody', 'citoyen', 'actif', NOW())");
    
    // Test project
    $pdo->exec("INSERT IGNORE INTO projets (id, utilisateur_id, titre, description, cout_estime, statut, date_soumission) VALUES 
        (1, 1, 'Rénovation du marché de Cocody', 'Projet de rénovation complète du marché municipal de Cocody pour améliorer les conditions de vente des commerçants.', 15000000.00, 'valide', NOW())");
    
    // Test notification
    $pdo->exec("INSERT IGNORE INTO notifications (utilisateur_id, type, titre, message, lu) VALUES 
        (1, 'projet_valide', 'Projet validé', 'Votre projet \"Rénovation du marché de Cocody\" a été validé par la municipalité.', FALSE)");
    
    echo "✅ Données de test ajoutées\n";
    echo "\n🎉 Configuration de la base de données terminée avec succès!\n";
    echo "Vous pouvez maintenant utiliser l'application.\n";
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    exit(1);
}
?>
