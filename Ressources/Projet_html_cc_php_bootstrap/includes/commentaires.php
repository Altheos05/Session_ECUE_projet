<?php
// $id_article doit être défini avant l'inclusion de ce fichier
if (!isset($id_article)) {
    echo "<div class='alert alert-warning'>Article inconnu</div>";
    return;
}
include_once __DIR__ . '/config/connexion.php';
session_start();

// Récupérer les commentaires de l'article
$coms = $connexion->query(
    "SELECT c.*, u.nom, u.prenom 
     FROM commentaires c 
     JOIN utilisateurs u ON c.id_utilisateur = u.id_utilisateur 
     WHERE c.id_article = $id_article 
     ORDER BY c.date_commentaire DESC"
);
?>

<div class="mb-3">
    <h4>Commentaires</h4>
    <?php if ($coms->num_rows > 0): ?>
        <?php while($c = $coms->fetch_assoc()): ?>
            <div class="border p-2 mb-2">
                <b><?= htmlspecialchars($c['prenom'].' '.$c['nom']) ?></b>
                <span class="text-muted"><?= date('d/m/Y H:i', strtotime($c['date_commentaire'])) ?></span>
                <p><?= nl2br(htmlspecialchars($c['contenu'])) ?></p>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <span class="text-muted">Aucun commentaire</span>
    <?php endif; ?>
</div>

<?php if (isset($_SESSION['id_utilisateur'])): ?>
    <!-- Formulaire d'ajout de commentaire -->
    <form method="post" action="/api/commentaires.php" id="form-ajout-commentaire">
        <input type="hidden" name="id_article" value="<?= $id_article ?>">
        <div class="mb-3">
            <label>Ajouter un commentaire</label>
            <textarea name="contenu" class="form-control" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Envoyer</button>
    </form>
<?php else: ?>
    <div class="text-muted">Connecte-toi pour commenter</div>
<?php endif; ?>
