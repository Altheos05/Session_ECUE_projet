<?php
global $router;

use App\Controllers\AuthController;
use App\Controllers\UserController;
use App\Controllers\HealthController;

use App\Middleware\AdminMiddleware;
use App\Middleware\AuthMiddleware;
use App\Middleware\RateLimitMiddleware;

$router->post('/api/create-admin-user', [UserController::class, 'createAdminUser']);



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
$router->post('/api/users', [UserController::class, 'store'], [AuthMiddleware::class, AdminMiddleware::class]);
$router->put('/api/users/{id}', [UserController::class, 'update'], [AuthMiddleware::class, AdminMiddleware::class]);
$router->delete('/api/users/{id}', [UserController::class, 'destroy'], [AuthMiddleware::class, AdminMiddleware::class]);
$router->put('/api/users/{id}/password', [UserController::class, 'changePassword'], [AuthMiddleware::class, AdminMiddleware::class]);

// --- Projets ---
$router->get('/api/projets', [ProjetController::class, 'index']);
$router->get('/api/projets/{id}', [ProjetController::class, 'show']);
$router->post('/api/projets', [ProjetController::class, 'store'], [AuthMiddleware::class]);
$router->put('/api/projets/{id}', [ProjetController::class, 'update'], [AuthMiddleware::class]);
$router->delete('/api/projets/{id}', [ProjetController::class, 'destroy'], [AuthMiddleware::class, AdminMiddleware::class]);
