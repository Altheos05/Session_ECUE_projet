<?php
include '../config/connexion.php';
include '../includes/entete.php';
include '../includes/navbar.php';

$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $connexion->real_escape_string($_POST['email']);
    $mdp = $_POST['mot_de_passe'];
    $sql = "SELECT * FROM utilisateurs WHERE email='$email'";
    $res = $connexion->query($sql);
    if ($res && $res->num_rows == 1) {
        $user = $res->fetch_assoc();
        if (password_verify($mdp, $user['mot_de_passe'])) {
            session_start();
            $_SESSION['id_utilisateur'] = $user['id_utilisateur'];
            $_SESSION['nom'] = $user['nom'];
            header("Location: tableau_bord.php");
            exit;
        } else {
            $message = "Mot de passe incorrect";
        }
    } else {
        $message = "Utilisateur non trouvé";
    }
}
?>
<div class="container mt-4">
    <h2>Connexion</h2>
    <?php if($message): ?><div class="alert alert-danger"><?= $message ?></div><?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Mot de passe</label>
            <input type="password" name="mot_de_passe" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Se connecter</button>
    </form>
</div>
<?php include '../includes/pied.php'; ?>
