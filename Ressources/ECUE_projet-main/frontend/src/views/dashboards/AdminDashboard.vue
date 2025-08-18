<template>
  <div class="min-h-screen bg-dark-bg scrollbar-ci">
    <!-- Navigation -->
    <nav class="bg-dark-card border-b border-dark-border w-full">
      <div class="w-full px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <div class="flex items-center space-x-2 sm:space-x-3 min-w-0">
            <div class="w-8 h-8 bg-gradient-to-r from-orange-ci to-vert-ci rounded-lg flex-shrink-0"></div>
            <h1 class="text-lg sm:text-xl font-bold text-blanc-ci truncate">SubventionsCI</h1>
            <span class="hidden sm:inline text-sm text-orange-ci">Administration</span>
          </div>
          <div class="flex items-center space-x-2 sm:space-x-4 min-w-0">
            <div class="relative flex-shrink-0">
              <BellIcon @click="toggleNotificationPanel" class="w-6 h-6 text-blanc-ci-soft hover:text-orange-ci cursor-pointer" />
              <span v-if="unreadNotificationsCount > 0" class="absolute -top-2 -right-2 bg-status-rejete text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                {{ unreadNotificationsCount }}
              </span>
            </div>
            <div class="hidden md:block text-sm text-blanc-ci-soft truncate max-w-[200px]">
              Bienvenue, {{ authStore.fullName }}
            </div>
            <button @click="handleLogout" class="btn-secondary-orange text-sm flex-shrink-0">
              <span class="hidden sm:inline">Déconnexion</span>
              <span class="sm:hidden">Exit</span>
            </button>
          </div>
        </div>
      </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Header avec métriques système -->
      <div class="mb-8">
        <div class="flex justify-between items-center mb-4">
          <h2 class="text-3xl font-bold text-gradient-ci">
            Administration Système
          </h2>
          <div class="flex items-center space-x-4">
            <div v-if="isLoading" class="flex items-center text-sm text-blanc-ci-soft">
              <svg class="animate-spin h-4 w-4 mr-2" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              Actualisation...
            </div>
            <button 
              @click="autoRefreshEnabled = !autoRefreshEnabled"
              :class="[
                'px-3 py-1 rounded-md text-sm font-medium transition-all duration-200',
                autoRefreshEnabled 
                  ? 'bg-vert-ci/20 text-vert-ci hover:bg-vert-ci/30' 
                  : 'bg-dark-card text-blanc-ci-soft hover:bg-dark-bg'
              ]"
            >
              {{ autoRefreshEnabled ? 'Auto-refresh: ON' : 'Auto-refresh: OFF' }}
            </button>
            <button 
              @click="loadDashboardData"
              class="px-3 py-1 rounded-md text-sm font-medium bg-orange-ci/20 text-orange-ci hover:bg-orange-ci/30 transition-all duration-200"
            >
              Rafraîchir maintenant
            </button>
          </div>
        </div>
        
        <!-- Métriques globales -->
        <div class="grid grid-cols-1 md:grid-cols-5 gap-6 mb-8">
          <div class="card-dark ci-glow-orange">
            <div class="flex items-center">
              <div class="w-10 h-10 bg-orange-ci/20 rounded-full flex items-center justify-center">
                <DocumentTextIcon class="w-5 h-5 text-orange-ci" />
              </div>
              <div class="ml-4">
                <p class="text-2xl font-bold text-blanc-ci">{{ stats.total_demandes || 0 }}</p>
                <p class="text-blanc-ci-soft/80 text-sm">Total Demandes</p>
              </div>
            </div>
          </div>
          
          <div class="card-dark ci-glow-vert">
            <div class="flex items-center">
              <div class="w-10 h-10 bg-vert-ci/20 rounded-full flex items-center justify-center">
                <UsersIcon class="w-5 h-5 text-vert-ci" />
              </div>
              <div class="ml-4">
                <p class="text-2xl font-bold text-blanc-ci">{{ stats.total_users || 0 }}</p>
                <p class="text-blanc-ci-soft/80 text-sm">Utilisateurs</p>
              </div>
            </div>
          </div>
          
          <div class="card-dark ci-glow-orange">
            <div class="flex items-center">
              <div class="w-10 h-10 bg-orange-ci/20 rounded-full flex items-center justify-center">
                <BuildingOfficeIcon class="w-5 h-5 text-orange-ci" />
              </div>
              <div class="ml-4">
                <p class="text-2xl font-bold text-blanc-ci">{{ organismes.length }}</p>
                <p class="text-blanc-ci-soft/80 text-sm">Organismes</p>
              </div>
            </div>
          </div>
          
          <div class="card-dark ci-glow-vert">
            <div class="flex items-center">
              <div class="w-10 h-10 bg-vert-ci/20 rounded-full flex items-center justify-center">
                <CurrencyEuroIcon class="w-5 h-5 text-vert-ci" />
              </div>
              <div class="ml-4">
                <p class="text-2xl font-bold text-blanc-ci">{{ formatCurrency(stats.budget_total_disponible || 0) }}</p>
                <p class="text-blanc-ci-soft/80 text-sm">Budget Total Disponible</p>
              </div>
            </div>
          </div>
          
          <div class="card-dark ci-glow-orange">
            <div class="flex items-center">
              <div class="w-10 h-10 bg-status-rejete/20 rounded-full flex items-center justify-center">
                <ExclamationTriangleIcon class="w-5 h-5 text-status-rejete-foreground" />
              </div>
              <div class="ml-4">
                <p class="text-2xl font-bold text-blanc-ci">{{ systemAlerts.length }}</p>
                <p class="text-blanc-ci-soft/80 text-sm">Alertes</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Onglets -->
      <div class="flex space-x-1 mb-6 bg-dark-card p-1 rounded-lg">
        <button 
          v-for="tab in tabs" 
          :key="tab.id"
          @click="activeTab = tab.id"
          :class="[
            'px-4 py-2 rounded-md text-sm font-medium transition-all duration-200',
            activeTab === tab.id 
              ? 'bg-orange-ci text-dark-bg shadow-lg shadow-orange-ci/30' 
              : 'text-blanc-ci-soft hover:text-blanc-ci hover:bg-dark-bg/50'
          ]"
        >
          {{ tab.name }}
        </button>
      </div>

      <!-- Contenu des onglets -->
      <div class="space-y-8">
        <!-- Onglet Vue d'ensemble -->
        <div v-if="activeTab === 'overview'">
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Graphique des demandes par statut -->
            <div class="card-dark">
              <h3 class="text-lg font-semibold text-blanc-ci mb-4">Répartition par statut</h3>
              <div class="space-y-3">
                <div v-for="item in stats.demandes_par_statut" :key="item.statut" class="flex justify-between items-center">
                  <span class="text-blanc-ci-soft capitalize">{{ item.statut.replace('_', ' ') }}</span>
                  <div class="flex items-center space-x-2">
                    <div class="w-24 bg-dark-bg rounded-full h-2">
                      <div 
                        class="h-2 rounded-full"
                        :class="getStatusColor(item.statut)"
                        :style="{ width: `${(item.count / stats.total_demandes) * 100}%` }"
                      ></div>
                    </div>
                    <span class="text-blanc-ci font-semibold min-w-[2rem]">{{ item.count }}</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Activité récente -->
            <div class="card-dark">
              <h3 class="text-lg font-semibold text-blanc-ci mb-4">Activité récente</h3>
              <div class="space-y-3">
                <div v-for="activity in recentActivity" :key="activity.id" class="flex items-start space-x-3">
                  <div :class="'w-2 h-2 rounded-full mt-2 ' + getActivityColor(activity.action_type)"></div>
                  <div class="flex-1">
                    <p class="text-sm text-blanc-ci">{{ activity.description }}</p>
                    <p class="text-xs text-blanc-ci-soft/60 mt-1">
                      Par {{ activity.user_prenom }} {{ activity.user_nom }} ({{ activity.user_role }})
                    </p>
                    <p class="text-xs text-blanc-ci-soft/80">{{ formatDateTime(activity.created_at) }}</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Onglet Gestion utilisateurs -->
        <div v-if="activeTab === 'users'" class="space-y-6">
          <div class="card-dark">
            <div class="flex justify-between items-center mb-6">
              <h3 class="text-xl font-semibold text-blanc-ci">Gestion des utilisateurs</h3>
              <button @click="showCreateUserModal = true" class="btn-primary-orange">
                <PlusIcon class="w-4 h-4 mr-2" />
                Nouvel utilisateur
              </button>
            </div>
            
            <div class="flex space-x-4 mb-6">
              <label for="userSearch" class="sr-only">Rechercher un utilisateur</label>
              <input id="userSearch" name="userSearch" v-model="userSearch" type="text" placeholder="Rechercher..." class="input-dark" />
              <label for="userRoleFilter" class="sr-only">Filtrer par rôle</label>
              <select id="userRoleFilter" name="userRoleFilter" v-model="userRoleFilter" class="input-dark">
                <option value="">Tous les rôles</option>
                <option value="demandeur">Demandeur</option>
                <option value="instructeur">Instructeur</option>
                <option value="commission">Commission</option>
                <option value="admin">Admin</option>
              </select>
            </div>
            
            <div class="overflow-x-auto">
              <table class="min-w-full divide-y divide-dark-border">
                <thead>
                  <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-blanc-ci-soft uppercase tracking-wider">Utilisateur</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-blanc-ci-soft uppercase tracking-wider">Rôle</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-blanc-ci-soft uppercase tracking-wider">Organisme</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-blanc-ci-soft uppercase tracking-wider">Statut</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-blanc-ci-soft uppercase tracking-wider">Actions</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-dark-border">
                  <tr v-for="user in filteredUsers" :key="user.id" class="hover:bg-dark-bg/50">
                    <td class="px-6 py-4 whitespace-nowrap">
                      <div class="flex items-center">
                        <div class="ml-3">
                          <p class="text-blanc-ci text-sm">{{ user.prenom }} {{ user.nom_famille }}</p>
                          <p class="text-xs text-blanc-ci-soft">{{ user.email }}</p>
                        </div>
                      </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <span :class="'px-2 py-1 text-xs font-semibold rounded-full ' + getRoleColor(user.role)">{{ user.role }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-blanc-ci-soft">{{ getOrganismeName(user.organisme_id) }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <span :class="'px-2 py-1 text-xs font-semibold rounded-full ' + (user.actif ? 'bg-status-valide/20 text-status-valide-foreground' : 'bg-status-rejete/20 text-status-rejete-foreground')">{{ user.actif ? 'Actif' : 'Suspendu' }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                      <button @click="editUser(user)" class="text-orange-ci hover:text-orange-ci-light mr-3">Modifier</button>
                      <button @click="toggleUserStatus(user)" class="text-status-instruction-foreground hover:text-status-instruction mr-3">{{ user.actif ? 'Suspendre' : 'Activer' }}</button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Onglet Organismes -->
        <div v-if="activeTab === 'organismes'" class="space-y-6">
          <div class="card-dark">
            <div class="flex justify-between items-center mb-6">
              <h3 class="text-xl font-semibold text-blanc-ci">Gestion des organismes</h3>
              <button @click="showCreateOrganismeModal = true" class="btn-primary-orange">
                <PlusIcon class="w-4 h-4 mr-2" />
                Nouvel organisme
              </button>
            </div>
            
            <div class="overflow-x-auto">
              <table class="min-w-full divide-y divide-dark-border">
                <thead>
                  <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-blanc-ci-soft uppercase tracking-wider">Nom</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-blanc-ci-soft uppercase tracking-wider">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-blanc-ci-soft uppercase tracking-wider">Nombre d'utilisateurs</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-blanc-ci-soft uppercase tracking-wider">Nombre de demandes</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-blanc-ci-soft uppercase tracking-wider">Actions</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-dark-border">
                  <tr v-for="organisme in organismes" :key="organisme.id" class="hover:bg-dark-bg/50">
                    <td class="px-6 py-4 whitespace-nowrap">
                      <div class="text-blanc-ci text-sm font-medium">{{ organisme.nom }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <span class="px-2 py-1 text-xs font-semibold rounded-full bg-vert-ci/20 text-vert-ci">{{ organisme.type || 'Non défini' }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-blanc-ci-soft">
                      {{ getUsersCountByOrganisme(organisme.id) }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-blanc-ci-soft">
                      {{ getDemandesCountByOrganisme(organisme.id) }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                      <button @click="editOrganisme(organisme)" class="text-orange-ci hover:text-orange-ci-light mr-3">Modifier</button>
                      <button @click="deleteOrganisme(organisme)" class="text-status-rejete-foreground hover:text-status-rejete">Supprimer</button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Onglet Configuration -->
        <div v-if="activeTab === 'config'" class="space-y-6">
          <div class="card-dark">
            <h3 class="text-xl font-semibold text-blanc-ci mb-6">Règles métier</h3>
            <div class="space-y-4">
              <div v-for="rule in businessRules" :key="rule.id" class="bg-dark-bg/30 p-4 rounded-lg">
                <div class="flex justify-between items-start">
                  <div class="flex-1">
                    <h4 class="text-blanc-ci font-medium">{{ rule.nom }}</h4>
                    <p class="text-blanc-ci-soft/80 text-sm mt-1">{{ rule.description }}</p>
                    <div class="flex items-center mt-2">
                      <span :class="'px-2 py-1 text-xs rounded-full ' + (rule.actif ? 'bg-status-valide/20 text-status-valide-foreground' : 'bg-status-brouillon/20 text-status-brouillon-foreground')">{{ rule.actif ? 'Actif' : 'Inactif' }}</span>
                    </div>
                  </div>
                  <div class="flex space-x-2">
                    <button @click="toggleRuleStatus(rule)" :class="rule.actif ? 'btn-secondary-orange' : 'btn-primary-orange'">{{ rule.actif ? 'Désactiver' : 'Activer' }}</button>
                    <button @click="editRule(rule)" class="text-orange-ci hover:text-orange-ci-light">Modifier</button>
                  </div>
                </div>
              </div>
            </div>
            <button @click="showNewRuleModal = true" class="btn-primary-orange mt-4">
              <PlusIcon class="w-4 h-4 mr-2" />
              Nouvelle règle
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Modals -->
    <Modal :isOpen="showNewRuleModal" @close="showNewRuleModal = false" :title="editingRule ? 'Modifier la règle' : 'Nouvelle règle métier'">
      <form @submit.prevent="saveRule" class="space-y-4">
        <div>
          <label class="label text-blanc-ci">Nom</label>
          <input v-model="newRule.nom" type="text" class="input-dark w-full" required />
        </div>
        <div>
          <label class="label text-blanc-ci">Description</label>
          <textarea v-model="newRule.description" class="textarea-dark w-full" rows="3"></textarea>
        </div>
        <div>
          <label class="label text-blanc-ci">Condition (JSON)</label>
          <textarea v-model="newRule.condition_json" class="textarea-dark w-full" rows="5" required></textarea>
          <p class="text-xs text-blanc-ci-soft/60 mt-1">Format: {"field": "montant", "operator": ">", "value": 50000}</p>
        </div>
        <div>
          <label class="label text-blanc-ci">Action (JSON)</label>
          <textarea v-model="newRule.action_json" class="textarea-dark w-full" rows="5" required></textarea>
          <p class="text-xs text-blanc-ci-soft/60 mt-1">Format: {"action": "require_approval", "level": "commission"}</p>
        </div>
      </form>
      <template #footer>
        <button @click="showNewRuleModal = false" class="btn-ghost-orange">Annuler</button>
        <button @click="saveRule" class="btn-primary-orange">{{ editingRule ? 'Enregistrer' : 'Créer' }}</button>
      </template>
    </Modal>

    <NotificationPanel v-if="showNotificationPanel" @close="showNotificationPanel = false" />
    
    <!-- Modal Création Utilisateur -->
    <Modal :isOpen="showCreateUserModal" @close="showCreateUserModal = false" title="Nouvel utilisateur">
      <form @submit.prevent="createUser" class="space-y-4">
        <div>
          <label class="label text-blanc-ci">Prénom</label>
          <input v-model="newUser.prenom" type="text" class="input-dark w-full" required />
        </div>
        <div>
          <label class="label text-blanc-ci">Nom</label>
          <input v-model="newUser.nom_famille" type="text" class="input-dark w-full" required />
        </div>
        <div>
          <label class="label text-blanc-ci">Email</label>
          <input v-model="newUser.email" type="email" class="input-dark w-full" required />
        </div>
        <div>
          <label class="label text-blanc-ci">Mot de passe</label>
          <input v-model="newUser.password" type="password" class="input-dark w-full" required />
        </div>
        <div>
          <label class="label text-blanc-ci">Rôle</label>
          <select v-model="newUser.role" class="input-dark w-full" required>
            <option value="">Sélectionner un rôle</option>
            <option value="demandeur">Demandeur</option>
            <option value="instructeur">Instructeur</option>
            <option value="commission">Commission</option>
            <option value="admin">Admin</option>
          </select>
        </div>
        <div>
          <label class="label text-blanc-ci">Organisme</label>
          <select v-model="newUser.organisme_id" class="input-dark w-full" required>
            <option value="">Sélectionner un organisme</option>
            <option v-for="org in organismes" :key="org.id" :value="org.id">
              {{ org.nom }}
            </option>
          </select>
        </div>
      </form>
      <template #footer>
        <button @click="showCreateUserModal = false" class="btn-ghost-orange">Annuler</button>
        <button @click="createUser" :disabled="isCreatingUser" class="btn-primary-orange">
          <span v-if="isCreatingUser">Création...</span>
          <span v-else>Créer</span>
        </button>
      </template>
    </Modal>
    
    <!-- Modal Création Organisme -->
    <Modal :isOpen="showCreateOrganismeModal" @close="showCreateOrganismeModal = false" title="Nouvel organisme">
      <form @submit.prevent="createOrganisme" class="space-y-4">
        <div>
          <label class="label text-blanc-ci">Nom de l'organisme</label>
          <input v-model="newOrganisme.nom" type="text" class="input-dark w-full" required />
        </div>
        <div>
          <label class="label text-blanc-ci">Type</label>
          <select v-model="newOrganisme.type" class="input-dark w-full" required>
            <option value="">Sélectionner un type</option>
            <option value="ministere">Ministère</option>
            <option value="agence">Agence</option>
            <option value="etablissement">Établissement public</option>
            <option value="collectivite">Collectivité</option>
            <option value="autre">Autre</option>
          </select>
        </div>
      </form>
      <template #footer>
        <button @click="showCreateOrganismeModal = false" class="btn-ghost-orange">Annuler</button>
        <button @click="createOrganisme" :disabled="isCreatingOrganisme" class="btn-primary-orange">
          <span v-if="isCreatingOrganisme">Création...</span>
          <span v-else>Créer</span>
        </button>
      </template>
    </Modal>
    
    <!-- Modal Edition Utilisateur -->
    <Modal :isOpen="showEditUserModal" @close="showEditUserModal = false" title="Modifier l'utilisateur">
      <form @submit.prevent="updateUser" class="space-y-4">
        <div>
          <label class="label text-blanc-ci">Prénom</label>
          <input v-model="editedUser.prenom" type="text" class="input-dark w-full" required />
        </div>
        <div>
          <label class="label text-blanc-ci">Nom</label>
          <input v-model="editedUser.nom_famille" type="text" class="input-dark w-full" required />
        </div>
        <div>
          <label class="label text-blanc-ci">Email</label>
          <input v-model="editedUser.email" type="email" class="input-dark w-full" required />
        </div>
        <div>
          <label class="label text-blanc-ci">Nouveau mot de passe (optionnel)</label>
          <input v-model="editedUser.password" type="password" class="input-dark w-full" placeholder="Laisser vide pour ne pas changer" />
        </div>
        <div>
          <label class="label text-blanc-ci">Rôle</label>
          <select v-model="editedUser.role" class="input-dark w-full" required>
            <option value="demandeur">Demandeur</option>
            <option value="instructeur">Instructeur</option>
            <option value="commission">Commission</option>
            <option value="admin">Admin</option>
          </select>
        </div>
        <div>
          <label class="label text-blanc-ci">Organisme</label>
          <select v-model="editedUser.organisme_id" class="input-dark w-full" required>
            <option value="">Sélectionner un organisme</option>
            <option v-for="org in organismes" :key="org.id" :value="org.id">
              {{ org.nom }}
            </option>
          </select>
        </div>
      </form>
      <template #footer>
        <button @click="showEditUserModal = false" class="btn-ghost-orange">Annuler</button>
        <button @click="updateUser" :disabled="isUpdatingUser" class="btn-primary-orange">
          <span v-if="isUpdatingUser">Mise à jour...</span>
          <span v-else>Enregistrer</span>
        </button>
      </template>
    </Modal>
    
    <!-- Modal Edition Organisme -->
    <Modal :isOpen="showEditOrganismeModal" @close="showEditOrganismeModal = false" title="Modifier l'organisme">
      <form @submit.prevent="updateOrganisme" class="space-y-4">
        <div>
          <label class="label text-blanc-ci">Nom de l'organisme</label>
          <input v-model="editedOrganisme.nom" type="text" class="input-dark w-full" required />
        </div>
        <div>
          <label class="label text-blanc-ci">Type</label>
          <select v-model="editedOrganisme.type" class="input-dark w-full" required>
            <option value="ministere">Ministère</option>
            <option value="agence">Agence</option>
            <option value="etablissement">Établissement public</option>
            <option value="collectivite">Collectivité</option>
            <option value="autre">Autre</option>
          </select>
        </div>
      </form>
      <template #footer>
        <button @click="showEditOrganismeModal = false" class="btn-ghost-orange">Annuler</button>
        <button @click="updateOrganisme" :disabled="isUpdatingOrganisme" class="btn-primary-orange">
          <span v-if="isUpdatingOrganisme">Mise à jour...</span>
          <span v-else>Enregistrer</span>
        </button>
      </template>
    </Modal>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, watch } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../../stores/auth'
import { apiService } from '../../services/api'
import {
  TransitionRoot,
  TransitionChild,
  Dialog,
  DialogPanel,
  DialogTitle,
} from '@headlessui/vue'
import {
  DocumentTextIcon,
  BuildingOfficeIcon,
  CurrencyEuroIcon,
  PlusIcon,
  BellIcon,
  UsersIcon,
  ExclamationTriangleIcon,
  PencilIcon
} from '@heroicons/vue/24/outline'
import NotificationPanel from '../../components/NotificationPanel.vue'
import Modal from '../../components/Modal.vue'

const router = useRouter()
const authStore = useAuthStore()

const demandes = ref([])
const organismes = ref([])
const users = ref([])
const stats = ref({})
const businessRules = ref([])
const isLoading = ref(true)
const isCreatingUser = ref(false)
const isCreatingOrganisme = ref(false)

const activeTab = ref('overview')
const tabs = ref([
  { id: 'overview', name: 'Vue d\'ensemble' },
  { id: 'users', name: 'Utilisateurs' },
  { id: 'organismes', name: 'Organismes' },
  { id: 'config', name: 'Configuration' }
])

const showCreateUserModal = ref(false)
const showCreateOrganismeModal = ref(false)
const showNewRuleModal = ref(false)
const showEditUserModal = ref(false)
const showEditOrganismeModal = ref(false)
const isUpdatingUser = ref(false)
const isUpdatingOrganisme = ref(false)

const userRoleFilter = ref('')
const userOrganismeFilter = ref('')
const userSearch = ref('')

const newUser = ref({
  prenom: '',
  nom_famille: '',
  email: '',
  password: '',
  role: '',
  organisme_id: ''
})

const newOrganisme = ref({
  nom: '',
  type: ''
})

const editedUser = ref({})
const editedOrganisme = ref({})

const systemSettings = ref({
  maxInstructionDays: 30,
  maxBudgetPerDemande: 1000000,
  emailNotifications: true,
  maintenanceMode: false
})

const recentActivity = ref([])
const systemAlerts = ref([])
const notifications = ref([])
const showNotificationPanel = ref(false)

const editingRule = ref(null)
const refreshInterval = ref(null)
const autoRefreshEnabled = ref(true)
const refreshIntervalTime = 30000 // 30 secondes
const newRule = ref({
  nom: '',
  description: '',
  condition_json: '',
  action_json: ''
})

const unreadNotificationsCount = computed(() => {
  if (!Array.isArray(notifications.value)) return 0;
  return notifications.value.filter(n => !n.est_lu).length
})

const filteredUsers = computed(() => {
  let filtered = users.value
  
  if (userSearch.value) {
    const searchTerm = userSearch.value.toLowerCase()
    filtered = filtered.filter(u => 
      u.prenom.toLowerCase().includes(searchTerm) ||
      u.nom_famille.toLowerCase().includes(searchTerm) ||
      u.email.toLowerCase().includes(searchTerm)
    )
  }

  if (userRoleFilter.value) {
    filtered = filtered.filter(u => u.role === userRoleFilter.value)
  }
  
  return filtered
})

const handleLogout = async () => {
  await authStore.logout()
  router.push('/')
}

const formatCurrency = (amount) => {
  return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'XOF' }).format(amount)
}

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString('fr-FR')
}

const formatDateTime = (dateString) => {
  const date = new Date(dateString)
  const options = {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  }
  return date.toLocaleString('fr-FR', options)
}

const getStatusColor = (status) => {
  const colors = {
    brouillon: 'bg-status-brouillon',
    deposé: 'bg-status-depose',
    en_instruction: 'bg-status-instruction',
    validé: 'bg-status-valide',
    rejeté: 'bg-status-rejete',
    en_attente_commission: 'bg-status-commission'
  }
  return colors[status] || 'bg-gray-500'
}

const getRoleColor = (role) => {
  const colors = {
    demandeur: 'bg-status-depose/20 text-status-depose-foreground',
    instructeur: 'bg-status-instruction/20 text-status-instruction-foreground',
    commission: 'bg-status-commission/20 text-status-commission-foreground',
    admin: 'bg-orange-ci/20 text-orange-ci'
  }
  return colors[role] || 'bg-gray-600/20 text-gray-300'
}

const getActivityColor = (type) => {
  const colors = {
    CREATE: 'bg-vert-ci',
    UPDATE: 'bg-status-instruction',
    DELETE: 'bg-status-rejete',
    STATUS_CHANGE: 'bg-orange-ci',
    LOGIN: 'bg-status-depose',
    LOGOUT: 'bg-dark-border',
    // Anciens types pour compatibilité
    creation: 'bg-vert-ci',
    validation: 'bg-orange-ci',
    rejection: 'bg-status-rejete',
    modification: 'bg-status-depose'
  }
  return colors[type] || 'bg-gray-500'
}

const getOrganismeName = (organismeId) => {
  const org = organismes.value.find(o => o.id == organismeId)
  return org ? org.nom : 'Non défini'
}

async function loadDashboardData() {
  try {
    isLoading.value = true
    console.log('Loading dashboard data...')
    
    // Charger les statistiques depuis le nouveau endpoint
    try {
      const statsResponse = await apiService.get('/dashboard/stats')
      if (statsResponse.success && statsResponse.data) {
        const data = statsResponse.data
        stats.value = {
          total_demandes: data.totalDemandes,
          total_users: data.totalUtilisateurs,
          total_montant_accorde: data.montantTotalAccorde,
          budget_total_disponible: data.budgetTotalDisponible,
          demandes_par_statut: data.demandesParStatut || []
        }
        
        // Récupérer les demandes récentes si disponibles
        if (data.demandesRecentes) {
          demandes.value = data.demandesRecentes
        }
      }
    } catch (error) {
      console.error('Erreur chargement stats:', error)
      stats.value = {
        total_demandes: 0,
        total_users: 0,
        total_montant_accorde: 0,
        demandes_par_statut: []
      }
    }
    
    // Charger les organismes
    try {
      const organismesData = await apiService.getOrganismes()
      organismes.value = organismesData.data || []
    } catch (error) {
      console.error('Erreur chargement organismes:', error)
      organismes.value = []
    }
    
    // Charger les utilisateurs si admin
    if (authStore.user?.role === 'admin') {
      try {
        const usersResponse = await apiService.get('/users')
        if (usersResponse.success && usersResponse.data) {
          users.value = usersResponse.data
        }
      } catch (error) {
        console.error('Erreur chargement utilisateurs:', error)
        users.value = []
      }
    }
    
    // Charger l'historique des activités
    try {
      const historyResponse = await apiService.get('/activity-log?limit=10')
      if (historyResponse.success && historyResponse.data) {
        recentActivity.value = historyResponse.data
      }
    } catch (error) {
      console.error('Erreur chargement historique:', error)
      recentActivity.value = []
    }
    
    // Pour le moment, pas de règles métier ni de notifications
    businessRules.value = []
    notifications.value = []
    
  } catch (error) {
    console.error('Erreur lors du chargement des données:', error)
  } finally {
    isLoading.value = false
  }
}

const editUser = (user) => {
  editedUser.value = { ...user }
  showEditUserModal.value = true
}

const toggleUserStatus = (user) => {
  apiService.toggleUserStatus(user.id)
    .then(response => {
      if (response.success) {
        user.actif = response.new_status
      }
    })
}

const toggleRuleStatus = (rule) => {
  apiService.toggleRuleStatus(rule.id)
    .then(response => {
      if (response.success) {
        rule.actif = response.new_status
      }
    })
}

const editRule = (rule) => {
  editingRule.value = { ...rule }
  showNewRuleModal.value = true
}

const saveRule = async () => {
  try {
    const ruleData = { ...newRule.value }
    if (editingRule.value) {
      ruleData.id = editingRule.value
      await apiService.updateBusinessRule(ruleData)
    } else {
      await apiService.addBusinessRule(ruleData)
    }
    showNewRuleModal.value = false
    loadDashboardData()
  } catch (error) {
    console.error('Erreur lors de l\'enregistrement de la règle:', error)
  }
}

const toggleNotificationPanel = () => {
  showNotificationPanel.value = !showNotificationPanel.value
  if (showNotificationPanel.value) {
    loadNotifications()
  }
}

const loadNotifications = async () => {
  // Pour le moment, pas de notifications
  notifications.value = []
}

const getUsersCountByOrganisme = (organismeId) => {
  return users.value.filter(u => u.organisme_id == organismeId).length
}

const getDemandesCountByOrganisme = (organismeId) => {
  return demandes.value.filter(d => d.organisme_id == organismeId).length
}

const editOrganisme = (organisme) => {
  editedOrganisme.value = { ...organisme }
  showEditOrganismeModal.value = true
}

const deleteOrganisme = async (organisme) => {
  if (confirm(`Êtes-vous sûr de vouloir supprimer l'organisme "${organisme.nom}" ?`)) {
    try {
      await apiService.deleteOrganisme(organisme.id)
      await loadDashboardData()
    } catch (error) {
      console.error('Erreur lors de la suppression:', error)
      alert('Impossible de supprimer cet organisme')
    }
  }
}

const createUser = async () => {
  try {
    isCreatingUser.value = true
    
    // Validation basique
    if (!newUser.value.prenom || !newUser.value.nom_famille || !newUser.value.email || 
        !newUser.value.password || !newUser.value.role || !newUser.value.organisme_id) {
      alert('Veuillez remplir tous les champs')
      return
    }
    
    const response = await apiService.post('/users', {
      prenom: newUser.value.prenom,
      nom_famille: newUser.value.nom_famille,
      email: newUser.value.email,
      mot_de_passe: newUser.value.password,
      role: newUser.value.role,
      organisme_id: parseInt(newUser.value.organisme_id)
    })
    
    if (response.success) {
      // Réinitialiser le formulaire
      newUser.value = {
        prenom: '',
        nom_famille: '',
        email: '',
        password: '',
        role: '',
        organisme_id: ''
      }
      
      showCreateUserModal.value = false
      await loadDashboardData()
      alert('Utilisateur créé avec succès')
    } else {
      alert(response.message || 'Erreur lors de la création de l\'utilisateur')
    }
  } catch (error) {
    console.error('Erreur création utilisateur:', error)
    alert('Erreur lors de la création de l\'utilisateur')
  } finally {
    isCreatingUser.value = false
  }
}

const createOrganisme = async () => {
  try {
    isCreatingOrganisme.value = true
    
    // Validation basique
    if (!newOrganisme.value.nom || !newOrganisme.value.type) {
      alert('Veuillez remplir tous les champs')
      return
    }
    
    const response = await apiService.post('/organismes', {
      nom: newOrganisme.value.nom,
      type: newOrganisme.value.type
    })
    
    if (response.success) {
      // Réinitialiser le formulaire
      newOrganisme.value = {
        nom: '',
        type: ''
      }
      
      showCreateOrganismeModal.value = false
      await loadDashboardData()
      alert('Organisme créé avec succès')
    } else {
      alert(response.message || 'Erreur lors de la création de l\'organisme')
    }
  } catch (error) {
    console.error('Erreur création organisme:', error)
    alert('Erreur lors de la création de l\'organisme')
  } finally {
    isCreatingOrganisme.value = false
  }
}

const updateUser = async () => {
  try {
    isUpdatingUser.value = true
    
    // Validation basique
    if (!editedUser.value.prenom || !editedUser.value.nom_famille || !editedUser.value.email ||
        !editedUser.value.role || !editedUser.value.organisme_id) {
      alert('Veuillez remplir tous les champs obligatoires')
      return
    }
    
    // Préparer les données à envoyer
    const userData = {
      prenom: editedUser.value.prenom,
      nom_famille: editedUser.value.nom_famille,
      email: editedUser.value.email,
      role: editedUser.value.role,
      organisme_id: parseInt(editedUser.value.organisme_id)
    }
    
    // Ajouter le mot de passe seulement s'il est renseigné
    if (editedUser.value.password) {
      userData.mot_de_passe = editedUser.value.password
    }
    
    const response = await apiService.put(`/users/${editedUser.value.id}`, userData)
    
    if (response.success) {
      showEditUserModal.value = false
      await loadDashboardData()
      alert('Utilisateur modifié avec succès')
    } else {
      alert(response.message || 'Erreur lors de la modification de l\'utilisateur')
    }
  } catch (error) {
    console.error('Erreur modification utilisateur:', error)
    alert('Erreur lors de la modification de l\'utilisateur')
  } finally {
    isUpdatingUser.value = false
  }
}

const updateOrganisme = async () => {
  try {
    isUpdatingOrganisme.value = true
    
    // Validation basique
    if (!editedOrganisme.value.nom || !editedOrganisme.value.type) {
      alert('Veuillez remplir tous les champs')
      return
    }
    
    const response = await apiService.put(`/organismes/${editedOrganisme.value.id}`, {
      nom: editedOrganisme.value.nom,
      type: editedOrganisme.value.type
    })
    
    if (response.success) {
      showEditOrganismeModal.value = false
      await loadDashboardData()
      alert('Organisme modifié avec succès')
    } else {
      alert(response.message || 'Erreur lors de la modification de l\'organisme')
    }
  } catch (error) {
    console.error('Erreur modification organisme:', error)
    alert('Erreur lors de la modification de l\'organisme')
  } finally {
    isUpdatingOrganisme.value = false
  }
}

onMounted(() => {
  loadDashboardData()
  
  // Configurer le rafraîchissement automatique
  if (autoRefreshEnabled.value) {
    refreshInterval.value = setInterval(() => {
      loadDashboardData()
    }, refreshIntervalTime)
  }
})

onUnmounted(() => {
  // Nettoyer l'intervalle lors de la destruction du composant
  if (refreshInterval.value) {
    clearInterval(refreshInterval.value)
  }
})

// Surveiller les changements du rafraîchissement automatique
watch(autoRefreshEnabled, (newValue) => {
  if (newValue) {
    // Activer le rafraîchissement automatique
    refreshInterval.value = setInterval(() => {
      loadDashboardData()
    }, refreshIntervalTime)
  } else {
    // Désactiver le rafraîchissement automatique
    if (refreshInterval.value) {
      clearInterval(refreshInterval.value)
      refreshInterval.value = null
    }
  }
})

</script>