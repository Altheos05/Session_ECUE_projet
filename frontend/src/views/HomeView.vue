<template>
    <div class="min-h-screen bg-gray-50 overflow-x-hidden overflow-y-auto">
        <!-- Navigation -->
        <Navbar />

        <!-- Hero Section -->
        <section id="hero" class="relative pt-24 pb-12">
            <div class="container mx-auto px-4">
                <div class="grid lg:grid-cols-2 gap-8 items-center">
                    <!-- Contenu textuel à gauche -->
                    <div class="text-center lg:text-left">
                        <h1 class="text-4xl md:text-6xl font-bold mb-6 text-gray-800">
                            <span class="block">Commune de Cocody</span> 
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-500 to-green-500">Budget Participatif</span>
                        </h1>
                        <p class="text-lg text-gray-600 leading-relaxed mb-8 max-w-lg mx-auto lg:mx-0">
                            Votre voix, vos projets, votre commune. Participez activement à l'amélioration de notre cadre de vie en proposant et en votant pour les projets qui vous tiennent à cœur. Ensemble, construisons le Cocody de demain.
                        </p>
                        
                        <!-- Call to Action Buttons -->
                        <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                            <router-link to="/proposer" class="bg-orange-500 text-white px-8 py-3 rounded-full text-lg font-semibold hover:bg-orange-600 transition-transform duration-300 text-center">
                                Proposer un Projet
                            </router-link>
                            <router-link to="/projets" class="bg-gray-200 text-gray-800 px-8 py-3 rounded-full text-lg font-semibold hover:bg-gray-300 transition-transform duration-300 text-center">
                                Voir les Projets
                            </router-link>
                        </div>
                    </div>

                    <!-- Image à droite -->
                    <div class="relative h-[450px] hidden lg:block">
                         <div class="absolute inset-0 bg-gradient-to-tr from-green-200 to-orange-200 rounded-full blur-2xl opacity-50"></div>
                         <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/a5/Poste_de_p%C3%A9age_de_Cocody_1.jpg/1280px-Poste_de_p%C3%A9age_de_Cocody_1.jpg" alt="Image de la commune de Cocody" class="absolute inset-0 w-full h-full object-cover rounded-2xl shadow-xl transform rotate-3">
                    </div>
                </div>
            </div>
        </section>

        <!-- How it works Section -->
        <section id="process" class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 text-center">
                <h2 class="text-3xl font-bold text-gray-800 mb-2">Comment ça marche ?</h2>
                <p class="text-gray-600 mb-12">Participer est simple et se fait en 4 étapes clés.</p>
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <!-- Step 1 -->
                    <div class="p-6 border border-gray-200 rounded-lg">
                        <div class="w-16 h-16 bg-orange-100 text-orange-500 rounded-full flex items-center justify-center mx-auto mb-4">
                            <UserPlusIcon class="w-8 h-8" />
                        </div>
                        <h3 class="text-xl font-semibold mb-2">1. Inscrivez-vous</h3>
                        <p class="text-gray-600">Créez votre compte citoyen en quelques clics et faites-le valider pour participer.</p>
                    </div>
                    <!-- Step 2 -->
                    <div class="p-6 border border-gray-200 rounded-lg">
                        <div class="w-16 h-16 bg-green-100 text-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                            <LightBulbIcon class="w-8 h-8" />
                        </div>
                        <h3 class="text-xl font-semibold mb-2">2. Proposez</h3>
                        <p class="text-gray-600">Soumettez vos idées et projets pour améliorer la vie dans notre commune.</p>
                    </div>
                    <!-- Step 3 -->
                    <div class="p-6 border border-gray-200 rounded-lg">
                        <div class="w-16 h-16 bg-orange-100 text-orange-500 rounded-full flex items-center justify-center mx-auto mb-4">
                            <CheckBadgeIcon class="w-8 h-8" />
                        </div>
                        <h3 class="text-xl font-semibold mb-2">3. Votez</h3>
                        <p class="text-gray-600">Votez pour les projets que vous souhaitez voir se réaliser et mobilisez votre entourage.</p>
                    </div>
                    <!-- Step 4 -->
                    <div class="p-6 border border-gray-200 rounded-lg">
                        <div class="w-16 h-16 bg-green-100 text-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                            <BuildingLibraryIcon class="w-8 h-8" />
                        </div>
                        <h3 class="text-xl font-semibold mb-2">4. Réalisez</h3>
                        <p class="text-gray-600">Suivez la mise en œuvre des projets validés par la municipalité grâce à votre participation.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Team Section -->
        <section id="team" class="py-20 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 text-center">
                <h2 class="text-3xl font-bold text-gray-800 mb-12">Une Initiative Étudiante</h2>
                <div class="grid md:grid-cols-3 gap-8 max-w-4xl mx-auto">
                    <div class="text-center">
                        <div class="w-32 h-32 bg-gray-200 rounded-full mx-auto mb-4 flex items-center justify-center">
                            <UserCircleIcon class="w-20 h-20 text-gray-400"/>
                        </div>
                        <h3 class="text-xl font-semibold">Kouadio Samuel Ange</h3>
                        <p class="text-gray-500">Développeur Full-Stack</p>
                    </div>
                    <div class="text-center">
                        <div class="w-32 h-32 bg-gray-200 rounded-full mx-auto mb-4 flex items-center justify-center">
                            <UserCircleIcon class="w-20 h-20 text-gray-400"/>
                        </div>
                        <h3 class="text-xl font-semibold">Koffi Emi Ange Marshall</h3>
                        <p class="text-gray-500">Chef de Projet & UI/UX Designer</p>
                    </div>
                    <div class="text-center">
                        <div class="w-32 h-32 bg-gray-200 rounded-full mx-auto mb-4 flex items-center justify-center">
                            <UserCircleIcon class="w-20 h-20 text-gray-400"/>
                        </div>
                        <h3 class="text-xl font-semibold">Adouko Ange Sylva</h3>
                        <p class="text-gray-500">Spécialiste Backend & Base de données</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Final CTA Section -->
        <section class="py-20 bg-white">
            <div class="max-w-4xl mx-auto text-center px-4">
                <h2 class="text-4xl font-bold text-gray-800 mb-6">Prêt à transformer Cocody ?</h2>
                <p class="text-lg text-gray-600 mb-8">
                    Créez un compte dès maintenant pour soumettre votre premier projet ou pour soutenir les initiatives qui façonneront l'avenir de notre commune.
                </p>
                <router-link to="/auth" class="bg-green-500 text-white px-10 py-4 rounded-full text-xl font-semibold hover:bg-green-600 transition-transform duration-300">
                    Je participe !
                </router-link>
            </div>
        </section>
    </div>
</template>

<script setup>
import Navbar from '@/components/Navbar.vue'
import {
    UserPlusIcon,
    LightBulbIcon,
    CheckBadgeIcon,
    BuildingLibraryIcon,
    UserCircleIcon
} from "@heroicons/vue/24/outline";

// Les données des créateurs ont été mises à jour directement dans le template.
</script>

<style scoped>
/* Les styles sont principalement gérés par Tailwind CSS. */
.text-gradient-ci {
  background-image: linear-gradient(45deg, #F77F00, #009B3A);
}
</style>