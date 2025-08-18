<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Request;
use App\Core\CrudException;
use App\Services\VoteService;
use App\Models\VoteModel;
use App\Core\AuthManager;

class VoteController extends BaseController
{
    public function __construct(private readonly VoteService $service) {}

    public function index(): void
    {
        try {
            $with = Request::get('with') ? explode(',', Request::get('with')) : [];
            $votes = $this->service->findAll(limit: 100, with: $with);
            $this->jsonSuccess('Liste des votes', ['votes' => array_map(fn($v) => $v->toArray(), $votes)]);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function show(int $id): void
    {
        try {
            $with = Request::get('with') ? explode(',', Request::get('with')) : [];
            $vote = $this->service->read($id, $with);
            if (!$vote) {
                $this->jsonError('Vote introuvable', [], 404);
            }
            $this->jsonSuccess('Vote trouvé', ['vote' => $vote->toArray()]);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function store(): void
    {
        try {
            $data = Request::all();
            $data['utilisateur_id'] = AuthManager::id();

            $vote = new VoteModel();
            $vote->fromArray($data);

            $createdVote = $this->service->create($vote);
            $this->jsonSuccess('Vote créé', ['vote' => $createdVote->toArray()], 201);
        } catch (CrudException | \Exception $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function update(int $id): void
    {
        try {
            $data = Request::all();
            $data['updated_by'] = AuthManager::id();

            $existingVote = $this->service->read($id);
            if (!$existingVote || ($existingVote->utilisateur_id !== AuthManager::id() && !AuthManager::is('admin'))) {
                $this->jsonError('Accès non autorisé', [], 403);
                return;
            }

            $vote = new VoteModel();
            $vote->fromArray($data);

            $updatedVote = $this->service->update($id, $vote);
            $this->jsonSuccess('Vote mis à jour', ['vote' => $updatedVote->toArray()]);
        } catch (CrudException | \Exception $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function destroy(int $id): void
    {
        try {
            $existingVote = $this->service->read($id);
            if (!$existingVote || ($existingVote->utilisateur_id !== AuthManager::id() && !AuthManager::is('admin'))) {
                $this->jsonError('Accès non autorisé', [], 403);
                return;
            }

            if ($this->service->delete($id)) {
                $this->jsonSuccess('Vote supprimé');
            } else {
                $this->jsonError('Échec de la suppression', [], 400);
            }
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }
}
