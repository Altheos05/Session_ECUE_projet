<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\BaseCrudService;
use App\Core\Relation;
use App\Models\ArticleModel;
use App\Models\DomaineModel;
use App\Models\UserModel;
use PDO;

class DomaineService extends BaseCrudService
{
    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo, 'domaines', DomaineModel::class);
    }

    protected function defineRelations(): void
    {
        $this->addRelation('articles', new Relation(
            type: Relation::MANY_TO_MANY,
            relatedTable: 'articles',
            foreignKey: 'domaine_id',
            localKey: 'id',
            pivotTable: 'article_domaine',
            pivotRelatedKey: 'article_id',
            relatedModel: ArticleModel::class
        ));
        $this->addRelation('creator', new Relation(
            type: Relation::BELONGS_TO,
            relatedTable: 'utilisateurs',
            foreignKey: 'created_by',
            localKey: 'id',
            relatedModel: UserModel::class
        ));
        $this->addRelation('updater', new Relation(
            type: Relation::BELONGS_TO,
            relatedTable: 'utilisateurs',
            foreignKey: 'updated_by',
            localKey: 'id',
            relatedModel: UserModel::class
        ));
    }
}
