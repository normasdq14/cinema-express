<?php

namespace App\Services;

use App\Repositories\AuditLogRepository;
use CodeIgniter\Database\ConnectionInterface;

class ObservabilityService extends BaseService
{
    protected AuditLogRepository $auditRepo;
    protected ConnectionInterface $db;

    public function __construct()
    {
        parent::__construct();
        $this->auditRepo = new AuditLogRepository();
        $this->db = \Config\Database::connect();
    }

    /**
     * Get system health metrics
     */
    public function getMetrics(): array
    {
        return [
            'queue_health' => $this->getQueueHealth(),
            'error_rates'  => $this->getErrorRates(),
            'transaction_volume' => $this->getTransactionVolume()
        ];
    }

    protected function getQueueHealth(): array
    {
        $printJobs = $this->db->table('print_jobs')
            ->select('status, count(id) as count')
            ->groupBy('status')
            ->get()->getResultArray();

        $notifications = $this->db->table('notifications')
            ->select('status, count(id) as count')
            ->groupBy('status')
            ->get()->getResultArray();

        return [
            'print_jobs' => $printJobs,
            'notifications' => $notifications
        ];
    }

    protected function getErrorRates(): array
    {
        $last24Hours = date('Y-m-d H:i:s', strtotime('-24 hours'));
        
        $totalLogs = $this->db->table('audit_logs')
            ->where('created_at >=', $last24Hours)
            ->countAllResults();

        $errorLogs = $this->db->table('audit_logs')
            ->where('created_at >=', $last24Hours)
            ->groupStart()
                ->where('level', 'error')
                ->orWhere('level', 'critical')
            ->groupEnd()
            ->countAllResults();

        $successRate = $totalLogs > 0 ? (($totalLogs - $errorLogs) / $totalLogs) * 100 : 100;

        return [
            'total_logs_24h' => $totalLogs,
            'error_logs_24h' => $errorLogs,
            'success_rate' => round($successRate, 2) . '%'
        ];
    }

    protected function getTransactionVolume(): array
    {
        $today = date('Y-m-d');
        
        $bookingsToday = $this->db->table('bookings')
            ->where('DATE(created_at)', $today)
            ->countAllResults();

        $foodOrdersToday = $this->db->table('food_orders')
            ->where('DATE(created_at)', $today)
            ->countAllResults();

        return [
            'bookings_today' => $bookingsToday,
            'food_orders_today' => $foodOrdersToday,
            'total_transactions_today' => $bookingsToday + $foodOrdersToday
        ];
    }
}
