<?php
/**
 * API Endpoint - Stats (Alias pour Statistiques)
 * Plateforme Budget Participatif Municipal
 * 
 * Point d'entrée simplifié pour les statistiques générales
 * Compatible avec l'interface E-justice
 */

require_once '../config/database.php';
require_once '../config/cors.php';
require_once '../config/constants.php';

class StatsAPI {
    private $db;
    private $conn;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }

    /**
     * Obtenir les statistiques pour la homepage E-justice
     */
    public function obtenirStats() {
        try {
            $stats = [];

            // Nombre total de projets
            $sqlProjets = "SELECT COUNT(*) as total FROM projets";
            $stmt = $this->conn->prepare($sqlProjets);
            $stmt->execute();
            $stats['totalProjets'] = (int) $stmt->fetch()['total'];

            // Nombre total de votes
            $sqlVotes = "SELECT COUNT(*) as total FROM votes";
            $stmt = $this->conn->prepare($sqlVotes);
            $stmt->execute();
            $stats['totalVotes'] = (int) $stmt->fetch()['total'];

            // Nombre total de citoyens actifs
            $sqlCitoyens = "SELECT COUNT(*) as total FROM utilisateurs WHERE role = 'citoyen' AND statut = 'actif'";
            $stmt = $this->conn->prepare($sqlCitoyens);
            $stmt->execute();
            $stats['totalCitoyens'] = (int) $stmt->fetch()['total'];

            // Budget total
            $sqlBudget = "SELECT valeur FROM configuration WHERE cle = 'budget_total_municipal' LIMIT 1";
            $stmt = $this->conn->prepare($sqlBudget);
            $stmt->execute();
            $budgetResult = $stmt->fetch();
            $stats['budgetTotal'] = $budgetResult ? (int) $budgetResult['valeur'] : BUDGET_MUNICIPAL_DEFAUT;

            repondreSucces($stats);

        } catch (Exception $e) {
            repondreErreur('Erreur lors de la récupération des statistiques', 500, $e->getMessage());
        }
    }
}

// Traitement des requêtes
$api = new StatsAPI();

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        $api->obtenirStats();
        break;
    default:
        repondreErreur('Méthode non autorisée', 405);
}
?>
