import api from './api';

const TOKEN_KEY = 'subventionsci_token';
const REFRESH_TOKEN_KEY = 'subventionsci_refresh_token';
const USER_KEY = 'subventionsci_user';

export default {
  /**
   * Connexion utilisateur
   */
  async login(email, password) {
    try {
      const response = await api.post('/auth/login', { 
        email, 
        mot_de_passe: password 
      });
      
      if (response.data.success && response.data.data) {
        const { token, refresh_token, user } = response.data.data;
        this.setToken(token);
        this.setRefreshToken(refresh_token);
        this.setUser(user);
        return {
          success: true,
          user: user,
          access_token: token,
          refresh_token: refresh_token
        };
      } else {
        throw new Error(response.data.message || 'Erreur de connexion');
      }
    } catch (error) {
      console.error('Login error:', error);
      throw error;
    }
  },

  /**
   * Déconnexion utilisateur
   */
  async logout() {
    try {
      // Appeler l'endpoint de logout côté serveur
      await api.post('/auth/logout');
    } catch (error) {
      console.error('Logout error:', error);
    } finally {
      // Nettoyer le stockage local dans tous les cas
      this.clearTokens();
    }
  },

  /**
   * Rafraîchir le token d'accès
   */
  async refreshToken() {
    try {
      const refreshToken = this.getRefreshToken();
      if (!refreshToken) {
        throw new Error('Aucun refresh token disponible');
      }

      const response = await api.post('/auth/refresh', {
        refresh_token: refreshToken
      });

      if (response.data.success) {
        this.setToken(response.data.access_token);
        this.setRefreshToken(response.data.refresh_token);
        this.setUser(response.data.user);
        return response.data;
      } else {
        throw new Error('Impossible de rafraîchir le token');
      }
    } catch (error) {
      console.error('Token refresh error:', error);
      this.clearTokens();
      throw error;
    }
  },

  /**
   * Obtenir le token d'accès
   */
  getToken() {
    return localStorage.getItem(TOKEN_KEY);
  },

  /**
   * Définir le token d'accès
   */
  setToken(token) {
    if (token) {
      localStorage.setItem(TOKEN_KEY, token);
    } else {
      localStorage.removeItem(TOKEN_KEY);
    }
  },

  /**
   * Obtenir le refresh token
   */
  getRefreshToken() {
    return localStorage.getItem(REFRESH_TOKEN_KEY);
  },

  /**
   * Définir le refresh token
   */
  setRefreshToken(token) {
    if (token) {
      localStorage.setItem(REFRESH_TOKEN_KEY, token);
    } else {
      localStorage.removeItem(REFRESH_TOKEN_KEY);
    }
  },

  /**
   * Obtenir les données utilisateur
   */
  getUser() {
    const userStr = localStorage.getItem(USER_KEY);
    return userStr ? JSON.parse(userStr) : null;
  },

  /**
   * Définir les données utilisateur
   */
  setUser(user) {
    if (user) {
      localStorage.setItem(USER_KEY, JSON.stringify(user));
    } else {
      localStorage.removeItem(USER_KEY);
    }
  },

  /**
   * Nettoyer tous les tokens et données utilisateur
   */
  clearTokens() {
    localStorage.removeItem(TOKEN_KEY);
    localStorage.removeItem(REFRESH_TOKEN_KEY);
    localStorage.removeItem(USER_KEY);
  },

  /**
   * Vérifier si l'utilisateur est authentifié
   */
  isAuthenticated() {
    return !!this.getToken();
  },

  /**
   * Vérifier si l'utilisateur est admin
   */
  isAdmin() {
    const user = this.getUser();
    return user && user.role === 'admin';
  },

  /**
   * Vérifier si l'utilisateur a un rôle spécifique
   */
  hasRole(role) {
    const user = this.getUser();
    return user && user.role === role;
  },

  /**
   * Obtenir les informations utilisateur actuelles depuis le serveur
   */
  async getCurrentUser() {
    try {
      const response = await api.get('/auth/me');
      // Si la réponse contient success et data.user, retourner directement l'utilisateur
      if (response.data && response.data.success && response.data.data && response.data.data.user) {
        return response.data.data.user;
      }
      // Sinon, retourner response.data tel quel (pour la compatibilité)
      return response.data;
    } catch (error) {
      console.error('Get current user error:', error);
      throw error;
    }
  }
};
