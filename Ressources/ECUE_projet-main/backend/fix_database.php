<?php
// Script pour corriger et réimporter les données
require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

echo "=== Correction de la base de données ===\n\n";

try {
    $pdo = new PDO(
        "mysql:host={$_ENV['DB_HOST']};dbname={$_ENV['DB_NAME']};charset=utf8mb4",
        $_ENV['DB_USER'],
        $_ENV['DB_PASS'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    
    echo "✓ Connexion réussie\n\n";
    
    // 1. Désactiver temporairement les contraintes de clés étrangères
    echo "1. Désactivation des contraintes de clés étrangères...\n";
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
    echo "✓ Contraintes désactivées\n\n";
    
    // 2. Vider toutes les tables dans le bon ordre
    echo "2. Vidage des tables...\n";
    $tables = [
        'demande_versions',
        'pieces_jointes',
        'notifications',
        'demande_historique',
        'demandes_changement_role',
        'historique_operations',
        'enveloppes_budgetaires',
        'demandes',
        'utilisateurs',
        'organismes',
        'regles_metier'
    ];
    
    foreach ($tables as $table) {
        try {
            $pdo->exec("TRUNCATE TABLE `$table`");
            echo "✓ Table $table vidée\n";
        } catch (Exception $e) {
            echo "⚠ Impossible de vider $table: " . $e->getMessage() . "\n";
        }
    }
    
    // 3. Réimporter les données dans le bon ordre
    echo "\n3. Import des données...\n";
    
    // D'abord les organismes
    $organismes = [
        [1, "Ministère de la Santé, de l'Hygiène Publique et de la Couverture Maladie Universelle", 'ministère'],
        [2, "Ministère de l'Education Nationale et de l'Alphabétisation", 'ministère'],
        [3, "Ministère de l'Enseignement Supérieur et de la Recherche Scientifique", 'ministère'],
        [4, "Ministère de l'Agriculture et du Développement Rural", 'ministère'],
        [5, "Ministère des Ressources Animales et Halieutiques", 'ministère'],
        [6, "Ministère des Eaux et Forêts", 'ministère'],
        [7, "Ministère de l'Environnement et du Développement Durable", 'ministère'],
        [8, "Ministère des Mines, du Pétrole et de l'Energie", 'ministère'],
        [9, "Ministère des Transports", 'ministère'],
        [10, "Ministère de l'Equipement et de l'Entretien Routier", 'ministère']
    ];
    
    $stmt = $pdo->prepare("INSERT INTO organismes (id, nom, type) VALUES (?, ?, ?)");
    foreach ($organismes as $org) {
        $stmt->execute($org);
    }
    echo "✓ " . count($organismes) . " organismes insérés\n";
    
    // Ensuite les utilisateurs avec le mot de passe correct
    $password_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'; // hash pour 'password'
    
    $utilisateurs = [
        [1, 1, 'Administrateur', 'Système', 'admin@subventions.gouv.ci', $password_hash, '+225 01 02 03 04 05', 'admin'],
        [2, 1, 'Admin', 'ECUE', 'admin@ecue.ci', $password_hash, '+225 01 02 03 04 05', 'admin'],
        [3, 1, 'Kouadio', 'Sangaré', 'kouadio.sangare@sante.gouv.ci', $password_hash, '+225 07 12 34 56 78', 'instructeur'],
        [4, 1, 'Awa', 'Koné', 'awa.kone@sante.gouv.ci', $password_hash, '+225 05 98 76 54 32', 'demandeur'],
        [5, 1, 'Mamadou', 'Traoré', 'mamadou.traore@sante.gouv.ci', $password_hash, '+225 01 23 45 67 89', 'commission'],
        [6, 2, 'Fatou', 'Diabaté', 'fatou.diabate@education.gouv.ci', $password_hash, '+225 07 11 22 33 44', 'instructeur'],
        [7, 2, 'Yacine', 'Ouattara', 'yacine.ouattara@education.gouv.ci', $password_hash, '+225 05 55 66 77 88', 'demandeur'],
        [8, 2, 'Brahima', 'Coulibaly', 'brahima.coulibaly@education.gouv.ci', $password_hash, '+225 01 99 88 77 66', 'demandeur']
    ];
    
    $stmt = $pdo->prepare("
        INSERT INTO utilisateurs (id, organisme_id, prenom, nom_famille, email, mot_de_passe, telephone, role, actif) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)
    ");
    
    foreach ($utilisateurs as $user) {
        $stmt->execute($user);
    }
    echo "✓ " . count($utilisateurs) . " utilisateurs insérés\n";
    
    // Quelques demandes de test
    $demandes = [
        [1, 2, 2, 3, 'Projet de forage de puits', 'Forage de 5 puits dans la région du Sassandra-Marahoué.', 'deposé', 25000000.00],
        [2, 2, 2, 6, 'Réhabilitation école primaire', "Réhabilitation de l'école primaire de Gagnoa.", 'en_instruction', 75000000.00],
        [3, 1, 4, 3, 'Subvention équipement agricole', 'Achat de tracteurs pour la coopérative de Daloa.', 'validé', 120000000.00]
    ];
    
    $stmt = $pdo->prepare("
        INSERT INTO demandes (id, organisme_id, utilisateur_id, instructeur_charge, titre, description, statut, budget_demande) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    foreach ($demandes as $demande) {
        $stmt->execute($demande);
    }
    echo "✓ " . count($demandes) . " demandes insérées\n";
    
    // Enveloppes budgétaires
    $enveloppes = [
        [1, 1, 2025, 50000000000.00, 120000000.00],
        [2, 2, 2025, 75000000000.00, 100000000.00],
        [3, 3, 2025, 25000000000.00, 0.00],
        [4, 4, 2025, 40000000000.00, 0.00]
    ];
    
    $stmt = $pdo->prepare("
        INSERT INTO enveloppes_budgetaires (id, organisme_id, annee, montant_total, montant_utilise) 
        VALUES (?, ?, ?, ?, ?)
    ");
    
    foreach ($enveloppes as $env) {
        $stmt->execute($env);
    }
    echo "✓ " . count($enveloppes) . " enveloppes budgétaires insérées\n";
    
    // 4. Réactiver les contraintes de clés étrangères
    echo "\n4. Réactivation des contraintes...\n";
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
    echo "✓ Contraintes réactivées\n";
    
    // 5. Vérification finale
    echo "\n5. Vérification des données:\n";
    $tables_check = ['organismes', 'utilisateurs', 'demandes', 'enveloppes_budgetaires'];
    foreach ($tables_check as $table) {
        $count = $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
        echo "• $table: $count enregistrements\n";
    }
    
    // Test de connexion
    echo "\n6. Test de connexion:\n";
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $stmt->execute(['admin@ecue.ci']);
    $admin = $stmt->fetch();
    
    if ($admin && password_verify('password', $admin['mot_de_passe'])) {
        echo "✓ Admin peut se connecter avec email: admin@ecue.ci / mot de passe: password\n";
    } else {
        echo "✗ Problème avec le compte admin\n";
    }
    
} catch (Exception $e) {
    echo "✗ Erreur: " . $e->getMessage() . "\n";
}

echo "\n=== Correction terminée ===\n";
