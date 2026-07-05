<?php

namespace App\Repositories;

use App\Models\StudioModel;

class StudioRepository extends ScopedRepository
{
    public function __construct()
    {
        $this->model = new StudioModel();
    }

    /**
     * Get all studios with their parent cinema (Admin panel, paginated).
     *
     * FIX: Added cinema soft-delete guard on the JOIN condition so that
     *      studios belonging to a soft-deleted cinema don't appear as if
     *      the cinema still exists.
     */
    public function getAllStudiosWithCinema(array $filters = [], int $perPage = 15)
    {
        $builder = $this->model
            ->select('studios.*, cinemas.name as cinema_name')
            ->join('cinemas', 'cinemas.id = studios.cinema_id AND cinemas.deleted_at IS NULL', 'left');

        // Apply cinema context scope for non-super admins
        if (!\App\Services\UserScopeService::isSuperAdmin()) {
            $cinemaId = \App\Services\CinemaContext::id();
            if ($cinemaId) {
                $builder = $builder->where('studios.cinema_id', $cinemaId);
            } else {
                // If no active cinema and not super admin, they should see no studios
                $builder = $builder->where('studios.cinema_id', 0);
            }
        }

        if (!empty($filters['search'])) {
            $builder = $builder->like('studios.name', $filters['search']);
        }

        if (!empty($filters['cinema_id'])) {
            $builder = $builder->where('studios.cinema_id', $filters['cinema_id']);
        }

        if (!empty($filters['type'])) {
            $builder = $builder->where('studios.type', $filters['type']);
        }

        return $builder
            ->orderBy('cinemas.name', 'ASC')
            ->orderBy('studios.name', 'ASC')
            ->paginate($perPage, 'default');
    }

    /**
     * Get studios belonging to a specific cinema.
     * StudioModel has useSoftDeletes=true, so CI4 auto-excludes soft-deleted studios.
     */
    public function getStudiosByCinema(int $cinemaId)
    {
        return $this->model
            ->where('cinema_id', $cinemaId)
            ->orderBy('name', 'ASC')
            ->findAll();
    }
}
