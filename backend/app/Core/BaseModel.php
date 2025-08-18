<?php
declare(strict_types=1);
namespace App\Core;

/**
 * Classe abstraite pour les modèles de données
 */
abstract class BaseModel
{
    public ?int $id = null;
    protected array $relationsData = [];
    protected ?string $deletedAt = null;

    /**
     * Getter pour l'ID
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Setter pour l'ID
     * @param int $id
     */
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    /**
     * Getter pour deletedAt
     * @return string|null
     */
    public function getDeletedAt(): ?string
    {
        return $this->deletedAt;
    }

    /**
     * Setter pour deletedAt
     * @param string|null $deletedAt
     */
    public function setDeletedAt(?string $deletedAt): void
    {
        $this->deletedAt = $deletedAt;
    }

    /**
     * Vérifie si le modèle utilise le soft delete
     * @return bool
     */
    public function hasSoftDelete(): bool
    {
        return false;
    }

    /**
     * Convertit le modèle en tableau pour les opérations CRUD
     * @return array
     */
    abstract public function toArray(): array;

    /**
     * Hydrate le modèle à partir d'un tableau
     * @param array $data
     */
    public function fromArray(array $data): void
    {
        if (isset($data["id"])) {
            $this->setId((int) $data["id"]);
        }
        if (isset($data["deleted_at"])) {
            $this->setDeletedAt($data["deleted_at"]);
        }
    }

    /**
     * Définit les relations du modèle
     */
    abstract protected function defineRelations(): void;

    /**
     * Retourne les colonnes autorisées
     * @return array
     */
    abstract public function getAllowedColumns(): array;

    /**
     * Valide les données
     * @param array $data
     * @throws CrudException
     */
    abstract public function validate(array $data): void;

    /**
     * Définit une relation pour le modèle
     * @param string $name Nom de la relation
     * @param BaseModel|BaseModel[]|Relation|null $value Valeur de la relation
     */
    public function setRelation(
        string $name,
        BaseModel|array|Relation|null $value
    ): void {
        $this->relationsData[$name] = $value;
    }

    /**
     * Récupère une relation
     * @param string $name Nom de la relation
     * @return BaseModel|BaseModel[]|null
     */
    public function getRelation(string $name): array|BaseModel|null
    {
        return $this->relationsData[$name] ?? null;
    }
}
