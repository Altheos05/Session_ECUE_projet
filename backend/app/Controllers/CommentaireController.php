<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Request;
use App\Core\AuthManager;
use App\Core\CrudException;
use App\Core\ValidationSchema;
use App\Services\CommentaireService;
use App\Models\CommentaireModel;

class CommentaireController extends BaseController
{
    public function __construct(private readonly CommentaireService $commentaireService) {}

    public function index(int $projetId): void
    {
        try {
            $params = Request::getQueryParams();
            $limit = min((int)($params['limit'] ?? 20), 100);
            $after = $params['after'] ?? null;
            
            $result = $this->commentaireService->getByProjet($projetId, $limit, $after);
            $this->jsonSuccess('Commentaires récupérés avec succès', $result);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 500);
        }
    }

    public function show(int $id): void
    {
        try {
            $commentaire = $this->commentaireService->findById($id);
            
            if (!$commentaire) {
                $this->jsonError('Commentaire non trouvé', [], 404);
                return;
            }

            $this->jsonSuccess('Commentaire récupéré avec succès', [
                'data' => $commentaire,
                '_links' => $this->generateHateoasLinks($commentaire)
            ]);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 500);
        }
    }

    public function store(int $projetId): void
    {
        try {
            $data = Request::json();
            $user = AuthManager::getAuthenticatedUser();
            
            if (!$user) {
                $this->jsonError('Utilisateur non authentifié', [], 401);
                return;
            }

            // Validation avec schéma JSON
            $validationErrors = ValidationSchema::validateComment($data);
            if (!empty($validationErrors)) {
                $this->jsonError('Données invalides', $validationErrors, 422);
                return;
            }

            // Vérification de l'idempotence
            $idempotencyKey = Request::getHeader('Idempotency-Key');
            if ($idempotencyKey && $this->commentaireService->checkIdempotency($idempotencyKey)) {
                $this->jsonError('Opération déjà effectuée', [], 409);
                return;
            }

            $commentaire = new CommentaireModel();
            $commentaire->fromArray([
                'projet_id' => $projetId,
                'utilisateur_id' => $user['id'],
                'contenu' => $data['content']
            ]);

            $createdCommentaire = $this->commentaireService->create($commentaire, $idempotencyKey);

            $this->jsonSuccess('Commentaire créé avec succès', [
                'data' => $createdCommentaire,
                '_links' => $this->generateHateoasLinks($createdCommentaire)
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

            $commentaire = $this->commentaireService->findById($id);
            if (!$commentaire) {
                $this->jsonError('Commentaire non trouvé', [], 404);
                return;
            }

            // Vérifier que l'utilisateur peut modifier ce commentaire
            if ($commentaire['utilisateur_id'] !== $user['id'] && $user['role'] !== 'administrateur') {
                $this->jsonError('Permission refusée', [], 403);
                return;
            }

            $validationErrors = ValidationSchema::validateComment($data);
            if (!empty($validationErrors)) {
                $this->jsonError('Données invalides', $validationErrors, 422);
                return;
            }

            $updatedCommentaire = $this->commentaireService->update($id, ['contenu' => $data['content']]);

            $this->jsonSuccess('Commentaire mis à jour avec succès', [
                'data' => $updatedCommentaire,
                '_links' => $this->generateHateoasLinks($updatedCommentaire)
            ]);

        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function destroy(int $id): void
    {
        try {
            $user = AuthManager::getAuthenticatedUser();
            
            if (!$user) {
                $this->jsonError('Utilisateur non authentifié', [], 401);
                return;
            }

            $commentaire = $this->commentaireService->findById($id);
            if (!$commentaire) {
                $this->jsonError('Commentaire non trouvé', [], 404);
                return;
            }

            // Vérifier que l'utilisateur peut supprimer ce commentaire
            if ($commentaire['utilisateur_id'] !== $user['id'] && $user['role'] !== 'administrateur') {
                $this->jsonError('Permission refusée', [], 403);
                return;
            }

            $this->commentaireService->delete($id);
            $this->jsonSuccess('Commentaire supprimé avec succès', [], 204);

        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 500);
        }
    }

    public function flag(int $id): void
    {
        try {
            $data = Request::json();
            $user = AuthManager::getAuthenticatedUser();
            
            if (!$user) {
                $this->jsonError('Utilisateur non authentifié', [], 401);
                return;
            }

            $commentaire = $this->commentaireService->findById($id);
            if (!$commentaire) {
                $this->jsonError('Commentaire non trouvé', [], 404);
                return;
            }

            $allowedReasons = ['spam', 'inappropriate', 'offensive', 'other'];
            $reason = $data['reason'] ?? null;
            
            if (!$reason || !in_array($reason, $allowedReasons)) {
                $this->jsonError('Raison de signalement invalide', [
                    'allowed_reasons' => $allowedReasons
                ], 422);
                return;
            }

            $flag = $this->commentaireService->flagComment($id, $user['id'], $reason, $data['description'] ?? null);

            $this->jsonSuccess('Commentaire signalé avec succès', ['data' => $flag], 201);

        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    private function generateHateoasLinks(array $commentaire): array
    {
        $links = [
            'self' => "/api/v2/comments/{$commentaire['id']}",
            'project' => "/api/v2/projects/{$commentaire['projet_id']}"
        ];

        if ($commentaire['statut'] === 'actif') {
            $links['flag'] = "/api/v2/comments/{$commentaire['id']}/flag";
        }

        return $links;
    }
}
