<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\BaseCrudService;
use App\Models\VoteModel;
use App\Services\LogService;
use PDO;

class VoteService extends BaseCrudService
{
    public function __construct(PDO $pdo, private readonly LogService $logService)
    {
        parent::__construct($pdo, 'votes', VoteModel::class);
    }

    protected function afterCreate(int|string $id, array $data): void
    {
        $this->logService->record($data['utilisateur_id'], 'vote_created', 'vote', $id, $data);
    }
}
