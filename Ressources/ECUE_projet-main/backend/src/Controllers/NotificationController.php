<?php

namespace App\Controllers;

use App\Http\ApiResponse;
use PDO;
use PDOException;

class NotificationController extends BaseController
{
    public function markAsRead(): void
    {
        $user = $this->requireJWT();
        if (!$user) {
            return; // requireJWT a déjà envoyé la réponse d'erreur
        }

        $data = json_decode(file_get_contents('php://input'), true);
        $notificationId = $data['notification_id'] ?? null;

        if (!isset($notificationId)) {
            ApiResponse::error('ID de notification manquant', 400);
            return;
        }

        try {
            // Vérifier que la notification appartient à l'utilisateur
            $stmt = $this->pdo->prepare("
                SELECT * FROM notifications 
                WHERE id = ? AND (utilisateur_id = ? OR ? = 'admin')
            ");
            
            $stmt->execute([$notificationId, $user['id'], $user['role']]);
            $notification = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$notification) {
                ApiResponse::error('Notification non accessible', 403);
                return;
            }
            
            // Marquer comme lue
            $stmt = $this->pdo->prepare("UPDATE notifications SET est_lu = TRUE WHERE id = ?");
            $stmt->execute([$notificationId]);
            
            ApiResponse::success(['success' => true]);
            
        } catch (PDOException $e) {
            ApiResponse::error('Erreur de base de données: ' . $e->getMessage(), 500);
        }
    }
    
    public function index(): void
    {
        $user = $this->requireJWT();
        if (!$user) {
            return; // requireJWT a déjà envoyé la réponse d'erreur
        }

        try {
            $userId = $user['id'];

            $stmt = $this->pdo->prepare('SELECT id, message, est_lu, cree_le FROM notifications WHERE utilisateur_id = ? ORDER BY cree_le DESC');
            $stmt->execute([$userId]);
            $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

            ApiResponse::success($notifications);

        } catch (PDOException $e) {
            ApiResponse::error('Erreur de base de données: ' . $e->getMessage(), 500);
        }
    }
}
