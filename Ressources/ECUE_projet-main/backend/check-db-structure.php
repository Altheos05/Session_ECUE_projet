<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/database.php';

try {
    $pdo = getPDO();
    
    echo "=== Structure de la base de données ===\n\n";
    
    // 1. Liste des tables
    echo "Tables disponibles:\n";
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    foreach ($tables as $table) {
        echo "  - $table\n";
    }
    
    // 2. Structure de la table demandes
    echo "\nStructure de la table 'demandes':\n";
    $stmt = $pdo->query("DESCRIBE demandes");
    while ($column = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "  - {$column['Field']} ({$column['Type']}) ";
        if ($column['Null'] === 'NO') echo "[NOT NULL] ";
        if ($column['Key'] === 'PRI') echo "[PRIMARY KEY] ";
        echo "\n";
    }
    
    // 3. Structure de la table utilisateurs
    echo "\nStructure de la table 'utilisateurs':\n";
    $stmt = $pdo->query("DESCRIBE utilisateurs");
    while ($column = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "  - {$column['Field']} ({$column['Type']}) ";
        if ($column['Null'] === 'NO') echo "[NOT NULL] ";
        if ($column['Key'] === 'PRI') echo "[PRIMARY KEY] ";
        echo "\n";
    }
    
    // 4. Structure de la table organismes
    echo "\nStructure de la table 'organismes':\n";
    $stmt = $pdo->query("DESCRIBE organismes");
    while ($column = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "  - {$column['Field']} ({$column['Type']}) ";
        if ($column['Null'] === 'NO') echo "[NOT NULL] ";
        if ($column['Key'] === 'PRI') echo "[PRIMARY KEY] ";
        echo "\n";
    }
    
    // 5. Vérifier s'il y a une table historique_operations
    echo "\nRecherche de la table 'historique_operations':\n";
    $stmt = $pdo->query("SHOW TABLES LIKE 'historique%'");
    $historyTables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    if (count($historyTables) > 0) {
        foreach ($historyTables as $table) {
            echo "  - Trouvée: $table\n";
            $stmt = $pdo->query("DESCRIBE $table");
            while ($column = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "    - {$column['Field']} ({$column['Type']})\n";
            }
        }
    } else {
        echo "  - Aucune table historique trouvée\n";
    }
    
    // 6. Quelques exemples de données
    echo "\nExemple de données dans 'demandes' (première ligne):\n";
    $stmt = $pdo->query("SELECT * FROM demandes LIMIT 1");
    $demande = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($demande) {
        foreach ($demande as $key => $value) {
            echo "  - $key: $value\n";
        }
    } else {
        echo "  - Aucune demande trouvée\n";
    }
    
} catch (PDOException $e) {
    echo "Erreur: " . $e->getMessage() . "\n";
}
