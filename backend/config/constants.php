<?php
/**
 * Constantes de configuration
 * Plateforme Budget Participatif Municipal
 */

// Configuration budgétaire (en FCFA)
define('BUDGET_MUNICIPAL_DEFAUT', 50000000);    // 50 millions FCFA
define('COUT_PROJET_MIN', 500000);              // 500 000 FCFA minimum
define('COUT_PROJET_MAX', 25000000);            // 25 millions FCFA maximum

// Limites système
define('LIMITE_VOTES_PAR_IP', 1);               // 1 session de vote par IP
define('LIMITE_PROJETS_PAR_CITOYEN', 5);        // 5 projets max par citoyen
define('LIMITE_COMMENTAIRES_PAR_JOUR', 10);     // 10 commentaires max par jour

// Système d'avertissements
define('LIMITE_AVERTISSEMENTS', 3);             // 3 avertissements = suspension

// Upload de fichiers
define('TAILLE_MAX_FICHIER', 5242880);          // 5 MB max
define('TYPES_FICHIERS_AUTORISES', ['jpg', 'jpeg', 'png', 'pdf']);
define('DOSSIER_UPLOADS', '../uploads/documents/');

// Configuration CORS
define('ORIGINES_AUTORISEES', [
    'http://localhost:5173',  // Frontend Vite dev server
    'http://localhost:3000',  // Alternative port
    'http://127.0.0.1:5173',  // Alternative localhost
    'http://127.0.0.1:3000'   // Alternative port
]);

// Messages système
define('MESSAGES', [
    'COMPTE_EN_ATTENTE' => 'Votre compte est en cours de validation par la municipalité.',
    'COMPTE_SUSPENDU' => 'Votre compte a été suspendu pour non-respect des règles de la plateforme.',
    'BUDGET_DEPASSE' => 'Le budget sélectionné dépasse l\'enveloppe disponible.',
    'VOTE_DEJA_ENREGISTRE' => 'Vous avez déjà voté pour ce projet.',
    'PROJET_SOUMIS' => 'Votre projet a été soumis avec succès et est maintenant ouvert aux votes.',
    'DOCUMENT_REQUIS' => 'Veuillez télécharger votre CNI et/ou une facture d\'électricité/d\'eau qui prouve que vous êtes biens de la commune.'
]);

// États des projets
define('STATUTS_PROJET', [
    'SOUMIS' => 'soumis',
    'EN_VERIFICATION' => 'en_verification', 
    'VALIDE' => 'valide',
    'REFUSE' => 'refuse'
]);

// Rôles utilisateurs
define('ROLES', [
    'CITOYEN' => 'citoyen',
    'MUNICIPALITE' => 'municipalite',
    'ADMINISTRATEUR' => 'administrateur'
]);

// États des comptes
define('STATUTS_COMPTE', [
    'EN_ATTENTE' => 'en_attente',
    'ACTIF' => 'actif',
    'SUSPENDU' => 'suspendu'
]);

// Types de notifications
define('TYPES_NOTIFICATION', [
    'VALIDATION_COMPTE' => 'validation_compte',
    'AVERTISSEMENT' => 'avertissement',
    'SUSPENSION' => 'suspension',
    'PROJET_VALIDE' => 'projet_valide',
    'PROJET_REFUSE' => 'projet_refuse',
    'NOUVEAU_COMMENTAIRE' => 'nouveau_commentaire'
]);

// Configuration CORS
define('ORIGINES_AUTORISEES', [
    'http://localhost:3000',
    'http://localhost:5173',
    'http://127.0.0.1:3000',
    'http://127.0.0.1:5173'
]);

// Configuration de développement
define('MODE_DEBUG', true);
define('AFFICHER_ERREURS_SQL', true);

// Formatage des montants FCFA
function formaterMontantFCFA($montant) {
    return number_format($montant, 0, ',', ' ') . ' FCFA';
}

// Validation des montants
function validerMontant($montant) {
    return is_numeric($montant) && $montant >= COUT_PROJET_MIN && $montant <= COUT_PROJET_MAX;
}

// Génération d'un nom de fichier sécurisé
function genererNomFichierSecurise($nomOriginal) {
    $extension = pathinfo($nomOriginal, PATHINFO_EXTENSION);
    return uniqid('doc_', true) . '.' . strtolower($extension);
}
?>
