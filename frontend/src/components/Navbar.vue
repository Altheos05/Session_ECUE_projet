<template>
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
      <!-- Logo/Brand -->
      <router-link to="/" class="navbar-brand d-flex align-items-center">
        <i class="bi bi-building text-orange-ci me-2 fs-3"></i>
        <span class="fw-bold text-light-text">Budget Participatif</span>
      </router-link>

      <!-- Mobile toggle button -->
      <button 
        class="navbar-toggler border-0" 
        type="button" 
        data-bs-toggle="collapse" 
        data-bs-target="#navbarNav"
        aria-controls="navbarNav" 
        aria-expanded="false" 
        aria-label="Toggle navigation"
      >
        <i class="bi bi-list fs-4 text-orange-ci"></i>
      </button>

      <!-- Navigation items -->
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link text-light-text fw-medium" href="#hero">Accueil</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-light-text fw-medium" href="#process">Processus</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-light-text fw-medium" href="#services">Services</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-light-text fw-medium" href="#stats">Statistiques</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-light-text fw-medium" href="#team">Équipe</a>
          </li>
          <li class="nav-item ms-3">
            <router-link 
              to="/auth" 
              class="btn btn-primary-orange px-4 py-2 rounded-pill fw-semibold"
            >
              Se connecter
            </router-link>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</template>

<script setup>
// Navigation component for municipal landing page
</script>

<style scoped>
.navbar {
  backdrop-filter: blur(10px);
  background-color: rgba(255, 255, 255, 0.95) !important;
  transition: all 0.3s ease;
}

.navbar-brand {
  font-size: 1.25rem;
  text-decoration: none;
}

.navbar-brand:hover {
  text-decoration: none;
}

.nav-link {
  position: relative;
  transition: color 0.3s ease;
  padding: 0.5rem 1rem !important;
}

.nav-link:hover {
  color: var(--orange-ci) !important;
}

.nav-link::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 50%;
  width: 0;
  height: 2px;
  background: linear-gradient(90deg, var(--orange-ci), var(--vert-ci));
  transition: all 0.3s ease;
  transform: translateX(-50%);
}

.nav-link:hover::after {
  width: 80%;
}

.btn-primary-orange {
  background: linear-gradient(135deg, var(--orange-ci), #ff8c42);
  border: none;
  color: white;
  transition: all 0.3s ease;
}

.btn-primary-orange:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(255, 140, 66, 0.3);
  background: linear-gradient(135deg, #ff8c42, var(--orange-ci));
}

@media (max-width: 991.98px) {
  .navbar-nav {
    text-align: center;
    padding-top: 1rem;
  }
  
  .nav-item {
    margin: 0.25rem 0;
  }
  
  .btn-primary-orange {
    margin-top: 1rem;
    display: inline-block;
  }
}
</style>
