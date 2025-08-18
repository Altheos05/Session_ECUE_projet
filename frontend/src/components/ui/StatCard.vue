<template>
  <div class="bg-white p-6 rounded-lg shadow-sm">
    <h3 class="text-sm font-medium text-gray-500 truncate">{{ title }}</h3>
    <div class="mt-1 text-3xl font-semibold text-gray-900">{{ value }}</div>
    <p v-if="change" class="text-sm text-gray-500 mt-1">
      <span :class="changeType === 'increase' ? 'text-green-600' : 'text-red-600'">
        {{ change }}
      </span>
      depuis hier
    </p>
  </div>
</template>

<script setup>

defineProps({
  title: {
    type: String,
    required: true
  },
  value: {
    type: [String, Number],
    required: true
  },
  change: {
    type: String,
    default: ''
  },
  changeType: {
    type: String,
    default: 'increase' // 'increase' or 'decrease'
  }
})
</script>
