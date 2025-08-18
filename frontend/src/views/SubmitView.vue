<template>
  <div class="container mx-auto px-4 py-8">
    <div class="max-w-3xl mx-auto">
      <h1 class="text-3xl font-bold text-gray-800 mb-6">Soumettre un Nouveau Projet</h1>
      
      <form @submit.prevent="submitProject" class="bg-white p-8 rounded-lg shadow-sm space-y-6">
        <div>
          <label for="titre" class="block text-sm font-medium text-gray-700">Titre du projet</label>
          <input type="text" v-model="form.titre" id="titre" class="mt-1 input-field" required>
        </div>

        <div>
          <label for="description" class="block text-sm font-medium text-gray-700">Description complète</label>
          <textarea v-model="form.description" id="description" rows="5" class="mt-1 input-field" required></textarea>
        </div>

        <div>
          <label for="justification" class="block text-sm font-medium text-gray-700">Justification (Pourquoi ce projet est-il important ?)</label>
          <textarea v-model="form.justification" id="justification" rows="3" class="mt-1 input-field" required></textarea>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
          <div>
            <label for="categorie" class="block text-sm font-medium text-gray-700">Catégorie</label>
            <select v-model="form.categorie" id="categorie" class="mt-1 input-field" required>
              <option disabled value="">Choisissez une catégorie</option>
              <option v-for="cat in categories" :key="cat" :value="cat">{{ cat }}</option>
            </select>
          </div>
          <div>
            <label for="quartier" class="block text-sm font-medium text-gray-700">Quartier concerné</label>
            <select v-model="form.quartier" id="quartier" class="mt-1 input-field" required>
              <option disabled value="">Choisissez un quartier</option>
              <option v-for="q in quartiers" :key="q" :value="q">{{ q }}</option>
            </select>
          </div>
        </div>

        <div>
          <label for="cout_estime" class="block text-sm font-medium text-gray-700">Coût estimé (en FCFA)</label>
          <input type="number" v-model="form.cout_estime" id="cout_estime" class="mt-1 input-field" required min="1000000" max="50000000">
        </div>

        <div>
          <label for="beneficiaires" class="block text-sm font-medium text-gray-700">Bénéficiaires du projet</label>
          <input type="text" v-model="form.beneficiaires" id="beneficiaires" class="mt-1 input-field" placeholder="Ex: Les enfants du quartier, les commerçants...">
        </div>

        <div class="pt-4">
          <button type="submit" :disabled="submitting" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-lg font-medium text-white bg-orange-600 hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 disabled:opacity-50">
            <svg v-if="submitting" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            {{ submitting ? 'Envoi en cours...' : 'Soumettre le projet' }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useRouter } from 'vue-router'

const authStore = useAuthStore()
const router = useRouter()

const submitting = ref(false)
const form = ref({
  titre: '',
  description: '',
  justification: '',
  cout_estime: null,
  categorie: '',
  quartier: '',
  beneficiaires: '',
  utilisateur_id: authStore.user?.id
})

const categories = ref(['infrastructure', 'education', 'sante', 'environnement', 'sport', 'culture', 'economie', 'securite']);
const quartiers = ref(['Abobo', 'Adjamé', 'Attécoubé', 'Cocody', 'Koumassi', 'Marcory', 'Plateau', 'Port-Bouët', 'Treichville', 'Yopougon']);

const submitProject = async () => {
  submitting.value = true
  try {
    const response = await fetch('http://localhost/budget-participatif-municipal/backend/api/projets.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(form.value)
    });
    const result = await response.json();
    if (response.ok && result.success) {
      alert('Projet soumis avec succès !');
      router.push('/projets'); // Rediriger vers la liste des projets
    } else {
      alert(`Erreur: ${result.error}`);
    }
  } catch (error) {
    alert('Une erreur réseau est survenue.');
  } finally {
    submitting.value = false
  }
}
</script>

<style scoped>
.input-field {
  @apply appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500 focus:z-10 sm:text-sm;
}
</style>