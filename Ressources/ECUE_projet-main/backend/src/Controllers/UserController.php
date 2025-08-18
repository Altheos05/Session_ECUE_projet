<?php

namespace App\Controllers;

use PDO;
use PDOException;
use Exception;
use App\Http\Response;
use App\Http\ApiResponse;
use App\Auth\JWTManager;
use Services\ActivityLogger;

require_once __DIR__ . '/../../api/services/ActivityLogger.php';

class UserController extends BaseController
{
    /**
     * Lister tous les utilisateurs (admin seulement)
     */
    public function index(): void
    {
        $user = $this->requireJWT(['admin']);
        if (!$user) {
            return; // requireJWT a déjà envoyé la réponse d'erreur
        }

        try {
            $sql = '
                SELECT 
                    u.id, u.prenom, u.nom_famille, u.email, u.role, u.actif,
                    o.nom as nom_organisme, o.type as type_organisme
                FROM utilisateurs u
                LEFT JOIN organismes o ON u.organisme_id = o.id
                ORDER BY u.id DESC
            ';

            $stmt = $this->pdo->query($sql);
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

            ApiResponse::success($users);

        } catch (PDOException $e) {
            ApiResponse::error('Erreur de base de données: ' . $e->getMessage(), 500);
        }
    }


    public function getOperationsHistory(): void
    {
        $this->requireJWT(['admin']);

        try {
            $stmt = $this->pdo->query("
                SELECT h.*, u.prenom, u.nom_famille, u.email, u.role
                FROM historique_operations h
                JOIN utilisateurs u ON h.utilisateur_id = u.id
                ORDER BY h.date_operation DESC
                LIMIT 100
            ");
            
            $history = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ApiResponse::success($history);
            
        } catch (PDOException $e) {
            ApiResponse::error('Erreur de base de données: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Afficher un utilisateur spécifique
     */
    public function show(array $params): void
    {
        $user = $this->requireJWT();
        $id = $params['id'] ?? null;

        if (!$id) {
            ApiResponse::error('ID utilisateur requis', 400);
            return;
        }

        // Un utilisateur ne peut voir que ses propres données, sauf si admin
        if ($user['role'] !== 'admin' && $user['id'] != $id) {
            ApiResponse::forbidden('Accès interdit');
            return;
        }

        try {
            $stmt = $this->pdo->prepare("
                SELECT u.id, u.prenom, u.nom_famille, u.email, u.telephone,
                       u.role, u.statut, u.date_creation, u.derniere_connexion,
                       u.poste, u.adresse, u.ville, u.code_postal,
                       o.nom as organisme_nom, o.id as organisme_id
                FROM utilisateurs u
                LEFT JOIN organismes o ON u.organisme_id = o.id
                WHERE u.id = ?
            ");
            $stmt->execute([$id]);
            $userData = $stmt->fetch();

            if (!$userData) {
                ApiResponse::notFound('Utilisateur non trouvé');
                return;
            }

            // Ne pas exposer le mot de passe
            unset($userData['mot_de_passe']);

            ApiResponse::success($userData);

        } catch (Exception $e) {
            error_log('Erreur affichage utilisateur: ' . $e->getMessage());
            ApiResponse::error('Erreur lors de la récupération de l\'utilisateur', 500);
        }
    }

    /**
     * Créer un nouvel utilisateur (admin seulement)
     */
    public function store(): void
    {
        $user = $this->requireJWT(['admin']);
        if (!$user) {
            return;
        }

        $data = $this->getRequestData();

        try {
            // Validation
            $errors = [];
            
            // Validation des champs requis
            $requiredFields = ['prenom', 'nom_famille', 'email', 'mot_de_passe', 'role'];
            foreach ($requiredFields as $field) {
                if (empty($data[$field])) {
                    $errors[$field] = "Le champ $field est requis";
                }
            }
            
            // Validation email
            if (!empty($data['email']) && !$this->validateEmail($data['email'])) {
                $errors['email'] = 'Format d\'email invalide';
            }
            
            // Vérifier si l'email existe déjà
            if (!empty($data['email'])) {
                $stmt = $this->pdo->prepare('SELECT id FROM utilisateurs WHERE email = ?');
                $stmt->execute([$data['email']]);
                if ($stmt->fetch()) {
                    $errors['email'] = 'Cette adresse email est déjà utilisée';
                }
            }
            
            // Validation du rôle
            $validRoles = ['admin', 'demandeur', 'instructeur', 'commission'];
            if (!empty($data['role']) && !in_array($data['role'], $validRoles)) {
                $errors['role'] = 'Rôle invalide';
            }
            
            if (!empty($errors)) {
                ApiResponse::validation($errors);
                return;
            }
            
            // Créer l'utilisateur
            $stmt = $this->pdo->prepare("
                INSERT INTO utilisateurs (prenom, nom_famille, email, mot_de_passe, role, organisme_id, actif)
                VALUES (?, ?, ?, ?, ?, ?, 1)
            ");
            
            $stmt->execute([
                $this->sanitizeString($data['prenom']),
                $this->sanitizeString($data['nom_famille']),
                $data['email'],
                password_hash($data['mot_de_passe'], PASSWORD_BCRYPT),
                $data['role'],
                !empty($data['organisme_id']) ? (int)$data['organisme_id'] : null
            ]);
            
            $newId = $this->pdo->lastInsertId();
            
            // Logger l'activité
            try {
                $activityLogger = new ActivityLogger($this->pdo);
                $activityLogger->logCreate(
                    'user',
                    $newId,
                    $data['prenom'] . ' ' . $data['nom_famille'],
                    "Création d'un nouvel utilisateur : {$data['prenom']} {$data['nom_famille']} (rôle: {$data['role']})",
                    [
                        'email' => $data['email'],
                        'role' => $data['role'],
                        'organisme_id' => $data['organisme_id'] ?? null
                    ]
                );
            } catch (Exception $e) {
                error_log('Erreur ActivityLogger: ' . $e->getMessage());
            }
            
            ApiResponse::created([
                'message' => 'Utilisateur créé avec succès',
                'id' => $newId
            ]);
            
        } catch (Exception $e) {
            error_log('Erreur création utilisateur: ' . $e->getMessage());
            ApiResponse::error('Erreur lors de la création de l\'utilisateur', 500);
        }
    }

    /**
     * Mettre à jour un utilisateur
     */
    public function update(array $params): void
    {
        $user = $this->requireJWT();
        $id = $params['id'] ?? null;

        if (!$id) {
            ApiResponse::error('ID utilisateur requis', 400);
            return;
        }

        // Un utilisateur ne peut modifier que ses propres données, sauf si admin
        if ($user['role'] !== 'admin' && $user['id'] != $id) {
            ApiResponse::forbidden('Accès interdit');
            return;
        }

        $data = $this->getRequestData();

        try {
            // Vérifier si l'utilisateur existe et récupérer ses données actuelles
            $stmt = $this->pdo->prepare('SELECT * FROM utilisateurs WHERE id = ?');
            $stmt->execute([$id]);
            $existingUser = $stmt->fetch();

            if (!$existingUser) {
                ApiResponse::notFound('Utilisateur non trouvé');
                return;
            }

            // Validation
            $errors = [];
            if (isset($data['email']) && !$this->validateEmail($data['email'])) {
                $errors['email'] = 'Format d\'email invalide';
            }

            // Vérifier si l'email existe déjà (sauf pour cet utilisateur)
            if (isset($data['email']) && $data['email'] !== $existingUser['email']) {
                $stmt = $this->pdo->prepare('SELECT id FROM utilisateurs WHERE email = ? AND id != ?');
                $stmt->execute([$data['email'], $id]);
                if ($stmt->fetch()) {
                    $errors['email'] = 'Cette adresse email est déjà utilisée';
                }
            }

            if (!empty($errors)) {
                ApiResponse::validation($errors);
                return;
            }

            // Construire la requête de mise à jour
            $updateFields = [];
            $updateParams = [];

            $allowedFields = ['prenom', 'nom_famille', 'email', 'telephone', 'poste', 'adresse', 'ville', 'code_postal'];
            
            // Seul un admin peut modifier le rôle et l'organisme
            if ($user['role'] === 'admin') {
                $allowedFields = array_merge($allowedFields, ['role', 'organisme_id', 'statut']);
            }

            foreach ($allowedFields as $field) {
                if (isset($data[$field])) {
                    $updateFields[] = "$field = ?";
                    $updateParams[] = $this->sanitizeString($data[$field]);
                }
            }

            // Gestion du mot de passe
            if (!empty($data['password'])) {
                $updateFields[] = "mot_de_passe = ?";
                $updateParams[] = password_hash($data['password'], PASSWORD_BCRYPT);
            }

            if (empty($updateFields)) {
                ApiResponse::error('Aucune donnée à mettre à jour', 400);
                return;
            }

            $updateParams[] = $id;

            $stmt = $this->pdo->prepare("
                UPDATE utilisateurs 
                SET " . implode(', ', $updateFields) . "
                WHERE id = ?
            ");
            $stmt->execute($updateParams);

            // Récupérer l'utilisateur mis à jour
            $stmt = $this->pdo->prepare("
                SELECT u.id, u.prenom, u.nom_famille, u.email, u.telephone,
                       u.role, u.statut, u.date_creation, u.derniere_connexion,
                       u.poste, u.adresse, u.ville, u.code_postal,
                       o.nom as organisme_nom, o.id as organisme_id
                FROM utilisateurs u
                LEFT JOIN organismes o ON u.organisme_id = o.id
                WHERE u.id = ?
            ");
            $stmt->execute([$id]);
            $updatedUser = $stmt->fetch();

            // Logger l'activité
            try {
                $activityLogger = new ActivityLogger($this->pdo);
                $changes = [];
                foreach ($data as $key => $value) {
                    if (isset($existingUser[$key]) && $existingUser[$key] != $value) {
                        $changes[$key] = ['old' => $existingUser[$key], 'new' => $value];
                    }
                }
                
                $activityLogger->logUpdate(
                    'user',
                    $id,
                    $updatedUser['prenom'] . ' ' . $updatedUser['nom_famille'],
                    "Modification de l'utilisateur : {$updatedUser['prenom']} {$updatedUser['nom_famille']}",
                    $changes,
                    $data
                );
            } catch (Exception $e) {
                error_log('Erreur ActivityLogger: ' . $e->getMessage());
            }

            ApiResponse::updated($updatedUser);

        } catch (Exception $e) {
            error_log('Erreur mise à jour utilisateur: ' . $e->getMessage());
            ApiResponse::error('Erreur lors de la mise à jour de l\'utilisateur', 500);
        }
    }

    /**
     * Basculer le statut d'un utilisateur (admin seulement)
     */
    public function toggleStatus($params): void
    {
        $this->requireJWT(['admin']);
        $userId = $params['id'] ?? null;

        if (!$userId) {
            ApiResponse::error('ID utilisateur invalide ou manquant', 400);
            return;
        }

        try {
            // Récupérer le statut actuel de l'utilisateur
            $stmt = $this->pdo->prepare('SELECT statut FROM utilisateurs WHERE id = ?');
            $stmt->execute([$userId]);
            $currentUser = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$currentUser) {
                ApiResponse::error('Utilisateur non trouvé', 404);
                return;
            }

            // Inverser le statut
            $newStatus = ($currentUser['statut'] === 'actif') ? 'inactif' : 'actif';

            // Mettre à jour le statut de l'utilisateur
            $updateStmt = $this->pdo->prepare('UPDATE utilisateurs SET statut = ? WHERE id = ?');
            $updateStmt->execute([$newStatus, $userId]);

            ApiResponse::success(['success' => true, 'new_status' => $newStatus]);

        } catch (PDOException $e) {
            ApiResponse::error('Erreur de base de données: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Supprimer un utilisateur (admin seulement)
     */
    public function destroy(array $params): void
    {
        $user = $this->requireJWT(['admin']);
        $id = $params['id'] ?? null;

        if (!$id) {
            ApiResponse::error('ID utilisateur requis', 400);
            return;
        }

        // Empêcher la suppression de son propre compte
        if ($user['id'] == $id) {
            ApiResponse::error('Vous ne pouvez pas supprimer votre propre compte', 400);
            return;
        }

        try {
            // Vérifier si l'utilisateur existe
            $stmt = $this->pdo->prepare('SELECT id, prenom, nom_famille, email, role FROM utilisateurs WHERE id = ?');
            $stmt->execute([$id]);
            $userToDelete = $stmt->fetch();
            if (!$userToDelete) {
                ApiResponse::notFound('Utilisateur non trouvé');
                return;
            }

            // Vérifier s'il y a des demandes liées
            $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM demandes WHERE utilisateur_id = ?');
            $stmt->execute([$id]);
            $demandesCount = $stmt->fetchColumn();

            if ($demandesCount > 0) {
                ApiResponse::error('Impossible de supprimer cet utilisateur car il a des demandes associées', 409);
                return;
            }

            // Supprimer l'utilisateur
            $stmt = $this->pdo->prepare('DELETE FROM utilisateurs WHERE id = ?');
            $stmt->execute([$id]);

            // Logger l'activité
            try {
                $activityLogger = new ActivityLogger($this->pdo);
                $activityLogger->logDelete(
                    'user',
                    $id,
                    $userToDelete['prenom'] . ' ' . $userToDelete['nom_famille'],
                    "Suppression de l'utilisateur : {$userToDelete['prenom']} {$userToDelete['nom_famille']} ({$userToDelete['email']}, rôle: {$userToDelete['role']})",
                    $userToDelete
                );
            } catch (Exception $e) {
                error_log('Erreur ActivityLogger: ' . $e->getMessage());
            }

            ApiResponse::deleted();

        } catch (Exception $e) {
            error_log('Erreur suppression utilisateur: ' . $e->getMessage());
            ApiResponse::error('Erreur lors de la suppression de l\'utilisateur', 500);
        }
    }

    /**
     * Vérifier si un email existe
     */
    public function checkEmail(): void
    {
        $data = $this->getRequestData();
        $email = $data['email'] ?? '';

        if (empty($email)) {
            ApiResponse::error('Email requis', 400);
            return;
        }

        try {
            $stmt = $this->pdo->prepare('SELECT id FROM utilisateurs WHERE email = ?');
            $stmt->execute([$email]);
            $exists = $stmt->fetch() !== false;

            ApiResponse::success(['exists' => $exists]);

        } catch (Exception $e) {
            error_log('Erreur vérification email: ' . $e->getMessage());
            ApiResponse::error('Erreur lors de la vérification', 500);
        }
    }
}
