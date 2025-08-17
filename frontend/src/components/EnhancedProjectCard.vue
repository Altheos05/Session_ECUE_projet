<template>
  <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden project-card">
    <!-- En-tête avec statut -->
    <div class="relative">
      <div class="h-48 bg-gradient-to-br from-orange-100 to-vert-100 flex items-center justify-center">
        <component 
          :is="getCategoryIcon(projet.categorie)" 
          class="w-16 h-16 text-gray-400"
        />
      </div>
      <div class="absolute top-3 right-3">
        <span 
          class="px-3 py-1 text-xs font-semibold rounded-full"
          :class="getStatusClass(projet.statut)"
        >
          {{ getStatusLabel(projet.statut) }}
        </span>
      </div>
      <div v-if="peutVoter" class="absolute top-3 left-3">
        <button
          @click.stop="$emit('voter', projet.id)"
          class="w-8 h-8 rounded-full flex items-center justify-center transition-all duration-200"
          :class="estSelectionne ? 'bg-green-500 text-white' : 'bg-white text-gray-400 hover:bg-green-50 hover:text-green-500'"
        >
          <CheckIcon v-if="estSelectionne" class="w-5 h-5" />
          <PlusIcon v-else class="w-5 h-5" />
        </button>
      </div>
    </div>

    <!-- Contenu -->
    <div class="p-6">
      <!-- Titre et quartier -->
      <div class="mb-3">
        <h3 class="text-lg font-semibold text-gray-900 mb-1 line-clamp-2">
          {{ projet.titre }}
        </h3>
        <div class="flex items-center text-sm text-gray-500">
          <MapPinIcon class="w-4 h-4 mr-1" />
          {{ projet.quartier }}
        </div>
      </div>

      <!-- Description -->
      <p class="text-gray-600 text-sm mb-4 line-clamp-3">
        {{ projet.description }}
      </p>

      <!-- Métadonnées -->
      <div class="space-y-2 mb-4">
        <!-- Coût -->
        <div class="flex items-center justify-between">
          <span class="text-sm text-gray-500">Coût estimé</span>
          <span class="font-semibold text-orange-ci">{{ formatBudget(projet.cout_estime) }}</span>
        </div>

        <!-- Votes (si applicable) -->
        <div v-if="projet.nombre_votes !== undefined" class="flex items-center justify-between">
          <span class="text-sm text-gray-500">Votes reçus</span>
          <div class="flex items-center">
            <HandRaisedIcon class="w-4 h-4 text-blue-500 mr-1" />
            <span class="font-medium text-blue-600">{{ projet.nombre_votes || 0 }}</span>
          </div>
        </div>

        <!-- Commentaires (si applicable) -->
        <div v-if="projet.nombre_commentaires !== undefined" class="flex items-center justify-between">
          <span class="text-sm text-gray-500">Commentaires</span>
          <div class="flex items-center">
            <ChatBubbleLeftIcon class="w-4 h-4 text-gray-500 mr-1" />
            <span class="font-medium text-gray-600">{{ projet.nombre_commentaires || 0 }}</span>
          </div>
        </div>

        <!-- Date de soumission -->
        <div class="flex items-center justify-between">
          <span class="text-sm text-gray-500">Soumis le</span>
          <span class="text-sm text-gray-700">{{ formatDate(projet.date_soumission) }}</span>
        </div>
      </div>

      <!-- Catégorie -->
      <div class="mb-4">
        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
          <component :is="getCategoryIcon(projet.categorie)" class="w-3 h-3 mr-1" />
          {{ getCategoryLabel(projet.categorie) }}
        </span>
      </div>

      <!-- Actions -->
      <div class="flex space-x-2">
        <button
          @click="$emit('voirDetails', projet)"
          class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium transition-colors duration-200"
        >
          Voir détails
        </button>
        <button
          v-if="peutVoter"
          @click="$emit('voter', projet.id)"
          class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200"
          :class="estSelectionne 
            ? 'bg-red-100 hover:bg-red-200 text-red-700' 
            : 'bg-green-100 hover:bg-green-200 text-green-700'"
        >
          {{ estSelectionne ? 'Retirer' : 'Voter' }}
        </button>
      </div>
    </div>

    <!-- Indicateur de sélection -->
    <div v-if="estSelectionne" class="absolute inset-0 border-2 border-green-500 rounded-xl pointer-events-none"></div>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import {
  MapPinIcon,
  HandRaisedIcon,
  ChatBubbleLeftIcon,
  CheckIcon,
  PlusIcon,
  BuildingOfficeIcon,
  AcademicCapIcon,
  HeartIcon,
  GlobeAltIcon,
  TrophyIcon,
  MusicalNoteIcon,
  BanknotesIcon,
  ShieldCheckIcon
} from '@heroicons/vue/24/outline'

const props = defineProps({
  projet: {
    type: Object,
    required: true
  },
  estSelectionne: {
    type: Boolean,
    default: false
  },
  peutVoter: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['voter', 'voirDetails'])

// Computed
const categories = {
  'infrastructure': { label: 'Infrastructure', icon: BuildingOfficeIcon },
  'education': { label: 'Éducation', icon: AcademicCapIcon },
  'sante': { label: 'Santé', icon: HeartIcon },
  'environnement': { label: 'Environnement', icon: GlobeAltIcon },
  'sport': { label: 'Sport', icon: TrophyIcon },
  'culture': { label: 'Culture', icon: MusicalNoteIcon },
  'economie': { label: 'Économie', icon: BanknotesIcon },
  'securite': { label: 'Sécurité', icon: ShieldCheckIcon }
}

const statuts = {
  'soumis': { label: 'Soumis', class: 'bg-blue-100 text-blue-800' },
  'en_verification': { label: 'En vérification', class: 'bg-yellow-100 text-yellow-800' },
  'valide': { label: 'Validé', class: 'bg-green-100 text-green-800' },
  'refuse': { label: 'Refusé', class: 'bg-red-100 text-red-800' }
}

// Méthodes
const formatBudget = (montant) => {
  if (!montant) return '0 FCFA'
  if (montant >= 1000000) {
    return `${(montant / 1000000).toFixed(1)}M FCFA`
  }
  return new Intl.NumberFormat('fr-FR').format(montant) + ' FCFA'
}

const formatDate = (dateString) => {
  if (!dateString) return 'Non défini'
  const date = new Date(dateString)
  return date.toLocaleDateString('fr-FR', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric'
  })
}

const getCategoryIcon = (categorie) => {
  return categories[categorie]?.icon || BuildingOfficeIcon
}

const getCategoryLabel = (categorie) => {
  return categories[categorie]?.label || 'Autre'
}

const getStatusClass = (statut) => {
  return statuts[statut]?.class || 'bg-gray-100 text-gray-800'
}

const getStatusLabel = (statut) => {
  return statuts[statut]?.label || 'Inconnu'
}
</script>

<style scoped>
.project-card {
  position: relative;
}

.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.line-clamp-3 {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

/* Animation pour la sélection */
.project-card:hover {
  transform: translateY(-2px);
}

/* Effet de survol pour les boutons */
button {
  transition: all 0.2s ease;
}

button:hover {
  transform: scale(1.02);
}

/* Responsive design */
@media (max-width: 640px) {
  .p-6 {
    padding: 1rem;
  }
  
  .h-48 {
    height: 8rem;
  }
}
</style>
