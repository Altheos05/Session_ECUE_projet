import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { utilisateursAPI } from '@/services/api'

export const useAuthStore = defineStore('auth', () => {
  // STATE
  const user = ref(JSON.parse(localStorage.getItem('user')) || null)

  // GETTERS
  const isAuthenticated = computed(() => !!user.value)
  const userName = computed(() => user.value?.nom || 'Invité')
  const userRole = computed(() => user.value?.role || 'visiteur')
  const userStatus = computed(() => user.value?.statut || 'inactif')
  const isAccountPending = computed(() => userStatus.value === 'en_attente')
  const isAccountSuspended = computed(() => userStatus.value === 'suspendu')

  // ACTIONS
  async function login(credentials) {
    try {
      const response = await utilisateursAPI.connexion(credentials);
      if (response.success) {
        user.value = response.user;
        localStorage.setItem('user', JSON.stringify(response.user));
        return true;
      } else {
        console.error('Erreur de connexion:', response.message);
        return false;
      }
    } catch (error) {
      console.error('Erreur réseau ou serveur lors de la connexion:', error);
      return false;
    }
  }

  async function register(userData) {
    try {
      const response = await utilisateursAPI.inscription(userData);
      if (response.success) {
        console.log('Inscription réussie:', response.message);
        return true;
      } else {
        console.error('Erreur d\'inscription:', response.message);
        return false;
      }
    } catch (error) {
      console.error('Erreur réseau ou serveur lors de l\'inscription:', error);
      return false;
    }
  }

  function logout() {
    user.value = null
    localStorage.removeItem('user')
    // Redirection gérée dans le composant ou le routeur
  }

  async function restoreSession() {
    const storedUser = localStorage.getItem('user')
    if (storedUser) {
      user.value = JSON.parse(storedUser)
      console.log('Session restaurée pour:', user.value.nom)
    } else {
      console.log('Aucune session à restaurer.')
    }
  }

  return {
    user,
    isAuthenticated,
    userName,
    userRole,
    userStatus,
    isAccountPending,
    isAccountSuspended,
    login,
    logout,
    register,
    restoreSession
  }
})
