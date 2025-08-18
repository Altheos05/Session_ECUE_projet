<template>
  <div class="min-h-screen bg-gradient-to-br from-orange-50 to-vert-50">
    <!-- En-tête -->
    <div class="bg-white shadow-sm border-b">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
          <div>
            <h1 class="text-3xl font-bold text-gray-900">Simulation des Résultats</h1>
            <p class="mt-1 text-gray-600">Visualisez l'impact de vos votes sur la sélection finale des projets</p>
          </div>
          <div class="mt-4 lg:mt-0">
            <button
              @click="lancerSimulation"
              :disabled="chargementSimulation"
              class="bg-gradient-to-r from-orange-ci to-vert-ci text-white px-6 py-3 rounded-lg font-medium hover:shadow-lg transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              <div class="flex items-center">
                <ArrowPathIcon v-if="chargementSimulation" class="w-5 h-5 mr-2 animate-spin" />
                <CalculatorIcon v-else class="w-5 h-5 mr-2" />
                {{ chargementSimulation ? 'Calcul en cours...' : 'Lancer la simulation' }}
              </div>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Statistiques globales -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-sm p-6">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <UsersIcon class="w-8 h-8 text-blue-600" />
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-gray-500">Total des votes</p>
              <p class="text-2xl font-bold text-gray-900">{{ statistiques.total_votes }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <DocumentTextIcon class="w-8 h-8 text-green-600" />
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-gray-500">Projets votables</p>
              <p class="text-2xl font-bold text-gray-900">{{ statistiques.projets_votables }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <CheckCircleIcon class="w-8 h-8 text-orange-ci" />
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-gray-500">Projets sélectionnés</p>
              <p class="text-2xl font-bold text-gray-900">{{ resultatsSimulation.projets_selectionnes?.length || 0 }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <BanknotesIcon class="w-8 h-8 text-vert-ci" />
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-gray-500">Budget utilisé</p>
              <p class="text-2xl font-bold text-gray-900">{{ formatBudget(resultatsSimulation.budget_utilise || 0) }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Graphique de répartition du budget -->
      <div v-if="resultatsSimulation.projets_selectionnes" class="bg-white rounded-lg shadow-sm p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Répartition du Budget par Catégorie</h3>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
          <!-- Graphique en secteurs (version simplifiée) -->
          <div class="space-y-4">
            <div v-for="(categorie, index) in repartitionCategories" :key="categorie.nom" class="flex items-center">
              <div 
                class="w-4 h-4 rounded-full mr-3"
                :style="{ backgroundColor: couleursCategoriesChart[index % couleursCategoriesChart.length] }"
              ></div>
              <div class="flex-1">
                <div class="flex justify-between items-center">
                  <span class="text-sm font-medium text-gray-700">{{ categorie.nom }}</span>
                  <span class="text-sm text-gray-500">{{ formatBudget(categorie.budget) }}</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                  <div 
                    class="h-2 rounded-full transition-all duration-500"
                    :style="{ 
                      width: (categorie.budget / resultatsSimulation.budget_utilise * 100) + '%',
                      backgroundColor: couleursCategoriesChart[index % couleursCategoriesChart.length]
                    }"
                  ></div>
                </div>
              </div>
            </div>
          </div>

          <!-- Statistiques détaillées -->
          <div class="space-y-4">
            <div class="bg-gray-50 rounded-lg p-4">
              <h4 class="font-semibold text-gray-900 mb-2">Efficacité budgétaire</h4>
              <div class="space-y-2">
                <div class="flex justify-between">
                  <span class="text-sm text-gray-600">Budget total disponible</span>
                  <span class="text-sm font-medium">{{ formatBudget(statistiques.budget_total) }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-sm text-gray-600">Budget utilisé</span>
                  <span class="text-sm font-medium">{{ formatBudget(resultatsSimulation.budget_utilise) }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-sm text-gray-600">Taux d'utilisation</span>
                  <span class="text-sm font-bold text-green-600">
                    {{ ((resultatsSimulation.budget_utilise / statistiques.budget_total) * 100).toFixed(1) }}%
                  </span>
                </div>
              </div>
            </div>

            <div class="bg-gray-50 rounded-lg p-4">
              <h4 class="font-semibold text-gray-900 mb-2">Impact citoyen</h4>
              <div class="space-y-2">
                <div class="flex justify-between">
                  <span class="text-sm text-gray-600">Citoyens ayant voté</span>
                  <span class="text-sm font-medium">{{ statistiques.citoyens_votants }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-sm text-gray-600">Quartiers concernés</span>
                  <span class="text-sm font-medium">{{ quartiersImpactes.length }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-sm text-gray-600">Bénéficiaires estimés</span>
                  <span class="text-sm font-bold text-blue-600">{{ beneficiairesEstimes.toLocaleString('fr-FR') }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Liste des projets sélectionnés -->
      <div v-if="resultatsSimulation.projets_selectionnes" class="bg-white rounded-lg shadow-sm overflow-hidden mb-8">
        <div class="px-6 py-4 border-b border-gray-200">
          <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">Projets Sélectionnés par l'Algorithme</h3>
            <div class="flex items-center space-x-2">
              <select 
                v-model="triProjets"
                @change="trierProjetsSelectionnes"
                class="text-sm border border-gray-300 rounded-md px-3 py-1 focus:ring-2 focus:ring-orange-ci focus:border-transparent"
              >
                <option value="votes_desc">Plus votés</option>
                <option value="cout_asc">Coût croissant</option>
                <option value="cout_desc">Coût décroissant</option>
                <option value="quartier">Par quartier</option>
              </select>
            </div>
          </div>
        </div>

        <div class="divide-y divide-gray-200">
          <div 
            v-for="(projet, index) in projetsSelectionnesTries"
            :key="projet.id"
            class="p-6 hover:bg-gray-50 transition-colors duration-200"
          >
            <div class="flex items-start space-x-4">
              <!-- Rang -->
              <div class="flex-shrink-0">
                <div 
                  class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold text-white"
                  :class="index < 3 ? 'bg-gradient-to-r from-orange-ci to-vert-ci' : 'bg-gray-400'"
                >
                  {{ index + 1 }}
                </div>
              </div>

              <!-- Contenu du projet -->
              <div class="flex-1 min-w-0">
                <div class="flex items-start justify-between">
                  <div class="flex-1">
                    <h4 class="text-lg font-semibold text-gray-900 mb-1">{{ projet.titre }}</h4>
                    <div class="flex items-center space-x-4 text-sm text-gray-500 mb-2">
                      <div class="flex items-center">
                        <MapPinIcon class="w-4 h-4 mr-1" />
                        {{ projet.quartier }}
                      </div>
                      <div class="flex items-center">
                        <TagIcon class="w-4 h-4 mr-1" />
                        {{ getCategoryLabel(projet.categorie) }}
                      </div>
                      <div class="flex items-center">
                        <HandRaisedIcon class="w-4 h-4 mr-1" />
                        {{ projet.nombre_votes }} votes
                      </div>
                    </div>
                    <p class="text-gray-600 text-sm line-clamp-2">{{ projet.description }}</p>
                  </div>

                  <div class="flex-shrink-0 ml-4 text-right">
                    <div class="text-xl font-bold text-orange-ci">{{ formatBudget(projet.cout_estime) }}</div>
                    <div class="text-sm text-gray-500">
                      {{ ((projet.cout_estime / resultatsSimulation.budget_utilise) * 100).toFixed(1) }}% du budget
                    </div>
                  </div>
                </div>

                <!-- Barre de progression des votes -->
                <div class="mt-3">
                  <div class="flex justify-between text-xs text-gray-500 mb-1">
                    <span>Popularité</span>
                    <span>{{ projet.nombre_votes }} / {{ statistiques.total_votes }} votes</span>
                  </div>
                  <div class="w-full bg-gray-200 rounded-full h-2">
                    <div 
                      class="bg-gradient-to-r from-blue-400 to-blue-600 h-2 rounded-full transition-all duration-500"
                      :style="{ width: Math.min((projet.nombre_votes / Math.max(statistiques.total_votes, 1)) * 100, 100) + '%' }"
                    ></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Projets non sélectionnés -->
      <div v-if="projetsNonSelectionnes.length > 0" class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
          <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">Projets Non Sélectionnés</h3>
            <button
              @click="afficherProjetsNonSelectionnes = !afficherProjetsNonSelectionnes"
              class="text-sm text-gray-500 hover:text-gray-700 flex items-center"
            >
              {{ afficherProjetsNonSelectionnes ? 'Masquer' : 'Afficher' }} ({{ projetsNonSelectionnes.length }})
              <ChevronDownIcon 
                class="w-4 h-4 ml-1 transition-transform duration-200"
                :class="{ 'rotate-180': afficherProjetsNonSelectionnes }"
              />
            </button>
          </div>
        </div>

        <div v-if="afficherProjetsNonSelectionnes" class="divide-y divide-gray-200 max-h-96 overflow-y-auto">
          <div 
            v-for="projet in projetsNonSelectionnes"
            :key="projet.id"
            class="p-4 hover:bg-gray-50 transition-colors duration-200 opacity-75"
          >
            <div class="flex items-center justify-between">
              <div class="flex-1">
                <h4 class="font-medium text-gray-900">{{ projet.titre }}</h4>
                <div class="flex items-center space-x-4 text-sm text-gray-500 mt-1">
                  <span>{{ projet.quartier }}</span>
                  <span>{{ projet.nombre_votes }} votes</span>
                  <span class="text-red-600">Budget insuffisant</span>
                </div>
              </div>
              <div class="text-right">
                <div class="font-semibold text-gray-700">{{ formatBudget(projet.cout_estime) }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { votesAPI, statistiquesAPI } from '@/services/api'
import {
  ArrowPathIcon,
  CalculatorIcon,
  UsersIcon,
  DocumentTextIcon,
  CheckCircleIcon,
  BanknotesIcon,
  MapPinIcon,
  TagIcon,
  HandRaisedIcon,
  ChevronDownIcon
} from '@heroicons/vue/24/outline'

const authStore = useAuthStore()

// État réactif
const chargementSimulation = ref(false)
const afficherProjetsNonSelectionnes = ref(false)
const triProjets = ref('votes_desc')

const statistiques = ref({
  total_votes: 0,
  projets_votables: 0,
  budget_total: 50000000,
  citoyens_votants: 0
})

const resultatsSimulation = ref({
  projets_selectionnes: [],
  projets_non_selectionnes: [],
  budget_utilise: 0,
  algorithme_utilise: 'glouton'
})

// Données de référence
const categories = {
  'infrastructure': 'Infrastructure et Voirie',
  'education': 'Éducation et Formation',
  'sante': 'Santé et Social',
  'environnement': 'Environnement et Cadre de Vie',
  'sport': 'Sport et Loisirs',
  'culture': 'Culture et Patrimoine',
  'economie': 'Développement Économique',
  'securite': 'Sécurité et Éclairage Public'
}

const couleursCategoriesChart = [
  '#FF6B35', '#F7931E', '#FFD23F', '#06D6A0', 
  '#118AB2', '#073B4C', '#8B5CF6', '#EF4444'
]

// Computed
const projetsSelectionnesTries = computed(() => {
  if (!resultatsSimulation.value.projets_selectionnes) return []
  
  let projets = [...resultatsSimulation.value.projets_selectionnes]
  
  switch (triProjets.value) {
    case 'votes_desc':
      return projets.sort((a, b) => (b.nombre_votes || 0) - (a.nombre_votes || 0))
    case 'cout_asc':
      return projets.sort((a, b) => a.cout_estime - b.cout_estime)
    case 'cout_desc':
      return projets.sort((a, b) => b.cout_estime - a.cout_estime)
    case 'quartier':
      return projets.sort((a, b) => a.quartier.localeCompare(b.quartier))
    default:
      return projets
  }
})

const projetsNonSelectionnes = computed(() => {
  return resultatsSimulation.value.projets_non_selectionnes || []
})

const repartitionCategories = computed(() => {
  if (!resultatsSimulation.value.projets_selectionnes) return []
  
  const repartition = {}
  
  resultatsSimulation.value.projets_selectionnes.forEach(projet => {
    const categorie = categories[projet.categorie] || 'Autre'
    if (!repartition[categorie]) {
      repartition[categorie] = 0
    }
    repartition[categorie] += projet.cout_estime
  })
  
  return Object.entries(repartition)
    .map(([nom, budget]) => ({ nom, budget }))
    .sort((a, b) => b.budget - a.budget)
})

const quartiersImpactes = computed(() => {
  if (!resultatsSimulation.value.projets_selectionnes) return []
  
  const quartiers = new Set()
  resultatsSimulation.value.projets_selectionnes.forEach(projet => {
    quartiers.add(projet.quartier)
  })
  
  return Array.from(quartiers)
})

const beneficiairesEstimes = computed(() => {
  if (!resultatsSimulation.value.projets_selectionnes) return 0
  
  // Estimation basée sur le type de projet et le quartier
  return resultatsSimulation.value.projets_selectionnes.reduce((total, projet) => {
    let multiplicateur = 1000 // Base de 1000 bénéficiaires par projet
    
    // Ajustement selon la catégorie
    switch (projet.categorie) {
      case 'infrastructure':
      case 'environnement':
        multiplicateur = 2000
        break
      case 'education':
      case 'sante':
        multiplicateur = 1500
        break
      case 'sport':
      case 'culture':
        multiplicateur = 800
        break
    }
    
    return total + multiplicateur
  }, 0)
})

// Méthodes
const formatBudget = (montant) => {
  if (!montant) return '0 FCFA'
  if (montant >= 1000000) {
    return `${(montant / 1000000).toFixed(1)}M FCFA`
  }
  return new Intl.NumberFormat('fr-FR').format(montant) + ' FCFA'
}

const getCategoryLabel = (categorie) => {
  return categories[categorie] || 'Autre'
}

const trierProjetsSelectionnes = () => {
  // La réactivité se charge du tri via le computed
}

const lancerSimulation = async () => {
  try {
    chargementSimulation.value = true
    
    // Appel API pour la simulation
    const response = await votesAPI.simuler()
    
    if (response.success) {
      resultatsSimulation.value = response.data
      
      window.dispatchEvent(new CustomEvent('show-notification', {
        detail: {
          type: 'success',
          message: 'Simulation terminée avec succès !',
          title: 'Résultats calculés'
        }
      }))
    }
  } catch (error) {
    console.error('Erreur simulation:', error)
    
    // Données de démonstration en cas d'erreur
    resultatsSimulation.value = {
      projets_selectionnes: [
        {
          id: 1,
          titre: "Rénovation du marché d'Adjamé",
          description: "Modernisation complète du marché avec nouveaux équipements",
          cout_estime: 15000000,
          quartier: "Adjamé",
          categorie: "infrastructure",
          nombre_votes: 245
        },
        {
          id: 2,
          titre: "Centre de santé communautaire Yopougon",
          description: "Construction d'un nouveau centre de santé",
          cout_estime: 20000000,
          quartier: "Yopougon",
          categorie: "sante",
          nombre_votes: 198
        },
        {
          id: 3,
          titre: "Terrain de sport Cocody",
          description: "Aménagement d'un terrain multisports",
          cout_estime: 8000000,
          quartier: "Cocody",
          categorie: "sport",
          nombre_votes: 156
        }
      ],
      projets_non_selectionnes: [
        {
          id: 4,
          titre: "Bibliothèque municipale Plateau",
          cout_estime: 12000000,
          quartier: "Plateau",
          nombre_votes: 89
        }
      ],
      budget_utilise: 43000000,
      algorithme_utilise: 'glouton'
    }
    
    window.dispatchEvent(new CustomEvent('show-notification', {
      detail: {
        type: 'info',
        message: 'Simulation lancée avec des données de démonstration.',
        title: 'Mode démonstration'
      }
    }))
  } finally {
    chargementSimulation.value = false
  }
}

const chargerStatistiques = async () => {
  try {
    const response = await statistiquesAPI.obtenirGenerales()
    if (response.success) {
      statistiques.value = {
        ...statistiques.value,
        ...response.data
      }
    }
  } catch (error) {
    console.warn('Erreur chargement statistiques:', error)
    // Données par défaut
    statistiques.value = {
      total_votes: 1247,
      projets_votables: 28,
      budget_total: 50000000,
      citoyens_votants: 342
    }
  }
}

// Montage du composant
onMounted(async () => {
  await chargerStatistiques()
  // Lancer automatiquement la simulation au chargement
  await lancerSimulation()
})
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

/* Animation pour les barres de progression */
.transition-all {
  transition-property: all;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
}

/* Scrollbar personnalisée */
.overflow-y-auto::-webkit-scrollbar {
  width: 6px;
}

.overflow-y-auto::-webkit-scrollbar-track {
  background: #f1f5f9;
}

.overflow-y-auto::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 3px;
}

.overflow-y-auto::-webkit-scrollbar-thumb:hover {
  background: #94a3b8;
}

/* Responsive design */
@media (max-width: 768px) {
  .grid-cols-1.md\\:grid-cols-2.lg\\:grid-cols-4 {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .text-2xl {
    font-size: 1.5rem;
  }
}
</style>
