<template>
  <div class="budget-meter">
    <div class="budget-header mb-3">
      <h5 class="mb-1">
        <i class="bi bi-wallet2 me-2 text-success"></i>
        Budget Utilisé
      </h5>
      <p class="text-muted small mb-0">
        {{ formatCurrency(budgetUtilise) }} / {{ formatCurrency(budgetTotal) }}
      </p>
    </div>
    
    <div class="progress mb-2" style="height: 12px;">
      <div 
        class="progress-bar"
        :class="progressBarClass"
        role="progressbar" 
        :style="{ width: pourcentageUtilise + '%' }"
        :aria-valuenow="pourcentageUtilise"
        aria-valuemin="0" 
        aria-valuemax="100"
      >
      </div>
    </div>
    
    <div class="budget-info d-flex justify-content-between align-items-center">
      <span class="badge" :class="badgeClass">
        {{ pourcentageUtilise.toFixed(1) }}%
      </span>
      
      <span class="text-muted small">
        Restant: {{ formatCurrency(budgetRestant) }}
      </span>
    </div>
    
    <div v-if="depassementBudget" class="alert alert-warning mt-2 py-2 px-3 small">
      <i class="bi bi-exclamation-triangle me-1"></i>
      Budget dépassé de {{ formatCurrency(Math.abs(budgetRestant)) }}
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  budgetUtilise: {
    type: Number,
    default: 0
  },
  budgetTotal: {
    type: Number,
    default: 100000000 // 100M FCFA par défaut
  }
})

// Calculs
const pourcentageUtilise = computed(() => {
  if (props.budgetTotal === 0) return 0
  return Math.min((props.budgetUtilise / props.budgetTotal) * 100, 100)
})

const budgetRestant = computed(() => {
  return props.budgetTotal - props.budgetUtilise
})

const depassementBudget = computed(() => {
  return props.budgetUtilise > props.budgetTotal
})

const progressBarClass = computed(() => {
  const pourcentage = pourcentageUtilise.value
  
  if (depassementBudget.value) {
    return 'bg-danger'
  } else if (pourcentage >= 90) {
    return 'bg-warning'
  } else if (pourcentage >= 70) {
    return 'bg-info'
  } else {
    return 'bg-success'
  }
})

const badgeClass = computed(() => {
  const pourcentage = pourcentageUtilise.value
  
  if (depassementBudget.value) {
    return 'bg-danger'
  } else if (pourcentage >= 90) {
    return 'bg-warning text-dark'
  } else if (pourcentage >= 70) {
    return 'bg-info'
  } else {
    return 'bg-success'
  }
})

// Formatage de la devise
function formatCurrency(amount) {
  if (typeof amount !== 'number') return '0 FCFA'
  
  return new Intl.NumberFormat('fr-FR', {
    style: 'decimal',
    minimumFractionDigits: 0,
    maximumFractionDigits: 0
  }).format(amount) + ' FCFA'
}
</script>

<style scoped>
.budget-meter {
  background: white;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  padding: 1rem;
}

.progress {
  background-color: #f1f5f9;
  border-radius: 6px;
}

.progress-bar {
  transition: width 0.3s ease;
  border-radius: 6px;
}

.badge {
  font-size: 0.75rem;
  padding: 0.25rem 0.5rem;
}

.alert {
  border-radius: 6px;
  margin-bottom: 0;
}

@media (max-width: 576px) {
  .budget-meter {
    padding: 0.75rem;
  }
  
  .budget-info {
    flex-direction: column;
    align-items: flex-start;
    gap: 0.5rem;
  }
}
</style>
