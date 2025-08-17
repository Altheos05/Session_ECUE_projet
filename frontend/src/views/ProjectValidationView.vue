<template>
  <div class="project-validation-view min-h-screen bg-gray-50">
    <!-- En-tête -->
    <div class="bg-white shadow">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="py-6">
          <div class="flex items-center justify-between">
            <div>
              <h1 class="text-2xl font-bold text-gray-900">
                <i class="fas fa-clipboard-check me-3 text-blue-600"></i>
                Validation des Projets
              </h1>
              <p class="mt-1 text-sm text-gray-600">
                Examinez et validez les projets soumis par les citoyens
              </p>
            </div>
            <div class="flex items-center space-x-3">
              <span class="text-sm text-gray-500">
                {{ projetsEnAttente.length }} projet(s) en attente
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Statistiques rapides -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <i class="fas fa-clock text-2xl text-yellow-500"></i>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">
                    En Attente
                  </dt>
                  <dd class="text-lg font-medium text-gray-900">
                    {{ statistiques.enAttente }}
                  </dd>
                </dl>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <i class="fas fa-check-circle text-2xl text-green-500"></i>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">
                    Validés Aujourd'hui
                  </dt>
                  <dd class="text-lg font-medium text-gray-900">
                    {{ statistiques.validesAujourdhui }}
                  </dd>
                </dl>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <i class="fas fa-times-circle text-2xl text-red-500"></i>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">
                    Refusés
                  </dt>
                  <dd class="text-lg font-medium text-gray-900">
                    {{ statistiques.refuses }}
                  </dd>
                </dl>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <i class="fas fa-coins text-2xl text-blue-500"></i>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">
                    Budget Validé
                  </dt>
                  <dd class="text-lg font-medium text-gray-900">
                    {{ formatMontant(statistiques.budgetValide) }} FCFA
                  </dd>
                </dl>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Filtres -->
      <div class="bg-white shadow rounded-lg mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
          <h2 class="text-lg font-medium text-gray-900">
            <i class="fas fa-filter me-2 text-gray-600"></i>
            Filtres
          </h2>
        </div>
        
        <div class="p-6">
          <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Statut
              </label>
              <select v-model="filtres.statut" class="form-control">
                <option value="">Tous les statuts</option>
                <option value="en_attente">En attente</option>
                <option value="valide">Validé</option>
                <option value="refuse">Refusé</option>
              </select>
            </div>
            
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Quartier
              </label>
              <select v-model="filtres.quartier" class="form-control">
                <option value="">Tous les quartiers</option>
                <option value="Centre-ville">Centre-ville</option>
                <option value="Plateau">Plateau</option>
                <option value="Cocody">Cocody</option>
                <option value="Yopougon">Yopougon</option>
                <option value="Adjamé">Adjamé</option>
              </select>
            </div>
            
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Budget Min (FCFA)
              </label>
              <input
                v-model="filtres.budgetMin"
                type="number"
                placeholder="0"
                class="form-control"
              >
            </div>
            
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Budget Max (FCFA)
              </label>
              <input
                v-model="filtres.budgetMax"
                type="number"
                placeholder="1000000"
                class="form-control"
              >
            </div>
          </div>
          
          <div class="flex justify-end space-x-3 mt-4">
            <button
              @click="reinitialiserFiltres"
              class="btn btn-outline-secondary"
            >
              <i class="fas fa-times me-1"></i>
              Réinitialiser
            </button>
            <button
              @click="appliquerFiltres"
              class="btn btn-primary"
              :disabled="enCoursChargement"
            >
              <i v-if="enCoursChargement" class="fas fa-spinner fa-spin me-1"></i>
              <i v-else class="fas fa-search me-1"></i>
              Appliquer
            </button>
          </div>
        </div>
      </div>

      <!-- Liste des projets -->
      <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
          <h2 class="text-lg font-medium text-gray-900">
            <i class="fas fa-list me-2 text-gray-600"></i>
            Projets à Valider
          </h2>
          <div class="flex space-x-2">
            <button class="btn btn-outline-primary btn-sm">
              <i class="fas fa-download me-1"></i>
              Exporter
            </button>
          </div>
        </div>

        <!-- État de chargement -->
        <div v-if="enCoursChargement" class="p-8 text-center">
          <i class="fas fa-spinner fa-spin text-2xl text-gray-400 mb-2"></i>
          <p class="text-gray-500">Chargement des projets...</p>
        </div>

        <!-- Aucun projet -->
        <div v-else-if="projetsFiltres.length === 0" class="p-8 text-center">
          <i class="fas fa-inbox text-3xl text-gray-300 mb-2"></i>
          <p class="text-gray-500">Aucun projet trouvé</p>
          <p class="text-sm text-gray-400">Essayez de modifier vos filtres</p>
        </div>

        <!-- Liste des projets -->
        <div v-else class="divide-y divide-gray-200">
          <div
            v-for="projet in projetsFiltres"
            :key="projet.id"
            class="p-6"
          >
            <div class="flex items-start justify-between">
              <div class="flex-1 min-w-0">
                <!-- En-tête du projet -->
                <div class="flex items-center space-x-3 mb-3">
                  <h3 class="text-lg font-medium text-gray-900">
                    {{ projet.titre }}
                  </h3>
                  <span
                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                    :class="getStatutBadgeClass(projet.statut)"
                  >
                    {{ getStatutLabel(projet.statut) }}
                  </span>
                  <span v-if="projet.priorite === 'haute'" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                    <i class="fas fa-exclamation me-1"></i>
                    Priorité Haute
                  </span>
                </div>

                <!-- Informations du projet -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                  <div>
                    <p class="text-sm text-gray-600 mb-2">
                      <i class="fas fa-user me-2"></i>
                      <strong>Proposé par:</strong> {{ projet.proposePar }}
                    </p>
                    <p class="text-sm text-gray-600 mb-2">
                      <i class="fas fa-map-marker-alt me-2"></i>
                      <strong>Quartier:</strong> {{ projet.quartier }}
                    </p>
                    <p class="text-sm text-gray-600 mb-2">
                      <i class="fas fa-calendar me-2"></i>
                      <strong>Soumis le:</strong> {{ formatDate(projet.dateCreation) }}
                    </p>
                  </div>
                  <div>
                    <p class="text-sm text-gray-600 mb-2">
                      <i class="fas fa-coins me-2"></i>
                      <strong>Budget demandé:</strong> {{ formatMontant(projet.budget) }} FCFA
                    </p>
                    <p class="text-sm text-gray-600 mb-2">
                      <i class="fas fa-vote-yea me-2"></i>
                      <strong>Votes reçus:</strong> {{ projet.nombreVotes }}
                    </p>
                    <p class="text-sm text-gray-600 mb-2">
                      <i class="fas fa-comments me-2"></i>
                      <strong>Commentaires:</strong> {{ projet.nombreCommentaires }}
                    </p>
                  </div>
                </div>

                <!-- Description -->
                <div class="mb-4">
                  <h4 class="text-sm font-medium text-gray-900 mb-2">Description</h4>
                  <p class="text-sm text-gray-600 bg-gray-50 p-3 rounded">
                    {{ projet.description }}
                  </p>
                </div>

                <!-- Impact attendu -->
                <div class="mb-4">
                  <h4 class="text-sm font-medium text-gray-900 mb-2">Impact Attendu</h4>
                  <p class="text-sm text-gray-600 bg-blue-50 p-3 rounded">
                    {{ projet.impactAttendu }}
                  </p>
                </div>

                <!-- Évaluation technique (si disponible) -->
                <div v-if="projet.evaluationTechnique" class="mb-4">
                  <h4 class="text-sm font-medium text-gray-900 mb-2">Évaluation Technique</h4>
                  <div class="bg-yellow-50 p-3 rounded">
                    <div class="flex items-center mb-2">
                      <i class="fas fa-tools me-2 text-yellow-600"></i>
                      <span class="text-sm font-medium text-yellow-800">
                        Faisabilité: {{ projet.evaluationTechnique.faisabilite }}
                      </span>
                    </div>
                    <p class="text-sm text-yellow-700">
                      {{ projet.evaluationTechnique.commentaire }}
                    </p>
                  </div>
                </div>
              </div>

              <!-- Actions -->
              <div class="flex-shrink-0 ml-6">
                <div class="flex flex-col space-y-2">
                  <button
                    v-if="projet.statut === 'en_attente'"
                    @click="validerProjet(projet)"
                    class="btn btn-success btn-sm"
                    :disabled="enCoursValidation === projet.id"
                  >
                    <i v-if="enCoursValidation === projet.id" class="fas fa-spinner fa-spin me-1"></i>
                    <i v-else class="fas fa-check me-1"></i>
                    Valider
                  </button>
                  
                  <button
                    v-if="projet.statut === 'en_attente'"
                    @click="refuserProjet(projet)"
                    class="btn btn-danger btn-sm"
                    :disabled="enCoursValidation === projet.id"
                  >
                    <i v-if="enCoursValidation === projet.id" class="fas fa-spinner fa-spin me-1"></i>
                    <i v-else class="fas fa-times me-1"></i>
                    Refuser
                  </button>
                  
                  <button
                    @click="voirDetails(projet)"
                    class="btn btn-outline-primary btn-sm"
                  >
                    <i class="fas fa-eye me-1"></i>
                    Détails
                  </button>
                  
                  <button
                    @click="voirCommentaires(projet)"
                    class="btn btn-outline-secondary btn-sm"
                  >
                    <i class="fas fa-comments me-1"></i>
                    Avis ({{ projet.nombreCommentaires }})
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Pagination -->
        <div v-if="paginationInfo.totalPages > 1" class="px-6 py-4 border-t border-gray-200">
          <div class="flex items-center justify-between">
            <div class="text-sm text-gray-700">
              Affichage de {{ ((paginationInfo.page - 1) * paginationInfo.parPage) + 1 }} à 
              {{ Math.min(paginationInfo.page * paginationInfo.parPage, paginationInfo.total) }} 
              sur {{ paginationInfo.total }} projets
            </div>
            
            <div class="flex space-x-1">
              <button
                @click="changerPage(paginationInfo.page - 1)"
                :disabled="paginationInfo.page === 1"
                class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-l-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                Précédent
              </button>
              
              <button
                v-for="page in getVisiblePages()"
                :key="page"
                @click="changerPage(page)"
                :class="[
                  'px-3 py-2 text-sm font-medium border border-gray-300 hover:bg-gray-50',
                  page === paginationInfo.page 
                    ? 'bg-blue-50 text-blue-600 border-blue-500' 
                    : 'bg-white text-gray-500'
                ]"
              >
                {{ page }}
              </button>
              
              <button
                @click="changerPage(paginationInfo.page + 1)"
                :disabled="paginationInfo.page === paginationInfo.totalPages"
                class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-r-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                Suivant
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useNotificationStore } from '@/stores/notifications'

const authStore = useAuthStore()
const notificationStore = useNotificationStore()

// État réactif
const enCoursChargement = ref(false)
const enCoursValidation = ref(null)

// Statistiques
const statistiques = ref({
  enAttente: 0,
  validesAujourdhui: 0,
  refuses: 0,
  budgetValide: 0
})

// Filtres
const filtres = ref({
  statut: '',
  quartier: '',
  budgetMin: '',
  budgetMax: ''
})

// Projets
const projets = ref([])
const paginationInfo = ref({
  page: 1,
  parPage: 10,
  total: 0,
  totalPages: 0
})

// Projets en attente (computed)
const projetsEnAttente = computed(() => {
  return projets.value.filter(p => p.statut === 'en_attente')
})

// Projets filtrés (computed)
const projetsFiltres = computed(() => {
  let resultats = [...projets.value]
  
  if (filtres.value.statut) {
    resultats = resultats.filter(p => p.statut === filtres.value.statut)
  }
  
  if (filtres.value.quartier) {
    resultats = resultats.filter(p => p.quartier === filtres.value.quartier)
  }
  
  if (filtres.value.budgetMin) {
    resultats = resultats.filter(p => p.budget >= parseInt(filtres.value.budgetMin))
  }
  
  if (filtres.value.budgetMax) {
    resultats = resultats.filter(p => p.budget <= parseInt(filtres.value.budgetMax))
  }
  
  return resultats
})

// Méthodes utilitaires
const formatMontant = (montant) => {
  return new Intl.NumberFormat('fr-FR').format(montant)
}

const formatDate = (dateString) => {
  const date = new Date(dateString)
  return date.toLocaleDateString('fr-FR', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

const getStatutBadgeClass = (statut) => {
  const classes = {
    en_attente: 'bg-yellow-100 text-yellow-800',
    valide: 'bg-green-100 text-green-800',
    refuse: 'bg-red-100 text-red-800'
  }
  return classes[statut] || 'bg-gray-100 text-gray-800'
}

const getStatutLabel = (statut) => {
  const labels = {
    en_attente: 'En attente',
    valide: 'Validé',
    refuse: 'Refusé'
  }
  return labels[statut] || 'Inconnu'
}

// Gestion des filtres
const appliquerFiltres = async () => {
  enCoursChargement.value = true
  
  try {
    // TODO: Remplacer par appel API réel
    await new Promise(resolve => setTimeout(resolve, 1000))
    
    notificationStore.ajouterNotification({
      type: 'success',
      message: 'Filtres appliqués avec succès'
    })
    
    chargerProjets()
    
  } catch (error) {
    console.error('Erreur lors de l\'application des filtres:', error)
    notificationStore.ajouterNotification({
      type: 'error',
      message: 'Erreur lors de l\'application des filtres'
    })
  } finally {
    enCoursChargement.value = false
  }
}

const reinitialiserFiltres = () => {
  filtres.value = {
    statut: '',
    quartier: '',
    budgetMin: '',
    budgetMax: ''
  }
  
  chargerProjets()
  
  notificationStore.ajouterNotification({
    type: 'info',
    message: 'Filtres réinitialisés'
  })
}

// Actions sur les projets
const validerProjet = async (projet) => {
  const confirmation = confirm(
    `Êtes-vous sûr de vouloir valider ce projet ?\n\n` +
    `Projet: ${projet.titre}\n` +
    `Budget: ${formatMontant(projet.budget)} FCFA\n` +
    `Proposé par: ${projet.proposePar}`
  )
  
  if (!confirmation) return
  
  enCoursValidation.value = projet.id
  
  try {
    // TODO: Remplacer par appel API réel
    await new Promise(resolve => setTimeout(resolve, 2000))
    
    // Mettre à jour le projet localement
    const index = projets.value.findIndex(p => p.id === projet.id)
    if (index !== -1) {
      projets.value[index].statut = 'valide'
      projets.value[index].dateValidation = new Date().toISOString()
      projets.value[index].validePar = authStore.utilisateur?.nom || 'Admin'
    }
    
    // Mettre à jour les statistiques
    statistiques.value.validesAujourdhui++
    statistiques.value.budgetValide += projet.budget
    
    notificationStore.ajouterNotification({
      type: 'success',
      message: `Projet "${projet.titre}" validé avec succès`
    })
    
  } catch (error) {
    console.error('Erreur lors de la validation:', error)
    notificationStore.ajouterNotification({
      type: 'error',
      message: 'Erreur lors de la validation du projet'
    })
  } finally {
    enCoursValidation.value = null
  }
}

const refuserProjet = async (projet) => {
  const motif = prompt(
    `Motif du refus du projet "${projet.titre}" :\n\n` +
    `Veuillez indiquer la raison du refus :`
  )
  
  if (!motif || motif.trim() === '') return
  
  enCoursValidation.value = projet.id
  
  try {
    // TODO: Remplacer par appel API réel
    await new Promise(resolve => setTimeout(resolve, 2000))
    
    // Mettre à jour le projet localement
    const index = projets.value.findIndex(p => p.id === projet.id)
    if (index !== -1) {
      projets.value[index].statut = 'refuse'
      projets.value[index].dateRefus = new Date().toISOString()
      projets.value[index].motifRefus = motif
      projets.value[index].refusePar = authStore.utilisateur?.nom || 'Admin'
    }
    
    // Mettre à jour les statistiques
    statistiques.value.refuses++
    
    notificationStore.ajouterNotification({
      type: 'success',
      message: `Projet "${projet.titre}" refusé`
    })
    
  } catch (error) {
    console.error('Erreur lors du refus:', error)
    notificationStore.ajouterNotification({
      type: 'error',
      message: 'Erreur lors du refus du projet'
    })
  } finally {
    enCoursValidation.value = null
  }
}

const voirDetails = (projet) => {
  // TODO: Ouvrir une modal avec les détails complets
  alert(`Détails du projet:\n\n${JSON.stringify(projet, null, 2)}`)
}

const voirCommentaires = (projet) => {
  // TODO: Ouvrir une modal avec les commentaires/avis
  alert(`Commentaires du projet "${projet.titre}":\n\nFonctionnalité à implémenter`)
}

// Gestion de la pagination
const changerPage = (nouvellePage) => {
  if (nouvellePage >= 1 && nouvellePage <= paginationInfo.value.totalPages) {
    paginationInfo.value.page = nouvellePage
    chargerProjets()
  }
}

const getVisiblePages = () => {
  const pages = []
  const current = paginationInfo.value.page
  const total = paginationInfo.value.totalPages
  
  let start = Math.max(1, current - 2)
  let end = Math.min(total, start + 4)
  
  if (end - start < 4) {
    start = Math.max(1, end - 4)
  }
  
  for (let i = start; i <= end; i++) {
    pages.push(i)
  }
  
  return pages
}

// Chargement des données
const chargerProjets = async () => {
  enCoursChargement.value = true
  
  try {
    // TODO: Remplacer par appel API réel
    await new Promise(resolve => setTimeout(resolve, 1200))
    
    // Données simulées pour les projets
    const projetsSimules = [
      {
        id: 1,
        titre: 'Rénovation du Parc Central',
        description: 'Rénovation complète du parc central avec nouveaux équipements de jeux pour enfants, bancs, éclairage LED et espaces verts améliorés.',
        impactAttendu: 'Amélioration de la qualité de vie des familles du quartier, création d\'un espace de détente et de loisirs sécurisé pour tous les âges.',
        budget: 150000,
        quartier: 'Centre-ville',
        proposePar: 'Marie Kouassi',
        dateCreation: '2024-01-10T10:30:00',
        statut: 'en_attente',
        nombreVotes: 45,
        nombreCommentaires: 12,
        priorite: 'haute',
        evaluationTechnique: {
          faisabilite: 'Élevée',
          commentaire: 'Projet techniquement réalisable, nécessite coordination avec les services municipaux'
        }
      },
      {
        id: 2,
        titre: 'Installation Éclairage LED Rue Principale',
        description: 'Remplacement de l\'éclairage public vétuste par des lampadaires LED économiques sur toute la longueur de la rue principale.',
        impactAttendu: 'Réduction de 60% de la consommation électrique, amélioration de la sécurité nocturne et de la visibilité.',
        budget: 80000,
        quartier: 'Plateau',
        proposePar: 'Jean-Baptiste Traoré',
        dateCreation: '2024-01-08T14:15:00',
        statut: 'en_attente',
        nombreVotes: 32,
        nombreCommentaires: 8,
        priorite: 'moyenne'
      },
      {
        id: 3,
        titre: 'Construction Fontaine Publique',
        description: 'Construction d\'une fontaine décorative avec système de recyclage d\'eau au centre de la place du marché.',
        impactAttendu: 'Embellissement de l\'espace public, point de rassemblement communautaire, attraction touristique locale.',
        budget: 120000,
        quartier: 'Cocody',
        proposePar: 'Fatou Diabaté',
        dateCreation: '2024-01-05T09:45:00',
        statut: 'valide',
        nombreVotes: 28,
        nombreCommentaires: 15,
        priorite: 'basse',
        dateValidation: '2024-01-12T11:20:00',
        validePar: 'Admin Municipal'
      },
      {
        id: 4,
        titre: 'Piste Cyclable Sécurisée',
        description: 'Création d\'une piste cyclable de 2km avec marquage au sol, panneaux de signalisation et barrières de protection.',
        impactAttendu: 'Promotion du transport écologique, réduction du trafic automobile, amélioration de la santé publique.',
        budget: 200000,
        quartier: 'Yopougon',
        proposePar: 'Amadou Sanogo',
        dateCreation: '2024-01-03T16:20:00',
        statut: 'refuse',
        nombreVotes: 18,
        nombreCommentaires: 22,
        priorite: 'moyenne',
        dateRefus: '2024-01-11T14:30:00',
        motifRefus: 'Budget insuffisant pour l\'année en cours',
        refusePar: 'Admin Municipal'
      },
      {
        id: 5,
        titre: 'Réfection de la Route du Stade',
        description: 'Réparation des nids-de-poule et refonte complète du revêtement de la route menant au stade municipal.',
        impactAttendu: 'Amélioration de la circulation, réduction de l\'usure des véhicules, accès facilité aux événements sportifs.',
        budget: 95000,
        quartier: 'Adjamé',
        proposePar: 'Koffi Yao',
        dateCreation: '2024-01-02T11:10:00',
        statut: 'en_attente',
        nombreVotes: 67,
        nombreCommentaires: 5,
        priorite: 'haute',
        evaluationTechnique: {
          faisabilite: 'Moyenne',
          commentaire: 'Nécessite étude géotechnique préalable, travaux possibles en saison sèche'
        }
      }
    ]
    
    projets.value = projetsSimules
    
    // Mise à jour de la pagination
    const total = projetsSimules.length
    paginationInfo.value = {
      ...paginationInfo.value,
      total,
      totalPages: Math.ceil(total / paginationInfo.value.parPage)
    }
    
  } catch (error) {
    console.error('Erreur lors du chargement des projets:', error)
    notificationStore.ajouterNotification({
      type: 'error',
      message: 'Erreur lors du chargement des projets'
    })
  } finally {
    enCoursChargement.value = false
  }
}

// Chargement initial
onMounted(() => {
  // Statistiques simulées
  statistiques.value = {
    enAttente: 3,
    validesAujourdhui: 2,
    refuses: 1,
    budgetValide: 270000
  }
  
  // Charger les projets
  chargerProjets()
})
</script>

<style scoped>
/* Styles personnalisés si nécessaire */
.project-validation-view {
  /* Styles spécifiques à cette vue */
}
</style>
