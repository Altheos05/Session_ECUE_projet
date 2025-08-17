<template>
  <div class="simulation-view">
    <!-- Header -->
    <div class="page-header bg-light border-bottom">
      <div class="container-fluid">
        <div class="row align-items-center py-3">
          <div class="col-md-8">
            <h1 class="h3 mb-1">
              <i class="bi bi-calculator me-2"></i>
              Simulation Budgétaire
            </h1>
            <p class="text-muted mb-0">
              Résultats de la priorisation basée sur les votes citoyens
            </p>
          </div>
          <div class="col-md-4 text-md-end">
            <button 
              class="btn btn-outline-primary me-2"
              @click="actualiserSimulation"
              :disabled="loading"
            >
              <i class="bi bi-arrow-clockwise me-1"></i>
              Actualiser
            </button>
            <button 
              class="btn btn-outline-secondary"
              @click="$router.go(-1)"
            >
              <i class="bi bi-arrow-left me-1"></i>
              Retour
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Contenu principal -->
    <div class="main-content">
      <div class="container-fluid">
        <!-- État de chargement -->
        <div v-if="loading" class="text-center py-5">
          <div class="spinner-border text-municipal" role="status">
            <span class="visually-hidden">Chargement...</span>
          </div>
          <p class="mt-3 text-muted">Calcul de la simulation en cours...</p>
        </div>

        <!-- Message d'erreur -->
        <div v-else-if="error" class="alert alert-danger" role="alert">
          <i class="bi bi-exclamation-triangle me-2"></i>
          {{ error }}
          <button class="btn btn-sm btn-outline-danger ms-2" @click="chargerSimulation">
            Réessayer
          </button>
        </div>

        <!-- Résultats de simulation -->
        <div v-else-if="simulation" class="simulation-results">
          <!-- Résumé général -->
          <div class="row mb-4">
            <div class="col-lg-8">
              <div class="card card-custom">
                <div class="card-header">
                  <h5 class="card-title mb-0">
                    <i class="bi bi-pie-chart me-2"></i>
                    Résumé de la Simulation
                  </h5>
                </div>
                <div class="card-body">
                  <div class="row g-4">
                    <div class="col-md-3">
                      <div class="stat-card text-center">
                        <div class="stat-number text-success">{{ simulation.projets_retenus?.length || 0 }}</div>
                        <div class="stat-label">Projets Retenus</div>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="stat-card text-center">
                        <div class="stat-number text-municipal">{{ formatMontantFCFA(simulation.budget_utilise || 0) }}</div>
                        <div class="stat-label">Budget Utilisé</div>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="stat-card text-center">
                        <div class="stat-number text-info">{{ simulation.pourcentage_utilisation || 0 }}%</div>
                        <div class="stat-label">Taux d'Utilisation</div>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="stat-card text-center">
                        <div class="stat-number text-warning">{{ formatMontantFCFA(simulation.budget_restant || 0) }}</div>
                        <div class="stat-label">Budget Restant</div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="col-lg-4">
              <div class="card card-custom">
                <div class="card-header">
                  <h5 class="card-title mb-0">
                    <i class="bi bi-graph-up me-2"></i>
                    Efficacité
                  </h5>
                </div>
                <div class="card-body text-center">
                  <div class="efficiency-circle mb-3">
                    <div class="circle-progress" :style="{ '--percentage': simulation.pourcentage_utilisation || 0 }">
                      <div class="circle-inner">
                        <div class="percentage">{{ simulation.pourcentage_utilisation || 0 }}%</div>
                        <div class="label">Utilisé</div>
                      </div>
                    </div>
                  </div>
                  <p class="text-muted mb-0">
                    Optimisation basée sur le rapport votes/coût
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Projets retenus -->
          <div class="row">
            <div class="col-lg-8">
              <div class="card card-custom">
                <div class="card-header d-flex justify-content-between align-items-center">
                  <h5 class="card-title mb-0">
                    <i class="bi bi-check-circle me-2"></i>
                    Projets Retenus par la Simulation
                  </h5>
                  <span class="badge bg-success">{{ simulation.projets_retenus?.length || 0 }} projets</span>
                </div>
                <div class="card-body">
                  <div v-if="simulation.projets_retenus && simulation.projets_retenus.length > 0">
                    <div class="table-responsive">
                      <table class="table table-hover">
                        <thead>
                          <tr>
                            <th>Rang</th>
                            <th>Projet</th>
                            <th>Quartier</th>
                            <th>Votes</th>
                            <th>Coût</th>
                            <th>Ratio V/C</th>
                            <th>Statut</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr 
                            v-for="(projet, index) in simulation.projets_retenus" 
                            :key="projet.id"
                            class="projet-row"
                            @click="voirDetailsProjet(projet.id)"
                          >
                            <td>
                              <span class="badge bg-primary">{{ index + 1 }}</span>
                            </td>
                            <td>
                              <div class="projet-info">
                                <div class="fw-medium">{{ projet.titre }}</div>
                                <small class="text-muted">{{ projet.description.substring(0, 60) }}...</small>
                              </div>
                            </td>
                            <td>
                              <span class="badge bg-light text-dark">{{ projet.quartier }}</span>
                            </td>
                            <td>
                              <span class="text-primary fw-medium">{{ projet.nombre_votes }}</span>
                            </td>
                            <td>
                              <span class="text-municipal fw-medium">{{ formatMontantFCFA(projet.cout_estime) }}</span>
                            </td>
                            <td>
                              <span class="badge bg-info">{{ calculerRatio(projet.nombre_votes, projet.cout_estime) }}</span>
                            </td>
                            <td>
                              <span class="badge" :class="getStatusBadgeClass(projet.statut)">
                                {{ getStatusDisplayName(projet.statut) }}
                              </span>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                  <div v-else class="text-center py-4 text-muted">
                    <i class="bi bi-inbox fs-2 mb-2"></i>
                    <p>Aucun projet retenu dans cette simulation</p>
                  </div>
                </div>
              </div>
            </div>

            <!-- Sidebar avec détails -->
            <div class="col-lg-4">
              <div class="sidebar-content">
                <!-- Méthode de calcul -->
                <div class="card card-custom mb-4">
                  <div class="card-header">
                    <h5 class="card-title mb-0">
                      <i class="bi bi-gear me-2"></i>
                      Méthode de Calcul
                    </h5>
                  </div>
                  <div class="card-body">
                    <div class="method-item mb-3">
                      <h6><i class="bi bi-1-circle text-primary me-1"></i> Algorithme Glouton</h6>
                      <p class="small text-muted mb-0">
                        Priorisation basée sur le ratio votes/coût pour optimiser l'impact citoyen.
                      </p>
                    </div>
                    
                    <div class="method-item mb-3">
                      <h6><i class="bi bi-2-circle text-success me-1"></i> Contrainte Budgétaire</h6>
                      <p class="small text-muted mb-0">
                        Respect strict de l'enveloppe budgétaire totale allouée.
                      </p>
                    </div>
                    
                    <div class="method-item">
                      <h6><i class="bi bi-3-circle text-info me-1"></i> Maximisation Impact</h6>
                      <p class="small text-muted mb-0">
                        Sélection des projets ayant le meilleur rapport satisfaction/investissement.
                      </p>
                    </div>
                  </div>
                </div>

                <!-- Projets non retenus -->
                <div class="card card-custom mb-4">
                  <div class="card-header">
                    <h5 class="card-title mb-0">
                      <i class="bi bi-x-circle me-2"></i>
                      Projets Non Retenus
                    </h5>
                  </div>
                  <div class="card-body">
                    <div v-if="simulation.projets_non_retenus && simulation.projets_non_retenus.length > 0">
                      <div class="small text-muted mb-2">
                        {{ simulation.projets_non_retenus.length }} projets non retenus par manque de budget
                      </div>
                      <div class="non-retained-list">
                        <div 
                          v-for="projet in simulation.projets_non_retenus.slice(0, 5)" 
                          :key="projet.id"
                          class="non-retained-item d-flex justify-content-between align-items-center mb-2"
                        >
                          <div class="flex-grow-1">
                            <div class="small fw-medium">{{ projet.titre }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">
                              {{ projet.nombre_votes }} votes • {{ formatMontantFCFA(projet.cout_estime) }}
                            </div>
                          </div>
                        </div>
                        <div v-if="simulation.projets_non_retenus.length > 5" class="text-center mt-2">
                          <small class="text-muted">
                            et {{ simulation.projets_non_retenus.length - 5 }} autres...
                          </small>
                        </div>
                      </div>
                    </div>
                    <div v-else class="text-center text-muted py-2">
                      <small>Tous les projets ont pu être intégrés</small>
                    </div>
                  </div>
                </div>

                <!-- Actions -->
                <div class="card card-custom">
                  <div class="card-header">
                    <h5 class="card-title mb-0">
                      <i class="bi bi-lightning me-2"></i>
                      Actions
                    </h5>
                  </div>
                  <div class="card-body">
                    <div class="d-grid gap-2">
                      <button 
                        class="btn btn-municipal"
                        @click="$router.push('/')"
                      >
                        <i class="bi bi-collection me-1"></i>
                        Voir Tous les Projets
                      </button>
                      <button 
                        v-if="authStore.hasPermission('submit_project')"
                        class="btn btn-outline-primary"
                        @click="$router.push('/submit')"
                      >
                        <i class="bi bi-plus-circle me-1"></i>
                        Nouveau Projet
                      </button>
                      <button 
                        class="btn btn-outline-success"
                        @click="exporterResultats"
                      >
                        <i class="bi bi-download me-1"></i>
                        Exporter Résultats
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Aucune donnée -->
        <div v-else class="text-center py-5">
          <i class="bi bi-calculator fs-1 text-muted mb-3"></i>
          <h4 class="text-muted">Aucune simulation disponible</h4>
          <p class="text-muted">
            Les résultats de simulation apparaîtront ici une fois que des votes auront été enregistrés.
          </p>
          <button 
            class="btn btn-municipal"
            @click="$router.push('/')"
          >
            <i class="bi bi-collection me-1"></i>
            Découvrir les Projets
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useBudgetStore } from '@/stores/budget'
import { useNotificationStore } from '@/stores/notifications'
import { simulationAPI, handleApiError } from '@/services/api'

const router = useRouter()
const budgetStore = useBudgetStore()
const notificationStore = useNotificationStore()

// État réactif
const simulation = ref(null)
const loading = ref(false)
const error = ref('')

// Méthodes utilitaires
function formatMontantFCFA(montant) {
  if (!montant) return '0 FCFA'
  return new Intl.NumberFormat('fr-FR').format(montant) + ' FCFA'
}

function calculerRatio(votes, cout) {
  if (!cout || cout === 0) return '∞'
  const ratio = votes / (cout / 1000000) // Ratio votes par million FCFA
  return ratio.toFixed(2)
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

// Actions
async function chargerSimulation() {
  loading.value = true
  error.value = ''
  
  try {
    const response = await axios.get('/api/simulation.php')
    if (response.data.success) {
      simulation.value = response.data.data
    } else {
      error.value = response.data.message || 'Erreur lors du chargement de la simulation'
    }
  } catch (err) {
    console.error('Erreur lors du chargement de la simulation:', err)
    error.value = 'Impossible de charger la simulation. Vérifiez votre connexion.'
  } finally {
    loading.value = false
  }
}

async function actualiserSimulation() {
  if (loading.value) return // Éviter les appels multiples
  
  try {
    console.log('Actualisation de la simulation...')
    
    // Notification de début
    notificationStore.ajouterNotification({
      type: 'info',
      message: 'Actualisation de la simulation en cours...'
    })
    
    // Recharger la simulation avec de nouvelles données
    await chargerSimulation()
    
    // Notification de succès
    notificationStore.ajouterNotification({
      type: 'success',
      message: 'Simulation actualisée avec succès !'
    })
    
  } catch (error) {
    console.error('Erreur lors de l\'actualisation:', error)
    
    notificationStore.ajouterNotification({
      type: 'error',
      message: handleApiError(error, 'Impossible d\'actualiser la simulation')
    })
  }
}

function voirDetailsProjet(projetId) {
  // Rediriger vers la page d'accueil avec focus sur le projet
  router.push(`/?projet=${projetId}`)
}

function exporterResultats() {
  if (!simulation.value) return
  
  // Créer un objet avec les données à exporter
  const donnees = {
    date_simulation: new Date().toISOString(),
    budget_total: budgetStore.budgetTotal,
    budget_utilise: simulation.value.budget_utilise,
    pourcentage_utilisation: simulation.value.pourcentage_utilisation,
    projets_retenus: simulation.value.projets_retenus?.map(p => ({
      titre: p.titre,
      quartier: p.quartier,
      cout_estime: p.cout_estime,
      nombre_votes: p.nombre_votes,
      ratio_votes_cout: calculerRatio(p.nombre_votes, p.cout_estime)
    })) || [],
    projets_non_retenus: simulation.value.projets_non_retenus?.length || 0
  }
  
  // Créer et télécharger le fichier JSON
  const blob = new Blob([JSON.stringify(donnees, null, 2)], { 
    type: 'application/json' 
  })
  const url = URL.createObjectURL(blob)
  const a = document.createElement('a')
  a.href = url
  a.download = `simulation_budget_participatif_${new Date().toISOString().split('T')[0]}.json`
  document.body.appendChild(a)
  a.click()
  document.body.removeChild(a)
  URL.revokeObjectURL(url)
  
  // Notification
  window.dispatchEvent(new CustomEvent('show-notification', {
    detail: {
      type: 'success',
      message: 'Résultats exportés avec succès',
      title: 'Export terminé'
    }
  }))
}

// Initialisation
onMounted(async () => {
  await budgetStore.chargerBudget()
  await chargerSimulation()
})
</script>

<style scoped>
.simulation-view {
  min-height: 100vh;
}

.main-content {
  padding: 2rem 0;
}

.sidebar-content {
  position: sticky;
  top: 100px;
}

.stat-card {
  background: white;
  border-radius: 8px;
  padding: 1.5rem 1rem;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  transition: transform 0.2s ease;
}

.stat-card:hover {
  transform: translateY(-2px);
}

.stat-number {
  font-size: 1.5rem;
  font-weight: 700;
  line-height: 1;
}

.stat-label {
  font-size: 0.8rem;
  color: #6b7280;
  margin-top: 0.5rem;
}

.efficiency-circle {
  display: flex;
  justify-content: center;
}

.circle-progress {
  width: 120px;
  height: 120px;
  border-radius: 50%;
  background: conic-gradient(
    var(--color-municipal-primary) 0deg,
    var(--color-municipal-primary) calc(var(--percentage, 0) * 3.6deg),
    #e5e7eb calc(var(--percentage, 0) * 3.6deg),
    #e5e7eb 360deg
  );
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
}

.circle-inner {
  width: 80px;
  height: 80px;
  background: white;
  border-radius: 50%;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.percentage {
  font-size: 1.2rem;
  font-weight: 700;
  color: var(--color-municipal-primary);
}

.label {
  font-size: 0.7rem;
  color: #6b7280;
  margin-top: 2px;
}

.projet-row {
  cursor: pointer;
  transition: background-color 0.2s ease;
}

.projet-row:hover {
  background-color: #f8f9fa;
}

.projet-info {
  max-width: 250px;
}

.method-item {
  padding-bottom: 1rem;
  border-bottom: 1px solid #f0f0f0;
}

.method-item:last-child {
  border-bottom: none;
  padding-bottom: 0;
}

.non-retained-item {
  padding: 0.5rem;
  background: #f8f9fa;
  border-radius: 6px;
  border-left: 3px solid #dc3545;
}

/* Responsive */
@media (max-width: 992px) {
  .sidebar-content {
    position: static;
    margin-top: 2rem;
  }
}

@media (max-width: 768px) {
  .main-content {
    padding: 1rem 0;
  }
  
  .table-responsive {
    font-size: 0.9rem;
  }
  
  .circle-progress {
    width: 100px;
    height: 100px;
  }
  
  .circle-inner {
    width: 70px;
    height: 70px;
  }
  
  .percentage {
    font-size: 1rem;
  }
}
</style>
