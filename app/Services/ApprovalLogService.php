<?php

namespace App\Services;

use App\Repositories\ApprovalLogRepository;

class ApprovalLogService extends BaseService
{
    protected ApprovalLogRepository $logRepo;

    public function __construct()
    {
        parent::__construct();
        $this->logRepo = new ApprovalLogRepository();
    }

    /**
     * Log an approval action. Must be called within a transaction if related to state changes.
     */
    public function logAction(string $referenceType, int $referenceId, int $approverId, string $action, ?string $notes = null): int
    {
        return $this->logRepo->createLog([
            'reference_type' => $referenceType,
            'reference_id'   => $referenceId,
            'approver_id'    => $approverId,
            'action'         => $action,
            'notes'          => $notes,
        ]);
    }

    public function getLogs(string $referenceType, int $referenceId)
    {
        return $this->logRepo->getLogsForReference($referenceType, $referenceId);
    }
}
