<?php
/**
 * Configuration CORS pour l'API
 * Permet les requêtes cross-origin depuis le frontend
 */

// Headers CORS pour permettre les requêtes depuis le frontend
header('Access-Control-Allow-Origin: http://localhost:5173');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
header('Access-Control-Allow-Credentials: true');

// Gérer les requêtes OPTIONS (preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Headers de réponse JSON
header('Content-Type: application/json; charset=utf-8');
?>
