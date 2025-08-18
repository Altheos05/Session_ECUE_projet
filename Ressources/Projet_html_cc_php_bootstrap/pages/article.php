<?php
include '../includes/entete.php';
include '../includes/navbar.php';
?>

<div id="article-detail-app" class="container mt-4">
    <!-- Indicateur de chargement -->
    <div v-if="loading" class="text-center mt-5">
        <div class="spinner-border" role="status">
            <span class="visually-hidden">Chargement...</span>
        </div>
    </div>

    <!-- Contenu de l'article -->
    <div v-if="!loading && article">
        <!-- Notifications -->
        <div v-if="notification.message" :class="'alert alert-' + notification.type" role="alert">
            {{ notification.message }}
        </div>

        <h2>{{ article.titre }}</h2>
        <p>
            <b>Domaine :</b> {{ article.nom_domaine || 'Non défini' }}<br>
            <b>Auteur :</b> {{ article.nom_auteur }}<br>
            <b>Date :</b> {{ formatDate(article.date_publication) }}
        </p>
        <p><b>Résumé :</b><br>{{ article.resume }}</p>
        <a :href="article.url" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm">Voir l'article original</a>

        <hr>

        <!-- Section Votes -->
        <div class="d-flex align-items-center">
            <button @click="vote('up')" class="btn btn-success me-2">👍 {{ article.votes.up_votes }}</button>
            <button @click="vote('down')" class="btn btn-danger">👎 {{ article.votes.down_votes }}</button>
        </div>

        <hr>

        <!-- Section Tags -->
        <div>
            <h5>Tags</h5>
            <span v-for="tag in article.tags" :key="tag.id_tag" class="badge bg-info me-1">{{ tag.nom_tag }}</span>
            <form @submit.prevent="addTag" class="row g-2 mt-2">
                <div class="col-auto">
                    <input type="text" v-model="newTag" class="form-control form-control-sm" placeholder="Nouveau tag">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary btn-sm">Ajouter</button>
                </div>
            </form>
        </div>

        <hr>

        <!-- Section Commentaires -->
        <div>
            <h5>Commentaires</h5>
            <div v-for="comment in article.commentaires" :key="comment.id_commentaire" class="card mb-2">
                <div class="card-body">
                    <p class="card-text">{{ comment.contenu }}</p>
                    <footer class="blockquote-footer">{{ comment.nom_auteur }} le {{ formatDate(comment.date_commentaire) }}</footer>
                </div>
            </div>
            <form @submit.prevent="addComment" class="mt-3">
                <div class="mb-3">
                    <textarea v-model="newComment" class="form-control" rows="3" placeholder="Votre commentaire..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Commenter</button>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/pied.php'; ?>
