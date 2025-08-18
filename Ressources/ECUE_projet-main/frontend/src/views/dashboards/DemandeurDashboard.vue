<template>
  <div class="min-h-screen light-theme scrollbar-ci">
    <!-- Navigation -->
    <nav class="light-card shadow-sm border-b ci-border-orange w-full">
      <div class="w-full px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <div class="flex items-center space-x-2 sm:space-x-3 min-w-0">
            <div class="w-8 h-8 bg-gradient-to-r from-orange-ci to-vert-ci rounded-lg flex-shrink-0"></div>
            <h1 class="text-lg sm:text-xl font-bold light-text truncate">SubventionsCI</h1>
            <span class="hidden sm:inline text-sm text-orange-ci">Demandeur</span>
          </div>
          <div class="flex items-center space-x-2 sm:space-x-4 min-w-0">
            <div class="relative flex-shrink-0">
              <BellIcon @click="toggleNotificationPanel" class="w-6 h-6 light-text-soft hover:text-orange-ci cursor-pointer" />
              <span v-if="unreadNotificationsCount > 0" class="absolute -top-2 -right-2 bg-status-rejete text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                {{ unreadNotificationsCount }}
              </span>
            </div>
            <div class="hidden md:block text-sm light-text-soft truncate max-w-[200px]">
              Bienvenue, {{ authStore.userName }}
            </div>
            <button @click="handleLogout" class="btn-secondary-orange text-sm flex-shrink-0">
              <span class="hidden sm:inline">Déconnexion</span>
              <span class="sm:hidden">Exit</span>
            </button>
          </div>
        </div>
      </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Header avec stats -->
      <div class="mb-8">
        <h2 class="text-3xl font-bold text-gradient-orange mb-4">
          Tableau de Bord Demandeur
        </h2>
        
        <!-- Stats cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
          <div class="light-card p-6 ci-border-orange">
            <div class="flex items-center">
              <div class="w-10 h-10 bg-orange-ci/20 rounded-full flex items-center justify-center">
                <DocumentTextIcon class="w-5 h-5 text-orange-ci" />
              </div>
              <div class="ml-4">
                <p class="text-2xl font-bold light-text">{{ stats.totalDemandes || 0 }}</p>
                <p class="light-text-soft text-sm">Total Demandes</p>
              </div>
            </div>
          </div>
          
          <div class="light-card ci-glow-vert">
            <div class="flex items-center">
              <div class="w-10 h-10 bg-status-valide/20 rounded-full flex items-center justify-center">
                <CheckCircleIcon class="w-5 h-5 text-status-valide-foreground" />
              </div>
              <div class="ml-4">
                <p class="text-2xl font-bold light-text">{{ stats.demandesParStatut?.validé || 0 }}</p>
                <p class="light-text-soft text-sm">Validées</p>
              </div>
            </div>
          </div>
          
          <div class="light-card ci-glow-orange">
            <div class="flex items-center">
              <div class="w-10 h-10 bg-status-instruction/20 rounded-full flex items-center justify-center">
                <ClockIcon class="w-5 h-5 text-status-instruction-foreground" />
              </div>
              <div class="ml-4">
                <p class="text-2xl font-bold light-text">{{ stats.demandesParStatut?.en_instruction || 0 }}</p>
                <p class="light-text-soft text-sm">En cours</p>
              </div>
            </div>
          </div>
          
          <div class="light-card ci-glow-vert">
            <div class="flex items-center">
              <div class="w-10 h-10 bg-vert-ci/20 rounded-full flex items-center justify-center">
                <CurrencyEuroIcon class="w-5 h-5 text-vert-ci" />
              </div>
              <div class="ml-4">
                <p class="text-2xl font-bold light-text">{{ formatCurrency(stats.budgetTotalDemande || 0) }}</p>
                <p class="light-text-soft text-sm">Budget Total</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Actions rapides -->
      <div class="flex justify-between items-center mb-6">
        <h3 class="text-xl font-semibold light-text">Mes Demandes de Subventions</h3>
        <button @click="showCreateModal = true" class="btn-primary-orange flex items-center">
          <PlusIcon class="w-4 h-4 mr-2" />
          Nouvelle Demande
        </button>
      </div>

      <!-- Liste des demandes -->
      <div class="light-card">
        <div v-if="isLoading" class="flex justify-center py-8">
          <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-orange-ci"></div>
        </div>
        
        <div v-else-if="demandes.length === 0" class="text-center py-8 light-text-soft">
          Aucune demande trouvée. Créez votre première demande !
        </div>
        
        <div v-else class="overflow-x-auto">
          <table class="min-w-full divide-y divide-light-border">
            <thead>
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium light-text-soft uppercase tracking-wider">
                  Titre
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium light-text-soft uppercase tracking-wider">
                  Statut
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium light-text-soft uppercase tracking-wider">
                  Budget
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium light-text-soft uppercase tracking-wider">
                  Date
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium light-text-soft uppercase tracking-wider">
                  Actions
                </th>
              </tr>
            </thead>
            <tbody class="divide-y divide-light-border">
              <tr v-for="demande in demandes" :key="demande.id" class="hover:bg-light-bg/50">
                <td class="px-6 py-4 whitespace-nowrap text-sm light-text">
                  {{ demande.titre }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="'status-badge status-' + demande.statut">
                    {{ demande.statut }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm light-text-soft">
                  {{ formatCurrency(demande.budget_demande) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm light-text-soft">
                  {{ formatDate(demande.cree_le) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                  <button @click="viewDemande(demande)" class="btn-primary-outline mr-3">
                    Voir
                  </button>
                  <button 
                    v-if="(demande.statut === 'brouillon' || demande.statut === 'deposé') && !demande.instructeur_charge" 
                    @click="editDemande(demande)" 
                    class="btn-secondary-outline mr-3"
                  >
                    Modifier
                  </button>
                  <button 
                    v-if="demande.statut === 'brouillon'" 
                    @click="deleteDemande(demande)" 
                    class="btn-secondary-outline text-red-600 hover:text-red-800"
                  >
                    Supprimer
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Notifications -->
      <div class="mt-8">
        <h3 class="text-xl font-semibold text-blanc-ci mb-4">Notifications</h3>
        <div class="light-card">
          <div v-if="notifications.length === 0" class="text-center py-4 light-text-soft">
            Aucune notification
          </div>
          <div v-else class="space-y-3">
            <div 
              v-for="notification in notifications" 
              :key="notification.id"
              class="flex items-start space-x-3 p-3 rounded-lg border border-light-border"
              :class="notification.est_lu ? 'bg-light-bg/50' : 'bg-orange-ci/10'"
            >
              <BellIcon class="w-5 h-5 text-orange-ci mt-0.5" />
              <div class="flex-1">
                <p class="text-sm light-text">{{ notification.message }}</p>
                <p class="text-xs light-text-soft mt-1">{{ formatDate(notification.cree_le) }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal de création -->
    <TransitionRoot appear :show="showCreateModal" as="template">
      <Dialog as="div" @close="showCreateModal = false" class="relative z-50">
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
                class="w-full max-w-2xl transform overflow-hidden rounded-2xl light-card p-6 text-left align-middle shadow-xl transition-all ci-border-orange"
              >
                <div class="flex items-center justify-between mb-6">
                  <DialogTitle
                    as="h3"
                    class="text-2xl font-bold text-gradient-orange"
                  >
                    Nouvelle Demande de Subvention
                  </DialogTitle>
                  <button
                    type="button"
                    @click="showCreateModal = false"
                    class="text-light-text-soft hover:text-light-text transition-colors"
                  >
                    <XMarkIcon class="w-6 h-6" />
                  </button>
                </div>
                
                <form @submit.prevent="createDemande" class="space-y-6">
                  <!-- Titre -->
                  <div>
                    <label for="demandeTitre" class="block text-sm font-semibold light-text mb-2">
                      Titre du projet <span class="text-orange-ci">*</span>
                    </label>
                    <input
                      id="demandeTitre"
                      name="demandeTitre"
                      v-model="newDemande.titre"
                      type="text"
                      required
                      class="w-full px-4 py-3 border border-light-border rounded-lg focus:ring-2 focus:ring-orange-ci focus:border-orange-ci light-bg light-text transition-all"
                      placeholder="Ex: Construction d'une école primaire"
                    />
                    <p class="mt-1 text-xs light-text-soft">Donnez un titre clair et concis à votre projet</p>
                  </div>
                  
                  <!-- Description -->
                  <div>
                    <label for="demandeDescription" class="block text-sm font-semibold light-text mb-2">
                      Description du projet
                    </label>
                    <textarea
                      id="demandeDescription"
                      name="demandeDescription"
                      v-model="newDemande.description"
                      rows="4"
                      class="w-full px-4 py-3 border border-light-border rounded-lg focus:ring-2 focus:ring-orange-ci focus:border-orange-ci light-bg light-text transition-all resize-none"
                      placeholder="Décrivez votre projet, ses objectifs, les bénéficiaires..."
                    ></textarea>
                    <p class="mt-1 text-xs light-text-soft">{{ newDemande.description.length }}/5000 caractères</p>
                  </div>
                  
                  <!-- Organisme et Budget sur la même ligne -->
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Organisme -->
                    <div>
                      <label for="demandeOrganisme" class="block text-sm font-semibold light-text mb-2">
                        Organisme <span class="text-orange-ci">*</span>
                      </label>
                      <select
                        id="demandeOrganisme"
                        name="demandeOrganisme"
                        v-model="newDemande.organisme_id"
                        required
                        class="w-full px-4 py-3 border border-light-border rounded-lg focus:ring-2 focus:ring-orange-ci focus:border-orange-ci light-bg light-text transition-all"
                      >
                        <option value="" disabled class="light-text-soft">Sélectionnez un organisme</option>
                        <option v-for="organisme in organismes" :key="organisme.id" :value="organisme.id">
                          {{ organisme.nom }}
                        </option>
                      </select>
                    </div>
                    
                    <!-- Budget -->
                    <div>
                      <label for="demandeBudget" class="block text-sm font-semibold light-text mb-2">
                        Budget demandé (FCFA) <span class="text-orange-ci">*</span>
                      </label>
                      <div class="relative">
                        <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-light-text-soft">
                          <CurrencyEuroIcon class="w-5 h-5" />
                        </span>
                        <input
                          id="demandeBudget"
                          name="demandeBudget"
                          v-model.number="newDemande.budget_demande"
                          type="number"
                          min="0"
                          step="1000"
                          required
                          class="w-full pl-10 pr-4 py-3 border border-light-border rounded-lg focus:ring-2 focus:ring-orange-ci focus:border-orange-ci light-bg light-text transition-all"
                          placeholder="0"
                        />
                      </div>
                      <p class="mt-1 text-xs light-text-soft">Montant en Francs CFA</p>
                    </div>
                  </div>

                  <!-- Pièces jointes -->
                  <div>
                    <label for="demandeAttachments" class="block text-sm font-semibold light-text mb-2">
                      Pièces jointes
                    </label>
                    <div class="mt-1">
                      <label for="demandeAttachments" class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-light-border rounded-lg cursor-pointer hover:border-orange-ci transition-colors light-bg">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                          <ArrowUpTrayIcon class="w-8 h-8 mb-2 text-light-text-soft" />
                          <p class="mb-2 text-sm light-text">
                            <span class="font-semibold">Cliquez pour télécharger</span> ou glissez vos fichiers ici
                          </p>
                          <p class="text-xs light-text-soft">PDF, DOC, DOCX, JPG, PNG (MAX. 10MB)</p>
                        </div>
                        <input
                          id="demandeAttachments"
                          name="demandeAttachments"
                          type="file"
                          multiple
                          @change="handleFileUpload"
                          class="hidden"
                          accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                        />
                      </label>
                    </div>
                    <!-- Liste des fichiers sélectionnés -->
                    <div v-if="newDemande.attachments.length > 0" class="mt-3 space-y-2">
                      <div v-for="(file, index) in newDemande.attachments" :key="index" class="flex items-center justify-between p-2 bg-light-bg rounded-lg">
                        <div class="flex items-center space-x-2">
                          <DocumentTextIcon class="w-5 h-5 text-orange-ci" />
                          <span class="text-sm light-text truncate max-w-xs">{{ file.name }}</span>
                          <span class="text-xs light-text-soft">({{ formatFileSize(file.size) }})</span>
                        </div>
                        <button type="button" @click="removeFile(index)" class="text-red-500 hover:text-red-700">
                          <XMarkIcon class="w-4 h-4" />
                        </button>
                      </div>
                    </div>
                  </div>
                  
                  <!-- Actions -->
                  <div class="mt-8 flex justify-end space-x-3 pt-4 border-t border-light-border">
                    <button type="button" @click="showCreateModal = false" class="btn-secondary-orange">
                      Annuler
                    </button>
                    <button 
                      type="submit" 
                      :disabled="isCreating || !isFormValid" 
                      class="btn-primary-orange flex items-center"
                      :class="{ 'opacity-50 cursor-not-allowed': isCreating || !isFormValid }"
                    >
                      <div v-if="isCreating" class="animate-spin rounded-full h-4 w-4 border-b-2 border-white mr-2"></div>
                      {{ isCreating ? 'Création en cours...' : 'Créer la demande' }}
                    </button>
                  </div>
                </form>
              </DialogPanel>
            </TransitionChild>
          </div>
        </div>
      </Dialog>
    </TransitionRoot>

    <!-- Modal de vue détaillée -->
    <TransitionRoot appear :show="showDetailModal" as="template">
      <Dialog as="div" @close="showDetailModal = false" class="relative z-50">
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
          <div class="flex min-h-full items-center justify-center p-4">
            <TransitionChild
              as="template"
              enter="duration-300 ease-out"
              enter-from="opacity-0 scale-95"
              enter-to="opacity-100 scale-100"
              leave="duration-200 ease-in"
              leave-from="opacity-100 scale-100"
              leave-to="opacity-0 scale-95"
            >
              <DialogPanel class="w-full max-w-4xl transform overflow-hidden rounded-2xl light-card p-6 text-left align-middle shadow-xl transition-all ci-border-orange">
                <div class="flex justify-between items-center mb-4">
                  <DialogTitle as="h3" class="text-lg font-medium leading-6 light-text">
                    Détails de la Demande
                  </DialogTitle>
                  <button @click="showDetailModal = false" class="text-light-text-soft hover:text-light-text">
                    <XMarkIcon class="w-5 h-5" />
                  </button>
                </div>
                
                <div v-if="selectedDemande" class="space-y-6">
                  <!-- En-tête du document -->
                  <div class="text-center border-b border-light-border pb-4">
                    <div class="flex justify-center mb-4">
                      <div class="w-16 h-16 bg-gradient-to-r from-orange-ci to-vert-ci rounded-lg"></div>
                    </div>
                    <h1 class="text-2xl font-bold light-text">SubventionsCI</h1>
                    <p class="text-sm light-text-soft">République de Côte d'Ivoire</p>
                  </div>
                  
                  <!-- Informations de la demande -->
                  <div class="grid grid-cols-2 gap-4">
                    <div>
                      <p class="text-sm light-text-soft">Numéro de demande:</p>
                      <p class="font-medium light-text">{{ selectedDemande.id }}</p>
                    </div>
                    <div>
                      <p class="text-sm light-text-soft">Date de soumission:</p>
                      <p class="font-medium light-text">{{ formatDate(selectedDemande.cree_le) }}</p>
                    </div>
                    <div>
                      <p class="text-sm light-text-soft">Statut:</p>
                      <span :class="'status-badge status-' + selectedDemande.statut">
                        {{ selectedDemande.statut }}
                      </span>
                    </div>
                    <div>
                      <p class="text-sm light-text-soft">Commission concernée:</p>
                      <p class="font-medium light-text">{{ selectedDemande.organisme?.nom || 'Non définie' }}</p>
                    </div>
                  </div>
                  
                  <!-- Détails du projet -->
                  <div class="space-y-2">
                    <h4 class="font-semibold light-text">Titre du projet:</h4>
                    <p class="light-text">{{ selectedDemande.titre }}</p>
                  </div>
                  
                  <div class="space-y-2">
                    <h4 class="font-semibold light-text">Description:</h4>
                    <p class="light-text-soft">{{ selectedDemande.description }}</p>
                  </div>
                  
                  <div class="space-y-2">
                    <h4 class="font-semibold light-text">Budget demandé:</h4>
                    <p class="text-xl font-bold text-orange-ci">{{ formatCurrency(selectedDemande.budget_demande) }}</p>
                  </div>
                  
                  <!-- Actions -->
                  <div class="flex justify-end space-x-3 pt-4 border-t border-light-border">
                    <button @click="printDemande" class="btn-secondary-orange flex items-center">
                      <DocumentTextIcon class="w-4 h-4 mr-2" />
                      Imprimer
                    </button>
                    <button @click="downloadPDF" class="btn-primary-orange flex items-center">
                      <ArrowDownTrayIcon class="w-4 h-4 mr-2" />
                      Télécharger PDF
                    </button>
                    <button v-if="!selectedDemande.instructeur_charge" @click="editDemande(selectedDemande)" class="btn-ghost-green flex items-center">
                      <PencilIcon class="w-4 h-4 mr-2" />
                      Éditer
                    </button>
                  </div>
                </div>
              </DialogPanel>
            </TransitionChild>
          </div>
        </div>
      </Dialog>
    </TransitionRoot>

    <!-- Panneau de notifications -->
    <NotificationPanel v-if="showNotificationPanel" @close="showNotificationPanel = false" />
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
  CurrencyEuroIcon,
  PlusIcon,
  BellIcon,
  XMarkIcon,
  ArrowDownTrayIcon,
  PencilIcon,
  ArrowUpTrayIcon
} from '@heroicons/vue/24/outline'
import NotificationPanel from '../../components/NotificationPanel.vue'

const router = useRouter()
const authStore = useAuthStore()

const demandes = ref([])
const organismes = ref([])
const notifications = ref([])
const stats = ref({})
const isLoading = ref(true)
const isCreating = ref(false)
const showCreateModal = ref(false)
const showNotificationPanel = ref(false)
const showDetailModal = ref(false)
const selectedDemande = ref(null)

const newDemande = ref({
  titre: '',
  description: '',
  organisme_id: '',
  budget_demande: '',
  attachments: []
})

const unreadNotificationsCount = computed(() => {
  console.log('notifications.value in computed:', notifications.value);
  if (!Array.isArray(notifications.value)) {
    return 0;
  }
  return notifications.value.filter(n => !n.est_lu).length;
});

const isFormValid = computed(() => {
  return newDemande.value.titre.trim() !== '' &&
         newDemande.value.organisme_id !== '' &&
         newDemande.value.budget_demande > 0;
});

const handleFileUpload = (event) => {
  newDemande.value.attachments = Array.from(event.target.files)
}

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

const formatFileSize = (bytes) => {
  if (bytes === 0) return '0 Bytes';
  const k = 1024;
  const sizes = ['Bytes', 'KB', 'MB', 'GB'];
  const i = Math.floor(Math.log(bytes) / Math.log(k));
  return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

const removeFile = (index) => {
  newDemande.value.attachments.splice(index, 1);
}

const loadData = async () => {
  try {
    isLoading.value = true
    const [demandesData, organismeData, notificationsData, statsData] = await Promise.all([
      apiService.getDemandes(),
      apiService.getOrganismes(),
      apiService.getNotifications(),
      apiService.getDemandesDashboardStats()
    ])
    
    demandes.value = Array.isArray(demandesData) ? demandesData : [];
    organismes.value = Array.isArray(organismeData) ? organismeData : [];
    notifications.value = Array.isArray(notificationsData) ? notificationsData : [];
    stats.value = statsData || {};
  } catch (error) {
    console.error('Erreur lors du chargement des données:', error)
  } finally {
    isLoading.value = false
  }
}

const createDemande = async () => {
  try {
    isCreating.value = true

    const formData = new FormData()
    formData.append('titre', newDemande.value.titre)
    formData.append('description', newDemande.value.description)
    formData.append('organisme_id', newDemande.value.organisme_id)
    formData.append('budget_demande', newDemande.value.budget_demande)

    for (const file of newDemande.value.attachments) {
      formData.append('attachments[]', file)
    }

    await apiService.createDemande(newDemande.value)
    
    // Reset form
    newDemande.value = {
      titre: '',
      description: '',
      organisme_id: '',
      budget_demande: '',
      attachments: []
    }
    
    showCreateModal.value = false
    await loadData() // Refresh data
  } catch (error) {
    console.error('Erreur lors de la création:', error)
    alert('Erreur lors de la création de la demande')
  } finally {
    isCreating.value = false
  }
}

const viewDemande = async (demande) => {
  try {
    console.log('Chargement des détails pour la demande:', demande.id)
    const response = await apiService.getDemandeDetails(demande.id)
    
    // Vérifier si la réponse est valide
    if (!response) {
      throw new Error('Réponse vide du serveur')
    }
    
    console.log('Réponse de l\'API:', response)
    
    // S'assurer que nous avons bien les données de la demande
    if (!response.id) {
      console.error('Structure de réponse inattendue:', response)
      throw new Error('La réponse du serveur ne contient pas les données attendues')
    }
    
    selectedDemande.value = response
    console.log('Demande sélectionnée:', selectedDemande.value)
    showDetailModal.value = true
  } catch (error) {
    console.error('Erreur lors du chargement des détails de la demande:', error)
    alert('Erreur lors du chargement des détails. Veuillez réessayer.')
    selectedDemande.value = null
  }
}

const printDemande = () => {
  window.print()
}

const downloadPDF = async () => {
  if (!selectedDemande.value) {
    console.error('Aucune demande sélectionnée')
    alert('Veuillez sélectionner une demande avant de télécharger le PDF')
    return
  }
  
  if (!selectedDemande.value.id) {
    console.error('ID de demande manquant:', selectedDemande.value)
    alert('Erreur: ID de la demande manquant')
    return
  }
  
  try {
    console.log('Téléchargement du PDF pour la demande:', selectedDemande.value.id)
    const response = await apiService.getDemandePDF(selectedDemande.value.id)
    const blob = new Blob([response], { type: 'application/pdf' })
    const url = window.URL.createObjectURL(blob)
    const link = document.createElement('a')
    link.href = url
    link.download = `demande_${selectedDemande.value.id}.pdf`
    link.click()
    window.URL.revokeObjectURL(url)
  } catch (error) {
    console.error('Erreur lors du téléchargement du PDF:', error)
    alert('Erreur lors du téléchargement du PDF')
  }
}

const deleteDemande = async (demande) => {
  if (confirm('Voulez-vous vraiment supprimer cette demande ?')) {
    try {
      await apiService.deleteDemande(demande.id)
      alert('Demande supprimée avec succès.')
      await loadData()
    } catch (error) {
      console.error('Erreur lors de la suppression:', error)
      alert('Erreur lors de la suppression de la demande')
    }
  }
}

const editDemande = (demande) => {
  console.log('Modifier demande:', demande)
  // TODO: Implémenter l'édition
}

const toggleNotificationPanel = () => {
  showNotificationPanel.value = !showNotificationPanel.value
}

onMounted(() => {
  loadData()
})
</script>
