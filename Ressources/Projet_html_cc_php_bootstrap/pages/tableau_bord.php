<?php
session_start();
if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: connexion.php");
    exit;
}
include '../config/connexion.php';
include '../includes/functions.php'; // Inclure les fonctions
include '../includes/entete.php';
include '../includes/navbar.php';

$id_utilisateur = $_SESSION['id_utilisateur'];

// Utiliser les fonctions sécurisées
$mes_articles = getArticlesForUser($connexion, $id_utilisateur);
$mes_votes = getVotesForUser($connexion, $id_utilisateur);
?>
<div class="container mt-4">
    <h2>Mon tableau de bord</h2>
    
    <div class="row">
        <div class="col-md-6">
            <h4>Mes articles publiés</h4>
            <ul class="list-group">
                <?php if ($mes_articles && $mes_articles->num_rows > 0): ?>
                    <?php while($a = $mes_articles->fetch_assoc()): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <a href="article.php?id=<?= $a['id_article'] ?>"><?= htmlspecialchars($a['titre']) ?></a>
                            <span class="badge bg-primary rounded-pill"><?= date('d/m/Y', strtotime($a['date_publication'])) ?></span>
                        </li>
                    <?php endwhile; ?>
                <?php else: ?>
                    <li class="list-group-item">Vous n'avez publié aucun article.</li>
                <?php endif; ?>
            </ul>
        </div>
        <div class="col-md-6">
            <h4>Mes votes récents</h4>
            <ul class="list-group">
                <?php if ($mes_votes && $mes_votes->num_rows > 0): ?>
                    <?php while($v = $mes_votes->fetch_assoc()): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>
                                <?= $v['valeur'] == 'up' ? '👍' : '👎' ?> sur 
                                <a href="article.php?id=<?= $v['id_article'] ?>"><?= htmlspecialchars($v['titre']) ?></a>
                            </span>
                            <span class="badge bg-secondary rounded-pill"><?= date('d/m/Y', strtotime($v['date_vote'])) ?></span>
                        </li>
                    <?php endwhile; ?>
                <?php else: ?>
                    <li class="list-group-item">Vous n'avez pas encore voté.</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>
<?php include '../includes/pied.php'; ?>
