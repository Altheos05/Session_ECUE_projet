import { defineStore } from 'pinia'
import { ref, computed } from 'vue'

export const useNotificationStore = defineStore('notifications', () => {
  // État
  const notifications = ref([])
  const maxNotifications = 50

  // Getters
  const notificationsNonLues = computed(() => 
    notifications.value.filter(n => !n.lue)
  )

  const nombreNotificationsNonLues = computed(() => 
    notificationsNonLues.value.length
  )

  const notificationsRecentes = computed(() => 
    notifications.value
      .sort((a, b) => new Date(b.date_creation) - new Date(a.date_creation))
      .slice(0, 5)
  )

  // Actions
  function ajouterNotification(notification) {
    const nouvelleNotification = {
      id: Date.now() + Math.random(),
      type: notification.type || 'info',
      titre: notification.titre || notification.title || '',
      message: notification.message,
      date_creation: new Date().toISOString(),
      lue: false,
      priorite: notification.priorite || 'normale',
      actions: notification.actions || [],
      ...notification
    }

    notifications.value.unshift(nouvelleNotification)

    // Limiter le nombre de notifications
    if (notifications.value.length > maxNotifications) {
      notifications.value = notifications.value.slice(0, maxNotifications)
    }

    // Auto-suppression pour les notifications temporaires
    if (notification.autoRemove !== false) {
      setTimeout(() => {
        supprimerNotification(nouvelleNotification.id)
      }, notification.duration || 5000)
    }

    return nouvelleNotification.id
  }

  function supprimerNotification(id) {
    const index = notifications.value.findIndex(n => n.id === id)
    if (index > -1) {
      notifications.value.splice(index, 1)
    }
  }

  function marquerCommeLue(id) {
    const notification = notifications.value.find(n => n.id === id)
    if (notification) {
      notification.lue = true
    }
  }

  function marquerToutesLues() {
    notifications.value.forEach(n => n.lue = true)
  }

  function viderNotifications() {
    notifications.value = []
  }

  // Méthodes de convenance pour les types courants
  function notifierSucces(message, titre = 'Succès') {
    return ajouterNotification({
      type: 'success',
      titre,
      message,
      priorite: 'normale'
    })
  }

  function notifierErreur(message, titre = 'Erreur') {
    return ajouterNotification({
      type: 'error',
      titre,
      message,
      priorite: 'haute',
      autoRemove: false
    })
  }

  function notifierAvertissement(message, titre = 'Attention') {
    return ajouterNotification({
      type: 'warning',
      titre,
      message,
      priorite: 'normale'
    })
  }

  function notifierInfo(message, titre = 'Information') {
    return ajouterNotification({
      type: 'info',
      titre,
      message,
      priorite: 'normale'
    })
  }

  // Initialisation avec quelques notifications de démonstration
  function initialiserNotificationsDemo() {
    if (notifications.value.length === 0) {
      ajouterNotification({
        type: 'info',
        titre: 'Bienvenue !',
        message: 'Bienvenue sur la plateforme de budget participatif municipal.',
        autoRemove: false,
        priorite: 'normale'
      })
    }
  }

  return {
    // État
    notifications,
    
    // Getters
    notificationsNonLues,
    nombreNotificationsNonLues,
    notificationsRecentes,
    
    // Actions
    ajouterNotification,
    supprimerNotification,
    marquerCommeLue,
    marquerToutesLues,
    viderNotifications,
    
    // Méthodes de convenance
    notifierSucces,
    notifierErreur,
    notifierAvertissement,
    notifierInfo,
    
    // Initialisation
    initialiserNotificationsDemo
  }
})
