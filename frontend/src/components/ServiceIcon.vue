<template>
  <div class="service-icon-wrapper">
    <i 
      :class="[icon, 'service-icon text-3xl text-orange-ci transition-all duration-300']"
    ></i>
  </div>
</template>

<script setup>
defineProps({
  icon: {
    type: String,
    required: true
  }
})
</script>

<style scoped>
.service-icon {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 120px;
  height: 120px;
  background: linear-gradient(135deg, oklch(0.75 0.15 45), oklch(0.65 0.15 145));
  border-radius: 50%;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
  transition: all 0.3s ease;
}

.service-icon:hover {
  transform: translateY(-5px);
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

.service-icon-element {
  font-size: 3rem;
  color: white;
}

@media (max-width: 768px) {
  .service-icon {
    width: 80px;
    height: 80px;
  }
  
  .service-icon-element {
    font-size: 2rem;
  }
}
</style>
