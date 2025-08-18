<?php
// Authentication middleware for session-based auth

require_once __DIR__ . '/../config/session.php';

/**
 * Middleware simple pour vérifier l'authentification via sessions
 * Utilisé directement dans les endpoints API
 */
function authenticate_request() {
    // Démarrer la session de manière sécurisée
    startSecureSession();
    
    // Vérifier si la session est valide
    if (!isSessionValid()) {
        http_response_code(401);
        echo json_encode([
            'error' => 'Authentification requise',
            'error_code' => 'AUTH_REQUIRED',
            'message' => 'Votre session a expiré ou est invalide'
        ]);
        exit();
    }
    
    // Mettre à jour l'activité de la session
    updateSessionActivity();
    
    // Retourner les données de l'utilisateur
    return getSessionUser();
}

/**
 * Vérifie si l'utilisateur a un rôle spécifique
 */
function require_role($allowed_roles) {
    $user = authenticate_request();
    
    if (!is_array($allowed_roles)) {
        $allowed_roles = [$allowed_roles];
    }
    
    if (!in_array($user['role'], $allowed_roles)) {
        http_response_code(403);
        echo json_encode([
            'error' => 'Accès refusé',
            'error_code' => 'FORBIDDEN',
            'message' => 'Votre rôle ne vous permet pas d\'accéder à cette ressource'
        ]);
        exit();
    }
    
    return $user;
}

/**
 * Classe AuthMiddleware pour compatibilité avec l'ancien code
 */
if (!class_exists('AuthMiddleware')) {
    class AuthMiddleware {
        public function handle($request, $next) {
            authenticate_request();
            return $next($request);
        }
        
        public function authenticate() {
            return authenticate_request();
        }
    }
}
