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

// Vérifier l'authentification et les permissions
$auth = verifierAuthentification();
if (!$auth['success']) {
    http_response_code(401);
    echo json_encode(['error' => 'Non authentifié']);
    exit;
}

if (!in_array($auth['user']['role'], ['administrateur', 'municipalite'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Accès refusé. Droits administrateur ou municipalité requis.']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

try {
    $pdo = getDBConnection();
    
    switch ($method) {
        case 'GET':
            if (isset($_GET['action'])) {
                switch ($_GET['action']) {
                    case 'liste':
                        getListeUtilisateurs($pdo);
                        break;
                    case 'statistiques':
                        getStatistiquesUtilisateurs($pdo);
                        break;
                    case 'details':
                        getDetailsUtilisateur($pdo);
                        break;
                    default:
                        http_response_code(400);
                        echo json_encode(['error' => 'Action non reconnue']);
                }
            } else {
                getListeUtilisateurs($pdo);
            }
            break;
            
        case 'POST':
            if (isset($_GET['action'])) {
                switch ($_GET['action']) {
                    case 'suspendre':
                        suspendreUtilisateur($pdo);
                        break;
                    case 'reactiver':
                        reactiverUtilisateur($pdo);
                        break;
                    case 'avertissement':
                        ajouterAvertissement($pdo);
                        break;
                    case 'agent':
                        ajouterAgent($pdo);
                        break;
                    default:
                        http_response_code(400);
                        echo json_encode(['error' => 'Action non reconnue']);
                }
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Action requise']);
            }
            break;
            
        case 'PUT':
            modifierUtilisateur($pdo);
            break;
            
        case 'DELETE':
            supprimerUtilisateur($pdo);
            break;
            
        default:
            http_response_code(405);
            echo json_encode(['error' => 'Méthode non autorisée']);
            break;
    }
    
} catch (Exception $e) {
    error_log("Erreur API gestion_utilisateurs: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Erreur serveur interne']);
}

function getListeUtilisateurs($pdo) {
    try {
        // Paramètres de pagination et filtres
        $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
        $parPage = isset($_GET['par_page']) ? min(100, max(10, intval($_GET['par_page']))) : 20;
        $offset = ($page - 1) * $parPage;
        
        $conditions = [];
        $params = [];
        
        // Filtres
        if (!empty($_GET['role'])) {
            $conditions[] = "u.role = :role";
            $params[':role'] = $_GET['role'];
        }
        
        if (!empty($_GET['statut'])) {
            $conditions[] = "u.statut = :statut";
            $params[':statut'] = $_GET['statut'];
        }
        
        if (!empty($_GET['recherche'])) {
            $conditions[] = "(u.nom LIKE :recherche OR u.prenom LIKE :recherche OR u.email LIKE :recherche)";
            $params[':recherche'] = '%' . $_GET['recherche'] . '%';
        }
        
        if (!empty($_GET['quartier'])) {
            $conditions[] = "u.quartier = :quartier";
            $params[':quartier'] = $_GET['quartier'];
        }
        
        $whereClause = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';
        
        // Compter le total
        $countSql = "SELECT COUNT(*) as total FROM utilisateurs u $whereClause";
        $countStmt = $pdo->prepare($countSql);
        $countStmt->execute($params);
        $total = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Récupérer les utilisateurs avec leurs avertissements
        $sql = "
            SELECT 
                u.id,
                u.nom,
                u.prenom,
                u.email,
                u.telephone,
                u.quartier,
                u.role,
                u.statut,
                u.date_inscription,
                u.date_validation,
                u.derniere_connexion,
                COUNT(a.id) as nb_avertissements,
                MAX(a.date_avertissement) as dernier_avertissement
            FROM utilisateurs u
            LEFT JOIN avertissements a ON u.id = a.utilisateur_id AND a.actif = 1
            $whereClause
            GROUP BY u.id
            ORDER BY u.date_inscription DESC
            LIMIT :limit OFFSET :offset
        ";
        
        $stmt = $pdo->prepare($sql);
        $params[':limit'] = $parPage;
        $params[':offset'] = $offset;
        $stmt->execute($params);
        $utilisateurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Formater les données
        foreach ($utilisateurs as &$utilisateur) {
            $utilisateur['nb_avertissements'] = intval($utilisateur['nb_avertissements']);
            $utilisateur['peut_etre_suspendu'] = $utilisateur['statut'] === 'actif';
            $utilisateur['peut_etre_reactive'] = $utilisateur['statut'] === 'suspendu';
        }
        
        $totalPages = ceil($total / $parPage);
        
        echo json_encode([
            'success' => true,
            'data' => $utilisateurs,
            'pagination' => [
                'page' => $page,
                'par_page' => $parPage,
                'total' => intval($total),
                'total_pages' => $totalPages
            ]
        ]);
        
    } catch (Exception $e) {
        error_log("Erreur getListeUtilisateurs: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Erreur lors de la récupération des utilisateurs']);
    }
}

function getStatistiquesUtilisateurs($pdo) {
    try {
        // Statistiques générales
        $stats = [];
        
        // Total utilisateurs par statut
        $stmt = $pdo->prepare("
            SELECT statut, COUNT(*) as count 
            FROM utilisateurs 
            GROUP BY statut
        ");
        $stmt->execute();
        $statutsData = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($statutsData as $statut) {
            $stats['utilisateurs_' . $statut['statut']] = intval($statut['count']);
        }
        
        // Total par rôle
        $stmt = $pdo->prepare("
            SELECT role, COUNT(*) as count 
            FROM utilisateurs 
            GROUP BY role
        ");
        $stmt->execute();
        $rolesData = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($rolesData as $role) {
            $stats['role_' . $role['role']] = intval($role['count']);
        }
        
        // Utilisateurs avec avertissements
        $stmt = $pdo->prepare("
            SELECT COUNT(DISTINCT u.id) as count
            FROM utilisateurs u
            INNER JOIN avertissements a ON u.id = a.utilisateur_id
            WHERE a.actif = 1
        ");
        $stmt->execute();
        $stats['utilisateurs_avec_avertissements'] = intval($stmt->fetch(PDO::FETCH_ASSOC)['count']);
        
        // Nouvelles inscriptions (7 derniers jours)
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as count
            FROM utilisateurs
            WHERE date_inscription >= DATE_SUB(NOW(), INTERVAL 7 DAY)
        ");
        $stmt->execute();
        $stats['nouvelles_inscriptions_7j'] = intval($stmt->fetch(PDO::FETCH_ASSOC)['count']);
        
        // Utilisateurs actifs (connectés dans les 30 derniers jours)
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as count
            FROM utilisateurs
            WHERE derniere_connexion >= DATE_SUB(NOW(), INTERVAL 30 DAY)
        ");
        $stmt->execute();
        $stats['utilisateurs_actifs_30j'] = intval($stmt->fetch(PDO::FETCH_ASSOC)['count']);
        
        echo json_encode([
            'success' => true,
            'data' => $stats
        ]);
        
    } catch (Exception $e) {
        error_log("Erreur getStatistiquesUtilisateurs: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Erreur lors de la récupération des statistiques']);
    }
}

function suspendreUtilisateur($pdo) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input || empty($input['utilisateur_id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'ID utilisateur requis']);
            return;
        }
        
        $utilisateurId = $input['utilisateur_id'];
        $motif = $input['motif'] ?? 'Suspension administrative';
        $duree = $input['duree'] ?? null; // en jours, null = indéfinie
        
        // Vérifier que l'utilisateur existe et n'est pas déjà suspendu
        $stmt = $pdo->prepare("
            SELECT id, nom, prenom, email, statut, role 
            FROM utilisateurs 
            WHERE id = :id
        ");
        $stmt->execute([':id' => $utilisateurId]);
        $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$utilisateur) {
            http_response_code(404);
            echo json_encode(['error' => 'Utilisateur non trouvé']);
            return;
        }
        
        if ($utilisateur['statut'] === 'suspendu') {
            http_response_code(400);
            echo json_encode(['error' => 'Utilisateur déjà suspendu']);
            return;
        }
        
        if ($utilisateur['role'] === 'administrateur') {
            http_response_code(403);
            echo json_encode(['error' => 'Impossible de suspendre un administrateur']);
            return;
        }
        
        $pdo->beginTransaction();
        
        try {
            // Mettre à jour le statut
            $dateFin = null;
            if ($duree) {
                $dateFin = date('Y-m-d H:i:s', strtotime("+{$duree} days"));
            }
            
            $stmt = $pdo->prepare("
                UPDATE utilisateurs 
                SET statut = 'suspendu', date_suspension = NOW()
                WHERE id = :id
            ");
            $stmt->execute([':id' => $utilisateurId]);
            
            // Enregistrer la suspension
            $stmt = $pdo->prepare("
                INSERT INTO suspensions (
                    utilisateur_id, motif, date_debut, date_fin, 
                    administrateur_id, actif
                ) VALUES (
                    :utilisateur_id, :motif, NOW(), :date_fin,
                    :admin_id, 1
                )
            ");
            $stmt->execute([
                ':utilisateur_id' => $utilisateurId,
                ':motif' => $motif,
                ':date_fin' => $dateFin,
                ':admin_id' => $GLOBALS['auth']['user']['id']
            ]);
            
            // Enregistrer dans le journal d'activité
            $stmt = $pdo->prepare("
                INSERT INTO journal_activite (
                    type_action, titre, description, utilisateur_id,
                    ip_address, critique, peut_annuler
                ) VALUES (
                    'suspension', 'Suspension utilisateur', :description,
                    :admin_id, :ip_address, 1, 1
                )
            ");
            $stmt->execute([
                ':description' => "Suspension de {$utilisateur['prenom']} {$utilisateur['nom']} ({$utilisateur['email']}). Motif: {$motif}",
                ':admin_id' => $GLOBALS['auth']['user']['id'],
                ':ip_address' => $_SERVER['REMOTE_ADDR'] ?? null
            ]);
            
            // Créer une notification pour l'utilisateur suspendu
            $stmt = $pdo->prepare("
                INSERT INTO notifications (
                    utilisateur_id, type, titre, message, priorite
                ) VALUES (
                    :utilisateur_id, 'suspension', 'Compte suspendu', :message, 'haute'
                )
            ");
            $stmt->execute([
                ':utilisateur_id' => $utilisateurId,
                ':message' => "Votre compte a été suspendu. Motif: {$motif}" . ($dateFin ? " Fin de suspension: " . date('d/m/Y H:i', strtotime($dateFin)) : "")
            ]);
            
            $pdo->commit();
            
            echo json_encode([
                'success' => true,
                'message' => 'Utilisateur suspendu avec succès'
            ]);
            
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
        
    } catch (Exception $e) {
        error_log("Erreur suspendreUtilisateur: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Erreur lors de la suspension']);
    }
}

function reactiverUtilisateur($pdo) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input || empty($input['utilisateur_id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'ID utilisateur requis']);
            return;
        }
        
        $utilisateurId = $input['utilisateur_id'];
        $motif = $input['motif'] ?? 'Réactivation administrative';
        
        // Vérifier que l'utilisateur existe et est suspendu
        $stmt = $pdo->prepare("
            SELECT id, nom, prenom, email, statut 
            FROM utilisateurs 
            WHERE id = :id
        ");
        $stmt->execute([':id' => $utilisateurId]);
        $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$utilisateur) {
            http_response_code(404);
            echo json_encode(['error' => 'Utilisateur non trouvé']);
            return;
        }
        
        if ($utilisateur['statut'] !== 'suspendu') {
            http_response_code(400);
            echo json_encode(['error' => 'Utilisateur non suspendu']);
            return;
        }
        
        $pdo->beginTransaction();
        
        try {
            // Réactiver l'utilisateur
            $stmt = $pdo->prepare("
                UPDATE utilisateurs 
                SET statut = 'actif', date_suspension = NULL
                WHERE id = :id
            ");
            $stmt->execute([':id' => $utilisateurId]);
            
            // Désactiver les suspensions actives
            $stmt = $pdo->prepare("
                UPDATE suspensions 
                SET actif = 0, date_fin = NOW(), motif_fin = :motif
                WHERE utilisateur_id = :utilisateur_id AND actif = 1
            ");
            $stmt->execute([
                ':utilisateur_id' => $utilisateurId,
                ':motif' => $motif
            ]);
            
            // Enregistrer dans le journal d'activité
            $stmt = $pdo->prepare("
                INSERT INTO journal_activite (
                    type_action, titre, description, utilisateur_id,
                    ip_address, critique, peut_annuler
                ) VALUES (
                    'reactivation', 'Réactivation utilisateur', :description,
                    :admin_id, :ip_address, 0, 1
                )
            ");
            $stmt->execute([
                ':description' => "Réactivation de {$utilisateur['prenom']} {$utilisateur['nom']} ({$utilisateur['email']}). Motif: {$motif}",
                ':admin_id' => $GLOBALS['auth']['user']['id'],
                ':ip_address' => $_SERVER['REMOTE_ADDR'] ?? null
            ]);
            
            // Créer une notification pour l'utilisateur réactivé
            $stmt = $pdo->prepare("
                INSERT INTO notifications (
                    utilisateur_id, type, titre, message, priorite
                ) VALUES (
                    :utilisateur_id, 'reactivation', 'Compte réactivé', :message, 'normale'
                )
            ");
            $stmt->execute([
                ':utilisateur_id' => $utilisateurId,
                ':message' => "Votre compte a été réactivé. {$motif}"
            ]);
            
            $pdo->commit();
            
            echo json_encode([
                'success' => true,
                'message' => 'Utilisateur réactivé avec succès'
            ]);
            
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
        
    } catch (Exception $e) {
        error_log("Erreur reactiverUtilisateur: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Erreur lors de la réactivation']);
    }
}

function ajouterAvertissement($pdo) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input || empty($input['utilisateur_id']) || empty($input['motif'])) {
            http_response_code(400);
            echo json_encode(['error' => 'ID utilisateur et motif requis']);
            return;
        }
        
        $utilisateurId = $input['utilisateur_id'];
        $motif = $input['motif'];
        $details = $input['details'] ?? '';
        
        // Vérifier que l'utilisateur existe
        $stmt = $pdo->prepare("
            SELECT id, nom, prenom, email, statut 
            FROM utilisateurs 
            WHERE id = :id
        ");
        $stmt->execute([':id' => $utilisateurId]);
        $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$utilisateur) {
            http_response_code(404);
            echo json_encode(['error' => 'Utilisateur non trouvé']);
            return;
        }
        
        $pdo->beginTransaction();
        
        try {
            // Ajouter l'avertissement
            $stmt = $pdo->prepare("
                INSERT INTO avertissements (
                    utilisateur_id, motif, details, administrateur_id, actif
                ) VALUES (
                    :utilisateur_id, :motif, :details, :admin_id, 1
                )
            ");
            $stmt->execute([
                ':utilisateur_id' => $utilisateurId,
                ':motif' => $motif,
                ':details' => $details,
                ':admin_id' => $GLOBALS['auth']['user']['id']
            ]);
            
            // Compter les avertissements actifs
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as count 
                FROM avertissements 
                WHERE utilisateur_id = :utilisateur_id AND actif = 1
            ");
            $stmt->execute([':utilisateur_id' => $utilisateurId]);
            $nbAvertissements = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
            
            // Si 3 avertissements, suspension automatique
            if ($nbAvertissements >= 3) {
                $stmt = $pdo->prepare("
                    UPDATE utilisateurs 
                    SET statut = 'suspendu', date_suspension = NOW()
                    WHERE id = :id
                ");
                $stmt->execute([':id' => $utilisateurId]);
                
                // Enregistrer la suspension automatique
                $stmt = $pdo->prepare("
                    INSERT INTO suspensions (
                        utilisateur_id, motif, date_debut, 
                        administrateur_id, actif, automatique
                    ) VALUES (
                        :utilisateur_id, 'Suspension automatique (3 avertissements)', NOW(),
                        :admin_id, 1, 1
                    )
                ");
                $stmt->execute([
                    ':utilisateur_id' => $utilisateurId,
                    ':admin_id' => $GLOBALS['auth']['user']['id']
                ]);
            }
            
            // Enregistrer dans le journal d'activité
            $stmt = $pdo->prepare("
                INSERT INTO journal_activite (
                    type_action, titre, description, utilisateur_id,
                    ip_address, critique, peut_annuler
                ) VALUES (
                    'avertissement', 'Avertissement utilisateur', :description,
                    :admin_id, :ip_address, :critique, 1
                )
            ");
            $stmt->execute([
                ':description' => "Avertissement #{$nbAvertissements} pour {$utilisateur['prenom']} {$utilisateur['nom']} ({$utilisateur['email']}). Motif: {$motif}",
                ':admin_id' => $GLOBALS['auth']['user']['id'],
                ':ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
                ':critique' => $nbAvertissements >= 3 ? 1 : 0
            ]);
            
            // Créer une notification
            $message = "Vous avez reçu un avertissement. Motif: {$motif}";
            if ($nbAvertissements >= 3) {
                $message .= " Votre compte a été suspendu automatiquement (3 avertissements).";
            } else {
                $message .= " Avertissement {$nbAvertissements}/3.";
            }
            
            $stmt = $pdo->prepare("
                INSERT INTO notifications (
                    utilisateur_id, type, titre, message, priorite
                ) VALUES (
                    :utilisateur_id, 'avertissement', 'Avertissement reçu', :message, 'haute'
                )
            ");
            $stmt->execute([
                ':utilisateur_id' => $utilisateurId,
                ':message' => $message
            ]);
            
            $pdo->commit();
            
            $response = [
                'success' => true,
                'message' => 'Avertissement ajouté avec succès',
                'nb_avertissements' => intval($nbAvertissements)
            ];
            
            if ($nbAvertissements >= 3) {
                $response['suspension_automatique'] = true;
                $response['message'] .= ' - Suspension automatique appliquée';
            }
            
            echo json_encode($response);
            
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
        
    } catch (Exception $e) {
        error_log("Erreur ajouterAvertissement: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Erreur lors de l\'ajout de l\'avertissement']);
    }
}

function ajouterAgent($pdo) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input) {
            http_response_code(400);
            echo json_encode(['error' => 'Données JSON invalides']);
            return;
        }
        
        // Validation des champs requis
        $champsRequis = ['nom', 'prenom', 'email', 'telephone'];
        foreach ($champsRequis as $champ) {
            if (empty($input[$champ])) {
                http_response_code(400);
                echo json_encode(['error' => "Le champ '$champ' est requis"]);
                return;
            }
        }
        
        // Vérifier que l'email n'existe pas déjà
        $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = :email");
        $stmt->execute([':email' => $input['email']]);
        if ($stmt->fetch()) {
            http_response_code(400);
            echo json_encode(['error' => 'Un utilisateur avec cet email existe déjà']);
            return;
        }
        
        $pdo->beginTransaction();
        
        try {
            // Générer un mot de passe temporaire
            $motDePasseTemp = bin2hex(random_bytes(8));
            $motDePasseHash = password_hash($motDePasseTemp, PASSWORD_DEFAULT);
            
            // Créer l'agent municipal
            $stmt = $pdo->prepare("
                INSERT INTO utilisateurs (
                    nom, prenom, email, telephone, quartier, mot_de_passe,
                    role, statut, date_inscription, date_validation
                ) VALUES (
                    :nom, :prenom, :email, :telephone, :quartier, :mot_de_passe,
                    'municipalite', 'actif', NOW(), NOW()
                )
            ");
            $stmt->execute([
                ':nom' => $input['nom'],
                ':prenom' => $input['prenom'],
                ':email' => $input['email'],
                ':telephone' => $input['telephone'],
                ':quartier' => $input['quartier'] ?? 'Administration',
                ':mot_de_passe' => $motDePasseHash
            ]);
            
            $agentId = $pdo->lastInsertId();
            
            // Enregistrer dans le journal d'activité
            $stmt = $pdo->prepare("
                INSERT INTO journal_activite (
                    type_action, titre, description, utilisateur_id,
                    ip_address, critique, peut_annuler
                ) VALUES (
                    'creation_agent', 'Création agent municipal', :description,
                    :admin_id, :ip_address, 0, 1
                )
            ");
            $stmt->execute([
                ':description' => "Création du compte agent municipal: {$input['prenom']} {$input['nom']} ({$input['email']})",
                ':admin_id' => $GLOBALS['auth']['user']['id'],
                ':ip_address' => $_SERVER['REMOTE_ADDR'] ?? null
            ]);
            
            $pdo->commit();
            
            echo json_encode([
                'success' => true,
                'message' => 'Agent municipal créé avec succès',
                'agent_id' => $agentId,
                'mot_de_passe_temporaire' => $motDePasseTemp
            ]);
            
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
        
    } catch (Exception $e) {
        error_log("Erreur ajouterAgent: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Erreur lors de la création de l\'agent']);
    }
}
?>
