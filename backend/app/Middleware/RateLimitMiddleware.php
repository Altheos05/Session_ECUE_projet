<?php
namespace App\Middleware;

use App\Core\Database;
use PDO;

class RateLimitMiddleware
{
    private PDO $pdo;
    private int $maxRequests = 100; // 100 requêtes par minute
    private int $windowMinutes = 1;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function handle(): bool
    {
        $identifier = $this->getIdentifier();
        
        // Nettoyer les anciens enregistrements
        $this->cleanup();
        
        // Vérifier le rate limit
        if (!$this->checkRateLimit($identifier)) {
            http_response_code(429);
            header('Content-Type: application/json');
            header('X-RateLimit-Limit: ' . $this->maxRequests);
            header('X-RateLimit-Remaining: 0');
            header('X-RateLimit-Reset: ' . (time() + ($this->windowMinutes * 60)));
            
            echo json_encode([
                'error' => 'rate_limit_exceeded',
                'message' => 'Trop de requêtes. Limite: ' . $this->maxRequests . ' par minute.',
                'retry_after' => $this->windowMinutes * 60
            ]);
            
            return false;
        }
        
        return true;
    }
    
    private function getIdentifier(): string
    {
        // Utiliser l'IP + User-Agent pour identifier l'utilisateur
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
        
        return hash('sha256', $ip . '|' . $userAgent);
    }
    
    private function checkRateLimit(string $identifier): bool
    {
        $windowStart = date('Y-m-d H:i:s', time() - ($this->windowMinutes * 60));
        
        try {
            // Compter les requêtes dans la fenêtre de temps
            $stmt = $this->pdo->prepare("
                SELECT request_count 
                FROM rate_limits 
                WHERE identifier = ? AND window_start > ?
            ");
            $stmt->execute([$identifier, $windowStart]);
            $result = $stmt->fetch();
            
            if ($result && $result['request_count'] >= $this->maxRequests) {
                return false;
            }
            
            // Incrémenter ou créer l'enregistrement
            $this->pdo->prepare("
                INSERT INTO rate_limits (identifier, request_count, window_start, expires_at)
                VALUES (?, 1, NOW(), DATE_ADD(NOW(), INTERVAL ? MINUTE))
                ON DUPLICATE KEY UPDATE 
                    request_count = request_count + 1,
                    expires_at = DATE_ADD(NOW(), INTERVAL ? MINUTE)
            ")->execute([$identifier, $this->windowMinutes, $this->windowMinutes]);
            
            return true;
            
        } catch (\Exception $e) {
            // En cas d'erreur DB, autoriser la requête
            error_log("Rate limit error: " . $e->getMessage());
            return true;
        }
    }
    
    private function cleanup(): void
    {
        try {
            $this->pdo->exec("DELETE FROM rate_limits WHERE expires_at < NOW()");
        } catch (\Exception $e) {
            error_log("Rate limit cleanup error: " . $e->getMessage());
        }
    }
}
