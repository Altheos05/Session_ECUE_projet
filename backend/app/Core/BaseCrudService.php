<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use Exception;

/**
 * Exception personnalisée pour les opérations CRUD
 */
class CrudException extends Exception {}

/**
 * Classe pour définir les relations (NE PAS hériter de BaseModel)
 */
class Relation
{
    public const HAS_ONE = "hasOne";
    public const HAS_MANY = "hasMany";
    public const BELONGS_TO = "belongsTo";
    public const MANY_TO_MANY = "manyToMany";
    public const BELONGS_TO_MANY = "belongsToMany";

    public function __construct(
        public string $type, // 'hasOne', 'hasMany', 'belongsTo', 'manyToMany'
        public string $relatedTable,
        public string $foreignKey,
        public string $localKey = "id",
        public ?string $pivotTable = null,
        public ?string $pivotForeignKey = null,
        public ?string $pivotRelatedKey = null,
        public ?string $relatedModel = null
    ) {
        // Classe du modèle lié
    }
}
/**
 * Classe abstraite générique pour les opérations CRUD avec relations
 */
abstract class BaseCrudService
{
    protected readonly string $primaryKey;
    protected array $relations = [];
    protected readonly string $modelClass;

    /**
     * @throws CrudException
     */
    public function __construct(
        protected readonly PDO $pdo,
        protected readonly string $table,
        string $modelClass,
        string $primaryKey = "id"
    ) {
        if (!is_subclass_of($modelClass, BaseModel::class)) {
            throw new CrudException(
                "Le modèle '$modelClass' doit étendre BaseModel"
            );
        }
        $this->modelClass = $modelClass;
        $this->primaryKey = $primaryKey;
        $this->defineRelations();
    }

    /**
     * Crée une nouvelle entité avec ses relations.
     * @param BaseModel $model Modèle à insérer.
     * @param array $relations Relations à créer.
     * @return BaseModel Modèle créé avec son ID.
     * @throws Exception
     */
    public function create(BaseModel $model, array $relations = []): BaseModel
    {
        return $this->transaction(function () use ($model, $relations) {
            $data = $model->toArray();
            $this->validate($data);
            $data = $this->filterAllowedColumns($data);
            $data = $this->beforeCreate($data);

            $columns = array_keys($data);
            $placeholders = array_map(fn($col) => ":$col", $columns);
            $sql =
                "INSERT INTO {$this->table} (" .
                implode(", ", $columns) .
                ")
                    VALUES (" .
                implode(", ", $placeholders) .
                ")";

            $stmt = $this->pdo->prepare($sql);
            foreach ($data as $column => $value) {
                $stmt->bindValue(":$column", $value, $this->getPdoType($value));
            }

            if (!$stmt->execute()) {
                throw new CrudException(
                    "Erreur lors de la création dans {$this->table}"
                );
            }

            $id = (int)($this->pdo->lastInsertId() ?: $data[$this->primaryKey] ?? 0);
            $model->setId($id);

            // Création des relations
            $this->createRelations($id, $relations);

            $this->afterCreate($id, $data);
            return $this->read($id);
        });
    }

    /**
     * Lit une entité avec ses relations.
     * @param int|string $id ID de l'entité.
     * @param array $with Relations à charger.
     * @return BaseModel|null Le modèle ou null si non trouvé.
     * @throws CrudException
     */
    public function read(int|string $id, array $with = []): ?BaseModel
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id";

        if ($this->hasSoftDelete()) {
            $sql .= " AND deleted_at IS NULL";
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(":id", $id, $this->getPdoType($id));
        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$result) {
            return null;
        }

        $model = new $this->modelClass();
        $model->fromArray($result);

        // Chargement des relations
        if (!empty($with)) {
            $model = $this->loadRelations($model, $with);
        }

        return $model;
    }

    /**
     * Met à jour une entité avec ses relations.
     * @param int|string $id ID de l'entité.
     * @param BaseModel $model Modèle avec les données à mettre à jour.
     * @param array $relations Relations à mettre à jour.
     * @return BaseModel Modèle mis à jour.
     * @throws Exception
     */
    public function update(
        int|string $id,
        BaseModel $model,
        array $relations = []
    ): BaseModel {
        return $this->transaction(function () use ($id, $model, $relations) {
            $data = $model->toArray();
            if (empty($data) && empty($relations)) {
                throw new \InvalidArgumentException(
                    "Aucune donnée à mettre à jour"
                );
            }

            if (!empty($data)) {
                $this->validate($data);
                $data = $this->beforeUpdate($id, $data);
                $data = $this->filterAllowedColumns($data);

                $setClause = implode(
                    ", ",
                    array_map(fn($col) => "$col = :$col", array_keys($data))
                );
                $sql = "UPDATE {$this->table} SET $setClause WHERE {$this->primaryKey} = :id";

                $stmt = $this->pdo->prepare($sql);
                foreach ($data as $column => $value) {
                    $stmt->bindValue(
                        ":$column",
                        $value,
                        $this->getPdoType($value)
                    );
                }
                $stmt->bindValue(":id", $id, $this->getPdoType($id));

                if (!$stmt->execute() || $stmt->rowCount() === 0) {
                    throw new CrudException(
                        "Erreur lors de la mise à jour dans {$this->table}"
                    );
                }
            }

            // Mise à jour des relations
            if (!empty($relations)) {
                $this->updateRelations($id, $relations);
            }

            $this->afterUpdate($id, $data);
            return $this->read($id);
        });
    }

    /**
     * Supprime une entité.
     * @param int|string $id
     * @return bool
     * @throws CrudException
     */
    public function delete(int|string $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(":id", $id, $this->getPdoType($id));
        return $stmt->execute();
    }

    /**
     * Liste toutes les entités avec leurs relations.
     * @param int $limit Nombre d'entités à récupérer
     * @param int $offset Offset de la pagination
     * @param ?string $orderBy Colonne par laquelle trier les résultats
     * @param string $orderDirection Direction du tri (ASC ou DESC)
     * @param bool $includeSoftDeleted Inclure les entités supprimées
     * @param array $with Relations à inclure dans la requête
     * @return BaseModel[] Liste des modèles
     * @throws CrudException
     */
    public function findAll(
        int $limit = 100,
        int $offset = 0,
        ?string $orderBy = null,
        string $orderDirection = "ASC",
        bool $includeSoftDeleted = false,
        array $with = []
    ): array {
        $sql = "SELECT * FROM {$this->table}";

        if ($this->hasSoftDelete() && !$includeSoftDeleted) {
            $sql .= " WHERE deleted_at IS NULL";
        }

        if ($orderBy && $this->isValidColumn($orderBy)) {
            $orderDirection =
                strtoupper($orderDirection) === "DESC" ? "DESC" : "ASC";
            $sql .= " ORDER BY $orderBy $orderDirection";
        }

        $sql .= " LIMIT :limit OFFSET :offset";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $models = array_map(function ($result) {
            $model = new $this->modelClass();
            $model->fromArray($result);
            return $model;
        }, $results);

        // Chargement des relations
        if (!empty($with)) {
            $models = $this->loadRelationsForCollection($models, $with);
        }

        return $models;
    }

    /**
     * Recherche des entités selon des critères.
     * @param array $criteria Critères de recherche.
     * @param string $operator Opérateur logique (AND ou OR).
     * @param bool $includeSoftDeleted Inclure les entités supprimées.
     * @param array $with Relations à charger.
     * @param array $joins Jointures supplémentaires.
     * @return BaseModel[] Liste des modèles trouvés.
     * @throws CrudException
     */
    public function findBy(
        array $criteria,
        string $operator = "AND",
        bool $includeSoftDeleted = false,
        array $with = [],
        array $joins = []
    ): array {
        $params = [];
        $sql = "SELECT DISTINCT {$this->table}.* FROM {$this->table}";

        // Ajout des jointures
        foreach ($joins as $join) {
            $sql .= " $join";
        }

        // Construction des conditions WHERE
        $whereConditions = $this->buildWhereConditions(
            $criteria,
            $params,
            $operator
        );
        if (!empty($whereConditions)) {
            $sql .= " WHERE " . implode(" $operator ", $whereConditions);
        }

        // Gestion du soft delete
        if ($this->hasSoftDelete() && !$includeSoftDeleted) {
            $sql .= empty($whereConditions) ? " WHERE " : " AND ";
            $sql .= "deleted_at IS NULL";
        }

        $stmt = $this->pdo->prepare($sql);
        foreach ($params as $param => $value) {
            $stmt->bindValue($param, $value, $this->getPdoType($value));
        }
        $stmt->execute();

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $models = array_map(function ($result) {
            $model = new $this->modelClass();
            $model->fromArray($result);
            return $model;
        }, $results);

        // Chargement des relations
        if (!empty($with)) {
            $models = $this->loadRelationsForCollection($models, $with);
        }

        return $models;
    }

    /**
     * Supprime logiquement une entité (soft delete).
     * @param int|string $id
     * @return bool
     * @throws CrudException
     */
    public function softDelete(int|string $id): bool
    {
        if (!$this->hasSoftDelete()) {
            throw new CrudException(
                "Le soft delete n'est pas activé pour ce modèle."
            );
        }

        // Read the model before soft deleting to get its data (e.g., pdf_path)
        $model = $this->read($id, []);
        if (!$model) {
            return false; // Model not found
        }

        $sql = "UPDATE {$this->table} SET deleted_at = NOW() WHERE {$this->primaryKey} = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(":id", $id, $this->getPdoType($id));
        $success = $stmt->execute();

        if ($success) {
            $this->afterSoftDelete($model->toArray());
        }

        return $success;
    }

    /**
     * Hook exécuté après un soft delete.
     * @param array $data Données de l'entité supprimée logiquement.
     */
    protected function afterSoftDelete(array $data): void {}

    /**
     * Recherche des entités par relation.
     * @param string $relation Nom de la relation.
     * @param int|string $relatedId ID de l'entité liée.
     * @return BaseModel[] Liste des modèles trouvés.
     * @throws CrudException
     */
    public function findByRelation(
        string $relation,
        int|string $relatedId
    ): array {
        if (!isset($this->relations[$relation])) {
            throw new CrudException("Relation '$relation' non définie");
        }

        $rel = $this->relations[$relation];
        $sql = "SELECT {$this->table}.* FROM {$this->table}";

        switch ($rel->type) {
            case "belongsTo":
                $sql .= " WHERE {$rel->foreignKey} = :id";
                break;
            case "hasMany":
                $sql .= " WHERE {$this->primaryKey} IN (
                    SELECT {$rel->foreignKey} FROM {$rel->relatedTable}
                    WHERE {$rel->localKey} = :id
                )";
                break;
            case "manyToMany":
                if (!$rel->pivotTable) {
                    throw new CrudException(
                        "Table pivot non définie pour la relation many-to-many"
                    );
                }
                $sql .= " WHERE {$this->primaryKey} IN (
                    SELECT {$rel->pivotForeignKey} FROM {$rel->pivotTable}
                    WHERE {$rel->pivotRelatedKey} = :id
                )";
                break;
            default:
                throw new CrudException(
                    "Type de relation non supporté: {$rel->type}"
                );
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(":id", $relatedId, $this->getPdoType($relatedId));
        $stmt->execute();

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map(function ($result) {
            $model = new $this->modelClass();
            $model->fromArray($result);
            return $model;
        }, $results);
    }

    /**
     * Attache une ou plusieurs entités liées.
     * @param int|string $id ID de l'entité principale.
     * @param string $relation Nom de la relation.
     * @param int|string|array $relatedIds ID(s) des entités à attacher.
     * @param array $pivotData Données supplémentaires pour la table pivot.
     * @return bool Succès de l'opération.
     * @throws CrudException
     * @throws Exception
     */
    public function attach(
        int|string $id,
        string $relation,
        int|string|array $relatedIds,
        array $pivotData = []
    ): bool {
        if (!isset($this->relations[$relation])) {
            throw new CrudException("Relation '$relation' non définie");
        }

        $rel = $this->relations[$relation];
        $relatedIds = (array) $relatedIds;

        return $this->transaction(function () use (
            $id,
            $rel,
            $relatedIds,
            $pivotData
        ) {
            switch ($rel->type) {
                case "hasMany":
                    foreach ($relatedIds as $relatedId) {
                        $data = [
                            $rel->foreignKey => $id,
                            $rel->localKey => $relatedId,
                        ];
                        if (
                            !$this->insertIntoTable($rel->relatedTable, $data)
                        ) {
                            return false;
                        }
                    }
                    break;

                case "manyToMany":
                    if (!$rel->pivotTable) {
                        throw new CrudException(
                            "Table pivot non définie pour la relation many-to-many"
                        );
                    }
                    foreach ($relatedIds as $relatedId) {
                        $data = array_merge(
                            [
                                $rel->pivotForeignKey => $id,
                                $rel->pivotRelatedKey => $relatedId,
                            ],
                            $pivotData
                        );
                        if (!$this->insertIntoTable($rel->pivotTable, $data)) {
                            return false;
                        }
                    }
                    break;

                default:
                    throw new CrudException(
                        "Type de relation non supporté pour l'attachement: {$rel->type}"
                    );
            }

            return true;
        });
    }

    /**
     * Détache une où toutes les entités liées.
     * @param int|string $id ID de l'entité principale.
     * @param string $relation Nom de la relation.
     * @param int|string|array|null $relatedIds ID(s) des entités à détacher (null pour toutes).
     * @return bool Succès de l'opération.
     * @throws CrudException
     * @throws Exception
     */
    public function detach(
        int|string $id,
        string $relation,
        int|string|array|null $relatedIds = null
    ): bool {
        if (!isset($this->relations[$relation])) {
            throw new CrudException("Relation '$relation' non définie");
        }

        $rel = $this->relations[$relation];
        $relatedIds = $relatedIds ? (array) $relatedIds : null;

        return $this->transaction(function () use ($id, $rel, $relatedIds) {
            switch ($rel->type) {
                case "hasMany":
                    $sql = "DELETE FROM {$rel->relatedTable} WHERE {$rel->foreignKey} = :id";
                    if ($relatedIds) {
                        $sql .=
                            " AND {$rel->localKey} IN (" .
                            implode(
                                ",",
                                array_fill(0, count($relatedIds), "?")
                            ) .
                            ")";
                    }
                    break;

                case "manyToMany":
                    if (!$rel->pivotTable) {
                        throw new CrudException(
                            "Table pivot non définie pour la relation many-to-many"
                        );
                    }
                    $sql = "DELETE FROM {$rel->pivotTable} WHERE {$rel->pivotForeignKey} = :id";
                    if ($relatedIds) {
                        $sql .=
                            " AND {$rel->pivotRelatedKey} IN (" .
                            implode(
                                ",",
                                array_fill(0, count($relatedIds), "?")
                            ) .
                            ")";
                    }
                    break;

                default:
                    throw new CrudException(
                        "Type de relation non supporté pour le détachement: {$rel->type}"
                    );
            }

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(":id", $id, $this->getPdoType($id));

            if ($relatedIds) {
                foreach ($relatedIds as $i => $relatedId) {
                    $stmt->bindValue(
                        $i + 1,
                        $relatedId,
                        $this->getPdoType($relatedId)
                    );
                }
            }

            return $stmt->execute();
        });
    }

    /**
     * Synchronise les entités liées (détache toutes les anciennes et attache les nouvelles).
     * @param int|string $id ID de l'entité principale.
     * @param string $relation Nom de la relation.
     * @param array $relatedIds ID(s) des entités à attacher.
     * @param array $pivotData Données supplémentaires pour la table pivot.
     * @return bool Succès de l'opération.
     * @throws Exception
     */
    public function sync(
        int|string $id,
        string $relation,
        array $relatedIds,
        array $pivotData = []
    ): bool {
        return $this->transaction(function () use (
            $id,
            $relation,
            $relatedIds,
            $pivotData
        ) {
            if (!$this->detach($id, $relation)) {
                return false;
            }

            return $this->attach($id, $relation, $relatedIds, $pivotData);
        });
    }

    /**
     * Charge les relations pour une entité.
     * @param BaseModel $model Modèle à charger.
     * @param array $relations Relations à charger.
     * @return BaseModel Modèle avec ses relations.
     * @throws CrudException
     */
    protected function loadRelations(
        BaseModel $model,
        array $relations
    ): BaseModel {
        foreach ($relations as $relation) {
            if (!isset($this->relations[$relation])) {
                throw new CrudException("Relation '$relation' non définie");
            }

            $rel = $this->relations[$relation];
            $relatedId = $model->toArray()[$rel->foreignKey] ?? null;

            if (
                $relatedId === null &&
                $rel->type !== "hasMany" &&
                $rel->type !== "manyToMany"
            ) {
                $model->setRelation($relation, null);
                continue;
            }

            switch ($rel->type) {
                case "belongsTo":
                    $sql = "SELECT * FROM {$rel->relatedTable} WHERE {$rel->localKey} = :id";
                    $stmt = $this->pdo->prepare($sql);
                    $stmt->bindValue(
                        ":id",
                        $relatedId,
                        $this->getPdoType($relatedId)
                    );
                    $stmt->execute();
                    $result = $stmt->fetch(PDO::FETCH_ASSOC);
                    if ($result && $rel->relatedModel) {
                        $relatedModel = new $rel->relatedModel();
                        $relatedModel->fromArray($result);
                        $model->setRelation($relation, $relatedModel);
                    } else {
                        $model->setRelation($relation, null);
                    }
                    break;

                case "hasMany":
                    $sql = "SELECT * FROM {$rel->relatedTable} WHERE {$rel->foreignKey} = :id";
                    $stmt = $this->pdo->prepare($sql);
                    $stmt->bindValue(
                        ":id",
                        $model->getId(),
                        $this->getPdoType($model->getId())
                    );
                    $stmt->execute();
                    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    $relatedModels = [];
                    if ($rel->relatedModel) {
                        foreach ($results as $result) {
                            $relatedModel = new $rel->relatedModel();
                            $relatedModel->fromArray($result);
                            $relatedModels[] = $relatedModel;
                        }
                    }
                    $model->setRelation($relation, $relatedModels);
                    break;

                case "manyToMany":
                    if (!$rel->pivotTable) {
                        throw new CrudException(
                            "Table pivot non définie pour la relation many-to-many"
                        );
                    }
                    $sql = "SELECT r.* FROM {$rel->relatedTable} r
                            INNER JOIN {$rel->pivotTable} p ON r.{$rel->localKey} = p.{$rel->pivotRelatedKey}
                            WHERE p.{$rel->pivotForeignKey} = :id";
                    $stmt = $this->pdo->prepare($sql);
                    $stmt->bindValue(
                        ":id",
                        $model->getId(),
                        $this->getPdoType($model->getId())
                    );
                    $stmt->execute();
                    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    $relatedModels = [];
                    if ($rel->relatedModel) {
                        foreach ($results as $result) {
                            $relatedModel = new $rel->relatedModel();
                            $relatedModel->fromArray($result);
                            $relatedModels[] = $relatedModel;
                        }
                    }
                    $model->setRelation($relation, $relatedModels);
                    break;
            }
        }

        return $model;
    }

    /**
     * Charge les relations pour une collection d'entités.
     * @param BaseModel[] $models Collection de modèles.
     * @param array $relations Relations à charger.
     * @return BaseModel[] Collection avec relations.
     * @throws CrudException
     */
    protected function loadRelationsForCollection(
        array $models,
        array $relations
    ): array {
        if (empty($models)) {
            return $models;
        }

        foreach ($relations as $relation) {
            if (!isset($this->relations[$relation])) {
                throw new CrudException("Relation '$relation' non définie");
            }

            $rel = $this->relations[$relation];
            $ids = array_map(fn($model) => $model->getId(), $models);

            switch ($rel->type) {
                case "belongsTo":
                    $foreignKeys = array_map(
                        fn($model) => $model->toArray()[$rel->foreignKey] ??
                            null,
                        $models
                    );
                    $foreignKeys = array_filter($foreignKeys);
                    if (empty($foreignKeys)) {
                        foreach ($models as $model) {
                            $model->setRelation($relation, null);
                        }
                        break;
                    }

                    $sql =
                        "SELECT * FROM {$rel->relatedTable} WHERE {$rel->localKey} IN (" .
                        implode(",", array_fill(0, count($foreignKeys), "?")) .
                        ")";
                    $stmt = $this->pdo->prepare($sql);
                    foreach ($foreignKeys as $i => $id) {
                        $stmt->bindValue($i + 1, $id, $this->getPdoType($id));
                    }
                    $stmt->execute();
                    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    $relatedMap = [];
                    if ($rel->relatedModel) {
                        foreach ($results as $result) {
                            $relatedModel = new $rel->relatedModel();
                            $relatedModel->fromArray($result);
                            $relatedMap[
                                $result[$rel->localKey]
                            ] = $relatedModel;
                        }
                    }

                    foreach ($models as $model) {
                        $foreignKey =
                            $model->toArray()[$rel->foreignKey] ?? null;
                        $model->setRelation(
                            $relation,
                            $relatedMap[$foreignKey] ?? null
                        );
                    }
                    break;

                case "hasMany":
                    $sql =
                        "SELECT * FROM {$rel->relatedTable} WHERE {$rel->foreignKey} IN (" .
                        implode(",", array_fill(0, count($ids), "?")) .
                        ")";
                    $stmt = $this->pdo->prepare($sql);
                    foreach ($ids as $i => $id) {
                        $stmt->bindValue($i + 1, $id, $this->getPdoType($id));
                    }
                    $stmt->execute();
                    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    $relatedMap = [];
                    if ($rel->relatedModel) {
                        foreach ($results as $result) {
                            $relatedModel = new $rel->relatedModel();
                            $relatedModel->fromArray($result);
                            $relatedMap[
                                $result[$rel->foreignKey]
                            ][] = $relatedModel;
                        }
                    }

                    foreach ($models as $model) {
                        $model->setRelation(
                            $relation,
                            $relatedMap[$model->getId()] ?? []
                        );
                    }
                    break;

                case "manyToMany":
                    if (!$rel->pivotTable) {
                        throw new CrudException(
                            "Table pivot non définie pour la relation many-to-many"
                        );
                    }
                    $sql =
                        "SELECT r.*, p.{$rel->pivotForeignKey} as _pivot_foreign_key
                            FROM {$rel->relatedTable} r
                            INNER JOIN {$rel->pivotTable} p ON r.{$rel->localKey} = p.{$rel->pivotRelatedKey}
                            WHERE p.{$rel->pivotForeignKey} IN (" .
                        implode(",", array_fill(0, count($ids), "?")) .
                        ")";
                    $stmt = $this->pdo->prepare($sql);
                    foreach ($ids as $i => $id) {
                        $stmt->bindValue($i + 1, $id, $this->getPdoType($id));
                    }
                    $stmt->execute();
                    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    $relatedMap = [];
                    if ($rel->relatedModel) {
                        foreach ($results as $result) {
                            $relatedModel = new $rel->relatedModel();
                            $relatedModel->fromArray($result);
                            $relatedMap[
                                $result["_pivot_foreign_key"]
                            ][] = $relatedModel;
                        }
                    }

                    foreach ($models as $model) {
                        $model->setRelation(
                            $relation,
                            $relatedMap[$model->getId()] ?? []
                        );
                    }
                    break;
            }
        }

        return $models;
    }

    /**
     * Crée les relations pour une entité.
     * @param int|string $id ID de l'entité.
     * @param array $relations Relations à créer.
     * @throws CrudException
     */
    protected function createRelations(int|string $id, array $relations): void
    {
        foreach ($relations as $relation => $data) {
            if (!isset($this->relations[$relation])) {
                throw new CrudException("Relation '$relation' non définie");
            }

            $this->attach($id, $relation, $data);
        }
    }

    /**
     * Met à jour les relations pour une entité.
     * @param int|string $id ID de l'entité.
     * @param array $relations Relations à mettre à jour.
     * @throws CrudException
     * @throws Exception
     */
    protected function updateRelations(int|string $id, array $relations): void
    {
        foreach ($relations as $relation => $data) {
            if (!isset($this->relations[$relation])) {
                throw new CrudException("Relation '$relation' non définie");
            }

            $this->sync($id, $relation, $data);
        }
    }

    /**
     * Construit les conditions WHERE pour une requête.
     * @param array $criteria Critères de recherche.
     * @param array &$params Paramètres de la requête.
     * @param string $operator Opérateur logique.
     * @return array Les conditions WHERE.
     */
    protected function buildWhereConditions(
        array $criteria,
        array &$params,
        string $operator = "AND"
    ): array {
        $conditions = [];
        $i = 0;

        foreach ($criteria as $column => $value) {
            // Gestion de la recherche FULLTEXT
            if (str_starts_with($column, 'fulltext:')) {
                $columns = substr($column, 9); // Récupère les colonnes après 'fulltext:'
                $param = ":where_fulltext_" . $i++;
                $conditions[] = "MATCH($columns) AGAINST($param IN BOOLEAN MODE)";
                $params[$param] = $value;
                continue;
            }

            if (!$this->isValidColumn($column)) {
                continue;
            }

            $param = ":where_" . $i++;
            $conditions[] = "$column = $param";
            $params[$param] = $value;
        }

        return $conditions;
    }

    /**
     * Insère des données dans une table.
     * @param string $table Nom de la table.
     * @param array $data Données à insérer.
     * @return bool Succès de l'insertion.
     */
    protected function insertIntoTable(string $table, array $data): bool
    {
        $columns = array_keys($data);
        $placeholders = array_map(fn($col) => ":$col", $columns);
        $sql =
            "INSERT INTO $table (" .
            implode(", ", $columns) .
            ") VALUES (" .
            implode(", ", $placeholders) .
            ")";

        $stmt = $this->pdo->prepare($sql);
        foreach ($data as $column => $value) {
            $stmt->bindValue(":$column", $value, $this->getPdoType($value));
        }

        return $stmt->execute();
    }

    /**
     * Définit les relations du modèle.
     */
    abstract protected function defineRelations(): void;

    /**
     * Ajoute une relation au modèle.
     * @param string $name Nom de la relation.
     * @param Relation $relation Relation à ajouter.
     */
    protected function addRelation(string $name, Relation $relation): void
    {
        $this->relations[$name] = $relation;
    }

    /**
     * Détermine le type PDO pour une valeur.
     * @param mixed $value Valeur à typer.
     * @return int Type PDO.
     */
    protected function getPdoType(mixed $value): int
    {
        return match (true) {
            is_int($value) => PDO::PARAM_INT,
            is_bool($value) => PDO::PARAM_BOOL,
            is_null($value) => PDO::PARAM_NULL,
            default => PDO::PARAM_STR,
        };
    }

    /**
     * Vérifie si le modèle utilise le soft delete.
     * @return bool True si le modèle utilise le soft delete.
     */
    protected function hasSoftDelete(): bool
    {
        $model = new $this->modelClass();
        return $model->hasSoftDelete();
    }

    /**
     * Vérifie si une colonne est valide.
     * @param string $column Nom de la colonne.
     * @return bool True si la colonne est valide.
     */
    protected function isValidColumn(string $column): bool
    {
        $model = new $this->modelClass();
        return in_array($column, $model->getAllowedColumns());
    }

    /**
     * Filtre les colonnes autorisées.
     * @param array $data Données à filtrer.
     * @return array Données filtrées.
     */
    protected function filterAllowedColumns(array $data): array
    {
        $model = new $this->modelClass();
        return array_intersect_key(
            $data,
            array_flip($model->getAllowedColumns())
        );
    }

    /**
     * Exécute une transaction.
     * @param callable $callback Fonction à exécuter dans la transaction.
     * @return mixed Résultat de la fonction.
     * @throws Exception
     */
    public function transaction(callable $callback): mixed
    {
        $shouldCommit = !$this->pdo->inTransaction();
        try {
            if ($shouldCommit) {
                $this->pdo->beginTransaction();
            }
            $result = $callback();
            if ($shouldCommit) {
                $this->pdo->commit();
            }
            return $result;
        } catch (Exception $e) {
            if ($shouldCommit) {
                $this->pdo->rollBack();
            }
            error_log("[CRUD ERROR] " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Retourne les colonnes autorisées pour ce modèle.
     */
    protected function getAllowedColumns(): array
    {
        $model = new $this->modelClass();
        return $model->getAllowedColumns();
    }

    /**
     * Valide les données avant insertion/mise à jour.
     */
    protected function validate(array $data): void
    {
        $model = new $this->modelClass();
        $model->validate($data);
    }

    /**
     * Hook exécuté avant la création.
     * @param array $data Données à insérer.
     * @return array Données modifiées.
     */
    protected function beforeCreate(array $data): array
    {
        return $data;
    }

    /**
     * Hook exécuté après la création.
     * @param int|string $id ID de l'entité créée.
     * @param array $data Données insérées.
     */
    protected function afterCreate(int|string $id, array $data): void {}

    /**
     * Hook exécuté avant la mise à jour.
     * @param int|string $id ID de l'entité à mettre à jour.
     * @param array $data Données à mettre à jour.
     * @return array Données modifiées.
     */
    protected function beforeUpdate(int|string $id, array $data): array
    {
        return $data;
    }

    /**
     * Hook exécuté après la mise à jour.
     * @param int|string $id ID de l'entité mise à jour.
     * @param array $data Données mises à jour.
     */
    protected function afterUpdate(int|string $id, array $data): void {}

    /**
     * Compte le nombre total d'entités selon des critères.
     * @param array $criteria Critères de recherche
     * @param string $operator Opérateur logique (AND ou OR)
     * @param bool $includeSoftDeleted Inclure les entités supprimées
     * @param array $joins Jointures supplémentaires
     * @return int Nombre total d'entités
     */
    public function count(
        array $criteria = [],
        string $operator = "AND",
        bool $includeSoftDeleted = false,
        array $joins = []
    ): int {
        $params = [];
        $sql = "SELECT COUNT(DISTINCT {$this->table}.{$this->primaryKey}) as total FROM {$this->table}";

        // Ajout des jointures
        foreach ($joins as $join) {
            $sql .= " $join";
        }

        // Construction des conditions WHERE
        $whereConditions = $this->buildWhereConditions(
            $criteria,
            $params,
            $operator
        );
        if (!empty($whereConditions)) {
            $sql .= " WHERE " . implode(" $operator ", $whereConditions);
        }

        // Gestion du soft delete
        if ($this->hasSoftDelete() && !$includeSoftDeleted) {
            $sql .= empty($whereConditions) ? " WHERE " : " AND ";
            $sql .= "deleted_at IS NULL";
        }

        $stmt = $this->pdo->prepare($sql);
        foreach ($params as $param => $value) {
            $stmt->bindValue($param, $value, $this->getPdoType($value));
        }
        $stmt->execute();

        return (int) $stmt->fetch(PDO::FETCH_ASSOC)["total"];
    }

    /**
     * Récupère une page d'entités avec le nombre total d'éléments.
     * @param int $page Numéro de la page (commence à 1)
     * @param int $perPage Nombre d'éléments par page
     * @param ?string $orderBy Colonne par laquelle trier
     * @param string $orderDirection Direction du tri (ASC ou DESC)
     * @param array $criteria Critères de recherche
     * @param string $operator Opérateur logique (AND ou OR)
     * @param bool $includeSoftDeleted Inclure les entités supprimées
     * @param array $with Relations à charger
     * @param array $joins Jointures supplémentaires
     * @return array{data: BaseModel[], total: int, last_page: int, current_page: int, per_page: int} Résultats paginés
     * @throws CrudException
     */
    public function paginate(
        int $page = 1,
        int $perPage = 10,
        ?string $orderBy = null,
        string $orderDirection = "ASC",
        array $criteria = [],
        string $operator = "AND",
        bool $includeSoftDeleted = false,
        array $with = [],
        array $joins = []
    ): array {
        // Calcul de l'offset
        $offset = ($page - 1) * $perPage;

        // Récupération des données
        $data = $this->findBy(
            $criteria,
            $operator,
            $includeSoftDeleted,
            $with,
            $joins
        );

        // Récupération du total
        $total = $this->count(
            $criteria,
            $operator,
            $includeSoftDeleted,
            $joins
        );

        // Calcul de la dernière page
        $lastPage = (int) ceil($total / $perPage);

        return [
            "data" => $data,
            "total" => $total,
            "last_page" => $lastPage,
            "current_page" => $page,
            "per_page" => $perPage,
        ];
    }
}
