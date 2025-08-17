<template>
  <div id="app" class="app-layout">
    <!-- Notifications globales -->
    <NotificationContainer />
    
    <!-- Contenu principal -->
    <router-view />
  </div>
</template>

<script setup>
import { onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useBudgetStore } from '@/stores/budget'
import NotificationContainer from '@/components/NotificationContainer.vue'

// Stores
const authStore = useAuthStore()
const budgetStore = useBudgetStore()

// Initialisation de l'application
onMounted(() => {
  console.log('🏛️ Budget Participatif Municipal - Application initialisée')
  console.log(`👤 Utilisateur: ${authStore.userName} (${authStore.userRole})`)
  console.log(`💰 Budget disponible: ${budgetStore.formatMontantFCFA(budgetStore.budgetDisponible)}`)
})
</script>

<style scoped>
#app {
  min-height: 100vh;
}
</style>
