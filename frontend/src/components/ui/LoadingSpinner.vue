<template>
  <div :class="containerClasses">
    <div :class="spinnerClasses">
      <i :class="iconClasses"></i>
    </div>
    <p v-if="text" :class="textClasses">{{ text }}</p>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  size: {
    type: String,
    default: 'md',
    validator: (value) => ['sm', 'md', 'lg', 'xl'].includes(value)
  },
  variant: {
    type: String,
    default: 'primary',
    validator: (value) => ['primary', 'secondary', 'white'].includes(value)
  },
  text: {
    type: String,
    default: ''
  },
  overlay: {
    type: Boolean,
    default: false
  },
  center: {
    type: Boolean,
    default: false
  }
})

const containerClasses = computed(() => {
  const classes = ['loading-container']
  
  if (props.overlay) {
    classes.push('loading-overlay')
  }
  
  if (props.center) {
    classes.push('loading-center')
  }
  
  return classes.join(' ')
})

const spinnerClasses = computed(() => {
  const classes = ['loading-spinner']
  
  // Size
  classes.push(`loading-${props.size}`)
  
  return classes.join(' ')
})

const iconClasses = computed(() => {
  const classes = ['fas', 'fa-spinner', 'fa-spin']
  
  // Variant color
  switch (props.variant) {
    case 'primary':
      classes.push('text-primary')
      break
    case 'secondary':
      classes.push('text-secondary')
      break
    case 'white':
      classes.push('text-white')
      break
  }
  
  return classes.join(' ')
})

const textClasses = computed(() => {
  const classes = ['loading-text']
  
  // Variant color for text
  switch (props.variant) {
    case 'primary':
      classes.push('text-primary')
      break
    case 'secondary':
      classes.push('text-secondary')
      break
    case 'white':
      classes.push('text-white')
      break
  }
  
  return classes.join(' ')
})
</script>

<style scoped>
.loading-container {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 0.75rem;
}

.loading-center {
  justify-content: center;
  min-height: 200px;
}

.loading-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: rgba(255, 255, 255, 0.8);
  z-index: 1000;
  display: flex;
  align-items: center;
  justify-content: center;
}

.loading-spinner {
  display: flex;
  align-items: center;
  justify-content: center;
}

.loading-sm i {
  font-size: 1rem;
}

.loading-md i {
  font-size: 1.5rem;
}

.loading-lg i {
  font-size: 2rem;
}

.loading-xl i {
  font-size: 3rem;
}

.loading-text {
  margin: 0;
  font-size: 0.875rem;
  font-weight: 500;
}

.text-primary {
  color: #3b82f6;
}

.text-secondary {
  color: #6b7280;
}

.text-white {
  color: white;
}
</style>
