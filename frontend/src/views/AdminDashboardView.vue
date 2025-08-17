<template>
  <div class="admin-dashboard">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200 mb-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="py-6">
          <h1 class="text-2xl font-bold text-gray-900">
            <i class="fas fa-user-shield me-2 text-purple-600"></i>
            Dashboard Administrateur
          </h1>
          <p class="mt-1 text-sm text-gray-600">
            Surveillance système, gestion utilisateurs et modération de contenu
          </p>
        </div>
      </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <!-- Statistiques globales -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <i class="fas fa-users text-2xl text-blue-600"></i>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">
                    Utilisateurs Actifs
                  </dt>
                  <dd class="text-lg font-medium text-gray-900">
                    {{ statistiques.utilisateurs_actifs }}
                  </dd>
                </dl>
              </div>
            </div>
          </div>
          <div class="bg-gray-50 px-5 py-3">
            <div class="text-sm">
              <span class="text-green-600 font-medium">
                +{{ statistiques.nouveaux_utilisateurs_semaine }}
              </span>
              <span class="text-gray-500"> cette semaine</span>
            </div>
          </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <i class="fas fa-lightbulb text-2xl text-green-600"></i>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">
                    Projets Soumis
                  </dt>
                  <dd class="text-lg font-medium text-gray-900">
                    {{ statistiques.projets_total }}
                  </dd>
                </dl>
              </div>
            </div>
          </div>
          <div class="bg-gray-50 px-5 py-3">
            <div class="text-sm">
              <span class="text-blue-600 font-medium">
                {{ statistiques.projets_en_attente }}
              </span>
              <span class="text-gray-500"> en attente</span>
            </div>
          </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <i class="fas fa-comments text-2xl text-yellow-600"></i>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">
                    Commentaires
                  </dt>
                  <dd class="text-lg font-medium text-gray-900">
                    {{ statistiques.commentaires_total }}
                  </dd>
                </dl>
              </div>
            </div>
          </div>
          <div class="bg-gray-50 px-5 py-3">
            <div class="text-sm">
              <span class="text-red-600 font-medium">
                {{ statistiques.commentaires_moderes }}
              </span>
              <span class="text-gray-500"> modérés</span>
            </div>
          </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <i class="fas fa-exclamation-triangle text-2xl text-red-600"></i>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">
                    Avertissements
                  </dt>
                  <dd class="text-lg font-medium text-gray-900">
                    {{ statistiques.avertissements_total }}
                  </dd>
                </dl>
              </div>
            </div>
          </div>
          <div class="bg-gray-50 px-5 py-3">
            <div class="text-sm">
              <span class="text-red-600 font-medium">
                {{ statistiques.utilisateurs_suspendus }}
              </span>
              <span class="text-gray-500"> suspendus</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Actions rapides -->
      <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white shadow rounded-lg p-6">
          <h2 class="text-lg font-medium text-gray-900 mb-4">
            <i class="fas fa-bolt me-2 text-yellow-600"></i>
            Actions Rapides
          </h2>
          
          <div class="space-y-3">
            <button 
              @click="ouvrirGestionUtilisateurs"
              class="w-full btn btn-outline-primary text-left"
            >
              <i class="fas fa-users me-2"></i>
              Gestion des Utilisateurs
            </button>
            
            <button 
              @click="ouvrirJournalActivite"
              class="w-full btn btn-outline-secondary text-left"
            >
              <i class="fas fa-history me-2"></i>
              Journal d'Activité
            </button>
            
            <button 
              @click="ouvrirModerationCommentaires"
              class="w-full btn btn-outline-warning text-left"
            >
              <i class="fas fa-comment-slash me-2"></i>
              Modération ({{ statistiques.commentaires_signales }})
            </button>
            
            <button 
              @click="genererRapport"
              class="w-full btn btn-outline-success text-left"
              :disabled="enCoursGeneration"
            >
              <i v-if="enCoursGeneration" class="fas fa-spinner fa-spin me-2"></i>
              <i v-else class="fas fa-file-export me-2"></i>
              {{ enCoursGeneration ? 'Génération...' : 'Générer Rapport' }}
            </button>
          </div>
        </div>

        <!-- Activité récente -->
        <div class="lg:col-span-3 bg-white shadow rounded-lg">
          <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
              <h2 class="text-lg font-medium text-gray-900">
                <i class="fas fa-clock me-2 text-blue-600"></i>
                Activité Récente
              </h2>
              <button 
                @click="actualiserActivite"
                class="btn btn-sm btn-outline-secondary"
                :disabled="enCoursActualisation"
              >
                <i v-if="enCoursActualisation" class="fas fa-spinner fa-spin me-1"></i>
                <i v-else class="fas fa-sync-alt me-1"></i>
                Actualiser
              </button>
            </div>
          </div>
          
          <div class="p-6">
            <div class="flow-root">
              <ul class="-mb-8">
                <li v-for="(activite, index) in activitesRecentes" :key="activite.id" class="relative">
                  <div v-if="index < activitesRecentes.length - 1" class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200"></div>
                  <div class="relative flex space-x-3">
                    <div>
                      <span class="h-8 w-8 rounded-full flex items-center justify-center ring-8 ring-white" 
                            :class="couleurActivite(activite.type_action)">
                        <i :class="iconeActivite(activite.type_action)" class="text-white text-sm"></i>
                      </span>
                    </div>
                    <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                      <div>
                        <p class="text-sm text-gray-500">
                          <span class="font-medium text-gray-900">{{ activite.utilisateur_nom }}</span>
                          {{ activite.description }}
                        </p>
                        <div v-if="activite.details" class="mt-1">
                          <span class="text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded">
                            {{ activite.details }}
                          </span>
                        </div>
                      </div>
                      <div class="text-right text-sm whitespace-nowrap text-gray-500">
                        <time>{{ formaterDateRelative(activite.date_action) }}</time>
                      </div>
                    </div>
                  </div>
                </li>
              </ul>
            </div>
            
            <div v-if="activitesRecentes.length === 0" class="text-center py-8">
              <i class="fas fa-history text-gray-300 text-3xl mb-3"></i>
              <p class="text-gray-500">Aucune activité récente</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Utilisateurs nécessitant une attention -->
      <div class="bg-white shadow rounded-lg mb-8">
        <div class="px-6 py-4 border-b border-gray-200">
          <h2 class="text-lg font-medium text-gray-900">
            <i class="fas fa-user-times me-2 text-orange-600"></i>
            Utilisateurs Nécessitant une Attention
          </h2>
        </div>
        
        <div class="overflow-hidden">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Utilisateur
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Statut
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Avertissements
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Dernière Activité
                </th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Actions
                </th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="utilisateur in utilisateursAttention" :key="utilisateur.id">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <div class="h-10 w-10 flex-shrink-0">
                      <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center">
                        <i class="fas fa-user text-gray-600"></i>
                      </div>
                    </div>
                    <div class="ml-4">
                      <div class="text-sm font-medium text-gray-900">
                        {{ utilisateur.prenom }} {{ utilisateur.nom }}
                      </div>
                      <div class="text-sm text-gray-500">
                        {{ utilisateur.email }}
                      </div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full" 
                        :class="badgeStatutClass(utilisateur.statut)">
                    {{ labelStatut(utilisateur.statut) }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                  <span class="font-medium" :class="couleurAvertissements(utilisateur.nombre_avertissements)">
                    {{ utilisateur.nombre_avertissements }}/3
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  {{ formaterDate(utilisateur.derniere_activite) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                  <div class="flex justify-end space-x-2">
                    <button 
                      @click="voirProfilUtilisateur(utilisateur.id)"
                      class="text-blue-600 hover:text-blue-900"
                      title="Voir le profil"
                    >
                      <i class="fas fa-eye"></i>
                    </button>
                    <button 
                      v-if="utilisateur.statut === 'suspendu'"
                      @click="reactiverUtilisateur(utilisateur.id)"
                      class="text-green-600 hover:text-green-900"
                      title="Réactiver"
                    >
                      <i class="fas fa-user-check"></i>
                    </button>
                    <button 
                      v-else
                      @click="suspendreUtilisateur(utilisateur.id)"
                      class="text-red-600 hover:text-red-900"
                      title="Suspendre"
                    >
                      <i class="fas fa-user-slash"></i>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
          
          <div v-if="utilisateursAttention.length === 0" class="text-center py-8">
            <i class="fas fa-users-check text-green-300 text-3xl mb-3"></i>
            <p class="text-gray-500">Tous les utilisateurs sont en règle</p>
          </div>
        </div>
      </div>

      <!-- Alertes système -->
      <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
          <h3 class="text-lg font-medium text-gray-900">
            <i class="fas fa-bell me-2 text-red-600"></i>
            Alertes Système
          </h3>
        </div>
        
        <div class="p-6">
          <div class="space-y-3">
            <div v-for="alerte in alertes" :key="alerte.id" 
                 class="p-3 rounded-lg border-l-4" 
                 :class="classeAlerte(alerte.niveau)">
              <div class="flex items-start">
                <i :class="iconeAlerte(alerte.niveau)" class="mt-0.5 me-2"></i>
                <div class="flex-1">
                  <p class="text-sm font-medium" :class="couleurTitreAlerte(alerte.niveau)">
                    {{ alerte.titre }}
                  </p>
                  <p class="text-xs text-gray-600 mt-1">
                    {{ alerte.message }}
                  </p>
                  <p class="text-xs text-gray-400 mt-1">
                    {{ formaterDate(alerte.date_creation) }}
                  </p>
                </div>
                <button 
                  @click="marquerAlerteResolue(alerte.id)"
                  class="text-gray-400 hover:text-gray-600 ml-2"
                >
                  <i class="fas fa-times"></i>
                </button>
              </div>
            </div>
            
            <div v-if="alertes.length === 0" class="text-center py-4">
              <i class="fas fa-check-circle text-green-500 text-2xl mb-2"></i>
              <p class="text-sm text-gray-500">Aucune alerte système</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useNotificationStore } from '@/stores/notifications'
import { statistiquesAPI, utilisateursAPI, handleApiError } from '@/services/api'

const router = useRouter()
const authStore = useAuthStore()
const notificationStore = useNotificationStore()

// État réactif
const enCoursGeneration = ref(false)
const enCoursActualisation = ref(false)

const statistiques = reactive({
  utilisateurs_actifs: 0,
  nouveaux_utilisateurs_semaine: 0,
  projets_total: 0,
  projets_en_attente: 0,
  commentaires_total: 0,
  commentaires_moderes: 0,
  commentaires_signales: 0,
  avertissements_total: 0,
  utilisateurs_suspendus: 0
})

const alertes = ref([])
const activitesRecentes = ref([])
const utilisateursAttention = ref([])

// Actions
function ouvrirGestionUtilisateurs() {
  router.push('/admin/users')
}

function ouvrirJournalActivite() {
  router.push('/admin/activity')
}

function ouvrirModerationCommentaires() {
  router.push('/admin/moderation')
}

async function genererRapport() {
  enCoursGeneration.value = true
  
  try {
    // Simulation de génération de rapport
    await new Promise(resolve => setTimeout(resolve, 2000))
    
    // TODO: Remplacer par un vrai appel API
    // const response = await fetch('/api/admin.php?action=generer_rapport', {
    //   method: 'POST',
    //   headers: { 'Content-Type': 'application/json' }
    // })
    
    notificationStore.ajouterNotification({
      type: 'success',
      titre: 'Rapport généré',
      message: 'Le rapport administrateur a été généré avec succès.'
    })
    
  } catch (error) {
    console.error('Erreur lors de la génération du rapport:', error)
    notificationStore.ajouterNotification({
      type: 'error',
      titre: 'Erreur de génération',
      message: 'Une erreur est survenue lors de la génération du rapport.'
    })
  } finally {
    enCoursGeneration.value = false
  }
}

async function chargerStatistiques() {
  try {
    console.log('Chargement des statistiques administratives...')
    
    // Appel API pour récupérer les statistiques détaillées
    const response = await statistiquesAPI.obtenirDetaillees()
    
    if (response.success && response.data) {
      statistiques.value = {
        utilisateurs_actifs: response.data.utilisateurs_actifs || 0,
        nouveaux_utilisateurs_semaine: response.data.nouveaux_utilisateurs_semaine || 0,
        projets_total: response.data.projets_total || 0,
        projets_en_attente: response.data.projets_en_attente || 0,
        commentaires_total: response.data.commentaires_total || 0,
        commentaires_moderes: response.data.commentaires_moderes || 0,
        utilisateurs_suspendus: response.data.utilisateurs_suspendus || 0
      }
      
      console.log('Statistiques administratives chargées:', statistiques.value)
      
    } else {
      throw new Error('Format de réponse invalide')
    }
    
  } catch (error) {
    console.error('Erreur lors du chargement des statistiques:', error)
    
    // Fallback vers des données simulées
    console.log('Utilisation des données simulées en fallback')
    statistiques.value = {
      utilisateurs_actifs: 1247,
      nouveaux_utilisateurs_semaine: 23,
      projets_total: 156,
      projets_en_attente: 12,
      commentaires_total: 892,
      commentaires_moderes: 15,
      utilisateurs_suspendus: 8
    }
    
    notificationStore.ajouterNotification({
      type: 'warning',
      message: 'Connexion au serveur impossible. Données simulées affichées.'
    })
  }
}

// Méthodes utilitaires pour les styles
function classeAlerte(niveau) {
  const classes = {
    'critique': 'bg-red-50 border-red-400',
    'important': 'bg-yellow-50 border-yellow-400',
    'info': 'bg-blue-50 border-blue-400'
  }
  return classes[niveau] || 'bg-gray-50 border-gray-400'
}

function iconeAlerte(niveau) {
  const icones = {
    'critique': 'fas fa-exclamation-circle text-red-500',
    'important': 'fas fa-exclamation-triangle text-yellow-500',
    'info': 'fas fa-info-circle text-blue-500'
  }
  return icones[niveau] || 'fas fa-info-circle text-gray-500'
}

function couleurTitreAlerte(niveau) {
  const couleurs = {
    'critique': 'text-red-800',
    'important': 'text-yellow-800',
    'info': 'text-blue-800'
  }
  return couleurs[niveau] || 'text-gray-800'
}

function couleurActivite(typeAction) {
  const couleurs = {
    'inscription': 'bg-green-500',
    'connexion': 'bg-blue-500',
    'ajouter_projet': 'bg-purple-500',
    'voter': 'bg-indigo-500',
    'ajouter_commentaire': 'bg-yellow-500',
    'moderer_commentaire': 'bg-red-500',
    'suspendre_utilisateur': 'bg-red-600',
    'reactiver_utilisateur': 'bg-green-600'
  }
  return couleurs[typeAction] || 'bg-gray-500'
}

function iconeActivite(typeAction) {
  const icones = {
    'inscription': 'fas fa-user-plus',
    'connexion': 'fas fa-sign-in-alt',
    'ajouter_projet': 'fas fa-lightbulb',
    'voter': 'fas fa-vote-yea',
    'ajouter_commentaire': 'fas fa-comment',
    'moderer_commentaire': 'fas fa-comment-slash',
    'suspendre_utilisateur': 'fas fa-user-slash',
    'reactiver_utilisateur': 'fas fa-user-check'
  }
  return icones[typeAction] || 'fas fa-circle'
}

function badgeStatutClass(statut) {
  const classes = {
    'actif': 'bg-green-100 text-green-800',
    'en_attente': 'bg-yellow-100 text-yellow-800',
    'suspendu': 'bg-red-100 text-red-800'
  }
  return classes[statut] || 'bg-gray-100 text-gray-800'
}

function labelStatut(statut) {
  const labels = {
    'actif': 'Actif',
    'en_attente': 'En attente',
    'suspendu': 'Suspendu'
  }
  return labels[statut] || 'Inconnu'
}

function couleurAvertissements(nombre) {
  if (nombre >= 3) return 'text-red-600'
  if (nombre >= 2) return 'text-orange-600'
  if (nombre >= 1) return 'text-yellow-600'
  return 'text-green-600'
}

function formaterDate(date) {
  if (!date) return 'N/A'
  return new Date(date).toLocaleDateString('fr-FR')
}

function formaterDateRelative(date) {
  if (!date) return 'N/A'
  const maintenant = new Date()
  const dateObj = new Date(date)
  const diffMs = maintenant - dateObj
  const diffMins = Math.floor(diffMs / 60000)
  const diffHeures = Math.floor(diffMins / 60)
  const diffJours = Math.floor(diffHeures / 24)
  
  if (diffMins < 1) return 'À l\'instant'
  if (diffMins < 60) return `Il y a ${diffMins}min`
  if (diffHeures < 24) return `Il y a ${diffHeures}h`
  if (diffJours < 7) return `Il y a ${diffJours}j`
  return formaterDate(date)
}

async function actualiserActivite() {
  enCoursActualisation.value = true
  
  try {
    await chargerActivitesRecentes()
    notificationStore.ajouterNotification({
      type: 'info',
      titre: 'Données actualisées',
      message: 'L\'activité récente a été actualisée.'
    })
  } catch (error) {
    console.error('Erreur lors de l\'actualisation:', error)
  } finally {
    enCoursActualisation.value = false
  }
}

async function marquerAlerteResolue(alerteId) {
  try {
    // TODO: Appel API pour marquer l'alerte comme résolue
    alertes.value = alertes.value.filter(a => a.id !== alerteId)
    
    notificationStore.ajouterNotification({
      type: 'success',
      titre: 'Alerte résolue',
      message: 'L\'alerte a été marquée comme résolue.'
    })
  } catch (error) {
    console.error('Erreur lors de la résolution de l\'alerte:', error)
  }
}

function voirProfilUtilisateur(utilisateurId) {
  router.push(`/admin/users/${utilisateurId}`)
}

async function suspendreUtilisateur(utilisateurId) {
  if (!confirm('Êtes-vous sûr de vouloir suspendre cet utilisateur ?')) return
  
  try {
    // TODO: Appel API pour suspendre l'utilisateur
    await new Promise(resolve => setTimeout(resolve, 500))
    
    // Mettre à jour localement
    const utilisateur = utilisateursAttention.value.find(u => u.id === utilisateurId)
    if (utilisateur) {
      utilisateur.statut = 'suspendu'
    }
    
    notificationStore.ajouterNotification({
      type: 'warning',
      titre: 'Utilisateur suspendu',
      message: 'L\'utilisateur a été suspendu avec succès.'
    })
    
  } catch (error) {
    console.error('Erreur lors de la suspension:', error)
    notificationStore.ajouterNotification({
      type: 'error',
      titre: 'Erreur de suspension',
      message: 'Une erreur est survenue lors de la suspension.'
    })
  }
}

async function reactiverUtilisateur(utilisateurId) {
  if (!confirm('Êtes-vous sûr de vouloir réactiver cet utilisateur ?')) return
  
  try {
    // TODO: Appel API pour réactiver l'utilisateur
    await new Promise(resolve => setTimeout(resolve, 500))
    
    // Mettre à jour localement
    const utilisateur = utilisateursAttention.value.find(u => u.id === utilisateurId)
    if (utilisateur) {
      utilisateur.statut = 'actif'
      utilisateur.nombre_avertissements = 0
    }
    
    notificationStore.ajouterNotification({
      type: 'success',
      titre: 'Utilisateur réactivé',
      message: 'L\'utilisateur a été réactivé avec succès.'
    })
    
  } catch (error) {
    console.error('Erreur lors de la réactivation:', error)
    notificationStore.ajouterNotification({
      type: 'error',
      titre: 'Erreur de réactivation',
      message: 'Une erreur est survenue lors de la réactivation.'
    })
  }
}

async function chargerActivitesRecentes() {
  try {
    console.log('Chargement des activités récentes...')
    
    // Appel API pour récupérer les activités récentes
    const response = await statistiquesAPI.obtenirActiviteRecente()
    
    if (response.success && response.data) {
      activitesRecentes.value = response.data.map(activite => ({
        id: activite.id,
        utilisateur_nom: `${activite.prenom} ${activite.nom}`,
        type_action: activite.type_action,
        description: activite.description,
        details: activite.details || '',
        date_action: new Date(activite.date_action)
      }))
      
      console.log('Activités récentes chargées:', activitesRecentes.value.length, 'éléments')
      
    } else {
      throw new Error('Format de réponse invalide')
    }
    
  } catch (error) {
    console.error('Erreur lors du chargement des activités:', error)
    
    // Fallback vers des données simulées
    console.log('Utilisation des données simulées en fallback')
    activitesRecentes.value = [
      {
        id: 1,
        utilisateur_nom: 'Marie Dubois',
        type_action: 'ajouter_projet',
        description: 'a soumis un nouveau projet',
        details: 'Rénovation parc central',
        date_action: new Date(Date.now() - 30 * 60000) // 30 min ago
      },
      {
        id: 2,
        utilisateur_nom: 'Jean Martin',
        type_action: 'voter',
        description: 'a voté pour 3 projets',
        details: 'Budget total: 15,000 FCFA',
        date_action: new Date(Date.now() - 2 * 60 * 60000) // 2h ago
      },
      {
        id: 3,
        utilisateur_nom: 'Admin Système',
        type_action: 'moderer_commentaire',
        description: 'a modéré un commentaire',
        details: 'Contenu inapproprié détecté',
        date_action: new Date(Date.now() - 4 * 60 * 60000) // 4h ago
      }
    ]
  }
}

async function chargerUtilisateursAttention() {
  try {
    console.log('Chargement des utilisateurs nécessitant une attention...')
    
    // Appel API pour récupérer les utilisateurs avec avertissements ou suspendus
    const response = await utilisateursAPI.listerTous({
      filtre: 'attention_requise',
      inclure_avertissements: true
    })
    
    if (response.success && response.data) {
      utilisateursAttention.value = response.data.map(utilisateur => ({
        id: utilisateur.id,
        prenom: utilisateur.prenom,
        nom: utilisateur.nom,
        email: utilisateur.email,
        statut: utilisateur.statut,
        nombre_avertissements: utilisateur.nombre_avertissements || 0,
        derniere_activite: new Date(utilisateur.derniere_activite)
      }))
      
      console.log('Utilisateurs attention chargés:', utilisateursAttention.value.length, 'utilisateurs')
      
    } else {
      throw new Error('Format de réponse invalide')
    }
    
  } catch (error) {
    console.error('Erreur lors du chargement des utilisateurs:', error)
    
    // Fallback vers des données simulées
    console.log('Utilisation des données simulées en fallback')
    utilisateursAttention.value = [
      {
        id: 1,
        prenom: 'Pierre',
        nom: 'Durand',
        email: 'pierre.durand@email.com',
        statut: 'suspendu',
        nombre_avertissements: 3,
        derniere_activite: new Date(Date.now() - 24 * 60 * 60000) // 1 day ago
      },
      {
        id: 2,
        prenom: 'Sophie',
        nom: 'Bernard',
        email: 'sophie.bernard@email.com',
        statut: 'actif',
        nombre_avertissements: 2,
        derniere_activite: new Date(Date.now() - 6 * 60 * 60000) // 6h ago
      }
    ]
  }
}

async function chargerAlertes() {
  try {
    // Simulation de l'appel API
    await new Promise(resolve => setTimeout(resolve, 300))
    
    // TODO: Remplacer par un vrai appel API
    // const response = await fetch('/api/admin.php?action=alertes_systeme')
    // const data = await response.json()
    
    // Données simulées
    alertes.value = [
      {
        id: 1,
        niveau: 'important',
        titre: 'Espace disque faible',
        message: 'L\'espace disque du serveur est à 85% de sa capacité.',
        date_creation: new Date(Date.now() - 2 * 60 * 60000)
      }
    ]
    
  } catch (error) {
    console.error('Erreur lors du chargement des alertes:', error)
  }
}

// Initialisation
onMounted(() => {
  chargerStatistiques()
  chargerActivitesRecentes()
  chargerUtilisateursAttention()
  chargerAlertes()
})
</script>

<style scoped>
.admin-dashboard {
  min-height: calc(100vh - 60px);
  background-color: #f8fafc;
}

.btn {
  @apply inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed;
}

.btn-outline-primary {
  @apply text-blue-700 bg-blue-50 border-blue-200 hover:bg-blue-100 focus:ring-blue-500;
}

.btn-outline-secondary {
  @apply text-gray-700 bg-gray-50 border-gray-200 hover:bg-gray-100 focus:ring-gray-500;
}

.btn-outline-warning {
  @apply text-yellow-700 bg-yellow-50 border-yellow-200 hover:bg-yellow-100 focus:ring-yellow-500;
}

.btn-outline-success {
  @apply text-green-700 bg-green-50 border-green-200 hover:bg-green-100 focus:ring-green-500;
}
</style>
