<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\MiddlewareInterface;
use App\Core\AuthManager;
use App\Core\Response;

class AdminMiddleware implements MiddlewareInterface
{
    public function handle(): bool
    {
        if (!AuthManager::check()) {
            Response::error("Authentification requise", [], 401);
            return false;
        }
        if (!AuthManager::is(['administrateur', 'municipalite'])) {
            Response::error("Accès non autorisé (Admin ou Municipalité requis)", [], 403);
            return false;
        }
        return true;
    }
}
