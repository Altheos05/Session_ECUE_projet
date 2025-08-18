<template>
  <div class="container mx-auto px-4 py-8">
    <div v-if="loading" class="text-center py-12">
      <p class="text-gray-600">Chargement du projet...</p>
    </div>
    <div v-else-if="!project" class="text-center py-12">
      <p class="text-red-500">Impossible de charger les détails du projet.</p>
    </div>
    <div v-else>
      <h1 class="text-3xl font-bold text-gray-800">{{ project.titre }}</h1>
      <p class="text-gray-500 mt-2">Détails du projet à venir...</p>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute();
const loading = ref(true);
const project = ref(null);
const projectId = route.params.id;

const fetchProjectDetails = async () => {
  loading.value = true;
  try {
    const response = await fetch(`http://localhost/budget-participatif-municipal/backend/api/projets.php?id=${projectId}`);
    const result = await response.json();
    if (response.ok) {
      project.value = result;
    } else {
      project.value = null;
    }
  } catch (error) {
    project.value = null;
  } finally {
    loading.value = false;
  }
};

onMounted(() => {
  fetchProjectDetails();
});
</script>
