<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\BaseModel;
use App\Core\CrudException;
use App\Core\Relation;

class VoteModel extends BaseModel
{
    public ?int $utilisateur_id = null;
    public ?int $projet_id = null;

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'utilisateur_id' => $this->utilisateur_id,
            'projet_id' => $this->projet_id,
        ];
    }

    public function fromArray(array $data): void
    {
        parent::fromArray($data);
        $this->utilisateur_id = isset($data['utilisateur_id']) ? (int)$data['utilisateur_id'] : $this->utilisateur_id;
        $this->projet_id = isset($data['projet_id']) ? (int)$data['projet_id'] : $this->projet_id;
    }

    public function getAllowedColumns(): array
    {
        return [
            'id', 'utilisateur_id', 'projet_id'
        ];
    }

    public function validate(array $data): void
    {
        if (isset($data['utilisateur_id']) && !is_int($data['utilisateur_id'])) {
            throw new CrudException("Le champ 'utilisateur_id' doit être un entier.");
        }
        if (isset($data['projet_id']) && !is_int($data['projet_id'])) {
            throw new CrudException("Le champ 'projet_id' doit être un entier.");
        }
    }

    protected function defineRelations(): void
    {
        $this->setRelation('utilisateur', new Relation(UserModel::class, 'utilisateur_id', Relation::BELONGS_TO));
        $this->setRelation('projet', new Relation(ProjetModel::class, 'projet_id', Relation::BELONGS_TO));
    }
}
