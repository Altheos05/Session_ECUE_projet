import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from './stores/auth'

// Views
import Home from './views/Home.vue'

import NotFound from './views/NotFound.vue'
import Login from './views/Login.vue'
import Register from './views/Register.vue'

// Dashboards par rôle
import DemandeurDashboard from './views/dashboards/DemandeurDashboard.vue'
import InstructeurDashboard from './views/dashboards/InstructeurDashboard.vue'
import CommissionDashboard from './views/dashboards/CommissionDashboard.vue'
import AdminDashboard from './views/dashboards/AdminDashboard.vue'

const routes = [
  {
    path: '/',
    name: 'Home',
    component: Home
  },

  {
    path: '/login',
    name: 'Login',
    component: Login
  },
  {
    path: '/register',
    name: 'Register',
    component: Register
  },
  {
    path: '/dashboard/demandeur',
    name: 'DemandeurDashboard',
    component: DemandeurDashboard,
    meta: { requiresAuth: true, roles: ['demandeur'] }
  },
  {
    path: '/dashboard/instructeur',
    name: 'InstructeurDashboard',
    component: InstructeurDashboard,
    meta: { requiresAuth: true, roles: ['instructeur'] }
  },
  {
    path: '/dashboard/commission',
    name: 'CommissionDashboard',
    component: CommissionDashboard,
    meta: { requiresAuth: true, roles: ['commission'] }
  },
  {
    path: '/dashboard/admin',
    name: 'AdminDashboard',
    component: AdminDashboard,
    meta: { requiresAuth: true, roles: ['admin'] }
  },
  {
    path: '/:pathMatch(.*)*',
    name: 'NotFound',
    component: NotFound
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

// Navigation guards
router.beforeEach((to, from, next) => {
  const authStore = useAuthStore()
  
  // Initialiser l'authentification depuis le localStorage
  authStore.initAuth()
  
  // Si la page nécessite une authentification et l'utilisateur n'est pas connecté
  if (to.meta.requiresAuth && !authStore.loggedIn) {
    next('/login')
    return
  }
  
  // Si l'utilisateur est connecté mais n'a pas le bon rôle pour cette page
  if (to.meta.roles && authStore.loggedIn && !to.meta.roles.includes(authStore.userRole)) {
    // Rediriger vers le bon dashboard selon le rôle
    const userRole = authStore.userRole
    if (['demandeur', 'instructeur', 'commission', 'admin'].includes(userRole)) {
      next(`/dashboard/${userRole}`)
    } else {
      // Rôle inconnu, rediriger vers l'accueil
      next('/')
    }
    return
  }
  
  // Si l'utilisateur essaie d'accéder à login/register alors qu'il est déjà connecté
  if ((to.name === 'Login' || to.name === 'Register') && authStore.loggedIn) {
    const userRole = authStore.userRole
    if (['demandeur', 'instructeur', 'commission', 'admin'].includes(userRole)) {
      next(`/dashboard/${userRole}`)
    } else {
      next('/')
    }
    return
  }
  
  // Tout est OK, laisser passer
  next()
})

export default router
