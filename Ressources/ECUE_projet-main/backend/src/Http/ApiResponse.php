<?php

namespace App\Http;

class ApiResponse
{
    public static function success($data = null, int $status = 200): void
    {
        http_response_code($status);
        echo json_encode([
            'success' => true,
            'data' => $data,
            'timestamp' => date('c')
        ]);
        exit;
    }
    
    public static function error(string $message, int $status = 400, array $errors = []): void
    {
        http_response_code($status);
        echo json_encode([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
            'timestamp' => date('c')
        ]);
        exit;
    }
    
    public static function paginated(array $data, int $total, int $page, int $perPage): void
    {
        self::success([
            'items' => $data,
            'pagination' => [
                'total' => $total,
                'page' => $page,
                'per_page' => $perPage,
                'total_pages' => ceil($total / $perPage)
            ]
        ]);
    }

    public static function created($data = null): void
    {
        self::success($data, 201);
    }

    public static function updated($data = null): void
    {
        self::success($data, 200);
    }

    public static function deleted(): void
    {
        self::success(['message' => 'Ressource supprimée avec succès'], 200);
    }

    public static function notFound(string $message = 'Ressource non trouvée'): void
    {
        self::error($message, 404);
    }

    public static function unauthorized(string $message = 'Non autorisé'): void
    {
        self::error($message, 401);
    }

    public static function forbidden(string $message = 'Accès interdit'): void
    {
        self::error($message, 403);
    }

    public static function validation(array $errors): void
    {
        self::error('Erreurs de validation', 422, $errors);
    }
}
