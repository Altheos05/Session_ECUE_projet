<template>
  <footer class="footer-area-2 pt-32" style="background-color: rgb(18, 18, 18);">
    <div class="max-w-7xl mx-auto px-4">
      <div class="footer-top-2 text-anim mb-16">
        <h2 class="text-4xl md:text-6xl font-bold mb-6 text-white title-anim">
          Rejoignez <br> l'Excellence
        </h2>
        <p class="text-gray-400 max-w-3xl leading-relaxed footer-sub-title">
          Grâce à SubventionsCI, rejoignez la communauté où les zéros deviennent des héros, et les héros trouvent leur vocation. 
          Rejoignez l'excellence qui façonne le paysage numérique. Ici, votre parcours devient notre aventure partagée. 
          Nous aimerions avoir de vos nouvelles !
        </p>
      </div>

      <div class="footer-middle-2 grid lg:grid-cols-2 gap-8 mb-16">
        <div class="footer-location-2">
          <div class="location">
            <h3 class="text-white text-xl font-semibold mb-4">Contactez-nous</h3>
            <p class="text-gray-400">
              contact@subventionsci.gov.ci<br>
              Abidjan, Côte d'Ivoire
            </p>
          </div>
        </div>
        
        <div class="footer-subscribe-2">
          <form @submit.prevent="handleAuth" class="relative">
            <div class="flex flex-col space-y-4">
              <input 
                type="email" 
                v-model="email"
                placeholder="Entrez votre email"
                class="flex-1 bg-gray-900 border border-gray-700 text-white py-3 px-4 rounded-lg focus:outline-none focus:border-orange-ci"
              />
              <div v-if="userExists === true" class="flex flex-col space-y-4">
                <input 
                  type="password" 
                  v-model="password"
                  placeholder="Mot de passe"
                  class="flex-1 bg-gray-900 border border-gray-700 text-white py-3 px-4 rounded-lg focus:outline-none focus:border-orange-ci"
                />
              </div>
            </div>
            <button 
              type="submit" 
              class="absolute right-2 top-2 bg-orange-ci text-white px-4 py-1 rounded-lg hover:bg-orange-ci-dark transition-colors duration-300 submit"
            >
              <ArrowPathIcon class="w-5 h-5" />
            </button>
          </form>
          <div v-if="userExists === true" class="text-sm text-green-400 p-2 bg-green-900/50 rounded-md">
            Bienvenue, {{ userInfo.prenom }} ! Veuillez entrer votre mot de passe.
          </div>
          <div v-if="userExists === false && email" class="text-sm text-yellow-400 p-2 bg-yellow-900/50 rounded-md">
            Cet email n'est pas enregistré. Cliquez sur la flèche pour vous inscrire.
          </div>
        </div>
      </div>

      <div class="footer-btm-2 border-t border-gray-700 pt-8 pb-8">
        <div class="grid lg:grid-cols-2 gap-8">
          <div class="footer-copyright-2">
            <p class="text-gray-400">
              Copyright © 2024 SubventionsCI. Tous droits réservés. <br>
              <a href="#" class="text-orange-ci hover:text-orange-ci-light transition-colors duration-300">
                Politique de Confidentialité | Conditions d'Utilisation
              </a>
            </p>
          </div>
          
          <div class="footer-nav">
            <ul class="flex space-x-8 footer-menu menu-anim">
              <li><a href="#hero" class="text-gray-400 hover:text-orange-ci transition-colors duration-300">Accueil</a></li>
              <li><a href="#team" class="text-gray-400 hover:text-orange-ci transition-colors duration-300">Équipe</a></li>
              <li><a href="#about" class="text-gray-400 hover:text-orange-ci transition-colors duration-300">À propos</a></li>
              <li><a href="/contact" class="text-gray-400 hover:text-orange-ci transition-colors duration-300">Contact</a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </footer>
</template>

<script setup>
import { ref, watch } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../stores/auth';
import { apiService } from '../services/api';
import { ArrowPathIcon, UserCircleIcon, LockClosedIcon } from '@heroicons/vue/24/outline';

const email = ref('');
const password = ref('');
const userExists = ref(null); // null: non vérifié, true: existe, false: n'existe pas
const userInfo = ref(null);
const authError = ref('');
const router = useRouter();
const authStore = useAuthStore();
let debounceTimer;

watch(email, (newEmail) => {
  clearTimeout(debounceTimer);
  if (newEmail) {
    debounceTimer = setTimeout(async () => {
      try {
        const response = await apiService.checkUser(newEmail);
        userExists.value = response.exists;
        userInfo.value = response.exists ? response.user : null;
      } catch (error) {
        console.error("Erreur lors de la vérification de l'utilisateur:", error);
        userExists.value = null; // En cas d'erreur, on ne sait pas
      }
    }, 500); // Délai de 500ms après la dernière frappe
  }
});

const handleAuth = async () => {
  authError.value = '';
  if (userExists.value) {
    // Login
    try {
      await authStore.login({ email: email.value, mot_de_passe: password.value });
      const role = authStore.userRole;
      router.push(`/dashboard/${role}`);
    } catch (err) {
      authError.value = err.response?.data?.message || 'Erreur de connexion';
    }
  } else {
    // Redirect to registration
    router.push({ name: 'Register', query: { email: email.value } });
  }
};
</script>

