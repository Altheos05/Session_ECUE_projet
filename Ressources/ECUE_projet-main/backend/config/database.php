<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/env.php';

// Ne pas exécuter la logique web (CORS, en-têtes) en mode CLI
if (php_sapi_name() !== 'cli') {
    header('Content-Type: application/json');

    // Configuration CORS pour l'API
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    // Autoriser dynamiquement les origines localhost pour le développement
    if (preg_match('/^http:\/\/localhost(:[0-9]+)?$/', $origin)) {
        header('Access-Control-Allow-Origin: ' . $origin);
    } else {
        // Pour la production ou d'autres environnements, vous pouvez garder une liste blanche
        $allowedOrigins = ['http://192.168.117.1:3000']; // Exemple d'IP locale
        
        if (in_array($origin, $allowedOrigins)) {
            header('Access-Control-Allow-Origin: ' . $origin);
        }
    }

    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
    header('Access-Control-Allow-Credentials: true');

    // Pour les requêtes OPTIONS (preflight)
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
}

/**
 * Établit une connexion à la base de données en utilisant un pattern Singleton.
 * Supporte MySQL et PostgreSQL automatiquement.
 * @return PDO L'instance de l'objet PDO.
 */
function getPDO() {
    static $pdo = null;

    if ($pdo === null) {
        // Charger les variables d'environnement une seule fois
        if (!getenv('DB_HOST') && !getenv('DATABASE_URL')) {
            require_once __DIR__ . '/../vendor/autoload.php';
            try {
                $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
                $dotenv->load();
            } catch (\Dotenv\Exception\InvalidPathException $e) {
                // Le fichier .env n'est pas obligatoire, les variables peuvent être définies par le serveur
            }
        }

        try {
            // Détection automatique du type de base de données
            if (getenv('DATABASE_URL')) {
                // PostgreSQL sur Render (DATABASE_URL est fourni)
                $db_url = parse_url(getenv('DATABASE_URL'));
                $db_host = $db_url['host'];
                $db_port = $db_url['port'] ?? 5432;
                $db_name = ltrim($db_url['path'], '/');
                $db_user = $db_url['user'];
                $db_pass = $db_url['pass'];
                
                $dsn = "pgsql:host={$db_host};port={$db_port};dbname={$db_name}";
                $options = [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ];
                
            } else {
                // MySQL (configuration classique)
                $db_host = getenv('DB_HOST') ?: '127.0.0.1';
                $db_port = getenv('DB_PORT') ?: '3306';
                $db_name = getenv('DB_NAME') ?: 'ecue_projet';
                $db_user = getenv('DB_USER') ?: 'root';
                $db_pass = getenv('DB_PASS') ?: '';
                
                $dsn = "mysql:host={$db_host};port={$db_port};dbname={$db_name};charset=utf8mb4";
                $options = [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ];
            }
            
            $pdo = new PDO($dsn, $db_user, $db_pass, $options);
            
        } catch (PDOException $e) {
            // En production, il serait préférable de logger cette erreur plutôt que de la laisser silencieuse.
            // Pour l'instant, on empêche l'exposition de détails de connexion sensibles.
            http_response_code(503); // Service Unavailable
            echo json_encode(['error' => 'Service de base de données indisponible.']);
            exit();
        } 
    }

    return $pdo;
}

/**
 * Détecte le type de base de données utilisé
 * @return string 'mysql' ou 'postgresql'
 */
function getDatabaseType() {
    return getenv('DATABASE_URL') ? 'postgresql' : 'mysql';
}

/**
 * Adapte une requête SQL selon le type de base de données
 * @param string $query La requête SQL
 * @return string La requête adaptée
 */
function adaptQuery($query) {
    if (getDatabaseType() === 'postgresql') {
        // Remplacer les syntaxes spécifiques MySQL par PostgreSQL
        $query = str_replace('AUTO_INCREMENT', 'SERIAL', $query);
        $query = str_replace('TINYINT(1)', 'BOOLEAN', $query);
        $query = str_replace('DATETIME', 'TIMESTAMP', $query);
        // Pour LIMIT avec OFFSET
        $query = preg_replace('/LIMIT\s+(\d+),\s*(\d+)/', 'LIMIT $2 OFFSET $1', $query);
    }
    return $query;
}
