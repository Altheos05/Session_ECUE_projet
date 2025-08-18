<template>
  <svg :width="size" :height="size" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg">
    <defs>
      <linearGradient id="logo-gradient" x1="0%" y1="50%" x2="100%" y2="50%">
        <stop offset="0%" stop-color="var(--color-orange-ci)" />
        <stop offset="100%" stop-color="var(--color-vert-ci)" />
      </linearGradient>
    </defs>
    <rect width="40" height="40" rx="8" fill="url(#logo-gradient)"/>
    <text x="20" y="26" font-family="sans-serif" font-size="20" fill="white" text-anchor="middle" font-weight="bold">S</text>
  </svg>
</template>

<script setup>
defineProps({
  size: {
    type: [String, Number],
    default: 40
  }
})
</script>
