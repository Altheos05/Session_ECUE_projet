<template>
  <aside class="sidebar" :class="{ active: isOpen }">
    <!-- Header de la sidebar -->
    <div class="sidebar-header">
      <div class="d-flex align-items-center">
        <i class="bi bi-bank2 fs-4 me-2 text-warning"></i>
        <div>
          <h5 class="mb-0 text-white">Budget Participatif</h5>
          <small class="text-white-50">Municipal</small>
        </div>
      </div>
      
      <!-- Bouton fermer (mobile) -->
      <button 
        class="btn btn-sm btn-outline-light d-md-none ms-auto"
        @click="$emit('close')"
      >
        <i class="bi bi-x-lg"></i>
      </button>
    </div>

    <!-- Informations utilisateur -->
    <div class="user-info p-3 border-bottom border-white-25">
      <div class="d-flex align-items-center">
        <div class="user-avatar me-2">
          <i class="bi bi-person-circle fs-3 text-white-75"></i>
        </div>
        <div class="flex-grow-1">
          <div class="text-white fw-medium">{{ authStore.userName }}</div>
          <small class="text-white-50">{{ getRoleDisplayName(authStore.userRole) }}</small>
          
          <!-- Statut du compte -->
          <div class="mt-1">
            <span 
              class="badge badge-sm"
              :class="getStatusBadgeClass(authStore.userStatus)"
            >
              {{ getStatusDisplayName(authStore.userStatus) }}
            </span>
          </div>
        </div>
      </div>
    </div>

    <!-- Navigation principale -->
    <nav class="sidebar-nav">
      <template v-for="item in navigationItems" :key="item.name">
        <!-- Séparateur -->
        <div v-if="item.separator" class="nav-separator">
          <small class="text-white-50 px-3">{{ item.separator }}</small>
        </div>
        
        <!-- Élément de navigation -->
        <router-link
          v-else
          :to="item.to"
          class="sidebar-nav-item"
          :class="{ 
            active: $route.path === item.to || $route.path.startsWith(item.to + '/'),
            disabled: item.disabled || !hasAccess(item.roles)
          }"
          @click="handleNavClick(item)"
        >
          <i :class="item.icon"></i>
          <span>{{ item.label }}</span>
          
          <!-- Badge de notification -->
          <span 
            v-if="item.badge" 
            class="badge bg-danger rounded-pill ms-auto"
          >
            {{ item.badge }}
          </span>
        </router-link>
      </template>
    </nav>

    <!-- Footer de la sidebar -->
    <div class="sidebar-footer mt-auto p-3 border-top border-white-25">
      <div class="d-grid gap-2">
        <router-link 
          to="/dashboard/profil" 
          class="btn btn-outline-light btn-sm"
        >
          <i class="bi bi-gear me-1"></i>
          Paramètres
        </router-link>
        
        <button 
          class="btn btn-outline-danger btn-sm"
          @click="handleLogout"
        >
          <i class="bi bi-box-arrow-right me-1"></i>
          Déconnexion
        </button>
      </div>
    </div>
  </aside>
</template>

<script setup>
import { computed } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

// Props
defineProps({
  isOpen: {
    type: Boolean,
    default: false
  }
})

// Émissions
defineEmits(['close', 'toggle'])

// Stores et router
const authStore = useAuthStore()
const router = useRouter()

// Navigation adaptée selon le rôle
const navigationItems = computed(() => {
  const baseItems = []
  
  // Dashboard principal
  baseItems.push({
    name: 'dashboard',
    label: 'Tableau de Bord',
    icon: 'bi bi-speedometer2',
    to: '/dashboard',
    roles: ['citoyen', 'municipalite', 'administrateur']
  })

  // Navigation spécifique au citoyen
  if (authStore.userRole === 'citoyen') {
    baseItems.push(
      { separator: 'Participation' },
      {
        name: 'projets',
        label: 'Projets Disponibles',
        icon: 'bi bi-collection',
        to: '/dashboard/projets',
        roles: ['citoyen']
      },
      {
        name: 'voter',
        label: 'Voter',
        icon: 'bi bi-check2-square',
        to: '/dashboard/voter',
        roles: ['citoyen'],
        disabled: !authStore.canVote
      },
      {
        name: 'soumettre',
        label: 'Soumettre un Projet',
        icon: 'bi bi-plus-circle',
        to: '/dashboard/soumettre-projet',
        roles: ['citoyen'],
        disabled: !authStore.canSubmitProject
      },
      {
        name: 'simulation',
        label: 'Voir la Simulation',
        icon: 'bi bi-graph-up',
        to: '/dashboard/simulation',
        roles: ['citoyen']
      }
    )
  }

  // Navigation spécifique à la municipalité
  if (authStore.userRole === 'municipalite') {
    baseItems.push(
      { separator: 'Gestion' },
      {
        name: 'validation-projets',
        label: 'Validation Projets',
        icon: 'bi bi-clipboard-check',
        to: '/dashboard/project-validation',
        roles: ['municipalite']
      },
      {
        name: 'validation-comptes',
        label: 'Validation Comptes',
        icon: 'bi bi-person-check',
        to: '/dashboard/validation-comptes',
        roles: ['municipalite']
      },
      {
        name: 'budget',
        label: 'Gestion Budget',
        icon: 'bi bi-cash-stack',
        to: '/dashboard/budget',
        roles: ['municipalite']
      },
      {
        path: 'municipalite',
        name: 'MunicipaliteDashboard',
        redirect: '/dashboard/municipality-dashboard'
      },
      {
        name: 'simulation',
        label: 'Simulation & Rapports',
        icon: 'bi bi-graph-up',
        to: '/dashboard/simulation',
        roles: ['municipalite']
      }
    )
  }

  // Navigation spécifique à l'administrateur
  if (authStore.userRole === 'administrateur') {
    baseItems.push(
      { separator: 'Administration' },
      {
        name: 'gestion-utilisateurs',
        label: 'Gestion Utilisateurs',
        icon: 'bi bi-people',
        to: '/dashboard/user-management',
        roles: ['administrateur']
      },
      {
        name: 'validation-projets',
        label: 'Validation Projets',
        icon: 'bi bi-clipboard-check',
        to: '/dashboard/project-validation',
        roles: ['administrateur']
      },
      {
        name: 'journal-activite',
        label: 'Journal d\'Activité',
        icon: 'bi bi-journal-text',
        to: '/dashboard/activity-log',
        roles: ['administrateur']
      },
      {
        name: 'moderation',
        label: 'Modération',
        icon: 'bi bi-shield-check',
        to: '/dashboard/moderation',
        roles: ['administrateur'],
        badge: 2 // Exemple: 2 contenus à modérer
      },
      {
        name: 'simulation',
        label: 'Simulation Globale',
        icon: 'bi bi-graph-up',
        to: '/dashboard/simulation',
        roles: ['administrateur']
      }
    )
  }

  // Sections communes
  baseItems.push(
    { separator: 'Personnel' },
    {
      name: 'notifications',
      label: 'Notifications',
      icon: 'bi bi-bell',
      to: '/dashboard/notifications',
      roles: ['citoyen', 'municipalite', 'administrateur'],
      badge: 3 // Exemple: 3 notifications non lues
    }
  )

  return baseItems
})

// Fonctions utilitaires
function hasAccess(roles) {
  return !roles || roles.includes(authStore.userRole)
}

function getRoleDisplayName(role) {
  const roleNames = {
    citoyen: 'Citoyen',
    municipalite: 'Agent Municipal',
    administrateur: 'Administrateur'
  }
  return roleNames[role] || 'Utilisateur'
}

function getStatusDisplayName(status) {
  const statusNames = {
    actif: 'Actif',
    en_attente: 'En attente',
    suspendu: 'Suspendu'
  }
  return statusNames[status] || 'Inconnu'
}

function getStatusBadgeClass(status) {
  const classes = {
    actif: 'bg-success',
    en_attente: 'bg-warning',
    suspendu: 'bg-danger'
  }
  return classes[status] || 'bg-secondary'
}

function handleNavClick(item) {
  if (item.disabled || !hasAccess(item.roles)) {
    return false
  }
  
  // Fermer la sidebar sur mobile après navigation
  if (window.innerWidth < 768) {
    setTimeout(() => {
      document.dispatchEvent(new CustomEvent('closeSidebar'))
    }, 100)
  }
}

function handleLogout() {
  if (confirm('Êtes-vous sûr de vouloir vous déconnecter ?')) {
    authStore.logout()
    router.push('/')
  }
}
</script>

<style scoped>
.sidebar {
  position: fixed;
  top: 0;
  left: 0;
  width: var(--sidebar-width);
  height: 100vh;
  background: linear-gradient(180deg, #1e40af 0%, #1e3a8a 100%);
  color: white;
  transform: translateX(-100%);
  transition: transform 0.3s ease;
  z-index: 1000;
  overflow-y: auto;
  display: flex;
  flex-direction: column;
}

.sidebar.active {
  transform: translateX(0);
}

.sidebar-header {
  padding: 1.5rem;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.user-info {
  background-color: rgba(255, 255, 255, 0.05);
}

.user-avatar {
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.sidebar-nav {
  flex: 1;
  padding: 1rem 0;
}

.nav-separator {
  padding: 1rem 0 0.5rem;
  margin-top: 1rem;
  border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.nav-separator:first-child {
  margin-top: 0;
  border-top: none;
}

.sidebar-nav-item {
  display: flex;
  align-items: center;
  padding: 0.75rem 1.5rem;
  color: rgba(255, 255, 255, 0.8);
  text-decoration: none;
  transition: all 0.2s ease;
  border-left: 3px solid transparent;
}

.sidebar-nav-item:hover:not(.disabled) {
  background-color: rgba(255, 255, 255, 0.1);
  color: white;
  text-decoration: none;
}

.sidebar-nav-item.active {
  background-color: rgba(255, 255, 255, 0.15);
  color: white;
  border-left-color: #60a5fa;
}

.sidebar-nav-item.disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.sidebar-nav-item i {
  margin-right: 0.75rem;
  width: 20px;
  text-align: center;
}

.sidebar-footer {
  border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.text-white-25 {
  color: rgba(255, 255, 255, 0.25) !important;
}

.text-white-50 {
  color: rgba(255, 255, 255, 0.5) !important;
}

.text-white-75 {
  color: rgba(255, 255, 255, 0.75) !important;
}

.border-white-25 {
  border-color: rgba(255, 255, 255, 0.25) !important;
}

@media (max-width: 767.98px) {
  .sidebar {
    width: 100%;
  }
}
</style>
