<template>
  <span :class="badgeClasses">
    <i :class="iconClass" class="me-1"></i>
    {{ statusLabel }}
  </span>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  status: {
    type: String,
    required: true,
    validator: (value) => ['en_attente', 'valide', 'refuse', 'en_cours', 'realise', 'annule'].includes(value)
  },
  size: {
    type: String,
    default: 'md',
    validator: (value) => ['sm', 'md', 'lg'].includes(value)
  }
})

const statusConfig = {
  en_attente: {
    label: 'En attente',
    class: 'badge-warning',
    icon: 'fas fa-clock'
  },
  valide: {
    label: 'Validé',
    class: 'badge-success',
    icon: 'fas fa-check-circle'
  },
  refuse: {
    label: 'Refusé',
    class: 'badge-danger',
    icon: 'fas fa-times-circle'
  },
  en_cours: {
    label: 'En cours',
    class: 'badge-info',
    icon: 'fas fa-cog fa-spin'
  },
  realise: {
    label: 'Réalisé',
    class: 'badge-primary',
    icon: 'fas fa-check-double'
  },
  annule: {
    label: 'Annulé',
    class: 'badge-secondary',
    icon: 'fas fa-ban'
  }
}

const badgeClasses = computed(() => {
  const classes = ['badge', 'status-badge']
  
  // Status variant
  const config = statusConfig[props.status]
  if (config) {
    classes.push(config.class)
  }
  
  // Size
  if (props.size !== 'md') {
    classes.push(`badge-${props.size}`)
  }
  
  return classes.join(' ')
})

const statusLabel = computed(() => {
  const config = statusConfig[props.status]
  return config ? config.label : props.status
})

const iconClass = computed(() => {
  const config = statusConfig[props.status]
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

.badge-secondary {
  color: #ffffff;
  background-color: #6b7280;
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

.badge-info {
  color: #ffffff;
  background-color: #06b6d4;
}

.status-badge {
  transition: all 0.2s ease-in-out;
}
</style>
