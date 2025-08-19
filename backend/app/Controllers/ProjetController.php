<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Request;
use App\Core\CrudException;
use App\Services\ProjetService;
use App\Models\ProjetModel;

class ProjetController extends BaseController
{
    public function __construct(private readonly ProjetService $service) {}

    public function index(): void
    {
        try {
            $projets = $this->service->findAll();
            $this->jsonSuccess("Liste des projets", ['projets' => array_map(fn($projet) => $projet->toArray(), $projets)]);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function show(): void
    {
        try {
            $id = Request::get("id");
            if (!$id) {
                $this->jsonError("ID manquant", [], 400);
            }
            $projet = $this->service->read((int) $id);
            if (!$projet) {
                $this->jsonError("Projet introuvable", [], 404);
            }
            $this->jsonSuccess("Projet trouvé", ['projet' => $projet->toArray()]);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function store(): void
    {
        try {
            $data = Request::all();
            $projet = new ProjetModel();
            $projet->fromArray($data);
            $projet = $this->service->create($projet);
            $this->jsonSuccess("Projet créé", ['projet' => $projet->toArray()], 201);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        } catch (\Exception $e) {
            $this->jsonError("Erreur interne du serveur", [], 500);
        }
    }

    public function update(): void
    {
        error_log("ProjetController@update: method called");
        try {
            $id = Request::get("id");
            if (!$id) {
                $this->jsonError("ID manquant", [], 400);
            }
            error_log("ProjetController@update: project ID: " . $id);

            $data = Request::all();
            error_log("ProjetController@update: request data: " . json_encode($data));

            $existingProjet = $this->service->read((int) $id);
            if (!$existingProjet) {
                $this->jsonError("Projet introuvable", [], 404);
                return;
            }

            $existingProjet->fromArray($data);
            
            error_log("ProjetController@update: calling update service method");
            $updatedProjet = $this->service->update((int) $id, $existingProjet);
            error_log("ProjetController@update: project updated with id: " . $updatedProjet->getId());

            $this->jsonSuccess("Projet mis à jour", ['projet' => $updatedProjet->toArray()]);
        } catch (CrudException $e) {
            error_log("ProjetController@update: CrudException: " . $e->getMessage());
            $this->jsonError($e->getMessage(), [], 400);
        } catch (\Exception $e) {
            error_log("ProjetController@update: Exception: " . $e->getMessage());
            $this->jsonError("Erreur interne du serveur", [], 500);
        }
    }

    public function destroy(): void
    {
        try {
            $id = Request::get("id");
            if (!$id) {
                $this->jsonError("ID manquant", [], 400);
            }
            $success = $this->service->delete((int) $id);
            if ($success) {
                $this->jsonSuccess("Projet supprimé");
            } else {
                $this->jsonError("Échec de la suppression", [], 400);
            }
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }
}
