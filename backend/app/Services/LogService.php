<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\BaseCrudService;
use App\Core\CrudException;
use App\Core\Relation;
use App\Models\LogModel;
use App\Models\UserModel;
use PDO;

class LogService extends BaseCrudService
{
    /**
     * @throws CrudException
     */
    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo, "logs", LogModel::class);
    }

    protected function defineRelations(): void
    {
        $this->addRelation(
            "user",
            new Relation(
                type: Relation::BELONGS_TO,
                relatedTable: "utilisateurs",
                foreignKey: "user_id",
                localKey: "id",
                relatedModel: UserModel::class
            )
        );
    }

    protected function getAllowedColumns(): array
    {
        $model = new LogModel();
        return $model->getAllowedColumns();
    }

    /**
     * @throws CrudException
     */
    protected function validate(array $data): void
    {
        $model = new LogModel();
        $model->validate($data);
    }

    protected function beforeCreate(array $data): array
    {
        if (!isset($data['created_at'])) {
            $data['created_at'] = date('Y-m-d H:i:s');
        }
        return $data;
    }

    protected function beforeUpdate(int|string $id, array $data): array
    {
        // Logs should generally not be updated
        throw new CrudException("Les logs ne peuvent pas être mis à jour via cette méthode.");
    }

    /**
     * Enregistre une nouvelle entrée de log.
     * @param int|null $userId ID de l'utilisateur (peut être null pour les actions système).
     * @param string $action Description de l'action.
     * @param string|null $targetType Type de la cible (ex: 'article', 'user').
     * @param int|null $targetId ID de la cible.
     * @param array $metadata Métadonnées supplémentaires (sera sérialisé en JSON).
     * @return LogModel L'entrée de log créée.
     * @throws CrudException
     */
    public function record(
        ?int $userId,
        string $action,
        ?string $targetType = null,
        ?int $targetId = null,
        array $metadata = []
    ): LogModel {
        $data = [
            'user_id' => $userId,
            'action' => $action,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'metadata' => json_encode($metadata),
        ];

        $logEntry = new LogModel();
        $logEntry->fromArray($data);

        return $this->create($logEntry);
    }

    /**
     * Désactive la suppression logique via l'API pour les logs.
     * Les logs ne devraient pas être supprimés individuellement via une requête CRUD.
     * @throws CrudException
     */
    public function softDelete(int|string $id): bool
    {
        throw new CrudException("Les logs ne peuvent pas être supprimés via cette méthode.");
    }
}
