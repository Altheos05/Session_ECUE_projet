<?php
/**
 * API de gestion des commentaires/feedbacks
 * Basée sur la logique métier éprouvée du projet de référence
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
        if ($action === 'liste') {
            obtenirCommentairesProjet($conn);
        } elseif ($action === 'statistiques') {
            obtenirStatistiquesCommentaires($conn);
        } else {
            repondreErreur('Action non supportée', 400);
        }
        break;
        
    case 'POST':
        $user = check_session();
        $input = json_decode(file_get_contents('php://input'), true);
        
        if ($action === 'ajouter') {
            ajouterCommentaire($conn, $input, $user);
        } elseif ($action === 'moderer') {
            if ($user['role'] !== 'admin' && $user['role'] !== 'municipalite') {
                repondreErreur('Accès non autorisé pour cette action', 403);
            }
            modererCommentaire($conn, $input, $user);
        } else {
            repondreErreur('Action non supportée', 400);
        }
        break;
        
    case 'PUT':
        $user = check_session();
        $input = json_decode(file_get_contents('php://input'), true);
        
        if ($action === 'modifier') {
            modifierCommentaire($conn, $input, $user);
        } else {
            repondreErreur('Action non supportée', 400);
        }
        break;
        
    case 'DELETE':
        $user = check_session();
        if ($action === 'supprimer') {
            supprimerCommentaire($conn, $_GET, $user);
        } else {
            repondreErreur('Action non supportée', 400);
        }
        break;
        
    default:
        repondreErreur('Méthode non supportée', 405);
}

/**
 * Obtenir les commentaires d'un projet
 * Inspiré de getCommentsForArticle du projet de référence
 */
function obtenirCommentairesProjet($conn) {
    $projet_id = $_GET['projet_id'] ?? null;
    $page = max(1, intval($_GET['page'] ?? 1));
    $limite = min(50, max(10, intval($_GET['limite'] ?? 20)));
    $offset = ($page - 1) * $limite;
    
    if (!$projet_id) {
        repondreErreur('ID projet requis', 400);
    }
    
    try {
        // Vérifier que le projet existe
        $sqlProjet = "SELECT id, titre, statut FROM projets WHERE id = :projet_id";
        $stmtProjet = $conn->prepare($sqlProjet);
        $stmtProjet->bindValue(':projet_id', $projet_id, PDO::PARAM_INT);
        $stmtProjet->execute();
        $projet = $stmtProjet->fetch();
        
        if (!$projet) {
            repondreErreur('Projet introuvable', 404);
        }
        
        // Récupérer les commentaires avec informations utilisateur
        $sql = "SELECT 
                    c.id,
                    c.contenu,
                    c.date_commentaire,
                    c.modere,
                    c.motif_moderation,
                    u.nom,
                    u.prenom,
                    u.role,
                    u.quartier
                FROM commentaires c
                JOIN utilisateurs u ON c.utilisateur_id = u.id
                WHERE c.projet_id = :projet_id
                ORDER BY c.date_commentaire DESC
                LIMIT :limite OFFSET :offset";
        
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':projet_id', $projet_id, PDO::PARAM_INT);
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        $commentaires = $stmt->fetchAll();
        
        // Enrichir les commentaires avec des informations supplémentaires
        foreach ($commentaires as &$commentaire) {
            $commentaire['nom_auteur'] = $commentaire['prenom'] . ' ' . $commentaire['nom'];
            $commentaire['peut_modifier'] = false; // À définir selon les permissions
            $commentaire['peut_supprimer'] = false; // À définir selon les permissions
            
            // Masquer le contenu si modéré
            if ($commentaire['modere']) {
                $commentaire['contenu_original'] = $commentaire['contenu'];
                $commentaire['contenu'] = '[Commentaire modéré: ' . ($commentaire['motif_moderation'] ?? 'Contenu inapproprié') . ']';
            }
        }
        
        // Compter le total
        $sqlCount = "SELECT COUNT(*) as total FROM commentaires WHERE projet_id = :projet_id";
        $stmtCount = $conn->prepare($sqlCount);
        $stmtCount->bindValue(':projet_id', $projet_id, PDO::PARAM_INT);
        $stmtCount->execute();
        $total = $stmtCount->fetch()['total'];
        
        repondreSucces([
            'commentaires' => $commentaires,
            'projet' => $projet,
            'pagination' => [
                'page' => $page,
                'limite' => $limite,
                'total' => $total,
                'pages' => ceil($total / $limite)
            ]
        ]);
        
    } catch (Exception $e) {
        error_log("Erreur lors de la récupération des commentaires: " . $e->getMessage());
        repondreErreur('Erreur lors de la récupération des commentaires', 500);
    }
}

/**
 * Ajouter un commentaire
 * Inspiré de addComment du projet de référence avec adaptations
 */
function ajouterCommentaire($conn, $input, $user) {
    $projet_id = $input['projet_id'] ?? null;
    $utilisateur_id = $user['id'];
    $contenu = trim($input['contenu'] ?? '');
    
    if (!$projet_id || !$utilisateur_id || empty($contenu)) {
        repondreErreur('Paramètres manquants', 400);
    }
    
    // Validation de la longueur du contenu
    if (strlen($contenu) < 10) {
        repondreErreur('Le commentaire doit contenir au moins 10 caractères', 400);
    }
    
    if (strlen($contenu) > 1000) {
        repondreErreur('Le commentaire ne peut pas dépasser 1000 caractères', 400);
    }
    
    try {
        // Vérifier que l'utilisateur existe et est actif
        $sqlUser = "SELECT id, statut, nombre_avertissements FROM utilisateurs WHERE id = :utilisateur_id";
        $stmtUser = $conn->prepare($sqlUser);
        $stmtUser->bindValue(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
        $stmtUser->execute();
        $utilisateur = $stmtUser->fetch();
        
        if (!$utilisateur) {
            repondreErreur('Utilisateur introuvable', 404);
        }
        
        if ($utilisateur['statut'] !== 'actif') {
            repondreErreur('Compte non autorisé à commenter', 403);
        }
        
        // Vérifier que le projet existe et accepte les commentaires
        $sqlProjet = "SELECT id, statut FROM projets WHERE id = :projet_id";
        $stmtProjet = $conn->prepare($sqlProjet);
        $stmtProjet->bindValue(':projet_id', $projet_id, PDO::PARAM_INT);
        $stmtProjet->execute();
        $projet = $stmtProjet->fetch();
        
        if (!$projet) {
            repondreErreur('Projet introuvable', 404);
        }
        
        // Vérifier si les commentaires sont autorisés selon le statut du projet
        $statutsAutorises = ['soumis', 'valide', 'refuse']; // Commentaires ouverts selon cycle de vie
        if (!in_array($projet['statut'], $statutsAutorises)) {
            repondreErreur('Les commentaires ne sont pas autorisés pour ce projet', 403);
        }
        
        // Vérifier la limite de commentaires par utilisateur (anti-spam)
        $sqlLimit = "SELECT COUNT(*) as nb_commentaires 
                     FROM commentaires 
                     WHERE utilisateur_id = :utilisateur_id 
                     AND projet_id = :projet_id 
                     AND date_commentaire > DATE_SUB(NOW(), INTERVAL 1 HOUR)";
        $stmtLimit = $conn->prepare($sqlLimit);
        $stmtLimit->bindValue(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
        $stmtLimit->bindValue(':projet_id', $projet_id, PDO::PARAM_INT);
        $stmtLimit->execute();
        $nbCommentaires = $stmtLimit->fetch()['nb_commentaires'];
        
        if ($nbCommentaires >= 5) {
            repondreErreur('Limite de commentaires par heure atteinte (5 max)', 429);
        }
        
        // Filtrage de contenu basique (mots interdits)
        $motsMalveillants = ['spam', 'arnaque', 'escroquerie']; // À étendre
        $contenuLower = strtolower($contenu);
        foreach ($motsMalveillants as $mot) {
            if (strpos($contenuLower, $mot) !== false) {
                // Marquer automatiquement comme modéré
                $modere = true;
                $motif_moderation = 'Contenu potentiellement inapproprié détecté automatiquement';
                break;
            }
        }
        
        // Insérer le commentaire
        $sql = "INSERT INTO commentaires 
                (projet_id, utilisateur_id, contenu, modere, motif_moderation, adresse_ip)
                VALUES (:projet_id, :utilisateur_id, :contenu, :modere, :motif_moderation, :ip)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':projet_id', $projet_id, PDO::PARAM_INT);
        $stmt->bindValue(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
        $stmt->bindValue(':contenu', $contenu);
        $stmt->bindValue(':modere', isset($modere) ? 1 : 0, PDO::PARAM_INT);
        $stmt->bindValue(':motif_moderation', $motif_moderation ?? null);
        $stmt->bindValue(':ip', $_SERVER['REMOTE_ADDR'] ?? 'unknown');
        
        $stmt->execute();
        $commentaire_id = $conn->lastInsertId();
        
        // Mettre à jour le compteur de commentaires du projet
        $sqlUpdate = "UPDATE projets 
                      SET nombre_commentaires = nombre_commentaires + 1 
                      WHERE id = :projet_id";
        $stmtUpdate = $conn->prepare($sqlUpdate);
        $stmtUpdate->bindValue(':projet_id', $projet_id, PDO::PARAM_INT);
        $stmtUpdate->execute();
        
        // Enregistrer l'activité
        enregistrerActivite($conn, $utilisateur_id, 'ajouter_commentaire', 
            "Commentaire ajouté sur le projet ID: $projet_id", 
            ['projet_id' => $projet_id, 'commentaire_id' => $commentaire_id]);
        
        // Notification au porteur du projet (si différent)
        $sqlPorteur = "SELECT utilisateur_id FROM projets WHERE id = :projet_id";
        $stmtPorteur = $conn->prepare($sqlPorteur);
        $stmtPorteur->bindValue(':projet_id', $projet_id, PDO::PARAM_INT);
        $stmtPorteur->execute();
        $porteur = $stmtPorteur->fetch();
        
        if ($porteur && $porteur['utilisateur_id'] != $utilisateur_id) {
            creerNotification($conn, $porteur['utilisateur_id'], 'projet', 
                'Nouveau commentaire', 
                'Un nouveau commentaire a été ajouté à votre projet.',
                'normale');
        }
        
        $response = [
            'message' => 'Commentaire ajouté avec succès',
            'commentaire_id' => $commentaire_id
        ];
        
        if (isset($modere) && $modere) {
            $response['avertissement'] = 'Votre commentaire a été soumis à modération';
        }
        
        repondreSucces($response);
        
    } catch (Exception $e) {
        error_log("Erreur lors de l'ajout du commentaire: " . $e->getMessage());
        repondreErreur('Erreur lors de l\'ajout du commentaire', 500);
    }
}

/**
 * Modifier un commentaire
 */
function modifierCommentaire($conn, $input, $user) {
    $commentaire_id = $input['commentaire_id'] ?? null;
    $contenu = trim($input['contenu'] ?? '');
    $utilisateur_id = $user['id'];

    if (!$commentaire_id || empty($contenu)) {
        repondreErreur('Paramètres manquants', 400);
    }

    if (strlen($contenu) < 10) {
        repondreErreur('Le commentaire doit contenir au moins 10 caractères', 400);
    }
    
    if (strlen($contenu) > 1000) {
        repondreErreur('Le commentaire ne peut pas dépasser 1000 caractères', 400);
    }

    try {
        // Vérifier que le commentaire existe et appartient à l'utilisateur
        $sql = "SELECT id, utilisateur_id FROM commentaires WHERE id = :commentaire_id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':commentaire_id', PDO::PARAM_INT);
        $stmt->execute();
        $commentaire = $stmt->fetch();

        if (!$commentaire) {
            repondreErreur('Commentaire introuvable', 404);
        }

        if ($commentaire['utilisateur_id'] != $utilisateur_id) {
            repondreErreur('Vous n\'êtes pas autorisé à modifier ce commentaire', 403);
        }

        // Mettre à jour le commentaire
        $sqlUpdate = "UPDATE commentaires SET contenu = :contenu, date_modification = NOW() WHERE id = :commentaire_id";
        $stmtUpdate = $conn->prepare($sqlUpdate);
        $stmtUpdate->bindValue(':contenu', $contenu);
        $stmtUpdate->bindValue(':commentaire_id', PDO::PARAM_INT);
        $stmtUpdate->execute();

        enregistrerActivite($conn, $utilisateur_id, 'modifier_commentaire', "Commentaire modifié ID: $commentaire_id");

        repondreSucces(['message' => 'Commentaire modifié avec succès']);

    } catch (Exception $e) {
        error_log("Erreur lors de la modification du commentaire: " . $e->getMessage());
        repondreErreur('Erreur lors de la modification du commentaire', 500);
    }
}

/**
 * Modérer un commentaire (rôle admin)
 */
function modererCommentaire($conn, $input, $user) {
    $commentaire_id = $input['commentaire_id'] ?? null;
    $admin_id = $user['id'];
    $action = $input['action'] ?? null; // 'moderer' ou 'restaurer'
    $motif = $input['motif'] ?? 'Contenu inapproprié';
    
    if (!$commentaire_id || !$admin_id || !$action) {
        repondreErreur('Paramètres manquants', 400);
    }
    
    if (!in_array($action, ['moderer', 'restaurer'])) {
        repondreErreur('Action invalide', 400);
    }
    
    try {
        // Récupérer le commentaire
        $sqlComment = "SELECT c.*, u.nom, u.prenom 
                       FROM commentaires c 
                       JOIN utilisateurs u ON c.utilisateur_id = u.id 
                       WHERE c.id = :commentaire_id";
        $stmtComment = $conn->prepare($sqlComment);
        $stmtComment->bindValue(':commentaire_id', $commentaire_id, PDO::PARAM_INT);
        $stmtComment->execute();
        $commentaire = $stmtComment->fetch();
        
        if (!$commentaire) {
            repondreErreur('Commentaire introuvable', 404);
        }
        
        if ($action === 'moderer') {
            // Modérer le commentaire
            $sql = "UPDATE commentaires 
                    SET modere = 1, motif_moderation = :motif 
                    WHERE id = :commentaire_id";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(':commentaire_id', $commentaire_id, PDO::PARAM_INT);
            $stmt->bindValue(':motif', $motif);
            $stmt->execute();
            
            // Ajouter un avertissement à l'utilisateur
            $sqlAvert = "UPDATE utilisateurs 
                         SET nombre_avertissements = nombre_avertissements + 1 
                         WHERE id = :utilisateur_id";
            $stmtAvert = $conn->prepare($sqlAvert);
            $stmtAvert->bindValue(':utilisateur_id', $commentaire['utilisateur_id'], PDO::PARAM_INT);
            $stmtAvert->execute();
            
            // Vérifier si l'utilisateur doit être suspendu (3 avertissements)
            $sqlCheck = "SELECT nombre_avertissements FROM utilisateurs WHERE id = :utilisateur_id";
            $stmtCheck = $conn->prepare($sqlCheck);
            $stmtCheck->bindValue(':utilisateur_id', $commentaire['utilisateur_id'], PDO::PARAM_INT);
            $stmtCheck->execute();
            $nbAvert = $stmtCheck->fetch()['nombre_avertissements'];
            
            if ($nbAvert >= 3) {
                // Suspension automatique
                $sqlSuspend = "UPDATE utilisateurs 
                               SET statut = 'suspendu', 
                                   date_suspension = NOW(),
                                   motif_suspension = 'Suspension automatique: 3 avertissements atteints'
                               WHERE id = :utilisateur_id";
                $stmtSuspend = $conn->prepare($sqlSuspend);
                $stmtSuspend->bindValue(':utilisateur_id', $commentaire['utilisateur_id'], PDO::PARAM_INT);
                $stmtSuspend->execute();
                
                // Notification de suspension
                creerNotification($conn, $commentaire['utilisateur_id'], 'avertissement', 
                    'Compte suspendu', 
                    'Votre compte a été suspendu automatiquement suite à 3 avertissements. Contactez l\'administration.',
                    'haute');
            } else {
                // Notification d'avertissement
                creerNotification($conn, $commentaire['utilisateur_id'], 'avertissement', 
                    'Commentaire modéré', 
                    "Votre commentaire a été modéré. Motif: $motif. Avertissement $nbAvert/3.",
                    'haute');
            }
            
            $message = 'Commentaire modéré avec succès';
            
        } else {
            // Restaurer le commentaire
            $sql = "UPDATE commentaires 
                    SET modere = 0, motif_moderation = NULL 
                    WHERE id = :commentaire_id";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(':commentaire_id', $commentaire_id, PDO::PARAM_INT);
            $stmt->execute();
            
            $message = 'Commentaire restauré avec succès';
        }
        
        // Enregistrer l'activité admin
        enregistrerActivite($conn, $admin_id, $action . '_commentaire', 
            "$action du commentaire de " . $commentaire['prenom'] . " " . $commentaire['nom'] . " - Motif: $motif", 
            ['commentaire_id' => $commentaire_id, 'utilisateur_id' => $commentaire['utilisateur_id']]);
        
        repondreSucces(['message' => $message]);
        
    } catch (Exception $e) {
        error_log("Erreur lors de la modération: " . $e->getMessage());
        repondreErreur('Erreur lors de la modération', 500);
    }
}

/**
 * Supprimer un commentaire
 */
function supprimerCommentaire($conn, $input, $user) {
    $commentaire_id = $input['id'] ?? null;
    $utilisateur_id = $user['id'];

    if (!$commentaire_id) {
        repondreErreur('ID commentaire requis', 400);
    }

    try {
        // Vérifier que le commentaire existe
        $sql = "SELECT id, utilisateur_id, projet_id FROM commentaires WHERE id = :commentaire_id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':commentaire_id', $commentaire_id, PDO::PARAM_INT);
        $stmt->execute();
        $commentaire = $stmt->fetch();

        if (!$commentaire) {
            repondreErreur('Commentaire introuvable', 404);
        }

        // Vérifier les permissions
        if ($commentaire['utilisateur_id'] != $utilisateur_id && $user['role'] !== 'admin' && $user['role'] !== 'municipalite') {
            repondreErreur('Vous n\'êtes pas autorisé à supprimer ce commentaire', 403);
        }

        // Supprimer le commentaire
        $sqlDelete = "DELETE FROM commentaires WHERE id = :commentaire_id";
        $stmtDelete = $conn->prepare($sqlDelete);
        $stmtDelete->bindValue(':commentaire_id', $commentaire_id, PDO::PARAM_INT);
        $stmtDelete->execute();

        // Mettre à jour le compteur de commentaires du projet
        $sqlUpdate = "UPDATE projets SET nombre_commentaires = nombre_commentaires - 1 WHERE id = :projet_id";
        $stmtUpdate = $conn->prepare($sqlUpdate);
        $stmtUpdate->bindValue(':projet_id', $commentaire['projet_id'], PDO::PARAM_INT);
        $stmtUpdate->execute();

        enregistrerActivite($conn, $utilisateur_id, 'supprimer_commentaire', "Commentaire supprimé ID: $commentaire_id");

        repondreSucces(['message' => 'Commentaire supprimé avec succès']);

    } catch (Exception $e) {
        error_log("Erreur lors de la suppression du commentaire: " . $e->getMessage());
        repondreErreur('Erreur lors de la suppression du commentaire', 500);
    }
}

/**
 * Obtenir les statistiques des commentaires
 */
function obtenirStatistiquesCommentaires($conn) {
    $projet_id = $_GET['projet_id'] ?? null;
    
    try {
        if ($projet_id) {
            // Statistiques pour un projet spécifique
            $sql = "SELECT 
                        COUNT(*) as total_commentaires,
                        COUNT(CASE WHEN modere = 0 THEN 1 END) as commentaires_valides,
                        COUNT(CASE WHEN modere = 1 THEN 1 END) as commentaires_moderes,
                        COUNT(DISTINCT utilisateur_id) as nb_participants
                    FROM commentaires 
                    WHERE projet_id = :projet_id";
            
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(':projet_id', $projet_id, PDO::PARAM_INT);
            $stmt->execute();
            $stats = $stmt->fetch();
            
        } else {
            // Statistiques globales
            $sql = "SELECT 
                        COUNT(*) as total_commentaires,
                        COUNT(CASE WHEN modere = 0 THEN 1 END) as commentaires_valides,
                        COUNT(CASE WHEN modere = 1 THEN 1 END) as commentaires_moderes,
                        COUNT(DISTINCT utilisateur_id) as nb_participants,
                        COUNT(DISTINCT projet_id) as nb_projets_commentes
                    FROM commentaires";
            
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $stats = $stmt->fetch();
        }
        
        repondreSucces(['statistiques' => $stats]);
        
    } catch (Exception $e) {
        error_log("Erreur lors de la récupération des statistiques: " . $e->getMessage());
        repondreErreur('Erreur lors de la récupération des statistiques', 500);
    }
}

/**
 * Fonctions utilitaires réutilisées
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
