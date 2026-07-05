<?php

namespace App\Policies;

use App\Entities\UserEntity;

class StaffPolicy
{
    /**
     * Define which roles an Owner is allowed to create and manage.
     * Note: Use role_id in production, or role string names if role_id is mapped.
     */
    const ALLOWED_OWNER_ROLES = [
        'branch_manager',
        'cashier',
        'kitchen',
        'customer_service'
    ];

    /**
     * Check if a given role name is allowed to be assigned by an owner.
     */
    public static function canOwnerAssignRole(string $roleName): bool
    {
        return in_array($roleName, self::ALLOWED_OWNER_ROLES);
    }

    /**
     * Check if the current user has permission to manage the target user's assignment.
     */
    public static function canManageAssignment(UserEntity $currentUser, $assignmentUserId, string $assignmentRole): bool
    {
        // An owner cannot manage themselves via this interface, nor can they manage super admins
        if ($currentUser->id == $assignmentUserId) {
            return false;
        }

        if (!self::canOwnerAssignRole($assignmentRole)) {
            return false;
        }

        return true;
    }
}
