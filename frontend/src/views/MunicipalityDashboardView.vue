<template>
  <div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Dashboard Municipalité</h1>
    
    <div class="bg-white rounded-lg shadow-sm p-6">
      <h2 class="text-xl font-semibold mb-4">Comptes Citoyens en Attente de Validation</h2>
      
      <div v-if="loading" class="text-center">
        <p>Chargement des utilisateurs...</p>
      </div>

      <div v-else-if="usersToValidate.length === 0" class="text-center text-gray-500">
        <p>Aucun compte n'est actuellement en attente de validation.</p>
      </div>

      <div v-else class="overflow-x-auto">
        <table class="min-w-full bg-white">
          <thead class="bg-gray-100">
            <tr>
              <th class="py-2 px-4 text-left text-sm font-semibold text-gray-600">Nom</th>
              <th class="py-2 px-4 text-left text-sm font-semibold text-gray-600">Email</th>
              <th class="py-2 px-4 text-left text-sm font-semibold text-gray-600">Date d'inscription</th>
              <th class="py-2 px-4 text-center text-sm font-semibold text-gray-600">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="user in usersToValidate" :key="user.id" class="border-b">
              <td class="py-2 px-4">{{ user.nom }} {{ user.prenom }}</td>
              <td class="py-2 px-4">{{ user.email }}</td>
              <td class="py-2 px-4">{{ user.date_inscription }}</td>
              <td class="py-2 px-4 text-center">
                <button @click="validateAccount(user.id)" class="bg-green-500 text-white px-3 py-1 rounded-md text-sm hover:bg-green-600">Valider</button>
                <!-- Ajouter un bouton pour voir les détails/documents -->
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'

const loading = ref(true)
const usersToValidate = ref([])
const authStore = useAuthStore()

const fetchUsersToValidate = async () => {
  loading.value = true
  try {
    const response = await fetch('http://localhost/budget-participatif-municipal/backend/api/utilisateurs.php?action=en_attente');
    const result = await response.json();
    if (response.ok && result.success) {
      usersToValidate.value = result.data;
    } else {
      console.error('Erreur de récupération:', result.error);
    }
  } catch (error) {
    console.error('Erreur réseau:', error);
  } finally {
    loading.value = false
  }
}

const validateAccount = async (userId) => {
  if (!confirm('Voulez-vous vraiment valider ce compte ?')) return;

  try {
    const response = await fetch('http://localhost/budget-participatif-municipal/backend/api/utilisateurs.php?action=valider_compte', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ 
        utilisateur_id: userId, 
        validateur_id: authStore.user.id // Assumer que l'ID du validateur est dans le store
      }),
    });
    const result = await response.json();
    if (response.ok && result.success) {
      alert('Compte validé avec succès !');
      fetchUsersToValidate(); // Rafraîchir la liste
    } else {
      alert(`Erreur: ${result.error}`);
    }
  } catch (error) {
    alert('Erreur réseau lors de la validation.');
  }
}

onMounted(() => {
  fetchUsersToValidate();
});
</script>