<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\CrudException;
use App\Models\ProjetModel;
use PDO;

class ProjetService
{
    public function __construct(
        private readonly PDO $pdo,
        private readonly LogService $logService
    ) {}

    public function getPaginated(int $limit, ?string $after, string $embed, ?string $status, ?string $district): array
    {
        $sql = "SELECT p.*, u.nom, u.prenom FROM projets p 
                JOIN utilisateurs u ON p.utilisateur_id = u.id";
        $params = [];
        $conditions = [];

        if ($after) {
            $conditions[] = "p.id > :after";
            $params['after'] = base64_decode($after);
        }

        if ($status) {
            $conditions[] = "p.statut = :status";
            $params['status'] = $status;
        }

        if ($district) {
            $conditions[] = "p.quartier = :district";
            $params['district'] = $district;
        }

        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }

        $sql .= " ORDER BY p.id ASC LIMIT :limit";
        $params['limit'] = $limit + 1; // +1 pour vérifier s'il y a plus

        $stmt = $this->pdo->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(":$key", $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->execute();

        $projets = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $hasMore = count($projets) > $limit;
        
        if ($hasMore) {
            array_pop($projets); // Retirer le dernier élément
        }

        // Embedding des relations si demandé
        if (str_contains($embed, 'votes')) {
            $projets = $this->embedVotes($projets);
        }
        if (str_contains($embed, 'comments')) {
            $projets = $this->embedComments($projets);
        }

        $nextCursor = null;
        if ($hasMore && !empty($projets)) {
            $lastId = end($projets)['id'];
            $nextCursor = base64_encode((string)$lastId);
        }

        return [
            'data' => $projets,
            'pagination' => [
                'next_cursor' => $nextCursor,
                'has_more' => $hasMore,
                'limit' => $limit
            ]
        ];
    }

    public function findById(int $id, string $embed = ''): ?array
    {
        $sql = "SELECT p.*, u.nom, u.prenom FROM projets p 
                JOIN utilisateurs u ON p.utilisateur_id = u.id 
                WHERE p.id = :id";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $projet = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$projet) {
            return null;
        }

        // Embedding des relations
        if (str_contains($embed, 'votes')) {
            $projet = $this->embedVotes([$projet])[0];
        }
        if (str_contains($embed, 'comments')) {
            $projet = $this->embedComments([$projet])[0];
        }

        return $projet;
    }

    public function create(ProjetModel $projet, ?string $idempotencyKey = null): array
    {
        try {
            $this->pdo->beginTransaction();

            // Vérification idempotence
            if ($idempotencyKey) {
                $this->saveIdempotencyKey($idempotencyKey);
            }

            $sql = "INSERT INTO projets (utilisateur_id, titre, description, cout_estime, quartier, statut, date_soumission) 
                    VALUES (:utilisateur_id, :titre, :description, :cout_estime, :quartier, :statut, NOW())";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                'utilisateur_id' => $projet->utilisateur_id,
                'titre' => $projet->titre,
                'description' => $projet->description,
                'cout_estime' => $projet->cout_estime,
                'quartier' => $projet->quartier,
                'statut' => $projet->statut
            ]);

            $projetId = (int)$this->pdo->lastInsertId();
            
            // Log de l'activité
            $this->logService->log('projet_created', "Nouveau projet créé: {$projet->titre}", [
                'projet_id' => $projetId,
                'utilisateur_id' => $projet->utilisateur_id
            ]);

            $this->pdo->commit();

            return $this->findById($projetId);

        } catch (\Exception $e) {
            $this->pdo->rollBack();
            throw new CrudException("Erreur lors de la création du projet: " . $e->getMessage());
        }
    }

    public function update(int $id, array $data): array
    {
        try {
            $this->pdo->beginTransaction();

            $updateFields = [];
            $params = ['id' => $id];

            if (isset($data['title'])) {
                $updateFields[] = "titre = :titre";
                $params['titre'] = $data['title'];
            }
            if (isset($data['description'])) {
                $updateFields[] = "description = :description";
                $params['description'] = $data['description'];
            }
            if (isset($data['estimatedCost'])) {
                $updateFields[] = "cout_estime = :cout_estime";
                $params['cout_estime'] = $data['estimatedCost'];
            }
            if (isset($data['district'])) {
                $updateFields[] = "quartier = :quartier";
                $params['quartier'] = $data['district'];
            }

            if (empty($updateFields)) {
                throw new CrudException("Aucune donnée à mettre à jour");
            }

            $sql = "UPDATE projets SET " . implode(", ", $updateFields) . " WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);

            $this->logService->log('projet_updated', "Projet mis à jour: ID $id", [
                'projet_id' => $id,
                'updated_fields' => array_keys($data)
            ]);

            $this->pdo->commit();

            return $this->findById($id);

        } catch (\Exception $e) {
            $this->pdo->rollBack();
            throw new CrudException("Erreur lors de la mise à jour: " . $e->getMessage());
        }
    }

    public function createValidation(int $projetId, array $validationData): array
    {
        try {
            $this->pdo->beginTransaction();

            // Mise à jour du statut du projet
            $newStatus = $validationData['decision'] === 'approved' ? 'valide' : 'refuse';
            $motifRefus = $validationData['decision'] === 'rejected' ? $validationData['comment'] : null;

            $sql = "UPDATE projets SET 
                    statut = :statut, 
                    date_verification = NOW(), 
                    date_decision = NOW(),
                    verifie_par = :verifie_par,
                    motif_refus = :motif_refus
                    WHERE id = :id";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                'statut' => $newStatus,
                'verifie_par' => $validationData['validated_by'],
                'motif_refus' => $motifRefus,
                'id' => $projetId
            ]);

            // Enregistrement de la validation dans le journal
            $this->logService->log('projet_validated', "Projet validé: ID $projetId", [
                'projet_id' => $projetId,
                'decision' => $validationData['decision'],
                'validated_by' => $validationData['validated_by'],
                'comment' => $validationData['comment']
            ]);

            $this->pdo->commit();

            $nextSteps = [];
            if ($newStatus === 'valide') {
                $nextSteps['vote_opens'] = date('c', strtotime('+1 day'));
                $nextSteps['vote_closes'] = date('c', strtotime('+30 days'));
            }

            return [
                'id' => 'v' . uniqid(),
                'projet_id' => $projetId,
                'decision' => $validationData['decision'],
                'validated_by' => $validationData['validated_by'],
                'next_steps' => $nextSteps
            ];

        } catch (\Exception $e) {
            $this->pdo->rollBack();
            throw new CrudException("Erreur lors de la validation: " . $e->getMessage());
        }
    }

    public function checkIdempotency(string $key): bool
    {
        $sql = "SELECT COUNT(*) FROM idempotency_keys WHERE key_hash = :key AND created_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['key' => hash('sha256', $key)]);
        return $stmt->fetchColumn() > 0;
    }

    public function checkETag(int $id, string $etag): bool
    {
        $sql = "SELECT CONCAT(id, '-', UNIX_TIMESTAMP(date_soumission)) as etag FROM projets WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $currentETag = $stmt->fetchColumn();
        return $currentETag === trim($etag, '"');
    }

    private function saveIdempotencyKey(string $key): void
    {
        $sql = "INSERT IGNORE INTO idempotency_keys (key_hash, created_at) VALUES (:key, NOW())";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['key' => hash('sha256', $key)]);
    }

    private function embedVotes(array $projets): array
    {
        if (empty($projets)) return $projets;

        $projetIds = array_column($projets, 'id');
        $placeholders = str_repeat('?,', count($projetIds) - 1) . '?';
        
        $sql = "SELECT projet_id, COUNT(*) as vote_count FROM votes WHERE projet_id IN ($placeholders) GROUP BY projet_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($projetIds);
        
        $votes = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $votes[$row['projet_id']] = (int)$row['vote_count'];
        }

        foreach ($projets as &$projet) {
            $projet['votes'] = [
                'count' => $votes[$projet['id']] ?? 0
            ];
        }

        return $projets;
    }

    private function embedComments(array $projets): array
    {
        if (empty($projets)) return $projets;

        $projetIds = array_column($projets, 'id');
        $placeholders = str_repeat('?,', count($projetIds) - 1) . '?';
        
        $sql = "SELECT c.projet_id, c.contenu, c.date_commentaire, u.nom, u.prenom 
                FROM commentaires c 
                JOIN utilisateurs u ON c.utilisateur_id = u.id 
                WHERE c.projet_id IN ($placeholders) AND c.statut = 'actif'
                ORDER BY c.date_commentaire DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($projetIds);
        
        $comments = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $comments[$row['projet_id']][] = $row;
        }

        foreach ($projets as &$projet) {
            $projet['comments'] = $comments[$projet['id']] ?? [];
        }

        return $projets;
    }

    public function delete(int $id): void
    {
        try {
            $this->pdo->beginTransaction();

            $sql = "DELETE FROM projets WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['id' => $id]);

            $this->logService->log('projet_deleted', "Projet supprimé: ID $id", [
                'projet_id' => $id
            ]);

            $this->pdo->commit();

        } catch (\Exception $e) {
            $this->pdo->rollBack();
            throw new CrudException("Erreur lors de la suppression: " . $e->getMessage());
        }
    }
}
