<?php

namespace App\Controllers\Owner;

use App\Controllers\BaseController;
use App\Services\AuditLogService;

class AuditLogController extends BaseController
{
    protected AuditLogService $auditService;

    public function __construct()
    {
        $this->auditService = new AuditLogService();
    }

    public function index()
    {
        $filters = [
            'search'    => $this->request->getGet('search'),
            'module'    => $this->request->getGet('module'),
            'action'    => $this->request->getGet('action'),
            'date_from' => $this->request->getGet('date_from'),
            'date_to'   => $this->request->getGet('date_to'),
            'cinema_id' => \App\Services\CinemaContext::id(),
        ];

        $logs = $this->auditService->getAllLogs($filters, 25);

        return view('owner/audit_logs/index', [
            'title'      => 'Audit Logs',
            'breadcrumbs'=> ['Audit Logs' => '#'],
            'logs'       => $logs,
            'pager'      => $this->auditService->getPager(),
            'filters'    => $filters,
            'modules'    => $this->auditService->getDistinctModules(),
            'actions'    => $this->auditService->getDistinctActions(),
        ]);
    }

    public function show($id)
    {
        try {
            $log = $this->auditService->getLogDetail((int) $id);
            return $this->response->setJSON([
                'success' => true,
                'data'    => $log,
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }
}
