<template>
  <div class="min-h-screen bg-gradient-to-br from-orange-50 to-vert-50">
    <!-- En-tête avec statistiques -->
    <div class="bg-white shadow-sm border-b">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
          <div>
            <h1 class="text-3xl font-bold text-gray-900">Projets Citoyens</h1>
            <p class="mt-1 text-gray-600">Découvrez et votez pour les projets qui transformeront Abidjan</p>
          </div>
          <div class="mt-4 lg:mt-0 grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="text-center">
              <div class="text-2xl font-bold text-orange-ci">{{ stats.projets_total }}</div>
              <div class="text-sm text-gray-500">Projets</div>
            </div>
            <div class="text-center">
              <div class="text-2xl font-bold text-vert-ci">{{ stats.projets_votes }}</div>
              <div class="text-sm text-gray-500">Ouverts au vote</div>
            </div>
            <div class="text-center">
              <div class="text-2xl font-bold text-blue-600">{{ formatBudget(stats.budget_utilise) }}</div>
              <div class="text-sm text-gray-500">Budget utilisé</div>
            </div>
            <div class="text-center">
              <div class="text-2xl font-bold text-green-600">{{ stats.votes_total }}</div>
              <div class="text-sm text-gray-500">Votes exprimés</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Section de filtres -->
    <div class="bg-white border-b">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
          <!-- Recherche -->
          <div class="relative">
            <MagnifyingGlassIcon class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" />
            <input
              v-model="filtres.recherche"
              type="text"
              placeholder="Rechercher un projet..."
              class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-ci focus:border-transparent"
              @input="appliquerFiltres"
            />
          </div>

          <!-- Filtre par statut -->
          <select 
            v-model="filtres.statut"
            @change="appliquerFiltres"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-ci focus:border-transparent"
          >
            <option value="">Tous les statuts</option>
            <option value="soumis">Soumis</option>
            <option value="en_verification">En vérification</option>
            <option value="valide">Validé (votable)</option>
            <option value="refuse">Refusé</option>
          </select>

          <!-- Filtre par catégorie -->
          <select 
            v-model="filtres.categorie"
            @change="appliquerFiltres"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-ci focus:border-transparent"
          >
            <option value="">Toutes les catégories</option>
            <option v-for="cat in categories" :key="cat.value" :value="cat.value">
              {{ cat.label }}
            </option>
          </select>

          <!-- Tri -->
          <select 
            v-model="filtres.tri"
            @change="appliquerFiltres"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-ci focus:border-transparent"
          >
            <option value="date_desc">Plus récents</option>
            <option value="date_asc">Plus anciens</option>
            <option value="votes_desc">Plus votés</option>
            <option value="cout_asc">Coût croissant</option>
            <option value="cout_desc">Coût décroissant</option>
          </select>
        </div>

        <!-- Filtres avancés -->
        <div class="mt-4 flex flex-wrap gap-2">
          <button
            @click="toggleFiltreAvance('quartier')"
            class="px-3 py-1 text-sm border rounded-full transition-colors duration-200"
            :class="filtresAvances.quartier ? 'bg-orange-ci text-white border-orange-ci' : 'bg-white text-gray-700 border-gray-300 hover:border-orange-ci'"
          >
            <MapPinIcon class="w-4 h-4 inline mr-1" />
            Quartier
          </button>
          <button
            @click="toggleFiltreAvance('budget')"
            class="px-3 py-1 text-sm border rounded-full transition-colors duration-200"
            :class="filtresAvances.budget ? 'bg-orange-ci text-white border-orange-ci' : 'bg-white text-gray-700 border-gray-300 hover:border-orange-ci'"
          >
            <CurrencyDollarIcon class="w-4 h-4 inline mr-1" />
            Budget
          </button>
          <button
            @click="reinitialiserFiltres"
            class="px-3 py-1 text-sm bg-gray-100 text-gray-600 border border-gray-300 rounded-full hover:bg-gray-200 transition-colors duration-200"
          >
            <XMarkIcon class="w-4 h-4 inline mr-1" />
            Réinitialiser
          </button>
        </div>

        <!-- Filtres avancés étendus -->
        <div v-if="filtresAvances.quartier || filtresAvances.budget" class="mt-4 p-4 bg-gray-50 rounded-lg">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Filtre quartier -->
            <div v-if="filtresAvances.quartier">
              <label class="block text-sm font-medium text-gray-700 mb-2">Quartier</label>
              <select 
                v-model="filtres.quartier"
                @change="appliquerFiltres"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-ci focus:border-transparent"
              >
                <option value="">Tous les quartiers</option>
                <option v-for="quartier in quartiers" :key="quartier" :value="quartier">
                  {{ quartier }}
                </option>
              </select>
            </div>

            <!-- Filtre budget -->
            <div v-if="filtresAvances.budget">
              <label class="block text-sm font-medium text-gray-700 mb-2">Budget (FCFA)</label>
              <div class="flex space-x-2">
                <input
                  v-model.number="filtres.budget_min"
                  type="number"
                  placeholder="Min"
                  class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-ci focus:border-transparent"
                  @input="appliquerFiltres"
                />
                <input
                  v-model.number="filtres.budget_max"
                  type="number"
                  placeholder="Max"
                  class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-ci focus:border-transparent"
                  @input="appliquerFiltres"
                />
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Compteur de budget personnel -->
    <div v-if="authStore.isAuthenticated && authStore.user.role === 'citoyen'" class="bg-gradient-to-r from-orange-ci to-vert-ci">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <EnhancedBudgetMeter 
          :budget-total="budgetTotal"
          :budget-utilise="budgetPersonnelUtilise"
          :projets-selectionnes="projetsSelectionnes"
          :projets-selectionnes-details="projetsSelectionnesDetails"
          @budget-depasse="gererBudgetDepasse"
          @reinitialiser="annulerVotes"
          @retirer-projet="retirerProjet"
        />
      </div>
    </div>

    <!-- Liste des projets -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Indicateur de chargement -->
      <div v-if="chargement" class="flex justify-center items-center py-12">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-orange-ci"></div>
      </div>

      <!-- Message aucun résultat -->
      <div v-else-if="projetsFiltres.length === 0" class="text-center py-12">
        <FolderOpenIcon class="w-16 h-16 text-gray-300 mx-auto mb-4" />
        <h3 class="text-lg font-medium text-gray-900 mb-2">Aucun projet trouvé</h3>
        <p class="text-gray-600">Essayez de modifier vos critères de recherche ou de filtrage.</p>
      </div>

      <!-- Grille des projets -->
      <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <EnhancedProjectCard
          v-for="projet in projetsFiltres"
          :key="projet.id"
          :projet="projet"
          :est-selectionne="projetsSelectionnes.includes(projet.id)"
          :peut-voter="peutVoter(projet)"
          @voter="toggleVote"
          @voir-details="voirDetails"
        />
      </div>

      <!-- Pagination -->
      <div v-if="pagination.total > pagination.parPage" class="mt-8 flex justify-center">
        <nav class="flex items-center space-x-2">
          <button
            @click="changerPage(pagination.page - 1)"
            :disabled="pagination.page === 1"
            class="px-3 py-2 border border-gray-300 rounded-lg disabled:opacity-50 disabled:cursor-not-allowed hover:bg-gray-50"
          >
            <ChevronLeftIcon class="w-5 h-5" />
          </button>
          
          <span class="px-4 py-2 text-sm text-gray-700">
            Page {{ pagination.page }} sur {{ Math.ceil(pagination.total / pagination.parPage) }}
          </span>
          
          <button
            @click="changerPage(pagination.page + 1)"
            :disabled="pagination.page >= Math.ceil(pagination.total / pagination.parPage)"
            class="px-3 py-2 border border-gray-300 rounded-lg disabled:opacity-50 disabled:cursor-not-allowed hover:bg-gray-50"
          >
            <ChevronRightIcon class="w-5 h-5" />
          </button>
        </nav>
      </div>
    </div>

    <!-- Actions flottantes pour les votes -->
    <div v-if="projetsSelectionnes.length > 0" class="fixed bottom-6 right-6 z-50">
      <div class="bg-white rounded-lg shadow-lg border p-4 min-w-[300px]">
        <div class="flex items-center justify-between mb-3">
          <h4 class="font-semibold text-gray-900">Mes votes</h4>
          <span class="bg-orange-100 text-orange-800 text-sm font-medium px-2 py-1 rounded-full">
            {{ projetsSelectionnes.length }}
          </span>
        </div>
        <div class="text-sm text-gray-600 mb-3">
          Budget utilisé: {{ formatBudget(budgetPersonnelUtilise) }} / {{ formatBudget(budgetTotal) }}
        </div>
        <div class="flex space-x-2">
          <button
            @click="confirmerVotes"
            :disabled="budgetPersonnelUtilise > budgetTotal"
            class="flex-1 bg-gradient-to-r from-orange-ci to-vert-ci text-white px-4 py-2 rounded-lg font-medium hover:shadow-md transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            Confirmer mes votes
          </button>
          <button
            @click="annulerVotes"
            class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors duration-200"
          >
            Annuler
          </button>
        </div>
      </div>
    </div>

    <!-- Modal de détails du projet -->
    <ProjectDetailModal
      v-if="projetSelectionne"
      :projet="projetSelectionne"
      :est-ouvert="modalDetailsOuverte"
      @fermer="fermerModalDetails"
      @voter="toggleVote"
    />
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useBudgetStore } from '@/stores/budget'
import { projetsAPI, votesAPI, statistiquesAPI } from '@/services/api'
import EnhancedBudgetMeter from '@/components/EnhancedBudgetMeter.vue'
import EnhancedProjectCard from '@/components/EnhancedProjectCard.vue'
import ProjectDetailModal from '@/components/ProjectDetailModal.vue'
import {
  MagnifyingGlassIcon,
  MapPinIcon,
  CurrencyDollarIcon,
  XMarkIcon,
  FolderOpenIcon,
  ChevronLeftIcon,
  ChevronRightIcon
} from '@heroicons/vue/24/outline'

const router = useRouter()
const authStore = useAuthStore()
const budgetStore = useBudgetStore()

// État réactif
const chargement = ref(true)
const projets = ref([])
const projetsFiltres = ref([])
const projetsSelectionnes = ref([])
const projetSelectionne = ref(null)
const modalDetailsOuverte = ref(false)

const stats = ref({
  projets_total: 0,
  projets_votes: 0,
  budget_utilise: 0,
  votes_total: 0
})

const filtres = ref({
  recherche: '',
  statut: '',
  categorie: '',
  quartier: '',
  tri: 'date_desc',
  budget_min: null,
  budget_max: null
})

const filtresAvances = ref({
  quartier: false,
  budget: false
})

const pagination = ref({
  page: 1,
  parPage: 12,
  total: 0
})

const budgetTotal = ref(50000000) // 50M FCFA
const budgetPersonnelUtilise = computed(() => {
  return projetsSelectionnes.value.reduce((total, projetId) => {
    const projet = projets.value.find(p => p.id === projetId)
    return total + (projet?.cout_estime || 0)
  }, 0)
})

const projetsSelectionnesDetails = computed(() => {
  return projetsSelectionnes.value.map(projetId => {
    return projets.value.find(p => p.id === projetId)
  }).filter(Boolean)
})

// Données de référence
const categories = [
  { value: 'infrastructure', label: 'Infrastructure et Voirie' },
  { value: 'education', label: 'Éducation et Formation' },
  { value: 'sante', label: 'Santé et Social' },
  { value: 'environnement', label: 'Environnement et Cadre de Vie' },
  { value: 'sport', label: 'Sport et Loisirs' },
  { value: 'culture', label: 'Culture et Patrimoine' },
  { value: 'economie', label: 'Développement Économique' },
  { value: 'securite', label: 'Sécurité et Éclairage Public' }
]

const quartiers = [
  'Abobo', 'Adjamé', 'Attécoubé', 'Cocody', 'Koumassi', 
  'Marcory', 'Plateau', 'Port-Bouët', 'Treichville', 'Yopougon'
]

// Méthodes
const formatBudget = (montant) => {
  if (!montant) return '0 FCFA'
  if (montant >= 1000000) {
    return `${(montant / 1000000).toFixed(1)}M FCFA`
  }
  return new Intl.NumberFormat('fr-FR').format(montant) + ' FCFA'
}

const peutVoter = (projet) => {
  return authStore.isAuthenticated && 
         authStore.user.role === 'citoyen' && 
         authStore.user.statut === 'valide' &&
         projet.statut === 'valide'
}

const toggleVote = (projetId) => {
  if (!peutVoter(projets.value.find(p => p.id === projetId))) return

  const index = projetsSelectionnes.value.indexOf(projetId)
  if (index > -1) {
    projetsSelectionnes.value.splice(index, 1)
  } else {
    const projet = projets.value.find(p => p.id === projetId)
    if (budgetPersonnelUtilise.value + projet.cout_estime <= budgetTotal.value) {
      projetsSelectionnes.value.push(projetId)
    } else {
      gererBudgetDepasse()
    }
  }
}

const gererBudgetDepasse = () => {
  window.dispatchEvent(new CustomEvent('show-notification', {
    detail: {
      type: 'warning',
      message: 'Le budget sélectionné dépasse l\'enveloppe disponible. Veuillez ajuster vos choix.',
      title: 'Budget dépassé'
    }
  }))
}

const confirmerVotes = async () => {
  if (budgetPersonnelUtilise.value > budgetTotal.value) {
    gererBudgetDepasse()
    return
  }

  try {
    const response = await votesAPI.voter(projetsSelectionnes.value, authStore.user.id)
    if (response.success) {
      window.dispatchEvent(new CustomEvent('show-notification', {
        detail: {
          type: 'success',
          message: 'Vos votes ont été enregistrés avec succès !',
          title: 'Votes confirmés'
        }
      }))
      projetsSelectionnes.value = []
      await chargerProjets()
    }
  } catch (error) {
    console.error('Erreur vote:', error)
    window.dispatchEvent(new CustomEvent('show-notification', {
      detail: {
        type: 'error',
        message: 'Une erreur est survenue lors de l\'enregistrement de vos votes.',
        title: 'Erreur'
      }
    }))
  }
}

const annulerVotes = () => {
  projetsSelectionnes.value = []
}

const retirerProjet = (projetId) => {
  const index = projetsSelectionnes.value.indexOf(projetId)
  if (index > -1) {
    projetsSelectionnes.value.splice(index, 1)
  }
}

const voirDetails = (projet) => {
  projetSelectionne.value = projet
  modalDetailsOuverte.value = true
}

const fermerModalDetails = () => {
  modalDetailsOuverte.value = false
  projetSelectionne.value = null
}

const toggleFiltreAvance = (type) => {
  filtresAvances.value[type] = !filtresAvances.value[type]
}

const reinitialiserFiltres = () => {
  filtres.value = {
    recherche: '',
    statut: '',
    categorie: '',
    quartier: '',
    tri: 'date_desc',
    budget_min: null,
    budget_max: null
  }
  filtresAvances.value = {
    quartier: false,
    budget: false
  }
  appliquerFiltres()
}

const appliquerFiltres = () => {
  let resultats = [...projets.value]

  // Filtre par recherche
  if (filtres.value.recherche) {
    const terme = filtres.value.recherche.toLowerCase()
    resultats = resultats.filter(projet => 
      projet.titre.toLowerCase().includes(terme) ||
      projet.description.toLowerCase().includes(terme) ||
      projet.quartier.toLowerCase().includes(terme)
    )
  }

  // Filtre par statut
  if (filtres.value.statut) {
    resultats = resultats.filter(projet => projet.statut === filtres.value.statut)
  }

  // Filtre par catégorie
  if (filtres.value.categorie) {
    resultats = resultats.filter(projet => projet.categorie === filtres.value.categorie)
  }

  // Filtre par quartier
  if (filtres.value.quartier) {
    resultats = resultats.filter(projet => projet.quartier === filtres.value.quartier)
  }

  // Filtre par budget
  if (filtres.value.budget_min) {
    resultats = resultats.filter(projet => projet.cout_estime >= filtres.value.budget_min)
  }
  if (filtres.value.budget_max) {
    resultats = resultats.filter(projet => projet.cout_estime <= filtres.value.budget_max)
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
      resultats.sort((a, b) => (b.nombre_votes || 0) - (a.nombre_votes || 0))
      break
    case 'cout_asc':
      resultats.sort((a, b) => a.cout_estime - b.cout_estime)
      break
    case 'cout_desc':
      resultats.sort((a, b) => b.cout_estime - a.cout_estime)
      break
  }

  projetsFiltres.value = resultats
  pagination.value.total = resultats.length
}

const changerPage = (nouvellePage) => {
  if (nouvellePage >= 1 && nouvellePage <= Math.ceil(pagination.value.total / pagination.value.parPage)) {
    pagination.value.page = nouvellePage
    window.scrollTo({ top: 0, behavior: 'smooth' })
  }
}

const chargerProjets = async () => {
  try {
    chargement.value = true
    const response = await projetsAPI.lister()
    if (response.success) {
      projets.value = response.data || []
      appliquerFiltres()
    }
  } catch (error) {
    console.error('Erreur chargement projets:', error)
  } finally {
    chargement.value = false
  }
}

const chargerStatistiques = async () => {
  try {
    const response = await statistiquesAPI.obtenirGenerales()
    if (response.success) {
      stats.value = response.data
      if (response.data.budget_total) {
        budgetTotal.value = response.data.budget_total
      }
    }
  } catch (error) {
    console.warn('Erreur chargement statistiques:', error)
  }
}

// Watchers
watch(() => filtres.value, appliquerFiltres, { deep: true })

// Montage du composant
onMounted(async () => {
  await Promise.all([
    chargerProjets(),
    chargerStatistiques()
  ])
})
</script>

<style scoped>
/* Animations pour les cartes de projets */
.project-card {
  transition: all 0.3s ease;
}

.project-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

/* Animation pour les filtres */
.filter-transition {
  transition: all 0.3s ease;
}

/* Responsive design */
@media (max-width: 768px) {
  .fixed.bottom-6.right-6 {
    bottom: 1rem;
    right: 1rem;
    left: 1rem;
  }
  
  .fixed .min-w-[300px] {
    min-width: auto;
  }
}
</style>
