<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\BaseCrudService;
use App\Core\Relation;
use App\Models\ArticleModel;
use App\Models\EvaluationModel;
use App\Models\UserModel;
use PDO;

class EvaluationService extends BaseCrudService
{
    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo, 'evaluations', EvaluationModel::class);
    }

    protected function defineRelations(): void
    {
        $this->addRelation('article', new Relation(
            type: Relation::BELONGS_TO,
            relatedTable: 'articles',
            foreignKey: 'article_id',
            localKey: 'id',
            relatedModel: ArticleModel::class
        ));
        $this->addRelation('evaluateur', new Relation(
            type: Relation::BELONGS_TO,
            relatedTable: 'utilisateurs',
            foreignKey: 'evaluateur_id',
            localKey: 'id',
            relatedModel: UserModel::class
        ));
    }
}
