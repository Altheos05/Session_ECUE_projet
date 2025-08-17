<template>
  <div class="project-card card card-custom card-projet" :class="statusClass">
    <div class="card-body">
      <!-- Header du projet -->
      <div class="project-header d-flex justify-content-between align-items-start mb-3">
        <div class="flex-grow-1">
          <h5 class="card-title mb-1">{{ projet.titre }}</h5>
          <div class="project-meta">
            <small class="text-muted">
              <i class="bi bi-person me-1"></i>
              {{ projet.prenom }} {{ projet.nom }}
              <span v-if="projet.quartier" class="ms-2">
                <i class="bi bi-geo-alt me-1"></i>
                {{ projet.quartier }}
              </span>
            </small>
          </div>
        </div>
        
        <!-- Badge de statut -->
        <span class="badge badge-statut" :class="statusBadgeClass">
          {{ statusDisplayName }}
        </span>
      </div>

      <!-- Description du projet -->
      <p class="card-text project-description">
        {{ projet.description }}
      </p>

      <!-- Informations du projet -->
      <div class="project-info mb-3">
        <div class="row g-2">
          <div class="col-6">
            <div class="info-item">
              <i class="bi bi-currency-exchange text-municipal me-1"></i>
              <strong class="text-fcfa">{{ projet.cout_estime_formate }}</strong>
            </div>
          </div>
          <div class="col-6">
            <div class="info-item">
              <i class="bi bi-calendar3 text-muted me-1"></i>
              <small class="text-muted">{{ projet.date_soumission_formatee }}</small>
            </div>
          </div>
        </div>
      </div>

      <!-- Statistiques de participation -->
      <div class="project-stats mb-3">
        <div class="row g-2">
          <div class="col-4">
            <div class="stat-item text-center">
              <div class="stat-value text-primary">{{ projet.nombre_votes || 0 }}</div>
              <div class="stat-label">Votes</div>
            </div>
          </div>
          <div class="col-4">
            <div class="stat-item text-center">
              <div class="stat-value text-info">{{ projet.nombre_commentaires || 0 }}</div>
              <div class="stat-label">Commentaires</div>
            </div>
          </div>
          <div class="col-4">
            <div class="stat-item text-center">
              <div class="stat-value text-success">
                {{ calculerRatioEfficacite() }}
              </div>
              <div class="stat-label">Ratio</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Actions selon le rôle et le statut -->
      <div class="project-actions">
        <div class="d-flex gap-2 flex-wrap">
          <!-- Action: Voter (Citoyen) -->
          <button
            v-if="peutVoter"
            class="btn btn-vote btn-sm"
            :class="{ 
              'btn-outline-success': !estSelectionne,
              'btn-success': estSelectionne 
            }"
            @click="toggleVote"
            :disabled="!peutAjouterAuBudget && !estSelectionne"
          >
            <i :class="estSelectionne ? 'bi bi-check-square' : 'bi bi-square'"></i>
            {{ estSelectionne ? 'Sélectionné' : 'Sélectionner' }}
          </button>

          <!-- Action: Voir détails -->
          <router-link
            :to="`/dashboard/projets/${projet.id}`"
            class="btn btn-outline-primary btn-sm"
          >
            <i class="bi bi-eye me-1"></i>
            Détails
          </router-link>

          <!-- Action: Commenter (si autorisé) -->
          <button
            v-if="projet.peut_commenter"
            class="btn btn-outline-info btn-sm"
            @click="$emit('comment', projet)"
          >
            <i class="bi bi-chat-dots me-1"></i>
            Commenter
          </button>

          <!-- Actions municipalité -->
          <template v-if="authStore.userRole === 'municipalite'">
            <button
              v-if="projet.statut === 'soumis'"
              class="btn btn-warning btn-sm"
              @click="$emit('verify', projet)"
            >
              <i class="bi bi-search me-1"></i>
              Vérifier
            </button>
            
            <button
              v-if="projet.statut === 'en_verification'"
              class="btn btn-success btn-sm"
              @click="$emit('validate', projet)"
            >
              <i class="bi bi-check-lg me-1"></i>
              Valider
            </button>
            
            <button
              v-if="projet.statut === 'en_verification'"
              class="btn btn-danger btn-sm"
              @click="$emit('reject', projet)"
            >
              <i class="bi bi-x-lg me-1"></i>
              Refuser
            </button>
          </template>

          <!-- Actions administrateur -->
          <template v-if="authStore.userRole === 'administrateur'">
            <button
              class="btn btn-outline-secondary btn-sm"
              @click="$emit('admin-action', { action: 'view-details', projet })"
            >
              <i class="bi bi-gear me-1"></i>
              Admin
            </button>
          </template>
        </div>

        <!-- Message d'aide -->
        <div v-if="!peutAjouterAuBudget && !estSelectionne && peutVoter" class="mt-2">
          <small class="text-warning">
            <i class="bi bi-exclamation-triangle me-1"></i>
            Budget insuffisant pour ajouter ce projet
          </small>
        </div>
      </div>

      <!-- Motif de refus (si applicable) -->
      <div v-if="projet.statut === 'refuse' && projet.motif_refus" class="mt-3">
        <div class="alert alert-danger alert-sm">
          <strong>Motif du refus:</strong> {{ projet.motif_refus }}
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useBudgetStore } from '@/stores/budget'

// Props
const props = defineProps({
  projet: {
    type: Object,
    required: true
  }
})

// Émissions
defineEmits(['vote', 'comment', 'verify', 'validate', 'reject', 'admin-action'])

// Stores
const authStore = useAuthStore()
const budgetStore = useBudgetStore()

// Computed
const statusClass = computed(() => {
  const classes = {
    'soumis': '',
    'en_verification': 'en-verification',
    'valide': 'valide',
    'refuse': 'refuse'
  }
  return classes[props.projet.statut] || ''
})

const statusBadgeClass = computed(() => {
  const classes = {
    'soumis': 'badge-soumis',
    'en_verification': 'badge-verification',
    'valide': 'badge-valide',
    'refuse': 'badge-refuse'
  }
  return classes[props.projet.statut] || 'badge-secondary'
})

const statusDisplayName = computed(() => {
  const names = {
    'soumis': 'Soumis',
    'en_verification': 'En vérification',
    'valide': 'Validé',
    'refuse': 'Refusé'
  }
  return names[props.projet.statut] || 'Inconnu'
})

const peutVoter = computed(() => {
  return authStore.canVote && 
         props.projet.statut === 'soumis' && 
         props.projet.peut_voter
})

const estSelectionne = computed(() => {
  return budgetStore.estProjetSelectionne(props.projet.id)
})

const peutAjouterAuBudget = computed(() => {
  return budgetStore.peutAjouterProjet(props.projet)
})

// Méthodes
function calculerRatioEfficacite() {
  const votes = props.projet.nombre_votes || 0
  const cout = props.projet.cout_estime || 1
  const ratio = (votes / cout) * 1000000 // Ratio pour 1M FCFA
  return ratio.toFixed(2)
}

function toggleVote() {
  const success = budgetStore.toggleProjetSelection(props.projet)
  
  if (success) {
    // Émettre l'événement pour les statistiques
    const action = estSelectionne.value ? 'selected' : 'deselected'
    console.log(`Projet ${props.projet.id} ${action}`)
  }
}
</script>

<style scoped>
.project-card {
  transition: all 0.2s ease;
  border-left-width: 4px;
  border-left-style: solid;
}

.project-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.project-card.valide {
  border-left-color: var(--color-statut-valide);
}

.project-card.refuse {
  border-left-color: var(--color-statut-refuse);
}

.project-card.en-verification {
  border-left-color: var(--color-statut-verification);
}

.project-description {
  color: #4b5563;
  line-height: 1.5;
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.info-item {
  display: flex;
  align-items: center;
  font-size: 0.9rem;
}

.stat-item {
  padding: 0.5rem;
  background-color: #f8fafc;
  border-radius: 6px;
}

.stat-value {
  font-size: 1.1rem;
  font-weight: 600;
  line-height: 1;
}

.stat-label {
  font-size: 0.75rem;
  color: #6b7280;
  margin-top: 0.25rem;
}

.project-actions {
  border-top: 1px solid #e5e7eb;
  padding-top: 1rem;
}

.btn-vote:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.alert-sm {
  padding: 0.5rem 0.75rem;
  font-size: 0.875rem;
  margin-bottom: 0;
}

.text-municipal {
  color: var(--color-municipal-primary);
}

.text-fcfa {
  color: var(--color-municipal-primary);
  font-weight: 600;
}

/* Badges de statut */
.badge-soumis {
  background-color: var(--color-statut-soumis);
  color: white;
}

.badge-verification {
  background-color: var(--color-statut-verification);
  color: white;
}

.badge-valide {
  background-color: var(--color-statut-valide);
  color: white;
}

.badge-refuse {
  background-color: var(--color-statut-refuse);
  color: white;
}
</style>
