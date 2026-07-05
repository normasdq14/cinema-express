<?php

namespace App\Services;

use App\Repositories\AuditLogRepository;

class AuditLogService extends BaseService
{
    protected AuditLogRepository $auditRepo;

    public function __construct()
    {
        parent::__construct();
        $this->auditRepo = new AuditLogRepository();
    }

    /**
     * Static convenience method to log an action from anywhere.
     *
     * Usage: AuditLogService::log('create', 'movies', 'Created movie: Avengers');
     */
    public static function log(
        string $action, 
        string $module, 
        string $description, 
        $oldData = null, 
        $newData = null,
        string $severity = 'info',
        ?string $referenceId = null,
        ?string $correlationId = null
    ): void
    {
        try {
            $session = session();
            $request = service('request');

            $data = [
                'correlation_id' => $correlationId,
                'user_id'        => $session->get('user_id') ?: null,
                'action'         => $action,
                'module'         => $module,
                'ip_address'     => $request->getIPAddress(),
                'user_agent'     => $request->getUserAgent() ? $request->getUserAgent()->getAgentString() : 'Unknown',
                'request_url'    => (string) $request->getUri(),
                'severity'       => $severity,
                'reference_id'   => $referenceId,
                'cinema_id'      => \App\Services\UserScopeService::getActiveScope()['cinema_id'] ?? null,
                'department'     => $session->get('department'),
                'old_values'     => $oldData ? json_encode($oldData) : null,
                'new_values'     => $newData ? json_encode($newData) : null,
                'created_at'     => date('Y-m-d H:i:s'),
            ];

            $db = \Config\Database::connect();
            $db->table('audit_logs')->insert($data);
        } catch (\Throwable $e) {
            // Silently fail — audit logging should never break the app
            log_message('error', 'AuditLog Error: ' . $e->getMessage());
        }
    }

    public function getAllLogs(array $filters = [], int $perPage = 20)
    {
        return $this->auditRepo->getAllLogs($filters, $perPage);
    }

    public function getLogDetail(int $id)
    {
        $log = $this->auditRepo->findById($id);
        if (!$log) throw new \Exception("Audit log not found.");
        return $log;
    }

    public function getDistinctModules(): array
    {
        return $this->auditRepo->getDistinctModules();
    }

    public function getDistinctActions(): array
    {
        return $this->auditRepo->getDistinctActions();
    }

    public function getPager()
    {
        return model(\App\Models\AuditLogModel::class)->pager;
    }
}
