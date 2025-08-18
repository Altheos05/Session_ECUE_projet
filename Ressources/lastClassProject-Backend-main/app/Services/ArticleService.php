<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\BaseCrudService;
use App\Core\CrudException;
use App\Core\Relation;
use App\Models\ArticleModel;
use App\Models\UserModel;
use App\Models\AnnotationModel;
use App\Models\EvaluationModel;
use App\Models\VolumeModel;
use App\Models\DomaineModel;
use App\Services\LogService;
use App\Services\MailService;
use PDO;

class ArticleService extends BaseCrudService
{
    private array $currentData = [];

    public function __construct(PDO $pdo, private readonly LogService $logService, private readonly MailService $mailService)
    {
        parent::__construct($pdo, 'articles', ArticleModel::class);
    }

    protected function defineRelations(): void
    {
        $this->addRelation('auteur', new Relation(type: Relation::BELONGS_TO, relatedTable: 'utilisateurs', foreignKey: 'auteur_id', localKey: 'id', relatedModel: UserModel::class));
        $this->addRelation('volume', new Relation(type: Relation::BELONGS_TO, relatedTable: 'volumes', foreignKey: 'volume_id', localKey: 'id', relatedModel: VolumeModel::class));
        $this->addRelation('updater', new Relation(type: Relation::BELONGS_TO, relatedTable: 'utilisateurs', foreignKey: 'updated_by', localKey: 'id', relatedModel: UserModel::class));
        $this->addRelation('domaines', new Relation(type: Relation::MANY_TO_MANY, relatedTable: 'domaines', foreignKey: 'article_id', localKey: 'id', pivotTable: 'article_domaine', pivotRelatedKey: 'domaine_id', relatedModel: DomaineModel::class));
        $this->addRelation('evaluations', new Relation(type: Relation::HAS_MANY, relatedTable: 'evaluations', foreignKey: 'article_id', localKey: 'id', relatedModel: EvaluationModel::class));
        $this->addRelation('annotations', new Relation(type: Relation::HAS_MANY, relatedTable: 'annotations', foreignKey: 'article_id', localKey: 'id', relatedModel: AnnotationModel::class));
    }

    protected function beforeCreate(array $data): array
    {
        $data['submitted_at'] = date('Y-m-d H:i:s');
        $data['statut'] = 'soumis';
        return $data;
    }

    protected function beforeUpdate(int|string $id, array $data): array
    {
        $oldArticle = $this->read($id);
        if ($oldArticle) {
            $this->currentData['old_status'] = $oldArticle->statut;
        }
        return $data;
    }

    protected function afterCreate(int|string $id, array $data): void
    {
        $this->logService->record($data['auteur_id'], 'article_created', 'article', $id, $data);
    }

    protected function afterUpdate(int|string $id, array $data): void
    {
        $this->logService->record($data['updated_by'] ?? null, 'article_updated', 'article', $id, $data);

        if (isset($data['statut']) && isset($this->currentData['old_status']) && $data['statut'] !== $this->currentData['old_status']) {
            $article = $this->read($id, ['auteur']);
            if ($article && $article->getRelation('auteur')) {
                $auteur = $article->getRelation('auteur');
                $this->mailService->sendEmail(
                    [$auteur->email],
                    'Mise à jour du statut de votre article',
                    __DIR__ . '/../../templates/emails/article_status_update.html',
                    [
                        'authorName' => $auteur->nom,
                        'articleTitle' => $article->titre,
                        'newStatus' => $data['statut']
                    ]
                );
            }
        }
    }

    public function changeStatus(int $articleId, string $newStatus, int $editorId): bool
    {
        $article = $this->read($articleId);
        if (!$article) {
            throw new CrudException("Article introuvable.");
        }

        $articleModel = new ArticleModel();
        $articleModel->statut = $newStatus;
        $articleModel->updated_by = $editorId;

        return $this->update($articleId, $articleModel) !== null;
    }

    public function publishArticle(int $articleId, int $volumeId, int $editorId): bool
    {
        $article = $this->read($articleId);
        if (!$article) {
            throw new CrudException("Article introuvable.");
        }

        $articleModel = new ArticleModel();
        $articleModel->statut = 'publie';
        $articleModel->volume_id = $volumeId;
        $articleModel->doi = sprintf('10.1234/j.sci.%d.%d', date('Y'), $articleId); // DOI simulé
        $articleModel->updated_by = $editorId;

        return $this->update($articleId, $articleModel) !== null;
    }

    public function search(array $params): array
    {
        $criteria = [];
        $joins = [];

        if (!empty($params['keyword'])) {
            // On ajoute des astérisques pour une recherche partielle en mode booléen
            $keyword = '+' . str_replace(' ', ' +', trim($params['keyword'])) . '*';
            $criteria['fulltext:titre,resume'] = $keyword;
        }

        if (!empty($params['domaine_id'])) {
            $joins[] = 'JOIN article_domaine ad ON articles.id = ad.article_id';
            $criteria['ad.domaine_id'] = (int)$params['domaine_id'];
        }

        if (!empty($params['auteur_id'])) {
            $criteria['auteur_id'] = (int)$params['auteur_id'];
        }

        if (!empty($params['statut'])) {
            $criteria['statut'] = $params['statut'];
        }

        return $this->findBy($criteria, 'AND', false, ['auteur', 'domaines'], $joins);
    }

    public function getArticlesForEvaluator(int $evaluatorId, string $status = 'en_relecture'): array
    {
        $sql = "SELECT DISTINCT a.* FROM articles a
                JOIN evaluations e ON a.id = e.article_id
                WHERE e.evaluateur_id = :evaluator_id AND a.statut = :status";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':evaluator_id', $evaluatorId, PDO::PARAM_INT);
        $stmt->bindValue(':status', $status, PDO::PARAM_STR);
        $stmt->execute();

        $articles = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $articles[] = $this->mapToModel($row);
        }
        return $articles;
    }
}
