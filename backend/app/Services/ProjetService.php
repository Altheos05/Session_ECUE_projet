<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\BaseCrudService;
use App\Models\ProjetModel;
use PDO;

class ProjetService extends BaseCrudService
{
    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo, 'projets', ProjetModel::class);
    }

    protected function defineRelations(): void
    {
        // TODO: Implement defineRelations() method.
    }
}
