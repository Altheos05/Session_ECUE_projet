<?php
// $id_article doit être défini avant l'inclusion de ce fichier
if (!isset($id_article)) {
    echo "<div class='alert alert-warning'>Article inconnu</div>";
    return;
}
include_once __DIR__ . '/config/connexion.php';

// Récupérer les tags de l'article
$tags = $connexion->query(
    "SELECT t.nom_tag 
     FROM article_tags at 
     JOIN tags t ON at.id_tag = t.id_tag 
     WHERE at.id_article = $id_article
     ORDER BY t.nom_tag"
);
?>

<div class="mb-3">
    <b>Tags :</b>
    <?php if ($tags->num_rows > 0): ?>
        <?php while($tag = $tags->fetch_assoc()): ?>
            <span class="badge bg-secondary"><?= htmlspecialchars($tag['nom_tag']) ?></span>
        <?php endwhile; ?>
    <?php else: ?>
        <span class="text-muted">Aucun tag</span>
    <?php endif; ?>
</div>

<?php if (isset($_SESSION['id_utilisateur'])): ?>
    <!-- Formulaire d'ajout de tag -->
    <form method="post" action="/api/tags.php" class="d-flex mb-2" style="max-width:300px;">
        <input type="hidden" name="id_article" value="<?= $id_article ?>">
        <input type="text" name="nom_tag" class="form-control form-control-sm me-2" placeholder="Ajouter un tag..." required>
        <button type="submit" class="btn btn-sm btn-primary">Ajouter</button>
    </form>
<?php endif; ?>
