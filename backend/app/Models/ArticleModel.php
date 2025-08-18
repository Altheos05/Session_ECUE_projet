<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\BaseModel;
use App\Core\CrudException;
use App\Core\Relation;

class ArticleModel extends BaseModel
{
    public ?string $titre = null;
    public ?string $resume = null;
    public ?int $auteur_id = null;
    public ?int $volume_id = null;
    public ?string $pdf_path = null;
    public ?string $nom_fichier_original = null;
    public ?string $doi = null;
    public string $statut = 'soumis';
    public ?string $submitted_at = null;
    public ?string $validated_at = null;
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
            'titre' => $this->titre,
            'resume' => $this->resume,
            'auteur_id' => $this->auteur_id,
            'volume_id' => $this->volume_id,
            'pdf_path' => $this->pdf_path,
            'nom_fichier_original' => $this->nom_fichier_original,
            'doi' => $this->doi,
            'statut' => $this->statut,
            'submitted_at' => $this->submitted_at,
            'validated_at' => $this->validated_at,
            'updated_at' => $this->updated_at,
            'updated_by' => $this->updated_by,
            'deleted_at' => $this->deleted_at,
        ];
    }

    public function fromArray(array $data): void
    {
        parent::fromArray($data);
        $this->titre = $data['titre'] ?? $this->titre;
        $this->resume = $data['resume'] ?? $this->resume;
        $this->auteur_id = isset($data['auteur_id']) ? (int)$data['auteur_id'] : $this->auteur_id;
        $this->volume_id = isset($data['volume_id']) ? (int)$data['volume_id'] : $this->volume_id;
        $this->pdf_path = $data['pdf_path'] ?? $this->pdf_path;
        $this->nom_fichier_original = $data['nom_fichier_original'] ?? $this->nom_fichier_original;
        $this->doi = $data['doi'] ?? $this->doi;
        $this->statut = $data['statut'] ?? $this->statut;
        $this->submitted_at = $data['submitted_at'] ?? $this->submitted_at;
        $this->validated_at = $data['validated_at'] ?? $this->validated_at;
        $this->updated_at = $data['updated_at'] ?? $this->updated_at;
        $this->updated_by = isset($data['updated_by']) ? (int)$data['updated_by'] : $this->updated_by;
        $this->deleted_at = $data['deleted_at'] ?? $this->deleted_at;
    }

    public function getAllowedColumns(): array
    {
        return [
            'id', 'titre', 'resume', 'auteur_id', 'volume_id', 'pdf_path', 'nom_fichier_original',
            'doi', 'statut', 'submitted_at', 'validated_at', 'updated_at', 'updated_by', 'deleted_at'
        ];
    }

    public function validate(array $data): void
    {
        if (isset($data['titre']) && (empty($data['titre']) || strlen($data['titre']) > 255)) {
            throw new CrudException("Le champ 'titre' est requis et doit contenir au plus 255 caractères.");
        }
        if (isset($data['auteur_id']) && !is_int($data['auteur_id'])) {
            throw new CrudException("Le champ 'auteur_id' doit être un entier.");
        }
        if (isset($data['pdf_path']) && (empty($data['pdf_path']) || strlen($data['pdf_path']) > 255)) {
            throw new CrudException("Le champ 'pdf_path' est requis et doit contenir au plus 255 caractères.");
        }
        $allowedStatus = ['soumis', 'en_evaluation', 'accepte', 'rejete', 'publie'];
        if (isset($data['statut']) && !in_array($data['statut'], $allowedStatus)) {
            throw new CrudException("Statut invalide. Les statuts autorisés sont : " . implode(', ', $allowedStatus));
        }
    }

    protected function defineRelations(): void
    {
        // Relation avec l'auteur (un article appartient à un utilisateur)
        $this->setRelation('auteur', new Relation(UserModel::class, 'auteur_id', Relation::BELONGS_TO));

        // Relation avec le volume (un article peut appartenir à un volume)
        $this->setRelation('volume', new Relation(VolumeModel::class, 'volume_id', Relation::BELONGS_TO));

        // Relation avec l'utilisateur qui a mis à jour (un article est mis à jour par un utilisateur)
        $this->setRelation('updater', new Relation(UserModel::class, 'updated_by', Relation::BELONGS_TO));

        // Relation avec les domaines (un article peut avoir plusieurs domaines)
        $this->setRelation('domaines', new Relation(DomaineModel::class, 'article_id', Relation::BELONGS_TO_MANY, 'article_domaine', 'domaine_id'));

        // Relation avec les évaluations
        $this->setRelation('evaluations', new Relation(EvaluationModel::class, 'article_id', Relation::HAS_MANY));

        // Relation avec les annotations
        $this->setRelation('annotations', new Relation(AnnotationModel::class, 'article_id', Relation::HAS_MANY));
    }
}
