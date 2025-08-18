<?php
namespace App\Controllers;

use PDO;
use Services\ActivityLogger;
use App\Http\ApiResponse;

class ActivityLogController extends BaseController
{
    private $activityLogger;
    
    public function __construct($db)
    {
        parent::__construct($db);
        require_once __DIR__ . '/../../api/services/ActivityLogger.php';
        $this->activityLogger = new ActivityLogger($db);
    }
    
    /**
     * Récupérer l'historique des activités
     */
    public function index()
    {
        try {
            // Vérifier l'authentification JWT
            $user = $this->requireJWT();
            if (!$user) {
                return; // requireJWT a déjà envoyé la réponse d'erreur
            }
            
            // Récupérer les paramètres de filtrage
            $filters = [];
            $limit = $_GET['limit'] ?? 50;
            $offset = $_GET['offset'] ?? 0;
            
            // Filtrer par utilisateur (admin/instructeur voient tout, autres voient uniquement leurs activités)
            if (!in_array($user['role'], ['admin', 'instructeur'])) {
                $filters['user_id'] = $user['id'];
            }
            
            // Autres filtres optionnels
            if (isset($_GET['user_id']) && in_array($user['role'], ['admin', 'instructeur'])) {
                $filters['user_id'] = $_GET['user_id'];
            }
            if (isset($_GET['action_type'])) {
                $filters['action_type'] = $_GET['action_type'];
            }
            if (isset($_GET['entity_type'])) {
                $filters['entity_type'] = $_GET['entity_type'];
            }
            if (isset($_GET['entity_id'])) {
                $filters['entity_id'] = $_GET['entity_id'];
            }
            if (isset($_GET['date_from'])) {
                $filters['date_from'] = $_GET['date_from'];
            }
            if (isset($_GET['date_to'])) {
                $filters['date_to'] = $_GET['date_to'];
            }
            if (isset($_GET['search'])) {
                $filters['search'] = $_GET['search'];
            }
            
            // Récupérer les activités
            $activities = $this->activityLogger->getActivityLog($filters, $limit, $offset);
            
            // Compter le total pour la pagination
            $total = $this->activityLogger->countActivities($filters);
            
            ApiResponse::success($activities);
            
        } catch (\Exception $e) {
            error_log('Erreur ActivityLogController: ' . $e->getMessage());
            ApiResponse::error('Erreur lors de la récupération de l\'historique', 500);
        }
    }
}
?>
