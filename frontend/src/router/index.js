import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

// Import des vues
import LandingPage from '@/views/MunicipalLandingPage.vue'
import AuthPage from '@/views/AuthPage.vue'
import LoginView from '@/views/LoginView.vue'
import RegisterView from '@/views/RegisterView.vue'
import DashboardLayout from '@/layouts/DashboardLayout.vue'

// Dashboards par rôle
import CitizenDashboardView from '@/views/CitizenDashboardView.vue'
import MunicipalityDashboardView from '@/views/MunicipalityDashboardView.vue'
import AdminDashboardView from '@/views/AdminDashboardView.vue'

// Pages spécifiques
import HomeView from '@/views/HomeView.vue'
import SubmitView from '@/views/SubmitView.vue'
import SimulationView from '@/views/SimulationView.vue'
import NotificationsView from '@/views/NotificationsView.vue'
import ProfileView from '@/views/ProfileView.vue'

// Nouvelles vues de gestion
import UserManagementView from '@/views/UserManagementView.vue'
import ActivityLogView from '@/views/ActivityLogView.vue'
import ProjectValidationView from '@/views/ProjectValidationView.vue'

const routes = [
  // Landing page (navbar classique)
  {
    path: '/',
    name: 'Landing',
    component: LandingPage,
    meta: {
      title: 'Budget Participatif Municipal',
      requiresAuth: false,
      layout: 'landing'
    }
  },

  // Page d'authentification unifiée
  {
    path: '/auth',
    name: 'Auth',
    component: AuthPage,
    meta: {
      title: 'Authentification',
      requiresAuth: false,
      layout: 'auth'
    }
  },

  // Interface restreinte pour comptes en attente
  {
    path: '/restricted',
    name: 'RestrictedAccess',
    component: () => import('@/views/RestrictedAccessView.vue'),
    meta: {
      title: 'Compte en attente de validation',
      requiresAuth: true,
      allowedStatuses: ['en_attente']
    }
  },

  // Page de connexion (legacy - redirige vers /auth)
  {
    path: '/login',
    name: 'Login',
    redirect: '/auth',
    meta: {
      title: 'Connexion',
      requiresAuth: false
    }
  },

  // Page d'inscription (legacy - redirige vers /auth)
  {
    path: '/register',
    name: 'Register',
    redirect: to => {
      return { path: '/auth', query: { mode: 'inscription' } }
    },
    meta: {
      title: 'Inscription',
      requiresAuth: false
    }
  },

  // Dashboards avec sidebar (layout différent)
  {
    path: '/dashboard',
    component: DashboardLayout,
    meta: { requiresAuth: true },
    children: [
      // Redirection automatique vers le dashboard approprié
      {
        path: '',
        name: 'Dashboard',
        redirect: to => {
          const authStore = useAuthStore()
          const role = authStore.userRole
          
          switch (role) {
            case 'citoyen':
              return '/dashboard/citoyen'
            case 'municipalite':
              return '/dashboard/municipality-dashboard'
            case 'administrateur':
              return '/dashboard/administrateur'
            default:
              return '/dashboard/citoyen'
          }
        }
      },

      // Dashboard Citoyen
      {
        path: 'citoyen',
        name: 'CitoyenDashboard',
        component: CitizenDashboardView,
        meta: {
          title: 'Espace Citoyen',
          role: 'citoyen'
        }
      },

      // Dashboard Municipalité
      {
        path: 'municipalite',
        name: 'MunicipaliteDashboard',
        component: MunicipalityDashboardView,
        meta: {
          title: 'Espace Municipalité',
          role: 'municipalite'
        }
      },

      // Dashboard Administrateur
      {
        path: 'administrateur',
        name: 'AdministrateurDashboard',
        component: AdminDashboardView,
        meta: {
          title: 'Espace Administrateur',
          role: 'administrateur'
        }
      },

      // Pages communes (avec contrôle d'accès)
      {
        path: 'home',
        name: 'Home',
        component: HomeView,
        meta: {
          title: 'Accueil - Projets',
          roles: ['citoyen', 'municipalite', 'administrateur']
        }
      },

      {
        path: 'soumettre-projet',
        name: 'SubmitProjet',
        component: SubmitView,
        meta: {
          title: 'Soumettre un Projet',
          roles: ['citoyen']
        }
      },

      {
        path: 'simulation',
        name: 'SimulationPage',
        component: SimulationView,
        meta: {
          title: 'Simulation Budgétaire',
          roles: ['citoyen', 'municipalite', 'administrateur']
        }
      },

      {
        path: 'notifications',
        name: 'Notifications',
        component: NotificationsView,
        meta: {
          title: 'Centre de Notifications',
          roles: ['citoyen', 'municipalite', 'administrateur']
        }
      },

      {
        path: 'profil',
        name: 'Profile',
        component: ProfileView,
        meta: {
          title: 'Mon Profil',
          roles: ['citoyen', 'municipalite', 'administrateur']
        }
      },

      // Routes de gestion pour administrateur
      {
        path: 'user-management',
        name: 'UserManagement',
        component: UserManagementView,
        meta: {
          title: 'Gestion des Utilisateurs',
          roles: ['administrateur']
        }
      },

      {
        path: 'activity-log',
        name: 'ActivityLog',
        component: ActivityLogView,
        meta: {
          title: 'Journal d\'Activité',
          roles: ['administrateur']
        }
      },

      {
        path: 'project-validation',
        name: 'ProjectValidation',
        component: ProjectValidationView,
        meta: {
          title: 'Validation des Projets',
          roles: ['municipalite', 'administrateur']
        }
      },

      // Dashboard municipalité (vue complète)
      {
        path: 'municipality-dashboard',
        name: 'MunicipalityDashboard',
        component: MunicipalityDashboardView,
        meta: {
          title: 'Dashboard Municipalité',
          roles: ['municipalite']
        }
      },

      // Routes communes
      {
        path: 'notifications',
        name: 'NotificationsCenter',
        component: NotificationsView,
        meta: {
          title: 'Centre de Notifications',
          roles: ['citoyen', 'municipalite', 'administrateur']
        }
      },

      {
        path: 'profil',
        name: 'ProfileView',
        component: ProfileView,
        meta: {
          title: 'Mon Profil',
          roles: ['citoyen', 'municipalite', 'administrateur']
        }
      }
    ]
  },

  // Routes directes pour les nouvelles vues
  {
    path: '/home',
    name: 'EnhancedHome',
    component: () => import('../views/EnhancedHomeView.vue'),
    meta: { requiresAuth: true, roles: ['citoyen'] }
  },
  {
    path: '/design-showcase',
    name: 'DesignShowcase',
    component: () => import('@/components/DesignShowcase.vue'),
    meta: {
      title: 'Design Showcase - Cadres et Images',
      requiresAuth: false
    }
  },
  {
    path: '/submit',
    name: 'Submit',
    component: () => import('../views/EnhancedSubmitView.vue'),
    meta: { requiresAuth: true, roles: ['citoyen'] }
  },
  {
    path: '/simulation',
    name: 'VoteSimulation',
    component: () => import('../views/VoteSimulationView.vue'),
    meta: { requiresAuth: true, roles: ['citoyen'] }
  },
  {
    path: '/admin',
    name: 'AdminDashboard',
    component: () => import('@/views/AdminDashboardView.vue'),
    meta: { 
      requiresAuth: true,
      allowedRoles: ['administrateur']
    }
  },
  {
    path: '/citizen',
    name: 'CitizenDashboard',
    component: () => import('@/views/CitizenDashboardView.vue'),
    meta: { 
      requiresAuth: true,
      allowedRoles: ['citoyen']
    }
  },
  {
    path: '/:pathMatch(.*)*',
    name: 'NotFound',
    component: () => import('@/views/NotFoundView.vue'),
    meta: {
      title: 'Page non trouvée'
    }
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior(to, from, savedPosition) {
    if (savedPosition) {
      return savedPosition
    } else {
      return { top: 0 }
    }
  }
})

// Guards de navigation
router.beforeEach(async (to, from, next) => {
  const authStore = useAuthStore()
  
  // Restaurer la session si elle existe
  if (!authStore.isAuthenticated && localStorage.getItem('user')) {
    await authStore.restoreSession()
  }

  // Mettre à jour le titre de la page
  document.title = to.meta.title ? `${to.meta.title} - Budget Participatif Municipal` : 'Budget Participatif Municipal'
  
  // Vérifier l'authentification
  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    console.log('Authentification requise - redirection vers auth')
    next('/auth')
    return
  }

  // Gestion des comptes en attente de validation
  if (authStore.isAuthenticated && authStore.user.statut === 'en_attente') {
    if (to.name !== 'RestrictedAccess') {
      next('/restricted')
      return
    }
  }

  // Empêcher l'accès à la page restreinte pour les comptes validés
  if (to.name === 'RestrictedAccess' && authStore.isAuthenticated && authStore.user.statut !== 'en_attente') {
    const dashboardRoutes = {
      citoyen: '/citizen',
      municipalite: '/municipality',
      administrateur: '/admin'
    }
    next(dashboardRoutes[authStore.user.role] || '/')
    return
  }

  // Vérifier les rôles autorisés
  if (to.meta.allowedRoles && authStore.isAuthenticated) {
    if (!to.meta.allowedRoles.includes(authStore.user.role)) {
      // Rediriger vers le dashboard approprié selon le rôle
      const dashboardRoutes = {
        citoyen: '/citizen',
        municipalite: '/municipality', 
        administrateur: '/admin'
      }
      next(dashboardRoutes[authStore.user.role] || '/')
      return
    }
  }

  // Rediriger les utilisateurs authentifiés depuis les pages d'auth
  if ((to.name === 'Auth' || to.name === 'Login' || to.name === 'Register') && authStore.isAuthenticated) {
    // Vérifier le statut avant de rediriger
    if (authStore.user.statut === 'en_attente') {
      next('/restricted')
      return
    }
    
    const dashboardRoutes = {
      citoyen: '/citizen',
      municipalite: '/municipality',
      administrateur: '/admin'
    }
    next(dashboardRoutes[authStore.user.role] || '/')
    return
  }

  // Vérifier les permissions de rôle spécifique
  if (to.meta.role && authStore.userRole !== to.meta.role) {
    console.warn(`Accès refusé - Rôle requis: ${to.meta.role}, Rôle actuel: ${authStore.userRole}`)
    next('/dashboard') // Rediriger vers le dashboard approprié
    return
  }

  // Vérifier les permissions de rôles multiples
  if (to.meta.roles && !to.meta.roles.includes(authStore.userRole)) {
    console.warn(`Accès refusé - Rôles autorisés: ${to.meta.roles.join(', ')}, Rôle actuel: ${authStore.userRole}`)
    next('/dashboard')
    return
  }
  
  // Vérifier le statut du compte
  if (authStore.isAuthenticated && authStore.isAccountPending && to.path !== '/dashboard/notifications') {
    // Utilisateur en attente de validation - accès limité
    console.log('Compte en attente de validation - accès limité aux notifications')
    next('/dashboard/notifications')
    return
  }
  
  if (authStore.isAuthenticated && authStore.isAccountSuspended && to.path !== '/dashboard/notifications') {
    // Utilisateur suspendu - accès limité aux notifications
    console.log('Compte suspendu - accès limité aux notifications')
    next('/dashboard/notifications')
    return
  }
  
  next()
})

// Guard après navigation
router.afterEach((to, from) => {
  // Analytics ou logging si nécessaire
  console.log(`Navigation: ${from.path} -> ${to.path}`)
})

export default router
