<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Request;
use App\Core\CrudException;
use App\Services\LogService;

class LogController extends BaseController
{
    public function __construct(private readonly LogService $service) {}

    /**
     * GET /api/logs
     * Accessible uniquement par les administrateurs.
     */
    public function index(): void
    {
        try {
            $with = Request::get("with", [])
                ? explode(",", Request::get("with"))
                : [];
            $logs = $this->service->findAll(limit: 100, with: $with);
            $logsData = array_map(fn($log) => $log->toArray(), $logs);
            $this->jsonSuccess("Liste des logs", [
                "logs" => $logsData,
            ]);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }

    /**
     * GET /api/logs/{id}
     * Accessible uniquement par les administrateurs.
     */
    public function show(): void
    {
        try {
            $id = Request::get("id");
            if (!$id) {
                $this->jsonError("ID manquant", [], 400);
            }

            $with = Request::get("with", [])
                ? explode(",", Request::get("with"))
                : [];
            $log = $this->service->read((int) $id, $with);

            if (!$log) {
                $this->jsonError("Log introuvable", [], 404);
            }

            $this->jsonSuccess("Log trouvé", [
                "log" => $log->toArray(),
            ]);
        } catch (CrudException $e) {
            $this->jsonError($e->getMessage(), [], 400);
        }
    }
}
