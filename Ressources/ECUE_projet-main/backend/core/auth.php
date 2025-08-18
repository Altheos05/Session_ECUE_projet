<?php

// Inclure la configuration des sessions
require_once __DIR__ . '/../config/session.php';

// Matrice des permissions [rôle => [actions autorisées]]
const PERMISSIONS = [
    'demandeur' => ['read_own', 'create', 'update_own', 'read_self_org'],
    'instructeur' => ['read_all', 'update_status', 'read_self_org'],
    'commission' => ['read_all', 'update_status'],
    'admin' => ['read_all', 'create', 'update_status', 'manage_users', 'manage_orgs']
];

/**
 * Vérifie si l'utilisateur est authentifié
 */
function require_auth() {
    // Démarrer la session de manière sécurisée
    startSecureSession();
    
    // Vérifier si la session est valide
    if (!isSessionValid()) {
        http_response_code(401); // Non autorisé
        echo json_encode([
            'error' => 'Authentification requise',
            'error_code' => 'AUTH_REQUIRED',
            'message' => 'Vous devez être connecté pour accéder à cette ressource'
        ]);
        exit();
    }
    
    // Mettre à jour l'activité de la session
    updateSessionActivity();
}

/**
 * Vérifie si l'utilisateur a la permission d'effectuer une action
 */
function check_permission($action) {
    require_auth(); // S'assurer que l'utilisateur est connecté

    $role = $_SESSION['user_role'] ?? 'guest';

    if (!isset(PERMISSIONS[$role]) || !in_array($action, PERMISSIONS[$role])) {
        http_response_code(403); // Interdit
        echo json_encode([
            'error' => 'Action non autorisée',
            'error_code' => 'FORBIDDEN',
            'message' => "Votre rôle ($role) ne vous permet pas d'effectuer cette action"
        ]);
        exit();
    }
}

/**
 * Vérifie si l'utilisateur peut accéder à une ressource spécifique
 */
function can_access_resource($resource_type, $resource_id, $owner_id = null) {
    require_auth();
    
    $user_id = $_SESSION['user_id'];
    $user_role = $_SESSION['user_role'];
    
    // Les admins peuvent tout voir
    if ($user_role === 'admin') {
        return true;
    }
    
    // Pour les demandes
    if ($resource_type === 'demande') {
        // Les instructeurs et commission peuvent voir toutes les demandes
        if (in_array($user_role, ['instructeur', 'commission'])) {
            return true;
        }
        
        // Les demandeurs ne peuvent voir que leurs propres demandes
        if ($user_role === 'demandeur' && $owner_id === $user_id) {
            return true;
        }
    }
    
    // Pour les organismes
    if ($resource_type === 'organisme') {
        // Tout le monde peut voir son propre organisme
        if ($resource_id === $_SESSION['user_organisme_id']) {
            return true;
        }
    }
    
    return false;
}

/**
 * Récupère l'utilisateur actuel depuis la session
 */
function get_current_user() {
    startSecureSession();
    return getSessionUser();
}

/**
 * Vérifie si l'utilisateur actuel est un admin
 */
function is_admin() {
    $user = get_current_user();
    return $user && $user['role'] === 'admin';
}

/**
 * Vérifie si l'utilisateur actuel peut modifier une ressource
 */
function can_modify($resource_type, $resource_id, $owner_id = null) {
    require_auth();
    
    $user_id = $_SESSION['user_id'];
    $user_role = $_SESSION['user_role'];
    
    // Les admins peuvent tout modifier
    if ($user_role === 'admin') {
        return true;
    }
    
    // Pour les demandes
    if ($resource_type === 'demande') {
        // Les demandeurs peuvent modifier leurs propres demandes en brouillon
        if ($user_role === 'demandeur' && $owner_id === $user_id) {
            return true;
        }
        
        // Les instructeurs peuvent modifier le statut
        if ($user_role === 'instructeur') {
            return true;
        }
    }
    
    return false;
}
