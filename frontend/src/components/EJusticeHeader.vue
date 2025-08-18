<template>
  <header class="ejustice-header" role="banner">
    <div class="ejustice-header-content">
      <!-- Logo officiel Côte d'Ivoire -->
      <router-link to="/" class="ejustice-logo" aria-label="Budget Participatif Municipal - Accueil">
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
      </router-link>

      <!-- Navigation officielle E-justice -->
      <nav class="ejustice-nav" role="navigation" aria-label="Navigation principale">
        <ul class="ejustice-nav-list">
          <!-- Authenticated Navigation -->
          <template v-if="authStore.isAuthenticated">
            <li class="ejustice-nav-item">
              <router-link 
                :to="getDashboardRoute()" 
                class="ejustice-nav-link"
                :class="{ active: $route.path.includes('dashboard') }"
              >
                Tableau de bord
              </router-link>
            </li>
            
            <li class="ejustice-nav-item">
              <router-link 
                to="/home" 
                class="ejustice-nav-link"
                :class="{ active: $route.path === '/home' }"
              >
                Projets
              </router-link>
            </li>

            <!-- Role-specific navigation -->
            <li v-if="authStore.userRole === 'citoyen'" class="ejustice-nav-item">
              <router-link 
                to="/dashboard/soumettre-projet" 
                class="ejustice-nav-link"
                :class="{ active: $route.path.includes('soumettre-projet') }"
              >
                Soumettre
              </router-link>
            </li>

            <li class="ejustice-nav-item">
              <router-link 
                to="/simulation" 
                class="ejustice-nav-link"
                :class="{ active: $route.path === '/simulation' }"
              >
                Simulation
              </router-link>
            </li>
          </template>

          <!-- Guest Navigation -->
          <template v-else>
            <li class="ejustice-nav-item">
              <a href="#features" class="ejustice-nav-link">Fonctionnalités</a>
            </li>
            <li class="ejustice-nav-item">
              <a href="#about" class="ejustice-nav-link">À propos</a>
            </li>
            <li class="ejustice-nav-item">
              <a href="#contact" class="ejustice-nav-link">Contact</a>
            </li>
          </template>
        </ul>
      </nav>

      <!-- Actions utilisateur -->
      <div class="ejustice-user-actions">
        <template v-if="authStore.isAuthenticated">
          <!-- Menu utilisateur -->
          <div class="dropdown">
            <button 
              class="ejustice-btn ejustice-btn-secondary dropdown-toggle" 
              type="button" 
              id="userDropdown" 
              data-bs-toggle="dropdown" 
              aria-expanded="false"
              :aria-label="`Menu utilisateur - ${authStore.userName}`"
            >
              <i class="bi bi-person-circle" aria-hidden="true"></i>
              <span class="d-none d-md-inline">{{ authStore.userName }}</span>
              <span v-if="unreadCount > 0" class="notification-badge">{{ unreadCount }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
              <li>
                <router-link to="/dashboard/profil" class="dropdown-item">
                  <i class="bi bi-person me-2" aria-hidden="true"></i>
                  Mon Profil
                </router-link>
              </li>
              <li>
                <router-link to="/dashboard/notifications" class="dropdown-item">
                  <i class="bi bi-bell me-2" aria-hidden="true"></i>
                  Notifications
                  <span v-if="unreadCount > 0" class="ejustice-badge ms-2">
                    {{ unreadCount }}
                  </span>
                </router-link>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <button @click="logout" class="dropdown-item text-danger">
                  <i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i>
                  Déconnexion
                </button>
              </li>
            </ul>
          </div>
        </template>

        <!-- Actions visiteur -->
        <template v-else>
          <router-link to="/auth" class="ejustice-btn ejustice-btn-secondary">
            <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
            Connexion
          </router-link>
          <router-link to="/auth?mode=inscription" class="ejustice-btn ejustice-btn-primary">
            <i class="bi bi-person-plus" aria-hidden="true"></i>
            Inscription
          </router-link>
        </template>
      </div>
    </div>

    <!-- CSRF Token for forms -->
    <input type="hidden" name="_token" :value="csrfToken" class="ej-csrf-token">
  </header>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = useRouter()
const authStore = useAuthStore()

// Reactive data
const unreadCount = ref(0)
const csrfToken = ref('')

// Computed properties
const getDashboardRoute = () => {
  const roleRoutes = {
    citoyen: '/citizen',
    municipalite: '/municipality',
    administrateur: '/admin'
  }
  return roleRoutes[authStore.userRole] || '/citizen'
}

// Methods
const logout = async () => {
  try {
    await authStore.logout()
    router.push('/')
  } catch (error) {
    console.error('Erreur lors de la déconnexion:', error)
  }
}

const generateCSRFToken = () => {
  return Math.random().toString(36).substring(2, 15) + 
         Math.random().toString(36).substring(2, 15)
}

const fetchUnreadNotifications = async () => {
  if (!authStore.isAuthenticated) return
  
  try {
    const response = await fetch('/api/notifications.php?action=non_lues', {
      headers: {
        'Authorization': `Bearer ${authStore.token}`,
        'X-CSRF-Token': csrfToken.value
      }
    })
    
    if (response.ok) {
      const data = await response.json()
      unreadCount.value = data.count || 0
    }
  } catch (error) {
    console.error('Erreur lors de la récupération des notifications:', error)
  }
}

// Lifecycle
onMounted(() => {
  csrfToken.value = generateCSRFToken()
  fetchUnreadNotifications()
  
  // Refresh notifications every 30 seconds
  if (authStore.isAuthenticated) {
    setInterval(fetchUnreadNotifications, 30000)
  }
})
</script>

<style scoped>
/* Import du système de design E-justice */
@import '@/assets/css/ejustice-design-system.css';

.ejustice-user-actions {
  display: flex;
  align-items: center;
  gap: var(--ejustice-spacing-md);
}

.notification-badge {
  position: absolute;
  top: -8px;
  right: -8px;
  background: var(--ejustice-danger);
  color: var(--ejustice-white);
  border-radius: 50%;
  width: 20px;
  height: 20px;
  font-size: 0.75rem;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 600;
}

.ejustice-badge {
  background: var(--ejustice-orange);
  color: var(--ejustice-white);
  padding: 0.25rem 0.5rem;
  border-radius: var(--ejustice-radius-sm);
  font-size: 0.75rem;
  font-weight: 600;
}

.dropdown-menu {
  border: 1px solid var(--ejustice-border);
  box-shadow: var(--ejustice-shadow-lg);
  border-radius: var(--ejustice-radius-md);
  padding: var(--ejustice-spacing-sm) 0;
  min-width: 200px;
  background: var(--ejustice-white);
}

.dropdown-item {
  padding: var(--ejustice-spacing-sm) var(--ejustice-spacing-md);
  font-size: var(--ejustice-font-size-sm);
  color: var(--ejustice-dark);
  transition: var(--ejustice-transition);
  text-decoration: none;
  display: block;
}

.dropdown-item:hover {
  background-color: rgba(247, 127, 0, 0.1);
  color: var(--ejustice-orange);
}

.dropdown-item.text-danger:hover {
  background-color: rgba(220, 53, 69, 0.1);
  color: var(--ejustice-danger);
}

.dropdown-divider {
  margin: var(--ejustice-spacing-sm) 0;
  border-color: var(--ejustice-border);
}

/* Responsive design */
@media (max-width: 768px) {
  .ejustice-nav {
    display: none;
  }
  
  .ejustice-user-actions .ejustice-btn span {
    display: none;
  }
  
  .ejustice-header-content {
    flex-direction: column;
    gap: var(--ejustice-spacing-md);
    text-align: center;
  }
  
  .ejustice-branding h1 {
    font-size: var(--ejustice-font-size-base);
  }
  
  .ejustice-branding .platform-name {
    font-size: var(--ejustice-font-size-sm);
  }
}

@media (max-width: 480px) {
  .ejustice-user-actions {
    flex-direction: column;
    gap: var(--ejustice-spacing-sm);
  }
  
  .ejustice-btn {
    width: 100%;
    justify-content: center;
  }
}
</style>
