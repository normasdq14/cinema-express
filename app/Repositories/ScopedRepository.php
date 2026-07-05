<?php

namespace App\Repositories;

use App\Services\CinemaContext;
use App\Services\UserScopeService;

abstract class ScopedRepository extends BaseRepository
{
    /**
     * Set up the base query builder with automatic scope filtering.
     * This ensures that no queries escape the tenant boundary unless bypassed.
     */
    protected function getBaseQuery()
    {
        $builder = parent::getBaseQuery();

        // If the user is a super admin, they can see all data
        // If there's no active cinema (e.g. during cron jobs or special system calls), we skip filtering
        // unless it's strictly required by the specific repository.
        if (UserScopeService::isSuperAdmin()) {
            return $builder;
        }

        $cinemaId = CinemaContext::id();
        
        // If there is an active cinema scope, automatically filter queries by it.
        // Child classes must ensure they join with a table containing cinema_id if the main table doesn't have it.
        if ($cinemaId) {
            $this->applyScopeFilter($builder, $cinemaId);
        }

        return $builder;
    }

    /**
     * Apply the cinema_id filter to the query builder.
     * Child repositories can override this if the column name is different
     * or if a join is required to filter by cinema_id.
     */
    protected function applyScopeFilter($builder, int $cinemaId)
    {
        $builder->where($this->table . '.cinema_id', $cinemaId);
    }
}
