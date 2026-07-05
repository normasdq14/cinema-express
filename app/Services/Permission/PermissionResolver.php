<?php

namespace App\Services\Permission;

use App\Services\Context\DashboardContext;

class PermissionResolver
{
    public const STATE_VISIBLE = 'VISIBLE';
    public const STATE_HIDDEN = 'HIDDEN';
    public const STATE_READ_ONLY = 'READ_ONLY';
    public const STATE_DISABLED = 'DISABLED';

    public function resolve(string $permission, DashboardContext $context): string
    {
        // Global Super Admin check
        if (($context->user->role ?? '') === 'super_admin') {
            return self::STATE_VISIBLE;
        }

        // Basic permission evaluation
        if ($context->hasPermission($permission)) {
            return self::STATE_VISIBLE;
        }

        return self::STATE_HIDDEN;
    }
}
