<?php
/**
 * API de gestion des notifications
 * Gère l'affichage, le marquage et la création de notifications
 */

require_once '../config/database.php';
require_once '../config/constants.php';
require_once '../config/cors.php';
require_once '../utils/auth.php';

// Configuration CORS
configurerCORS();

// Connexion à la base de données
try {
    $database = new Database();
    $conn = $database->getConnection();
} catch (Exception $e) {
    repondreErreur('Erreur de connexion à la base de données', 500);
}

// Traitement des requêtes
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

switch ($method) {
    case 'GET':
        $user = check_session();
        if ($action === 'liste') {
            obtenirNotificationsUtilisateur($conn, $user);
        } elseif ($action === 'non_lues') {
            compterNotificationsNonLues($conn, $user);
        } elseif ($action === 'lister') {
            obtenirNotificationsUtilisateur($conn, $user); // Alias pour compatibilité
        } else {
            repondreErreur('Action non supportée', 400);
        }
        break;
        
    case 'POST':
        $user = check_session();
        $input = json_decode(file_get_contents('php://input'), true);
        
        if ($action === 'creer') {
            if ($user['role'] !== 'admin' && $user['role'] !== 'municipalite') {
                repondreErreur('Accès non autorisé pour cette action', 403);
            }
            creerNotification($conn, $input);
        } else {
            repondreErreur('Action non supportée', 400);
        }
        break;
        
    case 'PUT':
        $user = check_session();
        $input = json_decode(file_get_contents('php://input'), true);
        
        if ($action === 'marquer_lue') {
            marquerNotificationLue($conn, $input, $user);
        } elseif ($action === 'marquer_toutes_lues') {
            marquerToutesNotificationsLues($conn, $input, $user);
        } else {
            repondreErreur('Action non supportée', 400);
        }
        break;
        
    case 'DELETE':
        $user = check_session();
        if ($action === 'supprimer') {
            supprimerNotification($conn, $_GET, $user);
        } else {
            repondreErreur('Action non supportée', 400);
        }
        break;
        
    default:
        repondreErreur('Méthode non supportée', 405);
}

/**
 * Obtenir les notifications d'un utilisateur
 */
function obtenirNotificationsUtilisateur($conn, $user) {
    $utilisateur_id = $user['id'];
    $type = $_GET['type'] ?? '';
    $lue = $_GET['lue'] ?? '';
    $priorite = $_GET['priorite'] ?? '';
    $page = max(1, intval($_GET['page'] ?? 1));
    $limite = min(50, max(10, intval($_GET['limite'] ?? 20)));
    $offset = ($page - 1) * $limite;
    
    if (!$utilisateur_id) {
        repondreErreur('ID utilisateur requis', 400);
    }
    
    try {
        $sql = "SELECT 
                    n.id,
                    n.type,
                    n.titre,
                    n.message,
                    n.priorite,
                    n.lue,
                    n.date_creation,
                    n.date_lecture
                FROM notifications n
                WHERE n.utilisateur_id = :utilisateur_id";
        
        $params = [':utilisateur_id' => $utilisateur_id];
        
        // Filtres optionnels
        if (!empty($type)) {
            $sql .= " AND n.type = :type";
            $params[':type'] = $type;
        }
        
        if ($lue !== '') {
            $sql .= " AND n.lue = :lue";
            $params[':lue'] = $lue === 'true' ? 1 : 0;
        }
        
        if (!empty($priorite)) {
            $sql .= " AND n.priorite = :priorite";
            $params[':priorite'] = $priorite;
        }
        
        $sql .= " ORDER BY n.date_creation DESC LIMIT :limite OFFSET :offset";
        
        $stmt = $conn->prepare($sql);
        
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        
        $stmt->execute();
        $notifications = $stmt->fetchAll();
        
        // Compter le total
        $sqlCount = "SELECT COUNT(*) as total FROM notifications n WHERE n.utilisateur_id = :utilisateur_id";
        $paramsCount = [':utilisateur_id' => $utilisateur_id];
        
        if (!empty($type)) {
            $sqlCount .= " AND n.type = :type";
            $paramsCount[':type'] = $type;
        }
        
        if ($lue !== '') {
            $sqlCount .= " AND n.lue = :lue";
            $paramsCount[':lue'] = $lue === 'true' ? 1 : 0;
        }
        
        if (!empty($priorite)) {
            $sqlCount .= " AND n.priorite = :priorite";
            $paramsCount[':priorite'] = $priorite;
        }
        
        $stmtCount = $conn->prepare($sqlCount);
        foreach ($paramsCount as $key => $value) {
            $stmtCount->bindValue($key, $value);
        }
        $stmtCount->execute();
        $total = $stmtCount->fetch()['total'];
        
        // Statistiques par type
        $sqlStats = "SELECT 
                        type,
                        COUNT(*) as total,
                        SUM(CASE WHEN lue = 0 THEN 1 ELSE 0 END) as non_lues,
                        SUM(CASE WHEN priorite = 'haute' THEN 1 ELSE 0 END) as importantes
                     FROM notifications 
                     WHERE utilisateur_id = :utilisateur_id 
                     GROUP BY type";
        
        $stmtStats = $conn->prepare($sqlStats);
        $stmtStats->bindValue(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
        $stmtStats->execute();
        $statistiques = $stmtStats->fetchAll();
        
        repondreSucces([
            'notifications' => $notifications,
            'pagination' => [
                'page' => $page,
                'limite' => $limite,
                'total' => $total,
                'pages' => ceil($total / $limite)
            ],
            'statistiques' => $statistiques
        ]);
        
    } catch (Exception $e) {
        error_log("Erreur lors de la récupération des notifications: " . $e->getMessage());
        repondreErreur('Erreur lors de la récupération des notifications', 500);
    }
}

/**
 * Compter les notifications non lues
 */
function compterNotificationsNonLues($conn, $user) {
    $utilisateur_id = $user['id'];
    
    try {
        $sql = "SELECT COUNT(*) as non_lues FROM notifications 
                WHERE utilisateur_id = :utilisateur_id AND lue = 0";
        
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
        $stmt->execute();
        
        $result = $stmt->fetch();
        
        repondreSucces([
            'non_lues' => $result['non_lues']
        ]);
        
    } catch (Exception $e) {
        error_log("Erreur lors du comptage des notifications: " . $e->getMessage());
        repondreErreur('Erreur lors du comptage', 500);
    }
}

/**
 * Marquer une notification comme lue
 */
function marquerNotificationLue($conn, $input, $user) {
    $notification_id = $input['notification_id'] ?? null;
    $utilisateur_id = $user['id'];
    
    if (!$notification_id || !$utilisateur_id) {
        repondreErreur('Paramètres manquants', 400);
    }
    
    try {
        $sql = "UPDATE notifications 
                SET lue = 1, date_lecture = NOW() 
                WHERE id = :notification_id AND utilisateur_id = :utilisateur_id AND lue = 0";
        
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':notification_id', $notification_id, PDO::PARAM_INT);
        $stmt->bindValue(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
        $stmt->execute();
        
        $affected = $stmt->rowCount();
        
        if ($affected === 0) {
            repondreErreur('Notification introuvable ou déjà lue', 404);
        }
        
        repondreSucces([
            'message' => 'Notification marquée comme lue',
            'notification_id' => $notification_id
        ]);
        
    } catch (Exception $e) {
        error_log("Erreur lors du marquage de la notification: " . $e->getMessage());
        repondreErreur('Erreur lors du marquage', 500);
    }
}

/**
 * Marquer toutes les notifications comme lues
 */
function marquerToutesNotificationsLues($conn, $input, $user) {
    $utilisateur_id = $user['id'];
    
    try {
        $sql = "UPDATE notifications 
                SET lue = 1, date_lecture = NOW() 
                WHERE utilisateur_id = :utilisateur_id AND lue = 0";
        
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
        $stmt->execute();
        
        $affected = $stmt->rowCount();
        
        repondreSucces([
            'message' => 'Toutes les notifications ont été marquées comme lues',
            'notifications_mises_a_jour' => $affected
        ]);
        
    } catch (Exception $e) {
        error_log("Erreur lors du marquage global: " . $e->getMessage());
        repondreErreur('Erreur lors du marquage', 500);
    }
}

/**
 * Créer une nouvelle notification
 */
function creerNotification($conn, $input) {
    $utilisateur_id = $input['utilisateur_id'] ?? null;
    $type = $input['type'] ?? 'systeme';
    $titre = trim($input['titre'] ?? '');
    $message = trim($input['message'] ?? '');
    $priorite = $input['priorite'] ?? 'normale';
    
    if (!$utilisateur_id || empty($titre) || empty($message)) {
        repondreErreur('Paramètres manquants', 400);
    }
    
    if (!in_array($type, ['compte', 'projet', 'vote', 'avertissement', 'systeme', 'document'])) {
        repondreErreur('Type de notification invalide', 400);
    }
    
    if (!in_array($priorite, ['normale', 'haute'])) {
        repondreErreur('Priorité invalide', 400);
    }
    
    try {
        $sql = "INSERT INTO notifications 
                (utilisateur_id, type, titre, message, priorite)
                VALUES (:utilisateur_id, :type, :titre, :message, :priorite)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
        $stmt->bindValue(':type', $type);
        $stmt->bindValue(':titre', $titre);
        $stmt->bindValue(':message', $message);
        $stmt->bindValue(':priorite', $priorite);
        
        $stmt->execute();
        $notification_id = $conn->lastInsertId();
        
        repondreSucces([
            'message' => 'Notification créée avec succès',
            'notification_id' => $notification_id
        ]);
        
    } catch (Exception $e) {
        error_log("Erreur lors de la création de la notification: " . $e->getMessage());
        repondreErreur('Erreur lors de la création', 500);
    }
}

/**
 * Supprimer une notification
 */
function supprimerNotification($conn, $input, $user) {
    $notification_id = $input['notification_id'] ?? null;
    $utilisateur_id = $user['id'];
    
    if (!$notification_id || !$utilisateur_id) {
        repondreErreur('Paramètres manquants', 400);
    }
    
    try {
        $sql = "DELETE FROM notifications 
                WHERE id = :notification_id AND utilisateur_id = :utilisateur_id";
        
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':notification_id', $notification_id, PDO::PARAM_INT);
        $stmt->bindValue(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
        $stmt->execute();
        
        if ($stmt->rowCount() === 0) {
            repondreErreur('Notification introuvable', 404);
        }
        
        repondreSucces([
            'message' => 'Notification supprimée avec succès'
        ]);
        
    } catch (Exception $e) {
        error_log("Erreur lors de la suppression: " . $e->getMessage());
        repondreErreur('Erreur lors de la suppression', 500);
    }
}
?>
