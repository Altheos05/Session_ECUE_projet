<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Request;
use App\Core\CrudException;
use App\Services\UserService;
use App\Models\UtilisateurModel;

class UserController extends BaseController
{
    public function __construct(private readonly UserService $service) {}

    /**
     * GET /api/users
     */
    public function index(): void
    {
        try {
            $with = Request::get("with", [])
                ? explode(",", Request::get("with"))
                : [];
            $users = $this->service->findAll(limit: 100, with: $with);
            $usersData = array_map(fn($user) => $user->toArray(), $users);
            $this->jsonSuccess("Liste des utilisateurs", [
                "users" => $usersData,
            ]);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    /**
     * GET /api/users/{id}
     */
    public function show(): void
    {
        try {
            $id = Request::get("id");
            if (!$id) {
                $this->jsonError("ID manquant", [], 400);
            }

            $with = Request::get("with", [])
                ? explode(",", Request::get("with"))
                : [];
            $user = $this->service->read((int) $id, $with);

            if (!$user) {
                $this->jsonError("Utilisateur introuvable", [], 404);
            }

            $this->jsonSuccess("Utilisateur trouvé", [
                "user" => $user->toArray(),
            ]);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    /**
     * POST /api/users
     */
    public function store(): void
    {
        try {
            $data = Request::all();
            $user = new UtilisateurModel();
            $user->fromArray($data);

            $user = $this->service->create($user);
            $this->jsonSuccess(
                "Utilisateur créé",
                ["user" => $user->toArray()],
                201
            );
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        } catch (\Exception $e) {
            error_log("Erreur inattendue : " . $e->getMessage());
            $this->jsonError("Une erreur inattendue est survenue", [], 500);
        }
    }

    /**
     * PUT /api/users/{id}
     */
    public function update(): void
    {
        try {
            $id = Request::get("id");
            if (!$id) {
                $this->jsonError("ID manquant", [], 400);
            }

            $data = Request::all();
            $user = new UtilisateurModel();
            $user->fromArray($data);

            $updatedUser = $this->service->update((int) $id, $user);

            $this->jsonSuccess("Utilisateur mis à jour", [
                "user" => $updatedUser->toArray(),
            ]);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        } catch (\Exception $e) {
            error_log("Erreur inattendue : " . $e->getMessage());
            $this->jsonError("Une erreur inattendue est survenue", [], 500);
        }
    }

    /**
     * DELETE /api/users/{id}
     */
    public function destroy(): void
    {
        try {
            $id = Request::get("id");
            if (!$id) {
                $this->jsonError("ID manquant", [], 400);
            }

            $success = $this->service->delete((int) $id);
            if ($success) {
                $this->jsonSuccess("Utilisateur supprimé");
            } else {
                $this->jsonError("Échec de la suppression", [], 400);
            }
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    /**
     * PUT /api/users/{id}/role
     */
    public function updateRole(): void
    {
        try {
            $id = Request::get("id");
            $data = Request::all();
            if (!$id || !isset($data["role"])) {
                $this->jsonError("ID ou rôle manquant", [], 400);
            }

            $success = $this->service->updateRole((int) $id, $data["role"]);
            if ($success) {
                $user = $this->service->read((int) $id);
                $this->jsonSuccess("Rôle mis à jour", [
                    "user" => $user->toArray(),
                ]);
            } else {
                $this->jsonError("Échec de la mise à jour du rôle", [], 400);
            }
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        } catch (\Exception $e) {
            error_log("Erreur inattendue : " . $e->getMessage());
            $this->jsonError("Une erreur inattendue est survenue", [], 500);
        }
    }

    /**
     * PUT /api/users/{id}/password
     */
    public function changePassword(): void
    {
        try {
            $id = Request::get("id");
            $data = Request::all();
            if (!$id || !isset($data["password"])) {
                $this->jsonError("ID ou mot de passe manquant", [], 400);
            }

            $success = $this->service->changePassword(
                (int) $id,
                $data["password"]
            );
            if ($success) {
                $this->jsonSuccess("Mot de passe mis à jour");
            } else {
                $this->jsonError(
                    "Échec de la mise à jour du mot de passe",
                    [],
                    400
                );
            }
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        } catch (\Exception $e) {
            error_log("Erreur inattendue : " . $e->getMessage());
            $this->jsonError("Une erreur inattendue est survenue", [], 500);
        }
    }

    /**
     * POST /api/create-admin-user
     * TEMPORARY ROUTE FOR ADMIN CREATION - REMOVE AFTER USE
     */
    public function createAdminUser(): void
    {
        try {
            $data = Request::all();
            if (!isset($data['nom']) || !isset($data['email']) || !isset($data['mot_de_passe'])) {
                $this->jsonError('Nom, email et mot de passe sont requis.', [], 400);
                return;
            }

            $nom = $data['nom'];
            $prenom = $data['prenom'] ?? 'Admin';
            $telephone = $data['telephone'] ?? '+225 00 00 00 00';
            $email = $data['email'];
            $mot_de_passe = $data['mot_de_passe'];
            $role = 'administrateur'; // For admin creation route
            
            // Créer utilisateur avec tous les champs requis
            $user = new UtilisateurModel();
            $user->nom = $nom;
            $user->prenom = $prenom;
            $user->email = $email;
            $user->mot_de_passe = $mot_de_passe;
            $user->telephone = $telephone;
            $user->role = $role;
            $user->statut = 'actif'; // Admin directement actif
            
            $createdUser = $this->service->create($user);
            $this->jsonSuccess('User created successfully', ['user' => $createdUser->toArray()], 201);
        } catch (\Exception $e) {
            $this->jsonError($e->getMessage(), [], 500);
        }
    }
}