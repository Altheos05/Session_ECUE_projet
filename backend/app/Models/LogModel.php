<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\BaseModel;
use App\Core\CrudException;
use App\Core\Relation;

class LogModel extends BaseModel
{
    public ?string $deletedAt = null;

    public function hasSoftDelete(): bool
    {
        return true;
    }

    public ?int $utilisateurId = null;
    public ?string $action = null;
    public ?string $targetType = null;
    public ?int $targetId = null;
    public ?string $metadata = null;
    public ?string $createdAt = null;

    public function toArray(): array
    {
        return array_filter([
            'id' => $this->id,
            'user_id' => $this->utilisateurId,
            'action' => $this->action,
            'target_type' => $this->targetType,
            'target_id' => $this->targetId,
            'metadata' => $this->metadata,
            'created_at' => $this->createdAt,
            'deleted_at' => $this->deletedAt,
        ], fn($value) => $value !== null);
    }

    public function fromArray(array $data): void
    {
        parent::fromArray($data);
        if (isset($data['user_id'])) {
            $this->utilisateurId = $data['user_id'] !== null ? (int)$data['user_id'] : null;
        }
        if (isset($data['action'])) {
            $this->action = $data['action'];
        }
        if (isset($data['target_type'])) {
            $this->targetType = $data['target_type'];
        }
        if (isset($data['target_id'])) {
            $this->targetId = $data['target_id'] !== null ? (int)$data['target_id'] : null;
        }
        if (isset($data['metadata'])) {
            $this->metadata = $data['metadata'];
        }
        if (isset($data['created_at'])) {
            $this->createdAt = $data['created_at'];
        }
    }

    public function getAllowedColumns(): array
    {
        return ['id', 'user_id', 'action', 'target_type', 'target_id', 'metadata', 'created_at', 'deleted_at'];
    }

    public function validate(array $data): void
    {
        if (isset($data['user_id']) && $data['user_id'] !== null && !is_int($data['user_id'])) {
            throw new CrudException("Le champ 'user_id' doit être un entier ou null.");
        }
        if (isset($data['action']) && (empty($data['action']) || strlen($data['action']) > 255)) {
            throw new CrudException("Le champ 'action' est requis et doit contenir au plus 255 caractères.");
        }
        if (isset($data['target_type']) && $data['target_type'] !== null && strlen($data['target_type']) > 50) {
            throw new CrudException("Le champ 'target_type' doit contenir au plus 50 caractères.");
        }
        if (isset($data['target_id']) && $data['target_id'] !== null && !is_int($data['target_id'])) {
            throw new CrudException("Le champ 'target_id' doit être un entier ou null.");
        }
    }

    protected function defineRelations(): void
    {
        $this->setRelation('user', new Relation(UserModel::class, 'user_id', Relation::BELONGS_TO));
    }
}