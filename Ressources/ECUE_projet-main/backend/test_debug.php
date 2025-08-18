<?php
// Démarrer la session en premier pour éviter les warnings
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "=== Test de débogage du projet ECUE ===\n\n";

// 1. Test de l'autoloader
echo "1. Test de l'autoloader Composer:\n";
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
    echo "✓ Autoloader chargé\n";
} else {
    echo "✗ Autoloader introuvable!\n";
    exit(1);
}

// 2. Test des variables d'environnement
echo "\n2. Test des variables d'environnement:\n";
try {
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
    $dotenv->load();
    echo "✓ Variables d'environnement chargées\n";
    
    $requiredEnvVars = ['DB_HOST', 'DB_NAME', 'DB_USER', 'JWT_SECRET'];
    foreach ($requiredEnvVars as $var) {
        if (empty($_ENV[$var])) {
            echo "✗ Variable manquante: $var\n";
        } else {
            echo "✓ $var défini\n";
        }
    }
} catch (Exception $e) {
    echo "✗ Erreur lors du chargement du .env: " . $e->getMessage() . "\n";
}

// 3. Test de connexion à la base de données
echo "\n3. Test de connexion à la base de données:\n";
try {
    $host = $_ENV['DB_HOST'] ?? 'localhost';
    $port = $_ENV['DB_PORT'] ?? '3306';
    $dbname = $_ENV['DB_NAME'] ?? '';
    $username = $_ENV['DB_USER'] ?? '';
    $password = $_ENV['DB_PASS'] ?? '';
    
    echo "Connexion à: mysql:host=$host;port=$port;dbname=$dbname\n";
    
    $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    
    echo "✓ Connexion réussie\n";
    
    // Vérifier les tables
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "Tables trouvées: " . count($tables) . "\n";
    
    $requiredTables = ['utilisateurs', 'organismes', 'demandes', 'regles_metier'];
    foreach ($requiredTables as $table) {
        if (in_array($table, $tables)) {
            echo "✓ Table '$table' existe\n";
        } else {
            echo "✗ Table '$table' manquante\n";
        }
    }
    
} catch (PDOException $e) {
    echo "✗ Erreur de connexion: " . $e->getMessage() . "\n";
}

// 4. Test des sessions:
echo "\n4. Test des sessions:\n";
if (session_status() === PHP_SESSION_ACTIVE) {
    echo "✓ Sessions actives\n";
    echo "  Session ID: " . session_id() . "\n";
} else {
    echo "✗ Sessions non actives\n";
}

// 5. Test des contrôleurs
echo "\n5. Test des contrôleurs:\n";
$controllers = [
    'App\Controllers\AuthController',
    'App\Controllers\DemandeController',
    'App\Controllers\OrganismeController',
    'App\Controllers\UserController'
];

foreach ($controllers as $controller) {
    if (class_exists($controller)) {
        echo "✓ $controller existe\n";
    } else {
        echo "✗ $controller introuvable\n";
    }
}

// 6. Test du JWT Manager
echo "\n6. Test du JWT Manager:\n";
if (class_exists('App\Auth\JWTManager')) {
    echo "✓ JWTManager existe\n";
    try {
        $jwtManager = new App\Auth\JWTManager();
        echo "✓ JWTManager instancié\n";
    } catch (Exception $e) {
        echo "✗ Erreur JWTManager: " . $e->getMessage() . "\n";
    }
} else {
    echo "✗ JWTManager introuvable\n";
}

// 7. Test CORS
echo "\n7. Test CORS Middleware:\n";
if (class_exists('App\Middleware\CorsMiddleware')) {
    echo "✓ CorsMiddleware existe\n";
} else {
    echo "✗ CorsMiddleware introuvable\n";
}

echo "\n=== Fin des tests ===\n";
