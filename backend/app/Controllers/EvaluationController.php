<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Request;
use App\Core\CrudException;
use App\Services\EvaluationService;
use App\Models\EvaluationModel;
use App\Core\AuthManager;

class EvaluationController extends BaseController
{
    public function __construct(private readonly EvaluationService $service) {}

    public function index(int $articleId): void
    {
        try {
            $evaluations = $this->service->findBy(['article_id' => $articleId]);
            $this->jsonSuccess('Liste des évaluations', ['evaluations' => array_map(fn($e) => $e->toArray(), $evaluations)]);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function show(int $id): void
    {
        try {
            $evaluation = $this->service->read($id, ['article']); // Charger l'article lié
            if (!$evaluation) {
                $this->jsonError('Évaluation introuvable', [], 404);
                return;
            }

            $user = AuthManager::getAuthenticatedUser();
            $isEvaluator = ($user && $user['id'] === $evaluation->evaluateur_id);
            $isArticleAuthor = ($user && $evaluation->getRelation('article') && $user['id'] === $evaluation->getRelation('article')->auteur_id);
            $isAdminOrEditor = ($user && (AuthManager::is('admin') || AuthManager::is('editeur')));

            if (!$isEvaluator && !$isArticleAuthor && !$isAdminOrEditor) {
                $this->jsonError('Accès non autorisé à cette évaluation', [], 403);
                return;
            }

            $this->jsonSuccess('Évaluation trouvée', ['evaluation' => $evaluation->toArray()]);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function store(int $articleId): void
    {
        try {
            $data = Request::json();
            $data['article_id'] = $articleId;
            $data['evaluateur_id'] = AuthManager::id();

            $evaluation = new EvaluationModel();
            $evaluation->fromArray($data);

            $createdEvaluation = $this->service->create($evaluation);
            $this->jsonSuccess('Évaluation créée', ['evaluation' => $createdEvaluation->toArray()], 201);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }
}
