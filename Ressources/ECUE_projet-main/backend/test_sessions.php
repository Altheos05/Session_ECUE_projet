<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/session.php';

echo "=== Test du système de sessions ===\n\n";

// Test 1: Configuration des sessions
echo "1. Test de configuration des sessions...\n";
configureSession();
echo "✓ Configuration réussie\n\n";

// Test 2: Démarrage de session sécurisée
echo "2. Test de démarrage de session sécurisée...\n";
startSecureSession();
echo "✓ Session démarrée avec ID: " . session_id() . "\n\n";

// Test 3: Définir des données utilisateur
echo "3. Test de stockage des données utilisateur...\n";
$testUser = [
    'id' => 1,
    'email' => 'test@example.com',
    'prenom' => 'Test',
    'nom_famille' => 'User',
    'role' => 'admin',
    'organisme_id' => 1
];
setSessionUser($testUser);
echo "✓ Données utilisateur stockées\n\n";

// Test 4: Vérifier la validité de la session
echo "4. Test de validation de session...\n";
if (isSessionValid()) {
    echo "✓ Session valide\n\n";
} else {
    echo "✗ Session invalide\n\n";
}

// Test 5: Récupérer les données utilisateur
echo "5. Test de récupération des données utilisateur...\n";
$retrievedUser = getSessionUser();
if ($retrievedUser) {
    echo "✓ Données récupérées:\n";
    print_r($retrievedUser);
    echo "\n";
} else {
    echo "✗ Impossible de récupérer les données\n\n";
}

// Test 6: Mise à jour de l'activité
echo "6. Test de mise à jour de l'activité...\n";
$lastActivity = $_SESSION['last_activity'];
sleep(1);
updateSessionActivity();
if ($_SESSION['last_activity'] > $lastActivity) {
    echo "✓ Activité mise à jour\n\n";
} else {
    echo "✗ Activité non mise à jour\n\n";
}

// Test 7: Régénération d'ID de session
echo "7. Test de régénération d'ID de session...\n";
$oldId = session_id();
regenerateSession();
$newId = session_id();
if ($oldId !== $newId) {
    echo "✓ ID régénéré: $oldId -> $newId\n\n";
} else {
    echo "✗ ID non régénéré\n\n";
}

// Test 8: Vérifier que les données sont conservées après régénération
echo "8. Test de conservation des données après régénération...\n";
$retrievedUserAfter = getSessionUser();
if ($retrievedUserAfter && $retrievedUserAfter['email'] === $testUser['email']) {
    echo "✓ Données conservées après régénération\n\n";
} else {
    echo "✗ Données perdues après régénération\n\n";
}

// Test 9: Test du handler de base de données (si configuré)
if (isset($_ENV['SESSION_HANDLER']) && $_ENV['SESSION_HANDLER'] === 'database') {
    echo "9. Test du handler de base de données...\n";
    try {
        $pdo = getPDO();
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM sessions");
        $result = $stmt->fetch();
        echo "✓ Handler de base de données fonctionnel. Sessions en base: " . $result['count'] . "\n\n";
    } catch (Exception $e) {
        echo "✗ Erreur handler base de données: " . $e->getMessage() . "\n\n";
    }
}

// Test 10: Destruction de session
echo "10. Test de destruction de session...\n";
destroySession();
if (session_status() === PHP_SESSION_NONE || empty($_SESSION)) {
    echo "✓ Session détruite avec succès\n\n";
} else {
    echo "✗ Session non détruite complètement\n\n";
}

echo "=== Tests terminés ===\n";
