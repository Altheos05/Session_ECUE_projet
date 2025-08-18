<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Env;
use App\Core\Database;
use PDO;
use PDOException;

Env::load();

$config = require __DIR__ . '/../config/database.php';

$dbName = $config['dbname'];
$host = $config['host'];
$user = $config['user'];
$password = $config['password'];

try {
    // Connexion sans spécifier la base de données
    $pdo = new PDO("mysql:host=$host", $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    // Créer la base de données si elle n'existe pas
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
    echo "Base de données '$dbName' créée ou déjà existante.\n";

    // Se connecter à la base de données spécifique
    $pdo = new PDO("mysql:host=$host;dbname=$dbName", $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    // Exécuter le schéma SQL
    $schemaSql = file_get_contents(__DIR__ . '/../db/schema.sql');
    if ($schemaSql === false) {
        throw new Exception("Impossible de lire le fichier db/schema.sql");
    }

    // Exécuter chaque instruction SQL séparément
    $statements = array_filter(array_map('trim', explode(';', $schemaSql)));
    foreach ($statements as $stmt) {
        if (!empty($stmt)) {
            $pdo->exec($stmt);
        }
    }

    echo "Tables créées ou mises à jour dans la base de données '$dbName'.\n";

} catch (PDOException $e) {
    echo "Erreur de base de données : " . $e->getMessage() . "\n";
    exit(1);
} catch (Exception $e) {
    echo "Erreur : " . $e->getMessage() . "\n";
    exit(1);
}