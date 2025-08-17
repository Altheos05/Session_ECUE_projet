/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./index.html",
    "./src/**/*.{vue,js,ts,jsx,tsx}",
  ],
  theme: {
    extend: {
      colors: {
        // Couleurs thématiques pour le budget participatif
        'municipal': {
          50: '#f0f9ff',
          100: '#e0f2fe',
          500: '#0ea5e9',
          600: '#0284c7',
          700: '#0369a1',
          800: '#075985',
          900: '#0c4a6e'
        },
        'budget': {
          'disponible': '#10b981', // Vert pour budget disponible
          'utilise': '#f59e0b',     // Orange pour budget utilisé
          'depasse': '#ef4444'      // Rouge pour dépassement
        },
        'statut': {
          'soumis': '#3b82f6',      // Bleu pour soumis
          'verification': '#f59e0b', // Orange pour en vérification
          'valide': '#10b981',      // Vert pour validé
          'refuse': '#ef4444'       // Rouge pour refusé
        }
      },
      fontFamily: {
        'sans': ['Inter', 'system-ui', 'sans-serif'],
      },
      spacing: {
        '18': '4.5rem',
        '88': '22rem',
      },
      animation: {
        'fade-in': 'fadeIn 0.5s ease-in-out',
        'slide-up': 'slideUp 0.3s ease-out',
        'pulse-slow': 'pulse 3s infinite',
      },
      keyframes: {
        fadeIn: {
          '0%': { opacity: '0' },
          '100%': { opacity: '1' },
        },
        slideUp: {
          '0%': { transform: 'translateY(10px)', opacity: '0' },
          '100%': { transform: 'translateY(0)', opacity: '1' },
        }
      }
    },
  },
  plugins: [],
  // Éviter les conflits avec Bootstrap
  corePlugins: {
    preflight: false,
  }
}
