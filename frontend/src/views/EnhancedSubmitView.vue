<template>
  <div class="min-h-screen bg-gradient-to-br from-orange-50 to-vert-50">
    <div class="container mx-auto px-4 py-8">
      <!-- En-tête -->
      <div class="text-center mb-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Soumettre un Projet</h1>
        <p class="text-lg text-gray-600 max-w-3xl mx-auto">
          Proposez votre idée de projet pour améliorer votre quartier et votre commune d'Abidjan. 
          Votre proposition sera étudiée par nos services avant d'être soumise au vote des citoyens.
        </p>
      </div>

      <!-- Conseils pour un bon projet -->
      <div class="max-w-4xl mx-auto mb-8">
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
          <div class="flex items-start">
            <InformationCircleIcon class="w-6 h-6 text-blue-600 mt-1 mr-3 flex-shrink-0" />
            <div>
              <h3 class="text-lg font-semibold text-blue-900 mb-3">
                Conseils pour un bon projet
              </h3>
              <ul class="space-y-2 text-blue-800">
                <li class="flex items-start">
                  <span class="w-2 h-2 bg-blue-600 rounded-full mr-3 mt-2 flex-shrink-0"></span>
                  Décrivez clairement l'objectif et les bénéfices pour la commune
                </li>
                <li class="flex items-start">
                  <span class="w-2 h-2 bg-blue-600 rounded-full mr-3 mt-2 flex-shrink-0"></span>
                  Estimez le coût de manière réaliste en vous renseignant sur les prix du marché
                </li>
                <li class="flex items-start">
                  <span class="w-2 h-2 bg-blue-600 rounded-full mr-3 mt-2 flex-shrink-0"></span>
                  Précisez la localisation exacte et les quartiers concernés
                </li>
                <li class="flex items-start">
                  <span class="w-2 h-2 bg-blue-600 rounded-full mr-3 mt-2 flex-shrink-0"></span>
                  Expliquez pourquoi ce projet est prioritaire pour votre communauté
                </li>
                <li class="flex items-start">
                  <span class="w-2 h-2 bg-blue-600 rounded-full mr-3 mt-2 flex-shrink-0"></span>
                  Mentionnez le nombre approximatif de bénéficiaires directs
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>

      <!-- Formulaire principal -->
      <div class="max-w-4xl mx-auto">
        <form @submit.prevent="soumettreProjet" class="bg-white rounded-xl shadow-lg p-8">
          <!-- Informations de base -->
          <div class="mb-8">
            <h2 class="text-2xl font-semibold text-gray-900 mb-6 flex items-center">
              <DocumentTextIcon class="w-6 h-6 mr-2 text-orange-ci" />
              Informations générales
            </h2>

            <!-- Titre du projet -->
            <div class="mb-6">
              <label for="titre" class="block text-sm font-medium text-gray-700 mb-2">
                Titre du projet <span class="text-red-500">*</span>
              </label>
              <input
                id="titre"
                v-model="formulaire.titre"
                type="text"
                required
                maxlength="100"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-ci focus:border-transparent transition-colors duration-200"
                placeholder="Ex: Construction d'un terrain de sport à Yopougon"
                :class="{ 'border-red-500': erreurs.titre }"
              />
              <div class="flex justify-between mt-1">
                <span v-if="erreurs.titre" class="text-red-500 text-sm">{{ erreurs.titre }}</span>
                <span class="text-gray-400 text-sm">{{ formulaire.titre.length }}/100 caractères</span>
              </div>
            </div>

            <!-- Catégorie -->
            <div class="mb-6">
              <label for="categorie" class="block text-sm font-medium text-gray-700 mb-2">
                Catégorie <span class="text-red-500">*</span>
              </label>
              <select
                id="categorie"
                v-model="formulaire.categorie"
                required
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-ci focus:border-transparent transition-colors duration-200"
                :class="{ 'border-red-500': erreurs.categorie }"
              >
                <option value="">Sélectionnez une catégorie</option>
                <option v-for="cat in categories" :key="cat.value" :value="cat.value">
                  {{ cat.label }}
                </option>
              </select>
              <span v-if="erreurs.categorie" class="text-red-500 text-sm">{{ erreurs.categorie }}</span>
            </div>

            <!-- Quartier -->
            <div class="mb-6">
              <label for="quartier" class="block text-sm font-medium text-gray-700 mb-2">
                Quartier principal concerné <span class="text-red-500">*</span>
              </label>
              <select
                id="quartier"
                v-model="formulaire.quartier"
                required
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-ci focus:border-transparent transition-colors duration-200"
                :class="{ 'border-red-500': erreurs.quartier }"
              >
                <option value="">Sélectionnez un quartier</option>
                <option v-for="quartier in quartiers" :key="quartier" :value="quartier">
                  {{ quartier }}
                </option>
              </select>
              <span v-if="erreurs.quartier" class="text-red-500 text-sm">{{ erreurs.quartier }}</span>
            </div>
          </div>

          <!-- Description détaillée -->
          <div class="mb-8">
            <h2 class="text-2xl font-semibold text-gray-900 mb-6 flex items-center">
              <ChatBubbleLeftRightIcon class="w-6 h-6 mr-2 text-orange-ci" />
              Description du projet
            </h2>

            <div class="mb-6">
              <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                Description détaillée <span class="text-red-500">*</span>
              </label>
              <textarea
                id="description"
                v-model="formulaire.description"
                required
                rows="6"
                maxlength="1000"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-ci focus:border-transparent transition-colors duration-200 resize-vertical"
                placeholder="Décrivez votre projet en détail : objectifs, bénéficiaires, impact attendu, localisation précise..."
                :class="{ 'border-red-500': erreurs.description }"
              ></textarea>
              <div class="flex justify-between mt-1">
                <span v-if="erreurs.description" class="text-red-500 text-sm">{{ erreurs.description }}</span>
                <span class="text-gray-400 text-sm">{{ formulaire.description.length }}/1000 caractères</span>
              </div>
            </div>

            <!-- Justification et priorité -->
            <div class="mb-6">
              <label for="justification" class="block text-sm font-medium text-gray-700 mb-2">
                Justification et priorité <span class="text-red-500">*</span>
              </label>
              <textarea
                id="justification"
                v-model="formulaire.justification"
                required
                rows="4"
                maxlength="500"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-ci focus:border-transparent transition-colors duration-200 resize-vertical"
                placeholder="Expliquez pourquoi ce projet est prioritaire et urgent pour votre communauté..."
                :class="{ 'border-red-500': erreurs.justification }"
              ></textarea>
              <div class="flex justify-between mt-1">
                <span v-if="erreurs.justification" class="text-red-500 text-sm">{{ erreurs.justification }}</span>
                <span class="text-gray-400 text-sm">{{ formulaire.justification.length }}/500 caractères</span>
              </div>
            </div>
          </div>

          <!-- Budget et impact -->
          <div class="mb-8">
            <h2 class="text-2xl font-semibold text-gray-900 mb-6 flex items-center">
              <CurrencyDollarIcon class="w-6 h-6 mr-2 text-orange-ci" />
              Budget et impact
            </h2>

            <div class="grid md:grid-cols-2 gap-6">
              <!-- Coût estimé -->
              <div>
                <label for="cout_estime" class="block text-sm font-medium text-gray-700 mb-2">
                  Coût estimé (FCFA) <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                  <input
                    id="cout_estime"
                    v-model.number="formulaire.cout_estime"
                    type="number"
                    required
                    min="500000"
                    :max="budgetMaximal"
                    step="50000"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-ci focus:border-transparent transition-colors duration-200"
                    placeholder="Ex: 5000000"
                    :class="{ 'border-red-500': erreurs.cout_estime }"
                  />
                  <span class="absolute right-3 top-3 text-gray-500 text-sm">FCFA</span>
                </div>
                <div class="mt-1">
                  <span v-if="erreurs.cout_estime" class="text-red-500 text-sm block">{{ erreurs.cout_estime }}</span>
                  <span class="text-gray-400 text-sm">
                    Budget disponible: {{ formatBudget(budgetDisponible) }}
                  </span>
                </div>
              </div>

              <!-- Nombre de bénéficiaires -->
              <div>
                <label for="beneficiaires" class="block text-sm font-medium text-gray-700 mb-2">
                  Nombre approximatif de bénéficiaires
                </label>
                <input
                  id="beneficiaires"
                  v-model.number="formulaire.beneficiaires"
                  type="number"
                  min="1"
                  max="1000000"
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-ci focus:border-transparent transition-colors duration-200"
                  placeholder="Ex: 500"
                />
                <span class="text-gray-400 text-sm mt-1 block">Estimation du nombre de personnes directement impactées</span>
              </div>
            </div>

            <!-- Indicateur de budget -->
            <div class="mt-6 p-4 bg-gray-50 rounded-lg">
              <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-gray-700">Utilisation du budget</span>
                <span class="text-sm text-gray-600">
                  {{ formatBudget(formulaire.cout_estime || 0) }} / {{ formatBudget(budgetMaximal) }}
                </span>
              </div>
              <div class="w-full bg-gray-200 rounded-full h-2">
                <div 
                  class="h-2 rounded-full transition-all duration-300"
                  :class="{
                    'bg-green-500': pourcentageBudget <= 50,
                    'bg-yellow-500': pourcentageBudget > 50 && pourcentageBudget <= 80,
                    'bg-red-500': pourcentageBudget > 80
                  }"
                  :style="{ width: Math.min(pourcentageBudget, 100) + '%' }"
                ></div>
              </div>
              <span class="text-xs text-gray-500 mt-1 block">{{ pourcentageBudget.toFixed(1) }}% du budget maximal</span>
            </div>
          </div>

          <!-- Actions -->
          <div class="flex flex-col sm:flex-row gap-4 justify-end pt-6 border-t border-gray-200">
            <button
              type="button"
              @click="reinitialiserFormulaire"
              class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition-colors duration-200"
            >
              Réinitialiser
            </button>
            <button
              type="submit"
              :disabled="chargement || !formulaireValide"
              class="px-8 py-3 bg-gradient-to-r from-orange-ci to-vert-ci text-white font-semibold rounded-lg hover:shadow-lg transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed flex items-center"
            >
              <span v-if="chargement" class="mr-2">
                <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
              </span>
              {{ chargement ? 'Soumission...' : 'Soumettre le projet' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { projetsAPI, statistiquesAPI } from '@/services/api'
import {
  DocumentTextIcon,
  ChatBubbleLeftRightIcon,
  CurrencyDollarIcon,
  InformationCircleIcon
} from '@heroicons/vue/24/outline'

const router = useRouter()
const authStore = useAuthStore()

// État réactif
const chargement = ref(false)
const budgetDisponible = ref(50000000) // 50M FCFA par défaut
const budgetMaximal = ref(25000000) // 25M FCFA max par projet

const formulaire = ref({
  titre: '',
  description: '',
  justification: '',
  cout_estime: null,
  categorie: '',
  quartier: '',
  beneficiaires: null
})

const erreurs = ref({})

// Données de référence
const categories = [
  { value: 'infrastructure', label: 'Infrastructure et Voirie' },
  { value: 'education', label: 'Éducation et Formation' },
  { value: 'sante', label: 'Santé et Social' },
  { value: 'environnement', label: 'Environnement et Cadre de Vie' },
  { value: 'sport', label: 'Sport et Loisirs' },
  { value: 'culture', label: 'Culture et Patrimoine' },
  { value: 'economie', label: 'Développement Économique' },
  { value: 'securite', label: 'Sécurité et Éclairage Public' }
]

const quartiers = [
  'Abobo', 'Adjamé', 'Attécoubé', 'Cocody', 'Koumassi', 
  'Marcory', 'Plateau', 'Port-Bouët', 'Treichville', 'Yopougon'
]

// Computed
const pourcentageBudget = computed(() => {
  if (!formulaire.value.cout_estime || !budgetMaximal.value) return 0
  return (formulaire.value.cout_estime / budgetMaximal.value) * 100
})

const formulaireValide = computed(() => {
  return formulaire.value.titre.trim() &&
         formulaire.value.description.trim() &&
         formulaire.value.justification.trim() &&
         formulaire.value.cout_estime &&
         formulaire.value.categorie &&
         formulaire.value.quartier &&
         Object.keys(erreurs.value).length === 0
})

// Méthodes
const formatBudget = (montant) => {
  if (!montant) return '0 FCFA'
  return new Intl.NumberFormat('fr-FR').format(montant) + ' FCFA'
}

const validerFormulaire = () => {
  erreurs.value = {}

  // Validation du titre
  if (!formulaire.value.titre.trim()) {
    erreurs.value.titre = 'Le titre est requis'
  } else if (formulaire.value.titre.length < 10) {
    erreurs.value.titre = 'Le titre doit contenir au moins 10 caractères'
  }

  // Validation de la description
  if (!formulaire.value.description.trim()) {
    erreurs.value.description = 'La description est requise'
  } else if (formulaire.value.description.length < 50) {
    erreurs.value.description = 'La description doit contenir au moins 50 caractères'
  }

  // Validation de la justification
  if (!formulaire.value.justification.trim()) {
    erreurs.value.justification = 'La justification est requise'
  } else if (formulaire.value.justification.length < 30) {
    erreurs.value.justification = 'La justification doit contenir au moins 30 caractères'
  }

  // Validation du coût
  if (!formulaire.value.cout_estime) {
    erreurs.value.cout_estime = 'Le coût estimé est requis'
  } else if (formulaire.value.cout_estime < 500000) {
    erreurs.value.cout_estime = 'Le coût minimum est de 500 000 FCFA'
  } else if (formulaire.value.cout_estime > budgetMaximal.value) {
    erreurs.value.cout_estime = `Le coût ne peut pas dépasser ${formatBudget(budgetMaximal.value)}`
  }

  // Validation de la catégorie
  if (!formulaire.value.categorie) {
    erreurs.value.categorie = 'La catégorie est requise'
  }

  // Validation du quartier
  if (!formulaire.value.quartier) {
    erreurs.value.quartier = 'Le quartier est requis'
  }

  return Object.keys(erreurs.value).length === 0
}

const soumettreProjet = async () => {
  if (!validerFormulaire()) {
    return
  }

  try {
    chargement.value = true

    const projetData = {
      ...formulaire.value,
      utilisateur_id: authStore.user.id,
      statut: 'soumis'
    }

    const response = await projetsAPI.soumettre(projetData)

    if (response.success) {
      // Notification de succès
      window.dispatchEvent(new CustomEvent('show-notification', {
        detail: {
          type: 'success',
          message: 'Votre projet a été soumis avec succès ! Il sera examiné par nos services avant d\'être mis au vote.',
          title: 'Projet soumis',
          duration: 5000
        }
      }))

      // Redirection vers la liste des projets
      router.push('/citizen/projects')
    } else {
      throw new Error(response.message || 'Erreur lors de la soumission')
    }
  } catch (error) {
    console.error('Erreur soumission projet:', error)
    window.dispatchEvent(new CustomEvent('show-notification', {
      detail: {
        type: 'error',
        message: 'Une erreur est survenue lors de la soumission. Veuillez réessayer.',
        title: 'Erreur de soumission'
      }
    }))
  } finally {
    chargement.value = false
  }
}

const reinitialiserFormulaire = () => {
  formulaire.value = {
    titre: '',
    description: '',
    justification: '',
    cout_estime: null,
    categorie: '',
    quartier: '',
    beneficiaires: null
  }
  erreurs.value = {}
}

// Charger les données au montage
onMounted(async () => {
  try {
    const statsResponse = await statistiquesAPI.obtenirGenerales()
    if (statsResponse.success && statsResponse.data.budget_disponible) {
      budgetDisponible.value = statsResponse.data.budget_disponible
    }
  } catch (error) {
    console.warn('Erreur chargement budget:', error)
  }
})
</script>

<style scoped>
/* Animations pour le formulaire */
.form-section {
  animation: fadeInUp 0.6s ease-out;
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Styles pour les champs de formulaire */
input:focus, textarea:focus, select:focus {
  box-shadow: 0 0 0 3px rgba(251, 146, 60, 0.1);
}

/* Animation pour la barre de progression du budget */
.budget-bar {
  transition: width 0.3s ease-in-out;
}

/* Responsive design */
@media (max-width: 640px) {
  .container {
    padding-left: 1rem;
    padding-right: 1rem;
  }
}
</style>
