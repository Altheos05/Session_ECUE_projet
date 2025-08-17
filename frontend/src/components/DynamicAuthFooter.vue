<template>
  <footer class="footer-section bg-light-bg py-5 mt-5">
    <div class="container">
      <div class="row">
        <!-- Logo et description -->
        <div class="col-lg-4 col-md-6 mb-4">
          <div class="footer-brand mb-3">
            <i class="bi bi-building text-orange-ci me-2 fs-3"></i>
            <span class="fw-bold text-light-text fs-5">Budget Participatif</span>
          </div>
          <p class="text-light-text-soft mb-3">
            Plateforme municipale pour la participation citoyenne au budget de la commune d'Abidjan.
            Participez, décidez, transformez votre quartier.
          </p>
          <div class="social-links">
            <a href="#" class="social-link me-3">
              <i class="bi bi-facebook text-orange-ci fs-5"></i>
            </a>
            <a href="#" class="social-link me-3">
              <i class="bi bi-twitter text-orange-ci fs-5"></i>
            </a>
            <a href="#" class="social-link me-3">
              <i class="bi bi-instagram text-orange-ci fs-5"></i>
            </a>
            <a href="#" class="social-link">
              <i class="bi bi-linkedin text-orange-ci fs-5"></i>
            </a>
          </div>
        </div>

        <!-- Liens rapides -->
        <div class="col-lg-2 col-md-6 mb-4">
          <h6 class="footer-title text-light-text fw-bold mb-3">Navigation</h6>
          <ul class="footer-links list-unstyled">
            <li class="mb-2">
              <a href="#hero" class="footer-link text-light-text-soft">Accueil</a>
            </li>
            <li class="mb-2">
              <a href="#process" class="footer-link text-light-text-soft">Processus</a>
            </li>
            <li class="mb-2">
              <a href="#services" class="footer-link text-light-text-soft">Services</a>
            </li>
            <li class="mb-2">
              <a href="#stats" class="footer-link text-light-text-soft">Statistiques</a>
            </li>
          </ul>
        </div>

        <!-- Services -->
        <div class="col-lg-3 col-md-6 mb-4">
          <h6 class="footer-title text-light-text fw-bold mb-3">Services</h6>
          <ul class="footer-links list-unstyled">
            <li class="mb-2">
              <a href="#" class="footer-link text-light-text-soft">Soumission de projets</a>
            </li>
            <li class="mb-2">
              <a href="#" class="footer-link text-light-text-soft">Vote démocratique</a>
            </li>
            <li class="mb-2">
              <a href="#" class="footer-link text-light-text-soft">Suivi des projets</a>
            </li>
            <li class="mb-2">
              <a href="#" class="footer-link text-light-text-soft">Transparence budgétaire</a>
            </li>
          </ul>
        </div>

        <!-- Contact -->
        <div class="col-lg-3 col-md-6 mb-4">
          <h6 class="footer-title text-light-text fw-bold mb-3">Contact</h6>
          <div class="contact-info">
            <div class="contact-item mb-2 d-flex align-items-center">
              <i class="bi bi-geo-alt-fill text-orange-ci me-2"></i>
              <span class="text-light-text-soft">Abidjan, Côte d'Ivoire</span>
            </div>
            <div class="contact-item mb-2 d-flex align-items-center">
              <i class="bi bi-envelope-fill text-orange-ci me-2"></i>
              <span class="text-light-text-soft">contact@budget-participatif.ci</span>
            </div>
            <div class="contact-item mb-2 d-flex align-items-center">
              <i class="bi bi-telephone-fill text-orange-ci me-2"></i>
              <span class="text-light-text-soft">+225 XX XX XX XX</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Séparateur -->
      <hr class="my-4 border-light-text-soft opacity-25">

      <!-- Copyright et équipe -->
      <div class="row align-items-center">
        <div class="col-md-6">
          <p class="text-light-text-soft mb-0">
            © {{ currentYear }} Budget Participatif Municipal. Tous droits réservés.
          </p>
        </div>
        <div class="col-md-6 text-md-end">
          <p class="text-light-text-soft mb-0">
            Développé par <span class="text-orange-ci fw-semibold">Équipe ECUE</span>
          </p>
        </div>
      </div>
    </div>
  </footer>
</template>

<script setup>
import { computed } from 'vue'

const currentYear = computed(() => new Date().getFullYear())
</script>

<style scoped>
.footer-section {
  background: linear-gradient(135deg, 
    oklch(0.98 0.01 0) 0%, 
    oklch(0.96 0.02 45) 100%
  );
  border-top: 1px solid oklch(0.90 0.02 45);
}

.footer-brand {
  display: flex;
  align-items: center;
}

.footer-title {
  position: relative;
  padding-bottom: 0.5rem;
}

.footer-title::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 0;
  width: 30px;
  height: 2px;
  background: linear-gradient(90deg, var(--orange-ci), var(--vert-ci));
}

.footer-link {
  text-decoration: none;
  transition: all 0.3s ease;
  position: relative;
}

.footer-link:hover {
  color: var(--orange-ci) !important;
  text-decoration: none;
  padding-left: 5px;
}

.social-link {
  text-decoration: none;
  transition: all 0.3s ease;
  display: inline-block;
}

.social-link:hover {
  transform: translateY(-3px);
}

.social-link:hover i {
  color: var(--vert-ci) !important;
}

.contact-item {
  transition: all 0.3s ease;
}

.contact-item:hover {
  padding-left: 5px;
}

.contact-item:hover i {
  color: var(--vert-ci) !important;
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .footer-section {
    text-align: center;
  }
  
  .social-links {
    justify-content: center;
    display: flex;
  }
  
  .contact-info {
    text-align: left;
  }
}
</style>
