<template>
  <div 
    :class="[
      'placeholder-image bg-gradient-to-br from-orange-ci/20 to-vert-ci/20 rounded-lg flex flex-col items-center justify-center text-center border-2 border-dashed border-orange-ci/30',
      customClass
    ]"
    :style="{ 
      width: width || '100%', 
      height: height || '200px',
      minHeight: height || '200px'
    }"
  >
    <!-- Bootstrap Icon -->
    <i 
      v-if="icon"
      :class="[icon, 'text-4xl text-orange-ci/60 mb-3']"
    ></i>
    
    <!-- Fallback Icon if no icon provided -->
    <i 
      v-else
      class="bi bi-image text-4xl text-orange-ci/60 mb-3"
    ></i>
    
    <!-- Text -->
    <p class="text-sm font-medium text-light-text/70 px-4">
      {{ text || 'Image placeholder' }}
    </p>
  </div>
</template>

<script setup>
defineProps({
  text: {
    type: String,
    default: 'Image placeholder'
  },
  width: {
    type: String,
    default: null
  },
  height: {
    type: String,
    default: '200px'
  },
  icon: {
    type: String,
    default: null
  },
  customClass: {
    type: String,
    default: ''
  }
})
</script>

<style scoped>
.placeholder-image {
  transition: all 0.3s ease;
}

.placeholder-image:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

/* Animation classes for landing page */
.slide-left {
  animation: slideInLeft 1s ease-out;
}

.slide-right {
  animation: slideInRight 1s ease-out;
}

.zoom-in {
  animation: zoomIn 1s ease-out;
}

.float-animation {
  animation: float 3s ease-in-out infinite;
}

@keyframes slideInLeft {
  from {
    opacity: 0;
    transform: translateX(-100px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

@keyframes slideInRight {
  from {
    opacity: 0;
    transform: translateX(100px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

@keyframes zoomIn {
  from {
    opacity: 0;
    transform: scale(0.8);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}

@keyframes float {
  0%, 100% {
    transform: translateY(0px);
  }
  50% {
    transform: translateY(-10px);
  }
}

/* Positioning for hero section images */
.image-1 {
  top: 0;
  left: 0;
  z-index: 4;
}

.image-2 {
  top: 120px;
  right: 0;
  z-index: 3;
}

.image-3 {
  top: 240px;
  left: 60px;
  z-index: 2;
}

.image-4 {
  top: 360px;
  right: 40px;
  z-index: 1;
}
</style>
