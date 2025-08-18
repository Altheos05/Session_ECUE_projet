<template>
  <div class="ejustice-homepage">
    <!-- Le header E-justice sera géré par App.vue -->

    <!-- Hero Section E-justice -->
    <section class="ejustice-hero">
      <div class="ejustice-container">
        <div class="hero-content">
          <div class="hero-text">
            <h1 class="hero-title">
              Bienvenue sur le Portail du Budget Participatif Municipal
            </h1>
            <p class="hero-subtitle">
              Grâce à cette plateforme, soumettez vos projets, votez et suivez leur réalisation en toute transparence.
            </p>
            <p class="hero-subtitle lead mb-5">
              Participez activement aux décisions budgétaires de votre commune. 
              Proposez, votez et suivez la réalisation des projets qui vous tiennent à cœur dans un environnement numérique sécurisé.
            </p>
            <!-- Actions E-justice -->
            <div class="ejustice-actions">
              <router-link to="/auth?mode=inscription" class="ejustice-btn ejustice-btn-primary ejustice-btn-lg">
                Créer un compte
              </router-link>
              <router-link to="/auth" class="ejustice-btn ejustice-btn-outline ejustice-btn-lg">
                Se connecter
              </router-link>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Statistiques E-justice -->
    <div class="ejustice-stats">
      <div class="stat-item">
        <div class="stat-number">{{ stats.totalProjets || 0 }}</div>
        <div class="stat-label">Projets soumis</div>
      </div>
      <div class="stat-item">
        <div class="stat-number">{{ formatMontant(stats.budgetTotal || 0) }}</div>
        <div class="stat-label">Budget total</div>
      </div>
      <div class="stat-item">
        <div class="stat-number">{{ stats.totalVotes || 0 }}</div>
        <div class="stat-label">Votes exprimés</div>
      </div>
    </div>

    <!-- Features Section -->
    <section class="features-section py-5 bg-light">
      <div class="container-fluid max-w-7xl mx-auto px-4 px-lg-12">
        <div class="services-grid">
          <div class="service-card">
            <div class="service-icon">
              <i class="bi bi-file-earmark-text"></i>
            </div>
            <h3 class="service-title">Projet d'Infrastructure</h3>
            <p class="service-description">Soumettez vos projets d'amélioration des infrastructures locales</p>
            <router-link to="/dashboard/soumettre-projet" class="ejustice-btn ejustice-btn-primary">Nouvelle demande</router-link>
          </div>
        </div>
      </div>
    </section>

    <!-- Services E-justice -->
    <section id="features" class="ejustice-services">
      <div class="ejustice-container">
        <div class="section-header">
          <h2 class="section-title">FAIRE UNE DEMANDE DE PROJET</h2>
          <p class="section-subtitle">Tous vos projets, disponibles en un seul endroit...</p>
        </div>
        <div class="row g-4">
          <div v-for="project in recentProjects" :key="project.id" class="col-lg-4 col-md-6">
            <div class="project-card h-100 bg-white rounded-3 shadow-sm overflow-hidden">
              <div class="project-header p-4 border-bottom">
                <div class="d-flex justify-content-between align-items-start mb-2">
                  <h5 class="project-title fw-bold mb-0">{{ project.title }}</h5>
                  <span class="project-budget badge bg-primary fs-6">{{ formatCurrency(project.budget) }}</span>
                </div>
              </div>
              <div class="project-body p-4">
                <p class="project-description text-muted mb-3">{{ project.description }}</p>
                <div class="project-meta d-flex justify-content-between align-items-center">
                  <div class="project-votes text-muted">
                    <i class="bi bi-hand-thumbs-up me-1"></i>
                    {{ project.votes || 0 }} votes
                  </div>
                  <span class="badge" :class="getStatusClass(project.status)">
                    {{ getStatusLabel(project.status) }}
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="row mt-5">
          <div class="col-12 text-center">
            <router-link to="/projects" class="btn btn-primary btn-lg px-4 py-3">
              Voir tous les projets
              <i class="bi bi-arrow-right ms-2"></i>
            </router-link>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section py-5 bg-primary text-white">
      <div class="container-fluid max-w-7xl mx-auto px-4 px-lg-12">
        <div class="row">
          <div class="col-12 text-center">
            <h2 class="display-5 fw-bold mb-4">Rejoignez la démocratie participative numérique</h2>
            <p class="lead mb-5">
              Votre voix compte ! Participez aux décisions qui façonnent l'avenir de votre commune dans un environnement sécurisé et transparent.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-3">
              <router-link to="/register" class="btn btn-light btn-lg px-4 py-3">
                <i class="bi bi-person-plus me-2"></i>
                Créer mon compte
              </router-link>
              <router-link to="/about" class="btn btn-outline-light btn-lg px-4 py-3">
                <i class="bi bi-info-circle me-2"></i>
                En savoir plus
              </router-link>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="footer bg-dark text-white py-5">
      <div class="container-fluid max-w-7xl mx-auto px-4 px-lg-12">
        <div class="row">
          <div class="col-lg-4 mb-4">
            <h5 class="fw-bold mb-3">Budget Participatif Municipal</h5>
            <p class="text-muted">Plateforme numérique sécurisée pour la participation citoyenne aux décisions budgétaires municipales.</p>
          </div>
          <div class="col-lg-2 col-md-6 mb-4">
            <h6 class="fw-bold mb-3">Navigation</h6>
            <ul class="list-unstyled">
              <li><router-link to="/projects" class="text-muted text-decoration-none">Projets</router-link></li>
              <li><router-link to="/vote" class="text-muted text-decoration-none">Voter</router-link></li>
              <li><router-link to="/about" class="text-muted text-decoration-none">À propos</router-link></li>
            </ul>
          </div>
          <div class="col-lg-2 col-md-6 mb-4">
            <h6 class="fw-bold mb-3">Compte</h6>
            <ul class="list-unstyled">
              <li><router-link to="/login" class="text-muted text-decoration-none">Se connecter</router-link></li>
              <li><router-link to="/register" class="text-muted text-decoration-none">S'inscrire</router-link></li>
            </ul>
          </div>
          <div class="col-lg-4 mb-4">
            <h6 class="fw-bold mb-3">Contact</h6>
            <p class="text-muted mb-1">
              <i class="bi bi-envelope me-2"></i>
              contact@budget-participatif.ci
            </p>
            <p class="text-muted">
              <i class="bi bi-telephone me-2"></i>
              +225 XX XX XX XX XX
            </p>
          </div>
        </div>
        <hr class="my-4">
        <div class="row">
          <div class="col-12 text-center">
            <p class="text-muted mb-0">
              2024 Budget Participatif Municipal. Tous droits réservés.
            </p>
          </div>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'

// Reactive data
const stats = ref({
  totalProjects: 0,
  totalVotes: 0,
  totalCitizens: 0
})

const recentProjects = ref([])
const isLoading = ref(false)

// Methods
const loadStats = async () => {
  try {
    const response = await fetch('/api/stats.php')
    const data = await response.json()
    
    if (data.success) {
      stats.value = data.stats
    }
  } catch (error) {
    console.error('Erreur lors du chargement des statistiques:', error)
    // Valeurs par défaut
    stats.value = {
      totalProjects: 156,
      totalVotes: 2847,
      totalCitizens: 1205
    }
  }
}

const loadRecentProjects = async () => {
  try {
    const projetsResponse = await fetch('/api/projets.php?action=recents&limite=6');
    const data = await projetsResponse.json()
    
    if (data.success) {
      recentProjects.value = data.projets
    }
  } catch (error) {
    console.error('Erreur lors du chargement des projets récents:', error)
    // Projets d'exemple
    recentProjects.value = [
      {
        id: 1,
        title: 'Rénovation du marché central',
        description: 'Modernisation complète du marché central avec nouveaux étals et système d\'évacuation.',
        category: 'Infrastructure',
        budget: 25000000,
        votes: 234,
        status: 'approved'
      },
      {
        id: 2,
        title: 'Éclairage public rue des Écoles',
        description: 'Installation de lampadaires LED sur toute la longueur de la rue des Écoles.',
        category: 'Éclairage',
        budget: 8500000,
        votes: 189,
        status: 'voting'
      },
      {
        id: 3,
        title: 'Terrain de sport multidisciplinaire',
        description: 'Construction d\'un terrain polyvalent pour basketball, volleyball et football.',
        category: 'Sport',
        budget: 15000000,
        votes: 156,
        status: 'proposed'
      }
    ]
  }
}

const getStatusClass = (status) => {
  const classes = {
    'proposed': 'ej-status-proposed',
    'voting': 'ej-status-voting',
    'approved': 'ej-status-approved',
    'in_progress': 'ej-status-progress',
    'completed': 'ej-status-completed',
    'rejected': 'ej-status-rejected'
  }
  return classes[status] || 'ej-status-proposed'
}

const getStatusLabel = (status) => {
  const labels = {
    'proposed': 'Proposé',
    'voting': 'En vote',
    'approved': 'Approuvé',
    'in_progress': 'En cours',
    'completed': 'Terminé',
    'rejected': 'Rejeté'
  }
  return labels[status] || 'Proposé'
}

const formatCurrency = (amount) => {
  return new Intl.NumberFormat('fr-FR').format(amount)
}

// Lifecycle
onMounted(() => {
  loadStats()
  loadRecentProjects()
})
</script>

<style scoped>
/* Import du système de design E-justice */
@import '@/assets/css/ejustice-design-system.css';

.ejustice-homepage {
  font-family: var(--ejustice-font-family);
  line-height: 1.6;
  color: var(--ejustice-dark);
}

/* Hero Section E-justice */
.ejustice-hero {
  background: var(--ejustice-white);
  padding: var(--ejustice-spacing-xxl) 0;
  text-align: center;
  border-bottom: 1px solid var(--ejustice-border);
}

.hero-title {
  font-size: var(--ejustice-font-size-xxl);
  font-weight: 700;
  color: var(--ejustice-dark);
  margin-bottom: var(--ejustice-spacing-lg);
  line-height: 1.2;
}

.hero-subtitle {
  font-size: var(--ejustice-font-size-lg);
  color: var(--ejustice-gray-medium);
  margin-bottom: var(--ejustice-spacing-xl);
  max-width: 800px;
  margin-left: auto;
  margin-right: auto;
}

.ejustice-actions {
  display: flex;
  gap: var(--ejustice-spacing-md);
  justify-content: center;
  flex-wrap: wrap;
}

/* Statistiques E-justice */
.ejustice-stats {
  display: flex;
  justify-content: center;
  gap: var(--ejustice-spacing-xl);
  padding: var(--ejustice-spacing-xl) 0;
  background: var(--ejustice-gray-light);
  border-bottom: 1px solid var(--ejustice-border);
}

.stat-item {
  text-align: center;
  padding: var(--ejustice-spacing-lg);
}

.stat-number {
  font-size: var(--ejustice-font-size-xxl);
  font-weight: 700;
  color: var(--ejustice-orange);
  display: block;
  margin-bottom: var(--ejustice-spacing-sm);
}

.stat-label {
  font-size: var(--ejustice-font-size-sm);
  color: var(--ejustice-gray-medium);
  font-weight: 500;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

/* Services E-justice */
.ejustice-services {
  padding: var(--ejustice-spacing-xxl) 0;
  background: var(--ejustice-white);
}

.section-header {
  text-align: center;
  margin-bottom: var(--ejustice-spacing-xl);
}

.section-title {
  font-size: var(--ejustice-font-size-xl);
  font-weight: 700;
  color: var(--ejustice-dark);
  margin-bottom: var(--ejustice-spacing-sm);
}

.section-subtitle {
  font-size: var(--ejustice-font-size-base);
  color: var(--ejustice-gray-medium);
}

.services-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: var(--ejustice-spacing-xl);
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 var(--ejustice-spacing-xl);
}

.service-card {
  background: var(--ejustice-white);
  border-radius: var(--ejustice-radius-md);
  padding: var(--ejustice-spacing-xl);
  text-align: center;
  border: 2px solid var(--ejustice-border);
  transition: var(--ejustice-transition);
  box-shadow: var(--ejustice-shadow-sm);
}

.service-card:hover {
  transform: translateY(-4px);
  box-shadow: var(--ejustice-shadow-lg);
  border-color: var(--ejustice-orange);
}

.service-icon {
  width: 60px;
  height: 60px;
  background: var(--ejustice-orange);
  border-radius: var(--ejustice-radius-md);
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto var(--ejustice-spacing-lg);
  color: var(--ejustice-white);
  font-size: 1.5rem;
}

.service-title {
  font-size: var(--ejustice-font-size-lg);
  font-weight: 600;
  color: var(--ejustice-dark);
  margin-bottom: var(--ejustice-spacing-md);
}

.service-description {
  color: var(--ejustice-gray-medium);
  line-height: 1.6;
  margin-bottom: var(--ejustice-spacing-lg);
}

/* Responsive design */
@media (max-width: 768px) {
  .hero-title {
    font-size: var(--ejustice-font-size-xl);
  }
  
  .hero-subtitle {
    font-size: var(--ejustice-font-size-base);
  }
  
  .ejustice-actions {
    flex-direction: column;
    align-items: center;
  }
  
  .ejustice-actions .ejustice-btn {
    width: 100%;
    max-width: 300px;
  }
  
  .ejustice-stats {
    flex-direction: column;
    gap: var(--ejustice-spacing-md);
  }
  
  .services-grid {
    grid-template-columns: 1fr;
    gap: var(--ejustice-spacing-lg);
    padding: 0 var(--ejustice-spacing-md);
  }
  
  .service-card {
    padding: var(--ejustice-spacing-lg);
  }
}

@media (max-width: 480px) {
  .hero-title {
    font-size: var(--ejustice-font-size-lg);
  }
  
  .stat-number {
    font-size: var(--ejustice-font-size-xl);
  }
  
  .service-icon {
    width: 50px;
    height: 50px;
    font-size: 1.25rem;
  }
}

/* Utilities */
.max-w-7xl {
  max-width: 80rem;
}

.min-vh-75 {
  min-height: 75vh;
}

/* E-justice Design System Variables */
:root {
  --ej-primary-orange: #f77f00;
  --ej-white: #ffffff;
  --ej-gray-50: #f9fafb;
  --ej-gray-200: #e5e7eb;
  --ej-gray-600: #4b5563;
  --ej-gray-900: #111827;
  --ej-border-radius: 0.5rem;
  --ej-border-radius-lg: 1rem;
  --ej-shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
  --ej-shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
  --ej-shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
  --ej-transition: all 0.3s ease;
}

/* Container utilities */
.px-lg-12 {
  padding-left: 3rem;
  padding-right: 3rem;
}

/* Header styles */
#header {
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  background: white !important;
}

.logo-svg {
  height: 40px;
}

.navbar-nav .nav-link {
  color: var(--ej-gray-900);
  font-weight: 500;
  padding: 0.5rem 1rem;
  transition: color 0.3s ease;
}

.navbar-nav .nav-link:hover {
  color: var(--ej-primary-orange);
}

/* Hero section */
.bg-gradient-primary {
  background: linear-gradient(135deg, var(--ej-primary-orange) 0%, #ff9500 100%);
}

/* Stats grid */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1.5rem;
  margin-top: 2rem;
}

.stat-card {
  padding: 2rem 1.5rem;
  border-radius: var(--ej-border-radius-lg);
  text-align: center;
  box-shadow: var(--ej-shadow-md);
  transition: var(--ej-transition);
}

.stat-card:hover {
  transform: translateY(-5px);
  box-shadow: var(--ej-shadow-lg);
}

.stat-number {
  font-size: 2.5rem;
  font-weight: 700;
  line-height: 1;
  margin-bottom: 0.5rem;
}

.stat-label {
  font-size: 0.875rem;
  color: var(--ej-gray-600);
  font-weight: 500;
}

/* Feature cards */
.feature-card {
  transition: var(--ej-transition);
  border: 1px solid var(--ej-gray-200);
}

.feature-card:hover {
  transform: translateY(-5px);
  box-shadow: var(--ej-shadow-lg);
  border-color: var(--ej-primary-orange);
}

/* Step cards */
.step-card {
  padding: 2rem 1rem;
  transition: var(--ej-transition);
}

.step-card:hover {
  transform: translateY(-3px);
}

.step-number {
  width: 3rem;
  height: 3rem;
  font-size: 1.25rem;
  font-weight: 700;
}

/* Project cards */
.project-card {
  transition: var(--ej-transition);
  border: 1px solid var(--ej-gray-200);
}

.project-card:hover {
  transform: translateY(-3px);
  box-shadow: var(--ej-shadow-lg);
  border-color: var(--ej-primary-orange);
}

.project-header {
  background-color: var(--ej-gray-50);
}

.project-title {
  color: var(--ej-gray-900);
  line-height: 1.4;
}

.project-description {
  line-height: 1.6;
}

/* Status badges */
.badge.bg-success { background-color: #28a745 !important; }
.badge.bg-primary { background-color: var(--ej-primary-orange) !important; }
.badge.bg-warning { background-color: #ffc107 !important; }
.badge.bg-secondary { background-color: #6c757d !important; }
.badge.bg-danger { background-color: #dc3545 !important; }

/* CTA section */
.cta-section {
  background: linear-gradient(135deg, var(--ej-primary-orange) 0%, #ff9500 100%);
}

/* Footer */
.footer {
  background-color: #1f2937 !important;
}

.footer .text-muted {
  color: #9ca3af !important;
}

.footer a:hover {
  color: var(--ej-primary-orange) !important;
}

/* Buttons */
.btn-primary {
  background-color: var(--ej-primary-orange);
  border-color: var(--ej-primary-orange);
  font-weight: 500;
}

.btn-primary:hover {
  background-color: #e6720a;
  border-color: #e6720a;
}

.btn-outline-primary {
  color: var(--ej-primary-orange);
  border-color: var(--ej-primary-orange);
  font-weight: 500;
}

.btn-outline-primary:hover {
  background-color: var(--ej-primary-orange);
  border-color: var(--ej-primary-orange);
}

.btn-light {
  background-color: white;
  border-color: white;
  color: var(--ej-primary-orange);
  font-weight: 500;
}

.btn-light:hover {
  background-color: #f8f9fa;
  border-color: #f8f9fa;
  color: var(--ej-primary-orange);
}

.btn-outline-light:hover {
  background-color: white;
  border-color: white;
  color: var(--ej-primary-orange);
}

/* Typography */
.display-4, .display-5 {
  font-family: 'SF Pro Display', -apple-system, BlinkMacSystemFont, sans-serif;
  font-weight: 700;
}

.lead {
  font-size: 1.125rem;
  line-height: 1.6;
}

/* Responsive design */
@media (max-width: 768px) {
  .px-lg-12 {
    padding-left: 1rem;
    padding-right: 1rem;
  }
  
  .hero-title {
    font-size: 2rem !important;
  }
  
  .stats-grid {
    grid-template-columns: 1fr;
    gap: 1rem;
  }
  
  .stat-card {
    padding: 1.5rem 1rem;
  }
  
  .stat-number {
    font-size: 2rem;
  }
  
  .step-number {
    width: 2.5rem;
    height: 2.5rem;
    font-size: 1rem;
  }
  
  .display-5 {
    font-size: 2rem !important;
  }
  
  .auth-buttons {
    flex-direction: column;
    gap: 0.5rem;
  }
  
  .hero-actions {
    flex-direction: column;
    align-items: stretch;
  }
  
  .hero-actions .btn {
    text-align: center;
  }
}

@media (max-width: 992px) {
  .navbar-nav {
    display: none !important;
  }
}

/* Animations */
@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.feature-card,
.step-card,
.project-card {
  animation: fadeInUp 0.6s ease-out;
}

/* Focus states for accessibility */
.btn:focus,
.nav-link:focus {
  box-shadow: 0 0 0 3px rgba(247, 127, 0, 0.25);
}

/* Custom utilities */
.text-primary {
  color: var(--ej-primary-orange) !important;
}

.bg-primary {
  background-color: var(--ej-primary-orange) !important;
}

.border-primary {
  border-color: var(--ej-primary-orange) !important;
}
</style>
