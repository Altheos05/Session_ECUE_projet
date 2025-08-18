<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// On garde les requêtes pour les filtres, car elles sont utiles pour le rendu initial des options
include '../config/connexion.php';
$domaines = $connexion->query("SELECT * FROM domaines ORDER BY nom_domaine");
$auteurs = $connexion->query("SELECT DISTINCT u.id_utilisateur, u.nom FROM utilisateurs u JOIN articles a ON u.id_utilisateur = a.id_utilisateur ORDER BY u.nom");

include '../includes/entete.php';
include '../includes/navbar.php';
?>

<div id="articles-list-app" class="container mt-4">
    <h2>Articles de veille technologique</h2>

    <!-- Formulaire de filtres géré par Vue.js -->
    <form @submit.prevent="fetchArticles" class="mb-4 p-3 bg-light rounded">
        <div class="row g-3">
            <div class="col-md-3">
                <label for="domaine" class="form-label">Domaine</label>
                <select v-model="filters.domaine" id="domaine" class="form-select">
                    <option value="">Tous</option>
                    <?php while($d = $domaines->fetch_assoc()): ?>
                        <option value="<?= $d['id_domaine'] ?>"><?= htmlspecialchars($d['nom_domaine']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label for="auteur" class="form-label">Auteur</label>
                <select v-model="filters.auteur" id="auteur" class="form-select">
                    <option value="">Tous</option>
                    <?php while($a = $auteurs->fetch_assoc()): ?>
                        <option value="<?= $a['id_utilisateur'] ?>"><?= htmlspecialchars($a['nom']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label for="date_debut" class="form-label">Date début</label>
                <input type="date" v-model="filters.date_debut" id="date_debut" class="form-control">
            </div>
            <div class="col-md-2">
                <label for="date_fin" class="form-label">Date fin</label>
                <input type="date" v-model="filters.date_fin" id="date_fin" class="form-control">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Filtrer</button>
            </div>
        </div>
    </form>

    <!-- Indicateur de chargement -->
    <div v-if="loading" class="text-center">
        <div class="spinner-border" role="status">
            <span class="visually-hidden">Chargement...</span>
        </div>
    </div>

    <!-- Liste des articles gérée par Vue.js -->
    <div v-else class="row">
        <div v-if="articles.length > 0" v-for="article in articles" :key="article.id_article" class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">{{ article.titre }}</h5>
                    <h6 class="card-subtitle mb-2 text-muted">Domaine: {{ article.nom_domaine }}</h6>
                    <p class="card-text"><small class="text-muted">Par {{ article.nom_auteur }} le {{ formatDate(article.date_publication) }}</small></p>
                    <a :href="article.url" class="card-link" target="_blank">Lire l'article</a>
                    <a :href="'/pages/article.php?id=' + article.id_article" class="card-link">Voir détails</a>
                </div>
            </div>
        </div>
        <div v-else class="col-12">
            <p class="text-center">Aucun article trouvé pour les filtres sélectionnés.</p>
        </div>
    </div>
</div>

<?php include '../includes/pied.php'; ?>
