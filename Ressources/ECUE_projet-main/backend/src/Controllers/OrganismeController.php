<?php

namespace App\Controllers;

use App\Http\ApiResponse;
use PDO;
use PDOException;

class OrganismeController extends BaseController
{
    public function index(): void
    {
        try {
            $stmt = $this->pdo->query('SELECT id, nom, type FROM organismes ORDER BY nom');
            $organismes = $stmt->fetchAll(PDO::FETCH_ASSOC);

            ApiResponse::success($organismes);

        } catch (PDOException $e) {
            ApiResponse::error('Erreur de base de données: ' . $e->getMessage(), 500);
        }
    }

    public function store(): void
    {
        $user = $this->requireJWT();
        if (!$user) {
            return; // requireJWT a déjà envoyé la réponse d'erreur
        }
        // Vérifier le rôle admin
        if ($user['role'] !== 'admin') {
            ApiResponse::error('Accès refusé. Rôle admin requis.', 403);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);

        $errors = [];
        $nom = $data['nom'] ?? '';
        $type = $data['type'] ?? '';
        $budget_annuel = $data['budget_annuel'] ?? null;

        // Validation du nom
        if (empty($nom)) {
            $errors['nom'] = 'Le nom de l\'organisme est requis.';
        } elseif (strlen($nom) < 3) {
            $errors['nom'] = 'Le nom doit contenir au moins 3 caractères.';
        } elseif (strlen($nom) > 255) {
            $errors['nom'] = 'Le nom ne peut pas dépasser 255 caractères.';
        }

        // Validation du type
        $allowed_types = ['ministere', 'collectivite', 'agence', 'etablissement', 'autre'];
        if (empty($type)) {
            $errors['type'] = 'Le type de l\'organisme est requis.';
        } elseif (!in_array(strtolower($type), $allowed_types)) {
            $errors['type'] = 'Le type de l\'organisme est invalide. Types autorisés : ' . implode(', ', $allowed_types);
        }

        // Validation du budget
        if ($budget_annuel !== null && (!is_numeric($budget_annuel) || $budget_annuel <= 0)) {
            $errors['budget_annuel'] = 'Le budget annuel doit être un nombre positif.';
        }

        if (!empty($errors)) {
            ApiResponse::validation($errors);
            return;
        }

        try {
            // Vérifier si l'organisme existe déjà
            $stmt = $this->pdo->prepare('SELECT id FROM organismes WHERE nom = ?');
            $stmt->execute([$data['nom']]);

            if ($stmt->fetch()) {
                ApiResponse::error('Un organisme avec ce nom existe déjà', 409);
                return;
            }

            // Créer l'organisme
            $stmt = $this->pdo->prepare('INSERT INTO organismes (nom, type) VALUES (?, ?)');
            $nom_securise = htmlspecialchars($data['nom'], ENT_QUOTES, 'UTF-8');
            $stmt->execute([$nom_securise, $data['type']]);

            $newId = $this->pdo->lastInsertId();

            // Créer l'enveloppe budgétaire pour l'année courante si spécifiée
            if (isset($data['budget_annuel']) && $data['budget_annuel'] > 0) {
                $currentYear = date('Y');
                $stmt = $this->pdo->prepare('INSERT INTO enveloppes_budgetaires (organisme_id, annee, montant_total) VALUES (?, ?, ?)');
                $stmt->execute([$newId, $currentYear, $data['budget_annuel']]);
            }

            ApiResponse::created([
                'message' => 'Organisme créé avec succès',
                'id' => $newId
            ]);

        } catch (PDOException $e) {
            ApiResponse::error('Erreur de base de données: ' . $e->getMessage(), 500);
        }
    }
}