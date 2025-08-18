<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Request;
use App\Core\CrudException;
use App\Services\ArticleService;
use App\Models\ArticleModel;
use App\Core\AuthManager;
use App\Services\PdfUploader;

class ArticleController extends BaseController
{
    public function __construct(private readonly ArticleService $service) {}

    public function index(): void
    {
        try {
            $with = Request::get('with') ? explode(',', Request::get('with')) : [];
            $articles = $this->service->findAll(limit: 100, with: $with);
            $this->jsonSuccess('Liste des articles', ['articles' => array_map(fn($a) => $a->toArray(), $articles)]);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function show(int $id): void
    {
        try {
            $with = Request::get('with') ? explode(',', Request::get('with')) : [];
            $article = $this->service->read($id, $with);
            if (!$article) {
                $this->jsonError('Article introuvable', [], 404);
            }
            $this->jsonSuccess('Article trouvé', ['article' => $article->toArray()]);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function store(): void
    {
        try {
            $data = Request::all();
            $data['auteur_id'] = AuthManager::id();

            if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] === UPLOAD_ERR_OK) {
                $data['pdf_path'] = PdfUploader::upload($_FILES['pdf_file']);
                $data['nom_fichier_original'] = $_FILES['pdf_file']['name'];
            } else {
                $this->jsonError('Fichier PDF requis', [], 400);
                return;
            }

            $article = new ArticleModel();
            $article->fromArray($data);

            $createdArticle = $this->service->create($article);
            $this->jsonSuccess('Article créé', ['article' => $createdArticle->toArray()], 201);
        } catch (CrudException | \Exception $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function update(int $id): void
    {
        try {
            $data = Request::all();
            $data['updated_by'] = AuthManager::id();

            $existingArticle = $this->service->read($id);
            if (!$existingArticle || ($existingArticle->auteur_id !== AuthManager::id() && !AuthManager::is('editeur'))) {
                $this->jsonError('Accès non autorisé', [], 403);
                return;
            }

            if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] === UPLOAD_ERR_OK) {
                $data['pdf_path'] = PdfUploader::upload($_FILES['pdf_file']);
                $data['nom_fichier_original'] = $_FILES['pdf_file']['name'];
                if ($existingArticle->pdf_path && PdfUploader::exists($existingArticle->pdf_path)) {
                    PdfUploader::delete($existingArticle->pdf_path);
                }
            }

            $article = new ArticleModel();
            $article->fromArray($data);

            $updatedArticle = $this->service->update($id, $article);
            $this->jsonSuccess('Article mis à jour', ['article' => $updatedArticle->toArray()]);
        } catch (CrudException | \Exception $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function destroy(int $id): void
    {
        try {
            $existingArticle = $this->service->read($id);
            if (!$existingArticle || ($existingArticle->auteur_id !== AuthManager::id() && !AuthManager::is('admin'))) {
                $this->jsonError('Accès non autorisé', [], 403);
                return;
            }

            if ($this->service->softDelete($id)) {
                $this->jsonSuccess('Article supprimé');
            } else {
                $this->jsonError('Échec de la suppression', [], 400);
            }
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function changeStatus(int $id): void
    {
        try {
            $data = Request::json();
            if (!isset($data['statut'])) {
                $this->jsonError('Statut manquant', [], 400);
                return;
            }

            if ($this->service->changeStatus($id, $data['statut'], AuthManager::id())) {
                $this->jsonSuccess('Statut de l\'article mis à jour');
            } else {
                $this->jsonError('Échec de la mise à jour du statut', [], 400);
            }
        }
        catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function publish(int $id): void
    {
        try {
            $data = Request::json();
            if (!isset($data['volume_id'])) {
                $this->jsonError('ID du volume manquant', [], 400);
                return;
            }

            if ($this->service->publishArticle($id, (int)$data['volume_id'], AuthManager::id())) {
                $this->jsonSuccess('Article publié avec succès');
            } else {
                $this->jsonError('Échec de la publication de l\'article', [], 400);
            }
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function search(): void
    {
        try {
            $params = Request::all();
            $articles = $this->service->search($params);
            $this->jsonSuccess('Résultats de la recherche', ['articles' => array_map(fn($a) => $a->toArray(), $articles)]);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function getArticlesForEvaluator(): void
    {
        try {
            $evaluatorId = Request::get('id');
            if (!$evaluatorId) {
                $this->jsonError('ID de l\'évaluateur manquant', [], 400);
                return;
            }
            $articles = $this->service->getArticlesForEvaluator((int)$evaluatorId);
            $this->jsonSuccess('Articles pour l\'évaluateur', ['articles' => array_map(fn($a) => $a->toArray(), $articles)]);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function addDomaine(int $id, int $domaineId): void
    {
        try {
            if ($this->service->attach($id, 'domaines', $domaineId)) {
                $this->jsonSuccess('Domaine ajouté à l\'article');
            } else {
                $this->jsonError('Échec de l\'ajout du domaine', [], 400);
            }
        } catch (\Exception $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function removeDomaine(int $id, int $domaineId): void
    {
        try {
            if ($this->service->detach($id, 'domaines', $domaineId)) {
                $this->jsonSuccess('Domaine retiré de l\'article');
            } else {
                $this->jsonError('Échec du retrait du domaine', [], 400);
            }
        } catch (\Exception $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }
}