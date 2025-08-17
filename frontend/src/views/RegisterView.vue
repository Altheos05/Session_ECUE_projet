<template>
  <div class="register-view min-h-screen bg-gradient-to-br from-green-50 to-emerald-100 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl w-full space-y-8">
      <!-- Header -->
      <div class="text-center">
        <div class="mx-auto h-16 w-16 bg-green-600 rounded-full flex items-center justify-center mb-4">
          <i class="fas fa-user-plus text-2xl text-white"></i>
        </div>
        <h2 class="text-3xl font-bold text-gray-900 mb-2">
          Inscription Citoyen
        </h2>
        <p class="text-sm text-gray-600">
          Créez votre compte pour participer au budget municipal
        </p>
      </div>

      <!-- Formulaire d'inscription -->
      <div class="bg-white shadow-xl rounded-lg p-8">
        <form @submit.prevent="handleRegister" class="space-y-6">
          <!-- Informations personnelles -->
          <div class="border-b border-gray-200 pb-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">
              <i class="fas fa-user me-2 text-green-600"></i>
              Informations personnelles
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Nom <span class="text-red-500">*</span>
                </label>
                <input
                  v-model="registerForm.nom"
                  type="text"
                  required
                  class="form-control"
                  placeholder="Votre nom de famille"
                >
              </div>
              
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Prénom <span class="text-red-500">*</span>
                </label>
                <input
                  v-model="registerForm.prenom"
                  type="text"
                  required
                  class="form-control"
                  placeholder="Votre prénom"
                >
              </div>
            </div>
          </div>

          <!-- Contact -->
          <div class="border-b border-gray-200 pb-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">
              <i class="fas fa-envelope me-2 text-green-600"></i>
              Informations de contact
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Adresse email <span class="text-red-500">*</span>
                </label>
                <input
                  v-model="registerForm.email"
                  type="email"
                  required
                  class="form-control"
                  placeholder="votre.email@exemple.ci"
                >
              </div>
              
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Téléphone <span class="text-red-500">*</span>
                </label>
                <input
                  v-model="registerForm.telephone"
                  type="tel"
                  required
                  class="form-control"
                  placeholder="+225 XX XX XX XX XX"
                >
              </div>
            </div>
          </div>

          <!-- Localisation -->
          <div class="border-b border-gray-200 pb-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">
              <i class="fas fa-map-marker-alt me-2 text-green-600"></i>
              Localisation
            </h3>
            
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Quartier de résidence <span class="text-red-500">*</span>
              </label>
              <select 
                v-model="registerForm.quartier" 
                required
                class="form-control"
              >
                <option value="">Sélectionnez votre quartier</option>
                <option value="Centre-ville">Centre-ville</option>
                <option value="Plateau">Plateau</option>
                <option value="Cocody">Cocody</option>
                <option value="Yopougon">Yopougon</option>
                <option value="Adjamé">Adjamé</option>
                <option value="Treichville">Treichville</option>
                <option value="Marcory">Marcory</option>
                <option value="Koumassi">Koumassi</option>
              </select>
            </div>
          </div>

          <!-- Sécurité -->
          <div class="border-b border-gray-200 pb-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">
              <i class="fas fa-lock me-2 text-green-600"></i>
              Sécurité du compte
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Mot de passe <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                  <input
                    v-model="registerForm.password"
                    :type="showPassword ? 'text' : 'password'"
                    required
                    class="form-control pr-10"
                    placeholder="••••••••"
                    minlength="6"
                  >
                  <button
                    type="button"
                    @click="showPassword = !showPassword"
                    class="absolute inset-y-0 right-0 pr-3 flex items-center"
                  >
                    <i :class="showPassword ? 'fas fa-eye-slash' : 'fas fa-eye'" class="text-gray-400"></i>
                  </button>
                </div>
                <p class="text-xs text-gray-500 mt-1">Minimum 6 caractères</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Confirmer le mot de passe <span class="text-red-500">*</span>
                </label>
                <input
                  v-model="registerForm.confirmPassword"
                  type="password"
                  required
                  class="form-control"
                  placeholder="••••••••"
                  :class="{ 'border-red-300': passwordMismatch }"
                >
                <p v-if="passwordMismatch" class="text-xs text-red-500 mt-1">
                  Les mots de passe ne correspondent pas
                </p>
              </div>
            </div>
          </div>

          <!-- Documents justificatifs -->
          <div class="border-b border-gray-200 pb-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">
              <i class="fas fa-file-upload me-2 text-green-600"></i>
              Documents justificatifs
            </h3>
            <p class="text-sm text-gray-600 mb-4">
              Veuillez télécharger vos documents pour validation de votre compte
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <!-- CNI -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Carte Nationale d'Identité <span class="text-red-500">*</span>
                </label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-green-400 transition-colors">
                  <input
                    ref="cniInput"
                    type="file"
                    accept=".pdf,.jpg,.jpeg,.png"
                    @change="handleFileUpload($event, 'cni')"
                    class="hidden"
                    required
                  >
                  <div v-if="!registerForm.documents.cni" @click="$refs.cniInput.click()" class="cursor-pointer">
                    <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                    <p class="text-sm text-gray-600">Cliquez pour télécharger</p>
                    <p class="text-xs text-gray-400">PDF, JPG, PNG (max 5MB)</p>
                  </div>
                  <div v-else class="text-green-600">
                    <i class="fas fa-check-circle text-2xl mb-2"></i>
                    <p class="text-sm">{{ registerForm.documents.cni.name }}</p>
                    <button type="button" @click="removeFile('cni')" class="text-red-500 text-xs hover:underline">
                      Supprimer
                    </button>
                  </div>
                </div>
              </div>

              <!-- Facture électricité -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Facture d'électricité <span class="text-red-500">*</span>
                </label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-green-400 transition-colors">
                  <input
                    ref="factureInput"
                    type="file"
                    accept=".pdf,.jpg,.jpeg,.png"
                    @change="handleFileUpload($event, 'facture')"
                    class="hidden"
                    required
                  >
                  <div v-if="!registerForm.documents.facture" @click="$refs.factureInput.click()" class="cursor-pointer">
                    <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                    <p class="text-sm text-gray-600">Cliquez pour télécharger</p>
                    <p class="text-xs text-gray-400">PDF, JPG, PNG (max 5MB)</p>
                  </div>
                  <div v-else class="text-green-600">
                    <i class="fas fa-check-circle text-2xl mb-2"></i>
                    <p class="text-sm">{{ registerForm.documents.facture.name }}</p>
                    <button type="button" @click="removeFile('facture')" class="text-red-500 text-xs hover:underline">
                      Supprimer
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Conditions d'utilisation -->
          <div class="pb-6">
            <div class="flex items-start">
              <input
                v-model="registerForm.acceptTerms"
                id="accept-terms"
                type="checkbox"
                required
                class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded mt-1"
              >
              <label for="accept-terms" class="ml-3 text-sm text-gray-700">
                J'accepte les 
                <a href="#" class="text-green-600 hover:text-green-500 font-medium">conditions d'utilisation</a>
                et la 
                <a href="#" class="text-green-600 hover:text-green-500 font-medium">politique de confidentialité</a>
                de la plateforme de budget participatif municipal.
                <span class="text-red-500">*</span>
              </label>
            </div>
          </div>

          <!-- Bouton d'inscription -->
          <div>
            <button
              type="submit"
              :disabled="enCoursInscription || !formValid"
              class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
            >
              <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                <i v-if="enCoursInscription" class="fas fa-spinner fa-spin"></i>
                <i v-else class="fas fa-user-plus text-green-500 group-hover:text-green-400"></i>
              </span>
              {{ enCoursInscription ? 'Inscription en cours...' : 'Créer mon compte' }}
            </button>
          </div>

          <!-- Message d'erreur -->
          <div v-if="messageErreur" class="bg-red-50 border border-red-200 rounded-md p-4">
            <div class="flex">
              <div class="flex-shrink-0">
                <i class="fas fa-exclamation-circle text-red-400"></i>
              </div>
              <div class="ml-3">
                <p class="text-sm text-red-800">{{ messageErreur }}</p>
              </div>
            </div>
          </div>
        </form>

        <!-- Lien de connexion -->
        <div class="mt-6 pt-6 border-t border-gray-200 text-center">
          <p class="text-sm text-gray-600">
            Vous avez déjà un compte ?
            <router-link to="/login" class="font-medium text-green-600 hover:text-green-500">
              Se connecter
            </router-link>
          </p>
        </div>
      </div>

      <!-- Information importante -->
      <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex">
          <div class="flex-shrink-0">
            <i class="fas fa-info-circle text-blue-400"></i>
          </div>
          <div class="ml-3">
            <h3 class="text-sm font-medium text-blue-800">
              Processus de validation
            </h3>
            <div class="mt-2 text-sm text-blue-700">
              <p>Après votre inscription :</p>
              <ol class="list-decimal list-inside mt-1 space-y-1">
                <li>Votre compte sera créé avec un accès limité</li>
                <li>La municipalité vérifiera vos documents justificatifs</li>
                <li>Une fois validé, vous aurez accès à toutes les fonctionnalités</li>
                <li>Vous recevrez une notification de validation</li>
              </ol>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useNotificationStore } from '@/stores/notifications'
import { utilisateursAPI, handleApiError } from '@/services/api'

const router = useRouter()
const notificationStore = useNotificationStore()

// État réactif
const enCoursInscription = ref(false)
const showPassword = ref(false)
const messageErreur = ref('')

// Formulaire d'inscription
const registerForm = ref({
  nom: '',
  prenom: '',
  email: '',
  telephone: '',
  quartier: '',
  password: '',
  confirmPassword: '',
  documents: {
    cni: null,
    facture: null
  },
  acceptTerms: false
})

// Validation
const passwordMismatch = computed(() => {
  return registerForm.value.password && registerForm.value.confirmPassword && 
         registerForm.value.password !== registerForm.value.confirmPassword
})

const formValid = computed(() => {
  return registerForm.value.nom &&
         registerForm.value.prenom &&
         registerForm.value.email &&
         registerForm.value.telephone &&
         registerForm.value.quartier &&
         registerForm.value.password &&
         registerForm.value.confirmPassword &&
         !passwordMismatch.value &&
         registerForm.value.documents.cni &&
         registerForm.value.documents.facture &&
         registerForm.value.acceptTerms
})

// Méthodes
const handleFileUpload = (event, type) => {
  const file = event.target.files[0]
  if (!file) return

  // Vérifier la taille (max 5MB)
  if (file.size > 5 * 1024 * 1024) {
    messageErreur.value = 'Le fichier ne doit pas dépasser 5MB'
    return
  }

  // Vérifier le type
  const allowedTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png']
  if (!allowedTypes.includes(file.type)) {
    messageErreur.value = 'Format de fichier non supporté. Utilisez PDF, JPG ou PNG.'
    return
  }

  registerForm.value.documents[type] = file
  messageErreur.value = ''
}

const removeFile = (type) => {
  registerForm.value.documents[type] = null
  // Reset input
  if (type === 'cni') {
    document.querySelector('input[type="file"]').value = ''
  }
}

const handleRegister = async () => {
  messageErreur.value = ''
  enCoursInscription.value = true

  try {
    // Validation finale
    if (!formValid.value) {
      throw new Error('Veuillez remplir tous les champs obligatoires')
    }

    if (passwordMismatch.value) {
      throw new Error('Les mots de passe ne correspondent pas')
    }

    console.log('Début de l\'inscription avec documents...')

    // Créer FormData pour l'upload des fichiers
    const formData = new FormData()
    
    // Ajouter les données utilisateur
    formData.append('prenom', registerForm.value.prenom)
    formData.append('nom', registerForm.value.nom)
    formData.append('email', registerForm.value.email)
    formData.append('telephone', registerForm.value.telephone)
    formData.append('quartier', registerForm.value.quartier)
    formData.append('mot_de_passe', registerForm.value.mot_de_passe)
    
    // Ajouter les documents
    if (registerForm.value.documents.cni) {
      formData.append('cni', registerForm.value.documents.cni)
    }
    if (registerForm.value.documents.facture) {
      formData.append('facture', registerForm.value.documents.facture)
    }

    // Appel API pour inscription avec documents
    const response = await utilisateursAPI.inscrire(formData)

    if (response.success) {
      console.log('Inscription réussie:', response.data)
      
      // Notification de succès
      notificationStore.ajouterNotification({
        type: 'success',
        message: 'Inscription réussie ! Votre compte est en attente de validation par la municipalité.'
      })

      // Redirection vers login avec message
      router.push({
        path: '/login',
        query: { message: 'inscription-reussie' }
      })
      
    } else {
      throw new Error(response.message || 'Erreur lors de l\'inscription')
    }

  } catch (error) {
    console.error('Erreur d\'inscription:', error)
    messageErreur.value = error.message
    
    notificationStore.ajouterNotification({
      type: 'error',
      message: 'Erreur lors de l\'inscription : ' + error.message
    })
  } finally {
    enCoursInscription.value = false
  }
}
</script>

<style scoped>
.form-control {
  @apply w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-green-500 focus:border-green-500;
}

.register-view {
  background-image: 
    radial-gradient(circle at 25% 25%, rgba(34, 197, 94, 0.1) 0%, transparent 50%),
    radial-gradient(circle at 75% 75%, rgba(16, 185, 129, 0.1) 0%, transparent 50%);
}

/* Animation pour le formulaire */
.bg-white {
  animation: slideUp 0.6s ease-out;
}

@keyframes slideUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
</style>
