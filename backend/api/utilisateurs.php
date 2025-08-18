<?php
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



function verifierRole($user, $roleRequis) {
    if (!in_array($user['role'], $roleRequis)) {
        repondreErreur('Accès non autorisé. Vous n\'avez pas les permissions nécessaires.', 403);
    }
}

switch ($method) {
    case 'GET':
        $user = check_session();
        if ($action === 'liste') {
            verifierRole($user, ['admin', 'municipalite']);
            obtenirListeUtilisateurs($conn);
        } elseif ($action === 'profil') {
            obtenirProfilUtilisateur($conn, $user);
        } elseif ($action === 'en_attente') {
            verifierRole($user, ['admin', 'municipalite']);
            obtenirUtilisateursEnAttente($conn);
        } elseif ($action === 'statistiques') {
            verifierRole($user, ['admin', 'municipalite']);
            obtenirStatistiquesUtilisateur($conn);
        } else {
            repondreErreur('Action non supportée', 400);
        }
        break;
        
    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        
        if ($action === 'inscription') {
            inscrireUtilisateur($conn, $input);
        } else {
            $user = check_session();
            if ($action === 'valider_compte') {
                verifierRole($user, ['admin', 'municipalite']);
                validerCompteUtilisateur($conn, $input, $user);
            } elseif ($action === 'suspendre') {
                verifierRole($user, ['admin']);
                suspendreUtilisateur($conn, $input, $user);
            } elseif ($action === 'reactiver') {
                verifierRole($user, ['admin']);
                reactiverUtilisateur($conn, $input, $user);
            } elseif ($action === 'avertissement') {
                verifierRole($user, ['admin', 'municipalite']);
                ajouterAvertissement($conn, $input, $user);
            } elseif ($action === 'creer_agent') {
                verifierRole($user, ['admin']);
                creerAgentMunicipal($conn, $input, $user);
            } else {
                repondreErreur('Action non supportée', 400);
            }
        }
        break;
        
    case 'PUT':
        $user = check_session();
        $input = json_decode(file_get_contents('php://input'), true);
        
        if ($action === 'profil') {
            mettreAJourProfil($conn, $input, $user);
        } else {
            repondreErreur('Action non supportée', 400);
        }
        break;
        
    default:
        repondreErreur('Méthode non supportée', 405);
}


/**
 * Obtenir la liste des utilisateurs (admin)
 */
function obtenirListeUtilisateurs($conn) {
    verifierRole(['admin']);
    $role = $_GET['role'] ?? '';
    $statut = $_GET['statut'] ?? '';
    $page = max(1, intval($_GET['page'] ?? 1));
    $limite = min(50, max(10, intval($_GET['limite'] ?? 20)));
    $offset = ($page - 1) * $limite;
    
    try {
        $sql = "SELECT 
                    u.id,
                    u.nom,
                    u.prenom,
                    u.email,
                    u.telephone,
                    u.quartier,
                    u.role,
                    u.statut,
                    u.nombre_avertissements,
                    u.date_inscription,
                    u.date_validation,
                    u.date_suspension,
                    u.motif_suspension,
                    u.cree_par,
                    COUNT(DISTINCT d.id) as nb_documents,
                    COUNT(DISTINCT CASE WHEN d.statut_verification = 'valide' THEN d.id END) as nb_documents_valides
                FROM utilisateurs u
                LEFT JOIN documents_utilisateur d ON u.id = d.utilisateur_id
                WHERE 1=1";
        
        $params = [];
        
        if (!empty($role)) {
            $sql .= " AND u.role = :role";
            $params[':role'] = $role;
        }
        
        if (!empty($statut)) {
            $sql .= " AND u.statut = :statut";
            $params[':statut'] = $statut;
        }
        
        $sql .= " GROUP BY u.id ORDER BY u.date_inscription DESC LIMIT :limite OFFSET :offset";
        
        $stmt = $conn->prepare($sql);
        
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        
        $stmt->execute();
        $utilisateurs = $stmt->fetchAll();
        
        // Enrichir avec les informations des documents
        foreach ($utilisateurs as &$user) {
            $user['documents_complets'] = ($user['nb_documents_valides'] >= 2);
            $user['peut_etre_active'] = ($user['statut'] === 'en_attente' && $user['documents_complets']);
        }
        
        // Compter le total
        $sqlCount = "SELECT COUNT(*) as total FROM utilisateurs u WHERE 1=1";
        if (!empty($role)) {
            $sqlCount .= " AND u.role = :role";
        }
        if (!empty($statut)) {
            $sqlCount .= " AND u.statut = :statut";
        }
        
        $stmtCount = $conn->prepare($sqlCount);
        foreach ($params as $key => $value) {
            if ($key !== ':limite' && $key !== ':offset') {
                $stmtCount->bindValue($key, $value);
            }
        }
        $stmtCount->execute();
        $total = $stmtCount->fetch()['total'];
        
        repondreSucces([
            'utilisateurs' => $utilisateurs,
            'pagination' => [
                'page' => $page,
                'limite' => $limite,
                'total' => $total,
                'pages' => ceil($total / $limite)
            ]
        ]);
        
    } catch (Exception $e) {
        error_log("Erreur lors de la récupération des utilisateurs: " . $e->getMessage());
        repondreErreur('Erreur lors de la récupération des utilisateurs', 500);
    }
}

/**
 * Obtenir le profil d'un utilisateur
 */
function obtenirProfilUtilisateur($conn, $user) {
    $utilisateur_id = $_GET['utilisateur_id'] ?? $user['id'];

    // Un utilisateur normal ne peut voir que son propre profil
    if ($user['role'] === 'citoyen' && $user['id'] != $utilisateur_id) {
        repondreErreur('Accès non autorisé. Vous ne pouvez voir que votre propre profil.', 403);
    }
    
    try {
        $sql = "SELECT 
                    u.*,
                    COUNT(DISTINCT p.id) as nb_projets_soumis,
                    COUNT(DISTINCT v.id) as nb_votes_exprimes,
                    COUNT(DISTINCT c.id) as nb_commentaires_postes
                FROM utilisateurs u
                LEFT JOIN projets p ON u.id = p.utilisateur_id
                LEFT JOIN votes v ON u.id = v.utilisateur_id
                LEFT JOIN commentaires c ON u.id = c.utilisateur_id
                WHERE u.id = :utilisateur_id
                GROUP BY u.id";
        
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
        $stmt->execute();
        
        $utilisateur = $stmt->fetch();
        
        if (!$utilisateur) {
            repondreErreur('Utilisateur introuvable', 404);
        }
        
        // Récupérer les documents
        $sqlDocs = "SELECT type_document, nom_fichier, statut_verification, date_upload
                    FROM documents_utilisateur 
                    WHERE utilisateur_id = :utilisateur_id
                    ORDER BY type_document, date_upload DESC";
        
        $stmtDocs = $conn->prepare($sqlDocs);
        $stmtDocs->bindValue(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
        $stmtDocs->execute();
        $documents = $stmtDocs->fetchAll();
        
        // Organiser les documents par type
        $documentsOrganises = [
            'cni' => null,
            'facture_electricite' => null
        ];
        
        foreach ($documents as $doc) {
            if (!isset($documentsOrganises[$doc['type_document']])) {
                $documentsOrganises[$doc['type_document']] = $doc;
            }
        }
        
        $utilisateur['documents_justificatifs'] = $documentsOrganises;
        
        // Ne pas renvoyer le mot de passe
        unset($utilisateur['mot_de_passe']);
        
        repondreSucces(['utilisateur' => $utilisateur]);
        
    } catch (Exception $e) {
        error_log("Erreur lors de la récupération du profil: " . $e->getMessage());
        repondreErreur('Erreur lors de la récupération du profil', 500);
    }
}

/**
 * Inscription d'un nouvel utilisateur
 */
function inscrireUtilisateur($conn, $input) {
    $nom = trim($input['nom'] ?? '');
    $prenom = trim($input['prenom'] ?? '');
    $email = trim($input['email'] ?? '');
    $telephone = trim($input['telephone'] ?? '');
    $quartier = trim($input['quartier'] ?? '');
    $mot_de_passe = $input['mot_de_passe'] ?? '';
    
    // Validation des données
    if (empty($nom) || empty($prenom) || empty($email) || empty($telephone) || empty($mot_de_passe)) {
        repondreErreur('Tous les champs obligatoires doivent être renseignés', 400);
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        repondreErreur('Adresse email invalide', 400);
    }
    
    try {
        // Vérifier si l'email existe déjà
        $sqlCheck = "SELECT id FROM utilisateurs WHERE email = :email";
        $stmtCheck = $conn->prepare($sqlCheck);
        $stmtCheck->bindValue(':email', $email);
        $stmtCheck->execute();
        
        if ($stmtCheck->fetch()) {
            repondreErreur('Cette adresse email est déjà utilisée', 409);
        }
        
        // Hasher le mot de passe
        $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
        
        // Insérer l'utilisateur
        $sql = "INSERT INTO utilisateurs 
                (nom, prenom, email, telephone, quartier, mot_de_passe, role, statut)
                VALUES (:nom, :prenom, :email, :telephone, :quartier, :mot_de_passe, 'citoyen', 'en_attente')";
        
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':nom', $nom);
        $stmt->bindValue(':prenom', $prenom);
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':telephone', $telephone);
        $stmt->bindValue(':quartier', $quartier);
        $stmt->bindValue(':mot_de_passe', $mot_de_passe_hash);
        
        $stmt->execute();
        $utilisateur_id = $conn->lastInsertId();
        
        // Enregistrer l'activité
        enregistrerActivite($conn, $utilisateur_id, 'inscription', 
            "Inscription de l'utilisateur: $prenom $nom", 
            ['email' => $email, 'quartier' => $quartier]);
        
        // Créer une notification
        creerNotification($conn, $utilisateur_id, 'compte', 
            'Inscription réussie', 
            'Votre compte a été créé avec succès. Veuillez uploader vos documents justificatifs (CNI et facture d\'électricité) pour activer votre compte.',
            'haute');
        
        repondreSucces([
            'message' => 'Inscription réussie',
            'utilisateur_id' => $utilisateur_id,
            'statut' => 'en_attente',
            'prochaine_etape' => 'Upload des documents justificatifs requis'
        ]);
        
    } catch (Exception $e) {
        error_log("Erreur lors de l'inscription: " . $e->getMessage());
        repondreErreur('Erreur lors de l\'inscription', 500);
    }
}

/**
 * Valider le compte d'un utilisateur (rôle municipalité)
 */
function validerCompteUtilisateur($conn, $input, $user) {
    $utilisateur_id = $input['utilisateur_id'] ?? null;
    $validateur_id = $user['id'];
    
    if (!$utilisateur_id || !$validateur_id) {
        repondreErreur('Paramètres manquants', 400);
    }
    
    try {
        // Vérifier que l'utilisateur existe et est en attente
        $sqlUser = "SELECT * FROM utilisateurs WHERE id = :utilisateur_id AND statut = 'en_attente'";
        $stmtUser = $conn->prepare($sqlUser);
        $stmtUser->bindValue(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
        $stmtUser->execute();
        $utilisateur = $stmtUser->fetch();
        
        if (!$utilisateur) {
            repondreErreur('Utilisateur introuvable ou déjà validé', 404);
        }
        
        // Vérifier que tous les documents requis sont validés
        $sqlDocs = "SELECT COUNT(*) as total,
                           SUM(CASE WHEN statut_verification = 'valide' THEN 1 ELSE 0 END) as valides
                    FROM documents_utilisateur 
                    WHERE utilisateur_id = :utilisateur_id";
        $stmtDocs = $conn->prepare($sqlDocs);
        $stmtDocs->bindValue(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
        $stmtDocs->execute();
        $statsDocs = $stmtDocs->fetch();
        
        if ($statsDocs['total'] < 2 || $statsDocs['valides'] < 2) {
            repondreErreur('Tous les documents justificatifs doivent être validés avant l\'activation du compte', 400);
        }
        
        // Activer le compte
        $sql = "UPDATE utilisateurs 
                SET statut = 'actif', date_validation = NOW() 
                WHERE id = :utilisateur_id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
        $stmt->execute();
        
        // Enregistrer l'activité
        enregistrerActivite($conn, $validateur_id, 'valider_compte', 
            "Validation du compte de " . $utilisateur['prenom'] . " " . $utilisateur['nom'], 
            ['utilisateur_id' => $utilisateur_id]);
        
        // Notification à l'utilisateur
        creerNotification($conn, $utilisateur_id, 'compte', 
            'Compte activé', 
            'Félicitations ! Votre compte a été validé par la municipalité. Vous pouvez maintenant participer pleinement au budget participatif.',
            'haute');
        
        repondreSucces([
            'message' => 'Compte utilisateur validé avec succès',
            'utilisateur_id' => $utilisateur_id,
            'nouveau_statut' => 'actif'
        ]);
        
    } catch (Exception $e) {
        error_log("Erreur lors de la validation du compte: " . $e->getMessage());
        repondreErreur('Erreur lors de la validation', 500);
    }
}

/**
 * Suspendre un utilisateur (rôle admin)
 */
function suspendreUtilisateur($conn, $input, $user) {
    $utilisateur_id = $input['utilisateur_id'] ?? null;
    $admin_id = $user['id'];
    $motif = $input['motif'] ?? 'Violation des règles de la plateforme';
    
    if (!$utilisateur_id || !$admin_id) {
        repondreErreur('Paramètres manquants', 400);
    }
    
    try {
        // Récupérer les infos de l'utilisateur
        $sqlUser = "SELECT * FROM utilisateurs WHERE id = :utilisateur_id";
        $stmtUser = $conn->prepare($sqlUser);
        $stmtUser->bindValue(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
        $stmtUser->execute();
        $utilisateur = $stmtUser->fetch();
        
        if (!$utilisateur) {
            repondreErreur('Utilisateur introuvable', 404);
        }
        
        // Suspendre l'utilisateur
        $sql = "UPDATE utilisateurs 
                SET statut = 'suspendu', 
                    date_suspension = NOW(),
                    motif_suspension = :motif
                WHERE id = :utilisateur_id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
        $stmt->bindValue(':motif', $motif);
        $stmt->execute();
        
        // Enregistrer l'activité
        enregistrerActivite($conn, $admin_id, 'suspendre_utilisateur', 
            "Suspension de " . $utilisateur['prenom'] . " " . $utilisateur['nom'] . " - Motif: " . $motif, 
            ['utilisateur_id' => $utilisateur_id, 'motif' => $motif]);
        
        // Notification à l'utilisateur
        creerNotification($conn, $utilisateur_id, 'avertissement', 
            'Compte suspendu', 
            "Votre compte a été suspendu par l'administration. Motif: " . $motif . ". Contactez l'administration pour plus d'informations.",
            'haute');
        
        repondreSucces([
            'message' => 'Utilisateur suspendu avec succès',
            'utilisateur_id' => $utilisateur_id,
            'motif' => $motif
        ]);
        
    } catch (Exception $e) {
        error_log("Erreur lors de la suspension: " . $e->getMessage());
        repondreErreur('Erreur lors de la suspension', 500);
    }
}

function reactiverUtilisateur($conn, $input, $user) {
    // ... la suite de la fonction
}

function ajouterAvertissement($conn, $input, $user) {
    // ... la suite de la fonction
}

/**
 * Créer un agent municipal (rôle admin)
 */
function creerAgentMunicipal($conn, $input, $user) {
    $nom = trim($input['nom'] ?? '');
    $prenom = trim($input['prenom'] ?? '');
    $email = trim($input['email'] ?? '');
    $telephone = trim($input['telephone'] ?? '');
    $mot_de_passe = $input['mot_de_passe'] ?? '';
    $admin_id = $user['id'];
    
    // Validation
    if (empty($nom) || empty($prenom) || empty($email) || empty($mot_de_passe) || !$admin_id) {
        repondreErreur('Tous les champs obligatoires doivent être renseignés', 400);
    }
    
    try {
        // Vérifier si l'email existe déjà
        $sqlCheck = "SELECT id FROM utilisateurs WHERE email = :email";
        $stmtCheck = $conn->prepare($sqlCheck);
        $stmtCheck->bindValue(':email', $email);
        $stmtCheck->execute();
        
        if ($stmtCheck->fetch()) {
            repondreErreur('Cette adresse email est déjà utilisée', 409);
        }
        
        // Hasher le mot de passe
        $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
        
        // Créer l'agent
        $sql = "INSERT INTO utilisateurs 
                (nom, prenom, email, telephone, mot_de_passe, role, statut, cree_par)
                VALUES (:nom, :prenom, :email, :telephone, :mot_de_passe, 'municipalite', 'actif', :admin_id)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':nom', $nom);
        $stmt->bindValue(':prenom', $prenom);
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':telephone', $telephone);
        $stmt->bindValue(':mot_de_passe', $mot_de_passe_hash);
        $stmt->bindValue(':admin_id', $admin_id, PDO::PARAM_INT);
        
        $stmt->execute();
        $agent_id = $conn->lastInsertId();
        
        // Enregistrer l'activité
        enregistrerActivite($conn, $admin_id, 'creer_agent', 
            "Création de l'agent municipal: $prenom $nom", 
            ['agent_id' => $agent_id, 'email' => $email]);
        
        repondreSucces([
            'message' => 'Agent municipal créé avec succès',
            'agent_id' => $agent_id,
            'email' => $email
        ]);
        
    } catch (Exception $e) {
        error_log("Erreur lors de la création de l'agent: " . $e->getMessage());
        repondreErreur('Erreur lors de la création', 500);
    }
}

function mettreAJourProfil($conn, $input, $user) {
    $utilisateur_id = $input['id'] ?? null;
    if ($user['role'] !== 'admin' && $user['id'] != $utilisateur_id) {
        repondreErreur('Accès non autorisé. Vous ne pouvez mettre à jour que votre propre profil.', 403);
    }
    // ... la suite de la fonction
}

/**
 * Fonctions utilitaires (réutilisées depuis documents.php)
 */
function enregistrerActivite($conn, $utilisateur_id, $type_action, $description, $details = []) {
    try {
        $sql = "INSERT INTO journal_activite 
                (utilisateur_id, type_action, description, details_json, adresse_ip)
                VALUES (:utilisateur_id, :type_action, :description, :details, :ip)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
        $stmt->bindValue(':type_action', $type_action);
        $stmt->bindValue(':description', $description);
        $stmt->bindValue(':details', json_encode($details));
        $stmt->bindValue(':ip', $_SERVER['REMOTE_ADDR'] ?? 'unknown');
        
        $stmt->execute();
    } catch (Exception $e) {
        error_log("Erreur lors de l'enregistrement de l'activité: " . $e->getMessage());
    }
}

function creerNotification($conn, $utilisateur_id, $type, $titre, $message, $priorite = 'normale') {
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
    } catch (Exception $e) {
        error_log("Erreur lors de la création de la notification: " . $e->getMessage());
    }
}
?>