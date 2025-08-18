<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Request;
use App\Core\CrudException;
use App\Services\AnnotationService;
use App\Services\ArticleService;
use App\Services\EvaluationService;
use App\Models\AnnotationModel;
use App\Core\AuthManager;

class AnnotationController extends BaseController
{
    public function __construct(
        private readonly AnnotationService $service,
        private readonly ArticleService $articleService,
        private readonly EvaluationService $evaluationService
    ) {}

    public function index(int $articleId): void
    {
        try {
            $article = $this->articleService->read($articleId);
            if (!$article) {
                $this->jsonError('Article introuvable', [], 404);
                return;
            }

            $isAuthor = $article->auteur_id === AuthManager::id();
            $isEditor = AuthManager::is('editeur');
            $isAssignedEvaluator = false;
            if (AuthManager::is('evaluateur')) {
                $evaluations = $this->evaluationService->findBy(['article_id' => $articleId, 'evaluateur_id' => AuthManager::id()]);
                if (!empty($evaluations)) {
                    $isAssignedEvaluator = true;
                }
            }

            if (!$isAuthor && !$isEditor && !$isAssignedEvaluator) {
                $this->jsonError('Accès non autorisé pour consulter les annotations de cet article.', [], 403);
                return;
            }

            $annotations = $this->service->findBy(['article_id' => $articleId]);

            $annotationsData = array_map(function($annotation) use ($isAuthor) {
                $data = $annotation->toArray();
                if ($isAuthor) {
                    unset($data['evaluateur_id']);
                    $data['evaluateur_nom'] = 'Évaluateur anonyme';
                }
                return $data;
            }, $annotations);

            $this->jsonSuccess('Liste des annotations pour l\'article ' . $articleId, ['annotations' => $annotationsData]);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function show(int $id): void
    {
        try {
            $annotation = $this->service->read($id, ['article']);
            if (!$annotation) {
                $this->jsonError('Annotation introuvable', [], 404);
                return;
            }

            $article = $annotation->getRelation('article');
            $isAuthor = $article->auteur_id === AuthManager::id();
            $isEditor = AuthManager::is('editeur');
            $isAssignedEvaluator = false;
            if (AuthManager::is('evaluateur')) {
                $evaluations = $this->evaluationService->findBy(['article_id' => $article->id, 'evaluateur_id' => AuthManager::id()]);
                if (!empty($evaluations)) {
                    $isAssignedEvaluator = true;
                }
            }

            if (!$isAuthor && !$isEditor && !$isAssignedEvaluator) {
                $this->jsonError('Accès non autorisé pour consulter cette annotation.', [], 403);
                return;
            }

            $annotationData = $annotation->toArray();
            if ($isAuthor) {
                unset($annotationData['evaluateur_id']);
                $annotationData['evaluateur_nom'] = 'Évaluateur anonyme';
            }

            $this->jsonSuccess('Annotation trouvée', ['annotation' => $annotationData]);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function store(): void
    {
        try {
            $data = Request::json();

            if (!AuthManager::check()) {
                $this->jsonError("Authentification requise", [], 401);
                return;
            }
            $data["evaluateur_id"] = AuthManager::id();

            $annotation = new AnnotationModel();
            $annotation->fromArray($data);

            $createdAnnotation = $this->service->create($annotation);
            $this->jsonSuccess('Annotation créée', ['annotation' => $createdAnnotation->toArray()], 201);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        } catch (\Exception $e) {
            error_log("Erreur inattendue : " . $e->getMessage());
            $this->jsonError("Une erreur inattendue est survenue", [], 500);
        }
    }

    public function update(int $id): void
    {
        try {
            $data = Request::json();

            if (!AuthManager::check()) {
                $this->jsonError("Authentification requise", [], 401);
                return;
            }
            $existingAnnotation = $this->service->read($id);
            if (!$existingAnnotation || $existingAnnotation->evaluateurId !== AuthManager::id()) {
                $this->jsonError("Accès non autorisé", [], 403);
                return;
            }

            $annotation = new AnnotationModel();
            $annotation->fromArray($data);

            $updatedAnnotation = $this->service->update($id, $annotation);

            $this->jsonSuccess('Annotation mise à jour', ['annotation' => $updatedAnnotation->toArray()]);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        } catch (\Exception $e) {
            error_log("Erreur inattendue : " . $e->getMessage());
            $this->jsonError("Une erreur inattendue est survenue", [], 500);
        }
    }

    public function destroy(int $id): void
    {
        try {
            if (!AuthManager::check()) {
                $this->jsonError("Authentification requise", [], 401);
                return;
            }
            $existingAnnotation = $this->service->read($id);
            if (!$existingAnnotation || ($existingAnnotation->evaluateurId !== AuthManager::id() && !AuthManager::isAdmin())) {
                $this->jsonError("Accès non autorisé", [], 403);
                return;
            }

            if ($this->service->softDelete($id)) {
                $this->jsonSuccess('Annotation supprimée');
            } else {
                $this->jsonError('Échec de la suppression', [], 400);
            }
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }
}
