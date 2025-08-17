<template>
  <div class="budget-indicator">
    <!-- Version compacte pour header -->
    <div v-if="compact" class="budget-compact">
      <div class="d-flex align-items-center">
        <i class="bi bi-wallet2 text-municipal me-2"></i>
        <div>
          <small class="text-muted">Budget disponible</small>
          <div class="fw-bold text-fcfa">
            {{ budgetStore.formatMontantFCFA(budgetStore.budgetDisponible) }}
          </div>
        </div>
      </div>
    </div>

    <!-- Version complète pour dashboard -->
    <div v-else class="budget-full">
      <div class="card card-custom">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
              <h6 class="card-title mb-1">
                <i class="bi bi-wallet2 text-municipal me-2"></i>
                Budget Municipal
              </h6>
              <small class="text-muted">Année {{ new Date().getFullYear() }}</small>
            </div>
            <button 
              class="btn btn-sm btn-outline-primary"
              @click="budgetStore.chargerEtatBudget()"
              :disabled="budgetStore.loading"
            >
              <i class="bi bi-arrow-clockwise" :class="{ 'spin': budgetStore.loading }"></i>
            </button>
          </div>

          <!-- Barre de progression du budget -->
          <div class="budget-progress mb-3">
            <div class="budget-meter">
              <div 
                class="budget-meter-fill"
                :class="{ danger: budgetStore.pourcentageUtilise > 80 }"
                :style="{ width: budgetStore.pourcentageUtilise + '%' }"
              >
                <div class="progress-text">
                  {{ budgetStore.pourcentageUtilise }}%
                </div>
              </div>
            </div>
            <div class="d-flex justify-content-between mt-2">
              <small class="text-muted">0 FCFA</small>
              <small class="text-muted">{{ budgetStore.formatMontantFCFA(budgetStore.budgetTotal) }}</small>
            </div>
          </div>

          <!-- Détails du budget -->
          <div class="budget-details">
            <div class="row g-2">
              <div class="col-6">
                <div class="budget-stat">
                  <div class="budget-stat-value text-success">
                    {{ budgetStore.formatMontantFCFA(budgetStore.budgetDisponible) }}
                  </div>
                  <div class="budget-stat-label">Disponible</div>
                </div>
              </div>
              <div class="col-6">
                <div class="budget-stat">
                  <div class="budget-stat-value text-warning">
                    {{ budgetStore.formatMontantFCFA(budgetStore.budgetUtilise) }}
                  </div>
                  <div class="budget-stat-label">Utilisé</div>
                </div>
              </div>
            </div>
          </div>

          <!-- Sélection en cours (si applicable) -->
          <div v-if="budgetStore.projetsSelectionnes.length > 0" class="mt-3 pt-3 border-top">
            <h6 class="mb-2">
              <i class="bi bi-check2-square text-primary me-1"></i>
              Sélection en cours
            </h6>
            <div class="selection-summary">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span>{{ budgetStore.projetsSelectionnes.length }} projet(s) sélectionné(s)</span>
                <button 
                  class="btn btn-sm btn-outline-danger"
                  @click="budgetStore.viderSelection()"
                >
                  <i class="bi bi-trash3"></i>
                </button>
              </div>
              
              <div class="budget-selection-meter mb-2">
                <div 
                  class="budget-meter-fill"
                  :class="{ danger: budgetStore.budgetDepasse }"
                  :style="{ width: Math.min(budgetStore.pourcentageSelectionne, 100) + '%' }"
                ></div>
              </div>
              
              <div class="d-flex justify-content-between">
                <div>
                  <strong :class="{ 'text-danger': budgetStore.budgetDepasse }">
                    {{ budgetStore.formatMontantFCFA(budgetStore.budgetSelectionne) }}
                  </strong>
                </div>
                <div class="text-muted">
                  Reste: {{ budgetStore.formatMontantFCFA(budgetStore.budgetRestantApresSelection) }}
                </div>
              </div>

              <!-- Alerte si budget dépassé -->
              <div v-if="budgetStore.budgetDepasse" class="alert alert-danger alert-sm mt-2 mb-0">
                <i class="bi bi-exclamation-triangle me-1"></i>
                Budget dépassé ! Retirez des projets de votre sélection.
              </div>

              <!-- Bouton de validation -->
              <div v-else class="mt-2">
                <button 
                  class="btn btn-success btn-sm w-100"
                  @click="validerSelection"
                  :disabled="budgetStore.loading"
                >
                  <i class="bi bi-check-lg me-1"></i>
                  Valider ma sélection
                </button>
              </div>
            </div>
          </div>

          <!-- Message d'erreur -->
          <div v-if="budgetStore.error" class="alert alert-danger alert-sm mt-3 mb-0">
            <i class="bi bi-exclamation-circle me-1"></i>
            {{ budgetStore.error }}
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useBudgetStore } from '@/stores/budget'

// Props
defineProps({
  compact: {
    type: Boolean,
    default: false
  }
})

// Store
const budgetStore = useBudgetStore()

// Actions
async function validerSelection() {
  const success = await budgetStore.validerSelection()
  
  if (success) {
    // Afficher une notification de succès
    // (sera géré par le composant NotificationContainer)
    console.log('✅ Votes enregistrés avec succès!')
  }
}
</script>

<style scoped>
.budget-indicator {
  animation: fadeIn 0.3s ease-in-out;
}

.budget-compact {
  padding: 0.5rem 1rem;
  background: white;
  border-radius: 8px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.budget-progress {
  position: relative;
}

.budget-meter {
  height: 24px;
  background-color: #e5e7eb;
  border-radius: 12px;
  overflow: hidden;
  position: relative;
}

.budget-meter-fill {
  height: 100%;
  background: linear-gradient(90deg, var(--color-budget-disponible) 0%, var(--color-budget-utilise) 100%);
  border-radius: 12px;
  transition: width 0.5s ease;
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
}

.budget-meter-fill.danger {
  background: linear-gradient(90deg, var(--color-budget-utilise) 0%, var(--color-budget-depasse) 100%);
}

.progress-text {
  color: white;
  font-size: 0.75rem;
  font-weight: 600;
  text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
}

.budget-selection-meter {
  height: 16px;
  background-color: #e5e7eb;
  border-radius: 8px;
  overflow: hidden;
}

.budget-selection-meter .budget-meter-fill {
  height: 100%;
  border-radius: 8px;
}

.budget-stat {
  text-align: center;
  padding: 0.5rem;
  background-color: #f8fafc;
  border-radius: 6px;
}

.budget-stat-value {
  font-size: 0.9rem;
  font-weight: 600;
  line-height: 1.2;
}

.budget-stat-label {
  font-size: 0.75rem;
  color: #6b7280;
  margin-top: 0.25rem;
}

.selection-summary {
  background-color: #f0f9ff;
  border: 1px solid #bae6fd;
  border-radius: 6px;
  padding: 0.75rem;
}

.alert-sm {
  padding: 0.5rem 0.75rem;
  font-size: 0.875rem;
}

.text-municipal {
  color: var(--color-municipal-primary);
}

.text-fcfa {
  color: var(--color-municipal-primary);
}

.spin {
  animation: spin 1s linear infinite;
}

@keyframes spin {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
