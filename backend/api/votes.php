<?php
/**
 * API Endpoint - Gestion des Votes
 * Plateforme Budget Participatif Municipal
 */

require_once '../config/database.php';
require_once '../config/cors.php';
require_once '../config/constants.php';
require_once '../utils/auth.php';

class VoteAPI {
    private $db;
    private $conn;
    private $user;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
        $this->user = get_session_user();
    }

    /**
     * Enregistrer des votes avec contraintes budgétaires avancées
     */
    public function enregistrerVotes() {
        if (!$this->user) {
            $this->repondreErreur('Accès non autorisé. Vous devez être connecté pour voter.', 401);
            return;
        }

        try {
            $input = json_decode(file_get_contents('php://input'), true);

            // Validation des données d'entrée
            if (empty($input['projets_ids']) || !is_array($input['projets_ids'])) {
                $this->repondreErreur('Liste des projets requis');
                return;
            }

            if (count($input['projets_ids']) === 0) {
                $this->repondreErreur('Aucun projet sélectionné');
                return;
            }

            $utilisateur_ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
            $utilisateur_id = $this->user['id'];

            // Vérifier si l'utilisateur a déjà voté
            $sqlVerif = "SELECT COUNT(*) as nb_votes FROM votes WHERE utilisateur_id = :utilisateur_id";
            $stmtVerif = $this->conn->prepare($sqlVerif);
            $stmtVerif->bindValue(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
            $stmtVerif->execute();
            $nbVotes = $stmtVerif->fetch()['nb_votes'];

            if ($nbVotes > 0) {
                $this->repondreErreur('Vous avez déjà voté. Un seul vote par citoyen est autorisé.');
                return;
            }

            // Vérifier que tous les projets existent et sont votables
            $placeholders = str_repeat('?,', count($input['projets_ids']) - 1) . '?';
            $sqlVerifProjets = "SELECT id, titre, cout_estime, statut FROM projets 
                               WHERE id IN ($placeholders)";
            
            $stmtVerifProjets = $this->conn->prepare($sqlVerifProjets);
            $stmtVerifProjets->execute($input['projets_ids']);
            $projets = $stmtVerifProjets->fetchAll(PDO::FETCH_ASSOC);

            if (count($projets) !== count($input['projets_ids'])) {
                $this->repondreErreur('Certains projets sélectionnés n\'existent pas');
                return;
            }

            // Vérifier que tous les projets sont votables (statut 'valide')
            $projetsNonVotables = array_filter($projets, function($p) {
                return $p['statut'] !== 'valide';
            });

            if (!empty($projetsNonVotables)) {
                $titres = array_map(function($p) { return $p['titre']; }, $projetsNonVotables);
                $this->repondreErreur('Ces projets ne sont pas ouverts au vote: ' . implode(', ', $titres));
                return;
            }

            // Calculer le coût total
            $coutTotal = array_sum(array_column($projets, 'cout_estime'));
            $budgetPersonnel = 50000000; // 50M FCFA par citoyen

            // Vérifier la contrainte budgétaire personnelle
            if ($coutTotal > $budgetPersonnel) {
                $this->repondreErreur('Budget personnel dépassé. Coût sélectionné: ' . 
                                     $this->formaterMontantFCFA($coutTotal) . 
                                     ', Budget disponible: ' . $this->formaterMontantFCFA($budgetPersonnel));
                return;
            }

            // Commencer une transaction
            $this->conn->beginTransaction();

            try {
                // Enregistrer les votes avec horodatage
                $sqlVote = "INSERT INTO votes (utilisateur_id, projet_id, adresse_ip, date_vote) VALUES (?, ?, ?, NOW())";
                $stmtVote = $this->conn->prepare($sqlVote);

                foreach ($input['projets_ids'] as $projetId) {
                    $stmtVote->execute([$utilisateur_id, $projetId, $utilisateur_ip]);
                }

                // Enregistrer l'activité détaillée
                $this->enregistrerActivite($utilisateur_id, 'vote_projets', 
                    'Vote pour ' . count($input['projets_ids']) . ' projets (budget: ' . $this->formaterMontantFCFA($coutTotal) . ')', [
                        'projets_ids' => $input['projets_ids'],
                        'projets_details' => array_map(function($p) {
                            return ['id' => $p['id'], 'titre' => $p['titre'], 'cout' => $p['cout_estime']];
                        }, $projets),
                        'cout_total' => $coutTotal,
                        'budget_personnel_utilise' => ($coutTotal / $budgetPersonnel) * 100
                    ]);

                // Créer une notification de confirmation
                $this->creerNotification($utilisateur_id, 'vote_confirme', 
                    'Votes enregistrés', 
                    'Vos votes pour ' . count($input['projets_ids']) . ' projets ont été enregistrés avec succès.');

                $this->conn->commit();

                $this->repondreSucces([
                    'success' => true,
                    'data' => [
                        'projets_votes' => count($input['projets_ids']),
                        'cout_total' => $this->formaterMontantFCFA($coutTotal),
                        'budget_personnel_utilise' => $this->formaterMontantFCFA($coutTotal),
                        'budget_personnel_restant' => $this->formaterMontantFCFA($budgetPersonnel - $coutTotal),
                        'pourcentage_utilise' => round(($coutTotal / $budgetPersonnel) * 100, 1),
                        'projets_details' => $projets,
                        'message' => 'Vos votes ont été enregistrés avec succès !'
                    ]
                ]);

            } catch (Exception $e) {
                $this->conn->rollBack();
                throw $e;
            }

        } catch (Exception $e) {
            $this->repondreErreur('Erreur lors de l\'enregistrement des votes', 500, $e->getMessage());
        }
    }

    /**
     * Simuler les résultats avec algorithme glouton
     */
    public function simulerResultats() {
        try {
            // Récupérer tous les projets validés avec leurs votes
            $sql = "SELECT p.id, p.titre, p.description, p.cout_estime, p.quartier, p.categorie,
                           (SELECT COUNT(*) FROM votes v WHERE v.projet_id = p.id) as nombre_votes
                    FROM projets p 
                    WHERE p.statut = 'valide'
                    ORDER BY nombre_votes DESC, p.cout_estime ASC";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            $projets = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Budget municipal total
            $budgetTotal = $this->obtenirBudgetMunicipal();
            $budgetUtilise = 0;
            $projetsSelectionnes = [];
            $projetsNonSelectionnes = [];

            // Algorithme glouton: sélectionner les projets par ordre de votes décroissant
            foreach ($projets as $projet) {
                if ($budgetUtilise + $projet['cout_estime'] <= $budgetTotal) {
                    $projetsSelectionnes[] = $projet;
                    $budgetUtilise += $projet['cout_estime'];
                } else {
                    $projetsNonSelectionnes[] = $projet;
                }
            }

            // Enrichir les données
            foreach ($projetsSelectionnes as &$projet) {
                $projet['cout_estime_formate'] = $this->formaterMontantFCFA($projet['cout_estime']);
            }

            foreach ($projetsNonSelectionnes as &$projet) {
                $projet['cout_estime_formate'] = $this->formaterMontantFCFA($projet['cout_estime']);
            }

            $this->repondreSucces([
                'success' => true,
                'data' => [
                    'projets_selectionnes' => $projetsSelectionnes,
                    'projets_non_selectionnes' => $projetsNonSelectionnes,
                    'budget_total' => $budgetTotal,
                    'budget_utilise' => $budgetUtilise,
                    'budget_restant' => $budgetTotal - $budgetUtilise,
                    'taux_utilisation' => round(($budgetUtilise / $budgetTotal) * 100, 1),
                    'algorithme_utilise' => 'glouton',
                    'date_simulation' => date('Y-m-d H:i:s')
                ]
            ]);

        } catch (Exception $e) {
            $this->repondreErreur('Erreur lors de la simulation', 500, $e->getMessage());
        }
    }

    /**
     * Obtenir les statistiques de votes
     */
    public function obtenirStatistiquesVotes() {
        try {
            // Statistiques générales
            $sqlStats = "SELECT 
                            COUNT(DISTINCT utilisateur_id) as nb_votants,
                            COUNT(*) as nb_votes_total,
                            COUNT(DISTINCT projet_id) as nb_projets_votes
                         FROM votes";
            
            $stmtStats = $this->conn->prepare($sqlStats);
            $stmtStats->execute();
            $stats = $stmtStats->fetch();

            // Top 5 des projets les plus votés
            $sqlTop = "SELECT p.id, p.titre, p.cout_estime, p.nombre_votes,
                              u.nom, u.prenom
                       FROM projets p
                       JOIN utilisateurs u ON p.utilisateur_id = u.id
                       WHERE p.statut = ? AND p.nombre_votes > 0
                       ORDER BY p.nombre_votes DESC, p.date_soumission ASC
                       LIMIT 5";
            
            $stmtTop = $this->conn->prepare($sqlTop);
            $stmtTop->execute([STATUTS_PROJET['SOUMIS']]);
            $topProjets = $stmtTop->fetchAll();

            // Formater les montants
            foreach ($topProjets as &$projet) {
                $projet['cout_estime_formate'] = formaterMontantFCFA($projet['cout_estime']);
            }

            // Budget et participation
            $budgetTotal = $this->obtenirBudgetTotal();
            $budgetDisponible = $this->obtenirBudgetDisponible();

            repondreSucces([
                'statistiques' => $stats,
                'top_projets' => $topProjets,
                'budget' => [
                    'total' => formaterMontantFCFA($budgetTotal),
                    'disponible' => formaterMontantFCFA($budgetDisponible),
                    'pourcentage_utilise' => round((($budgetTotal - $budgetDisponible) / $budgetTotal) * 100, 1)
                ]
            ]);

        } catch (Exception $e) {
            repondreErreur('Erreur lors de la récupération des statistiques', 500, $e->getMessage());
        }
    }

    /**
     * Vérifier si un utilisateur peut encore voter
     */
    public function verifierDroitVote() {
        if (!$this->user) {
            $this->repondreErreur('Accès non autorisé. Vous devez être connecté pour vérifier votre droit de vote.', 401);
            return;
        }

        try {
            $utilisateur_id = $this->user['id'];

            $sql = "SELECT COUNT(*) as nb_votes FROM votes WHERE utilisateur_id = :utilisateur_id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
            $stmt->execute();
            $nbVotes = $stmt->fetch()['nb_votes'];

            $peutVoter = $nbVotes == 0;

            repondreSucces([
                'peut_voter' => $peutVoter,
                'a_deja_vote' => $nbVotes > 0,
                'budget_disponible' => formaterMontantFCFA($this->obtenirBudgetDisponible())
            ]);

        } catch (Exception $e) {
            repondreErreur('Erreur lors de la vérification', 500, $e->getMessage());
        }
    }

    /**
     * Obtenir le budget municipal total
     */
    private function obtenirBudgetMunicipal() {
        // Pour la démonstration, budget fixe de 200M FCFA
        return 200000000;
    }

    /**
     * Obtenir le budget total configuré (legacy)
     */
    private function obtenirBudgetTotal() {
        return $this->obtenirBudgetMunicipal();
    }

    /**
     * Calculer le budget disponible (total - projets validés)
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
     * Méthodes utilitaires
     */
    private function formaterMontantFCFA($montant) {
        if ($montant >= 1000000) {
            return number_format($montant / 1000000, 1) . 'M FCFA';
        }
        return number_format($montant, 0, ',', ' ') . ' FCFA';
    }

    private function repondreSucces($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    private function repondreErreur($message, $code = 400, $details = null) {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'error' => $message,
            'details' => $details
        ]);
        exit;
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

    /**
     * Créer une notification
     */
    private function creerNotification($utilisateur_id, $type, $titre, $message) {
        try {
            $sql = "INSERT INTO notifications (utilisateur_id, type, titre, message) 
                    VALUES (:utilisateur_id, :type, :titre, :message)";

            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
            $stmt->bindValue(':type', $type);
            $stmt->bindValue(':titre', $titre);
            $stmt->bindValue(':message', $message);
            $stmt->execute();
        } catch (Exception $e) {
            error_log('Erreur création notification: ' . $e->getMessage());
        }
    }
}

// Traitement des requêtes
$api = new VoteAPI();

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        if (isset($_GET['action'])) {
            switch ($_GET['action']) {
                case 'statistiques':
                    $api->obtenirStatistiquesVotes();
                    break;
                case 'verifier':
                    $api->verifierDroitVote();
                    break;
                case 'simuler':
                    $api->simulerResultats();
                    break;
                default:
                    http_response_code(400);
                    header('Content-Type: application/json');
                    echo json_encode(['success' => false, 'error' => 'Action non reconnue']);
            }
        } else {
            $api->obtenirStatistiquesVotes();
        }
        break;

    case 'POST':
        $api->enregistrerVotes();
        break;

    default:
        http_response_code(405);
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => 'Méthode non autorisée']);
}
?>
