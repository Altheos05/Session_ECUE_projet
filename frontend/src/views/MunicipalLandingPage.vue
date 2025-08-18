<template>
    <div class="design-showcase">
        <!-- Header avec glassmorphism -->
        <header class="glass-navbar sticky top-0 z-50">
            <div class="container mx-auto px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-orange-ci to-vert-ci rounded-xl flex items-center justify-center">
                            <i class="bi bi-bank2 text-white text-xl"></i>
                        </div>
                        <div>
                            <h1 class="heading-widget text-white">Budget Participatif Municipal</h1>
                            <p class="text-micro text-white/70">Abidjan - Côte d'Ivoire</p>
                        </div>
                    </div>
                    
                    <nav class="hidden md:flex items-center gap-8">
                        <a href="#process" class="text-white/80 hover:text-white transition-colors">Processus</a>
                        <a href="#services" class="text-white/80 hover:text-white transition-colors">Services</a>
                        <a href="#team" class="text-white/80 hover:text-white transition-colors">Équipe</a>
                        <router-link to="/auth" class="btn-creative">
                            <i class="bi bi-person-circle me-2"></i>
                            Se Connecter
                        </router-link>
                    </nav>
                </div>
            </div>
        </header>

        <!-- Section Hero avec animations et images dans cadres -->
        <section class="relative min-h-screen flex items-center overflow-hidden">
            <!-- Patterns africains en arrière-plan -->
            <div class="pattern-kente absolute inset-0"></div>
            <div class="morphing-shape absolute top-20 right-20 w-64 h-64 opacity-20"></div>
            
            <div class="container mx-auto px-6 relative z-10">
                <div class="grid lg:grid-cols-2 gap-16 items-center">
                    <div class="space-y-8">
                        <h1 class="heading-hero text-gradient-animated">
                            <span class="block">Participez</span>
                            <span class="block">Décidez</span>
                            <span class="block">Transformez</span>
                        </h1>
                        <p class="text-lead">
                            Proposez vos projets, votez pour ceux qui vous tiennent à cœur et suivez la réalisation 
                            des initiatives citoyennes dans votre commune d'Abidjan. Ensemble, construisons l'avenir 
                            de notre territoire avec un budget participatif transparent et démocratique.
                        </p>
                        
                        <!-- Statistiques avec glassmorphism -->
                        <div class="grid grid-cols-3 gap-6">
                            <div class="glass-card p-6 text-center hover-lift">
                                <div class="stat-number-typography text-gradient-primary">{{ formatBudget(stats.budget) }}</div>
                                <div class="stat-label-typography">Budget FCFA</div>
                            </div>
                            <div class="glass-card p-6 text-center hover-lift">
                                <div class="stat-number-typography text-gradient-primary">{{ stats.projets }}</div>
                                <div class="stat-label-typography">Projets</div>
                            </div>
                            <div class="glass-card p-6 text-center hover-lift">
                                <div class="stat-number-typography text-gradient-primary">{{ stats.citoyens }}</div>
                                <div class="stat-label-typography">Citoyens</div>
                            </div>
                        </div>
                        
                        <!-- Boutons créatifs -->
                        <div class="flex flex-wrap gap-4">
                            <router-link to="/auth" class="btn-creative btn-lg ripple-effect">
                                <i class="bi bi-person-plus me-2"></i>
                                Rejoindre la Plateforme
                            </router-link>
                            <a href="#process" class="btn-wave btn-lg">
                                <i class="bi bi-arrow-down me-2"></i>
                                Découvrir le Processus
                            </a>
                        </div>
                    </div>
                    
                    <!-- Visualisation avec images dans cadres contournés -->
                    <div class="relative">
                        <!-- Image principale avec cadre glassmorphism -->
                        <div class="image-frame-glass mb-8">
                            <div class="image-content">
                                <img 
                                    src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=500&h=400&fit=crop&crop=center" 
                                    alt="Vue aérienne d'Abidjan - Développement urbain"
                                    class="w-full h-64 object-cover"
                                />
                                <div class="project-image-overlay">
                                    <h3 class="text-xl font-bold mb-2">Abidjan 2030</h3>
                                    <p class="text-sm opacity-90">Vision de développement urbain durable</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Galerie d'images avec cadres créatifs -->
                        <div class="grid grid-cols-3 gap-4">
                            <!-- Cadre hexagonal -->
                            <div class="image-frame-hexagon">
                                <div class="image-content">
                                    <img 
                                        src="https://images.unsplash.com/photo-1497486751825-1233686d5d80?w=200&h=200&fit=crop&crop=center" 
                                        alt="École moderne en Côte d'Ivoire"
                                    />
                                </div>
                            </div>
                            
                            <!-- Cadre circulaire animé -->
                            <div class="image-frame-circle">
                                <div class="image-content">
                                    <img 
                                        src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?w=200&h=200&fit=crop&crop=center" 
                                        alt="Centre de santé communautaire"
                                    />
                                </div>
                            </div>
                            
                            <!-- Cadre avec effet glow -->
                            <div class="image-frame-glow">
                                <img 
                                    src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=200&h=200&fit=crop&crop=center" 
                                    alt="Infrastructure routière moderne"
                                    class="w-full h-32 object-cover rounded-lg"
                                />
                            </div>
                        </div>
                        
                        <!-- Éléments flottants avec avatars -->
                        <div class="absolute inset-0">
                            <div class="avatar-frame avatar-frame-status floating-complex absolute top-10 left-10">
                                <div class="avatar-content">
                                    <img 
                                        src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=80&h=80&fit=crop&crop=face" 
                                        alt="Citoyen engagé"
                                    />
                                </div>
                            </div>
                            <div class="avatar-frame avatar-frame-status floating-complex absolute bottom-20 right-10" style="animation-delay: 1s;">
                                <div class="avatar-content">
                                    <img 
                                        src="https://images.unsplash.com/photo-1494790108755-2616c9c6b8b7?w=80&h=80&fit=crop&crop=face" 
                                        alt="Représentante municipale"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Video/Image Section -->
        <section class="video-area about-img py-16">
            <div class="max-w-7xl mx-auto px-4">
                <PlaceholderImage 
                  text="Commune d'Abidjan - Budget Participatif" 
                  height="384px"
                  class="w-full object-cover rounded-2xl shadow-2xl zoom-in transform hover:scale-105 transition-transform duration-500"
                  icon="bi bi-building"
                />
            </div>
        </section>

        <!-- Process Section avec design moderne -->
        <section id="process" class="py-20 bg-gray-50">
            <div class="container mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="heading-section mb-6">Les 4 Étapes pour Participer</h2>
                    <p class="text-lead max-w-3xl mx-auto">
                        Découvrez comment participer activement au développement de votre commune 
                        à travers notre processus démocratique transparent
                    </p>
                </div>
                
                <!-- Filtres avec neumorphism -->
                <div class="flex justify-center mb-12">
                    <div class="neuro-card p-2 inline-flex gap-2">
                        <router-link to="/auth" class="neuro-button px-6 py-3 bg-orange-ci text-white">
                            <i class="bi bi-person-plus me-2"></i>
                            Rejoindre
                        </router-link>
                        <a href="#services" class="neuro-button px-6 py-3">
                            <i class="bi bi-eye me-2"></i>
                            Services
                        </a>
                    </div>
                </div>

                <!-- Grid de processus avec design moderne -->
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="neuro-card p-8 text-center hover-lift">
                        <div class="w-16 h-16 mx-auto mb-4 neuro-button rounded-full flex items-center justify-center">
                            <span class="text-2xl font-bold text-orange-ci">1</span>
                        </div>
                        <h3 class="heading-widget mb-4 text-orange-ci">Inscription</h3>
                        <p class="text-body-enhanced mb-4">
                            Créez votre compte avec vos justificatifs (CNI et facture d'électricité) 
                            pour validation par la municipalité.
                        </p>
                        <div class="image-frame-circle mx-auto" style="width: 80px; height: 80px;">
                            <div class="image-content">
                                <img 
                                    src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=80&h=80&fit=crop&crop=face" 
                                    alt="Inscription citoyen"
                                />
                            </div>
                        </div>
                    </div>
                    
                    <div class="neuro-card p-8 text-center hover-lift">
                        <div class="w-16 h-16 mx-auto mb-4 neuro-button rounded-full flex items-center justify-center">
                            <span class="text-2xl font-bold text-vert-ci">2</span>
                        </div>
                        <h3 class="heading-widget mb-4 text-vert-ci">Proposition</h3>
                        <p class="text-body-enhanced mb-4">
                            Soumettez vos idées de projets pour améliorer votre quartier 
                            et votre commune.
                        </p>
                        <div class="image-frame-hexagon mx-auto" style="width: 80px; height: 80px;">
                            <div class="image-content">
                                <img 
                                    src="https://images.unsplash.com/photo-1497486751825-1233686d5d80?w=80&h=80&fit=crop&crop=center" 
                                    alt="Proposition projet"
                                />
                            </div>
                        </div>
                    </div>
                    
                    <div class="neuro-card p-8 text-center hover-lift">
                        <div class="w-16 h-16 mx-auto mb-4 neuro-button rounded-full flex items-center justify-center">
                            <span class="text-2xl font-bold text-orange-ci">3</span>
                        </div>
                        <h3 class="heading-widget mb-4 text-orange-ci">Vote</h3>
                        <p class="text-body-enhanced mb-4">
                            Votez pour les projets qui vous semblent prioritaires 
                            dans la limite du budget alloué.
                        </p>
                        <div class="image-frame-glow mx-auto" style="width: 80px; height: 80px;">
                            <img 
                                src="https://images.unsplash.com/photo-1494790108755-2616c9c6b8b7?w=80&h=80&fit=crop&crop=face" 
                                alt="Vote démocratique"
                                class="w-full h-full object-cover rounded-lg"
                            />
                        </div>
                    </div>
                    
                    <div class="neuro-card p-8 text-center hover-lift">
                        <div class="w-16 h-16 mx-auto mb-4 neuro-button rounded-full flex items-center justify-center">
                            <span class="text-2xl font-bold text-vert-ci">4</span>
                        </div>
                        <h3 class="heading-widget mb-4 text-vert-ci">Réalisation</h3>
                        <p class="text-body-enhanced mb-4">
                            Suivez la mise en œuvre des projets sélectionnés 
                            et leur impact sur votre commune.
                        </p>
                        <div class="image-frame-circle mx-auto" style="width: 80px; height: 80px;">
                            <div class="image-content">
                                <img 
                                    src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=80&h=80&fit=crop&crop=center" 
                                    alt="Réalisation projet"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shape decorative -->
            <div class="absolute left-20 bottom-20 w-24 h-24 opacity-10">
                <div class="w-full h-full bg-gradient-to-r from-vert-ci to-orange-ci rounded-full blur-lg shape-1"></div>
            </div>
        </section>

        <!-- Services Section avec design moderne -->
        <section id="services" class="py-20">
            <div class="container mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="heading-section mb-6">Nos Services</h2>
                    <p class="text-lead max-w-3xl mx-auto">
                        Découvrez nos services innovants pour une participation citoyenne 
                        moderne et transparente
                    </p>
                </div>
                
                <div class="grid md:grid-cols-2 gap-8">
                    <div 
                        v-for="(service, index) in services" 
                        :key="index"
                        class="project-card-premium interactive-card hover-lift"
                    >
                        <div class="project-image-frame">
                            <img 
                                :src="service.imageUrl" 
                                :alt="service.title"
                                class="w-full h-full object-cover"
                            />
                            <div class="absolute top-4 right-4">
                                <div class="glass-card p-2">
                                    <i :class="service.icon + ' text-white text-xl'"></i>
                                </div>
                            </div>
                            <div class="project-image-overlay">
                                <h3 class="text-xl font-bold mb-2">{{ service.title }}</h3>
                                <p class="text-sm opacity-90">{{ service.subtitle }}</p>
                            </div>
                        </div>
                        
                        <div class="project-card-content">
                            <p class="project-card-description-premium mb-4">{{ service.description }}</p>
                            
                            <ul class="space-y-2 mb-6">
                                <li
                                    v-for="feature in service.features"
                                    :key="feature"
                                    class="flex items-center text-body-enhanced"
                                >
                                    <div class="w-2 h-2 bg-orange-ci rounded-full mr-3"></div>
                                    {{ feature }}
                                </li>
                            </ul>
                        </div>
                        
                        <div class="project-card-footer-premium">
                            <button class="btn-magnetic text-orange-ci hover:text-orange-ci-dark">
                                <i class="bi bi-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Statistics Section avec design moderne -->
        <section class="py-20" style="background: #f0f0f3;">
            <div class="container mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="heading-section">Nos Réalisations</h2>
                    <p class="text-lead">Des chiffres qui témoignent de notre impact sur Abidjan</p>
                </div>
                
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="neuro-card p-8 text-center">
                        <div class="w-16 h-16 mx-auto mb-4 neuro-button rounded-full flex items-center justify-center">
                            <i class="bi bi-lightbulb-fill text-orange-ci text-2xl"></i>
                        </div>
                        <div class="stat-number-typography text-gradient-primary">{{ stats.projets }}+</div>
                        <div class="stat-label-typography">Projets Soumis</div>
                    </div>
                    
                    <div class="neuro-card p-8 text-center">
                        <div class="w-16 h-16 mx-auto mb-4 neuro-button rounded-full flex items-center justify-center">
                            <i class="bi bi-people-fill text-vert-ci text-2xl"></i>
                        </div>
                        <div class="stat-number-typography text-gradient-primary">{{ stats.citoyens }}+</div>
                        <div class="stat-label-typography">Citoyens Inscrits</div>
                    </div>
                    
                    <div class="neuro-card p-8 text-center">
                        <div class="w-16 h-16 mx-auto mb-4 neuro-button rounded-full flex items-center justify-center">
                            <i class="bi bi-currency-exchange text-orange-ci text-2xl"></i>
                        </div>
                        <div class="stat-number-typography text-gradient-primary">{{ formatBudget(stats.budget) }}</div>
                        <div class="stat-label-typography">Budget Alloué</div>
                    </div>
                    
                    <div class="neuro-card p-8 text-center">
                        <div class="w-16 h-16 mx-auto mb-4 neuro-button rounded-full flex items-center justify-center">
                            <i class="bi bi-geo-alt text-vert-ci text-2xl"></i>
                        </div>
                        <div class="stat-number-typography text-gradient-primary">{{ stats.quartiers }}</div>
                        <div class="stat-label-typography">Quartiers Participants</div>
                    </div>
                </div>
                
                <!-- Image avec cadre glassmorphism -->
                <div class="mt-16 max-w-4xl mx-auto">
                    <div class="image-frame-glass">
                        <div class="image-content">
                            <img 
                                src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=800&h=400&fit=crop&crop=center" 
                                alt="Statistiques Budget Participatif - Vue d'Abidjan"
                                class="w-full h-64 object-cover"
                            />
                            <div class="project-image-overlay">
                                <h3 class="text-2xl font-bold mb-2">Impact sur Abidjan</h3>
                                <p class="opacity-90">Transformation urbaine grâce à la participation citoyenne</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Team Section avec design moderne -->
        <section id="team" class="py-20">
            <div class="container mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="heading-section mb-6">Notre Équipe</h2>
                    <p class="text-lead max-w-3xl mx-auto">
                        Notre équipe de développement allie expertise technique et connaissance du contexte municipal ivoirien. 
                        Nous nous engageons à créer des solutions qui renforcent la démocratie participative et 
                        améliorent la gouvernance locale à Abidjan.
                    </p>
                </div>
                
                <div class="grid md:grid-cols-3 gap-8">
                    <div
                        v-for="(expert, index) in experts"
                        :key="index"
                        class="project-card-premium interactive-card hover-lift"
                    >
                        <div class="project-image-frame">
                            <img 
                                :src="expert.imageUrl" 
                                :alt="expert.name"
                                class="w-full h-full object-cover"
                            />
                            <div class="absolute top-4 right-4">
                                <div class="glass-card p-2">
                                    <i class="bi bi-person-badge text-white text-xl"></i>
                                </div>
                            </div>
                            <div class="project-image-overlay">
                                <h3 class="text-xl font-bold mb-2">{{ expert.name }}</h3>
                                <p class="text-sm opacity-90">{{ expert.role }}</p>
                            </div>
                        </div>
                        
                        <div class="project-card-content">
                            <p class="project-card-description-premium mb-4">{{ expert.specialty }}</p>
                            
                            <div class="flex items-center gap-4 mb-4">
                                <div class="avatar-frame" style="width: 50px; height: 50px;">
                                    <div class="avatar-content">
                                        <img :src="expert.imageUrl" :alt="expert.name" />
                                    </div>
                                </div>
                                <div>
                                    <div class="text-sm font-medium">{{ expert.name }}</div>
                                    <div class="text-xs text-orange-ci">{{ expert.title }}</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="project-card-footer-premium">
                            <button class="btn-magnetic text-orange-ci hover:text-orange-ci-dark">
                                <i class="bi bi-linkedin"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Partners Section avec design moderne -->
        <section class="py-20 bg-gray-50">
            <div class="container mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="heading-section mb-6">Partenaires Institutionnels</h2>
                    <p class="text-lead max-w-3xl mx-auto">
                        Nos partenaires institutionnels qui soutiennent la démocratie participative à Abidjan
                    </p>
                </div>
                
                <div class="grid md:grid-cols-3 lg:grid-cols-6 gap-8">
                    <div class="neuro-card p-6 text-center hover-lift">
                        <div class="w-16 h-16 mx-auto mb-4 neuro-button rounded-full flex items-center justify-center">
                            <i class="bi bi-building text-orange-ci text-2xl"></i>
                        </div>
                        <h3 class="heading-widget mb-2">Mairie d'Abidjan</h3>
                    </div>
                    
                    <div class="neuro-card p-6 text-center hover-lift">
                        <div class="w-16 h-16 mx-auto mb-4 neuro-button rounded-full flex items-center justify-center">
                            <i class="bi bi-people text-vert-ci text-2xl"></i>
                        </div>
                        <h3 class="heading-widget mb-2">Communes</h3>
                    </div>
                    
                    <div class="neuro-card p-6 text-center hover-lift">
                        <div class="w-16 h-16 mx-auto mb-4 neuro-button rounded-full flex items-center justify-center">
                            <i class="bi bi-file-text text-orange-ci text-2xl"></i>
                        </div>
                        <h3 class="heading-widget mb-2">Services Publics</h3>
                    </div>
                    
                    <div class="neuro-card p-6 text-center hover-lift">
                        <div class="w-16 h-16 mx-auto mb-4 neuro-button rounded-full flex items-center justify-center">
                            <i class="bi bi-bar-chart text-vert-ci text-2xl"></i>
                        </div>
                        <h3 class="heading-widget mb-2">Associations</h3>
                    </div>
                    
                    <div class="neuro-card p-6 text-center hover-lift">
                        <div class="w-16 h-16 mx-auto mb-4 neuro-button rounded-full flex items-center justify-center">
                            <i class="bi bi-shield-check text-orange-ci text-2xl"></i>
                        </div>
                        <h3 class="heading-widget mb-2">ONG</h3>
                    </div>
                    
                    <div class="neuro-card p-6 text-center hover-lift">
                        <div class="w-16 h-16 mx-auto mb-4 neuro-button rounded-full flex items-center justify-center">
                            <i class="bi bi-gear text-vert-ci text-2xl"></i>
                        </div>
                        <h3 class="heading-widget mb-2">Organisations</h3>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="cta-area py-20 px-4">
            <div class="max-w-7xl mx-auto text-center">
                <p class="text-lg text-orange-ci font-medium mb-4 cta-sub-title">Prêt à participer au développement de votre commune ?</p>
                <h2 class="text-4xl md:text-6xl font-bold mb-8 light-text title-anim cta-title">
                    Rejoignez les citoyens qui façonnent l'avenir d'Abidjan
                </h2>
                <p class="text-lg light-text-soft mb-8 max-w-2xl mx-auto">
                    Découvrez comment vous pouvez contribuer aux décisions budgétaires de votre commune 
                    et voir vos idées se concrétiser pour améliorer votre cadre de vie.
                </p>
                <div class="btn_wrapper flex flex-col sm:flex-row gap-4 justify-center">
                    <router-link to="/auth" class="btn-primary-orange px-8 py-4 rounded-full text-lg font-semibold hover:scale-105 transition-transform duration-300 wc-btn-primary btn-hover btn-item">
                        Commencer maintenant
                        <i class="bi bi-arrow-right ms-2"></i>
                    </router-link>
                    <a href="#process" class="btn-outline-orange px-8 py-4 rounded-full text-lg font-semibold hover:scale-105 transition-transform duration-300">
                        En savoir plus
                    </a>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <DynamicAuthFooter />
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import Navbar from '@/components/Navbar.vue'
import DynamicAuthFooter from '@/components/DynamicAuthFooter.vue'
import PlaceholderImage from '@/components/PlaceholderImage.vue'
import ServiceIcon from '@/components/ServiceIcon.vue'
import { statistiquesAPI, projetsAPI } from '@/services/api'

const router = useRouter()

// État réactif pour les statistiques
const stats = ref({
    projets: 0,
    citoyens: 0,
    budget: 0,
    quartiers: 0
})

const services = [
    {
        title: "Soumission de Projets",
        subtitle: "Proposez vos idées",
        description: "Proposez vos idées d'amélioration pour votre quartier et votre commune avec notre interface moderne et intuitive.",
        icon: "bi bi-lightbulb-fill",
        features: ["Formulaire simplifié", "Validation automatique", "Suivi en temps réel"],
        imageUrl: "https://images.unsplash.com/photo-1497486751825-1233686d5d80?w=400&h=250&fit=crop&crop=center"
    },
    {
        title: "Vote Démocratique", 
        subtitle: "Participez aux décisions",
        description: "Participez au choix des projets prioritaires par un vote transparent et démocratique.",
        icon: "bi bi-hand-thumbs-up-fill",
        features: ["Interface intuitive", "Contraintes budgétaires", "Résultats transparents"],
        imageUrl: "https://images.unsplash.com/photo-1494790108755-2616c9c6b8b7?w=400&h=250&fit=crop&crop=face"
    },
    {
        title: "Suivi en Temps Réel",
        subtitle: "Suivez les réalisations",
        description: "Suivez l'avancement des projets sélectionnés jusqu'à leur réalisation complète.",
        icon: "bi bi-list-check",
        features: ["Notifications automatiques", "Étapes détaillées", "Photos de progression"],
        imageUrl: "https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=250&fit=crop&crop=center"
    },
    {
        title: "Transparence Budgétaire",
        subtitle: "Consultez les finances",
        description: "Consultez l'utilisation détaillée du budget participatif municipal en toute transparence.",
        icon: "bi bi-pie-chart-fill",
        features: ["Graphiques interactifs", "Données en temps réel", "Rapports détaillés"],
        imageUrl: "https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?w=400&h=250&fit=crop&crop=center"
    }
]

const experts = [
    {
        name: "Kouadio Samuel Ange",
        role: "Chef de Projet & Développeur Principal",
        specialty: "Architecture Technique | Solutions Municipales",
        title: "Lead Developer",
        imageUrl: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=250&fit=crop&crop=face"
    },
    {
        name: "Koffi Emi Ange Marshall",
        role: "Développeur Frontend & UX Designer",
        specialty: "Interface Utilisateur | Expérience Citoyenne",
        title: "Frontend Developer",
        imageUrl: "https://images.unsplash.com/photo-1494790108755-2616c9c6b8b7?w=400&h=250&fit=crop&crop=face"
    },
    {
        name: "Adouko Ange Sylva",
        role: "Développeur Backend & Analyste",
        specialty: "Systèmes Distribués | Gouvernance Numérique",
        title: "Backend Developer",
        imageUrl: "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&h=250&fit=crop&crop=face"
    }
]

// Fonction pour formater le budget en FCFA
const formatBudget = (montant) => {
    if (montant >= 1000000000) {
        return `${(montant / 1000000000).toFixed(1)}Md FCFA`
    } else if (montant >= 1000000) {
        return `${(montant / 1000000).toFixed(1)}M FCFA`
    } else if (montant >= 1000) {
        return `${(montant / 1000).toFixed(0)}K FCFA`
    }
    return `${montant} FCFA`
}

// Charger les statistiques au montage du composant
onMounted(async () => {
    try {
        // TODO: Implémenter l'API des statistiques
        // const statsResponse = await statistiquesAPI.obtenir()
        // Utilisation des données par défaut pour l'instant
        stats.value = {
            projets: 125,
            citoyens: 2800,
            budget: 50000000, // 50M FCFA
            quartiers: 10
        }
    } catch (error) {
        console.warn('Erreur lors du chargement des statistiques, utilisation des données par défaut:', error)
        // Données par défaut en cas d'erreur API
        stats.value = {
            projets: 125,
            citoyens: 2800,
            budget: 50000000, // 50M FCFA
            quartiers: 10
        }
    }
})
</script>

<style scoped>
/* Variables CSS pour la cohérence des couleurs */
:root {
    --orange-ci: oklch(0.75 0.15 45);
    --vert-ci: oklch(0.65 0.15 145);
    --blanc-ci: oklch(0.98 0.01 0);
    --text-light: oklch(0.25 0.02 30);
    --text-soft: oklch(0.45 0.02 30);
}

/* Classes utilitaires pour les couleurs */
.light-text {
    color: var(--text-light);
}

.light-text-soft {
    color: var(--text-soft);
}

.bg-orange-ci {
    background-color: var(--orange-ci);
}

.bg-vert-ci {
    background-color: var(--vert-ci);
}

.text-orange-ci {
    color: var(--orange-ci);
}

.text-vert-ci {
    color: var(--vert-ci);
}

/* Boutons personnalisés */
.btn-primary-orange {
    background: linear-gradient(135deg, var(--orange-ci), var(--vert-ci));
    color: white;
    border: none;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.btn-primary-orange:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    color: white;
    text-decoration: none;
}

.btn-outline-orange {
    border: 2px solid var(--orange-ci);
    color: var(--orange-ci);
    background: transparent;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.btn-outline-orange:hover {
    background: var(--orange-ci);
    color: white;
    transform: translateY(-2px);
    text-decoration: none;
}

/* Gradients */
.from-orange-ci {
    --tw-gradient-from: var(--orange-ci);
    --tw-gradient-to: rgb(255 255 255 / 0);
    --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to);
}

.to-vert-ci {
    --tw-gradient-to: var(--vert-ci);
}

.from-vert-ci {
    --tw-gradient-from: var(--vert-ci);
    --tw-gradient-to: rgb(255 255 255 / 0);
    --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to);
}

.to-orange-ci {
    --tw-gradient-to: var(--orange-ci);
}

.bg-gradient-to-r {
    background-image: linear-gradient(to right, var(--tw-gradient-stops));
}

/* Animations personnalisées */
.slide-left {
    animation: slideLeft 1s ease-out;
}

.slide-right {
    animation: slideRight 1s ease-out;
}

.zoom-in {
    animation: zoomIn 1s ease-out;
}

.float-animation {
    animation: float 3s ease-in-out infinite;
}

.fade_bottom {
    opacity: 0;
    transform: translateY(30px);
    animation: fadeBottom 0.8s ease-out forwards;
}

.title-anim {
    opacity: 0;
    transform: translateY(-20px);
    animation: titleAnim 1s ease-out 0.2s forwards;
}

@keyframes slideLeft {
    from {
        transform: translateX(-100px);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

@keyframes slideRight {
    from {
        transform: translateX(100px);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

@keyframes zoomIn {
    from {
        transform: scale(0.8);
        opacity: 0;
    }
    to {
        transform: scale(1);
        opacity: 1;
    }
}

@keyframes float {
    0%, 100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-10px);
    }
}

@keyframes fadeBottom {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes titleAnim {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Styles pour les sections */
.process-step {
    padding: 1.5rem 0;
    border-left: 2px solid transparent;
    transition: all 0.3s ease;
}

.process-step:hover {
    border-left-color: var(--orange-ci);
    padding-left: 1rem;
}

/* Positionnement des images flottantes */
.image-1 { top: 10%; left: 10%; }
.image-2 { top: 30%; right: 15%; }
.image-3 { bottom: 30%; left: 20%; }
.image-4 { bottom: 10%; right: 10%; }

/* Responsive design amélioré */
@media (max-width: 768px) {
    .hero-section {
        padding: 2rem 1rem;
    }
    
    .hero-section h1 {
        font-size: 2.5rem !important;
        line-height: 1.2;
    }
    
    .hero-section p {
        font-size: 1rem;
        margin-bottom: 2rem;
    }
    
    .btn_wrapper {
        flex-direction: column;
        gap: 1rem;
    }
    
    .btn-primary-orange,
    .btn-outline-orange {
        padding: 1rem 2rem;
        font-size: 1rem;
        width: 100%;
        text-align: center;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 1rem;
    }
    
    .services-grid {
        grid-template-columns: 1fr !important;
        gap: 2rem;
    }
    
    .team-grid {
        grid-template-columns: 1fr !important;
    }
    
    .brand-grid {
        grid-template-columns: repeat(3, 1fr) !important;
        gap: 1rem;
    }
}

@media (max-width: 480px) {
    .stats-grid {
        grid-template-columns: 1fr !important;
    }
    
    .brand-grid {
        grid-template-columns: repeat(2, 1fr) !important;
    }
    
    .hero-section h1 {
        font-size: 2rem !important;
    }
}

/* Amélioration de l'accessibilité */
.brand-item:focus,
.service-card:focus,
.stat-card:focus {
    outline: 2px solid var(--orange-ci);
    outline-offset: 2px;
}

/* Hover effects améliorés */
.brand-item {
    transition: transform 0.3s ease;
}

.brand-item:hover {
    transform: translateY(-5px);
}

.service-card {
    transition: all 0.3s ease;
}

.service-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
}

.stat-card {
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: scale(1.05);
    box-shadow: 0 15px 30px rgba(0,0,0,0.1);
}
</style>
