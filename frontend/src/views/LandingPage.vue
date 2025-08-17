<template>
  <div class="min-h-screen light-theme overflow-x-hidden overflow-y-auto">
    <!-- Navigation -->
    <nav class="fixed top-0 w-full bg-white/90 backdrop-blur-sm z-50 border-b border-light-border">
      <div class="container mx-auto px-4">
        <div class="flex items-center justify-between h-16">
          <!-- Brand -->
          <div class="flex items-center space-x-2">
            <div class="w-8 h-8 bg-gradient-to-r from-orange-ci to-vert-ci rounded-lg flex items-center justify-center">
              <i class="bi bi-bank2 text-white text-lg"></i>
            </div>
            <span class="text-xl font-bold light-text">Budget Participatif Municipal</span>
          </div>

          <!-- Navigation sections -->
          <div class="hidden md:flex items-center space-x-6">
            <a v-for="section in navSections" :key="section.id" 
               :href="`#${section.id}`"
               @click="scrollToSection(section.id)"
               class="text-light-text-soft hover:text-orange-ci transition-colors duration-300">
              {{ section.label }}
            </a>
          </div>

          <!-- Call-to-action -->
          <button 
            @click="goToDashboard"
            class="btn-primary-orange px-6 py-2 rounded-full font-semibold hover:scale-105 transition-transform duration-300"
          >
            <i class="bi bi-box-arrow-in-right me-2"></i>
            Mon Espace
          </button>
        </div>
      </div>
    </nav>

    <!-- Contenu principal -->
    <main class="pt-16">
      <!-- Section Hero -->
      <section id="hero" class="hero-section-budget py-20">
        <div class="container mx-auto px-4">
          <div class="grid lg:grid-cols-2 gap-12 items-center min-h-screen">
            <!-- Contenu textuel -->
            <div class="order-2 lg:order-1">
              <h1 class="title creative text-5xl md:text-7xl font-bold mb-6">
                <span class="text-light-text">Participez</span> 
                <span class="text-gradient-ci solution">Décidez</span>
                <span class="text-light-text block mt-2">Transformez</span>
              </h1>
              <p class="text-xl light-text-soft leading-relaxed mb-8 max-w-lg animate_content">
                Proposez vos projets, votez pour ceux qui vous tiennent à cœur et suivez 
                la réalisation des initiatives citoyennes dans votre commune. Ensemble, 
                construisons l'avenir de notre territoire.
              </p>
              <!-- Statistiques Hero -->
              <div v-if="enCoursChargement" class="flex items-center justify-center py-8">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-orange-ci"></div>
                <span class="ml-4 light-text-soft">Chargement des données...</span>
              </div>

              <div v-else-if="erreurChargement" class="bg-orange-ci/10 border border-orange-ci/20 rounded-lg p-4 mb-8">
                <div class="flex items-center">
                  <i class="bi bi-exclamation-triangle text-orange-ci mr-3"></i>
                  <div>
                    <strong class="text-orange-ci">Attention :</strong>
                    <span class="light-text-soft ml-2">{{ erreurChargement }}</span>
                    <br><small class="light-text-soft">Les données affichées sont simulées.</small>
                  </div>
                </div>
              </div>

              <div v-else class="grid grid-cols-3 gap-4 mb-8">
                <div class="stat-card-ci text-center">
                  <div class="stat-number-ci text-gradient-orange">{{ statsGenerales.budget_total_formate || budgetStore.formatMontantFCFA(statsGenerales.budget_total) }}</div>
                  <div class="stat-label-ci">Budget Total</div>
                </div>
                <div class="stat-card-ci text-center">
                  <div class="stat-number-ci text-gradient-vert">{{ statsGenerales.nb_projets || 0 }}</div>
                  <div class="stat-label-ci">Projets Soumis</div>
                </div>
                <div class="stat-card-ci text-center">
                  <div class="stat-number-ci text-gradient-orange">{{ statsGenerales.nb_votes || 0 }}</div>
                  <div class="stat-label-ci">Votes Exprimés</div>
                </div>
              </div>
              <!-- Call to Action Buttons -->
              <div class="flex flex-col sm:flex-row gap-4 mb-8">
                <button 
                  @click="goToDashboard"
                  class="btn-primary-orange px-8 py-4 rounded-full text-lg font-semibold hover:scale-105 transition-transform duration-300 text-center"
                >
                  <i class="bi bi-play-circle me-2"></i>
                  Commencer à Participer
                </button>
                <button 
                  @click="scrollToSection('participation')"
                  class="btn-outline-orange px-8 py-4 rounded-full text-lg font-semibold hover:scale-105 transition-transform duration-300 text-center"
                >
                  <i class="bi bi-info-circle me-2"></i>
                  Comment ça marche ?
                </button>
              </div>
            </div>
            
            <!-- Visualisation à droite -->
            <div class="order-1 lg:order-2 relative h-[600px]">
              <div class="absolute w-[80%] h-[400px] bg-gradient-to-br from-orange-ci/20 to-vert-ci/20 rounded-2xl shadow-2xl slide-left image-1 flex items-center justify-center">
                <div class="text-center">
                  <i class="bi bi-people text-6xl text-orange-ci mb-4"></i>
                  <h3 class="text-2xl font-bold light-text mb-2">Citoyens Engagés</h3>
                  <p class="light-text-soft">Votre voix compte</p>
                </div>
              </div>
              <div class="absolute w-[70%] right-0 top-32 h-[300px] bg-gradient-to-br from-vert-ci/20 to-orange-ci/20 rounded-2xl shadow-xl slide-right image-2 flex items-center justify-center">
                <div class="text-center">
                  <i class="bi bi-lightbulb text-5xl text-vert-ci mb-4"></i>
                  <h3 class="text-xl font-bold light-text mb-2">Projets Innovants</h3>
                  <p class="light-text-soft">Idées transformatrices</p>
                </div>
              </div>
              <div class="absolute bottom-0 left-16 w-[60%] h-[250px] bg-gradient-to-br from-orange-ci/30 to-vert-ci/30 rounded-2xl shadow-lg zoom-in image-3 flex items-center justify-center">
                <div class="text-center">
                  <i class="bi bi-graph-up text-4xl text-orange-ci mb-3"></i>
                  <h3 class="text-lg font-bold light-text mb-2">Impact Mesurable</h3>
                  <p class="light-text-soft">Résultats concrets</p>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Formes décoratives -->
        <div class="absolute right-40 top-60 w-32 h-32 opacity-20">
          <div class="w-full h-full bg-gradient-to-r from-orange-ci to-vert-ci rounded-full blur-xl float-animation shape-1"></div>
        </div>
      </section>

      <!-- Section Projets Récents -->
      <section id="projets" class="py-20 px-4">
        <div class="max-w-7xl mx-auto">
          <div class="text-center mb-16">
            <h2 class="text-4xl md:text-6xl font-bold mb-6 light-text title-anim">
              Projets Citoyens Récents
            </h2>
            <p class="text-lg light-text-soft max-w-3xl mx-auto">
              Découvrez les dernières initiatives proposées par les citoyens de votre commune 
              pour améliorer notre cadre de vie commun.
            </p>
          </div>

          <!-- Indicateur de chargement -->
          <div v-if="enCoursChargement" class="flex items-center justify-center py-16">
            <div class="animate-spin rounded-full h-16 w-16 border-b-2 border-orange-ci"></div>
            <span class="ml-4 text-xl light-text-soft">Chargement des projets...</span>
          </div>

          <!-- Projets récents -->
          <div v-else-if="projetsRecents.length > 0" class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div v-for="(projet, index) in projetsRecents" :key="projet.id" 
                 class="projet-card-ci light-card p-6 rounded-xl hover:scale-105 transition-all duration-300 animate-slide-in"
                 :style="{ animationDelay: `${index * 0.1}s` }">
              <div class="flex justify-between items-start mb-4">
                <span class="badge-ci bg-gradient-to-r from-orange-ci to-vert-ci text-white px-3 py-1 rounded-full text-sm font-semibold">
                  {{ projet.statut || 'En cours' }}
                </span>
                <small class="light-text-soft">{{ projet.date_soumission_formatee || 'Récent' }}</small>
              </div>
              
              <h3 class="text-xl font-bold light-text mb-3">{{ projet.titre }}</h3>
              <p class="light-text-soft mb-4 line-clamp-3">{{ projet.description }}</p>
              
              <div v-if="projet.nom && projet.prenom" class="flex items-center mb-4">
                <i class="bi bi-person-circle text-orange-ci mr-2"></i>
                <small class="light-text-soft">
                  Proposé par {{ projet.prenom }} {{ projet.nom }}
                </small>
              </div>
              
              <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                  <small class="light-text-soft block">Coût estimé</small>
                  <strong class="text-orange-ci font-bold">{{ projet.cout_estime_formate || budgetStore.formatMontantFCFA(projet.cout_estime) }}</strong>
                </div>
                <div>
                  <small class="light-text-soft block">Quartier</small>
                  <strong class="light-text">{{ projet.quartier || 'Non spécifié' }}</strong>
                </div>
              </div>
              
              <div class="flex justify-between items-center pt-4 border-t border-light-border">
                <span class="flex items-center text-vert-ci">
                  <i class="bi bi-hand-thumbs-up mr-1"></i>
                  {{ projet.nombre_votes }} votes
                </span>
                <span class="flex items-center text-orange-ci">
                  <i class="bi bi-chat-dots mr-1"></i>
                  {{ projet.nombre_commentaires }} commentaires
                </span>
              </div>
            </div>
          </div>

          <!-- Message si aucun projet -->
          <div v-else class="text-center py-16">
            <div class="w-24 h-24 bg-gradient-to-r from-orange-ci/20 to-vert-ci/20 rounded-full flex items-center justify-center mx-auto mb-6">
              <i class="bi bi-inbox text-4xl text-orange-ci"></i>
            </div>
            <h3 class="text-2xl font-bold light-text mb-3">Aucun projet récent</h3>
            <p class="light-text-soft mb-8">Les projets soumis par les citoyens apparaîtront ici.</p>
          </div>
          
          <div class="text-center mt-12">
            <button @click="goToDashboard" class="btn-outline-orange px-8 py-4 rounded-full text-lg font-semibold hover:scale-105 transition-transform duration-300">
              Voir Tous les Projets
            </button>
          </div>
        </div>
      </section>

      <!-- Section Budget Municipal -->
      <section id="budget" class="py-5 bg-light">
        <div class="container">
          <div class="row">
            <div class="col-lg-8 mx-auto text-center mb-5">
              <h2 class="display-5 fw-bold mb-3">💰 Budget Municipal {{ new Date().getFullYear() }}</h2>
              <p class="lead">
                Découvrez comment votre commune alloue son budget participatif et 
                l'impact de vos votes sur les projets réalisés.
              </p>
            </div>
          </div>
          
          <div class="row g-4">
            <div class="col-md-4">
              <div class="card card-custom h-100 text-center">
                <div class="card-body">
                  <i class="bi bi-wallet2 fs-1 text-municipal mb-3"></i>
                  <h5>Budget Total</h5>
                  <div class="h4 text-municipal">{{ budgetStore.formatMontantFCFA(budgetStore.budgetTotal) }}</div>
                  <p class="text-muted">Enveloppe allouée au budget participatif</p>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="card card-custom h-100 text-center">
                <div class="card-body">
                  <i class="bi bi-check-circle fs-1 text-success mb-3"></i>
                  <h5>Budget Utilisé</h5>
                  <div class="h4 text-success">{{ budgetStore.formatMontantFCFA(budgetStore.budgetUtilise) }}</div>
                  <p class="text-muted">Projets validés et en cours de réalisation</p>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="card card-custom h-100 text-center">
                <div class="card-body">
                  <i class="bi bi-piggy-bank fs-1 text-warning mb-3"></i>
                  <h5>Budget Disponible</h5>
                  <div class="h4 text-warning">{{ budgetStore.formatMontantFCFA(budgetStore.budgetDisponible) }}</div>
                  <p class="text-muted">Reste à allouer selon vos votes</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>


      <!-- Section Comment Participer -->
      <section id="participation" class="py-20 px-4 bg-light-bg">
        <div class="max-w-7xl mx-auto">
          <div class="text-center mb-16">
            <h2 class="text-4xl md:text-6xl font-bold mb-6 light-text title-anim">
              Comment Participer ?
            </h2>
            <p class="text-lg light-text-soft max-w-3xl mx-auto">
              Participez en 3 étapes simples à la vie démocratique de votre commune 
              et contribuez à façonner l'avenir de votre territoire.
            </p>
          </div>
          
          <div class="grid md:grid-cols-3 gap-8">
            <div class="participation-step-ci text-center light-card p-8 rounded-xl hover:scale-105 transition-all duration-300">
              <div class="step-number-ci bg-gradient-to-r from-orange-ci to-vert-ci text-white w-16 h-16 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-6">
                1
              </div>
              <div class="step-icon-ci mb-6">
                <i class="bi bi-person-plus text-6xl text-orange-ci"></i>
              </div>
              <h3 class="text-2xl font-bold light-text mb-4">Inscrivez-vous</h3>
              <p class="light-text-soft leading-relaxed">
                Créez votre compte avec vos documents justificatifs (CNI + facture d'électricité) 
                et attendez la validation de la municipalité pour accéder à toutes les fonctionnalités.
              </p>
            </div>
            
            <div class="participation-step-ci text-center light-card p-8 rounded-xl hover:scale-105 transition-all duration-300">
              <div class="step-number-ci bg-gradient-to-r from-vert-ci to-orange-ci text-white w-16 h-16 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-6">
                2
              </div>
              <div class="step-icon-ci mb-6">
                <i class="bi bi-lightbulb text-6xl text-vert-ci"></i>
              </div>
              <h3 class="text-2xl font-bold light-text mb-4">Proposez & Votez</h3>
              <p class="light-text-soft leading-relaxed">
                Soumettez vos idées de projets pour améliorer votre quartier ou votez pour 
                ceux qui vous semblent prioritaires selon vos besoins et aspirations.
              </p>
            </div>
            
            <div class="participation-step-ci text-center light-card p-8 rounded-xl hover:scale-105 transition-all duration-300">
              <div class="step-number-ci bg-gradient-to-r from-orange-ci to-vert-ci text-white w-16 h-16 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-6">
                3
              </div>
              <div class="step-icon-ci mb-6">
                <i class="bi bi-graph-up text-6xl text-orange-ci"></i>
              </div>
              <h3 class="text-2xl font-bold light-text mb-4">Suivez l'Impact</h3>
              <p class="light-text-soft leading-relaxed">
                Consultez les résultats des votes et suivez en temps réel la réalisation 
                des projets sélectionnés dans votre commune.
              </p>
            </div>
          </div>
        </div>
      </section>

      <!-- Section Statistiques -->
      <section id="statistiques" class="py-5">
        <div class="container">
          <div class="row">
            <div class="col-lg-8 mx-auto text-center mb-5">
              <h2 class="display-5 fw-bold mb-3">📊 Statistiques en Temps Réel</h2>
              <p class="lead">
                Suivez l'engagement citoyen et l'impact du budget participatif.
              </p>
            </div>
          </div>
          
          <div class="row g-4">
            <div class="col-md-3">
              <div class="stat-card-large text-center">
                <div class="stat-icon">
                  <i class="bi bi-people fs-1 text-primary"></i>
                </div>
                <div class="stat-number">{{ statsGenerales.nb_votants || 0 }}</div>
                <div class="stat-label">Citoyens Participants</div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="stat-card-large text-center">
                <div class="stat-icon">
                  <i class="bi bi-collection fs-1 text-success"></i>
                </div>
                <div class="stat-number">{{ statsGenerales.nb_projets || 0 }}</div>
                <div class="stat-label">Projets Soumis</div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="stat-card-large text-center">
                <div class="stat-icon">
                  <i class="bi bi-check2-square fs-1 text-info"></i>
                </div>
                <div class="stat-number">{{ statsGenerales.nb_votes_total || 0 }}</div>
                <div class="stat-label">Votes Exprimés</div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="stat-card-large text-center">
                <div class="stat-icon">
                  <i class="bi bi-percent fs-1 text-warning"></i>
                </div>
                <div class="stat-number">{{ budgetStore.pourcentageUtilise }}%</div>
                <div class="stat-label">Budget Utilisé</div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Section Contact -->
      <section id="contact" class="py-5 bg-light">
        <div class="container">
          <div class="row">
            <div class="col-lg-8 mx-auto text-center">
              <h2 class="display-5 fw-bold mb-3">📞 Besoin d'Aide ?</h2>
              <p class="lead mb-4">
                Notre équipe est là pour vous accompagner dans votre participation au budget municipal.
              </p>
              
              <div class="row g-4">
                <div class="col-md-4">
                  <div class="contact-item">
                    <i class="bi bi-telephone fs-2 text-municipal mb-2"></i>
                    <h5>Téléphone</h5>
                    <p>+225 00 00 00 00 00</p>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-item">
                    <i class="bi bi-envelope fs-2 text-municipal mb-2"></i>
                    <h5>Email</h5>
                    <p>budget.participatif@mairie.ci</p>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="contact-item">
                    <i class="bi bi-geo-alt fs-2 text-municipal mb-2"></i>
                    <h5>Adresse</h5>
                    <p>Hôtel de Ville<br>Abidjan, Côte d'Ivoire</p>
                  </div>
                </div>
              </div>
              
              <div class="mt-5">
                <button class="btn btn-municipal btn-lg" @click="goToDashboard">
                  <i class="bi bi-rocket-takeoff me-2"></i>
                  Commencer Maintenant
                </button>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
      <div class="container">
        <div class="row">
          <div class="col-md-6">
            <p>&copy; {{ new Date().getFullYear() }} Budget Participatif Municipal. Tous droits réservés.</p>
          </div>
          <div class="col-md-6 text-md-end">
            <p>Développé avec ❤️ pour la démocratie participative</p>
          </div>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useBudgetStore } from '@/stores/budget'
import { useNotificationStore } from '@/stores/notifications'
import { statistiquesAPI, projetsAPI, handleApiError } from '@/services/api'

const router = useRouter()
const authStore = useAuthStore()
const budgetStore = useBudgetStore()
const notificationStore = useNotificationStore()

// État réactif
const statsGenerales = ref({
  nb_projets: 0,
  nb_votants: 0,
  budget_total: 0,
  budget_utilise: 0,
  budget_disponible: 0,
  pourcentage_utilise: 0,
  projets_recents: []
})

const projetsRecents = ref([])
const enCoursChargement = ref(true)
const erreurChargement = ref('')

// Sections de navigation
const navSections = ref([
  { id: 'hero', label: 'Accueil' },
  { id: 'projets', label: 'Projets Citoyens' },
  { id: 'participation', label: 'Comment Participer' },
  { id: 'statistiques', label: 'Impact & Résultats' },
  { id: 'contact', label: 'Contact' }
])

// Méthodes
function scrollToSection(sectionId) {
  const element = document.getElementById(sectionId)
  if (element) {
    const offsetTop = element.offsetTop - 80 // Compenser la navbar fixe
    window.scrollTo({
      top: offsetTop,
      behavior: 'smooth'
    })
  }
}

function goToDashboard() {
  // Pour la MVP, simuler l'authentification
  if (!authStore.isAuthenticated) {
    authStore.simulateAuth('citoyen', 'actif')
  }
  router.push('/dashboard')
}

function getStatusBadgeClass(statut) {
  const classes = {
    'soumis': 'bg-primary',
    'en_verification': 'bg-warning',
    'valide': 'bg-success',
    'refuse': 'bg-danger'
  }
  return classes[statut] || 'bg-secondary'
}

function getStatusDisplayName(statut) {
  const names = {
    'soumis': 'Soumis',
    'en_verification': 'En vérification',
    'valide': 'Validé',
    'refuse': 'Refusé'
  }
  return names[statut] || 'Inconnu'
}

const chargerDonnees = async () => {
  enCoursChargement.value = true
  erreurChargement.value = ''
  
  try {
    console.log('Chargement des données de la landing page...')
    
    // Charger les statistiques générales depuis l'API
    const responseStats = await statistiquesAPI.obtenirGenerales()
    
    if (responseStats.success && responseStats.data) {
      statsGenerales.value = responseStats.data
      
      // Mettre à jour le store budget avec les données réelles
      budgetStore.budgetTotal = responseStats.data.budget_total
      budgetStore.budgetUtilise = responseStats.data.budget_utilise
      
      // Les projets récents sont inclus dans les statistiques
      if (responseStats.data.projets_recents) {
        projetsRecents.value = responseStats.data.projets_recents
      }
      
      console.log('Données chargées avec succès:', responseStats.data)
    } else {
      throw new Error('Format de réponse invalide')
    }
    
  } catch (error) {
    console.error('Erreur lors du chargement des données:', error)
    erreurChargement.value = handleApiError(error, 'Impossible de charger les données')
    
    // Fallback vers des données simulées en cas d'erreur
    console.log('Utilisation des données simulées en fallback')
    statsGenerales.value = {
      nb_projets: 24,
      nb_votants: 156,
      budget_total: 50000000,
      budget_utilise: 18500000,
      budget_disponible: 31500000,
      pourcentage_utilise: 37,
      budget_total_formate: '50 000 000 FCFA',
      budget_utilise_formate: '18 500 000 FCFA',
      budget_disponible_formate: '31 500 000 FCFA'
    }
    
    budgetStore.budgetTotal = statsGenerales.value.budget_total
    budgetStore.budgetUtilise = statsGenerales.value.budget_utilise
    
    projetsRecents.value = [
      {
        id: 1,
        titre: 'Rénovation du marché central',
        description: 'Modernisation complète du marché central avec amélioration de l\'infrastructure et des conditions d\'hygiène.',
        cout_estime: 15000000,
        cout_estime_formate: '15 000 000 FCFA',
        nombre_votes: 45,
        nombre_commentaires: 12,
        statut: 'soumis',
        nom: 'Kouassi',
        prenom: 'Jean',
        quartier: 'Centre-ville',
        date_soumission_formatee: '15/01/2024'
      },
      {
        id: 2,
        titre: 'Construction d\'un centre de santé',
        description: 'Édification d\'un centre de santé moderne dans le quartier résidentiel pour améliorer l\'accès aux soins.',
        cout_estime: 25000000,
        cout_estime_formate: '25 000 000 FCFA',
        nombre_votes: 38,
        nombre_commentaires: 8,
        statut: 'valide',
        nom: 'Yao',
        prenom: 'Marie',
        quartier: 'Cocody',
        date_soumission_formatee: '12/01/2024'
      },
      {
        id: 3,
        titre: 'Aménagement d\'espaces verts',
        description: 'Création de jardins publics et d\'aires de jeux pour enfants dans plusieurs quartiers de la commune.',
        cout_estime: 8000000,
        cout_estime_formate: '8 000 000 FCFA',
        nombre_votes: 32,
        nombre_commentaires: 15,
        statut: 'soumis',
        nom: 'Diallo',
        prenom: 'Fatou',
        quartier: 'Yopougon',
        date_soumission_formatee: '10/01/2024'
      }
    ]
    
    // Afficher une notification d'erreur
    notificationStore.ajouterNotification({
      type: 'warning',
      message: 'Connexion au serveur impossible. Données simulées affichées.'
    })
    
  } finally {
    enCoursChargement.value = false
  }
}

// Initialisation
onMounted(() => {
  chargerDonnees()
})
</script>

<style scoped>
.landing-page {
  padding-top: var(--navbar-height);
}

.hero-section {
  min-height: 100vh;
  display: flex;
  align-items: center;
}

.hero-content {
  animation: slideUp 0.8s ease-out;
}

.stat-card {
  background: white;
  border-radius: 8px;
  padding: 1rem;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.stat-number {
  font-size: 1.5rem;
  font-weight: 700;
  line-height: 1;
}

.stat-label {
  font-size: 0.8rem;
  color: #6b7280;
  margin-top: 0.25rem;
}

.stat-card-large {
  background: white;
  border-radius: 12px;
  padding: 2rem 1rem;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  transition: transform 0.2s ease;
}

.stat-card-large:hover {
  transform: translateY(-4px);
}

.stat-card-large .stat-number {
  font-size: 2.5rem;
  font-weight: 700;
  color: var(--color-municipal-primary);
  margin: 1rem 0 0.5rem;
}

.stat-card-large .stat-label {
  font-size: 1rem;
  color: #6b7280;
}

.budget-visualization {
  display: flex;
  justify-content: center;
  align-items: center;
  height: 400px;
}

.budget-circle {
  width: 300px;
  height: 300px;
  border-radius: 50%;
  background: conic-gradient(
    var(--color-budget-utilise) 0deg,
    var(--color-budget-utilise) calc(var(--percentage, 25) * 3.6deg),
    var(--color-budget-disponible) calc(var(--percentage, 25) * 3.6deg),
    var(--color-budget-disponible) 360deg
  );
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  animation: rotate 2s ease-in-out;
}

.budget-inner {
  width: 200px;
  height: 200px;
  background: white;
  border-radius: 50%;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.budget-percentage {
  font-size: 2.5rem;
  font-weight: 700;
  color: var(--color-municipal-primary);
}

.budget-label {
  font-size: 0.9rem;
  color: #6b7280;
  margin-top: 0.5rem;
}

.participation-step {
  position: relative;
  padding: 2rem 1rem;
}

.step-number {
  position: absolute;
  top: -15px;
  left: 50%;
  transform: translateX(-50%);
  width: 40px;
  height: 40px;
  background: var(--color-municipal-primary);
  color: white;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 1.2rem;
}

.step-icon {
  margin: 2rem 0 1rem;
}

.contact-item {
  padding: 1rem;
}

.btn-outline-municipal {
  border-color: var(--color-municipal-primary);
  color: var(--color-municipal-primary);
}

.btn-outline-municipal:hover {
  background-color: var(--color-municipal-primary);
  border-color: var(--color-municipal-primary);
  color: white;
}

@keyframes rotate {
  from { transform: rotate(-90deg); }
  to { transform: rotate(0deg); }
}

@keyframes slideUp {
  from { 
    opacity: 0; 
    transform: translateY(30px); 
  }
  to { 
    opacity: 1; 
    transform: translateY(0); 
  }
}

/* Responsive */
@media (max-width: 768px) {
  .hero-section {
    min-height: 80vh;
    text-align: center;
  }
  
  .budget-circle {
    width: 250px;
    height: 250px;
  }
  
  .budget-inner {
    width: 170px;
    height: 170px;
  }
  
  .budget-percentage {
    font-size: 2rem;
  }
}
</style>
