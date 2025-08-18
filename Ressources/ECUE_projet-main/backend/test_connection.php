<?php
/**
 * Script de test de connexion à la base de données MySQL Aiven
 */

// Charger les variables d'environnement via le système du projet
require_once __DIR__ . '/config/env.php';
require_once __DIR__ . '/vendor/autoload.php';

echo "=== Test de connexion à la base de données MySQL Aiven ===\n\n";

// Afficher les paramètres de connexion (sans le mot de passe)
echo "Paramètres de connexion :\n";
echo "Host: " . getenv('DB_HOST') . "\n";
echo "Port: " . getenv('DB_PORT') . "\n";
echo "Database: " . getenv('DB_NAME') . "\n";
echo "User: " . getenv('DB_USER') . "\n";
echo "Password: " . (getenv('DB_PASS') ? '***' : '(vide)') . "\n\n";

try {
    // Construire le DSN
    $dsn = sprintf(
        "mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4",
        getenv('DB_HOST'),
        getenv('DB_PORT'),
        getenv('DB_NAME')
    );

    echo "DSN: $dsn\n\n";

    // Options PDO pour MySQL avec SSL
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        // Options SSL pour Aiven
        PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => false,
        PDO::MYSQL_ATTR_SSL_CA => null
    ];

    echo "Tentative de connexion...\n";

    // Créer la connexion PDO
    $pdo = new PDO(
        $dsn,
        getenv('DB_USER'),
        getenv('DB_PASS'),
        $options
    );

    echo "✅ Connexion réussie !\n\n";

    // Test de requête simple
    echo "Test d'une requête simple...\n";
    $stmt = $pdo->query("SELECT VERSION() as version");
    $result = $stmt->fetch();
    
    echo "✅ Requête réussie !\n";
    echo "Version MySQL: " . $result['version'] . "\n\n";

    // Lister les tables existantes
    echo "Tables existantes dans la base de données:\n";
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (empty($tables)) {
        echo "Aucune table trouvée dans la base de données.\n";
    } else {
        foreach ($tables as $table) {
            echo "- $table\n";
        }
    }

    echo "\n🎉 Test de connexion terminé avec succès !\n";

} catch (PDOException $e) {
    echo "❌ Erreur de connexion : " . $e->getMessage() . "\n";
    echo "Code d'erreur : " . $e->getCode() . "\n\n";
    
    // Suggestions de dépannage
    echo "Suggestions de dépannage :\n";
    echo "1. Vérifiez que les informations de connexion sont correctes\n";
    echo "2. Vérifiez que le service MySQL Aiven est en cours d'exécution\n";
    echo "3. Vérifiez que votre IP est autorisée à se connecter\n";
    echo "4. Vérifiez que PHP a les extensions MySQL activées\n";
    
    exit(1);
} catch (Exception $e) {
    echo "❌ Erreur générale : " . $e->getMessage() . "\n";
    exit(1);
}
