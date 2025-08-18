<?php
// Test des endpoints API
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "=== Test des endpoints API ===\n\n";

// Configuration
$baseUrl = 'http://localhost/api';

// Fonction pour faire une requête cURL
function makeRequest($url, $method = 'GET', $data = null, $headers = []) {
    $ch = curl_init();
    
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    
    if ($data) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        $headers[] = 'Content-Type: application/json';
    }
    
    if (!empty($headers)) {
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    }
    
    $response = curl_exec($ch);
    $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    $header = substr($response, 0, $headerSize);
    $body = substr($response, $headerSize);
    
    curl_close($ch);
    
    return [
        'code' => $httpCode,
        'headers' => $header,
        'body' => $body,
        'json' => json_decode($body, true)
    ];
}

// Test 1: Test de login
echo "1. Test de login:\n";
$loginData = [
    'email' => 'admin@ecue.ci',
    'password' => 'password'
];

$response = makeRequest($baseUrl . '/auth/login', 'POST', $loginData);
echo "   Code HTTP: " . $response['code'] . "\n";
if ($response['json']) {
    if (isset($response['json']['data']['token'])) {
        $token = $response['json']['data']['token'];
        echo "   ✓ Login réussi, token obtenu\n";
    } else {
        echo "   ✗ Erreur: " . json_encode($response['json']) . "\n";
        $token = null;
    }
} else {
    echo "   ✗ Réponse invalide\n";
    $token = null;
}

// Test 2: Test de l'endpoint utilisateurs (nécessite auth)
if ($token) {
    echo "\n2. Test de l'endpoint /users:\n";
    $headers = ['Authorization: Bearer ' . $token];
    $response = makeRequest($baseUrl . '/users', 'GET', null, $headers);
    echo "   Code HTTP: " . $response['code'] . "\n";
    if ($response['code'] == 200) {
        echo "   ✓ Accès autorisé\n";
    } else {
        echo "   ✗ Erreur: " . $response['body'] . "\n";
    }
}

// Test 3: Test de l'endpoint organismes
echo "\n3. Test de l'endpoint /organismes:\n";
$response = makeRequest($baseUrl . '/organismes', 'GET');
echo "   Code HTTP: " . $response['code'] . "\n";
if ($response['code'] == 200 && $response['json']) {
    $count = count($response['json']['data'] ?? []);
    echo "   ✓ $count organismes trouvés\n";
} else {
    echo "   ✗ Erreur: " . $response['body'] . "\n";
}

// Test 4: Test de CORS
echo "\n4. Test des headers CORS:\n";
$response = makeRequest($baseUrl . '/organismes', 'OPTIONS');
if (strpos($response['headers'], 'Access-Control-Allow-Origin') !== false) {
    echo "   ✓ Headers CORS présents\n";
} else {
    echo "   ✗ Headers CORS manquants\n";
}

echo "\n=== Fin des tests API ===\n";
