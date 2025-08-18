import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useRegistrationStore = defineStore('registration', () => {
  // État des utilisateurs inscrits (simulation localStorage)
  const registeredUsers = ref([])

  // Charger les utilisateurs depuis localStorage
  const loadUsers = () => {
    if (typeof localStorage !== 'undefined') {
      const saved = localStorage.getItem('registered_users')
      if (saved) {
        try {
          registeredUsers.value = JSON.parse(saved)
        } catch (error) {
          console.error('Erreur lors du chargement des utilisateurs:', error)
          registeredUsers.value = []
        }
      }
    }
  }

  // Sauvegarder les utilisateurs dans localStorage
  const saveUsers = () => {
    if (typeof localStorage !== 'undefined') {
      localStorage.setItem('registered_users', JSON.stringify(registeredUsers.value))
    }
  }

  // Inscrire un nouvel utilisateur
  const registerUser = (userData) => {
    const newUser = {
      id: Date.now(), // ID temporaire basé sur timestamp
      ...userData,
      role: 'citoyen',
      statut: 'en_attente', // En attente de validation par défaut
      nombre_avertissements: 0,
      date_inscription: new Date().toISOString().split('T')[0],
      documents_justificatifs: {
        cni: userData.cni ? { statut: 'en_attente', nom_fichier: userData.cni.name } : null,
        facture_electricite: userData.facture_electricite ? { statut: 'en_attente', nom_fichier: userData.facture_electricite.name } : null
      }
    }

    registeredUsers.value.push(newUser)
    saveUsers()
    
    console.log('Utilisateur inscrit:', newUser)
    return newUser
  }

  // Trouver un utilisateur par email
  const findUserByEmail = (email) => {
    return registeredUsers.value.find(user => user.email === email)
  }

  // Valider un utilisateur (changer statut en 'actif')
  const validateUser = (userId) => {
    const user = registeredUsers.value.find(u => u.id === userId)
    if (user) {
      user.statut = 'actif'
      saveUsers()
      return user
    }
    return null
  }

  // Vérifier si un email existe déjà
  const emailExists = (email) => {
    return registeredUsers.value.some(user => user.email === email)
  }

  // Initialiser le store
  loadUsers()

  return {
    registeredUsers,
    registerUser,
    findUserByEmail,
    validateUser,
    emailExists,
    loadUsers,
    saveUsers
  }
})
