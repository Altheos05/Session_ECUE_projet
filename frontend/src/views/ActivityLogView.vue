<template>
  <div class="activity-log-view">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200 mb-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="py-6">
          <h1 class="text-2xl font-bold text-gray-900">
            <i class="fas fa-history me-2 text-indigo-600"></i>
            Journal d'Activité
          </h1>
          <p class="mt-1 text-sm text-gray-600">
            Traçabilité complète de toutes les actions système
          </p>
        </div>
      </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <!-- Statistiques rapides -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <i class="fas fa-chart-line text-2xl text-blue-500"></i>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">
                    Actions Aujourd'hui
                  </dt>
                  <dd class="text-lg font-medium text-gray-900">
                    {{ statistiques.actionsAujourdhui }}
                  </dd>
                </dl>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <i class="fas fa-users text-2xl text-green-500"></i>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">
                    Utilisateurs Actifs
                  </dt>
                  <dd class="text-lg font-medium text-gray-900">
                    {{ statistiques.utilisateursActifs }}
                  </dd>
                </dl>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <i class="fas fa-exclamation-triangle text-2xl text-orange-500"></i>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">
                    Actions Critiques
                  </dt>
                  <dd class="text-lg font-medium text-gray-900">
                    {{ statistiques.actionsCritiques }}
                  </dd>
                </dl>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <i class="fas fa-undo text-2xl text-purple-500"></i>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">
                    Actions Annulées
                  </dt>
                  <dd class="text-lg font-medium text-gray-900">
                    {{ statistiques.actionsAnnulees }}
                  </dd>
                </dl>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Filtres -->
      <div class="bg-white shadow rounded-lg mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
          <h2 class="text-lg font-medium text-gray-900">
            <i class="fas fa-filter me-2 text-gray-600"></i>
            Filtres
          </h2>
        </div>
        
        <div class="p-6">
          <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Type d'Action
              </label>
              <select v-model="filtres.type_action" class="form-control">
                <option value="">Toutes les actions</option>
                <option value="inscription">Inscriptions</option>
                <option value="validation_compte">Validations compte</option>
                <option value="validation_projet">Validations projet</option>
                <option value="suspension">Suspensions</option>
                <option value="avertissement">Avertissements</option>
                <option value="commentaire">Commentaires</option>
                <option value="vote">Votes</option>
                <option value="admin">Actions admin</option>
              </select>
            </div>
            
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Utilisateur
              </label>
              <input
                v-model="filtres.utilisateur"
                type="text"
                placeholder="Nom ou email..."
                class="form-control"
              >
            </div>
            
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Date Début
              </label>
              <input
                v-model="filtres.date_debut"
                type="date"
                class="form-control"
              >
            </div>
            
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Date Fin
              </label>
              <input
                v-model="filtres.date_fin"
                type="date"
                class="form-control"
              >
            </div>
          </div>
          
          <div class="flex justify-end space-x-3 mt-4">
            <button
              @click="reinitialiserFiltres"
              class="btn btn-outline-secondary"
            >
              <i class="fas fa-times me-1"></i>
              Réinitialiser
            </button>
            <button
              @click="appliquerFiltres"
              class="btn btn-primary"
              :disabled="enCoursChargement"
            >
              <i v-if="enCoursChargement" class="fas fa-spinner fa-spin me-1"></i>
              <i v-else class="fas fa-search me-1"></i>
              Appliquer
            </button>
          </div>
        </div>
      </div>

      <!-- Journal d'activité -->
      <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
          <h2 class="text-lg font-medium text-gray-900">
            <i class="fas fa-list me-2 text-gray-600"></i>
            Journal d'Activité
          </h2>
          <div class="flex space-x-2">
            <button class="btn btn-outline-primary btn-sm">
              <i class="fas fa-download me-1"></i>
              Exporter
            </button>
          </div>
        </div>

        <!-- Liste des activités -->
        <div v-if="enCoursChargement" class="p-8 text-center">
          <i class="fas fa-spinner fa-spin text-2xl text-gray-400 mb-2"></i>
          <p class="text-gray-500">Chargement du journal...</p>
        </div>

        <div v-else-if="journalActivite.length === 0" class="p-8 text-center">
          <i class="fas fa-inbox text-3xl text-gray-300 mb-2"></i>
          <p class="text-gray-500">Aucune activité trouvée</p>
          <p class="text-sm text-gray-400">Essayez de modifier vos filtres</p>
        </div>

        <div v-else class="divide-y divide-gray-200">
          <div
            v-for="activite in journalActivite"
            :key="activite.id"
            class="p-6 hover:bg-gray-50 transition-colors"
          >
            <div class="flex items-start justify-between">
              <div class="flex items-start space-x-4">
                <!-- Icône selon le type d'action -->
                <div class="flex-shrink-0">
                  <div
                    class="w-10 h-10 rounded-full flex items-center justify-center"
                    :class="getActionIconClass(activite.type_action)"
                  >
                    <i :class="getActionIcon(activite.type_action)"></i>
                  </div>
                </div>

                <!-- Détails de l'action -->
                <div class="flex-1 min-w-0">
                  <div class="flex items-center space-x-2 mb-1">
                    <h3 class="text-sm font-medium text-gray-900">
                      {{ activite.titre }}
                    </h3>
                    <span
                      class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                      :class="getActionBadgeClass(activite.type_action)"
                    >
                      {{ getActionLabel(activite.type_action) }}
                    </span>
                  </div>
                  
                  <p class="text-sm text-gray-600 mb-2">
                    {{ activite.description }}
                  </p>
                  
                  <div class="flex items-center space-x-4 text-xs text-gray-500">
                    <span>
                      <i class="fas fa-user me-1"></i>
                      {{ activite.utilisateur }}
                    </span>
                    <span>
                      <i class="fas fa-clock me-1"></i>
                      {{ formatDate(activite.date_action) }}
                    </span>
                    <span v-if="activite.ip_address">
                      <i class="fas fa-globe me-1"></i>
                      {{ activite.ip_address }}
                    </span>
                  </div>
                </div>
              </div>

              <!-- Actions -->
              <div class="flex-shrink-0 flex items-center space-x-2">
                <button
                  v-if="activite.peut_annuler"
                  @click="annulerAction(activite)"
                  class="text-red-600 hover:text-red-800 text-sm"
                  title="Annuler cette action"
                >
                  <i class="fas fa-undo"></i>
                </button>
                <button
                  @click="voirDetails(activite)"
                  class="text-blue-600 hover:text-blue-800 text-sm"
                  title="Voir les détails"
                >
                  <i class="fas fa-eye"></i>
                </button>
              </div>
            </div>

            <!-- Détails supplémentaires si critique -->
            <div v-if="activite.critique" class="mt-3 p-3 bg-red-50 rounded-lg border border-red-200">
              <div class="flex items-center">
                <i class="fas fa-exclamation-triangle text-red-500 me-2"></i>
                <span class="text-sm font-medium text-red-800">Action critique</span>
              </div>
              <p class="text-sm text-red-700 mt-1">{{ activite.details_critique }}</p>
            </div>
          </div>
        </div>

        <!-- Pagination -->
        <div v-if="paginationInfo.totalPages > 1" class="px-6 py-4 border-t border-gray-200">
          <div class="flex items-center justify-between">
            <div class="text-sm text-gray-700">
              Affichage de {{ ((paginationInfo.page - 1) * paginationInfo.parPage) + 1 }} à 
              {{ Math.min(paginationInfo.page * paginationInfo.parPage, paginationInfo.total) }} 
              sur {{ paginationInfo.total }} résultats
            </div>
            
            <div class="flex space-x-1">
              <button
                @click="changerPage(paginationInfo.page - 1)"
                :disabled="paginationInfo.page === 1"
                class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-l-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                Précédent
              </button>
              
              <button
                v-for="page in getVisiblePages()"
                :key="page"
                @click="changerPage(page)"
                :class="[
                  'px-3 py-2 text-sm font-medium border border-gray-300 hover:bg-gray-50',
                  page === paginationInfo.page 
                    ? 'bg-blue-50 text-blue-600 border-blue-500' 
                    : 'bg-white text-gray-500'
                ]"
              >
                {{ page }}
              </button>
              
              <button
                @click="changerPage(paginationInfo.page + 1)"
                :disabled="paginationInfo.page === paginationInfo.totalPages"
                class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-r-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                Suivant
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useNotificationStore } from '@/stores/notifications'
import { statistiquesAPI, handleApiError } from '@/services/api'

const router = useRouter()
const authStore = useAuthStore()
const notificationStore = useNotificationStore()

// État réactif
const enCoursChargement = ref(false)

// Statistiques simulées
const statistiques = ref({
  actionsAujourdhui: 0,
  utilisateursActifs: 0,
  actionsCritiques: 0,
  actionsAnnulees: 0
})

// Filtres
const filtres = ref({
  type_action: '',
  utilisateur: '',
  date_debut: '',
  date_fin: ''
})

// Journal d'activité (à implémenter)
const journalActivite = ref([])
const paginationInfo = ref({
  page: 1,
  parPage: 20,
  total: 0,
  totalPages: 0
})

// Méthodes
const appliquerFiltres = async () => {
  enCoursChargement.value = true
  
  try {
    // TODO: Remplacer par appel API réel
    await new Promise(resolve => setTimeout(resolve, 1000))
    
    // Simulation de filtrage
    console.log('Filtres appliqués:', filtres.value)
    
    notificationStore.ajouterNotification({
      type: 'success',
      message: 'Filtres appliqués avec succès'
    })
    
    // TODO: Charger les données filtrées
    chargerJournalActivite()
    
  } catch (error) {
    console.error('Erreur lors de l\'application des filtres:', error)
    notificationStore.ajouterNotification({
      type: 'error',
      message: 'Erreur lors de l\'application des filtres'
    })
  } finally {
    enCoursChargement.value = false
  }
}

const reinitialiserFiltres = () => {
  filtres.value = {
    type_action: '',
    utilisateur: '',
    date_debut: '',
    date_fin: ''
  }
  
  // Recharger toutes les données
  chargerJournalActivite()
  
  notificationStore.ajouterNotification({
    type: 'info',
    message: 'Filtres réinitialisés'
  })
}

const chargerJournalActivite = async () => {
  enCoursChargement.value = true
  
  try {
    // TODO: Remplacer par appel API réel
    await new Promise(resolve => setTimeout(resolve, 800))
    
    // Données simulées pour le journal
    const activitesSimulees = [
      {
        id: 1,
        type_action: 'suspension',
        titre: 'Suspension du compte de Jean Dupont',
        description: 'Compte suspendu pour violation des règles de la plateforme (3 avertissements atteints)',
        utilisateur: 'Admin Municipal',
        date_action: '2024-01-15T14:30:00',
        ip_address: '192.168.1.100',
        peut_annuler: true,
        critique: true,
        details_critique: 'Suspension automatique après 3 avertissements pour commentaires inappropriés'
      }
    ]
    
    // Appliquer les filtres (simulation)
    let activitesFiltrees = [...activitesSimulees]
    
    if (filtres.value.type_action) {
      activitesFiltrees = activitesFiltrees.filter(a => a.type_action === filtres.value.type_action)
    }
    
    if (filtres.value.utilisateur) {
      activitesFiltrees = activitesFiltrees.filter(a => 
        a.utilisateur.toLowerCase().includes(filtres.value.utilisateur.toLowerCase())
      )
    }
    
    if (filtres.value.date_debut) {
      const dateDebut = new Date(filtres.value.date_debut)
      activitesFiltrees = activitesFiltrees.filter(a => new Date(a.date_action) >= dateDebut)
    }
    
    if (filtres.value.date_fin) {
      const dateFin = new Date(filtres.value.date_fin)
      dateFin.setHours(23, 59, 59, 999) // Fin de journée
      activitesFiltrees = activitesFiltrees.filter(a => new Date(a.date_action) <= dateFin)
    }
    
    // Pagination
    const total = activitesFiltrees.length
    const totalPages = Math.ceil(total / paginationInfo.value.parPage)
    const debut = (paginationInfo.value.page - 1) * paginationInfo.value.parPage
    const fin = debut + paginationInfo.value.parPage
    
    journalActivite.value = activitesFiltrees.slice(debut, fin)
    paginationInfo.value.total = total
    paginationInfo.value.totalPages = totalPages
    
    console.log('Journal d\'activité chargé:', journalActivite.value.length, 'activités')
    
  } catch (error) {
    console.error('Erreur lors du chargement du journal:', error)
    
    // Fallback vers des données simulées
    console.log('Utilisation des données simulées en fallback')
    let donneesSimulees = [
      {
        id: 1,
        utilisateur: 'Marie Kouassi',
        role_utilisateur: 'citoyen',
        type_action: 'inscription',
        titre: 'Inscription nouveau compte',
        description: 'Création de compte citoyen avec documents justificatifs',
        details: 'CNI: CI123456789, Facture électricité fournie',
        date_action: '2024-01-18T15:30:00Z',
        ip_address: '192.168.1.100',
        peut_annuler: false
      },
      {
        id: 2,
        utilisateur: 'Agent Municipal',
        role_utilisateur: 'municipalite',
        type_action: 'validation_compte',
        titre: 'Validation compte citoyen',
        description: 'Validation du compte de Marie Kouassi',
        details: 'Documents vérifiés et approuvés',
        date_action: '2024-01-18T14:45:00Z',
        ip_address: '192.168.1.50',
        peut_annuler: true
      },
      {
        id: 3,
        utilisateur: 'Jean Diabaté',
        role_utilisateur: 'citoyen',
        type_action: 'vote',
        titre: 'Vote pour projet',
        description: 'Vote pour "Rénovation terrain de sport"',
        details: 'Montant voté: 2,500,000 FCFA',
        date_action: '2024-01-18T13:20:00Z',
        ip_address: '192.168.1.120',
        peut_annuler: false
      },
      {
        id: 4,
        utilisateur: 'Administrateur Système',
        role_utilisateur: 'administrateur',
        type_action: 'suspension',
        titre: 'Suspension utilisateur',
        description: 'Suspension de Pierre Durand pour 3 avertissements',
        details: 'Motif: Commentaires inappropriés répétés',
        date_action: '2024-01-18T12:10:00Z',
        ip_address: '192.168.1.10',
        peut_annuler: true
      },
      {
        id: 5,
        utilisateur: 'Sophie Bernard',
        role_utilisateur: 'citoyen',
        type_action: 'commentaire',
        titre: 'Nouveau commentaire',
        description: 'Commentaire sur "Centre de santé communautaire"',
        details: 'Commentaire positif approuvé automatiquement',
        date_action: '2024-01-18T11:30:00Z',
        ip_address: '192.168.1.130',
        peut_annuler: false
      }
    ]
    
    // Appliquer les filtres
    if (filtres.value.type_action && filtres.value.type_action !== 'tous') {
      donneesSimulees = donneesSimulees.filter(item => 
        item.type_action === filtres.value.type_action
      )
    }
    
    if (filtres.value.utilisateur) {
      donneesSimulees = donneesSimulees.filter(item =>
        item.utilisateur.toLowerCase().includes(filtres.value.utilisateur.toLowerCase())
      )
    }
    
    // Simulation de la pagination
    const total = donneesSimulees.length
    const debut = (paginationInfo.value.page - 1) * paginationInfo.value.parPage
    const fin = debut + paginationInfo.value.parPage
    
    journalActivite.value = donneesSimulees.slice(debut, fin)
    
    paginationInfo.value.total = total
    paginationInfo.value.totalPages = Math.ceil(total / paginationInfo.value.parPage)
    
    notificationStore.ajouterNotification({
      type: 'warning',
      message: 'Connexion au serveur impossible. Données simulées affichées.'
    })
    
  } finally {
    enCoursChargement.value = false
  }
}

// Méthodes utilitaires pour l'affichage
const getActionIcon = (typeAction) => {
  const icons = {
    inscription: 'fas fa-user-plus',
    validation_compte: 'fas fa-user-check',
    validation_projet: 'fas fa-project-diagram',
    suspension: 'fas fa-user-lock',
    avertissement: 'fas fa-exclamation-triangle',
    commentaire: 'fas fa-comment',
    vote: 'fas fa-vote-yea',
    admin: 'fas fa-cog'
  }
  return icons[typeAction] || 'fas fa-circle'
}

const getActionIconClass = (typeAction) => {
  const classes = {
    inscription: 'bg-green-100 text-green-600',
    validation_compte: 'bg-blue-100 text-blue-600',
    validation_projet: 'bg-purple-100 text-purple-600',
    suspension: 'bg-red-100 text-red-600',
    avertissement: 'bg-yellow-100 text-yellow-600',
    commentaire: 'bg-gray-100 text-gray-600',
    vote: 'bg-indigo-100 text-indigo-600',
    admin: 'bg-orange-100 text-orange-600'
  }
  return classes[typeAction] || 'bg-gray-100 text-gray-600'
}

const getActionBadgeClass = (typeAction) => {
  const classes = {
    inscription: 'bg-green-100 text-green-800',
    validation_compte: 'bg-blue-100 text-blue-800',
    validation_projet: 'bg-purple-100 text-purple-800',
    suspension: 'bg-red-100 text-red-800',
    avertissement: 'bg-yellow-100 text-yellow-800',
    commentaire: 'bg-gray-100 text-gray-800',
    vote: 'bg-indigo-100 text-indigo-800',
    admin: 'bg-orange-100 text-orange-800'
  }
  return classes[typeAction] || 'bg-gray-100 text-gray-800'
}

const getActionLabel = (typeAction) => {
  const labels = {
    inscription: 'Inscription',
    validation_compte: 'Validation',
    validation_projet: 'Projet',
    suspension: 'Suspension',
    avertissement: 'Avertissement',
    commentaire: 'Commentaire',
    vote: 'Vote',
    admin: 'Administration'
  }
  return labels[typeAction] || 'Autre'
}

const formatDate = (dateString) => {
  const date = new Date(dateString)
  return date.toLocaleString('fr-FR', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

// Gestion de la pagination
const changerPage = (nouvellePage) => {
  if (nouvellePage >= 1 && nouvellePage <= paginationInfo.value.totalPages) {
    paginationInfo.value.page = nouvellePage
    chargerJournalActivite()
  }
}

const getVisiblePages = () => {
  const pages = []
  const current = paginationInfo.value.page
  const total = paginationInfo.value.totalPages
  
  // Afficher au maximum 5 pages
  let start = Math.max(1, current - 2)
  let end = Math.min(total, start + 4)
  
  // Ajuster le début si on est proche de la fin
  if (end - start < 4) {
    start = Math.max(1, end - 4)
  }
  
  for (let i = start; i <= end; i++) {
    pages.push(i)
  }
  
  return pages
}

// Actions sur les activités
const annulerAction = async (activite) => {
  const confirmation = confirm(
    `Êtes-vous sûr de vouloir annuler cette action ?\n\n` +
    `Action: ${activite.titre}\n` +
    `Utilisateur: ${activite.utilisateur}\n` +
    `Date: ${formatDate(activite.date_action)}\n\n` +
    `Cette action ne peut pas être annulée.`
  )
  
  if (!confirmation) return
  
  enCoursChargement.value = true
  
  try {
    // TODO: Remplacer par appel API réel
    await new Promise(resolve => setTimeout(resolve, 1500))
    
    notificationStore.ajouterNotification({
      type: 'success',
      message: `Action "${activite.titre}" annulée avec succès`
    })
    
    // Recharger les données
    chargerJournalActivite()
    
    // Mettre à jour les statistiques
    statistiques.value.actionsAnnulees++
    
  } catch (error) {
    console.error('Erreur lors de l\'annulation:', error)
    notificationStore.ajouterNotification({
      type: 'error',
      message: 'Erreur lors de l\'annulation de l\'action'
    })
  } finally {
    enCoursChargement.value = false
  }
}

const voirDetails = (activite) => {
  // TODO: Ouvrir une modal avec les détails complets
  alert(`Détails de l'activité:\n\n${JSON.stringify(activite, null, 2)}`)
}

// Chargement initial
onMounted(() => {
  // Données simulées pour les statistiques
  statistiques.value.actionsAujourdhui = 47
  statistiques.value.utilisateursActifs = 23
  statistiques.value.actionsCritiques = 3
  statistiques.value.actionsAnnulees = 2
  
  // Charger le journal initial
  chargerJournalActivite()
})
</script>

<style scoped>
.activity-log-view {
  min-height: calc(100vh - 60px);
  background-color: #f8fafc;
}
</style>
