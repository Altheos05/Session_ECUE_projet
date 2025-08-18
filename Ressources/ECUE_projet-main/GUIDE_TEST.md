# Guide de Test de l'Application ECUE

## 🚀 État des Serveurs

### Backend (PHP)
- **URL** : http://localhost:8080
- **API Base** : http://localhost:8080/api
- **Status** : ✅ En cours d'exécution

### Frontend (Vue.js)
- **URL** : http://localhost:5173
- **Status** : ✅ En cours d'exécution

## 📝 Tests à Effectuer

### 1. Test de l'API Backend

#### Test de santé
Ouvrez votre navigateur et visitez :
```
http://localhost:8080/test.php
```

#### Test des endpoints
```
http://localhost:8080/api/organismes
```

### 2. Test de Connexion

1. Ouvrez l'application frontend : http://localhost:5173
2. Cliquez sur "Se connecter"
3. Utilisez ces identifiants :
   - **Email** : admin@ecue.ci
   - **Mot de passe** : password

### 3. Tests Fonctionnels

#### En tant qu'Admin
- ✅ Visualiser le tableau de bord
- ✅ Gérer les utilisateurs
- ✅ Gérer les organismes
- ✅ Voir toutes les demandes
- ✅ Configurer les règles métier

#### En tant que Demandeur
- ✅ Créer une nouvelle demande
- ✅ Voir mes demandes
- ✅ Modifier mes demandes (statut brouillon)

#### En tant qu'Instructeur
- ✅ Voir les demandes assignées
- ✅ Évaluer les demandes
- ✅ Changer le statut des demandes

## 🔍 Vérifications Importantes

### CORS
Les headers CORS sont configurés pour permettre les requêtes depuis :
- http://localhost:5173 (Frontend Vue.js)
- http://localhost:3000 (Alternative)

### Authentification JWT
- Les tokens sont stockés dans localStorage
- Durée de vie : 1 heure (access), 7 jours (refresh)
- Renouvellement automatique

### Base de Données
Tables peuplées :
- utilisateurs : 8 enregistrements
- organismes : 10 enregistrements  
- demandes : 3 enregistrements
- enveloppes_budgetaires : 4 enregistrements

## ⚠️ Problèmes Courants et Solutions

### Erreur CORS
**Symptôme** : "Access to XMLHttpRequest blocked by CORS policy"
**Solution** : Vérifiez que le backend est bien démarré sur le port 8080

### Erreur 404 sur l'API
**Symptôme** : "404 Not Found" sur les appels API
**Solution** : Vérifiez que l'URL de l'API dans .env.development est correcte

### Erreur d'authentification
**Symptôme** : "401 Unauthorized"
**Solution** : Effacez le localStorage et reconnectez-vous

### Page blanche
**Symptôme** : L'application ne se charge pas
**Solution** : Ouvrez la console du navigateur (F12) et vérifiez les erreurs

## 📊 URLs de Test Rapide

### Backend
- API Health : http://localhost:8080/test.php
- Organismes : http://localhost:8080/api/organismes
- Login Test : Utilisez Postman ou curl

### Frontend  
- Accueil : http://localhost:5173
- Login : http://localhost:5173/login
- Dashboard : http://localhost:5173/dashboard (après connexion)

## 🛠️ Commandes Utiles

### Redémarrer le Backend
```bash
# Fermez la fenêtre PowerShell du backend
cd backend/public
php -S localhost:8080
```

### Redémarrer le Frontend
```bash
# Fermez la fenêtre PowerShell du frontend
cd frontend
npm run dev
```

### Réinitialiser la Base de Données
```bash
cd backend
php fix_database.php
```

### Vérifier les Logs
- Backend : Regardez la console PowerShell du serveur PHP
- Frontend : Ouvrez la console du navigateur (F12)

## ✅ Checklist de Validation

- [ ] Le backend répond sur http://localhost:8080
- [ ] Le frontend se charge sur http://localhost:5173
- [ ] La page de connexion s'affiche
- [ ] La connexion avec admin@ecue.ci fonctionne
- [ ] Le dashboard s'affiche après connexion
- [ ] Les organismes se chargent dans les listes
- [ ] Les demandes s'affichent correctement
- [ ] La création d'une nouvelle demande fonctionne
- [ ] La déconnexion fonctionne

## 📞 Support

Si vous rencontrez des problèmes :
1. Vérifiez les logs dans les consoles PowerShell
2. Consultez RESOLUTION_BUGS.md pour les bugs connus
3. Vérifiez que tous les services sont démarrés
4. Essayez de redémarrer les serveurs
