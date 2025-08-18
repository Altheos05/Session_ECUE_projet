<template>
    <nav class="sticky top-0 w-full shadow-lg backdrop-blur-md z-50 bg-light-bg border-b border-light-border">
        <div class="w-full px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between py-4">
                <!-- Menu Button -->
                <button 
                    @click="toggleSideMenu" 
                    class="menu-toggle-btn p-2 rounded-lg hover:bg-gray-100 transition-colors duration-300 group"
                >
                    <div class="menu-icon">
                        <span class="menu-line" :class="{ 'rotate-45 translate-y-2': showSideMenu }"></span>
                        <span class="menu-line" :class="{ 'opacity-0': showSideMenu }"></span>
                        <span class="menu-line" :class="{ '-rotate-45 -translate-y-2': showSideMenu }"></span>
                    </div>
                </button>
                
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <LogoIcon :size="40" />
                    <router-link to="/" class="text-2xl font-bold text-light-text hover:text-orange-ci transition-colors duration-300">SubventionsCI</router-link>
                </div>
                
                <!-- Action Buttons -->
                <div class="flex space-x-3">
                    <router-link to="/login" class="btn-secondary-orange">Connexion</router-link>
                    <router-link to="/register" class="btn-primary-orange">Inscription</router-link>
                </div>
            </div>
        
        <!-- Side Menu -->
        <transition name="side-menu">
            <div v-if="showSideMenu" class="side-menu-overlay" @click="closeSideMenu">
                <div class="side-menu" @click.stop>
                    <!-- Menu Header -->
                    <div class="side-menu-header">
                        <div class="flex items-center space-x-3">
                            <LogoIcon :size="32" />
                            <span class="text-lg font-bold text-white">Menu</span>
                        </div>
                        <button @click="closeSideMenu" class="text-white hover:text-orange-ci transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <!-- Navigation Links -->
                    <div class="side-menu-links">
                        <router-link 
                            to="/" 
                            class="side-menu-link"
                            @click="closeSideMenu"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                            <span>Accueil</span>
                        </router-link>
                    </div>
                    
                    <!-- Menu Footer -->
                    <div class="side-menu-footer">
                        <p class="text-sm text-gray-400">SubventionsCI</p>
                        <p class="text-xs text-gray-500">Plateforme de gestion</p>
                    </div>
                </div>
            </div>
        </transition>
        </div>
    </nav>
</template>

<script setup>
import { ref } from 'vue'
import LogoIcon from './LogoIcon.vue'

// Side menu state
const showSideMenu = ref(false)

const toggleSideMenu = () => {
    showSideMenu.value = !showSideMenu.value
}

const closeSideMenu = () => {
    showSideMenu.value = false
}

// Close menu when clicking outside or on escape
const handleOutsideClick = (e) => {
    if (!e.target.closest('.side-menu') && !e.target.closest('.menu-toggle-btn')) {
        closeSideMenu()
    }
}

const handleEscapeKey = (e) => {
    if (e.key === 'Escape') {
        closeSideMenu()
    }
}

// Add event listeners
if (typeof window !== 'undefined') {
    document.addEventListener('click', handleOutsideClick)
    document.addEventListener('keydown', handleEscapeKey)
}
</script>

<style scoped>
/* Menu toggle button styles */
.menu-toggle-btn {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.menu-icon {
    width: 24px;
    height: 18px;
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.menu-line {
    width: 100%;
    height: 2px;
    background-color: var(--color-light-text);
    border-radius: 2px;
    transition: all 0.3s ease;
    transform-origin: center;
}

.menu-toggle-btn:hover .menu-line {
    background-color: var(--color-orange-ci);
}

/* Side Menu Styles */
.side-menu-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(8px);
    z-index: 1000;
    transition: all 0.3s ease;
}

.side-menu {
    position: fixed;
    top: 0;
    left: 0;
    width: 320px;
    height: 100vh;
    background: linear-gradient(135deg, #1a1a1a, #2d2d2d);
    box-shadow: 4px 0 20px rgba(0, 0, 0, 0.3);
    transform: translateX(0);
    transition: transform 0.3s ease;
    overflow-y: auto;
    border-right: 1px solid rgba(255, 255, 255, 0.1);
}

.side-menu-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    background: rgba(255, 255, 255, 0.05);
}

.side-menu-links {
    padding: 1rem 0;
}

.side-menu-link {
    display: flex;
    align-items: center;
    padding: 1rem 1.5rem;
    color: #e5e7eb;
    text-decoration: none;
    transition: all 0.3s ease;
    border-left: 3px solid transparent;
    font-weight: 500;
}

.side-menu-link:hover {
    background: rgba(255, 255, 255, 0.1);
    border-left-color: var(--color-orange-ci);
    color: white;
}

.side-menu-link svg {
    margin-right: 0.75rem;
    flex-shrink: 0;
}

.side-menu-link.router-link-active {
    background: rgba(239, 68, 68, 0.2);
    border-left-color: var(--color-orange-ci);
    color: var(--color-orange-ci);
}

.side-menu-footer {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 1.5rem;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    background: rgba(0, 0, 0, 0.2);
    text-align: center;
}

/* Transitions */
.side-menu-enter-active, .side-menu-leave-active {
    transition: all 0.3s ease;
}

.side-menu-enter-from .side-menu {
    transform: translateX(-100%);
}

.side-menu-leave-to .side-menu {
    transform: translateX(-100%);
}

.side-menu-enter-from, .side-menu-leave-to {
    opacity: 0;
}

/* Mobile menu overlay styles */
.mobile-menu-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: linear-gradient(135deg, var(--color-dark-bg), var(--color-dark-card));
    z-index: 999;
    overflow-y: auto;
}

.mobile-menu-container {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
}

.mobile-menu-content {
    text-align: center;
    max-width: 400px;
    width: 100%;
}

.mobile-nav-links {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
    margin-bottom: 3rem;
}

.mobile-nav-link {
    display: block;
    font-size: 2rem;
    font-weight: 600;
    color: var(--color-blanc-ci);
    text-decoration: none;
    padding: 1rem;
    border-radius: 0.75rem;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    transition: all 0.3s ease;
    opacity: 0;
    transform: translateY(20px);
    animation: slideInUp 0.6s ease forwards;
}

.mobile-nav-link:hover {
    background: var(--color-orange-ci);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
}

.mobile-nav-text {
    position: relative;
    overflow: hidden;
    display: inline-block;
}

.mobile-action-buttons {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.mobile-nav-button {
    opacity: 0;
    transform: translateY(20px);
    animation: slideInUp 0.6s ease forwards;
    justify-content: center;
    text-align: center;
}

/* Animations */
@keyframes slideInUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Transitions */
.mobile-menu-enter-active, .mobile-menu-leave-active {
    transition: all 0.4s ease;
}

.mobile-menu-enter-from {
    opacity: 0;
    transform: scale(0.95);
}

.mobile-menu-leave-to {
    opacity: 0;
    transform: scale(1.05);
}
</style>
