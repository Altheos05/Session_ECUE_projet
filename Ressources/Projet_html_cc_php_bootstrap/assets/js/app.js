const { createApp } = Vue;

// Application pour la liste des articles
if (document.getElementById('articles-list-app')) {
    createApp({
        data() {
            return {
                articles: [],
                filters: {
                    domaine: '',
                    auteur: '',
                    date_debut: '',
                    date_fin: ''
                },
                loading: true
            };
        },
        mounted() {
            this.fetchArticles();
        },
        methods: {
            fetchArticles() {
                this.loading = true;
                const params = new URLSearchParams(this.filters).toString();
                fetch(`/api/articles.php?${params}`)
                    .then(response => response.json())
                    .then(data => {
                        this.articles = data;
                        this.loading = false;
                    })
                    .catch(error => {
                        console.error('Erreur lors de la récupération des articles:', error);
                        this.loading = false;
                    });
            },
            formatDate(dateString) {
                const options = { year: 'numeric', month: 'long', day: 'numeric' };
                return new Date(dateString).toLocaleDateString('fr-FR', options);
            }
        }
    }).mount('#articles-list-app');
}

// Application pour la page de détail d'un article
if (document.getElementById('article-detail-app')) {
    createApp({
        data() {
            return {
                article: null,
                loading: true,
                newComment: '',
                newTag: '',
                notification: { message: '', type: '' }
            };
        },
        mounted() {
            this.fetchArticleDetails();
        },
        methods: {
            getArticleId() {
                const params = new URLSearchParams(window.location.search);
                return params.get('id');
            },
            fetchArticleDetails() {
                const articleId = this.getArticleId();
                if (!articleId) return;

                this.loading = true;
                fetch(`/api/articles.php?id=${articleId}`)
                    .then(response => response.json())
                    .then(data => {
                        this.article = data;
                        this.loading = false;
                    })
                    .catch(error => {
                        console.error('Erreur:', error);
                        this.loading = false;
                    });
            },
            formatDate(dateString) {
                const options = { year: 'numeric', month: 'long', day: 'numeric' };
                return new Date(dateString).toLocaleDateString('fr-FR', options);
            },
            handleApiResponse(promise, successMessage) {
                promise.then(response => {
                    if (!response.ok) {
                        return response.json().then(err => { throw new Error(err.message || 'Une erreur est survenue') });
                    }
                    return response.json();
                })
                .then(data => {
                    this.showNotification(successMessage, 'success');
                    this.fetchArticleDetails(); // Recharger les données
                })
                .catch(error => {
                    this.showNotification(error.message, 'danger');
                });
            },
            addComment() {
                const articleId = this.getArticleId();
                const formData = new FormData();
                formData.append('id_article', articleId);
                formData.append('contenu', this.newComment);

                const promise = fetch('/api/commentaires.php', { method: 'POST', body: formData });
                this.handleApiResponse(promise, 'Commentaire ajouté !');
                this.newComment = '';
            },
            addTag() {
                const articleId = this.getArticleId();
                const formData = new FormData();
                formData.append('id_article', articleId);
                formData.append('nom_tag', this.newTag);

                const promise = fetch('/api/tags.php', { method: 'POST', body: formData });
                this.handleApiResponse(promise, 'Tag ajouté !');
                this.newTag = '';
            },
            vote(valeur) {
                const articleId = this.getArticleId();
                const formData = new FormData();
                formData.append('id_article', articleId);
                formData.append('valeur', valeur);

                const promise = fetch('/api/votes.php', { method: 'POST', body: formData });
                this.handleApiResponse(promise, 'Vote enregistré !');
            },
            showNotification(message, type) {
                this.notification.message = message;
                this.notification.type = type;
                setTimeout(() => { this.notification.message = ''; }, 3000);
            }
        }
    }).mount('#article-detail-app');
}
