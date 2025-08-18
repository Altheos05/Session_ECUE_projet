<?php
// Script pour importer les données SQL
require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

echo "=== Import des données SQL ===\n\n";

try {
    // Connexion à la base de données
    $pdo = new PDO(
        "mysql:host={$_ENV['DB_HOST']};dbname={$_ENV['DB_NAME']};charset=utf8mb4",
        $_ENV['DB_USER'],
        $_ENV['DB_PASS'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::MYSQL_ATTR_LOCAL_INFILE => true
        ]
    );
    
    echo "✓ Connexion à la base de données réussie\n";
    
    // Lire le fichier schema.sql
    $sqlFile = __DIR__ . '/schema.sql';
    if (!file_exists($sqlFile)) {
        die("✗ Fichier schema.sql non trouvé\n");
    }
    
    $sql = file_get_contents($sqlFile);
    
    // Supprimer les commentaires et diviser en requêtes individuelles
    $sql = preg_replace('/\/\*.*?\*\//s', '', $sql);
    $sql = preg_replace('/--.*$/m', '', $sql);
    
    // Exécuter les requêtes une par une
    $queries = array_filter(explode(';', $sql), 'trim');
    $count = 0;
    
    foreach ($queries as $query) {
        $query = trim($query);
        if (empty($query)) continue;
        
        try {
            $pdo->exec($query);
            $count++;
            
            // Afficher les tables créées
            if (stripos($query, 'CREATE TABLE') !== false) {
                if (preg_match('/CREATE TABLE.*?`(\w+)`/i', $query, $matches)) {
                    echo "✓ Table créée: {$matches[1]}\n";
                }
            }
            // Afficher les insertions
            elseif (stripos($query, 'INSERT INTO') !== false) {
                if (preg_match('/INSERT INTO\s+`(\w+)`/i', $query, $matches)) {
                    $rowCount = $pdo->query("SELECT ROW_COUNT()")->fetchColumn();
                    echo "✓ Données insérées dans: {$matches[1]} ($rowCount lignes)\n";
                }
            }
        } catch (Exception $e) {
            echo "✗ Erreur sur la requête: " . substr($query, 0, 50) . "...\n";
            echo "  Message: " . $e->getMessage() . "\n";
        }
    }
    
    echo "\n✓ Import terminé: $count requêtes exécutées\n";
    
    // Vérifier les données
    echo "\n=== Vérification des données ===\n";
    $tables = ['utilisateurs', 'organismes', 'demandes'];
    foreach ($tables as $table) {
        $count = $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
        echo "• Table $table: $count enregistrements\n";
    }
    
} catch (Exception $e) {
    echo "✗ Erreur: " . $e->getMessage() . "\n";
}

echo "\n=== Fin de l'import ===\n";
