<?php
/**
 * API Endpoint - Gestion des Projets
 * Plateforme Budget Participatif Municipal
 */

require_once '../config/database.php';
require_once '../config/cors.php';
require_once '../config/constants.php';
require_once '../utils/auth.php';

class ProjetAPI {
    private $db;
    private $conn;
    private $user;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
        $this->user = get_session_user();
    }

    /**
     * Récupérer tous les projets avec filtres avancés
     */
    public function obtenirProjets() {
        try {
            // Paramètres de filtrage
            $statut = $_GET['statut'] ?? '';
            $categorie = $_GET['categorie'] ?? '';
            $quartier = $_GET['quartier'] ?? '';
            $recherche = $_GET['recherche'] ?? '';
            $budget_min = intval($_GET['budget_min'] ?? 0);
            $budget_max = intval($_GET['budget_max'] ?? 0);
            $tri = $_GET['tri'] ?? 'date_desc';
            $limite = intval($_GET['limite'] ?? 20);
            $page = intval($_GET['page'] ?? 1);
            $offset = ($page - 1) * $limite;
            $auteur_id = intval($_GET['auteur_id'] ?? 0); // Support pour filtrer par auteur

            $sql = "SELECT p.*, u.nom, u.prenom, u.quartier as quartier_utilisateur,
                           DATE_FORMAT(p.date_soumission, '%d/%m/%Y à %H:%i') as date_soumission_formatee,
                           DATE_FORMAT(p.date_validation, '%d/%m/%Y à %H:%i') as date_validation_formatee,
                           (SELECT COUNT(*) FROM votes v WHERE v.projet_id = p.id) as nombre_votes,
                           (SELECT COUNT(*) FROM commentaires c WHERE c.projet_id = p.id AND c.statut = 'actif') as nombre_commentaires
                    FROM projets p 
                    JOIN utilisateurs u ON p.utilisateur_id = u.id 
                    WHERE 1=1";

            $params = [];

            // Filtres
            if (!empty($statut) && in_array($statut, ['soumis', 'en_verification', 'valide', 'refuse'])) {
                $sql .= " AND p.statut = :statut";
                $params[':statut'] = $statut;
            }

            if (!empty($categorie)) {
                $sql .= " AND p.categorie = :categorie";
                $params[':categorie'] = $categorie;
            }

            if (!empty($quartier)) {
                $sql .= " AND p.quartier = :quartier";
                $params[':quartier'] = $quartier;
            }

            if (!empty($recherche)) {
                $sql .= " AND (p.titre LIKE :recherche OR p.description LIKE :recherche OR p.quartier LIKE :recherche)";
                $params[':recherche'] = '%' . $recherche . '%';
            }

            if ($auteur_id > 0) {
                $sql .= " AND p.utilisateur_id = :auteur_id";
                $params[':auteur_id'] = $auteur_id;
            }

            if ($budget_min > 0) {
                $sql .= " AND p.cout_estime >= :budget_min";
                $params[':budget_min'] = $budget_min;
            }

            if ($budget_max > 0) {
                $sql .= " AND p.cout_estime <= :budget_max";
                $params[':budget_max'] = $budget_max;
            }

            // Tri
            switch ($tri) {
                case 'date_asc':
                    $sql .= " ORDER BY p.date_soumission ASC";
                    break;
                case 'votes_desc':
                    $sql .= " ORDER BY nombre_votes DESC, p.date_soumission DESC";
                    break;
                case 'cout_asc':
                    $sql .= " ORDER BY p.cout_estime ASC";
                    break;
                case 'cout_desc':
                    $sql .= " ORDER BY p.cout_estime DESC";
                    break;
                default:
                    $sql .= " ORDER BY p.date_soumission DESC";
            }

            $sql .= " LIMIT :limite OFFSET :offset";

            $stmt = $this->conn->prepare($sql);
            
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

            $stmt->execute();
            $projets = $stmt->fetchAll();

            // Enrichir les données des projets
            foreach ($projets as &$projet) {
                $projet['cout_estime_formate'] = $this->formaterMontantFCFA($projet['cout_estime']);
                $projet['peut_voter'] = $projet['statut'] === 'valide';
                $projet['peut_commenter'] = in_array($projet['statut'], ['soumis', 'valide', 'refuse']);
                $projet['nom_utilisateur'] = $projet['nom'] . ' ' . $projet['prenom'];
            }

            // Compter le total pour la pagination avec tous les filtres
            $sqlCount = "SELECT COUNT(*) as total FROM projets p JOIN utilisateurs u ON p.utilisateur_id = u.id WHERE 1=1";
            
            if (!empty($statut)) {
                $sqlCount .= " AND p.statut = :statut";
            }
            if (!empty($categorie)) {
                $sqlCount .= " AND p.categorie = :categorie";
            }
            if (!empty($quartier)) {
                $sqlCount .= " AND p.quartier = :quartier";
            }
            if (!empty($recherche)) {
                $sqlCount .= " AND (p.titre LIKE :recherche OR p.description LIKE :recherche OR p.quartier LIKE :recherche)";
            }
            if ($budget_min > 0) {
                $sqlCount .= " AND p.cout_estime >= :budget_min";
            }
            if ($budget_max > 0) {
                $sqlCount .= " AND p.cout_estime <= :budget_max";
            }
            
            $stmtCount = $this->conn->prepare($sqlCount);
            foreach ($params as $key => $value) {
                $stmtCount->bindValue($key, $value);
            }
            $stmtCount->execute();
            $total = $stmtCount->fetch()['total'];

            $this->repondreSucces([
                'success' => true,
                'data' => $projets,
                'pagination' => [
                    'page_actuelle' => $page,
                    'limite' => $limite,
                    'total' => $total,
                    'total_pages' => ceil($total / $limite)
                ],
                'filtres_appliques' => [
                    'statut' => $statut,
                    'categorie' => $categorie,
                    'quartier' => $quartier,
                    'recherche' => $recherche,
                    'budget_min' => $budget_min,
                    'budget_max' => $budget_max,
                    'tri' => $tri
                ]
            ]);

        } catch (Exception $e) {
            repondreErreur('Erreur lors de la récupération des projets', 500, $e->getMessage());
        }
    }

    /**
     * Créer un nouveau projet avec validation complète
     */
    public function creerProjet() {
        if (!$this->user) {
            $this->repondreErreur('Accès non autorisé. Vous devez être connecté pour créer un projet.', 401);
            return;
        }

        try {
            $input = json_decode(file_get_contents('php://input'), true);

            // Validation des données obligatoires
            $erreurs = [];
            if (empty($input['titre'])) $erreurs[] = 'Le titre est requis';
            if (empty($input['description'])) $erreurs[] = 'La description est requise';
            if (empty($input['justification'])) $erreurs[] = 'La justification est requise';
            if (empty($input['cout_estime'])) $erreurs[] = 'Le coût estimé est requis';
            if (empty($input['categorie'])) $erreurs[] = 'La catégorie est requise';
            if (empty($input['quartier'])) $erreurs[] = 'Le quartier est requis';

            if (!empty($erreurs)) {
                $this->repondreErreur('Données manquantes', 400, $erreurs);
                return;
            }

            // Validation des contraintes métier
            if (strlen($input['titre']) < 10 || strlen($input['titre']) > 100) {
                $this->repondreErreur('Le titre doit contenir entre 10 et 100 caractères');
                return;
            }

            if (strlen($input['description']) < 50 || strlen($input['description']) > 1000) {
                $this->repondreErreur('La description doit contenir entre 50 et 1000 caractères');
                return;
            }

            if (strlen($input['justification']) < 30 || strlen($input['justification']) > 500) {
                $this->repondreErreur('La justification doit contenir entre 30 et 500 caractères');
                return;
            }

            $cout = intval($input['cout_estime']);
            if ($cout < 1000000 || $cout > 50000000) {
                $this->repondreErreur('Le coût doit être entre 1M et 50M FCFA');
                return;
            }

            $categories_valides = ['infrastructure', 'education', 'sante', 'environnement', 'sport', 'culture', 'economie', 'securite'];
            if (!in_array($input['categorie'], $categories_valides)) {
                $this->repondreErreur('Catégorie invalide');
                return;
            }

            $quartiers_valides = ['Abobo', 'Adjamé', 'Attécoubé', 'Cocody', 'Koumassi', 'Marcory', 'Plateau', 'Port-Bouët', 'Treichville', 'Yopougon'];
            if (!in_array($input['quartier'], $quartiers_valides)) {
                $this->repondreErreur('Quartier invalide');
                return;
            }

            // Récupérer l'utilisateur depuis la session
            $utilisateur_id = $this->user['id'];

            // Vérifier la limite de projets par citoyen
            $sqlCount = "SELECT COUNT(*) as nb_projets FROM projets WHERE utilisateur_id = :utilisateur_id";
            $stmtCount = $this->conn->prepare($sqlCount);
            $stmtCount->bindValue(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
            $stmtCount->execute();
            $nbProjets = $stmtCount->fetch()['nb_projets'];

            if ($nbProjets >= 3) {
                $this->repondreErreur('Vous avez atteint la limite de 3 projets par citoyen');
                return;
            }

            // Insérer le projet avec tous les champs
            $sql = "INSERT INTO projets (utilisateur_id, titre, description, justification, cout_estime, categorie, quartier, beneficiaires, statut) 
                    VALUES (:utilisateur_id, :titre, :description, :justification, :cout_estime, :categorie, :quartier, :beneficiaires, 'soumis')";

            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
            $stmt->bindValue(':titre', trim($input['titre']));
            $stmt->bindValue(':description', trim($input['description']));
            $stmt->bindValue(':justification', trim($input['justification']));
            $stmt->bindValue(':cout_estime', $cout);
            $stmt->bindValue(':categorie', $input['categorie']);
            $stmt->bindValue(':quartier', $input['quartier']);
            $stmt->bindValue(':beneficiaires', trim($input['beneficiaires'] ?? ''));

            if ($stmt->execute()) {
                $projetId = $this->conn->lastInsertId();

                // Enregistrer dans le journal d'activité
                $this->enregistrerActivite($utilisateur_id, 'creation_projet', 
                    'Création du projet: ' . $input['titre'], ['projet_id' => $projetId]);

                // Créer une notification pour l'utilisateur
                $this->creerNotification($utilisateur_id, 'projet_soumis', 
                    'Projet soumis avec succès', 'Votre projet "' . $input['titre'] . '" a été soumis et est en attente de validation par la municipalité.');

                $this->repondreSucces([
                    'success' => true,
                    'data' => [
                        'projet_id' => $projetId,
                        'message' => 'Projet soumis avec succès ! Il sera examiné par la municipalité sous 5 jours ouvrables.'
                    ]
                ]);
            } else {
                $this->repondreErreur('Erreur lors de la création du projet', 500);
            }

        } catch (Exception $e) {
            $this->repondreErreur('Erreur lors de la création du projet', 500, $e->getMessage());
        }
    }

    /**
     * Valider ou refuser un projet (municipalité)
     */
    public function validerProjet() {
        if (!$this->user || !in_array($this->user['role'], ['admin', 'municipalite'])) {
            $this->repondreErreur('Accès non autorisé. Vous devez être un administrateur ou un agent de la municipalité pour valider un projet.', 403);
            return;
        }

        try {
            $input = json_decode(file_get_contents('php://input'), true);
            $projet_id = $input['projet_id'] ?? null;
            $action = $input['action'] ?? null; // 'valider' ou 'refuser'
            $commentaire = trim($input['commentaire'] ?? '');
            $validateur_id = $this->user['id']; // ID de l'agent municipal

            if (!$projet_id || !in_array($action, ['valider', 'refuser'])) {
                $this->repondreErreur('Paramètres invalides');
                return;
            }

            // Vérifier que le projet existe et est en attente
            $sqlCheck = "SELECT * FROM projets WHERE id = :id AND statut = 'soumis'";
            $stmtCheck = $this->conn->prepare($sqlCheck);
            $stmtCheck->bindValue(':id', $projet_id, PDO::PARAM_INT);
            $stmtCheck->execute();
            $projet = $stmtCheck->fetch();

            if (!$projet) {
                $this->repondreErreur('Projet non trouvé ou déjà traité', 404);
                return;
            }

            $nouveau_statut = $action === 'valider' ? 'valide' : 'refuse';

            // Mettre à jour le projet
            $sql = "UPDATE projets SET statut = :statut, date_validation = NOW(), validateur_id = :validateur_id, commentaire_admin = :commentaire WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':statut', $nouveau_statut);
            $stmt->bindValue(':validateur_id', $validateur_id, PDO::PARAM_INT);
            $stmt->bindValue(':commentaire', $commentaire);
            $stmt->bindValue(':id', $projet_id, PDO::PARAM_INT);

            if ($stmt->execute()) {
                // Enregistrer dans le journal
                $this->enregistrerActivite($validateur_id, 'validation_projet', 
                    ucfirst($action) . ' du projet: ' . $projet['titre'], [
                        'projet_id' => $projet_id,
                        'ancien_statut' => 'soumis',
                        'nouveau_statut' => $nouveau_statut,
                        'commentaire' => $commentaire
                    ]);

                // Notifier le citoyen
                $message = $action === 'valider' 
                    ? 'Votre projet a été validé et est maintenant ouvert au vote !'
                    : 'Votre projet a été refusé. Consultez les commentaires pour plus d\'informations.';
                
                $this->creerNotification($projet['utilisateur_id'], 'projet_' . $action, 
                    'Décision sur votre projet', $message);

                $this->repondreSucces([
                    'success' => true,
                    'data' => [
                        'message' => 'Projet ' . ($action === 'valider' ? 'validé' : 'refusé') . ' avec succès',
                        'nouveau_statut' => $nouveau_statut
                    ]
                ]);
            } else {
                $this->repondreErreur('Erreur lors de la validation', 500);
            }

        } catch (Exception $e) {
            $this->repondreErreur('Erreur lors de la validation', 500, $e->getMessage());
        }
    }

    /**
     * Obtenir les projets récents pour la landing page
     */
    public function obtenirRecents($limite = 6) {
        try {
            $sql = "SELECT p.id, p.titre, p.description, p.cout_estime, p.quartier, p.categorie, p.statut,
                           DATE_FORMAT(p.date_soumission, '%d/%m/%Y') as date_soumission_formatee,
                           (SELECT COUNT(*) FROM votes v WHERE v.projet_id = p.id) as nombre_votes
                    FROM projets p 
                    WHERE p.statut IN ('valide', 'soumis')
                    ORDER BY p.date_soumission DESC 
                    LIMIT :limite";

            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
            $stmt->execute();
            $projets = $stmt->fetchAll();

            foreach ($projets as &$projet) {
                $projet['cout_estime_formate'] = $this->formaterMontantFCFA($projet['cout_estime']);
            }

            $this->repondreSucces([
                'success' => true,
                'data' => $projets
            ]);

        } catch (Exception $e) {
            $this->repondreErreur('Erreur lors de la récupération des projets récents', 500, $e->getMessage());
        }
    }

    /**
     * Obtenir un projet spécifique avec ses commentaires
     */
    public function obtenirProjet($id) {
        try {
            $sql = "SELECT p.*, u.nom, u.prenom, u.quartier,
                           DATE_FORMAT(p.date_soumission, '%d/%m/%Y à %H:%i') as date_soumission_formatee,
                           DATE_FORMAT(p.date_decision, '%d/%m/%Y à %H:%i') as date_decision_formatee
                    FROM projets p 
                    JOIN utilisateurs u ON p.utilisateur_id = u.id 
                    WHERE p.id = :id";

            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $projet = $stmt->fetch();

            if (!$projet) {
                repondreErreur('Projet non trouvé', 404);
            }

            // Formater le montant
            $projet['cout_estime_formate'] = formaterMontantFCFA($projet['cout_estime']);

            // Récupérer les commentaires si autorisés
            if (in_array($projet['statut'], [STATUTS_PROJET['SOUMIS'], STATUTS_PROJET['VALIDE'], STATUTS_PROJET['REFUSE']])) {
                $sqlCommentaires = "SELECT c.*, u.nom, u.prenom,
                                           DATE_FORMAT(c.date_commentaire, '%d/%m/%Y à %H:%i') as date_formatee
                                    FROM commentaires c 
                                    JOIN utilisateurs u ON c.utilisateur_id = u.id 
                                    WHERE c.projet_id = :projet_id AND c.statut = 'actif'
                                    ORDER BY c.date_commentaire DESC";

                $stmtCommentaires = $this->conn->prepare($sqlCommentaires);
                $stmtCommentaires->bindValue(':projet_id', $id, PDO::PARAM_INT);
                $stmtCommentaires->execute();
                $projet['commentaires'] = $stmtCommentaires->fetchAll();
            } else {
                $projet['commentaires'] = [];
            }

            repondreSucces($projet);

        } catch (Exception $e) {
            $this->repondreErreur('Erreur lors de la récupération du projet', 500, $e->getMessage());
        }
    }

    /**
     * Méthodes utilitaires
     */
    private function formaterMontantFCFA($montant) {
        if ($montant >= 1000000) {
            return number_format($montant / 1000000, 1) . 'M FCFA';
        }
        return number_format($montant, 0, ',', ' ') . ' FCFA';
    }

    private function repondreSucces($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    private function repondreErreur($message, $code = 400, $details = null) {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'error' => $message,
            'details' => $details
        ]);
        exit;
    }

    /**
     * Enregistrer une activité dans le journal
     */
    private function enregistrerActivite($utilisateur_id, $type, $description, $donnees = null) {
        try {
            $sql = "INSERT INTO journal_activite (utilisateur_id, type_operation, description, donnees_apres, adresse_ip, user_agent) 
                    VALUES (:utilisateur_id, :type, :description, :donnees, :ip, :user_agent)";

            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
            $stmt->bindValue(':type', $type);
            $stmt->bindValue(':description', $description);
            $stmt->bindValue(':donnees', $donnees ? json_encode($donnees) : null);
            $stmt->bindValue(':ip', $_SERVER['REMOTE_ADDR'] ?? '');
            $stmt->bindValue(':user_agent', $_SERVER['HTTP_USER_AGENT'] ?? '');
            $stmt->execute();
        } catch (Exception $e) {
            // Log silencieux en cas d'erreur
            error_log('Erreur journal activité: ' . $e->getMessage());
        }
    }

    /**
     * Créer une notification
     */
    private function creerNotification($utilisateur_id, $type, $titre, $message) {
        try {
            $sql = "INSERT INTO notifications (utilisateur_id, type, titre, message) 
                    VALUES (:utilisateur_id, :type, :titre, :message)";

            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
            $stmt->bindValue(':type', $type);
            $stmt->bindValue(':titre', $titre);
            $stmt->bindValue(':message', $message);
            $stmt->execute();
        } catch (Exception $e) {
            error_log('Erreur création notification: ' . $e->getMessage());
        }
    }
}

// Traitement des requêtes
$api = new ProjetAPI();

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        if (isset($_GET['id'])) {
            $api->obtenirProjet($_GET['id']);
        } elseif (isset($_GET['action']) && $_GET['action'] === 'recents') {
            $limite = intval($_GET['limite'] ?? 6);
            $api->obtenirRecents($limite);
        } else {
            $api->obtenirProjets();
        }
        break;

    case 'POST':
        $api->creerProjet();
        break;

    case 'PUT':
        $api->validerProjet();
        break;

    default:
        http_response_code(405);
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => 'Méthode non autorisée']);
}
?>
