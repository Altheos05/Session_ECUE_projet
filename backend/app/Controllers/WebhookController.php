<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Request;
use App\Core\AuthManager;
use App\Core\CrudException;
use App\Services\WebhookService;

class WebhookController extends BaseController
{
    public function __construct(private readonly WebhookService $webhookService) {}

    public function index(): void
    {
        try {
            $user = AuthManager::getAuthenticatedUser();
            
            if (!$user || $user['role'] !== 'administrateur') {
                $this->jsonError('Permission refusée', [], 403);
                return;
            }

            $webhooks = $this->webhookService->getAll();
            $this->jsonSuccess('Webhooks récupérés', ['data' => $webhooks]);

        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 500);
        }
    }

    public function store(): void
    {
        try {
            $data = Request::json();
            $user = AuthManager::getAuthenticatedUser();
            
            if (!$user || $user['role'] !== 'administrateur') {
                $this->jsonError('Permission refusée', [], 403);
                return;
            }

            $validationErrors = $this->validateWebhookData($data);
            if (!empty($validationErrors)) {
                $this->jsonError('Données invalides', $validationErrors, 422);
                return;
            }

            $webhook = $this->webhookService->create([
                'event' => $data['event'],
                'callback_url' => $data['callback_url'],
                'secret' => $data['secret'] ?? null,
                'active' => $data['active'] ?? true,
                'created_by' => $user['id']
            ]);

            $this->jsonSuccess('Webhook créé avec succès', ['data' => $webhook], 201);

        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function update(int $id): void
    {
        try {
            $data = Request::json();
            $user = AuthManager::getAuthenticatedUser();
            
            if (!$user || $user['role'] !== 'administrateur') {
                $this->jsonError('Permission refusée', [], 403);
                return;
            }

            $webhook = $this->webhookService->findById($id);
            if (!$webhook) {
                $this->jsonError('Webhook non trouvé', [], 404);
                return;
            }

            $updatedWebhook = $this->webhookService->update($id, $data);
            $this->jsonSuccess('Webhook mis à jour', ['data' => $updatedWebhook]);

        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function destroy(int $id): void
    {
        try {
            $user = AuthManager::getAuthenticatedUser();
            
            if (!$user || $user['role'] !== 'administrateur') {
                $this->jsonError('Permission refusée', [], 403);
                return;
            }

            $this->webhookService->delete($id);
            $this->jsonSuccess('Webhook supprimé', [], 204);

        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 500);
        }
    }

    private function validateWebhookData(array $data): array
    {
        $errors = [];
        $allowedEvents = [
            'project.created',
            'project.validated',
            'project.rejected',
            'user.registered',
            'vote.cast',
            'comment.created'
        ];

        if (empty($data['event']) || !in_array($data['event'], $allowedEvents)) {
            $errors['event'] = 'Événement invalide. Valeurs autorisées: ' . implode(', ', $allowedEvents);
        }

        if (empty($data['callback_url']) || !filter_var($data['callback_url'], FILTER_VALIDATE_URL)) {
            $errors['callback_url'] = 'URL de callback invalide';
        }

        return $errors;
    }
}
