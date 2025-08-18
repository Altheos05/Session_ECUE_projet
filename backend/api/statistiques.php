<?php
/**
 * API Endpoint - Statistiques Générales
 * Plateforme Budget Participatif Municipal
 */

require_once '../config/database.php';
require_once '../config/cors.php';
require_once '../config/constants.php';

class StatistiquesAPI {
    private $db;
    private $conn;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }

    /**
     * Obtenir les statistiques générales pour la landing page
     */
    public function obtenirStatistiquesGenerales() {
        try {
            $stats = [];

            // Nombre total de projets
            $sqlProjets = "SELECT COUNT(*) as total FROM projets";
            $stmt = $this->conn->prepare($sqlProjets);
            $stmt->execute();
            $stats['nb_projets'] = (int) $stmt->fetch()['total'];

            // Nombre de projets par statut
            $sqlStatuts = "SELECT statut, COUNT(*) as nombre FROM projets GROUP BY statut";
            $stmt = $this->conn->prepare($sqlStatuts);
            $stmt->execute();
            $statutsData = $stmt->fetchAll();
            
            $stats['projets_par_statut'] = [];
            foreach ($statutsData as $statut) {
                $stats['projets_par_statut'][$statut['statut']] = (int) $statut['nombre'];
            }

            // Nombre total d'utilisateurs actifs (citoyens)
            $sqlUtilisateurs = "SELECT COUNT(*) as total FROM utilisateurs WHERE role = 'citoyen' AND statut = 'actif'";
            $stmt = $this->conn->prepare($sqlUtilisateurs);
            $stmt->execute();
            $stats['nb_citoyens_actifs'] = (int) $stmt->fetch()['total'];

            // Nombre total de votes
            $sqlVotes = "SELECT COUNT(*) as total FROM votes";
            $stmt = $this->conn->prepare($sqlVotes);
            $stmt->execute();
            $stats['nb_votes'] = (int) $stmt->fetch()['total'];

            // Nombre d'utilisateurs ayant voté (votants uniques)
            $sqlVotants = "SELECT COUNT(DISTINCT utilisateur_id) as total FROM votes";
            $stmt = $this->conn->prepare($sqlVotants);
            $stmt->execute();
            $stats['nb_votants'] = (int) $stmt->fetch()['total'];

            // Budget total configuré (depuis la table configuration ou valeur par défaut)
            $sqlBudget = "SELECT valeur FROM configuration WHERE cle = 'budget_total_municipal' LIMIT 1";
            $stmt = $this->conn->prepare($sqlBudget);
            $stmt->execute();
            $budgetResult = $stmt->fetch();
            $stats['budget_total'] = $budgetResult ? (int) $budgetResult['valeur'] : BUDGET_MUNICIPAL_DEFAUT;

            // Budget utilisé (somme des projets validés)
            $sqlBudgetUtilise = "SELECT COALESCE(SUM(cout_estime), 0) as total FROM projets WHERE statut = 'valide'";
            $stmt = $this->conn->prepare($sqlBudgetUtilise);
            $stmt->execute();
            $stats['budget_utilise'] = (int) $stmt->fetch()['total'];

            // Budget disponible
            $stats['budget_disponible'] = $stats['budget_total'] - $stats['budget_utilise'];

            // Pourcentage d'utilisation du budget
            $stats['pourcentage_utilise'] = $stats['budget_total'] > 0 
                ? round(($stats['budget_utilise'] / $stats['budget_total']) * 100, 1) 
                : 0;

            // Nombre de commentaires
            $sqlCommentaires = "SELECT COUNT(*) as total FROM commentaires WHERE statut = 'actif'";
            $stmt = $this->conn->prepare($sqlCommentaires);
            $stmt->execute();
            $stats['nb_commentaires'] = (int) $stmt->fetch()['total'];

            // Projets récents (derniers 5)
            $sqlProjetsRecents = "SELECT p.id, p.titre, p.description, p.cout_estime, p.statut,
                                         u.nom, u.prenom, u.quartier,
                                         DATE_FORMAT(p.date_soumission, '%d/%m/%Y') as date_soumission_formatee,
                                         (SELECT COUNT(*) FROM votes v WHERE v.projet_id = p.id) as nombre_votes,
                                         (SELECT COUNT(*) FROM commentaires c WHERE c.projet_id = p.id AND c.statut = 'actif') as nombre_commentaires
                                  FROM projets p 
                                  JOIN utilisateurs u ON p.utilisateur_id = u.id 
                                  ORDER BY p.date_soumission DESC 
                                  LIMIT 5";
            
            $stmt = $this->conn->prepare($sqlProjetsRecents);
            $stmt->execute();
            $projetsRecents = $stmt->fetchAll();

            // Formater les montants des projets récents
            foreach ($projetsRecents as &$projet) {
                $projet['cout_estime_formate'] = formaterMontantFCFA($projet['cout_estime']);
                $projet['nombre_votes'] = (int) $projet['nombre_votes'];
                $projet['nombre_commentaires'] = (int) $projet['nombre_commentaires'];
            }

            $stats['projets_recents'] = $projetsRecents;

            // Statistiques par quartier
            $sqlQuartiers = "SELECT u.quartier, COUNT(p.id) as nb_projets
                            FROM utilisateurs u
                            LEFT JOIN projets p ON u.id = p.utilisateur_id
                            WHERE u.quartier IS NOT NULL AND u.quartier != ''
                            GROUP BY u.quartier
                            ORDER BY nb_projets DESC
                            LIMIT 8";
            
            $stmt = $this->conn->prepare($sqlQuartiers);
            $stmt->execute();
            $stats['projets_par_quartier'] = $stmt->fetchAll();

            // Formater les montants pour l'affichage
            $stats['budget_total_formate'] = formaterMontantFCFA($stats['budget_total']);
            $stats['budget_utilise_formate'] = formaterMontantFCFA($stats['budget_utilise']);
            $stats['budget_disponible_formate'] = formaterMontantFCFA($stats['budget_disponible']);

            repondreSucces($stats);

        } catch (Exception $e) {
            repondreErreur('Erreur lors de la récupération des statistiques', 500, $e->getMessage());
        }
    }

    /**
     * Obtenir les statistiques détaillées pour les dashboards
     */
    public function obtenirStatistiquesDetaillees() {
        try {
            $stats = [];

            // Statistiques de base (réutilise la méthode précédente)
            $this->obtenirStatistiquesGenerales();
            return; // La réponse est déjà envoyée

        } catch (Exception $e) {
            repondreErreur('Erreur lors de la récupération des statistiques détaillées', 500, $e->getMessage());
        }
    }

    /**
     * Obtenir les statistiques d'activité récente
     */
    public function obtenirActiviteRecente() {
        try {
            // Activités récentes (dernières 10)
            $sqlActivites = "SELECT ja.*, u.nom, u.prenom, u.role,
                                   DATE_FORMAT(ja.date_operation, '%d/%m/%Y à %H:%i') as date_formatee
                            FROM journal_activite ja
                            JOIN utilisateurs u ON ja.utilisateur_id = u.id
                            ORDER BY ja.date_operation DESC
                            LIMIT 10";
            
            $stmt = $this->conn->prepare($sqlActivites);
            $stmt->execute();
            $activites = $stmt->fetchAll();

            // Statistiques d'activité par jour (7 derniers jours)
            $sqlActiviteJour = "SELECT DATE(date_operation) as jour, COUNT(*) as nb_actions
                               FROM journal_activite 
                               WHERE date_operation >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                               GROUP BY DATE(date_operation)
                               ORDER BY jour DESC";
            
            $stmt = $this->conn->prepare($sqlActiviteJour);
            $stmt->execute();
            $activiteParJour = $stmt->fetchAll();

            repondreSucces([
                'activites_recentes' => $activites,
                'activite_par_jour' => $activiteParJour
            ]);

        } catch (Exception $e) {
            repondreErreur('Erreur lors de la récupération de l\'activité récente', 500, $e->getMessage());
        }
    }

    /**
     * Obtenir les statistiques personnelles d'un utilisateur
     */
    public function obtenirStatistiquesPersonnelles($utilisateurId) {
        try {
            $stats = [];

            // Nombre de projets soumis par l'utilisateur
            $sqlProjets = "SELECT COUNT(*) as total FROM projets WHERE utilisateur_id = :utilisateur_id";
            $stmt = $this->conn->prepare($sqlProjets);
            $stmt->bindValue(':utilisateur_id', $utilisateurId, PDO::PARAM_INT);
            $stmt->execute();
            $stats['nb_projets_soumis'] = (int) $stmt->fetch()['total'];

            // Nombre de votes effectués par l'utilisateur
            $sqlVotes = "SELECT COUNT(*) as total FROM votes WHERE utilisateur_id = :utilisateur_id";
            $stmt = $this->conn->prepare($sqlVotes);
            $stmt->bindValue(':utilisateur_id', $utilisateurId, PDO::PARAM_INT);
            $stmt->execute();
            $stats['nb_votes_effectues'] = (int) $stmt->fetch()['total'];

            // Nombre de commentaires postés
            $sqlCommentaires = "SELECT COUNT(*) as total FROM commentaires WHERE utilisateur_id = :utilisateur_id AND statut = 'actif'";
            $stmt = $this->conn->prepare($sqlCommentaires);
            $stmt->bindValue(':utilisateur_id', $utilisateurId, PDO::PARAM_INT);
            $stmt->execute();
            $stats['nb_commentaires'] = (int) $stmt->fetch()['total'];

            // Projets validés de l'utilisateur
            $sqlProjetsValides = "SELECT COUNT(*) as total FROM projets WHERE utilisateur_id = :utilisateur_id AND statut = 'valide'";
            $stmt = $this->conn->prepare($sqlProjetsValides);
            $stmt->bindValue(':utilisateur_id', $utilisateurId, PDO::PARAM_INT);
            $stmt->execute();
            $stats['nb_projets_valides'] = (int) $stmt->fetch()['total'];

            // Date de dernière activité
            $sqlDerniereActivite = "SELECT MAX(date_operation) as derniere_activite FROM journal_activite WHERE utilisateur_id = :utilisateur_id";
            $stmt = $this->conn->prepare($sqlDerniereActivite);
            $stmt->bindValue(':utilisateur_id', $utilisateurId, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetch();
            $stats['derniere_activite'] = $result['derniere_activite'];

            repondreSucces($stats);

        } catch (Exception $e) {
            repondreErreur('Erreur lors de la récupération des statistiques personnelles', 500, $e->getMessage());
        }
    }
}

// Traitement des requêtes
$api = new StatistiquesAPI();

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        $action = $_GET['action'] ?? 'generales';
        
        switch ($action) {
            case 'generales':
                $api->obtenirStatistiquesGenerales();
                break;
            case 'detaillees':
                $api->obtenirStatistiquesDetaillees();
                break;
            case 'activite':
                $api->obtenirActiviteRecente();
                break;
            case 'personnelles':
                $utilisateurId = $_GET['utilisateur_id'] ?? null;
                if (!$utilisateurId) {
                    repondreErreur('ID utilisateur requis', 400);
                } else {
                    $api->obtenirStatistiquesPersonnelles($utilisateurId);
                }
                break;
            default:
                repondreErreur('Action non reconnue', 400);
        }
        break;

    default:
        repondreErreur('Méthode non autorisée', 405);
}
?>
