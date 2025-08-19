<?php
declare(strict_types=1);

error_reporting(E_ALL);
ini_set("display_errors", 1);
ini_set("log_errors", 1);
ini_set("error_log", __DIR__ . "/php_errors.log");

// 1. Chargement initial
require_once __DIR__ . "/vendor/autoload.php";

// 2. Configuration sécurité
use App\Core\Env;
Env::load();

// Headers CORS - Support localhost et 127.0.0.1
$allowedOrigins = [
    "http://localhost:5173",
    "http://127.0.0.1:5173",
    "http://localhost:3000",
    "http://127.0.0.1:3000",
    "https://frontend-bay-tau-78.vercel.app"
];
if (isset($_SERVER["HTTP_ORIGIN"]) && in_array($_SERVER["HTTP_ORIGIN"], $allowedOrigins)) {
    header("Access-Control-Allow-Origin: " . $_SERVER["HTTP_ORIGIN"]);
} else {
    header("Access-Control-Allow-Origin: http://localhost:5173");
}
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, Accept, X-Idempotency-Key");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

// 3. Gestion OPTIONS
if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit();
}

// 4. Dépendances
use App\Core\Container;
use App\Core\Database;
use App\Core\Router;
use App\Services\UserService;
use App\Services\MailService;
use App\Controllers\UserController;
use App\Controllers\AuthController;
use App\Services\ProjetService;
use App\Controllers\ProjetController;
use App\Middleware\AuthMiddleware;
use App\Middleware\AdminMiddleware;
use App\Middleware\RateLimitMiddleware;
use App\Middleware\ScopeMiddleware;

// 5. Initialisation du conteneur DI
$container = new Container();

// Configuration PDO
$container->bind(PDO::class, fn() => Database::getConnection());

// Configuration des services
$container->bind(MailService::class, fn() => new MailService());
$container->bind(UserService::class, fn($c) => new UserService($c->get(PDO::class), $c->get(MailService::class)));
$container->bind(ProjetService::class, fn($c) => new ProjetService($c->get(PDO::class)));

// Configuration des contrôleurs
$container->bind(AuthController::class, fn($c) => new AuthController($c->get(UserService::class), $c->get(PDO::class)));
$container->bind(UserController::class, fn($c) => new UserController($c->get(UserService::class)));
$container->bind(ProjetController::class, fn($c) => new ProjetController($c->get(ProjetController::class)));

// Configuration des middlewares
$container->bind(AuthMiddleware::class, fn() => new AuthMiddleware());
$container->bind(AdminMiddleware::class, fn() => new AdminMiddleware());
$container->bind(RateLimitMiddleware::class, fn() => new RateLimitMiddleware());
$container->bind(ScopeMiddleware::class, fn($c) => fn($scope) => new ScopeMiddleware($scope));

// 6. Routing
$router = new Router($container);
require __DIR__ . "/routes/web.php";

// 7. Dispatch
try {
    $router->dispatch();
} catch (Throwable $e) {
    http_response_code(500);
    header("Content-Type: application/json");
    echo json_encode([
        "status" => "error",
        "message" => "Erreur serveur : " . $e->getMessage(),
        "file" => $e->getFile(),
        "line" => $e->getLine(),
    ]);
}
