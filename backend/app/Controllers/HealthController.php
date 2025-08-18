<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Database;

class HealthController extends BaseController
{
    public function health(): void
    {
        $checks = [
            'database' => $this->checkDatabase(),
            'memory' => $this->checkMemory(),
            'disk' => $this->checkDisk()
        ];

        $status = array_reduce($checks, fn($carry, $check) => $carry && $check['status'], true);

        $response = [
            'status' => $status ? 'healthy' : 'unhealthy',
            'timestamp' => date('c'),
            'version' => '2.0.0',
            'checks' => $checks
        ];

        $this->jsonSuccess('Health check', $response, $status ? 200 : 503);
    }

    public function metrics(): void
    {
        $metrics = [
            'http_requests_total' => $this->getRequestMetrics(),
            'database_connections_active' => $this->getDatabaseMetrics(),
            'memory_usage_bytes' => memory_get_usage(true),
            'uptime_seconds' => $this->getUptime()
        ];

        header('Content-Type: text/plain');
        foreach ($metrics as $name => $value) {
            echo "# HELP $name\n";
            echo "# TYPE $name gauge\n";
            echo "$name $value\n\n";
        }
    }

    private function checkDatabase(): array
    {
        try {
            $pdo = Database::getConnection();
            $stmt = $pdo->query('SELECT 1');
            return [
                'status' => true,
                'message' => 'Database connection OK'
            ];
        } catch (\Exception $e) {
            return [
                'status' => false,
                'message' => 'Database connection failed: ' . $e->getMessage()
            ];
        }
    }

    private function checkMemory(): array
    {
        $usage = memory_get_usage(true);
        $limit = ini_get('memory_limit');
        $limitBytes = $this->parseMemoryLimit($limit);
        
        $percentage = ($usage / $limitBytes) * 100;
        
        return [
            'status' => $percentage < 90,
            'usage_bytes' => $usage,
            'limit_bytes' => $limitBytes,
            'usage_percentage' => round($percentage, 2)
        ];
    }

    private function checkDisk(): array
    {
        $free = disk_free_space('.');
        $total = disk_total_space('.');
        $percentage = (($total - $free) / $total) * 100;
        
        return [
            'status' => $percentage < 90,
            'free_bytes' => $free,
            'total_bytes' => $total,
            'usage_percentage' => round($percentage, 2)
        ];
    }

    private function getRequestMetrics(): int
    {
        // Implémentation simple - en production, utiliser un système de métriques dédié
        $file = sys_get_temp_dir() . '/request_metrics.txt';
        return file_exists($file) ? (int)file_get_contents($file) : 0;
    }

    private function getDatabaseMetrics(): int
    {
        try {
            $pdo = Database::getConnection();
            $stmt = $pdo->query('SHOW STATUS LIKE "Threads_connected"');
            $result = $stmt->fetch(\PDO::FETCH_ASSOC);
            return (int)$result['Value'];
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function getUptime(): int
    {
        // Approximation basée sur le temps de démarrage du serveur
        return time() - filemtime(__DIR__ . '/../../index.php');
    }

    private function parseMemoryLimit(string $limit): int
    {
        $unit = strtolower(substr($limit, -1));
        $value = (int)substr($limit, 0, -1);
        
        return match ($unit) {
            'g' => $value * 1024 * 1024 * 1024,
            'm' => $value * 1024 * 1024,
            'k' => $value * 1024,
            default => $value
        };
    }
}
