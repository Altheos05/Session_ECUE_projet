<?php
require_once __DIR__ . '/backend/vendor/autoload.php';

// Charger les variables d'environnement
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/backend');
$dotenv->load();

echo "Initialisation de la base de données...\n";

try {
    // Connexion à la base de données
    if (!empty($_ENV['DATABASE_URL'])) {
        $pdo = new PDO($_ENV['DATABASE_URL'], null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    } else {
        $host = $_ENV['DB_HOST'] ?? 'localhost';
        $port = $_ENV['DB_PORT'] ?? '3306';
        $dbname = $_ENV['DB_NAME'];
        $username = $_ENV['DB_USER'];
        $password = $_ENV['DB_PASS'];
        
        $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
        $pdo = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    echo "Connexion à la base de données réussie.\n";

    // Lire et exécuter le script SQL
    $sqlScript = file_get_contents(__DIR__ . '/backend/schema.sql');
    
    if ($sqlScript === false) {
        throw new Exception("Impossible de lire le fichier schema.sql");
    }

    // Diviser le script en requêtes individuelles
    $statements = array_filter(
        array_map('trim', explode(';', $sqlScript)),
        function($statement) {
            return !empty($statement) && !preg_match('/^(--|\#)/', $statement);
        }
    );

    $pdo->beginTransaction();

    foreach ($statements as $statement) {
        if (!empty(trim($statement))) {
            echo "Exécution: " . substr($statement, 0, 50) . "...\n";
            $pdo->exec($statement);
        }
    }

    $pdo->commit();
    echo "Base de données initialisée avec succès!\n";

} catch (Exception $e) {
    if (isset($pdo)) {
        $pdo->rollBack();
    }
    echo "Erreur lors de l'initialisation: " . $e->getMessage() . "\n";
    exit(1);
}
?>
