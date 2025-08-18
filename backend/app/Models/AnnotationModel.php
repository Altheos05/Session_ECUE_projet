<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\BaseModel;
use App\Core\CrudException;
use App\Core\Relation;

class AnnotationModel extends BaseModel
{
    public ?string $deletedAt = null;

    public function hasSoftDelete(): bool
    {
        return true;
    }

    public ?int $articleId = null;
    public ?int $evaluateurId = null;
    public ?string $content = null;
    public ?int $pageNumber = null;
    public ?float $positionX = null;
    public ?float $positionY = null;
    public ?string $createdAt = null;

    public function toArray(): array
    {
        return array_filter([
            'id' => $this->id,
            'article_id' => $this->articleId,
            'evaluateur_id' => $this->evaluateurId,
            'content' => $this->content,
            'page_number' => $this->pageNumber,
            'position_x' => $this->positionX,
            'position_y' => $this->positionY,
            'created_at' => $this->createdAt,
            'deleted_at' => $this->deletedAt,
        ], fn($value) => $value !== null);
    }

    public function fromArray(array $data): void
    {
        parent::fromArray($data);
        if (isset($data['article_id'])) {
            $this->articleId = (int)$data['article_id'];
        }
        if (isset($data['evaluateur_id'])) {
            $this->evaluateurId = (int)$data['evaluateur_id'];
        }
        if (isset($data['content'])) {
            $this->content = $data['content'];
        }
        if (isset($data['page_number'])) {
            $this->pageNumber = $data['page_number'] !== null ? (int)$data['page_number'] : null;
        }
        if (isset($data['position_x'])) {
            $this->positionX = $data['position_x'] !== null ? (float)$data['position_x'] : null;
        }
        if (isset($data['position_y'])) {
            $this->positionY = $data['position_y'] !== null ? (float)$data['position_y'] : null;
        }
        if (isset($data['created_at'])) {
            $this->createdAt = $data['created_at'];
        }
    }

    public function getAllowedColumns(): array
    {
        return [
            'id', 'article_id', 'evaluateur_id', 'content', 'page_number',
            'position_x', 'position_y', 'created_at', 'deleted_at'
        ];
    }

    public function validate(array $data): void
    {
        if (isset($data['article_id']) && !is_int($data['article_id'])) {
            throw new CrudException("Le champ 'article_id' doit être un entier.");
        }
        if (isset($data['evaluateur_id']) && !is_int($data['evaluateur_id'])) {
            throw new CrudException("Le champ 'evaluateur_id' doit être un entier.");
        }
        if (isset($data['content']) && empty($data['content'])) {
            throw new CrudException("Le champ 'content' est requis.");
        }
        if (isset($data['page_number']) && $data['page_number'] !== null && !is_int($data['page_number'])) {
            throw new CrudException("Le champ 'page_number' doit être un entier ou null.");
        }
        if (isset($data['position_x']) && $data['position_x'] !== null && !is_float($data['position_x']) && !is_int($data['position_x'])) {
            throw new CrudException("Le champ 'position_x' doit être un nombre ou null.");
        }
        if (isset($data['position_y']) && $data['position_y'] !== null && !is_float($data['position_y']) && !is_int($data['position_y'])) {
            throw new CrudException("Le champ 'position_y' doit être un nombre ou null.");
        }
    }

    protected function defineRelations(): void
    {
        $this->setRelation('article', new Relation(type: Relation::BELONGS_TO, relatedTable: "articles", foreignKey: "article_id", localKey: "id", relatedModel: ArticleModel::class));
        $this->setRelation('reviewer', new Relation(type: Relation::BELONGS_TO, relatedTable: "utilisateurs", foreignKey: "evaluateur_id", localKey: "id", relatedModel: UserModel::class));
    }
}