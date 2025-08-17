<template>
  <div class="card max-w-md mx-auto">
    <div class="card-header text-center">
      <div class="w-16 h-16 bg-primary-color text-white rounded-full flex items-center justify-center text-2xl mx-auto mb-4">
        <i class="bi bi-person-circle"></i>
      </div>
      <h2 class="text-2xl font-bold text-gray-900 mb-2">Connexion</h2>
      <p class="text-gray-600">Accédez à votre espace citoyen</p>
    </div>

    <div class="card-body">
      <!-- Message de succès inscription -->
      <div v-if="messageSuccesInscription" class="alert alert-success mb-4">
        <div class="flex items-center">
          <i class="bi bi-check-circle me-3"></i>
          <div>
            <strong>Inscription réussie !</strong>
            <p class="mt-1 text-sm">{{ messageSuccesInscription }}</p>
          </div>
        </div>
      </div>

      <!-- Formulaire de connexion -->
      <form @submit.prevent="handleLogin">
        <div class="form-group">
          <label for="email" class="form-label">Email</label>
          <input
            id="email"
            v-model="form.email"
            type="email"
            class="form-input"
            :class="{ error: errors.email }"
            placeholder="votre.email@exemple.ci"
            required
          >
          <span v-if="errors.email" class="text-error text-sm mt-1 block">{{ errors.email }}</span>
        </div>

        <div class="form-group">
          <label for="password" class="form-label">Mot de passe</label>
          <div class="relative">
            <input
              id="password"
              v-model="form.password"
              :type="showPassword ? 'text' : 'password'"
              class="form-input pr-10"
              :class="{ error: errors.password }"
              placeholder="Votre mot de passe"
              required
            >
            <button
              type="button"
              @click="showPassword = !showPassword"
              class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
            >
              <i :class="showPassword ? 'bi bi-eye-slash' : 'bi bi-eye'"></i>
            </button>
          </div>
          <span v-if="errors.password" class="text-error text-sm mt-1 block">{{ errors.password }}</span>
        </div>

        <!-- Sélection du rôle (temporaire pour MVP) -->
        <div class="form-group">
          <label for="role" class="form-label">Type de compte</label>
          <select
            id="role"
            v-model="form.role"
            class="form-input"
            required
          >
            <option value="citoyen">Citoyen</option>
            <option value="municipalite">Agent Municipal</option>
            <option value="administrateur">Administrateur</option>
          </select>
        </div>

        <!-- Message d'erreur global -->
        <div v-if="errorMessage" class="alert alert-error mb-4">
          <div class="flex items-center">
            <i class="bi bi-exclamation-triangle me-3"></i>
            <span>{{ errorMessage }}</span>
          </div>
        </div>

        <!-- Bouton de connexion -->
        <button
          type="submit"
          :disabled="isLoading"
          class="btn btn-primary w-full btn-lg"
        >
          <div v-if="isLoading" class="flex items-center justify-center">
            <div class="loading-spinner mr-2"></div>
            Connexion en cours...
          </div>
          <div v-else class="flex items-center justify-center">
            <i class="bi bi-box-arrow-in-right me-2"></i>
            Se connecter
          </div>
        </button>
      </form>
    </div>

    <div class="card-footer text-center">
      <p class="text-gray-600 mb-4">Pas encore de compte ?</p>
      <button
        @click="$emit('switchToRegister')"
        class="btn btn-outline-primary w-full"
      >
        <i class="bi bi-person-plus me-2"></i>
        Créer un compte citoyen
      </button>

      <div class="mt-4 pt-4 border-t border-gray-200">
        <button
          @click="$emit('backToLanding')"
          class="text-gray-500 hover:text-primary-color text-sm flex items-center justify-center w-full"
        >
          <i class="bi bi-arrow-left me-2"></i>
          Retour à l'accueil
        </button>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, reactive, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useRouter, useRoute } from 'vue-router'

export default {
  name: 'LoginForm',
  emits: ['switchToRegister', 'backToLanding'],
  setup() {
    const authStore = useAuthStore()
    const router = useRouter()
    const route = useRoute()

    // État réactif
    const isLoading = ref(false)
    const showPassword = ref(false)
    const errorMessage = ref('')
    const messageSuccesInscription = ref('')
    const errors = reactive({})

    const form = reactive({
      email: '',
      password: '',
      role: 'citoyen'
    })

    // Vérifier le message de succès d'inscription
    onMounted(() => {
      if (route.query.inscriptionReussie) {
        messageSuccesInscription.value = 'Votre compte a été créé avec succès. Vous pouvez maintenant vous connecter.'
        // Nettoyer l'URL
        router.replace({ query: {} })
      }
    })

    // Validation du formulaire
    const validateForm = () => {
      Object.keys(errors).forEach(key => delete errors[key])
      let isValid = true

      if (!form.email) {
        errors.email = 'L\'email est requis'
        isValid = false
      } else if (!/\S+@\S+\.\S+/.test(form.email)) {
        errors.email = 'Format d\'email invalide'
        isValid = false
      }

      if (!form.password) {
        errors.password = 'Le mot de passe est requis'
        isValid = false
      } else if (form.password.length < 6) {
        errors.password = 'Le mot de passe doit contenir au moins 6 caractères'
        isValid = false
      }

      return isValid
    }

    // Gestion de la connexion
    const handleLogin = async () => {
      if (!validateForm()) {
        return
      }

      isLoading.value = true
      errorMessage.value = ''

      try {
        // Pour la MVP, simulation de connexion
        await new Promise(resolve => setTimeout(resolve, 1000))

        // Simuler la connexion selon le rôle sélectionné
        authStore.simulateAuth(form.role, 'actif')

        // Rediriger vers le dashboard approprié
        const dashboardRoutes = {
          citoyen: '/dashboard',
          municipalite: '/municipality-dashboard',
          administrateur: '/admin-dashboard'
        }

        router.push(dashboardRoutes[form.role] || '/dashboard')

      } catch (error) {
        console.error('Erreur de connexion:', error)
        errorMessage.value = 'Erreur de connexion. Veuillez vérifier vos identifiants.'
      } finally {
        isLoading.value = false
      }
    }

    return {
      form,
      errors,
      isLoading,
      showPassword,
      errorMessage,
      messageSuccesInscription,
      handleLogin
    }
  }
}
</script>

<style scoped>
/* Styles spécifiques au composant */
.relative {
  position: relative;
}

.absolute {
  position: absolute;
}

.right-3 {
  right: 0.75rem;
}

.top-1\/2 {
  top: 50%;
}

.transform {
  transform: translateX(var(--tw-translate-x)) translateY(var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y));
}

.-translate-y-1\/2 {
  --tw-translate-y: -50%;
}

.pr-10 {
  padding-right: 2.5rem;
}
</style>
