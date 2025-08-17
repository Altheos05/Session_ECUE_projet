<template>
  <div class="min-h-screen bg-gradient-to-br from-orange-50 to-vert-50">
    <!-- Header simplifié -->
    <header class="bg-white shadow-sm border-b">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center py-4">
          <div class="flex items-center">
            <div class="w-8 h-8 bg-gradient-to-r from-orange-ci to-vert-ci rounded-lg mr-3"></div>
            <h1 class="text-xl font-semibold text-gray-900">Budget Participatif Municipal</h1>
          </div>
          <button 
            @click="deconnexion"
            class="text-gray-500 hover:text-gray-700 transition-colors duration-200"
          >
            <ArrowRightOnRectangleIcon class="w-6 h-6" />
          </button>
        </div>
      </div>
    </header>

    <!-- Contenu principal -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <!-- Message de statut -->
      <div class="text-center mb-12">
        <div class="w-24 h-24 bg-gradient-to-r from-orange-ci to-vert-ci rounded-full flex items-center justify-center mx-auto mb-6">
          <ClockIcon class="w-12 h-12 text-white" />
        </div>
        <h1 class="text-3xl font-bold text-gray-900 mb-4">Compte en cours de validation</h1>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">
          Votre compte a été créé avec succès ! Nos services municipaux examinent actuellement vos documents justificatifs. 
          Vous recevrez une notification dès que votre compte sera validé et que vous pourrez accéder à toutes les fonctionnalités.
        </p>
      </div>

      <!-- Informations sur le processus -->
      <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 mb-6">Processus de validation</h2>
        <div class="space-y-4">
          <div class="flex items-start">
            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-4 mt-1">
              <CheckIcon class="w-5 h-5 text-green-600" />
            </div>
            <div>
              <h3 class="font-medium text-gray-900">1. Inscription complétée</h3>
              <p class="text-gray-600">Vos informations et documents ont été soumis avec succès.</p>
            </div>
          </div>
          
          <div class="flex items-start">
            <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center mr-4 mt-1">
              <ClockIcon class="w-5 h-5 text-orange-600" />
            </div>
            <div>
              <h3 class="font-medium text-gray-900">2. Vérification en cours</h3>
              <p class="text-gray-600">Nos services vérifient vos documents justificatifs (CNI et facture d'électricité).</p>
            </div>
          </div>
          
          <div class="flex items-start">
            <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center mr-4 mt-1">
              <span class="text-gray-400 font-semibold">3</span>
            </div>
            <div>
              <h3 class="font-medium text-gray-400">3. Validation finale</h3>
              <p class="text-gray-400">Vous recevrez une notification et pourrez accéder à toutes les fonctionnalités.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Accès limité aux notifications -->
      <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
        <div class="flex items-center justify-between mb-6">
          <h2 class="text-2xl font-semibold text-gray-900">Centre de notifications</h2>
          <span class="bg-orange-100 text-orange-800 text-sm font-medium px-3 py-1 rounded-full">
            {{ notifications.length }} notification{{ notifications.length > 1 ? 's' : '' }}
          </span>
        </div>
        
        <div v-if="notifications.length === 0" class="text-center py-8">
          <BellIcon class="w-12 h-12 text-gray-300 mx-auto mb-4" />
          <p class="text-gray-500">Aucune notification pour le moment</p>
        </div>
        
        <div v-else class="space-y-4">
          <div 
            v-for="notification in notifications" 
            :key="notification.id"
            class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors duration-200"
          >
            <div class="flex items-start">
              <div class="flex-shrink-0">
                <div 
                  class="w-8 h-8 rounded-full flex items-center justify-center"
                  :class="{
                    'bg-blue-100': notification.type === 'info',
                    'bg-green-100': notification.type === 'success',
                    'bg-yellow-100': notification.type === 'warning',
                    'bg-red-100': notification.type === 'error'
                  }"
                >
                  <component 
                    :is="getNotificationIcon(notification.type)" 
                    class="w-5 h-5"
                    :class="{
                      'text-blue-600': notification.type === 'info',
                      'text-green-600': notification.type === 'success',
                      'text-yellow-600': notification.type === 'warning',
                      'text-red-600': notification.type === 'error'
                    }"
                  />
                </div>
              </div>
              <div class="ml-4 flex-1">
                <h4 class="font-medium text-gray-900">{{ notification.titre }}</h4>
                <p class="text-gray-600 mt-1">{{ notification.message }}</p>
                <p class="text-sm text-gray-400 mt-2">{{ formatDate(notification.date_creation) }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Informations de contact -->
      <div class="bg-gradient-to-r from-orange-ci to-vert-ci rounded-xl p-8 text-white text-center">
        <h2 class="text-2xl font-semibold mb-4">Besoin d'aide ?</h2>
        <p class="mb-6">
          Si vous avez des questions sur le processus de validation ou si vous rencontrez des difficultés, 
          n'hésitez pas à contacter nos services.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
          <a 
            href="tel:+2252722334455" 
            class="bg-white bg-opacity-20 hover:bg-opacity-30 px-6 py-3 rounded-lg font-medium transition-all duration-200 flex items-center justify-center"
          >
            <PhoneIcon class="w-5 h-5 mr-2" />
            +225 27 22 33 44 55
          </a>
          <a 
            href="mailto:support@budget-participatif-abidjan.ci" 
            class="bg-white bg-opacity-20 hover:bg-opacity-30 px-6 py-3 rounded-lg font-medium transition-all duration-200 flex items-center justify-center"
          >
            <EnvelopeIcon class="w-5 h-5 mr-2" />
            Support technique
          </a>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { notificationsAPI } from '@/services/api'
import {
  ClockIcon,
  CheckIcon,
  BellIcon,
  ArrowRightOnRectangleIcon,
  PhoneIcon,
  EnvelopeIcon,
  InformationCircleIcon,
  CheckCircleIcon,
  ExclamationTriangleIcon,
  XCircleIcon
} from '@heroicons/vue/24/outline'

const router = useRouter()
const authStore = useAuthStore()

// État réactif
const notifications = ref([])
const chargement = ref(true)

// Icônes pour les notifications
const getNotificationIcon = (type) => {
  const icons = {
    info: InformationCircleIcon,
    success: CheckCircleIcon,
    warning: ExclamationTriangleIcon,
    error: XCircleIcon
  }
  return icons[type] || InformationCircleIcon
}

// Formatage des dates
const formatDate = (dateString) => {
  const date = new Date(dateString)
  return date.toLocaleDateString('fr-FR', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

// Déconnexion
const deconnexion = async () => {
  await authStore.logout()
  router.push('/')
}

// Charger les notifications
const chargerNotifications = async () => {
  try {
    chargement.value = true
    const response = await notificationsAPI.lister(authStore.user.id)
    if (response.success) {
      notifications.value = response.data || []
    }
  } catch (error) {
    console.warn('Erreur lors du chargement des notifications:', error)
    // Notification par défaut pour les comptes en attente
    notifications.value = [
      {
        id: 1,
        type: 'info',
        titre: 'Compte créé avec succès',
        message: 'Votre compte a été créé. Vos documents sont en cours de vérification par nos services.',
        date_creation: new Date().toISOString()
      }
    ]
  } finally {
    chargement.value = false
  }
}

// Montage du composant
onMounted(() => {
  // Vérifier que l'utilisateur est bien en attente de validation
  if (authStore.user?.statut !== 'en_attente') {
    router.push('/dashboard')
    return
  }
  
  chargerNotifications()
  
  // Actualiser les notifications toutes les 30 secondes
  const interval = setInterval(chargerNotifications, 30000)
  
  // Nettoyer l'intervalle lors de la destruction du composant
  onUnmounted(() => {
    clearInterval(interval)
  })
})
</script>

<style scoped>
/* Animations pour les notifications */
.notification-enter-active,
.notification-leave-active {
  transition: all 0.3s ease;
}

.notification-enter-from,
.notification-leave-to {
  opacity: 0;
  transform: translateY(-10px);
}

/* Styles pour les gradients */
.bg-gradient-to-br {
  background: linear-gradient(to bottom right, var(--tw-gradient-stops));
}

.from-orange-50 {
  --tw-gradient-from: #fff7ed;
  --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to, rgba(255, 247, 237, 0));
}

.to-vert-50 {
  --tw-gradient-to: #f0fdf4;
}

/* Animation de pulsation pour l'icône d'attente */
.pulse-animation {
  animation: pulse 2s infinite;
}

@keyframes pulse {
  0%, 100% {
    opacity: 1;
  }
  50% {
    opacity: 0.5;
  }
}
</style>
