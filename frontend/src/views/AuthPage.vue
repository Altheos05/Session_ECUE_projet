<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
      <div>
        <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
          {{ isRegisterMode ? 'Créer un compte' : 'Se connecter à votre compte' }}
        </h2>
        <p class="mt-2 text-center text-sm text-gray-600">
          Ou
          <a href="#" @click.prevent="toggleMode" class="font-medium text-orange-600 hover:text-orange-500">
            {{ isRegisterMode ? 'connectez-vous à votre compte existant' : 'créez un nouveau compte' }}
          </a>
        </p>
      </div>

      <!-- Formulaire de Connexion -->
      <form v-if="!isRegisterMode" class="mt-8 space-y-6" @submit.prevent="handleLogin">
        <div class="rounded-md shadow-sm -space-y-px">
          <div>
            <label for="email-address" class="sr-only">Adresse email</label>
            <input id="email-address" name="email" type="email" autocomplete="email" required class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:ring-orange-500 focus:border-orange-500 focus:z-10 sm:text-sm" placeholder="Adresse email">
          </div>
          <div>
            <label for="password" class="sr-only">Mot de passe</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-b-md focus:outline-none focus:ring-orange-500 focus:border-orange-500 focus:z-10 sm:text-sm" placeholder="Mot de passe">
          </div>
        </div>
        <div>
          <button type="submit" class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-orange-600 hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
            Se connecter
          </button>
        </div>
      </form>

      <!-- Formulaire d'Inscription -->
      <form v-else class="mt-8 space-y-6" @submit.prevent="handleRegister">
         <div class="rounded-md shadow-sm space-y-2">
            <input name="nom" type="text" autocomplete="name" required placeholder="Nom complet" class="input-field">
            <input name="email" type="email" autocomplete="username" required placeholder="Adresse email" class="input-field">
            <input name="password" type="password" autocomplete="new-password" required placeholder="Mot de passe" class="input-field">
            <input name="telephone" type="tel" required placeholder="Numéro de téléphone" class="input-field">
            <input name="quartier" type="text" required placeholder="Quartier de résidence" class="input-field">
            <div class="pt-2">
              <label class="block text-sm font-medium text-gray-700">CNI (Recto et Verso)</label>
              <input name="cni" type="file" multiple required class="input-file">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">Facture d'électricité</label>
              <input name="facture" type="file" required class="input-file">
            </div>
        </div>
        <div>
          <button type="submit" class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
            S'inscrire
          </button>
        </div>
      </form>

    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useRouter } from 'vue-router'

const authStore = useAuthStore()
const router = useRouter()

const isRegisterMode = ref(false)

const toggleMode = () => {
  isRegisterMode.value = !isRegisterMode.value
}

const handleLogin = async (event) => {
  const formData = new FormData(event.target)
  const credentials = Object.fromEntries(formData.entries())
  const success = await authStore.login(credentials)
  if (success) {
    // Redirection gérée par le routeur
    router.push('/') 
  }
}

const handleRegister = async (event) => {
  const formData = new FormData(event.target)
  
  // Debug: Afficher les données envoyées
  const userData = Object.fromEntries(formData.entries())
  console.log('Données d\'inscription envoyées:', userData)
  
  // S'assurer que les champs requis sont présents
  if (!userData.nom || !userData.email || !userData.password || !userData.telephone) {
    console.error('Champs manquants:', { nom: userData.nom, email: userData.email, password: !!userData.password, telephone: userData.telephone })
    return
  }
  
  // Passer directement FormData pour gérer les fichiers
  const success = await authStore.register(formData)
  if (success) {
    router.push('/')
  }
}
</script>

<style scoped>
.input-field {
  @apply appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500 focus:z-10 sm:text-sm;
}
.input-file {
    @apply block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100;
}
</style>