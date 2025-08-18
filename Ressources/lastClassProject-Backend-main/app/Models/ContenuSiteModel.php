<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\BaseModel;
use App\Core\CrudException;

class ContenuSiteModel extends BaseModel
{
    public ?string $cle_contenu = null;
    public ?string $valeur_contenu = null;
    public ?string $created_at = null;
    public ?int $created_by = null;
    public ?string $updated_at = null;
    public ?int $updated_by = null;

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'cle_contenu' => $this->cle_contenu,
            'valeur_contenu' => $this->valeur_contenu,
            'created_at' => $this->created_at,
            'created_by' => $this->created_by,
            'updated_at' => $this->updated_at,
            'updated_by' => $this->updated_by,
        ];
    }

    public function fromArray(array $data): void
    {
        parent::fromArray($data);
        $this->cle_contenu = $data['cle_contenu'] ?? $this->cle_contenu;
        $this->valeur_contenu = $data['valeur_contenu'] ?? $this->valeur_contenu;
        $this->created_at = $data['created_at'] ?? $this->created_at;
        $this->created_by = isset($data['created_by']) ? (int)$data['created_by'] : $this->created_by;
        $this->updated_at = $data['updated_at'] ?? $this->updated_at;
        $this->updated_by = isset($data['updated_by']) ? (int)$data['updated_by'] : $this->updated_by;
    }

    protected function defineRelations(): void
    {
        // Pas de relations directes à définir pour ce modèle simple
    }

    public function getAllowedColumns(): array
    {
        return ['id', 'cle_contenu', 'valeur_contenu', 'created_at', 'created_by', 'updated_at', 'updated_by'];
    }

    public function validate(array $data): void
    {
        if (isset($data['cle_contenu']) && (empty($data['cle_contenu']) || strlen($data['cle_contenu']) > 100)) {
            throw new CrudException('La clé de contenu est requise (max 100 caractères).');
        }
    }
}
