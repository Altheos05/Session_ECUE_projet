<?php
/**
 * API Endpoint - Configuration Municipale
 * Gestion des paramètres de configuration du budget participatif
 */

require_once '../config/database.php';
require_once '../config/cors.php';
require_once '../config/constants.php';

class ConfigurationAPI {
    private $db;
    private $conn;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }

    /**
     * Définir la configuration du budget municipal
     */
    public function definirBudget() {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            // Validation des données
            if (!isset($input['budget_total']) || !is_numeric($input['budget_total']) || $input['budget_total'] <= 0) {
                repondreErreur('Le montant du budget total est requis et doit être positif', 400);
                return;
            }

            $budgetTotal = (int) $input['budget_total'];
            $annee = $input['annee'] ?? date('Y');
            $description = $input['description'] ?? '';

            // Récupérer l'utilisateur connecté
            $utilisateurId = $_SESSION['user_id'] ?? 2; // Fallback vers agent municipal
            
            // Vérifier si une configuration existe déjà pour cette année
            $sqlCheck = "SELECT id FROM configuration_budget WHERE annee_budgetaire = :annee";
            $stmtCheck = $this->conn->prepare($sqlCheck);
            $stmtCheck->bindParam(':annee', $annee);
            $stmtCheck->execute();
            
            if ($stmtCheck->rowCount() > 0) {
                // Mise à jour de la configuration existante
                $sqlUpdate = "UPDATE configuration_budget 
                             SET budget_total = :budget_total
                             WHERE annee_budgetaire = :annee";
                
                $stmtUpdate = $this->conn->prepare($sqlUpdate);
                $stmtUpdate->bindParam(':budget_total', $budgetTotal);
                $stmtUpdate->bindParam(':annee', $annee);
                
                if ($stmtUpdate->execute()) {
                    // Enregistrer l'activité
                    $this->enregistrerActivite('configuration_budget_modifiee', [
                        'budget_total' => $budgetTotal,
                        'annee' => $annee
                    ]);
                    
                    repondreSucces([
                        'message' => 'Configuration du budget mise à jour avec succès',
                        'budget_total' => $budgetTotal,
                        'annee' => $annee
                    ]);
                } else {
                    repondreErreur('Erreur lors de la mise à jour de la configuration', 500);
                }
            } else {
                // Création d'une nouvelle configuration
                $sqlInsert = "INSERT INTO configuration_budget (budget_total, annee_budgetaire, cree_par, date_creation) 
                             VALUES (:budget_total, :annee, :utilisateur_id, NOW())";
                
                $stmtInsert = $this->conn->prepare($sqlInsert);
                $stmtInsert->bindParam(':budget_total', $budgetTotal);
                $stmtInsert->bindParam(':annee', $annee);
                $stmtInsert->bindParam(':utilisateur_id', $utilisateurId);
                
                if ($stmtInsert->execute()) {
                    // Enregistrer l'activité
                    $this->enregistrerActivite('configuration_budget_creee', [
                        'budget_total' => $budgetTotal,
                        'annee' => $annee
                    ]);
                    
                    repondreSucces([
                        'message' => 'Configuration du budget créée avec succès',
                        'budget_total' => $budgetTotal,
                        'annee' => $annee
                    ]);
                } else {
                    repondreErreur('Erreur lors de la création de la configuration', 500);
                }
            }

        } catch (Exception $e) {
            repondreErreur('Erreur lors de la configuration du budget', 500, $e->getMessage());
        }
    }

    /**
     * Obtenir la configuration du budget pour une année donnée
     */
    public function obtenirBudget() {
        try {
            $annee = $_GET['annee'] ?? date('Y');
            
            $sql = "SELECT budget_total, annee_budgetaire as annee, date_creation
                   FROM configuration_budget 
                   WHERE annee_budgetaire = :annee";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':annee', $annee);
            $stmt->execute();
            
            $config = $stmt->fetch();
            
            if ($config) {
                repondreSucces([
                    'budget_total' => (int) $config['budget_total'],
                    'description' => 'Budget participatif municipal',
                    'annee' => $config['annee'],
                    'date_creation' => $config['date_creation']
                ]);
            } else {
                // Retourner la configuration par défaut
                repondreSucces([
                    'budget_total' => 50000000,
                    'description' => 'Budget participatif municipal - Configuration par défaut',
                    'annee' => $annee,
                    'date_creation' => null
                ]);
            }

        } catch (Exception $e) {
            repondreErreur('Erreur lors de la récupération de la configuration', 500, $e->getMessage());
        }
    }

    /**
     * Obtenir toutes les configurations disponibles
     */
    public function listerConfigurations() {
        try {
            $sql = "SELECT cle, valeur, description, annee, date_creation, date_modification
                   FROM configuration 
                   ORDER BY annee DESC, cle ASC";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            
            $configurations = $stmt->fetchAll();
            
            repondreSucces($configurations);

        } catch (Exception $e) {
            repondreErreur('Erreur lors de la récupération des configurations', 500, $e->getMessage());
        }
    }

    /**
     * Définir une configuration générale
     */
    public function definirConfiguration() {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!isset($input['cle']) || !isset($input['valeur'])) {
                repondreErreur('La clé et la valeur sont requises', 400);
                return;
            }

            $cle = $input['cle'];
            $valeur = $input['valeur'];
            $description = $input['description'] ?? '';
            $annee = $input['annee'] ?? null;

            // Vérifier si la configuration existe déjà
            $sqlCheck = "SELECT id FROM configuration WHERE cle = :cle";
            $params = [':cle' => $cle];
            
            if ($annee) {
                $sqlCheck .= " AND annee = :annee";
                $params[':annee'] = $annee;
            } else {
                $sqlCheck .= " AND annee IS NULL";
            }
            
            $stmtCheck = $this->conn->prepare($sqlCheck);
            foreach ($params as $param => $value) {
                $stmtCheck->bindValue($param, $value);
            }
            $stmtCheck->execute();
            
            if ($stmtCheck->rowCount() > 0) {
                // Mise à jour
                $sqlUpdate = "UPDATE configuration 
                             SET valeur = :valeur, 
                                 description = :description,
                                 date_modification = NOW()
                             WHERE cle = :cle";
                
                if ($annee) {
                    $sqlUpdate .= " AND annee = :annee";
                } else {
                    $sqlUpdate .= " AND annee IS NULL";
                }
                
                $stmtUpdate = $this->conn->prepare($sqlUpdate);
                $stmtUpdate->bindParam(':valeur', $valeur);
                $stmtUpdate->bindParam(':description', $description);
                $stmtUpdate->bindParam(':cle', $cle);
                
                if ($annee) {
                    $stmtUpdate->bindParam(':annee', $annee);
                }
                
                $stmtUpdate->execute();
                
                repondreSucces(['message' => 'Configuration mise à jour avec succès']);
            } else {
                // Création
                $sqlInsert = "INSERT INTO configuration (cle, valeur, description, annee, date_creation) 
                             VALUES (:cle, :valeur, :description, :annee, NOW())";
                
                $stmtInsert = $this->conn->prepare($sqlInsert);
                $stmtInsert->bindParam(':cle', $cle);
                $stmtInsert->bindParam(':valeur', $valeur);
                $stmtInsert->bindParam(':description', $description);
                $stmtInsert->bindParam(':annee', $annee);
                
                $stmtInsert->execute();
                
                repondreSucces(['message' => 'Configuration créée avec succès']);
            }

            // Enregistrer l'activité
            $this->enregistrerActivite('configuration_modifiee', [
                'cle' => $cle,
                'valeur' => $valeur
            ]);

        } catch (Exception $e) {
            repondreErreur('Erreur lors de la définition de la configuration', 500, $e->getMessage());
        }
    }

    /**
     * Enregistrer une activité dans le journal
     */
    private function enregistrerActivite($typeOperation, $details = []) {
        try {
            // Récupérer l'utilisateur connecté depuis le token JWT
            $utilisateurId = $_SESSION['user_id'] ?? 1; // Fallback pour les tests
            
            $sql = "INSERT INTO journal_activite (utilisateur_id, type_operation, details, date_operation) 
                   VALUES (:utilisateur_id, :type_operation, :details, NOW())";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':utilisateur_id', $utilisateurId);
            $stmt->bindParam(':type_operation', $typeOperation);
            $stmt->bindParam(':details', json_encode($details));
            
            $stmt->execute();
        } catch (Exception $e) {
            // Log l'erreur mais ne pas faire échouer l'opération principale
            error_log("Erreur lors de l'enregistrement de l'activité: " . $e->getMessage());
        }
    }
}

// Fonctions utilitaires
function repondreSucces($data) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'data' => $data
    ]);
}

function repondreErreur($message, $code = 400, $details = null) {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => $message,
        'details' => $details
    ]);
}

// Traitement des requêtes
$api = new ConfigurationAPI();

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        $action = $_GET['action'] ?? 'obtenir_budget';
        
        switch ($action) {
            case 'obtenir_budget':
                $api->obtenirBudget();
                break;
            case 'lister':
                $api->listerConfigurations();
                break;
            default:
                repondreErreur('Action non reconnue', 400);
        }
        break;

    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        $action = $input['action'] ?? 'definir_configuration';
        
        switch ($action) {
            case 'definir_budget':
                $api->definirBudget();
                break;
            case 'definir_configuration':
                $api->definirConfiguration();
                break;
            default:
                repondreErreur('Action non reconnue', 400);
        }
        break;

    default:
        repondreErreur('Méthode non autorisée', 405);
}
?>
