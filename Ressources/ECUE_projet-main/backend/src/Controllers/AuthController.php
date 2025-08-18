<?php

namespace App\Controllers;

use App\Auth\JWTManager;
use App\Models\User;
use App\Http\ApiResponse;
use Services\ActivityLogger;
use PDO;
use PDOException;
use Exception;

require_once __DIR__ . '/../../api/services/ActivityLogger.php';

class AuthController extends BaseController
{
    private JWTManager $jwtManager;

    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo);
        $this->jwtManager = new JWTManager();
    }

    

    public function getCurrentUser(): void
    {
        $user = $this->requireAuth();

        if (!$user) {
            // Normalement, requireAuth gère déjà ça, mais par sécurité.
            ApiResponse::error('Non authentifié', 401);
            return;
        }

        ApiResponse::success([
            'id' => $user['id'],
            'nom' => $user['prenom'] . ' ' . $user['nom_famille'],
            'email' => $user['email'],
            'role' => $user['role'],
            'organisme_id' => $user['organisme_id']
        ]);
    }

    /**
     * Connexion utilisateur
     */
    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            ApiResponse::error('Méthode non autorisée', 405);
            return;
        }

        // Récupérer les données soit du $_POST (FormData) soit du JSON
        if (!empty($_POST)) {
            $data = $_POST;
        } else {
            $data = json_decode(file_get_contents('php://input'), true);
        }

        $errors = [];

        // Validation détaillée des données
        if (empty($data['email'])) {
            $errors['email'] = 'L\'adresse email est requise pour l\'inscription';
        }

        if (empty($data['mot_de_passe'])) {
            $errors['mot_de_passe'] = 'Le mot de passe est requis pour l\'inscription';
        }

        if (empty($data['prenom'])) {
            $errors['prenom'] = 'Le prénom est requis pour l\'inscription';
        }

        if (empty($data['nom_famille'])) {
            $errors['nom_famille'] = 'Le nom de famille est requis pour l\'inscription';
        }

        // Déterminer le type d'utilisateur et valider en conséquence
        $user_type = $data['user_type'] ?? 'demandeur';

        // Validation conditionnelle de l'organisme
        if ($user_type === 'other') {
            // Pour les membres d'organismes publics, l'organisme est obligatoire
            if (empty($data['organisme_id'])) {
                $errors['organisme_id'] = 'Veuillez sélectionner un organisme pour les membres d\'organisme public';
            }
        } else {
            // Pour les demandeurs, l'organisme n'est pas requis (mettre à null)
            $data['organisme_id'] = null;
        }

        if (empty($data['telephone'])) {
            $errors['telephone'] = 'Le numéro de téléphone est requis pour l\'inscription';
        }

        // Gérer le téléchargement des fichiers d'identité
        $recto_path = null;
        $verso_path = null;

        if (isset($_FILES['recto_identite']) && $_FILES['recto_identite']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = __DIR__ . '/../../uploads/identites/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            $recto_path = $upload_dir . basename($_FILES['recto_identite']['name']);
            move_uploaded_file($_FILES['recto_identite']['tmp_name'], $recto_path);
        }

        if (isset($_FILES['verso_identite']) && $_FILES['verso_identite']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = __DIR__ . '/../../uploads/identites/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            $verso_path = $upload_dir . basename($_FILES['verso_identite']['name']);
            move_uploaded_file($_FILES['verso_identite']['tmp_name'], $verso_path);
        }

        // Validation du format email
        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Veuillez saisir une adresse email valide';
        }

        // Validation de la force du mot de passe
        if (!empty($data['mot_de_passe']) && strlen($data['mot_de_passe']) < 6) {
            $errors['mot_de_passe'] = 'Le mot de passe doit contenir au moins 6 caractères';
        }

        // Validation du numéro de téléphone ivoirien
        if (!empty($data['telephone']) && !preg_match('/^\+225[0-9]{8,10}$/', $data['telephone'])) {
            $errors['telephone'] = 'Le numéro doit commencer par +225 suivi de 8 à 10 chiffres';
        }

        if (!empty($errors)) {
            ApiResponse::validation($errors);
            return;
        }

        try {
            // Vérifier si l'organisme existe (seulement si un organisme est fourni)
            if ($data['organisme_id'] !== null) {
                $stmt = $this->pdo->prepare('SELECT id FROM organismes WHERE id = ?');
                $stmt->execute([$data['organisme_id']]);
                if (!$stmt->fetch()) {
                    ApiResponse::error('L\'organisme sélectionné n\'existe pas', 400);
                    return;
                }
            }

            // Vérifier si l'email existe déjà
            $stmt = $this->pdo->prepare('SELECT id FROM utilisateurs WHERE email = ?');
            $stmt->execute([$data['email']]);
            if ($stmt->fetch()) {
                ApiResponse::error('Un compte avec cette adresse email existe déjà', 409);
                return;
            }

            // Vérifier si le numéro de téléphone existe déjà
            $stmt = $this->pdo->prepare('SELECT id FROM utilisateurs WHERE telephone = ?');
            $stmt->execute([$data['telephone']]);
            if ($stmt->fetch()) {
                ApiResponse::error('Ce numéro de téléphone est déjà associé à un autre compte', 409);
                return;
            }

            // Hacher le mot de passe
            $hashedPassword = password_hash($data['mot_de_passe'], PASSWORD_BCRYPT);

            // Insérer le nouvel utilisateur
            $stmt = $this->pdo->prepare('
                INSERT INTO utilisateurs (prenom, nom_famille, email, mot_de_passe, organisme_id, telephone, recto_identite_path, verso_identite_path)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ');
            $stmt->execute([
                $data['prenom'],
                $data['nom_famille'],
                $data['email'],
                $hashedPassword,
                $data['organisme_id'],
                $data['telephone'],
                $recto_path,
                $verso_path
            ]);
            
            $userId = $this->pdo->lastInsertId();
            
            // Logger la création du compte
            try {
                $activityLogger = new ActivityLogger($this->pdo);
                $activityLogger->logCreate(
                    'user',
                    $userId,
                    $data['prenom'] . ' ' . $data['nom_famille'],
                    "Création d'un nouveau compte utilisateur : {$data['prenom']} {$data['nom_famille']} ({$data['email']})",
                    [
                        'email' => $data['email'],
                        'role' => 'demandeur',
                        'organisme_id' => $data['organisme_id']
                    ]
                );
            } catch (Exception $e) {
                // Ne pas bloquer l'inscription si le log échoue
                error_log('Erreur lors du log de création de compte: ' . $e->getMessage());
            }

            ApiResponse::created([
                'success' => true,
                'message' => 'Inscription réussie',
                'details' => 'Votre compte a été créé avec succès. Vous pouvez maintenant vous connecter.'
            ]);

        } catch (PDOException $e) {
            // Gestion des erreurs de base de données
            $error_message = 'Erreur lors de la création du compte';
            $error_code = 'DATABASE_ERROR';
            $statusCode = 500;
            
            // Log de l'erreur pour le débogage
            error_log('Erreur inscription DB: ' . $e->getMessage());
            
            // Erreurs spécifiques selon le code d'erreur MySQL
            switch ($e->getCode()) {
                case 1062: // Duplicate entry
                    if (strpos($e->getMessage(), 'email') !== false) {
                        $error_message = 'Cette adresse email est déjà utilisée';
                        $error_code = 'EMAIL_ALREADY_EXISTS';
                        $statusCode = 409;
                    } elseif (strpos($e->getMessage(), 'telephone') !== false) {
                        $error_message = 'Ce numéro de téléphone est déjà utilisé';
                        $error_code = 'PHONE_ALREADY_EXISTS';
                        $statusCode = 409;
                    } else {
                        $statusCode = 409;
                    }
                    break;
                case 1452: // Foreign key constraint fails
                    $error_message = 'Organisme invalide';
                    $error_code = 'INVALID_ORGANISME';
                    $statusCode = 400;
                    break;
                default:
                    $error_message = 'Erreur interne du serveur';
                    $error_code = 'INTERNAL_ERROR';
                    $statusCode = 500;
            }
            
            ApiResponse::error(
                $error_message,
                $statusCode,
                ['error_code' => $error_code, 'message' => 'Veuillez vérifier vos informations et réessayer']
            );
        }
    }

    public function login(): void
    {
        error_log('DEBUG: AuthController::login called.');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            ApiResponse::error('Méthode non autorisée', 405);
            error_log('DEBUG: Method not allowed.');
            return;
        }

        $data = $this->getRequestData();
        error_log('DEBUG: Received data: ' . print_r($data, true));

        // Accepter 'password' ou 'mot_de_passe' pour la compatibilité
        $password = $data['password'] ?? $data['mot_de_passe'] ?? '';
        
        if (empty($data['email']) || empty($password)) {
            ApiResponse::error('Email et mot de passe requis', 400);
            error_log('DEBUG: Missing email or password.');
            return;
        }

        try {
            // Récupérer l'utilisateur
            $stmt = $this->pdo->prepare('
                SELECT u.*, o.nom as organisme_nom 
                FROM utilisateurs u 
                LEFT JOIN organismes o ON u.organisme_id = o.id 
                WHERE u.email = ?
            ');
            $stmt->execute([$data['email']]);
            $user = $stmt->fetch();
            error_log('DEBUG: User found: ' . ($user ? $user['email'] : 'none'));

            if (!$user || !password_verify($password, $user['mot_de_passe'])) {
                ApiResponse::error('Email ou mot de passe incorrect', 401);
                error_log('DEBUG: Invalid credentials for email: ' . $data['email']);
                return;
            }

            // Générer les tokens
            $tokens = $this->jwtManager->generateTokenPair($user);
            error_log('DEBUG: Tokens generated.');

            // Logger l'activité de connexion
            try {
                $activityLogger = new ActivityLogger($this->pdo);
                $activityLogger->logLogin($user['id']);
            } catch (Exception $e) {
                // Ne pas bloquer la connexion si le log échoue
                error_log('Erreur lors du log de connexion: ' . $e->getMessage());
            }
            
            // Mettre à jour la dernière connexion
            // TODO: Ajouter la colonne derniere_connexion dans la base de données
            // $stmt = $this->pdo->prepare('UPDATE utilisateurs SET derniere_connexion = NOW() WHERE id = ?');
            // $stmt->execute([$user['id']]);
            // error_log('DEBUG: Last login updated.');

            ApiResponse::success([
                'message' => 'Connexion réussie',
                'user' => [
                    'id' => $user['id'],
                    'email' => $user['email'],
                    'prenom' => $user['prenom'],
                    'nom_famille' => $user['nom_famille'],
                    'role' => $user['role'],
                    'organisme' => $user['organisme_nom']
                ],
                'token' => $tokens['access_token'],
                'refresh_token' => $tokens['refresh_token']
            ]);
            error_log('DEBUG: Login successful.');

        } catch (Exception $e) {
            error_log('Erreur connexion: ' . $e->getMessage());
            ApiResponse::error('Erreur lors de la connexion', 500);
        }
    }

    /**
     * Rafraîchir le token d'accès
     */
    public function refresh(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            ApiResponse::error('Méthode non autorisée', 405);
            return;
        }

        $data = $this->getRequestData();
        $refreshToken = $data['refresh_token'] ?? '';

        if (empty($refreshToken)) {
            ApiResponse::error('Refresh token requis', 400);
            return;
        }

        try {
            error_log('DEBUG: Attempting to validate refresh token');
            $decoded = $this->jwtManager->validateToken($refreshToken);
            error_log('DEBUG: Decoded refresh token: ' . print_r($decoded, true));
            
            if (($decoded['type'] ?? '') !== 'refresh') {
                error_log('DEBUG: Token type is not refresh: ' . ($decoded['type'] ?? 'no type'));
                ApiResponse::error('Token de rafraîchissement invalide', 401);
                return;
            }

            // L'ID utilisateur est stocké dans decoded['sub'] pour les refresh tokens
            $userId = $decoded['sub'] ?? null;
            if (!$userId) {
                error_log('DEBUG: No user ID found in refresh token');
                ApiResponse::error('Token de rafraîchissement invalide', 401);
                return;
            }
            error_log('DEBUG: User ID from refresh token: ' . $userId);

            // Récupérer les données utilisateur
            $stmt = $this->pdo->prepare('
                SELECT u.*, o.nom as organisme_nom 
                FROM utilisateurs u 
                LEFT JOIN organismes o ON u.organisme_id = o.id 
                WHERE u.id = ?
            ');
            $stmt->execute([$userId]);
            $user = $stmt->fetch();

            if (!$user) {
                ApiResponse::error('Utilisateur non trouvé', 404);
                return;
            }

            // Générer un nouveau token d'accès
            $accessToken = $this->jwtManager->generateAccessToken($user);

            ApiResponse::success([
                'access_token' => $accessToken,
                'token_type' => 'Bearer',
                'expires_in' => 3600
            ]);

        } catch (Exception $e) {
            ApiResponse::error('Token de rafraîchissement invalide', 401);
        }
    }

    /**
     * Déconnexion
     */
    public function logout(): void
    {
        // Avec JWT, la déconnexion se fait côté client en supprimant les tokens
        ApiResponse::success(['message' => 'Déconnexion réussie']);
    }

    /**
     * Récupérer l'utilisateur actuel
     */
    public function me(): void
    {
        $headers = getallheaders();
        $authorization = $headers['Authorization'] ?? $headers['authorization'] ?? '';

        if (empty($authorization)) {
            ApiResponse::error('Token d\'authentification requis', 401);
            return;
        }

        if (!preg_match('/^Bearer\s+(.+)$/', $authorization, $matches)) {
            ApiResponse::error('Format de token invalide', 401);
            return;
        }

        try {
            $decoded = $this->jwtManager->validateToken($matches[1]);
            $userId = $decoded['user']['id'] ?? null;

            if (!$userId) {
                ApiResponse::error('Token invalide', 401);
                return;
            }

            $stmt = $this->pdo->prepare('
                SELECT u.*, o.nom as organisme_nom 
                FROM utilisateurs u 
                LEFT JOIN organismes o ON u.organisme_id = o.id 
                WHERE u.id = ?
            ');
            $stmt->execute([$userId]);
            $user = $stmt->fetch();

            if (!$user) {
                ApiResponse::error('Utilisateur non trouvé', 404);
                return;
            }

            ApiResponse::success([
                'user' => [
                    'id' => $user['id'],
                    'email' => $user['email'],
                    'prenom' => $user['prenom'],
                    'nom_famille' => $user['nom_famille'],
                    'role' => $user['role'],
                    'organisme' => $user['organisme_nom'] ?? null,
                    'telephone' => $user['telephone'] ?? null,
                    'poste' => $user['poste'] ?? null,
                    'adresse' => $user['adresse'] ?? null,
                    'ville' => $user['ville'] ?? null,
                    'code_postal' => $user['code_postal'] ?? null
                ]
            ]);

        } catch (Exception $e) {
            ApiResponse::error('Token invalide', 401);
        }
    }

    /**
     * Validation des données d'inscription
     */
    private function validateRegistrationData(array $data): array
    {
        $required = ['email', 'password', 'prenom', 'nom_famille', 'telephone'];
        
        foreach ($required as $field) {
            if (empty($data[$field])) {
                return [
                    'valid' => false,
                    'message' => "Le champ '$field' est requis"
                ];
            }
        }

        // Validation email
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return [
                'valid' => false,
                'message' => 'Format d\'email invalide'
            ];
        }

        // Validation mot de passe
        if (strlen($data['password']) < 6) {
            return [
                'valid' => false,
                'message' => 'Le mot de passe doit contenir au moins 6 caractères'
            ];
        }

        // Validation téléphone
        if (!preg_match('/^\+225[0-9]{8,10}$/', $data['telephone'])) {
            return [
                'valid' => false,
                'message' => 'Le numéro doit commencer par +225 suivi de 8 à 10 chiffres'
            ];
        }

        return ['valid' => true];
    }

}