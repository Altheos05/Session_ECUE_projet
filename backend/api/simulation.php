<?php
/**
 * API Endpoint - Simulation et Priorisation
 * Plateforme Budget Participatif Municipal
 */

require_once '../config/database.php';
require_once '../config/cors.php';
require_once '../config/constants.php';

class SimulationAPI {
    private $db;
    private $conn;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }

    /**
     * Calculer la priorisation des projets avec algorithme glouton
     */
    public function calculerPriorisation() {
        try {
            // Récupérer le budget disponible
            $budgetDisponible = $this->obtenirBudgetDisponible();

            // Récupérer tous les projets soumis avec leurs votes
            $sql = "SELECT p.id, p.titre, p.description, p.cout_estime, p.nombre_votes,
                           u.nom, u.prenom, u.quartier,
                           DATE_FORMAT(p.date_soumission, '%d/%m/%Y') as date_soumission_formatee
                    FROM projets p
                    JOIN utilisateurs u ON p.utilisateur_id = u.id
                    WHERE p.statut = :statut AND p.nombre_votes > 0
                    ORDER BY p.nombre_votes DESC, p.date_soumission ASC";

            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':statut', STATUTS_PROJET['SOUMIS']);
            $stmt->execute();
            $projets = $stmt->fetchAll();

            if (empty($projets)) {
                repondreSucces([
                    'projets_selectionnes' => [],
                    'projets_non_selectionnes' => [],
                    'statistiques' => [
                        'budget_total' => formaterMontantFCFA($budgetDisponible),
                        'budget_utilise' => formaterMontantFCFA(0),
                        'budget_restant' => formaterMontantFCFA($budgetDisponible),
                        'pourcentage_utilise' => 0,
                        'nb_projets_selectionnes' => 0
                    ]
                ], 'Aucun projet avec des votes trouvé');
            }

            // Calculer le ratio efficacité (votes/coût) pour chaque projet
            foreach ($projets as &$projet) {
                $projet['ratio_efficacite'] = $projet['nombre_votes'] / $projet['cout_estime'];
                $projet['cout_estime_formate'] = formaterMontantFCFA($projet['cout_estime']);
            }

            // Trier par ratio d'efficacité décroissant (algorithme glouton)
            usort($projets, function($a, $b) {
                // Priorité 1: Ratio efficacité
                $ratioComparison = $b['ratio_efficacite'] <=> $a['ratio_efficacite'];
                if ($ratioComparison !== 0) {
                    return $ratioComparison;
                }
                
                // Priorité 2: Nombre de votes (en cas d'égalité de ratio)
                $votesComparison = $b['nombre_votes'] <=> $a['nombre_votes'];
                if ($votesComparison !== 0) {
                    return $votesComparison;
                }
                
                // Priorité 3: Date de soumission (plus ancien en premier)
                return $a['date_soumission'] <=> $b['date_soumission'];
            });

            // Algorithme du sac à dos (sélection optimale)
            $projetsSelectionnes = [];
            $projetsNonSelectionnes = [];
            $budgetRestant = $budgetDisponible;

            foreach ($projets as $projet) {
                if ($projet['cout_estime'] <= $budgetRestant) {
                    // Projet sélectionné
                    $projetsSelectionnes[] = array_merge($projet, [
                        'selectionne' => true,
                        'raison_selection' => 'Ratio efficacité: ' . round($projet['ratio_efficacite'] * 1000000, 2) . ' votes/FCFA'
                    ]);
                    $budgetRestant -= $projet['cout_estime'];
                } else {
                    // Projet non sélectionné
                    $projetsNonSelectionnes[] = array_merge($projet, [
                        'selectionne' => false,
                        'raison_exclusion' => 'Budget insuffisant (nécessite ' . 
                                            formaterMontantFCFA($projet['cout_estime']) . 
                                            ', reste ' . formaterMontantFCFA($budgetRestant) . ')'
                    ]);
                }
            }

            // Calculer les statistiques
            $budgetUtilise = $budgetDisponible - $budgetRestant;
            $pourcentageUtilise = $budgetDisponible > 0 ? ($budgetUtilise / $budgetDisponible) * 100 : 0;

            $statistiques = [
                'budget_total' => formaterMontantFCFA($budgetDisponible),
                'budget_utilise' => formaterMontantFCFA($budgetUtilise),
                'budget_restant' => formaterMontantFCFA($budgetRestant),
                'pourcentage_utilise' => round($pourcentageUtilise, 1),
                'nb_projets_selectionnes' => count($projetsSelectionnes),
                'nb_projets_non_selectionnes' => count($projetsNonSelectionnes),
                'nb_total_projets' => count($projets),
                'algorithme_utilise' => 'Algorithme glouton basé sur le ratio votes/coût'
            ];

            // Enregistrer l'activité de simulation
            $this->enregistrerActivite(null, 'simulation_budget', 
                'Calcul de priorisation automatique', [
                    'nb_projets_analyses' => count($projets),
                    'nb_projets_selectionnes' => count($projetsSelectionnes),
                    'budget_utilise' => $budgetUtilise
                ]);

            repondreSucces([
                'projets_selectionnes' => $projetsSelectionnes,
                'projets_non_selectionnes' => $projetsNonSelectionnes,
                'statistiques' => $statistiques,
                'algorithme' => [
                    'nom' => 'Algorithme glouton optimisé',
                    'description' => 'Sélection basée sur le ratio votes/coût, puis nombre de votes, puis ancienneté',
                    'criteres' => [
                        '1. Ratio efficacité (votes ÷ coût)',
                        '2. Nombre total de votes',
                        '3. Date de soumission (priorité aux plus anciens)'
                    ]
                ]
            ], 'Simulation calculée avec succès');

        } catch (Exception $e) {
            repondreErreur('Erreur lors du calcul de simulation', 500, $e->getMessage());
        }
    }

    /**
     * Obtenir l'état actuel du budget
     */
    public function obtenirEtatBudget() {
        try {
            $budgetTotal = $this->obtenirBudgetTotal();
            $budgetDisponible = $this->obtenirBudgetDisponible();
            $budgetUtilise = $budgetTotal - $budgetDisponible;

            // Statistiques des projets par statut
            $sqlStats = "SELECT 
                            statut,
                            COUNT(*) as nombre,
                            COALESCE(SUM(cout_estime), 0) as cout_total
                         FROM projets 
                         GROUP BY statut";
            
            $stmt = $this->conn->prepare($sqlStats);
            $stmt->execute();
            $statsParStatut = $stmt->fetchAll();

            $statistiquesFormatees = [];
            foreach ($statsParStatut as $stat) {
                $statistiquesFormatees[$stat['statut']] = [
                    'nombre' => $stat['nombre'],
                    'cout_total' => formaterMontantFCFA($stat['cout_total'])
                ];
            }

            repondreSucces([
                'budget' => [
                    'total' => formaterMontantFCFA($budgetTotal),
                    'utilise' => formaterMontantFCFA($budgetUtilise),
                    'disponible' => formaterMontantFCFA($budgetDisponible),
                    'pourcentage_utilise' => round(($budgetUtilise / $budgetTotal) * 100, 1)
                ],
                'projets_par_statut' => $statistiquesFormatees,
                'derniere_mise_a_jour' => date('d/m/Y à H:i')
            ]);

        } catch (Exception $e) {
            repondreErreur('Erreur lors de la récupération de l\'état du budget', 500, $e->getMessage());
        }
    }

    /**
     * Simuler différents scénarios de budget
     */
    public function simulerScenarios() {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            $budgetSimule = $input['budget_simule'] ?? $this->obtenirBudgetDisponible();

            if (!is_numeric($budgetSimule) || $budgetSimule <= 0) {
                repondreErreur('Budget simulé invalide');
            }

            // Récupérer tous les projets avec votes
            $sql = "SELECT p.id, p.titre, p.cout_estime, p.nombre_votes
                    FROM projets p
                    WHERE p.statut = :statut AND p.nombre_votes > 0
                    ORDER BY (p.nombre_votes / p.cout_estime) DESC, p.nombre_votes DESC";

            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':statut', STATUTS_PROJET['SOUMIS']);
            $stmt->execute();
            $projets = $stmt->fetchAll();

            // Simuler avec le budget donné
            $projetsSelectionnes = [];
            $budgetRestant = $budgetSimule;

            foreach ($projets as $projet) {
                if ($projet['cout_estime'] <= $budgetRestant) {
                    $projetsSelectionnes[] = $projet;
                    $budgetRestant -= $projet['cout_estime'];
                }
            }

            $budgetUtilise = $budgetSimule - $budgetRestant;

            repondreSucces([
                'scenario' => [
                    'budget_simule' => formaterMontantFCFA($budgetSimule),
                    'budget_utilise' => formaterMontantFCFA($budgetUtilise),
                    'budget_restant' => formaterMontantFCFA($budgetRestant),
                    'pourcentage_utilise' => round(($budgetUtilise / $budgetSimule) * 100, 1)
                ],
                'projets_selectionnes' => count($projetsSelectionnes),
                'projets_details' => array_map(function($p) {
                    return [
                        'id' => $p['id'],
                        'titre' => $p['titre'],
                        'cout' => formaterMontantFCFA($p['cout_estime']),
                        'votes' => $p['nombre_votes']
                    ];
                }, $projetsSelectionnes)
            ]);

        } catch (Exception $e) {
            repondreErreur('Erreur lors de la simulation de scénario', 500, $e->getMessage());
        }
    }

    /**
     * Obtenir le budget total configuré
     */
    private function obtenirBudgetTotal() {
        $sql = "SELECT budget_total FROM configuration_budget 
                WHERE statut = 'actif' AND annee_budgetaire = YEAR(NOW()) 
                ORDER BY date_creation DESC LIMIT 1";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch();
        
        return $result ? $result['budget_total'] : BUDGET_MUNICIPAL_DEFAUT;
    }

    /**
     * Calculer le budget disponible
     */
    private function obtenirBudgetDisponible() {
        $budgetTotal = $this->obtenirBudgetTotal();
        
        $sql = "SELECT COALESCE(SUM(cout_estime), 0) as budget_utilise 
                FROM projets WHERE statut = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([STATUTS_PROJET['VALIDE']]);
        $budgetUtilise = $stmt->fetch()['budget_utilise'];
        
        return $budgetTotal - $budgetUtilise;
    }

    /**
     * Enregistrer une activité dans le journal
     */
    private function enregistrerActivite($utilisateur_id, $type, $description, $donnees = null) {
        try {
            $sql = "INSERT INTO journal_activite (utilisateur_id, type_operation, description, donnees_apres, adresse_ip, user_agent) 
                    VALUES (:utilisateur_id, :type, :description, :donnees, :ip, :user_agent)";

            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
            $stmt->bindValue(':type', $type);
            $stmt->bindValue(':description', $description);
            $stmt->bindValue(':donnees', $donnees ? json_encode($donnees) : null);
            $stmt->bindValue(':ip', $_SERVER['REMOTE_ADDR'] ?? '');
            $stmt->bindValue(':user_agent', $_SERVER['HTTP_USER_AGENT'] ?? '');
            $stmt->execute();
        } catch (Exception $e) {
            error_log('Erreur journal activité: ' . $e->getMessage());
        }
    }
}

// Traitement des requêtes
$api = new SimulationAPI();

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        if (isset($_GET['action'])) {
            switch ($_GET['action']) {
                case 'budget':
                    $api->obtenirEtatBudget();
                    break;
                case 'priorisation':
                default:
                    $api->calculerPriorisation();
                    break;
            }
        } else {
            $api->calculerPriorisation();
        }
        break;

    case 'POST':
        $api->simulerScenarios();
        break;

    default:
        repondreErreur('Méthode non autorisée', 405);
}
?>
