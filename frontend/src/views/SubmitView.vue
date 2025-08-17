<template>
  <div class="submit-view">
    <!-- Header -->
    <div class="page-header bg-light border-bottom">
      <div class="container-fluid">
        <div class="row align-items-center py-3">
          <div class="col-md-8">
            <h1 class="h3 mb-1">
              <i class="bi bi-plus-circle me-2"></i>
              Soumettre un Nouveau Projet
            </h1>
            <p class="text-muted mb-0">
              Proposez votre idée pour améliorer votre commune
            </p>
          </div>
          <div class="col-md-4 text-md-end">
            <button 
              class="btn btn-outline-secondary"
              @click="$router.go(-1)"
            >
              <i class="bi bi-arrow-left me-1"></i>
              Retour
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Contenu principal -->
    <div class="main-content">
      <div class="container-fluid">
        <div class="row justify-content-center">
          <div class="col-lg-8">
            <!-- Conseils et informations -->
            <div class="alert alert-info mb-4">
              <h5 class="alert-heading">
                <i class="bi bi-info-circle me-2"></i>
                Conseils pour un bon projet
              </h5>
              <ul class="mb-0">
                <li>Décrivez clairement l'objectif et les bénéfices pour la commune</li>
                <li>Estimez le coût de manière réaliste (budget total : {{ budgetStore.formatMontantFCFA(budgetStore.budgetTotal) }})</li>
                <li>Précisez la localisation et les quartiers concernés</li>
                <li>Expliquez pourquoi ce projet est prioritaire</li>
              </ul>
            </div>

            <!-- Formulaire de soumission -->
            <div class="card card-custom">
              <div class="card-header">
                <h5 class="card-title mb-0">
                  <i class="bi bi-form-check me-2"></i>
                  Informations du Projet
                </h5>
              </div>
              <div class="card-body">
                <form @submit.prevent="soumettreProjet" novalidate>
                  <!-- Titre du projet -->
                  <div class="mb-4">
                    <label for="titre" class="form-label required">
                      Titre du Projet
                    </label>
                    <input
                      type="text"
                      class="form-control"
                      :class="{ 'is-invalid': erreurs.titre }"
                      id="titre"
                      v-model="formulaire.titre"
                      placeholder="Ex: Rénovation du marché central"
                      maxlength="200"
                      @blur="validerChamp('titre')"
                    >
                    <div class="form-text">
                      {{ formulaire.titre.length }}/200 caractères
                    </div>
                    <div v-if="erreurs.titre" class="invalid-feedback">
                      {{ erreurs.titre }}
                    </div>
                  </div>

                  <!-- Description -->
                  <div class="mb-4">
                    <label for="description" class="form-label required">
                      Description Détaillée
                    </label>
                    <textarea
                      class="form-control"
                      :class="{ 'is-invalid': erreurs.description }"
                      id="description"
                      v-model="formulaire.description"
                      rows="6"
                      placeholder="Décrivez votre projet en détail : objectifs, bénéfices attendus, public concerné..."
                      maxlength="2000"
                      @blur="validerChamp('description')"
                    ></textarea>
                    <div class="form-text">
                      {{ formulaire.description.length }}/2000 caractères
                    </div>
                    <div v-if="erreurs.description" class="invalid-feedback">
                      {{ erreurs.description }}
                    </div>
                  </div>

                  <!-- Quartier concerné -->
                  <div class="mb-4">
                    <label for="quartier" class="form-label required">
                      Quartier Concerné
                    </label>
                    <select
                      class="form-select"
                      :class="{ 'is-invalid': erreurs.quartier }"
                      id="quartier"
                      v-model="formulaire.quartier"
                      @change="validerChamp('quartier')"
                    >
                      <option value="">Sélectionnez un quartier</option>
                      <option v-for="quartier in quartiers" :key="quartier" :value="quartier">
                        {{ quartier }}
                      </option>
                    </select>
                    <div v-if="erreurs.quartier" class="invalid-feedback">
                      {{ erreurs.quartier }}
                    </div>
                  </div>

                  <!-- Coût estimé -->
                  <div class="mb-4">
                    <label for="cout_estime" class="form-label required">
                      Coût Estimé (FCFA)
                    </label>
                    <div class="input-group">
                      <span class="input-group-text">
                        <i class="bi bi-currency-exchange"></i>
                      </span>
                      <input
                        type="number"
                        class="form-control"
                        :class="{ 'is-invalid': erreurs.cout_estime }"
                        id="cout_estime"
                        v-model.number="formulaire.cout_estime"
                        placeholder="0"
                        min="1"
                        :max="budgetStore.budgetTotal"
                        step="1000"
                        @blur="validerChamp('cout_estime')"
                      >
                      <span class="input-group-text">FCFA</span>
                    </div>
                    <div class="form-text">
                      Maximum : {{ budgetStore.formatMontantFCFA(budgetStore.budgetTotal) }}
                      <span v-if="formulaire.cout_estime > 0" class="ms-2">
                        ({{ Math.round((formulaire.cout_estime / budgetStore.budgetTotal) * 100) }}% du budget total)
                      </span>
                    </div>
                    <div v-if="erreurs.cout_estime" class="invalid-feedback">
                      {{ erreurs.cout_estime }}
                    </div>
                  </div>

                  <!-- Justification -->
                  <div class="mb-4">
                    <label for="justification" class="form-label required">
                      Justification et Priorité
                    </label>
                    <textarea
                      class="form-control"
                      :class="{ 'is-invalid': erreurs.justification }"
                      id="justification"
                      v-model="formulaire.justification"
                      rows="4"
                      placeholder="Expliquez pourquoi ce projet est important et prioritaire pour votre quartier..."
                      maxlength="1000"
                      @blur="validerChamp('justification')"
                    ></textarea>
                    <div class="form-text">
                      {{ formulaire.justification.length }}/1000 caractères
                    </div>
                    <div v-if="erreurs.justification" class="invalid-feedback">
                      {{ erreurs.justification }}
                    </div>
                  </div>

                  <!-- Contact (optionnel) -->
                  <div class="mb-4">
                    <label for="contact" class="form-label">
                      Contact (optionnel)
                    </label>
                    <input
                      type="text"
                      class="form-control"
                      id="contact"
                      v-model="formulaire.contact"
                      placeholder="Téléphone ou email pour plus d'informations"
                      maxlength="100"
                    >
                    <div class="form-text">
                      Information de contact si la municipalité souhaite vous joindre
                    </div>
                  </div>

                  <!-- Résumé du projet -->
                  <div v-if="formulaireValide" class="alert alert-success mb-4">
                    <h6 class="alert-heading">
                      <i class="bi bi-check-circle me-2"></i>
                      Résumé de votre projet
                    </h6>
                    <div class="row">
                      <div class="col-md-6">
                        <strong>Titre :</strong> {{ formulaire.titre }}<br>
                        <strong>Quartier :</strong> {{ formulaire.quartier }}<br>
                      </div>
                      <div class="col-md-6">
                        <strong>Coût :</strong> {{ budgetStore.formatMontantFCFA(formulaire.cout_estime) }}<br>
                        <strong>% du budget :</strong> {{ Math.round((formulaire.cout_estime / budgetStore.budgetTotal) * 100) }}%
                      </div>
                    </div>
                  </div>

                  <!-- Message d'erreur général -->
                  <div v-if="erreurGenerale" class="alert alert-danger mb-4">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    {{ erreurGenerale }}
                  </div>

                  <!-- Boutons d'action -->
                  <div class="d-flex justify-content-between">
                    <button 
                      type="button" 
                      class="btn btn-outline-secondary"
                      @click="reinitialiserFormulaire"
                      :disabled="enCoursDesoumission"
                    >
                      <i class="bi bi-arrow-clockwise me-1"></i>
                      Réinitialiser
                    </button>
                    
                    <div>
                      <button 
                        type="button" 
                        class="btn btn-outline-primary me-2"
                        @click="previsualiserProjet"
                        :disabled="!formulaireValide || enCoursDesoumission"
                      >
                        <i class="bi bi-eye me-1"></i>
                        Prévisualiser
                      </button>
                      
                      <button 
                        type="submit" 
                        class="btn btn-municipal"
                        :disabled="!formulaireValide || enCoursDesoumission"
                      >
                        <span v-if="enCoursDesoumission" class="spinner-border spinner-border-sm me-2"></span>
                        <i v-else class="bi bi-send me-1"></i>
                        {{ enCoursDesoumission ? 'Soumission...' : 'Soumettre le Projet' }}
                      </button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>

          <!-- Sidebar avec conseils -->
          <div class="col-lg-4">
            <div class="sidebar-content">
              <!-- Conseils -->
              <div class="card card-custom mb-4">
                <div class="card-header">
                  <h5 class="card-title mb-0">
                    <i class="bi bi-lightbulb me-2"></i>
                    Conseils Pratiques
                  </h5>
                </div>
                <div class="card-body">
                  <div class="tip-item mb-3">
                    <h6><i class="bi bi-target text-primary me-1"></i> Soyez Précis</h6>
                    <p class="small text-muted mb-0">
                      Un titre clair et une description détaillée augmentent vos chances d'obtenir des votes.
                    </p>
                  </div>
                  
                  <div class="tip-item mb-3">
                    <h6><i class="bi bi-calculator text-success me-1"></i> Coût Réaliste</h6>
                    <p class="small text-muted mb-0">
                      Estimez le coût de manière réaliste en vous renseignant sur des projets similaires.
                    </p>
                  </div>
                  
                  <div class="tip-item mb-3">
                    <h6><i class="bi bi-people text-info me-1"></i> Impact Collectif</h6>
                    <p class="small text-muted mb-0">
                      Mettez en avant les bénéfices pour l'ensemble de la communauté.
                    </p>
                  </div>
                  
                  <div class="tip-item">
                    <h6><i class="bi bi-clock text-warning me-1"></i> Faisabilité</h6>
                    <p class="small text-muted mb-0">
                      Proposez des projets réalisables dans un délai raisonnable.
                    </p>
                  </div>
                </div>
              </div>

              <!-- Statistiques budget -->
              <div class="card card-custom mb-4">
                <div class="card-header">
                  <h5 class="card-title mb-0">
                    <i class="bi bi-pie-chart me-2"></i>
                    Budget Municipal
                  </h5>
                </div>
                <div class="card-body text-center">
                  <div class="mb-3">
                    <div class="h4 text-municipal mb-1">{{ budgetStore.formatMontantFCFA(budgetStore.budgetTotal) }}</div>
                    <div class="text-muted small">Budget Total</div>
                  </div>
                  
                  <div class="progress mb-2" style="height: 8px;">
                    <div 
                      class="progress-bar bg-success"
                      :style="{ width: budgetStore.pourcentageUtilise + '%' }"
                    ></div>
                  </div>
                  
                  <div class="row g-2 text-center">
                    <div class="col-6">
                      <div class="small text-success">{{ budgetStore.formatMontantFCFA(budgetStore.budgetUtilise) }}</div>
                      <div class="text-muted" style="font-size: 0.75rem;">Utilisé</div>
                    </div>
                    <div class="col-6">
                      <div class="small text-primary">{{ budgetStore.formatMontantFCFA(budgetStore.budgetDisponible) }}</div>
                      <div class="text-muted" style="font-size: 0.75rem;">Disponible</div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Exemples de projets -->
              <div class="card card-custom">
                <div class="card-header">
                  <h5 class="card-title mb-0">
                    <i class="bi bi-collection me-2"></i>
                    Exemples de Projets
                  </h5>
                </div>
                <div class="card-body">
                  <div class="example-item mb-3">
                    <h6 class="text-primary mb-1">Infrastructure</h6>
                    <p class="small text-muted mb-0">
                      Réparation de routes, éclairage public, canalisations
                    </p>
                  </div>
                  
                  <div class="example-item mb-3">
                    <h6 class="text-success mb-1">Éducation & Culture</h6>
                    <p class="small text-muted mb-0">
                      Bibliothèques, centres culturels, terrains de sport
                    </p>
                  </div>
                  
                  <div class="example-item mb-3">
                    <h6 class="text-info mb-1">Santé & Social</h6>
                    <p class="small text-muted mb-0">
                      Centres de santé, espaces pour personnes âgées
                    </p>
                  </div>
                  
                  <div class="example-item">
                    <h6 class="text-warning mb-1">Environnement</h6>
                    <p class="small text-muted mb-0">
                      Espaces verts, gestion des déchets, assainissement
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal de prévisualisation -->
    <div class="modal fade" id="previewModal" tabindex="-1">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">
              <i class="bi bi-eye me-2"></i>
              Prévisualisation du Projet
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div v-if="formulaireValide" class="project-preview">
              <!-- Utiliser le composant ProjectCard pour la prévisualisation -->
              <ProjectCard 
                :projet="projetPreview"
                :selectionne="false"
                :peut-voter="false"
                :peut-commenter="false"
                :peut-valider="false"
                :peut-administrer="false"
                preview-mode
              />
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
              Fermer
            </button>
            <button type="button" class="btn btn-municipal" @click="soumettreProjet" data-bs-dismiss="modal">
              <i class="bi bi-send me-1"></i>
              Confirmer la Soumission
            </button>
          </div>
        </div>
      </div>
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
import ProjectCard from '@/components/ProjectCard.vue'
import axios from 'axios'

// Stores et router
const router = useRouter()
const authStore = useAuthStore()
const budgetStore = useBudgetStore()
const notificationStore = useNotificationStore()

// État du formulaire
const formulaire = ref({
  titre: '',
  description: '',
  quartier: '',
  cout_estime: null,
  justification: '',
  contact: ''
})

const erreurs = ref({})
const erreurGenerale = ref('')
const enCoursDesoumission = ref(false)

// Données de référence
const quartiers = ref([
  'Centre-ville',
  'Plateau',
  'Cocody',
  'Yopougon',
  'Abobo',
  'Adjamé',
  'Treichville',
  'Marcory',
  'Koumassi',
  'Port-Bouët'
])

// Computed
const formulaireValide = computed(() => {
  return formulaire.value.titre.trim() &&
         formulaire.value.description.trim() &&
         formulaire.value.quartier &&
         formulaire.value.cout_estime > 0 &&
         formulaire.value.cout_estime <= budgetStore.budgetTotal &&
         formulaire.value.justification.trim() &&
         Object.keys(erreurs.value).length === 0
})

const projetPreview = computed(() => ({
  id: 'preview',
  titre: formulaire.value.titre,
  description: formulaire.value.description,
  quartier: formulaire.value.quartier,
  cout_estime: formulaire.value.cout_estime,
  justification: formulaire.value.justification,
  contact: formulaire.value.contact,
  statut: 'soumis',
  date_soumission: new Date().toISOString(),
  nombre_votes: 0,
  nombre_commentaires: 0,
  soumis_par: authStore.user?.nom || 'Vous'
}))

// Méthodes de validation
function validerChamp(champ) {
  delete erreurs.value[champ]
  
  switch (champ) {
    case 'titre':
      if (!formulaire.value.titre.trim()) {
        erreurs.value.titre = 'Le titre est requis'
      } else if (formulaire.value.titre.length < 10) {
        erreurs.value.titre = 'Le titre doit contenir au moins 10 caractères'
      } else if (formulaire.value.titre.length > 200) {
        erreurs.value.titre = 'Le titre ne peut pas dépasser 200 caractères'
      }
      break
      
    case 'description':
      if (!formulaire.value.description.trim()) {
        erreurs.value.description = 'La description est requise'
      } else if (formulaire.value.description.length < 50) {
        erreurs.value.description = 'La description doit contenir au moins 50 caractères'
      } else if (formulaire.value.description.length > 2000) {
        erreurs.value.description = 'La description ne peut pas dépasser 2000 caractères'
      }
      break
      
    case 'quartier':
      if (!formulaire.value.quartier) {
        erreurs.value.quartier = 'Veuillez sélectionner un quartier'
      }
      break
      
    case 'cout_estime':
      if (!formulaire.value.cout_estime || formulaire.value.cout_estime <= 0) {
        erreurs.value.cout_estime = 'Le coût estimé est requis et doit être positif'
      } else if (formulaire.value.cout_estime < 100000) {
        erreurs.value.cout_estime = 'Le coût minimum est de 100 000 FCFA'
      } else if (formulaire.value.cout_estime > budgetStore.budgetTotal) {
        erreurs.value.cout_estime = `Le coût ne peut pas dépasser le budget total (${budgetStore.formatMontantFCFA(budgetStore.budgetTotal)})`
      }
      break
      
    case 'justification':
      if (!formulaire.value.justification.trim()) {
        erreurs.value.justification = 'La justification est requise'
      } else if (formulaire.value.justification.length < 30) {
        erreurs.value.justification = 'La justification doit contenir au moins 30 caractères'
      } else if (formulaire.value.justification.length > 1000) {
        erreurs.value.justification = 'La justification ne peut pas dépasser 1000 caractères'
      }
      break
      
    case 'contact':
      // Contact est optionnel, mais s'il est fourni, on vérifie le format
      if (formulaire.value.contact && formulaire.value.contact.trim()) {
        const contactRegex = /^[\w\s\-\+\(\)\.@]+$/
        if (!contactRegex.test(formulaire.value.contact)) {
          erreurs.value.contact = 'Format de contact invalide'
        } else if (formulaire.value.contact.length > 100) {
          erreurs.value.contact = 'Le contact ne peut pas dépasser 100 caractères'
        }
      }
      break
  }
}

function validerFormulaire() {
  // Valider tous les champs
  Object.keys(formulaire.value).forEach(champ => {
    if (champ !== 'contact') { // Contact est optionnel
      validerChamp(champ)
    }
  })
  
  return Object.keys(erreurs.value).length === 0
}

// Actions
function reinitialiserFormulaire() {
  formulaire.value = {
    titre: '',
    description: '',
    quartier: '',
    cout_estime: null,
    justification: '',
    contact: ''
  }
  erreurs.value = {}
  erreurGenerale.value = ''
}

function previsualiserProjet() {
  if (!validerFormulaire()) return
  
  // Ouvrir le modal de prévisualisation
  const modal = new bootstrap.Modal(document.getElementById('previewModal'))
  modal.show()
}

async function soumettreProjet() {
  if (!validerFormulaire()) {
    erreurGenerale.value = 'Veuillez corriger les erreurs dans le formulaire'
    return
  }

  // Vérifier l'authentification
  if (!authStore.isAuthenticated || !authStore.user?.id) {
    erreurGenerale.value = 'Vous devez être connecté pour soumettre un projet'
    notificationStore.ajouterNotification({
      type: 'error',
      message: 'Connexion requise pour soumettre un projet'
    })
    return
  }

  // Vérifier le statut du compte
  if (authStore.userStatus !== 'actif') {
    erreurGenerale.value = 'Votre compte doit être validé pour soumettre un projet'
    notificationStore.ajouterNotification({
      type: 'warning',
      message: 'Compte en attente de validation. Vous ne pouvez pas encore soumettre de projets.'
    })
    return
  }
  
  enCoursDesoumission.value = true
  erreurGenerale.value = ''
  
  try {
    console.log('Soumission du projet...')
    
    // Préparer les données du projet
    const projetData = {
      ...formulaire.value,
      utilisateur_id: authStore.user.id
    }
    
    // Appel API pour créer le projet
    const response = await projetsAPI.creer(projetData)
    
    if (response.success && response.data) {
      console.log('Projet soumis avec succès:', response.data)
      
      // Notification de succès
      notificationStore.ajouterNotification({
        type: 'success',
        message: 'Votre projet a été soumis avec succès ! Il sera examiné par la municipalité.'
      })
      
      // Réinitialiser le formulaire
      reinitialiserFormulaire()
      
      // Redirection vers la page d'accueil après un délai
      setTimeout(() => {
        router.push('/dashboard')
      }, 2000)
      
    } else {
      throw new Error(response.message || 'Erreur lors de la soumission du projet')
    }
    
  } catch (error) {
    console.error('Erreur lors de la soumission:', error)
    erreurGenerale.value = handleApiError(error, 'Impossible de soumettre le projet')
    
    notificationStore.ajouterNotification({
      type: 'error',
      message: handleApiError(error, 'Erreur lors de la soumission du projet')
    })
  } finally {
    enCoursDesoumission.value = false
  }
}

// Initialisation
onMounted(async () => {
  console.log('Initialisation de SubmitView...')
  
  // Vérifier l'authentification
  if (!authStore.isAuthenticated) {
    notificationStore.ajouterNotification({
      type: 'warning',
      message: 'Vous devez être connecté pour soumettre un projet.'
    })
    router.push('/login')
    return
  }
  
  // Vérifier le statut du compte
  if (authStore.userStatus !== 'actif') {
    notificationStore.ajouterNotification({
      type: 'info',
      message: 'Votre compte est en attente de validation. Vous pourrez soumettre des projets une fois votre compte validé.'
    })
  }
  
  // Charger le budget depuis l'API ou le store
  await budgetStore.chargerBudget()
  
  console.log('SubmitView initialisé avec succès')
})
</script>

<style scoped>
.submit-view {
  min-height: 100vh;
}

.main-content {
  padding: 2rem 0;
}

.sidebar-content {
  position: sticky;
  top: 100px;
}

.required::after {
  content: ' *';
  color: #dc3545;
}

.tip-item,
.example-item {
  padding-bottom: 1rem;
  border-bottom: 1px solid #f0f0f0;
}

.tip-item:last-child,
.example-item:last-child {
  border-bottom: none;
  padding-bottom: 0;
}

.project-preview {
  max-height: 70vh;
  overflow-y: auto;
}

/* Responsive */
@media (max-width: 992px) {
  .sidebar-content {
    position: static;
    margin-top: 2rem;
  }
}

@media (max-width: 768px) {
  .main-content {
    padding: 1rem 0;
  }
  
  .page-header .row {
    text-align: center;
  }
  
  .page-header .col-md-4 {
    margin-top: 1rem;
  }
}
</style>
