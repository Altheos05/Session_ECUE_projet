<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\BaseModel;
use App\Core\CrudException;
use App\Core\Relation;

class UserModel extends BaseModel
{
    public ?string $nom = null;
    public ?string $email = null;
    public ?string $mot_de_passe = null;
    public string $role = 'auteur';
    public ?string $created_at = null;
    public ?string $updated_at = null;
    public ?string $deleted_at = null;

    public function hasSoftDelete(): bool
    {
        return true;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->getId(),
            'nom' => $this->nom,
            'email' => $this->email,
            'role' => $this->role,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,
            'mot_de_passe' => $this->mot_de_passe,
        ];
    }

    public function fromArray(array $data): void
    {
        parent::fromArray($data);

        $this->nom = $data['nom'] ?? $this->nom;
        $this->email = $data['email'] ?? $this->email;
        $this->mot_de_passe = $data['mot_de_passe'] ?? $this->mot_de_passe;
        $this->role = $data['role'] ?? $this->role;
        $this->created_at = $data['created_at'] ?? $this->created_at;
        $this->updated_at = $data['updated_at'] ?? $this->updated_at;
        $this->deleted_at = $data['deleted_at'] ?? $this->deleted_at;
    }

    public function getAllowedColumns(): array
    {
        return ['id', 'nom', 'email', 'mot_de_passe', 'role', 'created_at', 'updated_at', 'deleted_at'];
    }

    protected function defineRelations(): void
    {
        // Articles dont l'utilisateur est l'auteur
        $this->setRelation('articles', new Relation(ArticleModel::class, 'auteur_id', Relation::HAS_MANY));

        // Évaluations faites par l'utilisateur (en tant qu'évaluateur)
        $this->setRelation('evaluations', new Relation(EvaluationModel::class, 'evaluateur_id', Relation::HAS_MANY));

        // Annotations faites par l'utilisateur (en tant qu'évaluateur)
        $this->setRelation('annotations', new Relation(AnnotationModel::class, 'evaluateur_id', Relation::HAS_MANY));

        // Logs créés par cet utilisateur
        $this->setRelation('logs', new Relation(LogModel::class, 'user_id', Relation::HAS_MANY));
    }

    public function validate(array $data): void
    {
        if (isset($data['nom']) && (empty($data['nom']) || strlen($data['nom']) > 100)) {
            throw new CrudException('Le nom est requis (max 100 caractères)');
        }

        if (isset($data['email']) && (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || strlen($data['email']) > 255)) {
            throw new CrudException('Email invalide (max 255 caractères)');
        }

        if (isset($data['mot_de_passe']) && (strlen($data['mot_de_passe']) < 8 || strlen($data['mot_de_passe']) > 255)) {
            throw new CrudException('Le mot de passe doit contenir entre 8 et 255 caractères');
        }

        if (isset($data['role']) && !in_array($data['role'], ['auteur', 'evaluateur', 'editeur', 'admin'])) {
            throw new CrudException('Rôle invalide. Les rôles possibles sont : auteur, evaluateur, editeur, admin.');
        }
    }
}
