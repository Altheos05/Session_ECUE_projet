<?php
// Ce script est destiné à être exécuté en ligne de commande (CLI), pas via un navigateur.
if (php_sapi_name() !== 'cli') {
    die('Accès non autorisé.');
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../core/Mail.php';

// Définir le fuseau horaire pour les calculs de date
date_default_timezone_set('UTC');

echo "Démarrage du script de relance...\n";

try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupérer les demandes "en attente" depuis plus de 7 jours
    $delai = 7; // en jours
    $dateLimite = new DateTime();
    $dateLimite->modify("-$delai days");

    $stmt = $pdo->prepare('
        SELECT d.id, d.titre, d.statut, d.mis_a_jour_le, o.nom as nom_organisme
        FROM demandes d
        JOIN organismes o ON d.organisme_id = o.id
        WHERE d.statut IN ('deposé', 'en_instruction', 'en_attente_commission')
        AND d.mis_a_jour_le < :date_limite
    ');
    $stmt->execute([':date_limite' => $dateLimite->format('Y-m-d H:i:s')]);

    $demandesARelancer = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($demandesARelancer)) {
        echo "Aucune demande à relancer.\n";
        exit();
    }

    echo count($demandesARelancer) . " demande(s) à relancer.\n";

    // Pour l'instant, on envoie un email récapitulatif à un admin global
    // Plus tard, on pourrait trouver l'instructeur spécifique de l'organisme
    $adminEmail = 'admin@subventapp.test'; 
    $mail = new Mail();

    foreach ($demandesARelancer as $demande) {
        echo "Relance pour la demande #{$demande['id']}...\n";
        $sujet = "[RAPPEL] La demande #{$demande['id']} est en attente";
        $corps = "<p>Bonjour,</p>
                  <p>Ceci est un rappel automatique.</p>
                  <p>La demande de subvention <strong>#{$demande['id']} - {$demande['titre']}</strong> de l'organisme '{$demande['nom_organisme']}' est en statut '{$demande['statut']}' depuis plus de {$delai} jours.</p>
                  <p>Veuillez la traiter dès que possible.</p>
                  <p>Merci.</p>";
        
        // Dans un vrai projet, on enverrait à l'instructeur responsable.
        // Pour la démo, on envoie tout à l'admin.
        $mail->send($adminEmail, $sujet, $corps);
    }

    echo "Script de relance terminé.\n";

} catch (Exception $e) {
    echo "Erreur lors de l'exécution du script de relance: " . $e->getMessage() . "\n";
    // Log l'erreur dans un fichier
    error_log($e->getMessage(), 3, __DIR__ . '/cron_errors.log');
}
