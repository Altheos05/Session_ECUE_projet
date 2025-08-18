<?php
header('Access-Control-Allow-Origin: http://localhost:3001');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, Accept, Origin, Cache-Control');
header('Access-Control-Allow-Credentials: true');
header('Content-Type: application/json');

// Debug des données reçues
$debug = [
    'REQUEST_METHOD' => $_SERVER['REQUEST_METHOD'],
    'CONTENT_TYPE' => $_SERVER['CONTENT_TYPE'] ?? 'non défini',
    'HTTP_CONTENT_TYPE' => $_SERVER['HTTP_CONTENT_TYPE'] ?? 'non défini',
    'POST' => $_POST,
    'php://input' => file_get_contents('php://input'),
    'json_decode' => json_decode(file_get_contents('php://input'), true),
    'headers' => getallheaders()
];

echo json_encode($debug, JSON_PRETTY_PRINT);
