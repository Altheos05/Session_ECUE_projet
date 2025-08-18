<?php
/**
 * Router for PHP Development Server
 * Handles API routing and CORS
 */

// Enable error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get the requested URI
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Handle API routes
if (strpos($uri, '/api/') === 0) {
    // Remove /api/ prefix and route to appropriate file
    $apiPath = substr($uri, 5); // Remove '/api/'
    
    // Map API endpoints to files
    $routes = [
        'statistiques.php' => 'api/statistiques.php',
        'projets.php' => 'api/projets.php',
        'notifications.php' => 'api/notifications.php',
        'utilisateurs.php' => 'api/utilisateurs.php',
        'votes.php' => 'api/votes.php',
        'commentaires.php' => 'api/commentaires.php',
        'simulation.php' => 'api/simulation.php',
        'documents.php' => 'api/documents.php'
    ];
    
    if (isset($routes[$apiPath]) && file_exists($routes[$apiPath])) {
        require $routes[$apiPath];
        return true;
    } else {
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'API endpoint not found']);
        return true;
    }
}

// For non-API requests, return false to let PHP serve static files
return false;
?>
