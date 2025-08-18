<?php
require 'vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Simuler une requête de login
$_SERVER['REQUEST_METHOD'] = 'POST';
$_SERVER['REQUEST_URI'] = '/api/auth/login';

// Créer le JSON de test
$input = json_encode(['email' => 'admin@ecue.ci', 'mot_de_passe' => 'password']);

// Simuler php://input
$stream = fopen('php://memory', 'r+');
fwrite($stream, $input);
rewind($stream);

try {
    $pdo = new PDO(
        'mysql:host=' . $_ENV['DB_HOST'] . ';dbname=' . $_ENV['DB_NAME'],
        $_ENV['DB_USER'],
        $_ENV['DB_PASS'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    
    // Créer le contrôleur
    $controller = new \App\Controllers\AuthController($pdo);
    
    // Capturer la sortie
    ob_start();
    $controller->login();
    $output = ob_get_clean();
    
    echo "Réponse du login:\n";
    echo $output . "\n";
    
} catch (Exception $e) {
    echo "Erreur: " . $e->getMessage() . "\n";
    echo "Trace:\n" . $e->getTraceAsString() . "\n";
}
