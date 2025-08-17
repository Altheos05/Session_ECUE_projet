<template>
  <div class="dashboard-layout">
    <!-- Sidebar -->
    <AppSidebar 
      :is-open="sidebarOpen" 
      @close="sidebarOpen = false"
      @toggle="sidebarOpen = !sidebarOpen"
    />
    
    <!-- Overlay pour mobile -->
    <div 
      v-if="sidebarOpen" 
      class="sidebar-overlay d-md-none"
      @click="sidebarOpen = false"
    ></div>
    
    <!-- Contenu principal -->
    <main class="main-content" :class="{ 'with-sidebar': sidebarOpen }">
      <!-- Header avec bouton menu -->
      <div class="content-header d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
          <button 
            class="btn btn-outline-secondary d-md-none me-3"
            @click="sidebarOpen = !sidebarOpen"
          >
            <i class="bi bi-list"></i>
          </button>
          <h1 class="h3 mb-0">{{ pageTitle }}</h1>
        </div>
        
        <!-- Indicateur budget (toujours visible) -->
        <BudgetIndicator />
      </div>
      
      <!-- Contenu de la page -->
      <div class="page-content">
        <router-view />
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useRoute } from 'vue-router'
import AppSidebar from '@/components/AppSidebar.vue'
import BudgetIndicator from '@/components/BudgetIndicator.vue'

// État local
const sidebarOpen = ref(false)
const route = useRoute()

// Titre de la page basé sur la route
const pageTitle = computed(() => {
  return route.meta.title || 'Dashboard'
})

// Gestion responsive
const handleResize = () => {
  if (window.innerWidth >= 768) {
    sidebarOpen.value = true
  } else {
    sidebarOpen.value = false
  }
}

onMounted(() => {
  // Ouvrir la sidebar par défaut sur desktop
  handleResize()
  window.addEventListener('resize', handleResize)
})

onUnmounted(() => {
  window.removeEventListener('resize', handleResize)
})
</script>

<style scoped>
.dashboard-layout {
  min-height: 100vh;
  position: relative;
}

.sidebar-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.5);
  z-index: 999;
}

.content-header {
  padding: 1rem 0;
  border-bottom: 1px solid #e5e7eb;
  margin-bottom: 2rem !important;
}

.page-content {
  animation: fadeIn 0.3s ease-in-out;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}

@media (max-width: 767.98px) {
  .main-content {
    padding: 1rem;
  }
  
  .content-header {
    margin-bottom: 1rem !important;
  }
}
</style>
