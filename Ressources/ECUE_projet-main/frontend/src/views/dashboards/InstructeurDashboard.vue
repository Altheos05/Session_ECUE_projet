<template>
  <div class="min-h-screen bg-dark-bg scrollbar-ci">
    <!-- Navigation -->
    <nav class="bg-dark-card border-b border-dark-border">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <div class="flex items-center space-x-3">
            <div class="w-8 h-8 bg-gradient-to-r from-orange-ci to-vert-ci rounded-lg"></div>
            <h1 class="text-xl font-bold text-blanc-ci">SubventionsCI</h1>
            <span class="text-sm text-vert-ci">Instructeur</span>
          </div>
          <div class="flex items-center space-x-4">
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
      <!-- Header avec stats -->
      <div class="mb-8">
        <h2 class="text-3xl font-bold text-gradient-vert mb-4">
          Tableau de Bord Instructeur
        </h2>
        
        <!-- Stats cards -->
        <div class="grid grid-cols-1 md:grid-cols-5 gap-6 mb-8">
          <div class="card-dark ci-glow-orange">
            <div class="flex items-center">
              <div class="w-10 h-10 bg-orange-ci/20 rounded-full flex items-center justify-center">
                <DocumentTextIcon class="w-5 h-5 text-orange-ci" />
              </div>
              <div class="ml-4">
                <p class="text-2xl font-bold text-blanc-ci">{{ stats.totalDemandes || 0 }}</p>
                <p class="text-blanc-ci-soft/80 text-sm">Total Demandes</p>
              </div>
            </div>
          </div>
          
          <div class="card-dark ci-glow-vert">
            <div class="flex items-center">
              <div class="w-10 h-10 bg-status-commission/20 rounded-full flex items-center justify-center">
                <UserGroupIcon class="w-5 h-5 text-status-commission-foreground" />
              </div>
              <div class="ml-4">
                <p class="text-2xl font-bold text-blanc-ci">{{ stats.demandesParStatut?.en_attente_commission || 0 }}</p>
                <p class="text-blanc-ci-soft/80 text-sm">En attente commission</p>
              </div>
            </div>
          </div>
          
          <div class="card-dark ci-glow-orange">
            <div class="flex items-center">
              <div class="w-10 h-10 bg-status-instruction/20 rounded-full flex items-center justify-center">
                <ClockIcon class="w-5 h-5 text-status-instruction-foreground" />
              </div>
              <div class="ml-4">
                <p class="text-2xl font-bold text-blanc-ci">{{ stats.demandesParStatut?.en_instruction || 0 }}</p>
                <p class="text-blanc-ci-soft/80 text-sm">À traiter</p>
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
                <p class="text-blanc-ci-soft/80 text-sm">Validées</p>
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
        </div>
      </div>

      <!-- Filtres -->
      <div class="flex flex-wrap gap-4 mb-6">
        <label for="statusFilter" class="sr-only">Filtrer par statut</label>
        <select id="statusFilter" name="statusFilter" v-model="selectedStatus" @change="filterDemandes" class="input-dark">
          <option value="">Tous les statuts</option>
          <option value="deposé">Déposé</option>
          <option value="en_instruction">En instruction</option>
          <option value="validé">Validé</option>
          <option value="rejeté">Rejeté</option>
        </select>
        
        <label for="organismeFilter" class="sr-only">Filtrer par organisme</label>
        <select id="organismeFilter" name="organismeFilter" v-model="selectedOrganisme" @change="filterDemandes" class="input-dark">
          <option value="">Tous les organismes</option>
          <option v-for="organisme in organismes" :key="organisme.id" :value="organisme.id">
            {{ organisme.nom }}
          </option>
        </select>
      </div>

      <!-- Liste des demandes -->
      <div class="card-dark">
        <div class="flex justify-between items-center mb-6">
          <h3 class="text-xl font-semibold text-blanc-ci">Demandes à traiter</h3>
          <div class="text-sm text-blanc-ci-soft/80">
            {{ filteredDemandes.length }} demande(s)
          </div>
        </div>
        
        <div v-if="isLoading" class="flex justify-center py-8">
          <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-vert-ci"></div>
        </div>
        
        <div v-else-if="filteredDemandes.length === 0" class="text-center py-8 text-blanc-ci-soft/80">
          Aucune demande trouvée
        </div>
        
        <div v-else class="overflow-x-auto">
          <table class="min-w-full divide-y divide-dark-border">
            <thead>
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-blanc-ci-soft uppercase tracking-wider">
                  Titre
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-blanc-ci-soft uppercase tracking-wider">
                  Demandeur
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-blanc-ci-soft uppercase tracking-wider">
                  Organisme
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-blanc-ci-soft uppercase tracking-wider">
                  Statut
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-blanc-ci-soft uppercase tracking-wider">
                  Budget
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-blanc-ci-soft uppercase tracking-wider">
                  Date
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-blanc-ci-soft uppercase tracking-wider">
                  Actions
                </th>
              </tr>
            </thead>
            <tbody class="divide-y divide-dark-border">
              <tr v-for="demande in filteredDemandes" :key="demande.id" class="hover:bg-dark-bg/50">
                <td class="px-6 py-4 whitespace-nowrap text-sm text-blanc-ci">
                  {{ demande.titre }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-blanc-ci-soft">
                  {{ demande.nom_utilisateur }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-blanc-ci-soft">
                  {{ demande.nom_organisme }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="'status-badge status-' + demande.statut">
                    {{ demande.statut }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-blanc-ci-soft">
                  {{ formatCurrency(demande.budget_demande) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-blanc-ci-soft">
                  {{ formatDate(demande.cree_le) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                  <button @click="viewDemande(demande)" class="text-orange-ci hover:text-orange-ci-light mr-3">
                    Détails
                  </button>
                  <button 
                    v-if="canUpdateStatus(demande.statut)"
                    @click="showStatusModal(demande)" 
                    class="text-vert-ci hover:text-vert-ci-light mr-3"
                  >
                    Traiter
                  </button>
                  <button @click="evaluateRules(demande)" class="text-status-commission-foreground hover:text-status-commission">
                    Évaluer
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Graphique des demandes par statut -->
      <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="card-dark">
          <h3 class="text-lg font-semibold text-blanc-ci mb-4">Répartition par statut</h3>
          <div class="space-y-3">
            <div v-for="(count, status) in stats.demandesParStatut" :key="status" class="flex justify-between items-center">
              <span class="text-blanc-ci-soft capitalize">{{ status.replace('_', ' ') }}</span>
              <div class="flex items-center space-x-2">
                <div class="w-20 bg-dark-bg rounded-full h-2">
                  <div 
                    class="h-2 rounded-full"
                    :class="getStatusColor(status)"
                    :style="{ width: `${(count / stats.totalDemandes) * 100}%` }"
                  ></div>
                </div>
                <span class="text-blanc-ci font-semibold">{{ count }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Notifications -->
        <div class="card-dark">
          <h3 class="text-lg font-semibold text-blanc-ci mb-4">Notifications récentes</h3>
          <div v-if="notifications.length === 0" class="text-center py-4 text-blanc-ci-soft/80">
            Aucune notification
          </div>
          <div v-else class="space-y-3">
            <div 
              v-for="notification in notifications.slice(0, 5)" 
              :key="notification.id"
              class="flex items-start space-x-3 p-3 rounded-lg"
              :class="notification.est_lu ? 'bg-dark-bg/30' : 'bg-vert-ci/10'"
            >
              <BellIcon class="w-5 h-5 text-vert-ci mt-0.5" />
              <div class="flex-1">
                <p class="text-sm text-blanc-ci">{{ notification.message }}</p>
                <p class="text-xs text-blanc-ci-soft/80 mt-1">{{ formatDate(notification.cree_le) }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal de détails de la demande -->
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
                class="w-full max-w-3xl transform overflow-hidden rounded-2xl bg-dark-card p-6 text-left align-middle shadow-xl transition-all border-gradient-ci"
              >
                <DialogTitle
                  as="h3"
                  class="text-lg font-medium leading-6 text-blanc-ci"
                >
                  Détails de la demande
                </DialogTitle>
                <div v-if="selectedDemande" class="mt-4 space-y-6">
                  <!-- Informations générales -->
                  <div class="bg-dark-bg/30 p-4 rounded-lg">
                    <h4 class="text-lg font-semibold text-blanc-ci mb-3">{{ selectedDemande.titre }}</h4>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                      <div>
                        <span class="text-blanc-ci-soft/80">Demandeur:</span>
                        <p class="text-blanc-ci">{{ selectedDemande.nom_utilisateur }}</p>
                      </div>
                      <div>
                        <span class="text-blanc-ci-soft/80">Organisme:</span>
                        <p class="text-blanc-ci">{{ selectedDemande.nom_organisme }}</p>
                      </div>
                      <div>
                        <span class="text-blanc-ci-soft/80">Budget demandé:</span>
                        <p class="text-orange-ci font-semibold">{{ formatCurrency(selectedDemande.budget_demande) }}</p>
                      </div>
                      <div>
                        <span class="text-blanc-ci-soft/80">Statut:</span>
                        <span :class="'status-badge status-' + selectedDemande.statut">
                          {{ selectedDemande.statut }}
                        </span>
                      </div>
                    </div>
                    <div class="mt-4">
                      <span class="text-blanc-ci-soft/80">Description:</span>
                      <p class="text-blanc-ci mt-2">{{ selectedDemande.description }}</p>
                    </div>
                  </div>

                  <!-- Pièces jointes -->
                  <div>
                    <h4 class="text-lg font-semibold text-blanc-ci mb-3">Pièces jointes</h4>
                    <div v-if="attachments.length > 0" class="space-y-3">
                      <div v-for="attachment in attachments" :key="attachment.id" class="flex items-center justify-between bg-dark-bg/30 p-3 rounded-lg">
                        <div class="flex items-center space-x-3">
                          <DocumentIcon class="w-5 h-5 text-blanc-ci-soft" />
                          <span class="text-blanc-ci">{{ attachment.nom_fichier }}</span>
                        </div>
                        <div class="flex space-x-3">
                          <a :href="attachment.chemin_fichier" target="_blank" class="text-orange-ci hover:text-orange-ci-light">Voir</a>
                          <a :href="attachment.chemin_fichier" download class="text-vert-ci hover:text-vert-ci-light">Télécharger</a>
                        </div>
                      </div>
                    </div>
                    <div v-else class="text-center py-4 text-blanc-ci-soft/80">
                      Aucune pièce jointe trouvée.
                    </div>
                  </div>
                </div>

                <div class="mt-6 flex justify-end">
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

    <!-- Modal de changement de statut -->
    <TransitionRoot appear :show="showStatusModalFlag" as="template">
      <Dialog as="div" @close="showStatusModalFlag = false" class="relative z-50">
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
                class="w-full max-w-md transform overflow-hidden rounded-2xl bg-dark-card p-6 text-left align-middle shadow-xl transition-all border-gradient-ci"
              >
                <DialogTitle
                  as="h3"
                  class="text-lg font-medium leading-6 text-blanc-ci"
                >
                  Changer le statut
                </DialogTitle>
                <div class="mt-2">
                  <p class="text-sm text-blanc-ci-soft">
                    Demande: <strong class="text-blanc-ci">{{ selectedDemande?.titre }}</strong>
                  </p>
                  <p class="text-sm text-blanc-ci-soft">
                    Statut actuel: {{ selectedDemande?.statut }}
                  </p>
                </div>

                <form @submit.prevent="updateStatus" class="mt-4 space-y-4">
                  <div>
                    <label class="block text-sm font-medium text-blanc-ci-soft mb-2">Nouveau statut</label>
                    <select v-model="newStatus" required class="input-dark w-full">
                      <option value="">Sélectionnez un statut</option>
                      <option value="en_instruction">En instruction</option>
                      <option value="validé">Validé</option>
                      <option value="rejeté">Rejeté</option>
                      <option value="en_attente_commission">En attente commission</option>
                    </select>
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-blanc-ci-soft mb-2">Commentaire</label>
                    <textarea
                      v-model="statusComment"
                      rows="3"
                      class="input-dark w-full"
                      placeholder="Commentaire sur le changement de statut"
                    ></textarea>
                  </div>
                  
                  <div class="mt-4 flex justify-end space-x-3">
                    <button type="button" @click="showStatusModalFlag = false" class="btn-ghost-orange">
                      Annuler
                    </button>
                    <button type="submit" :disabled="isUpdatingStatus" class="btn-primary-vert">
                      {{ isUpdatingStatus ? 'Mise à jour...' : 'Mettre à jour' }}
                    </button>
                  </div>
                </form>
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
  ClockIcon,
  XCircleIcon,
  BellIcon,
  XMarkIcon,
  UserGroupIcon,
  DocumentIcon
} from '@heroicons/vue/24/outline'

const router = useRouter()
const authStore = useAuthStore()

const demandes = ref([])
const organismes = ref([])
const notifications = ref([])
const stats = ref({})
const isLoading = ref(true)
const isUpdatingStatus = ref(false)
const showStatusModalFlag = ref(false)
const showDetailsModal = ref(false)
const selectedDemande = ref(null)
const attachments = ref([])
const newStatus = ref('')
const statusComment = ref('')
const selectedStatus = ref('')
const selectedOrganisme = ref('')

const filteredDemandes = computed(() => {
  let filtered = Array.isArray(demandes.value) ? demandes.value : [];

  if (selectedStatus.value) {
    filtered = filtered.filter(d => d.statut === selectedStatus.value)
  }

  if (selectedOrganisme.value) {
    filtered = filtered.filter(d => d.organisme_id == selectedOrganisme.value)
  }

  return filtered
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

const getStatusColor = (status) => {
  const colors = {
    brouillon: 'bg-status-brouillon',
    deposé: 'bg-status-depose',
    en_instruction: 'bg-status-instruction',
    validé: 'bg-status-valide',
    rejeté: 'bg-status-rejete',
    en_attente_commission: 'bg-status-commission'
  }
  return colors[status] || 'bg-gray-500'
}

const canUpdateStatus = (currentStatus) => {
  return ['deposé', 'en_instruction', 'en_attente_commission'].includes(currentStatus)
}

const loadData = async () => {
  try {
    isLoading.value = true
    const [demandesData, organismeData, notificationsData, statsData] = await Promise.all([
      apiService.getDemandes(),
      apiService.getOrganismes(),
      apiService.getNotifications(),
      apiService.getDashboardStats()
    ])
    
    demandes.value = demandesData
    organismes.value = organismeData
    notifications.value = notificationsData
    stats.value = statsData
  } catch (error) {
    console.error('Erreur lors du chargement des données:', error)
  } finally {
    isLoading.value = false
  }
}

const filterDemandes = () => {
  // La filtering se fait automatiquement via le computed
}

const viewDemande = async (demande) => {
  selectedDemande.value = demande
  try {
    attachments.value = await apiService.getDemandeAttachments(demande.id)
  } catch (error) {
    console.error('Erreur lors du chargement des pièces jointes:', error)
    attachments.value = []
  }
  showDetailsModal.value = true
}

const showStatusModal = (demande) => {
  selectedDemande.value = demande
  newStatus.value = ''
  statusComment.value = ''
  showStatusModalFlag.value = true
}

const updateStatus = async () => {
  try {
    isUpdatingStatus.value = true
    await apiService.updateDemandeStatus(
      selectedDemande.value.id,
      newStatus.value,
      statusComment.value
    )
    
    showStatusModalFlag.value = false
    await loadData() // Refresh data
  } catch (error) {
    console.error('Erreur lors de la mise à jour du statut:', error)
    alert('Erreur lors de la mise à jour du statut')
  } finally {
    isUpdatingStatus.value = false
  }
}

const evaluateRules = async (demande) => {
  try {
    const evaluation = await apiService.evaluerDemande(demande.id)
    console.log('Évaluation des règles:', evaluation)
    
    let message = 'Évaluation terminée:\n\n'
    message += `Règles validées: ${evaluation.succes.join(', ')}\n`
    message += `Règles échouées: ${evaluation.echecs.map(e => e.message).join(', ')}`
    
    alert(message)
  } catch (error) {
    console.error('Erreur lors de l\'évaluation:', error)
    alert('Erreur lors de l\'évaluation des règles')
  }
}

onMounted(() => {
  loadData()
})
</script>
