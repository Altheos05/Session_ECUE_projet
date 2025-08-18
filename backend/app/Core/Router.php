<?php
namespace App\Core;

use FastRoute\Dispatcher;
use function FastRoute\simpleDispatcher;

class Router
{
    private array $routes = [];

    public function __construct(private readonly Container $container) {}

    public function get(string $uri, array $action, array $middlewares = []): void
    {
        $this->addRoute("GET", $uri, $action, $middlewares);
    }

    public function post(string $uri, array $action, array $middlewares = []): void
    {
        $this->addRoute("POST", $uri, $action, $middlewares);
    }

    public function put(string $uri, array $action, array $middlewares = []): void
    {
        $this->addRoute("PUT", $uri, $action, $middlewares);
    }

    public function delete(string $uri, array $action, array $middlewares = []): void
    {
        $this->addRoute("DELETE", $uri, $action, $middlewares);
    }

    private function addRoute(string $method, string $uri, array $action, array $middlewares = []): void
    {
        $this->routes[] = [$method, $uri, $action, $middlewares];
    }

    /**
     * @throws \Exception
     */
    public function dispatch(): void
    {
        $dispatcher = simpleDispatcher(function(\FastRoute\RouteCollector $r) {
            foreach ($this->routes as $route) {
                // Le handler inclut maintenant le contrôleur, la méthode et les middlewares
                $handler = [$route[2][0], $route[2][1], $route[3] ?? []];
                $r->addRoute($route[0], $route[1], $handler);
            }
        });

        $method = $_SERVER["REQUEST_METHOD"];
        $uri = rtrim(parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH), "/") ?: "/";

        $scriptName = dirname($_SERVER["SCRIPT_NAME"]);
        if ($scriptName !== "/" && strpos($uri, $scriptName) === 0) {
            $uri = substr($uri, strlen($scriptName)) ?: "/";
        }

        $routeInfo = $dispatcher->dispatch($method, $uri);

        switch ($routeInfo[0]) {
            case Dispatcher::NOT_FOUND:
                http_response_code(404);
                header("Content-Type: application/json");
                echo json_encode([
                    "status" => "error",
                    "message" => "Route non trouvée : $uri",
                ]);
                break;
            case Dispatcher::METHOD_NOT_ALLOWED:
                $allowedMethods = $routeInfo[1];
                http_response_code(405);
                header("Content-Type: application/json");
                echo json_encode([
                    "status" => "error",
                    "message" => "Méthode $method non autorisée. Autorisées: " . implode(', ', $allowedMethods),
                ]);
                break;
            case Dispatcher::FOUND:
                // Le handler contient maintenant [controllerClass, methodName, middlewares]
                [$controllerClass, $methodName, $middlewares] = $routeInfo[1];
                $vars = $routeInfo[2];

                // Injecte les paramètres dynamiques dans $_GET pour la compatibilité
                foreach ($vars as $key => $value) {
                    $_GET[$key] = $value;
                }

                // Exécuter les middlewares
                foreach ($middlewares as $middlewareClass) {
                    if (!class_exists($middlewareClass)) {
                        error_log("Middleware non trouvé: " . $middlewareClass);
                        http_response_code(500);
                        header("Content-Type: application/json");
                        echo json_encode([
                            "status" => "error",
                            "message" => "Erreur interne du serveur (middleware invalide)",
                        ]);
                        return;
                    }
                    $middleware = $this->container->get($middlewareClass);
                    if (!method_exists($middleware, 'handle')) {
                        error_log("Méthode handle() manquante dans le middleware: " . $middlewareClass);
                        http_response_code(500);
                        header("Content-Type: application/json");
                        echo json_encode([
                            "status" => "error",
                            "message" => "Erreur interne du serveur (middleware invalide)",
                        ]);
                        return;
                    }
                    // Si le middleware renvoie false ou une réponse d'erreur, arrêter l'exécution
                    if (!$middleware->handle()) {
                        return; // Le middleware a déjà géré la réponse HTTP
                    }
                }

                if (class_exists($controllerClass) && method_exists($controllerClass, $methodName)) {
                    try {
                        $controller = $this->container->get($controllerClass);
                        $controller->$methodName();
                    } catch (\Exception $e) {
                        error_log("Erreur lors de l'exécution: " . $e->getMessage());
                        http_response_code(500);
                        header("Content-Type: application/json");
                        echo json_encode([
                            "status" => "error",
                            "message" => "Erreur interne",
                        ]);
                    }
                } else {
                     error_log("Contrôleur ou méthode non trouvé: $controllerClass::$methodName");
                     http_response_code(500);
                     header("Content-Type: application/json");
                     echo json_encode([
                         "status" => "error",
                         "message" => "Erreur interne du serveur (handler invalide)",
                     ]);
                }
                break;
        }
    }

    public function getRoutesInfo(): array
    {
        $routesInfo = [];
        foreach ($this->routes as $route) {
            $method = $route[0];
            $uri = $route[1];
            [$controllerClass, $methodName] = $route[2];
            $middlewares = $route[3] ?? [];

            $routesInfo[] = [
                'method' => $method,
                'uri' => $uri,
                'handler' => $controllerClass . '@' . $methodName,
                'middlewares' => array_map(fn($m) => (new \ReflectionClass($m))->getShortName(), $middlewares)
            ];
        }
        return $routesInfo;
    }
}
