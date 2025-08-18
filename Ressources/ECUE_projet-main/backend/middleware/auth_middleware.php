<?php

require_once __DIR__ . '/../src/Auth/JWTManager.php';
require_once __DIR__ . '/../src/Middleware/AuthMiddleware.php';

use App\Auth\JWTManager;
use App\Middleware\AuthMiddleware;

/**
 * Fonction globale pour la compatibilité avec les anciens scripts.
 * Elle instancie et utilise le nouveau middleware d'authentification JWT.
 *
 * @return array|null Les données de l'utilisateur décodées du token, ou null si l'authentification échoue.
 */
function require_auth(): ?array
{
    // Assurer que les variables d'environnement sont chargées
    if (file_exists(__DIR__ . '/../config/env.php')) {
        require_once __DIR__ . '/../config/env.php';
        loadEnv(__DIR__ . '/../.env');
    }

    $jwtManager = new JWTManager();
    $authMiddleware = new AuthMiddleware($jwtManager);

    $userPayload = $authMiddleware->authenticate();

    if (!$userPayload) {
        // Le middleware envoie déjà la réponse d'erreur et quitte, 
        // mais nous nous assurons que le script s'arrête ici.
        exit();
    }

    return $userPayload['user'];
}
