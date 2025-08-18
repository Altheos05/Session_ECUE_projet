<?php
session_start();
if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: connexion.php");
    exit;
}
include '../config/connexion.php';
include '../includes/entete.php';
include '../includes/navbar.php';

$id_utilisateur = $_SESSION['id_utilisateur'];
$user = $connexion->query("SELECT * FROM utilisateurs WHERE id_utilisateur = $id_utilisateur")->fetch_assoc();
?>
<div class="container mt-4">
    <h2>Mon profil</h2>
    <ul class="list-group">
        <li class="list-group-item"><b>Nom :</b> <?= htmlspecialchars($user['nom']) ?></li>
        <li class="list-group-item"><b>Prénom :</b> <?= htmlspecialchars($user['prenom']) ?></li>
        <li class="list-group-item"><b>Email :</b> <?= htmlspecialchars($user['email']) ?></li>
        <li class="list-group-item"><b>Rôle :</b> <?= htmlspecialchars($user['role']) ?></li>
    </ul>
</div>
<?php include '../includes/pied.php'; ?>
