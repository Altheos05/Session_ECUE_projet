/**
 * Service API - Interface avec le backend
 * Plateforme Budget Participatif Municipal
 */

// Configuration de base
const API_BASE_URL = import.meta.env.VITE_API_URL || 'http://localhost:8000/api'

/**
 * Classe utilitaire pour les appels API
 */
class ApiService {
  constructor() {
    this.baseURL = API_BASE_URL
  }

  /**
   * Effectuer une requête HTTP
   */
  async request(endpoint, options = {}) {
    const url = `${this.baseURL}/${endpoint}`
    
    const defaultOptions = {
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/vnd.api.v2+json'
      }
    }

    // Ajouter le token d'authentification si disponible
    const token = localStorage.getItem('auth_token')
    if (token) {
      defaultOptions.headers.Authorization = `Bearer ${token}`
    }

    const config = { ...defaultOptions, ...options }

    try {
      console.log(`API Request: ${config.method || 'GET'} ${url}`)
      
      const response = await fetch(url, config)
      
      // Vérifier si la réponse est OK
      if (!response.ok) {
        const errorData = await response.json().catch(() => ({}))
        throw new Error(errorData.message || `Erreur HTTP: ${response.status}`)
      }

      const data = await response.json()
      
      // Vérifier la structure de la réponse
      if (data.success === false) {
        throw new Error(data.message || 'Erreur API')
      }

      console.log(`API Response: ${endpoint}`, data)
      return data

    } catch (error) {
      console.error(`Erreur API ${endpoint}:`, error)
      throw error
    }
  }

  /**
   * Requête GET
   */
  async get(endpoint, params = {}) {
    const queryString = new URLSearchParams(params).toString()
    const url = queryString ? `${endpoint}?${queryString}` : endpoint
    
    return this.request(url, {
      method: 'GET'
    })
  }

  /**
   * Requête POST
   */
  async post(endpoint, data = {}) {
    return this.request(endpoint, {
      method: 'POST',
      body: JSON.stringify(data)
    })
  }

  /**
   * Requête POST avec FormData (pour les uploads de fichiers)
   */
  async postFormData(endpoint, formData) {
    const url = `${this.baseURL}/${endpoint}`
    
    const options = {
      method: 'POST',
      headers: {
        'Accept': 'application/vnd.api.v2+json'
      },
      body: formData
    }

    // Ajouter le token d'authentification si disponible
    const token = localStorage.getItem('auth_token')
    if (token) {
      options.headers.Authorization = `Bearer ${token}`
    }

    try {
      console.log(`API Request: POST ${url} (FormData)`)
      
      const response = await fetch(url, options)
      
      if (!response.ok) {
        const errorData = await response.json().catch(() => ({}))
        throw new Error(errorData.message || `Erreur HTTP: ${response.status}`)
      }

      const data = await response.json()
      
      if (data.success === false) {
        throw new Error(data.message || 'Erreur API')
      }

      console.log(`API Response: ${endpoint}`, data)
      return data

    } catch (error) {
      console.error(`Erreur API ${endpoint}:`, error)
      throw error
    }
  }

  /**
   * Requête PUT
   */
  async put(endpoint, data = {}) {
    return this.request(endpoint, {
      method: 'PUT',
      body: JSON.stringify(data)
    })
  }

  /**
   * Requête DELETE
   */
  async delete(endpoint) {
    return this.request(endpoint, {
      method: 'DELETE'
    })
  }
}

// Instance singleton
const apiService = new ApiService()

/**
 * API Statistiques
 */
export const statistiquesAPI = {
  /**
   * Obtenir les statistiques générales pour la landing page (accès public)
   */
  async obtenirGenerales() {
    try {
      return await apiService.get('statistiques.php', { action: 'generales' })
    } catch (error) {
      // Fallback pour accès non authentifié - retourner des données simulées
      console.warn('API non accessible, utilisation de données simulées:', error)
      return {
        success: true,
        data: {
          budget_total: 100000000,
          nb_projets: 45,
          nb_votes: 1247,
          nb_projets_valides: 23,
          nb_citoyens_actifs: 156,
          nb_projets_en_verification: 12,
          budget_utilise: 68000000
        }
      }
    }
  },

  /**
   * Obtenir les statistiques détaillées pour les dashboards
   */
  async obtenirDetaillees() {
    return apiService.get('statistiques.php', { action: 'detaillees' })
  },

  /**
   * Obtenir l'activité récente
   */
  async obtenirActiviteRecente() {
    return apiService.get('statistiques.php', { action: 'activite' })
  },

  /**
   * Obtenir les statistiques personnelles d'un utilisateur
   */
  async obtenirPersonnelles(utilisateurId) {
    return apiService.get('statistiques.php', { action: 'personnelles', utilisateur_id: utilisateurId })
  }
}

/**
 * API Projets
 */
export const projetsAPI = {
  /**
   * Obtenir tous les projets avec filtres
   */
  async obtenirTous(filtres = {}) {
    return apiService.get('v2/projects', filtres)
  },

  /**
   * Obtenir un projet spécifique
   */
  async obtenirParId(id) {
    return apiService.get(`v2/projects/${id}`)
  },

  /**
   * Obtenir les projets récents
   */
  async obtenirRecents(limite = 6) {
    try {
      return await apiService.get('v2/projects', { limit: limite, status: 'valide' })
    } catch (error) {
      console.warn('Erreur API projets récents, utilisation des données de fallback:', error)
      // Retourner les 6 premiers projets des données de fallback
      return {
        success: true,
        data: this.fallbackData.slice(0, limite)
      }
    }
  },

  /**
   * Soumettre un nouveau projet
   */
  async soumettre(projetData) {
    return apiService.post('v2/projects', projetData)
  },

  /**
   * Créer un nouveau projet (alias pour soumettre)
   */
  async creer(projetData) {
    return this.soumettre(projetData)
  },

  /**
   * Obtenir les projets récents pour la landing page (accès public)
   */
  async obtenirRecentsPublique(limite = 5) {
    try {
      return await apiService.get('projets.php', { limite, statut: '' })
    } catch (error) {
      // Fallback pour accès non authentifié - retourner des données simulées
      console.warn('API projets non accessible, utilisation de données simulées:', error)
      return {
        success: true,
        data: [
          {
            id: 1,
            titre: 'Rénovation École Primaire Adjamé',
            description: 'Modernisation complète des salles de classe et des équipements pédagogiques pour améliorer les conditions d\'apprentissage.',
            cout_estime: 15000000,
            quartier: 'Adjamé',
            statut: 'valide',
            nom: 'Kouamé',
            prenom: 'Jean',
            nombre_votes: 89,
            nombre_commentaires: 23,
            date_soumission: '2024-01-15',
            date_soumission_formatee: '15/01/2024'
          },
          {
            id: 2,
            titre: 'Construction Dispensaire Yopougon',
            description: 'Création d\'un centre de santé de proximité pour améliorer l\'accès aux soins dans le quartier.',
            cout_estime: 25000000,
            quartier: 'Yopougon',
            statut: 'en_verification',
            nom: 'Koffi',
            prenom: 'Marie',
            nombre_votes: 67,
            nombre_commentaires: 15,
            date_soumission: '2024-01-12',
            date_soumission_formatee: '12/01/2024'
          },
          {
            id: 3,
            titre: 'Aménagement Espaces Verts Cocody',
            description: 'Création de jardins publics et d\'aires de jeux pour enfants dans le quartier résidentiel.',
            cout_estime: 8000000,
            quartier: 'Cocody',
            statut: 'soumis',
            nom: 'Diallo',
            prenom: 'Fatou',
            nombre_votes: 45,
            nombre_commentaires: 12,
            date_soumission: '2024-01-10',
            date_soumission_formatee: '10/01/2024'
          },
          {
            id: 4,
            titre: 'Réfection Route Principale Treichville',
            description: 'Réparation et bitumage de la route principale pour faciliter la circulation.',
            cout_estime: 18000000,
            quartier: 'Treichville',
            statut: 'valide',
            nom: 'Bamba',
            prenom: 'Seydou',
            nombre_votes: 102,
            nombre_commentaires: 31,
            date_soumission: '2024-01-08',
            date_soumission_formatee: '08/01/2024'
          },
          {
            id: 5,
            titre: 'Éclairage Public Marcory',
            description: 'Installation de lampadaires solaires pour sécuriser les rues du quartier.',
            cout_estime: 12000000,
            quartier: 'Marcory',
            statut: 'en_verification',
            nom: 'Traoré',
            prenom: 'Aminata',
            nombre_votes: 78,
            nombre_commentaires: 19,
            date_soumission: '2024-01-05',
            date_soumission_formatee: '05/01/2024'
          }
        ]
      }
    }
  },

  /**
   * Lister les projets (alias pour obtenirTous)
   */
  async lister(filtres = {}) {
    return this.obtenirTous(filtres)
  }
}

/**
 * API Votes
 */
export const votesAPI = {
  /**
   * Voter pour un projet
   */
  async voter(projetId, utilisateurId) {
    return apiService.post(`v2/projects/${projetId}/vote`, {})
  },

  /**
   * Annuler un vote
   */
  async annuler(projetId, utilisateurId) {
    return apiService.delete(`v2/projects/${projetId}/vote`)
  },

  /**
   * Obtenir les votes d'un utilisateur
   */
  async obtenirParUtilisateur(utilisateurId) {
    return apiService.get('v2/votes', { user_id: utilisateurId })
  }
}

/**
 * API Utilisateurs
 */
export const utilisateursAPI = {
  /**
   * Connexion utilisateur
   */
  async connexion(credentials) {
    return apiService.post('v2/auth/token', {
      grant_type: 'password',
      username: credentials.email,
      password: credentials.mot_de_passe || credentials.password,
      scope: 'projects:read projects:write votes:write comments:write'
    })
  },

  /**
   * Inscription utilisateur
   */
  async inscription(userData) {
    // Si userData contient des fichiers, utiliser FormData
    const hasFiles = userData instanceof FormData || 
                     (userData.cni && userData.cni instanceof File) || 
                     (userData.facture && userData.facture instanceof File)
    
    if (hasFiles) {
      // Convertir en FormData si ce n'est pas déjà fait
      let formData = userData instanceof FormData ? userData : new FormData()
      
      if (!(userData instanceof FormData)) {
        // Ajouter les données utilisateur
        Object.keys(userData).forEach(key => {
          if (userData[key] instanceof File || userData[key] instanceof FileList) {
            if (userData[key] instanceof FileList) {
              // Gérer les fichiers multiples (CNI recto/verso)
              Array.from(userData[key]).forEach((file, index) => {
                formData.append(`${key}[${index}]`, file)
              })
            } else {
              formData.append(key, userData[key])
            }
          } else {
            formData.append(key, userData[key])
          }
        })
      }
      
      return apiService.postFormData('v2/auth/register', formData)
    } else {
      return apiService.post('v2/auth/register', userData)
    }
  },

  /**
   * Obtenir le profil utilisateur
   */
  async obtenirProfil(id) {
    return apiService.get('utilisateurs.php', { id })
  },

  /**
   * Mettre à jour le profil
   */
  async mettreAJourProfil(id, data) {
    return apiService.put('utilisateurs.php', { id, ...data })
  },

  /**
   * Obtenir tous les utilisateurs (admin)
   */
  async obtenirTous(filtres = {}) {
    return apiService.get('utilisateurs.php', { action: 'liste', ...filtres })
  }
}

/**
 * API Notifications
 */
export const notificationsAPI = {
  /**
   * Obtenir les notifications d'un utilisateur
   */
  async obtenirParUtilisateur(utilisateurId) {
    return apiService.get('notifications.php', { utilisateur_id: utilisateurId })
  },

  /**
   * Marquer une notification comme lue
   */
  async marquerLue(notificationId) {
    return apiService.put('notifications.php', {
      action: 'marquer_lue',
      notification_id: notificationId
    })
  },

  /**
   * Lister les notifications d'un utilisateur
   */
  async lister(utilisateurId, filtres = {}) {
    return apiService.get('notifications.php', {
      action: 'lister',
      utilisateur_id: utilisateurId,
      ...filtres
    })
  },

  /**
   * Créer une notification
   */
  async creer(notification) {
    return apiService.post('notifications.php', notification)
  },

  /**
   * Marquer toutes les notifications comme lues pour un utilisateur
   */
  async marquerToutesLues(utilisateurId) {
    return apiService.put('notifications.php', {
      action: 'marquer_toutes_lues',
      utilisateur_id: utilisateurId
    })
  }
}

/**
 * API Commentaires
 */
export const commentairesAPI = {
  /**
   * Obtenir les commentaires d'un projet
   */
  async obtenirParProjet(projetId) {
    return apiService.get(`v2/projects/${projetId}/comments`)
  },

  /**
   * Ajouter un commentaire
   */
  async ajouter(commentaire) {
    return apiService.post(`v2/projects/${commentaire.projet_id}/comments`, {
      content: commentaire.contenu
    })
  },

  /**
   * Modérer un commentaire (admin)
   */
  async moderer(id, action) {
    return apiService.put(`v2/comments/${id}`, { action })
  },

  /**
   * Signaler un commentaire
   */
  async signaler(id, reason, description) {
    return apiService.post(`v2/comments/${id}/flag`, { reason, description })
  }
}

/**
 * API Simulation
 */
export const simulationAPI = {
  /**
   * Lancer une simulation budgétaire
   */
  async lancer(parametres = {}) {
    return apiService.post('simulation.php', parametres)
  },

  /**
   * Obtenir les résultats de simulation
   */
  async obtenirResultats() {
    return apiService.get('simulation.php')
  }
}

/**
 * API Documents (justificatifs)
 */
export const documentsAPI = {
  /**
   * Uploader un document
   */
  async uploader(formData) {
    // Pour l'upload de fichiers, on n'utilise pas JSON
    return apiService.request('documents.php', {
      method: 'POST',
      body: formData,
      headers: {} // Laisser le navigateur définir le Content-Type pour FormData
    })
  },

  /**
   * Obtenir les documents d'un utilisateur
   */
  async obtenirParUtilisateur(utilisateurId) {
    return apiService.get('documents.php', { utilisateur_id: utilisateurId })
  },

  /**
   * Valider un document (admin/municipalité)
   */
  async valider(id, statut) {
    return apiService.put('documents.php', { id, statut })
  }
}

/**
 * Utilitaires pour la gestion des erreurs
 */
export const handleApiError = (error, defaultMessage = 'Une erreur est survenue') => {
  console.error('Erreur API:', error)
  
  if (error.message) {
    return error.message
  }
  
  return defaultMessage
}

/**
 * Vérifier la connectivité avec l'API
 */
export const checkApiHealth = async () => {
  try {
    await statistiquesAPI.obtenirGenerales()
    return true
  } catch (error) {
    console.error('API non accessible:', error)
    return false
  }
}

export default apiService
