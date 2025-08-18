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
                          text="Équipe Gouvernementale" 
                          class="absolute w-[70%] slide-left image-1"
                          :icon="UsersIcon"
                        />
                        <PlaceholderImage 
                          text="Collaboration Professionnelle" 
                          class="absolute w-[70%] slide-right image-2"
                          :icon="CodeBracketIcon"
                        />
                        <PlaceholderImage 
                          text="Documents Officiels" 
                          class="absolute w-[70%] slide-left image-3"
                          :icon="DocumentTextIcon"
                        />
                        <PlaceholderImage 
                          text="Technologie Moderne" 
                          class="absolute w-[80%] zoom-in image-4"
                          :icon="CogIcon"
                        />
                    </div>

                    <!-- Contenu textuel à droite -->
                    <div class="order-1 lg:order-2 lg:pl-8">
                        <h1 class="title creative text-6xl md:text-8xl font-bold mb-6">
                            <span class="text-light-text">Simplifier</span> 
                            <span class="text-gradient-ci solution">Moderniser</span>
                        </h1>
                        <p class="text-xl light-text-soft leading-relaxed mb-8 max-w-lg animate_content">
                            SubventionsCI simplifie la gestion des subventions publiques en Côte d'Ivoire grâce à une plateforme unifiée, 
                            transparente et efficace pour les administrations et les demandeurs. Notre solution centralise le processus 
                            de demande de A à Z, permettant un suivi en temps réel et une meilleure allocation des ressources.
                        </p>
                        
                        <!-- Call to Action Buttons -->
                        <div class="flex flex-col sm:flex-row gap-4 mb-8">
                            <router-link to="/register" class="btn-primary-orange px-8 py-4 rounded-full text-lg font-semibold hover:scale-105 transition-transform duration-300 text-center">
                                Créer un compte
                            </router-link>
                            <router-link to="/contact" class="btn-outline-orange px-8 py-4 rounded-full text-lg font-semibold hover:scale-105 transition-transform duration-300 text-center">
                                Demander une démonstration
                            </router-link>
                        </div>
                        
                        <div class="hidden lg:block mt-16 float-animation">
                            <PlaceholderImage 
                              text="Scroll" 
                              width="80px" 
                              height="80px" 
                              class="scroll mx-auto opacity-60" 
                              :icon="ArrowPathIcon"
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
                  text="Équipe SubventionsCI au travail" 
                  height="384px"
                  class="w-full object-cover rounded-2xl shadow-2xl zoom-in transform hover:scale-105 transition-transform duration-500"
                  :icon="UsersIcon"
                />
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="py-20 px-4">
            <div class="max-w-7xl mx-auto pt-32 pb-28">
                <div class="mb-16">
                    <h2 class="text-4xl md:text-6xl font-bold mb-6 light-text max-w-4xl leading-tight title-anim">
                        Nous rapprochons <br>
                        l'administration publique et le <br>
                        monde numérique
                    </h2>
                </div>

                <div class="grid lg:grid-cols-12 gap-8">
                    <div class="lg:col-span-4">
                        <PlaceholderImage 
                          text="Équipe de développement" 
                          height="320px"
                          class="w-full object-cover rounded-xl shadow-lg"
                          :icon="UsersIcon"
                        />
                    </div>

                    <div class="lg:col-span-5">
                        <div class="text-anim space-y-6">
                            <p class="text-lg light-text-soft leading-relaxed">
                                SubventionsCI a été créé pour répondre à un besoin de modernisation et de transparence dans la gestion des fonds publics. Notre objectif est de fournir une solution robuste et intuitive pour les administrations et les porteurs de projets.
                            </p>
                            <p class="text-lg light-text-soft leading-relaxed">
                                Nous croyons qu'un outil efficace peut transformer l'administration publique en simplifiant les processus et en assurant une traçabilité complète des décisions.
                            </p>
                            <PlaceholderImage 
                              text="Développement logiciel" 
                              height="128px"
                              class="w-full max-w-xs object-cover rounded-lg shadow-md image-1"
                              :icon="CodeBracketIcon"
                            />
                        </div>
                    </div>

                    <div class="lg:col-span-3">
                        <PlaceholderImage 
                          text="Rencontre d'équipe" 
                          height="320px"
                          class="w-full object-cover rounded-xl shadow-lg"
                          :icon="UsersIcon"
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
                            <h2 class="text-6xl md:text-8xl font-bold text-gradient-orange counter-number">500+</h2>
                            <p class="text-xl light-text-soft">Subventions Traitées</p>
                        </div>
                    </div>
                    
                    <div class="award-video-7">
                        <PlaceholderImage 
                          text="Équipe de développement" 
                          height="256px"
                          class="w-full object-cover rounded-2xl shadow-lg zoom-in"
                          :icon="UsersIcon"
                        />
                    </div>
                </div>

                <!-- Teams Section -->
                <div class="award-btm-7 mt-20">
                    <div class="grid lg:grid-cols-12 gap-8">
                        <div class="lg:col-span-3">
                            <div class="award-left-7">
                                <h2 class="text-4xl md:text-6xl font-bold light-text title-anim">
                                    Nos <br> Équipes
                                </h2>
                            </div>
                        </div>
                        
                        <div class="lg:col-span-5">
                            <div class="award-mid-7 text-anim">
                                <p class="text-lg light-text-soft leading-relaxed">
                                    Notre équipe d'experts combine une connaissance approfondie des processus administratifs ivoiriens 
                                    avec une expertise technique de pointe. Nous travaillons en étroite collaboration avec les administrations 
                                    pour développer des solutions qui répondent aux besoins réels du terrain et améliorent concrètement 
                                    l'efficacité de la gestion des subventions publiques.
                                </p>
                            </div>
                        </div>
                        
                        <div class="lg:col-span-4">
                            <div class="award-right-7">
                                <div class="award-list-7 space-y-4">
                                    <div class="award-item-7 light-card p-4 rounded-lg zoom_in flex items-center space-x-3">
                                        <div class="w-8 h-8 bg-gradient-to-r from-orange-ci to-vert-ci rounded-lg flex items-center justify-center">
                                            <DevicePhoneMobileIcon class="w-4 h-4 text-white" />
                                        </div>
                                        <h3 class="text-sm font-medium light-text">Équipe Développement Mobile</h3>
                                    </div>
                                    <div class="award-item-7 light-card p-4 rounded-lg zoom_in flex items-center space-x-3">
                                        <div class="w-8 h-8 bg-gradient-to-r from-vert-ci to-orange-ci rounded-lg flex items-center justify-center">
                                            <CodeBracketIcon class="w-4 h-4 text-white" />
                                        </div>
                                        <h3 class="text-sm font-medium light-text">Équipe Développement Web</h3>
                                    </div>
                                    <div class="award-item-7 light-card p-4 rounded-lg zoom_in flex items-center space-x-3">
                                        <div class="w-8 h-8 bg-gradient-to-r from-orange-ci to-vert-ci rounded-lg flex items-center justify-center">
                                            <CogIcon class="w-4 h-4 text-white" />
                                        </div>
                                        <h3 class="text-sm font-medium light-text">Équipe Développement Logiciel</h3>
                                    </div>
                                    <div class="award-item-7 light-card p-4 rounded-lg zoom_in flex items-center space-x-3">
                                        <div class="w-8 h-8 bg-gradient-to-r from-vert-ci to-orange-ci rounded-lg flex items-center justify-center">
                                            <PaintBrushIcon class="w-4 h-4 text-white" />
                                        </div>
                                        <h3 class="text-sm font-medium light-text">Équipe Design</h3>
                                    </div>
                                    <div class="award-item-7 light-card p-4 rounded-lg zoom_in flex items-center space-x-3">
                                        <div class="w-8 h-8 bg-gradient-to-r from-orange-ci to-vert-ci rounded-lg flex items-center justify-center">
                                            <ShieldCheckIcon class="w-4 h-4 text-white" />
                                        </div>
                                        <h3 class="text-sm font-medium light-text">Équipe Assurance Qualité</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        

        <!-- Team Section -->
        <section id="team" class="py-20 px-4">
            <div class="max-w-7xl mx-auto">
                <h2 class="expert-title text-[80px] md:text-[120px] lg:text-[160px] font-medium leading-[0.9] uppercase text-center light-text animate-fade-in mb-16">
                    Experts
                </h2>
                
                <div class="max-w-md ml-auto mb-20 pr-8">
                    <p class="text-lg light-text-soft leading-relaxed text-anim">
                        Notre équipe de direction allie expertise technique et connaissance du secteur public ivoirien. 
                        Forts de plusieurs années d'expérience dans le développement de solutions administratives, 
                        nous nous engageons à délivrer des produits de qualité qui transforment réellement la gestion publique.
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
                              <PlaceholderImage :text="expert.name" :subtitle="expert.role" width="300px" height="400px" :icon="UserCircleIcon"/>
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
                    Nous travaillons avec les plus grandes institutions
                </h2>
                <div class="grid md:grid-cols-3 lg:grid-cols-6 gap-8 items-center">
                    <div class="brand-item text-center fade_bottom">
                        <div class="w-16 h-16 bg-gradient-to-r from-orange-ci to-vert-ci rounded-lg flex items-center justify-center mx-auto">
                            <BuildingOfficeIcon class="w-8 h-8 text-white" />
                        </div>
                        <p class="text-sm light-text-soft mt-2">Ministères</p>
                    </div>
                    <div class="brand-item text-center fade_bottom">
                        <div class="w-16 h-16 bg-gradient-to-r from-vert-ci to-orange-ci rounded-lg flex items-center justify-center mx-auto">
                            <UsersIcon class="w-8 h-8 text-white" />
                        </div>
                        <p class="text-sm light-text-soft mt-2">Collectivités</p>
                    </div>
                    <div class="brand-item text-center fade_bottom">
                        <div class="w-16 h-16 bg-gradient-to-r from-orange-ci to-vert-ci rounded-lg flex items-center justify-center mx-auto">
                            <DocumentTextIcon class="w-8 h-8 text-white" />
                        </div>
                        <p class="text-sm light-text-soft mt-2">Agences</p>
                    </div>
                    <div class="brand-item text-center fade_bottom">
                        <div class="w-16 h-16 bg-gradient-to-r from-vert-ci to-orange-ci rounded-lg flex items-center justify-center mx-auto">
                            <ChartBarIcon class="w-8 h-8 text-white" />
                        </div>
                        <p class="text-sm light-text-soft mt-2">Organisations</p>
                    </div>
                    <div class="brand-item text-center fade_bottom">
                        <div class="w-16 h-16 bg-gradient-to-r from-orange-ci to-vert-ci rounded-lg flex items-center justify-center mx-auto">
                            <ShieldCheckIcon class="w-8 h-8 text-white" />
                        </div>
                        <p class="text-sm light-text-soft mt-2">Institutions</p>
                    </div>
                    <div class="brand-item text-center fade_bottom">
                        <div class="w-16 h-16 bg-gradient-to-r from-vert-ci to-orange-ci rounded-lg flex items-center justify-center mx-auto">
                            <CogIcon class="w-8 h-8 text-white" />
                        </div>
                        <p class="text-sm light-text-soft mt-2">Services Publics</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials Section -->
        <section class="py-20 px-4">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-6xl font-bold mb-6 light-text title-anim">
                        Témoignages & Études de Cas
                    </h2>
                    <p class="text-lg light-text-soft max-w-3xl mx-auto">
                        Découvrez comment SubventionsCI transforme la gestion des subventions publiques en Côte d'Ivoire
                    </p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div
                        v-for="(testimonial, index) in testimonials"
                        :key="index"
                        class="testimonial-card light-card p-8 rounded-xl hover:scale-105 transition-all duration-300 animate-slide-in"
                        :style="{ animationDelay: `${index * 0.1}s` }"
                    >
                        <div class="flex items-center mb-6">
                            <div class="w-12 h-12 bg-gradient-to-r from-orange-ci to-vert-ci rounded-full flex items-center justify-center mr-4">
                                <component :is="testimonial.icon" class="w-6 h-6 text-white" />
                            </div>
                            <div>
                                <h4 class="font-semibold light-text">{{ testimonial.organization }}</h4>
                                <p class="text-sm light-text-soft">{{ testimonial.type }}</p>
                            </div>
                        </div>
                        <blockquote class="text-light-text-soft italic mb-4">
                            "{{ testimonial.quote }}"
                        </blockquote>
                        <div class="border-t pt-4">
                            <p class="font-semibold light-text text-sm">{{ testimonial.author }}</p>
                            <p class="text-xs light-text-soft">{{ testimonial.position }}</p>
                        </div>
                        <div class="mt-4 flex items-center">
                            <span class="text-sm font-semibold text-orange-ci mr-2">Résultats:</span>
                            <span class="text-sm light-text-soft">{{ testimonial.result }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Security & Trust Section -->
        <section class="py-20 px-4">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-6xl font-bold mb-6 light-text title-anim">
                        Sécurité & Conformité
                    </h2>
                    <p class="text-lg light-text-soft max-w-3xl mx-auto">
                        Votre confiance est notre priorité. SubventionsCI respecte les plus hauts standards de sécurité
                    </p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div
                        v-for="(security, index) in securityFeatures"
                        :key="index"
                        class="security-item text-center p-6 light-card rounded-xl hover:scale-105 transition-all duration-300"
                    >
                        <div class="w-16 h-16 bg-gradient-to-r from-vert-ci to-orange-ci rounded-lg flex items-center justify-center mx-auto mb-4">
                            <component :is="security.icon" class="w-8 h-8 text-white" />
                        </div>
                        <h4 class="font-semibold light-text mb-2">{{ security.title }}</h4>
                        <p class="text-sm light-text-soft">{{ security.description }}</p>
                    </div>
                </div>

                <div class="mt-16 text-center">
                    <div class="inline-flex items-center space-x-8 p-6 light-card rounded-xl">
                        <div class="flex items-center">
                            <ShieldCheckIcon class="w-6 h-6 text-vert-ci mr-2" />
                            <span class="text-sm font-semibold light-text">Certifié ISO 27001</span>
                        </div>
                        <div class="flex items-center">
                            <ShieldCheckIcon class="w-6 h-6 text-vert-ci mr-2" />
                            <span class="text-sm font-semibold light-text">Conformité RGPD</span>
                        </div>
                        <div class="flex items-center">
                            <ShieldCheckIcon class="w-6 h-6 text-vert-ci mr-2" />
                            <span class="text-sm font-semibold light-text">Hébergement Sécurisé</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="cta-area py-20 px-4">
            <div class="max-w-7xl mx-auto text-center">
                <p class="text-lg text-orange-ci font-medium mb-4 cta-sub-title">Prêt à moderniser votre gestion des subventions ?</p>
                <h2 class="text-4xl md:text-6xl font-bold mb-8 light-text title-anim cta-title">
                    Rejoignez les administrations qui font confiance à SubventionsCI
                </h2>
                <p class="text-lg light-text-soft mb-8 max-w-2xl mx-auto">
                    Découvrez comment notre plateforme peut transformer votre processus de gestion des subventions 
                    et améliorer l'efficacité de votre administration.
                </p>
                <div class="btn_wrapper flex flex-col sm:flex-row gap-4 justify-center">
                    <router-link to="/contact" class="btn-primary-orange px-8 py-4 rounded-full text-lg font-semibold hover:scale-105 transition-transform duration-300 wc-btn-primary btn-hover btn-item">
                        Demander une démonstration
                        <ArrowPathIcon class="w-5 h-5 inline-block ml-2" />
                    </router-link>
                    <router-link to="/register" class="btn-outline-orange px-8 py-4 rounded-full text-lg font-semibold hover:scale-105 transition-transform duration-300">
                        Créer un compte gratuit
                    </router-link>
                </div>
            </div>
        </section>

        <!-- Footer -->
<DynamicAuthFooter />
    </div>
</template>

<script setup>
import Navbar from '@/components/Navbar.vue'
import DynamicAuthFooter from '@/components/DynamicAuthFooter.vue'
import PlaceholderImage from '@/components/PlaceholderImage.vue'
import ServiceIcon from '@/components/ServiceIcon.vue'
import {
    BuildingOfficeIcon,
    DocumentTextIcon,
    ChartBarIcon,
    BellIcon,
    ShieldCheckIcon,
    ArrowPathIcon,
    CodeBracketIcon,
    CogIcon,
    UsersIcon,
    PaintBrushIcon,
    DevicePhoneMobileIcon,
    UserCircleIcon
} from "@heroicons/vue/24/outline";

const services = [
    {
        icon: BuildingOfficeIcon,
        title: "Gestion Administrative",
        description: "Centralisez la gestion des demandes de subventions avec une interface intuitive qui simplifie le travail des administrations et réduit les délais de traitement.",
        features: ["+ Gestion Multi-Organismes", "+ Suivi en Temps Réel", "+ Tableaux de Bord Personnalisés"]
    },
    {
        icon: ArrowPathIcon,
        title: "Workflow Interactif",
        description: "Créez et personnalisez vos processus de validation sans compétences techniques, avec des étapes clairement définies et un suivi automatique des dossiers.",
        features: ["+ Interface Intuitive", "+ Validation Multi-étapes", "+ Automatisation des Processus"]
    },
    {
        icon: DocumentTextIcon,
        title: "Solutions SaaS",
        description: "Accédez à la plateforme depuis n'importe où, sans installation, avec des mises à jour automatiques et une sécurité optimale pour vos données sensibles.",
        features: ["+ Accès Cloud Sécurisé", "+ Mises à Jour Automatiques", "+ Support Technique 24/7"]
    },
    {
        icon: ChartBarIcon,
        title: "Automatisation Budgétaire",
        description: "Éliminez les tâches répétitives avec une gestion budgétaire automatisée qui calcule, vérifie et valide les montants selon vos critères prédéfinis.",
        features: ["+ Calculs Automatiques", "+ Validation Intelligente", "+ Rapports Financiers"]
    },
    {
        icon: BellIcon,
        title: "Notifications & Alertes",
        description: "Restez informé en temps réel des évolutions de vos dossiers avec un système de notifications personnalisable par email et SMS.",
        features: ["+ Alertes Temps Réel", "+ Notifications Email/SMS", "+ Rappels Automatiques"]
    },
    {
        icon: ShieldCheckIcon,
        title: "Sécurité & Conformité",
        description: "Protégez vos données avec un chiffrement de niveau bancaire et une conformité totale aux réglementations ivoiriennes sur la protection des données.",
        features: ["+ Chiffrement SSL/TLS", "+ Conformité RGPD", "+ Audit de Sécurité"]
    }
];

const experts = [
    {
        name: "Samuel Kouadio",
        role: "Fondateur & Directeur Technique",
        specialty: "Leadership Technique | Solutions SaaS",
        image: "https://images.pexels.com/photos/33188820/pexels-photo-33188820.jpeg"
    },
    {
        name: "Charles Kouakou",
        role: "Co-fondateur & Directeur Produit",
        specialty: "Croissance & Développement | Innovation",
        image: "https://images.pexels.com/photos/7805058/pexels-photo-7805058.jpeg"
    }
];

const testimonials = [
    {
        organization: "Ministère de l'Agriculture",
        type: "Ministère",
        author: "Dr. Koffi Adjoumani",
        position: "Directeur des Subventions Agricoles",
        quote: "SubventionsCI a révolutionné notre processus de gestion des subventions. Les délais de traitement ont été réduits de 70% et la transparence est totale.",
        result: "-70% délais de traitement",
        icon: BuildingOfficeIcon
    },
    {
        organization: "Commune d'Abidjan",
        type: "Collectivité Territoriale",
        author: "Mme Adjoua Kouamé",
        position: "Responsable des Affaires Sociales",
        quote: "Grâce à la plateforme, nous pouvons suivre en temps réel l'avancement de nos demandes et communiquer efficacement avec les services centraux.",
        result: "+85% satisfaction usagers",
        icon: UsersIcon
    },
    {
        organization: "ONG Développement Rural",
        type: "Organisation Non Gouvernementale",
        author: "M. Yao Kouassi",
        position: "Coordinateur de Projets",
        quote: "L'interface intuitive et les notifications automatiques nous permettent de ne manquer aucune échéance. Un gain de temps considérable pour nos équipes.",
        result: "+60% efficacité équipes",
        icon: DocumentTextIcon
    }
];

const securityFeatures = [
    {
        title: "Chiffrement SSL/TLS",
        description: "Toutes les données sont chiffrées en transit et au repos avec les standards les plus élevés",
        icon: ShieldCheckIcon
    },
    {
        title: "Authentification Sécurisée",
        description: "Système d'authentification multi-facteurs et gestion des accès basée sur les rôles",
        icon: UserCircleIcon
    },
    {
        title: "Sauvegarde Automatique",
        description: "Sauvegardes automatiques quotidiennes avec réplication sur plusieurs centres de données",
        icon: ArrowPathIcon
    },
    {
        title: "Conformité Légale",
        description: "Respect total des réglementations ivoiriennes et internationales sur la protection des données",
        icon: DocumentTextIcon
    }
];
</script>
