<?php

namespace App\Utils;

class Response
{
    /**
     * Envoyer une réponse de succès
     */
    public static function success(array $data = [], int $status = 200): void
    {
        http_response_code($status);
        echo json_encode([
            'success' => true,
            'data' => $data,
            'timestamp' => date('c')
        ]);
    }

    /**
     * Envoyer une réponse d'erreur
     */
    public static function error(string $message, int $status = 400, string $code = null): void
    {
        http_response_code($status);
        echo json_encode([
            'success' => false,
            'error' => [
                'message' => $message,
                'code' => $code,
                'status' => $status
            ],
            'timestamp' => date('c')
        ]);
    }

    /**
     * Envoyer une réponse de validation
     */
    public static function validationError(array $errors): void
    {
        http_response_code(422);
        echo json_encode([
            'success' => false,
            'error' => [
                'message' => 'Erreurs de validation',
                'code' => 'VALIDATION_ERROR',
                'status' => 422,
                'details' => $errors
            ],
            'timestamp' => date('c')
        ]);
    }

    /**
     * Envoyer une réponse de succès avec pagination
     */
    public static function paginated(array $data, int $total, int $page, int $perPage): void
    {
        $totalPages = ceil($total / $perPage);
        
        self::success([
            'data' => $data,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'total_pages' => $totalPages,
                'has_next' => $page < $totalPages,
                'has_prev' => $page > 1
            ]
        ]);
    }

    /**
     * Envoyer une réponse de création
     */
    public static function created(array $data = []): void
    {
        self::success($data, 201);
    }

    /**
     * Envoyer une réponse de suppression
     */
    public static function deleted(): void
    {
        self::success(['message' => 'Ressource supprimée avec succès'], 200);
    }

    /**
     * Envoyer une réponse de mise à jour
     */
    public static function updated(array $data = []): void
    {
        self::success($data, 200);
    }

    /**
     * Envoyer une réponse de succès sans contenu
     */
    public static function noContent(): void
    {
        http_response_code(204);
    }

    /**
     * Envoyer une réponse de succès avec message
     */
    public static function message(string $message, array $data = []): void
    {
        self::success(array_merge(['message' => $message], $data));
    }
} 