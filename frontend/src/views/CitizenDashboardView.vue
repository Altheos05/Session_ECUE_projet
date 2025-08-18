<template>
  <div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-2">Bienvenue, {{ authStore.userName }} !</h1>
    <p class="text-gray-600 mb-8">Votre espace citoyen pour transformer Cocody.</p>

    <!-- Cartes d'action rapide -->
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
      <!-- Proposer un projet -->
      <router-link to="/proposer" class="block p-6 bg-white rounded-lg shadow-sm hover:shadow-lg transition-shadow">
        <LightBulbIcon class="w-12 h-12 text-orange-500 mb-4" />
        <h2 class="text-xl font-semibold text-gray-800">Proposer un Projet</h2>
        <p class="text-gray-600 mt-1">Vous avez une idée ? Partagez-la avec la communauté.</p>
      </router-link>

      <!-- Voir les projets -->
      <router-link to="/projets" class="block p-6 bg-white rounded-lg shadow-sm hover:shadow-lg transition-shadow">
        <BuildingLibraryIcon class="w-12 h-12 text-green-500 mb-4" />
        <h2 class="text-xl font-semibold text-gray-800">Voir les Projets</h2>
        <p class="text-gray-600 mt-1">Découvrez et votez pour les projets soumis par d'autres citoyens.</p>
      </router-link>

      <!-- Mon profil -->
      <router-link to="/profil" class="block p-6 bg-white rounded-lg shadow-sm hover:shadow-lg transition-shadow">
        <UserCircleIcon class="w-12 h-12 text-gray-500 mb-4" />
        <h2 class="text-xl font-semibold text-gray-800">Mon Profil</h2>
        <p class="text-gray-600 mt-1">Mettez à jour vos informations personnelles.</p>
      </router-link>
    </div>

    <!-- Section Mes Projets Récents -->
    <div class="mt-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Mes Projets Soumis</h2>
        <div class="bg-white rounded-lg shadow-sm p-6">
            <!-- La liste des projets de l'utilisateur sera affichée ici -->
            <p class="text-gray-500">Vous n'avez pas encore soumis de projet.</p>
        </div>
    </div>

  </div>
</template>

<script setup>
import { useAuthStore } from '@/stores/auth';
import { LightBulbIcon, BuildingLibraryIcon, UserCircleIcon } from "@heroicons/vue/24/outline";

const authStore = useAuthStore();
</script>