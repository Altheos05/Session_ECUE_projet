<?php

require_once __DIR__ . '/../config/session.php';

function require_auth(): ?array {
    // Utilise le système de sessions pour valider l'authentification
    startSecureSession();
    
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


function require_role($required_role) {
    $user = require_auth();
    if (!$user || ($user['role'] ?? null) !== $required_role) {
        http_response_code(403);
        echo json_encode(['error' => 'Accès non autorisé. Rôle ' . $required_role . ' requis.']);
        exit();
    }
}

?>
