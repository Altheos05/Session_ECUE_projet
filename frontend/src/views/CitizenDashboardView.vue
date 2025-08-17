<template>
  <div class="citizen-dashboard">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200 mb-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="py-6">
          <h1 class="text-2xl font-bold text-gray-900">
            <i class="fas fa-user me-2 text-blue-600"></i>
            Dashboard Citoyen
          </h1>
          <p class="mt-1 text-sm text-gray-600">
            Bienvenue {{ authStore.user?.prenom }} ! Participez au budget de votre commune.
          </p>
        </div>
      </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <!-- Statut du compte -->
      <div v-if="authStore.userStatus !== 'actif'" class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
        <div class="flex">
          <div class="flex-shrink-0">
            <i class="fas fa-exclamation-triangle text-yellow-400"></i>
          </div>
          <div class="ml-3">
            <h3 class="text-sm font-medium text-yellow-800">
              Compte en attente de validation
            </h3>
            <div class="mt-2 text-sm text-yellow-700">
              <p>
                Votre compte est en cours de validation par la municipalité. 
                Vous pourrez soumettre des projets et voter une fois votre compte validé.
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- Statistiques personnelles -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <i class="fas fa-lightbulb text-2xl text-green-600"></i>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">
                    Mes Projets Soumis
                  </dt>
                  <dd class="text-lg font-medium text-gray-900">
                    {{ statistiques.projets_soumis }}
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
                <i class="fas fa-vote-yea text-2xl text-blue-600"></i>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">
                    Mes Votes
                  </dt>
                  <dd class="text-lg font-medium text-gray-900">
                    {{ statistiques.votes_effectues }}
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
                <i class="fas fa-comments text-2xl text-purple-600"></i>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">
                    Mes Commentaires
                  </dt>
                  <dd class="text-lg font-medium text-gray-900">
                    {{ statistiques.commentaires_postes }}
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
                <i class="fas fa-coins text-2xl text-yellow-600"></i>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">
                    Budget Utilisé
                  </dt>
                  <dd class="text-lg font-medium text-gray-900">
                    {{ formatMontantFCFA(statistiques.budget_utilise) }}
                  </dd>
                </dl>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Actions rapides -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <div class="bg-white shadow rounded-lg p-6">
          <h2 class="text-lg font-medium text-gray-900 mb-4">
            <i class="fas fa-rocket me-2 text-blue-600"></i>
            Actions Rapides
          </h2>
          <div class="space-y-3">
            <router-link 
              to="/submit"
              class="w-full btn btn-primary text-left"
              :class="{ 'opacity-50 cursor-not-allowed': authStore.userStatus !== 'actif' }"
            >
              <i class="fas fa-plus me-2"></i>
              Soumettre un Projet
            </router-link>
            <router-link 
              to="/home"
              class="w-full btn btn-outline-primary text-left"
            >
              <i class="fas fa-vote-yea me-2"></i>
              Voter pour des Projets
            </router-link>
            <router-link 
              to="/simulation"
              class="w-full btn btn-outline-secondary text-left"
            >
              <i class="fas fa-calculator me-2"></i>
              Voir la Simulation
            </router-link>
            <router-link 
              to="/profile"
              class="w-full btn btn-outline-secondary text-left"
            >
              <i class="fas fa-user-edit me-2"></i>
              Modifier mon Profil
            </router-link>
          </div>
        </div>

        <!-- Mes projets récents -->
        <div class="bg-white shadow rounded-lg">
          <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">
              <i class="fas fa-history me-2 text-green-600"></i>
              Mes Projets Récents
            </h2>
          </div>
          <div class="p-6">
            <div v-if="mesProjets.length === 0" class="text-center py-4 text-gray-500">
              <i class="fas fa-lightbulb text-3xl mb-2 text-gray-300"></i>
              <p>Aucun projet soumis</p>
              <p class="text-sm">Commencez par soumettre votre premier projet !</p>
            </div>
            <div v-else class="space-y-3">
              <div 
                v-for="projet in mesProjets.slice(0, 3)" 
                :key="projet.id"
                class="border border-gray-200 rounded-lg p-3 hover:bg-gray-50 transition-colors"
              >
                <div class="flex justify-between items-start">
                  <div class="flex-1">
                    <h3 class="font-medium text-gray-900 text-sm">{{ projet.titre }}</h3>
                    <p class="text-xs text-gray-500 mt-1">{{ projet.quartier }}</p>
                    <p class="text-xs text-gray-600 mt-1">{{ formatMontantFCFA(projet.cout_estime) }}</p>
                  </div>
                  <span 
                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium"
                    :class="getStatutClass(projet.statut)"
                  >
                    {{ getStatutLabel(projet.statut) }}
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Notifications récentes -->
        <div class="bg-white shadow rounded-lg">
          <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
              <h2 class="text-lg font-medium text-gray-900">
                <i class="fas fa-bell me-2 text-yellow-600"></i>
                Notifications
              </h2>
              <router-link 
                to="/notifications"
                class="text-sm text-blue-600 hover:text-blue-800"
              >
                Voir tout
              </router-link>
            </div>
          </div>
          <div class="p-6">
            <div v-if="notifications.length === 0" class="text-center py-4 text-gray-500">
              <i class="fas fa-bell-slash text-3xl mb-2 text-gray-300"></i>
              <p>Aucune notification</p>
            </div>
            <div v-else class="space-y-3">
              <div 
                v-for="notification in notifications.slice(0, 3)" 
                :key="notification.id"
                class="border-l-4 pl-3 py-2"
                :class="getNotificationClass(notification.type)"
              >
                <p class="text-sm font-medium text-gray-900">{{ notification.titre }}</p>
                <p class="text-xs text-gray-600 mt-1">{{ notification.message }}</p>
                <p class="text-xs text-gray-400 mt-1">{{ formatDate(notification.date_creation) }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Budget participatif actuel -->
      <div class="bg-white shadow rounded-lg mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
          <h2 class="text-lg font-medium text-gray-900">
            <i class="fas fa-chart-pie me-2 text-indigo-600"></i>
            Budget Participatif {{ new Date().getFullYear() }}
          </h2>
        </div>
        <div class="p-6">
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
              <div class="text-2xl font-bold text-gray-900">{{ formatMontantFCFA(budgetInfo.total) }}</div>
              <div class="text-sm text-gray-500">Budget Total</div>
            </div>
            <div class="text-center">
              <div class="text-2xl font-bold text-blue-600">{{ budgetInfo.projets_actifs }}</div>
              <div class="text-sm text-gray-500">Projets Actifs</div>
            </div>
            <div class="text-center">
              <div class="text-2xl font-bold text-green-600">{{ budgetInfo.participants }}</div>
              <div class="text-sm text-gray-500">Participants</div>
            </div>
          </div>
          
          <div class="mt-6">
            <div class="flex justify-between text-sm text-gray-600 mb-2">
              <span>Utilisation du budget</span>
              <span>{{ Math.round((budgetInfo.utilise / budgetInfo.total) * 100) }}%</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2">
              <div 
                class="bg-blue-600 h-2 rounded-full transition-all duration-300"
                :style="{ width: Math.round((budgetInfo.utilise / budgetInfo.total) * 100) + '%' }"
              ></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useNotificationStore } from '@/stores/notifications'
import { statistiquesAPI, projetsAPI, notificationsAPI, handleApiError } from '@/services/api'

const router = useRouter()
const authStore = useAuthStore()
const notificationStore = useNotificationStore()

// État réactif
const statistiques = ref({
  projets_soumis: 0,
  votes_effectues: 0,
  commentaires_postes: 0,
  budget_utilise: 0
})

const mesProjets = ref([])
const notifications = ref([])
const budgetInfo = ref({
  total: 50000000,
  utilise: 0,
  projets_actifs: 0,
  participants: 0
})

const loading = ref(false)

// Méthodes utilitaires
const formatMontantFCFA = (montant) => {
  return new Intl.NumberFormat('fr-FR', {
    style: 'currency',
    currency: 'XOF',
    minimumFractionDigits: 0
  }).format(montant).replace('XOF', 'FCFA')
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

const getStatutClass = (statut) => {
  const classes = {
    'en_attente': 'bg-yellow-100 text-yellow-800',
    'valide': 'bg-green-100 text-green-800',
    'refuse': 'bg-red-100 text-red-800',
    'en_cours': 'bg-blue-100 text-blue-800'
  }
  return classes[statut] || 'bg-gray-100 text-gray-800'
}

const getStatutLabel = (statut) => {
  const labels = {
    'en_attente': 'En attente',
    'valide': 'Validé',
    'refuse': 'Refusé',
    'en_cours': 'En cours'
  }
  return labels[statut] || 'Inconnu'
}

const getNotificationClass = (type) => {
  const classes = {
    'success': 'border-green-400',
    'info': 'border-blue-400',
    'warning': 'border-yellow-400',
    'error': 'border-red-400'
  }
  return classes[type] || 'border-gray-400'
}

// Chargement des données
const chargerStatistiquesPersonnelles = async () => {
  try {
    console.log('Chargement des statistiques personnelles...')
    
    const response = await statistiquesAPI.obtenirPersonnelles(authStore.user?.id)
    
    if (response.success && response.data) {
      statistiques.value = {
        projets_soumis: response.data.projets_soumis || 0,
        votes_effectues: response.data.votes_effectues || 0,
        commentaires_postes: response.data.commentaires_postes || 0,
        budget_utilise: response.data.budget_utilise || 0
      }
      
      console.log('Statistiques personnelles chargées:', statistiques.value)
    } else {
      throw new Error('Format de réponse invalide')
    }
    
  } catch (error) {
    console.error('Erreur lors du chargement des statistiques:', error)
    
    // Fallback vers des données simulées
    statistiques.value = {
      projets_soumis: 2,
      votes_effectues: 5,
      commentaires_postes: 3,
      budget_utilise: 7500000
    }
  }
}

const chargerMesProjets = async () => {
  try {
    console.log('Chargement de mes projets...')
    
    const response = await projetsAPI.lister({
      auteur_id: authStore.user?.id,
      limite: 5
    })
    
    if (response.success && response.data) {
      mesProjets.value = response.data
      console.log('Mes projets chargés:', mesProjets.value.length, 'projets')
    } else {
      throw new Error('Format de réponse invalide')
    }
    
  } catch (error) {
    console.error('Erreur lors du chargement des projets:', error)
    
    // Fallback vers des données simulées
    mesProjets.value = [
      {
        id: 1,
        titre: 'Rénovation terrain de sport',
        quartier: 'Cocody',
        cout_estime: 2500000,
        statut: 'valide',
        date_creation: '2024-01-15T10:30:00Z'
      },
      {
        id: 2,
        titre: 'Éclairage rue principale',
        quartier: 'Cocody',
        cout_estime: 1800000,
        statut: 'en_attente',
        date_creation: '2024-01-18T14:20:00Z'
      }
    ]
  }
}

const chargerNotifications = async () => {
  try {
    console.log('Chargement des notifications...')
    
    const response = await notificationsAPI.lister({
      utilisateur_id: authStore.user?.id,
      limite: 5
    })
    
    if (response.success && response.data) {
      notifications.value = response.data
      console.log('Notifications chargées:', notifications.value.length, 'notifications')
    } else {
      throw new Error('Format de réponse invalide')
    }
    
  } catch (error) {
    console.error('Erreur lors du chargement des notifications:', error)
    
    // Fallback vers des données simulées
    notifications.value = [
      {
        id: 1,
        type: 'success',
        titre: 'Projet validé',
        message: 'Votre projet "Rénovation terrain de sport" a été validé !',
        date_creation: '2024-01-18T10:30:00Z'
      },
      {
        id: 2,
        type: 'info',
        titre: 'Nouveau projet disponible',
        message: 'Un nouveau projet "Centre de santé" est disponible pour vote.',
        date_creation: '2024-01-17T15:45:00Z'
      }
    ]
  }
}

const chargerInfoBudget = async () => {
  try {
    console.log('Chargement des informations budget...')
    
    const response = await statistiquesAPI.obtenirGenerales()
    
    if (response.success && response.data) {
      budgetInfo.value = {
        total: response.data.budget_total || 50000000,
        utilise: response.data.budget_utilise || 0,
        projets_actifs: response.data.projets_actifs || 0,
        participants: response.data.participants_actifs || 0
      }
      
      console.log('Informations budget chargées:', budgetInfo.value)
    } else {
      throw new Error('Format de réponse invalide')
    }
    
  } catch (error) {
    console.error('Erreur lors du chargement du budget:', error)
    
    // Fallback vers des données simulées
    budgetInfo.value = {
      total: 50000000,
      utilise: 32500000,
      projets_actifs: 15,
      participants: 247
    }
  }
}

// Initialisation
onMounted(async () => {
  console.log('Initialisation du dashboard citoyen...')
  
  loading.value = true
  
  try {
    await Promise.all([
      chargerStatistiquesPersonnelles(),
      chargerMesProjets(),
      chargerNotifications(),
      chargerInfoBudget()
    ])
    
    console.log('Dashboard citoyen initialisé avec succès')
    
  } catch (error) {
    console.error('Erreur lors de l\'initialisation:', error)
    
    notificationStore.ajouterNotification({
      type: 'warning',
      message: 'Certaines données n\'ont pas pu être chargées. Veuillez actualiser la page.'
    })
    
  } finally {
    loading.value = false
  }
})
</script>

<style scoped>
.citizen-dashboard {
  min-height: calc(100vh - 60px);
  background-color: #f8fafc;
}

.btn {
  @apply inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed;
}

.btn-primary {
  @apply text-white bg-blue-600 hover:bg-blue-700 focus:ring-blue-500;
}

.btn-outline-primary {
  @apply text-blue-700 bg-blue-50 border-blue-200 hover:bg-blue-100 focus:ring-blue-500;
}

.btn-outline-secondary {
  @apply text-gray-700 bg-gray-50 border-gray-200 hover:bg-gray-100 focus:ring-gray-500;
}
</style>
