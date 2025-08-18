<?php
// $id_article doit être défini avant l'inclusion de ce fichier
if (!isset($id_article)) {
    echo "<div class='alert alert-warning'>Article inconnu</div>";
    return;
}
include_once __DIR__ . '/config/connexion.php';
session_start();

// Récupérer le score des votes
$votes = $connexion->query("SELECT SUM(valeur = 'up') as up, SUM(valeur = 'down') as down FROM votes WHERE id_article = $id_article")->fetch_assoc();
$up = $votes['up'] ?? 0;
$down = $votes['down'] ?? 0;
?>

<div class="mb-3">
    <b>Votes :</b>
    <span class="badge bg-success">👍 <?= $up ?></span>
    <span class="badge bg-danger">👎 <?= $down ?></span>
    <?php if (isset($_SESSION['id_utilisateur'])): ?>
        <form method="post" action="/api/votes.php" class="d-inline">
            <input type="hidden" name="id_article" value="<?= $id_article ?>">
            <button name="valeur" value="up" class="btn btn-outline-success btn-sm">👍</button>
            <button name="valeur" value="down" class="btn btn-outline-danger btn-sm">👎</button>
        </form>
    <?php else: ?>
        <span class="text-muted ms-2">Connecte-toi pour voter</span>
    <?php endif; ?>
</div>
