<template>
  <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4 text-white">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-3">
      <h3 class="text-lg font-semibold mb-2 sm:mb-0">Mon Budget de Vote</h3>
      <div class="flex items-center space-x-4 text-sm">
        <span>{{ projetsSelectionnes.length }} projet{{ projetsSelectionnes.length > 1 ? 's' : '' }} sélectionné{{ projetsSelectionnes.length > 1 ? 's' : '' }}</span>
        <span class="font-medium">{{ formatBudget(budgetUtilise) }} / {{ formatBudget(budgetTotal) }}</span>
      </div>
    </div>

    <!-- Barre de progression -->
    <div class="relative">
      <div class="w-full bg-white/20 rounded-full h-3 overflow-hidden">
        <div 
          class="h-full transition-all duration-500 ease-out rounded-full"
          :class="[
            pourcentageUtilise <= 80 ? 'bg-green-400' : 
            pourcentageUtilise <= 100 ? 'bg-yellow-400' : 'bg-red-400'
          ]"
          :style="{ width: Math.min(pourcentageUtilise, 100) + '%' }"
        ></div>
      </div>
      
      <!-- Indicateur de dépassement -->
      <div 
        v-if="pourcentageUtilise > 100"
        class="absolute top-0 right-0 h-3 bg-red-500 rounded-r-full animate-pulse"
        :style="{ width: Math.min(pourcentageUtilise - 100, 50) + '%' }"
      ></div>
    </div>

    <!-- Informations détaillées -->
    <div class="mt-3 flex flex-col sm:flex-row sm:items-center sm:justify-between text-sm">
      <div class="flex items-center space-x-4 mb-2 sm:mb-0">
        <span class="flex items-center">
          <div class="w-3 h-3 bg-green-400 rounded-full mr-2"></div>
          Budget disponible: {{ formatBudget(Math.max(0, budgetTotal - budgetUtilise)) }}
        </span>
      </div>
      
      <div class="flex items-center space-x-2">
        <span 
          class="px-2 py-1 rounded-full text-xs font-medium"
          :class="[
            pourcentageUtilise <= 80 ? 'bg-green-500/20 text-green-100' :
            pourcentageUtilise <= 100 ? 'bg-yellow-500/20 text-yellow-100' : 'bg-red-500/20 text-red-100'
          ]"
        >
          {{ pourcentageUtilise.toFixed(1) }}% utilisé
        </span>
        
        <button
          v-if="projetsSelectionnes.length > 0"
          @click="$emit('reinitialiser')"
          class="px-3 py-1 bg-white/20 hover:bg-white/30 rounded-full text-xs font-medium transition-colors duration-200"
        >
          Réinitialiser
        </button>
      </div>
    </div>

    <!-- Message d'avertissement -->
    <div 
      v-if="pourcentageUtilise > 100"
      class="mt-3 p-3 bg-red-500/20 border border-red-400/30 rounded-lg"
    >
      <div class="flex items-center">
        <ExclamationTriangleIcon class="w-5 h-5 text-red-200 mr-2 flex-shrink-0" />
        <div class="text-sm">
          <p class="font-medium text-red-100">Budget dépassé !</p>
          <p class="text-red-200">
            Vous devez retirer {{ formatBudget(budgetUtilise - budgetTotal) }} de vos sélections pour pouvoir voter.
          </p>
        </div>
      </div>
    </div>

    <!-- Conseils -->
    <div 
      v-else-if="pourcentageUtilise > 80"
      class="mt-3 p-3 bg-yellow-500/20 border border-yellow-400/30 rounded-lg"
    >
      <div class="flex items-center">
        <LightBulbIcon class="w-5 h-5 text-yellow-200 mr-2 flex-shrink-0" />
        <div class="text-sm">
          <p class="font-medium text-yellow-100">Attention au budget</p>
          <p class="text-yellow-200">
            Il vous reste {{ formatBudget(budgetTotal - budgetUtilise) }} à allouer.
          </p>
        </div>
      </div>
    </div>

    <!-- Liste des projets sélectionnés (version compacte) -->
    <div v-if="projetsSelectionnes.length > 0 && afficherDetails" class="mt-4">
      <button
        @click="afficherListeProjets = !afficherListeProjets"
        class="flex items-center justify-between w-full text-sm font-medium text-white/90 hover:text-white transition-colors duration-200"
      >
        <span>Projets sélectionnés ({{ projetsSelectionnes.length }})</span>
        <ChevronDownIcon 
          class="w-4 h-4 transition-transform duration-200"
          :class="{ 'rotate-180': afficherListeProjets }"
        />
      </button>
      
      <div 
        v-if="afficherListeProjets"
        class="mt-2 space-y-2 max-h-40 overflow-y-auto"
      >
        <div 
          v-for="projet in projetsSelectionnesDetails"
          :key="projet.id"
          class="flex items-center justify-between bg-white/10 rounded-lg p-2 text-sm"
        >
          <div class="flex-1 min-w-0">
            <p class="font-medium text-white truncate">{{ projet.titre }}</p>
            <p class="text-white/70 text-xs">{{ projet.quartier }}</p>
          </div>
          <div class="flex items-center space-x-2 ml-2">
            <span class="font-medium text-white">{{ formatBudget(projet.cout_estime) }}</span>
            <button
              @click="$emit('retirerProjet', projet.id)"
              class="w-6 h-6 bg-red-500/20 hover:bg-red-500/40 rounded-full flex items-center justify-center transition-colors duration-200"
            >
              <XMarkIcon class="w-4 h-4 text-red-200" />
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import {
  ExclamationTriangleIcon,
  LightBulbIcon,
  ChevronDownIcon,
  XMarkIcon
} from '@heroicons/vue/24/outline'

const props = defineProps({
  budgetTotal: {
    type: Number,
    required: true
  },
  budgetUtilise: {
    type: Number,
    required: true
  },
  projetsSelectionnes: {
    type: Array,
    default: () => []
  },
  projetsSelectionnesDetails: {
    type: Array,
    default: () => []
  },
  afficherDetails: {
    type: Boolean,
    default: true
  }
})

const emit = defineEmits(['budgetDepasse', 'reinitialiser', 'retirerProjet'])

// État local
const afficherListeProjets = ref(false)

// Computed
const pourcentageUtilise = computed(() => {
  if (props.budgetTotal === 0) return 0
  return (props.budgetUtilise / props.budgetTotal) * 100
})

// Méthodes
const formatBudget = (montant) => {
  if (!montant) return '0 FCFA'
  if (montant >= 1000000) {
    return `${(montant / 1000000).toFixed(1)}M FCFA`
  }
  return new Intl.NumberFormat('fr-FR').format(montant) + ' FCFA'
}

import { watch } from 'vue'

// Watchers pour émettre l'événement de dépassement
const checkBudgetDepasse = () => {
  if (props.budgetUtilise > props.budgetTotal) {
    emit('budgetDepasse')
  }
}

// Surveiller les changements de budget
watch(() => props.budgetUtilise, checkBudgetDepasse)
</script>

<style scoped>
/* Animation pour la barre de progression */
.transition-all {
  transition-property: all;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
}

/* Scrollbar personnalisée pour la liste des projets */
.overflow-y-auto::-webkit-scrollbar {
  width: 4px;
}

.overflow-y-auto::-webkit-scrollbar-track {
  background: rgba(255, 255, 255, 0.1);
  border-radius: 2px;
}

.overflow-y-auto::-webkit-scrollbar-thumb {
  background: rgba(255, 255, 255, 0.3);
  border-radius: 2px;
}

.overflow-y-auto::-webkit-scrollbar-thumb:hover {
  background: rgba(255, 255, 255, 0.5);
}

/* Animation pour l'indicateur de dépassement */
@keyframes pulse {
  0%, 100% {
    opacity: 1;
  }
  50% {
    opacity: 0.7;
  }
}

.animate-pulse {
  animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

/* Responsive design */
@media (max-width: 640px) {
  .flex-col {
    gap: 0.5rem;
  }
  
  .space-x-4 > * + * {
    margin-left: 0.5rem;
  }
}
</style>
