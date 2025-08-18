<?php

namespace App\Controllers;

use PDO;
use App\Http\ApiResponse;
use App\Auth\JWTManager;

abstract class BaseController
{
    protected PDO $pdo;
    protected ?array $currentUser = null;
    
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Vérifier l'authentification JWT
     */
    protected function requireJWT(array $requiredRoles = []): ?array
    {
        $headers = getallheaders();
        $authorization = $headers['Authorization'] ?? $headers['authorization'] ?? '';

        if (empty($authorization)) {
            error_log('DEBUG: Authorization header absent.');
            ApiResponse::error('Token d\'authentification requis', 401);
            return null;
        }

        if (!preg_match('/^Bearer\s+(.+)$/', $authorization, $matches)) {
            error_log('DEBUG: Incorrect token format in Authorization header.');
            ApiResponse::error('Format de token invalide', 401);
            return null;
        }

        try {
            error_log('DEBUG: Token found, validating...');
            $jwtManager = new JWTManager();
            $decoded = $jwtManager->validateToken($matches[1]);
            $userId = $decoded['user']['id'] ?? null;

            if (!$userId) {
                ApiResponse::error('Token invalide', 401);
                return null;
            }

            // Récupérer l'utilisateur depuis la base de données
            $stmt = $this->pdo->prepare('
                SELECT u.*, o.nom as organisme_nom 
                FROM utilisateurs u 
                LEFT JOIN organismes o ON u.organisme_id = o.id 
                WHERE u.id = ?
            ');
            $stmt->execute([$userId]);
            $user = $stmt->fetch();

            if (!$user) {
                ApiResponse::error('Utilisateur non trouvé', 404);
                return null;
            }

            // Vérifier les rôles si nécessaire
            if (!empty($requiredRoles) && !in_array($user['role'], $requiredRoles)) {
                ApiResponse::forbidden('Droits insuffisants');
                return null;
            }

            $this->currentUser = $user;
            return $user;
        } catch (\Exception $e) {
            ApiResponse::error('Token invalide', 401);
            return null;
        }
    }

    /**
     * Vérifier l'authentification (à adapter pour les sessions)
     */
    protected function requireAuth(array $requiredRoles = []): array
    {
        // TODO: Adapter pour les sessions PHP
        if (!isset($_SESSION)) {
            session_start();
        }

        if (!isset($_SESSION['user_id'])) {
            ApiResponse::unauthorized('Authentification requise');
        }

        $user = $_SESSION['user'] ?? null;
        if (!$user) {
            ApiResponse::unauthorized('Session invalide');
        }

        // Vérifier les rôles si nécessaire
        if (!empty($requiredRoles) && !in_array($user['role'], $requiredRoles)) {
            ApiResponse::forbidden('Droits insuffisants');
        }

        return $user;
    }

    /**
     * Récupérer les données de la requête
     */
    protected function getRequestData(): array
    {
        // Vérifier le Content-Type pour déterminer comment lire les données
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        
        // Pour les requêtes JSON
        if (strpos($contentType, 'application/json') !== false) {
            $input = file_get_contents('php://input');
            return json_decode($input, true) ?? [];
        }
        
        // Pour les requêtes form-data ou x-www-form-urlencoded
        if (!empty($_POST)) {
            return $_POST;
        }
        
        // Par défaut, essayer de lire php://input comme JSON
        $input = file_get_contents('php://input');
        return json_decode($input, true) ?? [];
    }

    /**
     * Valider les données requises
     */
    protected function validateRequired(array $data, array $required): array
    {
        $errors = [];
        
        foreach ($required as $field) {
            if (empty($data[$field])) {
                $errors[$field] = "Le champ '$field' est requis";
            }
        }
        
        return $errors;
    }

    /**
     * Sécuriser une chaîne pour la base de données
     */
    protected function sanitizeString(?string $value): ?string
    {
        return $value !== null ? htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8') : null;
    }

    /**
     * Valider un email
     */
    protected function validateEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Enregistrer une action dans l'historique
     */
    protected function logAction(string $action, ?int $resourceId = null, array $details = []): void
    {
        try {
            $user = $_SESSION['user'] ?? null;
            if (!$user) return;

            $stmt = $this->pdo->prepare("
                INSERT INTO actions_log (user_id, action, resource_id, details, created_at)
                VALUES (?, ?, ?, ?, NOW())
            ");
            
            $stmt->execute([
                $user['id'],
                $action,
                $resourceId,
                json_encode($details)
            ]);
        } catch (\Exception $e) {
            error_log('Erreur log action: ' . $e->getMessage());
        }
    }
}
