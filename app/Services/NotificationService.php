<?php

namespace App\Services;

use App\Models\NotificationModel;

class NotificationService extends BaseService
{
    protected $notificationModel;

    public function __construct()
    {
        parent::__construct();
        $this->notificationModel = new NotificationModel();
    }

    /**
     * Dispatch a generic notification.
     * 
     * @param string $channel   The channel to send the notification (e.g. 'database', 'email')
     * @param string $title     Title of the notification
     * @param string $message   Message body
     * @param string $type      Notification type (e.g. 'info', 'warning', 'success', 'danger')
     * @param string $priority  Priority ('low', 'normal', 'high', 'urgent')
     * @param int|null $targetUserId Optional user id to target a specific user
     * @param string|null $targetRole Optional role name to target all users in a role
     * @param int|null $targetCinemaId Optional cinema id to target users in a specific cinema
     * @param array|null $payload Optional JSON payload for extra data
     */
    public function dispatch(
        string $channel,
        string $title,
        string $message,
        string $type = 'info',
        string $priority = 'normal',
        ?int $targetUserId = null,
        ?string $targetRole = null,
        ?int $targetCinemaId = null,
        ?array $payload = null,
        ?string $transactionUuid = null
    ): void {
        // Factory pattern or simple switch for channels
        switch (strtolower($channel)) {
            case 'database':
                $this->sendToDatabase($title, $message, $type, $priority, $targetUserId, $targetRole, $targetCinemaId, $payload, $transactionUuid);
                break;
            case 'email':
                // @todo: implement email channel
                break;
            case 'sms':
                // @todo: implement sms channel
                break;
            case 'push':
                // @todo: implement push channel
                break;
            case 'websocket':
                // @todo: implement websocket channel
                break;
            default:
                \App\Services\AuditLogService::log(
                    'notification_error',
                    'notification',
                    "NotificationService: Unknown channel {$channel}",
                    null, null, 'warning',
                    null, $transactionUuid
                );
                break;
        }
    }

    protected function sendToDatabase(
        string $title,
        string $message,
        string $type,
        string $priority,
        ?int $targetUserId,
        ?string $targetRole,
        ?int $targetCinemaId,
        ?array $payload,
        ?string $transactionUuid = null
    ): void {
        try {
            $data = [
                'transaction_uuid' => $transactionUuid,
                'title'            => $title,
                'message'          => $message,
                'type'             => $type,
                'priority'         => $priority,
                'target_user_id'   => $targetUserId,
                'target_role'      => $targetRole,
                'target_cinema_id' => $targetCinemaId,
                'payload'          => $payload ? json_encode($payload) : null,
                'is_read'          => 0,
                'status'           => 'sent', // Processing synchronous for now
                'retry_count'      => 0,
                'error_message'    => null
            ];
            
            $this->notificationModel->insert($data);
        } catch (\Throwable $e) {
            \App\Services\AuditLogService::log(
                'notification_db_error',
                'notification',
                'NotificationService DB Error: ' . $e->getMessage(),
                null, null, 'error',
                null, $transactionUuid
            );
        }
    }

    public function getUnreadForUser(int $userId, ?string $role = null, ?int $cinemaId = null)
    {
        $builder = $this->notificationModel->where('is_read', 0);
        
        $builder->groupStart()
            ->where('target_user_id', $userId);
            
        if ($role) {
            $builder->orWhere('target_role', $role);
        }
        
        if ($cinemaId) {
            $builder->orWhere('target_cinema_id', $cinemaId);
        }
        
        // Also target system-wide notifications (all nulls)
        $builder->orGroupStart()
            ->where('target_user_id', null)
            ->where('target_role', null)
            ->where('target_cinema_id', null)
        ->groupEnd();
        
        $builder->groupEnd();
        
        return $builder->orderBy('created_at', 'DESC')->findAll();
    }
}
