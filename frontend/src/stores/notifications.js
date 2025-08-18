import { defineStore } from 'pinia'
import { ref, computed } from 'vue'

export const useNotificationStore = defineStore('notifications', () => {
  const notifications = ref([])
  const loading = ref(false)

  const unreadCount = computed(() => {
    return notifications.value.filter(n => !n.lu).length
  })

  async function fetchNotifications(userId) {
    if (!userId) return;
    loading.value = true;
    try {
      // Supposant une API comme /api/notifications.php?utilisateur_id=X
      const response = await fetch(`http://localhost/budget-participatif-municipal/backend/api/notifications.php?utilisateur_id=${userId}`);
      const result = await response.json();
      if (response.ok && result.success) {
        notifications.value = result.data;
      }
    } catch (error) {
      console.error("Erreur de récupération des notifications:", error);
    } finally {
      loading.value = false;
    }
  }

  async function markAsRead(notificationId) {
    // Logique pour marquer une notification comme lue via l'API
    const notif = notifications.value.find(n => n.id === notificationId);
    if (notif) {
      notif.lu = true;
      // TODO: Appeler l'API pour persister ce changement
    }
  }

  return {
    notifications,
    loading,
    unreadCount,
    fetchNotifications,
    markAsRead
  }
})