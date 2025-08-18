<?php
declare(strict_types=1);

namespace App\Middlewares;

use App\Core\Response;
use App\Core\OAuth2Manager;

class ScopeMiddleware
{
    private string $requiredScope;

    public function __construct(string $requiredScope)
    {
        $this->requiredScope = $requiredScope;
    }

    public function handle(): bool
    {
        $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        
        if (!str_starts_with($authHeader, 'Bearer ')) {
            Response::json([
                'status' => 'error',
                'message' => 'Token d\'accès requis'
            ], 401);
            return false;
        }

        $token = substr($authHeader, 7);
        $tokenData = OAuth2Manager::validateToken($token);

        if (!$tokenData) {
            Response::json([
                'status' => 'error',
                'message' => 'Token invalide ou expiré'
            ], 401);
            return false;
        }

        if (!OAuth2Manager::hasScope($tokenData, $this->requiredScope)) {
            Response::json([
                'status' => 'error',
                'message' => "Scope requis: {$this->requiredScope}",
                'required_scope' => $this->requiredScope
            ], 403);
            return false;
        }

        return true;
    }
}
