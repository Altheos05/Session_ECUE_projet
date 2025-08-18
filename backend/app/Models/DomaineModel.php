<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\BaseModel;
use App\Core\CrudException;
use App\Core\Relation;

class DomaineModel extends BaseModel
{
    public ?string $nom = null;
    public ?string $created_at = null;
    public ?int $created_by = null;
    public ?string $updated_at = null;
    public ?int $updated_by = null;

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'nom' => $this->nom,
            'created_at' => $this->created_at,
            'created_by' => $this->created_by,
            'updated_at' => $this->updated_at,
            'updated_by' => $this->updated_by,
        ];
    }

    public function fromArray(array $data): void
    {
        parent::fromArray($data);
        $this->nom = $data['nom'] ?? $this->nom;
        $this->created_at = $data['created_at'] ?? $this->created_at;
        $this->created_by = isset($data['created_by']) ? (int)$data['created_by'] : $this->created_by;
        $this->updated_at = $data['updated_at'] ?? $this->updated_at;
        $this->updated_by = isset($data['updated_by']) ? (int)$data['updated_by'] : $this->updated_by;
    }

    public function getAllowedColumns(): array
    {
        return ['id', 'nom', 'created_at', 'created_by', 'updated_at', 'updated_by'];
    }

    public function validate(array $data): void
    {
        if (isset($data['nom']) && empty($data['nom'])) {
            throw new CrudException("Le nom du domaine est requis.");
        }
    }

    protected function defineRelations(): void
    {
        $this->setRelation('articles', new Relation(ArticleModel::class, 'domaine_id', Relation::BELONGS_TO_MANY, 'article_domaine', 'article_id'));
        $this->setRelation('creator', new Relation(UserModel::class, 'created_by', Relation::BELONGS_TO));
        $this->setRelation('updater', new Relation(UserModel::class, 'updated_by', Relation::BELONGS_TO));
    }
}
