<template>
  <!-- Bootstrap Modal -->
  <div 
    class="modal fade" 
    :class="{ 'show': estOuvert }" 
    :style="{ display: estOuvert ? 'block' : 'none' }"
    tabindex="-1" 
    role="dialog"
    @click.self="$emit('fermer')"
  >
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" role="document">
      <div class="modal-content border-0 shadow-xl">
        <!-- Modal Header -->
        <div class="modal-header border-0 pb-0">
          <div class="w-100">
            <div class="d-flex align-items-center mb-2">
              <h3 class="modal-title fs-2 fw-bold text-dark me-3">
                {{ projet.titre }}
              </h3>
                    <span 
                      class="px-3 py-1 text-sm font-semibold rounded-full"
                      :class="getStatusClass(projet.statut)"
                    >
                      {{ getStatusLabel(projet.statut) }}
                    </span>
                  </div>
            <div class="d-flex flex-wrap text-muted small gap-3 mt-2">
              <div class="d-flex align-items-center">
                <i class="bi bi-geo-alt me-1"></i>
                {{ projet.quartier }}
              </div>
              <div class="d-flex align-items-center">
                <i class="bi bi-calendar me-1"></i>
                Soumis le {{ formatDate(projet.date_soumission) }}
              </div>
              <div class="d-flex align-items-center">
                <i class="bi bi-person me-1"></i>
                {{ projet.nom_utilisateur || 'Citoyen anonyme' }}
              </div>
            </div>
                </div>
            <button
              type="button"
              class="btn-close ms-auto"
              @click="$emit('fermer')"
              aria-label="Close"
            ></button>
              </div>

          </div>
        </div>

        <!-- Modal Body -->
        <div class="modal-body">
          <div class="row g-4">
            <!-- Colonne principale -->
            <div class="col-lg-8">
              <!-- Description -->
              <div class="mb-4">
                <h5 class="fw-semibold text-dark mb-3">Description du projet</h5>
                <div class="text-muted">
                  <p class="lh-base" style="white-space: pre-wrap;">{{ projet.description }}</p>
                </div>
              </div>

              <!-- Justification -->
              <div v-if="projet.justification" class="mb-4">
                <h5 class="fw-semibold text-dark mb-3">Justification</h5>
                <div class="text-muted">
                  <p class="lh-base" style="white-space: pre-wrap;">{{ projet.justification }}</p>
                </div>
              </div>

              <!-- Bénéficiaires -->
              <div v-if="projet.beneficiaires" class="mb-4">
                <h5 class="fw-semibold text-dark mb-3">Bénéficiaires</h5>
                <div class="text-muted">
                  <p class="lh-base" style="white-space: pre-wrap;">{{ projet.beneficiaires }}</p>
                </div>
              </div>

              <!-- Commentaires administratifs -->
              <div v-if="projet.commentaire_admin" class="alert alert-warning border-warning">
                <h6 class="alert-heading d-flex align-items-center mb-2">
                  <i class="bi bi-exclamation-triangle me-2"></i>
                  Commentaire de la municipalité
                </h6>
                <p class="mb-0">{{ projet.commentaire_admin }}</p>
              </div>

              <!-- Historique des statuts -->
              <div v-if="projet.historique_statuts && projet.historique_statuts.length > 0" class="mb-4">
                <h5 class="fw-semibold text-dark mb-3">Historique</h5>
                <div class="d-flex flex-column gap-3">
                  <div 
                    v-for="(historique, index) in projet.historique_statuts"
                    :key="index"
                    class="d-flex align-items-start p-3 bg-light rounded"
                  >
                    <div class="flex-shrink-0 me-3">
                      <div class="bg-secondary rounded-circle" style="width: 8px; height: 8px; margin-top: 8px;"></div>
                    </div>
                    <div class="flex-grow-1">
                      <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-medium text-dark">{{ getStatusLabel(historique.statut) }}</span>
                        <small class="text-muted">{{ formatDate(historique.date) }}</small>
                      </div>
                      <p v-if="historique.commentaire" class="small text-muted mt-1 mb-0">
                        {{ historique.commentaire }}
                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Colonne latérale -->
            <div class="col-lg-4">
              <!-- Informations clés -->
              <div class="bg-light rounded p-4 mb-4">
                <h5 class="fw-semibold text-dark mb-3">Informations clés</h5>
                <div class="d-flex flex-column gap-3">
                <!-- Coût -->
                <div class="d-flex justify-content-between align-items-center">
                  <span class="text-muted">Coût estimé</span>
                  <span class="fw-bold text-orange-ci fs-5">{{ formatBudget(projet.cout_estime) }}</span>
                </div>

                <!-- Catégorie -->
                <div class="d-flex justify-content-between align-items-center">
                  <span class="text-muted">Catégorie</span>
                  <div class="d-flex align-items-center">
                    <i :class="getCategoryIcon(projet.categorie)" class="me-2 text-muted"></i>
                    <span class="fw-medium">{{ getCategoryLabel(projet.categorie) }}</span>
                  </div>
                </div>

                <!-- Votes -->
                <div v-if="projet.nombre_votes !== undefined" class="d-flex justify-content-between align-items-center">
                  <span class="text-muted">Votes reçus</span>
                  <div class="d-flex align-items-center">
                    <i class="bi bi-hand-thumbs-up me-1 text-primary"></i>
                    <span class="fw-bold text-primary">{{ projet.nombre_votes || 0 }}</span>
                  </div>
                </div>

                <!-- Commentaires -->
                <div v-if="projet.nombre_commentaires !== undefined" class="d-flex justify-content-between align-items-center">
                  <span class="text-muted">Commentaires</span>
                  <div class="d-flex align-items-center">
                    <i class="bi bi-chat-left me-1 text-muted"></i>
                    <span class="fw-medium">{{ projet.nombre_commentaires || 0 }}</span>
                  </div>
                </div>

                <!-- Date de validation -->
                <div v-if="projet.date_validation" class="d-flex justify-content-between align-items-center">
                  <span class="text-muted">Validé le</span>
                  <span class="fw-medium">{{ formatDate(projet.date_validation) }}</span>
                </div>
              </div>
            </div>

              <!-- Actions de vote -->
              <div v-if="peutVoter" class="bg-gradient-orange-vert rounded p-4 mb-4">
                <h5 class="fw-semibold text-dark mb-3">Voter pour ce projet</h5>
                <p class="small text-muted mb-3">
                  En votant pour ce projet, vous allouez {{ formatBudget(projet.cout_estime) }} de votre budget personnel.
                </p>
                <button
                  @click="$emit('voter', projet.id)"
                  class="btn w-100 py-2 fw-medium"
                  :class="estSelectionne 
                    ? 'btn-danger' 
                    : 'btn-primary-orange'"
                >
                  <i 
                    :class="estSelectionne ? 'bi bi-x-lg' : 'bi bi-check-lg'" 
                    class="me-2"
                  ></i>
                  {{ estSelectionne ? 'Retirer mon vote' : 'Voter pour ce projet' }}
                </button>
              </div>

              <!-- Partage -->
              <div class="bg-light rounded p-4">
                <h5 class="fw-semibold text-dark mb-3">Partager</h5>
                <div class="d-flex gap-2">
                  <button
                    @click="partagerProjet('facebook')"
                    class="btn btn-primary flex-fill btn-sm"
                  >
                    Facebook
                  </button>
                  <button
                    @click="partagerProjet('twitter')"
                    class="btn btn-info flex-fill btn-sm"
                  >
                    Twitter
                  </button>
                  <button
                    @click="copierLien"
                    class="btn btn-secondary flex-fill btn-sm"
                  >
                    Copier
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Modal Footer -->
        <div class="modal-footer border-0 pt-0">
          <button
            type="button"
            class="btn btn-outline-secondary me-auto"
            @click="$emit('fermer')"
          >
            Fermer
          </button>
          
          <div class="d-flex gap-2">
            <button
              v-if="peutSignaler"
              @click="signalerProjet"
              class="btn btn-outline-danger btn-sm"
            >
              <i class="bi bi-exclamation-triangle me-1"></i>
              Signaler
            </button>
            
            <button
              v-if="peutVoter"
              @click="$emit('voter', projet.id)"
              class="btn fw-medium"
              :class="estSelectionne 
                ? 'btn-danger' 
                : 'btn-primary-orange'"
            >
              {{ estSelectionne ? 'Retirer mon vote' : 'Voter pour ce projet' }}
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Backdrop -->
  <div 
    v-if="estOuvert" 
    class="modal-backdrop fade show"
    @click="$emit('fermer')"
  ></div>
</template>

<script setup>
import { computed } from 'vue'
import { useAuthStore } from '@/stores/auth'

const props = defineProps({
  projet: {
    type: Object,
    required: true
  },
  estOuvert: {
    type: Boolean,
    default: false
  },
  estSelectionne: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['fermer', 'voter'])

const authStore = useAuthStore()

// Computed
const peutVoter = computed(() => {
  return authStore.isAuthenticated && 
         authStore.user.role === 'citoyen' && 
         authStore.user.statut === 'valide' &&
         props.projet.statut === 'valide'
})

const peutSignaler = computed(() => {
  return authStore.isAuthenticated && authStore.user.role === 'citoyen'
})

// Données de référence
const categories = {
  'infrastructure': { label: 'Infrastructure et Voirie', icon: 'bi bi-building' },
  'education': { label: 'Éducation et Formation', icon: 'bi bi-mortarboard' },
  'sante': { label: 'Santé et Social', icon: 'bi bi-heart-pulse' },
  'environnement': { label: 'Environnement et Cadre de Vie', icon: 'bi bi-globe' },
  'sport': { label: 'Sport et Loisirs', icon: 'bi bi-trophy' },
  'culture': { label: 'Culture et Patrimoine', icon: 'bi bi-music-note' },
  'economie': { label: 'Développement Économique', icon: 'bi bi-cash-stack' },
  'securite': { label: 'Sécurité et Éclairage Public', icon: 'bi bi-shield-check' }
}

const statuts = {
  'soumis': { label: 'Soumis', class: 'bg-blue-100 text-blue-800' },
  'en_verification': { label: 'En vérification', class: 'bg-yellow-100 text-yellow-800' },
  'valide': { label: 'Validé', class: 'bg-green-100 text-green-800' },
  'refuse': { label: 'Refusé', class: 'bg-red-100 text-red-800' }
}

// Méthodes
const formatBudget = (montant) => {
  if (!montant) return '0 FCFA'
  if (montant >= 1000000) {
    return `${(montant / 1000000).toFixed(1)}M FCFA`
  }
  return new Intl.NumberFormat('fr-FR').format(montant) + ' FCFA'
}

const formatDate = (dateString) => {
  if (!dateString) return 'Non défini'
  const date = new Date(dateString)
  return date.toLocaleDateString('fr-FR', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric'
  })
}

const getCategoryIcon = (categorie) => {
  return categories[categorie]?.icon || 'bi bi-building'
}

const getCategoryLabel = (categorie) => {
  return categories[categorie]?.label || 'Autre'
}

const getStatusClass = (statut) => {
  return statuts[statut]?.class || 'bg-gray-100 text-gray-800'
}

const getStatusLabel = (statut) => {
  return statuts[statut]?.label || 'Inconnu'
}

const partagerProjet = (plateforme) => {
  const url = window.location.href
  const titre = encodeURIComponent(`Projet: ${props.projet.titre}`)
  const description = encodeURIComponent(props.projet.description.substring(0, 200) + '...')
  
  let urlPartage = ''
  
  switch (plateforme) {
    case 'facebook':
      urlPartage = `https://www.facebook.com/sharer/sharer.php?u=${url}&quote=${titre}`
      break
    case 'twitter':
      urlPartage = `https://twitter.com/intent/tweet?url=${url}&text=${titre}&hashtags=BudgetParticipatif,Abidjan`
      break
  }
  
  if (urlPartage) {
    window.open(urlPartage, '_blank', 'width=600,height=400')
  }
}

const copierLien = async () => {
  try {
    await navigator.clipboard.writeText(window.location.href)
    window.dispatchEvent(new CustomEvent('show-notification', {
      detail: {
        type: 'success',
        message: 'Lien copié dans le presse-papiers !',
        title: 'Succès'
      }
    }))
  } catch (error) {
    console.error('Erreur copie lien:', error)
  }
}

const signalerProjet = () => {
  // Logique de signalement
  window.dispatchEvent(new CustomEvent('show-notification', {
    detail: {
      type: 'info',
      message: 'Votre signalement a été transmis à la modération.',
      title: 'Signalement envoyé'
    }
  }))
}
</script>

<style scoped>
/* Bootstrap Modal Customization */
.modal {
  z-index: 1055;
}

.modal-backdrop {
  z-index: 1050;
  background-color: rgba(0, 0, 0, 0.5);
}

.modal-content {
  border-radius: 1rem;
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

.modal-header {
  padding: 1.5rem 1.5rem 0.5rem 1.5rem;
}

.modal-body {
  padding: 0 1.5rem 1rem 1.5rem;
  max-height: 70vh;
  overflow-y: auto;
}

.modal-footer {
  padding: 0.5rem 1.5rem 1.5rem 1.5rem;
}

/* Custom button styles */
.btn-primary-orange {
  background: linear-gradient(135deg, var(--orange-ci), #ff8c42);
  border: none;
  color: white;
  transition: all 0.3s ease;
}

.btn-primary-orange:hover {
  background: linear-gradient(135deg, #ff8c42, var(--orange-ci));
  transform: translateY(-1px);
  box-shadow: 0 8px 25px rgba(255, 140, 66, 0.3);
}

/* Gradient background for vote section */
.bg-gradient-orange-vert {
  background: linear-gradient(135deg, 
    oklch(0.95 0.05 45) 0%, 
    oklch(0.95 0.05 145) 100%
  );
}

/* Status badge styles */
.bg-blue-100 { background-color: #dbeafe; }
.text-blue-800 { color: #1e40af; }
.bg-yellow-100 { background-color: #fef3c7; }
.text-yellow-800 { color: #92400e; }
.bg-green-100 { background-color: #dcfce7; }
.text-green-800 { color: #166534; }
.bg-red-100 { background-color: #fee2e2; }
.text-red-800 { color: #991b1b; }
.bg-gray-100 { background-color: #f3f4f6; }
.text-gray-800 { color: #1f2937; }

/* Orange CI color */
.text-orange-ci {
  color: var(--orange-ci);
}

/* Scrollbar styling */
.modal-body::-webkit-scrollbar {
  width: 6px;
}

.modal-body::-webkit-scrollbar-track {
  background: transparent;
}

.modal-body::-webkit-scrollbar-thumb {
  background-color: rgba(156, 163, 175, 0.5);
  border-radius: 3px;
}

.modal-body::-webkit-scrollbar-thumb:hover {
  background-color: rgba(156, 163, 175, 0.7);
}

/* Animation pour les boutons */
.btn {
  transition: all 0.2s ease;
}

.btn:hover {
  transform: translateY(-1px);
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .modal-dialog {
    margin: 0.5rem;
  }
  
  .modal-header,
  .modal-body,
  .modal-footer {
    padding-left: 1rem;
    padding-right: 1rem;
  }
  
  .d-flex.gap-2 {
    flex-direction: column;
    gap: 0.5rem !important;
  }
  
  .flex-fill {
    width: 100%;
  }
}

/* Fix for Bootstrap gap utility */
.gap-2 > * + * {
  margin-left: 0.5rem;
}

.gap-3 > * + * {
  margin-left: 0.75rem;
}

@media (max-width: 768px) {
  .gap-2 > * + *,
  .gap-3 > * + * {
    margin-left: 0;
    margin-top: 0.5rem;
  }
}
</style>
