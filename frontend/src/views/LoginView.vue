<template>
  <div class="login-view min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
      <!-- Header -->
      <div class="text-center">
        <div class="mx-auto h-16 w-16 bg-blue-600 rounded-full flex items-center justify-center mb-4">
          <i class="fas fa-university text-2xl text-white"></i>
        </div>
        <h2 class="text-3xl font-bold text-gray-900 mb-2">
          Budget Participatif
        </h2>
        <p class="text-sm text-gray-600">
          Connectez-vous à votre espace municipal
        </p>
      </div>

      <!-- Formulaire de connexion -->
      <div class="bg-white shadow-xl rounded-lg p-8">
        <form @submit.prevent="handleLogin" class="space-y-6">
          <!-- Sélection du rôle -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Type de compte
            </label>
            <select 
              v-model="loginForm.role" 
              class="form-control"
              required
            >
              <option value="">Sélectionnez votre rôle</option>
              <option value="citoyen">Citoyen</option>
              <option value="municipalite">Agent Municipal</option>
              <option value="administrateur">Administrateur</option>
            </select>
          </div>

          <!-- Email -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Adresse email
            </label>
            <input
              v-model="loginForm.email"
              type="email"
              required
              class="form-control"
              placeholder="votre.email@exemple.ci"
            >
          </div>

          <!-- Mot de passe -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Mot de passe
            </label>
            <div class="relative">
              <input
                v-model="loginForm.password"
                :type="showPassword ? 'text' : 'password'"
                required
                class="form-control pr-10"
                placeholder="••••••••"
              >
              <button
                type="button"
                @click="showPassword = !showPassword"
                class="absolute inset-y-0 right-0 pr-3 flex items-center"
              >
                <i :class="showPassword ? 'fas fa-eye-slash' : 'fas fa-eye'" class="text-gray-400"></i>
              </button>
            </div>
          </div>

          <!-- Se souvenir de moi -->
          <div class="flex items-center justify-between">
            <div class="flex items-center">
              <input
                v-model="loginForm.rememberMe"
                id="remember-me"
                type="checkbox"
                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
              >
              <label for="remember-me" class="ml-2 block text-sm text-gray-700">
                Se souvenir de moi
              </label>
            </div>
            <div class="text-sm">
              <a href="#" class="font-medium text-blue-600 hover:text-blue-500">
                Mot de passe oublié ?
              </a>
            </div>
          </div>

          <!-- Liens d'aide et inscription -->
          <div class="text-center space-y-3">
            <p class="text-sm text-gray-600">
              Pas encore de compte ? 
              <router-link to="/register" class="font-medium text-green-600 hover:text-green-500">
                Inscrivez-vous en tant que citoyen
              </router-link>
            </p>
            <p class="text-sm text-gray-600">
              Besoin d'aide ? 
              <a href="#" class="font-medium text-green-600 hover:text-green-500">
                Contactez le support
              </a>
            </p>
          </div>

          <!-- Bouton de connexion -->
          <div>
            <button
              type="submit"
              :disabled="enCoursConnexion"
              class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
            >
              <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                <i v-if="enCoursConnexion" class="fas fa-spinner fa-spin"></i>
                <i v-else class="fas fa-lock text-blue-500 group-hover:text-blue-400"></i>
              </span>
              {{ enCoursConnexion ? 'Connexion...' : 'Se connecter' }}
            </button>
          </div>

          <!-- Message de succès -->
          <div v-if="messageSucces" class="bg-green-50 border border-green-200 rounded-md p-4 mb-4">
            <div class="flex">
              <div class="flex-shrink-0">
                <i class="fas fa-check-circle text-green-400"></i>
              </div>
              <div class="ml-3">
                <p class="text-sm text-green-800">{{ messageSucces }}</p>
              </div>
            </div>
          </div>

          <!-- Message d'erreur -->
          <div v-if="messageErreur" class="bg-red-50 border border-red-200 rounded-md p-4">
            <div class="flex">
              <div class="flex-shrink-0">
                <i class="fas fa-exclamation-circle text-red-400"></i>
              </div>
              <div class="ml-3">
                <p class="text-sm text-red-800">{{ messageErreur }}</p>
              </div>
            </div>
          </div>
        </form>

        <!-- Liens d'inscription -->
        <div class="mt-6 pt-6 border-t border-gray-200">
          <div class="text-center">
            <p class="text-sm text-gray-600 mb-3">
              Pas encore de compte ?
            </p>
            <div class="space-y-2">
              <router-link
                to="/inscription/citoyen"
                class="block w-full text-center py-2 px-4 border border-blue-300 rounded-md text-sm font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 transition-colors"
              >
                <i class="fas fa-user-plus me-2"></i>
                Inscription Citoyen
              </router-link>
              <p class="text-xs text-gray-500">
                Les agents municipaux sont créés par l'administrateur
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- Informations de démonstration -->
      <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
        <div class="flex">
          <div class="flex-shrink-0">
            <i class="fas fa-info-circle text-yellow-400"></i>
          </div>
          <div class="ml-3">
            <h3 class="text-sm font-medium text-yellow-800">
              Comptes de démonstration
            </h3>
            <div class="mt-2 text-sm text-yellow-700">
              <p class="mb-2"><strong>Citoyen :</strong> jean.kouassi@email.ci</p>
              <p class="mb-2"><strong>Municipal :</strong> marie.yao@mairie.ci</p>
              <p><strong>Admin :</strong> admin@mairie.ci</p>
              <p class="mt-2 text-xs">Mot de passe : <code>demo123</code></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useNotificationStore } from '@/stores/notifications'
import { useRegistrationStore } from '@/stores/registration'

const router = useRouter()
const route = useRoute()
const authStore = useAuthStore()
const notificationStore = useNotificationStore()

// État réactif
const enCoursConnexion = ref(false)
const showPassword = ref(false)
const messageErreur = ref('')
const messageSucces = ref('')

// Formulaire de connexion
const loginForm = ref({
  role: '',
  email: '',
  password: '',
  rememberMe: false
})

// Comptes de démonstration
const comptesDemo = {
  'jean.kouassi@email.ci': {
    role: 'citoyen',
    password: 'demo123',
    user: {
      id: 1,
      nom: 'Kouassi',
      prenom: 'Jean',
      email: 'jean.kouassi@email.ci',
      telephone: '+225 01 02 03 04 05',
      quartier: 'Cocody',
      role: 'citoyen',
      statut: 'actif',
      nombre_avertissements: 0,
      date_inscription: '2024-01-15'
    }
  },
  'marie.yao@mairie.ci': {
    role: 'municipalite',
    password: 'demo123',
    user: {
      id: 2,
      nom: 'Yao',
      prenom: 'Marie',
      email: 'marie.yao@mairie.ci',
      telephone: '+225 05 04 03 02 01',
      role: 'municipalite',
      statut: 'actif',
      nombre_avertissements: 0,
      service: 'Budget Participatif'
    }
  },
  'admin@mairie.ci': {
    role: 'administrateur',
    password: 'demo123',
    user: {
      id: 3,
      nom: 'Admin',
      prenom: 'Système',
      email: 'admin@mairie.ci',
      telephone: '+225 00 00 00 00 00',
      role: 'administrateur',
      statut: 'actif',
      nombre_avertissements: 0,
      permissions: 'all'
    }
  }
}

// Initialisation
onMounted(() => {
  // Vérifier si on vient de la page d'inscription
  if (route.query.message === 'inscription-reussie') {
    messageSucces.value = 'Inscription réussie ! Votre compte est en attente de validation par la municipalité.'
  }
})

// Méthodes
const handleLogin = async () => {
  messageErreur.value = ''
  enCoursConnexion.value = true

  try {
    // Validation des champs
    if (!loginForm.value.role || !loginForm.value.email || !loginForm.value.password) {
      throw new Error('Veuillez remplir tous les champs')
    }

    // Vérifier d'abord dans les utilisateurs inscrits
    const registrationStore = useRegistrationStore()
    const registeredUser = registrationStore.findUserByEmail(loginForm.value.email)
    
    if (registeredUser) {
      // Utilisateur inscrit trouvé - vérifier le mot de passe (pour MVP, on accepte n'importe quel mot de passe)
      if (registeredUser.role !== loginForm.value.role) {
        throw new Error('Le rôle sélectionné ne correspond pas à ce compte')
      }
      
      // Simulation d'un délai réseau
      await new Promise(resolve => setTimeout(resolve, 1500))
      
      // Connexion avec les vraies données d'inscription
      await authStore.loginWithUser(registeredUser)
    } else {
      // Fallback vers les comptes de démonstration
      const compteDemo = comptesDemo[loginForm.value.email]
      
      if (!compteDemo) {
        throw new Error('Adresse email non trouvée')
      }

      if (compteDemo.password !== loginForm.value.password) {
        throw new Error('Mot de passe incorrect')
      }

      if (compteDemo.role !== loginForm.value.role) {
        throw new Error('Le rôle sélectionné ne correspond pas à ce compte')
      }

      // Simulation d'un délai réseau
      await new Promise(resolve => setTimeout(resolve, 1500))

      // Connexion réussie
      await authStore.loginWithUser(compteDemo.user)
    }

    // Notification de succès
    const currentUser = registeredUser || compteDemo.user
    notificationStore.ajouterNotification({
      type: 'success',
      message: `Connexion réussie ! Bienvenue ${currentUser.prenom}`
    })

    // Redirection selon le statut du compte
    if (currentUser.statut === 'en_attente') {
      router.push('/restricted')
    } else {
      const redirectPath = getRedirectPath(currentUser.role)
      router.push(redirectPath)
    }

  } catch (error) {
    console.error('Erreur de connexion:', error)
    messageErreur.value = error.message
    
    notificationStore.ajouterNotification({
      type: 'error',
      message: 'Erreur de connexion : ' + error.message
    })
  } finally {
    enCoursConnexion.value = false
  }
}

const getRedirectPath = (role) => {
  switch (role) {
    case 'citoyen':
      return '/citizen'
    case 'municipalite':
      return '/municipality'
    case 'administrateur':
      return '/admin'
    default:
      return '/citizen'
  }
}

// Auto-remplissage pour démonstration
const remplirDemo = (type) => {
  const emails = {
    citoyen: 'jean.kouassi@email.ci',
    municipalite: 'marie.yao@mairie.ci',
    administrateur: 'admin@mairie.ci'
  }
  
  loginForm.value.role = type
  loginForm.value.email = emails[type]
  loginForm.value.password = 'demo123'
}
</script>

<style scoped>
.form-control {
  @apply w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500;
}

.login-view {
  background-image: 
    radial-gradient(circle at 25% 25%, rgba(59, 130, 246, 0.1) 0%, transparent 50%),
    radial-gradient(circle at 75% 75%, rgba(99, 102, 241, 0.1) 0%, transparent 50%);
}

/* Animation pour le formulaire */
.bg-white {
  animation: slideUp 0.6s ease-out;
}

@keyframes slideUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
</style>
