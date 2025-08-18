<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Request;
use App\Core\CrudException;
use App\Services\VolumeService;
use App\Models\VolumeModel;
use App\Core\AuthManager;

class VolumeController extends BaseController
{
    public function __construct(private readonly VolumeService $service, private readonly ImageUploader $uploader) {}

    public function index(): void
    {
        try {
            $volumes = $this->service->findAll();
            $this->jsonSuccess('Liste des volumes', ['volumes' => array_map(fn($v) => $v->toArray(), $volumes)]);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function show(int $id): void
    {
        try {
            $volume = $this->service->read($id);
            if (!$volume) {
                $this->jsonError('Volume introuvable', [], 404);
            }
            $this->jsonSuccess('Volume trouvé', ['volume' => $volume->toArray()]);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function store(): void
    {
        try {
            $data = Request::json();
            $data['created_by'] = AuthManager::id();

            $volume = new VolumeModel();
            $volume->fromArray($data);

            $createdVolume = $this->service->create($volume);
            $this->jsonSuccess('Volume créé', ['volume' => $createdVolume->toArray()], 201);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function update(int $id): void
    {
        try {
            $data = Request::post();
            $data['updated_by'] = AuthManager::id();

            $existingVolume = $this->service->read($id);
            if (!$existingVolume) {
                $this->jsonError('Volume introuvable', [], 404);
                return;
            }

            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                // Supprimer l'ancienne image si elle existe
                if ($existingVolume->image_path) {
                    $this->uploader->delete($existingVolume->image_path);
                }
                $data['image_path'] = $this->uploader->upload($_FILES['image']);
            }

            $volume = new VolumeModel();
            $volume->fromArray($data);

            $updatedVolume = $this->service->update($id, $volume);
            $this->jsonSuccess('Volume mis à jour', ['volume' => $updatedVolume->toArray()]);
        } catch (CrudException | \Exception $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function destroy(int $id): void
    {
        try {
            // On pourrait aussi supprimer le fichier image ici
            $volume = $this->service->read($id);
            if ($volume && $volume->image_path) {
                $this->uploader->delete($volume->image_path);
            }

            if ($this->service->softDelete($id)) {
                $this->jsonSuccess('Volume supprimé');
            } else {
                $this->jsonError('Échec de la suppression', [], 400);
            }
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function serveImage(int $id): void
    {
        try {
            $volume = $this->service->read($id);
            if (!$volume || !$volume->image_path) {
                http_response_code(404);
                echo "Image non trouvée.";
                return;
            }

            $this->uploader->serve($volume->image_path);

        } catch (\Exception $e) {
            http_response_code(500);
            echo "Erreur lors du chargement de l'image.";
        }
    }
}
