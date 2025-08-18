<?php

// Fonction pour charger les variables d'environnement depuis le fichier .env
function loadEnv($path)
{
    if (!file_exists($path)) {
        error_log("Le fichier .env n'a pas été trouvé à l'emplacement : $path");
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES);
    if ($lines === false) {
        error_log("Impossible de lire le fichier .env à l'emplacement : $path");
        return;
    }

    foreach ($lines as $line) {
        // Ignorer les lignes vides et les commentaires
        if (trim($line) === '' || strpos(trim($line), '#') === 0) {
            continue;
        }

        // S'assurer que la ligne contient un '=' et n'est pas juste un '='
        if (strpos($line, '=') === false) {
            continue;
        }

        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value ?? '');

        // S'assurer que le nom de la variable n'est pas vide
        if (empty($name)) {
            continue;
        }

        if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
            putenv("$name=$value");
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }
}

// Charger les variables d'environnement
loadEnv(__DIR__ . '/../.env');

// Définir les constantes pour la base de données
define('DB_HOST', $_ENV['DB_HOST'] ?? '127.0.0.1');
define('DB_PORT', $_ENV['DB_PORT'] ?? '3306');
define('DB_NAME', $_ENV['DB_NAME'] ?? 'ecue_projet');
define('DB_USER', $_ENV['DB_USER'] ?? 'root');
define('DB_PASS', $_ENV['DB_PASS'] ?? '');

// Configuration des sessions (seulement si aucune session n'est active)
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.gc_maxlifetime', $_ENV['SESSION_LIFETIME'] ?? 3600);
}

// Configuration globale
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


