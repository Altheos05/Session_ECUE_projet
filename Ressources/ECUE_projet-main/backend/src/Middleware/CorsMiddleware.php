<?php

namespace App\Middleware;

class CorsMiddleware
{
    private array $allowedOrigins;
    
    public function __construct()
    {
        $this->allowedOrigins = [
            'http://localhost:3000',
            'http://localhost:3001',
            'http://localhost:3003',
            'http://localhost:5173',
            'http://127.0.0.1:3000',
            'http://127.0.0.1:3001',
            'http://127.0.0.1:3003',
            'http://127.0.0.1:5173'
        ];

        // Ajouter les origines depuis les variables d'environnement
        if (!empty($_ENV['ALLOWED_ORIGINS'])) {
            $envOrigins = explode(',', $_ENV['ALLOWED_ORIGINS']);
            $this->allowedOrigins = array_merge($this->allowedOrigins, $envOrigins);
        }
    }
    
    public function handle(): void
    {
        $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
        
        if (in_array($origin, $this->allowedOrigins) || $this->isDevelopmentOrigin($origin)) {
            header("Access-Control-Allow-Origin: $origin");
        }
        
        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS, PATCH");
        header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, Accept, Origin, Cache-Control");
        header("Access-Control-Allow-Credentials: true");
        header("Access-Control-Max-Age: 86400");
        header("Content-Type: application/json; charset=UTF-8");
        
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit;
        }
    }
    
    private function isDevelopmentOrigin(string $origin): bool
    {
        return preg_match('/^https?:\/\/(localhost|127\.0\.0\.1)(:[0-9]+)?$/', $origin);
    }
}
