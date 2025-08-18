<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/database.php';

echo "=== Test direct des fonctionnalités ===\n\n";

// 1. Test de connexion à la base de données
echo "1. Test de connexion DB:\n";
try {
    $pdo = getPDO();
    echo "  ✓ Connexion réussie\n";
} catch (Exception $e) {
    echo "  ✗ Erreur: " . $e->getMessage() . "\n";
    exit(1);
}

// 2. Vérifier l'utilisateur admin
echo "\n2. Vérification de l'utilisateur admin:\n";
try {
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $stmt->execute(['admin@ecue.ci']);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($admin) {
        echo "  ✓ Utilisateur trouvé:\n";
        echo "    - ID: {$admin['id']}\n";
        echo "    - Nom: {$admin['prenom']} {$admin['nom_famille']}\n";
        echo "    - Role: {$admin['role']}\n";
        echo "    - Actif: " . ($admin['actif'] ? 'Oui' : 'Non') . "\n";
        
        // Vérifier le mot de passe
        echo "\n  Test du mot de passe:\n";
        if (password_verify('password', $admin['mot_de_passe'])) {
            echo "    ✓ Mot de passe 'password' correct\n";
        } else {
            echo "    ✗ Mot de passe 'password' incorrect\n";
            echo "    Hash stocké: " . $admin['mot_de_passe'] . "\n";
        }
    } else {
        echo "  ✗ Aucun utilisateur avec l'email admin@ecue.ci\n";
    }
} catch (Exception $e) {
    echo "  ✗ Erreur: " . $e->getMessage() . "\n";
}

// 3. Test du DashboardController
echo "\n3. Test du DashboardController:\n";
try {
    require_once __DIR__ . '/src/Controllers/DashboardController.php';
    
    // Simuler un utilisateur authentifié
    $controller = new \App\Controllers\DashboardController();
    
    // Test direct de récupération des stats (sans JWT pour le moment)
    $stmt = $pdo->query('SELECT COUNT(*) as total FROM demandes');
    $totalDemandes = $stmt->fetch()['total'];
    echo "  - Total demandes: $totalDemandes\n";
    
    $stmt = $pdo->query('SELECT COUNT(*) as total FROM utilisateurs');
    $totalUsers = $stmt->fetch()['total'];
    echo "  - Total utilisateurs: $totalUsers\n";
    
    $stmt = $pdo->query('SELECT COALESCE(SUM(budget_demande), 0) as total FROM demandes WHERE statut = "approuvee"');
    $montantTotal = $stmt->fetch()['total'];
    echo "  - Montant total accordé: $montantTotal FCFA\n";
    
    $stmt = $pdo->query('SELECT statut, COUNT(*) as count FROM demandes GROUP BY statut');
    echo "  - Demandes par statut:\n";
    while ($row = $stmt->fetch()) {
        echo "    • {$row['statut']}: {$row['count']}\n";
    }
    
} catch (Exception $e) {
    echo "  ✗ Erreur: " . $e->getMessage() . "\n";
}

// 4. Test du JWT
echo "\n4. Test de génération JWT:\n";
try {
    require_once __DIR__ . '/src/Services/JWTManager.php';
    
    $jwtManager = new \App\Services\JWTManager();
    
    // Créer un token pour l'admin
    if (isset($admin) && $admin) {
        $token = $jwtManager->generateAccessToken([
            'id' => $admin['id'],
            'email' => $admin['email'],
            'role' => $admin['role']
        ]);
        echo "  ✓ Token généré avec succès\n";
        echo "  Token (premiers 50 caractères): " . substr($token, 0, 50) . "...\n";
        
        // Vérifier le token
        $decoded = $jwtManager->validateAccessToken($token);
        if ($decoded) {
            echo "  ✓ Token valide\n";
        } else {
            echo "  ✗ Token invalide\n";
        }
    }
} catch (Exception $e) {
    echo "  ✗ Erreur: " . $e->getMessage() . "\n";
}

echo "\n=== Fin des tests ===\n";
