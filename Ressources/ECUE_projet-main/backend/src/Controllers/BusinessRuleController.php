<?php

namespace App\Controllers;

use App\Http\ApiResponse;
use PDO;
use Exception;

class BusinessRuleController extends BaseController
{
    /**
     * Lister toutes les règles métier (admin seulement)
     */
    public function index(): void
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

        try {
            $sql = '
                SELECT 
                    r.id, r.code, r.nom, r.description, r.message_echec, r.est_active,
                    GROUP_CONCAT(
                        CONCAT(c.champ, " ", c.operateur, " ", c.valeur)
                        SEPARATOR " AND "
                    ) as conditions
                FROM regles r
                LEFT JOIN regle_conditions c ON r.id = c.regle_id
                GROUP BY r.id
                ORDER BY r.nom
            ';

            $stmt = $this->pdo->query($sql);
            $rules = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Convertir est_active en boolean
            foreach ($rules as &$rule) {
                $rule['est_active'] = (bool) $rule['est_active'];
            }

            ApiResponse::success($rules);

        } catch (Exception $e) {
            error_log('Erreur liste règles métier: ' . $e->getMessage());
            ApiResponse::error('Erreur lors de la récupération des règles métier', 500);
        }
    }

    /**
     * Basculer le statut d'une règle métier
     */
    public function toggleStatus(): void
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

        if (empty($data['id']) || !isset($data['est_active'])) {
            ApiResponse::error('ID et statut de la règle requis', 400);
            return;
        }

        try {
            $stmt = $this->pdo->prepare('UPDATE regles SET est_active = ? WHERE id = ?');
            $stmt->execute([
                $data['est_active'] ? 1 : 0,
                $data['id']
            ]);

            if ($stmt->rowCount() === 0) {
                ApiResponse::error('Règle non trouvée', 404);
                return;
            }

            ApiResponse::success([
                'message' => 'Règle mise à jour avec succès',
                'est_active' => (bool) $data['est_active']
            ]);

        } catch (PDOException $e) {
            ApiResponse::error('Erreur de base de données: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Afficher une règle métier spécifique
     */
    public function show(array $params): void
    {
        $user = $this->requireAuth(['admin']);
        $id = $params['id'] ?? null;

        if (!$id) {
            ApiResponse::error('ID de règle requis', 400);
            return;
        }

        try {
            // Récupérer la règle
            $stmt = $this->pdo->prepare('
                SELECT r.*, 
                       GROUP_CONCAT(
                           CONCAT(c.champ, " ", c.operateur, " ", c.valeur)
                           SEPARATOR " AND "
                       ) as conditions
                FROM regles r
                LEFT JOIN regle_conditions c ON r.id = c.regle_id
                WHERE r.id = ?
                GROUP BY r.id
            ');
            $stmt->execute([$id]);
            $rule = $stmt->fetch();

            if (!$rule) {
                ApiResponse::notFound('Règle métier non trouvée');
                return;
            }

            $rule['est_active'] = (bool) $rule['est_active'];

            // Récupérer les conditions détaillées
            $stmt = $this->pdo->prepare('
                SELECT champ, operateur, valeur, type_valeur
                FROM regle_conditions 
                WHERE regle_id = ?
                ORDER BY id
            ');
            $stmt->execute([$id]);
            $rule['conditions_detaillees'] = $stmt->fetchAll();

            ApiResponse::success($rule);

        } catch (Exception $e) {
            error_log('Erreur affichage règle métier: ' . $e->getMessage());
            ApiResponse::error('Erreur lors de la récupération de la règle métier', 500);
        }
    }

    /**
     * Créer une nouvelle règle métier
     */
    public function store(): void
    {
        $user = $this->requireAuth(['admin']);
        $data = $this->getRequestData();

        // Validation
        $errors = $this->validateRequired($data, ['code', 'nom', 'description']);
        if (!empty($errors)) {
            ApiResponse::validation($errors);
            return;
        }

        try {
            // Vérifier si le code existe déjà
            $stmt = $this->pdo->prepare('SELECT id FROM regles WHERE code = ?');
            $stmt->execute([$data['code']]);
            if ($stmt->fetch()) {
                ApiResponse::error('Une règle avec ce code existe déjà', 409);
                return;
            }

            $this->pdo->beginTransaction();

            // Insérer la règle
            $stmt = $this->pdo->prepare('
                INSERT INTO regles (code, nom, description, message_echec, est_active)
                VALUES (?, ?, ?, ?, ?)
            ');
            
            $stmt->execute([
                $this->sanitizeString($data['code']),
                $this->sanitizeString($data['nom']),
                $this->sanitizeString($data['description']),
                $this->sanitizeString($data['message_echec'] ?? 'Cette demande ne respecte pas les critères requis'),
                $data['est_active'] ?? true
            ]);

            $ruleId = $this->pdo->lastInsertId();

            // Insérer les conditions si présentes
            if (!empty($data['conditions']) && is_array($data['conditions'])) {
                $conditionStmt = $this->pdo->prepare('
                    INSERT INTO regle_conditions (regle_id, champ, operateur, valeur, type_valeur)
                    VALUES (?, ?, ?, ?, ?)
                ');

                foreach ($data['conditions'] as $condition) {
                    $conditionStmt->execute([
                        $ruleId,
                        $this->sanitizeString($condition['champ']),
                        $this->sanitizeString($condition['operateur']),
                        $this->sanitizeString($condition['valeur']),
                        $this->sanitizeString($condition['type_valeur'] ?? 'string')
                    ]);
                }
            }

            $this->pdo->commit();

            // Récupérer la règle créée
            $stmt = $this->pdo->prepare('SELECT * FROM regles WHERE id = ?');
            $stmt->execute([$ruleId]);
            $rule = $stmt->fetch();
            $rule['est_active'] = (bool) $rule['est_active'];

            $this->logAction('business_rule_created', $ruleId, $data);

            ApiResponse::created($rule);

        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            error_log('Erreur création règle métier: ' . $e->getMessage());
            ApiResponse::error('Erreur lors de la création de la règle métier', 500);
        }
    }

    /**
     * Mettre à jour une règle métier
     */
    public function update(array $params): void
    {
        $user = $this->requireAuth(['admin']);
        $id = $params['id'] ?? null;

        if (!$id) {
            ApiResponse::error('ID de règle requis', 400);
            return;
        }

        $data = $this->getRequestData();

        try {
            // Vérifier si la règle existe
            $stmt = $this->pdo->prepare('SELECT id FROM regles WHERE id = ?');
            $stmt->execute([$id]);
            if (!$stmt->fetch()) {
                ApiResponse::notFound('Règle métier non trouvée');
                return;
            }

            $this->pdo->beginTransaction();

            // Mettre à jour la règle
            $updateFields = [];
            $updateParams = [];

            $allowedFields = ['code', 'nom', 'description', 'message_echec', 'est_active'];
            foreach ($allowedFields as $field) {
                if (isset($data[$field])) {
                    $updateFields[] = "$field = ?";
                    $updateParams[] = $field === 'est_active' ? (bool)$data[$field] : $this->sanitizeString($data[$field]);
                }
            }

            if (!empty($updateFields)) {
                $updateParams[] = $id;
                $stmt = $this->pdo->prepare("
                    UPDATE regles 
                    SET " . implode(', ', $updateFields) . "
                    WHERE id = ?
                ");
                $stmt->execute($updateParams);
            }

            // Mettre à jour les conditions si présentes
            if (isset($data['conditions'])) {
                // Supprimer les anciennes conditions
                $stmt = $this->pdo->prepare('DELETE FROM regle_conditions WHERE regle_id = ?');
                $stmt->execute([$id]);

                // Insérer les nouvelles conditions
                if (is_array($data['conditions']) && !empty($data['conditions'])) {
                    $conditionStmt = $this->pdo->prepare('
                        INSERT INTO regle_conditions (regle_id, champ, operateur, valeur, type_valeur)
                        VALUES (?, ?, ?, ?, ?)
                    ');

                    foreach ($data['conditions'] as $condition) {
                        $conditionStmt->execute([
                            $id,
                            $this->sanitizeString($condition['champ']),
                            $this->sanitizeString($condition['operateur']),
                            $this->sanitizeString($condition['valeur']),
                            $this->sanitizeString($condition['type_valeur'] ?? 'string')
                        ]);
                    }
                }
            }

            $this->pdo->commit();

            // Récupérer la règle mise à jour
            $stmt = $this->pdo->prepare('SELECT * FROM regles WHERE id = ?');
            $stmt->execute([$id]);
            $rule = $stmt->fetch();
            $rule['est_active'] = (bool) $rule['est_active'];

            $this->logAction('business_rule_updated', $id, $data);

            ApiResponse::updated($rule);

        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            error_log('Erreur mise à jour règle métier: ' . $e->getMessage());
            ApiResponse::error('Erreur lors de la mise à jour de la règle métier', 500);
        }
    }

    /**
     * Basculer l'état actif/inactif d'une règle métier
     */
    public function toggle(array $params): void
    {
        $user = $this->requireAuth(['admin']);
        $id = $params['id'] ?? null;

        if (!$id) {
            ApiResponse::error('ID de règle requis', 400);
            return;
        }

        try {
            // Récupérer l'état actuel
            $stmt = $this->pdo->prepare('SELECT id, est_active FROM regles WHERE id = ?');
            $stmt->execute([$id]);
            $rule = $stmt->fetch();

            if (!$rule) {
                ApiResponse::notFound('Règle métier non trouvée');
                return;
            }

            // Basculer l'état
            $newStatus = !$rule['est_active'];

            $stmt = $this->pdo->prepare('UPDATE regles SET est_active = ? WHERE id = ?');
            $stmt->execute([$newStatus, $id]);

            $this->logAction('business_rule_toggled', $id, [
                'old_status' => $rule['est_active'],
                'new_status' => $newStatus
            ]);

            ApiResponse::success([
                'message' => 'État de la règle mis à jour avec succès',
                'est_active' => $newStatus
            ]);

        } catch (Exception $e) {
            error_log('Erreur toggle règle métier: ' . $e->getMessage());
            ApiResponse::error('Erreur lors de la mise à jour de l\'état de la règle', 500);
        }
    }

    /**
     * Supprimer une règle métier
     */
    public function destroy(array $params): void
    {
        $user = $this->requireAuth(['admin']);
        $id = $params['id'] ?? null;

        if (!$id) {
            ApiResponse::error('ID de règle requis', 400);
            return;
        }

        try {
            // Vérifier si la règle existe
            $stmt = $this->pdo->prepare('SELECT id FROM regles WHERE id = ?');
            $stmt->execute([$id]);
            if (!$stmt->fetch()) {
                ApiResponse::notFound('Règle métier non trouvée');
                return;
            }

            $this->pdo->beginTransaction();

            // Supprimer les conditions
            $stmt = $this->pdo->prepare('DELETE FROM regle_conditions WHERE regle_id = ?');
            $stmt->execute([$id]);

            // Supprimer la règle
            $stmt = $this->pdo->prepare('DELETE FROM regles WHERE id = ?');
            $stmt->execute([$id]);

            $this->pdo->commit();

            $this->logAction('business_rule_deleted', $id);

            ApiResponse::deleted();

        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            error_log('Erreur suppression règle métier: ' . $e->getMessage());
            ApiResponse::error('Erreur lors de la suppression de la règle métier', 500);
        }
    }

    /**
     * Tester une règle métier contre une demande
     */
    public function testRule(array $params): void
    {
        $user = $this->requireAuth(['admin', 'instructeur']);
        $ruleId = $params['id'] ?? null;
        $data = $this->getRequestData();
        $demandeData = $data['demande'] ?? [];

        if (!$ruleId) {
            ApiResponse::error('ID de règle requis', 400);
            return;
        }

        if (empty($demandeData)) {
            ApiResponse::error('Données de demande requises pour le test', 400);
            return;
        }

        try {
            // Récupérer la règle et ses conditions
            $stmt = $this->pdo->prepare('
                SELECT r.*, c.champ, c.operateur, c.valeur, c.type_valeur
                FROM regles r
                LEFT JOIN regle_conditions c ON r.id = c.regle_id
                WHERE r.id = ? AND r.est_active = 1
            ');
            $stmt->execute([$ruleId]);
            $ruleData = $stmt->fetchAll();

            if (empty($ruleData)) {
                ApiResponse::notFound('Règle métier non trouvée ou inactive');
                return;
            }

            $rule = [
                'id' => $ruleData[0]['id'],
                'code' => $ruleData[0]['code'],
                'nom' => $ruleData[0]['nom'],
                'message_echec' => $ruleData[0]['message_echec']
            ];

            // Tester chaque condition
            $results = [];
            $allConditionsPassed = true;

            foreach ($ruleData as $condition) {
                if (!$condition['champ']) continue; // Ignorer si pas de condition

                $fieldValue = $demandeData[$condition['champ']] ?? null;
                $expectedValue = $condition['valeur'];
                $operator = $condition['operateur'];

                $conditionPassed = $this->evaluateCondition($fieldValue, $operator, $expectedValue, $condition['type_valeur']);
                
                $results[] = [
                    'champ' => $condition['champ'],
                    'operateur' => $operator,
                    'valeur_attendue' => $expectedValue,
                    'valeur_actuelle' => $fieldValue,
                    'resultat' => $conditionPassed
                ];

                if (!$conditionPassed) {
                    $allConditionsPassed = false;
                }
            }

            ApiResponse::success([
                'regle' => $rule,
                'conditions_testees' => $results,
                'resultat_global' => $allConditionsPassed,
                'message' => $allConditionsPassed ? 'Toutes les conditions sont respectées' : $rule['message_echec']
            ]);

        } catch (Exception $e) {
            error_log('Erreur test règle métier: ' . $e->getMessage());
            ApiResponse::error('Erreur lors du test de la règle métier', 500);
        }
    }

    /**
     * Évaluer une condition
     */
    private function evaluateCondition($actualValue, string $operator, $expectedValue, string $type = 'string'): bool
    {
        // Convertir les valeurs selon le type
        if ($type === 'number') {
            $actualValue = is_numeric($actualValue) ? (float)$actualValue : 0;
            $expectedValue = is_numeric($expectedValue) ? (float)$expectedValue : 0;
        }

        switch ($operator) {
            case '=':
            case '==':
                return $actualValue == $expectedValue;
            case '!=':
                return $actualValue != $expectedValue;
            case '>':
                return $actualValue > $expectedValue;
            case '>=':
                return $actualValue >= $expectedValue;
            case '<':
                return $actualValue < $expectedValue;
            case '<=':
                return $actualValue <= $expectedValue;
            case 'LIKE':
                return stripos($actualValue, $expectedValue) !== false;
            case 'NOT LIKE':
                return stripos($actualValue, $expectedValue) === false;
            case 'IN':
                $values = explode(',', $expectedValue);
                return in_array($actualValue, array_map('trim', $values));
            case 'NOT IN':
                $values = explode(',', $expectedValue);
                return !in_array($actualValue, array_map('trim', $values));
            default:
                return false;
        }
    }
}
