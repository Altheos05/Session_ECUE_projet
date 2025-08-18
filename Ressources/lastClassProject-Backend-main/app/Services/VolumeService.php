<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\BaseCrudService;
use App\Core\CrudException;
use App\Core\Relation;
use App\Models\ArticleModel;
use App\Models\UserModel;
use App\Models\VolumeModel;
use PDO;

class VolumeService extends BaseCrudService
{
    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo, 'volumes', VolumeModel::class);
    }

    protected function defineRelations(): void
    {
        $this->addRelation('articles', new Relation(
            type: Relation::HAS_MANY,
            relatedTable: 'articles',
            foreignKey: 'volume_id',
            localKey: 'id',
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
