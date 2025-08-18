<template>
  <div class="ejustice-form-container">
    <!-- Header E-justice -->
    <div class="ejustice-header">
      <div class="header-content">
        <div class="logo-section">
          <div class="logo-placeholder">
            <svg width="40" height="40" viewBox="0 0 40 40" fill="none">
              <rect width="40" height="40" rx="8" fill="#f77f00"/>
              <path d="M20 10L30 18V30H10V18L20 10Z" fill="white"/>
            </svg>
          </div>
          <div class="header-text">
            <h1>RÉPUBLIQUE DE CÔTE D'IVOIRE</h1>
            <p>Union - Discipline - Travail</p>
            <h2>BUDGET PARTICIPATIF MUNICIPAL</h2>
          </div>
        </div>
      </div>
    </div>

    <!-- Progress Steps -->
    <div class="progress-container">
      <div class="steps-wrapper">
        <div 
          v-for="(step, index) in steps" 
          :key="index"
          class="step-item"
          :class="{ 
            'active': currentStep === index + 1,
            'completed': currentStep > index + 1 
          }"
        >
          <div class="step-number">{{ index + 1 }}</div>
          <div class="step-label">{{ step.label }}</div>
        </div>
      </div>
    </div>

    <!-- Form Content -->
    <div class="form-content">
      <form @submit.prevent="handleSubmit" novalidate>
        
        <!-- Step 1: Informations Générales -->
        <div v-show="currentStep === 1" class="form-step">
          <div class="step-header">
            <h3>INFORMATIONS GÉNÉRALES DU PROJET</h3>
            <p>Veuillez renseigner les informations de base de votre projet</p>
          </div>

          <div class="form-grid">
            <div class="form-group full-width">
              <label class="form-label required">Titre du Projet</label>
              <input
                type="text"
                v-model="formData.titre"
                :class="{ 'error': errors.titre }"
                placeholder="Ex: Rénovation du marché central"
                maxlength="200"
                @blur="validateField('titre')"
              >
              <div class="char-count">{{ formData.titre.length }}/200</div>
              <div v-if="errors.titre" class="error-message">{{ errors.titre }}</div>
            </div>

            <div class="form-group full-width">
              <label class="form-label required">Description Détaillée</label>
              <textarea
                v-model="formData.description"
                :class="{ 'error': errors.description }"
                rows="6"
                placeholder="Décrivez votre projet en détail : objectifs, bénéfices attendus, public concerné..."
                maxlength="2000"
                @blur="validateField('description')"
              ></textarea>
              <div class="char-count">{{ formData.description.length }}/2000</div>
              <div v-if="errors.description" class="error-message">{{ errors.description }}</div>
            </div>

            <div class="form-group">
              <label class="form-label required">Quartier Concerné</label>
              <select
                v-model="formData.quartier"
                :class="{ 'error': errors.quartier }"
                @change="validateField('quartier')"
              >
                <option value="">Sélectionnez un quartier</option>
                <option v-for="quartier in quartiers" :key="quartier" :value="quartier">
                  {{ quartier }}
                </option>
              </select>
              <div v-if="errors.quartier" class="error-message">{{ errors.quartier }}</div>
            </div>

            <div class="form-group">
              <label class="form-label required">Coût Estimé (FCFA)</label>
              <div class="input-with-icon">
                <input
                  type="number"
                  v-model.number="formData.cout_estime"
                  :class="{ 'error': errors.cout_estime }"
                  placeholder="0"
                  min="1"
                  step="1000"
                  @blur="validateField('cout_estime')"
                >
                <span class="input-suffix">FCFA</span>
              </div>
              <div v-if="errors.cout_estime" class="error-message">{{ errors.cout_estime }}</div>
            </div>
          </div>
        </div>

        <!-- Step 2: Justification -->
        <div v-show="currentStep === 2" class="form-step">
          <div class="step-header">
            <h3>JUSTIFICATION ET PRIORITÉ</h3>
            <p>Expliquez l'importance et l'urgence de votre projet</p>
          </div>

          <div class="form-grid">
            <div class="form-group full-width">
              <label class="form-label required">Justification du Projet</label>
              <textarea
                v-model="formData.justification"
                :class="{ 'error': errors.justification }"
                rows="6"
                placeholder="Expliquez pourquoi ce projet est important et prioritaire pour votre quartier..."
                maxlength="1000"
                @blur="validateField('justification')"
              ></textarea>
              <div class="char-count">{{ formData.justification.length }}/1000</div>
              <div v-if="errors.justification" class="error-message">{{ errors.justification }}</div>
            </div>

            <div class="form-group">
              <label class="form-label">Contact (optionnel)</label>
              <input
                type="text"
                v-model="formData.contact"
                placeholder="Téléphone ou email pour plus d'informations"
                maxlength="100"
              >
              <div class="help-text">Information de contact si la municipalité souhaite vous joindre</div>
            </div>
          </div>
        </div>

        <!-- Step 3: Récapitulatif -->
        <div v-show="currentStep === 3" class="form-step">
          <div class="step-header">
            <h3>RÉCAPITULATIF DU PROJET</h3>
            <p>Vérifiez les informations avant soumission</p>
          </div>

          <div class="summary-card">
            <div class="summary-row">
              <span class="label">Titre :</span>
              <span class="value">{{ formData.titre }}</span>
            </div>
            <div class="summary-row">
              <span class="label">Quartier :</span>
              <span class="value">{{ formData.quartier }}</span>
            </div>
            <div class="summary-row">
              <span class="label">Coût estimé :</span>
              <span class="value">{{ formatAmount(formData.cout_estime) }}</span>
            </div>
            <div class="summary-row full-width">
              <span class="label">Description :</span>
              <span class="value">{{ formData.description }}</span>
            </div>
            <div class="summary-row full-width">
              <span class="label">Justification :</span>
              <span class="value">{{ formData.justification }}</span>
            </div>
            <div v-if="formData.contact" class="summary-row">
              <span class="label">Contact :</span>
              <span class="value">{{ formData.contact }}</span>
            </div>
          </div>
        </div>

        <!-- Navigation Buttons -->
        <div class="form-navigation">
          <button
            v-if="currentStep > 1"
            type="button"
            class="btn-secondary"
            @click="previousStep"
          >
            Précédent
          </button>
          
          <div class="nav-right">
            <button
              v-if="currentStep < 3"
              type="button"
              class="btn-primary"
              @click="nextStep"
              :disabled="!canProceed"
            >
              Suivant
            </button>
            
            <button
              v-if="currentStep === 3"
              type="submit"
              class="btn-submit"
              :disabled="isSubmitting || !isFormValid"
            >
              <span v-if="isSubmitting">Soumission en cours...</span>
              <span v-else>Soumettre le Projet</span>
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useBudgetStore } from '@/stores/budget'
import { useNotificationStore } from '@/stores/notifications'
import { projetsAPI, handleApiError } from '@/services/api'

// Stores
const router = useRouter()
const authStore = useAuthStore()
const budgetStore = useBudgetStore()
const notificationStore = useNotificationStore()

// Form state
const currentStep = ref(1)
const isSubmitting = ref(false)

const steps = [
  { label: 'Informations' },
  { label: 'Justification' },
  { label: 'Récapitulatif' }
]

const formData = ref({
  titre: '',
  description: '',
  quartier: '',
  cout_estime: null,
  justification: '',
  contact: ''
})

const errors = ref({})

const quartiers = ref([
  'Centre-ville', 'Plateau', 'Cocody', 'Yopougon', 'Abobo',
  'Adjamé', 'Treichville', 'Marcory', 'Koumassi', 'Port-Bouët'
])

// Computed
const canProceed = computed(() => {
  if (currentStep.value === 1) {
    return formData.value.titre.trim() && 
           formData.value.description.trim() && 
           formData.value.quartier && 
           formData.value.cout_estime > 0 &&
           Object.keys(errors.value).length === 0
  }
  if (currentStep.value === 2) {
    return formData.value.justification.trim() &&
           Object.keys(errors.value).length === 0
  }
  return true
})

const isFormValid = computed(() => {
  return formData.value.titre.trim() &&
         formData.value.description.trim() &&
         formData.value.quartier &&
         formData.value.cout_estime > 0 &&
         formData.value.justification.trim() &&
         Object.keys(errors.value).length === 0
})

// Methods
function validateField(field) {
  delete errors.value[field]
  
  switch (field) {
    case 'titre':
      if (!formData.value.titre.trim()) {
        errors.value.titre = 'Le titre est requis'
      } else if (formData.value.titre.length < 10) {
        errors.value.titre = 'Le titre doit contenir au moins 10 caractères'
      }
      break
      
    case 'description':
      if (!formData.value.description.trim()) {
        errors.value.description = 'La description est requise'
      } else if (formData.value.description.length < 50) {
        errors.value.description = 'La description doit contenir au moins 50 caractères'
      }
      break
      
    case 'quartier':
      if (!formData.value.quartier) {
        errors.value.quartier = 'Veuillez sélectionner un quartier'
      }
      break
      
    case 'cout_estime':
      if (!formData.value.cout_estime || formData.value.cout_estime <= 0) {
        errors.value.cout_estime = 'Le coût estimé est requis'
      } else if (formData.value.cout_estime < 100000) {
        errors.value.cout_estime = 'Le coût minimum est de 100 000 FCFA'
      }
      break
      
    case 'justification':
      if (!formData.value.justification.trim()) {
        errors.value.justification = 'La justification est requise'
      } else if (formData.value.justification.length < 30) {
        errors.value.justification = 'La justification doit contenir au moins 30 caractères'
      }
      break
  }
}

function nextStep() {
  if (canProceed.value && currentStep.value < 3) {
    currentStep.value++
  }
}

function previousStep() {
  if (currentStep.value > 1) {
    currentStep.value--
  }
}

function formatAmount(amount) {
  if (!amount) return '0 FCFA'
  return new Intl.NumberFormat('fr-FR').format(amount) + ' FCFA'
}

async function handleSubmit() {
  if (!isFormValid.value) return
  
  isSubmitting.value = true
  
  try {
    const projectData = {
      ...formData.value,
      utilisateur_id: authStore.user.id
    }
    
    const response = await projetsAPI.creer(projectData)
    
    if (response.success) {
      notificationStore.ajouterNotification({
        type: 'success',
        message: 'Votre projet a été soumis avec succès !'
      })
      
      setTimeout(() => {
        router.push('/citizen')
      }, 2000)
    }
  } catch (error) {
    notificationStore.ajouterNotification({
      type: 'error',
      message: handleApiError(error, 'Erreur lors de la soumission')
    })
  } finally {
    isSubmitting.value = false
  }
}

onMounted(async () => {
  await budgetStore.chargerBudget()
})
</script>

<style scoped>
.ejustice-form-container {
  min-height: 100vh;
  background: #f8f9fa;
  font-family: 'SF Pro Display', -apple-system, BlinkMacSystemFont, sans-serif;
}

.ejustice-header {
  background: white;
  border-bottom: 3px solid #f77f00;
  padding: 1.5rem 0;
}

.header-content {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 2rem;
}

.logo-section {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.header-text h1 {
  font-size: 1.25rem;
  font-weight: 700;
  color: #2c3e50;
  margin: 0;
}

.header-text p {
  font-size: 0.875rem;
  color: #7f8c8d;
  margin: 0;
}

.header-text h2 {
  font-size: 1rem;
  font-weight: 600;
  color: #f77f00;
  margin: 0.25rem 0 0 0;
}

.progress-container {
  background: white;
  padding: 2rem 0;
  border-bottom: 1px solid #e9ecef;
}

.steps-wrapper {
  max-width: 800px;
  margin: 0 auto;
  display: flex;
  justify-content: space-between;
  position: relative;
}

.steps-wrapper::before {
  content: '';
  position: absolute;
  top: 20px;
  left: 10%;
  right: 10%;
  height: 2px;
  background: #e9ecef;
  z-index: 1;
}

.step-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  position: relative;
  z-index: 2;
}

.step-number {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: #e9ecef;
  color: #6c757d;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 600;
  margin-bottom: 0.5rem;
  transition: all 0.3s ease;
}

.step-item.active .step-number {
  background: #f77f00;
  color: white;
}

.step-item.completed .step-number {
  background: #28a745;
  color: white;
}

.step-label {
  font-size: 0.875rem;
  color: #6c757d;
  font-weight: 500;
}

.step-item.active .step-label {
  color: #f77f00;
  font-weight: 600;
}

.form-content {
  max-width: 800px;
  margin: 0 auto;
  padding: 3rem 2rem;
}

.form-step {
  background: white;
  border-radius: 8px;
  padding: 2rem;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.step-header {
  margin-bottom: 2rem;
  text-align: center;
}

.step-header h3 {
  font-size: 1.5rem;
  font-weight: 700;
  color: #2c3e50;
  margin-bottom: 0.5rem;
}

.step-header p {
  color: #7f8c8d;
  font-size: 1rem;
}

.form-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1.5rem;
}

.form-group.full-width {
  grid-column: 1 / -1;
}

.form-label {
  display: block;
  font-weight: 600;
  color: #2c3e50;
  margin-bottom: 0.5rem;
  font-size: 0.875rem;
}

.form-label.required::after {
  content: ' *';
  color: #dc3545;
}

input, textarea, select {
  width: 100%;
  padding: 0.75rem;
  border: 2px solid #e9ecef;
  border-radius: 4px;
  font-size: 1rem;
  transition: border-color 0.3s ease;
}

input:focus, textarea:focus, select:focus {
  outline: none;
  border-color: #f77f00;
}

input.error, textarea.error, select.error {
  border-color: #dc3545;
}

.input-with-icon {
  position: relative;
}

.input-suffix {
  position: absolute;
  right: 0.75rem;
  top: 50%;
  transform: translateY(-50%);
  color: #6c757d;
  font-weight: 500;
}

.char-count {
  font-size: 0.75rem;
  color: #6c757d;
  text-align: right;
  margin-top: 0.25rem;
}

.help-text {
  font-size: 0.75rem;
  color: #6c757d;
  margin-top: 0.25rem;
}

.error-message {
  color: #dc3545;
  font-size: 0.75rem;
  margin-top: 0.25rem;
}

.summary-card {
  background: #f8f9fa;
  border-radius: 8px;
  padding: 1.5rem;
  border: 1px solid #e9ecef;
}

.summary-row {
  display: grid;
  grid-template-columns: 150px 1fr;
  gap: 1rem;
  margin-bottom: 1rem;
  padding-bottom: 1rem;
  border-bottom: 1px solid #e9ecef;
}

.summary-row:last-child {
  border-bottom: none;
  margin-bottom: 0;
  padding-bottom: 0;
}

.summary-row.full-width {
  grid-template-columns: 1fr;
}

.summary-row .label {
  font-weight: 600;
  color: #2c3e50;
}

.summary-row .value {
  color: #495057;
}

.form-navigation {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 2rem;
  padding-top: 2rem;
  border-top: 1px solid #e9ecef;
}

.nav-right {
  display: flex;
  gap: 1rem;
}

.btn-secondary, .btn-primary, .btn-submit {
  padding: 0.75rem 1.5rem;
  border-radius: 4px;
  font-weight: 600;
  border: none;
  cursor: pointer;
  transition: all 0.3s ease;
}

.btn-secondary {
  background: #6c757d;
  color: white;
}

.btn-secondary:hover {
  background: #5a6268;
}

.btn-primary {
  background: #f77f00;
  color: white;
}

.btn-primary:hover {
  background: #e56b00;
}

.btn-primary:disabled {
  background: #e9ecef;
  color: #6c757d;
  cursor: not-allowed;
}

.btn-submit {
  background: #28a745;
  color: white;
}

.btn-submit:hover {
  background: #218838;
}

.btn-submit:disabled {
  background: #e9ecef;
  color: #6c757d;
  cursor: not-allowed;
}

@media (max-width: 768px) {
  .form-grid {
    grid-template-columns: 1fr;
  }
  
  .header-content {
    padding: 0 1rem;
  }
  
  .form-content {
    padding: 2rem 1rem;
  }
  
  .summary-row {
    grid-template-columns: 1fr;
    gap: 0.5rem;
  }
  
  .form-navigation {
    flex-direction: column;
    gap: 1rem;
  }
  
  .nav-right {
    width: 100%;
    justify-content: center;
  }
}
</style>
