# TodoList - Refonte Authentification et Déploiement Render

## 🎯 Objectif Principal
Remplacer le système JWT par les sessions PHP natives et préparer le projet pour un déploiement sur Render.

## 📋 TodoList Détaillée

### 1. **Migration JWT vers Sessions PHP** 🔐

#### 1.1 Configuration des Sessions
- [ ] Créer `backend/config/session.php` avec configuration sécurisée
  - [ ] Paramétrer `session.cookie_httponly = true`
  - [ ] Paramétrer `session.cookie_secure = true` (pour HTTPS)
  - [ ] Paramétrer `session.cookie_samesite = 'Strict'`
  - [ ] Définir un nom de session personnalisé
  - [ ] Configurer la durée de vie des sessions
  - [ ] Configurer le stockage des sessions (fichiers ou base de données)

#### 1.2 Refonte du système d'authentification
- [ ] Modifier `backend/api/login.php`
  - [ ] Retirer la génération JWT
  - [ ] Implémenter `session_start()` et `session_regenerate_id()`
  - [ ] Stocker les données utilisateur dans `$_SESSION`
  - [ ] Retourner un cookie de session sécurisé
  
- [ ] Créer `backend/api/logout.php`
  - [ ] Détruire la session
  - [ ] Nettoyer les cookies
  
- [ ] Modifier `backend/core/auth.php`
  - [ ] Remplacer la vérification JWT par vérification de session
  - [ ] Adapter `require_auth()` pour les sessions
  - [ ] Adapter `check_permission()` pour les sessions

#### 1.3 Suppression des dépendances JWT
- [ ] Supprimer `backend/src/Auth/JWTManager.php`
- [ ] Supprimer `backend/api/refresh_token.php`
- [ ] Supprimer `backend/test_jwt_auth.php`
- [ ] Retirer `firebase/php-jwt` de composer.json
- [ ] Exécuter `composer update`

#### 1.4 Mise à jour du middleware
- [ ] Refactorer `backend/middleware/auth_middleware.php`
  - [ ] Vérifier l'existence et la validité de la session
  - [ ] Gérer l'expiration des sessions
  - [ ] Implémenter la régénération d'ID de session

### 2. **Adaptation de tous les endpoints API** 🔄

#### 2.1 Endpoints publics (pas de modification)
- [x] `backend/api/register.php`
- [x] `backend/cors_headers.php`

#### 2.2 Endpoints protégés à modifier
- [ ] `backend/api/admin/get_business_rules.php`
- [ ] `backend/api/admin/get_dashboard_stats.php`
- [ ] `backend/api/admin/get_users.php`
- [ ] `backend/api/admin/get_operations_history.php`
- [ ] `backend/api/users/toggle-status.php`
- [ ] `backend/api/check_user.php`
- [ ] `backend/api/create_demande.php`
- [ ] `backend/api/create_organisme.php`
- [ ] `backend/api/delete_demande.php`
- [ ] `backend/api/evaluer_demande.php`
- [ ] `backend/api/get_business_rules.php`
- [ ] `backend/api/get_current_user.php`
- [ ] `backend/api/get_dashboard_stats.php`
- [ ] `backend/api/get_demande_attachments.php`
- [ ] `backend/api/get_demande_by_id.php`
- [ ] `backend/api/get_demande_pdf.php`
- [ ] `backend/api/get_demande_versions.php`
- [ ] `backend/api/get_demandes.php`
- [ ] `backend/api/get_notifications.php`
- [ ] `backend/api/get_organismes.php`
- [ ] `backend/api/get_users.php`
- [ ] `backend/api/mark_notification_read.php`
- [ ] `backend/api/toggle_business_rule.php`
- [ ] `backend/api/update_demande.php`
- [ ] `backend/api/update_demande_status.php`
- [ ] `backend/api/update_user.php`

Pour chaque endpoint :
- Retirer la vérification du header `Authorization`
- Ajouter `session_start()` au début
- Vérifier `$_SESSION['user_id']` au lieu du token
- Adapter la récupération des données utilisateur

### 3. **Gestion des CORS et Cookies** 🍪

- [ ] Modifier `backend/cors_headers.php`
  - [ ] S'assurer que `Access-Control-Allow-Credentials: true`
  - [ ] Vérifier les origines autorisées
  - [ ] Adapter pour l'environnement Render

- [ ] Créer un système de gestion des environnements
  - [ ] Développement (localhost)
  - [ ] Production (Render)

### 4. **Préparation pour Render** 🚀

#### 4.1 Configuration environnement
- [ ] Créer `.env.example` avec toutes les variables nécessaires
  ```
  # Database
  DB_HOST=
  DB_NAME=
  DB_USER=
  DB_PASS=
  
  # Session
  SESSION_NAME=ecue_session
  SESSION_LIFETIME=3600
  
  # Environment
  APP_ENV=production
  APP_URL=
  
  # Mail
  MAIL_HOST=
  MAIL_PORT=
  MAIL_USERNAME=
  MAIL_PASSWORD=
  MAIL_FROM=
  ```

#### 4.2 Configuration base de données
- [ ] Adapter `backend/config/database.php` pour PostgreSQL (Render utilise PostgreSQL)
- [ ] Créer un script de migration MySQL vers PostgreSQL
- [ ] Tester la compatibilité des requêtes SQL

#### 4.3 Fichiers de déploiement
- [ ] Créer `render.yaml` pour la configuration Render
- [ ] Créer `build.sh` pour les commandes de build
- [ ] Créer `start.sh` pour le démarrage de l'application

### 5. **Sécurité et Optimisations** 🔒

#### 5.1 Sécurité des sessions
- [ ] Implémenter la protection CSRF
- [ ] Ajouter des limites de taux (rate limiting)
- [ ] Implémenter la journalisation des connexions
- [ ] Ajouter la détection de sessions multiples

#### 5.2 Optimisations
- [ ] Configurer le cache OPcache
- [ ] Optimiser les requêtes SQL
- [ ] Implémenter la compression Gzip
- [ ] Minimiser les assets

### 6. **Tests et Documentation** 📝

#### 6.1 Tests
- [ ] Créer des tests unitaires pour les sessions
- [ ] Tester tous les endpoints avec le nouveau système
- [ ] Tester les scénarios de timeout de session
- [ ] Tester la compatibilité cross-origin

#### 6.2 Documentation
- [ ] Mettre à jour le README.md
- [ ] Documenter le nouveau flow d'authentification
- [ ] Créer un guide de déploiement Render
- [ ] Documenter les variables d'environnement

### 7. **Résolution des problèmes existants** 🐛

- [ ] Corriger les erreurs de connexion à la base de données
- [ ] Résoudre les problèmes de CORS
- [ ] Fixer les problèmes de permissions de fichiers
- [ ] Corriger les erreurs de syntaxe PHP
- [ ] Vérifier la cohérence des types de données

### 8. **Frontend - Adaptations nécessaires** 💻

- [ ] Modifier la gestion de l'authentification
  - [ ] Retirer le stockage du token JWT
  - [ ] Implémenter la gestion des cookies de session
  - [ ] Adapter les intercepteurs HTTP
  - [ ] Gérer les redirections sur expiration de session

## 📅 Ordre de priorité suggéré

1. **Phase 1** : Configuration des sessions et refonte login/logout
2. **Phase 2** : Migration de tous les endpoints
3. **Phase 3** : Tests et corrections
4. **Phase 4** : Préparation Render
5. **Phase 5** : Documentation et déploiement

## ⚠️ Points d'attention

- Les sessions PHP nécessitent que les cookies soient activés côté client
- Render utilise PostgreSQL par défaut, pas MySQL
- Les sessions sur Render nécessitent un stockage persistant (Redis ou base de données)
- HTTPS est obligatoire en production pour les cookies sécurisés
- Le frontend devra inclure les credentials dans toutes les requêtes

## 🔧 Commandes utiles

```bash
# Nettoyer les dépendances
composer remove firebase/php-jwt

# Vérifier la syntaxe PHP
find backend -name "*.php" -exec php -l {} \;

# Tester localement avec HTTPS
php -S localhost:8000 -t backend/public
```

Cette refonte permettra d'avoir un système plus simple, plus standard et mieux adapté au déploiement sur Render.
