<?php
include '../config/connexion.php';
include '../includes/entete.php';
include '../includes/navbar.php';

$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $connexion->real_escape_string($_POST['nom']);
    $prenom = $connexion->real_escape_string($_POST['prenom']);
    $email = $connexion->real_escape_string($_POST['email']);
    $mdp = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe) VALUES ('$nom', '$prenom', '$email', '$mdp')";
    if ($connexion->query($sql)) {
        header("Location: connexion.php");
        exit;
    } else {
        $message = "Erreur lors de l'inscription";
    }
}
?>
<div class="container mt-4">
    <h2>Inscription</h2>
    <?php if($message): ?><div class="alert alert-danger"><?= $message ?></div><?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Prénom</label>
            <input type="text" name="prenom" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Mot de passe</label>
            <input type="password" name="mot_de_passe" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">S'inscrire</button>
    </form>
</div>
<?php include '../includes/pied.php'; ?>
