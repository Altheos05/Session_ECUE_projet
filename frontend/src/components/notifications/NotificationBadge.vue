<template>
  <span :class="badgeClasses">
    <i :class="iconClass" class="me-1"></i>
    {{ typeLabel }}
  </span>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  type: {
    type: String,
    required: true,
    validator: (value) => ['info', 'success', 'warning', 'error', 'validation', 'suspension', 'reactivation', 'avertissement'].includes(value)
  },
  priority: {
    type: String,
    default: 'normale',
    validator: (value) => ['basse', 'normale', 'haute', 'critique'].includes(value)
  },
  size: {
    type: String,
    default: 'md',
    validator: (value) => ['sm', 'md', 'lg'].includes(value)
  }
})

const typeConfig = {
  info: {
    label: 'Info',
    class: 'badge-info',
    icon: 'fas fa-info-circle'
  },
  success: {
    label: 'Succès',
    class: 'badge-success',
    icon: 'fas fa-check-circle'
  },
  warning: {
    label: 'Attention',
    class: 'badge-warning',
    icon: 'fas fa-exclamation-triangle'
  },
  error: {
    label: 'Erreur',
    class: 'badge-danger',
    icon: 'fas fa-times-circle'
  },
  validation: {
    label: 'Validation',
    class: 'badge-primary',
    icon: 'fas fa-user-check'
  },
  suspension: {
    label: 'Suspension',
    class: 'badge-danger',
    icon: 'fas fa-user-lock'
  },
  reactivation: {
    label: 'Réactivation',
    class: 'badge-success',
    icon: 'fas fa-user-check'
  },
  avertissement: {
    label: 'Avertissement',
    class: 'badge-warning',
    icon: 'fas fa-exclamation-triangle'
  }
}

const badgeClasses = computed(() => {
  const classes = ['badge', 'notification-badge']
  
  // Type variant
  const config = typeConfig[props.type]
  if (config) {
    classes.push(config.class)
  }
  
  // Priority modifier
  if (props.priority === 'haute' || props.priority === 'critique') {
    classes.push('badge-priority')
  }
  
  // Size
  if (props.size !== 'md') {
    classes.push(`badge-${props.size}`)
  }
  
  return classes.join(' ')
})

const typeLabel = computed(() => {
  const config = typeConfig[props.type]
  return config ? config.label : props.type
})

const iconClass = computed(() => {
  const config = typeConfig[props.type]
  return config ? config.icon : 'fas fa-circle'
})
</script>

<style scoped>
.badge {
  display: inline-flex;
  align-items: center;
  padding: 0.375rem 0.75rem;
  font-size: 0.75rem;
  font-weight: 600;
  line-height: 1;
  text-align: center;
  white-space: nowrap;
  vertical-align: baseline;
  border-radius: 0.375rem;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.badge-sm {
  padding: 0.25rem 0.5rem;
  font-size: 0.625rem;
}

.badge-lg {
  padding: 0.5rem 1rem;
  font-size: 0.875rem;
}

.badge-primary {
  color: #ffffff;
  background-color: #3b82f6;
}

.badge-info {
  color: #ffffff;
  background-color: #06b6d4;
}

.badge-success {
  color: #ffffff;
  background-color: #10b981;
}

.badge-danger {
  color: #ffffff;
  background-color: #ef4444;
}

.badge-warning {
  color: #92400e;
  background-color: #fbbf24;
}

.badge-priority {
  animation: pulse 2s infinite;
  box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.3);
}

@keyframes pulse {
  0%, 100% {
    opacity: 1;
  }
  50% {
    opacity: 0.8;
  }
}

.notification-badge {
  transition: all 0.2s ease-in-out;
}
</style>
