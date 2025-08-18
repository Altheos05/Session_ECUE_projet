<?php
namespace Services;

use PDO;
use Exception;

class ActivityLogger {
    private $db;
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    /**
     * Enregistre une activité dans l'historique
     */
    public function log($params) {
        try {
            $userId = $params['user_id'] ?? $_SESSION['user_id'] ?? 0;
            $user = $this->getUserInfo($userId);
            
            $sql = "INSERT INTO activity_log (
                        user_id, user_prenom, user_nom, user_role,
                        action_type, entity_type, entity_id, entity_name,
                        description, old_values, new_values,
                        ip_address, user_agent
                    ) VALUES (
                        :user_id, :user_prenom, :user_nom, :user_role,
                        :action_type, :entity_type, :entity_id, :entity_name,
                        :description, :old_values, :new_values,
                        :ip_address, :user_agent
                    )";
            
            $stmt = $this->db->prepare($sql);
            
            $oldValues = isset($params['old_values']) ? json_encode($params['old_values']) : null;
            $newValues = isset($params['new_values']) ? json_encode($params['new_values']) : null;
            
            $stmt->execute([
                'user_id' => $userId,
                'user_prenom' => $user['prenom'] ?? 'System',
                'user_nom' => $user['nom_famille'] ?? 'Auto',
                'user_role' => $user['role'] ?? 'system',
                'action_type' => $params['action_type'],
                'entity_type' => $params['entity_type'],
                'entity_id' => $params['entity_id'] ?? null,
                'entity_name' => $params['entity_name'] ?? null,
                'description' => $params['description'],
                'old_values' => $oldValues,
                'new_values' => $newValues,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
            ]);
            
            return true;
        } catch (Exception $e) {
            error_log("Erreur ActivityLogger: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Log de création d'entité
     */
    public function logCreate($entityType, $entityId, $entityName, $description, $newValues = null) {
        return $this->log([
            'action_type' => 'CREATE',
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'entity_name' => $entityName,
            'description' => $description,
            'new_values' => $newValues
        ]);
    }
    
    /**
     * Log de modification d'entité
     */
    public function logUpdate($entityType, $entityId, $entityName, $description, $oldValues = null, $newValues = null) {
        return $this->log([
            'action_type' => 'UPDATE',
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'entity_name' => $entityName,
            'description' => $description,
            'old_values' => $oldValues,
            'new_values' => $newValues
        ]);
    }
    
    /**
     * Log de suppression d'entité
     */
    public function logDelete($entityType, $entityId, $entityName, $description, $oldValues = null) {
        return $this->log([
            'action_type' => 'DELETE',
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'entity_name' => $entityName,
            'description' => $description,
            'old_values' => $oldValues
        ]);
    }
    
    /**
     * Log de changement de statut
     */
    public function logStatusChange($entityType, $entityId, $entityName, $oldStatus, $newStatus, $description) {
        return $this->log([
            'action_type' => 'STATUS_CHANGE',
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'entity_name' => $entityName,
            'description' => $description,
            'old_values' => ['status' => $oldStatus],
            'new_values' => ['status' => $newStatus]
        ]);
    }
    
    /**
     * Log de connexion
     */
    public function logLogin($userId) {
        $user = $this->getUserInfo($userId);
        return $this->log([
            'user_id' => $userId,
            'action_type' => 'LOGIN',
            'entity_type' => 'session',
            'description' => "Connexion de {$user['prenom']} {$user['nom_famille']} ({$user['role']})"
        ]);
    }
    
    /**
     * Log de déconnexion
     */
    public function logLogout($userId) {
        $user = $this->getUserInfo($userId);
        return $this->log([
            'user_id' => $userId,
            'action_type' => 'LOGOUT',
            'entity_type' => 'session',
            'description' => "Déconnexion de {$user['prenom']} {$user['nom_famille']} ({$user['role']})"
        ]);
    }
    
    /**
     * Récupère les informations de l'utilisateur
     */
    private function getUserInfo($userId) {
        try {
            $stmt = $this->db->prepare("SELECT id, prenom, nom_famille, role FROM utilisateurs WHERE id = ?");
            $stmt->execute([$userId]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
        } catch (Exception $e) {
            return [];
        }
    }
    
    /**
     * Récupère l'historique des activités avec filtres
     */
    public function getActivityLog($filters = [], $limit = 50, $offset = 0) {
        try {
            $sql = "SELECT * FROM activity_log WHERE 1=1";
            $params = [];
            
            if (!empty($filters['user_id'])) {
                $sql .= " AND user_id = :user_id";
                $params['user_id'] = $filters['user_id'];
            }
            
            if (!empty($filters['action_type'])) {
                $sql .= " AND action_type = :action_type";
                $params['action_type'] = $filters['action_type'];
            }
            
            if (!empty($filters['entity_type'])) {
                $sql .= " AND entity_type = :entity_type";
                $params['entity_type'] = $filters['entity_type'];
            }
            
            if (!empty($filters['entity_id'])) {
                $sql .= " AND entity_id = :entity_id";
                $params['entity_id'] = $filters['entity_id'];
            }
            
            if (!empty($filters['date_from'])) {
                $sql .= " AND created_at >= :date_from";
                $params['date_from'] = $filters['date_from'];
            }
            
            if (!empty($filters['date_to'])) {
                $sql .= " AND created_at <= :date_to";
                $params['date_to'] = $filters['date_to'];
            }
            
            if (!empty($filters['search'])) {
                $sql .= " AND (description LIKE :search OR entity_name LIKE :search2)";
                $params['search'] = '%' . $filters['search'] . '%';
                $params['search2'] = '%' . $filters['search'] . '%';
            }
            
            $sql .= " ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
            
            $stmt = $this->db->prepare($sql);
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue('offset', $offset, PDO::PARAM_INT);
            
            $stmt->execute();
            
            $activities = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Décoder les JSON values
            foreach ($activities as &$activity) {
                if ($activity['old_values']) {
                    $activity['old_values'] = json_decode($activity['old_values'], true);
                }
                if ($activity['new_values']) {
                    $activity['new_values'] = json_decode($activity['new_values'], true);
                }
            }
            
            return $activities;
            
        } catch (Exception $e) {
            error_log("Erreur getActivityLog: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Compte le nombre total d'activités
     */
    public function countActivities($filters = []) {
        try {
            $sql = "SELECT COUNT(*) as total FROM activity_log WHERE 1=1";
            $params = [];
            
            if (!empty($filters['user_id'])) {
                $sql .= " AND user_id = :user_id";
                $params['user_id'] = $filters['user_id'];
            }
            
            if (!empty($filters['action_type'])) {
                $sql .= " AND action_type = :action_type";
                $params['action_type'] = $filters['action_type'];
            }
            
            if (!empty($filters['entity_type'])) {
                $sql .= " AND entity_type = :entity_type";
                $params['entity_type'] = $filters['entity_type'];
            }
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['total'] ?? 0;
            
        } catch (Exception $e) {
            error_log("Erreur countActivities: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Nettoie les anciennes activités (plus de X jours)
     */
    public function cleanOldActivities($days = 90) {
        try {
            $sql = "DELETE FROM activity_log WHERE created_at < DATE_SUB(NOW(), INTERVAL :days DAY)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['days' => $days]);
            return $stmt->rowCount();
        } catch (Exception $e) {
            error_log("Erreur cleanOldActivities: " . $e->getMessage());
            return 0;
        }
    }
}
?>
