<?php
session_start();
include '../config/connexion.php';
include '../includes/functions.php';

header('Content-Type: application/json');

// Routeur simple basé sur la méthode HTTP et les paramètres
$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'GET') {
    // Si un ID est passé, on retourne les détails de l'article
    if (isset($_GET['id'])) {
        $id_article = intval($_GET['id']);
        $article = getArticleById($connexion, $id_article);

        if (!$article) {
            http_response_code(404);
            echo json_encode(['message' => 'Article non trouvé.']);
            exit;
        }

        $article['votes'] = getVotesForArticle($connexion, $id_article);
        
        $comments_res = getCommentsForArticle($connexion, $id_article);
        $article['commentaires'] = [];
        if ($comments_res) {
            while($row = $comments_res->fetch_assoc()) {
                $article['commentaires'][] = $row;
            }
        }

        $tags_res = getTagsForArticle($connexion, $id_article);
        $article['tags'] = [];
        if ($tags_res) {
            while($row = $tags_res->fetch_assoc()) {
                $article['tags'][] = $row;
            }
        }

        echo json_encode($article);

    } else {
        // Sinon, on retourne la liste des articles avec les filtres
        $domaine = $_GET['domaine'] ?? null;
        $auteur = $_GET['auteur'] ?? null;
        $date_debut = $_GET['date_debut'] ?? null;
        $date_fin = $_GET['date_fin'] ?? null;

        $articles_res = getArticles($connexion, $domaine, $auteur, $date_debut, $date_fin);
        $articles_list = [];
        if ($articles_res) {
            while ($row = $articles_res->fetch_assoc()) {
                $articles_list[] = $row;
            }
        }
        echo json_encode($articles_list);
    }

} elseif ($method == 'POST') {
    // Gestion de l'ajout d'un article
    $data = $_POST;
    $data['id_utilisateur'] = $_SESSION['id_utilisateur'] ?? null;
    
    $result = addArticle($connexion, $data);
    
    if ($result['success']) {
        http_response_code(201); // Created
        echo json_encode($result);
    } else {
        if ($result['message'] === 'Utilisateur non connecté') {
            http_response_code(401); // Unauthorized
        } else {
            http_response_code(400); // Bad Request
        }
        echo json_encode($result);
    }

} else {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['message' => 'Méthode non autorisée']);
}
?>
