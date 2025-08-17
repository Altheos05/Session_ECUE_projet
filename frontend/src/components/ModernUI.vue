<template>
  <div class="modern-ui-showcase">
    <!-- Header avec design moderne -->
    <header class="modern-header">
      <div class="container">
        <div class="modern-header-content">
          <div class="modern-brand">
            <div class="modern-brand-icon">
              <i class="bi bi-bank2"></i>
            </div>
            <div class="modern-brand-text">
              <h1 class="text-h4">Budget Participatif</h1>
              <p class="text-caption">Municipal - Côte d'Ivoire</p>
            </div>
          </div>
          
          <nav class="modern-nav hidden-mobile">
            <a href="#" class="modern-nav-item">Accueil</a>
            <a href="#" class="modern-nav-item">Projets</a>
            <a href="#" class="modern-nav-item">Vote</a>
            <a href="#" class="modern-nav-item">Simulation</a>
          </nav>
          
          <div class="modern-actions">
            <button class="btn btn-outline-orange btn-sm">
              <i class="bi bi-bell"></i>
            </button>
            <button class="btn btn-primary">
              <i class="bi bi-person-circle me-2"></i>
              Mon Compte
            </button>
          </div>
        </div>
      </div>
    </header>

    <!-- Section Hero moderne -->
    <section class="modern-hero">
      <div class="container">
        <div class="grid-responsive lg-2 items-center">
          <div class="modern-hero-content animate-slide-up">
            <h1 class="text-display text-gradient-primary mb-6">
              Transformez Votre Ville
            </h1>
            <p class="text-body-lg text-secondary mb-8">
              Participez activement au développement de votre commune. 
              Proposez vos idées, votez pour les projets qui vous tiennent à cœur 
              et suivez leur réalisation en temps réel.
            </p>
            
            <!-- Statistiques Hero -->
            <div class="hero-stats grid-responsive sm-3 mb-8">
              <div class="stat-card animate-scale-in animate-delay-100">
                <div class="stat-card-content">
                  <div class="stat-number">{{ formatNumber(budgetTotal) }}</div>
                  <div class="stat-label">Budget Total FCFA</div>
                </div>
                <div class="stat-icon">
                  <i class="bi bi-currency-dollar"></i>
                </div>
              </div>
              
              <div class="stat-card animate-scale-in animate-delay-200">
                <div class="stat-card-content">
                  <div class="stat-number">{{ projetsCount }}</div>
                  <div class="stat-label">Projets Soumis</div>
                </div>
                <div class="stat-icon">
                  <i class="bi bi-lightbulb"></i>
                </div>
              </div>
              
              <div class="stat-card animate-scale-in animate-delay-300">
                <div class="stat-card-content">
                  <div class="stat-number">{{ votesCount }}</div>
                  <div class="stat-label">Votes Exprimés</div>
                </div>
                <div class="stat-icon">
                  <i class="bi bi-hand-thumbs-up"></i>
                </div>
              </div>
            </div>
            
            <!-- Actions CTA -->
            <div class="hero-actions">
              <button class="btn btn-primary btn-lg">
                <i class="bi bi-plus-circle me-2"></i>
                Proposer un Projet
              </button>
              <button class="btn btn-outline btn-lg">
                <i class="bi bi-eye me-2"></i>
                Découvrir les Projets
              </button>
            </div>
          </div>
          
          <!-- Visualisation moderne -->
          <div class="modern-hero-visual animate-slide-left animate-delay-500">
            <div class="visual-container">
              <!-- Graphique circulaire animé -->
              <div class="donut-chart">
                <svg viewBox="0 0 200 200">
                  <defs>
                    <linearGradient id="donutGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                      <stop offset="0%" style="stop-color:var(--orange-ci);stop-opacity:1" />
                      <stop offset="100%" style="stop-color:var(--vert-ci);stop-opacity:1" />
                    </linearGradient>
                  </defs>
                  <circle cx="100" cy="100" r="80" fill="none" stroke="var(--gray-200)" stroke-width="20"/>
                  <circle 
                    cx="100" 
                    cy="100" 
                    r="80" 
                    fill="none" 
                    stroke="url(#donutGradient)" 
                    stroke-width="20"
                    stroke-dasharray="377"
                    :stroke-dashoffset="377 - (377 * budgetUsagePercent / 100)"
                    stroke-linecap="round"
                    class="donut-chart-segment"
                  />
                </svg>
                <div class="donut-chart-center">
                  <div class="donut-chart-value">{{ budgetUsagePercent }}%</div>
                  <div class="donut-chart-label">Budget Utilisé</div>
                </div>
              </div>
              
              <!-- Éléments décoratifs flottants -->
              <div class="floating-elements">
                <div class="floating-element animate-float" style="top: 10%; left: 20%;">
                  <i class="bi bi-lightbulb-fill text-orange"></i>
                </div>
                <div class="floating-element animate-float animate-delay-200" style="top: 60%; right: 10%;">
                  <i class="bi bi-people-fill text-vert"></i>
                </div>
                <div class="floating-element animate-float animate-delay-300" style="bottom: 20%; left: 10%;">
                  <i class="bi bi-graph-up text-gradient-primary"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Section Projets avec cards modernes -->
    <section class="modern-projects">
      <div class="container">
        <div class="section-header text-center mb-16">
          <h2 class="text-h2 text-primary mb-4">Projets en Vedette</h2>
          <p class="text-body-lg text-secondary max-w-2xl mx-auto">
            Découvrez les initiatives citoyennes qui transforment notre commune
          </p>
        </div>
        
        <!-- Filtres interactifs -->
        <div class="projects-filters mb-8">
          <div class="tabs-container">
            <div class="tabs-nav">
              <button 
                v-for="filter in projectFilters" 
                :key="filter.id"
                @click="activeFilter = filter.id"
                :class="['tabs-nav-item', { active: activeFilter === filter.id }]"
              >
                <i :class="filter.icon + ' me-2'"></i>
                {{ filter.label }}
              </button>
            </div>
          </div>
        </div>
        
        <!-- Grid de projets -->
        <div class="projects-grid grid-responsive lg-3">
          <div 
            v-for="project in filteredProjects" 
            :key="project.id"
            class="project-card animate-slide-up"
          >
            <div class="project-card-header">
              <div class="project-card-meta">
                <span class="project-card-author">
                  <i class="bi bi-person-circle me-1"></i>
                  {{ project.author }}
                </span>
                <span class="project-card-location">
                  <i class="bi bi-geo-alt me-1"></i>
                  {{ project.location }}
                </span>
              </div>
              
              <h3 class="project-card-title">{{ project.title }}</h3>
              <p class="project-card-description">{{ project.description }}</p>
              
              <!-- Progress bar du budget -->
              <div class="project-progress mb-4">
                <div class="progress-indicator">
                  <div class="progress-indicator-header">
                    <span class="progress-indicator-title">Budget Demandé</span>
                    <span class="progress-indicator-value">{{ formatCurrency(project.budget) }}</span>
                  </div>
                  <div class="progress-indicator-bar">
                    <div 
                      class="progress-indicator-fill"
                      :style="{ width: project.fundingPercent + '%' }"
                    ></div>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="project-card-footer">
              <div class="project-stats">
                <span class="project-stat">
                  <i class="bi bi-heart text-error"></i>
                  {{ project.likes }}
                </span>
                <span class="project-stat">
                  <i class="bi bi-chat text-info"></i>
                  {{ project.comments }}
                </span>
                <span class="project-stat">
                  <i class="bi bi-hand-thumbs-up text-success"></i>
                  {{ project.votes }}
                </span>
              </div>
              
              <div class="project-actions">
                <span :class="['project-status-badge', project.status]">
                  {{ getStatusLabel(project.status) }}
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Section Processus avec stepper -->
    <section class="modern-process">
      <div class="container">
        <div class="section-header text-center mb-16">
          <h2 class="text-h2 text-primary mb-4">Comment Participer ?</h2>
          <p class="text-body-lg text-secondary">
            Un processus simple et transparent en 4 étapes
          </p>
        </div>
        
        <div class="stepper">
          <div 
            v-for="(step, index) in processSteps" 
            :key="step.id"
            :class="['stepper-step', { 
              active: currentStep === index + 1,
              completed: currentStep > index + 1 
            }]"
          >
            <div class="stepper-number">
              <i v-if="currentStep > index + 1" class="bi bi-check"></i>
              <span v-else>{{ index + 1 }}</span>
            </div>
            <div class="stepper-label">{{ step.label }}</div>
          </div>
        </div>
        
        <div class="process-details mt-16">
          <div class="grid-responsive lg-4">
            <div 
              v-for="(step, index) in processSteps" 
              :key="step.id"
              class="process-card animate-slide-up"
              :style="{ animationDelay: (index * 100) + 'ms' }"
            >
              <div class="process-icon">
                <i :class="step.icon"></i>
              </div>
              <h3 class="text-h5 mb-3">{{ step.title }}</h3>
              <p class="text-body-sm text-secondary">{{ step.description }}</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Toast Notifications -->
    <div class="toast-container-responsive">
      <div 
        v-for="notification in notifications" 
        :key="notification.id"
        :class="['toast', notification.type]"
      >
        <div class="toast-icon">
          <i :class="getNotificationIcon(notification.type)"></i>
        </div>
        <div class="toast-content">
          <div class="toast-title">{{ notification.title }}</div>
          <div class="toast-message">{{ notification.message }}</div>
        </div>
        <button @click="removeNotification(notification.id)" class="toast-close">
          <i class="bi bi-x"></i>
        </button>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue'

export default {
  name: 'ModernUI',
  setup() {
    // État réactif
    const budgetTotal = ref(100000000)
    const projetsCount = ref(45)
    const votesCount = ref(1247)
    const budgetUsagePercent = ref(68)
    const activeFilter = ref('all')
    const currentStep = ref(2)
    const notifications = ref([])

    // Filtres de projets
    const projectFilters = ref([
      { id: 'all', label: 'Tous', icon: 'bi-grid' },
      { id: 'education', label: 'Éducation', icon: 'bi-mortarboard' },
      { id: 'sante', label: 'Santé', icon: 'bi-heart-pulse' },
      { id: 'infrastructure', label: 'Infrastructure', icon: 'bi-building' },
      { id: 'environnement', label: 'Environnement', icon: 'bi-tree' }
    ])

    // Projets exemple
    const projects = ref([
      {
        id: 1,
        title: 'Rénovation École Primaire Adjamé',
        description: 'Modernisation complète des salles de classe et des équipements pédagogiques pour améliorer les conditions d\'apprentissage.',
        author: 'Kouamé Jean',
        location: 'Adjamé',
        budget: 15000000,
        fundingPercent: 85,
        likes: 234,
        comments: 45,
        votes: 189,
        status: 'valide',
        category: 'education'
      },
      {
        id: 2,
        title: 'Construction Dispensaire Yopougon',
        description: 'Création d\'un centre de santé de proximité pour améliorer l\'accès aux soins dans le quartier.',
        author: 'Koffi Marie',
        location: 'Yopougon',
        budget: 25000000,
        fundingPercent: 72,
        likes: 189,
        comments: 67,
        votes: 156,
        status: 'en_verification',
        category: 'sante'
      },
      {
        id: 3,
        title: 'Aménagement Espaces Verts',
        description: 'Création de jardins publics et d\'aires de jeux pour enfants dans plusieurs quartiers de la commune.',
        author: 'Diallo Fatou',
        location: 'Cocody',
        budget: 8000000,
        fundingPercent: 45,
        likes: 156,
        comments: 32,
        votes: 98,
        status: 'soumis',
        category: 'environnement'
      }
    ])

    // Étapes du processus
    const processSteps = ref([
      {
        id: 1,
        label: 'Inscription',
        title: 'Créez votre compte',
        description: 'Inscrivez-vous avec vos justificatifs et attendez la validation.',
        icon: 'bi-person-plus'
      },
      {
        id: 2,
        label: 'Proposition',
        title: 'Proposez vos idées',
        description: 'Soumettez vos projets avec un budget détaillé.',
        icon: 'bi-lightbulb'
      },
      {
        id: 3,
        label: 'Vote',
        title: 'Votez pour les projets',
        description: 'Sélectionnez les projets qui vous tiennent à cœur.',
        icon: 'bi-hand-thumbs-up'
      },
      {
        id: 4,
        label: 'Réalisation',
        title: 'Suivez la réalisation',
        description: 'Consultez l\'avancement des projets sélectionnés.',
        icon: 'bi-check-circle'
      }
    ])

    // Projets filtrés
    const filteredProjects = computed(() => {
      if (activeFilter.value === 'all') {
        return projects.value
      }
      return projects.value.filter(project => project.category === activeFilter.value)
    })

    // Méthodes utilitaires
    const formatNumber = (number) => {
      return new Intl.NumberFormat('fr-FR').format(number)
    }

    const formatCurrency = (amount) => {
      return new Intl.NumberFormat('fr-FR').format(amount) + ' FCFA'
    }

    const getStatusLabel = (status) => {
      const labels = {
        'valide': 'Validé',
        'en_verification': 'En vérification',
        'soumis': 'Soumis',
        'rejete': 'Rejeté'
      }
      return labels[status] || status
    }

    const getNotificationIcon = (type) => {
      const icons = {
        'success': 'bi-check-circle',
        'warning': 'bi-exclamation-triangle',
        'error': 'bi-x-circle',
        'info': 'bi-info-circle'
      }
      return icons[type] || 'bi-info-circle'
    }

    const addNotification = (notification) => {
      const id = Date.now()
      notifications.value.push({ ...notification, id })
      
      // Auto-remove after 5 seconds
      setTimeout(() => {
        removeNotification(id)
      }, 5000)
    }

    const removeNotification = (id) => {
      const index = notifications.value.findIndex(n => n.id === id)
      if (index > -1) {
        notifications.value.splice(index, 1)
      }
    }

    // Démonstration des notifications
    onMounted(() => {
      setTimeout(() => {
        addNotification({
          type: 'success',
          title: 'Bienvenue !',
          message: 'Interface moderne chargée avec succès'
        })
      }, 1000)
    })

    return {
      budgetTotal,
      projetsCount,
      votesCount,
      budgetUsagePercent,
      activeFilter,
      currentStep,
      notifications,
      projectFilters,
      projects,
      processSteps,
      filteredProjects,
      formatNumber,
      formatCurrency,
      getStatusLabel,
      getNotificationIcon,
      addNotification,
      removeNotification
    }
  }
}
</script>

<style scoped>
/* Styles spécifiques au composant */
.modern-ui-showcase {
  min-height: 100vh;
  background: var(--gray-50);
}

.modern-header {
  background: white;
  box-shadow: var(--shadow);
  border-bottom: 1px solid var(--gray-200);
  position: sticky;
  top: 0;
  z-index: 100;
}

.modern-header-content {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: var(--space-lg) 0;
}

.modern-brand {
  display: flex;
  align-items: center;
  gap: var(--space-md);
}

.modern-brand-icon {
  width: 3rem;
  height: 3rem;
  background: var(--gradient-primary);
  border-radius: var(--radius-lg);
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-size: 1.5rem;
}

.modern-brand-text h1 {
  margin: 0;
  line-height: 1.2;
}

.modern-brand-text p {
  margin: 0;
  opacity: 0.7;
}

.modern-nav {
  display: flex;
  gap: var(--space-xl);
}

.modern-nav-item {
  color: var(--gray-600);
  text-decoration: none;
  font-weight: 500;
  transition: color var(--transition-normal);
  position: relative;
}

.modern-nav-item:hover {
  color: var(--orange-ci);
}

.modern-nav-item::after {
  content: '';
  position: absolute;
  bottom: -8px;
  left: 0;
  right: 0;
  height: 2px;
  background: var(--gradient-primary);
  transform: scaleX(0);
  transition: transform var(--transition-normal);
}

.modern-nav-item:hover::after {
  transform: scaleX(1);
}

.modern-actions {
  display: flex;
  align-items: center;
  gap: var(--space-md);
}

.modern-hero {
  padding: var(--space-4xl) 0;
  background: linear-gradient(135deg, var(--gray-50) 0%, white 100%);
  position: relative;
  overflow: hidden;
}

.modern-hero::before {
  content: '';
  position: absolute;
  top: 0;
  right: 0;
  width: 50%;
  height: 100%;
  background: var(--gradient-soft);
  opacity: 0.3;
  border-radius: 50% 0 0 50%;
}

.modern-hero-content {
  position: relative;
  z-index: 2;
}

.hero-stats {
  margin-bottom: var(--space-2xl);
}

.hero-actions {
  display: flex;
  gap: var(--space-lg);
  flex-wrap: wrap;
}

.modern-hero-visual {
  position: relative;
  z-index: 1;
}

.visual-container {
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
  height: 400px;
}

.floating-elements {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
}

.floating-element {
  position: absolute;
  width: 3rem;
  height: 3rem;
  background: white;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.5rem;
  box-shadow: var(--shadow-lg);
}

.modern-projects {
  padding: var(--space-4xl) 0;
}

.section-header {
  margin-bottom: var(--space-4xl);
}

.projects-filters {
  margin-bottom: var(--space-2xl);
}

.projects-grid {
  gap: var(--space-xl);
}

.project-stats {
  display: flex;
  gap: var(--space-md);
}

.project-stat {
  display: flex;
  align-items: center;
  gap: var(--space-xs);
  font-size: 0.875rem;
  color: var(--gray-600);
}

.project-actions {
  margin-left: auto;
}

.modern-process {
  padding: var(--space-4xl) 0;
  background: white;
}

.process-details {
  margin-top: var(--space-4xl);
}

.process-card {
  text-align: center;
  padding: var(--space-xl);
  background: var(--gray-50);
  border-radius: var(--radius-lg);
  transition: all var(--transition-normal);
}

.process-card:hover {
  background: white;
  box-shadow: var(--shadow-lg);
  transform: translateY(-4px);
}

.process-icon {
  width: 4rem;
  height: 4rem;
  background: var(--gradient-primary);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 2rem;
  color: white;
  margin: 0 auto var(--space-lg);
}

@media (max-width: 768px) {
  .modern-header-content {
    flex-direction: column;
    gap: var(--space-lg);
  }
  
  .modern-nav {
    order: 3;
    width: 100%;
    justify-content: center;
  }
  
  .hero-actions {
    flex-direction: column;
  }
  
  .hero-actions .btn {
    width: 100%;
  }
}
</style>
