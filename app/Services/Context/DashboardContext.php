<?php

namespace App\Services\Context;

/**
 * Immutable context object for Dashboard operations.
 */
class DashboardContext
{
    public readonly ?object $user;
    public readonly ?object $cinema;
    public readonly ?string $scope;
    public readonly ?string $department;
    public readonly array $permissions;
    public readonly ?string $dashboardState;
    public readonly AnalyticsContext $analyticsContext;
    public readonly string $timezone;
    public readonly string $locale;

    public function __construct(
        ?object $user = null,
        ?object $cinema = null,
        ?string $scope = null,
        ?string $department = null,
        array $permissions = [],
        ?string $dashboardState = null,
        ?AnalyticsContext $analyticsContext = null,
        string $timezone = 'Asia/Jakarta',
        string $locale = 'id'
    ) {
        $this->user = $user;
        $this->cinema = $cinema;
        $this->scope = $scope;
        $this->department = $department;
        $this->permissions = $permissions;
        $this->dashboardState = $dashboardState;
        $this->analyticsContext = $analyticsContext ?? new AnalyticsContext(
            $cinema?->id ?? null,
            $scope,        // gunakan $scope (active role) bukan $user->role yang tidak valid
            $scope,
            $permissions,
            null,
            $timezone
        );
        $this->timezone = $timezone;
        $this->locale = $locale;
    }

    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->permissions);
    }
}
