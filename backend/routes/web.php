<?php
global $router;

use App\Controllers\AnnotationController;
use App\Controllers\ArticleController;
use App\Controllers\AuthController;
use App\Controllers\ContenuSiteController;
use App\Controllers\DomaineController;
use App\Controllers\EvaluationController;
use App\Controllers\LogController;
use App\Controllers\MessagerieInterneController;
use App\Controllers\UserController;
use App\Controllers\VolumeController;
use App\Controllers\VoteController;
use App\Controllers\ProjetController;
use App\Controllers\HealthController;
use App\Controllers\WebhookController;

use App\Core\AuthManager;
use App\Core\Response;

use App\Middlewares\AdminMiddleware;
use App\Middlewares\AuthMiddleware;
use App\Middleware\RateLimitMiddleware;
use App\Middleware\ScopeMiddleware;

$router->post('/api/create-admin-user', [UserController::class, 'createAdminUser']);

// --- Health & Monitoring ---
$router->get('/health', [HealthController::class, 'health']);
$router->get('/metrics', [HealthController::class, 'metrics']);

// --- Authentification OAuth2.0 ---
$router->post('/api/v2/auth/token', [AuthController::class, 'login'], [RateLimitMiddleware::class]);
$router->post('/api/v2/auth/refresh', [AuthController::class, 'refreshToken'], [RateLimitMiddleware::class]);
$router->post('/api/v2/auth/register', [AuthController::class, 'register'], [RateLimitMiddleware::class]);
$router->post('/api/v2/auth/logout', [AuthController::class, 'logout'], [AuthMiddleware::class]);
$router->get('/api/v2/auth/me', [AuthController::class, 'me'], [AuthMiddleware::class]);

// --- Utilisateurs ---
$router->get('/api/users', [UserController::class, 'index'], [AuthMiddleware::class, AdminMiddleware::class]);
$router->get('/api/users/{id}', [UserController::class, 'show'], [AuthMiddleware::class, AdminMiddleware::class]);
$router->put('/api/users/{id}/role', [UserController::class, 'updateRole'], [AuthMiddleware::class, AdminMiddleware::class]);

// --- Articles ---
$router->get('/api/articles', [ArticleController::class, 'index']);
$router->get('/api/articles/search', [ArticleController::class, 'search']);
$router->get('/api/articles/{id}', [ArticleController::class, 'show']);
$router->post('/api/articles', [ArticleController::class, 'store'], [AuthMiddleware::class]); // Auteur
$router->put('/api/articles/{id}', [ArticleController::class, 'update'], [AuthMiddleware::class]); // Auteur ou Editeur
$router->delete('/api/projets/{id}', [ProjetController::class, 'destroy'], [AuthMiddleware::class, AdminMiddleware::class]);

// --- Projets (Budget Participatif) ---
$router->get('/api/v2/projects', [ProjetController::class, 'index'], [RateLimitMiddleware::class]);
$router->get('/api/v2/projects/{id}', [ProjetController::class, 'show'], [RateLimitMiddleware::class]);
$router->post('/api/v2/projects', [ProjetController::class, 'store'], [AuthMiddleware::class, new ScopeMiddleware('projects:write'), RateLimitMiddleware::class]);
$router->put('/api/v2/projects/{id}', [ProjetController::class, 'update'], [AuthMiddleware::class, new ScopeMiddleware('projects:write'), RateLimitMiddleware::class]);
$router->delete('/api/v2/projects/{id}', [ProjetController::class, 'destroy'], [AuthMiddleware::class, AdminMiddleware::class]);

// --- Validation des Projets ---
$router->post('/api/v2/projects/{id}/validations', [ProjetController::class, 'createValidation'], [AuthMiddleware::class, new ScopeMiddleware('projects:validate'), RateLimitMiddleware::class]);

// --- Votes ---
$router->get('/api/v2/votes', [VoteController::class, 'index'], [RateLimitMiddleware::class]);
$router->post('/api/v2/projects/{id}/vote', [VoteController::class, 'store'], [AuthMiddleware::class, new ScopeMiddleware('votes:write'), RateLimitMiddleware::class]);
$router->delete('/api/v2/projects/{id}/vote', [VoteController::class, 'destroy'], [AuthMiddleware::class, new ScopeMiddleware('votes:write')]);

// Workflow éditorial
$router->put('/api/articles/{id}/status', [ArticleController::class, 'changeStatus'], [AuthMiddleware::class, function() { return AuthManager::is('editeur'); }]);
$router->post('/api/articles/{id}/publish', [ArticleController::class, 'publish'], [AuthMiddleware::class, function() { return AuthManager::is('editeur'); }]);

// Gestion des domaines pour un article
$router->post('/api/articles/{id}/domaines/{domaineId}', [ArticleController::class, 'addDomaine'], [AuthMiddleware::class, function() { return AuthManager::is('editeur'); }]);
$router->delete('/api/articles/{id}/domaines/{domaineId}', [ArticleController::class, 'removeDomaine'], [AuthMiddleware::class, function() { return AuthManager::is('editeur'); }]);

$router->get('/api/articles/for-evaluator/{id}', [ArticleController::class, 'getArticlesForEvaluator'], [AuthMiddleware::class, function() { return AuthManager::is('evaluateur'); }]);

// --- Évaluations ---
$router->get('/api/articles/{articleId}/evaluations', [EvaluationController::class, 'index'], [AuthMiddleware::class, function() { return AuthManager::is('editeur'); }]);
$router->post('/api/articles/{articleId}/evaluations', [EvaluationController::class, 'store'], [AuthMiddleware::class, function() { return AuthManager::is('evaluateur'); }]);
$router->get('/api/evaluations/{id}', [EvaluationController::class, 'show'], [AuthMiddleware::class, AdminMiddleware::class]);

// --- Volumes (gestion par les éditeurs) ---
$router->get('/api/volumes', [VolumeController::class, 'index']);
$router->get('/api/volumes/{id}', [VolumeController::class, 'show']);
$router->post('/api/volumes', [VolumeController::class, 'store'], [AuthMiddleware::class, function() { return AuthManager::is('editeur'); }]);
$router->put('/api/volumes/{id}', [VolumeController::class, 'update'], [AuthMiddleware::class, function() { return AuthManager::is('editeur'); }]);
$router->delete('/api/volumes/{id}', [VolumeController::class, 'destroy'], [AuthMiddleware::class, AdminMiddleware::class]);
$router->get('/api/volumes/{id}/image', [VolumeController::class, 'serveImage']); // Route pour servir l'image

// --- Domaines (gestion par les éditeurs) ---
$router->get('/api/domaines', [DomaineController::class, 'index']);
$router->get('/api/domaines/{id}', [DomaineController::class, 'show']);
$router->post('/api/domaines', [DomaineController::class, 'store'], [AuthMiddleware::class, function() { return AuthManager::is('editeur'); }]);
$router->put('/api/domaines/{id}', [DomaineController::class, 'update'], [AuthMiddleware::class, function() { return AuthManager::is('editeur'); }]);
$router->delete('/api/domaines/{id}', [DomaineController::class, 'destroy'], [AuthMiddleware::class, AdminMiddleware::class]);

// --- Logs (Admin seulement) ---
$router->get('/api/logs', [LogController::class, 'index'], [AuthMiddleware::class, AdminMiddleware::class]);

// --- Annotations (discussion sur un article) ---
// Un évaluateur ou un éditeur peut créer une annotation sur un article
$router->post('/api/articles/{articleId}/annotations', [AnnotationController::class, 'store'], [AuthMiddleware::class, function() { return AuthManager::is(['evaluateur', 'editeur']); }]);

// L'auteur de l'article, les évaluateurs et les éditeurs peuvent voir les annotations
$router->get('/api/articles/{articleId}/annotations', [AnnotationController::class, 'index'], [AuthMiddleware::class]);

// L'auteur d'une annotation peut la modifier
$router->put('/api/annotations/{id}', [AnnotationController::class, 'update'], [AuthMiddleware::class]);

// L'auteur d'une annotation ou un admin peut la supprimer
$router->delete('/api/annotations/{id}', [AnnotationController::class, 'destroy'], [AuthMiddleware::class]);

// --- Gestion du contenu du site (Admin seulement) ---
$router->get('/api/site-content', [ContenuSiteController::class, 'index'], [AuthMiddleware::class, AdminMiddleware::class]);
$router->get('/api/site-content/{cle}', [ContenuSiteController::class, 'show'], [AuthMiddleware::class, AdminMiddleware::class]);
$router->put('/api/site-content/{cle}', [ContenuSiteController::class, 'update'], [AuthMiddleware::class, AdminMiddleware::class]);

// --- Commentaires avec modération ---
$router->get('/api/v2/projects/{id}/comments', [CommentaireController::class, 'index'], [RateLimitMiddleware::class]);
$router->post('/api/v2/projects/{id}/comments', [CommentaireController::class, 'store'], [AuthMiddleware::class, new ScopeMiddleware('comments:write'), RateLimitMiddleware::class]);
$router->put('/api/v2/comments/{id}', [CommentaireController::class, 'update'], [AuthMiddleware::class, new ScopeMiddleware('comments:write')]);
$router->delete('/api/v2/comments/{id}', [CommentaireController::class, 'destroy'], [AuthMiddleware::class]);
$router->post('/api/v2/comments/{id}/flag', [CommentaireController::class, 'flag'], [AuthMiddleware::class, RateLimitMiddleware::class]);

// --- Webhooks (Admin uniquement) ---
$router->get('/api/v2/webhooks', [WebhookController::class, 'index'], [AuthMiddleware::class, AdminMiddleware::class]);
$router->post('/api/v2/webhooks', [WebhookController::class, 'store'], [AuthMiddleware::class, AdminMiddleware::class]);
$router->put('/api/v2/webhooks/{id}', [WebhookController::class, 'update'], [AuthMiddleware::class, AdminMiddleware::class]);
$router->delete('/api/v2/webhooks/{id}', [WebhookController::class, 'destroy'], [AuthMiddleware::class, AdminMiddleware::class]);

// --- Messagerie Interne (Legacy) ---
$router->get('/api/articles/{articleId}/messages', [MessagerieInterneController::class, 'getConversation'], [AuthMiddleware::class]);
$router->post('/api/articles/{articleId}/messages', [MessagerieInterneController::class, 'sendMessage'], [AuthMiddleware::class]);
$router->put('/api/messages/{messageId}/read', [MessagerieInterneController::class, 'markAsRead'], [AuthMiddleware::class]);
