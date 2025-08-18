<template>
  <div class="card max-w-2xl mx-auto">
    <div class="card-header text-center">
      <div class="w-16 h-16 bg-orange text-white rounded-full flex items-center justify-center text-2xl mx-auto mb-4">
        <i class="bi bi-person-plus"></i>
      </div>
      <h2 class="text-2xl font-bold text-gray-900 mb-2">Inscription Citoyen</h2>
      <p class="text-gray-600">Créez votre compte pour participer au budget municipal</p>
    </div>

    <div class="card-body">
      <!-- Étapes d'inscription -->
      <div class="mb-6">
        <div class="flex items-center justify-center space-x-4">
          <div class="flex items-center">
            <div :class="['w-8 h-8 rounded-full flex items-center justify-center text-sm font-medium', 
                         etapeActuelle >= 1 ? 'bg-primary-color text-white' : 'bg-gray-200 text-gray-600']">
              1
            </div>
            <span class="ml-2 text-sm text-gray-600">Informations</span>
          </div>
          <div class="w-8 h-0.5 bg-gray-200"></div>
          <div class="flex items-center">
            <div :class="['w-8 h-8 rounded-full flex items-center justify-center text-sm font-medium', 
                         etapeActuelle >= 2 ? 'bg-primary-color text-white' : 'bg-gray-200 text-gray-600']">
              2
            </div>
            <span class="ml-2 text-sm text-gray-600">Justificatifs</span>
          </div>
          <div class="w-8 h-0.5 bg-gray-200"></div>
          <div class="flex items-center">
            <div :class="['w-8 h-8 rounded-full flex items-center justify-center text-sm font-medium', 
                         etapeActuelle >= 3 ? 'bg-primary-color text-white' : 'bg-gray-200 text-gray-600']">
              3
            </div>
            <span class="ml-2 text-sm text-gray-600">Confirmation</span>
          </div>
        </div>
      </div>

      <!-- Étape 1: Informations personnelles -->
      <div v-if="etapeActuelle === 1">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informations Personnelles</h3>
        
        <form @submit.prevent="validerEtape1">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="form-group">
              <label for="nom" class="form-label">Nom *</label>
              <input
                id="nom"
                v-model="form.nom"
                type="text"
                class="form-input"
                :class="{ error: errors.nom }"
                placeholder="Votre nom de famille"
                required
              >
              <span v-if="errors.nom" class="text-error text-sm mt-1 block">{{ errors.nom }}</span>
            </div>

            <div class="form-group">
              <label for="prenom" class="form-label">Prénom *</label>
              <input
                id="prenom"
                v-model="form.prenom"
                type="text"
                class="form-input"
                :class="{ error: errors.prenom }"
                placeholder="Votre prénom"
                required
              >
              <span v-if="errors.prenom" class="text-error text-sm mt-1 block">{{ errors.prenom }}</span>
            </div>
          </div>

          <div class="form-group">
            <label for="email" class="form-label">Email *</label>
            <input
              id="email"
              v-model="form.email"
              type="email"
              class="form-input"
              :class="{ error: errors.email }"
              placeholder="votre.email@exemple.ci"
              required
            >
            <span v-if="errors.email" class="text-error text-sm mt-1 block">{{ errors.email }}</span>
          </div>

          <div class="form-group">
            <label for="telephone" class="form-label">Téléphone *</label>
            <input
              id="telephone"
              v-model="form.telephone"
              type="tel"
              class="form-input"
              :class="{ error: errors.telephone }"
              placeholder="+225 XX XX XX XX XX"
              required
            >
            <span v-if="errors.telephone" class="text-error text-sm mt-1 block">{{ errors.telephone }}</span>
          </div>

          <div class="form-group">
            <label for="quartier" class="form-label">Quartier de résidence *</label>
            <select
              id="quartier"
              v-model="form.quartier"
              class="form-input"
              :class="{ error: errors.quartier }"
              required
            >
              <option value="">Sélectionnez votre quartier</option>
              <option value="Adjamé">Adjamé</option>
              <option value="Abobo">Abobo</option>
              <option value="Cocody">Cocody</option>
              <option value="Koumassi">Koumassi</option>
              <option value="Marcory">Marcory</option>
              <option value="Plateau">Plateau</option>
              <option value="Port-Bouët">Port-Bouët</option>
              <option value="Treichville">Treichville</option>
              <option value="Yopougon">Yopougon</option>
              <option value="Autre">Autre</option>
            </select>
            <span v-if="errors.quartier" class="text-error text-sm mt-1 block">{{ errors.quartier }}</span>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="form-group">
              <label for="password" class="form-label">Mot de passe *</label>
              <div class="relative">
                <input
                  id="password"
                  v-model="form.password"
                  :type="showPassword ? 'text' : 'password'"
                  class="form-input pr-10"
                  :class="{ error: errors.password }"
                  placeholder="Minimum 6 caractères"
                  required
                >
                <button
                  type="button"
                  @click="showPassword = !showPassword"
                  class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                >
                  <i :class="showPassword ? 'bi bi-eye-slash' : 'bi bi-eye'"></i>
                </button>
              </div>
              <span v-if="errors.password" class="text-error text-sm mt-1 block">{{ errors.password }}</span>
            </div>

            <div class="form-group">
              <label for="confirmPassword" class="form-label">Confirmer le mot de passe *</label>
              <input
                id="confirmPassword"
                v-model="form.confirmPassword"
                type="password"
                class="form-input"
                :class="{ error: errors.confirmPassword }"
                placeholder="Répétez le mot de passe"
                required
              >
              <span v-if="errors.confirmPassword" class="text-error text-sm mt-1 block">{{ errors.confirmPassword }}</span>
            </div>
          </div>

          <div class="flex justify-between mt-6">
            <button
              type="button"
              @click="$emit('switchToLogin')"
              class="btn btn-outline-primary"
            >
              <i class="bi bi-arrow-left me-2"></i>
              Retour à la connexion
            </button>
            <button
              type="submit"
              class="btn btn-primary"
            >
              Suivant
              <i class="bi bi-arrow-right ms-2"></i>
            </button>
          </div>
        </form>
      </div>

      <!-- Étape 2: Justificatifs -->
      <div v-if="etapeActuelle === 2">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Justificatifs Requis</h3>
        
        <div class="alert alert-info mb-6">
          <div class="flex items-start">
            <i class="bi bi-info-circle me-3 mt-1"></i>
            <div>
              <strong>Documents requis :</strong>
              <ul class="mt-2 text-sm list-disc list-inside space-y-1">
                <li>Copie de votre Carte Nationale d'Identité (CNI)</li>
                <li>Facture d'électricité récente (moins de 3 mois)</li>
              </ul>
            </div>
          </div>
        </div>

        <form @submit.prevent="validerEtape2">
          <!-- Upload CNI -->
          <div class="form-group">
            <label for="cni" class="form-label">Carte Nationale d'Identité (CNI) *</label>
            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-primary-color transition-colors">
              <input
                id="cni"
                ref="cniInput"
                type="file"
                accept=".pdf,.jpg,.jpeg,.png"
                @change="handleFileUpload('cni', $event)"
                class="hidden"
              >
              <div v-if="!form.fichiers.cni" @click="$refs.cniInput.click()" class="cursor-pointer">
                <i class="bi bi-cloud-upload text-3xl text-gray-400 mb-2 block"></i>
                <p class="text-gray-600 mb-1">Cliquez pour sélectionner votre CNI</p>
                <p class="text-sm text-gray-500">PDF, JPG, PNG (max 5MB)</p>
              </div>
              <div v-else class="flex items-center justify-center space-x-3">
                <i class="bi bi-file-earmark-check text-2xl text-success"></i>
                <span class="text-success font-medium">{{ form.fichiers.cni.name }}</span>
                <button
                  type="button"
                  @click="supprimerFichier('cni')"
                  class="text-error hover:text-red-700"
                >
                  <i class="bi bi-x-circle"></i>
                </button>
              </div>
            </div>
            <span v-if="errors.cni" class="text-error text-sm mt-1 block">{{ errors.cni }}</span>
          </div>

          <!-- Upload Facture -->
          <div class="form-group">
            <label for="facture" class="form-label">Facture d'Électricité *</label>
            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-primary-color transition-colors">
              <input
                id="facture"
                ref="factureInput"
                type="file"
                accept=".pdf,.jpg,.jpeg,.png"
                @change="handleFileUpload('facture', $event)"
                class="hidden"
              >
              <div v-if="!form.fichiers.facture" @click="$refs.factureInput.click()" class="cursor-pointer">
                <i class="bi bi-cloud-upload text-3xl text-gray-400 mb-2 block"></i>
                <p class="text-gray-600 mb-1">Cliquez pour sélectionner votre facture</p>
                <p class="text-sm text-gray-500">PDF, JPG, PNG (max 5MB)</p>
              </div>
              <div v-else class="flex items-center justify-center space-x-3">
                <i class="bi bi-file-earmark-check text-2xl text-success"></i>
                <span class="text-success font-medium">{{ form.fichiers.facture.name }}</span>
                <button
                  type="button"
                  @click="supprimerFichier('facture')"
                  class="text-error hover:text-red-700"
                >
                  <i class="bi bi-x-circle"></i>
                </button>
              </div>
            </div>
            <span v-if="errors.facture" class="text-error text-sm mt-1 block">{{ errors.facture }}</span>
          </div>

          <div class="flex justify-between mt-6">
            <button
              type="button"
              @click="etapeActuelle = 1"
              class="btn btn-outline-primary"
            >
              <i class="bi bi-arrow-left me-2"></i>
              Précédent
            </button>
            <button
              type="submit"
              class="btn btn-primary"
            >
              Suivant
              <i class="bi bi-arrow-right ms-2"></i>
            </button>
          </div>
        </form>
      </div>

      <!-- Étape 3: Confirmation -->
      <div v-if="etapeActuelle === 3">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Confirmation de l'inscription</h3>
        
        <div class="bg-gray-50 rounded-lg p-6 mb-6">
          <h4 class="font-semibold text-gray-900 mb-4">Récapitulatif de vos informations :</h4>
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div>
              <span class="text-gray-600">Nom :</span>
              <span class="font-medium ml-2">{{ form.nom }}</span>
            </div>
            <div>
              <span class="text-gray-600">Prénom :</span>
              <span class="font-medium ml-2">{{ form.prenom }}</span>
            </div>
            <div>
              <span class="text-gray-600">Email :</span>
              <span class="font-medium ml-2">{{ form.email }}</span>
            </div>
            <div>
              <span class="text-gray-600">Téléphone :</span>
              <span class="font-medium ml-2">{{ form.telephone }}</span>
            </div>
            <div>
              <span class="text-gray-600">Quartier :</span>
              <span class="font-medium ml-2">{{ form.quartier }}</span>
            </div>
          </div>

          <div class="mt-4 pt-4 border-t border-gray-200">
            <h5 class="font-medium text-gray-900 mb-2">Documents fournis :</h5>
            <div class="flex items-center space-x-4 text-sm">
              <div class="flex items-center text-success">
                <i class="bi bi-check-circle me-2"></i>
                <span>CNI : {{ form.fichiers.cni?.name }}</span>
              </div>
              <div class="flex items-center text-success">
                <i class="bi bi-check-circle me-2"></i>
                <span>Facture : {{ form.fichiers.facture?.name }}</span>
              </div>
            </div>
          </div>
        </div>

        <div class="alert alert-warning mb-6">
          <div class="flex items-start">
            <i class="bi bi-exclamation-triangle me-3 mt-1"></i>
            <div>
              <strong>Important :</strong>
              <p class="mt-1 text-sm">
                Votre compte sera créé avec un accès limité jusqu'à validation de vos documents 
                par les services municipaux. Vous recevrez une notification une fois votre compte validé.
              </p>
            </div>
          </div>
        </div>

        <!-- Conditions d'utilisation -->
        <div class="form-group">
          <label class="flex items-start space-x-3">
            <input
              v-model="form.accepteConditions"
              type="checkbox"
              class="mt-1"
              required
            >
            <span class="text-sm text-gray-700">
              J'accepte les 
              <a href="#" class="text-primary-color hover:underline">conditions d'utilisation</a>
              et la 
              <a href="#" class="text-primary-color hover:underline">politique de confidentialité</a>
              de la plateforme.
            </span>
          </label>
          <span v-if="errors.accepteConditions" class="text-error text-sm mt-1 block">{{ errors.accepteConditions }}</span>
        </div>

        <div class="flex justify-between mt-6">
          <button
            type="button"
            @click="etapeActuelle = 2"
            class="btn btn-outline-primary"
          >
            <i class="bi bi-arrow-left me-2"></i>
            Précédent
          </button>
          <button
            @click="finaliserInscription"
            :disabled="isLoading"
            class="btn btn-orange btn-lg"
          >
            <div v-if="isLoading" class="flex items-center">
              <div class="loading-spinner mr-2"></div>
              Création du compte...
            </div>
            <div v-else class="flex items-center">
              <i class="bi bi-check-circle me-2"></i>
              Créer mon compte
            </div>
          </button>
        </div>
      </div>

      <!-- Message d'erreur global -->
      <div v-if="errorMessage" class="alert alert-error mt-4">
        <div class="flex items-center">
          <i class="bi bi-exclamation-triangle me-3"></i>
          <span>{{ errorMessage }}</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, reactive, computed } from 'vue'
import { useRouter } from 'vue-router'
import { useRegistrationStore } from '@/stores/registration'

export default {
  name: 'RegisterForm',
  emits: ['switchToLogin'],
  setup(props, { emit }) {
    const router = useRouter()

    // État réactif
    const etapeActuelle = ref(1)
    const isLoading = ref(false)
    const showPassword = ref(false)
    const errorMessage = ref('')
    const errors = reactive({})

    const form = reactive({
      nom: '',
      prenom: '',
      email: '',
      telephone: '',
      quartier: '',
      password: '',
      confirmPassword: '',
      fichiers: {
        cni: null,
        facture: null
      },
      accepteConditions: false
    })

    // Validation étape 1
    const validerEtape1 = () => {
      Object.keys(errors).forEach(key => delete errors[key])
      let isValid = true

      if (!form.nom.trim()) {
        errors.nom = 'Le nom est requis'
        isValid = false
      }

      if (!form.prenom.trim()) {
        errors.prenom = 'Le prénom est requis'
        isValid = false
      }

      if (!form.email) {
        errors.email = 'L\'email est requis'
        isValid = false
      } else if (!/\S+@\S+\.\S+/.test(form.email)) {
        errors.email = 'Format d\'email invalide'
        isValid = false
      }

      if (!form.telephone) {
        errors.telephone = 'Le téléphone est requis'
        isValid = false
      }

      if (!form.quartier) {
        errors.quartier = 'Le quartier est requis'
        isValid = false
      }

      if (!form.password) {
        errors.password = 'Le mot de passe est requis'
        isValid = false
      } else if (form.password.length < 6) {
        errors.password = 'Le mot de passe doit contenir au moins 6 caractères'
        isValid = false
      }

      if (form.password !== form.confirmPassword) {
        errors.confirmPassword = 'Les mots de passe ne correspondent pas'
        isValid = false
      }

      if (isValid) {
        etapeActuelle.value = 2
      }
    }

    // Validation étape 2
    const validerEtape2 = () => {
      Object.keys(errors).forEach(key => delete errors[key])
      let isValid = true

      if (!form.fichiers.cni) {
        errors.cni = 'La CNI est requise'
        isValid = false
      }

      if (!form.fichiers.facture) {
        errors.facture = 'La facture d\'électricité est requise'
        isValid = false
      }

      if (isValid) {
        etapeActuelle.value = 3
      }
    }

    // Gestion des fichiers
    const handleFileUpload = (type, event) => {
      const file = event.target.files[0]
      if (file) {
        // Vérifier la taille (5MB max)
        if (file.size > 5 * 1024 * 1024) {
          errors[type] = 'Le fichier ne doit pas dépasser 5MB'
          return
        }

        // Vérifier le type
        const allowedTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png']
        if (!allowedTypes.includes(file.type)) {
          errors[type] = 'Format de fichier non supporté (PDF, JPG, PNG uniquement)'
          return
        }

        form.fichiers[type] = file
        delete errors[type]
      }
    }

    const supprimerFichier = (type) => {
      form.fichiers[type] = null
    }

    // Finaliser l'inscription
    const finaliserInscription = async () => {
      if (!form.accepteConditions) {
        errors.accepteConditions = 'Vous devez accepter les conditions d\'utilisation'
        return
      }

      isLoading.value = true
      errorMessage.value = ''

      try {
        const registrationStore = useRegistrationStore()
        
        // Vérifier si l'email existe déjà
        if (registrationStore.emailExists(form.email)) {
          throw new Error('Cette adresse email est déjà utilisée')
        }

        // Simulation d'appel API
        await new Promise(resolve => setTimeout(resolve, 2000))

        // Enregistrer l'utilisateur avec ses vraies données
        const userData = {
          nom: form.nom,
          prenom: form.prenom,
          email: form.email,
          telephone: form.telephone,
          quartier: form.quartier,
          cni: form.fichiers.cni,
          facture_electricite: form.fichiers.facture
        }

        const newUser = registrationStore.registerUser(userData)
        console.log('Utilisateur inscrit avec succès:', newUser)

        // Redirection vers login avec message de succès
        router.push({
          name: 'Login',
          query: { inscriptionReussie: 'true' }
        })

      } catch (error) {
        console.error('Erreur inscription:', error)
        errorMessage.value = error.message || 'Erreur lors de l\'inscription. Veuillez réessayer.'
      } finally {
        isLoading.value = false
      }
    }

    return {
      etapeActuelle,
      form,
      errors,
      isLoading,
      showPassword,
      errorMessage,
      validerEtape1,
      validerEtape2,
      handleFileUpload,
      supprimerFichier,
      finaliserInscription
    }
  }
}
</script>

<style scoped>
/* Styles spécifiques */
.relative {
  position: relative;
}

.absolute {
  position: absolute;
}

.right-3 {
  right: 0.75rem;
}

.top-1\/2 {
  top: 50%;
}

.transform {
  transform: translateX(var(--tw-translate-x)) translateY(var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y));
}

.-translate-y-1\/2 {
  --tw-translate-y: -50%;
}

.pr-10 {
  padding-right: 2.5rem;
}

.hidden {
  display: none;
}

.cursor-pointer {
  cursor: pointer;
}

.list-disc {
  list-style-type: disc;
}

.list-inside {
  list-style-position: inside;
}

.space-y-1 > * + * {
  margin-top: 0.25rem;
}

.space-x-3 > * + * {
  margin-left: 0.75rem;
}

.space-x-4 > * + * {
  margin-left: 1rem;
}
</style>
