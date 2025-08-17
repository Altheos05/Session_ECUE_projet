<template>
  <div class="integration-test-view">
    <div class="test-header">
      <h1 class="test-title">
        <i class="fas fa-flask me-2"></i>
        Tests d'Intégration
      </h1>
      <p class="test-description">
        Validation des fonctionnalités et des droits d'accès par rôle
      </p>
    </div>

    <div class="test-controls">
      <BaseButton
        variant="primary"
        icon="fas fa-play"
        :loading="isRunning"
        @click="runAllTests"
      >
        {{ isRunning ? 'Tests en cours...' : 'Lancer tous les tests' }}
      </BaseButton>
      
      <BaseButton
        variant="outline-secondary"
        icon="fas fa-download"
        :disabled="!testResults"
        @click="downloadReport"
      >
        Télécharger le rapport
      </BaseButton>
      
      <BaseButton
        variant="outline-danger"
        icon="fas fa-trash"
        :disabled="!testResults"
        @click="clearResults"
      >
        Effacer les résultats
      </BaseButton>
    </div>

    <!-- Résultats des tests -->
    <div v-if="testResults" class="test-results">
      <div class="results-summary">
        <div class="summary-card" :class="getSummaryClass()">
          <div class="summary-icon">
            <i :class="getSummaryIcon()"></i>
          </div>
          <div class="summary-content">
            <h3 class="summary-title">{{ getSummaryTitle() }}</h3>
            <div class="summary-stats">
              <span class="stat-item">
                <strong>{{ testResults.passedTests }}</strong> réussis
              </span>
              <span class="stat-item">
                <strong>{{ testResults.failedTests }}</strong> échoués
              </span>
              <span class="stat-item">
                <strong>{{ getSuccessRate() }}%</strong> de réussite
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Tests par catégorie -->
      <div class="test-categories">
        <div
          v-for="category in getTestCategories()"
          :key="category.name"
          class="category-section"
        >
          <div class="category-header" @click="toggleCategory(category.name)">
            <h3 class="category-title">
              <i :class="category.icon" class="me-2"></i>
              {{ category.name }}
              <span class="category-stats">
                ({{ category.passed }}/{{ category.total }})
              </span>
            </h3>
            <i :class="categoryExpanded[category.name] ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"></i>
          </div>
          
          <div v-if="categoryExpanded[category.name]" class="category-content">
            <div
              v-for="test in category.tests"
              :key="test.description"
              class="test-item"
              :class="{ 'test-passed': test.passed, 'test-failed': !test.passed }"
            >
              <div class="test-status">
                <i :class="test.passed ? 'fas fa-check-circle text-green-500' : 'fas fa-times-circle text-red-500'"></i>
              </div>
              
              <div class="test-details">
                <h4 class="test-name">{{ test.description }}</h4>
                <div class="test-info">
                  <span class="test-expected">Attendu: {{ test.expected }}</span>
                  <span class="test-actual">Obtenu: {{ test.actual }}</span>
                </div>
                
                <div v-if="test.error" class="test-error">
                  <i class="fas fa-exclamation-triangle me-1"></i>
                  {{ test.error }}
                </div>
                
                <div v-if="test.details && showDetails[test.description]" class="test-details-content">
                  <pre>{{ JSON.stringify(test.details, null, 2) }}</pre>
                </div>
                
                <button
                  v-if="test.details"
                  @click="toggleDetails(test.description)"
                  class="details-toggle"
                >
                  {{ showDetails[test.description] ? 'Masquer' : 'Afficher' }} les détails
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Tests manuels -->
    <div class="manual-tests">
      <h2 class="section-title">
        <i class="fas fa-hand-pointer me-2"></i>
        Tests Manuels
      </h2>
      
      <div class="manual-test-grid">
        <div
          v-for="manualTest in manualTests"
          :key="manualTest.id"
          class="manual-test-card"
        >
          <div class="manual-test-header">
            <h3 class="manual-test-title">{{ manualTest.title }}</h3>
            <span class="manual-test-role">{{ manualTest.role }}</span>
          </div>
          
          <p class="manual-test-description">{{ manualTest.description }}</p>
          
          <div class="manual-test-steps">
            <h4>Étapes:</h4>
            <ol>
              <li v-for="step in manualTest.steps" :key="step">{{ step }}</li>
            </ol>
          </div>
          
          <div class="manual-test-expected">
            <h4>Résultat attendu:</h4>
            <p>{{ manualTest.expected }}</p>
          </div>
          
          <div class="manual-test-actions">
            <BaseButton
              variant="success"
              size="sm"
              @click="markManualTest(manualTest.id, true)"
            >
              ✓ Réussi
            </BaseButton>
            <BaseButton
              variant="danger"
              size="sm"
              @click="markManualTest(manualTest.id, false)"
            >
              ✗ Échoué
            </BaseButton>
          </div>
          
          <div v-if="manualTestResults[manualTest.id] !== undefined" class="manual-test-result">
            <span :class="manualTestResults[manualTest.id] ? 'text-green-600' : 'text-red-600'">
              {{ manualTestResults[manualTest.id] ? '✓ Test réussi' : '✗ Test échoué' }}
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import BaseButton from '@/components/ui/BaseButton.vue'
import { runIntegrationTests, generateTestReport, mockAuth, clearAuth } from '@/utils/testHelpers'

const router = useRouter()

const isRunning = ref(false)
const testResults = ref(null)
const categoryExpanded = reactive({})
const showDetails = reactive({})
const manualTestResults = reactive({})

const manualTests = ref([
  {
    id: 'login-citoyen',
    title: 'Connexion Citoyen',
    role: 'Citoyen',
    description: 'Test de connexion avec un compte citoyen validé',
    steps: [
      'Aller sur la page de connexion (/auth)',
      'Saisir les identifiants d\'un citoyen validé',
      'Cliquer sur "Se connecter"'
    ],
    expected: 'Redirection vers le dashboard citoyen avec accès aux fonctionnalités de vote et soumission de projets'
  },
  {
    id: 'access-admin-as-citizen',
    title: 'Accès Admin depuis Citoyen',
    role: 'Citoyen',
    description: 'Tentative d\'accès aux fonctions administrateur avec un compte citoyen',
    steps: [
      'Se connecter avec un compte citoyen',
      'Essayer d\'accéder à /admin-dashboard',
      'Essayer d\'accéder au journal d\'activité'
    ],
    expected: 'Accès refusé avec redirection vers le dashboard approprié'
  },
  {
    id: 'project-submission',
    title: 'Soumission de Projet',
    role: 'Citoyen',
    description: 'Test de soumission d\'un nouveau projet par un citoyen',
    steps: [
      'Se connecter avec un compte citoyen validé',
      'Aller sur la page de soumission de projet',
      'Remplir le formulaire avec des données valides',
      'Soumettre le projet'
    ],
    expected: 'Projet soumis avec succès, notification de confirmation, statut "en_attente"'
  },
  {
    id: 'municipality-validation',
    title: 'Validation Municipale',
    role: 'Municipalité',
    description: 'Test de validation d\'un compte citoyen par la municipalité',
    steps: [
      'Se connecter avec un compte municipalité',
      'Aller sur le dashboard municipal',
      'Voir la liste des comptes en attente',
      'Valider un compte citoyen'
    ],
    expected: 'Compte validé, notification envoyée au citoyen, accès complet accordé'
  },
  {
    id: 'admin-suspension',
    title: 'Suspension Utilisateur',
    role: 'Administrateur',
    description: 'Test de suspension d\'un utilisateur par l\'administrateur',
    steps: [
      'Se connecter avec un compte administrateur',
      'Aller sur la gestion des utilisateurs',
      'Sélectionner un utilisateur actif',
      'Appliquer une suspension avec motif'
    ],
    expected: 'Utilisateur suspendu, accès restreint, notification envoyée, entrée dans le journal'
  },
  {
    id: 'budget-configuration',
    title: 'Configuration Budget',
    role: 'Municipalité',
    description: 'Test de configuration du budget municipal',
    steps: [
      'Se connecter avec un compte municipalité',
      'Aller sur le dashboard municipal',
      'Modifier la configuration du budget',
      'Sauvegarder les modifications'
    ],
    expected: 'Budget configuré, modifications sauvegardées, mise à jour des indicateurs'
  }
])

const runAllTests = async () => {
  isRunning.value = true
  
  try {
    // Lancer les tests automatisés
    const results = await runIntegrationTests(router)
    testResults.value = results
    
    // Initialiser l'état d'expansion des catégories
    const categories = getTestCategories()
    categories.forEach(category => {
      categoryExpanded[category.name] = true
    })
    
  } catch (error) {
    console.error('Erreur lors des tests:', error)
  } finally {
    isRunning.value = false
  }
}

const getTestCategories = () => {
  if (!testResults.value) return []
  
  const categories = {}
  
  testResults.value.tests.forEach(test => {
    if (!categories[test.type]) {
      categories[test.type] = {
        name: test.type,
        icon: getTypeIcon(test.type),
        tests: [],
        passed: 0,
        total: 0
      }
    }
    
    categories[test.type].tests.push(test)
    categories[test.type].total++
    if (test.passed) categories[test.type].passed++
  })
  
  return Object.values(categories)
}

const getTypeIcon = (type) => {
  const icons = {
    'Route Access': 'fas fa-route',
    'Form Validation': 'fas fa-check-square',
    'API Permissions': 'fas fa-shield-alt',
    'Data Validation': 'fas fa-database'
  }
  return icons[type] || 'fas fa-cog'
}

const getSummaryClass = () => {
  if (!testResults.value) return ''
  const successRate = (testResults.value.passedTests / testResults.value.totalTests) * 100
  if (successRate === 100) return 'summary-success'
  if (successRate >= 80) return 'summary-warning'
  return 'summary-danger'
}

const getSummaryIcon = () => {
  if (!testResults.value) return 'fas fa-question'
  const successRate = (testResults.value.passedTests / testResults.value.totalTests) * 100
  if (successRate === 100) return 'fas fa-check-circle'
  if (successRate >= 80) return 'fas fa-exclamation-triangle'
  return 'fas fa-times-circle'
}

const getSummaryTitle = () => {
  if (!testResults.value) return 'Aucun test'
  const successRate = (testResults.value.passedTests / testResults.value.totalTests) * 100
  if (successRate === 100) return 'Tous les tests réussis'
  if (successRate >= 80) return 'Tests majoritairement réussis'
  return 'Plusieurs tests échoués'
}

const getSuccessRate = () => {
  if (!testResults.value) return 0
  return ((testResults.value.passedTests / testResults.value.totalTests) * 100).toFixed(1)
}

const toggleCategory = (categoryName) => {
  categoryExpanded[categoryName] = !categoryExpanded[categoryName]
}

const toggleDetails = (testDescription) => {
  showDetails[testDescription] = !showDetails[testDescription]
}

const markManualTest = (testId, passed) => {
  manualTestResults[testId] = passed
}

const downloadReport = () => {
  if (!testResults.value) return
  
  const report = generateTestReport(testResults.value)
  const blob = new Blob([report], { type: 'text/plain' })
  const url = URL.createObjectURL(blob)
  const a = document.createElement('a')
  a.href = url
  a.download = `rapport-tests-integration-${new Date().toISOString().split('T')[0]}.txt`
  document.body.appendChild(a)
  a.click()
  document.body.removeChild(a)
  URL.revokeObjectURL(url)
}

const clearResults = () => {
  testResults.value = null
  Object.keys(categoryExpanded).forEach(key => delete categoryExpanded[key])
  Object.keys(showDetails).forEach(key => delete showDetails[key])
}

onMounted(() => {
  // Nettoyer l'état d'authentification au montage
  clearAuth()
})
</script>

<style scoped>
.integration-test-view {
  padding: 2rem;
  max-width: 1200px;
  margin: 0 auto;
}

.test-header {
  text-align: center;
  margin-bottom: 2rem;
}

.test-title {
  font-size: 2rem;
  font-weight: 700;
  color: #1f2937;
  margin-bottom: 0.5rem;
}

.test-description {
  color: #6b7280;
  font-size: 1.125rem;
}

.test-controls {
  display: flex;
  gap: 1rem;
  justify-content: center;
  margin-bottom: 2rem;
  flex-wrap: wrap;
}

.test-results {
  margin-bottom: 3rem;
}

.results-summary {
  margin-bottom: 2rem;
}

.summary-card {
  display: flex;
  align-items: center;
  gap: 1.5rem;
  padding: 2rem;
  border-radius: 0.5rem;
  border: 2px solid;
}

.summary-success {
  background-color: #f0fdf4;
  border-color: #22c55e;
  color: #166534;
}

.summary-warning {
  background-color: #fffbeb;
  border-color: #f59e0b;
  color: #92400e;
}

.summary-danger {
  background-color: #fef2f2;
  border-color: #ef4444;
  color: #991b1b;
}

.summary-icon {
  font-size: 3rem;
}

.summary-title {
  font-size: 1.5rem;
  font-weight: 600;
  margin-bottom: 0.5rem;
}

.summary-stats {
  display: flex;
  gap: 1rem;
  flex-wrap: wrap;
}

.stat-item {
  font-size: 0.875rem;
}

.test-categories {
  space-y: 1rem;
}

.category-section {
  background: white;
  border: 1px solid #e5e7eb;
  border-radius: 0.5rem;
  margin-bottom: 1rem;
}

.category-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem 1.5rem;
  cursor: pointer;
  border-bottom: 1px solid #f3f4f6;
  transition: background-color 0.2s;
}

.category-header:hover {
  background-color: #f9fafb;
}

.category-title {
  font-size: 1.25rem;
  font-weight: 600;
  color: #374151;
  margin: 0;
}

.category-stats {
  font-size: 0.875rem;
  color: #6b7280;
  font-weight: normal;
}

.category-content {
  padding: 1rem;
}

.test-item {
  display: flex;
  gap: 1rem;
  padding: 1rem;
  border-radius: 0.375rem;
  margin-bottom: 0.5rem;
  transition: all 0.2s;
}

.test-passed {
  background-color: #f0fdf4;
  border: 1px solid #bbf7d0;
}

.test-failed {
  background-color: #fef2f2;
  border: 1px solid #fecaca;
}

.test-status {
  font-size: 1.25rem;
}

.test-details {
  flex: 1;
}

.test-name {
  font-weight: 600;
  margin-bottom: 0.5rem;
  color: #374151;
}

.test-info {
  display: flex;
  gap: 1rem;
  margin-bottom: 0.5rem;
  font-size: 0.875rem;
  flex-wrap: wrap;
}

.test-expected {
  color: #059669;
}

.test-actual {
  color: #dc2626;
}

.test-error {
  background-color: #fee2e2;
  color: #991b1b;
  padding: 0.5rem;
  border-radius: 0.25rem;
  font-size: 0.875rem;
  margin-bottom: 0.5rem;
}

.test-details-content {
  background-color: #f3f4f6;
  padding: 1rem;
  border-radius: 0.25rem;
  margin: 0.5rem 0;
}

.test-details-content pre {
  margin: 0;
  font-size: 0.75rem;
  overflow-x: auto;
}

.details-toggle {
  background: none;
  border: none;
  color: #3b82f6;
  cursor: pointer;
  font-size: 0.875rem;
  text-decoration: underline;
}

.manual-tests {
  margin-top: 3rem;
}

.section-title {
  font-size: 1.5rem;
  font-weight: 600;
  color: #374151;
  margin-bottom: 1.5rem;
}

.manual-test-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
  gap: 1.5rem;
}

.manual-test-card {
  background: white;
  border: 1px solid #e5e7eb;
  border-radius: 0.5rem;
  padding: 1.5rem;
}

.manual-test-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1rem;
}

.manual-test-title {
  font-size: 1.125rem;
  font-weight: 600;
  color: #374151;
  margin: 0;
}

.manual-test-role {
  background-color: #ddd6fe;
  color: #5b21b6;
  padding: 0.25rem 0.5rem;
  border-radius: 0.25rem;
  font-size: 0.75rem;
  font-weight: 500;
}

.manual-test-description {
  color: #6b7280;
  margin-bottom: 1rem;
}

.manual-test-steps,
.manual-test-expected {
  margin-bottom: 1rem;
}

.manual-test-steps h4,
.manual-test-expected h4 {
  font-size: 0.875rem;
  font-weight: 600;
  color: #374151;
  margin-bottom: 0.5rem;
}

.manual-test-steps ol {
  padding-left: 1.5rem;
  color: #6b7280;
  font-size: 0.875rem;
}

.manual-test-steps li {
  margin-bottom: 0.25rem;
}

.manual-test-expected p {
  color: #6b7280;
  font-size: 0.875rem;
  margin: 0;
}

.manual-test-actions {
  display: flex;
  gap: 0.5rem;
  margin-bottom: 1rem;
}

.manual-test-result {
  font-weight: 600;
  font-size: 0.875rem;
}

@media (max-width: 768px) {
  .integration-test-view {
    padding: 1rem;
  }
  
  .test-controls {
    flex-direction: column;
    align-items: center;
  }
  
  .summary-card {
    flex-direction: column;
    text-align: center;
  }
  
  .manual-test-grid {
    grid-template-columns: 1fr;
  }
  
  .test-info {
    flex-direction: column;
    gap: 0.25rem;
  }
}
</style>
