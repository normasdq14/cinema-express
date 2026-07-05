<?php

namespace App\Events;

use CodeIgniter\Events\Events;

class StaffEvents
{
    /**
     * Register all staff related events
     */
    public static function register()
    {
        Events::on('staff_created', [self::class, 'onStaffCreated']);
        Events::on('staff_activated', [self::class, 'onStaffActivated']);
        Events::on('staff_suspended', [self::class, 'onStaffSuspended']);
        Events::on('staff_transferred', [self::class, 'onStaffTransferred']);
        Events::on('staff_archived', [self::class, 'onStaffArchived']);
        Events::on('password_reset', [self::class, 'onPasswordReset']);
    }

    public static function onStaffCreated(array $data)
    {
        // $data contains transaction_uuid, user_id, assignment_uuid, cinema_id
        self::invalidateDashboardCache($data['cinema_id'] ?? null);
        self::logEvent('staff_created', $data);
    }

    public static function onStaffActivated(array $data)
    {
        self::invalidateDashboardCache($data['cinema_id'] ?? null);
        self::logEvent('staff_activated', $data);
    }

    public static function onStaffSuspended(array $data)
    {
        self::invalidateDashboardCache($data['cinema_id'] ?? null);
        self::logEvent('staff_suspended', $data);
    }

    public static function onStaffTransferred(array $data)
    {
        self::invalidateDashboardCache($data['old_cinema_id'] ?? null);
        self::invalidateDashboardCache($data['new_cinema_id'] ?? null);
        self::logEvent('staff_transferred', $data);
    }

    public static function onStaffArchived(array $data)
    {
        self::invalidateDashboardCache($data['cinema_id'] ?? null);
        self::logEvent('staff_archived', $data);
    }

    public static function onPasswordReset(array $data)
    {
        self::logEvent('password_reset', $data);
    }

    /**
     * Invalidates the dashboard analytics cache so it refreshes passively on next load.
     */
    private static function invalidateDashboardCache(?int $cinemaId)
    {
        if (!$cinemaId) return;
        
        $cache = \Config\Services::cache();
        $cacheKey = 'analytics_summary_' . $cinemaId;
        $cache->delete($cacheKey);
    }

    /**
     * Secondary logging or sending to NotificationService
     */
    private static function logEvent(string $eventName, array $data)
    {
        log_message('info', "[Domain Event] {$eventName}: " . json_encode($data));
        // Here we could call NotificationService::send(...) if needed
    }
}
