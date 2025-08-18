<?php

/**
 * Script de démarrage du serveur de développement
 * 
 * Usage: php start-server.php
 */

// Vérifier que PHP 8.2+ est utilisé
if (version_compare(PHP_VERSION, '8.2.0', '<')) {
    echo "❌ Erreur: PHP 8.2 ou supérieur est requis. Version actuelle: " . PHP_VERSION . "\n";
    exit(1);
}

// Vérifier que les extensions requises sont installées
$requiredExtensions = ['pdo', 'pdo_mysql', 'json', 'openssl'];
$missingExtensions = [];

foreach ($requiredExtensions as $ext) {
    if (!extension_loaded($ext)) {
        $missingExtensions[] = $ext;
    }
}

if (!empty($missingExtensions)) {
    echo "❌ Erreur: Extensions PHP manquantes: " . implode(', ', $missingExtensions) . "\n";
    echo "Installez ces extensions et redémarrez.\n";
    exit(1);
}

// Vérifier que le fichier .env existe
if (!file_exists(__DIR__ . '/.env')) {
    echo "❌ Erreur: Fichier .env manquant.\n";
    echo "Copiez .env.example vers .env et configurez vos variables d'environnement.\n";
    exit(1);
}

// Vérifier que Composer est installé
if (!file_exists(__DIR__ . '/vendor/autoload.php')) {
    echo "❌ Erreur: Dépendances Composer manquantes.\n";
    echo "Exécutez: composer install\n";
    exit(1);
}

// Charger les variables d'environnement
require_once __DIR__ . '/vendor/autoload.php';

try {
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
    $dotenv->load();
} catch (Exception $e) {
    echo "❌ Erreur: Impossible de charger le fichier .env\n";
    echo $e->getMessage() . "\n";
    exit(1);
}

// Vérifier la connexion à la base de données
try {
    $pdo = new PDO(
        "mysql:host={$_ENV['DB_HOST']};dbname={$_ENV['DB_NAME']};charset=utf8mb4",
        $_ENV['DB_USER'],
        $_ENV['DB_PASS'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
    echo "✅ Connexion à la base de données réussie\n";
} catch (PDOException $e) {
    echo "❌ Erreur de connexion à la base de données:\n";
    echo $e->getMessage() . "\n";
    echo "Vérifiez vos paramètres de base de données dans le fichier .env\n";
    exit(1);
}

// Afficher les informations de configuration
echo "\n🚀 Démarrage du serveur de développement\n";
echo "==========================================\n";
echo "📁 Répertoire: " . __DIR__ . "\n";
echo "🌐 URL: http://localhost:{$_ENV['SERVER_PORT']}\n";
echo "🔧 Mode: " . ($_ENV['APP_DEBUG'] ? 'Développement' : 'Production') . "\n";
echo "🗄️  Base de données: {$_ENV['DB_HOST']}/{$_ENV['DB_NAME']}\n";
echo "👤 Utilisateur DB: {$_ENV['DB_USER']}\n";

// Vérifier que le répertoire public existe
$publicDir = __DIR__ . '/public';
if (!is_dir($publicDir)) {
    echo "📁 Création du répertoire public...\n";
    mkdir($publicDir, 0755, true);
}

// Créer un fichier .htaccess pour Apache (optionnel)
$htaccessFile = $publicDir . '/.htaccess';
if (!file_exists($htaccessFile)) {
    $htaccessContent = "RewriteEngine On\nRewriteCond %{REQUEST_FILENAME} !-f\nRewriteCond %{REQUEST_FILENAME} !-d\nRewriteRule ^(.*)$ index.php [QSA,L]\n";
    file_put_contents($htaccessFile, $htaccessContent);
    echo "📝 Fichier .htaccess créé\n";
}

echo "\n🎯 Points d'entrée disponibles:\n";
echo "   POST /api/auth/register - Inscription\n";
echo "   POST /api/auth/login - Connexion\n";
echo "   POST /api/auth/refresh - Rafraîchir token\n";
echo "   GET  /api/auth/me - Utilisateur actuel\n";
echo "   GET  /api/organismes - Liste des organismes\n";
echo "   POST /api/organismes - Créer un organisme\n";
echo "   GET  /api/demandes - Liste des demandes\n";
echo "   POST /api/demandes - Créer une demande\n";

echo "\n⏹️  Pour arrêter le serveur, appuyez sur Ctrl+C\n";
echo "==========================================\n\n";

// Démarrer le serveur PHP
$command = sprintf(
    'php -S 0.0.0.0:%s -t %s %s/index.php',
    $_ENV['SERVER_PORT'],
    $publicDir,
    $publicDir
);

echo "🔄 Démarrage du serveur...\n";
echo "Commande: $command\n\n";

// Exécuter le serveur
passthru($command); 