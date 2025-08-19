<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\BaseModel;
use App\Core\CrudException;
use App\Core\Relation;

class ProjetModel extends BaseModel
{
    protected ?string $tableName = 'projets';

    public ?int $utilisateur_id = null;
    public ?string $titre = null;
    public ?string $description = null;
    public ?float $cout_estime = null;
    public string $statut = 'soumis';
    public ?string $motif_refus = null;
    public ?string $date_soumission = null;
    public ?string $date_verification = null;
    public ?string $date_decision = null;
    public ?int $verifie_par = null;
    public int $nombre_votes = 0;
    public int $nombre_commentaires = 0;

    public function toArray(): array
    {
        return [
            'id' => $this->getId(),
            'utilisateur_id' => $this->utilisateur_id,
            'titre' => $this->titre,
            'description' => $this->description,
            'cout_estime' => $this->cout_estime,
            'statut' => $this->statut,
            'motif_refus' => $this->motif_refus,
            'date_soumission' => $this->date_soumission,
            'date_verification' => $this->date_verification,
            'date_decision' => $this->date_decision,
            'verifie_par' => $this->verifie_par,
            'nombre_votes' => $this->nombre_votes,
            'nombre_commentaires' => $this->nombre_commentaires,
        ];
    }

    public function getAllowedColumns(): array
    {
        return ['id', 'utilisateur_id', 'titre', 'description', 'cout_estime', 'statut', 'motif_refus', 'date_soumission', 'date_verification', 'date_decision', 'verifie_par', 'nombre_votes', 'nombre_commentaires'];
    }

    protected function defineRelations(): void
    {
        $this->setRelation('utilisateur', new Relation(UtilisateurModel::class, 'utilisateur_id', Relation::BELONGS_TO));
    }

    public function validate(array $data): void
    {
        if (empty($data['titre'])) {
            throw new CrudException('Le titre est requis.');
        }
        if (empty($data['description'])) {
            throw new CrudException('La description est requise.');
        }
        if (empty($data['cout_estime'])) {
            throw new CrudException('Le coût estimé est requis.');
        }
    }
}
