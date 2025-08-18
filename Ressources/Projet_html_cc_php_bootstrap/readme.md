# Portail de veille technologique collaborative

Projet étudiant minimaliste en PHP/MySQL, Bootstrap.

## Fonctionnalités

- Inscription/connexion
- Partage d’articles de veille (lien, résumé, domaine, tags)
- Commentaires et votes sur les articles
- Tableau de bord personnel
- Filtres par domaine, auteur, date

## Installation

1. Cloner le projet ou copier les fichiers sur votre serveur local (XAMPP, WAMP…)
2. Importer le fichier `veille_techno.sql` dans phpMyAdmin
3. Modifier `config/connexion.php` si besoin (identifiants MySQL)
4. Accéder à `index.php` via votre navigateur

## Structure

- `config/connexion.php` : connexion à la base
- `includes/` : entête, pied, navbar, modules dynamiques
- `pages/` : pages principales
- `api/` : scripts AJAX (articles, votes, commentaires, tags)
- `assets/` : CSS, JS, images

## Base de données

Voir le fichier `veille_techno.sql` pour la structure.

## Auteurs

- [Votre nom]
