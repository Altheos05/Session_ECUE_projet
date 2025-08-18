<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Request;
use App\Core\CrudException;
use App\Services\ContenuSiteService;
use App\Models\ContenuSiteModel;
use App\Core\AuthManager;

class ContenuSiteController extends BaseController
{
    public function __construct(private readonly ContenuSiteService $service) {}

    public function index(): void
    {
        try {
            $contenus = $this->service->findAll();
            $this->jsonSuccess('Contenu du site', ['contenus' => array_map(fn($c) => $c->toArray(), $contenus)]);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 500);
        }
    }

    public function show(string $cle): void
    {
        try {
            $contenu = $this->service->findByCle($cle);
            if (!$contenu) {
                $this->jsonError('Clé de contenu introuvable', [], 404);
                return;
            }
            $this->jsonSuccess('Valeur du contenu', ['contenu' => $contenu->toArray()]);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 500);
        }
    }

    public function update(string $cle): void
    {
        try {
            $data = Request::json();
            $contenu = $this->service->findByCle($cle);

            if (!$contenu) {
                // Si la clé n'existe pas, on la crée
                $newContenu = new ContenuSiteModel();
                $newContenu->fromArray([
                    'cle_contenu' => $cle,
                    'valeur_contenu' => $data['valeur_contenu'] ?? '',
                    'created_by' => AuthManager::id(),
                    'updated_by' => AuthManager::id(),
                ]);
                $created = $this->service->create($newContenu);
                $this->jsonSuccess('Contenu créé', ['contenu' => $created->toArray()], 201);
            } else {
                // Sinon, on met à jour
                $contenu->valeur_contenu = $data['valeur_contenu'] ?? $contenu->valeur_contenu;
                $contenu->updated_by = AuthManager::id();
                $updated = $this->service->update($contenu->id, $contenu);
                $this->jsonSuccess('Contenu mis à jour', ['contenu' => $updated->toArray()]);
            }
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        } catch (\Exception $e) {
            $this->jsonError('Une erreur est survenue.', [], 500);
        }
    }
}
