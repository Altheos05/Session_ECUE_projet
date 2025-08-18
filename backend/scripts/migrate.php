<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Env;
use App\Core\Database;

// Charger les variables d'environnement
Env::load();

try {
    echo "🚀 Démarrage de la migration API v2.0...\n";
    
    $pdo = Database::getConnection();
    
    // Lire et exécuter le fichier de migration
    $migrationFile = __DIR__ . '/../database/migrations/20240818_api_enhancements.sql';
    
    if (!file_exists($migrationFile)) {
        throw new Exception("Fichier de migration non trouvé: $migrationFile");
    }
    
    $sql = file_get_contents($migrationFile);
    
    // Diviser en requêtes individuelles
    $statements = array_filter(
        array_map('trim', explode(';', $sql)),
        fn($stmt) => !empty($stmt) && !str_starts_with($stmt, '--')
    );
    
    $pdo->beginTransaction();
    
    foreach ($statements as $statement) {
        if (empty(trim($statement))) continue;
        
        echo "Exécution: " . substr($statement, 0, 50) . "...\n";
        $pdo->exec($statement);
    }
    
    $pdo->commit();
    
    echo "✅ Migration terminée avec succès!\n";
    echo "📊 Tables créées/mises à jour:\n";
    echo "   - idempotency_keys\n";
    echo "   - webhooks\n";
    echo "   - project_validations\n";
    echo "   - rate_limits\n";
    echo "   - comment_flags\n";
    echo "   - Colonnes ajoutées à 'projets'\n";
    echo "   - Index de performance\n";
    echo "   - Événements de nettoyage automatique\n";
    
} catch (Exception $e) {
    if (isset($pdo)) {
        $pdo->rollBack();
    }
    echo "❌ Erreur de migration: " . $e->getMessage() . "\n";
    exit(1);
}
