<?php
include '../includes/verif_session.php';
include '../config/connexion.php';
include '../includes/entete.php';
include '../includes/navbar.php';

$message = "";
$domaines = $connexion->query("SELECT * FROM domaines");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titre = $connexion->real_escape_string($_POST['titre']);
    $url = $connexion->real_escape_string($_POST['url']);
    $resume = $connexion->real_escape_string($_POST['resume']);
    $id_domaine = intval($_POST['id_domaine']);
    $id_utilisateur = $_SESSION['id_utilisateur'];
    $tags = $_POST['tags'];

    $sql = "INSERT INTO articles (id_utilisateur, titre, url, resume, id_domaine) 
            VALUES ($id_utilisateur, '$titre', '$url', '$resume', $id_domaine)";
    if ($connexion->query($sql)) {
        $id_article = $connexion->insert_id;
        // Gestion des tags
        $liste_tags = explode(',', $tags);
        foreach ($liste_tags as $tag) {
            $tag = trim($connexion->real_escape_string($tag));
            if ($tag == '') continue;
            $res = $connexion->query("SELECT id_tag FROM tags WHERE nom_tag = '$tag'");
            if ($res->num_rows == 0) {
                $connexion->query("INSERT INTO tags (nom_tag) VALUES ('$tag')");
                $id_tag = $connexion->insert_id;
            } else {
                $id_tag = $res->fetch_assoc()['id_tag'];
            }
            $connexion->query("INSERT IGNORE INTO article_tags (id_article, id_tag) VALUES ($id_article, $id_tag)");
        }
        header("Location: articles.php");
        exit;
    } else {
        $message = "Erreur lors de l'ajout";
    }
}
?>
<div class="container mt-4">
    <h2>Ajouter un article</h2>
    <?php if($message): ?><div class="alert alert-danger"><?= $message ?></div><?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label>Titre</label>
            <input type="text" name="titre" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>URL</label>
            <input type="url" name="url" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Résumé</label>
            <textarea name="resume" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label>Domaine</label>
            <select name="id_domaine" class="form-control" required>
                <?php while($d = $domaines->fetch_assoc()): ?>
                    <option value="<?= $d['id_domaine'] ?>"><?= htmlspecialchars($d['nom_domaine']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Tags (séparés par une virgule)</label>
            <input type="text" name="tags" class="form-control" placeholder="ex: IA, cybersécurité, cloud">
        </div>
        <button type="submit" class="btn btn-success">Ajouter</button>
    </form>
</div>
<?php include '../includes/pied.php'; ?>
