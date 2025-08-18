<template>
  <svg :width="size" :height="size" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
    <defs>
      <linearGradient id="favicon-gradient" x1="0%" y1="0%" x2="100%" y2="100%">
        <stop offset="0%" stop-color="var(--color-orange-ci)" />
        <stop offset="100%" stop-color="var(--color-vert-ci)" />
      </linearGradient>
    </defs>
    
    <!-- Forme de base -->
    <rect width="32" height="32" rx="6" fill="url(#favicon-gradient)"/>
    
    <!-- Lettre S -->
    <text x="16" y="22" font-family="serif" font-size="16" fill="white" text-anchor="middle" font-weight="bold">S</text>
    
    <!-- Petit point décoratif -->
    <circle cx="26" cy="6" r="2" fill="white" opacity="0.8"/>
  </svg>
</template>

<script setup>
defineProps({
  size: {
    type: [String, Number],
    default: 32
  }
})
</script>
