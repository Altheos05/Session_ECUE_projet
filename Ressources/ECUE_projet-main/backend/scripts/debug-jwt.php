<?php
/**
 * Script pour déboguer les tokens JWT
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Auth\JWTManager;

// Charger les variables d'environnement
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

// Créer une instance du JWTManager
$jwtManager = new JWTManager();

// Créer un utilisateur test
$testUser = [
    'id' => 1,
    'email' => 'test@example.com',
    'prenom' => 'Test',
    'nom_famille' => 'User',
    'role' => 'admin'
];

echo "=== Test de génération de JWT ===\n";

// Générer un token d'accès
$accessToken = $jwtManager->generateAccessToken($testUser);
echo "Access Token généré:\n";
echo substr($accessToken, 0, 50) . "...\n\n";

// Valider le token
echo "=== Test de validation du token ===\n";
try {
    $decoded = $jwtManager->validateToken($accessToken);
    echo "Token valide! Données décodées:\n";
    print_r($decoded);
} catch (Exception $e) {
    echo "Erreur de validation: " . $e->getMessage() . "\n";
}

// Tester avec un token invalide
echo "\n=== Test avec token invalide ===\n";
try {
    $decoded = $jwtManager->validateToken('invalid.token.here');
    echo "Token valide (ne devrait pas arriver ici)\n";
} catch (Exception $e) {
    echo "Erreur attendue: " . $e->getMessage() . "\n";
}

// Vérifier la configuration JWT
echo "\n=== Configuration JWT ===\n";
echo "JWT_SECRET défini: " . (empty($_ENV['JWT_SECRET']) ? 'NON' : 'OUI') . "\n";
echo "Longueur du secret: " . strlen($_ENV['JWT_SECRET'] ?? '') . " caractères\n";
