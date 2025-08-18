<template>
  <svg :width="width" :height="height" viewBox="0 0 200 60" xmlns="http://www.w3.org/2000/svg">
    <defs>
      <linearGradient id="detailed-logo-gradient" x1="0%" y1="50%" x2="100%" y2="50%">
        <stop offset="0%" stop-color="var(--color-orange-ci)" />
        <stop offset="50%" stop-color="var(--color-blanc-ci)" />
        <stop offset="100%" stop-color="var(--color-vert-ci)" />
      </linearGradient>
      <linearGradient id="text-gradient" x1="0%" y1="0%" x2="100%" y2="0%">
        <stop offset="0%" stop-color="var(--color-orange-ci)" />
        <stop offset="100%" stop-color="var(--color-vert-ci)" />
      </linearGradient>
      <filter id="shadow" x="-20%" y="-20%" width="140%" height="140%">
        <feDropShadow dx="2" dy="2" stdDeviation="3" flood-color="rgba(0,0,0,0.3)"/>
      </filter>
    </defs>
    
    <!-- Forme principale du logo -->
    <rect x="5" y="10" width="50" height="40" rx="8" fill="url(#detailed-logo-gradient)" filter="url(#shadow)"/>
    
    <!-- Lettre S stylisée -->
    <text x="30" y="35" font-family="serif" font-size="24" fill="white" text-anchor="middle" font-weight="bold">S</text>
    
    <!-- Texte "SubventionsCI" -->
    <text x="65" y="25" font-family="sans-serif" font-size="14" fill="url(#text-gradient)" font-weight="600">Subventions</text>
    <text x="65" y="40" font-family="sans-serif" font-size="12" fill="var(--color-light-text-soft)" font-weight="400">Côte d'Ivoire</text>
    
    <!-- Éléments décoratifs -->
    <circle cx="180" cy="15" r="3" fill="var(--color-orange-ci)" opacity="0.6"/>
    <circle cx="190" cy="25" r="2" fill="var(--color-vert-ci)" opacity="0.7"/>
    <circle cx="185" cy="35" r="2.5" fill="var(--color-orange-ci)" opacity="0.5"/>
  </svg>
</template>

<script setup>
defineProps({
  width: {
    type: [String, Number],
    default: 200
  },
  height: {
    type: [String, Number],
    default: 60
  }
})
</script>
