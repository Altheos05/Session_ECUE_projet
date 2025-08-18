<?php
// Test simple de configuration
header('Content-Type: application/json');

echo json_encode([
    'status' => 'ok',
    'message' => 'Le serveur fonctionne',
    'php_version' => PHP_VERSION,
    'server' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
    'document_root' => $_SERVER['DOCUMENT_ROOT'] ?? 'Unknown',
    'request_uri' => $_SERVER['REQUEST_URI'] ?? 'Unknown'
], JSON_PRETTY_PRINT);
