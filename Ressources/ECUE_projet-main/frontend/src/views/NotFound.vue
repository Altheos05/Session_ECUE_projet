<template>
    <div class="min-h-screen light-theme overflow-x-hidden overflow-y-auto">
        <!-- Navigation -->
        <nav class="sticky top-0 w-full shadow-lg backdrop-blur-md z-50" style="background-color: rgb(18, 18, 18); border-bottom: 1px solid rgb(29, 29, 29);">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between py-4">
                    <!-- Logo -->
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-r from-orange-ci to-vert-ci rounded-lg pulse-glow-orange"></div>
                        <router-link to="/" class="text-2xl font-bold text-white">SubventionsCI</router-link>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="flex space-x-4">
                        <router-link to="/login" class="btn-secondary-orange">Connexion</router-link>
                        <router-link to="/register" class="btn-primary-orange">Inscription</router-link>
                    </div>
                </div>
            </div>
        </nav>

        <!-- 404 Section -->
        <section class="hero-section-subventions">
            <div class="container mx-auto px-4 py-20">
                <div class="text-center max-w-4xl mx-auto">
                    <div class="mb-12">
                        <h1 class="title creative text-8xl md:text-9xl font-bold mb-8 text-gradient-ci">
                            404
                        </h1>
                        <h2 class="text-4xl md:text-6xl font-bold mb-6 light-text">
                            Page non trouvée
                        </h2>
                    </div>
                    
                    <p class="text-xl light-text-soft leading-relaxed mb-12 animate_content">
                        Oups ! Il semble que la page que vous recherchez n'existe pas ou a été déplacée. 
                        Nous vous invitons à retourner à l'accueil ou à explorer nos autres sections.
                    </p>

                    <!-- Navigation alternatives -->
                    <div class="grid md:grid-cols-3 gap-8 mb-12">
                        <div class="light-card p-6 rounded-xl text-center hover:scale-105 transition-all duration-300 fade_bottom">
                            <div class="w-16 h-16 bg-gradient-to-r from-orange-ci to-vert-ci rounded-full flex items-center justify-center mx-auto mb-4">
                                <HomeIcon class="w-8 h-8 text-white" />
                            </div>
                            <h3 class="text-lg font-semibold mb-2 light-text">Accueil</h3>
                            <p class="text-sm light-text-soft mb-4">Retourner à la page principale</p>
                            <router-link to="/" class="btn-secondary-orange px-4 py-2 text-sm rounded-lg">
                                Aller à l'accueil
                            </router-link>
                        </div>

                        <div class="light-card p-6 rounded-xl text-center hover:scale-105 transition-all duration-300 fade_bottom" style="animation-delay: 0.1s;">
                            <div class="w-16 h-16 bg-gradient-to-r from-vert-ci to-orange-ci rounded-full flex items-center justify-center mx-auto mb-4">
                                <InformationCircleIcon class="w-8 h-8 text-white" />
                            </div>
                            <h3 class="text-lg font-semibold mb-2 light-text">À propos</h3>
                            <p class="text-sm light-text-soft mb-4">En savoir plus sur SubventionsCI</p>
                            <router-link to="/about" class="btn-secondary-orange px-4 py-2 text-sm rounded-lg">
                                Découvrir
                            </router-link>
                        </div>

                        <div class="light-card p-6 rounded-xl text-center hover:scale-105 transition-all duration-300 fade_bottom" style="animation-delay: 0.2s;">
                            <div class="w-16 h-16 bg-gradient-to-r from-orange-ci to-vert-ci rounded-full flex items-center justify-center mx-auto mb-4">
                                <ChatBubbleLeftRightIcon class="w-8 h-8 text-white" />
                            </div>
                            <h3 class="text-lg font-semibold mb-2 light-text">Contact</h3>
                            <p class="text-sm light-text-soft mb-4">Besoin d'aide ? Contactez-nous</p>
                            <router-link to="/contact" class="btn-secondary-orange px-4 py-2 text-sm rounded-lg">
                                Nous contacter
                            </router-link>
                        </div>
                    </div>

                    <!-- Bouton principal -->
                    <div class="btn_wrapper">
                        <router-link to="/" class="btn-primary-orange px-8 py-4 rounded-full text-lg font-semibold hover:scale-105 transition-transform duration-300">
                            Retour à l'accueil
                        </router-link>
                    </div>
                </div>
            </div>

            <!-- Shape decorative -->
            <div class="absolute right-40 top-60 w-32 h-32 opacity-20">
                <div class="w-full h-full bg-gradient-to-r from-orange-ci to-vert-ci rounded-full blur-xl float-animation shape-1"></div>
            </div>
        </section>

        <!-- Footer simplifié -->
        <footer class="footer-area-2 pt-32" style="background-color: rgb(18, 18, 18);">
            <div class="max-w-7xl mx-auto px-4">
                <div class="footer-btm-2 border-t border-gray-700 pt-8 pb-8">
                    <div class="grid lg:grid-cols-2 gap-8">
                        <div class="footer-copyright-2">
                            <p class="text-gray-400">
                                Copyright © 2024 SubventionsCI. Tous droits réservés.
                            </p>
                        </div>
                        
                        <div class="footer-nav">
                            <ul class="flex space-x-8 footer-menu menu-anim">
                                <li><router-link to="/" class="text-gray-400 hover:text-orange-ci transition-colors duration-300">Accueil</router-link></li>
                                <li><router-link to="/about" class="text-gray-400 hover:text-orange-ci transition-colors duration-300">À propos</router-link></li>
                                <li><router-link to="/contact" class="text-gray-400 hover:text-orange-ci transition-colors duration-300">Contact</router-link></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</template>

<script setup>
import {
    HomeIcon,
    InformationCircleIcon,
    ChatBubbleLeftRightIcon,
} from "@heroicons/vue/24/outline";
</script>
