<?php
declare(strict_types=1);

namespace App\Middlewares;

use App\Core\AuthManager;
use App\Core\MiddlewareInterface;

class EvaluatorMiddleware implements MiddlewareInterface
{
    public function handle(): bool
    {
        if (!AuthManager::is('evaluateur')) {
            header('Content-Type: application/json');
            http_response_code(403);
            echo json_encode(['error' => 'Accès refusé. Rôle évaluateur requis.']);
            exit;
        }
        return true;
    }
}
