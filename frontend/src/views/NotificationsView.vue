<template>
  <div class="notifications-view">
    <!-- Header -->
    <div class="page-header bg-light border-bottom">
      <div class="container-fluid">
        <div class="row align-items-center py-3">
          <div class="col-md-8">
            <h1 class="h3 mb-1">
              <i class="bi bi-bell me-2"></i>
              Centre de Notifications
            </h1>
            <p class="text-muted mb-0">
              Historique de vos activités et notifications importantes
            </p>
          </div>
          <div class="col-md-4 text-md-end">
            <div class="btn-group">
              <button 
                class="btn btn-outline-primary"
                @click="marquerToutesLues"
                :disabled="!notificationsNonLues.length"
              >
                <i class="bi bi-check-all me-1"></i>
                Tout marquer lu
              </button>
              <button 
                class="btn btn-outline-secondary"
                @click="actualiserNotifications"
                :disabled="loading"
              >
                <i class="bi bi-arrow-clockwise me-1"></i>
                Actualiser
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Filtres -->
    <div class="filters-section bg-white border-bottom">
      <div class="container-fluid">
        <div class="row py-3">
          <div class="col-md-6">
            <div class="btn-group" role="group">
              <input 
                type="radio" 
                class="btn-check" 
                name="filtre" 
                id="toutes" 
                value="" 
                v-model="filtreActif"
                @change="appliquerFiltre"
              >
              <label class="btn btn-outline-primary" for="toutes">
                Toutes ({{ notifications.length }})
              </label>
              
              <input 
                type="radio" 
                class="btn-check" 
                name="filtre" 
                id="non-lues" 
                value="non_lue" 
                v-model="filtreActif"
                @change="appliquerFiltre"
              >
              <label class="btn btn-outline-primary" for="non-lues">
                Non lues ({{ notificationsNonLues.length }})
              </label>
              
              <input 
                type="radio" 
                class="btn-check" 
                name="filtre" 
                id="importantes" 
                value="importante" 
                v-model="filtreActif"
                @change="appliquerFiltre"
              >
              <label class="btn btn-outline-primary" for="importantes">
                Importantes ({{ notificationsImportantes.length }})
              </label>
            </div>
          </div>
          <div class="col-md-6">
            <select 
              class="form-select"
              v-model="typeFiltre"
              @change="appliquerFiltre"
            >
              <option value="">Tous les types</option>
              <option value="compte">Compte utilisateur</option>
              <option value="projet">Projets</option>
              <option value="vote">Votes</option>
              <option value="avertissement">Avertissements</option>
              <option value="systeme">Système</option>
            </select>
          </div>
        </div>
      </div>
    </div>

    <!-- Contenu principal -->
    <div class="main-content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-8">
            <!-- État de chargement -->
            <div v-if="loading" class="text-center py-5">
              <div class="spinner-border text-municipal" role="status">
                <span class="visually-hidden">Chargement...</span>
              </div>
              <p class="mt-3 text-muted">Chargement des notifications...</p>
            </div>

            <!-- Message d'erreur -->
            <div v-else-if="error" class="alert alert-danger" role="alert">
              <i class="bi bi-exclamation-triangle me-2"></i>
              {{ error }}
              <button class="btn btn-sm btn-outline-danger ms-2" @click="chargerNotifications">
                Réessayer
              </button>
            </div>

            <!-- Liste des notifications -->
            <div v-else-if="notificationsFiltrees.length > 0" class="notifications-list">
              <div 
                v-for="notification in notificationsPaginees" 
                :key="notification.id"
                class="notification-item"
                :class="{
                  'notification-non-lue': !notification.lue,
                  'notification-importante': notification.priorite === 'haute'
                }"
                @click="marquerCommeLue(notification.id)"
              >
                <div class="notification-content">
                  <div class="notification-header d-flex align-items-start justify-content-between">
                    <div class="notification-meta d-flex align-items-center">
                      <i :class="getNotificationIcon(notification.type)" class="notification-icon me-2"></i>
                      <span class="notification-type badge" :class="getTypeBadgeClass(notification.type)">
                        {{ getTypeDisplayName(notification.type) }}
                      </span>
                      <span v-if="notification.priorite === 'haute'" class="badge bg-danger ms-2">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        Important
                      </span>
                      <span v-if="!notification.lue" class="badge bg-primary ms-2">
                        Nouveau
                      </span>
                    </div>
                    <div class="notification-date text-muted small">
                      {{ formatDate(notification.date_creation) }}
                    </div>
                  </div>
                  
                  <div class="notification-body mt-2">
                    <h6 class="notification-title mb-1">{{ notification.titre }}</h6>
                    <p class="notification-message mb-2">{{ notification.message }}</p>
                    
                    <!-- Actions spécifiques selon le type -->
                    <div v-if="notification.actions && notification.actions.length > 0" class="notification-actions mt-2">
                      <button 
                        v-for="action in notification.actions" 
                        :key="action.id"
                        class="btn btn-sm me-2"
                        :class="action.classe || 'btn-outline-primary'"
                        @click.stop="executerAction(action, notification)"
                      >
                        <i v-if="action.icone" :class="action.icone" class="me-1"></i>
                        {{ action.libelle }}
                      </button>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Pagination -->
              <nav v-if="totalPages > 1" class="mt-4" aria-label="Navigation des notifications">
                <ul class="pagination justify-content-center">
                  <li class="page-item" :class="{ disabled: pageActuelle === 1 }">
                    <button 
                      class="page-link" 
                      @click="changerPage(pageActuelle - 1)"
                      :disabled="pageActuelle === 1"
                    >
                      <i class="bi bi-chevron-left"></i>
                    </button>
                  </li>
                  
                  <li 
                    v-for="page in pagesVisibles" 
                    :key="page"
                    class="page-item" 
                    :class="{ active: page === pageActuelle }"
                  >
                    <button class="page-link" @click="changerPage(page)">
                      {{ page }}
                    </button>
                  </li>
                  
                  <li class="page-item" :class="{ disabled: pageActuelle === totalPages }">
                    <button 
                      class="page-link" 
                      @click="changerPage(pageActuelle + 1)"
                      :disabled="pageActuelle === totalPages"
                    >
                      <i class="bi bi-chevron-right"></i>
                    </button>
                  </li>
                </ul>
              </nav>
            </div>

            <!-- Aucune notification -->
            <div v-else class="text-center py-5">
              <i class="bi bi-bell-slash fs-1 text-muted mb-3"></i>
              <h4 class="text-muted">Aucune notification</h4>
              <p class="text-muted">
                {{ filtreActif ? 'Aucune notification ne correspond à vos critères.' : 'Vous n\'avez pas encore de notifications.' }}
              </p>
            </div>
          </div>

          <!-- Sidebar avec résumé -->
          <div class="col-lg-4">
            <div class="sidebar-content">
              <!-- Résumé des notifications -->
              <div class="card card-custom mb-4">
                <div class="card-header">
                  <h5 class="card-title mb-0">
                    <i class="bi bi-graph-up me-2"></i>
                    Résumé
                  </h5>
                </div>
                <div class="card-body">
                  <div class="row g-3 text-center">
                    <div class="col-6">
                      <div class="stat-value text-primary">{{ notifications.length }}</div>
                      <div class="stat-label">Total</div>
                    </div>
                    <div class="col-6">
                      <div class="stat-value text-warning">{{ notificationsNonLues.length }}</div>
                      <div class="stat-label">Non lues</div>
                    </div>
                    <div class="col-6">
                      <div class="stat-value text-danger">{{ notificationsImportantes.length }}</div>
                      <div class="stat-label">Importantes</div>
                    </div>
                    <div class="col-6">
                      <div class="stat-value text-success">{{ notificationsAujourdhui.length }}</div>
                      <div class="stat-label">Aujourd'hui</div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Types de notifications -->
              <div class="card card-custom mb-4">
                <div class="card-header">
                  <h5 class="card-title mb-0">
                    <i class="bi bi-pie-chart me-2"></i>
                    Par Type
                  </h5>
                </div>
                <div class="card-body">
                  <div v-for="(count, type) in typesCount" :key="type" class="type-item d-flex justify-content-between align-items-center mb-2">
                    <div class="d-flex align-items-center">
                      <i :class="getNotificationIcon(type)" class="me-2"></i>
                      <span>{{ getTypeDisplayName(type) }}</span>
                    </div>
                    <span class="badge" :class="getTypeBadgeClass(type)">{{ count }}</span>
                  </div>
                </div>
              </div>

              <!-- Actions rapides -->
              <div class="card card-custom">
                <div class="card-header">
                  <h5 class="card-title mb-0">
                    <i class="bi bi-lightning me-2"></i>
                    Actions Rapides
                  </h5>
                </div>
                <div class="card-body">
                  <div class="d-grid gap-2">
                    <button 
                      class="btn btn-outline-primary"
                      @click="filtreActif = 'non_lue'; appliquerFiltre()"
                    >
                      <i class="bi bi-eye me-1"></i>
                      Voir Non Lues
                    </button>
                    <button 
                      class="btn btn-outline-warning"
                      @click="filtreActif = 'importante'; appliquerFiltre()"
                    >
                      <i class="bi bi-exclamation-triangle me-1"></i>
                      Voir Importantes
                    </button>
                    <button 
                      class="btn btn-outline-success"
                      @click="marquerToutesLues"
                      :disabled="!notificationsNonLues.length"
                    >
                      <i class="bi bi-check-all me-1"></i>
                      Marquer Tout Lu
                    </button>
                  </div>
                </div>
              </div>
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
import { useAuthStore } from '@/stores/auth'
import { useNotificationStore } from '@/stores/notifications'
import { notificationsAPI, handleApiError } from '@/services/api'

const router = useRouter()
const authStore = useAuthStore()
const notificationStore = useNotificationStore()

// État local
const loading = ref(false)
const error = ref('')
const notifications = ref([])
const filtreActif = ref('')
const typeFiltre = ref('')
const pageActuelle = ref(1)
const notificationsParPage = 10

// Computed
const notificationsNonLues = computed(() => 
  notifications.value.filter(n => !n.lue)
)

const notificationsImportantes = computed(() => 
  notifications.value.filter(n => n.priorite === 'haute')
)

const notificationsAujourdhui = computed(() => {
  const aujourd_hui = new Date().toDateString()
  return notifications.value.filter(n => 
    new Date(n.date_creation).toDateString() === aujourd_hui
  )
})

const typesCount = computed(() => {
  const counts = {}
  notifications.value.forEach(n => {
    counts[n.type] = (counts[n.type] || 0) + 1
  })
  return counts
})

const notificationsFiltrees = computed(() => {
  let resultats = [...notifications.value]

  // Filtrage par statut de lecture
  if (filtreActif.value === 'non_lue') {
    resultats = resultats.filter(n => !n.lue)
  } else if (filtreActif.value === 'importante') {
    resultats = resultats.filter(n => n.priorite === 'haute')
  }

  // Filtrage par type
  if (typeFiltre.value) {
    resultats = resultats.filter(n => n.type === typeFiltre.value)
  }

  // Tri par date (plus récentes en premier)
  resultats.sort((a, b) => new Date(b.date_creation) - new Date(a.date_creation))

  return resultats
})

const totalPages = computed(() => 
  Math.ceil(notificationsFiltrees.value.length / notificationsParPage)
)

const notificationsPaginees = computed(() => {
  const debut = (pageActuelle.value - 1) * notificationsParPage
  const fin = debut + notificationsParPage
  return notificationsFiltrees.value.slice(debut, fin)
})

const pagesVisibles = computed(() => {
  const pages = []
  const total = totalPages.value
  const actuelle = pageActuelle.value
  
  if (total <= 7) {
    for (let i = 1; i <= total; i++) {
      pages.push(i)
    }
  } else {
    if (actuelle <= 4) {
      for (let i = 1; i <= 5; i++) pages.push(i)
      pages.push('...')
      pages.push(total)
    } else if (actuelle >= total - 3) {
      pages.push(1)
      pages.push('...')
      for (let i = total - 4; i <= total; i++) pages.push(i)
    } else {
      pages.push(1)
      pages.push('...')
      for (let i = actuelle - 1; i <= actuelle + 1; i++) pages.push(i)
      pages.push('...')
      pages.push(total)
    }
  }
  
  return pages
})

// Méthodes utilitaires
function getNotificationIcon(type) {
  const icons = {
    compte: 'bi bi-person-circle',
    projet: 'bi bi-collection',
    vote: 'bi bi-check2-square',
    avertissement: 'bi bi-exclamation-triangle',
    systeme: 'bi bi-gear'
  }
  return icons[type] || 'bi bi-bell'
}

function getTypeBadgeClass(type) {
  const classes = {
    compte: 'bg-primary',
    projet: 'bg-success',
    vote: 'bg-info',
    avertissement: 'bg-warning',
    systeme: 'bg-secondary'
  }
  return classes[type] || 'bg-light text-dark'
}

function getTypeDisplayName(type) {
  const names = {
    compte: 'Compte',
    projet: 'Projet',
    vote: 'Vote',
    avertissement: 'Avertissement',
    systeme: 'Système'
  }
  return names[type] || 'Autre'
}

function formatDate(dateString) {
  const date = new Date(dateString)
  const maintenant = new Date()
  const diffMs = maintenant - date
  const diffMinutes = Math.floor(diffMs / 60000)
  const diffHeures = Math.floor(diffMinutes / 60)
  const diffJours = Math.floor(diffHeures / 24)

  if (diffMinutes < 1) return 'À l\'instant'
  if (diffMinutes < 60) return `Il y a ${diffMinutes} min`
  if (diffHeures < 24) return `Il y a ${diffHeures}h`
  if (diffJours < 7) return `Il y a ${diffJours} jour${diffJours > 1 ? 's' : ''}`
  
  return date.toLocaleDateString('fr-FR', {
    day: 'numeric',
    month: 'short',
    year: date.getFullYear() !== maintenant.getFullYear() ? 'numeric' : undefined
  })
}

// Actions
async function chargerNotifications() {
  loading.value = true
  error.value = ''
  
  try {
    console.log('Chargement des notifications utilisateur...')
    
    // Appel API pour récupérer les notifications de l'utilisateur connecté
    const response = await notificationsAPI.lister({
      utilisateur_id: authStore.user?.id,
      inclure_actions: true
    })
    
    if (response.success && response.data) {
      notifications.value = response.data.map(notification => ({
        id: notification.id,
        type: notification.type,
        priorite: notification.priorite || 'normale',
        titre: notification.titre,
        message: notification.message,
        date_creation: notification.date_creation,
        lue: notification.lue || false,
        projet_id: notification.projet_id || null,
        actions: notification.actions || []
      }))
      
      console.log('Notifications chargées:', notifications.value.length, 'notifications')
      
    } else {
      throw new Error('Format de réponse invalide')
    }
    
  } catch (err) {
    console.error('Erreur lors du chargement des notifications:', err)
    error.value = handleApiError(err, 'Impossible de charger les notifications')
    
    // Fallback vers des données simulées
    console.log('Utilisation des données simulées en fallback')
    notifications.value = [
      {
        id: 1,
        type: 'compte',
        priorite: 'haute',
        titre: 'Compte validé',
        message: 'Félicitations ! Votre compte citoyen a été validé par la municipalité. Vous pouvez maintenant soumettre des projets et participer aux votes.',
        date_creation: '2024-01-18T10:30:00Z',
        lue: false,
        actions: [
          {
            id: 'voir_projets',
            libelle: 'Voir les projets',
            type: 'primary',
            icone: 'bi bi-lightbulb'
          }
        ]
      },
      {
        id: 2,
        type: 'projet',
        priorite: 'normale',
        titre: 'Projet soumis avec succès',
        message: 'Votre projet "Rénovation du terrain de sport" a été soumis et est en attente de validation par la municipalité.',
        date_creation: '2024-01-17T15:45:00Z',
        lue: true,
        actions: []
      },
      {
        id: 3,
        type: 'vote',
        priorite: 'normale',
        titre: 'Nouveau projet disponible',
        message: 'Un nouveau projet "Centre de santé communautaire" est maintenant disponible pour les votes. Budget estimé: 25,000,000 FCFA.',
        date_creation: '2024-01-16T09:20:00Z',
        lue: false,
        projet_id: 15,
        actions: [
          {
            id: 'voir_projet',
            libelle: 'Voir le projet',
            type: 'outline-primary',
            icone: 'bi bi-eye'
          }
        ]
      },
      {
        id: 4,
        type: 'systeme',
        priorite: 'haute',
        titre: 'Simulation budgétaire mise à jour',
        message: 'Les résultats de la simulation budgétaire ont été recalculés suite aux nouveaux votes. Consultez les nouveaux résultats.',
        date_creation: '2024-01-15T14:10:00Z',
        lue: false,
        actions: [
          {
            id: 'voir_simulation',
            libelle: 'Voir la simulation',
            type: 'outline-secondary',
            icone: 'bi bi-calculator'
          }
        ]
      },
      {
        id: 5,
        type: 'projet',
        priorite: 'normale',
        titre: 'Projet validé',
        message: 'Votre projet "Éclairage LED rue principale" a été validé par la municipalité et est maintenant ouvert aux votes !',
        date_creation: '2024-01-14T11:30:00Z',
        lue: true,
        actions: []
      }
    ]
    
    notificationStore.ajouterNotification({
      type: 'warning',
      message: 'Connexion au serveur impossible. Données simulées affichées.'
    })
    
  } finally {
    loading.value = false
  }
}

function appliquerFiltre() {
  pageActuelle.value = 1 // Retour à la première page lors du filtrage
}

function changerPage(page) {
  if (page >= 1 && page <= totalPages.value && page !== '...') {
    pageActuelle.value = page
    // Scroll vers le haut de la liste
    document.querySelector('.notifications-list')?.scrollIntoView({ behavior: 'smooth' })
  }
}

async function marquerCommeLue(notificationId) {
  const notification = notifications.value.find(n => n.id === notificationId)
  if (notification && !notification.lue) {
    notification.lue = true
    
    try {
      // Appel API pour marquer comme lue
      const response = await notificationsAPI.marquerLue(notificationId)
      
      if (!response.success) {
        throw new Error(response.message || 'Erreur lors du marquage comme lue')
      }
      
    } catch (error) {
      console.error('Erreur lors du marquage comme lue:', error)
      notification.lue = false // Rollback en cas d'erreur
      notificationStore.ajouterNotification({
        type: 'error',
        message: 'Impossible de marquer la notification comme lue'
      })
    }
  }
}

async function marquerToutesLues() {
  const nonLues = notificationsNonLues.value
  if (nonLues.length === 0) return
  
  try {
    // Marquer toutes comme lues localement
    nonLues.forEach(n => n.lue = true)
    
    // Appel API pour marquer toutes comme lues
    const response = await notificationsAPI.marquerToutesLues()
    
    if (response.success) {
      notificationStore.ajouterNotification({
        type: 'success',
        message: `${nonLues.length} notification${nonLues.length > 1 ? 's' : ''} marquée${nonLues.length > 1 ? 's' : ''} comme lue${nonLues.length > 1 ? 's' : ''}`,
        titre: 'Notifications mises à jour'
      })
    } else {
      throw new Error(response.message || 'Erreur lors du marquage global')
    }
    
  } catch (error) {
    console.error('Erreur lors du marquage global:', error)
    // Rollback en cas d'erreur
    nonLues.forEach(n => n.lue = false)
    notificationStore.ajouterNotification({
      type: 'error',
      message: 'Impossible de marquer toutes les notifications comme lues'
    })
  }
}

function actualiserNotifications() {
  chargerNotifications()
}

function executerAction(action, notification) {
  switch (action.id) {
    case 'voir_projets':
      router.push('/')
      break
    case 'voir_simulation':
      router.push('/simulation')
      break
    case 'voir_projet':
      router.push(`/?projet=${notification.projet_id || ''}`)
      break
    default:
      console.log('Action non implémentée:', action.id)
  }
}

// Initialisation
onMounted(() => {
  chargerNotifications()
})
</script>

<style scoped>
.notifications-view {
  min-height: 100vh;
}

.main-content {
  padding: 2rem 0;
}

.sidebar-content {
  position: sticky;
  top: 160px;
}

.notification-item {
  background: white;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  padding: 1.5rem;
  margin-bottom: 1rem;
  cursor: pointer;
  transition: all 0.2s ease;
}

.notification-item:hover {
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  transform: translateY(-1px);
}

.notification-non-lue {
  border-left: 4px solid var(--color-municipal-primary);
  background: #f8fafc;
}

.notification-importante {
  border-left: 4px solid #dc3545;
}

.notification-icon {
  font-size: 1.2rem;
}

.notification-title {
  color: #1f2937;
  font-weight: 600;
}

.notification-message {
  color: #6b7280;
  line-height: 1.5;
}

.notification-actions {
  border-top: 1px solid #f3f4f6;
  padding-top: 1rem;
}

.type-item {
  padding: 0.5rem 0;
  border-bottom: 1px solid #f0f0f0;
}

.type-item:last-child {
  border-bottom: none;
}

.stat-value {
  font-size: 1.5rem;
  font-weight: 700;
  line-height: 1;
}

.stat-label {
  font-size: 0.8rem;
  color: #6b7280;
  margin-top: 0.25rem;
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
  
  .notification-item {
    padding: 1rem;
  }
  
  .page-header .row {
    text-align: center;
  }
  
  .page-header .col-md-4 {
    margin-top: 1rem;
  }
}
</style>
