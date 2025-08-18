import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

// Vues Publiques
import HomeView from '../views/HomeView.vue'
import ProjectsView from '../views/ProjectsView.vue'
import SubmitView from '../views/SubmitView.vue'
import ContactView from '../views/ContactView.vue'
import AuthPage from '../views/AuthPage.vue'
import NotFoundView from '../views/NotFoundView.vue'
import RestrictedAccessView from '../views/RestrictedAccessView.vue'
import ProfileView from '../views/ProfileView.vue'
import NotificationsView from '../views/NotificationsView.vue'

// Vues de Dashboard (Exemples)
import DashboardLayout from '@/layouts/DashboardLayout.vue'
import CitizenDashboardView from '../views/CitizenDashboardView.vue'
import MunicipalityDashboardView from '../views/MunicipalityDashboardView.vue'
import AdminDashboardView from '../views/AdminDashboardView.vue'
import ProjectListView from '../views/ProjectListView.vue'
import ProjectDetailView from '../views/ProjectDetailView.vue'

const routes = [
  // --- Routes Publiques ---
  { path: '/', name: 'home', component: HomeView, meta: { title: 'Accueil' } },
  { path: '/projets', name: 'projects', component: ProjectsView, meta: { title: 'Projets' } },
  { path: '/proposer', name: 'submit', component: SubmitView, meta: { title: 'Proposer un projet', requiresAuth: true, allowedRoles: ['citoyen'] } },
  { path: '/contact', name: 'contact', component: ContactView, meta: { title: 'Contact' } },
  { path: '/auth', name: 'auth', component: AuthPage, meta: { title: 'Connexion', guestOnly: true } },
  
  // --- Routes Protégées ---
  { 
    path: '/dashboard', 
    name: 'dashboard', 
    component: () => import('@/layouts/DashboardLayout.vue'), // Un layout pour les pages connectées
    meta: { requiresAuth: true },
    children: [
      { path: 'citoyen', name: 'citizen-dashboard', component: CitizenDashboardView, meta: { allowedRoles: ['citoyen'] } },
      { path: 'municipalite', name: 'municipality-dashboard', component: MunicipalityDashboardView, meta: { allowedRoles: ['municipalite'] } },
      { path: 'admin', name: 'admin-dashboard', component: AdminDashboardView, meta: { allowedRoles: ['administrateur'] } },
      { path: 'projets/validation', name: 'project-list', component: ProjectListView, meta: { allowedRoles: ['municipalite', 'administrateur'] } },
      { path: 'projet/:id', name: 'project-detail', component: ProjectDetailView, meta: { allowedRoles: ['municipalite', 'administrateur'] } },
      { path: 'profil', name: 'profile', component: ProfileView, meta: { title: 'Mon Profil' } },
      { path: 'notifications', name: 'notifications', component: NotificationsView, meta: { title: 'Notifications' } },
    ]
  },

  // --- Page d'accès restreint ---
  { 
    path: '/en-attente', 
    name: 'restricted-access', 
    component: RestrictedAccessView, 
    meta: { requiresAuth: true, title: 'Compte en attente' }
  },

  // --- Page 404 ---
  { path: '/:pathMatch(.*)*', name: 'NotFound', component: NotFoundView, meta: { title: 'Page non trouvée' } }
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

// Garde de navigation globale
router.beforeEach((to, from, next) => {
  const authStore = useAuthStore()

  // Mettre à jour le titre de la page
  document.title = to.meta.title ? `${to.meta.title} - Budget Participatif Cocody` : 'Budget Participatif Cocody';

  const isAuthenticated = authStore.isAuthenticated;
  const userRole = authStore.userRole;
  const userStatus = authStore.userStatus;

  // Si la route est réservée aux invités (comme la page de connexion) et que l'utilisateur est connecté
  if (to.meta.guestOnly && isAuthenticated) {
    return next({ name: 'home' }); // Rediriger vers l'accueil
  }

  // Si la route nécessite une authentification
  if (to.meta.requiresAuth) {
    if (!isAuthenticated) {
      // Si non connecté, rediriger vers la page d'authentification
      return next({ name: 'auth' });
    }

    // Si le compte est en attente, rediriger vers la page restreinte
    if (userStatus === 'en_attente' && to.name !== 'restricted-access') {
      return next({ name: 'restricted-access' });
    }

    // Si le compte est validé mais essaie d'accéder à la page restreinte
    if (userStatus === 'valide' && to.name === 'restricted-access') {
      return next({ name: 'home' });
    }

    // Vérifier les rôles autorisés
    if (to.meta.allowedRoles && !to.meta.allowedRoles.includes(userRole)) {
      // Si le rôle n'est pas autorisé, rediriger vers la page 404 ou une page d'accès non autorisé
      return next({ name: 'NotFound' });
    }
  }

  // Si aucune condition n'est remplie, autoriser la navigation
  next();
});

export default router
