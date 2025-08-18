<?php

function getArticles(mysqli $connexion, $domaine = null, $auteur = null, $date_debut = null, $date_fin = null) {
    $sql = "SELECT a.*, u.nom, u.prenom, d.nom_domaine 
            FROM articles a
            JOIN utilisateurs u ON a.id_utilisateur = u.id_utilisateur
            LEFT JOIN domaines d ON a.id_domaine = d.id_domaine";
    
    $where = [];
    $params = [];
    $types = '';

    if ($domaine) {
        $where[] = "a.id_domaine = ?";
        $params[] = $domaine;
        $types .= 'i';
    }
    if ($auteur) {
        $where[] = "a.id_utilisateur = ?";
        $params[] = $auteur;
        $types .= 'i';
    }
    if ($date_debut) {
        $where[] = "a.date_publication >= ?";
        $params[] = $date_debut;
        $types .= 's';
    }
    if ($date_fin) {
        $where[] = "a.date_publication <= ?";
        $params[] = $date_fin;
        $types .= 's';
    }

    if (count($where) > 0) {
        $sql .= " WHERE " . implode(' AND ', $where);
    }
    
    $sql .= " ORDER BY a.date_publication DESC";

    if (!empty($options['limit'])) {
        $sql .= " LIMIT ?";
        $params[] = $options['limit'];
        $types .= 'i';
    }

    $stmt = $connexion->prepare($sql);
    if ($stmt === false) {
        // En production, il faudrait loguer cette erreur et non l'afficher
        error_log('Erreur de préparation de la requête: ' . $connexion->error);
        return false;
    }

    if (count($params) > 0) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    return $stmt->get_result();
}

function addArticle(mysqli $connexion, array $data) {
    if (!isset($data['id_utilisateur'])) {
        return ['success' => false, 'message' => 'Utilisateur non connecté'];
    }

    $sql = "INSERT INTO articles (id_utilisateur, titre, url, resume, id_domaine) 
            VALUES (?, ?, ?, ?, ?)";
            
    $stmt = $connexion->prepare($sql);
    if ($stmt === false) {
        error_log('Erreur de préparation de la requête: ' . $connexion->error);
        return ['success' => false, 'message' => 'Erreur serveur.'];
    }

    $stmt->bind_param(
        "isssi",
        $data['id_utilisateur'],
        $data['titre'],
        $data['url'],
        $data['resume'],
        $data['id_domaine']
    );

    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'Article ajouté avec succès'];
    } else {
        error_log('Erreur d\'exécution de la requête: ' . $stmt->error);
        return ['success' => false, 'message' => 'Erreur lors de l\'ajout.'];
    }
}

// --- Fonctions pour les Tags ---
function addTagToArticle(mysqli $connexion, int $id_article, string $nom_tag) {
    // 1. Trouver ou créer le tag
    $stmt = $connexion->prepare("SELECT id_tag FROM tags WHERE nom_tag = ?");
    $stmt->bind_param('s', $nom_tag);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $id_tag = $result->fetch_assoc()['id_tag'];
    } else {
        $stmt = $connexion->prepare("INSERT INTO tags (nom_tag) VALUES (?)");
        $stmt->bind_param('s', $nom_tag);
        $stmt->execute();
        $id_tag = $connexion->insert_id;
    }

    // 2. Lier le tag à l'article (ignore les doublons)
    $stmt = $connexion->prepare("INSERT IGNORE INTO article_tags (id_article, id_tag) VALUES (?, ?)");
    $stmt->bind_param('ii', $id_article, $id_tag);
    if ($stmt->execute()) {
        return ['success' => true, 'id_tag' => $id_tag];
    } else {
        return ['success' => false, 'message' => 'Erreur lors de la liaison du tag.'];
    }
}

// --- Fonctions pour les Commentaires ---
function addComment(mysqli $connexion, array $data) {
    if (!isset($data['id_utilisateur'])) {
        return ['success' => false, 'message' => 'Utilisateur non connecté'];
    }
    $sql = "INSERT INTO commentaires (id_article, id_utilisateur, contenu) VALUES (?, ?, ?)";
    $stmt = $connexion->prepare($sql);
    $stmt->bind_param('iis', $data['id_article'], $data['id_utilisateur'], $data['contenu']);

    if ($stmt->execute()) {
        return ['success' => true, 'id_commentaire' => $connexion->insert_id];
    } else {
        return ['success' => false, 'message' => 'Erreur lors de l\'ajout du commentaire.'];
    }
}

// --- Fonctions pour les Votes ---
function addVote(mysqli $connexion, array $data) {
    if (!isset($data['id_utilisateur'])) {
        return ['success' => false, 'message' => 'Utilisateur non connecté'];
    }

    // Vérifier si un vote existe déjà
    $stmt = $connexion->prepare("SELECT id_vote FROM votes WHERE id_article = ? AND id_utilisateur = ?");
    $stmt->bind_param('ii', $data['id_article'], $data['id_utilisateur']);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        return ['success' => false, 'message' => 'Vous avez déjà voté pour cet article.'];
    }

    $sql = "INSERT INTO votes (id_article, id_utilisateur, valeur) VALUES (?, ?, ?)";
    $stmt = $connexion->prepare($sql);
    $stmt->bind_param('iis', $data['id_article'], $data['id_utilisateur'], $data['valeur']);

    if ($stmt->execute()) {
        return ['success' => true];
    } else {
        return ['success' => false, 'message' => 'Erreur lors de l\'ajout du vote.'];
    }
}

// --- Fonctions pour le Tableau de Bord ---
function getArticlesForUser(mysqli $connexion, int $id_utilisateur) {
    $sql = "SELECT * FROM articles WHERE id_utilisateur = ? ORDER BY date_publication DESC";
    $stmt = $connexion->prepare($sql);
    $stmt->bind_param('i', $id_utilisateur);
    $stmt->execute();
    return $stmt->get_result();
}

function getVotesForUser(mysqli $connexion, int $id_utilisateur) {
    $sql = "SELECT v.*, a.titre FROM votes v JOIN articles a ON v.id_article = a.id_article WHERE v.id_utilisateur = ? ORDER BY v.date_vote DESC";
    $stmt = $connexion->prepare($sql);
    $stmt->bind_param('i', $id_utilisateur);
    $stmt->execute();
    return $stmt->get_result();
}

function getArticleById($connexion, $id_article) {
    $sql = "SELECT a.*, CONCAT(u.prenom, ' ', u.nom) AS nom_auteur, d.nom_domaine 
            FROM articles a
            JOIN utilisateurs u ON a.id_utilisateur = u.id_utilisateur
            LEFT JOIN domaines d ON a.id_domaine = d.id_domaine
            WHERE a.id_article = ?";
    $stmt = $connexion->prepare($sql);
    if (!$stmt) return null;
    $stmt->bind_param('i', $id_article);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function getVotesForArticle($connexion, $id_article) {
    $sql = "SELECT 
                (SELECT COUNT(*) FROM votes WHERE id_article = ? AND valeur = 'up') as up_votes,
                (SELECT COUNT(*) FROM votes WHERE id_article = ? AND valeur = 'down') as down_votes";
    $stmt = $connexion->prepare($sql);
    if (!$stmt) return ['up_votes' => 0, 'down_votes' => 0];
    $stmt->bind_param('ii', $id_article, $id_article);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function getCommentsForArticle($connexion, $id_article) {
    $sql = "SELECT c.*, CONCAT(u.prenom, ' ', u.nom) AS nom_auteur 
            FROM commentaires c
            JOIN utilisateurs u ON c.id_utilisateur = u.id_utilisateur
            WHERE c.id_article = ?
            ORDER BY c.date_commentaire DESC";
    $stmt = $connexion->prepare($sql);
    if (!$stmt) return false;
    $stmt->bind_param('i', $id_article);
    $stmt->execute();
    return $stmt->get_result();
}

function getTagsForArticle($connexion, $id_article) {
    $sql = "SELECT t.id_tag, t.nom_tag 
            FROM tags t
            JOIN article_tags at ON t.id_tag = at.id_tag
            WHERE at.id_article = ?";
    $stmt = $connexion->prepare($sql);
    if (!$stmt) return false;
    $stmt->bind_param('i', $id_article);
    $stmt->execute();
    return $stmt->get_result();
}

?>
