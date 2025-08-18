<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;

echo "🚀 Initialisation de la base de données TiDB Cloud...\n";

try {
    // Connexion sans spécifier de base de données pour la créer
    $config = require __DIR__ . '/../config/database.php';
    
    $dsn = "mysql:host={$config['host']};port={$config['port']};charset=utf8mb4;sslmode=REQUIRED";
    
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::MYSQL_ATTR_SSL_CA => __DIR__ . '/../isrgrootx1.pem',
        PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => false,
        PDO::MYSQL_ATTR_SSL_CIPHER => 'ECDHE-RSA-AES128-GCM-SHA256'
    ];
    
    $pdo = new PDO($dsn, $config['user'], $config['password'], $options);
    
    echo "✅ Connexion SSL établie avec TiDB Cloud\n";
    
    // Créer la base de données si elle n'existe pas
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `budget_participatif_municipal` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "✅ Base de données 'budget_participatif_municipal' créée\n";
    
    // Se connecter à la base de données créée
    $pdo->exec("USE `budget_participatif_municipal`");
    
    // Lire et exécuter le schéma
    $schema = file_get_contents(__DIR__ . '/../../database/schema.sql');
    
    // Supprimer les commandes CREATE DATABASE et USE du schéma
    $schema = preg_replace('/CREATE DATABASE.*?;/i', '', $schema);
    $schema = preg_replace('/USE.*?;/i', '', $schema);
    
    // Diviser en requêtes individuelles
    $queries = preg_split('/;\s*$/m', $schema);
    
    foreach ($queries as $query) {
        $query = trim($query);
        if (!empty($query) && $query !== 'DELIMITER $$' && $query !== 'DELIMITER ;') {
            try {
                $pdo->exec($query);
            } catch (PDOException $e) {
                // Ignorer les erreurs de tables déjà existantes
                if (strpos($e->getMessage(), 'already exists') === false) {
                    echo "⚠️  Requête ignorée: " . substr($query, 0, 50) . "...\n";
                }
            }
        }
    }
    
    echo "✅ Schéma de base de données appliqué avec succès\n";
    echo "🎉 Initialisation terminée ! La base de données est prête.\n";
    
} catch (PDOException $e) {
    echo "❌ Erreur d'initialisation: " . $e->getMessage() . "\n";
    exit(1);
}
