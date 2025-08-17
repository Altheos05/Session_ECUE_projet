<template>
  <div class="budget-progress-container">
    <div class="budget-progress-header">
      <div class="budget-info">
        <h4 class="budget-title">{{ title }}</h4>
        <div class="budget-amounts">
          <span class="budget-used">{{ formatCurrency(used) }}</span>
          <span class="budget-separator">/</span>
          <span class="budget-total">{{ formatCurrency(total) }}</span>
        </div>
      </div>
      <div class="budget-percentage">
        {{ percentage }}%
      </div>
    </div>
    
    <div class="progress-bar-container">
      <div class="progress-bar" :class="progressBarClass">
        <div 
          class="progress-fill" 
          :style="{ width: `${Math.min(percentage, 100)}%` }"
        ></div>
      </div>
    </div>
    
    <div v-if="showDetails" class="budget-details">
      <div class="detail-item">
        <span class="detail-label">Disponible:</span>
        <span class="detail-value" :class="remainingClass">
          {{ formatCurrency(remaining) }}
        </span>
      </div>
      <div v-if="projetsCount" class="detail-item">
        <span class="detail-label">Projets:</span>
        <span class="detail-value">{{ projetsCount }}</span>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  title: {
    type: String,
    default: 'Budget'
  },
  used: {
    type: Number,
    required: true
  },
  total: {
    type: Number,
    required: true
  },
  projetsCount: {
    type: Number,
    default: 0
  },
  showDetails: {
    type: Boolean,
    default: true
  },
  warningThreshold: {
    type: Number,
    default: 80
  },
  dangerThreshold: {
    type: Number,
    default: 95
  }
})

const percentage = computed(() => {
  if (props.total === 0) return 0
  return Math.round((props.used / props.total) * 100)
})

const remaining = computed(() => {
  return Math.max(0, props.total - props.used)
})

const progressBarClass = computed(() => {
  const percent = percentage.value
  if (percent >= props.dangerThreshold) return 'progress-danger'
  if (percent >= props.warningThreshold) return 'progress-warning'
  return 'progress-success'
})

const remainingClass = computed(() => {
  if (remaining.value <= 0) return 'text-danger'
  if (percentage.value >= props.warningThreshold) return 'text-warning'
  return 'text-success'
})

const formatCurrency = (amount) => {
  return new Intl.NumberFormat('fr-FR', {
    style: 'currency',
    currency: 'XOF',
    minimumFractionDigits: 0,
    maximumFractionDigits: 0
  }).format(amount).replace('XOF', 'FCFA')
}
</script>

<style scoped>
.budget-progress-container {
  background: white;
  border-radius: 0.5rem;
  padding: 1.5rem;
  border: 1px solid #e5e7eb;
}

.budget-progress-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 1rem;
}

.budget-info {
  flex: 1;
}

.budget-title {
  margin: 0 0 0.5rem 0;
  font-size: 1.125rem;
  font-weight: 600;
  color: #111827;
}

.budget-amounts {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 0.875rem;
}

.budget-used {
  font-weight: 600;
  color: #3b82f6;
}

.budget-separator {
  color: #6b7280;
}

.budget-total {
  color: #6b7280;
}

.budget-percentage {
  font-size: 1.5rem;
  font-weight: 700;
  color: #111827;
}

.progress-bar-container {
  margin-bottom: 1rem;
}

.progress-bar {
  width: 100%;
  height: 0.75rem;
  background-color: #f3f4f6;
  border-radius: 0.375rem;
  overflow: hidden;
}

.progress-fill {
  height: 100%;
  transition: width 0.3s ease-in-out;
  border-radius: 0.375rem;
}

.progress-success .progress-fill {
  background: linear-gradient(90deg, #10b981, #059669);
}

.progress-warning .progress-fill {
  background: linear-gradient(90deg, #f59e0b, #d97706);
}

.progress-danger .progress-fill {
  background: linear-gradient(90deg, #ef4444, #dc2626);
}

.budget-details {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-top: 1rem;
  border-top: 1px solid #f3f4f6;
}

.detail-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 0.25rem;
}

.detail-label {
  font-size: 0.75rem;
  color: #6b7280;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.detail-value {
  font-size: 0.875rem;
  font-weight: 600;
}

.text-success {
  color: #10b981;
}

.text-warning {
  color: #f59e0b;
}

.text-danger {
  color: #ef4444;
}

@media (max-width: 640px) {
  .budget-progress-container {
    padding: 1rem;
  }
  
  .budget-progress-header {
    flex-direction: column;
    gap: 0.5rem;
  }
  
  .budget-details {
    flex-direction: column;
    gap: 1rem;
  }
  
  .detail-item {
    flex-direction: row;
    justify-content: space-between;
    width: 100%;
  }
}
</style>
