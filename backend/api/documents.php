<?php
/**
 * API de gestion des documents justificatifs
 * Gère l'upload et la validation des CNI et factures d'électricité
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
            obtenirDocumentsUtilisateur($conn, $user);
        } elseif ($action === 'verification') {
            if ($user['role'] !== 'admin' && $user['role'] !== 'municipalite') {
                repondreErreur('Accès non autorisé pour cette action', 403);
            }
            obtenirDocumentsEnAttente($conn);
        } else {
            repondreErreur('Action non supportée', 400);
        }
        break;
        
    case 'POST':
        $user = check_session();
        $input = json_decode(file_get_contents('php://input'), true);
        
        if ($action === 'upload') {
            uploaderDocument($conn, $user);
        } elseif ($action === 'valider') {
            if ($user['role'] !== 'admin' && $user['role'] !== 'municipalite') {
                repondreErreur('Accès non autorisé pour cette action', 403);
            }
            validerDocument($conn, $input, $user);
        } elseif ($action === 'rejeter') {
            if ($user['role'] !== 'admin' && $user['role'] !== 'municipalite') {
                repondreErreur('Accès non autorisé pour cette action', 403);
            }
            rejeterDocument($conn, $input, $user);
        } else {
            repondreErreur('Action non supportée', 400);
        }
        break;
        
    case 'DELETE':
        $user = check_session();
        if ($action === 'supprimer') {
            supprimerDocument($conn, $_GET, $user);
        } else {
            repondreErreur('Action non supportée', 400);
        }
        break;
        
    default:
        repondreErreur('Méthode non supportée', 405);
}

/**
 * Obtenir les documents d'un utilisateur
 */
function obtenirDocumentsUtilisateur($conn, $user) {
    $utilisateur_id = $user['id'];
    
    try {
        $sql = "SELECT 
                    d.id,
                    d.type_document,
                    d.nom_fichier,
                    d.taille_fichier,
                    d.date_upload,
                    d.statut_verification,
                    u.nom,
                    u.prenom
                FROM documents_utilisateur d
                JOIN utilisateurs u ON d.utilisateur_id = u.id
                WHERE d.utilisateur_id = :utilisateur_id
                ORDER BY d.type_document, d.date_upload DESC";
        
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
        $stmt->execute();
        
        $documents = $stmt->fetchAll();
        
        // Organiser par type de document
        $documentsOrganises = [
            'cni' => null,
            'facture_electricite' => null
        ];
        
        foreach ($documents as $doc) {
            // Garder seulement le plus récent de chaque type
            if (!isset($documentsOrganises[$doc['type_document']])) {
                $documentsOrganises[$doc['type_document']] = $doc;
            }
        }
        
        repondreSucces([
            'documents' => $documentsOrganises,
            'total' => count(array_filter($documentsOrganises))
        ]);
        
    } catch (Exception $e) {
        error_log("Erreur lors de la récupération des documents: " . $e->getMessage());
        repondreErreur('Erreur lors de la récupération des documents', 500);
    }
}

/**
 * Obtenir les documents en attente de vérification (pour municipalité)
 */
function obtenirDocumentsEnAttente($conn) {
    try {
        $sql = "SELECT 
                    d.id,
                    d.utilisateur_id,
                    d.type_document,
                    d.nom_fichier,
                    d.taille_fichier,
                    d.date_upload,
                    d.statut_verification,
                    u.nom,
                    u.prenom,
                    u.email,
                    u.telephone,
                    u.quartier,
                    u.statut as statut_utilisateur
                FROM documents_utilisateur d
                JOIN utilisateurs u ON d.utilisateur_id = u.id
                WHERE d.statut_verification = 'en_attente'
                ORDER BY d.date_upload ASC";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        
        $documents = $stmt->fetchAll();
        
        // Grouper par utilisateur
        $documentsParUtilisateur = [];
        foreach ($documents as $doc) {
            $userId = $doc['utilisateur_id'];
            if (!isset($documentsParUtilisateur[$userId])) {
                $documentsParUtilisateur[$userId] = [
                    'utilisateur' => [
                        'id' => $doc['utilisateur_id'],
                        'nom' => $doc['nom'],
                        'prenom' => $doc['prenom'],
                        'email' => $doc['email'],
                        'telephone' => $doc['telephone'],
                        'quartier' => $doc['quartier'],
                        'statut' => $doc['statut_utilisateur']
                    ],
                    'documents' => []
                ];
            }
            
            $documentsParUtilisateur[$userId]['documents'][] = [
                'id' => $doc['id'],
                'type_document' => $doc['type_document'],
                'nom_fichier' => $doc['nom_fichier'],
                'taille_fichier' => $doc['taille_fichier'],
                'date_upload' => $doc['date_upload'],
                'statut_verification' => $doc['statut_verification']
            ];
        }
        
        repondreSucces([
            'utilisateurs_en_attente' => array_values($documentsParUtilisateur),
            'total' => count($documentsParUtilisateur)
        ]);
        
    } catch (Exception $e) {
        error_log("Erreur lors de la récupération des documents en attente: " . $e->getMessage());
        repondreErreur('Erreur lors de la récupération des documents', 500);
    }
}

/**
 * Upload d'un document (simulation pour MVP)
 */
function uploaderDocument($conn, $user) {
    // Pour la MVP, on simule l'upload
    // En production, il faudrait gérer les fichiers réels avec $_FILES
    
    $utilisateur_id = $user['id'];
    $type_document = $_POST['type_document'] ?? null;
    
    if (!$utilisateur_id || !$type_document) {
        repondreErreur('Paramètres manquants (utilisateur_id, type_document)', 400);
    }
    
    if (!in_array($type_document, ['cni', 'facture_electricite'])) {
        repondreErreur('Type de document invalide', 400);
    }
    
    try {
        // Vérifier si l'utilisateur existe
        $sqlUser = "SELECT id FROM utilisateurs WHERE id = :utilisateur_id";
        $stmtUser = $conn->prepare($sqlUser);
        $stmtUser->bindValue(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
        $stmtUser->execute();
        
        if (!$stmtUser->fetch()) {
            repondreErreur('Utilisateur introuvable', 404);
        }
        
        // Simulation des données de fichier
        $nom_fichier = $type_document . '_' . $utilisateur_id . '_' . date('Y-m-d_H-i-s') . '.pdf';
        $chemin_fichier = '/uploads/documents/' . $nom_fichier;
        $taille_fichier = rand(100000, 500000); // Simulation taille entre 100KB et 500KB
        
        // Insérer le document
        $sql = "INSERT INTO documents_utilisateur 
                (utilisateur_id, type_document, nom_fichier, chemin_fichier, taille_fichier, statut_verification)
                VALUES (:utilisateur_id, :type_document, :nom_fichier, :chemin_fichier, :taille_fichier, 'en_attente')";
        
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
        $stmt->bindValue(':type_document', $type_document);
        $stmt->bindValue(':nom_fichier', $nom_fichier);
        $stmt->bindValue(':chemin_fichier', $chemin_fichier);
        $stmt->bindValue(':taille_fichier', $taille_fichier, PDO::PARAM_INT);
        
        $stmt->execute();
        $document_id = $conn->lastInsertId();
        
        // Enregistrer l'activité
        enregistrerActivite($conn, $utilisateur_id, 'upload_document', 
            "Upload du document: " . ucfirst(str_replace('_', ' ', $type_document)), 
            ['document_id' => $document_id, 'type' => $type_document]);
        
        // Créer une notification
        creerNotification($conn, $utilisateur_id, 'document', 
            'Document uploadé', 
            "Votre " . ucfirst(str_replace('_', ' ', $type_document)) . " a été uploadé et est en cours de vérification.",
            'normale');
        
        repondreSucces([
            'message' => 'Document uploadé avec succès',
            'document_id' => $document_id,
            'nom_fichier' => $nom_fichier,
            'statut' => 'en_attente'
        ]);
        
    } catch (Exception $e) {
        error_log("Erreur lors de l'upload du document: " . $e->getMessage());
        repondreErreur('Erreur lors de l\'upload du document', 500);
    }
}

/**
 * Valider un document (rôle municipalité)
 */
function validerDocument($conn, $input, $user) {
    $document_id = $input['document_id'] ?? null;
    $validateur_id = $user['id'];
    
    if (!$document_id || !$validateur_id) {
        repondreErreur('Paramètres manquants', 400);
    }
    
    try {
        // Récupérer les infos du document
        $sqlDoc = "SELECT d.*, u.nom, u.prenom 
                   FROM documents_utilisateur d 
                   JOIN utilisateurs u ON d.utilisateur_id = u.id 
                   WHERE d.id = :document_id";
        $stmtDoc = $conn->prepare($sqlDoc);
        $stmtDoc->bindValue(':document_id', $document_id, PDO::PARAM_INT);
        $stmtDoc->execute();
        $document = $stmtDoc->fetch();
        
        if (!$document) {
            repondreErreur('Document introuvable', 404);
        }
        
        // Mettre à jour le statut
        $sql = "UPDATE documents_utilisateur 
                SET statut_verification = 'valide' 
                WHERE id = :document_id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':document_id', $document_id, PDO::PARAM_INT);
        $stmt->execute();
        
        // Vérifier si tous les documents de l'utilisateur sont validés
        $sqlCheck = "SELECT COUNT(*) as total,
                            SUM(CASE WHEN statut_verification = 'valide' THEN 1 ELSE 0 END) as valides
                     FROM documents_utilisateur 
                     WHERE utilisateur_id = :utilisateur_id";
        $stmtCheck = $conn->prepare($sqlCheck);
        $stmtCheck->bindValue(':utilisateur_id', $document['utilisateur_id'], PDO::PARAM_INT);
        $stmtCheck->execute();
        $stats = $stmtCheck->fetch();
        
        // Si tous les documents requis sont validés (CNI + facture), activer le compte
        if ($stats['total'] >= 2 && $stats['valides'] >= 2) {
            $sqlUser = "UPDATE utilisateurs 
                        SET statut = 'actif', date_validation = NOW() 
                        WHERE id = :utilisateur_id AND statut = 'en_attente'";
            $stmtUser = $conn->prepare($sqlUser);
            $stmtUser->bindValue(':utilisateur_id', $document['utilisateur_id'], PDO::PARAM_INT);
            $stmtUser->execute();
            
            // Notification d'activation du compte
            creerNotification($conn, $document['utilisateur_id'], 'compte', 
                'Compte activé', 
                'Félicitations ! Votre compte a été validé. Vous pouvez maintenant participer pleinement au budget participatif.',
                'haute');
        }
        
        // Enregistrer l'activité
        enregistrerActivite($conn, $validateur_id, 'valider_document', 
            "Validation du document " . $document['type_document'] . " de " . $document['prenom'] . " " . $document['nom'], 
            ['document_id' => $document_id, 'utilisateur_id' => $document['utilisateur_id']]);
        
        // Notification à l'utilisateur
        creerNotification($conn, $document['utilisateur_id'], 'document', 
            'Document validé', 
            "Votre " . ucfirst(str_replace('_', ' ', $document['type_document'])) . " a été validé par la municipalité.",
            'normale');
        
        repondreSucces([
            'message' => 'Document validé avec succès',
            'compte_active' => ($stats['total'] >= 2 && $stats['valides'] >= 2)
        ]);
        
    } catch (Exception $e) {
        error_log("Erreur lors de la validation du document: " . $e->getMessage());
        repondreErreur('Erreur lors de la validation', 500);
    }
}

/**
 * Rejeter un document (rôle municipalité)
 */
function rejeterDocument($conn, $input, $user) {
    $document_id = $input['document_id'] ?? null;
    $validateur_id = $user['id'];
    $motif = $input['motif'] ?? 'Document non conforme';
    
    if (!$document_id || !$validateur_id) {
        repondreErreur('Paramètres manquants', 400);
    }
    
    try {
        // Récupérer les infos du document
        $sqlDoc = "SELECT d.*, u.nom, u.prenom 
                   FROM documents_utilisateur d 
                   JOIN utilisateurs u ON d.utilisateur_id = u.id 
                   WHERE d.id = :document_id";
        $stmtDoc = $conn->prepare($sqlDoc);
        $stmtDoc->bindValue(':document_id', $document_id, PDO::PARAM_INT);
        $stmtDoc->execute();
        $document = $stmtDoc->fetch();
        
        if (!$document) {
            repondreErreur('Document introuvable', 404);
        }
        
        // Mettre à jour le statut
        $sql = "UPDATE documents_utilisateur 
                SET statut_verification = 'rejete' 
                WHERE id = :document_id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':document_id', $document_id, PDO::PARAM_INT);
        $stmt->execute();
        
        // Enregistrer l'activité
        enregistrerActivite($conn, $validateur_id, 'rejeter_document', 
            "Rejet du document " . $document['type_document'] . " de " . $document['prenom'] . " " . $document['nom'] . " - Motif: " . $motif, 
            ['document_id' => $document_id, 'utilisateur_id' => $document['utilisateur_id'], 'motif' => $motif]);
        
        // Notification à l'utilisateur
        creerNotification($conn, $document['utilisateur_id'], 'document', 
            'Document rejeté', 
            "Votre " . ucfirst(str_replace('_', ' ', $document['type_document'])) . " a été rejeté. Motif: " . $motif . ". Veuillez uploader un nouveau document.",
            'haute');
        
        repondreSucces([
            'message' => 'Document rejeté',
            'motif' => $motif
        ]);
        
    } catch (Exception $e) {
        error_log("Erreur lors du rejet du document: " . $e->getMessage());
        repondreErreur('Erreur lors du rejet', 500);
    }
}

/**
 * Supprimer un document
 */
function supprimerDocument($conn, $input, $user) {
    $document_id = $input['document_id'] ?? null;
    $utilisateur_id = $user['id'];
    
    if (!$document_id || !$utilisateur_id) {
        repondreErreur('Paramètres manquants', 400);
    }
    
    try {
        // Vérifier que le document appartient à l'utilisateur
        $sql = "DELETE FROM documents_utilisateur 
                WHERE id = :document_id AND utilisateur_id = :utilisateur_id";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':document_id', $document_id, PDO::PARAM_INT);
        $stmt->bindValue(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
        $stmt->execute();
        
        if ($stmt->rowCount() === 0) {
            repondreErreur('Document introuvable ou non autorisé', 404);
        }
        
        // Enregistrer l'activité
        enregistrerActivite($conn, $utilisateur_id, 'supprimer_document', 
            "Suppression du document ID: " . $document_id, 
            ['document_id' => $document_id]);
        
        repondreSucces(['message' => 'Document supprimé avec succès']);
        
    } catch (Exception $e) {
        error_log("Erreur lors de la suppression du document: " . $e->getMessage());
        repondreErreur('Erreur lors de la suppression', 500);
    }
}

/**
 * Fonctions utilitaires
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
