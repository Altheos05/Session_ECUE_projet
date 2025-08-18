<template>
  <div class="min-h-screen flex flex-col items-center justify-center bg-gray-50 px-4">
    <div class="max-w-lg w-full text-center">
      <div class="w-24 h-24 bg-yellow-100 text-yellow-500 rounded-full flex items-center justify-center mx-auto mb-6">
        <ClockIcon class="w-12 h-12" />
      </div>
      <h1 class="text-3xl font-bold text-gray-800">Compte en attente de validation</h1>
      <p class="text-gray-600 mt-4">
        Merci pour votre inscription. Vos documents sont en cours de vérification par les services de la municipalité.
        Vous recevrez une notification dès que votre compte sera activé.
      </p>
      <p class="text-gray-600 mt-2">
        En attendant, seul votre centre de notifications est accessible.
      </p>
      <div class="mt-8 space-x-4">
        <router-link to="/notifications" class="bg-gray-200 text-gray-800 px-6 py-3 rounded-full font-semibold hover:bg-gray-300 transition-colors duration-300">
          Voir mes notifications
        </router-link>
        <button @click="handleLogout" class="bg-red-500 text-white px-6 py-3 rounded-full font-semibold hover:bg-red-600 transition-colors duration-300">
          Se déconnecter
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useAuthStore } from '@/stores/auth'
import { useRouter } from 'vue-router'
import { ClockIcon } from "@heroicons/vue/24/outline";

const authStore = useAuthStore()
const router = useRouter()

const handleLogout = () => {
  authStore.logout()
  router.push('/')
}
</script>