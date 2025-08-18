<template>
  <div class="service-icon-wrapper">
    <div class="w-12 h-12 bg-gradient-to-r from-orange-ci to-vert-ci rounded-lg flex items-center justify-center pulse-glow-orange">
      <component :is="icon" class="w-6 h-6 text-white" />
    </div>
  </div>
</template>

<script setup>
defineProps({
  icon: {
    type: [Object, Function],
    required: true
  }
})
</script>

<style scoped>
.service-icon-wrapper {
  display: flex;
  justify-content: center;
  align-items: center;
}
</style>
