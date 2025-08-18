<template>
  <div id="app" class="bg-gray-50">
    <Navbar />
    
    <main class="pt-16">
      <router-view />
    </main>
    

    <footer class="bg-gray-800 text-white mt-12">
      <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8 text-center">
        <p>&copy; 2024 Budget Participatif Municipal - Tous droits réservés.</p>
        <p class="text-gray-400 text-sm mt-1">République de Côte d'Ivoire</p>
      </div>
    </footer>
  </div>
</template>

<script setup>
import Navbar from '@/components/Navbar.vue'
</script>

<style>
/* Styles globaux si nécessaire. Tailwind s'occupe de la plupart des styles. */
body {
  font-family: 'Inter', sans-serif; /* Une police moderne et propre */
}
</style>