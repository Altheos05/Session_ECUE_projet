<?php
declare(strict_types=1);

require_once __DIR__ . '/app/Core/Database.php';
require_once __DIR__ . '/app/Core/Env.php';

use App\Core\Database;
use App\Core\Env;


// Charger les variables d'environnement
Env::load();

try {
    $pdo = Database::getConnection();
    echo "Connexion à la base de données réussie !\n";
    // Vous pouvez ajouter une petite requête de test ici si vous voulez
    // $stmt = $pdo->query("SELECT 1");
    // $result = $stmt->fetchColumn();
    // echo "Résultat de la requête de test : " . $result . "\n";
} catch (Exception $e) {
    echo "Échec de la connexion à la base de données : " . $e->getMessage() . "\n";
}

