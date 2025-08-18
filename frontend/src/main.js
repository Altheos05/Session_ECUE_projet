import { createApp } from 'vue'
import { createPinia } from 'pinia'
import router from './router'
import App from './App.vue'

// E-justice Design System
import './assets/css/e-justice-theme.css'

// Bootstrap and Icons
import 'bootstrap/dist/css/bootstrap.min.css'
import 'bootstrap-icons/font/bootstrap-icons.css'
import '@fortawesome/fontawesome-free/css/all.css'

// Legacy styles (for compatibility)
import './assets/css/sober-theme.css'
import './assets/styles/main.css'
import '@/assets/css/design-system.css'
import '@/assets/css/components.css'
import '@/assets/css/responsive.css'
import '@/assets/css/advanced-design.css'
import '@/assets/css/enhanced-typography.css'
import '@/assets/css/image-frames.css'

const app = createApp(App)

// Store Pinia
app.use(createPinia())

// Router Vue
app.use(router)

// Configuration globale
app.config.globalProperties.$formatMontantFCFA = (montant) => {
  return new Intl.NumberFormat('fr-FR', {
    style: 'decimal',
    minimumFractionDigits: 0,
    maximumFractionDigits: 0
  }).format(montant).replace(/\s/g, ' ') + ' FCFA'
}

// Gestion des erreurs globales
app.config.errorHandler = (err, vm, info) => {
  console.error('Erreur Vue.js:', err, info)
  // Ici on pourrait envoyer l'erreur à un service de monitoring
}

app.mount('#app')
