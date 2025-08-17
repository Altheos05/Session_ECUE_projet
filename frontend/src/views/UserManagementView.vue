<template>
  <div class="user-management-view">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200 mb-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="py-6">
          <h1 class="text-2xl font-bold text-gray-900">
            <i class="fas fa-users me-2 text-blue-600"></i>
            Gestion des Utilisateurs
          </h1>
          <p class="mt-1 text-sm text-gray-600">
            Administration des comptes citoyens et agents municipaux
          </p>
        </div>
      </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <!-- Statistiques rapides -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <i class="fas fa-user-check text-2xl text-green-500"></i>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">
                    Citoyens Actifs
                  </dt>
                  <dd class="text-lg font-medium text-gray-900">
                    {{ statistiques.citoyens_actifs }}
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
                <i class="fas fa-user-clock text-2xl text-yellow-500"></i>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">
                    En Attente
                  </dt>
                  <dd class="text-lg font-medium text-gray-900">
                    {{ statistiques.en_attente }}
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
                <i class="fas fa-user-slash text-2xl text-red-500"></i>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">
                    Suspendus
                  </dt>
                  <dd class="text-lg font-medium text-gray-900">
                    {{ statistiques.suspendus }}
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
                <i class="fas fa-user-tie text-2xl text-purple-500"></i>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">
                    Agents Municipaux
                  </dt>
                  <dd class="text-lg font-medium text-gray-900">
                    {{ statistiques.agents_municipaux }}
                  </dd>
                </dl>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Tableau des citoyens -->
      <div class="bg-white shadow rounded-lg mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
          <div class="flex justify-between items-center">
            <h2 class="text-lg font-medium text-gray-900">
              <i class="fas fa-users me-2 text-blue-600"></i>
              Comptes Citoyens
            </h2>
            <div class="flex space-x-3">
              <div class="relative">
                <input
                  v-model="rechercheCitoyen"
                  type="text"
                  placeholder="Rechercher un citoyen..."
                  class="form-control pr-10"
                >
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                  <i class="fas fa-search text-gray-400"></i>
                </div>
              </div>
              <select v-model="filtreCitoyen" class="form-control">
                <option value="">Tous les statuts</option>
                <option value="actif">Actifs</option>
                <option value="en_attente">En attente</option>
                <option value="suspendu">Suspendus</option>
              </select>
            </div>
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Utilisateur
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Contact
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Quartier
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Statut
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Avertissements
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Inscription
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Actions
                </th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="citoyen in citoyensFiltres" :key="citoyen.id" class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <div class="flex-shrink-0 h-10 w-10">
                      <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                        <i class="fas fa-user text-blue-600"></i>
                      </div>
                    </div>
                    <div class="ml-4">
                      <div class="text-sm font-medium text-gray-900">
                        {{ citoyen.prenom }} {{ citoyen.nom }}
                      </div>
                      <div class="text-sm text-gray-500">
                        ID: {{ citoyen.id }}
                      </div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-900">{{ citoyen.email }}</div>
                  <div class="text-sm text-gray-500">{{ citoyen.telephone }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                  {{ citoyen.quartier }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="badgeStatutCitoyen(citoyen.statut)">
                    {{ formaterStatut(citoyen.statut) }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <span :class="couleurAvertissements(citoyen.nombre_avertissements)">
                      {{ citoyen.nombre_avertissements }}/3
                    </span>
                    <i v-if="citoyen.nombre_avertissements >= 2" 
                       class="fas fa-exclamation-triangle ml-2 text-orange-500"></i>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  {{ formaterDate(citoyen.date_inscription) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                  <button
                    v-if="citoyen.statut === 'suspendu'"
                    @click="reactiverUtilisateur(citoyen.id)"
                    :disabled="enCoursReactivation === citoyen.id"
                    class="btn btn-success btn-xs"
                  >
                    <i v-if="enCoursReactivation === citoyen.id" class="fas fa-spinner fa-spin me-1"></i>
                    <i v-else class="fas fa-user-check me-1"></i>
                    Réactiver
                  </button>
                  
                  <button
                    v-if="citoyen.statut === 'actif'"
                    @click="suspendreUtilisateur(citoyen.id)"
                    :disabled="enCoursSuspension === citoyen.id"
                    class="btn btn-danger btn-xs"
                  >
                    <i v-if="enCoursSuspension === citoyen.id" class="fas fa-spinner fa-spin me-1"></i>
                    <i v-else class="fas fa-user-slash me-1"></i>
                    Suspendre
                  </button>
                  
                  <button
                    @click="voirProfilCitoyen(citoyen.id)"
                    class="btn btn-outline-secondary btn-xs"
                  >
                    <i class="fas fa-eye me-1"></i>
                    Profil
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Section agents municipaux -->
      <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
          <div class="flex justify-between items-center">
            <h2 class="text-lg font-medium text-gray-900">
              <i class="fas fa-user-tie me-2 text-purple-600"></i>
              Agents Municipaux
            </h2>
            <button
              @click="ouvrirModalAjoutAgent"
              class="btn btn-primary"
            >
              <i class="fas fa-plus me-1"></i>
              Ajouter un Agent
            </button>
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Agent
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Contact
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Fonction
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Créé par
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Date Création
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Actions
                </th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="agent in agentsMunicipaux" :key="agent.id" class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <div class="flex-shrink-0 h-10 w-10">
                      <div class="h-10 w-10 rounded-full bg-purple-100 flex items-center justify-center">
                        <i class="fas fa-user-tie text-purple-600"></i>
                      </div>
                    </div>
                    <div class="ml-4">
                      <div class="text-sm font-medium text-gray-900">
                        {{ agent.prenom }} {{ agent.nom }}
                      </div>
                      <div class="text-sm text-gray-500">
                        ID: {{ agent.id }}
                      </div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-900">{{ agent.email }}</div>
                  <div class="text-sm text-gray-500">{{ agent.telephone }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                    {{ agent.fonction || 'Agent Municipal' }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  {{ agent.cree_par_nom || 'Administrateur' }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  {{ formaterDate(agent.date_inscription) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                  <button
                    @click="modifierAgent(agent.id)"
                    class="btn btn-outline-secondary btn-xs"
                  >
                    <i class="fas fa-edit me-1"></i>
                    Modifier
                  </button>
                  
                  <button
                    @click="supprimerAgent(agent.id)"
                    :disabled="enCoursSuppressionAgent === agent.id"
                    class="btn btn-danger btn-xs"
                  >
                    <i v-if="enCoursSuppressionAgent === agent.id" class="fas fa-spinner fa-spin me-1"></i>
                    <i v-else class="fas fa-trash me-1"></i>
                    Supprimer
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useNotificationStore } from '@/stores/notifications'

const authStore = useAuthStore()
const notificationStore = useNotificationStore()

// État réactif
const rechercheCitoyen = ref('')
const filtreCitoyen = ref('')
const enCoursReactivation = ref(null)
const enCoursSuspension = ref(null)
const enCoursSuppressionAgent = ref(null)

const statistiques = reactive({
  citoyens_actifs: 0,
  en_attente: 0,
  suspendus: 0,
  agents_municipaux: 0
})

const citoyens = ref([])
const agentsMunicipaux = ref([])

// Computed
const citoyensFiltres = computed(() => {
  let resultats = citoyens.value

  // Filtrage par recherche
  if (rechercheCitoyen.value) {
    const terme = rechercheCitoyen.value.toLowerCase()
    resultats = resultats.filter(citoyen => 
      citoyen.nom.toLowerCase().includes(terme) ||
      citoyen.prenom.toLowerCase().includes(terme) ||
      citoyen.email.toLowerCase().includes(terme) ||
      citoyen.quartier.toLowerCase().includes(terme)
    )
  }

  // Filtrage par statut
  if (filtreCitoyen.value) {
    resultats = resultats.filter(citoyen => citoyen.statut === filtreCitoyen.value)
  }

  return resultats
})

// Méthodes utilitaires
function formaterDate(dateString) {
  if (!dateString) return 'Non définie'
  return new Date(dateString).toLocaleDateString('fr-FR', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric'
  })
}

function formaterStatut(statut) {
  const statuts = {
    'actif': 'Actif',
    'en_attente': 'En attente',
    'suspendu': 'Suspendu'
  }
  return statuts[statut] || statut
}

function badgeStatutCitoyen(statut) {
  const classes = {
    'actif': 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800',
    'en_attente': 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800',
    'suspendu': 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800'
  }
  return classes[statut] || 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800'
}

function couleurAvertissements(nombre) {
  if (nombre >= 3) return 'text-red-600 font-bold'
  if (nombre >= 2) return 'text-orange-600 font-medium'
  if (nombre >= 1) return 'text-yellow-600'
  return 'text-green-600'
}

// Actions utilisateurs
async function reactiverUtilisateur(utilisateurId) {
  enCoursReactivation.value = utilisateurId
  
  try {
    await new Promise(resolve => setTimeout(resolve, 1500))
    
    // Mettre à jour le statut local
    const citoyen = citoyens.value.find(c => c.id === utilisateurId)
    if (citoyen) {
      citoyen.statut = 'actif'
      citoyen.nombre_avertissements = 0
      
      notificationStore.ajouterNotification({
        type: 'success',
        titre: 'Utilisateur réactivé',
        message: `Le compte de ${citoyen.prenom} ${citoyen.nom} a été réactivé avec succès.`
      })
    }
    
  } catch (error) {
    console.error('Erreur lors de la réactivation:', error)
    notificationStore.ajouterNotification({
      type: 'error',
      titre: 'Erreur de réactivation',
      message: 'Une erreur est survenue lors de la réactivation du compte.'
    })
  } finally {
    enCoursReactivation.value = null
  }
}

async function suspendreUtilisateur(utilisateurId) {
  const motif = prompt('Motif de suspension:')
  if (!motif || !motif.trim()) return
  
  enCoursSuspension.value = utilisateurId
  
  try {
    await new Promise(resolve => setTimeout(resolve, 1200))
    
    // Mettre à jour le statut local
    const citoyen = citoyens.value.find(c => c.id === utilisateurId)
    if (citoyen) {
      citoyen.statut = 'suspendu'
      
      notificationStore.ajouterNotification({
        type: 'info',
        titre: 'Utilisateur suspendu',
        message: `Le compte de ${citoyen.prenom} ${citoyen.nom} a été suspendu.`
      })
    }
    
  } catch (error) {
    console.error('Erreur lors de la suspension:', error)
    notificationStore.ajouterNotification({
      type: 'error',
      titre: 'Erreur de suspension',
      message: 'Une erreur est survenue lors de la suspension du compte.'
    })
  } finally {
    enCoursSuspension.value = null
  }
}

function voirProfilCitoyen(citoyenId) {
  notificationStore.ajouterNotification({
    type: 'info',
    titre: 'Profil utilisateur',
    message: `Ouverture du profil pour l'utilisateur ${citoyenId}`
  })
}

// Chargement des données
async function chargerCitoyens() {
  try {
    await new Promise(resolve => setTimeout(resolve, 800))
    
    // Données simulées
    citoyens.value = [
      {
        id: 1,
        nom: 'Kouassi',
        prenom: 'Jean',
        email: 'jean.kouassi@email.com',
        telephone: '+225 07 12 34 56 78',
        quartier: 'Cocody',
        statut: 'actif',
        nombre_avertissements: 0,
        date_inscription: '2024-01-15T10:30:00Z'
      },
      {
        id: 2,
        nom: 'Traoré',
        prenom: 'Aminata',
        email: 'aminata.traore@email.com',
        telephone: '+225 05 98 76 54 32',
        quartier: 'Adjamé',
        statut: 'actif',
        nombre_avertissements: 1,
        date_inscription: '2024-01-16T14:20:00Z'
      },
      {
        id: 3,
        nom: 'Bamba',
        prenom: 'Moussa',
        email: 'moussa.bamba@email.com',
        telephone: '+225 01 23 45 67 89',
        quartier: 'Yopougon',
        statut: 'suspendu',
        nombre_avertissements: 3,
        date_inscription: '2024-01-17T09:15:00Z'
      },
      {
        id: 4,
        nom: 'Koné',
        prenom: 'Marie',
        email: 'marie.kone@email.com',
        telephone: '+225 02 11 22 33 44',
        quartier: 'Treichville',
        statut: 'en_attente',
        nombre_avertissements: 0,
        date_inscription: '2024-01-18T11:45:00Z'
      },
      {
        id: 5,
        nom: 'Diabaté',
        prenom: 'Paul',
        email: 'paul.diabate@email.com',
        telephone: '+225 03 55 66 77 88',
        quartier: 'Marcory',
        statut: 'actif',
        nombre_avertissements: 2,
        date_inscription: '2024-01-19T08:30:00Z'
      }
    ]
    
  } catch (error) {
    console.error('Erreur lors du chargement des citoyens:', error)
  }
}

// Actions agents municipaux
function ouvrirModalAjoutAgent() {
  const nom = prompt('Nom de famille:')
  if (!nom) return
  
  const prenom = prompt('Prénom:')
  if (!prenom) return
  
  const email = prompt('Email:')
  if (!email) return
  
  const telephone = prompt('Téléphone:')
  if (!telephone) return
  
  ajouterAgent({ nom, prenom, email, telephone })
}

async function ajouterAgent(donneesAgent) {
  try {
    await new Promise(resolve => setTimeout(resolve, 1000))
    
    const nouvelAgent = {
      id: Date.now(),
      ...donneesAgent,
      role: 'municipalite',
      fonction: 'Agent Municipal',
      date_inscription: new Date().toISOString(),
      cree_par_nom: 'Administrateur'
    }
    
    agentsMunicipaux.value.push(nouvelAgent)
    
    notificationStore.ajouterNotification({
      type: 'success',
      titre: 'Agent ajouté',
      message: `L'agent ${donneesAgent.prenom} ${donneesAgent.nom} a été ajouté avec succès.`
    })
    
  } catch (error) {
    console.error('Erreur lors de l\'ajout de l\'agent:', error)
    notificationStore.ajouterNotification({
      type: 'error',
      titre: 'Erreur d\'ajout',
      message: 'Une erreur est survenue lors de l\'ajout de l\'agent.'
    })
  }
}

function modifierAgent(agentId) {
  notificationStore.ajouterNotification({
    type: 'info',
    titre: 'Modification agent',
    message: `Ouverture de la modification pour l'agent ${agentId}`
  })
}

async function supprimerAgent(agentId) {
  if (!confirm('Êtes-vous sûr de vouloir supprimer cet agent ?')) return
  
  enCoursSuppressionAgent.value = agentId
  
  try {
    await new Promise(resolve => setTimeout(resolve, 1000))
    
    const index = agentsMunicipaux.value.findIndex(a => a.id === agentId)
    if (index !== -1) {
      const agent = agentsMunicipaux.value[index]
      agentsMunicipaux.value.splice(index, 1)
      
      notificationStore.ajouterNotification({
        type: 'info',
        titre: 'Agent supprimé',
        message: `L'agent ${agent.prenom} ${agent.nom} a été supprimé.`
      })
    }
    
  } catch (error) {
    console.error('Erreur lors de la suppression:', error)
    notificationStore.ajouterNotification({
      type: 'error',
      titre: 'Erreur de suppression',
      message: 'Une erreur est survenue lors de la suppression de l\'agent.'
    })
  } finally {
    enCoursSuppressionAgent.value = null
  }
}

async function chargerAgentsMunicipaux() {
  try {
    await new Promise(resolve => setTimeout(resolve, 600))
    
    agentsMunicipaux.value = [
      {
        id: 101,
        nom: 'Yao',
        prenom: 'Sylvie',
        email: 'sylvie.yao@mairie.ci',
        telephone: '+225 07 88 99 00 11',
        fonction: 'Responsable Budget',
        date_inscription: '2023-06-15T09:00:00Z',
        cree_par_nom: 'Administrateur'
      },
      {
        id: 102,
        nom: 'Ouattara',
        prenom: 'Ibrahim',
        email: 'ibrahim.ouattara@mairie.ci',
        telephone: '+225 05 77 88 99 00',
        fonction: 'Agent Municipal',
        date_inscription: '2023-08-20T14:30:00Z',
        cree_par_nom: 'Administrateur'
      }
    ]
    
  } catch (error) {
    console.error('Erreur lors du chargement des agents:', error)
  }
}

// Chargement initial
onMounted(() => {
  // Données simulées
  statistiques.citoyens_actifs = 156
  statistiques.en_attente = 23
  statistiques.suspendus = 8
  statistiques.agents_municipaux = 12
  
  chargerCitoyens()
  chargerAgentsMunicipaux()
})
</script>

<style scoped>
.user-management-view {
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

.btn-success {
  @apply text-white bg-green-600 hover:bg-green-700 focus:ring-green-500;
}

.btn-danger {
  @apply text-white bg-red-600 hover:bg-red-700 focus:ring-red-500;
}

.btn-outline-secondary {
  @apply text-gray-700 bg-white border-gray-300 hover:bg-gray-50 focus:ring-blue-500;
}

.btn-xs {
  @apply px-2.5 py-1.5 text-xs;
}

/* Animations pour les tableaux */
tbody tr {
  transition: background-color 0.15s ease-in-out;
}

/* Styles pour les badges de statut */
.badge {
  @apply inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium;
}

/* Responsive design pour les tableaux */
@media (max-width: 768px) {
  .overflow-x-auto {
    -webkit-overflow-scrolling: touch;
  }
  
  table {
    font-size: 0.875rem;
  }
  
  th, td {
    padding: 0.75rem 0.5rem;
  }
}

/* Styles pour les icônes d'avertissement */
.warning-icon {
  animation: pulse 2s infinite;
}

@keyframes pulse {
  0%, 100% {
    opacity: 1;
  }
  50% {
    opacity: 0.5;
  }
}
</style>
