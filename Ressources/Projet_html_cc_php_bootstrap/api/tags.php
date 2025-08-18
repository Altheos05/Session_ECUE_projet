<?php
include '../config/connexion.php';
include '../includes/functions.php';

header('Content-Type: application/json');

// Ajouter un tag à un article (POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_article = intval($_POST['id_article'] ?? 0);
    $nom_tag = trim($_POST['nom_tag'] ?? '');

    if (empty($id_article) || empty($nom_tag)) {
        http_response_code(400);
        echo json_encode(['message' => 'Données manquantes.']);
        exit;
    }

    $result = addTagToArticle($connexion, $id_article, $nom_tag);

    if ($result['success']) {
        http_response_code(201);
        echo json_encode($result);
    } else {
        http_response_code(500);
        echo json_encode($result);
    }
    exit;
}

// Par défaut (GET), lister tous les tags
$res = $connexion->query("SELECT * FROM tags ORDER BY nom_tag");
$tags = [];
if ($res) {
    while($row = $res->fetch_assoc()) {
        $tags[] = $row;
    }
}
echo json_encode($tags);
?>
