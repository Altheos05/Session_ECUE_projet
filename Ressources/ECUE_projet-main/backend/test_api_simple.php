<?php
// Test simple des endpoints API
echo "=== Test simple des API ===\n\n";

// 1. Test de connexion directe à la base de données
echo "1. Test direct de la base de données:\n";
require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

try {
    $pdo = new PDO(
        "mysql:host={$_ENV['DB_HOST']};dbname={$_ENV['DB_NAME']};charset=utf8mb4",
        $_ENV['DB_USER'],
        $_ENV['DB_PASS']
    );
    echo "   ✓ Connexion à la base de données réussie\n";
    
    // Compter les utilisateurs
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM utilisateurs");
    $result = $stmt->fetch();
    echo "   ✓ Nombre d'utilisateurs: " . $result['count'] . "\n";
    
    // Compter les organismes
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM organismes");
    $result = $stmt->fetch();
    echo "   ✓ Nombre d'organismes: " . $result['count'] . "\n";
    
} catch (Exception $e) {
    echo "   ✗ Erreur: " . $e->getMessage() . "\n";
}

// 2. Test d'authentification
echo "\n2. Test d'authentification:\n";
try {
    // Vérifier qu'un utilisateur admin existe
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $stmt->execute(['admin@ecue.ci']);
    $user = $stmt->fetch();
    
    if ($user) {
        echo "   ✓ Utilisateur admin trouvé\n";
        
        // Vérifier le mot de passe
        if (password_verify('password', $user['mot_de_passe'])) {
            echo "   ✓ Mot de passe valide\n";
        } else {
            echo "   ✗ Mot de passe invalide\n";
            // Afficher le hash pour debug
            echo "   Hash actuel: " . $user['mot_de_passe'] . "\n";
            echo "   Hash attendu pour 'password': " . password_hash('password', PASSWORD_BCRYPT) . "\n";
        }
    } else {
        echo "   ✗ Utilisateur admin non trouvé\n";
    }
} catch (Exception $e) {
    echo "   ✗ Erreur: " . $e->getMessage() . "\n";
}

// 3. Test JWT
echo "\n3. Test JWT Manager:\n";
try {
    require_once __DIR__ . '/src/Auth/JWTManager.php';
    $jwt = new \App\Auth\JWTManager();
    
    // Créer un token de test
    $tokenPair = $jwt->generateTokenPair(['id' => 1, 'email' => 'test@test.com', 'role' => 'admin', 'prenom' => 'Test', 'nom_famille' => 'User']);
    $testToken = $tokenPair['access_token'];
    echo "   ✓ Token généré: " . substr($testToken, 0, 20) . "...\n";
    
    // Décoder le token
    $decoded = $jwt->validateToken($testToken);
    if ($decoded) {
        echo "   ✓ Token valide et décodé\n";
    } else {
        echo "   ✗ Token invalide\n";
    }
} catch (Exception $e) {
    echo "   ✗ Erreur JWT: " . $e->getMessage() . "\n";
}

echo "\n=== Fin des tests ===\n";
