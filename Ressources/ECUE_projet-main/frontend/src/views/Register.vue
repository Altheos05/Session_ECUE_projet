<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-dark-bg via-dark-card to-dark-bg px-4 py-12 scrollbar-ci">
    <div class="max-w-md w-full space-y-8">
      <!-- Header -->
      <div class="text-center">
        <router-link to="/" class="flex items-center justify-center space-x-3 mb-8">
          <div class="w-12 h-12 bg-gradient-to-r from-orange-ci to-vert-ci rounded-lg pulse-glow-ci"></div>
          <h1 class="text-3xl font-bold text-blanc-ci">SubventionsCI</h1>
        </router-link>
        <h2 class="text-4xl font-bold text-gradient-ci">
          Inscription
        </h2>
        <p class="mt-2 text-blanc-ci-soft/80">
          Créez votre compte pour accéder à la plateforme
        </p>
      </div>

      <!-- Formulaire d'inscription -->
      <div class="card-dark ci-glow-vert">
        <form @submit.prevent="handleRegister" class="space-y-6">
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label for="prenom" class="block text-sm font-medium text-blanc-ci-soft mb-2">
                Prénom
              </label>
              <input
                id="prenom"
                v-model="form.prenom"
                type="text"
                required
                autocomplete="given-name"
                class="input-dark w-full"
                placeholder="Jean"
              />
            </div>
            <div>
              <label for="nom_famille" class="block text-sm font-medium text-blanc-ci-soft mb-2">
                Nom
              </label>
              <input
                id="nom_famille"
                v-model="form.nom_famille"
                type="text"
                required
                autocomplete="family-name"
                class="input-dark w-full"
                placeholder="Dupont"
              />
            </div>
          </div>

          <div>
            <label for="email" class="block text-sm font-medium text-blanc-ci-soft mb-2">
              Adresse email
            </label>
            <input
              id="email"
              v-model="form.email"
              type="email"
              required
              autocomplete="email"
              class="input-dark w-full"
              placeholder="jean.dupont@exemple.com"
            />
          </div>

          <!-- Choix du type d'utilisateur -->
          <div>
            <label for="user_type" class="block text-sm font-medium text-blanc-ci-soft mb-2">
              Type de compte
            </label>
            <select
              id="user_type"
              v-model="form.user_type"
              required
              class="input-dark w-full"
              @change="onUserTypeChange"
            >
              <option value="demandeur">Demandeur (particulier/organisation)</option>
              <option value="other">Membre d'un organisme public</option>
            </select>
          </div>

          <!-- Organisme (affiché seulement pour les membres d'organismes) -->
          <div v-if="form.user_type === 'other'">
            <label for="organisme_id" class="block text-sm font-medium text-blanc-ci-soft mb-2">
              Organisme *
            </label>
            <select
              id="organisme_id"
              v-model="form.organisme_id"
              :required="form.user_type === 'other'"
              class="input-dark w-full"
            >
              <option value="">Sélectionnez votre organisme</option>
              <option v-for="organisme in organismes" :key="organisme.id" :value="organisme.id">
                {{ organisme.nom }} ({{ organisme.type }})
              </option>
            </select>
            <p class="text-xs text-blanc-ci-soft/60 mt-1">
              Sélectionnez l'organisme pour lequel vous travaillez
            </p>
          </div>


          <div>
            <label for="password" class="block text-sm font-medium text-blanc-ci-soft mb-2">
              Mot de passe
            </label>
            <input
              id="password"
              v-model="form.mot_de_passe"
              type="password"
              required
              autocomplete="new-password"
              class="input-dark w-full"
              placeholder="••••••••"
              minlength="6"
            />
          </div>

          <div>
            <label for="password_confirm" class="block text-sm font-medium text-blanc-ci-soft mb-2">
              Confirmer le mot de passe
            </label>
            <input
              id="password_confirm"
              v-model="form.mot_de_passe_confirm"
              type="password"
              required
              autocomplete="new-password"
              class="input-dark w-full"
              placeholder="••••••••"
            />
          </div>

          <!-- Téléphone ivoirien -->
          <div>
            <label for="telephone" class="block text-sm font-medium text-blanc-ci-soft mb-2">
              Numéro de téléphone
            </label>
            <div class="flex">
              <div class="flex items-center px-3 bg-dark-card border border-gray-600 rounded-l-lg border-r-0">
                <span class="text-blanc-ci-soft text-sm">+225</span>
              </div>
              <input
                id="telephone"
                v-model="form.telephone"
                type="tel"
                required
                autocomplete="tel"
                class="input-dark w-full rounded-l-none border-l-0"
                placeholder="0712345678"
                pattern="[0-9]{10}"
                maxlength="10"
                @input="formatPhoneNumber"
              />
            </div>
            <p class="text-xs text-blanc-ci-soft/60 mt-1">Format : 07 12 34 56 78</p>
          </div>

          <!-- Pièces d'identité -->
          <div class="space-y-4">
            <h3 class="text-lg font-semibold text-blanc-ci mb-2">Pièces d'identité (PDF uniquement)</h3>
            
            <!-- Recto -->
            <div>
              <label for="recto_identite" class="block text-sm font-medium text-blanc-ci-soft mb-2">
                Recto de la pièce d'identité *
              </label>
              <div 
                @drop="onDrop($event, 'recto')"
                @dragover.prevent
                @dragenter.prevent
                class="border-2 border-dashed border-gray-600 rounded-lg p-6 text-center hover:border-vert-ci transition-colors cursor-pointer"
                :class="{'border-vert-ci bg-vert-ci/10': dragActive === 'recto'}"
                @click="$refs.rectoInput.click()"
              >
                <div v-if="!form.recto_identite">
                  <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                  </svg>
                  <p class="text-blanc-ci-soft">Glissez et déposez votre fichier PDF ici, ou cliquez pour sélectionner</p>
                  <p class="text-sm text-blanc-ci-soft/60 mt-1">PDF uniquement, max 5MB</p>
                </div>
                <div v-else class="text-vert-ci">
                  <svg class="mx-auto h-8 w-8 mb-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                  </svg>
                  <p>{{ form.recto_identite.name }}</p>
                </div>
              </div>
              <input
                ref="rectoInput"
                type="file"
                accept=".pdf"
                class="hidden"
                @change="onFileSelect($event, 'recto')"
              />
            </div>

            <!-- Verso -->
            <div>
              <label for="verso_identite" class="block text-sm font-medium text-blanc-ci-soft mb-2">
                Verso de la pièce d'identité *
              </label>
              <div 
                @drop="onDrop($event, 'verso')"
                @dragover.prevent
                @dragenter.prevent
                class="border-2 border-dashed border-gray-600 rounded-lg p-6 text-center hover:border-vert-ci transition-colors cursor-pointer"
                :class="{'border-vert-ci bg-vert-ci/10': dragActive === 'verso'}"
                @click="$refs.versoInput.click()"
              >
                <div v-if="!form.verso_identite">
                  <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                  </svg>
                  <p class="text-blanc-ci-soft">Glissez et déposez votre fichier PDF ici, ou cliquez pour sélectionner</p>
                  <p class="text-sm text-blanc-ci-soft/60 mt-1">PDF uniquement, max 5MB</p>
                </div>
                <div v-else class="text-vert-ci">
                  <svg class="mx-auto h-8 w-8 mb-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                  </svg>
                  <p>{{ form.verso_identite.name }}</p>
                </div>
              </div>
              <input
                ref="versoInput"
                id="verso_identite"
                name="verso_identite"
                type="file"
                accept=".pdf"
                class="hidden"
                @change="onFileSelect($event, 'verso')"
              />
            </div>
          </div>

          <!-- Messages -->
          <div v-if="error" class="bg-status-rejete/20 border border-status-rejete text-status-rejete-foreground px-4 py-3 rounded-lg">
            {{ error }}
          </div>

          <div v-if="success" class="bg-status-valide/20 border border-status-valide text-status-valide-foreground px-4 py-3 rounded-lg">
            {{ success }}
          </div>

          <!-- Bouton d'inscription -->
          <button
            type="submit"
            :disabled="isLoading || !isFormValid"
            class="w-full btn-primary-vert disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center"
          >
            <svg v-if="isLoading" class="animate-spin -ml-1 mr-3 h-5 w-5 text-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            {{ isLoading ? 'Inscription...' : 'Créer mon compte' }}
          </button>
        </form>

        <!-- Liens -->
        <div class="mt-6 text-center">
          <p class="text-blanc-ci-soft/80">
            Déjà un compte ?
            <router-link to="/login" class="text-vert-ci hover:text-vert-ci-light font-medium transition-colors">
              Se connecter
            </router-link>
          </p>
        </div>
      </div>

      <!-- Retour à l'accueil -->
      <div class="text-center">
        <router-link 
          to="/" 
          class="text-blanc-ci-soft/80 hover:text-vert-ci transition-colors inline-flex items-center"
        >
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
          </svg>
          Retour à l'accueil
        </router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import { apiService } from '../services/api'

const router = useRouter()
const authStore = useAuthStore()

const form = ref({
  prenom: '',
  nom_famille: '',
  email: '',
  user_type: 'demandeur', // Type d'utilisateur par défaut
  organisme_id: '',
  telephone: '',
  mot_de_passe: '',
  mot_de_passe_confirm: '',
  recto_identite: null,
  verso_identite: null,
  role: 'demandeur' // Rôle par défaut
})

const organismes = ref([])
const error = ref('')
const success = ref('')
const isLoading = ref(false)
const dragActive = ref(null);

const isFormValid = computed(() => {
  const needsOrganisme = form.value.user_type === 'other';
  return form.value.prenom && 
         form.value.nom_famille && 
         form.value.email && 
         (!needsOrganisme || form.value.organisme_id) && 
         form.value.telephone &&
         form.value.mot_de_passe && 
         form.value.mot_de_passe === form.value.mot_de_passe_confirm &&
         form.value.recto_identite &&
         form.value.verso_identite;
})

const onUserTypeChange = () => {
  // Réinitialiser l'organisme si on passe à demandeur
  if (form.value.user_type === 'demandeur') {
    form.value.organisme_id = '';
    form.value.role = 'demandeur';
  } else {
    form.value.role = 'instructeur'; // Rôle par défaut pour les membres d'organisme
  }
}

const formatPhoneNumber = (event) => {
  let value = event.target.value.replace(/[^\d]/g, '');
  form.value.telephone = value.substring(0, 10);
}

const handleFile = (file, type) => {
  if (file && file.type === 'application/pdf' && file.size <= 5 * 1024 * 1024) {
    if (type === 'recto') {
      form.value.recto_identite = file;
    } else {
      form.value.verso_identite = file;
    }
    error.value = '';
  } else {
    error.value = 'Fichier invalide. Seuls les PDF de 5MB maximum sont acceptés.';
  }
  dragActive.value = null;
}

const onDrop = (event, type) => {
  event.preventDefault();
  handleFile(event.dataTransfer.files[0], type);
}

const onFileSelect = (event, type) => {
  handleFile(event.target.files[0], type);
}

const handleRegister = async () => {
  if (!isFormValid.value) {
    error.value = 'Veuillez remplir tous les champs et fournir les pièces jointes.';
    return;
  }

  if (form.value.mot_de_passe !== form.value.mot_de_passe_confirm) {
    error.value = 'Les mots de passe ne correspondent pas'
    return
  }

  error.value = ''
  success.value = ''
  isLoading.value = true

  // Créer un FormData pour envoyer les fichiers
  const formData = new FormData();
  Object.keys(form.value).forEach(key => {
    if (key === 'telephone') {
      // Ajouter le préfixe +225 au numéro de téléphone
      formData.append(key, '+225' + form.value[key]);
    } else {
      formData.append(key, form.value[key]);
    }
  });

  try {
    await authStore.register(formData)
    success.value = 'Compte créé avec succès ! Vous allez être redirigé vers la page de connexion.'
    
    // Rediriger vers la page de connexion après 3 secondes
    setTimeout(() => {
      router.push('/login')
    }, 3000)
  } catch (err) {
    error.value = err.response?.data?.error || 'Erreur lors de l\'inscription'
  } finally {
    isLoading.value = false
  }
}

const loadOrganismes = async () => {
  try {
    organismes.value = await apiService.getOrganismes()
  } catch (err) {
    console.error('Erreur lors du chargement des organismes:', err)
  }
}

onMounted(() => {
  loadOrganismes()
})
</script>
