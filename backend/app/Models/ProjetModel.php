<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\BaseModel;

class ProjetModel extends BaseModel
{
    public ?int $id = null;
    public ?int $utilisateur_id = null;
    public ?string $titre = null;
    public ?string $description = null;
    public ?float $cout_estime = null;
    public ?string $quartier = null;
    public ?string $statut = 'soumis';
    public ?string $motif_refus = null;
    public ?string $date_soumission = null;
    public ?string $date_verification = null;
    public ?string $date_decision = null;
    public ?int $verifie_par = null;
    public ?int $nombre_votes = 0;
    public ?int $nombre_commentaires = 0;

    protected array $fillable = [
        'utilisateur_id',
        'titre', 
        'description',
        'cout_estime',
        'quartier',
        'statut',
        'motif_refus',
        'verifie_par'
    ];

    protected array $casts = [
        'id' => 'int',
        'utilisateur_id' => 'int',
        'cout_estime' => 'float',
        'verifie_par' => 'int',
        'nombre_votes' => 'int',
        'nombre_commentaires' => 'int'
    ];

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'utilisateur_id' => $this->utilisateur_id,
            'titre' => $this->titre,
            'description' => $this->description,
            'cout_estime' => $this->cout_estime,
            'quartier' => $this->quartier,
            'statut' => $this->statut,
            'motif_refus' => $this->motif_refus,
            'date_soumission' => $this->date_soumission,
            'date_verification' => $this->date_verification,
            'date_decision' => $this->date_decision,
            'verifie_par' => $this->verifie_par,
            'nombre_votes' => $this->nombre_votes,
            'nombre_commentaires' => $this->nombre_commentaires
        ];
    }
}
