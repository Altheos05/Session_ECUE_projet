# Plateforme de Simulation de Budget Participatif Municipal - Côte d'Ivoire 🇨🇮

## 🎯 Description

Plateforme moderne de budget participatif municipal permettant aux citoyens ivoiriens de proposer, voter et suivre les projets de développement de leur commune. Interface avec design glassmorphism, neumorphism et cadres d'images contournés.

## ✨ Fonctionnalités Principales

### 🏛️ **Gestion par Rôles**
- **Citoyens** : Proposition de projets, vote, suivi
- **Municipalité** : Validation des comptes et projets, gestion budgétaire
- **Administrateur** : Modération, journal d'activité, gestion système

### 🎨 **Design Moderne**
- **Glassmorphism** : Effets de verre avec `backdrop-filter`
- **Neumorphism** : Composants avec ombres 3D subtiles
- **Cadres d'images** : Formes hexagonales, circulaires, avec animations
- **Palette ivoirienne** : Orange CI et Vert CI du drapeau national
- **Typographie optimisée** : Inter, Poppins, hiérarchie visuelle

### 🖼️ **Système d'Images Avancé**
- Cadres contournés avec effets visuels
- Images contextuelles (Abidjan, infrastructures, éducation, santé)
- Animations fluides et micro-interactions
- Responsive design adaptatif

## 🚀 Technologies

### Frontend
- **Vue 3** + Composition API
- **Pinia** pour la gestion d'état
- **Vue Router** avec protection par rôles
- **Bootstrap 5** + CSS custom avancé
- **Vite** pour le build

### Backend
- **PHP 8+** avec architecture MVC
- **API RESTful** avec authentification JWT
- **MySQL** avec migrations et seeders
- **CORS** configuré pour le frontend

### Design System
- CSS Variables pour la cohérence
- Animations CSS keyframes
- Glassmorphism et neumorphism
- Patterns géométriques ivoiriens

## 📁 Structure du Projet

```
budget-participatif-municipal/
├── frontend/
│   ├── src/
│   │   ├── assets/css/
│   │   │   ├── design-system.css
│   │   │   ├── advanced-design.css
│   │   │   ├── enhanced-typography.css
│   │   │   └── image-frames.css
│   │   ├── components/
│   │   │   └── DesignShowcase.vue
│   │   ├── views/
│   │   └── stores/
│   └── package.json
├── backend/
│   ├── api/
│   ├── config/
│   ├── core/
│   └── database/
└── README.md
```

## 🎨 Showcase Design

Visitez `/design-showcase` pour voir :
- Cadres d'images avec effets glassmorphism
- Formes géométriques (hexagone, cercle, losange)
- Animations et micro-interactions
- Palette de couleurs ivoirienne
- Typographie moderne

## 🛠️ Installation

### Frontend
```bash
cd frontend
npm install
npm run dev
```

### Backend
```bash
cd backend
# Configurer la base de données dans config/database.php
# Importer database/schema.sql et seeder_complete.sql
php -S localhost:8000 -t .
```

## 🎯 Fonctionnalités par Rôle

### 👤 Citoyen
- Inscription avec justificatifs (CNI + facture)
- Soumission de projets avec budget
- Vote sur les projets validés
- Centre de notifications
- Suivi des projets

### 🏛️ Municipalité
- Validation des comptes citoyens
- Gestion des projets (validation/refus)
- Configuration du budget municipal
- Dashboard avec statistiques

### 👨‍💼 Administrateur
- Journal d'activité complet
- Modération et suspension
- Gestion des utilisateurs
- Maintenance système

## 🌍 Contexte Ivoirien

- **Commune** : Abidjan avec quartiers spécifiques
- **Devise** : FCFA avec formatage français
- **Couleurs** : Orange et vert du drapeau ivoirien
- **Patterns** : Motifs Kente et géométrie africaine
- **Images** : Contexte urbain d'Abidjan

## 📱 Responsive Design

- Mobile-first avec breakpoints modernes
- Animations adaptées aux performances
- Glassmorphism allégé sur mobile
- Navigation tactile optimisée

## ♿ Accessibilité

- Contraste WCAG AA/AAA
- Navigation clavier complète
- Support `prefers-reduced-motion`
- Alt texts contextuels
- Focus visible avec couleurs ivoiriennes

## 🔐 Sécurité

- Authentification JWT
- Validation côté client et serveur
- Protection CSRF
- Sanitisation des données
- Contrôle d'accès par rôles

## 👥 Équipe

- **Kouadio Samuel Ange** - Lead Developer
- **Koffi Emi Ange Marshall** - Frontend Developer  
- **Adouko Ange Sylva** - Backend Developer

## 📄 Licence

Projet académique - ECUE Développement Web

---

**Slogan** : *"Participez, Décidez, Transformez"* 🇨🇮

## Description
Plateforme permettant aux citoyens de proposer et voter pour des projets municipaux dans une enveloppe budgétaire limitée.

## Technologies
- **Backend** : PHP 8.x + MySQL
- **Frontend** : Vue.js 3 + Vite + Tailwind CSS + Bootstrap
- **Devise** : FCFA
- **API** : REST

## Rôles Utilisateurs
- **Citoyen** : Soumettre projets, voter, feedback
- **Municipalité** : Valider comptes, gérer budget, valider/refuser projets
- **Administrateur** : Surveillance, gestion contenus, journal d'activité

## Structure du Projet
```
budget-participatif-municipal/
├── backend/                 # API PHP + MySQL
├── frontend/               # Application Vue.js
├── database/              # Scripts SQL
└── docs/                  # Documentation
```

## Installation
Instructions à venir...

## Développement
MVP visé en 7 jours avec fonctionnalités essentielles.
