import { defineStore } from 'pinia'
import { ref, computed } from 'vue'

export const useAuthStore = defineStore('auth', () => {
  // État
  const user = ref(null)
  const isAuthenticated = ref(false)
  const userRole = ref('citoyen') // Par défaut pour MVP
  const userStatus = ref('actif') // en_attente, actif, suspendu
  const permissions = ref([])

  // Getters
  const userName = computed(() => {
    return user.value ? `${user.value.prenom} ${user.value.nom}` : 'Utilisateur'
  })

  const canVote = computed(() => {
    return userRole.value === 'citoyen' && userStatus.value === 'actif'
  })

  const canSubmitProject = computed(() => {
    return userRole.value === 'citoyen' && userStatus.value === 'actif'
  })

  const canManageProjects = computed(() => {
    return userRole.value === 'municipalite'
  })

  const canManageUsers = computed(() => {
    return userRole.value === 'administrateur'
  })

  const isAccountPending = computed(() => {
    return userStatus.value === 'en_attente'
  })

  const isAccountSuspended = computed(() => {
    return userStatus.value === 'suspendu'
  })

  // Actions
  function simulateAuth(role = 'citoyen', status = 'actif') {
    // Simulation temporaire pour MVP
    const simulatedUsers = {
      citoyen: {
        id: 1,
        nom: 'Kouassi',
        prenom: 'Jean',
        email: 'jean.kouassi@email.ci',
        telephone: '+225 01 02 03 04 05',
        quartier: 'Cocody',
        role: 'citoyen',
        statut: status,
        nombre_avertissements: 0,
        date_inscription: '2024-01-15',
        documents_justificatifs: {
          cni: { statut: 'valide', nom_fichier: 'cni_jean_kouassi.pdf' },
          facture_electricite: { statut: 'valide', nom_fichier: 'facture_elec_janvier.pdf' }
        }
      },
      municipalite: {
        id: 2,
        nom: 'Yao',
        prenom: 'Marie',
        email: 'marie.yao@mairie.ci',
        telephone: '+225 05 04 03 02 01',
        role: 'municipalite',
        statut: 'actif',
        nombre_avertissements: 0
      },
      administrateur: {
        id: 3,
        nom: 'Admin',
        prenom: 'Système',
        email: 'admin@mairie.ci',
        telephone: '+225 00 00 00 00 00',
        role: 'administrateur',
        statut: 'actif',
        nombre_avertissements: 0
      }
    }

    user.value = simulatedUsers[role]
    userRole.value = role
    userStatus.value = status
    isAuthenticated.value = true
    
    // Définir les permissions selon le rôle
    setPermissions(role)
    
    console.log(`Simulation auth: ${role} (${status})`)
  }

  function setPermissions(role) {
    const rolePermissions = {
      citoyen: [
        'view_projects',
        'submit_project',
        'vote_projects',
        'comment_projects',
        'view_simulation',
        'manage_profile',
        'view_notifications'
      ],
      municipalite: [
        'view_projects',
        'manage_projects',
        'validate_accounts',
        'manage_budget',
        'view_all_statistics',
        'view_simulation',
        'manage_profile',
        'view_notifications'
      ],
      administrateur: [
        'view_projects',
        'manage_projects',
        'manage_users',
        'manage_agents',
        'view_activity_log',
        'moderate_content',
        'manage_warnings',
        'view_all_data',
        'view_simulation',
        'manage_profile',
        'view_notifications'
      ]
    }

    permissions.value = rolePermissions[role] || []
  }

  function hasPermission(permission) {
    return permissions.value.includes(permission)
  }

  function login(credentials) {
    // Pour la MVP, simulation simple
    // Plus tard: appel API réel
    return new Promise((resolve) => {
      setTimeout(() => {
        simulateAuth(credentials.role || 'citoyen')
        resolve({ success: true, user: user.value })
      }, 1000)
    })
  }

  function loginWithUser(userData) {
    // Connexion avec données utilisateur complètes
    user.value = userData
    userRole.value = userData.role
    userStatus.value = userData.statut || 'actif'
    isAuthenticated.value = true
    
    // Définir les permissions selon le rôle
    setPermissions(userData.role)
    
    // Sauvegarder en localStorage pour persistance
    if (typeof localStorage !== 'undefined') {
      localStorage.setItem('auth_user', JSON.stringify(userData))
      localStorage.setItem('auth_role', userData.role)
      localStorage.setItem('auth_status', userData.statut || 'actif')
    }
    
    console.log(`Connexion réussie: ${userData.prenom} ${userData.nom} (${userData.role})`)
    
    return Promise.resolve({ success: true, user: userData })
  }

  function logout() {
    user.value = null
    userRole.value = null
    userStatus.value = null
    isAuthenticated.value = false
    permissions.value = []
    
    // Nettoyer localStorage
    if (typeof localStorage !== 'undefined') {
      localStorage.removeItem('auth_user')
      localStorage.removeItem('auth_role')
      localStorage.removeItem('auth_status')
    }
    
    console.log('Déconnexion effectuée')
  }

  function restoreSession() {
    // Restaurer la session depuis localStorage
    if (typeof localStorage !== 'undefined') {
      const savedUser = localStorage.getItem('auth_user')
      const savedRole = localStorage.getItem('auth_role')
      const savedStatus = localStorage.getItem('auth_status')
      
      if (savedUser && savedRole) {
        try {
          const userData = JSON.parse(savedUser)
          user.value = userData
          userRole.value = savedRole
          userStatus.value = savedStatus || 'actif'
          isAuthenticated.value = true
          setPermissions(savedRole)
          
          console.log(`Session restaurée: ${userData.prenom} ${userData.nom} (${savedRole})`)
          return true
        } catch (error) {
          console.error('Erreur lors de la restauration de session:', error)
          logout() // Nettoyer en cas d'erreur
        }
      }
    }
    return false
  }

  function updateUserStatus(newStatus) {
    userStatus.value = newStatus
    if (user.value) {
      user.value.statut = newStatus
    }
  }

  function incrementWarnings() {
    if (user.value) {
      user.value.nombre_avertissements = (user.value.nombre_avertissements || 0) + 1
      
      // Suspension automatique après 3 avertissements
      if (user.value.nombre_avertissements >= 3) {
        updateUserStatus('suspendu')
      }
    }
  }

  function resetWarnings() {
    if (user.value) {
      user.value.nombre_avertissements = 0
    }
  }

  // Tentative de restauration de session au démarrage
  restoreSession()

  return {
    // État
    user,
    isAuthenticated,
    userRole,
    userStatus,
    permissions,
    
    // Getters
    userName,
    canVote,
    canSubmitProject,
    canManageProjects,
    canManageUsers,
    isAccountPending,
    isAccountSuspended,
    
    // Actions
    simulateAuth,
    hasPermission,
    login,
    loginWithUser,
    logout,
    restoreSession,
    updateUserStatus,
    incrementWarnings,
    resetWarnings
  }
})
