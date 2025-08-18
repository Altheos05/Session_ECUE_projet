<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\BaseModel;
use App\Core\CrudException;
use App\Core\Relation;

class EvaluationModel extends BaseModel
{
    public ?int $article_id = null;
    public ?int $evaluateur_id = null;
    public ?string $decision = null;
    public ?string $commentaire = null;
    public ?string $created_at = null;
    public ?string $updated_at = null;
    public ?int $updated_by = null;
    public ?string $deleted_at = null;

    public function hasSoftDelete(): bool
    {
        return true;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'article_id' => $this->article_id,
            'evaluateur_id' => $this->evaluateur_id,
            'decision' => $this->decision,
            'commentaire' => $this->commentaire,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'updated_by' => $this->updated_by,
            'deleted_at' => $this->deleted_at,
        ];
    }

    public function fromArray(array $data): void
    {
        parent::fromArray($data);
        $this->article_id = isset($data['article_id']) ? (int)$data['article_id'] : $this->article_id;
        $this->evaluateur_id = isset($data['evaluateur_id']) ? (int)$data['evaluateur_id'] : $this->evaluateur_id;
        $this->decision = $data['decision'] ?? $this->decision;
        $this->commentaire = $data['commentaire'] ?? $this->commentaire;
        $this->created_at = $data['created_at'] ?? $this->created_at;
        $this->updated_at = $data['updated_at'] ?? $this->updated_at;
        $this->updated_by = isset($data['updated_by']) ? (int)$data['updated_by'] : $this->updated_by;
        $this->deleted_at = $data['deleted_at'] ?? $this->deleted_at;
    }

    public function getAllowedColumns(): array
    {
        return ['id', 'article_id', 'evaluateur_id', 'decision', 'commentaire', 'created_at', 'updated_at', 'updated_by', 'deleted_at'];
    }

    public function validate(array $data): void
    {
        if (isset($data['article_id']) && !is_int($data['article_id'])) {
            throw new CrudException("Le champ 'article_id' doit être un entier.");
        }
        if (isset($data['evaluateur_id']) && !is_int($data['evaluateur_id'])) {
            throw new CrudException("Le champ 'evaluateur_id' doit être un entier.");
        }
        $allowedDecisions = ['accepte_avec_revisions_mineures', 'accepte_avec_revisions_majeures', 'rejete'];
        if (isset($data['decision']) && !in_array($data['decision'], $allowedDecisions)) {
            throw new CrudException("Décision invalide. Les décisions autorisées sont : " . implode(', ', $allowedDecisions));
        }
    }

    protected function defineRelations(): void
    {
        $this->setRelation('article', new Relation(ArticleModel::class, 'article_id', Relation::BELONGS_TO));
        $this->setRelation('evaluateur', new Relation(UserModel::class, 'evaluateur_id', Relation::BELONGS_TO));
    }
}
