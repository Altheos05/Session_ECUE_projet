<?php
session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/utils/auth.php';
require_once __DIR__ . '/services/ActivityLogger.php';

use Services\ActivityLogger;

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: http://localhost:5173');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Vérifier l'authentification
$user = checkAuth();
if (!$user) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Non authentifié']);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];
$database = new Database();
$db = $database->getConnection();
$activityLogger = new ActivityLogger($db);

try {
    switch ($method) {
        case 'GET':
            // Seuls les admins et instructeurs peuvent voir tout l'historique
            if (!in_array($user['role'], ['admin', 'instructeur'])) {
                // Les autres utilisateurs ne voient que leurs propres activités
                $_GET['user_id'] = $user['id'];
            }
            
            $filters = [];
            if (isset($_GET['user_id'])) $filters['user_id'] = $_GET['user_id'];
            if (isset($_GET['action_type'])) $filters['action_type'] = $_GET['action_type'];
            if (isset($_GET['entity_type'])) $filters['entity_type'] = $_GET['entity_type'];
            if (isset($_GET['entity_id'])) $filters['entity_id'] = $_GET['entity_id'];
            if (isset($_GET['date_from'])) $filters['date_from'] = $_GET['date_from'];
            if (isset($_GET['date_to'])) $filters['date_to'] = $_GET['date_to'];
            if (isset($_GET['search'])) $filters['search'] = $_GET['search'];
            
            $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 50;
            $offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;
            
            $activities = $activityLogger->getActivityLog($filters, $limit, $offset);
            $total = $activityLogger->countActivities($filters);
            
            echo json_encode([
                'success' => true,
                'data' => $activities,
                'total' => $total,
                'limit' => $limit,
                'offset' => $offset
            ]);
            break;
            
        case 'POST':
            // Seul le système peut créer des logs directement
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Action non autorisée']);
            break;
            
        default:
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
            break;
    }
} catch (Exception $e) {
    error_log("Erreur activity-log: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erreur serveur'
    ]);
}
?>
