# Rapport d'Analyse de l'Architecture API Backend

## État Actuel de l'Architecture

### 1. **Structure du Projet**

Le backend utilise actuellement une architecture hybride :

```
backend/
├── api/                    # Anciens endpoints API (legacy)
├── public/index.php        # Point d'entrée principal avec routeur
├── src/                    # Architecture MVC moderne
│   ├── Controllers/
│   ├── Auth/
│   ├── Http/
│   └── Middleware/
├── config/                 # Configuration
├── middleware/             # Middleware legacy
└── cors_headers.php        # Headers CORS centralisés
```

### 2. **Systèmes de Routage**

Il existe **deux systèmes de routage** en parallèle :

#### A. Routeur Moderne (public/index.php)
- Utilise un système de routes centralisé
- Support des patterns avec paramètres (`/demandes/{id}`)
- Architecture RESTful
- Intégration avec les contrôleurs

#### B. Fichiers API Legacy (api/*.php)
- Fichiers PHP individuels pour chaque endpoint
- Gestion manuelle des méthodes HTTP
- Duplication de code pour les headers CORS et l'authentification

### 3. **Gestion des Headers et CORS**

#### Headers CORS actuels :
```php
// cors_headers.php
$allowedOrigins = [
    'http://localhost:3000',
    'http://localhost:5173',
    'http://127.0.0.1:3000',
    'http://127.0.0.1:5173'
];
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, Accept, Origin");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Max-Age: 86400");
```

### 4. **Authentification JWT**

- **JWTManager** : Classe moderne pour la gestion des tokens
- **AuthMiddleware** : Middleware pour vérifier les tokens
- **require_auth()** : Fonction legacy pour la compatibilité

### 5. **Routes Identifiées**

#### Routes dans public/index.php :
- **Auth** : `/auth/register`, `/auth/login`, `/auth/refresh`, `/auth/logout`, `/auth/me`
- **Organismes** : CRUD complet `/organismes`
- **Demandes** : CRUD + status + evaluate
- **Users** : CRUD
- **Stats** : `/stats`, `/stats/demandes`, `/stats/organismes`
- **Notifications** : `/notifications`, `/notifications/{id}/read`

#### Fichiers API Legacy :
- `login.php`, `register.php`, `logout.php`, `refresh_token.php`
- `create_demande.php`, `get_demandes.php`, `update_demande.php`, `delete_demande.php`
- `get_organismes.php`, `create_organisme.php`
- `get_users.php`, `update_user.php`
- Et plusieurs autres...

## Problèmes Identifiés

1. **Duplication de Code** : Même fonctionnalité implémentée dans les deux systèmes
2. **Incohérence des Headers** : Différentes configurations CORS selon les fichiers
3. **Maintenance Difficile** : Deux systèmes à maintenir en parallèle
4. **Sécurité** : Risque d'oubli de protections sur certains endpoints legacy
5. **Performance** : Chargement répété des mêmes dépendances

## Recommandations de Mise à Jour

### 1. **Migration Progressive vers l'Architecture Moderne**

#### Phase 1 : Harmonisation des Headers
```php
// src/Middleware/CorsMiddleware.php
namespace App\Middleware;

class CorsMiddleware
{
    private array $allowedOrigins;
    
    public function __construct()
    {
        $this->allowedOrigins = explode(',', $_ENV['ALLOWED_ORIGINS'] ?? 'http://localhost:3000,http://localhost:5173');
    }
    
    public function handle(): void
    {
        $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
        
        if (in_array($origin, $this->allowedOrigins) || $this->isDevelopmentOrigin($origin)) {
            header("Access-Control-Allow-Origin: $origin");
        }
        
        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS, PATCH");
        header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, Accept, Origin");
        header("Access-Control-Allow-Credentials: true");
        header("Access-Control-Max-Age: 86400");
        header("Content-Type: application/json; charset=UTF-8");
        
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit;
        }
    }
    
    private function isDevelopmentOrigin(string $origin): bool
    {
        return preg_match('/^https?:\/\/(localhost|127\.0\.0\.1)(:[0-9]+)?$/', $origin);
    }
}
```

#### Phase 2 : Créer des Contrôleurs pour les Fonctionnalités Manquantes

```php
// src/Controllers/UserController.php
namespace App\Controllers;

class UserController extends BaseController
{
    public function index()
    {
        $user = $this->requireAuth(['admin']);
        // Logique de get_users.php
    }
    
    public function toggleStatus($params)
    {
        $user = $this->requireAuth(['admin']);
        $userId = $params['id'];
        // Logique de toggle-status.php
    }
}
```

#### Phase 3 : Router API Complet

```php
// Nouvelles routes à ajouter dans public/index.php
$routes = [
    // ... routes existantes ...
    
    // Business Rules
    'GET /business-rules' => ['App\Controllers\BusinessRuleController', 'index'],
    'POST /business-rules/{id}/toggle' => ['App\Controllers\BusinessRuleController', 'toggle'],
    
    // Admin
    'GET /admin/operations-history' => ['App\Controllers\AdminController', 'operationsHistory'],
    'GET /admin/dashboard-stats' => ['App\Controllers\AdminController', 'dashboardStats'],
    
    // Demandes additionnelles
    'GET /demandes/{id}/pdf' => ['App\Controllers\DemandeController', 'generatePdf'],
    'GET /demandes/{id}/attachments' => ['App\Controllers\DemandeController', 'getAttachments'],
    'GET /demandes/{id}/versions' => ['App\Controllers\DemandeController', 'getVersions'],
    
    // Users
    'POST /users/{id}/toggle-status' => ['App\Controllers\UserController', 'toggleStatus'],
    'GET /users/check' => ['App\Controllers\UserController', 'checkEmail'],
];
```

### 2. **Standardisation des Réponses API**

```php
// src/Http/ApiResponse.php
namespace App\Http;

class ApiResponse
{
    public static function success($data = null, int $status = 200): void
    {
        http_response_code($status);
        echo json_encode([
            'success' => true,
            'data' => $data,
            'timestamp' => date('c')
        ]);
        exit;
    }
    
    public static function error(string $message, int $status = 400, array $errors = []): void
    {
        http_response_code($status);
        echo json_encode([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
            'timestamp' => date('c')
        ]);
        exit;
    }
    
    public static function paginated(array $data, int $total, int $page, int $perPage): void
    {
        self::success([
            'items' => $data,
            'pagination' => [
                'total' => $total,
                'page' => $page,
                'per_page' => $perPage,
                'total_pages' => ceil($total / $perPage)
            ]
        ]);
    }
}
```

### 3. **Middleware Stack**

```php
// public/index.php - Amélioration du système de middleware
$middlewareStack = [
    'cors' => new CorsMiddleware(),
    'auth' => new AuthMiddleware($jwtManager),
    'rate_limit' => new RateLimitMiddleware($redis),
    'log' => new RequestLoggerMiddleware($logger)
];

// Application des middlewares
foreach ($middlewareStack as $middleware) {
    if (method_exists($middleware, 'handle')) {
        $middleware->handle();
    }
}
```

### 4. **Migration des Endpoints Legacy**

#### Mapping des anciennes routes vers les nouvelles :

| Ancien Endpoint | Nouvelle Route | Contrôleur |
|-----------------|----------------|------------|
| `/api/login.php` | `POST /auth/login` | `AuthController::login` |
| `/api/get_demandes.php` | `GET /demandes` | `DemandeController::index` |
| `/api/create_demande.php` | `POST /demandes` | `DemandeController::store` |
| `/api/get_users.php` | `GET /users` | `UserController::index` |
| `/api/toggle_business_rule.php` | `POST /business-rules/{id}/toggle` | `BusinessRuleController::toggle` |

### 5. **Configuration .htaccess pour la Compatibilité**

```apache
# public/.htaccess
RewriteEngine On

# Redirection des anciennes routes API vers les nouvelles
RewriteRule ^api/login\.php$ /auth/login [R=301,L]
RewriteRule ^api/get_demandes\.php$ /demandes [R=301,L]
RewriteRule ^api/create_demande\.php$ /demandes [R=301,L]

# Route tout vers index.php
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php [QSA,L]
```

### 6. **Tests de Migration**

```php
// tests/MigrationTest.php
class MigrationTest extends TestCase
{
    public function testOldEndpointRedirection()
    {
        $response = $this->get('/api/login.php');
        $this->assertEquals(301, $response->getStatusCode());
        $this->assertEquals('/auth/login', $response->getHeader('Location'));
    }
    
    public function testNewEndpointFunctionality()
    {
        $response = $this->post('/auth/login', [
            'email' => 'test@example.com',
            'password' => 'password'
        ]);
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertArrayHasKey('access_token', $response->json());
    }
}
```

## Plan d'Action

### Phase 1 (Immédiat)
1. ✅ Créer le middleware CORS centralisé
2. ✅ Implémenter ApiResponse pour standardiser les réponses
3. ✅ Documenter toutes les routes existantes

### Phase 2 (Court terme - 1-2 semaines)
1. Migrer les endpoints critiques vers les contrôleurs
2. Ajouter les routes manquantes dans le routeur
3. Implémenter les tests pour les nouvelles routes
4. Mettre en place les redirections 301

### Phase 3 (Moyen terme - 1 mois)
1. Déprécier officiellement les anciens endpoints
2. Notifier le frontend des changements
3. Mettre à jour la documentation API
4. Monitoring des anciens endpoints

### Phase 4 (Long terme - 2-3 mois)
1. Supprimer les fichiers legacy
2. Optimiser les performances
3. Implémenter la mise en cache
4. Audit de sécurité complet

## Conclusion

L'architecture actuelle présente une opportunité d'amélioration significative. La migration vers une architecture moderne unifiée permettra :
- **Meilleure maintenabilité** : Un seul système à maintenir
- **Sécurité renforcée** : Middleware centralisé pour l'authentification
- **Performance améliorée** : Moins de duplication de code
- **Expérience développeur** : Code plus propre et organisé
- **Évolutivité** : Facilité d'ajout de nouvelles fonctionnalités

La migration progressive permet de maintenir la compatibilité tout en modernisant le système.
