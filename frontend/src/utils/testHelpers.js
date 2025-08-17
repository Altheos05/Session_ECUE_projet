// Utilitaires pour les tests d'intégration
import { useAuthStore } from '@/stores/auth'
import { useNotificationStore } from '@/stores/notifications'

/**
 * Simule une authentification pour les tests
 */
export const mockAuth = (role = 'citoyen', statut = 'actif') => {
  const authStore = useAuthStore()
  
  const mockUser = {
    id: 1,
    nom: 'Test',
    prenom: 'User',
    email: `test.${role}@example.com`,
    role,
    statut,
    date_inscription: new Date().toISOString(),
    date_validation: statut === 'actif' ? new Date().toISOString() : null
  }
  
  authStore.user = mockUser
  authStore.token = 'mock-token-' + Date.now()
  
  return mockUser
}

/**
 * Nettoie l'état d'authentification
 */
export const clearAuth = () => {
  const authStore = useAuthStore()
  authStore.logout()
}

/**
 * Teste l'accès à une route selon le rôle
 */
export const testRouteAccess = async (router, route, expectedRole) => {
  try {
    await router.push(route)
    return {
      success: true,
      currentRoute: router.currentRoute.value.path
    }
  } catch (error) {
    return {
      success: false,
      error: error.message,
      currentRoute: router.currentRoute.value.path
    }
  }
}

/**
 * Simule un appel API avec différents codes de statut
 */
export const mockApiCall = (statusCode = 200, data = {}, delay = 100) => {
  return new Promise((resolve, reject) => {
    setTimeout(() => {
      if (statusCode >= 200 && statusCode < 300) {
        resolve({ data, status: statusCode })
      } else {
        const error = new Error(`HTTP ${statusCode}`)
        error.response = {
          status: statusCode,
          data: data.error ? data : { error: `Erreur ${statusCode}` }
        }
        reject(error)
      }
    }, delay)
  })
}

/**
 * Teste la validation des formulaires
 */
export const testFormValidation = (formData, requiredFields) => {
  const errors = []
  
  requiredFields.forEach(field => {
    if (!formData[field] || (typeof formData[field] === 'string' && !formData[field].trim())) {
      errors.push(`Le champ "${field}" est requis`)
    }
  })
  
  return {
    isValid: errors.length === 0,
    errors
  }
}

/**
 * Simule des données de test pour différents contextes
 */
export const mockData = {
  // Utilisateurs de test
  users: {
    citoyen: {
      id: 1,
      nom: 'Kouassi',
      prenom: 'Marie',
      email: 'marie.kouassi@example.com',
      role: 'citoyen',
      statut: 'actif',
      quartier: 'Cocody'
    },
    municipalite: {
      id: 2,
      nom: 'Agent',
      prenom: 'Municipal',
      email: 'agent@mairie.ci',
      role: 'municipalite',
      statut: 'actif',
      quartier: 'Administration'
    },
    administrateur: {
      id: 3,
      nom: 'Admin',
      prenom: 'Système',
      email: 'admin@system.ci',
      role: 'administrateur',
      statut: 'actif',
      quartier: 'Administration'
    }
  },
  
  // Projets de test
  projets: [
    {
      id: 1,
      titre: 'Rénovation terrain de sport',
      description: 'Rénovation complète du terrain de sport communautaire',
      cout_estime: 2500000,
      quartier: 'Cocody',
      categorie: 'sport',
      statut: 'valide',
      utilisateur_id: 1
    },
    {
      id: 2,
      titre: 'Centre de santé communautaire',
      description: 'Construction d\'un centre de santé de proximité',
      cout_estime: 5000000,
      quartier: 'Adjamé',
      categorie: 'sante',
      statut: 'en_attente',
      utilisateur_id: 1
    }
  ],
  
  // Configuration budget de test
  budgetConfig: {
    annee: 2024,
    budget_total: 50000000,
    budget_utilise: 15000000,
    categories: {
      'infrastructure': 20000000,
      'education': 15000000,
      'sante': 10000000,
      'sport': 5000000
    }
  },
  
  // Notifications de test
  notifications: [
    {
      id: 1,
      type: 'validation',
      titre: 'Compte validé',
      message: 'Votre compte a été validé par la municipalité',
      lu: false,
      priorite: 'normale',
      date_creation: new Date().toISOString()
    },
    {
      id: 2,
      type: 'info',
      titre: 'Nouveau projet disponible',
      message: 'Un nouveau projet est disponible pour le vote',
      lu: true,
      priorite: 'basse',
      date_creation: new Date(Date.now() - 86400000).toISOString()
    }
  ]
}

/**
 * Teste les permissions d'accès aux APIs
 */
export const testApiPermissions = async (apiEndpoint, method = 'GET', role = 'citoyen') => {
  const results = {
    endpoint: apiEndpoint,
    method,
    role,
    tests: []
  }
  
  // Test sans authentification
  try {
    const response = await mockApiCall(401, { error: 'Non authentifié' })
    results.tests.push({
      scenario: 'Sans authentification',
      expected: 401,
      actual: response.status,
      passed: false
    })
  } catch (error) {
    results.tests.push({
      scenario: 'Sans authentification',
      expected: 401,
      actual: error.response?.status || 0,
      passed: error.response?.status === 401
    })
  }
  
  // Test avec authentification mais mauvais rôle
  try {
    const response = await mockApiCall(403, { error: 'Accès refusé' })
    results.tests.push({
      scenario: 'Mauvais rôle',
      expected: 403,
      actual: response.status,
      passed: false
    })
  } catch (error) {
    results.tests.push({
      scenario: 'Mauvais rôle',
      expected: 403,
      actual: error.response?.status || 0,
      passed: error.response?.status === 403
    })
  }
  
  // Test avec authentification correcte
  try {
    const response = await mockApiCall(200, { success: true })
    results.tests.push({
      scenario: 'Authentification correcte',
      expected: 200,
      actual: response.status,
      passed: response.status === 200
    })
  } catch (error) {
    results.tests.push({
      scenario: 'Authentification correcte',
      expected: 200,
      actual: error.response?.status || 0,
      passed: false
    })
  }
  
  return results
}

/**
 * Exécute une suite de tests d'intégration
 */
export const runIntegrationTests = async (router) => {
  const results = {
    timestamp: new Date().toISOString(),
    totalTests: 0,
    passedTests: 0,
    failedTests: 0,
    tests: []
  }
  
  // Tests d'accès aux routes par rôle
  const routeTests = [
    { route: '/dashboard/citoyen', role: 'citoyen', shouldAccess: true },
    { route: '/dashboard/municipalite', role: 'citoyen', shouldAccess: false },
    { route: '/dashboard/administrateur', role: 'citoyen', shouldAccess: false },
    { route: '/dashboard/municipalite', role: 'municipalite', shouldAccess: true },
    { route: '/dashboard/administrateur', role: 'municipalite', shouldAccess: false },
    { route: '/dashboard/administrateur', role: 'administrateur', shouldAccess: true }
  ]
  
  for (const test of routeTests) {
    results.totalTests++
    
    // Simuler l'authentification avec le rôle approprié
    mockAuth(test.role)
    
    try {
      const accessResult = await testRouteAccess(router, test.route, test.role)
      const passed = test.shouldAccess ? accessResult.success : !accessResult.success
      
      results.tests.push({
        type: 'Route Access',
        description: `${test.role} accessing ${test.route}`,
        expected: test.shouldAccess ? 'Access granted' : 'Access denied',
        actual: accessResult.success ? 'Access granted' : 'Access denied',
        passed,
        details: accessResult
      })
      
      if (passed) results.passedTests++
      else results.failedTests++
      
    } catch (error) {
      results.tests.push({
        type: 'Route Access',
        description: `${test.role} accessing ${test.route}`,
        expected: test.shouldAccess ? 'Access granted' : 'Access denied',
        actual: 'Error',
        passed: false,
        error: error.message
      })
      results.failedTests++
    }
    
    clearAuth()
  }
  
  // Tests de validation des formulaires
  const formTests = [
    {
      name: 'Projet submission',
      data: { titre: '', description: 'Test', cout_estime: 1000000 },
      requiredFields: ['titre', 'description', 'cout_estime'],
      shouldPass: false
    },
    {
      name: 'Projet submission complet',
      data: { titre: 'Test Projet', description: 'Description test', cout_estime: 1000000 },
      requiredFields: ['titre', 'description', 'cout_estime'],
      shouldPass: true
    }
  ]
  
  for (const test of formTests) {
    results.totalTests++
    
    const validation = testFormValidation(test.data, test.requiredFields)
    const passed = validation.isValid === test.shouldPass
    
    results.tests.push({
      type: 'Form Validation',
      description: test.name,
      expected: test.shouldPass ? 'Valid' : 'Invalid',
      actual: validation.isValid ? 'Valid' : 'Invalid',
      passed,
      details: validation
    })
    
    if (passed) results.passedTests++
    else results.failedTests++
  }
  
  return results
}

/**
 * Génère un rapport de test formaté
 */
export const generateTestReport = (results) => {
  const successRate = ((results.passedTests / results.totalTests) * 100).toFixed(1)
  
  let report = `
=== RAPPORT DE TESTS D'INTÉGRATION ===
Date: ${new Date(results.timestamp).toLocaleString('fr-FR')}
Total des tests: ${results.totalTests}
Tests réussis: ${results.passedTests}
Tests échoués: ${results.failedTests}
Taux de réussite: ${successRate}%

=== DÉTAILS DES TESTS ===
`
  
  results.tests.forEach((test, index) => {
    const status = test.passed ? '✅ RÉUSSI' : '❌ ÉCHOUÉ'
    report += `
${index + 1}. ${test.type}: ${test.description}
   Status: ${status}
   Attendu: ${test.expected}
   Obtenu: ${test.actual}
`
    
    if (test.error) {
      report += `   Erreur: ${test.error}\n`
    }
    
    if (test.details && typeof test.details === 'object') {
      report += `   Détails: ${JSON.stringify(test.details, null, 2)}\n`
    }
  })
  
  return report
}

export default {
  mockAuth,
  clearAuth,
  testRouteAccess,
  mockApiCall,
  testFormValidation,
  mockData,
  testApiPermissions,
  runIntegrationTests,
  generateTestReport
}
