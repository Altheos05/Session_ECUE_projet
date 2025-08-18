<template>
  <div class="min-h-screen bg-dark-bg scrollbar-ci">
    <!-- Navigation -->
    <nav class="bg-dark-card border-b border-dark-border">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <div class="flex items-center space-x-3">
            <div class="w-8 h-8 bg-gradient-to-r from-orange-ci to-vert-ci rounded-lg"></div>
            <h1 class="text-xl font-bold text-blanc-ci">SubventionsCI</h1>
            <span class="text-sm text-vert-ci">Commission</span>
          </div>
          <div class="flex items-center space-x-4">
            <div class="relative">
              <BellIcon class="w-6 h-6 text-blanc-ci-soft hover:text-vert-ci cursor-pointer" />
              <span v-if="pendingCount > 0" class="absolute -top-2 -right-2 bg-vert-ci text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                {{ pendingCount }}
              </span>
            </div>
            <div class="text-sm text-blanc-ci-soft">
              Bienvenue, {{ authStore.userName }}
            </div>
            <button @click="handleLogout" class="btn-secondary-vert text-sm">
              Déconnexion
            </button>
          </div>
        </div>
      </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Header avec métriques commission -->
      <div class="mb-8">
        <h2 class="text-3xl font-bold text-gradient-vert mb-4">
          Commission d'Évaluation
        </h2>
        
        <!-- Métriques de performance -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
          <div class="card-dark ci-glow-vert">
            <div class="flex items-center">
              <div class="w-10 h-10 bg-vert-ci/20 rounded-full flex items-center justify-center">
                <ClockIcon class="w-5 h-5 text-vert-ci" />
              </div>
              <div class="ml-4">
                <p class="text-2xl font-bold text-blanc-ci">{{ pendingCount }}</p>
                <p class="text-blanc-ci-soft/80 text-sm">En attente</p>
              </div>
            </div>
          </div>
          
          <div class="card-dark ci-glow-vert">
            <div class="flex items-center">
              <div class="w-10 h-10 bg-status-valide/20 rounded-full flex items-center justify-center">
                <CheckCircleIcon class="w-5 h-5 text-status-valide-foreground" />
              </div>
              <div class="ml-4">
                <p class="text-2xl font-bold text-blanc-ci">{{ stats.demandesParStatut?.validé || 0 }}</p>
                <p class="text-blanc-ci-soft/80 text-sm">Approuvées</p>
              </div>
            </div>
          </div>
          
          <div class="card-dark ci-glow-orange">
            <div class="flex items-center">
              <div class="w-10 h-10 bg-status-rejete/20 rounded-full flex items-center justify-center">
                <XCircleIcon class="w-5 h-5 text-status-rejete-foreground" />
              </div>
              <div class="ml-4">
                <p class="text-2xl font-bold text-blanc-ci">{{ stats.demandesParStatut?.rejeté || 0 }}</p>
                <p class="text-blanc-ci-soft/80 text-sm">Rejetées</p>
              </div>
            </div>
          </div>
          
          <div class="card-dark ci-glow-vert">
            <div class="flex items-center">
              <div class="w-10 h-10 bg-vert-ci/20 rounded-full flex items-center justify-center">
                <DocumentChartBarIcon class="w-5 h-5 text-vert-ci" />
              </div>
              <div class="ml-4">
                <p class="text-2xl font-bold text-blanc-ci">{{ tauxApprobation }}%</p>
                <p class="text-blanc-ci-soft/80 text-sm">Taux approbation</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Onglets -->
      <div class="flex space-x-1 mb-6 bg-dark-card p-1 rounded-lg">
        <button 
          v-for="tab in tabs" 
          :key="tab.id"
          @click="activeTab = tab.id"
          :class="[
            'px-4 py-2 rounded-md text-sm font-medium transition-all duration-200',
            activeTab === tab.id 
              ? 'bg-vert-ci text-dark-bg shadow-lg shadow-vert-ci/30' 
              : 'text-blanc-ci-soft hover:text-blanc-ci hover:bg-dark-bg/50'
          ]"
        >
          {{ tab.name }}
          <span v-if="tab.count" class="ml-2 px-2 py-1 bg-vert-ci/30 rounded-full text-xs">
            {{ tab.count }}
          </span>
        </button>
      </div>

      <!-- Contenu des onglets -->
      <div class="space-y-8">
        <!-- Onglet Évaluation -->
        <div v-if="activeTab === 'evaluation'" class="space-y-6">
          <div class="card-dark">
            <div class="flex justify-between items-center mb-6">
              <h3 class="text-xl font-semibold text-blanc-ci">Demandes à évaluer</h3>
              <div class="flex space-x-3">
                <select v-model="filterPriority" @change="filterDemandes" class="input-dark text-sm">
                  <option value="">Toutes priorités</option>
                  <option value="haute">Haute priorité</option>
                  <option value="normale">Normale</option>
                  <option value="basse">Basse</option>
                </select>
                <button @click="exportCommissionReport" class="btn-secondary-vert text-sm">
                  <DocumentArrowDownIcon class="w-4 h-4 mr-1" />
                  Export
                </button>
              </div>
            </div>
            
            <div v-if="isLoading" class="flex justify-center py-8">
              <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-vert-ci"></div>
            </div>
            
            <div v-else-if="filteredCommissionDemandes.length === 0" class="text-center py-8 text-blanc-ci-soft/80">
              <DocumentTextIcon class="w-12 h-12 mx-auto mb-4 text-gray-600" />
              <p>Aucune demande en attente d'évaluation</p>
            </div>
            
            <div v-else class="space-y-4">
              <div 
                v-for="demande in filteredCommissionDemandes" 
                :key="demande.id"
                class="bg-dark-bg/30 border border-dark-border rounded-lg p-6 hover:border-vert-ci/30 transition-colors"
              >
                <div class="flex justify-between items-start mb-4">
                  <div class="flex-1">
                    <h4 class="text-lg font-semibold text-blanc-ci mb-2">{{ demande.titre }}</h4>
                    <p class="text-blanc-ci-soft text-sm mb-3">{{ demande.description }}</p>
                    
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                      <div>
                        <span class="text-blanc-ci-soft/80">Demandeur:</span>
                        <p class="text-blanc-ci">{{ demande.nom_utilisateur }}</p>
                      </div>
                      <div>
                        <span class="text-blanc-ci-soft/80">Organisme:</span>
                        <p class="text-blanc-ci">{{ demande.nom_organisme }}</p>
                      </div>
                      <div>
                        <span class="text-blanc-ci-soft/80">Budget:</span>
                        <p class="text-orange-ci font-semibold">{{ formatCurrency(demande.budget_demande) }}</p>
                      </div>
                      <div>
                        <span class="text-blanc-ci-soft/80">Date:</span>
                        <p class="text-blanc-ci">{{ formatDate(demande.cree_le) }}</p>
                      </div>
                    </div>
                  </div>
                  
                  <div class="flex space-x-2 ml-4">
                    <button @click="viewDemandeDetails(demande)" class="btn-secondary-orange text-sm">
                      <EyeIcon class="w-4 h-4 mr-1" />
                      Détails
                    </button>
                    <button @click="startEvaluation(demande)" class="btn-primary-vert text-sm">
                      <DocumentCheckIcon class="w-4 h-4 mr-1" />
                      Évaluer
                    </button>
                  </div>
                </div>
                
                <!-- Barre de progression si évaluation en cours -->
                <div v-if="demande.evaluation_progress" class="mt-4">
                  <div class="flex justify-between text-sm mb-2">
                    <span class="text-blanc-ci-soft/80">Évaluation en cours</span>
                    <span class="text-vert-ci">{{ demande.evaluation_progress }}%</span>
                  </div>
                  <div class="w-full bg-dark-bg rounded-full h-2">
                    <div 
                      class="bg-gradient-to-r from-vert-ci to-orange-ci h-2 rounded-full transition-all duration-300"
                      :style="{ width: `${demande.evaluation_progress}%` }"
                    ></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Onglet Historique -->
        <div v-if="activeTab === 'historique'" class="card-dark">
          <h3 class="text-xl font-semibold text-blanc-ci mb-6">Historique des décisions</h3>
          
          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-dark-border">
              <thead>
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-blanc-ci-soft uppercase tracking-wider">
                    Demande
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-blanc-ci-soft uppercase tracking-wider">
                    Décision
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-blanc-ci-soft uppercase tracking-wider">
                    Budget
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-blanc-ci-soft uppercase tracking-wider">
                    Date décision
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-blanc-ci-soft uppercase tracking-wider">
                    Commentaire
                  </th>
                </tr>
              </thead>
              <tbody class="divide-y divide-dark-border">
                <tr v-for="decision in commissionHistory" :key="decision.id" class="hover:bg-dark-bg/50">
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-blanc-ci">
                    {{ decision.titre }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <span :class="'status-badge status-' + decision.statut">
                      {{ decision.statut }}
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-blanc-ci-soft">
                    {{ formatCurrency(decision.budget_demande) }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-blanc-ci-soft">
                    {{ formatDate(decision.date_decision) }}
                  </td>
                  <td class="px-6 py-4 text-sm text-blanc-ci-soft max-w-xs truncate">
                    {{ decision.commentaire }}
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Onglet Analytics -->
        <div v-if="activeTab === 'analytics'">
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Graphique des décisions par mois -->
            <div class="card-dark">
              <h3 class="text-lg font-semibold text-blanc-ci mb-6">Décisions par mois</h3>
              <div class="space-y-4">
                <div v-for="month in monthlyStats" :key="month.month" class="flex justify-between items-center">
                  <span class="text-blanc-ci-soft">{{ month.month }}</span>
                  <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2">
                      <div class="w-3 h-3 bg-status-valide rounded-full"></div>
                      <span class="text-sm text-blanc-ci-soft/80">{{ month.approuvées }}</span>
                    </div>
                    <div class="flex items-center space-x-2">
                      <div class="w-3 h-3 bg-status-rejete rounded-full"></div>
                      <span class="text-sm text-blanc-ci-soft/80">{{ month.rejetées }}</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Répartition par organisme -->
            <div class="card-dark">
              <h3 class="text-lg font-semibold text-blanc-ci mb-6">Répartition par organisme</h3>
              <div class="space-y-3">
                <div v-for="org in organismeStats" :key="org.id" class="flex justify-between items-center">
                  <span class="text-blanc-ci-soft">{{ org.nom }}</span>
                  <div class="flex items-center space-x-2">
                    <div class="w-24 bg-dark-bg rounded-full h-2">
                      <div 
                        class="h-2 rounded-full bg-gradient-to-r from-vert-ci to-orange-ci"
                        :style="{ width: `${(org.count / totalDemandes) * 100}%` }"
                      ></div>
                    </div>
                    <span class="text-blanc-ci font-semibold min-w-[2rem]">{{ org.count }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal d'évaluation détaillée -->
    <TransitionRoot appear :show="showEvaluationModal" as="template">
      <Dialog as="div" @close="showEvaluationModal = false" class="relative z-50">
        <TransitionChild
          as="template"
          enter="duration-300 ease-out"
          enter-from="opacity-0"
          enter-to="opacity-100"
          leave="duration-200 ease-in"
          leave-from="opacity-100"
          leave-to="opacity-0"
        >
          <div class="fixed inset-0 bg-black/50" />
        </TransitionChild>

        <div class="fixed inset-0 overflow-y-auto">
          <div
            class="flex min-h-full items-center justify-center p-4 text-center"
          >
            <TransitionChild
              as="template"
              enter="duration-300 ease-out"
              enter-from="opacity-0 scale-95"
              enter-to="opacity-100 scale-100"
              leave="duration-200 ease-in"
              leave-from="opacity-100 scale-100"
              leave-to="opacity-0 scale-95"
            >
              <DialogPanel
                class="w-full max-w-4xl transform overflow-hidden rounded-2xl bg-dark-card p-6 text-left align-middle shadow-xl transition-all border-gradient-ci"
              >
                <DialogTitle
                  as="h3"
                  class="text-lg font-medium leading-6 text-blanc-ci"
                >
                  Évaluation Commission
                </DialogTitle>
                <div v-if="selectedDemande" class="mt-4 space-y-6">
                  <!-- Informations de la demande -->
                  <div class="bg-dark-bg/30 p-4 rounded-lg">
                    <h4 class="text-lg font-semibold text-blanc-ci mb-3">{{ selectedDemande.titre }}</h4>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                      <div>
                        <span class="text-blanc-ci-soft/80">Demandeur:</span>
                        <p class="text-blanc-ci">{{ selectedDemande.nom_utilisateur }}</p>
                      </div>
                      <div>
                        <span class="text-blanc-ci-soft/80">Budget demandé:</span>
                        <p class="text-orange-ci font-semibold">{{ formatCurrency(selectedDemande.budget_demande) }}</p>
                      </div>
                    </div>
                    <div class="mt-3">
                      <span class="text-blanc-ci-soft/80">Description:</span>
                      <p class="text-blanc-ci mt-1">{{ selectedDemande.description }}</p>
                    </div>
                  </div>

                  <!-- Critères d'évaluation -->
                  <div class="space-y-4">
                    <h4 class="text-lg font-semibold text-blanc-ci">Critères d'évaluation</h4>
                    
                    <div v-for="criteria in evaluationCriteria" :key="criteria.id" class="bg-dark-bg/30 p-4 rounded-lg">
                      <div class="flex justify-between items-center mb-3">
                        <span class="text-blanc-ci font-medium">{{ criteria.name }}</span>
                        <div class="flex space-x-2">
                          <button 
                            v-for="score in [1,2,3,4,5]" 
                            :key="score"
                            @click="setCriteriaScore(criteria.id, score)"
                            :class="[
                              'w-8 h-8 rounded-full text-sm font-semibold transition-all',
                              criteria.score === score 
                                ? 'bg-vert-ci text-dark-bg' 
                                : 'bg-dark-card text-blanc-ci-soft hover:bg-vert-ci/30'
                            ]"
                          >
                            {{ score }}
                          </button>
                        </div>
                      </div>
                      <p class="text-blanc-ci-soft/80 text-sm">{{ criteria.description }}</p>
                    </div>
                  </div>

                  <!-- Commentaire et décision -->
                  <div class="space-y-4">
                    <div>
                      <label class="block text-sm font-medium text-blanc-ci-soft mb-2">Commentaire de la commission</label>
                      <textarea
                        v-model="evaluationComment"
                        rows="4"
                        class="input-dark w-full"
                        placeholder="Justification détaillée de votre évaluation..."
                      ></textarea>
                    </div>
                    
                    <div>
                      <label class="block text-sm font-medium text-blanc-ci-soft mb-2">Décision finale</label>
                      <div class="flex space-x-4">
                        <button 
                          @click="finalDecision = 'validé'"
                          :class="[
                            'px-6 py-3 rounded-lg font-semibold transition-all',
                            finalDecision === 'validé' 
                              ? 'bg-status-valide text-dark-bg' 
                              : 'bg-dark-card text-blanc-ci-soft hover:bg-status-valide/20'
                          ]"
                        >
                          <CheckCircleIcon class="w-5 h-5 inline mr-2" />
                          Approuver
                        </button>
                        <button 
                          @click="finalDecision = 'rejeté'"
                          :class="[
                            'px-6 py-3 rounded-lg font-semibold transition-all',
                            finalDecision === 'rejeté' 
                              ? 'bg-status-rejete text-white' 
                              : 'bg-dark-card text-blanc-ci-soft hover:bg-status-rejete/20'
                          ]"
                        >
                          <XCircleIcon class="w-5 h-5 inline mr-2" />
                          Rejeter
                        </button>
                      </div>
                    </div>
                  </div>
                  
                  <div class="mt-4 flex justify-end space-x-3 pt-4 border-t border-dark-border">
                    <button type="button" @click="showEvaluationModal = false" class="btn-secondary-orange">
                      Annuler
                    </button>
                    <button 
                      @click="submitEvaluation" 
                      :disabled="!canSubmitEvaluation || isSubmittingEvaluation"
                      class="btn-primary-vert"
                    >
                      {{ isSubmittingEvaluation ? 'Soumission...' : 'Soumettre l\'évaluation' }}
                    </button>
                  </div>
                </div>
              </DialogPanel>
            </TransitionChild>
          </div>
        </div>
      </Dialog>
    </TransitionRoot>

    <!-- Modal de détails -->
    <TransitionRoot appear :show="showDetailsModal" as="template">
      <Dialog as="div" @close="showDetailsModal = false" class="relative z-50">
        <TransitionChild
          as="template"
          enter="duration-300 ease-out"
          enter-from="opacity-0"
          enter-to="opacity-100"
          leave="duration-200 ease-in"
          leave-from="opacity-100"
          leave-to="opacity-0"
        >
          <div class="fixed inset-0 bg-black/50" />
        </TransitionChild>

        <div class="fixed inset-0 overflow-y-auto">
          <div
            class="flex min-h-full items-center justify-center p-4 text-center"
          >
            <TransitionChild
              as="template"
              enter="duration-300 ease-out"
              enter-from="opacity-0 scale-95"
              enter-to="opacity-100 scale-100"
              leave="duration-200 ease-in"
              leave-from="opacity-100 scale-100"
              leave-to="opacity-0 scale-95"
            >
              <DialogPanel
                class="w-full max-w-2xl transform overflow-hidden rounded-2xl bg-dark-card p-6 text-left align-middle shadow-xl transition-all border-gradient-ci"
              >
                <DialogTitle
                  as="h3"
                  class="text-lg font-medium leading-6 text-blanc-ci"
                >
                  Détails de la demande
                </DialogTitle>
                <div v-if="selectedDemande" class="mt-4 space-y-4">
                  <!-- Contenu des détails -->
                  <div class="bg-dark-bg/30 p-4 rounded-lg">
                    <h4 class="text-lg font-semibold text-blanc-ci mb-3">{{ selectedDemande.titre }}</h4>
                    <div class="space-y-2 text-sm">
                      <div class="flex justify-between">
                        <span class="text-blanc-ci-soft/80">Statut:</span>
                        <span :class="'status-badge status-' + selectedDemande.statut">
                          {{ selectedDemande.statut }}
                        </span>
                      </div>
                      <div class="flex justify-between">
                        <span class="text-blanc-ci-soft/80">Budget:</span>
                        <span class="text-orange-ci font-semibold">{{ formatCurrency(selectedDemande.budget_demande) }}</span>
                      </div>
                      <div class="flex justify-between">
                        <span class="text-blanc-ci-soft/80">Date création:</span>
                        <span class="text-blanc-ci">{{ formatDate(selectedDemande.cree_le) }}</span>
                      </div>
                    </div>
                    <div class="mt-4">
                      <span class="text-blanc-ci-soft/80">Description:</span>
                      <p class="text-blanc-ci mt-2">{{ selectedDemande.description }}</p>
                    </div>
                  </div>
                </div>

                <div class="mt-4 flex justify-end">
                  <button type="button" @click="showDetailsModal = false" class="btn-secondary-orange">
                    Fermer
                  </button>
                </div>
              </DialogPanel>
            </TransitionChild>
          </div>
        </div>
      </Dialog>
    </TransitionRoot>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../../stores/auth'
import { apiService } from '../../services/api'
import {
  TransitionRoot,
  TransitionChild,
  Dialog,
  DialogPanel,
  DialogTitle,
} from '@headlessui/vue'
import {
  DocumentTextIcon,
  CheckCircleIcon,
  XCircleIcon,
  ClockIcon,
  BellIcon,
  XMarkIcon,
  EyeIcon,
  DocumentCheckIcon,
  DocumentArrowDownIcon,
  DocumentChartBarIcon
} from '@heroicons/vue/24/outline'

const router = useRouter()
const authStore = useAuthStore()

const demandes = ref([])
const stats = ref({})
const isLoading = ref(true)
const isSubmittingEvaluation = ref(false)
const showEvaluationModal = ref(false)
const showDetailsModal = ref(false)
const selectedDemande = ref(null)
const evaluationComment = ref('')
const finalDecision = ref('')
const filterPriority = ref('')

const activeTab = ref('evaluation')
const tabs = ref([
  { id: 'evaluation', name: 'Évaluation', count: 0 },
  { id: 'historique', name: 'Historique', count: 0 },
  { id: 'analytics', name: 'Analytics', count: 0 }
])

const evaluationCriteria = ref([
  {
    id: 1,
    name: 'Pertinence du projet',
    description: 'Le projet répond-il aux objectifs de développement?',
    score: 0
  },
  {
    id: 2,
    name: 'Faisabilité technique',
    description: 'Le projet est-il techniquement réalisable?',
    score: 0
  },
  {
    id: 3,
    name: 'Impact social',
    description: 'Quel sera l\'impact sur la communauté?',
    score: 0
  },
  {
    id: 4,
    name: 'Rapport coût/bénéfice',
    description: 'Le budget est-il justifié par les résultats attendus?',
    score: 0
  },
  {
    id: 5,
    name: 'Capacité de réalisation',
    description: 'L\'organisme a-t-il les moyens de réaliser le projet?',
    score: 0
  }
])

const commissionHistory = ref([])
const monthlyStats = ref([])
const organismeStats = ref([])

const pendingCount = computed(() => {
  return demandes.value.filter(d => d.statut === 'en_attente_commission').length
})

const filteredCommissionDemandes = computed(() => {
  let filtered = demandes.value.filter(d => d.statut === 'en_attente_commission')
  
  if (filterPriority.value) {
    filtered = filtered.filter(d => d.priorite === filterPriority.value)
  }
  
  return filtered
})

const tauxApprobation = computed(() => {
  const total = (stats.value.demandesParStatut?.validé || 0) + (stats.value.demandesParStatut?.rejeté || 0)
  if (total === 0) return 0
  return Math.round(((stats.value.demandesParStatut?.validé || 0) / total) * 100)
})

const totalDemandes = computed(() => {
  return organismeStats.value.reduce((sum, org) => sum + org.count, 0)
})

const canSubmitEvaluation = computed(() => {
  return finalDecision.value && evaluationComment.value.trim() && 
         evaluationCriteria.value.every(c => c.score > 0)
})

const handleLogout = async () => {
  await authStore.logout()
  router.push('/')
}

const formatCurrency = (amount) => {
  return new Intl.NumberFormat('fr-FR', {
    style: 'currency',
    currency: 'EUR'
  }).format(amount)
}

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString('fr-FR')
}

const loadData = async () => {
  try {
    isLoading.value = true
    const [demandesData, statsData] = await Promise.all([
      apiService.getDemandes(),
      apiService.getDashboardStats()
    ])
    
    demandes.value = demandesData
    stats.value = statsData
    
    // Mettre à jour les compteurs des onglets
    tabs.value[0].count = pendingCount.value
    
    // Simuler des données pour l'historique et analytics
    generateMockData()
  } catch (error) {
    console.error('Erreur lors du chargement des données:', error)
  } finally {
    isLoading.value = false
  }
}

const generateMockData = () => {
  // Historique simulé
  commissionHistory.value = demandes.value
    .filter(d => ['validé', 'rejeté'].includes(d.statut))
    .map(d => ({
      ...d,
      date_decision: new Date(d.mis_a_jour_le || d.cree_le),
      commentaire: d.statut === 'validé' ? 'Projet approuvé par la commission' : 'Projet non conforme aux critères'
    }))

  // Stats mensuelles simulées
  monthlyStats.value = [
    { month: 'Janvier', approuvées: 12, rejetées: 3 },
    { month: 'Février', approuvées: 8, rejetées: 5 },
    { month: 'Mars', approuvées: 15, rejetées: 2 },
  ]

  // Stats par organisme
  const orgCounts = {}
  demandes.value.forEach(d => {
    const orgName = d.nom_organisme || 'Non défini'
    orgCounts[orgName] = (orgCounts[orgName] || 0) + 1
  })
  
  organismeStats.value = Object.entries(orgCounts).map(([nom, count]) => ({
    nom,
    count
  }))
}

const filterDemandes = () => {
  // Le filtrage se fait automatiquement via le computed
}

const viewDemandeDetails = (demande) => {
  selectedDemande.value = demande
  showDetailsModal.value = true
}

const startEvaluation = (demande) => {
  selectedDemande.value = demande
  evaluationComment.value = ''
  finalDecision.value = ''
  // Reset scores
  evaluationCriteria.value.forEach(c => c.score = 0)
  showEvaluationModal.value = true
}

const setCriteriaScore = (criteriaId, score) => {
  const criteria = evaluationCriteria.value.find(c => c.id === criteriaId)
  if (criteria) {
    criteria.score = score
  }
}

const submitEvaluation = async () => {
  try {
    isSubmittingEvaluation.value = true
    
    const avgScore = evaluationCriteria.value.reduce((sum, c) => sum + c.score, 0) / evaluationCriteria.value.length
    
    await apiService.updateDemandeStatus(
      selectedDemande.value.id,
      finalDecision.value,
      `${evaluationComment.value} (Score moyen: ${avgScore.toFixed(1)}/5)`
    )
    
    showEvaluationModal.value = false
    await loadData() // Refresh data
  } catch (error) {
    console.error('Erreur lors de la soumission:', error)
    alert('Erreur lors de la soumission de l\'évaluation')
  } finally {
    isSubmittingEvaluation.value = false
  }
}

const exportCommissionReport = () => {
  // TODO: Implémenter l'export
  alert('Fonctionnalité d\'export en cours de développement')
}

onMounted(() => {
  loadData()
})
</script>
