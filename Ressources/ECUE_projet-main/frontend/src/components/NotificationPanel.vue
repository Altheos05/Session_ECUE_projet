<template>
  <div class="fixed top-16 right-0 w-80 bg-dark-card shadow-lg rounded-lg p-4 z-50 border border-dark-border">
    <div class="flex justify-between items-center mb-4">
      <h3 class="text-lg font-semibold text-blanc-ci">Notifications</h3>
      <button @click="closePanel" class="text-blanc-ci-soft hover:text-blanc-ci">
        <XMarkIcon class="w-5 h-5" />
      </button>
    </div>
    <div v-if="notifications.length === 0" class="text-center py-4 text-blanc-ci-soft/80">
      Aucune nouvelle notification.
    </div>
    <div v-else class="space-y-3">
      <div 
        v-for="notification in notifications" 
        :key="notification.id"
        class="p-3 rounded-lg cursor-pointer"
        :class="notification.est_lu ? 'bg-dark-bg/30' : 'bg-orange-ci/10'"
        @click="markAsRead(notification)"
      >
        <p class="text-sm text-blanc-ci">{{ notification.message }}</p>
        <p class="text-xs text-blanc-ci-soft/80 mt-1">{{ formatDate(notification.cree_le) }}</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { apiService } from '../services/api';
import { XMarkIcon } from '@heroicons/vue/24/outline';

const emit = defineEmits(['close']);

const notifications = ref([]);

const loadNotifications = async () => {
  try {
    const response = await apiService.getNotifications();
    console.log('API response for notifications:', response);
    notifications.value = Array.isArray(response) ? response : [];
  } catch (error) {
    console.error('Erreur chargement notifications:', error);
    notifications.value = []; // Assurer que c'est un tableau en cas d'erreur
  }
};

const markAsRead = async (notification) => {
  if (!notification.est_lu) {
    try {
      await apiService.markNotificationAsRead(notification.id);
      notification.est_lu = true;
    } catch (error) {
      console.error('Erreur mise à jour notification:', error);
    }
  }
};

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleString('fr-FR');
};

const closePanel = () => {
  emit('close');
};

onMounted(() => {
  loadNotifications();
});
</script>

