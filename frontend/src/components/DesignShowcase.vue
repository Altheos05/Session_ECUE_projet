<template>
  <div class="design-showcase">
    <!-- Header avec glassmorphism -->
    <header class="glass-navbar sticky top-0 z-50">
      <div class="container mx-auto px-6 py-4">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-gradient-to-r from-orange-ci to-vert-ci rounded-xl flex items-center justify-center">
              <i class="bi bi-bank2 text-white text-xl"></i>
            </div>
            <div>
              <h1 class="heading-widget text-white">Budget Participatif</h1>
              <p class="text-micro text-white/70">Design Moderne - Côte d'Ivoire</p>
            </div>
          </div>
          
          <nav class="hidden md:flex items-center gap-8">
            <a href="#" class="text-white/80 hover:text-white transition-colors">Accueil</a>
            <a href="#" class="text-white/80 hover:text-white transition-colors">Projets</a>
            <a href="#" class="text-white/80 hover:text-white transition-colors">Vote</a>
            <button class="btn-creative">
              <i class="bi bi-person-circle me-2"></i>
              Mon Compte
            </button>
          </nav>
        </div>
      </div>
    </header>

    <!-- Section Hero avec animations -->
    <section class="relative min-h-screen flex items-center overflow-hidden">
      <!-- Patterns africains en arrière-plan -->
      <div class="pattern-kente absolute inset-0"></div>
      <div class="morphing-shape absolute top-20 right-20 w-64 h-64 opacity-20"></div>
      
      <div class="container mx-auto px-6 relative z-10">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
          <div class="space-y-8">
            <h1 class="heading-hero text-gradient-animated">
              Transformez Votre Commune
            </h1>
            <p class="text-lead">
              Découvrez notre interface moderne avec des effets visuels avancés, 
              une typographie soignée et des animations fluides pour une expérience 
              utilisateur exceptionnelle.
            </p>
            
            <!-- Statistiques avec glassmorphism -->
            <div class="grid grid-cols-3 gap-6">
              <div class="glass-card p-6 text-center hover-lift">
                <div class="stat-number-typography text-gradient-primary">{{ formatNumber(stats.budget) }}</div>
                <div class="stat-label-typography">Budget FCFA</div>
              </div>
              <div class="glass-card p-6 text-center hover-lift">
                <div class="stat-number-typography text-gradient-primary">{{ stats.projets }}</div>
                <div class="stat-label-typography">Projets</div>
              </div>
              <div class="glass-card p-6 text-center hover-lift">
                <div class="stat-number-typography text-gradient-primary">{{ stats.votes }}</div>
                <div class="stat-label-typography">Votes</div>
              </div>
            </div>
            
            <!-- Boutons créatifs -->
            <div class="flex flex-wrap gap-4">
              <button class="btn-creative btn-lg ripple-effect">
                <i class="bi bi-plus-circle me-2"></i>
                Proposer un Projet
              </button>
              <button class="btn-wave btn-lg">
                <i class="bi bi-eye me-2"></i>
                Découvrir
              </button>
            </div>
          </div>
                    <!-- Visualisation avec images dans cadres contournés -->
          <div class="relative">
            <!-- Image principale avec cadre glassmorphism -->
            <div class="image-frame-glass mb-8">
              <div class="image-content">
                <img 
                  src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=500&h=400&fit=crop&crop=center" 
                  alt="Vue aérienne d'Abidjan - Développement urbain"
                  class="w-full h-64 object-cover"
                />
                <div class="project-image-overlay">
                  <h3 class="text-xl font-bold mb-2">Abidjan 2030</h3>
                  <p class="text-sm opacity-90">Vision de développement urbain durable</p>
                </div>
              </div>
            </div>
            
            <!-- Progress circulaire avec image de fond -->
            <div class="flex justify-center mb-8">
              <div class="circular-progress-advanced relative">
                <div class="absolute inset-4 rounded-full overflow-hidden">
                  <img 
                    src="https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=200&h=200&fit=crop&crop=center" 
                    alt="Drapeau Côte d'Ivoire"
                    class="w-full h-full object-cover opacity-30"
                  />
                </div>
                <svg>
                  <defs>
                    <linearGradient id="progressGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                      <stop offset="0%" style="stop-color:var(--orange-ci);stop-opacity:1" />
                      <stop offset="100%" style="stop-color:var(--vert-ci);stop-opacity:1" />
                    </linearGradient>
                  </defs>
                  <circle class="circular-progress-track" cx="60" cy="60" r="52"></circle>
                  <circle 
                    class="circular-progress-fill" 
                    cx="60" 
                    cy="60" 
                    r="52"
                    :stroke-dasharray="`${budgetProgress * 3.27} 327`"
                  ></circle>
                </svg>
                <div class="circular-progress-center">
                  <div class="circular-progress-value">{{ budgetProgress }}%</div>
                  <div class="circular-progress-label">Budget Utilisé</div>
                </div>
              </div>
            </div>
            
            <!-- Galerie d'images avec cadres créatifs -->
            <div class="grid grid-cols-3 gap-4">
              <!-- Cadre hexagonal -->
              <div class="image-frame-hexagon">
                <div class="image-content">
                  <img 
                    src="https://images.unsplash.com/photo-1497486751825-1233686d5d80?w=200&h=200&fit=crop&crop=center" 
                    alt="École moderne en Côte d'Ivoire"
                  />
                </div>
              </div>
              
              <!-- Cadre circulaire animé -->
              <div class="image-frame-circle">
                <div class="image-content">
                  <img 
                    src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?w=200&h=200&fit=crop&crop=center" 
                    alt="Centre de santé communautaire"
                  />
                </div>
              </div>
              
              <!-- Cadre avec effet glow -->
              <div class="image-frame-glow">
                <img 
                  src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=200&h=200&fit=crop&crop=center" 
                  alt="Infrastructure routière moderne"
                  class="w-full h-32 object-cover rounded-lg"
                />
              </div>
            </div>
            
            <!-- Éléments flottants avec avatars -->
            <div class="absolute inset-0">
              <div class="avatar-frame avatar-frame-status floating-complex absolute top-10 left-10">
                <div class="avatar-content">
                  <img 
                    src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=80&h=80&fit=crop&crop=face" 
                    alt="Citoyen engagé"
                  />
                </div>
              </div>
              <div class="avatar-frame avatar-frame-status floating-complex absolute bottom-20 right-10" style="animation-delay: 1s;">
                <div class="avatar-content">
                  <img 
                    src="https://images.unsplash.com/photo-1494790108755-2616c9c6b8b7?w=80&h=80&fit=crop&crop=face" 
                    alt="Représentante municipale"
                  />
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Section Projets avec cards premium -->
    <section class="py-20 bg-gray-50">
      <div class="container mx-auto px-6">
        <div class="text-center mb-16">
          <h2 class="heading-section mb-6">Projets en Vedette</h2>
          <p class="text-lead max-w-3xl mx-auto">
            Découvrez nos composants de cards avancés avec effets de survol, 
            glassmorphism et animations fluides
          </p>
        </div>
        
        <!-- Filtres avec neumorphism -->
        <div class="flex justify-center mb-12">
          <div class="neuro-card p-2 inline-flex gap-2">
            <button 
              v-for="filter in filters" 
              :key="filter.id"
              @click="activeFilter = filter.id"
              :class="[
                'neuro-button px-6 py-3 transition-all',
                { 'bg-orange-ci text-white': activeFilter === filter.id }
              ]"
            >
              <i :class="filter.icon + ' me-2'"></i>
              {{ filter.label }}
            </button>
          </div>
        </div>
        
        <!-- Grid de projets -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
          <div 
            v-for="project in filteredProjects" 
            :key="project.id"
            class="project-card-premium interactive-card hover-lift"
          >
            <div class="project-image-frame">
              <img 
                :src="project.imageUrl" 
                :alt="project.title"
                class="w-full h-full object-cover"
              />
              <div class="absolute top-4 right-4">
                <span :class="['badge-text px-3 py-1 rounded-full text-white', getStatusColor(project.status)]">
                  {{ getStatusLabel(project.status) }}
                </span>
              </div>
              <div class="project-image-overlay">
                <div class="flex items-center gap-3 mb-2">
                  <div class="avatar-frame" style="width: 40px; height: 40px;">
                    <div class="avatar-content">
                      <img :src="project.authorAvatar" :alt="project.author" />
                    </div>
                  </div>
                  <div>
                    <div class="text-sm font-medium">{{ project.author }}</div>
                    <div class="text-xs opacity-75">{{ project.location }}</div>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="project-card-content">
              <div class="project-card-meta-premium mb-4">
                <span class="flex items-center gap-2">
                  <i class="bi bi-person-circle"></i>
                  {{ project.author }}
                </span>
                <span class="flex items-center gap-2">
                  <i class="bi bi-geo-alt"></i>
                  {{ project.location }}
                </span>
              </div>
              
              <h3 class="project-card-title-premium">{{ project.title }}</h3>
              <p class="project-card-description-premium">{{ project.description }}</p>
              
              <!-- Progress bar créative -->
              <div class="mb-6">
                <div class="flex justify-between items-center mb-2">
                  <span class="text-caption-enhanced">Budget Demandé</span>
                  <span class="font-semibold">{{ formatCurrency(project.budget) }}</span>
                </div>
                <div class="progress-creative">
                  <div 
                    class="progress-creative-fill"
                    :style="{ width: project.fundingPercent + '%' }"
                  ></div>
                </div>
              </div>
            </div>
            
            <div class="project-card-footer-premium">
              <div class="flex items-center gap-4">
                <span class="flex items-center gap-1 text-sm text-gray-500">
                  <i class="bi bi-heart text-red-500"></i>
                  {{ project.likes }}
                </span>
                <span class="flex items-center gap-1 text-sm text-gray-500">
                  <i class="bi bi-chat text-blue-500"></i>
                  {{ project.comments }}
                </span>
                <span class="flex items-center gap-1 text-sm text-gray-500">
                  <i class="bi bi-hand-thumbs-up text-green-500"></i>
                  {{ project.votes }}
                </span>
              </div>
              <button class="btn-magnetic text-orange-ci hover:text-orange-ci-dark">
                <i class="bi bi-arrow-right"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Section Neumorphism Showcase -->
    <section class="py-20" style="background: #f0f0f3;">
      <div class="container mx-auto px-6">
        <div class="text-center mb-16">
          <h2 class="heading-section">Composants Neumorphism</h2>
          <p class="text-lead">Découvrez nos composants avec effet neumorphism</p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
          <div class="neuro-card p-8 text-center">
            <div class="w-16 h-16 mx-auto mb-4 neuro-button rounded-full flex items-center justify-center">
              <i class="bi bi-lightbulb-fill text-orange-ci text-2xl"></i>
            </div>
            <h3 class="heading-widget mb-2">Innovation</h3>
            <p class="text-body-enhanced">Proposez vos idées créatives</p>
          </div>
          
          <div class="neuro-card p-8 text-center">
            <div class="w-16 h-16 mx-auto mb-4 neuro-button rounded-full flex items-center justify-center">
              <i class="bi bi-people-fill text-vert-ci text-2xl"></i>
            </div>
            <h3 class="heading-widget mb-2">Participation</h3>
            <p class="text-body-enhanced">Votez pour les projets</p>
          </div>
          
          <div class="neuro-card p-8 text-center">
            <div class="w-16 h-16 mx-auto mb-4 neuro-button rounded-full flex items-center justify-center">
              <i class="bi bi-graph-up text-orange-ci text-2xl"></i>
            </div>
            <h3 class="heading-widget mb-2">Transparence</h3>
            <p class="text-body-enhanced">Suivez les résultats</p>
          </div>
          
          <div class="neuro-card p-8 text-center">
            <div class="w-16 h-16 mx-auto mb-4 neuro-button rounded-full flex items-center justify-center">
              <i class="bi bi-check-circle text-vert-ci text-2xl"></i>
            </div>
            <h3 class="heading-widget mb-2">Réalisation</h3>
            <p class="text-body-enhanced">Concrétisez les projets</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Toast Notifications -->
    <div class="fixed top-6 right-6 z-50 space-y-4">
      <div 
        v-for="notification in notifications" 
        :key="notification.id"
        :class="['glass-card p-4 max-w-sm', getNotificationClass(notification.type)]"
      >
        <div class="flex items-start gap-3">
          <div class="flex-shrink-0">
            <i :class="getNotificationIcon(notification.type)"></i>
          </div>
          <div class="flex-1">
            <div class="notification-title">{{ notification.title }}</div>
            <div class="notification-message">{{ notification.message }}</div>
          </div>
          <button @click="removeNotification(notification.id)" class="text-gray-400 hover:text-gray-600">
            <i class="bi bi-x"></i>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue'

export default {
  name: 'DesignShowcase',
  setup() {
    // État réactif
    const stats = ref({
      budget: 50000000,
      projets: 125,
      votes: 2847
    })
    
    const budgetProgress = ref(68)
    const activeFilter = ref('all')
    const notifications = ref([])

    // Filtres
    const filters = ref([
      { id: 'all', label: 'Tous', icon: 'bi-grid' },
      { id: 'education', label: 'Éducation', icon: 'bi-mortarboard' },
      { id: 'sante', label: 'Santé', icon: 'bi-heart-pulse' },
      { id: 'infrastructure', label: 'Infrastructure', icon: 'bi-building' }
    ])

    // Projets exemple
    const projects = ref([
      {
        id: 1,
        title: 'Rénovation École Primaire Adjamé',
        description: 'Modernisation complète des salles de classe et équipements pédagogiques pour améliorer les conditions d\'apprentissage des enfants.',
        author: 'Kouamé Jean',
        location: 'Adjamé',
        budget: 15000000,
        fundingPercent: 85,
        likes: 234,
        comments: 45,
        votes: 189,
        status: 'valide',
        category: 'education',
        imageUrl: 'https://images.unsplash.com/photo-1497486751825-1233686d5d80?w=400&h=250&fit=crop&crop=center',
        authorAvatar: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=80&h=80&fit=crop&crop=face'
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
        category: 'sante',
        imageUrl: 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?w=400&h=250&fit=crop&crop=center',
        authorAvatar: 'https://images.unsplash.com/photo-1494790108755-2616c9c6b8b7?w=80&h=80&fit=crop&crop=face'
      },
      {
        id: 3,
        title: 'Aménagement Route Principale',
        description: 'Réfection complète de la route principale avec éclairage public et trottoirs sécurisés.',
        author: 'Diallo Fatou',
        location: 'Cocody',
        budget: 35000000,
        fundingPercent: 45,
        likes: 156,
        comments: 32,
        votes: 98,
        status: 'soumis',
        category: 'infrastructure',
        imageUrl: 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=250&fit=crop&crop=center',
        authorAvatar: 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=80&h=80&fit=crop&crop=face'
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

    const getStatusColor = (status) => {
      const colors = {
        'valide': 'bg-green-500',
        'en_verification': 'bg-yellow-500',
        'soumis': 'bg-blue-500',
        'rejete': 'bg-red-500'
      }
      return colors[status] || 'bg-gray-500'
    }

    const getNotificationIcon = (type) => {
      const icons = {
        'success': 'bi-check-circle text-green-500',
        'warning': 'bi-exclamation-triangle text-yellow-500',
        'error': 'bi-x-circle text-red-500',
        'info': 'bi-info-circle text-blue-500'
      }
      return icons[type] || 'bi-info-circle text-blue-500'
    }

    const getNotificationClass = (type) => {
      return 'animate-slide-left'
    }

    const addNotification = (notification) => {
      const id = Date.now()
      notifications.value.push({ ...notification, id })
      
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
          title: 'Design Moderne Activé !',
          message: 'Interface avec glassmorphism et neumorphism chargée'
        })
      }, 1000)

      setTimeout(() => {
        addNotification({
          type: 'info',
          title: 'Nouvelles Fonctionnalités',
          message: 'Animations fluides et micro-interactions disponibles'
        })
      }, 3000)
    })

    return {
      stats,
      budgetProgress,
      activeFilter,
      notifications,
      filters,
      projects,
      filteredProjects,
      formatNumber,
      formatCurrency,
      getStatusLabel,
      getStatusColor,
      getNotificationIcon,
      getNotificationClass,
      addNotification,
      removeNotification
    }
  }
}
</script>

<style scoped>
/* Styles spécifiques au composant showcase */
.design-showcase {
  min-height: 100vh;
  background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
}

/* Animation personnalisée pour les éléments */
.animate-slide-left {
  animation: slideInLeft 0.5s ease-out;
}

@keyframes slideInLeft {
  from {
    opacity: 0;
    transform: translateX(100%);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .grid.lg\\:grid-cols-2 {
    grid-template-columns: 1fr;
    gap: 2rem;
  }
  
  .grid.lg\\:grid-cols-3 {
    grid-template-columns: 1fr;
  }
  
  .grid.lg\\:grid-cols-4 {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .heading-hero {
    font-size: 2.5rem;
  }
  
  .glass-card {
    backdrop-filter: blur(10px);
  }
}
</style>
