<?php

/**
 * Script de test pour vérifier le fonctionnement de l'API avec sessions
 * Utilisation : php test_api_sessions.php
 */

$baseUrl = 'http://localhost:8000/api';
$cookieFile = __DIR__ . '/test_cookie.txt';

// Fonction pour faire une requête HTTP avec gestion des cookies
function makeRequest($url, $method = 'GET', $data = null, $useCookie = true) {
    global $cookieFile;
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    
    // Gestion des cookies
    if ($useCookie) {
        curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
    }
    
    // Configuration selon la méthode
    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        if ($data) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        }
    }
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    
    $header = substr($response, 0, $headerSize);
    $body = substr($response, $headerSize);
    
    curl_close($ch);
    
    return [
        'code' => $httpCode,
        'headers' => $header,
        'body' => json_decode($body, true),
        'raw_body' => $body
    ];
}

echo "=== Test de l'API avec Sessions ===\n\n";

// Nettoyer les cookies précédents
if (file_exists($cookieFile)) {
    unlink($cookieFile);
}

// Test 1: Tentative d'accès sans authentification
echo "1. Test d'accès sans authentification à /get_current_user...\n";
$response = makeRequest("$baseUrl/get_current_user.php", 'GET', null, false);
echo "   Code HTTP: {$response['code']}\n";
echo "   Réponse: " . json_encode($response['body']) . "\n";
echo "   " . ($response['code'] === 401 ? "✓ Accès refusé comme attendu" : "✗ Erreur: accès non refusé") . "\n\n";

// Test 2: Connexion
echo "2. Test de connexion...\n";
$loginData = [
    'email' => 'kouadio.yao@mef.gouv.ci',
    'mot_de_passe' => 'password' // Le mot de passe par défaut dans les données de test
];
$response = makeRequest("$baseUrl/login.php", 'POST', $loginData);
echo "   Code HTTP: {$response['code']}\n";
echo "   Réponse: " . json_encode($response['body']) . "\n";

if ($response['code'] === 200 && $response['body']['success']) {
    echo "   ✓ Connexion réussie\n";
    echo "   Session ID: " . ($response['body']['session_id'] ?? 'non affiché') . "\n";
    
    // Vérifier la présence du cookie de session
    if (strpos($response['headers'], 'Set-Cookie: ECUE_SESSID=') !== false) {
        echo "   ✓ Cookie de session reçu\n";
    } else {
        echo "   ✗ Cookie de session non reçu\n";
    }
} else {
    echo "   ✗ Échec de la connexion\n";
    echo "   Arrêt des tests\n";
    exit(1);
}
echo "\n";

// Test 3: Accès à une ressource protégée avec session
echo "3. Test d'accès avec session à /get_current_user...\n";
$response = makeRequest("$baseUrl/get_current_user.php");
echo "   Code HTTP: {$response['code']}\n";
echo "   Réponse: " . json_encode($response['body']) . "\n";
echo "   " . ($response['code'] === 200 ? "✓ Accès autorisé" : "✗ Accès refusé") . "\n\n";

// Test 4: Accès à la liste des demandes
echo "4. Test d'accès à /get_demandes...\n";
$response = makeRequest("$baseUrl/get_demandes.php");
echo "   Code HTTP: {$response['code']}\n";
if ($response['code'] === 200) {
    $count = is_array($response['body']) ? count($response['body']) : 0;
    echo "   ✓ Accès autorisé - $count demande(s) trouvée(s)\n";
} else {
    echo "   ✗ Accès refusé\n";
    echo "   Réponse: " . json_encode($response['body']) . "\n";
}
echo "\n";

// Test 5: Déconnexion
echo "5. Test de déconnexion...\n";
$response = makeRequest("$baseUrl/logout.php", 'POST');
echo "   Code HTTP: {$response['code']}\n";
echo "   Réponse: " . json_encode($response['body']) . "\n";
echo "   " . ($response['code'] === 200 && $response['body']['success'] ? "✓ Déconnexion réussie" : "✗ Échec de déconnexion") . "\n\n";

// Test 6: Tentative d'accès après déconnexion
echo "6. Test d'accès après déconnexion à /get_current_user...\n";
$response = makeRequest("$baseUrl/get_current_user.php");
echo "   Code HTTP: {$response['code']}\n";
echo "   Réponse: " . json_encode($response['body']) . "\n";
echo "   " . ($response['code'] === 401 ? "✓ Accès refusé comme attendu" : "✗ Erreur: accès non refusé") . "\n\n";

// Nettoyer
if (file_exists($cookieFile)) {
    unlink($cookieFile);
}

echo "=== Tests terminés ===\n";
