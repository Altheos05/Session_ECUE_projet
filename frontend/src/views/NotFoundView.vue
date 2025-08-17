<template>
  <div class="not-found-container">
    <div class="not-found-content">
      <!-- Illustration -->
      <div class="not-found-illustration">
        <div class="error-code">404</div>
        <div class="error-icon">
          <i class="fas fa-search text-gray-300"></i>
        </div>
      </div>

      <!-- Message -->
      <div class="not-found-message">
        <h1 class="error-title">Page non trouvée</h1>
        <p class="error-description">
          Désolé, la page que vous recherchez n'existe pas ou a été déplacée.
        </p>
      </div>

      <!-- Actions -->
      <div class="not-found-actions">
        <BaseButton
          variant="primary"
          icon="fas fa-home"
          @click="goHome"
        >
          Retour à l'accueil
        </BaseButton>
        
        <BaseButton
          variant="outline-secondary"
          icon="fas fa-arrow-left"
          @click="goBack"
        >
          Page précédente
        </BaseButton>
      </div>

      <!-- Suggestions -->
      <div class="not-found-suggestions">
        <h3 class="suggestions-title">Vous cherchez peut-être :</h3>
        <div class="suggestions-grid">
          <router-link
            v-for="suggestion in suggestions"
            :key="suggestion.path"
            :to="suggestion.path"
            class="suggestion-card"
          >
            <i :class="suggestion.icon" class="suggestion-icon"></i>
            <span class="suggestion-text">{{ suggestion.label }}</span>
          </router-link>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import BaseButton from '@/components/ui/BaseButton.vue'

const router = useRouter()
const authStore = useAuthStore()

const suggestions = computed(() => {
  const baseSuggestions = [
    {
      path: '/',
      label: 'Accueil',
      icon: 'fas fa-home'
    }
  ]

  if (authStore.isAuthenticated) {
    switch (authStore.user?.role) {
      case 'citoyen':
        baseSuggestions.push(
          {
            path: '/dashboard',
            label: 'Mon tableau de bord',
            icon: 'fas fa-tachometer-alt'
          },
          {
            path: '/projets',
            label: 'Projets disponibles',
            icon: 'fas fa-project-diagram'
          },
          {
            path: '/vote',
            label: 'Voter pour des projets',
            icon: 'fas fa-vote-yea'
          },
          {
            path: '/notifications',
            label: 'Mes notifications',
            icon: 'fas fa-bell'
          }
        )
        break
      
      case 'municipalite':
        baseSuggestions.push(
          {
            path: '/municipality-dashboard',
            label: 'Tableau de bord municipal',
            icon: 'fas fa-city'
          },
          {
            path: '/projets/validation',
            label: 'Validation des projets',
            icon: 'fas fa-check-circle'
          },
          {
            path: '/utilisateurs/validation',
            label: 'Validation des comptes',
            icon: 'fas fa-user-check'
          }
        )
        break
      
      case 'administrateur':
        baseSuggestions.push(
          {
            path: '/admin-dashboard',
            label: 'Administration',
            icon: 'fas fa-cogs'
          },
          {
            path: '/journal-activite',
            label: 'Journal d\'activité',
            icon: 'fas fa-history'
          },
          {
            path: '/gestion-utilisateurs',
            label: 'Gestion des utilisateurs',
            icon: 'fas fa-users-cog'
          }
        )
        break
    }
  } else {
    baseSuggestions.push(
      {
        path: '/login',
        label: 'Se connecter',
        icon: 'fas fa-sign-in-alt'
      },
      {
        path: '/register',
        label: 'S\'inscrire',
        icon: 'fas fa-user-plus'
      }
    )
  }

  return baseSuggestions
})

const goHome = () => {
  router.push('/')
}

const goBack = () => {
  if (window.history.length > 1) {
    router.go(-1)
  } else {
    router.push('/')
  }
}
</script>

<style scoped>
.not-found-container {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
  padding: 2rem;
}

.not-found-content {
  max-width: 600px;
  text-align: center;
}

.not-found-illustration {
  position: relative;
  margin-bottom: 3rem;
}

.error-code {
  font-size: 8rem;
  font-weight: 900;
  color: #e2e8f0;
  line-height: 1;
  margin-bottom: 1rem;
}

.error-icon {
  font-size: 4rem;
  margin-bottom: 2rem;
}

.not-found-message {
  margin-bottom: 3rem;
}

.error-title {
  font-size: 2.5rem;
  font-weight: 700;
  color: #1f2937;
  margin-bottom: 1rem;
}

.error-description {
  font-size: 1.125rem;
  color: #6b7280;
  line-height: 1.6;
  margin: 0;
}

.not-found-actions {
  display: flex;
  gap: 1rem;
  justify-content: center;
  margin-bottom: 3rem;
  flex-wrap: wrap;
}

.not-found-suggestions {
  margin-top: 3rem;
  padding-top: 3rem;
  border-top: 1px solid #e5e7eb;
}

.suggestions-title {
  font-size: 1.25rem;
  font-weight: 600;
  color: #374151;
  margin-bottom: 1.5rem;
}

.suggestions-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1rem;
  max-width: 500px;
  margin: 0 auto;
}

.suggestion-card {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 1rem;
  background: white;
  border: 1px solid #e5e7eb;
  border-radius: 0.5rem;
  text-decoration: none;
  color: #374151;
  transition: all 0.2s ease-in-out;
}

.suggestion-card:hover {
  background: #f8fafc;
  border-color: #3b82f6;
  color: #3b82f6;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.suggestion-icon {
  font-size: 1.25rem;
  color: #6b7280;
  transition: color 0.2s ease-in-out;
}

.suggestion-card:hover .suggestion-icon {
  color: #3b82f6;
}

.suggestion-text {
  font-weight: 500;
}

@media (max-width: 640px) {
  .not-found-container {
    padding: 1rem;
  }
  
  .error-code {
    font-size: 6rem;
  }
  
  .error-title {
    font-size: 2rem;
  }
  
  .not-found-actions {
    flex-direction: column;
    align-items: center;
  }
  
  .suggestions-grid {
    grid-template-columns: 1fr;
  }
}
</style>
