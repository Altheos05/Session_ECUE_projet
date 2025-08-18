<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\BaseCrudService;
use App\Models\CommentaireModel;
use App\Services\LogService;
use PDO;

class CommentaireService extends BaseCrudService
{
    public function __construct(PDO $pdo, private readonly LogService $logService)
    {
        parent::__construct($pdo, 'commentaires', CommentaireModel::class);
    }

    protected function afterCreate(int|string $id, array $data): void
    {
        $this->logService->record($data['utilisateur_id'], 'commentaire_created', 'commentaire', $id, $data);
    }
}
