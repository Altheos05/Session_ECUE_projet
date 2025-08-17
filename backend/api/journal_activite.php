<?php
require_once '../config/database.php';
require_once '../config/auth.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: http://localhost:3000');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Credentials: true');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Vérifier l'authentification et les permissions administrateur
$auth = verifierAuthentification();
if (!$auth['success']) {
    http_response_code(401);
    echo json_encode(['error' => 'Non authentifié']);
    exit;
}

if ($auth['user']['role'] !== 'administrateur') {
    http_response_code(403);
    echo json_encode(['error' => 'Accès refusé. Droits administrateur requis.']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$pathParts = explode('/', trim($path, '/'));

try {
    $pdo = getDBConnection();
    
    switch ($method) {
        case 'GET':
            if (isset($_GET['action']) && $_GET['action'] === 'statistiques') {
                getStatistiquesActivite($pdo);
            } else {
                getJournalActivite($pdo);
            }
            break;
            
        case 'POST':
            if (isset($_GET['action']) && $_GET['action'] === 'annuler') {
                annulerAction($pdo);
            } else {
                ajouterActivite($pdo);
            }
            break;
            
        case 'DELETE':
            supprimerActivite($pdo);
            break;
            
        default:
            http_response_code(405);
            echo json_encode(['error' => 'Méthode non autorisée']);
            break;
    }
    
} catch (Exception $e) {
    error_log("Erreur API journal_activite: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Erreur serveur interne']);
}

function getJournalActivite($pdo) {
    try {
        // Paramètres de pagination
        $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
        $parPage = isset($_GET['par_page']) ? min(100, max(10, intval($_GET['par_page']))) : 20;
        $offset = ($page - 1) * $parPage;
        
        // Filtres
        $conditions = [];
        $params = [];
        
        if (!empty($_GET['type_action'])) {
            $conditions[] = "ja.type_action = :type_action";
            $params[':type_action'] = $_GET['type_action'];
        }
        
        if (!empty($_GET['utilisateur'])) {
            $conditions[] = "(u.nom LIKE :utilisateur OR u.prenom LIKE :utilisateur OR u.email LIKE :utilisateur)";
            $params[':utilisateur'] = '%' . $_GET['utilisateur'] . '%';
        }
        
        if (!empty($_GET['date_debut'])) {
            $conditions[] = "DATE(ja.date_action) >= :date_debut";
            $params[':date_debut'] = $_GET['date_debut'];
        }
        
        if (!empty($_GET['date_fin'])) {
            $conditions[] = "DATE(ja.date_action) <= :date_fin";
            $params[':date_fin'] = $_GET['date_fin'];
        }
        
        if (!empty($_GET['critique'])) {
            $conditions[] = "ja.critique = :critique";
            $params[':critique'] = $_GET['critique'] === 'true' ? 1 : 0;
        }
        
        $whereClause = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';
        
        // Compter le total
        $countSql = "
            SELECT COUNT(*) as total
            FROM journal_activite ja
            LEFT JOIN utilisateurs u ON ja.utilisateur_id = u.id
            $whereClause
        ";
        
        $countStmt = $pdo->prepare($countSql);
        $countStmt->execute($params);
        $total = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Récupérer les données
        $sql = "
            SELECT 
                ja.id,
                ja.type_action,
                ja.titre,
                ja.description,
                ja.details,
                ja.date_action,
                ja.ip_address,
                ja.critique,
                ja.peut_annuler,
                ja.annule,
                u.nom,
                u.prenom,
                u.email,
                u.role,
                CONCAT(u.prenom, ' ', u.nom) as utilisateur
            FROM journal_activite ja
            LEFT JOIN utilisateurs u ON ja.utilisateur_id = u.id
            $whereClause
            ORDER BY ja.date_action DESC
            LIMIT :limit OFFSET :offset
        ";
        
        $stmt = $pdo->prepare($sql);
        
        // Ajouter les paramètres de pagination
        $params[':limit'] = $parPage;
        $params[':offset'] = $offset;
        
        $stmt->execute($params);
        $activites = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Formater les données
        foreach ($activites as &$activite) {
            $activite['critique'] = (bool)$activite['critique'];
            $activite['peut_annuler'] = (bool)$activite['peut_annuler'];
            $activite['annule'] = (bool)$activite['annule'];
            
            // Déterminer si l'action peut encore être annulée
            if ($activite['peut_annuler'] && !$activite['annule']) {
                // Vérifier si l'action n'est pas trop ancienne (par exemple, 24h)
                $dateAction = new DateTime($activite['date_action']);
                $maintenant = new DateTime();
                $diff = $maintenant->diff($dateAction);
                
                if ($diff->days > 1) {
                    $activite['peut_annuler'] = false;
                }
            }
        }
        
        $totalPages = ceil($total / $parPage);
        
        echo json_encode([
            'success' => true,
            'data' => $activites,
            'pagination' => [
                'page' => $page,
                'par_page' => $parPage,
                'total' => intval($total),
                'total_pages' => $totalPages
            ]
        ]);
        
    } catch (Exception $e) {
        error_log("Erreur getJournalActivite: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Erreur lors de la récupération du journal']);
    }
}

function getStatistiquesActivite($pdo) {
    try {
        $today = date('Y-m-d');
        
        // Actions aujourd'hui
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as count 
            FROM journal_activite 
            WHERE DATE(date_action) = :today
        ");
        $stmt->execute([':today' => $today]);
        $actionsAujourdhui = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // Utilisateurs actifs (ayant fait une action dans les 7 derniers jours)
        $stmt = $pdo->prepare("
            SELECT COUNT(DISTINCT utilisateur_id) as count 
            FROM journal_activite 
            WHERE date_action >= DATE_SUB(NOW(), INTERVAL 7 DAY)
        ");
        $stmt->execute();
        $utilisateursActifs = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // Actions critiques (dans les 30 derniers jours)
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as count 
            FROM journal_activite 
            WHERE critique = 1 AND date_action >= DATE_SUB(NOW(), INTERVAL 30 DAY)
        ");
        $stmt->execute();
        $actionsCritiques = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // Actions annulées (dans les 30 derniers jours)
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as count 
            FROM journal_activite 
            WHERE annule = 1 AND date_action >= DATE_SUB(NOW(), INTERVAL 30 DAY)
        ");
        $stmt->execute();
        $actionsAnnulees = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // Répartition par type d'action (7 derniers jours)
        $stmt = $pdo->prepare("
            SELECT type_action, COUNT(*) as count 
            FROM journal_activite 
            WHERE date_action >= DATE_SUB(NOW(), INTERVAL 7 DAY)
            GROUP BY type_action
            ORDER BY count DESC
        ");
        $stmt->execute();
        $repartitionTypes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true,
            'data' => [
                'actions_aujourdhui' => intval($actionsAujourdhui),
                'utilisateurs_actifs' => intval($utilisateursActifs),
                'actions_critiques' => intval($actionsCritiques),
                'actions_annulees' => intval($actionsAnnulees),
                'repartition_types' => $repartitionTypes
            ]
        ]);
        
    } catch (Exception $e) {
        error_log("Erreur getStatistiquesActivite: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Erreur lors de la récupération des statistiques']);
    }
}

function ajouterActivite($pdo) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input) {
            http_response_code(400);
            echo json_encode(['error' => 'Données JSON invalides']);
            return;
        }
        
        // Validation des champs requis
        $champsRequis = ['type_action', 'titre', 'description', 'utilisateur_id'];
        foreach ($champsRequis as $champ) {
            if (empty($input[$champ])) {
                http_response_code(400);
                echo json_encode(['error' => "Le champ '$champ' est requis"]);
                return;
            }
        }
        
        // Insérer l'activité
        $sql = "
            INSERT INTO journal_activite (
                type_action, titre, description, details, 
                utilisateur_id, ip_address, critique, peut_annuler
            ) VALUES (
                :type_action, :titre, :description, :details,
                :utilisateur_id, :ip_address, :critique, :peut_annuler
            )
        ";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':type_action' => $input['type_action'],
            ':titre' => $input['titre'],
            ':description' => $input['description'],
            ':details' => $input['details'] ?? null,
            ':utilisateur_id' => $input['utilisateur_id'],
            ':ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ':critique' => isset($input['critique']) ? (bool)$input['critique'] : false,
            ':peut_annuler' => isset($input['peut_annuler']) ? (bool)$input['peut_annuler'] : false
        ]);
        
        $activiteId = $pdo->lastInsertId();
        
        echo json_encode([
            'success' => true,
            'message' => 'Activité ajoutée avec succès',
            'id' => $activiteId
        ]);
        
    } catch (Exception $e) {
        error_log("Erreur ajouterActivite: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Erreur lors de l\'ajout de l\'activité']);
    }
}

function annulerAction($pdo) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input || empty($input['activite_id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'ID d\'activité requis']);
            return;
        }
        
        $activiteId = $input['activite_id'];
        $motifAnnulation = $input['motif'] ?? 'Annulation administrative';
        
        // Vérifier que l'activité existe et peut être annulée
        $stmt = $pdo->prepare("
            SELECT id, type_action, titre, peut_annuler, annule 
            FROM journal_activite 
            WHERE id = :id
        ");
        $stmt->execute([':id' => $activiteId]);
        $activite = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$activite) {
            http_response_code(404);
            echo json_encode(['error' => 'Activité non trouvée']);
            return;
        }
        
        if (!$activite['peut_annuler']) {
            http_response_code(400);
            echo json_encode(['error' => 'Cette activité ne peut pas être annulée']);
            return;
        }
        
        if ($activite['annule']) {
            http_response_code(400);
            echo json_encode(['error' => 'Cette activité a déjà été annulée']);
            return;
        }
        
        // Marquer comme annulée
        $stmt = $pdo->prepare("
            UPDATE journal_activite 
            SET annule = 1, motif_annulation = :motif, date_annulation = NOW()
            WHERE id = :id
        ");
        $stmt->execute([
            ':id' => $activiteId,
            ':motif' => $motifAnnulation
        ]);
        
        // Enregistrer l'action d'annulation
        global $auth;
        $stmt = $pdo->prepare("
            INSERT INTO journal_activite (
                type_action, titre, description, utilisateur_id, 
                ip_address, critique, peut_annuler
            ) VALUES (
                'annulation', 'Annulation d\'action', :description,
                :utilisateur_id, :ip_address, 1, 0
            )
        ");
        $stmt->execute([
            ':description' => "Annulation de l'action: {$activite['titre']} (ID: {$activiteId}). Motif: {$motifAnnulation}",
            ':utilisateur_id' => $auth['user']['id'],
            ':ip_address' => $_SERVER['REMOTE_ADDR'] ?? null
        ]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Action annulée avec succès'
        ]);
        
    } catch (Exception $e) {
        error_log("Erreur annulerAction: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Erreur lors de l\'annulation']);
    }
}

function supprimerActivite($pdo) {
    try {
        $activiteId = $_GET['id'] ?? null;
        
        if (!$activiteId) {
            http_response_code(400);
            echo json_encode(['error' => 'ID d\'activité requis']);
            return;
        }
        
        // Vérifier que l'activité existe
        $stmt = $pdo->prepare("SELECT id, titre FROM journal_activite WHERE id = :id");
        $stmt->execute([':id' => $activiteId]);
        $activite = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$activite) {
            http_response_code(404);
            echo json_encode(['error' => 'Activité non trouvée']);
            return;
        }
        
        // Supprimer l'activité (soft delete)
        $stmt = $pdo->prepare("
            UPDATE journal_activite 
            SET supprime = 1, date_suppression = NOW()
            WHERE id = :id
        ");
        $stmt->execute([':id' => $activiteId]);
        
        // Enregistrer l'action de suppression
        global $auth;
        $stmt = $pdo->prepare("
            INSERT INTO journal_activite (
                type_action, titre, description, utilisateur_id, 
                ip_address, critique, peut_annuler
            ) VALUES (
                'suppression', 'Suppression d\'entrée du journal', :description,
                :utilisateur_id, :ip_address, 1, 0
            )
        ");
        $stmt->execute([
            ':description' => "Suppression de l'entrée du journal: {$activite['titre']} (ID: {$activiteId})",
            ':utilisateur_id' => $auth['user']['id'],
            ':ip_address' => $_SERVER['REMOTE_ADDR'] ?? null
        ]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Activité supprimée avec succès'
        ]);
        
    } catch (Exception $e) {
        error_log("Erreur supprimerActivite: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Erreur lors de la suppression']);
    }
}
?>
