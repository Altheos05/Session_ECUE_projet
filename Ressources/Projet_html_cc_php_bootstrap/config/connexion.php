<?php
$hote = "localhost";
$utilisateur = "root";
$mot_de_passe = "";
$base = "veille_techno";

$connexion = new mysqli($hote, $utilisateur, $mot_de_passe, $base);
if ($connexion->connect_error) {
    die("Erreur de connexion : " . $connexion->connect_error);
}
?>
