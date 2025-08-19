<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\BaseModel;
use App\Core\CrudException;
use App\Core\Relation;

class UtilisateurModel extends BaseModel
{
    protected ?string $tableName = 'utilisateurs';
    public ?string $nom = null;
    public ?string $prenom = null;
    public ?string $email = null;
    public ?string $mot_de_passe = null;
    public ?string $telephone = null;
    public ?string $quartier = null;
    public string $role = 'citoyen';
    public string $statut = 'en_attente';
    public int $nombre_avertissements = 0;
    public ?string $date_inscription = null;
    public ?string $date_validation = null;
    public ?string $date_suspension = null;
    public ?string $motif_suspension = null;
    public ?int $cree_par = null;

    public function hasSoftDelete(): bool
    {
        return false; // Pas de soft delete dans le nouveau schéma
    }

    public function toArray(): array
    {
        $data = [
            'id' => $this->getId(),
            'nom' => $this->nom,
            'prenom' => $this->prenom,
            'email' => $this->email,
            'telephone' => $this->telephone,
            'quartier' => $this->quartier,
            'role' => $this->role,
            'statut' => $this->statut,
            'nombre_avertissements' => $this->nombre_avertissements,
            'date_inscription' => $this->date_inscription,
            'date_validation' => $this->date_validation,
            'date_suspension' => $this->date_suspension,
            'motif_suspension' => $this->motif_suspension,
            'cree_par' => $this->cree_par,
        ];

        if ($this->mot_de_passe !== null) {
            $data['mot_de_passe'] = $this->mot_de_passe;
        }

        return $data;
    }

    public function toPublicArray(): array
    {
        $data = $this->toArray();
        unset($data['mot_de_passe']);
        return $data;
    }

    public function fromArray(array $data): void
    {
        parent::fromArray($data);

        $this->nom = $data['nom'] ?? $this->nom;
        $this->prenom = $data['prenom'] ?? $this->prenom;
        $this->email = $data['email'] ?? $this->email;
        $this->mot_de_passe = $data['mot_de_passe'] ?? $this->mot_de_passe;
        $this->telephone = $data['telephone'] ?? $this->telephone;
        $this->quartier = $data['quartier'] ?? $this->quartier;
        $this->role = $data['role'] ?? $this->role;
        $this->statut = $data['statut'] ?? $this->statut;
        $this->nombre_avertissements = $data['nombre_avertissements'] ?? $this->nombre_avertissements;
        $this->date_inscription = $data['date_inscription'] ?? $this->date_inscription;
        $this->date_validation = $data['date_validation'] ?? $this->date_validation;
        $this->date_suspension = $data['date_suspension'] ?? $this->date_suspension;
        $this->motif_suspension = $data['motif_suspension'] ?? $this->motif_suspension;
        $this->cree_par = $data['cree_par'] ?? $this->cree_par;
    }

    public function getAllowedColumns(): array
    {
        return ['id', 'nom', 'prenom', 'email', 'mot_de_passe', 'telephone', 'quartier', 'role', 'statut', 'nombre_avertissements', 'date_inscription', 'date_validation', 'date_suspension', 'motif_suspension', 'cree_par'];
    }

    protected function defineRelations(): void
    {
        $this->setRelation('projets', new Relation(ProjetModel::class, 'utilisateur_id', Relation::HAS_MANY));
    }

    public function validate(array $data): void
    {
        if (isset($data['nom']) && (empty($data['nom']) || strlen($data['nom']) > 100)) {
            throw new CrudException('Le nom est requis (max 100 caractères)');
        }

        if (isset($data['prenom']) && (empty($data['prenom']) || strlen($data['prenom']) > 100)) {
            throw new CrudException('Le prénom est requis (max 100 caractères)');
        }

        if (isset($data['email']) && (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || strlen($data['email']) > 255)) {
            throw new CrudException('Email invalide (max 255 caractères)');
        }

        if (isset($data['mot_de_passe']) && (strlen($data['mot_de_passe']) < 8 || strlen($data['mot_de_passe']) > 255)) {
            throw new CrudException('Le mot de passe doit contenir entre 8 et 255 caractères');
        }

        if (isset($data['role']) && !in_array($data['role'], ['citoyen', 'municipalite', 'administrateur'])) {
            throw new CrudException('Rôle invalide. Les rôles possibles sont : citoyen, municipalite, administrateur.');
        }

        if (isset($data['statut']) && !in_array($data['statut'], ['en_attente', 'actif', 'suspendu'])) {
            throw new CrudException('Statut invalide. Les statuts possibles sont : en_attente, actif, suspendu.');
        }
    }
}
