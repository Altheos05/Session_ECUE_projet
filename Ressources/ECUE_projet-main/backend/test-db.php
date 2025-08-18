<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/database.php';

try {
    // Utiliser la fonction getPDO() définie dans database.php
    $pdo = getPDO();
    
    echo "=== Test de la base de données ===\n\n";
    
    // 1. Compter les demandes
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM demandes");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Nombre total de demandes: " . $result['count'] . "\n";
    
    // 2. Compter les utilisateurs
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM utilisateurs");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Nombre total d'utilisateurs: " . $result['count'] . "\n";
    
    // 3. Somme des montants demandés (approuvés)
    $stmt = $pdo->query("SELECT COALESCE(SUM(montant_demande), 0) as total FROM demandes WHERE statut = 'approuvee'");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Montant total accordé: " . $result['total'] . " FCFA\n";
    
    // 4. Demandes par statut
    echo "\nDemandes par statut:\n";
    $stmt = $pdo->query("SELECT statut, COUNT(*) as count FROM demandes GROUP BY statut");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "  - " . $row['statut'] . ": " . $row['count'] . "\n";
    }
    
    // 5. Dernières demandes
    echo "\nDernières 5 demandes:\n";
    $stmt = $pdo->query("
        SELECT d.id, d.statut, d.montant_demande, d.date_soumission, o.nom as nom_organisme
        FROM demandes d
        LEFT JOIN organismes o ON d.organisme_id = o.id
        ORDER BY d.date_soumission DESC
        LIMIT 5
    ");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "  - ID: {$row['id']}, Organisme: {$row['nom_organisme']}, Montant: {$row['montant_demande']}, Statut: {$row['statut']}, Date: {$row['date_soumission']}\n";
    }
    
    // 6. Vérifier l'utilisateur admin
    echo "\nUtilisateur admin:\n";
    $stmt = $pdo->query("SELECT * FROM utilisateurs WHERE email = 'admin@ecue.ci'");
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($admin) {
        echo "  - ID: {$admin['id']}, Nom: {$admin['prenom']} {$admin['nom_famille']}, Role: {$admin['role']}\n";
    } else {
        echo "  - AUCUN UTILISATEUR ADMIN TROUVÉ!\n";
    }
    
} catch (PDOException $e) {
    echo "Erreur de connexion: " . $e->getMessage() . "\n";
}
