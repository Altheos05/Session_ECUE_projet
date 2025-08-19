<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Request;
use App\Core\AuthManager;
use App\Core\CrudException;
use App\Services\UserService;
use App\Models\UtilisateurModel;
use JetBrains\PhpStorm\NoReturn;
use PDO;

class AuthController extends BaseController
{
    public function __construct(
        private readonly UserService $userService,
        private readonly PDO $pdo
    ) {}

    public function login(): void
    {
        $data = Request::json();
        $email = $data['email'] ?? $data['username'] ?? null;
        $password = $data['password'] ?? $data['mot_de_passe'] ?? null;
        $grantType = $data['grant_type'] ?? 'password';
        $scope = $data['scope'] ?? '';

        if (empty($email) || empty($password)) {
            $this->jsonError('Email et mot de passe requis', [], 422);
            return;
        }

        if ($grantType !== 'password') {
            $this->jsonError('Type de grant non supporté', [], 422);
            return;
        }

        try {
            $user = $this->userService->verifyCredentials($email, $password);

            if (!$user) {
                $this->jsonError('Identifiants invalides', [], 401);
                return;
            }

            // Génération des scopes basés sur le rôle et la demande
            $requestedScopes = !empty($scope) ? explode(' ', $scope) : [];
            $userScopes = AuthManager::getScopesForRole($user->role);
            $grantedScopes = empty($requestedScopes) ? $userScopes : array_intersect($requestedScopes, $userScopes);

            $tokenData = AuthManager::generateTokenWithScopes($user->toArray(), $grantedScopes);

            $this->jsonSuccess('Connexion réussie', $tokenData);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 500);
        }
    }

    public function refreshToken(): void
    {
        $data = Request::json();
        $refreshToken = $data['refresh_token'] ?? null;

        if (empty($refreshToken)) {
            $this->jsonError('Refresh token requis', [], 422);
            return;
        }

        $tokenData = AuthManager::refreshToken($refreshToken);

        if (!$tokenData) {
            $this->jsonError('Refresh token invalide ou expiré', [], 401);
            return;
        }

        $this->jsonSuccess('Token rafraîchi avec succès', $tokenData);
    }

    #[NoReturn]
    public function logout(): void
    {
        $this->jsonSuccess('Déconnexion réussie. Veuillez supprimer le token côté client.');
    }

    #[NoReturn]
    public function me(): void
    {
        $user = AuthManager::getAuthenticatedUser();

        if (!$user) {
            $this->jsonError('Utilisateur non connecté', [], 401);
            return;
        }

        $this->jsonSuccess('Utilisateur connecté', ['user' => $user]);
    }

    public function register(): void
    {
        // Détecter le type de contenu et traiter en conséquence
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        $isFormData = strpos($contentType, 'multipart/form-data') !== false;
        
        if ($isFormData) {
            // Traitement FormData avec fichiers
            $data = $_POST;
            $files = $_FILES;
            error_log('Registration FormData received: ' . json_encode($data));
            error_log('Files received: ' . json_encode(array_keys($files)));
        } else {
            // Traitement JSON classique
            $data = Request::json();
            $files = [];
            error_log('Registration JSON data received: ' . json_encode($data));
        }

        // Validation des champs requis avec support des deux formats
        $nom = $data['nom'] ?? $data['name'] ?? null;
        $email = $data['email'] ?? null;
        $password = $data['mot_de_passe'] ?? $data['password'] ?? null;
        $telephone = $data['telephone'] ?? $data['phone'] ?? null;
        $quartier = $data['quartier'] ?? $data['district'] ?? null;

        error_log("Parsed fields - nom: $nom, email: $email, password: " . (!empty($password) ? 'SET' : 'EMPTY') . ", telephone: $telephone");

        if (empty($nom) || empty($email) || empty($password) || empty($telephone)) {
            $this->jsonError('Nom, email, mot de passe et téléphone sont requis', [
                'required_fields' => ['nom', 'email', 'password', 'telephone'],
                'received_data' => array_keys($data)
            ], 422);
            return;
        }

        try {
            if ($this->userService->findByEmail($email)) {
                $this->jsonError('Cet email est déjà utilisé', [], 422);
                return;
            }

            $role = $data['role'] ?? 'citoyen';
            if (!in_array($role, ['citoyen', 'municipalite', 'admin'])) {
                $this->jsonError('Le rôle spécifié n\'est pas valide.', [], 422);
                return;
            }

            $user = new UtilisateurModel();
            $user->fromArray([
                'nom' => $nom,
                'prenom' => $data['prenom'] ?? '',
                'email' => $email,
                'mot_de_passe' => $password,
                'telephone' => $telephone,
                'quartier' => $quartier,
                'role' => $role,
            ]);

            $createdUser = $this->userService->create($user);

            // Traitement des fichiers uploadés si présents
            if (!empty($files)) {
                $this->handleFileUploads($createdUser->id, $files);
            }

            $userScopes = AuthManager::getScopesForRole($createdUser->role);
            $tokenData = AuthManager::generateTokenWithScopes($createdUser->toArray(), $userScopes);
            $this->jsonSuccess(
                'Inscription réussie',
                ['token' => $tokenData, 'user' => $createdUser->toPublicArray()],
                201
            );
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        } catch (\Throwable $e) {
            error_log('Registration error: ' . $e->getMessage());
            $this->jsonError('Erreur serveur lors de l\'inscription.', [], 500);
        }
    }

    /**
     * Traiter les fichiers uploadés lors de l\'inscription
     */
    private function handleFileUploads(int $userId, array $files): void
    {
        $uploadDir = __DIR__ . '/../../storage/documents/';
        
        // Créer le répertoire s\'il n\'existe pas
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        foreach ($files as $fieldName => $file) {
            if ($file['error'] === UPLOAD_ERR_OK) {
                $this->processUploadedFile($userId, $fieldName, $file, $uploadDir);
            } else {
                error_log("Erreur upload fichier $fieldName: " . $file['error']);
            }
        }
    }

    /**
     * Traiter un fichier uploadé individuel
     */
    private function processUploadedFile(int $userId, string $fieldName, array $file, string $uploadDir): void
    {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf'];
        $maxSize = 5 * 1024 * 1024; // 5MB

        // Validation du type de fichier
        if (!in_array($file['type'], $allowedTypes)) {
            error_log("Type de fichier non autorisé: " . $file['type']);
            return;
        }

        // Validation de la taille
        if ($file['size'] > $maxSize) {
            error_log("Fichier trop volumineux: " . $file['size']);
            return;
        }

        // Générer un nom de fichier unique
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $fileName = $userId . '_' . $fieldName . '_' . time() . '.' . $extension;
        $filePath = $uploadDir . $fileName;

        // Déplacer le fichier
        if (move_uploaded_file($file['tmp_name'], $filePath)) {
            // Enregistrer la référence en base de données
            $this->saveDocumentReference($userId, $fieldName, $fileName, $file['name']);
            error_log("Fichier $fieldName uploadé avec succès: $fileName");
        } else {
            error_log("Erreur lors du déplacement du fichier $fieldName");
        }
    }

    /**
     * Enregistrer la référence du document en base de données
     */
    private function saveDocumentReference(int $userId, string $type, string $fileName, string $originalName): void
    {
        try {
            // Mapper les noms de champs aux types de documents de la DB
            $documentType = match($type) {
                'cni' => 'cni',
                'facture' => 'facture_electricite',
                default => $type
            };

            $sql = "INSERT INTO documents_utilisateur (utilisateur_id, type_document, nom_fichier, chemin_fichier, taille_fichier, statut_verification) \n                    VALUES (:user_id, :type, :filename, :filepath, :filesize, 'en_attente')";
            
            $filePath = 'storage/documents/' . $fileName;
            $fileSize = filesize(__DIR__ . '/../../storage/documents/' . $fileName);
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':user_id' => $userId,
                ':type' => $documentType,
                ':filename' => $fileName,
                ':filepath' => $filePath,
                ':filesize' => $fileSize
            ]);
            
            error_log("Référence document sauvegardée: $documentType pour utilisateur $userId");
        } catch (\Exception $e) {
            error_log("Erreur sauvegarde référence document: " . $e->getMessage());
        }
    }
}