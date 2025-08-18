<?php

namespace App\Controllers;

use App\Http\ApiResponse;
use PDO;

class DashboardController extends BaseController
{
    public function getStats(): void
    {
        // Vérifier l'authentification JWT
        $user = $this->requireJWT();
        if (!$user) {
            return;
        }
        // Vérifier le rôle admin
        if ($user['role'] !== 'admin') {
            ApiResponse::error('Accès refusé. Rôle admin requis.', 403);
            return;
        }

        try {
            $data = [];

            // Total des demandes
            $stmt = $this->pdo->query('SELECT COUNT(*) as total FROM demandes');
            $data['totalDemandes'] = (int) $stmt->fetch()['total'];

            // Total des utilisateurs
            $stmt = $this->pdo->query('SELECT COUNT(*) as total FROM utilisateurs');
            $data['totalUtilisateurs'] = (int) $stmt->fetch()['total'];

            // Total du montant accordé (utiliser budget_demande pour les demandes approuvées)
            $stmt = $this->pdo->query('SELECT COALESCE(SUM(budget_demande), 0) as total FROM demandes WHERE statut = "approuvee"');
            $data['montantTotalAccorde'] = (float) $stmt->fetch()['total'];

            // Budget total disponible (somme des budgets disponibles de tous les organismes pour l'année en cours)
            $stmt = $this->pdo->query('
                SELECT COALESCE(SUM(montant_total - COALESCE(montant_utilise, 0)), 0) as total 
                FROM enveloppes_budgetaires 
                WHERE annee = YEAR(CURRENT_DATE)
            ');
            $data['budgetTotalDisponible'] = (float) $stmt->fetch()['total'];

            // Demandes par statut
            $stmt = $this->pdo->query('
                SELECT statut, COUNT(*) as count 
                FROM demandes 
                GROUP BY statut
            ');
            $data['demandesParStatut'] = $stmt->fetchAll();

            // Demandes récentes
            $stmt = $this->pdo->query('
                SELECT 
                    d.id,
                    d.titre,
                    d.statut,
                    d.budget_demande as montant_demande,
                    d.cree_le as date_soumission,
                    o.nom as nom_organisme,
                    u.prenom, 
                    u.nom_famille, 
                    u.email 
                FROM demandes d
                JOIN utilisateurs u ON d.utilisateur_id = u.id
                LEFT JOIN organismes o ON d.organisme_id = o.id
                ORDER BY d.cree_le DESC
                LIMIT 5
            ');
            $data['demandesRecentes'] = $stmt->fetchAll();

            ApiResponse::success($data);

        } catch (\Exception $e) {
            error_log('Erreur stats dashboard: ' . $e->getMessage());
            ApiResponse::error('Erreur lors de la récupération des statistiques', 500);
        }
    }

    public function getOperationsHistory(): void
    {
        // Vérifier l'authentification JWT
        $user = $this->requireJWT();
        if (!$user) {
            return;
        }
        // Vérifier le rôle admin
        if ($user['role'] !== 'admin') {
            ApiResponse::error('Accès refusé. Rôle admin requis.', 403);
            return;
        }

        try {
            $stmt = $this->pdo->query("
                SELECT 
                    h.*, 
                    u.prenom, 
                    u.nom_famille, 
                    u.email, 
                    u.role
                FROM historique_operations h
                JOIN utilisateurs u ON h.utilisateur_id = u.id
                ORDER BY h.date_operation DESC
                LIMIT 100
            ");
            
            $history = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ApiResponse::success($history);

        } catch (\Exception $e) {
            error_log('Erreur historique opérations: ' . $e->getMessage());
            ApiResponse::error('Erreur lors de la récupération de l\'historique', 500);
        }
    }
}
