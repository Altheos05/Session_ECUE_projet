<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\BaseModel;
use App\Core\CrudException;
use App\Core\Relation;

class VolumeModel extends BaseModel
{
    public ?string $titre = null;
    public ?string $description = null;
    public ?string $date_publication = null;
    public ?string $created_at = null;
    public ?int $created_by = null;
    public ?string $updated_at = null;
    public ?int $updated_by = null;

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'titre' => $this->titre,
            'description' => $this->description,
            'date_publication' => $this->date_publication,
            'created_at' => $this->created_at,
            'created_by' => $this->created_by,
            'updated_at' => $this->updated_at,
            'updated_by' => $this->updated_by,
        ];
    }

    public function fromArray(array $data): void
    {
        parent::fromArray($data);
        $this->titre = $data['titre'] ?? $this->titre;
        $this->description = $data['description'] ?? $this->description;
        $this->date_publication = $data['date_publication'] ?? $this->date_publication;
        $this->created_at = $data['created_at'] ?? $this->created_at;
        $this->created_by = isset($data['created_by']) ? (int)$data['created_by'] : $this->created_by;
        $this->updated_at = $data['updated_at'] ?? $this->updated_at;
        $this->updated_by = isset($data['updated_by']) ? (int)$data['updated_by'] : $this->updated_by;
    }

    public function getAllowedColumns(): array
    {
        return ['id', 'titre', 'description', 'image_path', 'date_publication', 'created_at', 'created_by', 'updated_at', 'updated_by'];
    }

    public function validate(array $data): void
    {
        if (isset($data['titre']) && empty($data['titre'])) {
            throw new CrudException("Le titre du volume est requis.");
        }
    }

    protected function defineRelations(): void
    {
        $this->setRelation('articles', new Relation(ArticleModel::class, 'volume_id', Relation::HAS_MANY));
        $this->setRelation('creator', new Relation(UserModel::class, 'created_by', Relation::BELONGS_TO));
        $this->setRelation('updater', new Relation(UserModel::class, 'updated_by', Relation::BELONGS_TO));
    }
}
