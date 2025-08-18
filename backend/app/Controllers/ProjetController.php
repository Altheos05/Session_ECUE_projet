<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Request;
use App\Core\AuthManager;
use App\Core\CrudException;
use App\Services\ProjetService;
use App\Models\ProjetModel;

class ProjetController extends BaseController
{
    public function __construct(private readonly ProjetService $projetService) {}

    public function index(): void
    {
        try {
            $params = Request::getQueryParams();
            
            // Cursor-based pagination
            $limit = min((int)($params['limit'] ?? 20), 100);
            $after = $params['after'] ?? null;
            $embed = $params['embed'] ?? '';
            $status = $params['status'] ?? null;
            $district = $params['district'] ?? null;
            
            $result = $this->projetService->getPaginated($limit, $after, $embed, $status, $district);
            
            $this->jsonSuccess('Projets récupérés avec succès', $result);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 500);
        }
    }

    public function show(int $id): void
    {
        try {
            $params = Request::getQueryParams();
            $embed = $params['embed'] ?? '';
            
            $projet = $this->projetService->findById($id, $embed);
            
            if (!$projet) {
                $this->jsonError('Projet non trouvé', [], 404);
                return;
            }

            $this->jsonSuccess('Projet récupéré avec succès', [
                'data' => $projet,
                '_links' => $this->generateHateoasLinks($projet)
            ]);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 500);
        }
    }

    public function store(): void
    {
        try {
            $data = Request::json();
            $user = AuthManager::getAuthenticatedUser();
            
            if (!$user) {
                $this->jsonError('Utilisateur non authentifié', [], 401);
                return;
            }

            // Validation des données avec schéma JSON
            $validationErrors = $this->validateProjetData($data);
            if (!empty($validationErrors)) {
                $this->jsonError('Données invalides', $validationErrors, 422);
                return;
            }

            // Vérification de l'idempotence
            $idempotencyKey = Request::getHeader('Idempotency-Key');
            if ($idempotencyKey && $this->projetService->checkIdempotency($idempotencyKey)) {
                $this->jsonError('Opération déjà effectuée', [], 409);
                return;
            }

            $projet = new ProjetModel();
            $projet->fromArray([
                'utilisateur_id' => $user['id'],
                'titre' => $data['title'],
                'description' => $data['description'],
                'cout_estime' => $data['estimatedCost'],
                'quartier' => $data['district'] ?? null,
                'statut' => 'soumis'
            ]);

            $createdProjet = $this->projetService->create($projet, $idempotencyKey);

            $this->jsonSuccess('Projet créé avec succès', [
                'data' => $createdProjet,
                '_links' => $this->generateHateoasLinks($createdProjet)
            ], 201);

        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function update(int $id): void
    {
        try {
            $data = Request::json();
            $user = AuthManager::getAuthenticatedUser();
            
            if (!$user) {
                $this->jsonError('Utilisateur non authentifié', [], 401);
                return;
            }

            // Vérification ETag pour gestion des conflits
            $ifMatch = Request::getHeader('If-Match');
            if ($ifMatch && !$this->projetService->checkETag($id, $ifMatch)) {
                $this->jsonError('Conflit de modification détecté', [], 412);
                return;
            }

            $projet = $this->projetService->findById($id);
            if (!$projet) {
                $this->jsonError('Projet non trouvé', [], 404);
                return;
            }

            // Vérification des permissions
            if ($projet['utilisateur_id'] !== $user['id'] && !in_array($user['role'], ['municipalite', 'administrateur'])) {
                $this->jsonError('Permission refusée', [], 403);
                return;
            }

            $validationErrors = $this->validateProjetData($data, true);
            if (!empty($validationErrors)) {
                $this->jsonError('Données invalides', $validationErrors, 422);
                return;
            }

            $updatedProjet = $this->projetService->update($id, $data);

            $this->jsonSuccess('Projet mis à jour avec succès', [
                'data' => $updatedProjet,
                '_links' => $this->generateHateoasLinks($updatedProjet)
            ]);

        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function destroy(int $id): void
    {
        try {
            $user = AuthManager::getAuthenticatedUser();
            
            if (!$user || !in_array($user['role'], ['administrateur'])) {
                $this->jsonError('Permission refusée', [], 403);
                return;
            }

            $projet = $this->projetService->findById($id);
            if (!$projet) {
                $this->jsonError('Projet non trouvé', [], 404);
                return;
            }

            $this->projetService->delete($id);
            $this->jsonSuccess('Projet supprimé avec succès', [], 204);

        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 500);
        }
    }

    public function createValidation(int $id): void
    {
        try {
            $data = Request::json();
            $user = AuthManager::getAuthenticatedUser();
            
            if (!$user || $user['role'] !== 'municipalite') {
                $this->jsonError('Permission refusée - Agent municipal requis', [], 403);
                return;
            }

            $projet = $this->projetService->findById($id);
            if (!$projet) {
                $this->jsonError('Projet non trouvé', [], 404);
                return;
            }

            if ($projet['statut'] !== 'soumis') {
                $this->jsonError('Le projet ne peut plus être validé', [], 422);
                return;
            }

            $validationData = [
                'decision' => $data['decision'] ?? null,
                'comment' => $data['comment'] ?? null,
                'attachments' => $data['attachments'] ?? [],
                'validated_by' => $user['id']
            ];

            $validation = $this->projetService->createValidation($id, $validationData);

            $this->jsonSuccess('Validation créée avec succès', [
                'validation_id' => $validation['id'],
                'validated_by' => $user['id'],
                'next_steps' => $validation['next_steps']
            ], 201);

        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    private function validateProjetData(array $data, bool $isUpdate = false): array
    {
        $errors = [];

        if (!$isUpdate || isset($data['title'])) {
            if (empty($data['title']) || strlen($data['title']) < 10 || strlen($data['title']) > 100) {
                $errors['title'] = 'Le titre doit contenir entre 10 et 100 caractères';
            }
        }

        if (!$isUpdate || isset($data['description'])) {
            if (empty($data['description']) || strlen($data['description']) < 50) {
                $errors['description'] = 'La description doit contenir au moins 50 caractères';
            }
        }

        if (!$isUpdate || isset($data['estimatedCost'])) {
            if (!isset($data['estimatedCost']) || !is_numeric($data['estimatedCost']) || $data['estimatedCost'] < 1000) {
                $errors['estimatedCost'] = 'Le coût estimé doit être d\'au moins 1000 FCFA';
            }
        }

        if (isset($data['district']) && !in_array($data['district'], ['nord', 'sud', 'est', 'ouest', 'centre'])) {
            $errors['district'] = 'Le quartier doit être: nord, sud, est, ouest ou centre';
        }

        return $errors;
    }

    private function generateHateoasLinks(array $projet): array
    {
        $links = [
            'self' => "/api/projects/{$projet['id']}",
            'comments' => "/api/projects/{$projet['id']}/comments"
        ];

        if ($projet['statut'] === 'valide') {
            $links['vote'] = "/api/projects/{$projet['id']}/vote";
        }

        if ($projet['statut'] === 'soumis') {
            $links['validate'] = "/api/projects/{$projet['id']}/validations";
        }

        return $links;
    }
}
