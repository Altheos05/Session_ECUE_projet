<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\CrudException;
use PDO;

class WebhookService
{
    public function __construct(
        private readonly PDO $pdo,
        private readonly LogService $logService
    ) {}

    public function getAll(): array
    {
        $sql = "SELECT * FROM webhooks ORDER BY created_at DESC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array
    {
        $sql = "SELECT * FROM webhooks WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function create(array $data): array
    {
        try {
            $sql = "INSERT INTO webhooks (event, callback_url, secret, active, created_by, created_at) 
                    VALUES (:event, :callback_url, :secret, :active, :created_by, NOW())";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                'event' => $data['event'],
                'callback_url' => $data['callback_url'],
                'secret' => $data['secret'],
                'active' => $data['active'] ? 1 : 0,
                'created_by' => $data['created_by']
            ]);

            $webhookId = (int)$this->pdo->lastInsertId();
            
            $this->logService->log('webhook_created', "Webhook créé pour événement: {$data['event']}", [
                'webhook_id' => $webhookId,
                'event' => $data['event']
            ]);

            return $this->findById($webhookId);

        } catch (\Exception $e) {
            throw new CrudException("Erreur lors de la création du webhook: " . $e->getMessage());
        }
    }

    public function update(int $id, array $data): array
    {
        try {
            $updateFields = [];
            $params = ['id' => $id];

            if (isset($data['active'])) {
                $updateFields[] = "active = :active";
                $params['active'] = $data['active'] ? 1 : 0;
            }
            if (isset($data['callback_url'])) {
                $updateFields[] = "callback_url = :callback_url";
                $params['callback_url'] = $data['callback_url'];
            }
            if (isset($data['secret'])) {
                $updateFields[] = "secret = :secret";
                $params['secret'] = $data['secret'];
            }

            if (empty($updateFields)) {
                throw new CrudException("Aucune donnée à mettre à jour");
            }

            $sql = "UPDATE webhooks SET " . implode(", ", $updateFields) . " WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);

            return $this->findById($id);

        } catch (\Exception $e) {
            throw new CrudException("Erreur lors de la mise à jour: " . $e->getMessage());
        }
    }

    public function delete(int $id): void
    {
        try {
            $sql = "DELETE FROM webhooks WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['id' => $id]);

            $this->logService->log('webhook_deleted', "Webhook supprimé: ID $id", [
                'webhook_id' => $id
            ]);

        } catch (\Exception $e) {
            throw new CrudException("Erreur lors de la suppression: " . $e->getMessage());
        }
    }

    public function triggerEvent(string $event, array $data): void
    {
        $sql = "SELECT * FROM webhooks WHERE event = :event AND active = 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['event' => $event]);
        
        $webhooks = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($webhooks as $webhook) {
            $this->sendWebhook($webhook, $data);
        }
    }

    private function sendWebhook(array $webhook, array $data): void
    {
        $payload = [
            'event' => $webhook['event'],
            'timestamp' => date('c'),
            'data' => $data
        ];

        $headers = [
            'Content-Type: application/json',
            'User-Agent: BudgetParticipatif-Webhook/1.0'
        ];

        if ($webhook['secret']) {
            $signature = hash_hmac('sha256', json_encode($payload), $webhook['secret']);
            $headers[] = "X-Webhook-Signature: sha256=$signature";
        }

        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => implode("\r\n", $headers),
                'content' => json_encode($payload),
                'timeout' => 10
            ]
        ]);

        // Envoi asynchrone (non-bloquant)
        $this->sendAsync($webhook['callback_url'], $context, $webhook['id']);
    }

    private function sendAsync(string $url, $context, int $webhookId): void
    {
        // Implémentation simple - en production, utiliser une queue
        try {
            $response = file_get_contents($url, false, $context);
            $this->logWebhookResponse($webhookId, 'success', $response);
        } catch (\Exception $e) {
            $this->logWebhookResponse($webhookId, 'failed', $e->getMessage());
        }
    }

    private function logWebhookResponse(int $webhookId, string $status, string $response): void
    {
        $this->logService->log('webhook_response', "Webhook response: $status", [
            'webhook_id' => $webhookId,
            'status' => $status,
            'response' => substr($response, 0, 500) // Limiter la taille du log
        ]);
    }
}
