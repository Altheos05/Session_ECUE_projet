<template>
  <div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Dashboard Administrateur</h1>

    <!-- Cartes de statistiques -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
      <StatCard title="Actions Aujourd'hui" :value="stats.actions_aujourdhui || 0" />
      <StatCard title="Utilisateurs Actifs (7j)" :value="stats.utilisateurs_actifs || 0" />
      <StatCard title="Actions Critiques (30j)" :value="stats.actions_critiques || 0" />
      <StatCard title="Actions Annulées (30j)" :value="stats.actions_annulees || 0" />
    </div>

    <!-- Journal d'activité -->
    <div class="bg-white rounded-lg shadow-sm p-6">
      <h2 class="text-xl font-semibold mb-4">Journal d'Activité Récent</h2>
      
      <div v-if="loading" class="text-center">
        <p>Chargement du journal d'activité...</p>
      </div>

      <div v-else-if="activities.length === 0" class="text-center text-gray-500">
        <p>Aucune activité enregistrée.</p>
      </div>

      <div v-else class="overflow-x-auto">
        <table class="min-w-full bg-white">
          <thead class="bg-gray-100">
            <tr>
              <th class="py-2 px-4 text-left text-sm font-semibold text-gray-600">Date</th>
              <th class="py-2 px-4 text-left text-sm font-semibold text-gray-600">Utilisateur</th>
              <th class="py-2 px-4 text-left text-sm font-semibold text-gray-600">Action</th>
              <th class="py-2 px-4 text-left text-sm font-semibold text-gray-600">Description</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="activity in activities" :key="activity.id" class="border-b">
              <td class="py-2 px-4 text-sm">{{ new Date(activity.date_action).toLocaleString() }}</td>
              <td class="py-2 px-4 text-sm">{{ activity.utilisateur }} ({{ activity.role }})</td>
              <td class="py-2 px-4 text-sm"><span class="bg-gray-200 px-2 py-0.5 rounded-full">{{ activity.type_action }}</span></td>
              <td class="py-2 px-4 text-sm">{{ activity.description }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import StatCard from '@/components/ui/StatCard.vue'

const loading = ref(true)
const activities = ref([])
const stats = ref({})

const fetchActivities = async () => {
  try {
    const response = await fetch('http://localhost/budget-participatif-municipal/backend/api/journal_activite.php');
    const result = await response.json();
    if (response.ok && result.success) {
      activities.value = result.data;
    }
  } catch (error) {
    console.error('Erreur réseau (activités):', error);
  }
}

const fetchStats = async () => {
  try {
    const response = await fetch('http://localhost/budget-participatif-municipal/backend/api/journal_activite.php?action=statistiques');
    const result = await response.json();
    if (response.ok && result.success) {
      stats.value = result.data;
    }
  } catch (error) {
    console.error('Erreur réseau (statistiques):', error);
  }
}

onMounted(async () => {
  loading.value = true;
  await Promise.all([
    fetchActivities(),
    fetchStats()
  ]);
  loading.value = false;
});
</script>
