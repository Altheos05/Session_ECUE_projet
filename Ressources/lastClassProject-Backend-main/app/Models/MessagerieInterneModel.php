<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\BaseModel;
use App\Core\CrudException;
use App\Core\Relation;

class MessagerieInterneModel extends BaseModel
{
    public ?int $article_id = null;
    public ?int $expediteur_id = null;
    public ?int $destinataire_id = null;
    public ?string $message = null;
    public ?string $lu_at = null;
    public ?string $created_at = null;

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'article_id' => $this->article_id,
            'expediteur_id' => $this->expediteur_id,
            'destinataire_id' => $this->destinataire_id,
            'message' => $this->message,
            'lu_at' => $this->lu_at,
            'created_at' => $this->created_at,
        ];
    }

    public function fromArray(array $data): void
    {
        parent::fromArray($data);
        $this->article_id = isset($data['article_id']) ? (int)$data['article_id'] : $this->article_id;
        $this->expediteur_id = isset($data['expediteur_id']) ? (int)$data['expediteur_id'] : $this->expediteur_id;
        $this->destinataire_id = isset($data['destinataire_id']) ? (int)$data['destinataire_id'] : $this->destinataire_id;
        $this->message = $data['message'] ?? $this->message;
        $this->lu_at = $data['lu_at'] ?? $this->lu_at;
        $this->created_at = $data['created_at'] ?? $this->created_at;
    }

    protected function defineRelations(): void
    {
        $this->setRelation('article', new Relation(ArticleModel::class, 'article_id', Relation::BELONGS_TO));
        $this->setRelation('expediteur', new Relation(UserModel::class, 'expediteur_id', Relation::BELONGS_TO));
        $this->setRelation('destinataire', new Relation(UserModel::class, 'destinataire_id', Relation::BELONGS_TO));
    }

    public function getAllowedColumns(): array
    {
        return ['id', 'article_id', 'expediteur_id', 'destinataire_id', 'message', 'lu_at', 'created_at'];
    }

    public function validate(array $data): void
    {
        if (empty($data['article_id'])) {
            throw new CrudException('L\'ID de l\'article est requis.');
        }
        if (empty($data['expediteur_id'])) {
            throw new CrudException('L\'ID de l\'expéditeur est requis.');
        }
        if (empty($data['destinataire_id'])) {
            throw new CrudException('L\'ID du destinataire est requis.');
        }
        if (empty($data['message'])) {
            throw new CrudException('Le message ne peut pas être vide.');
        }
    }
}
