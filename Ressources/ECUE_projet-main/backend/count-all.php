<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/database.php';

try {
    $pdo = getPDO();
    
    echo "=== Comptage des enregistrements ===\n\n";
    
    // 1. Compter les organismes
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM organismes");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Nombre total d'organismes: " . $result['count'] . "\n";
    
    // Afficher quelques organismes
    echo "Premiers organismes:\n";
    $stmt = $pdo->query("SELECT id, nom, type FROM organismes ORDER BY id LIMIT 5");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "  - {$row['id']}: {$row['nom']} ({$row['type']})\n";
    }
    
    // 2. Compter les utilisateurs
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM utilisateurs");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "\nNombre total d'utilisateurs: " . $result['count'] . "\n";
    
    // Utilisateurs par rôle
    echo "Utilisateurs par rôle:\n";
    $stmt = $pdo->query("SELECT role, COUNT(*) as count FROM utilisateurs GROUP BY role");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "  - {$row['role']}: {$row['count']}\n";
    }
    
    // 3. Vérifier pourquoi tous ne sont pas affichés
    echo "\nVérification de l'endpoint /organismes:\n";
    $stmt = $pdo->query("SELECT * FROM organismes");
    $allOrgs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "Nombre d'organismes récupérés: " . count($allOrgs) . "\n";
    
} catch (PDOException $e) {
    echo "Erreur: " . $e->getMessage() . "\n";
}
