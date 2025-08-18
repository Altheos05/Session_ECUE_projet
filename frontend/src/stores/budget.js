import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import axios from 'axios'

export const useBudgetStore = defineStore('budget', () => {
  // État
  const budgetTotal = ref(50000000) // 50 millions FCFA par défaut
  const budgetUtilise = ref(0)
  const projetsSelectionnes = ref([])
  const loading = ref(false)
  const error = ref(null)

  // Getters
  const budgetDisponible = computed(() => {
    return budgetTotal.value - budgetUtilise.value
  })

  const budgetSelectionne = computed(() => {
    return projetsSelectionnes.value.reduce((total, projet) => {
      return total + (projet.cout_estime || 0)
    }, 0)
  })

  const budgetRestantApresSelection = computed(() => {
    return budgetDisponible.value - budgetSelectionne.value
  })

  const pourcentageUtilise = computed(() => {
    if (budgetTotal.value === 0) return 0
    return Math.round((budgetUtilise.value / budgetTotal.value) * 100)
  })

  const pourcentageSelectionne = computed(() => {
    if (budgetDisponible.value === 0) return 0
    return Math.round((budgetSelectionne.value / budgetDisponible.value) * 100)
  })

  const peutAjouterProjet = computed(() => {
    return (projet) => {
      return budgetRestantApresSelection.value >= projet.cout_estime
    }
  })

  const budgetDepasse = computed(() => {
    return budgetSelectionne.value > budgetDisponible.value
  })

  // Formatage FCFA
  const formatMontantFCFA = (montant) => {
    return new Intl.NumberFormat('fr-FR', {
      style: 'decimal',
      minimumFractionDigits: 0,
      maximumFractionDigits: 0
    }).format(montant).replace(/\s/g, ' ') + ' FCFA'
  }

  // Actions
  async function chargerEtatBudget() {
    loading.value = true
    error.value = null

    try {
      const response = await axios.get('/api/simulation.php?action=budget')
      
      if (response.data.success) {
        const data = response.data.data
        if (data && data.budget) {
          budgetTotal.value = data.budget.total ? parseFloat(data.budget.total.toString().replace(/[^\d]/g, '')) : 50000000
          budgetUtilise.value = data.budget.utilise ? parseFloat(data.budget.utilise.toString().replace(/[^\d]/g, '')) : 0
        }
      }
    } catch (err) {
      error.value = 'Erreur lors du chargement du budget'
      console.error('Erreur budget:', err)
    } finally {
      loading.value = false
    }
  }

  function ajouterProjetSelection(projet) {
    // Vérifier si le projet n'est pas déjà sélectionné
    const dejaSelectionne = projetsSelectionnes.value.find(p => p.id === projet.id)
    if (dejaSelectionne) {
      return false
    }

    // Vérifier si le budget le permet
    if (!peutAjouterProjet.value(projet)) {
      error.value = `Budget insuffisant. Il reste ${formatMontantFCFA(budgetRestantApresSelection.value)}`
      return false
    }

    projetsSelectionnes.value.push(projet)
    error.value = null
    return true
  }

  function retirerProjetSelection(projetId) {
    const index = projetsSelectionnes.value.findIndex(p => p.id === projetId)
    if (index !== -1) {
      projetsSelectionnes.value.splice(index, 1)
      error.value = null
      return true
    }
    return false
  }

  function viderSelection() {
    projetsSelectionnes.value = []
    error.value = null
  }

  function toggleProjetSelection(projet) {
    const dejaSelectionne = projetsSelectionnes.value.find(p => p.id === projet.id)
    
    if (dejaSelectionne) {
      return retirerProjetSelection(projet.id)
    } else {
      return ajouterProjetSelection(projet)
    }
  }

  function estProjetSelectionne(projetId) {
    return projetsSelectionnes.value.some(p => p.id === projetId)
  }

  async function validerSelection() {
    if (projetsSelectionnes.value.length === 0) {
      error.value = 'Aucun projet sélectionné'
      return false
    }

    if (budgetDepasse.value) {
      error.value = 'Le budget sélectionné dépasse l\'enveloppe disponible'
      return false
    }

    loading.value = true
    error.value = null

    try {
      const projetsIds = projetsSelectionnes.value.map(p => p.id)
      
      const response = await axios.post('/api/votes.php', {
        projets_ids: projetsIds,
        utilisateur_id: 1 // Temporaire pour MVP
      })

      if (response.data.success) {
        // Vider la sélection après vote réussi
        viderSelection()
        
        // Recharger l'état du budget
        await chargerEtatBudget()
        
        return true
      } else {
        error.value = response.data.message || 'Erreur lors du vote'
        return false
      }
    } catch (err) {
      error.value = 'Erreur lors de l\'enregistrement des votes'
      console.error('Erreur vote:', err)
      return false
    } finally {
      loading.value = false
    }
  }

  // Simulation de différents scénarios
  async function simulerScenario(budgetSimule) {
    loading.value = true
    error.value = null

    try {
      const response = await axios.post('/api/simulation.php', {
        budget_simule: budgetSimule
      })

      if (response.data.success) {
        return response.data.data
      } else {
        error.value = response.data.message || 'Erreur lors de la simulation'
        return null
      }
    } catch (err) {
      error.value = 'Erreur lors de la simulation'
      console.error('Erreur simulation:', err)
      return null
    } finally {
      loading.value = false
    }
  }

  // Initialisation
  chargerEtatBudget()

  return {
    // État
    budgetTotal,
    budgetUtilise,
    projetsSelectionnes,
    loading,
    error,

    // Getters
    budgetDisponible,
    budgetSelectionne,
    budgetRestantApresSelection,
    pourcentageUtilise,
    pourcentageSelectionne,
    peutAjouterProjet,
    budgetDepasse,

    // Actions
    formatMontantFCFA,
    chargerEtatBudget,
    chargerBudget: chargerEtatBudget, // Alias pour compatibilité
    ajouterProjetSelection,
    retirerProjetSelection,
    viderSelection,
    toggleProjetSelection,
    estProjetSelectionne,
    validerSelection,
    simulerScenario
  }
})
