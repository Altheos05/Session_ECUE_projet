import { defineStore } from 'pinia'
import authService from '@/services/auth'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    isAuthenticated: false,
    loading: false,
    error: null
  }),

  getters: {
    // Vérifier si l'utilisateur est connecté
    loggedIn: (state) => state.isAuthenticated && state.user !== null,
    
    // Récupérer le rôle de l'utilisateur
    userRole: (state) => state.user?.role || 'user',
    
    // Vérifier si l'utilisateur est admin
    isAdmin: (state) => state.user?.role === 'admin',
    
    // Vérifier si l'utilisateur est instructeur
    isInstructeur: (state) => state.user?.role === 'instructeur',
    
    // Vérifier si l'utilisateur est demandeur
    isDemandeur: (state) => state.user?.role === 'demandeur',
    
    // Récupérer le nom complet de l'utilisateur
    fullName: (state) => {
      if (!state.user) return ''
      return `${state.user.prenom} ${state.user.nom_famille}`
    }
  },

  actions: {
    // Initialiser l'état d'authentification depuis le localStorage
    initAuth() {
      const token = localStorage.getItem('subventionsci_token')
      const userString = localStorage.getItem('subventionsci_user')
      
      try {
        if (token && userString) {
          const user = JSON.parse(userString)
          this.isAuthenticated = true
          this.user = user
        }
      } catch (error) {
        console.error("Erreur lors de l'initialisation de l'utilisateur:", error)
        // Nettoyer les données corrompues du localStorage
        localStorage.removeItem('subventionsci_token')
        localStorage.removeItem('subventionsci_user')
        localStorage.removeItem('subventionsci_refresh_token')
        this.isAuthenticated = false
        this.user = null
      }
    },

    // Connexion
    async login(credentials) {
      this.loading = true
      this.error = null
      
      try {
        const response = await authService.login(credentials.email, credentials.mot_de_passe)
        
        if (response.success) {
          const { user, access_token, refresh_token } = response;
          this.user = user;
          this.isAuthenticated = true;
          this.error = null;

          // Sauvegarder les informations dans le localStorage
          // Ces lignes sont maintenant gérées par authService.login
          // localStorage.setItem('subventionsci_token', access_token);
          // localStorage.setItem('subventionsci_refresh_token', refresh_token);
          // localStorage.setItem('subventionsci_user', JSON.stringify(user));

          return { success: true, user };
        } else {
          this.error = response.error || 'Erreur de connexion';
          return { success: false, error: this.error };
        }
      } catch (error) {
        this.error = error.message || 'Erreur de connexion'
        return { success: false, error: this.error }
      } finally {
        this.loading = false
      }
    },

    // Inscription
    async register(userData) {
      this.loading = true
      this.error = null
      
      try {
        const response = await authService.register(userData)
        
        if (response.success) {
          const { user, access_token, refresh_token } = response;
          this.user = user;
          this.isAuthenticated = true;
          this.error = null;

          // Sauvegarder les informations dans le localStorage
          // Ces lignes sont maintenant gérées par authService.register
          // localStorage.setItem('subventionsci_token', access_token);
          // localStorage.setItem('subventionsci_refresh_token', refresh_token);
          // localStorage.setItem('subventionsci_user', JSON.stringify(user));

          return { success: true, user };
        } else {
          this.error = response.error || 'Erreur d\'inscription';
          return { success: false, error: this.error };
        }
      } catch (error) {
        this.error = error.message || 'Erreur d\'inscription'
        return { success: false, error: this.error }
      } finally {
        this.loading = false
      }
    },

    // Déconnexion
    async logout() {
      try {
        await authService.logout()
      } catch (error) {
        console.error('Erreur lors de la déconnexion:', error)
      } finally {
        this.user = null;
        this.isAuthenticated = false;
        this.error = null;

        // Nettoyer le localStorage
        // Ces lignes sont maintenant gérées par authService.logout
        // localStorage.removeItem('subventionsci_token');
        // localStorage.removeItem('subventionsci_refresh_token');
        // localStorage.removeItem('subventionsci_user');

        // Nettoyer l'en-tête d'authentification du service API
        // apiService.clearAuth(); // Cette ligne n'est plus nécessaire ici
      }
    },

    // Récupérer les informations de l'utilisateur actuel
    async fetchCurrentUser() {
      console.log('fetchCurrentUser called')
      if (!authService.isAuthenticated()) {
        console.log('No token found, user not authenticated')
        return false
      }

      try {
        console.log('Fetching current user from API...')
        const response = await authService.getCurrentUser()
        console.log('getCurrentUser response:', response)
        
        // getCurrentUser retourne maintenant directement l'objet user
        if (response && response.id) { // Vérifier si l'utilisateur est bien retourné
          console.log('User data received, updating store')
          this.user = response
          this.isAuthenticated = true
          // Mettre à jour le localStorage avec les données utilisateur fraîches
          localStorage.setItem('subventionsci_user', JSON.stringify(response))
          return true
        } else {
          console.log('Invalid user data received:', response)
          this.logout()
          return false
        }
      } catch (error) {
        console.error('Erreur lors de la récupération de l\'utilisateur:', error)
        // Ne pas déconnecter systématiquement en cas d'erreur réseau
        // this.logout()
        return false
      }
    },

    // Rafraîchir le token
    async refreshToken() {
      try {
        const refreshToken = localStorage.getItem('subventionsci_refresh_token')
        if (!refreshToken) {
          throw new Error('Aucun refresh token disponible')
        }

        const response = await authService.refreshToken() // authService gère maintenant le refresh token
        
        if (response.success) {
          // localStorage.setItem('subventionsci_token', response.data.access_token) // Géré par authService
          return true
        } else {
          throw new Error('Échec du rafraîchissement du token')
        }
      } catch (error) {
        console.error('Erreur lors du rafraîchissement du token:', error)
        this.logout()
        return false
      }
    },

    // Effacer les erreurs
    clearError() {
      this.error = null
    },

    // Vérifier les permissions
    hasPermission(permission) {
      if (!this.user) return false
      
      const userPermissions = this.user.permissions || []
      return userPermissions.includes(permission)
    },

    // Vérifier si l'utilisateur peut accéder à une ressource
    canAccess(resource, action = 'read') {
      if (!this.user) return false
      
      // Admins ont accès à tout
      if (this.isAdmin) return true
      
      // Instructeurs peuvent lire et modifier les demandes
      if (this.isInstructeur && resource === 'demandes') {
        return ['read', 'update', 'evaluate'].includes(action)
      }
      
      // Demandeurs peuvent gérer leurs propres demandes
      if (this.isDemandeur && resource === 'demandes') {
        return ['read', 'create', 'update'].includes(action)
      }
      
      return false
    }
  }
})
