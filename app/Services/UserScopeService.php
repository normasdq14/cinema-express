<?php

namespace App\Services;

class UserScopeService
{
    /**
     * Determine if the user is a super admin or system administrator.
     * They bypass scope restrictions.
     */
    public static function isSuperAdmin(): bool
    {
        $role = session()->get('active_role');
        return in_array($role, ['super_admin', 'system_administrator'], true);
    }

    /**
     * Get the active scope details from session.
     */
    public static function getActiveScope(): ?array
    {
        if (!session()->has('active_role')) {
            return null;
        }

        return [
            'scope_id'    => session()->get('active_scope_id'),
            'cinema_id'   => session()->get('active_cinema_id'),
            'role'        => session()->get('active_role'),
            'department'  => session()->get('active_department'),
        ];
    }

    /**
     * Set the available scopes (workspaces) for the session.
     */
    public static function setAvailableScopes(array $scopes): void
    {
        session()->set('available_scopes', $scopes);
    }

    /**
     * Get the available scopes from session.
     */
    public static function getAvailableScopes(): array
    {
        return session()->get('available_scopes') ?? [];
    }

    /**
     * Set the active scope for the session.
     */
    public static function setActiveScope(array $scopeData): void
    {
        session()->set([
            'active_scope_id'   => $scopeData['scope_id'] ?? null,
            'active_cinema_id'  => $scopeData['cinema_id'] ?? null,
            'active_role'       => $scopeData['role'] ?? null,
            'active_department' => $scopeData['department'] ?? null,
            'active_assignment_uuid' => $scopeData['assignment_uuid'] ?? null,
        ]);
    }

    /**
     * Switch to a different scope from available_scopes.
     */
    public static function switchScope(int $cinemaId): bool
    {
        $scopes = self::getAvailableScopes();
        foreach ($scopes as $scope) {
            if (isset($scope['cinema_id']) && (int)$scope['cinema_id'] === $cinemaId) {
                self::setActiveScope($scope);
                return true;
            }
        }
        return false;
    }

    /**
     * Check if the current user has any active scope.
     */
    public static function hasScope(): bool
    {
        return session()->has('active_role') && session()->has('active_cinema_id');
    }
    
    /**
     * Validate if the active cinema is still in 'active' status.
     * This protects against operations on suspended/archived cinemas.
     */
    public static function validateCinemaStatus(): bool
    {
        if (self::isSuperAdmin()) {
            return true;
        }

        $cinemaId = session()->get('active_cinema_id');
        if (!$cinemaId) return false;

        $db = \Config\Database::connect();
        $cinema = $db->table('cinemas')
                     ->select('status')
                     ->where('id', $cinemaId)
                     ->get()
                     ->getRow();

        if (!$cinema) return false;

        return $cinema->status === 'active';
    }
}
