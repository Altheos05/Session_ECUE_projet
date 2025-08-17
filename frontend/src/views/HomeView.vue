<template>
  <div class="home-view">
    <!-- Header avec informations budget -->
    <div class="page-header bg-light border-bottom">
      <div class="container-fluid">
        <div class="row align-items-center py-3">
          <div class="col-md-8">
            <h1 class="h3 mb-1">
              <i class="bi bi-collection me-2"></i>
              Projets Municipaux
            </h1>
            <p class="text-muted mb-0">
              Découvrez et votez pour les projets qui vous tiennent à cœur
            </p>
          </div>
          <div class="col-md-4 text-md-end">
            <div class="d-flex align-items-center justify-content-md-end">
              <button 
                v-if="authStore.hasPermission('vote') && budgetStore.projetsSelectionnes.length > 0"
                class="btn btn-success me-2"
                @click="confirmerVotes"
                :disabled="budgetStore.loading || !budgetStore.selectionValide"
              >
                <i class="bi bi-check-circle me-1"></i>
                Confirmer mes Votes ({{ budgetStore.projetsSelectionnes.length }})
              </button>
              <button 
                v-if="authStore.hasPermission('submit_project')"
                class="btn btn-municipal"
                @click="$router.push('/submit')"
              >
                <i class="bi bi-plus-circle me-1"></i>
                Nouveau Projet
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Filtres et recherche -->
    <div class="filters-section bg-white border-bottom">
      <div class="container-fluid">
        <div class="row py-3">
          <div class="col-md-6">
            <div class="input-group">
              <span class="input-group-text">
                <i class="bi bi-search"></i>
              </span>
              <input
                type="text"
                class="form-control"
                placeholder="Rechercher un projet..."
                v-model="filtres.recherche"
                @input="appliquerFiltres"
              >
            </div>
          </div>
          <div class="col-md-6">
            <div class="row g-2">
              <div class="col-sm-6">
                <select 
                  class="form-select"
                  v-model="filtres.statut"
                  @change="appliquerFiltres"
                >
                  <option value="">Tous les statuts</option>
                  <option value="soumis">Soumis</option>
                  <option value="en_verification">En vérification</option>
                  <option value="valide">Validé</option>
                  <option value="refuse">Refusé</option>
                </select>
              </div>
              <div class="col-sm-6">
                <select 
                  class="form-select"
                  v-model="filtres.tri"
                  @change="appliquerFiltres"
                >
                  <option value="date_desc">Plus récents</option>
                  <option value="date_asc">Plus anciens</option>
                  <option value="votes_desc">Plus votés</option>
                  <option value="cout_asc">Coût croissant</option>
                  <option value="cout_desc">Coût décroissant</option>
                </select>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Contenu principal -->
    <div class="main-content">
      <div class="container-fluid">
        <div class="row">
          <!-- Liste des projets -->
          <div class="col-lg-8">
            <!-- État de chargement -->
            <div v-if="loading" class="text-center py-5">
              <div class="spinner-border text-municipal" role="status">
                <span class="visually-hidden">Chargement...</span>
              </div>
              <p class="mt-3 text-muted">Chargement des projets...</p>
            </div>

            <!-- Message d'erreur -->
            <div v-else-if="error" class="alert alert-danger" role="alert">
              <i class="bi bi-exclamation-triangle me-2"></i>
              {{ error }}
              <button class="btn btn-sm btn-outline-danger ms-2" @click="chargerProjets">
                Réessayer
              </button>
            </div>

            <!-- Liste des projets -->
            <div v-else-if="projetsFiltres.length > 0" class="projets-list">
              <div class="row g-4">
                <div 
                  v-for="projet in projetsPagines" 
                  :key="projet.id" 
                  class="col-12"
                >
                  <ProjectCard 
                    :projet="projet"
                    :selectionne="budgetStore.isProjetSelectionne(projet.id)"
                    :peut-voter="authStore.hasPermission('vote') && peutVoterProjet(projet)"
                    :peut-commenter="authStore.hasPermission('comment')"
                    :peut-valider="authStore.hasPermission('validate_project')"
                    :peut-administrer="authStore.hasPermission('admin_project')"
                    @vote-toggle="toggleVoteProjet"
                    @commenter="ouvrirCommentaires"
                    @valider="validerProjet"
                    @refuser="refuserProjet"
                    @supprimer="supprimerProjet"
                  />
                </div>
              </div>

              <!-- Pagination -->
              <nav v-if="totalPages > 1" class="mt-4" aria-label="Navigation des projets">
                <ul class="pagination justify-content-center">
                  <li class="page-item" :class="{ disabled: pageActuelle === 1 }">
                    <button 
                      class="page-link" 
                      @click="changerPage(pageActuelle - 1)"
                      :disabled="pageActuelle === 1"
                    >
                      <i class="bi bi-chevron-left"></i>
                    </button>
                  </li>
                  
                  <li 
                    v-for="page in pagesVisibles" 
                    :key="page"
                    class="page-item" 
                    :class="{ active: page === pageActuelle }"
                  >
                    <button class="page-link" @click="changerPage(page)">
                      {{ page }}
                    </button>
                  </li>
                  
                  <li class="page-item" :class="{ disabled: pageActuelle === totalPages }">
                    <button 
                      class="page-link" 
                      @click="changerPage(pageActuelle + 1)"
                      :disabled="pageActuelle === totalPages"
                    >
                      <i class="bi bi-chevron-right"></i>
                    </button>
                  </li>
                </ul>
              </nav>
            </div>

            <!-- Aucun projet trouvé -->
            <div v-else class="text-center py-5">
              <i class="bi bi-inbox fs-1 text-muted mb-3"></i>
              <h4 class="text-muted">Aucun projet trouvé</h4>
              <p class="text-muted">
                {{ filtres.recherche || filtres.statut ? 
                   'Essayez de modifier vos critères de recherche.' : 
                   'Aucun projet n\'a encore été soumis.' }}
              </p>
              <button 
                v-if="authStore.hasPermission('submit_project')"
                class="btn btn-municipal"
                @click="$router.push('/submit')"
              >
                <i class="bi bi-plus-circle me-1"></i>
                Soumettre le Premier Projet
              </button>
            </div>
          </div>

          <!-- Sidebar avec résumé budget et actions -->
          <div class="col-lg-4">
            <div class="sidebar-content">
              <!-- Résumé de sélection -->
              <div v-if="authStore.hasPermission('vote')" class="card card-custom mb-4">
                <div class="card-header">
                  <h5 class="card-title mb-0">
                    <i class="bi bi-check2-square me-2"></i>
                    Ma Sélection
                  </h5>
                </div>
                <div class="card-body">
                  <div v-if="budgetStore.projetsSelectionnes.length === 0" class="text-center text-muted py-3">
                    <i class="bi bi-inbox fs-2 mb-2"></i>
                    <p class="mb-0">Aucun projet sélectionné</p>
                    <small>Cliquez sur les projets pour voter</small>
                  </div>
                  
                  <div v-else>
                    <!-- Projets sélectionnés -->
                    <div class="selected-projects mb-3">
                      <div 
                        v-for="projetId in budgetStore.projetsSelectionnes" 
                        :key="projetId"
                        class="selected-project-item d-flex align-items-center justify-content-between mb-2"
                      >
                        <div class="flex-grow-1">
                          <div class="fw-medium">{{ getProjetTitre(projetId) }}</div>
                          <small class="text-muted">{{ budgetStore.formatMontantFCFA(getProjetCout(projetId)) }}</small>
                        </div>
                        <button 
                          class="btn btn-sm btn-outline-danger"
                          @click="toggleVoteProjet(projetId)"
                          title="Retirer de la sélection"
                        >
                          <i class="bi bi-x"></i>
                        </button>
                      </div>
                    </div>

                    <!-- Résumé budget -->
                    <div class="budget-summary">
                      <div class="row g-2 text-center mb-3">
                        <div class="col-6">
                          <div class="stat-value text-primary">{{ budgetStore.projetsSelectionnes.length }}</div>
                          <div class="stat-label">Projets</div>
                        </div>
                        <div class="col-6">
                          <div class="stat-value" :class="budgetStore.selectionValide ? 'text-success' : 'text-danger'">
                            {{ budgetStore.formatMontantFCFA(budgetStore.coutSelection) }}
                          </div>
                          <div class="stat-label">Coût Total</div>
                        </div>
                      </div>

                      <!-- Barre de progression budget -->
                      <div class="progress mb-2" style="height: 8px;">
                        <div 
                          class="progress-bar"
                          :class="budgetStore.selectionValide ? 'bg-success' : 'bg-danger'"
                          :style="{ width: Math.min(budgetStore.pourcentageSelection, 100) + '%' }"
                        ></div>
                      </div>
                      
                      <div class="d-flex justify-content-between small text-muted mb-3">
                        <span>{{ budgetStore.pourcentageSelection }}% utilisé</span>
                        <span>{{ budgetStore.formatMontantFCFA(budgetStore.budgetTotal) }} total</span>
                      </div>

                      <!-- Message de validation -->
                      <div v-if="!budgetStore.selectionValide" class="alert alert-warning alert-sm">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        Budget dépassé de {{ budgetStore.formatMontantFCFA(budgetStore.coutSelection - budgetStore.budgetTotal) }}
                      </div>

                      <!-- Boutons d'action -->
                      <div class="d-grid gap-2">
                        <button 
                          class="btn btn-success"
                          @click="confirmerVotes"
                          :disabled="budgetStore.loading || !budgetStore.selectionValide"
                        >
                          <i class="bi bi-check-circle me-1"></i>
                          Confirmer mes Votes
                        </button>
                        <button 
                          class="btn btn-outline-secondary btn-sm"
                          @click="budgetStore.viderSelection"
                        >
                          <i class="bi bi-trash me-1"></i>
                          Vider la Sélection
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Statistiques générales -->
              <div class="card card-custom mb-4">
                <div class="card-header">
                  <h5 class="card-title mb-0">
                    <i class="bi bi-graph-up me-2"></i>
                    Statistiques
                  </h5>
                </div>
                <div class="card-body">
                  <div class="row g-3 text-center">
                    <div class="col-6">
                      <div class="stat-value text-primary">{{ statistiques.nb_projets || 0 }}</div>
                      <div class="stat-label">Projets</div>
                    </div>
                    <div class="col-6">
                      <div class="stat-value text-success">{{ statistiques.nb_votants || 0 }}</div>
                      <div class="stat-label">Votants</div>
                    </div>
                    <div class="col-6">
                      <div class="stat-value text-info">{{ statistiques.nb_votes_total || 0 }}</div>
                      <div class="stat-label">Votes</div>
                    </div>
                    <div class="col-6">
                      <div class="stat-value text-warning">{{ budgetStore.pourcentageUtilise }}%</div>
                      <div class="stat-label">Budget</div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Actions rapides -->
              <div class="card card-custom">
                <div class="card-header">
                  <h5 class="card-title mb-0">
                    <i class="bi bi-lightning me-2"></i>
                    Actions Rapides
                  </h5>
                </div>
                <div class="card-body">
                  <div class="d-grid gap-2">
                    <button 
                      v-if="authStore.hasPermission('submit_project')"
                      class="btn btn-municipal"
                      @click="$router.push('/submit')"
                    >
                      <i class="bi bi-plus-circle me-1"></i>
                      Nouveau Projet
                    </button>
                    <button 
                      class="btn btn-outline-primary"
                      @click="$router.push('/simulation')"
                    >
                      <i class="bi bi-calculator me-1"></i>
                      Voir la Simulation
                    </button>
                    <button 
                      v-if="authStore.hasPermission('view_notifications')"
                      class="btn btn-outline-info"
                      @click="$router.push('/notifications')"
                    >
                      <i class="bi bi-bell me-1"></i>
                      Mes Notifications
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useBudgetStore } from '@/stores/budget'
import { useNotificationStore } from '@/stores/notifications'
import { projetsAPI, votesAPI, handleApiError } from '@/services/api'
import ProjectCard from '@/components/ProjectCard.vue'
import BudgetMeter from '@/components/BudgetMeter.vue'

const authStore = useAuthStore()
const budgetStore = useBudgetStore()
const notificationStore = useNotificationStore()

// État réactif
const projets = ref([])
const loading = ref(false)
const error = ref('')
const statistiques = ref({})

// Filtres et pagination
const filtres = ref({
  recherche: '',
  statut: '',
  tri: 'date_desc'
})

const pageActuelle = ref(1)
const projetsParPage = 6

// Computed
const projetsFiltres = computed(() => {
  let resultats = [...projets.value]

  // Filtrage par recherche
  if (filtres.value.recherche) {
    const terme = filtres.value.recherche.toLowerCase()
    resultats = resultats.filter(projet => 
      projet.titre.toLowerCase().includes(terme) ||
      projet.description.toLowerCase().includes(terme) ||
      projet.quartier.toLowerCase().includes(terme)
    )
  }

  // Filtrage par statut
  if (filtres.value.statut) {
    resultats = resultats.filter(projet => projet.statut === filtres.value.statut)
  }

  // Tri
  switch (filtres.value.tri) {
    case 'date_desc':
      resultats.sort((a, b) => new Date(b.date_soumission) - new Date(a.date_soumission))
      break
    case 'date_asc':
      resultats.sort((a, b) => new Date(a.date_soumission) - new Date(b.date_soumission))
      break
    case 'votes_desc':
      resultats.sort((a, b) => b.nombre_votes - a.nombre_votes)
      break
    case 'cout_asc':
      resultats.sort((a, b) => a.cout_estime - b.cout_estime)
      break
    case 'cout_desc':
      resultats.sort((a, b) => b.cout_estime - a.cout_estime)
      break
  }

  return resultats
})

const totalPages = computed(() => Math.ceil(projetsFiltres.value.length / projetsParPage))

const projetsPagines = computed(() => {
  const debut = (pageActuelle.value - 1) * projetsParPage
  const fin = debut + projetsParPage
  return projetsFiltres.value.slice(debut, fin)
})

const pagesVisibles = computed(() => {
  const pages = []
  const total = totalPages.value
  const actuelle = pageActuelle.value
  
  if (total <= 7) {
    for (let i = 1; i <= total; i++) {
      pages.push(i)
    }
  } else {
    if (actuelle <= 4) {
      for (let i = 1; i <= 5; i++) pages.push(i)
      pages.push('...')
      pages.push(total)
    } else if (actuelle >= total - 3) {
      pages.push(1)
      pages.push('...')
      for (let i = total - 4; i <= total; i++) pages.push(i)
    } else {
      pages.push(1)
      pages.push('...')
      for (let i = actuelle - 1; i <= actuelle + 1; i++) pages.push(i)
      pages.push('...')
      pages.push(total)
    }
  }
  
  return pages
})

// Méthodes
async function chargerProjets() {
  loading.value = true
  error.value = ''
  
  try {
    const response = await axios.get('/api/projets.php')
    if (response.data.success) {
      projets.value = response.data.data.projets || []
      
      // Charger aussi les statistiques
      const statsResponse = await axios.get('/api/votes.php?action=statistiques')
      if (statsResponse.data.success) {
        statistiques.value = statsResponse.data.data.statistiques || {}
      }
    } else {
      error.value = response.data.message || 'Erreur lors du chargement des projets'
    }
  } catch (err) {
    console.error('Erreur lors du chargement des projets:', err)
    error.value = 'Impossible de charger les projets. Vérifiez votre connexion.'
  } finally {
    loading.value = false
  }
}

// Charger les votes de l'utilisateur connecté
async function chargerVotesUtilisateur() {
  if (!authStore.isAuthenticated || !authStore.user?.id) return
  
  try {
    console.log('Chargement des votes utilisateur...')
    const response = await votesAPI.obtenirParUtilisateur(authStore.user.id)
    
    if (response.success && response.data) {
      const votesUtilisateur = response.data.votes || []
      
      // Mettre à jour le store budget avec les projets déjà votés
      budgetStore.initialiserVotesExistants(votesUtilisateur)
      
      console.log(`${votesUtilisateur.length} votes utilisateur chargés`)
    }
  } catch (error) {
    console.error('Erreur lors du chargement des votes utilisateur:', error)
    // Ne pas afficher d'erreur à l'utilisateur pour cette opération
  }
}

function appliquerFiltres() {
  pageActuelle.value = 1 // Retour à la première page lors du filtrage
  chargerProjets() // Recharger les projets avec les nouveaux filtres
}

function changerPage(page) {
  if (page >= 1 && page <= totalPages.value && page !== '...') {
    pageActuelle.value = page
    // Scroll vers le haut de la liste
    document.querySelector('.projets-list')?.scrollIntoView({ behavior: 'smooth' })
  }
}

function peutVoterProjet(projet) {
  // Vérifier si l'utilisateur peut voter pour ce projet
  return projet.statut === 'soumis' && authStore.statut === 'actif'
}

async function toggleVoteProjet(projetId) {
  const projet = projets.value.find(p => p.id === projetId)
  if (!projet || !peutVoterProjet(projet)) {
    notificationStore.ajouterNotification({
      type: 'warning',
      message: 'Vous ne pouvez pas voter pour ce projet.'
    })
    return
  }

  if (!authStore.isAuthenticated || !authStore.user?.id) {
    notificationStore.ajouterNotification({
      type: 'warning',
      message: 'Vous devez être connecté pour voter.'
    })
    return
  }

  try {
    if (budgetStore.isProjetSelectionne(projetId)) {
      // Retirer le projet de la sélection
      budgetStore.retirerProjet(projetId)
      
      // Si l'utilisateur a déjà voté, annuler le vote via l'API
      try {
        await votesAPI.annuler(projetId, authStore.user.id)
        console.log(`Vote annulé pour le projet ${projetId}`)
      } catch (error) {
        // Si l'annulation échoue, ce n'est pas grave (peut-être pas encore voté)
        console.log('Pas de vote à annuler ou erreur API:', error.message)
      }
      
    } else {
      // Vérifier si on peut ajouter le projet (budget)
      if (!budgetStore.peutAjouterProjet(projet)) {
        notificationStore.ajouterNotification({
          type: 'warning',
          message: 'Budget insuffisant pour ajouter ce projet à votre sélection.'
        })
        return
      }
      
      // Ajouter le projet à la sélection
      budgetStore.ajouterProjet(projet)
    }
    
  } catch (error) {
    console.error('Erreur lors du toggle vote:', error)
    notificationStore.ajouterNotification({
      type: 'error',
      message: 'Erreur lors de la gestion du vote.'
    })
  }
}

async function confirmerVotes() {
  if (!budgetStore.selectionValide || budgetStore.projetsSelectionnes.length === 0) {
    notificationStore.ajouterNotification({
      type: 'warning',
      message: 'Aucun projet sélectionné ou budget dépassé.'
    })
    return
  }

  if (!authStore.isAuthenticated || !authStore.user?.id) {
    notificationStore.ajouterNotification({
      type: 'error',
      message: 'Vous devez être connecté pour voter.'
    })
    return
  }

  try {
    budgetStore.loading = true
    console.log('Enregistrement des votes...')
    
    // Enregistrer chaque vote via l'API
    const promisesVotes = budgetStore.projetsSelectionnes.map(projetId => 
      votesAPI.voter(projetId, authStore.user.id)
    )
    
    await Promise.all(promisesVotes)
    
    // Notification de succès
    notificationStore.ajouterNotification({
      type: 'success',
      message: `Vos ${budgetStore.projetsSelectionnes.length} votes ont été enregistrés avec succès !`
    })
    
    // Réinitialiser la sélection
    budgetStore.reinitialiserSelection()
    
    // Recharger les projets pour mettre à jour les statistiques
    await chargerProjets()
    
  } catch (error) {
    console.error('Erreur lors de l\'enregistrement des votes:', error)
    
    notificationStore.ajouterNotification({
      type: 'error',
      message: handleApiError(error, 'Erreur lors de l\'enregistrement des votes')
    })
  } finally {
    budgetStore.loading = false
  }
}

function getProjetTitre(projetId) {
  const projet = projets.value.find(p => p.id === projetId)
  return projet ? projet.titre : 'Projet inconnu'
}

function getProjetCout(projetId) {
  const projet = projets.value.find(p => p.id === projetId)
  return projet ? projet.cout_estime : 0
}

function ouvrirCommentaires(projetId) {
  // TODO: Implémenter l'ouverture des commentaires
  console.log('Ouvrir commentaires pour projet:', projetId)
}

async function validerProjet(projetId) {
  // TODO: Implémenter la validation de projet (rôle municipalité)
  console.log('Valider projet:', projetId)
}

async function refuserProjet(projetId) {
  // TODO: Implémenter le refus de projet (rôle municipalité)
  console.log('Refuser projet:', projetId)
}

async function supprimerProjet(projetId) {
  // TODO: Implémenter la suppression de projet (rôle admin)
  console.log('Supprimer projet:', projetId)
}

// Watchers
watch(() => filtres.value, () => {
  appliquerFiltres()
}, { deep: true })

// Watcher pour recharger les projets quand la page change
watch(() => pageActuelle.value, () => {
  chargerProjets()
})

// Initialisation
onMounted(async () => {
  console.log('Initialisation de HomeView...')
  
  // Charger le budget depuis l'API ou le store
  await budgetStore.chargerBudget()
  
  // Charger les projets
  await chargerProjets()
  
  console.log('HomeView initialisé avec succès')
})
</script>

<style scoped>
.home-view {
  min-height: 100vh;
}

.page-header {
  position: sticky;
  top: 0;
  z-index: 10;
}

.filters-section {
  position: sticky;
  top: 80px;
  z-index: 9;
}

.main-content {
  padding: 2rem 0;
}

.sidebar-content {
  position: sticky;
  top: 160px;
}

.selected-project-item {
  padding: 0.5rem;
  background: #f8f9fa;
  border-radius: 6px;
  border-left: 3px solid var(--color-municipal-primary);
}

.budget-summary .progress {
  border-radius: 4px;
}

.stat-value {
  font-size: 1.5rem;
  font-weight: 700;
  line-height: 1;
}

.stat-label {
  font-size: 0.8rem;
  color: #6b7280;
  margin-top: 0.25rem;
}

.alert-sm {
  padding: 0.5rem 0.75rem;
  font-size: 0.875rem;
}

.pagination .page-link {
  border-color: #dee2e6;
  color: var(--color-municipal-primary);
}

.pagination .page-item.active .page-link {
  background-color: var(--color-municipal-primary);
  border-color: var(--color-municipal-primary);
}

.pagination .page-link:hover {
  background-color: var(--color-municipal-light);
  border-color: var(--color-municipal-primary);
}

/* Responsive */
@media (max-width: 992px) {
  .sidebar-content {
    position: static;
    margin-top: 2rem;
  }
  
  .filters-section {
    position: static;
  }
  
  .page-header {
    position: static;
  }
}

@media (max-width: 768px) {
  .main-content {
    padding: 1rem 0;
  }
  
  .page-header .row {
    text-align: center;
  }
  
  .page-header .col-md-4 {
    margin-top: 1rem;
  }
}
</style>
