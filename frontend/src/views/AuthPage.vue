<template>
  <div class="min-h-screen bg-gray-50 flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-4xl">
      <!-- En-tête avec retour à l'accueil -->
      <div class="text-center mb-8">
        <button
          @click="retourAccueil"
          class="inline-flex items-center text-gray-600 hover:text-primary-color mb-4"
        >
          <i class="bi bi-arrow-left me-2"></i>
          Retour à l'accueil
        </button>
        
        <div class="flex items-center justify-center mb-4">
          <div class="w-12 h-12 bg-primary-color text-white rounded-lg flex items-center justify-center mr-3">
            <i class="bi bi-bank2"></i>
          </div>
          <h1 class="text-2xl font-bold text-gray-900">Budget Participatif Municipal</h1>
        </div>
      </div>

      <!-- Contenu principal -->
      <div class="fade-in">
        <!-- Onglets de navigation -->
        <div class="flex justify-center mb-8">
          <div class="bg-white rounded-lg p-1 shadow-sm border">
            <button
              @click="modeActuel = 'connexion'"
              :class="[
                'px-6 py-2 rounded-md text-sm font-medium transition-all',
                modeActuel === 'connexion' 
                  ? 'bg-primary-color text-white shadow-sm' 
                  : 'text-gray-600 hover:text-gray-900'
              ]"
            >
              <i class="bi bi-box-arrow-in-right me-2"></i>
              Connexion
            </button>
            <button
              @click="modeActuel = 'inscription'"
              :class="[
                'px-6 py-2 rounded-md text-sm font-medium transition-all',
                modeActuel === 'inscription' 
                  ? 'bg-primary-color text-white shadow-sm' 
                  : 'text-gray-600 hover:text-gray-900'
              ]"
            >
              <i class="bi bi-person-plus me-2"></i>
              Inscription
            </button>
          </div>
        </div>

        <!-- Composants d'authentification -->
        <div class="transition-all duration-300">
          <LoginForm
            v-if="modeActuel === 'connexion'"
            @switchToRegister="modeActuel = 'inscription'"
            @backToLanding="retourAccueil"
          />
          
          <RegisterForm
            v-if="modeActuel === 'inscription'"
            @switchToLogin="modeActuel = 'connexion'"
          />
        </div>
      </div>

      <!-- Informations supplémentaires -->
      <div class="mt-12 text-center">
        <div class="bg-white rounded-lg p-6 shadow-sm border max-w-2xl mx-auto">
          <h3 class="text-lg font-semibold text-gray-900 mb-4">Pourquoi créer un compte ?</h3>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
            <div class="text-center">
              <div class="w-10 h-10 bg-orange text-white rounded-lg flex items-center justify-center mx-auto mb-2">
                <i class="bi bi-lightbulb"></i>
              </div>
              <h4 class="font-medium text-gray-900 mb-1">Proposer des projets</h4>
              <p class="text-gray-600">Soumettez vos idées pour améliorer votre quartier</p>
            </div>
            <div class="text-center">
              <div class="w-10 h-10 bg-vert text-white rounded-lg flex items-center justify-center mx-auto mb-2">
                <i class="bi bi-hand-thumbs-up"></i>
              </div>
              <h4 class="font-medium text-gray-900 mb-1">Voter pour les projets</h4>
              <p class="text-gray-600">Choisissez les initiatives qui vous tiennent à cœur</p>
            </div>
            <div class="text-center">
              <div class="w-10 h-10 bg-primary-color text-white rounded-lg flex items-center justify-center mx-auto mb-2">
                <i class="bi bi-graph-up"></i>
              </div>
              <h4 class="font-medium text-gray-900 mb-1">Suivre les résultats</h4>
              <p class="text-gray-600">Consultez l'avancement des projets sélectionnés</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import LoginForm from '@/components/auth/LoginForm.vue'
import RegisterForm from '@/components/auth/RegisterForm.vue'

export default {
  name: 'AuthPage',
  components: {
    LoginForm,
    RegisterForm
  },
  setup() {
    const router = useRouter()
    const route = useRoute()
    
    const modeActuel = ref('connexion')

    // Vérifier le mode depuis la route
    onMounted(() => {
      if (route.query.mode === 'inscription') {
        modeActuel.value = 'inscription'
      }
    })

    const retourAccueil = () => {
      router.push('/')
    }

    return {
      modeActuel,
      retourAccueil
    }
  }
}
</script>

<style scoped>
.fade-in {
  animation: fadeIn 0.6s ease-out;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

.transition-all {
  transition-property: all;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
  transition-duration: 300ms;
}

.duration-300 {
  transition-duration: 300ms;
}
</style>
