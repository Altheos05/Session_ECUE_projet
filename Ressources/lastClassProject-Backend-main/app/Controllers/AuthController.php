<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Request;
use App\Core\AuthManager;
use App\Core\CrudException;
use App\Services\UserService;
use App\Models\UserModel;
use JetBrains\PhpStorm\NoReturn;

class AuthController extends BaseController
{
    public function __construct(private readonly UserService $userService) {}

    public function login(): void
    {
        $data = Request::json();
        $email = $data['email'] ?? null;
        $password = $data['mot_de_passe'] ?? null;

        if (empty($email) || empty($password)) {
            $this->jsonError('Email et mot de passe requis', [], 422);
            return;
        }

        try {
            $user = $this->userService->verifyCredentials($email, $password);

            if (!$user) {
                $this->jsonError('Identifiants invalides', [], 401);
                return;
            }

            $token = AuthManager::generateToken($user->toArray());
            $this->jsonSuccess('Connexion réussie', [
                'token' => $token,
                'user' => $user->toArray(),
            ]);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 500);
        }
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
        $data = Request::json();

        if (empty($data['nom']) || empty($data['email']) || !isset($data['mot_de_passe']) || !is_string($data['mot_de_passe']) || trim($data['mot_de_passe']) === '') {
            $this->jsonError('Nom, email et mot de passe valides sont requis', [], 422);
            return;
        }

        try {
            if ($this->userService->findByEmail($data['email'])) {
                $this->jsonError('Cet email est déjà utilisé', [], 422);
                return;
            }

            $role = $data['role'] ?? 'auteur';
            if (!in_array($role, ['auteur', 'evaluateur', 'editeur'])) {
                $this->jsonError('Le rôle spécifié n\'est pas valide.', [], 422);
                return;
            }

            $user = new UserModel();
            $user->fromArray([
                'nom' => $data['nom'],
                'email' => $data['email'],
                'mot_de_passe' => $data['mot_de_passe'],
                'role' => $role,
            ]);

            $createdUser = $this->userService->create($user);

            $token = AuthManager::generateToken($createdUser->toArray());
            $this->jsonSuccess(
                'Inscription réussie',
                ['token' => $token, 'user' => $createdUser->toArray()],
                201
            );
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        } catch (\Throwable $e) {
            error_log('Registration error: ' . $e->getMessage());
            $this->jsonError('Erreur serveur lors de l\'inscription.', [], 500);
        }
    }
}
