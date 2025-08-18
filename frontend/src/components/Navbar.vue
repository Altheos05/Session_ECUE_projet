<template>
  <nav class="bg-white/80 backdrop-blur-md shadow-sm fixed top-0 left-0 right-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16">
        <div class="flex items-center">
          <div class="flex-shrink-0">
             <router-link to="/" class="flex items-center space-x-2">
              <img class="h-8 w-auto" src="https://www.gouv.ci/logo-gouv-ci.png" alt="Logo">
              <span class="font-bold text-gray-800 text-lg">Budget Participatif</span>
            </router-link>
          </div>
          <div class="hidden md:block">
            <div class="ml-10 flex items-baseline space-x-4">
              <router-link to="/" class="text-gray-600 hover:bg-gray-200 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium" active-class="bg-gray-200 text-gray-900">Accueil</router-link>
              <router-link to="/projets" class="text-gray-600 hover:bg-gray-200 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium" active-class="bg-gray-200 text-gray-900">Voir les Projets</router-link>
              <router-link to="/proposer" class="text-gray-600 hover:bg-gray-200 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium" active-class="bg-gray-200 text-gray-900">Proposer un Projet</router-link>
              <router-link to="/contact" class="text-gray-600 hover:bg-gray-200 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium" active-class="bg-gray-200 text-gray-900">Contact</router-link>
            </div>
          </div>
        </div>
        <div class="hidden md:block">
          <div class="ml-4 flex items-center md:ml-6">
            <router-link to="/auth" class="bg-orange-500 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-orange-600">
              Connexion / Inscription
            </router-link>
          </div>
        </div>
        <div class="-mr-2 flex md:hidden">
          <button @click="toggleMenu" type="button" class="bg-gray-200 inline-flex items-center justify-center p-2 rounded-md text-gray-500 hover:text-gray-700 hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-200 focus:ring-white" aria-controls="mobile-menu" aria-expanded="false">
            <span class="sr-only">Ouvrir le menu principal</span>
            <svg v-if="!isMenuOpen" class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg v-else class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
      </div>
    </div>

    <div v-if="isMenuOpen" class="md:hidden" id="mobile-menu">
      <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
        <router-link to="/" class="text-gray-600 hover:bg-gray-200 hover:text-gray-900 block px-3 py-2 rounded-md text-base font-medium" active-class="bg-gray-200 text-gray-900">Accueil</router-link>
        <router-link to="/projets" class="text-gray-600 hover:bg-gray-200 hover:text-gray-900 block px-3 py-2 rounded-md text-base font-medium" active-class="bg-gray-200 text-gray-900">Voir les Projets</router-link>
        <router-link to="/proposer" class="text-gray-600 hover:bg-gray-200 hover:text-gray-900 block px-3 py-2 rounded-md text-base font-medium" active-class="bg-gray-200 text-gray-900">Proposer un Projet</router-link>
        <router-link to="/contact" class="text-gray-600 hover:bg-gray-200 hover:text-gray-900 block px-3 py-2 rounded-md text-base font-medium" active-class="bg-gray-200 text-gray-900">Contact</router-link>
      </div>
      <div class="pt-4 pb-3 border-t border-gray-200">
        <div class="flex items-center px-5">
          <router-link to="/auth" class="w-full text-center bg-orange-500 text-white px-4 py-2 rounded-md text-base font-medium hover:bg-orange-600">
            Connexion / Inscription
          </router-link>
        </div>
      </div>
    </div>
  </nav>
</template>

<script setup>
import { ref } from 'vue'

const isMenuOpen = ref(false)

const toggleMenu = () => {
  isMenuOpen.value = !isMenuOpen.value
}
</script>

<style scoped>
/* Les classes Tailwind CSS s'occupent du style. Pas de CSS supplémentaire nécessaire ici. */
.router-link-exact-active {
  @apply bg-gray-200 text-gray-900;
}
</style>