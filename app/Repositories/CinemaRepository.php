<?php

namespace App\Repositories;

use App\Models\CinemaModel;

class CinemaRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = new CinemaModel();
    }

    /**
     * Get all cinemas with city, paginated (Admin panel).
     *
     * FIX: CinemaModel has useSoftDeletes=true so CI4 auto-excludes soft-deleted
     *      cinemas on the primary table. The cities JOIN is left-joined (cities table
     *      has no soft delete) — no extra guard needed there.
     */
    public function getAllCinemas(array $filters = [], int $perPage = 15)
    {
        $builder = $this->model
            ->select('cinemas.*, cities.name as city')
            ->join('cities', 'cities.id = cinemas.city_id', 'left');

        if (!empty($filters['search'])) {
            $builder = $builder->groupStart()
                ->like('cinemas.name', $filters['search'])
                ->orLike('cities.name', $filters['search'])
                ->groupEnd();
        }

        return $builder->orderBy('cinemas.name', 'ASC')->paginate($perPage, 'default');
    }

    /**
     * Get active (non-deleted) cinemas for dropdowns.
     *
     * FIX: Changed raw string `'deleted_at IS NULL'` to the correct
     *      ->where('deleted_at', null) CI4 expression form which is already
     *      correct but was redundant since CinemaModel has useSoftDeletes=true.
     *      Kept explicit for defensive clarity on dropdowns.
     */
    public function getActiveCinemas()
    {
        $builder = $this->model
            ->where('deleted_at', null);

        // Apply cinema context scope only for staff/management roles, not customers or super admins
        $role = session()->get('active_role') ?? 'customer';
        $restrictedRoles = ['owner', 'branch_manager', 'cashier', 'staff', 'admin'];
        
        if (in_array($role, $restrictedRoles) && !\App\Services\UserScopeService::isSuperAdmin()) {
            $cinemaId = \App\Services\CinemaContext::id();
            if ($cinemaId) {
                $builder = $builder->where('id', $cinemaId);
            } else {
                // If staff has no active cinema, they should see no cinemas
                $builder = $builder->where('id', 0);
            }
        }

        return $builder
            ->orderBy('name', 'ASC')
            ->findAll();
    }

    /**
     * Find a single cinema by ID with city info (for Schedule form etc.).
     *
     * FIX: Added 'left' join type so that if a city is missing the cinema still
     *      returns. CI4 model->find($id) respects useSoftDeletes automatically.
     */
    public function findById(int $id)
    {
        return $this->model
            ->select('cinemas.*, cities.name as city')
            ->join('cities', 'cities.id = cinemas.city_id', 'left')
            ->find($id);
    }

    /**
     * Get active cinemas with studio count and active movie count for the public page.
     */
    public function getCinemasWithStats(): array
    {
        $db    = \Config\Database::connect();
        $today = date('Y-m-d');

        $cinemas = $this->model
            ->select('cinemas.*, cities.name as city_name')
            ->join('cities', 'cities.id = cinemas.city_id', 'left')
            ->where('cinemas.deleted_at', null)
            ->orderBy('cinemas.name', 'ASC')
            ->findAll();

        foreach ($cinemas as $cinema) {
            // Count studios
            $cinema->studio_count = $db->table('studios')
                ->where('cinema_id', $cinema->id)
                ->where('deleted_at', null)
                ->countAllResults();

            // Count distinct movies with active upcoming schedules
            $cinema->active_movie_count = $db->table('schedules')
                ->select('COUNT(DISTINCT schedules.movie_id) as cnt')
                ->join('studios', 'studios.id = schedules.studio_id AND studios.deleted_at IS NULL')
                ->where('studios.cinema_id', $cinema->id)
                ->where('schedules.status', 'active')
                ->where('schedules.deleted_at', null)
                ->where('schedules.show_date >=', $today)
                ->get()->getRow()->cnt ?? 0;
        }

        return $cinemas;
    }
}
