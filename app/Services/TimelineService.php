<?php

namespace App\Services;

use App\Repositories\AuditLogRepository;
use CodeIgniter\Database\ConnectionInterface;

class TimelineService extends BaseService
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
     * Get combined Technical & Business Timeline for a specific transaction
     */
    public function getTransactionTimeline(string $transactionUuid)
    {
        $businessEvents = $this->getBusinessTimeline($transactionUuid);
        $technicalEvents = $this->getTechnicalTimeline($transactionUuid);
        
        $timeline = array_merge($businessEvents, $technicalEvents);
        
        // Sort by timestamp ASC
        usort($timeline, function($a, $b) {
            return strtotime($a['timestamp']) <=> strtotime($b['timestamp']);
        });

        return $timeline;
    }

    protected function getBusinessTimeline(string $transactionUuid): array
    {
        $events = [];

        // Fetch Booking
        $booking = $this->db->table('bookings')
            ->select('id, booking_code, status, payment_status, created_at, updated_at')
            ->where('transaction_uuid', $transactionUuid)
            ->get()->getRow();

        if ($booking) {
            $events[] = [
                'type' => 'business',
                'module' => 'booking',
                'event' => 'Booking Created',
                'identifier' => $booking->booking_code,
                'status' => $booking->status,
                'timestamp' => $booking->created_at,
            ];
            if ($booking->payment_status === 'paid') {
                $events[] = [
                    'type' => 'business',
                    'module' => 'booking',
                    'event' => 'Booking Paid',
                    'identifier' => $booking->booking_code,
                    'status' => 'paid',
                    'timestamp' => $booking->updated_at,
                ];
            }
        }

        // Fetch Food Order
        $foodOrder = $this->db->table('food_orders')
            ->select('id, order_number, status, payment_status, created_at, updated_at')
            ->where('transaction_uuid', $transactionUuid)
            ->get()->getRow();

        if ($foodOrder) {
            $events[] = [
                'type' => 'business',
                'module' => 'food',
                'event' => 'Food Order Created',
                'identifier' => $foodOrder->order_number,
                'status' => $foodOrder->status,
                'timestamp' => $foodOrder->created_at,
            ];
            if ($foodOrder->payment_status === 'paid') {
                $events[] = [
                    'type' => 'business',
                    'module' => 'food',
                    'event' => 'Food Order Paid',
                    'identifier' => $foodOrder->order_number,
                    'status' => 'paid',
                    'timestamp' => $foodOrder->updated_at,
                ];
            }
        }

        return $events;
    }

    protected function getTechnicalTimeline(string $transactionUuid): array
    {
        $logs = $this->auditRepo->findByTransaction($transactionUuid);
        $events = [];

        foreach ($logs as $log) {
            $events[] = [
                'type' => 'technical',
                'module' => $log->module,
                'event' => $log->action,
                'identifier' => $log->target_identifier,
                'status' => $log->level,
                'timestamp' => $log->created_at,
                'details' => $log->details
            ];
        }

        return $events;
    }
}
