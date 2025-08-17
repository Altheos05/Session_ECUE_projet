<template>
  <div class="municipality-dashboard">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200 mb-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="py-6">
          <h1 class="text-2xl font-bold text-gray-900">
            <i class="fas fa-building me-2 text-green-600"></i>
            Dashboard Municipalité
          </h1>
          <p class="mt-1 text-sm text-gray-600">
            Gestion du budget participatif, validation des comptes et projets
          </p>
        </div>
      </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <!-- Configuration budget -->
      <div class="bg-white shadow rounded-lg mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
          <h2 class="text-lg font-medium text-gray-900">
            <i class="fas fa-coins me-2 text-yellow-600"></i>
            Configuration du Budget Annuel
          </h2>
        </div>
        <div class="p-6">
          <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2">
              <div class="space-y-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Budget Total Annuel (FCFA)
                  </label>
                  <div class="relative">
                    <input
                      v-model="budgetConfig.montant_total"
                      type="number"
                      min="0"
                      step="1000"
                      class="form-control pr-12"
                      placeholder="Ex: 50000000"
                    >
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                      <span class="text-gray-500 text-sm">FCFA</span>
                    </div>
                  </div>
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Année Budgétaire
                  </label>
                  <select v-model="budgetConfig.annee" class="form-control">
                    <option value="2024">2024</option>
                    <option value="2025">2025</option>
                    <option value="2026">2026</option>
                  </select>
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Description
                  </label>
                  <textarea
                    v-model="budgetConfig.description"
                    rows="3"
                    class="form-control"
                    placeholder="Description du budget participatif pour cette année..."
                  ></textarea>
                </div>
                
                <div class="flex justify-end space-x-3 pt-4">
                  <button
                    type="button"
                    @click="annulerBudget"
                    class="btn btn-outline-secondary"
                    :disabled="enCoursSauvegarde"
                  >
                    <i class="fas fa-times me-1"></i> Annuler
                  </button>
                  <button
                    type="button"
                    @click="sauvegarderBudget"
                    class="btn btn-primary"
                    :disabled="enCoursSauvegarde || !budgetConfig.montant_total"
                  >
                    <i v-if="enCoursSauvegarde" class="fas fa-spinner fa-spin me-1"></i>
                    <i v-else class="fas fa-save me-1"></i>
                    {{ enCoursSauvegarde ? 'Sauvegarde...' : 'Sauvegarder' }}
                  </button>
                </div>
              </div>
            </div>
            
            <!-- Résumé budget -->
            <div class="bg-gray-50 rounded-lg p-4">
              <h3 class="text-md font-medium text-gray-900 mb-3">
                <i class="fas fa-chart-pie me-2 text-blue-600"></i>
                Résumé Budgétaire
              </h3>
              
              <div class="space-y-3">
                <div class="flex justify-between items-center">
                  <span class="text-sm text-gray-600">Budget Total</span>
                  <span class="text-sm font-medium text-gray-900">
                    {{ formaterMontant(budgetConfig.montant_total || 0) }}
                  </span>
                </div>
                
                <div class="flex justify-between items-center">
                  <span class="text-sm text-gray-600">Projets Validés</span>
                  <span class="text-sm font-medium text-green-600">
                    {{ formaterMontant(statistiques.budget_projets_valides) }}
                  </span>
                </div>
                
                <div class="flex justify-between items-center">
                  <span class="text-sm text-gray-600">Budget Restant</span>
                  <span class="text-sm font-medium" :class="couleurBudgetRestant">
                    {{ formaterMontant(budgetRestant) }}
                  </span>
                </div>
                
                <div class="pt-2 border-t border-gray-200">
                  <div class="flex justify-between items-center text-xs text-gray-500 mb-1">
                    <span>Utilisation</span>
                    <span>{{ pourcentageUtilisation }}%</span>
                  </div>
                  <div class="w-full bg-gray-200 rounded-full h-2">
                    <div 
                      class="h-2 rounded-full transition-all duration-300"
                      :class="classeBarre"
                      :style="{ width: pourcentageUtilisation + '%' }"
                    ></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Validation des comptes citoyens -->
      <div class="bg-white shadow rounded-lg mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
          <div class="flex justify-between items-center">
            <h2 class="text-lg font-medium text-gray-900">
              <i class="fas fa-user-check me-2 text-blue-600"></i>
              Validation des Comptes Citoyens
            </h2>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
              {{ comptesEnAttente.length }} en attente
            </span>
          </div>
        </div>
        
        <div class="p-6">
          <div v-if="comptesEnAttente.length === 0" class="text-center py-8 text-gray-500">
            <i class="fas fa-check-circle text-4xl mb-3 text-green-500"></i>
            <p class="text-lg font-medium">Aucun compte en attente</p>
            <p class="text-sm">Tous les comptes citoyens ont été traités.</p>
          </div>
          
          <div v-else class="space-y-4">
            <div 
              v-for="compte in comptesEnAttente" 
              :key="compte.id"
              class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow"
            >
              <div class="grid grid-cols-1 lg:grid-cols-4 gap-4 items-start">
                <!-- Informations utilisateur -->
                <div class="lg:col-span-2">
                  <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0">
                      <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-blue-600"></i>
                      </div>
                    </div>
                    <div class="flex-1 min-w-0">
                      <h3 class="text-sm font-medium text-gray-900">
                        {{ compte.prenom }} {{ compte.nom }}
                      </h3>
                      <p class="text-sm text-gray-500">{{ compte.email }}</p>
                      <p class="text-sm text-gray-500">
                        <i class="fas fa-phone me-1"></i>{{ compte.telephone }}
                      </p>
                      <p class="text-sm text-gray-500">
                        <i class="fas fa-map-marker-alt me-1"></i>{{ compte.quartier }}
                      </p>
                      <p class="text-xs text-gray-400 mt-1">
                        Inscrit le {{ formaterDate(compte.date_inscription) }}
                      </p>
                    </div>
                  </div>
                </div>
                
                <!-- Documents justificatifs -->
                <div>
                  <h4 class="text-sm font-medium text-gray-900 mb-2">Documents</h4>
                  <div class="space-y-2">
                    <div class="flex items-center text-sm">
                      <i class="fas fa-id-card me-2 text-blue-500"></i>
                      <span class="text-gray-600">CNI:</span>
                      <button 
                        @click="voirDocument(compte.id, 'cni')"
                        class="ml-2 text-blue-600 hover:text-blue-800 underline"
                      >
                        Voir
                      </button>
                    </div>
                    <div class="flex items-center text-sm">
                      <i class="fas fa-file-invoice me-2 text-green-500"></i>
                      <span class="text-gray-600">Facture:</span>
                      <button 
                        @click="voirDocument(compte.id, 'facture')"
                        class="ml-2 text-blue-600 hover:text-blue-800 underline"
                      >
                        Voir
                      </button>
                    </div>
                  </div>
                </div>
                
                <!-- Actions -->
                <div class="flex flex-col space-y-2">
                  <button
                    @click="validerCompte(compte.id)"
                    :disabled="enCoursValidation === compte.id"
                    class="btn btn-success btn-sm"
                  >
                    <i v-if="enCoursValidation === compte.id" class="fas fa-spinner fa-spin me-1"></i>
                    <i v-else class="fas fa-check me-1"></i>
                    Valider
                  </button>
                  
                  <button
                    @click="ouvrirModalRefus(compte)"
                    :disabled="enCoursValidation === compte.id"
                    class="btn btn-danger btn-sm"
                  >
                    <i class="fas fa-times me-1"></i>
                    Refuser
                  </button>
                  
                  <button
                    @click="voirProfilComplet(compte.id)"
                    class="btn btn-outline-secondary btn-sm"
                  >
                    <i class="fas fa-eye me-1"></i>
                    Détails
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Validation des projets -->
      <div class="bg-white shadow rounded-lg mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
          <div class="flex justify-between items-center">
            <h2 class="text-lg font-medium text-gray-900">
              <i class="fas fa-clipboard-check me-2 text-purple-600"></i>
              Validation des Projets
            </h2>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
              {{ projetsEnAttente.length }} en attente
            </span>
          </div>
        </div>
        
        <div class="p-6">
          <div v-if="projetsEnAttente.length === 0" class="text-center py-8 text-gray-500">
            <i class="fas fa-check-circle text-4xl mb-3 text-green-500"></i>
            <p class="text-lg font-medium">Aucun projet en attente</p>
            <p class="text-sm">Tous les projets ont été traités.</p>
          </div>
          
          <div v-else class="space-y-6">
            <div 
              v-for="projet in projetsEnAttente" 
              :key="projet.id"
              class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow"
            >
              <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Informations projet -->
                <div class="lg:col-span-2">
                  <div class="space-y-4">
                    <div>
                      <h3 class="text-lg font-medium text-gray-900 mb-2">
                        {{ projet.titre }}
                      </h3>
                      <p class="text-sm text-gray-600 mb-3">
                        {{ projet.description }}
                      </p>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4 text-sm">
                      <div>
                        <span class="font-medium text-gray-700">Coût estimé:</span>
                        <span class="ml-2 text-green-600 font-medium">
                          {{ formaterMontant(projet.cout_estime) }}
                        </span>
                      </div>
                      <div>
                        <span class="font-medium text-gray-700">Quartier:</span>
                        <span class="ml-2">{{ projet.quartier }}</span>
                      </div>
                      <div>
                        <span class="font-medium text-gray-700">Catégorie:</span>
                        <span class="ml-2">{{ projet.categorie }}</span>
                      </div>
                      <div>
                        <span class="font-medium text-gray-700">Soumis par:</span>
                        <span class="ml-2">{{ projet.auteur_nom }}</span>
                      </div>
                    </div>
                    
                    <div class="text-xs text-gray-400">
                      Soumis le {{ formaterDate(projet.date_creation) }}
                    </div>
                    
                    <!-- Statistiques votes/commentaires -->
                    <div class="flex space-x-4 pt-2 border-t border-gray-100">
                      <div class="flex items-center text-sm text-gray-500">
                        <i class="fas fa-thumbs-up me-1 text-green-500"></i>
                        {{ projet.nb_votes }} votes
                      </div>
                      <div class="flex items-center text-sm text-gray-500">
                        <i class="fas fa-comments me-1 text-blue-500"></i>
                        {{ projet.nb_commentaires }} commentaires
                      </div>
                    </div>
                  </div>
                </div>
                
                <!-- Actions validation -->
                <div class="space-y-4">
                  <div class="bg-gray-50 rounded-lg p-4">
                    <h4 class="text-sm font-medium text-gray-900 mb-3">Actions</h4>
                    
                    <div class="space-y-2">
                      <button
                        @click="validerProjet(projet.id)"
                        :disabled="enCoursValidationProjet === projet.id"
                        class="w-full btn btn-success btn-sm"
                      >
                        <i v-if="enCoursValidationProjet === projet.id" class="fas fa-spinner fa-spin me-1"></i>
                        <i v-else class="fas fa-check me-1"></i>
                        Valider le projet
                      </button>
                      
                      <button
                        @click="ouvrirModalRefusProjet(projet)"
                        :disabled="enCoursValidationProjet === projet.id"
                        class="w-full btn btn-danger btn-sm"
                      >
                        <i class="fas fa-times me-1"></i>
                        Refuser le projet
                      </button>
                      
                      <button
                        @click="voirDetailsProjet(projet.id)"
                        class="w-full btn btn-outline-secondary btn-sm"
                      >
                        <i class="fas fa-eye me-1"></i>
                        Voir détails
                      </button>
                      
                      <button
                        @click="voirCommentairesProjet(projet.id)"
                        class="w-full btn btn-outline-secondary btn-sm"
                      >
                        <i class="fas fa-comments me-1"></i>
                        Commentaires
                      </button>
                    </div>
                  </div>
                  
                  <!-- Évaluation impact -->
                  <div class="bg-blue-50 rounded-lg p-4">
                    <h4 class="text-sm font-medium text-gray-900 mb-2">
                      <i class="fas fa-chart-line me-1 text-blue-600"></i>
                      Impact Estimé
                    </h4>
                    <div class="space-y-2 text-xs">
                      <div class="flex justify-between">
                        <span class="text-gray-600">Bénéficiaires:</span>
                        <span class="font-medium">{{ projet.beneficiaires_estimes || 'N/A' }}</span>
                      </div>
                      <div class="flex justify-between">
                        <span class="text-gray-600">Priorité:</span>
                        <span class="font-medium" :class="couleurPriorite(projet.priorite)">
                          {{ projet.priorite || 'Moyenne' }}
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Statistiques et consultation -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Statistiques détaillées -->
        <div class="bg-white shadow rounded-lg">
          <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">
              <i class="fas fa-chart-bar me-2 text-indigo-600"></i>
              Statistiques Détaillées
            </h2>
          </div>
          
          <div class="p-6">
            <div class="grid grid-cols-2 gap-4">
              <div class="bg-blue-50 rounded-lg p-4 text-center">
                <div class="text-2xl font-bold text-blue-600">
                  {{ statistiquesDetaillees.participation_rate }}%
                </div>
                <div class="text-sm text-gray-600">Taux de Participation</div>
              </div>
              
              <div class="bg-green-50 rounded-lg p-4 text-center">
                <div class="text-2xl font-bold text-green-600">
                  {{ statistiquesDetaillees.projets_valides }}
                </div>
                <div class="text-sm text-gray-600">Projets Validés</div>
              </div>
              
              <div class="bg-yellow-50 rounded-lg p-4 text-center">
                <div class="text-2xl font-bold text-yellow-600">
                  {{ statistiquesDetaillees.votes_moyens_par_projet }}
                </div>
                <div class="text-sm text-gray-600">Votes/Projet</div>
              </div>
              
              <div class="bg-purple-50 rounded-lg p-4 text-center">
                <div class="text-2xl font-bold text-purple-600">
                  {{ statistiquesDetaillees.commentaires_total }}
                </div>
                <div class="text-sm text-gray-600">Commentaires</div>
              </div>
            </div>
            
            <!-- Répartition par quartier -->
            <div class="mt-6">
              <h3 class="text-sm font-medium text-gray-900 mb-3">
                Participation par Quartier
              </h3>
              <div class="space-y-2">
                <div 
                  v-for="quartier in statistiquesDetaillees.quartiers" 
                  :key="quartier.nom"
                  class="flex items-center justify-between"
                >
                  <span class="text-sm text-gray-600">{{ quartier.nom }}</span>
                  <div class="flex items-center space-x-2">
                    <div class="w-20 bg-gray-200 rounded-full h-2">
                      <div 
                        class="bg-blue-600 h-2 rounded-full"
                        :style="{ width: quartier.pourcentage + '%' }"
                      ></div>
                    </div>
                    <span class="text-xs text-gray-500 w-8">{{ quartier.pourcentage }}%</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Consultation feedbacks/votes -->
        <div class="bg-white shadow rounded-lg">
          <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">
              <i class="fas fa-comments me-2 text-orange-600"></i>
              Consultation Citoyenne
            </h2>
          </div>
          
          <div class="p-6">
            <!-- Onglets -->
            <div class="flex space-x-1 mb-4">
              <button
                @click="ongletActif = 'votes'"
                :class="[
                  'px-3 py-2 text-sm font-medium rounded-md',
                  ongletActif === 'votes' 
                    ? 'bg-blue-100 text-blue-700' 
                    : 'text-gray-500 hover:text-gray-700'
                ]"
              >
                Votes Récents
              </button>
              <button
                @click="ongletActif = 'commentaires'"
                :class="[
                  'px-3 py-2 text-sm font-medium rounded-md',
                  ongletActif === 'commentaires' 
                    ? 'bg-blue-100 text-blue-700' 
                    : 'text-gray-500 hover:text-gray-700'
                ]"
              >
                Commentaires
              </button>
            </div>
            
            <!-- Contenu onglet Votes -->
            <div v-if="ongletActif === 'votes'" class="space-y-3">
              <div 
                v-for="vote in votesRecents" 
                :key="vote.id"
                class="flex items-center justify-between p-3 bg-gray-50 rounded-lg"
              >
                <div class="flex-1">
                  <div class="text-sm font-medium text-gray-900">
                    {{ vote.projet_titre }}
                  </div>
                  <div class="text-xs text-gray-500">
                    {{ vote.votant_nom }} • {{ formaterDate(vote.date_vote) }}
                  </div>
                </div>
                <div class="text-sm text-green-600 font-medium">
                  {{ formaterMontant(vote.montant_vote) }}
                </div>
              </div>
            </div>
            
            <!-- Contenu onglet Commentaires -->
            <div v-if="ongletActif === 'commentaires'" class="space-y-3">
              <div 
                v-for="commentaire in commentairesRecents" 
                :key="commentaire.id"
                class="p-3 bg-gray-50 rounded-lg"
              >
                <div class="flex items-start justify-between mb-2">
                  <div class="text-sm font-medium text-gray-900">
                    {{ commentaire.auteur_nom }}
                  </div>
                  <div class="text-xs text-gray-500">
                    {{ formaterDate(commentaire.date_creation) }}
                  </div>
                </div>
                <div class="text-sm text-gray-600 mb-2">
                  {{ commentaire.contenu }}
                </div>
                <div class="text-xs text-gray-400">
                  Sur: {{ commentaire.projet_titre }}
                </div>
              </div>
            </div>
            
            <!-- Actions rapides -->
            <div class="mt-6 pt-4 border-t border-gray-200">
              <div class="flex space-x-2">
                <button
                  @click="exporterRapport"
                  class="btn btn-outline-secondary btn-sm"
                >
                  <i class="fas fa-download me-1"></i>
                  Exporter Rapport
                </button>
                <button
                  @click="voirTousLesVotes"
                  class="btn btn-outline-secondary btn-sm"
                >
                  <i class="fas fa-eye me-1"></i>
                  Tous les Votes
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, reactive } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useNotificationStore } from '@/stores/notifications'
import { statistiquesAPI, utilisateursAPI, projetsAPI, votesAPI, commentairesAPI, handleApiError } from '@/services/api'

const router = useRouter()
const authStore = useAuthStore()
const notificationStore = useNotificationStore()

// État réactif
const enCoursSauvegarde = ref(false)
const enCoursValidation = ref(null)
const enCoursValidationProjet = ref(null)

const budgetConfig = reactive({
  montant_total: 0,
  annee: '2024',
  description: ''
})

const statistiques = reactive({
  budget_projets_valides: 0,
  nb_projets_en_attente: 0,
  nb_comptes_en_attente: 0,
  nb_votes_total: 0
})

const comptesEnAttente = ref([])
const projetsEnAttente = ref([])
const ongletActif = ref('votes')

const statistiquesDetaillees = reactive({
  participation_rate: 0,
  projets_valides: 0,
  votes_moyens_par_projet: 0,
  commentaires_total: 0,
  quartiers: []
})

const votesRecents = ref([])
const commentairesRecents = ref([])

// Computed
const budgetRestant = computed(() => {
  return (budgetConfig.montant_total || 0) - statistiques.budget_projets_valides
})

const pourcentageUtilisation = computed(() => {
  if (!budgetConfig.montant_total) return 0
  return Math.round((statistiques.budget_projets_valides / budgetConfig.montant_total) * 100)
})

const couleurBudgetRestant = computed(() => {
  const pourcentage = pourcentageUtilisation.value
  if (pourcentage >= 90) return 'text-red-600'
  if (pourcentage >= 75) return 'text-orange-600'
  return 'text-green-600'
})

const classeBarre = computed(() => {
  const pourcentage = pourcentageUtilisation.value
  if (pourcentage >= 90) return 'bg-red-500'
  if (pourcentage >= 75) return 'bg-orange-500'
  return 'bg-green-500'
})

// Méthodes
function formaterMontant(montant) {
  if (!montant) return '0 FCFA'
  return new Intl.NumberFormat('fr-FR').format(montant) + ' FCFA'
}

function formaterDate(dateString) {
  if (!dateString) return 'Non définie'
  return new Date(dateString).toLocaleDateString('fr-FR', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric'
  })
}

function couleurPriorite(priorite) {
  switch (priorite?.toLowerCase()) {
    case 'haute':
    case 'élevée':
      return 'text-red-600'
    case 'moyenne':
      return 'text-yellow-600'
    case 'faible':
    case 'basse':
      return 'text-green-600'
    default:
      return 'text-gray-600'
  }
}

async function sauvegarderBudget() {
  enCoursSauvegarde.value = true
  
  try {
    // Appel API pour sauvegarder la configuration budget
    const response = await fetch('/api/configuration.php', {
      method: 'POST',
      headers: { 
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${authStore.token}`
      },
      body: JSON.stringify({
        action: 'definir_budget',
        budget_total: budgetConfig.montant_total,
        annee: budgetConfig.annee,
        description: budgetConfig.description
      })
    })
    
    const data = await response.json()
    
    if (data.success) {
      notificationStore.ajouterNotification({
        type: 'success',
        titre: 'Budget sauvegardé',
        message: `Budget de ${formaterMontant(budgetConfig.montant_total)} défini pour ${budgetConfig.annee}.`
      })
      
      // Recharger les statistiques
      await chargerStatistiques()
    } else {
      throw new Error(data.message || 'Erreur lors de la sauvegarde')
    }
    
  } catch (error) {
    console.error('Erreur lors de la sauvegarde du budget:', error)
    notificationStore.ajouterNotification({
      type: 'error',
      titre: 'Erreur de sauvegarde',
      message: handleApiError(error)
    })
  } finally {
    enCoursSauvegarde.value = false
  }
}

function annulerBudget() {
  budgetConfig.montant_total = 0
  budgetConfig.annee = '2024'
  budgetConfig.description = ''
}

async function validerCompte(compteId) {
  enCoursValidation.value = compteId
  
  try {
    // Appel API pour valider le compte utilisateur
    const response = await utilisateursAPI.valider(compteId, {
      statut: 'actif',
      commentaire_validation: 'Compte validé par la municipalité'
    })
    
    if (response.success) {
      // Supprimer le compte de la liste d'attente
      const index = comptesEnAttente.value.findIndex(c => c.id === compteId)
      if (index !== -1) {
        const compte = comptesEnAttente.value[index]
        comptesEnAttente.value.splice(index, 1)
        
        notificationStore.ajouterNotification({
          type: 'success',
          titre: 'Compte validé',
          message: `Le compte de ${compte.prenom} ${compte.nom} a été validé avec succès.`
        })
      }
      
      // Recharger les statistiques
      await chargerStatistiques()
    } else {
      throw new Error(response.message || 'Erreur lors de la validation')
    }
    
  } catch (error) {
    console.error('Erreur lors de la validation du compte:', error)
    notificationStore.ajouterNotification({
      type: 'error',
      titre: 'Erreur de validation',
      message: handleApiError(error)
    })
  } finally {
    enCoursValidation.value = null
  }
}

function ouvrirModalRefus(compte) {
  // TODO: Implémenter modal de refus avec motif
  const motif = prompt(`Motif de refus pour ${compte.prenom} ${compte.nom}:`)
  if (motif && motif.trim()) {
    refuserCompte(compte.id, motif.trim())
  }
}

async function refuserCompte(compteId, motif) {
  try {
    // Simulation de l'appel API
    await new Promise(resolve => setTimeout(resolve, 1000))
    
    // TODO: Remplacer par un vrai appel API
    // const response = await fetch('/api/utilisateurs.php?action=refuser', {
    //   method: 'POST',
    //   headers: { 'Content-Type': 'application/json' },
    //   body: JSON.stringify({ id: compteId, motif })
    // })
    
    // Supprimer le compte de la liste d'attente
    const index = comptesEnAttente.value.findIndex(c => c.id === compteId)
    if (index !== -1) {
      const compte = comptesEnAttente.value[index]
      comptesEnAttente.value.splice(index, 1)
      
      notificationStore.ajouterNotification({
        type: 'info',
        titre: 'Compte refusé',
        message: `Le compte de ${compte.prenom} ${compte.nom} a été refusé.`
      })
    }
    
  } catch (error) {
    console.error('Erreur lors du refus du compte:', error)
    notificationStore.ajouterNotification({
      type: 'error',
      titre: 'Erreur de refus',
      message: 'Une erreur est survenue lors du refus du compte.'
    })
  }
}

function voirDocument(compteId, typeDocument) {
  // TODO: Implémenter visualisation des documents
  notificationStore.ajouterNotification({
    type: 'info',
    titre: 'Visualisation document',
    message: `Ouverture du document ${typeDocument} pour le compte ${compteId}`
  })
}

function voirProfilComplet(compteId) {
  // TODO: Implémenter navigation vers profil détaillé
  notificationStore.ajouterNotification({
    type: 'info',
    titre: 'Profil utilisateur',
    message: `Ouverture du profil détaillé pour le compte ${compteId}`
  })
}

async function validerProjet(projetId) {
  enCoursValidationProjet.value = projetId
  
  try {
    // Simulation de l'appel API
    await new Promise(resolve => setTimeout(resolve, 1200))
    
    // TODO: Remplacer par un vrai appel API
    // const response = await fetch('/api/projets.php?action=valider', {
    //   method: 'POST',
    //   headers: { 'Content-Type': 'application/json' },
    //   body: JSON.stringify({ id: projetId })
    // })
    
    // Supprimer le projet de la liste d'attente
    const index = projetsEnAttente.value.findIndex(p => p.id === projetId)
    if (index !== -1) {
      const projet = projetsEnAttente.value[index]
      projetsEnAttente.value.splice(index, 1)
      
      notificationStore.ajouterNotification({
        type: 'success',
        titre: 'Projet validé',
        message: `Le projet "${projet.titre}" a été validé avec succès.`
      })
    }
    
  } catch (error) {
    console.error('Erreur lors de la validation du projet:', error)
    notificationStore.ajouterNotification({
      type: 'error',
      titre: 'Erreur de validation',
      message: 'Une erreur est survenue lors de la validation du projet.'
    })
  } finally {
    enCoursValidationProjet.value = null
  }
}

function ouvrirModalRefusProjet(projet) {
  // TODO: Implémenter modal de refus avec motif
  const motif = prompt(`Motif de refus pour le projet "${projet.titre}":`)
  if (motif && motif.trim()) {
    refuserProjet(projet.id, motif.trim())
  }
}

async function refuserProjet(projetId, motif) {
  try {
    // Simulation de l'appel API
    await new Promise(resolve => setTimeout(resolve, 1000))
    
    // TODO: Remplacer par un vrai appel API
    // const response = await fetch('/api/projets.php?action=refuser', {
    //   method: 'POST',
    //   headers: { 'Content-Type': 'application/json' },
    //   body: JSON.stringify({ id: projetId, motif })
    // })
    
    // Supprimer le projet de la liste d'attente
    const index = projetsEnAttente.value.findIndex(p => p.id === projetId)
    if (index !== -1) {
      const projet = projetsEnAttente.value[index]
      projetsEnAttente.value.splice(index, 1)
      
      notificationStore.ajouterNotification({
        type: 'info',
        titre: 'Projet refusé',
        message: `Le projet "${projet.titre}" a été refusé.`
      })
    }
    
  } catch (error) {
    console.error('Erreur lors du refus du projet:', error)
    notificationStore.ajouterNotification({
      type: 'error',
      titre: 'Erreur de refus',
      message: 'Une erreur est survenue lors du refus du projet.'
    })
  }
}

function voirDetailsProjet(projetId) {
  // TODO: Implémenter navigation vers détails projet
  notificationStore.ajouterNotification({
    type: 'info',
    titre: 'Détails projet',
    message: `Ouverture des détails pour le projet ${projetId}`
  })
}

function voirCommentairesProjet(projetId) {
  // TODO: Implémenter navigation vers commentaires projet
  notificationStore.ajouterNotification({
    type: 'info',
    titre: 'Commentaires projet',
    message: `Ouverture des commentaires pour le projet ${projetId}`
  })
}

async function chargerProjetsEnAttente() {
  try {
    // Simulation de l'appel API
    await new Promise(resolve => setTimeout(resolve, 600))
    
    // TODO: Remplacer par un vrai appel API
    // const response = await fetch('/api/projets.php?action=en_attente')
    // const data = await response.json()
    
    // Données simulées
    projetsEnAttente.value = [
      {
        id: 1,
        titre: 'Rénovation du terrain de sport de Cocody',
        description: 'Réhabilitation complète du terrain de football avec installation d\'éclairage et de gradins pour la communauté.',
        cout_estime: 8500000,
        quartier: 'Cocody',
        categorie: 'Sport et Loisirs',
        auteur_nom: 'Jean Kouassi',
        date_creation: '2024-01-10T08:30:00Z',
        nb_votes: 45,
        nb_commentaires: 12,
        beneficiaires_estimes: 500,
        priorite: 'Haute'
      },
      {
        id: 2,
        titre: 'Amélioration de l\'éclairage public à Adjamé',
        description: 'Installation de nouveaux lampadaires LED sur les principales artères du quartier pour améliorer la sécurité.',
        cout_estime: 3200000,
        quartier: 'Adjamé',
        categorie: 'Infrastructure',
        auteur_nom: 'Aminata Traoré',
        date_creation: '2024-01-12T14:15:00Z',
        nb_votes: 32,
        nb_commentaires: 8,
        beneficiaires_estimes: 1200,
        priorite: 'Moyenne'
      },
      {
        id: 3,
        titre: 'Construction d\'un centre de santé communautaire',
        description: 'Édification d\'un petit centre de santé pour les soins de base et consultations prénatales.',
        cout_estime: 15000000,
        quartier: 'Yopougon',
        categorie: 'Santé',
        auteur_nom: 'Moussa Bamba',
        date_creation: '2024-01-14T11:45:00Z',
        nb_votes: 78,
        nb_commentaires: 25,
        beneficiaires_estimes: 2000,
        priorite: 'Haute'
      }
    ]
    
  } catch (error) {
    console.error('Erreur lors du chargement des projets en attente:', error)
  }
}

async function chargerComptesEnAttente() {
  try {
    console.log('Chargement des comptes en attente de validation...')
    
    // Appel API pour récupérer les comptes en attente
    const response = await utilisateursAPI.listerTous({
      statut: 'en_attente',
      inclure_documents: true
    })
    
    if (response.success && response.data) {
      comptesEnAttente.value = response.data.map(compte => ({
        id: compte.id,
        prenom: compte.prenom,
        nom: compte.nom,
        email: compte.email,
        telephone: compte.telephone,
        quartier: compte.quartier,
        date_inscription: compte.date_inscription,
        documents: {
          cni: compte.documents?.cni || null,
          facture: compte.documents?.facture || null
        }
      }))
      
      console.log('Comptes en attente chargés:', comptesEnAttente.value.length, 'comptes')
      
    } else {
      throw new Error('Format de réponse invalide')
    }
    
  } catch (error) {
    console.error('Erreur lors du chargement des comptes en attente:', error)
    
    // Fallback vers des données simulées
    console.log('Utilisation des données simulées en fallback')
    comptesEnAttente.value = [
      {
        id: 1,
        prenom: 'Aminata',
        nom: 'Traoré',
        email: 'aminata.traore@email.com',
        telephone: '+225 07 12 34 56 78',
        quartier: 'Cocody',
        date_inscription: '2024-01-15T10:30:00Z',
        documents: {
          cni: { nom: 'cni_aminata_traore.jpg', taille: '2.1 MB' },
          facture: { nom: 'facture_electricite_aminata.pdf', taille: '856 KB' }
        }
      },
      {
        id: 2,
        prenom: 'Kouassi',
        nom: 'Yao',
        email: 'kouassi.yao@email.com',
        telephone: '+225 05 98 76 54 32',
        quartier: 'Yopougon',
        date_inscription: '2024-01-16T14:20:00Z',
        documents: {
          cni: { nom: 'cni_kouassi_yao.jpg', taille: '1.8 MB' },
          facture: { nom: 'facture_electricite_kouassi.pdf', taille: '743 KB' }
        }
      }
    ]
  }
}

function exporterRapport() {
  // TODO: Implémenter export rapport PDF/Excel
  notificationStore.ajouterNotification({
    type: 'info',
    titre: 'Export en cours',
    message: 'Génération du rapport de consultation en cours...'
  })
}

function voirTousLesVotes() {
  // TODO: Implémenter navigation vers page complète des votes
  notificationStore.ajouterNotification({
    type: 'info',
    titre: 'Navigation',
    message: 'Redirection vers la page complète des votes'
  })
}

async function chargerStatistiquesDetaillees() {
  try {
    // Simulation de l'appel API
    await new Promise(resolve => setTimeout(resolve, 700))
    
    // TODO: Remplacer par un vrai appel API
    // const response = await fetch('/api/municipalite.php?action=statistiques_detaillees')
    // const data = await response.json()
    
    // Données simulées
    statistiquesDetaillees.participation_rate = 68
    statistiquesDetaillees.projets_valides = 12
    statistiquesDetaillees.votes_moyens_par_projet = 42
    statistiquesDetaillees.commentaires_total = 156
    statistiquesDetaillees.quartiers = [
      { nom: 'Cocody', pourcentage: 85 },
      { nom: 'Adjamé', pourcentage: 72 },
      { nom: 'Yopougon', pourcentage: 64 },
      { nom: 'Treichville', pourcentage: 58 },
      { nom: 'Marcory', pourcentage: 45 }
    ]
    
  } catch (error) {
    console.error('Erreur lors du chargement des statistiques détaillées:', error)
  }
}

async function chargerVotesRecents() {
  try {
    // Simulation de l'appel API
    await new Promise(resolve => setTimeout(resolve, 400))
    
    // TODO: Remplacer par un vrai appel API
    // const response = await fetch('/api/votes.php?action=recents&limit=5')
    // const data = await response.json()
    
    // Données simulées
    votesRecents.value = [
      {
        id: 1,
        projet_titre: 'Rénovation terrain de sport',
        votant_nom: 'Marie Koné',
        montant_vote: 2500000,
        date_vote: '2024-01-18T15:30:00Z'
      },
      {
        id: 2,
        projet_titre: 'Éclairage public Adjamé',
        votant_nom: 'Paul Diabaté',
        montant_vote: 1800000,
        date_vote: '2024-01-18T14:45:00Z'
      },
      {
        id: 3,
        projet_titre: 'Centre de santé communautaire',
        votant_nom: 'Fatou Ouattara',
        montant_vote: 3200000,
        date_vote: '2024-01-18T13:20:00Z'
      }
    ]
    
  } catch (error) {
    console.error('Erreur lors du chargement des votes récents:', error)
  }
}

async function chargerCommentairesRecents() {
  try {
    // Simulation de l'appel API
    await new Promise(resolve => setTimeout(resolve, 450))
    
    // TODO: Remplacer par un vrai appel API
    // const response = await fetch('/api/commentaires.php?action=recents&limit=5')
    // const data = await response.json()
    
    // Données simulées
    commentairesRecents.value = [
      {
        id: 1,
        auteur_nom: 'Koffi Assouan',
        contenu: 'Excellent projet ! Ce terrain est vraiment nécessaire pour nos jeunes.',
        projet_titre: 'Rénovation terrain de sport',
        date_creation: '2024-01-18T16:15:00Z'
      },
      {
        id: 2,
        auteur_nom: 'Aya Touré',
        contenu: 'Il faudrait aussi penser à l\'éclairage des rues adjacentes.',
        projet_titre: 'Éclairage public Adjamé',
        date_creation: '2024-01-18T15:45:00Z'
      },
      {
        id: 3,
        auteur_nom: 'Ibrahim Sanogo',
        contenu: 'Un centre de santé est indispensable dans notre quartier.',
        projet_titre: 'Centre de santé communautaire',
        date_creation: '2024-01-18T14:30:00Z'
      }
    ]
    
  } catch (error) {
    console.error('Erreur lors du chargement des commentaires récents:', error)
  }
}

async function chargerStatistiques() {
  try {
    console.log('Chargement des statistiques municipales...')
    
    // Appel API pour récupérer les statistiques municipales
    const response = await statistiquesAPI.obtenirDetaillees()
    
    if (response.success && response.data) {
      // Mettre à jour les statistiques
      statistiques.budget_projets_valides = response.data.budget_projets_valides || 0
      statistiques.nb_projets_en_attente = response.data.projets_en_attente || 0
      statistiques.nb_comptes_en_attente = response.data.comptes_en_attente || 0
      statistiques.nb_votes_total = response.data.votes_total || 0
      
      // Charger la configuration budget si disponible
      if (response.data.budget_config) {
        budgetConfig.montant_total = response.data.budget_config.montant_total || 50000000
        budgetConfig.annee = response.data.budget_config.annee || '2024'
        budgetConfig.description = response.data.budget_config.description || ''
      }
      
      console.log('Statistiques municipales chargées:', statistiques)
      
    } else {
      throw new Error('Format de réponse invalide')
    }
    
  } catch (error) {
    console.error('Erreur lors du chargement des statistiques:', error)
    
    // Fallback vers des données simulées
    console.log('Utilisation des données simulées en fallback')
    statistiques.budget_projets_valides = 12500000 // 12.5M FCFA
    statistiques.nb_projets_en_attente = 8
    statistiques.nb_comptes_en_attente = 15
    statistiques.nb_votes_total = 234
    
    // Configuration budget par défaut
    budgetConfig.montant_total = 50000000 // 50M FCFA
    budgetConfig.annee = '2024'
    budgetConfig.description = 'Budget participatif municipal pour l\'amélioration des infrastructures locales'
    
    notificationStore.ajouterNotification({
      type: 'warning',
      message: 'Connexion au serveur impossible. Données simulées affichées.'
    })
  }
}

// Initialisation
onMounted(() => {
  chargerStatistiques()
  chargerComptesEnAttente()
  chargerProjetsEnAttente()
  chargerStatistiquesDetaillees()
  chargerVotesRecents()
  chargerCommentairesRecents()
})
</script>

<style scoped>
.municipality-dashboard {
  min-height: calc(100vh - 60px);
  background-color: #f8fafc;
}

.form-control {
  @apply block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500;
}

.btn {
  @apply inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed;
}

.btn-primary {
  @apply text-white bg-blue-600 hover:bg-blue-700 focus:ring-blue-500;
}

.btn-outline-secondary {
  @apply text-gray-700 bg-white border-gray-300 hover:bg-gray-50 focus:ring-blue-500;
}

.btn-success {
  @apply text-white bg-green-600 hover:bg-green-700 focus:ring-green-500;
}

.btn-danger {
  @apply text-white bg-red-600 hover:bg-red-700 focus:ring-red-500;
}

.btn-sm {
  @apply px-3 py-1.5 text-xs;
}
</style>
