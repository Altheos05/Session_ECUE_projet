<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\BaseCrudService;
use App\Core\CrudException;
use App\Models\ContenuSiteModel;
use PDO;

class ContenuSiteService extends BaseCrudService
{
    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo, 'contenu_site', ContenuSiteModel::class);
    }

    protected function defineRelations(): void
    {
        // Pas de relations à définir
    }

    public function findByCle(string $cle): ?ContenuSiteModel
    {
        $result = $this->findBy(['cle_contenu' => $cle]);
        return $result[0] ?? null;
    }
}
