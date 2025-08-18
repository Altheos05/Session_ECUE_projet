<?php

namespace App\Controllers;

use PDO;
use PDOException;
use App\Http\ApiResponse;
use App\Core\Mail;

class DemandeController extends BaseController
{
    
    /**
     * Liste toutes les demandes
     */
    public function index(): void
    {
        $user = $this->requireJWT();
        if (!$user) {
            return; // requireJWT a déjà envoyé la réponse d'erreur
        }

        try {
            $page = (int)($_GET['page'] ?? 1);
            $perPage = (int)($_GET['per_page'] ?? 20);
            $search = $_GET['search'] ?? '';
            $statut = $_GET['statut'] ?? '';
            $organisme = $_GET['organisme_id'] ?? '';
            $offset = ($page - 1) * $perPage;

            $sql = "
                SELECT 
                    d.id, d.titre, d.statut, d.budget_demande, d.cree_le, 
                    d.instructeur_charge, d.description, d.priorite,
                    o.nom as nom_organisme, 
                    CONCAT(u.prenom, ' ', u.nom_famille) as nom_utilisateur
                FROM demandes d
                JOIN organismes o ON d.organisme_id = o.id
                JOIN utilisateurs u ON d.utilisateur_id = u.id";

            $params = [];
            $conditions = [];
            $user_role = $user['role'];
            $user_id = $user['id'];

            // Filtrer les demandes en fonction du rôle de l'utilisateur authentifié
            if ($user_role === 'demandeur') {
                $conditions[] = 'd.utilisateur_id = ?';
                $params[] = $user_id;
            } 
            else if ($user_role === 'instructeur') {
                $conditions[] = "(d.instructeur_charge = ? OR d.statut = 'deposé')";
                $params[] = $user_id;
            } 
            else if (!in_array($user_role, ['admin', 'commission'])) {
                // Pour tout autre rôle non reconnu, ne rien retourner par sécurité
                ApiResponse::success([]);
                return;
            }

            // Filtres supplémentaires
            if (!empty($search)) {
                $conditions[] = "(d.titre LIKE ? OR d.description LIKE ?)";
                $params = array_merge($params, ["%$search%", "%$search%"]);
            }
            if (!empty($statut)) {
                $conditions[] = "d.statut = ?";
                $params[] = $statut;
            }
            if (!empty($organisme)) {
                $conditions[] = "d.organisme_id = ?";
                $params[] = $organisme;
            }

            if (!empty($conditions)) {
                $sql .= ' WHERE ' . implode(' AND ', $conditions);
            }

            // Compter le total
            $countSql = str_replace(
                "SELECT \n                    d.id, d.titre, d.statut, d.budget_demande, d.cree_le, \n                    d.instructeur_charge, d.description, d.priorite,\n                    o.nom as nom_organisme, \n                    CONCAT(u.prenom, ' ', u.nom_famille) as nom_utilisateur",
                "SELECT COUNT(*)",
                $sql
            );
            $countStmt = $this->pdo->prepare($countSql);
            $countStmt->execute($params);
            $total = $countStmt->fetchColumn();

            // Récupérer les demandes avec pagination
            $sql .= ' ORDER BY d.cree_le DESC LIMIT ? OFFSET ?';
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(array_merge($params, [$perPage, $offset]));
            $demandes = $stmt->fetchAll();

            ApiResponse::paginated($demandes, $total, $page, $perPage);

        } catch (PDOException $e) {
            error_log('Erreur liste demandes: ' . $e->getMessage());
            ApiResponse::error('Erreur lors de la récupération des demandes', 500);
        }
    }
    
    /**
     * Créer une nouvelle demande
     */
    public function store(): void
    {
        // Vérifier l'authentification JWT
        $user = $this->requireJWT();
        if (!$user) {
            return; // requireJWT a déjà envoyé la réponse d'erreur
        }
        
        // Support à la fois JSON et FormData
        $data = [];
        $isJsonRequest = false;
        
        if (isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false) {
            $data = json_decode(file_get_contents('php://input'), true);
            $isJsonRequest = true;
        } else {
            $data = $_POST;
            // If it's a FormData request, we need to manually parse the JSON fields
            if (isset($data['newDemande'])) {
                $data = json_decode($data['newDemande'], true);
            }
        }
        
        $errors = [];
        $titre = $data['titre'] ?? '';
        $description = $data['description'] ?? '';
        $objectifs = $data['objectifs'] ?? null;
        $beneficiaires = $data['beneficiaires'] ?? null;
        $duree_projet = $data['duree_projet'] ?? null;
        $lieu_realisation = $data['lieu_realisation'] ?? null;
        $organisme_id = $data['organisme_id'] ?? null;
        $budget_demande = $data['budget_demande'] ?? null;
        $priorite = $data['priorite'] ?? 'normale';
        
        // Validation du titre
        if (empty($titre)) {
            $errors['titre'] = 'Le titre est requis.';
        } elseif (strlen($titre) < 3) {
            $errors['titre'] = 'Le titre doit contenir au moins 3 caractères.';
        } elseif (strlen($titre) > 255) {
            $errors['titre'] = 'Le titre ne peut pas dépasser 255 caractères.';
        }
        
        // Validation de l'organisme
        if (empty($organisme_id)) {
            $errors['organisme_id'] = 'L\'organisme est requis.';
        } elseif (!filter_var($organisme_id, FILTER_VALIDATE_INT)) {
            $errors['organisme_id'] = 'L\'ID de l\'organisme doit être un entier.';
        } else {
            $stmt = $this->pdo->prepare('SELECT id FROM organismes WHERE id = ?');
            $stmt->execute([$organisme_id]);
            if ($stmt->fetch() === false) {
                $errors['organisme_id'] = 'L\'organisme spécifié n\'existe pas.';
            }
        }
        
        // Validation du budget
        if (empty($budget_demande)) {
            $errors['budget_demande'] = 'Le budget est requis.';
        } elseif (!is_numeric($budget_demande) || $budget_demande <= 0) {
            $errors['budget_demande'] = 'Le budget demandé doit être un nombre positif.';
        }
        
        // Validation de la description
        if (strlen($description) > 5000) {
            $errors['description'] = 'La description ne peut pas dépasser 5000 caractères.';
        }
        
        // Validation des nouveaux champs (nullable, donc juste htmlspecialchars)
        if ($objectifs !== null && strlen($objectifs) > 5000) {
            $errors['objectifs'] = 'Les objectifs ne peuvent pas dépasser 5000 caractères.';
        }
        
        if ($beneficiaires !== null && strlen($beneficiaires) > 5000) {
            $errors['beneficiaires'] = 'Les bénéficiaires ne peuvent pas dépasser 5000 caractères.';
        }
        
        if ($duree_projet !== null && strlen($duree_projet) > 100) {
            $errors['duree_projet'] = 'La durée du projet ne peut pas dépasser 100 caractères.';
        }
        
        if ($lieu_realisation !== null && strlen($lieu_realisation) > 255) {
            $errors['lieu_realisation'] = 'Le lieu de réalisation ne peut pas dépasser 255 caractères.';
        }
        
        if ($priorite !== null && strlen($priorite) > 50) {
            $errors['priorite'] = 'La priorité ne peut pas dépasser 50 caractères.';
        }
        
        if (!empty($errors)) {
            ApiResponse::validation($errors);
            return;
        }
        
        $utilisateur_id = $user['id'];
        
        try {
            $this->pdo->beginTransaction();
            
            $stmt = $this->pdo->prepare("
                INSERT INTO demandes (
                    titre, description, objectifs, beneficiaires, 
                    duree_projet, lieu_realisation, organisme_id, 
                    utilisateur_id, budget_demande, priorite, statut
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'deposé')
            ");
            
            $titre_securise = htmlspecialchars($data['titre'], ENT_QUOTES, 'UTF-8');
            $description_securisee = htmlspecialchars($data['description'] ?? null, ENT_QUOTES, 'UTF-8');
            $objectifs_securise = htmlspecialchars($objectifs ?? null, ENT_QUOTES, 'UTF-8');
            $beneficiaires_securise = htmlspecialchars($beneficiaires ?? null, ENT_QUOTES, 'UTF-8');
            $duree_projet_securise = htmlspecialchars($duree_projet ?? null, ENT_QUOTES, 'UTF-8');
            $lieu_realisation_securise = htmlspecialchars($lieu_realisation ?? null, ENT_QUOTES, 'UTF-8');
            $priorite_securise = htmlspecialchars($priorite ?? null, ENT_QUOTES, 'UTF-8');
            
            $stmt->execute([
                $titre_securise,
                $description_securisee,
                $objectifs_securise,
                $beneficiaires_securise,
                $duree_projet_securise,
                $lieu_realisation_securise,
                $data['organisme_id'],
                $utilisateur_id,
                $data['budget_demande'],
                $priorite_securise
            ]);
            
            $newDemandeId = $this->pdo->lastInsertId();
            
            // Créer une entrée dans l'historique
            $stmt = $this->pdo->prepare("
                INSERT INTO demande_historique (
                    demande_id, utilisateur_id, ancien_statut, 
                    nouveau_statut, commentaire
                ) VALUES (?, ?, NULL, 'deposé', 'Demande créée')
            ");
            $stmt->execute([$newDemandeId, $utilisateur_id]);
            
            // Gérer les pièces jointes (seulement pour FormData)
            if (!$isJsonRequest && isset($_FILES['attachments'])) {
                $uploadDir = __DIR__ . '/../../uploads/';
                
                // Créer le dossier s'il n'existe pas
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                
                foreach ($_FILES['attachments']['tmp_name'] as $key => $tmpName) {
                    if (!empty($tmpName)) {
                        $fileName = uniqid() . '_' . basename($_FILES['attachments']['name'][$key]);
                        $filePath = $uploadDir . $fileName;
                        
                        if (move_uploaded_file($tmpName, $filePath)) {
                            $stmt = $this->pdo->prepare("
                                INSERT INTO pieces_jointes (
                                    demande_id, nom_fichier, chemin_fichier, 
                                    type_fichier, taille_fichier
                                ) VALUES (?, ?, ?, ?, ?)
                            ");
                            $stmt->execute([
                                $newDemandeId,
                                $_FILES['attachments']['name'][$key],
                                'uploads/' . $fileName,
                                $_FILES['attachments']['type'][$key],
                                $_FILES['attachments']['size'][$key]
                            ]);
                        }
                    }
                }
            }
            
            // Créer une notification pour le demandeur
            $notifStmt = $this->pdo->prepare("
                INSERT INTO notifications (
                    utilisateur_id, demande_id, message, est_lu
                ) VALUES (?, ?, ?, 0)
            ");
            $notifMessage = "Votre demande \"{$titre_securise}\" a été déposée avec succès. Elle sera examinée prochainement.";
            $notifStmt->execute([$utilisateur_id, $newDemandeId, $notifMessage]);
            
            // Créer des notifications pour les admins et instructeurs
            $adminStmt = $this->pdo->prepare("
                SELECT id FROM utilisateurs WHERE role IN ('admin', 'instructeur')
            ");
            $adminStmt->execute();
            $admins = $adminStmt->fetchAll(PDO::FETCH_COLUMN);
            
            foreach ($admins as $adminId) {
                $notifStmt->execute([
                    $adminId, 
                    $newDemandeId, 
                    "Nouvelle demande déposée: \"{$titre_securise}\" par {$user['prenom']} {$user['nom_famille']}"
                ]);
            }
            
            $this->pdo->commit();
            
            ApiResponse::created(['demande_id' => $newDemandeId]);
            
        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            ApiResponse::error('Erreur lors de la création de la demande: ' . $e->getMessage(), 500);
        }
    }
    
    /**
     * Afficher une demande spécifique
     */
    public function show($params): void
    {
        $user = $this->requireJWT();
        if (!$user) {
            return; // requireJWT a déjà envoyé la réponse d'erreur
        }

        $demandeId = $params['id'] ?? null;

        if (!isset($demandeId) || empty($demandeId)) {
            ApiResponse::error('ID de demande manquant', 400);
            return;
        }

        try {
            $stmt = $this->pdo->prepare("
                SELECT 
                    d.id, d.titre, d.description, d.statut, d.budget_demande, d.cree_le, d.mis_a_jour_le, d.organisme_id,
                    d.instructeur_charge,
                    o.nom as nom_organisme, o.type as type_organisme,
                    CONCAT(u.prenom, ' ', u.nom_famille) AS nom_utilisateur, u.email AS email_utilisateur
                FROM demandes d
                JOIN organismes o ON d.organisme_id = o.id
                JOIN utilisateurs u ON d.utilisateur_id = u.id
                WHERE d.id = ?
            ");
            $stmt->execute([$demandeId]);

            $demande = $stmt->fetch(PDO::FETCH_ASSOC);

            // Vérification des permissions
            if ($demande) {
                // Les permissions sont déjà vérifiées via JWT
                // Si nécessaire, on pourrait ajouter des vérifications supplémentaires ici
                // basées sur $user['role'] et $user['id']

                // Récupérer l'historique
                $historyStmt = $this->pdo->prepare("
                    SELECT h.ancien_statut, h.nouveau_statut, h.commentaire, h.modifie_le, CONCAT(u.prenom, ' ', u.nom_famille) as nom_utilisateur
                    FROM demande_historique h
                    JOIN utilisateurs u ON h.utilisateur_id = u.id
                    WHERE h.demande_id = ?
                    ORDER BY h.modifie_le DESC
                ");
                $historyStmt->execute([$demandeId]);
                $demande['history'] = $historyStmt->fetchAll(PDO::FETCH_ASSOC);

                ApiResponse::success($demande);
            } else {
                ApiResponse::error('Demande non trouvée', 404);
            }

        } catch (PDOException $e) {
            ApiResponse::error('Erreur de base de données: ' . $e->getMessage(), 500);
        }
    }
    
    /**
     * Mettre à jour une demande
     */
    public function update($params): void
    {
        $user = $this->requireJWT();
        if (!$user) {
            return; // requireJWT a déjà envoyé la réponse d'erreur
        }

        $data = json_decode(file_get_contents('php://input'), true);

        // Extract and validate all fields, including new ones
        $errors = [];
        $demandeId = $params['id'] ?? null;
        $titre = $data['titre'] ?? '';
        $description = $data['description'] ?? null;
        $objectifs = $data['objectifs'] ?? null;
        $beneficiaires = $data['beneficiaires'] ?? null;
        $duree_projet = $data['duree_projet'] ?? null;
        $lieu_realisation = $data['lieu_realisation'] ?? null;
        $budget_demande = $data['budget_demande'] ?? null;
        $priorite = $data['priorite'] ?? 'normale'; // Default value from dictionary

        // Basic validation for required fields
        if (empty($demandeId) || !filter_var($demandeId, FILTER_VALIDATE_INT)) {
            $errors['demande_id'] = 'ID de demande invalide ou manquant.';
        }
        if (empty($titre)) {
            $errors['titre'] = 'Le titre est requis.';
        } elseif (strlen($titre) < 3) {
            $errors['titre'] = 'Le titre doit contenir au moins 3 caractères.';
        } elseif (strlen($titre) > 255) {
            $errors['titre'] = 'Le titre ne peut pas dépasser 255 caractères.';
        }
        if (empty($budget_demande)) {
            $errors['budget_demande'] = 'Le budget est requis.';
        } elseif (!is_numeric($budget_demande) || $budget_demande <= 0) {
            $errors['budget_demande'] = 'Le budget demandé doit être un nombre positif.';
        }

        // Validation for new fields (nullable, so just length checks if provided)
        if ($description !== null && strlen($description) > 5000) {
            $errors['description'] = 'La description ne peut pas dépasser 5000 caractères.';
        }
        if ($objectifs !== null && strlen($objectifs) > 5000) {
            $errors['objectifs'] = 'Les objectifs ne peuvent pas dépasser 5000 caractères.';
        }
        if ($beneficiaires !== null && strlen($beneficiaires) > 5000) {
            $errors['beneficiaires'] = 'Les bénéficiaires ne peuvent pas dépasser 5000 caractères.';
        }
        if ($duree_projet !== null && strlen($duree_projet) > 100) {
            $errors['duree_projet'] = 'La durée du projet ne peut pas dépasser 100 caractères.';
        }
        if ($lieu_realisation !== null && strlen($lieu_realisation) > 255) {
            $errors['lieu_realisation'] = 'Le lieu de réalisation ne peut pas dépasser 255 caractères.';
        }
        if ($priorite !== null && strlen($priorite) > 50) {
            $errors['priorite'] = 'La priorité ne peut pas dépasser 50 caractères.';
        }

        if (!empty($errors)) {
            ApiResponse::validation($errors);
            return;
        }

        $userId = $user['id']; // Get user ID from JWT
        $userRole = $user['role']; // Get user role from JWT

        try {
            $this->pdo->beginTransaction();

            // 1. Récupérer la demande actuelle pour vérifier les permissions et l'archiver
            $stmt = $this->pdo->prepare('SELECT * FROM demandes WHERE id = ?');
            $stmt->execute([$demandeId]);
            $demande = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$demande) {
                throw new Exception('Demande non trouvée');
            }

            // 2. Vérifier les permissions
            // Check if the user is the owner of the demande
            $isOwner = ($demande['utilisateur_id'] == $userId);
            
            // A demande is only modifiable if it's not already assigned to an instructor
            $isAssignedToInstructor = !empty($demande['instructeur_charge']);
            
            // Admin can always modify, otherwise the owner can modify only if:
            // - The demande is in 'brouillon' or 'deposé' status
            // - AND the demande is not assigned to an instructor
            $canUpdate = ($userRole === 'admin' || 
                          ($isOwner && in_array($demande['statut'], ['brouillon', 'deposé']) && !$isAssignedToInstructor));

            if (!$canUpdate) {
                if ($isAssignedToInstructor && $isOwner) {
                    throw new Exception('Cette demande ne peut plus être modifiée car elle est déjà attribuée à un instructeur.');
                } else {
                    throw new Exception('Permission de modifier cette demande refusée.');
                }
            }

            // 3. Archiver la version actuelle dans `demande_versions`
            $archiveStmt = $this->pdo->prepare('
                INSERT INTO demande_versions (demande_id, titre, description, budget_demande, modifie_par_utilisateur_id)
                VALUES (?, ?, ?, ?, ?)
            ');
            $archiveStmt->execute([
                $demande['id'],
                $demande['titre'],
                $demande['description'],
                $demande['budget_demande'],
                $userId
            ]);

            // 4. Mettre à jour la demande avec les nouvelles données
            $updateStmt = $this->pdo->prepare('
                UPDATE demandes 
                SET titre = ?, description = ?, objectifs = ?, beneficiaires = ?, duree_projet = ?, lieu_realisation = ?, budget_demande = ?, priorite = ?, mis_a_jour_le = CURRENT_TIMESTAMP
                WHERE id = ?
            ');
            $updateStmt->execute([
                htmlspecialchars($titre, ENT_QUOTES, 'UTF-8'),
                htmlspecialchars($description, ENT_QUOTES, 'UTF-8'),
                htmlspecialchars($objectifs, ENT_QUOTES, 'UTF-8'),
                htmlspecialchars($beneficiaires, ENT_QUOTES, 'UTF-8'),
                htmlspecialchars($duree_projet, ENT_QUOTES, 'UTF-8'),
                htmlspecialchars($lieu_realisation, ENT_QUOTES, 'UTF-8'),
                $budget_demande,
                htmlspecialchars($priorite, ENT_QUOTES, 'UTF-8'),
                $demandeId
            ]);

            $this->pdo->commit();

            ApiResponse::success(['message' => 'Demande mise à jour avec succès']);

        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            ApiResponse::error($e->getMessage(), 500);
        }
    }
    
    /**
     * Supprimer une demande
     */
    public function destroy($params): void
    {
        $user = $this->requireJWT();
        if (!$user) {
            return; // requireJWT a déjà envoyé la réponse d'erreur
        }

        $demandeId = $params['id'] ?? null;

        if (!$demandeId) {
            ApiResponse::error('ID de demande invalide ou manquant', 400);
            return;
        }

        try {
            $checkStmt = $this->pdo->prepare('SELECT id, utilisateur_id, titre, statut FROM demandes WHERE id = ?');
            $checkStmt->execute([$demandeId]);
            $demande = $checkStmt->fetch(PDO::FETCH_ASSOC);

            if (!$demande) {
                ApiResponse::error('Demande non trouvée', 404);
                return;
            }

            // Vérifier les permissions : l'utilisateur est le propriétaire OU est un admin.
            if ($user['role'] !== 'admin' && $demande['utilisateur_id'] != $user['id']) {
                ApiResponse::error('Vous n\'avez pas la permission de supprimer cette demande.', 403);
                return;
            }

            // Un non-admin ne peut supprimer qu'un brouillon
            if ($user['role'] !== 'admin' && $demande['statut'] !== 'brouillon') {
                ApiResponse::error('Cette demande ne peut plus être supprimée car elle a été soumise.', 403);
                return;
            }

            // TODO: Supprimer aussi les pièces jointes et l'historique associés

            $deleteStmt = $this->pdo->prepare('DELETE FROM demandes WHERE id = ?');
            $deleteStmt->execute([$demandeId]);

            ApiResponse::success(['message' => 'Demande supprimée avec succès']);

        } catch (PDOException $e) {
            ApiResponse::error('Erreur de base de données: ' . $e->getMessage(), 500);
        }
    }
    
    /**
     * Mettre à jour le statut d'une demande
     */
    public function updateStatus($params): void
    {
        $user = $this->requireJWT(); // Assurez-vous que la permission est gérée ici
        if (!$user) {
            return; // requireJWT a déjà envoyé la réponse d'erreur
        }

        $data = json_decode(file_get_contents('php://input'), true);

        $errors = [];
        $demandeId = $params['id'] ?? null; // Get ID from params
        $nouveauStatut = $data['nouveau_statut'] ?? '';
        $commentaire = $data['commentaire'] ?? '';

        // Validation de l'ID
        if (!filter_var($demandeId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
            $errors['id'] = 'L\'ID de la demande est invalide.';
        }

        // Validation du statut
        $allowed_statuses = ['en_instruction', 'validé', 'rejeté', 'en_attente_commission'];
        if (empty($nouveauStatut)) {
            $errors['nouveau_statut'] = 'Le nouveau statut est requis.';
        } elseif (!in_array($nouveauStatut, $allowed_statuses)) {
            $errors['nouveau_statut'] = 'Le statut fourni n\'est pas valide.';
        }

        // Validation du commentaire
        if (strlen($commentaire) > 2000) {
            $errors['commentaire'] = 'Le commentaire ne peut pas dépasser 2000 caractères.';
        }

        if (!empty($errors)) {
            ApiResponse::validation($errors);
            return;
        }

        $userId = $user['id'];

        try {
            $this->pdo->beginTransaction();

            // 1. Récupérer l'ancien statut et les infos de la demande
            $stmt = $this->pdo->prepare('SELECT statut, utilisateur_id, organisme_id, budget_demande FROM demandes WHERE id = ?');
            $stmt->execute([$demandeId]);
            $demande = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$demande) {
                throw new Exception('Demande non trouvée');
            }
            $ancienStatut = $demande['statut'];
            $organismeId = $demande['organisme_id'];
            $budgetDemande = $demande['budget_demande'];

            // Logique de budget si la demande est validée
            if ($nouveauStatut === 'validé') {
                $anneeActuelle = date('Y');
                $envStmt = $this->pdo->prepare('SELECT * FROM enveloppes_budgetaires WHERE organisme_id = ? AND annee = ?');
                $envStmt->execute([$organismeId, $anneeActuelle]);
                $enveloppe = $envStmt->fetch(PDO::FETCH_ASSOC);

                if (!$enveloppe || ($enveloppe['montant_total'] - $enveloppe['montant_utilise']) < $budgetDemande) {
                    throw new Exception('Budget insuffisant dans l\'enveloppe de l\'organisme pour l\'année en cours.');
                }

                // Mettre à jour l'enveloppe
                $updateEnvStmt = $this->pdo->prepare('UPDATE enveloppes_budgetaires SET montant_utilise = montant_utilise + ? WHERE id = ?');
                $updateEnvStmt->execute([$budgetDemande, $enveloppe['id']]);
            }

            // 2. Mettre à jour le statut de la demande
            $updateStmt = $this->pdo->prepare('UPDATE demandes SET statut = ? WHERE id = ?');
            $updateStmt->execute([$nouveauStatut, $demandeId]);

            // 3. Enregistrer dans l'historique
            $historyStmt = $this->pdo->prepare('
                INSERT INTO demande_historique (demande_id, utilisateur_id, ancien_statut, nouveau_statut, commentaire)
                VALUES (?, ?, ?, ?, ?)
            ');
            $historyStmt->execute([$demandeId, $userId, $ancienStatut, $nouveauStatut, $commentaire]);

            // 4. Récupérer l'email du demandeur pour la notification
            $userStmt = $this->pdo->prepare('SELECT email, prenom FROM utilisateurs WHERE id = ?');
            $userStmt->execute([$demande['utilisateur_id']]); // Utiliser l'ID utilisateur de la demande
            $demandeur = $userStmt->fetch(PDO::FETCH_ASSOC);

            $this->pdo->commit();

            // 5. Envoyer une notification par email
            if ($demandeur) {
                $mail = new Mail();
                $sujet = "Mise à jour de votre demande de subvention";
                $corps = "<p>Bonjour {$demandeur['prenom']},</p>
                          <p>Le statut de votre demande #{$demandeId} a été mis à jour.</p>
                          <p>Nouveau statut : <strong>{$nouveauStatut}</strong></p>";
                if ($commentaire) {
                    $corps .= "<p>Commentaire de l'instructeur : <em>{$commentaire}</em></p>";
                }
                $mail->send($demandeur['email'], $sujet, $corps);
            }

            ApiResponse::success(['message' => 'Statut mis à jour avec succès']);

        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            ApiResponse::error($e->getMessage(), 500);
        }
    }
    
    public function getDashboardStats(): void
    {
        $user = $this->requireJWT();
        if (!$user) {
            return; // requireJWT a déjà envoyé la réponse d'erreur
        }
        $userRole = $user['role'];
        $userId = $user['id'];

        try {
            $whereClause = '';
            $params = [];

            // Si l'utilisateur est un demandeur, on filtre par son ID
            if ($userRole === 'demandeur') {
                $whereClause = ' WHERE utilisateur_id = ?';
                $params[] = $userId;
            }

            // Statistiques générales
            $totalDemandesStmt = $this->pdo->prepare('SELECT COUNT(*) as total FROM demandes' . $whereClause);
            $totalDemandesStmt->execute($params);
            $totalDemandes = $totalDemandesStmt->fetch(PDO::FETCH_ASSOC)['total'];

            $totalBudgetStmt = $this->pdo->prepare('SELECT SUM(budget_demande) as total FROM demandes' . $whereClause);
            $totalBudgetStmt->execute($params);
            $totalBudget = $totalBudgetStmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

            // Demandes par statut
            $statutStmt = $this->pdo->prepare('SELECT statut, COUNT(*) as count FROM demandes' . $whereClause . ' GROUP BY statut');
            $statutStmt->execute($params);
            $demandesParStatut = $statutStmt->fetchAll(PDO::FETCH_KEY_PAIR);

            // Budget par statut
            $budgetStmt = $this->pdo->prepare('SELECT statut, SUM(budget_demande) as sum FROM demandes' . $whereClause . ' GROUP BY statut');
            $budgetStmt->execute($params);
            $budgetParStatut = $budgetStmt->fetchAll(PDO::FETCH_KEY_PAIR);

            ApiResponse::success([
                'totalDemandes' => (int)$totalDemandes,
                'budgetTotalDemande' => (float)$totalBudget,
                'demandesParStatut' => $demandesParStatut,
                'budgetParStatut' => $budgetParStatut
            ]);

        } catch (PDOException $e) {
            ApiResponse::error('Erreur de base de données: ' . $e->getMessage(), 500);
        }
    }

    public function getAttachments($params): void
    {
        $user = $this->requireJWT();
        if (!$user) {
            return; // requireJWT a déjà envoyé la réponse d'erreur
        }

        $demandeId = $params['id'] ?? null;

        if (!isset($demandeId) || empty($demandeId)) {
            ApiResponse::error('ID de demande manquant', 400);
            return;
        }

        try {
            $stmt = $this->pdo->prepare('SELECT * FROM pieces_jointes WHERE demande_id = ?');
            $stmt->execute([$demandeId]);
            $attachments = $stmt->fetchAll(PDO::FETCH_ASSOC);

            ApiResponse::success($attachments);

        } catch (PDOException $e) {
            ApiResponse::error('Erreur de base de données: ' . $e->getMessage(), 500);
        }
    }

    public function getPdf($params): void
    {
        $user = $this->requireJWT();
        if (!$user) {
            return; // requireJWT a déjà envoyé la réponse d'erreur
        }

        $demandeId = $params['id'] ?? null;

        if (!isset($demandeId) || empty($demandeId)) {
            http_response_code(400);
            die('ID de demande manquant');
        }

        try {
            $stmt = $this->pdo->prepare('
                SELECT 
                    d.id, d.titre, d.description, d.statut, d.budget_demande, d.cree_le,
                    o.nom as nom_organisme,
                    CONCAT(u.prenom, \' \', u.nom_famille) as nom_utilisateur
                FROM demandes d
                JOIN organismes o ON d.organisme_id = o.id
                JOIN utilisateurs u ON d.utilisateur_id = u.id
                WHERE d.id = ?
            ');
            $stmt->execute([$demandeId]);
            $demande = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$demande) {
                http_response_code(404);
                die('Demande non trouvée');
            }

            // Création du PDF
            $pdf = new \FPDF();
            $pdf->AddPage();
            $pdf->SetFont('Arial', 'B', 16);

            // Titre du document
            $pdf->Cell(0, 10, 'Dossier de Subvention N°' . $demande['id'], 0, 1, 'C');
            $pdf->Ln(10);

            // Contenu
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell(50, 10, 'Titre du projet:');
            $pdf->SetFont('Arial', '', 12);
            $pdf->MultiCell(0, 10, utf8_decode($demande['titre']));
            $pdf->Ln(5);

            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell(50, 10, 'Demandeur:');
            $pdf->SetFont('Arial', '', 12);
            $pdf->Cell(0, 10, utf8_decode($demande['nom_utilisateur']));
            $pdf->Ln(10);

            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell(50, 10, 'Organisme:');
            $pdf->SetFont('Arial', '', 12);
            $pdf->Cell(0, 10, utf8_decode($demande['nom_organisme']));
            $pdf->Ln(10);

            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell(50, 10, 'Statut actuel:');
            $pdf->SetFont('Arial', '', 12);
            $pdf->Cell(0, 10, $demande['statut']);
            $pdf->Ln(10);

            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell(50, 10, 'Montant demandé:');
            $pdf->SetFont('Arial', '', 12);
            $pdf->Cell(0, 10, number_format($demande['budget_demande'], 2, ',', ' ') . ' EUR');
            $pdf->Ln(10);

            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell(50, 10, 'Description:');
            $pdf->SetFont('Arial', '', 12);
            $pdf->MultiCell(0, 10, utf8_decode($demande['description']));
            $pdf->Ln(10);

            // Signature simulée
            $pdf->Ln(20);
            $pdf->SetFont('Arial', 'I', 10);
            $pdf->Cell(0, 10, 'Document généré le ' . date('d/m/Y') . ' par SubventApp (signature simulée)', 0, 1, 'R');

            $pdf->Output('D', 'demande_' . $demandeId . '.pdf');

        } catch (\Exception $e) {
            http_response_code(500);
            die('Erreur lors de la génération du PDF: ' . $e->getMessage());
        }
    }

    public function getVersions($params): void
    {
        $user = $this->requireJWT();
        if (!$user) {
            return; // requireJWT a déjà envoyé la réponse d'erreur
        }

        $demandeId = $params['id'] ?? null;

        if (!isset($demandeId) || empty($demandeId)) {
            ApiResponse::error('ID de demande manquant', 400);
            return;
        }

        try {
            // On doit d'abord vérifier que l'utilisateur a le droit de voir la demande principale
            $demandeStmt = $this->pdo->prepare('SELECT organisme_id FROM demandes WHERE id = ?');
            $demandeStmt->execute([$demandeId]);
            $demande = $demandeStmt->fetch(PDO::FETCH_ASSOC);

            if (!$demande) {
                ApiResponse::error('Demande non trouvée', 404);
                return;
            }

            // Vérifier les permissions si nécessaire
            // Pour l'instant, on suppose que requireJWT() a déjà vérifié l'authentification

            // Récupérer les versions
            $stmt = $this->pdo->prepare('
                SELECT v.*, CONCAT(u.prenom, \' \', u.nom_famille) as modifie_par
                FROM demande_versions v
                JOIN utilisateurs u ON v.modifie_par_utilisateur_id = u.id
                WHERE v.demande_id = ?
                ORDER BY v.version_creee_le DESC
            ');
            $stmt->execute([$demandeId]);

            $versions = $stmt->fetchAll(PDO::FETCH_ASSOC);

            ApiResponse::success($versions);

        } catch (\Exception $e) {
            ApiResponse::error($e->getMessage(), 500);
        }
    }

    public function getAdminDashboardStats(): void
    {
        $user = $this->requireJWT();
        if (!$user) {
            return; // requireJWT a déjà envoyé la réponse d'erreur
        }
        // Vérifier le rôle admin
        if ($user['role'] !== 'admin') {
            ApiResponse::error('Accès refusé. Rôle admin requis.', 403);
            return;
        }

        try {
            // Nombre total de demandes
            $stmt_demandes = $this->pdo->query('SELECT COUNT(*) FROM demandes');
            $total_demandes = $stmt_demandes->fetchColumn();

            // Nombre total d'utilisateurs
            $stmt_users = $this->pdo->query('SELECT COUNT(*) FROM utilisateurs');
            $total_users = $stmt_users->fetchColumn();

            // Montant total accordé
            $stmt_montant = $this->pdo->query("SELECT SUM(budget_demande) FROM demandes WHERE statut = 'validé'");
            $total_montant_accorde = $stmt_montant->fetchColumn() ?? 0;

            // Répartition des demandes par statut
            $stmt_status = $this->pdo->query("SELECT statut, COUNT(*) as count FROM demandes GROUP BY statut");
            $demandes_par_statut = $stmt_status->fetchAll(PDO::FETCH_ASSOC);

            ApiResponse::success([
                'total_demandes' => (int)$total_demandes,
                'total_users' => (int)$total_users,
                'total_montant_accorde' => (float)$total_montant_accorde,
                'demandes_par_statut' => $demandes_par_statut
            ]);

        } catch (PDOException $e) {
            ApiResponse::error('Erreur interne du serveur: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Évaluer une demande
     */
    public function evaluate($params): void
    {
        $user = $this->requireJWT();
        if (!$user) {
            return; // requireJWT a déjà envoyé la réponse d'erreur
        }
        // Vérifier les rôles autorisés
        if (!in_array($user['role'], ['instructeur', 'admin'])) {
            ApiResponse::error('Accès refusé. Rôle instructeur ou admin requis.', 403);
            return;
        }

        $demandeId = $params['id'] ?? null;

        if (!filter_var($demandeId, FILTER_VALIDATE_INT)) {
            ApiResponse::error('ID de demande invalide ou manquant', 400);
            return;
        }

        try {
            $stmt = $this->pdo->prepare('SELECT * FROM demandes WHERE id = ?');
            $stmt->execute([$demandeId]);
            $demande = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$demande) {
                ApiResponse::error('Demande non trouvée', 404);
                return;
            }

            $moteur = new \App\Core\MoteurRegles($this->pdo);
            $resultats = $moteur->evaluerDemande($demande);

            ApiResponse::success($resultats);

        } catch (\Exception $e) {
            ApiResponse::error($e->getMessage(), 500);
        }
    }
    
}
