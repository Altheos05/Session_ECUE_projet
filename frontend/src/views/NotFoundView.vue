<template>
  <div class="flex items-center justify-center min-h-screen bg-gray-50 px-4">
    <div class="text-center">
      <h1 class="text-9xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-orange-500 to-green-500">404</h1>
      <p class="text-2xl md:text-3xl font-semibold text-gray-800 mt-4">Page non trouvée</p>
      <p class="text-gray-600 mt-2 mb-6">Désolé, la page que vous recherchez n'existe pas ou a été déplacée.</p>
      <router-link to="/" class="bg-orange-500 text-white px-6 py-3 rounded-full font-semibold hover:bg-orange-600 transition-colors duration-300">
        Retour à l'accueil
      </router-link>
    </div>
  </div>
</template>

<script setup>
// Pas de logique spécifique nécessaire pour cette page.
</script>