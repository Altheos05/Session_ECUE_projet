<?php
/**
 * Gestion des headers CORS
 * Plateforme Budget Participatif Municipal
 */

require_once 'constants.php';

function configurerCORS() {
    // Vérifier l'origine de la requête
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    
    if (in_array($origin, ORIGINES_AUTORISEES)) {
        header("Access-Control-Allow-Origin: $origin");
    } else {
        header("Access-Control-Allow-Origin: " . ORIGINES_AUTORISEES[0]);
    }
    
    // Headers CORS standard
    header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, Accept, Origin");
    header("Access-Control-Allow-Credentials: true");
    header("Access-Control-Max-Age: 86400"); // 24 heures
    
    // Gérer les requêtes OPTIONS (preflight)
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
}

function configurerHeadersJSON() {
    header('Content-Type: application/json; charset=utf-8');
}

function repondreJSON($data, $code = 200) {
    http_response_code($code);
    configurerHeadersJSON();
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit();
}

function gererErreur($message, $code = 500) {
    repondreJSON([
        'success' => false,
        'message' => $message,
        'timestamp' => date('Y-m-d H:i:s')
    ], $code);
}

function repondreSucces($data = null, $message = 'Opération réussie') {
    $response = [
        'success' => true,
        'message' => $message
    ];
    
    if ($data !== null) {
        $response['data'] = $data;
    }
    
    repondreJSON($response);
}

// Appeler automatiquement la configuration CORS
configurerCORS();
?>
