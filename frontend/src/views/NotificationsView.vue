<template>
  <div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Centre de Notifications</h1>

    <div class="bg-white rounded-lg shadow-sm p-6">
      <div v-if="notificationStore.loading" class="text-center">
        <p>Chargement des notifications...</p>
      </div>
      <div v-else-if="notificationStore.notifications.length === 0" class="text-center text-gray-500 py-8">
        <p>Vous n'avez aucune notification.</p>
      </div>
      <div v-else>
        <ul class="space-y-4">
          <li 
            v-for="notif in notificationStore.notifications" 
            :key="notif.id"
            class="p-4 rounded-md border-l-4"
            :class="notif.lu ? 'bg-gray-50 border-gray-300' : 'bg-orange-50 border-orange-400'"
          >
            <div class="flex justify-between items-center">
              <h3 class="font-semibold text-gray-800">{{ notif.titre }}</h3>
              <span class="text-xs text-gray-500">{{ notif.date_creation }}</span>
            </div>
            <p class="text-gray-700 mt-1">{{ notif.message }}</p>
            <button v-if="!notif.lu" @click="notificationStore.markAsRead(notif.id)" class="text-sm text-orange-600 hover:underline mt-2">Marquer comme lu</button>
          </li>
        </ul>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted } from 'vue';
import { useNotificationStore } from '@/stores/notifications';
import { useAuthStore } from '@/stores/auth';

const notificationStore = useNotificationStore();
const authStore = useAuthStore();

onMounted(() => {
  notificationStore.fetchNotifications(authStore.user?.id);
});
</script>