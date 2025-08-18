<?php
declare(strict_types=1);

namespace App\Middlewares;

use App\Core\Response;
use App\Core\AuthManager;

class RateLimitMiddleware
{
    private const RATE_LIMIT = 100; // requests per minute
    private const WINDOW_SIZE = 60; // seconds

    public function handle(): bool
    {
        $user = AuthManager::getAuthenticatedUser();
        $identifier = $user ? $user['id'] : $_SERVER['REMOTE_ADDR'];
        
        $key = "rate_limit:$identifier";
        $current = $this->getRequestCount($key);
        
        if ($current >= self::RATE_LIMIT) {
            Response::json([
                'status' => 'error',
                'message' => 'Limite de requêtes dépassée',
                'retry_after' => self::WINDOW_SIZE
            ], 429, [
                'X-RateLimit-Limit' => self::RATE_LIMIT,
                'X-RateLimit-Remaining' => 0,
                'X-RateLimit-Reset' => time() + self::WINDOW_SIZE,
                'Retry-After' => self::WINDOW_SIZE
            ]);
            return false;
        }

        $this->incrementRequestCount($key);
        
        // Ajouter les headers de rate limiting
        header('X-RateLimit-Limit: ' . self::RATE_LIMIT);
        header('X-RateLimit-Remaining: ' . (self::RATE_LIMIT - $current - 1));
        header('X-RateLimit-Reset: ' . (time() + self::WINDOW_SIZE));
        
        return true;
    }

    private function getRequestCount(string $key): int
    {
        // Implémentation simple avec fichiers (à remplacer par Redis en production)
        $file = sys_get_temp_dir() . "/rate_limit_$key.txt";
        
        if (!file_exists($file)) {
            return 0;
        }

        $data = json_decode(file_get_contents($file), true);
        
        if (!$data || $data['expires'] < time()) {
            unlink($file);
            return 0;
        }

        return $data['count'];
    }

    private function incrementRequestCount(string $key): void
    {
        $file = sys_get_temp_dir() . "/rate_limit_$key.txt";
        $current = $this->getRequestCount($key);
        
        $data = [
            'count' => $current + 1,
            'expires' => time() + self::WINDOW_SIZE
        ];

        file_put_contents($file, json_encode($data));
    }
}
