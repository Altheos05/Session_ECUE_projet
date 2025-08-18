<?php
require_once __DIR__ . '/env.php';

// Configuration de la base de données SQLite pour les tests
$database_path = __DIR__ . '/../database.sqlite';

try {
    $pdo = new PDO("sqlite:$database_path");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Activer les clés étrangères pour SQLite
    $pdo->exec('PRAGMA foreign_keys = ON;');
    
} catch (PDOException $e) {
    die('Erreur de connexion à la base de données SQLite: ' . $e->getMessage());
}

// Pour les requêtes OPTIONS (preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}
?>
