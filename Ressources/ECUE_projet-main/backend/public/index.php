<?php

header('Access-Control-Allow-Origin: http://localhost:3003');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, Accept, Origin, Cache-Control');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Max-Age: 86400');

require_once __DIR__ . '/../vendor/autoload.php';

use App\Middleware\CorsMiddleware;

// Charger les variables d'environnement
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

// Configuration des erreurs
ini_set('display_errors', $_ENV['APP_DEBUG'] ?? '0');
ini_set('display_startup_errors', $_ENV['APP_DEBUG'] ?? '0');
error_reporting($_ENV['APP_DEBUG'] ?? '0' ? E_ALL : 0);

// Gestion des CORS (le middleware est maintenant redondant pour le test, mais on le garde)
$middleware = new CorsMiddleware();
$middleware->handle();

// Type de contenu par défaut
header('Content-Type: application/json; charset=utf-8');

// Gérer les requêtes OPTIONS (preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Connexion à la base de données
try {
    // Support pour DATABASE_URL (utilisé par certains services comme Railway)
    if (!empty($_ENV['DATABASE_URL'])) {
        $databaseUrl = $_ENV['DATABASE_URL'];
        $pdo = new PDO($databaseUrl, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } else {
        // Configuration traditionnelle avec variables séparées
        $host = $_ENV['DB_HOST'] ?? 'localhost';
        $port = $_ENV['DB_PORT'] ?? '3306';
        $dbname = $_ENV['DB_NAME'];
        $username = $_ENV['DB_USER'];
        $password = $_ENV['DB_PASS'];
        
        $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
        $pdo = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
} catch (PDOException $e) {
    error_log('Erreur de connexion à la base de données: ' . $e->getMessage());
    http_response_code(503);
    echo json_encode([
        'error' => 'Service de base de données indisponible',
        'message' => $_ENV['APP_DEBUG'] ? $e->getMessage() : null
    ]);
    exit();
}

// Router simple
$requestUri = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];

// Supprimer le chemin de base si nécessaire
// Support pour différents préfixes
$basePath = '';

// Pour WAMP sans VirtualHost (/ecue-backend/api/...)
if (strpos($requestUri, '/ecue-backend/api/') === 0) {
    $requestUri = substr($requestUri, strlen('/ecue-backend/api'));
}
// Pour WAMP sans VirtualHost (/ecue-backend/...)
elseif (strpos($requestUri, '/ecue-backend/') === 0) {
    $requestUri = substr($requestUri, strlen('/ecue-backend'));
}
// Pour l'accès direct avec /api/...
elseif (strpos($requestUri, '/api/') === 0) {
    $requestUri = substr($requestUri, 4); // Remove /api prefix
}

// Nettoyer l'URI
$requestUri = parse_url($requestUri, PHP_URL_PATH);
$requestUri = '/' . trim($requestUri, '/'); // Assurer un slash de début

// Log pour debug (à supprimer en production)
error_log("Request: $requestMethod $requestUri");

// Routes
$routes = [
    // Authentification
    'POST /auth/register' => ['App\Controllers\AuthController', 'register'],
    'POST /auth/login' => ['App\Controllers\AuthController', 'login'],
    'POST /auth/refresh' => ['App\Controllers\AuthController', 'refresh'],
    'POST /auth/logout' => ['App\Controllers\AuthController', 'logout'],
    'GET /auth/me' => ['App\Controllers\AuthController', 'me'],
    
    // Organismes
    'GET /organismes' => ['App\Controllers\OrganismeController', 'index'],
    'GET /organismes/list' => ['App\Controllers\OrganismeController', 'index'], // Alias pour compatibilité
    'POST /organismes' => ['App\Controllers\OrganismeController', 'store'],
    'GET /organismes/{id}' => ['App\Controllers\OrganismeController', 'show'],
    'PUT /organismes/{id}' => ['App\Controllers\OrganismeController', 'update'],
    'DELETE /organismes/{id}' => ['App\Controllers\OrganismeController', 'destroy'],
    
    // Demandes
    'GET /demandes' => ['App\Controllers\DemandeController', 'index'],
    'GET /demandes/stats' => ['App\Controllers\DemandeController', 'getDashboardStats'],
    'POST /demandes' => ['App\Controllers\DemandeController', 'store'],
    'GET /demandes/{id}' => ['App\Controllers\DemandeController', 'show'],
    'PUT /demandes/{id}' => ['App\Controllers\DemandeController', 'update'],
    'DELETE /demandes/{id}' => ['App\Controllers\DemandeController', 'destroy'],
    'POST /demandes/{id}/status' => ['App\Controllers\DemandeController', 'updateStatus'],
    'POST /demandes/{id}/evaluate' => ['App\Controllers\DemandeController', 'evaluate'],
    'GET /demandes/{id}/attachments' => ['App\Controllers\DemandeController', 'getAttachments'],
    'GET /demandes/{id}/pdf' => ['App\Controllers\DemandeController', 'getPdf'],
    'GET /demandes/{id}/versions' => ['App\Controllers\DemandeController', 'getVersions'],
    
    // Dashboard
    'GET /dashboard/stats' => ['App\Controllers\DashboardController', 'getStats'],
    'GET /dashboard/operations-history' => ['App\Controllers\DashboardController', 'getOperationsHistory'],
    
    // Utilisateurs
    'GET /users' => ['App\Controllers\UserController', 'index'],
    'POST /users' => ['App\Controllers\UserController', 'store'],
    'GET /users/{id}' => ['App\Controllers\UserController', 'show'],
    'PUT /users/{id}' => ['App\Controllers\UserController', 'update'],
    'DELETE /users/{id}' => ['App\Controllers\UserController', 'destroy'],
    'POST /users/{id}/toggle-status' => ['App\Controllers\UserController', 'toggleStatus'],
    'POST /users/check-email' => ['App\Controllers\UserController', 'checkEmail'],
    'GET /users/operations-history' => ['App\Controllers\UserController', 'getOperationsHistory'],
    
    // Business Rules
    'GET /business-rules' => ['App\Controllers\BusinessRuleController', 'index'],
    'POST /business-rules' => ['App\Controllers\BusinessRuleController', 'store'],
    'GET /business-rules/{id}' => ['App\Controllers\BusinessRuleController', 'show'],
    'PUT /business-rules/{id}' => ['App\Controllers\BusinessRuleController', 'update'],
    'DELETE /business-rules/{id}' => ['App\Controllers\BusinessRuleController', 'destroy'],
    'POST /business-rules/{id}/test' => ['App\Controllers\BusinessRuleController', 'testRule'],
    'POST /business-rules/{id}/toggle' => ['App\Controllers\BusinessRuleController', 'toggleStatus'],

    // Statistiques
    'GET /stats' => ['App\Controllers\StatsController', 'index'],
    'GET /stats/demandes' => ['App\Controllers\StatsController', 'demandes'],
    'GET /stats/organismes' => ['App\Controllers\StatsController', 'organismes'],
    
    // Notifications
    'GET /notifications' => ['App\Controllers\NotificationController', 'index'],
    'POST /notifications/{id}/read' => ['App\Controllers\NotificationController', 'markAsRead'],
    
    // Activity Log
    'GET /activity-log' => ['App\Controllers\ActivityLogController', 'index'],
];

// Trouver la route correspondante
$matchedRoute = null;
$params = [];

foreach ($routes as $route => $handler) {
    [$method, $path] = explode(' ', $route, 2);
    
    if ($method !== $requestMethod) {
        continue;
    }
    
    // Convertir les paramètres {id} en regex
    $pattern = preg_replace('/\{([^}]+)\}/', '([^/]+)', $path);
    $pattern = '#^' . $pattern . '$#';
    
    if (preg_match($pattern, $requestUri, $matches)) {
        $matchedRoute = $handler;
        
        // Extraire les paramètres
        preg_match_all('/\{([^}]+)\}/', $path, $paramNames);
        for ($i = 1; $i < count($matches); $i++) {
            $params[$paramNames[1][$i - 1]] = $matches[$i];
        }
        break;
    }
}

// Gérer la route trouvée
if ($matchedRoute) {
    try {
        [$controllerClass, $method] = $matchedRoute;
        
        // Créer l'instance du contrôleur
        $controller = new $controllerClass($pdo);
        
        // Appeler la méthode avec les paramètres
        if (!empty($params)) {
            $controller->$method($params);
        } else {
            $controller->$method();
        }
        
    } catch (Exception $e) {
        error_log('Erreur API: ' . $e->getMessage());
        http_response_code(500);
        echo json_encode([
            'error' => 'Erreur interne du serveur',
            'message' => $_ENV['APP_DEBUG'] ? $e->getMessage() : null
        ]);
    }
} else {
    // Route non trouvée
    http_response_code(404);
    echo json_encode([
        'error' => 'Route non trouvée',
        'path' => $requestUri,
        'method' => $requestMethod
    ]);
} 