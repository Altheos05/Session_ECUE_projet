<template>
  <div 
    :class="[
      'placeholder-image',
      'flex items-center justify-center text-white text-center relative overflow-hidden',
      rounded && 'rounded-xl',
      shadow && 'shadow-lg'
    ]"
    :style="{
      width: width || '100%',
      height: height || '200px',
      background: `linear-gradient(135deg, var(--color-orange-ci), var(--color-vert-ci))`
    }"
  >
    <div class="absolute inset-0 bg-gradient-to-br from-black/20 to-transparent"></div>
    <div class="relative z-10 p-4">
      <component 
        v-if="icon" 
        :is="icon" 
        class="w-8 h-8 mx-auto mb-2 opacity-80" 
      />
      <p class="text-sm font-medium opacity-90">{{ text }}</p>
      <p v-if="subtitle" class="text-xs opacity-70 mt-1">{{ subtitle }}</p>
    </div>
    <div class="absolute top-2 right-2 opacity-50">
      <div class="w-2 h-2 bg-white rounded-full animate-pulse"></div>
    </div>
  </div>
</template>

<script setup>
import { PhotoIcon } from '@heroicons/vue/24/outline'

defineProps({
  text: {
    type: String,
    default: 'Image à venir'
  },
  subtitle: {
    type: String,
    default: null
  },
  icon: {
    type: [Object, Function],
    default: PhotoIcon
  },
  width: {
    type: String,
    default: null
  },
  height: {
    type: String,
    default: null
  },
  rounded: {
    type: Boolean,
    default: true
  },
  shadow: {
    type: Boolean,
    default: true
  }
})
</script>

<style scoped>
.placeholder-image {
  transition: all 0.3s ease;
}

.placeholder-image:hover {
  transform: scale(1.02);
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}
</style>
