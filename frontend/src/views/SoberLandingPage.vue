<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Navigation sobre -->
    <nav class="navbar fixed top-0 w-full z-50">
      <div class="container">
        <div class="flex items-center justify-between h-16">
          <!-- Brand épuré -->
          <a href="#" class="navbar-brand">
            <div class="navbar-brand-icon">
              <i class="bi bi-bank2"></i>
            </div>
            <span>Budget Participatif Municipal</span>
          </a>

          <!-- Navigation simple -->
          <div class="hidden md:flex items-center gap-8">
            <a v-for="section in navSections" :key="section.id" 
               :href="`#${section.id}`"
               @click="scrollToSection(section.id)"
               class="nav-link">
              {{ section.label }}
            </a>
          </div>

          <!-- CTA simple -->
          <button 
            @click="goToAuth"
            class="btn btn-primary"
          >
            <i class="bi bi-person-circle me-2"></i>
            Mon Espace
          </button>
        </div>
      </div>
    </nav>

    <!-- Contenu principal -->
    <main class="pt-16">
      <!-- Section Hero sobre -->
      <section id="hero" class="section bg-white">
        <div class="container">
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Contenu textuel épuré -->
            <div class="fade-in">
              <h1 class="text-4xl font-bold text-gray-900 mb-6">
                Participez au développement de votre commune
              </h1>
              <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                Proposez vos projets, votez pour ceux qui vous tiennent à cœur et suivez 
                la réalisation des initiatives citoyennes. Ensemble, construisons l'avenir 
                de notre territoire.
              </p>

              <!-- Statistiques sobres -->
              <div v-if="enCoursChargement" class="flex items-center py-8">
                <div class="loading-spinner"></div>
                <span class="ml-3 text-gray-600">Chargement des données...</span>
              </div>

              <div v-else-if="erreurChargement" class="alert alert-warning mb-8">
                <div class="flex items-center">
                  <i class="bi bi-exclamation-triangle me-3"></i>
                  <div>
                    <strong>Attention :</strong>
                    <span class="ml-2">{{ erreurChargement }}</span>
                    <br><small>Les données affichées sont simulées.</small>
                  </div>
                </div>
              </div>

              <div v-else class="grid grid-cols-3 gap-4 mb-8">
                <div class="stat-card hover-lift">
                  <div class="stat-number orange">{{ formatBudget(statsGenerales.budget_total) }}</div>
                  <div class="stat-label">Budget Total</div>
                </div>
                <div class="stat-card hover-lift">
                  <div class="stat-number vert">{{ statsGenerales.nb_projets || 0 }}</div>
                  <div class="stat-label">Projets Soumis</div>
                </div>
                <div class="stat-card hover-lift">
                  <div class="stat-number primary">{{ statsGenerales.nb_votes || 0 }}</div>
                  <div class="stat-label">Votes Exprimés</div>
                </div>
              </div>

              <!-- Actions CTA sobres -->
              <div class="flex flex-col sm:flex-row gap-4">
                <button 
                  @click="goToAuth"
                  class="btn btn-orange btn-lg"
                >
                  <i class="bi bi-play-circle me-2"></i>
                  Commencer à Participer
                </button>
                <button 
                  @click="scrollToSection('participation')"
                  class="btn btn-outline-primary btn-lg"
                >
                  <i class="bi bi-info-circle me-2"></i>
                  Comment ça marche ?
                </button>
              </div>
            </div>

            <!-- Visualisation sobre -->
            <div class="slide-up">
              <div class="bg-white rounded-xl shadow-md p-8 border">
                <div class="text-center mb-6">
                  <h3 class="text-xl font-semibold text-gray-800 mb-2">Répartition du Budget</h3>
                  <p class="text-gray-600">{{ budgetUtilise }}% du budget alloué</p>
                </div>
                
                <!-- Progress bar sobre -->
                <div class="mb-6">
                  <div class="flex justify-between text-sm text-gray-600 mb-2">
                    <span>Budget utilisé</span>
                    <span>{{ formatBudget(statsGenerales.budget_total * budgetUtilise / 100) }}</span>
                  </div>
                  <div class="w-full bg-gray-200 rounded-full h-3">
                    <div 
                      class="h-3 rounded-full transition-all duration-1000 ease-out"
                      :style="{ 
                        width: budgetUtilise + '%',
                        background: 'linear-gradient(90deg, var(--orange-ci-sober) 0%, var(--vert-ci-sober) 100%)'
                      }"
                    ></div>
                  </div>
                </div>

                <!-- Statistiques détaillées -->
                <div class="grid grid-cols-2 gap-4 text-center">
                  <div class="p-3 bg-gray-50 rounded-lg">
                    <div class="text-2xl font-bold text-orange">{{ statsGenerales.nb_projets_valides || 0 }}</div>
                    <div class="text-sm text-gray-600">Projets Validés</div>
                  </div>
                  <div class="p-3 bg-gray-50 rounded-lg">
                    <div class="text-2xl font-bold text-vert">{{ statsGenerales.nb_citoyens_actifs || 0 }}</div>
                    <div class="text-sm text-gray-600">Citoyens Actifs</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Section Projets Récents -->
      <section id="projets" class="section">
        <div class="container">
          <div class="section-header">
            <h2 class="section-title">Projets Citoyens Récents</h2>
            <p class="section-subtitle">
              Découvrez les dernières initiatives proposées par les citoyens de notre commune
            </p>
          </div>

          <!-- Chargement -->
          <div v-if="enCoursChargementProjets" class="text-center py-12">
            <div class="loading-spinner mx-auto mb-4"></div>
            <p class="text-gray-600">Chargement des projets...</p>
          </div>

          <!-- Projets -->
          <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div 
              v-for="projet in projetsRecents" 
              :key="projet.id"
              class="card hover-lift"
            >
              <div class="card-header">
                <div class="flex items-center justify-between mb-3">
                  <span :class="['badge', getBadgeClass(projet.statut)]">
                    {{ getStatutLabel(projet.statut) }}
                  </span>
                  <span class="text-sm text-gray-500">{{ projet.quartier }}</span>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ projet.titre }}</h3>
                <p class="text-gray-600 text-sm line-clamp-3">{{ projet.description }}</p>
              </div>
              
              <div class="card-footer">
                <div class="flex items-center justify-between">
                  <div class="text-sm text-gray-500">
                    <i class="bi bi-person me-1"></i>
                    {{ projet.prenom }} {{ projet.nom }}
                  </div>
                  <div class="text-sm font-semibold text-orange">
                    {{ formatBudget(projet.cout_estime) }}
                  </div>
                </div>
                
                <div class="flex items-center gap-4 mt-3 text-sm text-gray-500">
                  <span>
                    <i class="bi bi-hand-thumbs-up me-1"></i>
                    {{ projet.nombre_votes || 0 }}
                  </span>
                  <span>
                    <i class="bi bi-chat me-1"></i>
                    {{ projet.nombre_commentaires || 0 }}
                  </span>
                  <span class="ml-auto text-xs">
                    {{ projet.date_soumission_formatee }}
                  </span>
                </div>
              </div>
            </div>
          </div>

          <!-- Voir plus -->
          <div class="text-center mt-12">
            <button @click="goToAuth" class="btn btn-outline-primary">
              Voir tous les projets
              <i class="bi bi-arrow-right ms-2"></i>
            </button>
          </div>
        </div>
      </section>

      <!-- Section Participation -->
      <section id="participation" class="section bg-white">
        <div class="container">
          <div class="section-header">
            <h2 class="section-title">Comment Participer ?</h2>
            <p class="section-subtitle">
              Un processus simple et transparent en 4 étapes
            </p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div 
              v-for="(etape, index) in etapesParticipation" 
              :key="etape.id"
              class="text-center fade-in"
              :style="{ animationDelay: (index * 0.1) + 's' }"
            >
              <div class="w-16 h-16 bg-primary-color text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">
                {{ index + 1 }}
              </div>
              <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ etape.titre }}</h3>
              <p class="text-gray-600 text-sm">{{ etape.description }}</p>
            </div>
          </div>
        </div>
      </section>

      <!-- Section Contact -->
      <section id="contact" class="section">
        <div class="container">
          <div class="section-header">
            <h2 class="section-title">Nous Contacter</h2>
            <p class="section-subtitle">
              Une question ? Une suggestion ? N'hésitez pas à nous contacter
            </p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mx-auto">
            <div class="text-center">
              <div class="w-12 h-12 bg-primary-color text-white rounded-lg flex items-center justify-center mx-auto mb-4">
                <i class="bi bi-geo-alt"></i>
              </div>
              <h3 class="font-semibold text-gray-900 mb-2">Adresse</h3>
              <p class="text-gray-600 text-sm">
                Mairie de la Commune<br>
                Abidjan, Côte d'Ivoire
              </p>
            </div>

            <div class="text-center">
              <div class="w-12 h-12 bg-primary-color text-white rounded-lg flex items-center justify-center mx-auto mb-4">
                <i class="bi bi-telephone"></i>
              </div>
              <h3 class="font-semibold text-gray-900 mb-2">Téléphone</h3>
              <p class="text-gray-600 text-sm">
                +225 XX XX XX XX
              </p>
            </div>

            <div class="text-center">
              <div class="w-12 h-12 bg-primary-color text-white rounded-lg flex items-center justify-center mx-auto mb-4">
                <i class="bi bi-envelope"></i>
              </div>
              <h3 class="font-semibold text-gray-900 mb-2">Email</h3>
              <p class="text-gray-600 text-sm">
                contact@mairie-commune.ci
              </p>
            </div>
          </div>
        </div>
      </section>
    </main>

    <!-- Footer sobre -->
    <footer class="bg-gray-800 text-white py-12">
      <div class="container">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <div>
            <div class="flex items-center gap-3 mb-4">
              <div class="w-8 h-8 bg-primary-color rounded-lg flex items-center justify-center">
                <i class="bi bi-bank2"></i>
              </div>
              <span class="font-semibold">Budget Participatif Municipal</span>
            </div>
            <p class="text-gray-300 text-sm">
              Plateforme citoyenne pour le développement participatif de notre commune.
            </p>
          </div>

          <div>
            <h4 class="font-semibold mb-4">Liens Utiles</h4>
            <ul class="space-y-2 text-sm text-gray-300">
              <li><a href="#" class="hover:text-white transition-colors">Accueil</a></li>
              <li><a href="#projets" class="hover:text-white transition-colors">Projets</a></li>
              <li><a href="#participation" class="hover:text-white transition-colors">Participation</a></li>
              <li><a href="#contact" class="hover:text-white transition-colors">Contact</a></li>
            </ul>
          </div>

          <div>
            <h4 class="font-semibold mb-4">Informations</h4>
            <ul class="space-y-2 text-sm text-gray-300">
              <li>Conditions d'utilisation</li>
              <li>Politique de confidentialité</li>
              <li>Aide et support</li>
            </ul>
          </div>
        </div>

        <div class="border-t border-gray-700 mt-8 pt-8 text-center text-sm text-gray-400">
          <p>&copy; 2024 Budget Participatif Municipal - Côte d'Ivoire. Tous droits réservés.</p>
        </div>
      </div>
    </footer>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { statistiquesAPI, projetsAPI } from '@/services/api'

export default {
  name: 'SoberLandingPage',
  setup() {
    const router = useRouter()
    
    // État réactif
    const enCoursChargement = ref(false)
    const enCoursChargementProjets = ref(false)
    const erreurChargement = ref('')
    const statsGenerales = ref({})
    const projetsRecents = ref([])
    const budgetUtilise = ref(68)

    // Navigation
    const navSections = ref([
      { id: 'hero', label: 'Accueil' },
      { id: 'projets', label: 'Projets' },
      { id: 'participation', label: 'Participation' },
      { id: 'contact', label: 'Contact' }
    ])

    // Étapes de participation
    const etapesParticipation = ref([
      {
        id: 1,
        titre: 'Inscription',
        description: 'Créez votre compte citoyen avec vos justificatifs'
      },
      {
        id: 2,
        titre: 'Proposition',
        description: 'Soumettez vos idées de projets avec un budget détaillé'
      },
      {
        id: 3,
        titre: 'Vote',
        description: 'Votez pour les projets qui vous tiennent à cœur'
      },
      {
        id: 4,
        titre: 'Réalisation',
        description: 'Suivez la mise en œuvre des projets sélectionnés'
      }
    ])

    // Méthodes
    const formatBudget = (montant) => {
      if (!montant) return '0 FCFA'
      return new Intl.NumberFormat('fr-FR').format(montant) + ' FCFA'
    }

    const getBadgeClass = (statut) => {
      const classes = {
        'valide': 'badge-success',
        'en_verification': 'badge-warning',
        'soumis': 'badge-info',
        'rejete': 'badge-error'
      }
      return classes[statut] || 'badge-gray'
    }

    const getStatutLabel = (statut) => {
      const labels = {
        'valide': 'Validé',
        'en_verification': 'En vérification',
        'soumis': 'Soumis',
        'rejete': 'Rejeté'
      }
      return labels[statut] || statut
    }

    const scrollToSection = (sectionId) => {
      const element = document.getElementById(sectionId)
      if (element) {
        element.scrollIntoView({ behavior: 'smooth' })
      }
    }

    const goToAuth = () => {
      router.push('/auth')
    }

    const goToDashboard = () => {
      router.push('/dashboard')
    }

    const chargerDonnees = async () => {
      enCoursChargement.value = true
      enCoursChargementProjets.value = true
      erreurChargement.value = ''

      try {
        // Charger les statistiques
        const statsResponse = await statistiquesAPI.obtenirGenerales()
        if (statsResponse.success) {
          statsGenerales.value = statsResponse.data
        }

        // Charger les projets récents
        const projetsResponse = await projetsAPI.obtenirRecents(6)
        if (projetsResponse.success) {
          projetsRecents.value = projetsResponse.data.slice(0, 6) // Limiter à 6 projets
        }

      } catch (error) {
        console.error('Erreur lors du chargement des données:', error)
        erreurChargement.value = 'Impossible de charger les données du serveur'
        
        // Données de fallback
        statsGenerales.value = {
          budget_total: 100000000,
          nb_projets: 45,
          nb_votes: 1247,
          nb_projets_valides: 23,
          nb_citoyens_actifs: 156
        }

        projetsRecents.value = [
          {
            id: 1,
            titre: 'Rénovation École Primaire Adjamé',
            description: 'Modernisation complète des salles de classe et des équipements pédagogiques.',
            cout_estime: 15000000,
            quartier: 'Adjamé',
            statut: 'valide',
            nom: 'Kouamé',
            prenom: 'Jean',
            nombre_votes: 89,
            nombre_commentaires: 23,
            date_soumission_formatee: '15/01/2024'
          },
          {
            id: 2,
            titre: 'Construction Dispensaire Yopougon',
            description: 'Création d\'un centre de santé de proximité pour améliorer l\'accès aux soins.',
            cout_estime: 25000000,
            quartier: 'Yopougon',
            statut: 'en_verification',
            nom: 'Koffi',
            prenom: 'Marie',
            nombre_votes: 67,
            nombre_commentaires: 15,
            date_soumission_formatee: '12/01/2024'
          },
          {
            id: 3,
            titre: 'Aménagement Espaces Verts',
            description: 'Création de jardins publics et d\'aires de jeux pour enfants.',
            cout_estime: 8000000,
            quartier: 'Cocody',
            statut: 'soumis',
            nom: 'Diallo',
            prenom: 'Fatou',
            nombre_votes: 45,
            nombre_commentaires: 12,
            date_soumission_formatee: '10/01/2024'
          }
        ]
      } finally {
        enCoursChargement.value = false
        enCoursChargementProjets.value = false
      }
    }

    // Initialisation
    onMounted(() => {
      chargerDonnees()
    })

    return {
      enCoursChargement,
      enCoursChargementProjets,
      erreurChargement,
      statsGenerales,
      projetsRecents,
      budgetUtilise,
      navSections,
      etapesParticipation,
      formatBudget,
      getBadgeClass,
      getStatutLabel,
      scrollToSection,
      goToAuth,
      goToDashboard
    }
  }
}
</script>

<style scoped>
/* Styles spécifiques au composant */
.line-clamp-3 {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  line-clamp: 3; /* Standard property for compatibility */
  -webkit-box-orient: vertical;
  overflow: hidden;
}

/* Animation pour les éléments qui apparaissent */
.fade-in {
  animation: fadeIn 0.8s ease-out;
}

.slide-up {
  animation: slideUp 0.8s ease-out;
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .section-title {
    font-size: 1.875rem;
  }
  
  .text-4xl {
    font-size: 2rem;
  }
  
  .grid-cols-3 {
    grid-template-columns: 1fr;
  }
}
</style>
