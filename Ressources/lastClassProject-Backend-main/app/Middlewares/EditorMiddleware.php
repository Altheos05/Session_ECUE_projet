<?php
declare(strict_types=1);

namespace App\Middlewares;

use App\Core\AuthManager;
use App\Core\MiddlewareInterface;

class EditorMiddleware implements MiddlewareInterface
{
    public function handle(): bool
    {
        if (!AuthManager::is('editeur')) {
            header('Content-Type: application/json');
            http_response_code(403);
            echo json_encode(['error' => 'Accès refusé. Rôle éditeur requis.']);
            exit;
        }
    }
}
