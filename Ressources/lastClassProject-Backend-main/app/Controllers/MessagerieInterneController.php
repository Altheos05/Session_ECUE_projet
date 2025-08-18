<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Request;
use App\Core\CrudException;
use App\Services\MessagerieInterneService;
use App\Services\ArticleService;
use App\Models\MessagerieInterneModel;
use App\Core\AuthManager;

class MessagerieInterneController extends BaseController
{
    public function __construct(
        private readonly MessagerieInterneService $service,
        private readonly ArticleService $articleService
    ) {}

    public function getConversation(int $articleId): void
    {
        try {
            $userId = AuthManager::id();
            $article = $this->articleService->read($articleId);
            if (!$article) {
                $this->jsonError('Article introuvable', [], 404);
                return;
            }

            // Seuls l'auteur, l'éditeur et les évaluateurs assignés peuvent voir la conversation.
            // (Logique de permission simplifiée ici)
            $isAllowed = $article->auteur_id === $userId || AuthManager::is('editeur') || AuthManager::is('evaluateur');
            if (!$isAllowed) {
                $this->jsonError('Accès non autorisé à cette conversation.', [], 403);
                return;
            }

            $messages = $this->service->getConversation($userId, $articleId, ['expediteur', 'destinataire']);

            // Anonymisation
            $messagesData = array_map(function($message) use ($userId) {
                $data = $message->toArray();
                $expediteur = $message->getRelation('expediteur');
                $destinataire = $message->getRelation('destinataire');

                if ($expediteur && $expediteur->id !== $userId && $expediteur->role !== 'editeur') {
                    $data['expediteur_nom'] = 'Utilisateur Anonyme';
                    unset($data['expediteur_id']);
                } else if ($expediteur) {
                    $data['expediteur_nom'] = $expediteur->nom;
                }

                if ($destinataire && $destinataire->id !== $userId && $destinataire->role !== 'editeur') {
                    $data['destinataire_nom'] = 'Utilisateur Anonyme';
                    unset($data['destinataire_id']);
                } else if ($destinataire) {
                    $data['destinataire_nom'] = $destinataire->nom;
                }

                return $data;
            }, $messages);

            $this->jsonSuccess('Conversation récupérée', ['messages' => $messagesData]);

        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function sendMessage(int $articleId): void
    {
        try {
            $data = Request::json();
            $expediteurId = AuthManager::id();

            if (empty($data['destinataire_id']) || empty($data['message'])) {
                $this->jsonError('Destinataire et message requis.', [], 400);
                return;
            }

            $message = new MessagerieInterneModel();
            $message->fromArray([
                'article_id' => $articleId,
                'expediteur_id' => $expediteurId,
                'destinataire_id' => (int)$data['destinataire_id'],
                'message' => $data['message'],
            ]);

            $createdMessage = $this->service->create($message);
            $this->jsonSuccess('Message envoyé', ['message' => $createdMessage->toArray()], 201);

        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    public function markAsRead(int $messageId): void
    {
        try {
            $userId = AuthManager::id();
            if ($this->service->markAsRead($messageId, $userId)) {
                $this->jsonSuccess('Message marqué comme lu.');
            } else {
                $this->jsonError('Impossible de marquer le message comme lu.', [], 400);
            }
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }
}
