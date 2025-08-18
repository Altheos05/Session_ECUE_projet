<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container">
    <a class="navbar-brand" href="/index.php">Veille Techno</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="/pages/articles.php">Articles</a></li>
        <li class="nav-item"><a class="nav-link" href="/pages/tableau_bord.php">Tableau de bord</a></li>
      </ul>
      <ul class="navbar-nav">
        <?php session_start(); if(isset($_SESSION['id_utilisateur'])): ?>
          <li class="nav-item"><a class="nav-link" href="/pages/profil.php">Profil</a></li>
          <li class="nav-item"><a class="nav-link" href="/pages/deconnexion.php">Déconnexion</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="/pages/connexion.php">Connexion</a></li>
          <li class="nav-item"><a class="nav-link" href="/pages/inscription.php">Inscription</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
