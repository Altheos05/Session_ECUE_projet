<?php
session_start();
include '../config/connexion.php';
include '../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['message' => 'Méthode non autorisée.']);
    exit;
}

$data = $_POST;
$data['id_utilisateur'] = $_SESSION['id_utilisateur'] ?? null;
$data['valeur'] = ($data['valeur'] == 'up') ? 'up' : 'down';

$result = addVote($connexion, $data);

if ($result['success']) {
    http_response_code(201);
    echo json_encode($result);
} else {
    if ($result['message'] === 'Utilisateur non connecté') {
        http_response_code(401);
    } else {
        // Pour les autres erreurs comme 'déjà voté'
        http_response_code(409); // Conflict
    }
    echo json_encode($result);
}
?>
