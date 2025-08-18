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

use App\Core\AuthManager;
use App\Core\Response;

use App\Middlewares\AdminMiddleware;
use App\Middlewares\AuthMiddleware;
use App\Middlewares\EditorMiddleware;
use App\Middlewares\EvaluatorMiddleware;

$router->post('/api/create-admin-user', [UserController::class, 'createAdminUser']);

// --- Authentification ---
$router->post('/api/login', [AuthController::class, 'login']);
$router->post('/api/register', [AuthController::class, 'register']);
$router->post('/api/logout', [AuthController::class, 'logout'], [AuthMiddleware::class]);
$router->get('/api/me', [AuthController::class, 'me'], [AuthMiddleware::class]);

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
$router->delete('/api/articles/{id}', [ArticleController::class, 'destroy'], [AuthMiddleware::class, AdminMiddleware::class]);

// Workflow éditorial
$router->put('/api/articles/{id}/status', [ArticleController::class, 'changeStatus'], [AuthMiddleware::class, EditorMiddleware::class]);
$router->post('/api/articles/{id}/publish', [ArticleController::class, 'publish'], [AuthMiddleware::class, EditorMiddleware::class]);

// Gestion des domaines pour un article
$router->post('/api/articles/{id}/domaines/{domaineId}', [ArticleController::class, 'addDomaine'], [AuthMiddleware::class, EditorMiddleware::class]);
$router->delete('/api/articles/{id}/domaines/{domaineId}', [ArticleController::class, 'removeDomaine'], [AuthMiddleware::class, EditorMiddleware::class]);

$router->get('/api/articles/for-evaluator/{id}', [ArticleController::class, 'getArticlesForEvaluator'], [AuthMiddleware::class, EvaluatorMiddleware::class]);

// --- Évaluations ---
$router->get('/api/articles/{articleId}/evaluations', [EvaluationController::class, 'index'], [AuthMiddleware::class, EditorMiddleware::class]);
$router->post('/api/articles/{articleId}/evaluations', [EvaluationController::class, 'store'], [AuthMiddleware::class, EvaluatorMiddleware::class]);
$router->get('/api/evaluations/{id}', [EvaluationController::class, 'show'], [AuthMiddleware::class, AdminMiddleware::class]);

// --- Volumes (gestion par les éditeurs) ---
$router->get('/api/volumes', [VolumeController::class, 'index']);
$router->get('/api/volumes/{id}', [VolumeController::class, 'show']);
$router->post('/api/volumes', [VolumeController::class, 'store'], [AuthMiddleware::class, EditorMiddleware::class]);
$router->put('/api/volumes/{id}', [VolumeController::class, 'update'], [AuthMiddleware::class, EditorMiddleware::class]);
$router->delete('/api/volumes/{id}', [VolumeController::class, 'destroy'], [AuthMiddleware::class, AdminMiddleware::class]);
$router->get('/api/volumes/{id}/image', [VolumeController::class, 'serveImage']); // Route pour servir l'image

// --- Domaines (gestion par les éditeurs) ---
$router->get('/api/domaines', [DomaineController::class, 'index']);
$router->get('/api/domaines/{id}', [DomaineController::class, 'show']);
$router->post('/api/domaines', [DomaineController::class, 'store'], [AuthMiddleware::class, EditorMiddleware::class]);
$router->put('/api/domaines/{id}', [DomaineController::class, 'update'], [AuthMiddleware::class, EditorMiddleware::class]);
$router->delete('/api/domaines/{id}', [DomaineController::class, 'destroy'], [AuthMiddleware::class, AdminMiddleware::class]);

// --- Logs (Admin seulement) ---
$router->get('/api/logs', [LogController::class, 'index'], [AuthMiddleware::class, AdminMiddleware::class]);

// --- Annotations (discussion sur un article) ---
// Un évaluateur ou un éditeur peut créer une annotation sur un article
$router->post('/api/articles/{articleId}/annotations', [AnnotationController::class, 'store'], [
    AuthMiddleware::class,
    function() { // Middleware personnalisé pour vérifier le rôle
        if (!AuthManager::is('evaluateur') && !AuthManager::is('editeur')) {
            Response::error('Accès non autorisé. Seuls les évaluateeurs et éditeurs peuvent commenter.', [], 403);
            return false; // Bloque la requête
        }
        return true; // Autorise sinon
    }
]);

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

// --- Messagerie Interne ---
$router->get('/api/articles/{articleId}/messages', [MessagerieInterneController::class, 'getConversation'], [AuthMiddleware::class]);
$router->post('/api/articles/{articleId}/messages', [MessagerieInterneController::class, 'sendMessage'], [AuthMiddleware::class]);
$router->put('/api/messages/{messageId}/read', [MessagerieInterneController::class, 'markAsRead'], [AuthMiddleware::class]);
