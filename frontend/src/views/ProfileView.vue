<template>
  <div class="profile-view">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200 mb-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="py-6">
          <h1 class="text-2xl font-bold text-gray-900">
            <i class="fas fa-user-circle me-2 text-blue-600"></i>
            Mon Profil
          </h1>
          <p class="mt-1 text-sm text-gray-600">
            Gérez vos informations personnelles et vos documents justificatifs
          </p>
        </div>
      </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Informations personnelles -->
        <div class="lg:col-span-2">
          <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
              <h2 class="text-lg font-medium text-gray-900">
                <i class="fas fa-edit me-2 text-green-600"></i>
                Informations Personnelles
              </h2>
            </div>
            <div class="p-6">
              <form @submit.prevent="sauvegarderProfil" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                      <i class="fas fa-user me-1"></i> Prénom *
                    </label>
                    <input
                      v-model="profil.prenom"
                      type="text"
                      required
                      class="form-control"
                      :class="{ 'is-invalid': erreurs.prenom }"
                      placeholder="Votre prénom"
                    >
                    <div v-if="erreurs.prenom" class="invalid-feedback">
                      {{ erreurs.prenom }}
                    </div>
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                      <i class="fas fa-user me-1"></i> Nom *
                    </label>
                    <input
                      v-model="profil.nom"
                      type="text"
                      required
                      class="form-control"
                      :class="{ 'is-invalid': erreurs.nom }"
                      placeholder="Votre nom"
                    >
                    <div v-if="erreurs.nom" class="invalid-feedback">
                      {{ erreurs.nom }}
                    </div>
                  </div>
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-envelope me-1"></i> Email *
                  </label>
                  <input
                    v-model="profil.email"
                    type="email"
                    required
                    class="form-control"
                    :class="{ 'is-invalid': erreurs.email }"
                    placeholder="votre.email@exemple.com"
                  >
                  <div v-if="erreurs.email" class="invalid-feedback">
                    {{ erreurs.email }}
                  </div>
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-phone me-1"></i> Téléphone *
                  </label>
                  <input
                    v-model="profil.telephone"
                    type="tel"
                    required
                    class="form-control"
                    :class="{ 'is-invalid': erreurs.telephone }"
                    placeholder="+237 6XX XXX XXX"
                  >
                  <div v-if="erreurs.telephone" class="invalid-feedback">
                    {{ erreurs.telephone }}
                  </div>
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-map-marker-alt me-1"></i> Quartier
                  </label>
                  <input
                    v-model="profil.quartier"
                    type="text"
                    class="form-control"
                    placeholder="Votre quartier de résidence"
                  >
                </div>

                <!-- Changement de mot de passe -->
                <div class="border-t pt-6">
                  <h3 class="text-md font-medium text-gray-900 mb-4">
                    <i class="fas fa-lock me-2 text-yellow-600"></i>
                    Changer le Mot de Passe
                  </h3>
                  
                  <div class="space-y-4">
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-2">
                        Mot de passe actuel
                      </label>
                      <input
                        v-model="motsDePasse.actuel"
                        type="password"
                        class="form-control"
                        :class="{ 'is-invalid': erreurs.motDePasse }"
                        placeholder="Mot de passe actuel"
                      >
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                      <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                          Nouveau mot de passe
                        </label>
                        <input
                          v-model="motsDePasse.nouveau"
                          type="password"
                          class="form-control"
                          :class="{ 'is-invalid': erreurs.motDePasse }"
                          placeholder="Nouveau mot de passe"
                        >
                      </div>
                      
                      <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                          Confirmer le nouveau
                        </label>
                        <input
                          v-model="motsDePasse.confirmation"
                          type="password"
                          class="form-control"
                          :class="{ 'is-invalid': erreurs.motDePasse }"
                          placeholder="Confirmer le mot de passe"
                        >
                      </div>
                    </div>
                    
                    <div v-if="erreurs.motDePasse" class="text-red-600 text-sm">
                      {{ erreurs.motDePasse }}
                    </div>
                  </div>
                </div>

                <div class="flex justify-end space-x-3 pt-6 border-t">
                  <button
                    type="button"
                    @click="annulerModifications"
                    class="btn btn-outline-secondary"
                    :disabled="enCoursEnregistrement"
                  >
                    <i class="fas fa-times me-1"></i> Annuler
                  </button>
                  <button
                    type="submit"
                    class="btn btn-primary"
                    :disabled="enCoursEnregistrement"
                  >
                    <i v-if="enCoursEnregistrement" class="fas fa-spinner fa-spin me-1"></i>
                    <i v-else class="fas fa-save me-1"></i>
                    {{ enCoursEnregistrement ? 'Enregistrement...' : 'Enregistrer' }}
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
          <!-- Statut du compte -->
          <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">
              <i class="fas fa-info-circle me-2 text-blue-600"></i>
              Statut du Compte
            </h3>
            
            <div class="space-y-3">
              <div class="flex items-center justify-between">
                <span class="text-sm text-gray-600">Rôle :</span>
                <span class="badge" :class="badgeRoleClass">
                  <i :class="iconeRole" class="me-1"></i>
                  {{ labelRole }}
                </span>
              </div>
              
              <div class="flex items-center justify-between">
                <span class="text-sm text-gray-600">Statut :</span>
                <span class="badge" :class="badgeStatutClass">
                  <i :class="iconeStatut" class="me-1"></i>
                  {{ labelStatut }}
                </span>
              </div>
              
              <div class="flex items-center justify-between">
                <span class="text-sm text-gray-600">Avertissements :</span>
                <span class="text-sm font-medium" :class="couleurAvertissements">
                  {{ utilisateur.nombre_avertissements || 0 }}/3
                </span>
              </div>
              
              <div class="flex items-center justify-between">
                <span class="text-sm text-gray-600">Inscrit le :</span>
                <span class="text-sm text-gray-900">
                  {{ formaterDate(utilisateur.date_inscription) }}
                </span>
              </div>
            </div>
          </div>

          <!-- Documents justificatifs -->
          <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">
              <i class="fas fa-file-alt me-2 text-green-600"></i>
              Documents Justificatifs
            </h3>
            
            <div class="space-y-4">
              <!-- CNI -->
              <div>
                <div class="flex items-center justify-between mb-2">
                  <span class="text-sm font-medium text-gray-700">
                    <i class="fas fa-id-card me-1"></i> Carte d'Identité
                  </span>
                  <span class="badge" :class="badgeDocumentClass(utilisateur.documents?.cni?.statut)">
                    {{ labelStatutDocument(utilisateur.documents?.cni?.statut) }}
                  </span>
                </div>
                
                <div v-if="utilisateur.documents?.cni?.nom_fichier" class="text-xs text-gray-500 mb-2">
                  {{ utilisateur.documents.cni.nom_fichier }}
                </div>
                
                <input
                  ref="inputCNI"
                  type="file"
                  accept="image/*,.pdf"
                  @change="changerDocument('cni', $event)"
                  class="form-control form-control-sm"
                >
              </div>
              
              <!-- Facture d'électricité -->
              <div>
                <div class="flex items-center justify-between mb-2">
                  <span class="text-sm font-medium text-gray-700">
                    <i class="fas fa-bolt me-1"></i> Facture d'Électricité
                  </span>
                  <span class="badge" :class="badgeDocumentClass(utilisateur.documents?.facture_electricite?.statut)">
                    {{ labelStatutDocument(utilisateur.documents?.facture_electricite?.statut) }}
                  </span>
                </div>
                
                <div v-if="utilisateur.documents?.facture_electricite?.nom_fichier" class="text-xs text-gray-500 mb-2">
                  {{ utilisateur.documents.facture_electricite.nom_fichier }}
                </div>
                
                <input
                  ref="inputFacture"
                  type="file"
                  accept="image/*,.pdf"
                  @change="changerDocument('facture_electricite', $event)"
                  class="form-control form-control-sm"
                >
              </div>
            </div>
            
            <div class="mt-4 p-3 bg-blue-50 rounded-lg">
              <p class="text-xs text-blue-800">
                <i class="fas fa-info-circle me-1"></i>
                Les documents sont vérifiés manuellement par la municipalité. 
                Formats acceptés : JPG, PNG, PDF (max 5MB)
              </p>
            </div>
          </div>

          <!-- Statistiques personnelles -->
          <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">
              <i class="fas fa-chart-bar me-2 text-purple-600"></i>
              Mes Statistiques
            </h3>
            
            <div class="space-y-3">
              <div class="flex items-center justify-between">
                <span class="text-sm text-gray-600">
                  <i class="fas fa-lightbulb me-1"></i> Projets soumis
                </span>
                <span class="text-sm font-medium text-gray-900">
                  {{ statistiques.projets_soumis }}
                </span>
              </div>
              
              <div class="flex items-center justify-between">
                <span class="text-sm text-gray-600">
                  <i class="fas fa-vote-yea me-1"></i> Votes effectués
                </span>
                <span class="text-sm font-medium text-gray-900">
                  {{ statistiques.votes_effectues }}
                </span>
              </div>
              
              <div class="flex items-center justify-between">
                <span class="text-sm text-gray-600">
                  <i class="fas fa-comments me-1"></i> Commentaires
                </span>
                <span class="text-sm font-medium text-gray-900">
                  {{ statistiques.commentaires }}
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useNotificationStore } from '@/stores/notifications'
import { documentsAPI, utilisateursAPI, handleApiError } from '@/services/api'

const authStore = useAuthStore()
const notificationStore = useNotificationStore()

// État réactif
const utilisateur = computed(() => authStore.user)
const enCoursEnregistrement = ref(false)

// Données du formulaire
const profil = reactive({
  prenom: '',
  nom: '',
  email: '',
  telephone: '',
  quartier: ''
})

const motsDePasse = reactive({
  actuel: '',
  nouveau: '',
  confirmation: ''
})

const erreurs = reactive({})

const statistiques = reactive({
  projets_soumis: 0,
  votes_effectues: 0,
  commentaires: 0
})

// Références pour les inputs de fichier
const inputCNI = ref(null)
const inputFacture = ref(null)

// Computed pour les badges et icônes
const badgeRoleClass = computed(() => {
  const classes = {
    'citoyen': 'bg-blue-100 text-blue-800',
    'municipalite': 'bg-green-100 text-green-800',
    'administrateur': 'bg-purple-100 text-purple-800'
  }
  return classes[utilisateur.value?.role] || 'bg-gray-100 text-gray-800'
})

const iconeRole = computed(() => {
  const icones = {
    'citoyen': 'fas fa-user',
    'municipalite': 'fas fa-building',
    'administrateur': 'fas fa-user-shield'
  }
  return icones[utilisateur.value?.role] || 'fas fa-user'
})

const labelRole = computed(() => {
  const labels = {
    'citoyen': 'Citoyen',
    'municipalite': 'Municipalité',
    'administrateur': 'Administrateur'
  }
  return labels[utilisateur.value?.role] || 'Inconnu'
})

const badgeStatutClass = computed(() => {
  const classes = {
    'actif': 'bg-green-100 text-green-800',
    'en_attente': 'bg-yellow-100 text-yellow-800',
    'suspendu': 'bg-red-100 text-red-800'
  }
  return classes[utilisateur.value?.statut] || 'bg-gray-100 text-gray-800'
})

const iconeStatut = computed(() => {
  const icones = {
    'actif': 'fas fa-check-circle',
    'en_attente': 'fas fa-clock',
    'suspendu': 'fas fa-ban'
  }
  return icones[utilisateur.value?.statut] || 'fas fa-question-circle'
})

const labelStatut = computed(() => {
  const labels = {
    'actif': 'Actif',
    'en_attente': 'En attente',
    'suspendu': 'Suspendu'
  }
  return labels[utilisateur.value?.statut] || 'Inconnu'
})

const couleurAvertissements = computed(() => {
  const nb = utilisateur.value?.nombre_avertissements || 0
  if (nb >= 3) return 'text-red-600 font-bold'
  if (nb >= 2) return 'text-orange-600 font-medium'
  if (nb >= 1) return 'text-yellow-600'
  return 'text-green-600'
})

// Méthodes
function badgeDocumentClass(statut) {
  const classes = {
    'valide': 'bg-green-100 text-green-800',
    'en_attente': 'bg-yellow-100 text-yellow-800',
    'refuse': 'bg-red-100 text-red-800'
  }
  return classes[statut] || 'bg-gray-100 text-gray-800'
}

function labelStatutDocument(statut) {
  const labels = {
    'valide': 'Validé',
    'en_attente': 'En attente',
    'refuse': 'Refusé'
  }
  return labels[statut] || 'Non fourni'
}

function formaterDate(date) {
  if (!date) return 'N/A'
  return new Date(date).toLocaleDateString('fr-FR')
}

function initialiserProfil() {
  if (utilisateur.value) {
    profil.prenom = utilisateur.value.prenom || ''
    profil.nom = utilisateur.value.nom || ''
    profil.email = utilisateur.value.email || ''
    profil.telephone = utilisateur.value.telephone || ''
    profil.quartier = utilisateur.value.quartier || ''
  }
}

function validerFormulaire() {
  const nouvellesErreurs = {}
  
  if (!profil.prenom.trim()) {
    nouvellesErreurs.prenom = 'Le prénom est requis'
  }
  
  if (!profil.nom.trim()) {
    nouvellesErreurs.nom = 'Le nom est requis'
  }
  
  if (!profil.email.trim()) {
    nouvellesErreurs.email = 'L\'email est requis'
  } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(profil.email)) {
    nouvellesErreurs.email = 'Format d\'email invalide'
  }
  
  if (!profil.telephone.trim()) {
    nouvellesErreurs.telephone = 'Le téléphone est requis'
  }
  
  // Validation du changement de mot de passe
  if (motsDePasse.actuel || motsDePasse.nouveau || motsDePasse.confirmation) {
    if (!motsDePasse.actuel) {
      nouvellesErreurs.motDePasse = 'Le mot de passe actuel est requis'
    } else if (!motsDePasse.nouveau) {
      nouvellesErreurs.motDePasse = 'Le nouveau mot de passe est requis'
    } else if (motsDePasse.nouveau.length < 6) {
      nouvellesErreurs.motDePasse = 'Le mot de passe doit contenir au moins 6 caractères'
    } else if (motsDePasse.nouveau !== motsDePasse.confirmation) {
      nouvellesErreurs.motDePasse = 'Les mots de passe ne correspondent pas'
    }
  }
  
  Object.assign(erreurs, nouvellesErreurs)
  return Object.keys(nouvellesErreurs).length === 0
}

async function sauvegarderProfil() {
  if (!validerFormulaire()) return
  
  enCoursEnregistrement.value = true
  
  try {
    // Simulation de l'appel API
    await new Promise(resolve => setTimeout(resolve, 1500))
    
    // TODO: Remplacer par un vrai appel API
    // const response = await fetch('/api/utilisateurs.php?action=modifier_profil', {
    //   method: 'PUT',
    //   headers: { 'Content-Type': 'application/json' },
    //   body: JSON.stringify({ ...profil, ...motsDePasse })
    // })
    
    // Mise à jour du store
    authStore.updateUser({ ...profil })
    
    // Réinitialiser les mots de passe
    motsDePasse.actuel = ''
    motsDePasse.nouveau = ''
    motsDePasse.confirmation = ''
    
    notificationStore.ajouterNotification({
      type: 'success',
      titre: 'Profil mis à jour',
      message: 'Vos informations ont été sauvegardées avec succès.'
    })
    
  } catch (error) {
    console.error('Erreur lors de la sauvegarde:', error)
    notificationStore.ajouterNotification({
      type: 'error',
      titre: 'Erreur de sauvegarde',
      message: 'Une erreur est survenue lors de la sauvegarde.'
    })
  } finally {
    enCoursEnregistrement.value = false
  }
}

function annulerModifications() {
  initialiserProfil()
  motsDePasse.actuel = ''
  motsDePasse.nouveau = ''
  motsDePasse.confirmation = ''
  Object.keys(erreurs).forEach(key => delete erreurs[key])
}

async function changerDocument(type, event) {
  const fichier = event.target.files[0]
  if (!fichier) return
  
  // Validation du fichier
  const tailleMax = 5 * 1024 * 1024 // 5MB
  const typesAutorises = ['image/jpeg', 'image/png', 'application/pdf']
  
  if (fichier.size > tailleMax) {
    notificationStore.ajouterNotification({
      type: 'error',
      titre: 'Fichier trop volumineux',
      message: 'Le fichier ne doit pas dépasser 5MB.'
    })
    event.target.value = ''
    return
  }
  
  if (!typesAutorises.includes(fichier.type)) {
    notificationStore.ajouterNotification({
      type: 'error',
      titre: 'Format non supporté',
      message: 'Seuls les formats JPG, PNG et PDF sont acceptés.'
    })
    event.target.value = ''
    return
  }
  
  try {
    console.log(`Upload du document ${type} pour l'utilisateur ${authStore.user?.id}`)
    
    // Appel API réel pour l'upload de document
    const formData = new FormData()
    formData.append('document', fichier)
    formData.append('type_document', type)
    formData.append('utilisateur_id', authStore.user?.id)
    
    const response = await documentsAPI.upload(formData)
    
    if (response.success) {
      // Mettre à jour le statut du document localement
      if (type === 'cni') {
        documents.cni.statut = 'en_attente'
        documents.cni.nom_fichier = fichier.name
      } else if (type === 'facture_electricite') {
        documents.facture.statut = 'en_attente'
        documents.facture.nom_fichier = fichier.name
      }
      
      notificationStore.ajouterNotification({
        type: 'success',
        titre: 'Document téléchargé',
        message: `Votre ${type === 'cni' ? 'carte d\'identité' : 'facture d\'électricité'} a été téléchargée et est en cours de vérification.`
      })
      
      console.log('Document uploadé avec succès:', response.data)
      
    } else {
      throw new Error(response.message || 'Erreur lors de l\'upload')
    }
    
  } catch (error) {
    console.error('Erreur lors de l\'upload:', error)
    notificationStore.ajouterNotification({
      type: 'error',
      titre: 'Erreur de téléchargement',
      message: handleApiError(error, 'Une erreur est survenue lors du téléchargement du document')
    })
    event.target.value = ''
  }
}

async function chargerStatistiques() {
  try {
    // Simulation de l'appel API
    await new Promise(resolve => setTimeout(resolve, 500))
    
    // TODO: Remplacer par un vrai appel API
    // const response = await fetch(`/api/utilisateurs.php?action=statistiques&utilisateur_id=${utilisateur.value.id}`)
    // const data = await response.json()
    
    // Données simulées
    statistiques.projets_soumis = 3
    statistiques.votes_effectues = 12
    statistiques.commentaires = 8
    
  } catch (error) {
    console.error('Erreur lors du chargement des statistiques:', error)
  }
}

// Initialisation
onMounted(() => {
  initialiserProfil()
  chargerStatistiques()
})
</script>

<style scoped>
.profile-view {
  min-height: calc(100vh - 60px);
  background-color: #f8fafc;
}

.badge {
  @apply inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium;
}

.form-control {
  @apply block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500;
}

.form-control:focus {
  @apply ring-2 ring-blue-500 border-blue-500;
}

.form-control.is-invalid {
  @apply border-red-300 focus:ring-red-500 focus:border-red-500;
}

.invalid-feedback {
  @apply text-red-600 text-sm mt-1;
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
</style>
