<template>
  <div v-if="hasError" class="error-boundary">
    <div class="error-content">
      <div class="error-icon">
        <i class="fas fa-exclamation-triangle text-red-500"></i>
      </div>
      
      <div class="error-message">
        <h2 class="error-title">Une erreur s'est produite</h2>
        <p class="error-description">
          {{ errorMessage || 'Une erreur inattendue s\'est produite. Veuillez réessayer.' }}
        </p>
      </div>
      
      <div class="error-actions">
        <BaseButton
          variant="primary"
          icon="fas fa-redo"
          @click="retry"
        >
          Réessayer
        </BaseButton>
        
        <BaseButton
          variant="outline-secondary"
          icon="fas fa-home"
          @click="goHome"
        >
          Retour à l'accueil
        </BaseButton>
      </div>
      
      <div v-if="showDetails" class="error-details">
        <button
          @click="toggleDetails"
          class="details-toggle"
        >
          <i :class="showDetailsExpanded ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"></i>
          {{ showDetailsExpanded ? 'Masquer' : 'Afficher' }} les détails
        </button>
        
        <div v-if="showDetailsExpanded" class="details-content">
          <pre>{{ errorDetails }}</pre>
        </div>
      </div>
    </div>
  </div>
  
  <slot v-else></slot>
</template>

<script setup>
import { ref, onErrorCaptured } from 'vue'
import { useRouter } from 'vue-router'
import BaseButton from './BaseButton.vue'

const props = defineProps({
  fallbackComponent: {
    type: Object,
    default: null
  },
  showDetails: {
    type: Boolean,
    default: process.env.NODE_ENV === 'development'
  }
})

const emit = defineEmits(['error'])

const router = useRouter()

const hasError = ref(false)
const errorMessage = ref('')
const errorDetails = ref('')
const showDetailsExpanded = ref(false)

onErrorCaptured((error, instance, info) => {
  console.error('Error captured by boundary:', error, info)
  
  hasError.value = true
  errorMessage.value = error.message || 'Erreur inconnue'
  errorDetails.value = `${error.stack}\n\nInfo: ${info}`
  
  emit('error', { error, instance, info })
  
  // Empêcher la propagation de l'erreur
  return false
})

const retry = () => {
  hasError.value = false
  errorMessage.value = ''
  errorDetails.value = ''
  showDetailsExpanded.value = false
  
  // Forcer le re-rendu du composant
  window.location.reload()
}

const goHome = () => {
  hasError.value = false
  router.push('/')
}

const toggleDetails = () => {
  showDetailsExpanded.value = !showDetailsExpanded.value
}
</script>

<style scoped>
.error-boundary {
  min-height: 400px;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 2rem;
  background-color: #fef2f2;
  border: 1px solid #fecaca;
  border-radius: 0.5rem;
  margin: 1rem;
}

.error-content {
  text-align: center;
  max-width: 500px;
}

.error-icon {
  font-size: 3rem;
  margin-bottom: 1.5rem;
}

.error-message {
  margin-bottom: 2rem;
}

.error-title {
  font-size: 1.5rem;
  font-weight: 600;
  color: #991b1b;
  margin-bottom: 0.5rem;
}

.error-description {
  color: #7f1d1d;
  line-height: 1.6;
}

.error-actions {
  display: flex;
  gap: 1rem;
  justify-content: center;
  margin-bottom: 2rem;
  flex-wrap: wrap;
}

.error-details {
  border-top: 1px solid #fecaca;
  padding-top: 1.5rem;
}

.details-toggle {
  background: none;
  border: none;
  color: #dc2626;
  cursor: pointer;
  font-size: 0.875rem;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  margin: 0 auto 1rem;
  padding: 0.5rem;
  border-radius: 0.25rem;
  transition: background-color 0.2s;
}

.details-toggle:hover {
  background-color: rgba(220, 38, 38, 0.1);
}

.details-content {
  background-color: #fee2e2;
  border: 1px solid #fecaca;
  border-radius: 0.25rem;
  padding: 1rem;
  text-align: left;
  max-height: 200px;
  overflow-y: auto;
}

.details-content pre {
  margin: 0;
  font-size: 0.75rem;
  color: #7f1d1d;
  white-space: pre-wrap;
  word-break: break-word;
}

@media (max-width: 640px) {
  .error-boundary {
    padding: 1rem;
    margin: 0.5rem;
  }
  
  .error-actions {
    flex-direction: column;
    align-items: center;
  }
}
</style>
