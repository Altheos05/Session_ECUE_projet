<?php
declare(strict_types=1);

namespace App\Middlewares;

use App\Core\MiddlewareInterface;
use App\Core\AuthManager;
use App\Core\Response;
use App\Core\AuthException;

class AuthMiddleware implements MiddlewareInterface
{
    public function handle(): bool
    {
        try {
            AuthManager::getAuthenticatedUser(); // Tente de récupérer l'utilisateur, ce qui validera le token
            return true;
        } catch (AuthException $e) {
            Response::error($e->getMessage(), [], 401);
            return false;
        }
    }
}
