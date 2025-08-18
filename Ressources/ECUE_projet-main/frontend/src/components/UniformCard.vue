<template>
  <div 
    :class="[
      'uniform-card',
      'light-card p-6 rounded-xl transition-all duration-500',
      hover && 'hover:scale-[1.02] hover:shadow-lg',
      bordered && 'border-l-4 border-orange-ci',
      elevated && 'shadow-md',
      animated && 'animate-slide-in'
    ]"
    :style="animationDelay ? { animationDelay: `${animationDelay}s` } : {}"
  >
    <!-- En-tête de carte -->
    <div v-if="title || $slots.header" class="card-header mb-4">
      <slot name="header">
        <div class="flex items-center justify-between">
          <h3 v-if="title" class="text-xl font-semibold light-text">{{ title }}</h3>
          <div v-if="icon" class="card-icon">
            <div class="w-10 h-10 bg-gradient-to-r from-orange-ci to-vert-ci rounded-lg flex items-center justify-center">
              <component :is="icon" class="w-5 h-5 text-white" />
            </div>
          </div>
        </div>
      </slot>
    </div>

    <!-- Contenu principal -->
    <div class="card-content">
      <slot></slot>
    </div>

    <!-- Pied de page -->
    <div v-if="$slots.footer" class="card-footer mt-4 pt-4 border-t border-light-border">
      <slot name="footer"></slot>
    </div>
  </div>
</template>

<script setup>
defineProps({
  title: {
    type: String,
    default: null
  },
  icon: {
    type: Object,
    default: null
  },
  hover: {
    type: Boolean,
    default: true
  },
  bordered: {
    type: Boolean,
    default: false
  },
  elevated: {
    type: Boolean,
    default: true
  },
  animated: {
    type: Boolean,
    default: false
  },
  animationDelay: {
    type: Number,
    default: null
  }
})
</script>

<style scoped>
.uniform-card {
  background: var(--color-light-card);
  border: 1px solid var(--color-light-border);
}

.uniform-card:hover {
  border-color: oklch(0.75 0.15 45 / 0.3);
}

.card-header {
  position: relative;
}

.card-icon {
  flex-shrink: 0;
}

.card-content {
  position: relative;
}

@keyframes slideInFade {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-slide-in {
  animation: slideInFade 0.6s ease-out forwards;
}
</style>
