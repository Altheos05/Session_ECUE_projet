<template>
  <div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold text-gray-800">Validation des Projets</h1>
      <p class="text-gray-600">Commune de Cocody</p>
    </div>

    <!-- Filtres -->
    <div class="mb-6 p-4 bg-white rounded-lg shadow-sm">
      <form @submit.prevent="applyFilters" class="grid md:grid-cols-4 gap-4 items-end">
        <div>
          <label for="status-filter" class="block text-sm font-medium text-gray-700">Statut</label>
          <select v-model="filters.statut" id="status-filter" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
            <option value="">Tous</option>
            <option value="soumis">Soumis</option>
            <option value="en_verification">En vérification</option>
            <option value="valide">Validé</option>
            <option value="refuse">Refusé</option>
          </select>
        </div>
        <div>
          <label for="quartier-filter" class="block text-sm font-medium text-gray-700">Quartier</label>
          <select v-model="filters.quartier" id="quartier-filter" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
            <option value="">Tous</option>
            <option v-for="quartier in quartiers" :key="quartier" :value="quartier">{{ quartier }}</option>
          </select>
        </div>
        <div>
          <label for="search-filter" class="block text-sm font-medium text-gray-700">Recherche</label>
          <input type="text" v-model="filters.recherche" id="search-filter" placeholder="Titre, description..." class="mt-1 block w-full py-2 px-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
        </div>
        <div class="flex items-end">
          <button type="submit" class="w-full bg-orange-500 text-white px-4 py-2 rounded-md hover:bg-orange-600 flex items-center justify-center">
            <svg v-if="loading" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Filtrer
          </button>
        </div>
      </form>
    </div>

    <!-- Indicateur de chargement global -->
    <div v-if="loading" class="text-center py-12">
      <p class="text-gray-600">Chargement des projets...</p>
    </div>

    <!-- Grille des projets -->
    <div v-else-if="projects.length > 0" class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div v-for="project in projects" :key="project.id" class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 flex flex-col">
        <div class="p-6 flex-grow">
          <div class="flex justify-between items-start mb-2">
            <h3 class="text-xl font-semibold text-gray-800 pr-2">{{ project.titre }}</h3>
            <span :class="statusBadgeClass(project.statut)" class="text-xs font-semibold px-2.5 py-0.5 rounded-full flex-shrink-0">{{ project.statut }}</span>
          </div>
          <p class="text-sm text-gray-500 mb-4">Par {{ project.nom_utilisateur }} ({{ project.quartier }})</p>
          <p class="text-gray-700 text-sm mb-4 h-24 overflow-hidden text-ellipsis">
            {{ project.description }}
          </p>
        </div>
        <div class="border-t border-gray-200 p-4 bg-gray-50">
          <router-link :to="`/dashboard/projet/${project.id}`" class="text-orange-500 hover:text-orange-700 font-semibold text-sm">
            Voir les détails &rarr;
          </router-link>
        </div>
      </div>
    </div>
    
    <div v-else class="text-center py-12">
        <p class="text-gray-500">Aucun projet trouvé pour les filtres sélectionnés.</p>
    </div>

  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'

const loading = ref(true)
const projects = ref([])
const pagination = ref({})
const quartiers = ref(['Abobo', 'Adjamé', 'Attécoubé', 'Cocody', 'Koumassi', 'Marcory', 'Plateau', 'Port-Bouët', 'Treichville', 'Yopougon']);
const filters = ref({
  statut: '',
  quartier: '',
  recherche: ''
})

const fetchProjects = async () => {
  loading.value = true
  const params = new URLSearchParams(filters.value).toString()
  try {
    const response = await fetch(`http://localhost/budget-participatif-municipal/backend/api/projets.php?${params}`)
    const result = await response.json()
    if (response.ok && result.success) {
      projects.value = result.data
      pagination.value = result.pagination
    } else {
      console.error('Erreur de récupération des projets:', result.error)
      projects.value = []
    }
  } catch (error) {
    console.error('Erreur réseau lors de la récupération des projets:', error)
    projects.value = []
  } finally {
    loading.value = false
  }
}

const applyFilters = () => {
    fetchProjects();
}

const statusBadgeClass = (status) => {
  const classes = {
    soumis: 'bg-blue-100 text-blue-800',
    en_verification: 'bg-yellow-100 text-yellow-800',
    valide: 'bg-green-100 text-green-800',
    refuse: 'bg-red-100 text-red-800',
  }
  return classes[status] || 'bg-gray-100 text-gray-800'
}

onMounted(() => {
  fetchProjects()
})
</script>