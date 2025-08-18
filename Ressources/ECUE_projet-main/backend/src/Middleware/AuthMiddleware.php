<?php

namespace App\Middleware;

use App\Auth\JWTManager;
use Exception;
use App\Http\Response;

class AuthMiddleware
{
    private JWTManager $jwtManager;

    public function __construct(JWTManager $jwtManager)
    {
        $this->jwtManager = $jwtManager;
    }

    /**
     * Middleware pour vérifier l'authentification
     */
    public function authenticate(): ?array
    {
        $headers = getallheaders();
        $authorization = $headers['Authorization'] ?? $headers['authorization'] ?? '';

        if (empty($authorization)) {
            $this->sendUnauthorized('Token d\'authentification manquant');
            return null;
        }

        // Vérifier le format "Bearer <token>"
        if (!preg_match('/^Bearer\s+(.+)$/', $authorization, $matches)) {
            $this->sendUnauthorized('Format de token invalide');
            return null;
        }

        $token = $matches[1];

        try {
            $decoded = $this->jwtManager->validateToken($token);
            
            // Vérifier que c'est un token d'accès
            if (($decoded['type'] ?? '') !== 'access') {
                $this->sendUnauthorized('Type de token invalide');
                return null;
            }

            return $decoded;
        } catch (Exception $e) {
            $this->sendUnauthorized($e->getMessage());
            return null;
        }
    }

    /**
     * Middleware pour vérifier les rôles
     */
    public function requireRole(string $requiredRole): bool
    {
        $user = $this->authenticate();
        
        if (!$user) {
            return false;
        }

        $userRole = $user['user']['role'] ?? 'user';
        
        if ($userRole !== $requiredRole && $userRole !== 'admin') {
            $this->sendForbidden('Accès refusé - rôle insuffisant');
            return false;
        }

        return true;
    }

    /**
     * Middleware pour vérifier les permissions
     */
    public function requirePermission(string $permission): bool
    {
        $user = $this->authenticate();
        
        if (!$user) {
            return false;
        }

        $userPermissions = $user['user']['permissions'] ?? [];
        
        if (!in_array($permission, $userPermissions)) {
            $this->sendForbidden('Permission insuffisante');
            return false;
        }

        return true;
    }

    /**
     * Vérifie si l'utilisateur est propriétaire de la ressource
     */
    public function requireOwnership(int $resourceUserId): bool
    {
        $user = $this->authenticate();
        
        if (!$user) {
            return false;
        }

        $currentUserId = $user['user']['id'] ?? null;
        
        if ($currentUserId !== $resourceUserId) {
            $this->sendForbidden('Accès refusé - vous n\'êtes pas propriétaire de cette ressource');
            return false;
        }

        return true;
    }

    /**
     * Envoie une réponse d'erreur 401
     */
    private function sendUnauthorized(string $message): void
    {
        Response::json([
            'error'   => 'Unauthorized',
            'message' => $message,
            'code'    => 'UNAUTHORIZED'
        ], 401);
    }

    /**
     * Envoie une réponse d'erreur 403
     */
    private function sendForbidden(string $message): void
    {
        Response::json([
            'error'   => 'Forbidden',
            'message' => $message,
            'code'    => 'FORBIDDEN'
        ], 403);
    }

    /**
     * Récupère l'utilisateur authentifié
     */
    public function getAuthenticatedUser(): ?array
    {
        return $this->authenticate();
    }

    /**
     * Récupère l'ID de l'utilisateur authentifié
     */
    public function getAuthenticatedUserId(): ?int
    {
        $user = $this->getAuthenticatedUser();
        return $user['user']['id'] ?? null;
    }
} 