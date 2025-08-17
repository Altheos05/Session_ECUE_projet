<template>
  <div class="notification-container">
    <transition-group name="notification" tag="div">
      <div
        v-for="notification in notifications"
        :key="notification.id"
        class="notification alert"
        :class="getNotificationClass(notification.type)"
        role="alert"
      >
        <div class="d-flex align-items-start">
          <i :class="getNotificationIcon(notification.type)" class="me-2 mt-1"></i>
          <div class="flex-grow-1">
            <div v-if="notification.title" class="notification-title fw-bold">
              {{ notification.title }}
            </div>
            <div class="notification-message">
              {{ notification.message }}
            </div>
          </div>
          <button
            type="button"
            class="btn-close btn-close-white ms-2"
            @click="removeNotification(notification.id)"
            aria-label="Fermer"
          ></button>
        </div>
      </div>
    </transition-group>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'

// État des notifications
const notifications = ref([])
let notificationId = 0

// Types de notifications
const NOTIFICATION_TYPES = {
  SUCCESS: 'success',
  ERROR: 'error',
  WARNING: 'warning',
  INFO: 'info'
}

// Fonctions utilitaires
function getNotificationClass(type) {
  const classes = {
    success: 'alert-success',
    error: 'alert-danger',
    warning: 'alert-warning',
    info: 'alert-info'
  }
  return classes[type] || 'alert-info'
}

function getNotificationIcon(type) {
  const icons = {
    success: 'bi bi-check-circle-fill',
    error: 'bi bi-exclamation-circle-fill',
    warning: 'bi bi-exclamation-triangle-fill',
    info: 'bi bi-info-circle-fill'
  }
  return icons[type] || 'bi bi-info-circle-fill'
}

// Gestion des notifications
function addNotification(type, message, title = null, duration = 5000) {
  const notification = {
    id: ++notificationId,
    type,
    title,
    message,
    duration
  }
  
  notifications.value.push(notification)
  
  // Auto-suppression après la durée spécifiée
  if (duration > 0) {
    setTimeout(() => {
      removeNotification(notification.id)
    }, duration)
  }
  
  return notification.id
}

function removeNotification(id) {
  const index = notifications.value.findIndex(n => n.id === id)
  if (index > -1) {
    notifications.value.splice(index, 1)
  }
}

function clearAllNotifications() {
  notifications.value = []
}

// API publique pour les autres composants
function showSuccess(message, title = null, duration = 4000) {
  return addNotification(NOTIFICATION_TYPES.SUCCESS, message, title, duration)
}

function showError(message, title = null, duration = 6000) {
  return addNotification(NOTIFICATION_TYPES.ERROR, message, title, duration)
}

function showWarning(message, title = null, duration = 5000) {
  return addNotification(NOTIFICATION_TYPES.WARNING, message, title, duration)
}

function showInfo(message, title = null, duration = 4000) {
  return addNotification(NOTIFICATION_TYPES.INFO, message, title, duration)
}

// Écouter les événements globaux
onMounted(() => {
  // Écouter les événements de notification depuis d'autres composants
  window.addEventListener('show-notification', (event) => {
    const { type, message, title, duration } = event.detail
    addNotification(type, message, title, duration)
  })
  
  // Exemples d'événements spécifiques
  window.addEventListener('vote-success', () => {
    showSuccess('Vos votes ont été enregistrés avec succès !', 'Vote confirmé')
  })
  
  window.addEventListener('vote-error', (event) => {
    showError(event.detail.message || 'Erreur lors de l\'enregistrement des votes', 'Erreur de vote')
  })
  
  window.addEventListener('project-submitted', () => {
    showSuccess('Votre projet a été soumis et est maintenant ouvert aux votes', 'Projet soumis')
  })
  
  window.addEventListener('budget-exceeded', () => {
    showWarning('Le budget sélectionné dépasse l\'enveloppe disponible', 'Budget dépassé')
  })
  
  window.addEventListener('account-pending', () => {
    showInfo('Votre compte est en cours de validation par la municipalité', 'Compte en attente')
  })
  
  window.addEventListener('account-suspended', () => {
    showError('Votre compte a été suspendu pour non-respect des règles', 'Compte suspendu')
  })
})

// Exposer les fonctions pour utilisation directe
defineExpose({
  showSuccess,
  showError,
  showWarning,
  showInfo,
  clearAllNotifications
})
</script>

<style scoped>
.notification-container {
  position: fixed;
  top: 20px;
  right: 20px;
  z-index: 1050;
  max-width: 400px;
  width: 100%;
}

.notification {
  margin-bottom: 1rem;
  border: none;
  border-radius: 8px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  backdrop-filter: blur(10px);
}

.notification-title {
  font-size: 0.95rem;
  margin-bottom: 0.25rem;
}

.notification-message {
  font-size: 0.9rem;
  line-height: 1.4;
}

/* Animations */
.notification-enter-active {
  transition: all 0.3s ease-out;
}

.notification-leave-active {
  transition: all 0.3s ease-in;
}

.notification-enter-from {
  transform: translateX(100%);
  opacity: 0;
}

.notification-leave-to {
  transform: translateX(100%);
  opacity: 0;
}

.notification-move {
  transition: transform 0.3s ease;
}

/* Responsive */
@media (max-width: 576px) {
  .notification-container {
    left: 10px;
    right: 10px;
    max-width: none;
  }
  
  .notification {
    margin-bottom: 0.5rem;
  }
}

/* Styles personnalisés pour les alertes */
.alert-success {
  background-color: #d1fae5;
  border-color: #a7f3d0;
  color: #065f46;
}

.alert-danger {
  background-color: #fee2e2;
  border-color: #fecaca;
  color: #991b1b;
}

.alert-warning {
  background-color: #fef3c7;
  border-color: #fde68a;
  color: #92400e;
}

.alert-info {
  background-color: #dbeafe;
  border-color: #bfdbfe;
  color: #1e40af;
}
</style>
