<?php

namespace App\Repositories;

use App\Models\NotificationModel;

class NotificationRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = new NotificationModel();
    }

    /**
     * Get inbox for a specific user ID
     */
    public function getUserInbox(int $userId, int $limit = 20)
    {
        return $this->model
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get global/role-based inbox
     * E.g. 'kitchen', 'cashier', 'manager'
     */
    public function getRoleInbox(string $role, int $limit = 50)
    {
        return $this->model
            ->groupStart()
                ->where('role', $role)
                ->orWhere('role', 'global')
            ->groupEnd()
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }
}
