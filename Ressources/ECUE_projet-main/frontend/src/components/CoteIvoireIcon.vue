<template>
  <svg 
    :width="size" 
    :height="size" 
    viewBox="0 0 100 100" 
    xmlns="http://www.w3.org/2000/svg"
  >
    <defs>
      <linearGradient id="ci-flag-gradient" x1="0%" y1="0%" x2="100%" y2="0%">
        <stop offset="0%" stop-color="var(--color-orange-ci)" />
        <stop offset="33%" stop-color="var(--color-orange-ci)" />
        <stop offset="33%" stop-color="var(--color-blanc-ci)" />
        <stop offset="66%" stop-color="var(--color-blanc-ci)" />
        <stop offset="66%" stop-color="var(--color-vert-ci)" />
        <stop offset="100%" stop-color="var(--color-vert-ci)" />
      </linearGradient>
    </defs>
    
    <!-- Fond du drapeau -->
    <rect width="100" height="60" x="0" y="20" rx="4" fill="url(#ci-flag-gradient)" />
    
    <!-- Étoile symbolique -->
    <path 
      d="M50 5 L53 15 L63 15 L55 22 L58 32 L50 25 L42 32 L45 22 L37 15 L47 15 Z" 
      fill="var(--color-orange-ci)" 
      opacity="0.8"
    />
    
    <!-- Bordure -->
    <rect 
      width="100" 
      height="60" 
      x="0" 
      y="20" 
      rx="4" 
      fill="none" 
      stroke="rgba(0,0,0,0.1)" 
      stroke-width="1"
    />
  </svg>
</template>

<script setup>
defineProps({
  size: {
    type: [String, Number],
    default: 24
  }
})
</script>
