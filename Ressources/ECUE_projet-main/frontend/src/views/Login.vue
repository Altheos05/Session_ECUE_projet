<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-dark-bg via-dark-card to-dark-bg px-4 scrollbar-ci">
    <div class="max-w-md w-full space-y-8">
      <!-- Header -->
      <div class="text-center">
        <router-link to="/" class="flex items-center justify-center space-x-3 mb-8">
          <LogoIcon :size="56" />
          <h1 class="text-3xl font-bold text-blanc-ci">SubventionsCI</h1>
        </router-link>
        <h2 class="text-4xl font-bold text-gradient-ci">
          Connexion
        </h2>
        <p class="mt-2 text-blanc-ci-soft/80">
          Accédez à votre espace de gestion des subventions
        </p>
      </div>

      <!-- Formulaire de connexion -->
      <div class="card-dark ci-glow-orange">
        <form @submit.prevent="handleLogin" class="space-y-6">
          <div>
            <label for="email" class="block text-sm font-medium text-blanc-ci-soft mb-2">
              Adresse email
            </label>
            <input
              id="email"
              v-model="form.email"
              type="email"
              required
              autocomplete="username"
              class="input-dark w-full"
              placeholder="votre.email@exemple.com"
            />
          </div>

          <div>
            <label for="password" class="block text-sm font-medium text-blanc-ci-soft mb-2">
              Mot de passe
            </label>
            <input
              id="password"
              name="password"
              v-model="form.mot_de_passe"
              type="password"
              required
              autocomplete="current-password"
              class="input-dark w-full"
              placeholder="••••••••"
            />
          </div>

          <!-- Messages d'erreur -->
          <div v-if="error" class="bg-status-rejete/20 border border-status-rejete text-status-rejete-foreground px-4 py-3 rounded-lg">
            {{ error }}
          </div>

          <!-- Bouton de connexion -->
          <button
            type="submit"
            :disabled="isLoading"
            class="w-full btn-primary-orange disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center"
          >
            <svg v-if="isLoading" class="animate-spin -ml-1 mr-3 h-5 w-5 text-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            {{ isLoading ? 'Connexion...' : 'Se connecter' }}
          </button>
        </form>

        <!-- Liens -->
        <div class="mt-6 text-center">
          <p class="text-blanc-ci-soft/80">
            Pas encore de compte ?
            <router-link to="/register" class="text-orange-ci hover:text-orange-ci-light font-medium transition-colors">
              Créer un compte
            </router-link>
          </p>
        </div>

        <!-- Comptes de démonstration -->
        <div class="mt-8 p-4 bg-dark-bg/50 rounded-lg border-gradient-ci">
          <h3 class="text-sm font-medium text-blanc-ci-soft mb-3">Comptes de démonstration :</h3>
          <div class="space-y-2 text-xs">
            <div class="flex justify-between">
              <span class="text-blanc-ci-soft/80">Instructeur:</span>
              <code class="text-orange-ci">jean.valjean@ecologie.gouv.fr</code>
            </div>
            <div class="flex justify-between">
              <span class="text-blanc-ci-soft/80">Demandeur:</span>
              <code class="text-orange-ci">cosette@iledefrance.fr</code>
            </div>
            <div class="text-center text-gray-500 mt-2">
              <em>Mot de passe: password (pour tous les comptes de démo)</em>
            </div>
          </div>
        </div>
      </div>

      <!-- Retour à l'accueil -->
      <div class="text-center">
        <router-link 
          to="/" 
          class="text-blanc-ci-soft/80 hover:text-orange-ci transition-colors inline-flex items-center"
        >
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
          </svg>
          Retour à l'accueil
        </router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import LogoIcon from '@/components/LogoIcon.vue'

const router = useRouter()
const authStore = useAuthStore()

const form = ref({
  email: '',
  mot_de_passe: ''
})

const error = ref('')
const isLoading = ref(false)

const handleLogin = async () => {
  error.value = ''
  isLoading.value = true

  try {
    await authStore.login(form.value)
    
    // On se fie à l'état du store, qui est la source de vérité
    if (authStore.loggedIn) {
      const targetRoute = authStore.userRole ? `/dashboard/${authStore.userRole}` : '/';
      router.push(targetRoute);
    } else {
      // L'erreur est déjà gérée et stockée dans authStore.error
      error.value = authStore.error || 'Email ou mot de passe incorrect.';
      throw new Error(error.value);
    }
  } catch (err) {
    console.error('Détails de l\'erreur de connexion:', err);
    if (err.response) {
      console.error('Réponse du serveur:', err.response.data);
      console.error('Statut HTTP:', err.response.status);
    }
    error.value = err.response?.data?.message || err.response?.data?.error || err.message || 'Erreur lors de la connexion'
  } finally {
    isLoading.value = false
  }
}
</script>
