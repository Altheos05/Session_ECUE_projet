<?php
session_start();
if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: /pages/connexion.php");
    exit;
}
?>
