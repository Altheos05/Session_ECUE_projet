<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\BaseCrudService;
use App\Models\MessagerieInterneModel;
use PDO;

class MessagerieInterneService extends BaseCrudService
{
    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo, 'messagerie_interne', MessagerieInterneModel::class);
    }

    protected function defineRelations(): void
    {
        // Les relations sont définies dans le modèle, pas de logique supplémentaire ici.
    }

    /**
     * Récupère tous les messages d'une conversation pour un utilisateur et un article donnés.
     * @param int $userId L'ID de l'utilisateur qui consulte la conversation.
     * @param int $articleId L'ID de l'article concerné.
     * @param array $with Les relations à charger avec les messages (ex: ['expediteur', 'destinataire']).
     * @return MessagerieInterneModel[] Un tableau de modèles de message.
     */
    public function getConversation(int $userId, int $articleId, array $with = []): array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE article_id = :article_id
                AND (expediteur_id = :user_id OR destinataire_id = :user_id)
                ORDER BY created_at ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':article_id', $articleId, PDO::PARAM_INT);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $models = array_map(function ($result) {
            $model = new $this->modelClass();
            $model->fromArray($result);
            return $model;
        }, $results);

        if (!empty($with)) {
            $models = $this->loadRelationsForCollection($models, $with);
        }

        return $models;
    }

    public function markAsRead(int $messageId, int $userId): bool
    {
        // On vérifie que l'utilisateur est bien le destinataire du message
        /** @var MessagerieInterneModel|null $message */
        $message = $this->read($messageId);
        if (!$message || $message->destinataire_id !== $userId) {
            return false;
        }

        $sql = "UPDATE {$this->table} SET lu_at = NOW() WHERE id = :id AND lu_at IS NULL";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $messageId, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
