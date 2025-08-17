import { ref } from 'vue'
import { useNotificationStore } from '@/stores/notifications'

const globalError = ref(null)
const isLoading = ref(false)

export function useErrorHandler() {
  const notificationStore = useNotificationStore()

  const handleError = (error, context = '') => {
    console.error(`Erreur ${context}:`, error)
    
    let message = 'Une erreur inattendue s\'est produite'
    let type = 'error'
    
    // Gestion des erreurs API
    if (error.response) {
      const status = error.response.status
      const data = error.response.data
      
      switch (status) {
        case 400:
          message = data?.error || 'Données invalides'
          break
        case 401:
          message = 'Session expirée. Veuillez vous reconnecter.'
          type = 'warning'
          // Rediriger vers la page de connexion
          setTimeout(() => {
            window.location.href = '/login'
          }, 2000)
          break
        case 403:
          message = 'Accès refusé. Vous n\'avez pas les permissions nécessaires.'
          break
        case 404:
          message = 'Ressource non trouvée'
          break
        case 422:
          message = data?.error || 'Erreur de validation des données'
          break
        case 429:
          message = 'Trop de requêtes. Veuillez patienter.'
          break
        case 500:
          message = 'Erreur serveur. Veuillez réessayer plus tard.'
          break
        case 503:
          message = 'Service temporairement indisponible'
          break
        default:
          message = data?.error || `Erreur ${status}`
      }
    } else if (error.request) {
      // Erreur réseau
      message = 'Impossible de contacter le serveur. Vérifiez votre connexion internet.'
    } else if (error.message) {
      message = error.message
    }
    
    // Ajouter le contexte si fourni
    if (context) {
      message = `${context}: ${message}`
    }
    
    // Afficher la notification
    notificationStore.ajouterNotification({
      type,
      message,
      duration: type === 'error' ? 8000 : 5000
    })
    
    // Stocker l'erreur globale
    globalError.value = {
      message,
      context,
      timestamp: new Date(),
      originalError: error
    }
    
    return { message, type }
  }

  const handleApiCall = async (apiCall, context = '', options = {}) => {
    const { 
      showLoading = true, 
      showSuccess = false, 
      successMessage = 'Opération réussie',
      fallbackData = null 
    } = options
    
    if (showLoading) {
      isLoading.value = true
    }
    
    try {
      const result = await apiCall()
      
      if (showSuccess) {
        notificationStore.ajouterNotification({
          type: 'success',
          message: successMessage
        })
      }
      
      return result
      
    } catch (error) {
      handleError(error, context)
      
      // Retourner des données de fallback si disponibles
      if (fallbackData !== null) {
        console.warn(`Utilisation des données de fallback pour: ${context}`)
        return fallbackData
      }
      
      throw error
      
    } finally {
      if (showLoading) {
        isLoading.value = false
      }
    }
  }

  const clearError = () => {
    globalError.value = null
  }

  const retryLastOperation = async (operation) => {
    if (typeof operation === 'function') {
      try {
        clearError()
        return await operation()
      } catch (error) {
        handleError(error, 'Nouvelle tentative')
        throw error
      }
    }
  }

  // Gestionnaire d'erreurs global pour les erreurs non capturées
  const setupGlobalErrorHandler = () => {
    window.addEventListener('error', (event) => {
      handleError(new Error(event.message), 'Erreur JavaScript')
    })
    
    window.addEventListener('unhandledrejection', (event) => {
      handleError(event.reason, 'Promise rejetée')
    })
  }

  // Validation des données
  const validateRequired = (data, fields) => {
    const errors = []
    
    fields.forEach(field => {
      if (!data[field] || (typeof data[field] === 'string' && !data[field].trim())) {
        errors.push(`Le champ "${field}" est requis`)
      }
    })
    
    if (errors.length > 0) {
      const error = new Error(errors.join(', '))
      error.validationErrors = errors
      throw error
    }
    
    return true
  }

  // Validation email
  const validateEmail = (email) => {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
    if (!emailRegex.test(email)) {
      throw new Error('Format d\'email invalide')
    }
    return true
  }

  // Validation téléphone ivoirien
  const validatePhone = (phone) => {
    const phoneRegex = /^(\+225|225)?[0-9]{8,10}$/
    if (!phoneRegex.test(phone.replace(/\s/g, ''))) {
      throw new Error('Format de téléphone invalide')
    }
    return true
  }

  // Validation montant
  const validateAmount = (amount, min = 0, max = Infinity) => {
    const numAmount = parseFloat(amount)
    if (isNaN(numAmount)) {
      throw new Error('Montant invalide')
    }
    if (numAmount < min) {
      throw new Error(`Le montant doit être supérieur à ${min.toLocaleString('fr-FR')} FCFA`)
    }
    if (numAmount > max) {
      throw new Error(`Le montant doit être inférieur à ${max.toLocaleString('fr-FR')} FCFA`)
    }
    return true
  }

  return {
    globalError,
    isLoading,
    handleError,
    handleApiCall,
    clearError,
    retryLastOperation,
    setupGlobalErrorHandler,
    validateRequired,
    validateEmail,
    validatePhone,
    validateAmount
  }
}

// Instance globale pour l'utilisation dans les composables
export const globalErrorHandler = useErrorHandler()
