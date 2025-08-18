<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Request;
use App\Core\CrudException;
use App\Services\DomaineService;
use App\Models\DomaineModel;
use App\Core\AuthManager;

class DomaineController extends BaseController
{
    public function __construct(private readonly DomaineService $service) {}

    public function index(): void
    {
        try {
            $domaines = $this->service->findAll();
            $this->jsonSuccess('Liste des domaines', ['domaines' => array_map(fn($d) => $d->toArray(), $domaines)]);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function show(int $id): void
    {
        try {
            $domaine = $this->service->read($id);
            if (!$domaine) {
                $this->jsonError('Domaine introuvable', [], 404);
            }
            $this->jsonSuccess('Domaine trouvé', ['domaine' => $domaine->toArray()]);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function store(): void
    {
        try {
            $data = Request::json();
            $data['created_by'] = AuthManager::id();

            $domaine = new DomaineModel();
            $domaine->fromArray($data);

            $createdDomaine = $this->service->create($domaine);
            $this->jsonSuccess('Domaine créé', ['domaine' => $createdDomaine->toArray()], 201);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function update(int $id): void
    {
        try {
            $data = Request::json();
            $data['updated_by'] = AuthManager::id();

            $domaine = new DomaineModel();
            $domaine->fromArray($data);

            $updatedDomaine = $this->service->update($id, $domaine);
            $this->jsonSuccess('Domaine mis à jour', ['domaine' => $updatedDomaine->toArray()]);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function destroy(int $id): void
    {
        try {
            if ($this->service->softDelete($id)) {
                $this->jsonSuccess('Domaine supprimé');
            } else {
                $this->jsonError('Échec de la suppression', [], 400);
            }
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }
}
