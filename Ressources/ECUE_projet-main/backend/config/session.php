<?php

/**
 * Configuration des sessions PHP
 * 
 * Ce fichier centralise toute la configuration des sessions
 * pour garantir la sécurité et la cohérence dans l'application
 */

// Empêcher l'accès direct
if (!defined('SESSION_CONFIG_LOADED')) {
    define('SESSION_CONFIG_LOADED', true);
}

/**
 * Configure les paramètres de session de manière sécurisée
 */
function configureSession() {
    // Ne configurer qu'une seule fois
    static $configured = false;
    if ($configured) {
        return;
    }
    
    // Configuration du nom de session personnalisé
    $sessionName = $_ENV['SESSION_NAME'] ?? 'ECUE_SESSID';
    session_name($sessionName);
    
    // Configuration des paramètres de cookies de session
    $cookieParams = [
        'lifetime' => (int)($_ENV['SESSION_LIFETIME'] ?? 3600), // 1 heure par défaut
        'path' => '/',
        'domain' => $_ENV['SESSION_DOMAIN'] ?? '',
        'secure' => isset($_ENV['APP_ENV']) && $_ENV['APP_ENV'] === 'production', // HTTPS en production
        'httponly' => true, // Protection contre XSS
        'samesite' => 'Lax' // Protection CSRF (Lax pour permettre les redirections OAuth)
    ];
    
    session_set_cookie_params($cookieParams);
    
    // Configuration du stockage des sessions
    ini_set('session.use_cookies', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.use_strict_mode', 1);
    ini_set('session.cookie_httponly', 1);
    
    // Configuration de la sécurité
    ini_set('session.entropy_file', '/dev/urandom');
    ini_set('session.entropy_length', 32);
    ini_set('session.hash_function', 'sha256');
    
    // Configuration du garbage collector
    ini_set('session.gc_probability', 1);
    ini_set('session.gc_divisor', 100);
    ini_set('session.gc_maxlifetime', $cookieParams['lifetime']);
    
    // Définir le path de stockage des sessions si spécifié
    if (isset($_ENV['SESSION_SAVE_PATH'])) {
        session_save_path($_ENV['SESSION_SAVE_PATH']);
    }
    
    // Pour Render/Production : utiliser Redis ou la base de données
    if (isset($_ENV['SESSION_HANDLER']) && $_ENV['SESSION_HANDLER'] === 'database') {
        // Implémenter un handler personnalisé pour stocker en base de données
        $handler = new DatabaseSessionHandler();
        session_set_save_handler($handler, true);
    }
    
    $configured = true;
}

/**
 * Démarre une session de manière sécurisée
 */
function startSecureSession() {
    if (session_status() === PHP_SESSION_NONE) {
        configureSession();
        session_start();
        
        // Régénérer l'ID de session périodiquement pour éviter la fixation
        if (!isset($_SESSION['last_regeneration'])) {
            $_SESSION['last_regeneration'] = time();
        } elseif (time() - $_SESSION['last_regeneration'] > 300) { // 5 minutes
            regenerateSession();
        }
    }
}

/**
 * Régénère l'ID de session de manière sécurisée
 */
function regenerateSession() {
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
}

/**
 * Détruit une session de manière complète
 */
function destroySession() {
    if (session_status() !== PHP_SESSION_NONE) {
        // Détruire toutes les variables de session
        $_SESSION = [];
        
        // Détruire le cookie de session
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }
        
        // Détruire la session
        session_destroy();
    }
}

/**
 * Vérifie si une session est valide et non expirée
 */
function isSessionValid() {
    if (session_status() === PHP_SESSION_NONE) {
        return false;
    }
    
    // Vérifier si la session a expiré
    if (isset($_SESSION['last_activity'])) {
        $maxLifetime = (int)($_ENV['SESSION_LIFETIME'] ?? 3600);
        if (time() - $_SESSION['last_activity'] > $maxLifetime) {
            destroySession();
            return false;
        }
    }
    
    // Vérifier si l'utilisateur est connecté
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Met à jour le timestamp de dernière activité
 */
function updateSessionActivity() {
    if (session_status() !== PHP_SESSION_NONE) {
        $_SESSION['last_activity'] = time();
    }
}

/**
 * Handler personnalisé pour stocker les sessions en base de données
 * (Pour utilisation sur Render ou en production)
 */
class DatabaseSessionHandler implements SessionHandlerInterface {
    private $pdo;
    
    public function __construct() {
        // Utiliser la connexion existante
        $this->pdo = getPDO();
        $this->createSessionTable();
    }
    
    private function createSessionTable() {
        $sql = "CREATE TABLE IF NOT EXISTS sessions (
            id VARCHAR(128) PRIMARY KEY,
            data TEXT,
            last_access TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_last_access (last_access)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        try {
            $this->pdo->exec($sql);
        } catch (PDOException $e) {
            error_log("Erreur création table sessions: " . $e->getMessage());
        }
    }
    
    public function open(string $path, string $name): bool {
        return true;
    }
    
    public function close(): bool {
        return true;
    }
    
    public function read(string $id): string|false {
        $stmt = $this->pdo->prepare("SELECT data FROM sessions WHERE id = ?");
        $stmt->execute([$id]);
        $session = $stmt->fetch(PDO::FETCH_ASSOC);
        return $session ? $session['data'] : '';
    }
    
    public function write(string $id, string $data): bool {
        $stmt = $this->pdo->prepare(
            "INSERT INTO sessions (id, data) VALUES (?, ?) 
             ON DUPLICATE KEY UPDATE data = VALUES(data), last_access = NOW()"
        );
        return $stmt->execute([$id, $data]);
    }
    
    public function destroy(string $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM sessions WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    public function gc(int $max_lifetime): int|false {
        $stmt = $this->pdo->prepare(
            "DELETE FROM sessions WHERE last_access < DATE_SUB(NOW(), INTERVAL ? SECOND)"
        );
        $stmt->execute([$max_lifetime]);
        return $stmt->rowCount();
    }
}

/**
 * Fonction helper pour obtenir les données de l'utilisateur en session
 */
function getSessionUser() {
    if (!isSessionValid()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['user_id'] ?? null,
        'email' => $_SESSION['user_email'] ?? null,
        'prenom' => $_SESSION['user_prenom'] ?? null,
        'nom_famille' => $_SESSION['user_nom_famille'] ?? null,
        'role' => $_SESSION['user_role'] ?? null,
        'organisme_id' => $_SESSION['user_organisme_id'] ?? null
    ];
}

/**
 * Fonction helper pour définir les données utilisateur en session
 */
function setSessionUser($userData) {
    $_SESSION['user_id'] = $userData['id'];
    $_SESSION['user_email'] = $userData['email'];
    $_SESSION['user_prenom'] = $userData['prenom'];
    $_SESSION['user_nom_famille'] = $userData['nom_famille'];
    $_SESSION['user_role'] = $userData['role'];
    $_SESSION['user_organisme_id'] = $userData['organisme_id'] ?? null;
    $_SESSION['last_activity'] = time();
    $_SESSION['login_time'] = time();
}
