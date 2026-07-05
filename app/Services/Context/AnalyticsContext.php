<?php

namespace App\Services\Context;

/**
 * Immutable context object for analytics queries.
 */
class AnalyticsContext
{
    public readonly ?int $cinemaId;
    public readonly ?string $role;
    public readonly ?string $workspace;
    public readonly array $permissions;
    public readonly ?array $dateRange;
    public readonly string $timezone;

    public function __construct(
        ?int $cinemaId = null,
        ?string $role = null,
        ?string $workspace = null,
        array $permissions = [],
        ?array $dateRange = null,
        string $timezone = 'Asia/Jakarta'
    ) {
        $this->cinemaId = $cinemaId;
        $this->role = $role;
        $this->workspace = $workspace;
        $this->permissions = $permissions;
        $this->dateRange = $dateRange;
        $this->timezone = $timezone;
    }

    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->permissions);
    }
}
