<template>
  <div class="ejustice-auth-page">
    <!-- Header E-justice officiel -->
    <div class="ejustice-header">
      <div class="ejustice-header-content">
        <div class="ejustice-logo">
          <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect width="48" height="48" rx="8" fill="#f77f00"/>
            <path d="M24 12L36 22V36H12V22L24 12Z" fill="white"/>
            <circle cx="24" cy="26" r="3" fill="#f77f00"/>
          </svg>
          <div class="ejustice-branding">
            <h1>RÉPUBLIQUE DE CÔTE D'IVOIRE</h1>
            <p class="subtitle">Union - Discipline - Travail</p>
            <div class="platform-name">BUDGET PARTICIPATIF MUNICIPAL</div>
          </div>
        </div>
      </div>
    </div>

    <div class="ejustice-container">
      <div class="auth-content">
        <div class="ejustice-card">
          <div class="ejustice-card-header">
            <h2 class="ejustice-card-title">{{ isLoginMode ? 'CONNEXION' : 'INSCRIPTION' }}</h2>
            <p class="auth-subtitle">
              {{ isLoginMode ? 'Accédez à votre espace citoyen sécurisé' : 'Créez votre compte citoyen officiel' }}
            </p>
          </div>

          <div class="ejustice-card-body">
            <!-- Messages d'alerte -->
            <div v-if="alertMessage" :class="alertClass" class="ejustice-alert">
              <i :class="alertIcon"></i>
              {{ alertMessage }}
            </div>

            <!-- Formulaire d'authentification E-justice -->
            <form @submit.prevent="handleSubmit" class="ejustice-auth-form">
              <!-- Token CSRF -->
              <input type="hidden" name="_token" :value="csrfToken">

              <!-- Sélecteur de mode -->
              <div class="mode-selector">
                <button 
                  type="button"
                  @click="setMode('login')"
                  :class="{ active: isLoginMode }"
                  class="ejustice-btn mode-btn"
                >
                  Connexion
                </button>
                <button 
                  type="button"
                  @click="setMode('register')"
                  :class="{ active: !isLoginMode }"
                  class="ejustice-btn mode-btn"
                >
                  Inscription
                </button>
              </div>

              <!-- Registration Fields -->
              <template v-if="!isLoginMode">
                <div class="row">
                  <div class="col-md-6">
                    <div class="ej-form-group">
                      <label for="prenom" class="ej-label">Prénom *</label>
                      <input
                        id="prenom"
                        v-model="form.prenom"
                        type="text"
                        class="ej-input"
                        required
                        autocomplete="given-name"
                      >
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="ej-form-group">
                      <label for="nom" class="ej-label">Nom *</label>
                      <input
                        id="nom"
                        v-model="form.nom"
                        type="text"
                        class="ej-input"
                        required
                        autocomplete="family-name"
                      >
                    </div>
                  </div>
                </div>

                <div class="ej-form-group">
                  <label for="telephone" class="ej-label">Téléphone</label>
                  <input
                    id="telephone"
                    v-model="form.telephone"
                    type="tel"
                    class="ej-input"
                    placeholder="+225 XX XX XX XX XX"
                    autocomplete="tel"
                  >
                </div>

                <div class="ej-form-group">
                  <label for="quartier" class="ej-label">Quartier/Commune</label>
                  <input
                    id="quartier"
                    v-model="form.quartier"
                    type="text"
                    class="ej-input"
                    autocomplete="address-level2"
                  >
                </div>
              </template>

              <!-- Common Fields -->
              <div class="ej-form-group">
                <label for="email" class="ej-label">Adresse e-mail *</label>
                <input
                  id="email"
                  v-model="form.email"
                  type="email"
                  class="ej-input"
                  required
                  autocomplete="email"
                >
              </div>

              <div class="ej-form-group">
                <label for="mot_de_passe" class="ej-label">Mot de passe *</label>
                <div class="ej-password-field">
                  <input
                    id="mot_de_passe"
                    v-model="form.mot_de_passe"
                    :type="showPassword ? 'text' : 'password'"
                    class="ej-input"
                    required
                    :autocomplete="isLoginMode ? 'current-password' : 'new-password'"
                  >
                  <button
                    type="button"
                    @click="togglePassword"
                    class="ej-password-toggle"
                    :aria-label="showPassword ? 'Masquer le mot de passe' : 'Afficher le mot de passe'"
                  >
                    <i :class="showPassword ? 'bi-eye-slash' : 'bi-eye'"></i>
                  </button>
                </div>
              </div>

              <!-- Password Confirmation for Registration -->
              <div v-if="!isLoginMode" class="ej-form-group">
                <label for="confirmer_mot_de_passe" class="ej-label">Confirmer le mot de passe *</label>
                <input
                  id="confirmer_mot_de_passe"
                  v-model="form.confirmer_mot_de_passe"
                  type="password"
                  class="ej-input"
                  required
                  autocomplete="new-password"
                >
              </div>

              <!-- Terms and Conditions -->
              <div v-if="!isLoginMode" class="ej-form-group">
                <div class="form-check">
                  <input
                    id="accepter_conditions"
                    v-model="form.accepter_conditions"
                    type="checkbox"
                    class="form-check-input"
                    required
                  >
                  <label for="accepter_conditions" class="form-check-label">
                    J'accepte les <a href="#" class="ej-link">conditions d'utilisation</a> 
                    et la <a href="#" class="ej-link">politique de confidentialité</a>
                  </label>
                </div>
              </div>

              <!-- Submit Button -->
              <button 
                type="submit" 
                class="ej-btn ej-btn-primary w-100 mb-3"
                :class="{ 'ej-loading': isLoading }"
                :disabled="isLoading"
              >
                <template v-if="!isLoading">
                  <i :class="isLoginMode ? 'bi-box-arrow-in-right' : 'bi-person-plus'" class="me-2"></i>
                  {{ isLoginMode ? 'Se connecter' : 'Créer mon compte' }}
                </template>
                <template v-else>
                  <i class="bi-hourglass-split me-2"></i>
                  {{ isLoginMode ? 'Connexion...' : 'Création...' }}
                </template>
              </button>

              <!-- Forgot Password -->
              <div v-if="isLoginMode" class="text-center">
                <a href="#" class="ej-link">Mot de passe oublié ?</a>
              </div>
            </form>

            <!-- Security Notice -->
            <div class="ej-security-notice">
              <i class="bi bi-shield-check text-success me-2"></i>
              <small class="text-muted">
                Connexion sécurisée - Vos données sont protégées selon les standards gouvernementaux
              </small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = useRouter()
const route = useRoute()
const authStore = useAuthStore()

// Reactive data
const isLoading = ref(false)
const showPassword = ref(false)
const alertMessage = ref('')
const alertType = ref('')
const csrfToken = ref('')

const form = ref({
  email: '',
  mot_de_passe: '',
  confirmer_mot_de_passe: '',
  prenom: '',
  nom: '',
  telephone: '',
  quartier: '',
  accepter_conditions: false
})

// Computed properties
const isLoginMode = computed(() => route.query.mode !== 'inscription')

const alertClass = computed(() => ({
  'ej-alert-success': alertType.value === 'success',
  'ej-alert-warning': alertType.value === 'warning',
  'ej-alert-danger': alertType.value === 'error'
}))

const alertIcon = computed(() => ({
  'bi-check-circle': alertType.value === 'success',
  'bi-exclamation-triangle': alertType.value === 'warning',
  'bi-x-circle': alertType.value === 'error'
}))

// Methods
const setMode = (mode) => {
  router.push({ query: { mode: mode === 'register' ? 'inscription' : undefined } })
  clearAlert()
}

const togglePassword = () => {
  showPassword.value = !showPassword.value
}

const showAlert = (message, type = 'error') => {
  alertMessage.value = message
  alertType.value = type
  setTimeout(clearAlert, 5000)
}

const clearAlert = () => {
  alertMessage.value = ''
  alertType.value = ''
}

const generateCSRFToken = () => {
  return Math.random().toString(36).substring(2, 15) + 
         Math.random().toString(36).substring(2, 15)
}

const validateForm = () => {
  if (!form.value.email || !form.value.mot_de_passe) {
    showAlert('Veuillez remplir tous les champs obligatoires')
    return false
  }

  if (!isLoginMode.value) {
    if (!form.value.prenom || !form.value.nom) {
      showAlert('Veuillez renseigner votre prénom et nom')
      return false
    }

    if (form.value.mot_de_passe !== form.value.confirmer_mot_de_passe) {
      showAlert('Les mots de passe ne correspondent pas')
      return false
    }

    if (!form.value.accepter_conditions) {
      showAlert('Veuillez accepter les conditions d\'utilisation')
      return false
    }
  }

  return true
}

const handleSubmit = async () => {
  if (!validateForm()) return

  isLoading.value = true
  clearAlert()

  try {
    const endpoint = isLoginMode.value ? '/api/auth.php?action=login' : '/api/auth.php?action=register'
    
    const requestData = {
      email: form.value.email,
      mot_de_passe: form.value.mot_de_passe,
      _token: csrfToken.value
    }

    if (!isLoginMode.value) {
      Object.assign(requestData, {
        prenom: form.value.prenom,
        nom: form.value.nom,
        telephone: form.value.telephone,
        quartier: form.value.quartier,
        role: 'citoyen'
      })
    }

    const response = await fetch(endpoint, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-Token': csrfToken.value
      },
      body: JSON.stringify(requestData)
    })

    const data = await response.json()

    if (response.ok && data.success) {
      if (isLoginMode.value) {
        await authStore.login(data.user, data.token)
        showAlert('Connexion réussie !', 'success')
        
        // Redirect to appropriate dashboard
        const dashboardRoutes = {
          citoyen: '/citizen',
          municipalite: '/municipality',
          administrateur: '/admin'
        }
        
        setTimeout(() => {
          router.push(dashboardRoutes[data.user.role] || '/')
        }, 1000)
      } else {
        showAlert('Compte créé avec succès ! Vous pouvez maintenant vous connecter.', 'success')
        setTimeout(() => setMode('login'), 2000)
      }
    } else {
      showAlert(data.message || 'Une erreur est survenue')
    }
  } catch (error) {
    console.error('Erreur d\'authentification:', error)
    showAlert('Erreur de connexion au serveur')
  } finally {
    isLoading.value = false
  }
}

// Lifecycle
onMounted(() => {
  csrfToken.value = generateCSRFToken()
})
</script>

<style scoped>
/* Import du système de design E-justice */
@import '@/assets/css/ejustice-design-system.css';

.ejustice-auth-page {
  min-height: 100vh;
  background: var(--ejustice-gray-light);
  font-family: var(--ejustice-font-family);
}

.auth-content {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: calc(100vh - 200px);
  padding: var(--ejustice-spacing-xl) 0;
}

.auth-subtitle {
  color: var(--ejustice-gray-medium);
  font-size: var(--ejustice-font-size-base);
  margin: 0;
}

.mode-selector {
  display: flex;
  background: var(--ejustice-gray-light);
  border-radius: var(--ejustice-radius-sm);
  padding: var(--ejustice-spacing-xs);
  margin-bottom: var(--ejustice-spacing-lg);
}

.mode-btn {
  flex: 1;
  padding: var(--ejustice-spacing-md);
  background: transparent;
  border: none;
  color: var(--ejustice-gray-medium);
  font-weight: 500;
  border-radius: var(--ejustice-radius-sm);
  transition: var(--ejustice-transition);
  cursor: pointer;
}

.mode-btn.active {
  background: var(--ejustice-white);
  color: var(--ejustice-orange);
  box-shadow: var(--ejustice-shadow-sm);
}

.ejustice-auth-form .ejustice-form-group {
  margin-bottom: var(--ejustice-spacing-lg);
}

.password-field {
  position: relative;
}

.password-toggle {
  position: absolute;
  right: var(--ejustice-spacing-md);
  top: 50%;
  transform: translateY(-50%);
  background: none;
  border: none;
  color: var(--ejustice-gray-medium);
  cursor: pointer;
  padding: var(--ejustice-spacing-xs);
  border-radius: var(--ejustice-radius-sm);
  transition: var(--ejustice-transition);
}

.password-toggle:hover {
  color: var(--ejustice-orange);
}

.auth-link {
  color: var(--ejustice-orange);
  text-decoration: none;
  font-weight: 500;
}

.auth-link:hover {
  color: #e56b00;
  text-decoration: underline;
}

.security-notice {
  text-align: center;
  padding: var(--ejustice-spacing-lg);
  background: rgba(40, 167, 69, 0.05);
  border-radius: var(--ejustice-radius-sm);
  margin-top: var(--ejustice-spacing-lg);
  border: 1px solid rgba(40, 167, 69, 0.1);
  font-size: var(--ejustice-font-size-sm);
  color: var(--ejustice-gray-medium);
}

/* Responsive */
@media (max-width: 768px) {
  .auth-content {
    padding: var(--ejustice-spacing-lg) var(--ejustice-spacing-md);
  }
  
  .ejustice-card {
    margin: 0 var(--ejustice-spacing-md);
  }
  
  .mode-selector {
    flex-direction: column;
    gap: var(--ejustice-spacing-xs);
  }
}

.ej-auth-page {
  min-height: calc(100vh - var(--ej-header-height));
  display: flex;
  align-items: center;
  padding: 2rem 0;
  background: linear-gradient(135deg, var(--ej-gray-50) 0%, var(--ej-gray-100) 100%);
}

.ej-auth-card {
  background: var(--ej-white);
  border-radius: var(--ej-border-radius-lg);
  box-shadow: var(--ej-shadow-lg);
  padding: 2.5rem;
  border: 1px solid var(--ej-gray-200);
}

.ej-auth-header {
  margin-bottom: 2rem;
}

.ej-auth-logo {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 1rem;
  margin-bottom: 1.5rem;
}

.ej-auth-title {
  font-size: 1.75rem;
  font-weight: 700;
  color: var(--ej-gray-900);
  margin-bottom: 0.5rem;
}

.ej-auth-subtitle {
  color: var(--ej-gray-600);
  font-size: 1rem;
  margin: 0;
}

.ej-mode-toggle {
  display: flex;
  background: var(--ej-gray-100);
  border-radius: var(--ej-border-radius);
  padding: 0.25rem;
}

.ej-mode-btn {
  flex: 1;
  padding: 0.75rem 1rem;
  border: none;
  background: transparent;
  color: var(--ej-gray-600);
  font-weight: 500;
  border-radius: calc(var(--ej-border-radius) - 0.25rem);
  transition: var(--ej-transition);
  cursor: pointer;
}

.ej-mode-btn.active {
  background: var(--ej-white);
  color: var(--ej-primary-orange);
  box-shadow: var(--ej-shadow-sm);
}

.ej-password-field {
  position: relative;
}

.ej-password-toggle {
  position: absolute;
  right: 0.75rem;
  top: 50%;
  transform: translateY(-50%);
  background: none;
  border: none;
  color: var(--ej-gray-600);
  cursor: pointer;
  padding: 0.25rem;
  border-radius: var(--ej-border-radius);
  transition: var(--ej-transition);
}

.ej-password-toggle:hover {
  color: var(--ej-primary-orange);
}

.ej-link {
  color: var(--ej-primary-orange);
  text-decoration: none;
  font-weight: 500;
}

.ej-link:hover {
  color: var(--ej-primary-orange-hover);
  text-decoration: underline;
}

.ej-security-notice {
  text-align: center;
  padding: 1rem;
  background: rgba(40, 167, 69, 0.05);
  border-radius: var(--ej-border-radius);
  margin-top: 1.5rem;
  border: 1px solid rgba(40, 167, 69, 0.1);
}

.form-check-input:checked {
  background-color: var(--ej-primary-orange);
  border-color: var(--ej-primary-orange);
}

.form-check-input:focus {
  border-color: var(--ej-primary-orange);
  box-shadow: 0 0 0 0.25rem rgba(247, 127, 0, 0.25);
}

@media (max-width: 768px) {
  .ej-auth-card {
    padding: 1.5rem;
    margin: 1rem;
  }
  
  .ej-auth-title {
    font-size: 1.5rem;
  }
}
</style>
