<?php
/**
 * Script d'insertion de données de base pour MySQL Aiven
 */

require_once __DIR__ . '/backend/vendor/autoload.php';
require_once __DIR__ . '/backend/config/env.php';

echo "=== Insertion des données de base MySQL Aiven ===\n\n";

try {
    // Connexion à la base de données
    $dsn = sprintf(
        "mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4",
        getenv('DB_HOST'),
        getenv('DB_PORT'),
        getenv('DB_NAME')
    );

    $pdo = new PDO($dsn, getenv('DB_USER'), getenv('DB_PASS'), [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => false,
    ]);

    echo "✅ Connexion à la base de données réussie.\n\n";

    // Nettoyer les tables existantes
    echo "Nettoyage des tables existantes...\n";
    $tables = ['demandes', 'utilisateurs', 'organismes', 'enveloppes_budgetaires', 'regles_metier'];
    
    $pdo->exec('SET FOREIGN_KEY_CHECKS=0;');

    foreach ($tables as $table) {
        try {
            $pdo->exec("TRUNCATE TABLE `$table`");
            echo "✓ Table $table vidée\n";
        } catch (PDOException $e) {
            echo "⚠️ Erreur lors du vidage de $table (ignorée): " . $e->getMessage() . "\n";
        }
    }
    
    $pdo->exec('SET FOREIGN_KEY_CHECKS=1;');
    echo "\n";

    // Insérer quelques organismes de base
    echo "Insertion des organismes...\n";
    $organismes = [
        ["Ministère de la Santé", "ministère"],
        ["Ministère de l'Education", "ministère"],
        ["Ministère de l'Agriculture", "ministère"],
        ["CNPS", "organisation"],
        ["CIE", "organisation"]
    ];

    $stmt = $pdo->prepare("INSERT INTO organismes (nom, type) VALUES (?, ?)");
    foreach ($organismes as $organisme) {
        $stmt->execute($organisme);
        echo "✓ " . $organisme[0] . "\n";
    }

    // Insérer quelques utilisateurs de base
    echo "\nInsertion des utilisateurs...\n";
    $hashedPassword = password_hash('password', PASSWORD_DEFAULT);

    $utilisateurs = [
        [1, "Admin", "Système", "admin@ecue.ci", $hashedPassword, "+225 01 02 03 04 05", "admin"],
        [1, "Kouadio", "Sangaré", "kouadio.sangare@sante.gouv.ci", $hashedPassword, "+225 07 12 34 56 78", "instructeur"],
        [2, "Fatou", "Diabaté", "fatou.diabate@education.gouv.ci", $hashedPassword, "+225 07 11 22 33 44", "demandeur"],
        [3, "Aminata", "Touré", "aminata.toure@agriculture.gouv.ci", $hashedPassword, "+225 07 88 99 00 11", "demandeur"]
    ];

    $stmt = $pdo->prepare("INSERT INTO utilisateurs (organisme_id, prenom, nom_famille, email, mot_de_passe, telephone, role) VALUES (?, ?, ?, ?, ?, ?, ?)");
    foreach ($utilisateurs as $utilisateur) {
        $stmt->execute($utilisateur);
        echo "✓ " . $utilisateur[1] . " " . $utilisateur[2] . " (" . $utilisateur[6] . ")\n";
    }

    // Insérer quelques enveloppes budgétaires
    echo "\nInsertion des enveloppes budgétaires...\n";
    $enveloppes = [
        [1, 2025, 50000000000.00, 0.00],
        [2, 2025, 75000000000.00, 0.00],
        [3, 2025, 25000000000.00, 0.00],
        [4, 2025, 40000000000.00, 0.00],
        [5, 2025, 15000000000.00, 0.00]
    ];

    $stmt = $pdo->prepare("INSERT INTO enveloppes_budgetaires (organisme_id, annee, montant_total, montant_utilise) VALUES (?, ?, ?, ?)");
    foreach ($enveloppes as $enveloppe) {
        $stmt->execute($enveloppe);
        echo "✓ Organisme " . $enveloppe[0] . " - " . number_format($enveloppe[2], 0, ',', ' ') . " FCFA\n";
    }

    // Insérer quelques demandes d'exemple
    echo "\nInsertion des demandes d'exemple...\n";
    $demandes = [
        [1, 2, 1, "Projet de forage de puits", "Forage de 5 puits dans la région", "deposé", 25000000.00],
        [2, 3, 1, "Réhabilitation école primaire", "Réhabilitation de l'école primaire", "en_instruction", 75000000.00],
        [3, 4, 1, "Subvention équipement agricole", "Achat de tracteurs pour la coopérative", "validé", 120000000.00]
    ];

    $stmt = $pdo->prepare("INSERT INTO demandes (organisme_id, utilisateur_id, instructeur_charge, titre, description, statut, budget_demande) VALUES (?, ?, ?, ?, ?, ?, ?)");
    foreach ($demandes as $demande) {
        $stmt->execute($demande);
        echo "✓ " . $demande[3] . " (" . $demande[5] . ")\n";
    }

    // Insérer quelques règles métier de base
    echo "\nInsertion des règles métier...\n";
    $regles = [
        ["Budget maximum par demande", "Le budget d'une demande ne peut pas dépasser 500 000 000 FCFA", '{"field":"budget_demande","operator":"<=","value":500000000}', '{"action":"reject","message":"Budget trop élevé"}', 1],
        ["Délai d'instruction", "Une demande doit être instruite dans un délai de 30 jours", '{"field":"cree_le","operator":">","value":"30 days ago"}', '{"action":"alert","message":"Délai dépassé"}', 1],
        ["Documents obligatoires", "Toute demande doit être accompagnée d'un budget détaillé", '{"field":"description","operator":"not_empty"}', '{"action":"require","message":"Description obligatoire"}', 1]
    ];

    $stmt = $pdo->prepare("INSERT INTO regles_metier (nom, description, condition_json, action_json, actif) VALUES (?, ?, ?, ?, ?)");
    foreach ($regles as $regle) {
        $stmt->execute($regle);
        echo "✓ " . $regle[0] . "\n";
    }

    echo "\n✅ Données de base insérées avec succès!\n\n";

    // Vérifier les tables
    $tables_to_check = ['utilisateurs', 'organismes', 'demandes', 'enveloppes_budgetaires', 'regles_metier'];
    
    foreach ($tables_to_check as $table) {
        try {
            $stmt = $pdo->query("SELECT COUNT(*) as count FROM `$table`");
            $result = $stmt->fetch();
            echo "📊 Table '$table': " . $result['count'] . " enregistrements\n";
        } catch (PDOException $e) {
            echo "⚠️ Impossible de compter les enregistrements dans '$table'\n";
        }
    }

    echo "\n🎉 Configuration de base terminée avec succès!\n";
    echo "🔑 Compte administrateur:\n";
    echo "   Email: admin@ecue.ci\n";
    echo "   Mot de passe: password (changez-le immédiatement!)\n";

} catch (Exception $e) {
    echo "❌ Erreur lors de l'insertion: " . $e->getMessage() . "\n";
    exit(1);
}
?>
