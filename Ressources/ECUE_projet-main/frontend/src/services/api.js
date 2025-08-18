import axios from 'axios'

// Configuration de l'instance Axios
const getBaseURL = () => {
  // En production, utiliser l'URL de l'API Railway
  if (import.meta.env.PROD) {
    return import.meta.env.VITE_API_URL || 'https://your-railway-app.railway.app/api'
  }
  // En développement, utiliser l'URL du serveur PHP local
  return import.meta.env.VITE_API_URL || 'http://localhost:8000';
}

const api = axios.create({
  baseURL: getBaseURL(),
  withCredentials: true, // Important pour la gestion des sessions/cookies
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  }
})

export default api;

// Intercepteur pour ajouter le token d'authentification
api.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('subventionsci_token')
    if (token) {
      config.headers.Authorization = `Bearer ${token}`
    }
    return config
  },
  (error) => {
    return Promise.reject(error)
  }
)

// Intercepteur pour gérer les erreurs d'authentification
api.interceptors.response.use(
  (response) => response,
  async (error) => {
    const originalRequest = error.config

    // Si l'erreur est 401 et qu'on n'a pas déjà tenté de rafraîchir le token
    // Exclure les routes d'authentification
    const authRoutes = ['/auth/login', '/auth/register', '/auth/refresh'];
    const isAuthRoute = authRoutes.some(route => originalRequest.url.includes(route));
    
    if (error.response?.status === 401 && !originalRequest._retry && !isAuthRoute) {
      originalRequest._retry = true

      const refreshToken = localStorage.getItem('subventionsci_refresh_token');

      if (!refreshToken) {
        // Pas de refresh token, on déconnecte
        localStorage.removeItem('subventionsci_token');
        localStorage.removeItem('subventionsci_refresh_token');
        localStorage.removeItem('subventionsci_user');
        // Ne rediriger que si on n'est pas déjà sur la page de login
        if (!window.location.pathname.includes('/login')) {
          window.location.href = '/login';
        }
        return Promise.reject(new Error('No refresh token available.'));
      }

      try {
        const response = await axios.post(`${getBaseURL()}/auth/refresh`, {
          refresh_token: refreshToken
        });

        if (response.data.success) {
          const { access_token, refresh_token: newRefreshToken, user } = response.data;
          localStorage.setItem('subventionsci_token', access_token);
          localStorage.setItem('subventionsci_refresh_token', newRefreshToken);
          localStorage.setItem('subventionsci_user', JSON.stringify(user));

          originalRequest.headers.Authorization = `Bearer ${access_token}`;
          return api(originalRequest);
        } else {
          // Le refresh token est probablement invalide
          throw new Error('Refresh token failed');
        }
      } catch (refreshError) {
        localStorage.removeItem('subventionsci_token');
        localStorage.removeItem('subventionsci_refresh_token');
        localStorage.removeItem('subventionsci_user');
        // Ne rediriger que si on n'est pas déjà sur la page de login
        if (!window.location.pathname.includes('/login')) {
          window.location.href = '/login';
        }
        return Promise.reject(refreshError);
      }
    }

    return Promise.reject(error)
  }
)

// Service d'API
export const apiService = {
  
  // Authentification
  async login(credentials) {
    const response = await api.post('/auth/login', credentials)
    if (response.data.success && response.data.data) {
      const { token, refresh_token, user } = response.data.data
      localStorage.setItem('subventionsci_token', token)
      localStorage.setItem('subventionsci_refresh_token', refresh_token)
      localStorage.setItem('subventionsci_user', JSON.stringify(user))
    }
    return response.data
  },

  async logout() {
    try {
      await api.post('/auth/logout')
    } catch (error) {
      console.error('Logout error:', error)
    }
    this.clearAuth()
  },

  async register(userData) {
    const response = await api.post('/auth/register', userData)
    return response.data
  },

  // Gestion des organismes
  async getOrganismes(params = {}) {
    const response = await api.get('/organismes', { params })
    return response.data.data || []
  },

  async createOrganisme(data) {
    const response = await api.post('/organismes', data)
    return response.data
  },

  async getOrganisme(id) {
    const response = await api.get(`/organismes/${id}`)
    return response.data
  },

  async updateOrganisme(id, data) {
    const response = await api.put(`/organismes/${id}`, data)
    return response.data
  },

  async deleteOrganisme(id) {
    const response = await api.delete(`/organismes/${id}`)
    return response.data
  },

  // Gestion des demandes
  async createDemande(data) {
    const response = await api.post('/demandes', data)
    return response.data
  },

  async updateDemandeStatus(demandeId, status, commentaire = '') {
    const response = await api.post(`/demandes/${demandeId}/status`, {
      nouveau_statut: status,
      commentaire: commentaire
    })
    return response.data
  },

  async evaluerDemande(demandeId, criteres, commentaire = '') {
    const response = await api.post(`/demandes/${demandeId}/evaluate`, {
      criteres: criteres,
      commentaire: commentaire
    })
    return response.data
  },

  async getDemandes(params = {}) {
    const response = await api.get('/demandes', { params })
    // Gérer les réponses paginées
    if (response.data.data && response.data.data.items) {
      return response.data.data.items
    }
    return response.data.data || []
  },

  async getDemandeDetails(demandeId) {
    const response = await api.get(`/demandes/${demandeId}`)
    return response.data.data || response.data
  },

  async updateDemande(demandeId, data) {
    const response = await api.put(`/demandes/${demandeId}`, data)
    return response.data
  },

  async deleteDemande(demandeId) {
    const response = await api.delete(`/demandes/${demandeId}`)
    return response.data
  },

  async getDemandePDF(demandeId) {
    const response = await api.get(`/demandes/${demandeId}/pdf`, {
      responseType: 'blob'
    })
    return response.data
  },

  // Gestion des utilisateurs
  async getUsers(params = {}) {
    const response = await api.get('/users', { params })
    return response.data
  },

  async getUser(id) {
    const response = await api.get(`/users/${id}`)
    return response.data
  },

  async updateUser(id, data) {
    const response = await api.put(`/users/${id}`, data)
    return response.data
  },

  async deleteUser(id) {
    const response = await api.delete(`/users/${id}`)
    return response.data
  },

  async toggleUserStatus(id) {
    const response = await api.post(`/users/${id}/toggle-status`)
    return response.data
  },

  // Statistiques
  async getStats() {
    const response = await api.get('/stats')
    return response.data
  },

  async getDemandesStats() {
    const response = await api.get('/stats/demandes')
    return response.data
  },

  async getOrganismesStats() {
    const response = await api.get('/stats/organismes')
    return response.data
  },

  async getDashboardStats() {
    const response = await api.get('/dashboard/stats');
    return response.data;
  },

  async getDemandesDashboardStats() {
    const response = await api.get('/demandes/stats');
    return response.data.data || {};
  },

  async getOperationsHistory() {
    const response = await api.get('/dashboard/operations-history');
    return response.data;
  },

  async getBusinessRules() {
    const response = await api.get('/business-rules');
    return response.data;
  },

  async addBusinessRule(rule) {
    const response = await api.post('/business-rules', rule);
    return response.data;
  },

  async updateBusinessRule(rule) {
    const response = await api.put(`/business-rules/${rule.id}`, rule);
    return response.data;
  },

  async toggleRuleStatus(id) {
    const response = await api.post(`/business-rules/${id}/toggle`);
    return response.data;
  },

  // Notifications
  async getNotifications() {
    const response = await api.get('/notifications')
    return response.data.data || []
  },

  async markNotificationAsRead(notificationId) {
    const response = await api.post(`/notifications/${notificationId}/read`)
    return response.data
  },

  // Méthode générique pour les requêtes GET
  async get(url, config = {}) {
    const response = await api.get(url, config)
    return response.data
  },

  // Méthode générique pour les requêtes POST
  async post(url, data = {}, config = {}) {
    const response = await api.post(url, data, config)
    return response.data
  },

  // Méthode générique pour les requêtes PUT
  async put(url, data = {}, config = {}) {
    const response = await api.put(url, data, config)
    return response.data
  },

  // Utilitaires
  isAuthenticated() {
    return !!localStorage.getItem('subventionsci_token')
  },

  getToken() {
    return localStorage.getItem('subventionsci_token')
  },

  getUser() {
    const user = localStorage.getItem('subventionsci_user')
    return user ? JSON.parse(user) : null
  },

  clearAuth() {
    localStorage.removeItem('subventionsci_token')
    localStorage.removeItem('subventionsci_refresh_token')
    localStorage.removeItem('subventionsci_user')
  }
}
