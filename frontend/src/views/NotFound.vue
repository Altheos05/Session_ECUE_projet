<template>
  <div class="not-found-view">
    <div class="container-fluid h-100 d-flex align-items-center justify-content-center">
      <div class="text-center">
        <div class="error-code mb-4">
          <h1 class="display-1 text-municipal fw-bold">404</h1>
        </div>
        
        <div class="error-message mb-4">
          <h2 class="h3 mb-3">Page non trouvée</h2>
          <p class="text-muted mb-4">
            Désolé, la page que vous recherchez n'existe pas ou a été déplacée.
          </p>
        </div>
        
        <div class="error-actions">
          <router-link 
            to="/" 
            class="btn btn-primary me-3"
          >
            <i class="bi bi-house me-2"></i>
            Retour à l'accueil
          </router-link>
          
          <button 
            @click="$router.go(-1)" 
            class="btn btn-outline-secondary"
          >
            <i class="bi bi-arrow-left me-2"></i>
            Page précédente
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted } from 'vue'

onMounted(() => {
  document.title = 'Page non trouvée - Budget Participatif Municipal'
})
</script>

<style scoped>
.not-found-view {
  min-height: 100vh;
  background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
}

.error-code h1 {
  font-size: 8rem;
  line-height: 1;
  text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
}

.text-municipal {
  color: var(--color-municipal-primary, #2563eb);
}

@media (max-width: 768px) {
  .error-code h1 {
    font-size: 4rem;
  }
  
  .error-actions {
    flex-direction: column;
    gap: 1rem;
  }
  
  .error-actions .btn {
    width: 100%;
    margin: 0 !important;
  }
}
</style>
