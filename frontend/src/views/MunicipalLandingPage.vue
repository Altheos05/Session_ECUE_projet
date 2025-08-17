<template>
    <div class="min-h-screen light-theme overflow-x-hidden overflow-y-auto">
        <!-- Navigation -->
        <Navbar />

        <!-- Hero Section -->
        <section id="hero" class="hero-section-subventions">
            <div class="container mx-auto px-4">
                <div class="grid lg:grid-cols-2 gap-8 items-center min-h-screen">
                    <!-- Images à gauche -->
                    <div class="relative h-[600px] order-2 lg:order-1">
                        <PlaceholderImage 
                          text="Citoyens d'Abidjan" 
                          class="absolute w-[70%] slide-left image-1"
                          icon="bi bi-people-fill"
                        />
                        <PlaceholderImage 
                          text="Projets Municipaux" 
                          class="absolute w-[70%] slide-right image-2"
                          icon="bi bi-building"
                        />
                        <PlaceholderImage 
                          text="Vote Démocratique" 
                          class="absolute w-[70%] slide-left image-3"
                          icon="bi bi-hand-thumbs-up"
                        />
                        <PlaceholderImage 
                          text="Développement Local" 
                          class="absolute w-[80%] zoom-in image-4"
                          icon="bi bi-geo-alt-fill"
                        />
                    </div>

                    <!-- Contenu textuel à droite -->
                    <div class="order-1 lg:order-2 lg:pl-8">
                        <h1 class="title creative text-6xl md:text-8xl font-bold mb-6">
                            <span class="text-light-text">Participez</span> 
                            <span class="text-gradient-ci solution">Décidez</span>
                            <span class="text-gradient-orange">Transformez</span>
                        </h1>
                        <p class="text-xl light-text-soft leading-relaxed mb-8 max-w-lg animate_content">
                            Proposez vos projets, votez pour ceux qui vous tiennent à cœur et suivez la réalisation 
                            des initiatives citoyennes dans votre commune d'Abidjan. Ensemble, construisons l'avenir 
                            de notre territoire avec un budget participatif transparent et démocratique.
                        </p>
                        
                        <!-- Call to Action Buttons -->
                        <div class="flex flex-col sm:flex-row gap-4 mb-8">
                            <router-link to="/auth" class="btn-primary-orange px-8 py-4 rounded-full text-lg font-semibold hover:scale-105 transition-transform duration-300 text-center">
                                Rejoindre la plateforme
                            </router-link>
                            <router-link to="#process" class="btn-outline-orange px-8 py-4 rounded-full text-lg font-semibold hover:scale-105 transition-transform duration-300 text-center">
                                Découvrir le processus
                            </router-link>
                        </div>
                        
                        <div class="hidden lg:block mt-16 float-animation">
                            <PlaceholderImage 
                              text="Processus Démocratique" 
                              width="80px" 
                              height="80px" 
                              class="scroll mx-auto opacity-60" 
                              icon="bi bi-arrow-repeat"
                            />
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Shape decorative -->
            <div class="absolute right-40 top-60 w-32 h-32 opacity-20">
                <div class="w-full h-full bg-gradient-to-r from-orange-ci to-vert-ci rounded-full blur-xl float-animation shape-1"></div>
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

        <!-- Process Section -->
        <section id="process" class="py-20 px-4">
            <div class="max-w-7xl mx-auto pt-32 pb-28">
                <div class="mb-16">
                    <h2 class="text-4xl md:text-6xl font-bold mb-6 light-text max-w-4xl leading-tight title-anim">
                        Les 4 étapes pour <br>
                        participer au budget <br>
                        de votre commune
                    </h2>
                </div>

                <div class="grid lg:grid-cols-12 gap-8">
                    <div class="flex flex-wrap gap-4">
                        <button class="btn-primary-orange btn-lg">
                            <i class="bi bi-plus-circle me-2"></i>
                            Proposer un Projet
                        </button>
                        <button class="btn-outline-orange btn-lg">
                            <i class="bi bi-eye me-2"></i>
                            Découvrir les Projets
                        </button>
                        <router-link to="/design-showcase" class="btn-outline-orange btn-lg">
                            <i class="bi bi-palette me-2"></i>
                            Design Showcase
                        </router-link>
                    </div>

                    <div class="lg:col-span-5">
                        <div class="text-anim space-y-6">
                            <div class="process-step">
                                <div class="flex items-center mb-3">
                                    <span class="w-8 h-8 bg-gradient-to-r from-orange-ci to-vert-ci rounded-full flex items-center justify-center text-white font-bold mr-4">1</span>
                                    <h3 class="text-xl font-semibold light-text">Inscription</h3>
                                </div>
                                <p class="text-lg light-text-soft leading-relaxed ml-12">
                                    Créez votre compte avec vos justificatifs (CNI et facture d'électricité) pour validation par la municipalité.
                                </p>
                            </div>

                            <div class="process-step">
                                <div class="flex items-center mb-3">
                                    <span class="w-8 h-8 bg-gradient-to-r from-vert-ci to-orange-ci rounded-full flex items-center justify-center text-white font-bold mr-4">2</span>
                                    <h3 class="text-xl font-semibold light-text">Proposition</h3>
                                </div>
                                <p class="text-lg light-text-soft leading-relaxed ml-12">
                                    Soumettez vos idées de projets pour améliorer votre quartier et votre commune.
                                </p>
                            </div>

                            <div class="process-step">
                                <div class="flex items-center mb-3">
                                    <span class="w-8 h-8 bg-gradient-to-r from-orange-ci to-vert-ci rounded-full flex items-center justify-center text-white font-bold mr-4">3</span>
                                    <h3 class="text-xl font-semibold light-text">Vote</h3>
                                </div>
                                <p class="text-lg light-text-soft leading-relaxed ml-12">
                                    Votez pour les projets qui vous semblent prioritaires dans la limite du budget alloué.
                                </p>
                            </div>

                            <div class="process-step">
                                <div class="flex items-center mb-3">
                                    <span class="w-8 h-8 bg-gradient-to-r from-vert-ci to-orange-ci rounded-full flex items-center justify-center text-white font-bold mr-4">4</span>
                                    <h3 class="text-xl font-semibold light-text">Réalisation</h3>
                                </div>
                                <p class="text-lg light-text-soft leading-relaxed ml-12">
                                    Suivez la mise en œuvre des projets sélectionnés et leur impact sur votre commune.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-3">
                        <PlaceholderImage 
                          text="Projets réalisés" 
                          height="320px"
                          class="w-full object-cover rounded-xl shadow-lg"
                          icon="bi bi-check-circle-fill"
                        />
                    </div>
                </div>
            </div>

            <!-- Shape decorative -->
            <div class="absolute left-20 bottom-20 w-24 h-24 opacity-10">
                <div class="w-full h-full bg-gradient-to-r from-vert-ci to-orange-ci rounded-full blur-lg shape-1"></div>
            </div>
        </section>

        <!-- Services Section -->
        <section id="services" class="py-20 px-4">
            <div class="max-w-7xl mx-auto">
                <div class="space-y-12 animation_service_7">
                    <div
                        v-for="(service, index) in services"
                        :key="index"
                        class="service-item light-card p-8 rounded-xl hover:scale-[1.02] transition-all duration-500 animate-slide-in border-l-4 border-orange-ci"
                        :style="{ animationDelay: `${index * 0.1}s` }"
                    >
                        <div class="grid lg:grid-cols-12 gap-6 items-center">
                            <div class="lg:col-span-8">
                                <h3 class="text-3xl md:text-4xl font-bold mb-4 service-title-7">
                                    <span class="light-text">{{ service.title.split(' ')[0] }}</span>
                                    <span class="text-gradient-orange ml-2">{{ service.title.split(' ').slice(1).join(' ') }}</span>
                                </h3>
                                <p class="text-lg light-text-soft leading-relaxed mb-6">
                                    {{ service.description }}
                                </p>
                                <ul class="space-y-2">
                                    <li
                                        v-for="feature in service.features"
                                        :key="feature"
                                        class="flex items-center text-light-text-soft"
                                    >
                                        <span class="w-2 h-2 bg-orange-ci rounded-full mr-3"></span>
                                        {{ feature }}
                                    </li>
                                </ul>
                            </div>
                            <div class="lg:col-span-4 flex items-center justify-center">
                                <ServiceIcon :icon="service.icon" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Statistics Section -->
        <section class="py-20 px-4">
            <div class="max-w-7xl mx-auto">
                <div class="grid lg:grid-cols-2 gap-12 items-center inherit_row">
                    <div class="award-top-7">
                        <div class="award-counter fade_bottom_2 text-center lg:text-left">
                            <h2 class="text-6xl md:text-8xl font-bold text-gradient-orange counter-number">{{ stats.projets }}+</h2>
                            <p class="text-xl light-text-soft">Projets Soumis</p>
                        </div>
                    </div>
                    
                    <div class="award-video-7">
                        <PlaceholderImage 
                          text="Statistiques Budget Participatif" 
                          height="256px"
                          class="w-full object-cover rounded-2xl shadow-lg zoom-in"
                          icon="bi bi-bar-chart-fill"
                        />
                    </div>
                </div>

                <!-- Additional Stats -->
                <div class="grid md:grid-cols-3 gap-8 mt-16">
                    <div class="text-center">
                        <h3 class="text-4xl font-bold text-gradient-ci mb-2">{{ stats.citoyens }}+</h3>
                        <p class="text-lg light-text-soft">Citoyens Inscrits</p>
                    </div>
                    <div class="text-center">
                        <h3 class="text-4xl font-bold text-gradient-orange mb-2">{{ formatBudget(stats.budget) }}</h3>
                        <p class="text-lg light-text-soft">Budget Alloué</p>
                    </div>
                    <div class="text-center">
                        <h3 class="text-4xl font-bold text-gradient-ci mb-2">{{ stats.quartiers }}</h3>
                        <p class="text-lg light-text-soft">Quartiers Participants</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Team Section -->
        <section id="team" class="py-20 px-4">
            <div class="max-w-7xl mx-auto">
                <h2 class="expert-title text-[80px] md:text-[120px] lg:text-[160px] font-medium leading-[0.9] uppercase text-center light-text animate-fade-in mb-16">
                    Équipe
                </h2>
                
                <div class="max-w-md ml-auto mb-20 pr-8">
                    <p class="text-lg light-text-soft leading-relaxed text-anim">
                        Notre équipe de développement allie expertise technique et connaissance du contexte municipal ivoirien. 
                        Nous nous engageons à créer des solutions qui renforcent la démocratie participative et 
                        améliorent la gouvernance locale à Abidjan.
                    </p>
                </div>

                <div class="team-items space-y-0">
                    <div
                        v-for="(expert, index) in experts"
                        :key="index"
                        class="expert-item group relative border-b-4 border-gray-300 py-6 cursor-pointer transition-all duration-300 hover:border-orange-ci fade_bottom_3"
                        :style="{ animationDelay: `${index * 0.1}s` }"
                    >
                        <div class="grid lg:grid-cols-12 gap-6 items-center relative">
                            <!-- Numéro -->
                            <div class="lg:col-span-1">
                                <p class="expert-number absolute left-0 top-6 opacity-0 group-hover:opacity-100 transition-opacity duration-300 text-light-text-soft z-10 tm-serial">
                                    {{ String(index + 1).padStart(2, '0') }}
                                </p>
                            </div>

                            <!-- Nom -->
                            <div class="lg:col-span-6">
                                <h3 class="expert-name text-2xl md:text-3xl font-medium capitalize relative z-10 transition-all duration-500 group-hover:transform group-hover:translate-x-12 light-text tm-name">
                                    {{ expert.name }}
                                </h3>
                            </div>

                            <!-- Rôle -->
                            <div class="lg:col-span-4">
                                <h4 class="expert-role text-xs uppercase tracking-wider light-text-soft relative z-10 tm-role">
                                    <span>{{ expert.role }}</span>
                                    <br>
                                    <span class="text-orange-ci">{{ expert.specialty }}</span>
                                </h4>
                            </div>

                            <!-- Flèche -->
                            <div class="lg:col-span-1">
                                <div class="expert-arrow flex items-center justify-end text-lg light-text-soft tm-link">
                                    <svg class="w-5 h-5 transform rotate-45 transition-transform duration-300 group-hover:rotate-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>

                            <!-- Image hover background -->
                            <div 
                                class="expert-image-hover team-hover-7 absolute top-0 left-[60%] w-[300px] h-[400px] -ml-[150px] -mt-[200px] pointer-events-none opacity-0 overflow-hidden z-10 transition-all duration-700 group-hover:opacity-100 rounded-lg"
                            >
                              <PlaceholderImage :text="expert.name" width="300px" height="400px" icon="bi bi-person-circle"/>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Partners Section -->
        <section class="brand-area py-20 px-4">
            <div class="max-w-7xl mx-auto">
                <h2 class="text-4xl md:text-6xl font-bold mb-12 light-text text-center title-anim">
                    Partenaires institutionnels
                </h2>
                <div class="brand-grid grid md:grid-cols-3 lg:grid-cols-6 gap-8 items-center">
                    <div class="brand-item text-center fade_bottom">
                        <div class="w-16 h-16 bg-gradient-to-r from-orange-ci to-vert-ci rounded-lg flex items-center justify-center mx-auto">
                            <i class="bi bi-building text-white fs-4"></i>
                        </div>
                        <p class="text-sm light-text-soft mt-2">Mairie d'Abidjan</p>
                    </div>
                    <div class="brand-item text-center fade_bottom">
                        <div class="w-16 h-16 bg-gradient-to-r from-vert-ci to-orange-ci rounded-lg flex items-center justify-center mx-auto">
                            <i class="bi bi-people text-white fs-4"></i>
                        </div>
                        <p class="text-sm light-text-soft mt-2">Communes</p>
                    </div>
                    <div class="brand-item text-center fade_bottom">
                        <div class="w-16 h-16 bg-gradient-to-r from-orange-ci to-vert-ci rounded-lg flex items-center justify-center mx-auto">
                            <i class="bi bi-file-text text-white fs-4"></i>
                        </div>
                        <p class="text-sm light-text-soft mt-2">Services Publics</p>
                    </div>
                    <div class="brand-item text-center fade_bottom">
                        <div class="w-16 h-16 bg-gradient-to-r from-vert-ci to-orange-ci rounded-lg flex items-center justify-center mx-auto">
                            <i class="bi bi-bar-chart text-white fs-4"></i>
                        </div>
                        <p class="text-sm light-text-soft mt-2">Associations</p>
                    </div>
                    <div class="brand-item text-center fade_bottom">
                        <div class="w-16 h-16 bg-gradient-to-r from-orange-ci to-vert-ci rounded-lg flex items-center justify-center mx-auto">
                            <i class="bi bi-shield-check text-white fs-4"></i>
                        </div>
                        <p class="text-sm light-text-soft mt-2">ONG</p>
                    </div>
                    <div class="brand-item text-center fade_bottom">
                        <div class="w-16 h-16 bg-gradient-to-r from-vert-ci to-orange-ci rounded-lg flex items-center justify-center mx-auto">
                            <i class="bi bi-gear text-white fs-4"></i>
                        </div>
                        <p class="text-sm light-text-soft mt-2">Organisations</p>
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
        description: "Proposez vos idées d'amélioration pour votre quartier et votre commune.",
        icon: "bi bi-lightbulb-fill",
        features: ["Formulaire simplifié", "Validation automatique", "Suivi en temps réel"]
    },
    {
        title: "Vote Démocratique", 
        description: "Participez au choix des projets prioritaires par un vote transparent.",
        icon: "bi bi-hand-thumbs-up-fill",
        features: ["Interface intuitive", "Contraintes budgétaires", "Résultats transparents"]
    },
    {
        title: "Suivi en Temps Réel",
        description: "Suivez l'avancement des projets sélectionnés jusqu'à leur réalisation.",
        icon: "bi bi-list-check",
        features: ["Notifications automatiques", "Étapes détaillées", "Photos de progression"]
    },
    {
        title: "Transparence Budgétaire",
        description: "Consultez l'utilisation détaillée du budget participatif municipal.",
        icon: "bi bi-pie-chart-fill",
        features: ["Graphiques interactifs", "Données en temps réel", "Rapports détaillés"]
    }
]

const experts = [
    {
        name: "Kouadio Samuel Ange",
        role: "Chef de Projet & Développeur Principal",
        specialty: "Architecture Technique | Solutions Municipales"
    },
    {
        name: "Koffi Emi Ange Marshall",
        role: "Développeur Frontend & UX Designer",
        specialty: "Interface Utilisateur | Expérience Citoyenne"
    },
    {
        name: "Adouko Ange Sylva",
        role: "Développeur Backend & Analyste",
        specialty: "Systèmes Distribués | Gouvernance Numérique"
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
        // Charger les statistiques générales
        const statsResponse = await statistiquesAPI.obtenir()
        if (statsResponse.success) {
            stats.value = {
                projets: statsResponse.data.nombre_projets || 0,
                citoyens: statsResponse.data.nombre_utilisateurs || 0,
                budget: statsResponse.data.budget_total || 0,
                quartiers: statsResponse.data.nombre_quartiers || 10
            }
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
