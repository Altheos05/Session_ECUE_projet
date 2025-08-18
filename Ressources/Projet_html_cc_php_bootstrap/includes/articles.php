<?php
// Assurer que les dépendances sont chargées, de manière robuste
include_once __DIR__ . '/../config/connexion.php';
include_once __DIR__ . '/functions.php';

// Récupérer les 5 articles les plus récents
$res = getArticles($connexion, ['limit' => 5]);
?>

<div class="mb-4">
    <h3>Derniers articles de veille</h3>
    <?php if ($res && $res->num_rows > 0): ?>
        <div class="list-group">
            <?php while($row = $res->fetch_assoc()): ?>
                <div class="list-group-item mb-2">
                    <h5 class="mb-1"><?= htmlspecialchars($row['titre']) ?></h5>
                    <small>
                        <b>Domaine :</b> <?= htmlspecialchars($row['nom_domaine']) ?> |
                        <b>Auteur :</b> <?= htmlspecialchars($row['prenom'].' '.$row['nom']) ?> |
                        <b>Date :</b> <?= date('d/m/Y', strtotime($row['date_publication'])) ?>
                    </small>
                    <p class="mb-1"><?= nl2br(htmlspecialchars(mb_strimwidth($row['resume'], 0, 120, '...'))) ?></p>
                    <a href="/pages/article.php?id=<?= $row['id_article'] ?>" class="btn btn-sm btn-info">Voir</a>
                </div>
            <?php endwhile; ?>
        </div>
        <a href="/pages/articles.php" class="btn btn-link mt-2">Voir tous les articles</a>
    <?php else: ?>
        <div class="text-muted">Aucun article pour le moment.</div>
    <?php endif; ?>
</div>
